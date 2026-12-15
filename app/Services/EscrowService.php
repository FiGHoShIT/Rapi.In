<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EscrowService
{
    public const AUTO_RELEASE_HOURS = 24;

    /**
     * Auto-release held escrow funds for jobs finished by Mitra >= 24 hours ago with no dispute.
     * Disputed bookings are NEVER auto-released and strictly require Admin mediation.
     */
    public function autoReleaseExpired(?int $mitraId = null): int
    {
        $cutoff = Carbon::now('Asia/Jakarta')->subHours(self::AUTO_RELEASE_HOURS);

        $query = Booking::where('status', Booking::STATUS_MENUNGGU_KONFIRMASI)
            ->where('escrow_status', Booking::ESCROW_HELD)
            ->whereNotNull('mitra_finished_at')
            ->where('mitra_finished_at', '<=', $cutoff);

        if ($mitraId !== null) {
            $query->where('mitra_id', $mitraId);
        }

        $now = Carbon::now('Asia/Jakarta');

        return $query->update([
            'status' => Booking::STATUS_SELESAI,
            'escrow_status' => Booking::ESCROW_RELEASED,
            'escrow_released_at' => $now,
            'completed_at' => DB::raw('COALESCE(completed_at, mitra_finished_at)'),
            'escrow_resolution_notes' => 'Pencairan otomatis setelah 24 jam tanpa kendala dari pelanggan.',
        ]);
    }

    /**
     * Build pre-filled WhatsApp link for Customer to report dissatisfaction/dispute to Admin.
     */
    public function buildAdminDisputeWaUrl(Booking $booking): string
    {
        $booking->loadMissing(['customer', 'mitra', 'servicePackage']);
        $csPhone = preg_replace('/\D+/', '', (string) config('services.whatsapp.cs_phone', '6281234567890')) ?? '6281234567890';
        if (str_starts_with($csPhone, '0')) {
            $csPhone = '62'.substr($csPhone, 1);
        }

        $reason = trim((string) ($booking->dispute_reason ?? 'Saya ingin melaporkan kendala pelayanan pada pesanan ini.'));
        $text = sprintf(
            "Halo Admin Rapi.in, saya *%s* ingin melaporkan ketidakpuasan/kendala pada pesanan *#%s* (%s).\nMitra bertugas: %s\nKeluhan: %s\nMohon bantuannya untuk menahan saldo dan memediasi masalah ini.",
            $booking->customer?->name ?? 'Pelanggan',
            $booking->booking_code,
            $booking->servicePackage?->name ?? 'Layanan Kebersihan',
            $booking->mitra?->name ?? '-',
            $reason
        );

        return sprintf('https://wa.me/%s?text=%s', $csPhone, rawurlencode($text));
    }

    /**
     * Build pre-filled WhatsApp link for Admin to contact Mitra asking for explanation on a disputed order.
     */
    public function buildMitraMediationWaUrl(Booking $booking): ?string
    {
        $booking->loadMissing(['customer', 'mitra']);
        $digits = $this->normalizeWaDigits((string) ($booking->mitra?->phone ?? ''));
        if ($digits === '') {
            return null;
        }

        $text = sprintf(
            "Halo Mitra *%s*, saya dari Admin Rapi.in. Pelanggan *%s* melaporkan kendala pada pesanan *#%s*.\nKeluhan pelanggan: %s\nSaat ini saldo pesanan ditahan sementara di Admin. Mohon konfirmasi dan penjelasan dari pihak Anda agar segera kami selesaikan.",
            $booking->mitra?->name ?? 'Mitra',
            $booking->customer?->name ?? 'Pelanggan',
            $booking->booking_code,
            $booking->dispute_reason ?: 'Ketidakpuasan hasil pembersihan.'
        );

        return sprintf('https://wa.me/%s?text=%s', $digits, rawurlencode($text));
    }

    /**
     * Build pre-filled WhatsApp link for Admin to contact Customer regarding a disputed order.
     */
    public function buildCustomerMediationWaUrl(Booking $booking): ?string
    {
        $booking->loadMissing(['customer', 'mitra']);
        $digits = $this->normalizeWaDigits((string) ($booking->customer?->phone ?? ''));
        if ($digits === '') {
            return null;
        }

        $text = sprintf(
            "Halo Kak *%s*, saya dari Admin Rapi.in menindaklanjuti laporan kendala pada pesanan *#%s* (Mitra: %s). Kami sedang berkoordinasi dengan mitra untuk menyelesaikan masalah ini.",
            $booking->customer?->name ?? 'Pelanggan',
            $booking->booking_code,
            $booking->mitra?->name ?? '-'
        );

        return sprintf('https://wa.me/%s?text=%s', $digits, rawurlencode($text));
    }

    /**
     * Compute reputation summary for a Customer (from Mitra reviews) or Mitra (from Customer reviews).
     *
     * @return array<string, mixed>
     */
    public function reputationSummary(User $user, string $direction): array
    {
        $reviews = BookingReview::where('reviewee_id', $user->id)
            ->where('direction', $direction)
            ->get(['rating', 'is_problematic', 'behavior_tags']);

        $count = $reviews->count();
        $avg = $count > 0 ? round((float) $reviews->avg('rating'), 1) : null;
        $problematicCount = $reviews->where('is_problematic', true)->count();

        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $tagCounts = [];
        foreach ($reviews as $rev) {
            $r = (int) $rev->rating;
            if (isset($distribution[$r])) {
                $distribution[$r]++;
            }
            foreach ((array) ($rev->behavior_tags ?? []) as $tag) {
                $clean = trim((string) $tag);
                if ($clean !== '') {
                    $tagCounts[$clean] = ($tagCounts[$clean] ?? 0) + 1;
                }
            }
        }
        arsort($tagCounts);

        if ($direction === BookingReview::DIRECTION_MITRA_TO_CUSTOMER) {
            if ($count === 0) {
                $level = 'new';
                $label = 'Pelanggan Baru';
            } elseif ($problematicCount > 0 || ($avg !== null && $avg < 3.5)) {
                $level = 'warning';
                $label = 'Perlu Perhatian (Riwayat Kendala)';
            } else {
                $level = 'trusted';
                $label = 'Pelanggan Terpercaya';
            }
        } else {
            if ($count === 0) {
                $level = 'new';
                $label = 'Mitra Baru Terverifikasi';
            } elseif ($avg !== null && $avg >= 4.5) {
                $level = 'top';
                $label = 'Mitra Unggulan';
            } elseif ($avg !== null && $avg < 3.5) {
                $level = 'warning';
                $label = 'Perlu Evaluasi';
            } else {
                $level = 'trusted';
                $label = 'Mitra Terpercaya';
            }
        }

        return [
            'avg_rating' => $avg,
            'reviews_count' => $count,
            'problematic_count' => $problematicCount,
            'rating_distribution' => $distribution,
            'top_tags' => array_slice(array_keys($tagCounts), 0, 4),
            'reputation_level' => $level,
            'reputation_label' => $label,
        ];
    }

    private function normalizeWaDigits(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', $rawPhone) ?? '';
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }
        if (! str_starts_with($digits, '62')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
