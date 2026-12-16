<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\User;
use App\Services\DocumentImageCompressor;
use App\Services\EscrowService;
use App\Services\PersistentMediaStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public const MITRA_SHARE_RATE = 0.85;

    public function __construct(
        private readonly EscrowService $escrow,
        private readonly DocumentImageCompressor $compressor,
        private readonly PersistentMediaStore $mediaStore
    ) {
    }

    /**
     * Upload or replace authenticated user's public profile photo (Customer or Mitra).
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $request->validate(
            [
                'avatar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            ],
            [
                'avatar.required' => 'Pilih file foto profil terlebih dahulu.',
                'avatar.image' => 'File foto profil harus berupa gambar.',
                'avatar.mimes' => 'Foto profil harus berformat JPG, PNG, atau WEBP.',
                'avatar.max' => 'Ukuran foto profil maksimal 4 MB.',
            ]
        );

        $compressed = $this->compressor->compress($request->file('avatar'), 640, 84);
        $newPath = sprintf('avatars/%d_%s.jpg', $user->id, Str::uuid());
        $this->mediaStore->put($newPath, $compressed['binary'], $compressed['mime_type'] ?? 'image/jpeg');

        $oldPath = (string) ($user->avatar ?? '');
        $user->update(['avatar' => $newPath]);

        if ($oldPath !== '' && str_starts_with($oldPath, 'avatars/') && $oldPath !== $newPath) {
            $this->mediaStore->delete($oldPath);
        }

        $fresh = $user->fresh();

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui dan tampil secara publik.',
            'avatar_url' => $fresh->avatar_url,
            'user' => [
                'id' => $fresh->id,
                'name' => $fresh->name,
                'email' => $fresh->email,
                'phone' => $fresh->phone,
                'role' => $fresh->role,
                'avatar' => $fresh->avatar,
                'avatar_url' => $fresh->avatar_url,
            ],
        ]);
    }

    /**
     * Remove authenticated user's uploaded profile photo.
     */
    public function deleteAvatar(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $oldPath = (string) ($user->avatar ?? '');

        $user->update(['avatar' => null]);

        if ($oldPath !== '' && str_starts_with($oldPath, 'avatars/')) {
            $this->mediaStore->delete($oldPath);
        }

        $fresh = $user->fresh();

        return response()->json([
            'message' => 'Foto profil berhasil dihapus.',
            'avatar_url' => null,
            'user' => [
                'id' => $fresh->id,
                'name' => $fresh->name,
                'email' => $fresh->email,
                'phone' => $fresh->phone,
                'role' => $fresh->role,
                'avatar' => null,
                'avatar_url' => null,
            ],
        ]);
    }

    /**
     * Show authenticated customer profile along with all-time order count.
     */
    public function showCustomer(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->buildCustomerPayload($user));
    }

    /**
     * Update authenticated customer biodata (name, phone, email).
     */
    public function updateCustomer(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $this->validateBiodata($request, $user);

        $user->update([
            'name' => trim($validated['name']),
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return response()->json(array_merge(
            ['message' => 'Biodata pelanggan berhasil diperbarui.'],
            $this->buildCustomerPayload($user->fresh())
        ));
    }

    /**
     * Show authenticated mitra profile, all-time order count, and completed earnings breakdown.
     */
    public function showMitra(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->buildMitraPayload($user));
    }

    /**
     * Update authenticated mitra biodata (name, phone, email).
     */
    public function updateMitra(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $this->validateBiodata($request, $user);

        $user->update([
            'name' => trim($validated['name']),
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return response()->json(array_merge(
            ['message' => 'Biodata mitra berhasil diperbarui.'],
            $this->buildMitraPayload($user->fresh())
        ));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBiodata(Request $request, User $user): array
    {
        $request->merge([
            'email' => $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null,
            'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
        ]);

        return $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required_without:phone',
                    'nullable',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
                'phone' => [
                    'required_without:email',
                    'nullable',
                    'string',
                    'max:20',
                    Rule::unique('users', 'phone')->ignore($user->id),
                ],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required_without' => 'Minimal email atau nomor HP harus diisi.',
                'phone.required_without' => 'Minimal email atau nomor HP harus diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh akun lain.',
                'phone.unique' => 'Nomor HP sudah digunakan oleh akun lain.',
                'phone.max' => 'Nomor HP maksimal 20 karakter.',
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCustomerPayload(User $user): array
    {
        $totalOrdersAllTime = Booking::where('customer_id', $user->id)->count();
        $reputation = $this->escrow->reputationSummary($user, BookingReview::DIRECTION_MITRA_TO_CUSTOMER);

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
                'avatar_url' => $user->avatar_url,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
            'total_orders_all_time' => $totalOrdersAllTime,
            'reputation' => $reputation,
            'metrics' => [
                'total_orders_all_time' => $totalOrdersAllTime,
                'avg_rating' => $reputation['avg_rating'],
                'reviews_count' => $reputation['reviews_count'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMitraPayload(User $user): array
    {
        $this->escrow->autoReleaseExpired($user->id);
        $user->load('mitraVerification');

        $totalOrdersAllTime = Booking::where('mitra_id', $user->id)->count();

        // Saldo Cair: ONLY released (confirmed by customer / auto-released 24h / approved by admin) or legacy 'none'
        $completedOrders = Booking::where('mitra_id', $user->id)
            ->where('status', Booking::STATUS_SELESAI)
            ->whereIn('escrow_status', [Booking::ESCROW_RELEASED, Booking::ESCROW_NONE])
            ->with(['servicePackage', 'latestPayment', 'customer:id,name', 'customerReview'])
            ->orderByDesc('escrow_released_at')
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->get();

        // Saldo Ditahan Aman di Admin (menunggu konfirmasi pelanggan atau dalam mediasi sengketa)
        $escrowOrders = Booking::where('mitra_id', $user->id)
            ->whereIn('escrow_status', [Booking::ESCROW_HELD, Booking::ESCROW_DISPUTED])
            ->whereIn('status', [
                Booking::STATUS_DITERIMA,
                Booking::STATUS_DALAM_PERJALANAN,
                Booking::STATUS_DIKERJAKAN,
                Booking::STATUS_MENUNGGU_KONFIRMASI,
            ])
            ->with(['servicePackage', 'customer:id,name'])
            ->orderByDesc('mitra_finished_at')
            ->orderByDesc('id')
            ->get();

        $grossEarnings = (int) $completedOrders->sum('total_price');
        $totalEarnings = (int) round($grossEarnings * self::MITRA_SHARE_RATE);

        $heldGross = (int) $escrowOrders->where('escrow_status', Booking::ESCROW_HELD)->sum('total_price');
        $heldEarnings = (int) round($heldGross * self::MITRA_SHARE_RATE);

        $disputedGross = (int) $escrowOrders->where('escrow_status', Booking::ESCROW_DISPUTED)->sum('total_price');
        $disputedEarnings = (int) round($disputedGross * self::MITRA_SHARE_RATE);

        $earningsBreakdown = $completedOrders->map(function (Booking $booking): array {
            $price = (int) $booking->total_price;
            $mitraShare = (int) round($price * self::MITRA_SHARE_RATE);

            return [
                'booking_id' => $booking->id,
                'booking_code' => $booking->booking_code,
                'service_name' => $booking->servicePackage?->name ?? 'Layanan Kebersihan',
                'address' => $booking->address,
                'customer_name' => $booking->customer?->name ?? 'Pelanggan',
                'scheduled_date' => $booking->scheduled_date?->format('Y-m-d'),
                'completed_at' => $booking->completed_at?->toIso8601String(),
                'escrow_released_at' => $booking->escrow_released_at?->toIso8601String(),
                'escrow_status' => $booking->escrow_status ?? Booking::ESCROW_RELEASED,
                'total_price' => $price,
                'mitra_earning' => $mitraShare,
                'payment_status' => $booking->latestPayment?->status ?? 'paid',
                'invoice_number' => $booking->latestPayment?->invoice_number,
                'customer_rating' => $booking->customerReview?->rating,
            ];
        })->values()->all();

        $escrowItems = $escrowOrders->map(function (Booking $booking): array {
            $price = (int) $booking->total_price;
            $mitraShare = (int) round($price * self::MITRA_SHARE_RATE);

            return [
                'booking_id' => $booking->id,
                'booking_code' => $booking->booking_code,
                'service_name' => $booking->servicePackage?->name ?? 'Layanan Kebersihan',
                'address' => $booking->address,
                'customer_name' => $booking->customer?->name ?? 'Pelanggan',
                'status' => $booking->status,
                'escrow_status' => $booking->escrow_status,
                'dispute_reason' => $booking->dispute_reason,
                'mitra_finished_at' => $booking->mitra_finished_at?->toIso8601String(),
                'total_price' => $price,
                'mitra_earning' => $mitraShare,
            ];
        })->values()->all();

        $reputation = $this->escrow->reputationSummary($user, BookingReview::DIRECTION_CUSTOMER_TO_MITRA);

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
                'avatar_url' => $user->avatar_url,
                'verification_status' => $user->verification_status,
                'is_online' => (bool) $user->is_online,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
            'reputation' => $reputation,
            'total_orders_all_time' => $totalOrdersAllTime,
            'total_earnings' => $totalEarnings,
            'held_earnings' => $heldEarnings,
            'disputed_earnings' => $disputedEarnings,
            'earnings' => [
                'total_earnings' => $totalEarnings,
                'available_balance' => $totalEarnings,
                'held_earnings' => $heldEarnings,
                'disputed_earnings' => $disputedEarnings,
                'total_escrow_held' => $heldEarnings + $disputedEarnings,
                'gross_earnings' => $grossEarnings,
                'mitra_share_rate' => self::MITRA_SHARE_RATE,
                'completed_orders_count' => $completedOrders->count(),
                'escrow_orders_count' => $escrowOrders->count(),
                'items' => $earningsBreakdown,
                'escrow_items' => $escrowItems,
            ],
            'metrics' => [
                'total_orders_all_time' => $totalOrdersAllTime,
                'completed_orders_count' => $completedOrders->count(),
                'total_earnings' => $totalEarnings,
                'held_earnings' => $heldEarnings,
                'disputed_earnings' => $disputedEarnings,
                'gross_earnings' => $grossEarnings,
                'avg_rating' => $reputation['avg_rating'],
                'reviews_count' => $reputation['reviews_count'],
            ],
        ];
    }
}
