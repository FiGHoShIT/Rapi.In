<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Models\MitraVerification;
use App\Models\Payment;
use App\Models\ServiceAddon;
use App\Models\User;
use App\Services\EscrowService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function __construct(private readonly EscrowService $escrow)
    {
    }
    /**
     * [SB-09A] List mitra registration verification requests (pending by default, or filtered).
     */
    public function pendingMitras(Request $request): JsonResponse
    {
        $rawStatus = strtolower(trim((string) $request->query('status', MitraVerification::STATUS_PENDING)));
        $statusFilter = $rawStatus === 'verified' ? MitraVerification::STATUS_APPROVED : $rawStatus;
        $search = trim((string) $request->query('search', ''));

        $query = User::with('mitraVerification')
            ->where('role', User::ROLE_MITRA)
            ->whereHas('mitraVerification', function (Builder $q) use ($statusFilter): void {
                if (in_array($statusFilter, [
                    MitraVerification::STATUS_PENDING,
                    MitraVerification::STATUS_APPROVED,
                    MitraVerification::STATUS_REJECTED,
                ], true)) {
                    $q->where('status', $statusFilter);
                }
            })
            ->latest();

        if ($search !== '') {
            $like = '%'.$this->escapeLike($search).'%';
            $op = $this->likeOperator();
            $query->where(function (Builder $q) use ($like, $op): void {
                $q->where('name', $op, $like)
                    ->orWhere('email', $op, $like)
                    ->orWhere('phone', $op, $like);
            });
        }

        $mitras = $query->limit(500)->get()->map(function (User $mitra): array {
            $v = $mitra->mitraVerification;

            return [
                'id' => $mitra->id,
                'name' => $mitra->name,
                'email' => $mitra->email,
                'phone' => $mitra->phone,
                'role' => $mitra->role,
                'is_online' => (bool) $mitra->is_online,
                'verification_status' => $mitra->verification_status,
                'created_at' => $mitra->created_at?->toIso8601String(),
                'verification' => $v ? [
                    'id' => $v->id,
                    'status' => $v->status,
                    'ktp_path' => $v->ktp_path,
                    'skck_path' => $v->skck_path,
                    'ktp_url' => $v->ktp_url,
                    'skck_url' => $v->skck_url,
                    'rejection_reason' => $v->rejection_reason,
                    'verified_at' => $v->verified_at?->toIso8601String(),
                    'submitted_at' => $v->created_at?->toIso8601String(),
                ] : null,
            ];
        })->values();

        $counts = [
            'pending' => MitraVerification::where('status', MitraVerification::STATUS_PENDING)->count(),
            'approved' => MitraVerification::where('status', MitraVerification::STATUS_APPROVED)->count(),
            'rejected' => MitraVerification::where('status', MitraVerification::STATUS_REJECTED)->count(),
        ];

        return response()->json([
            'mitras' => $mitras,
            'counts' => $counts,
            'filter' => $statusFilter,
        ]);
    }

    /**
     * [SB-09A] Approve ('verified') or reject ('rejected') a mitra's verification request.
     */
    public function verifyMitra(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(
            [
                'status' => ['required', 'string', Rule::in(['verified', 'approved', 'rejected'])],
                'reason' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'status.required' => 'Keputusan verifikasi wajib dipilih.',
                'status.in' => 'Status verifikasi harus verified atau rejected.',
                'reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
            ]
        );

        $decision = $validated['status'] === 'rejected'
            ? MitraVerification::STATUS_REJECTED
            : MitraVerification::STATUS_APPROVED;

        $reason = isset($validated['reason']) ? trim((string) $validated['reason']) : '';

        if ($decision === MitraVerification::STATUS_REJECTED && $reason === '') {
            throw ValidationException::withMessages([
                'reason' => ['Alasan penolakan wajib diisi ketika menolak pendaftaran mitra.'],
            ]);
        }

        $mitra = User::with('mitraVerification')
            ->where('role', User::ROLE_MITRA)
            ->findOrFail($id);

        $verification = $mitra->mitraVerification;
        if (! $verification) {
            return response()->json([
                'message' => 'Calon mitra belum mengunggah berkas verifikasi KTP dan SKCK.',
            ], 422);
        }

        if ($decision === MitraVerification::STATUS_APPROVED) {
            $verification->update([
                'status' => MitraVerification::STATUS_APPROVED,
                'rejection_reason' => null,
                'verified_at' => Carbon::now('Asia/Jakarta'),
            ]);
        } else {
            $verification->update([
                'status' => MitraVerification::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'verified_at' => null,
            ]);
        }

        $mitra->refresh()->load('mitraVerification');

        return response()->json([
            'message' => $decision === MitraVerification::STATUS_APPROVED
                ? 'Mitra berhasil diverifikasi dan kini aktif menerima pesanan.'
                : 'Pendaftaran mitra ditolak dan alasan penolakan telah disimpan.',
            'verification_status' => $mitra->verification_status,
            'user' => [
                'id' => $mitra->id,
                'name' => $mitra->name,
                'email' => $mitra->email,
                'phone' => $mitra->phone,
                'role' => $mitra->role,
                'verification_status' => $mitra->verification_status,
            ],
            'verification' => $mitra->mitraVerification,
        ]);
    }

    /**
     * [SB-09B] Monitor all transactions/orders with filters and operational metrics.
     */
    public function transactions(Request $request): JsonResponse
    {
        $bookings = $this->buildTransactionsQuery($request)->limit(500)->get();
        $transactions = $bookings->map(fn (Booking $b) => $this->formatTransaction($b))->values();

        $metrics = $this->computeMetrics($bookings);

        return response()->json([
            'transactions' => $transactions,
            'metrics' => $metrics,
        ]);
    }

    /**
     * [SB-09C] Show full transaction detail including Before-After photo evidence & payment info.
     */
    public function showTransaction(int $id): JsonResponse
    {
        $booking = Booking::with([
            'customer:id,name,email,phone',
            'mitra:id,name,email,phone',
            'preferredMitra:id,name,phone',
            'servicePackage',
            'latestPayment',
            'evidence.auditor:id,name',
            'customerReview',
            'mitraReview',
            'escrowResolver:id,name',
        ])->findOrFail($id);

        $selectedAddons = ! empty($booking->addon_ids)
            ? ServiceAddon::whereIn('id', $booking->addon_ids)->orderBy('id')->get(['id', 'name', 'slug', 'price'])
            : collect();

        $formatted = $this->formatTransaction($booking, $selectedAddons);

        return response()->json([
            'transaction' => $formatted,
            'booking' => $formatted,
            'evidence' => $booking->evidence,
            'payment' => $booking->latestPayment,
            'selected_addons' => $selectedAddons,
            'customer_review' => $booking->customerReview,
            'mitra_review' => $booking->mitraReview,
            'mitra_wa_url' => $this->escrow->buildMitraMediationWaUrl($booking),
            'customer_wa_url' => $this->escrow->buildCustomerMediationWaUrl($booking),
        ]);
    }

    /**
     * Admin resolves a held or disputed escrow after mediating with Customer & Mitra via WhatsApp.
     */
    public function resolveEscrow(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(
            [
                'action' => ['required', 'string', Rule::in(['release', 'refund'])],
                'notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'action.required' => 'Keputusan escrow wajib dipilih (release atau refund).',
                'action.in' => 'Aksi escrow harus release (teruskan ke mitra) atau refund (kembalikan ke pelanggan).',
            ]
        );

        $notes = isset($validated['notes']) ? trim((string) $validated['notes']) : '';
        if ($validated['action'] === 'refund' && $notes === '') {
            throw ValidationException::withMessages([
                'notes' => ['Catatan hasil mediasi wajib diisi saat memutuskan refund.'],
            ]);
        }

        $booking = Booking::findOrFail($id);
        if (in_array($booking->escrow_status, [Booking::ESCROW_RELEASED, Booking::ESCROW_REFUNDED], true)) {
            return response()->json([
                'message' => 'Status escrow transaksi ini sudah diselesaikan sebelumnya.',
            ], 422);
        }

        $now = Carbon::now('Asia/Jakarta');

        if ($validated['action'] === 'release') {
            $booking->update([
                'status' => Booking::STATUS_SELESAI,
                'escrow_status' => Booking::ESCROW_RELEASED,
                'escrow_released_at' => $now,
                'completed_at' => $booking->completed_at ?? $now,
                'escrow_resolved_by' => $request->user()->id,
                'escrow_resolution_notes' => $notes !== '' ? $notes : 'Masalah selesai dimediasi Admin. Saldo diteruskan ke dompet Mitra.',
            ]);
        } else {
            $booking->update([
                'status' => Booking::STATUS_DIBATALKAN,
                'escrow_status' => Booking::ESCROW_REFUNDED,
                'escrow_resolved_by' => $request->user()->id,
                'escrow_resolution_notes' => $notes,
            ]);
        }

        $booking->refresh()->load([
            'customer:id,name,email,phone',
            'mitra:id,name,email,phone',
            'preferredMitra:id,name,phone',
            'servicePackage',
            'latestPayment',
            'evidence.auditor:id,name',
            'customerReview',
            'mitraReview',
            'escrowResolver:id,name',
        ]);

        return response()->json([
            'message' => $validated['action'] === 'release'
                ? 'Konfirmasi Admin berhasil. Saldo 85% telah diteruskan ke dompet Mitra.'
                : 'Keputusan refund tersimpan. Saldo tidak diteruskan ke Mitra.',
            'transaction' => $this->formatTransaction($booking),
            'booking' => $this->formatTransaction($booking),
        ]);
    }

    /**
     * [SB-09C] Save admin photo audit decision / issue notes on a transaction.
     */
    public function auditTransaction(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(
            [
                'audit_status' => [
                    'required',
                    'string',
                    Rule::in([
                        BookingEvidence::AUDIT_PENDING,
                        BookingEvidence::AUDIT_VERIFIED,
                        BookingEvidence::AUDIT_ISSUE,
                    ]),
                ],
                'admin_audit_notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'audit_status.required' => 'Status audit wajib dipilih.',
                'audit_status.in' => 'Status audit tidak valid.',
            ]
        );

        $booking = Booking::findOrFail($id);
        $notes = isset($validated['admin_audit_notes']) ? trim((string) $validated['admin_audit_notes']) : null;

        $evidence = BookingEvidence::firstOrNew(['booking_id' => $booking->id]);
        if (! $evidence->mitra_id) {
            $evidence->mitra_id = $booking->mitra_id ?? $request->user()->id;
        }
        $evidence->audit_status = $validated['audit_status'];
        $evidence->admin_audit_notes = $notes === '' ? null : $notes;
        $evidence->audited_at = Carbon::now('Asia/Jakarta');
        $evidence->audited_by = $request->user()->id;
        $evidence->save();

        $booking->load([
            'customer:id,name,email,phone',
            'mitra:id,name,email,phone',
            'preferredMitra:id,name,phone',
            'servicePackage',
            'latestPayment',
            'evidence.auditor:id,name',
        ]);

        return response()->json([
            'message' => $validated['audit_status'] === BookingEvidence::AUDIT_VERIFIED
                ? 'Bukti foto transaksi ditandai terverifikasi.'
                : 'Catatan kendala audit transaksi berhasil disimpan.',
            'evidence' => $booking->evidence,
            'transaction' => $this->formatTransaction($booking),
        ]);
    }

    /**
     * [SB-09C] Export filtered transactions report as CSV or PDF.
     */
    public function exportTransactions(Request $request): Response
    {
        $format = strtolower((string) $request->query('format', 'csv'));
        if (! in_array($format, ['csv', 'pdf'], true)) {
            return response()->json([
                'message' => 'Format ekspor harus csv atau pdf.',
            ], 422);
        }

        $bookings = $this->buildTransactionsQuery($request)->limit(2000)->get();
        $metrics = $this->computeMetrics($bookings);

        if ($format === 'pdf') {
            $pdfBytes = $this->buildPdfReport($bookings, $metrics);

            return response($pdfBytes, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="laporan-transaksi-rapiin.pdf"',
                'Cache-Control' => 'no-store, no-cache',
            ]);
        }

        return new StreamedResponse(function () use ($bookings): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Booking',
                'No Invoice',
                'Pelanggan',
                'Mitra',
                'Paket Layanan',
                'Jadwal',
                'Alamat',
                'Status Pesanan',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Total (Rp)',
                'Status Audit Foto',
                'Catatan Audit',
            ]);

            foreach ($bookings as $booking) {
                $payment = $booking->latestPayment;
                $evidence = $booking->evidence;
                $pkgName = $booking->servicePackage?->name ?? 'Paket Reguler';

                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], [
                    $booking->booking_code,
                    $payment?->invoice_number ?? '-',
                    $booking->customer?->name ?? '-',
                    $booking->mitra?->name ?? 'Belum Ditugaskan',
                    sprintf('%s (%d Kamar, %d m2)', $pkgName, $booking->room_count, $booking->area_sqm),
                    sprintf('%s %s WIB', $booking->scheduled_date?->format('Y-m-d') ?? '-', $booking->scheduled_time),
                    $booking->address,
                    $booking->status,
                    $payment?->channel ?? '-',
                    $payment?->status ?? 'pending',
                    $booking->total_price,
                    $evidence?->audit_status ?? 'pending_audit',
                    $evidence?->admin_audit_notes ?? '-',
                ]));
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-transaksi-rapiin.csv"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    private function buildTransactionsQuery(Request $request): Builder
    {
        $query = Booking::with([
            'customer:id,name,email,phone',
            'mitra:id,name,email,phone',
            'preferredMitra:id,name,phone',
            'servicePackage',
            'latestPayment',
            'evidence.auditor:id,name',
        ])->latest();

        $orderStatus = trim((string) $request->query('order_status', ''));
        if ($orderStatus !== '') {
            $query->where('status', $orderStatus);
        }

        $escrowStatus = trim((string) $request->query('escrow_status', ''));
        if ($escrowStatus !== '') {
            $query->where('escrow_status', $escrowStatus);
        }

        $paymentStatus = strtolower(trim((string) $request->query('payment_status', '')));
        if ($paymentStatus !== '') {
            $query->whereHas('latestPayment', function (Builder $q) use ($paymentStatus): void {
                $q->where('status', $paymentStatus);
            });
        }

        $dateFrom = $this->parseSafeDate($request->query('date_from'));
        if ($dateFrom !== null) {
            $query->whereDate('scheduled_date', '>=', $dateFrom);
        }

        $dateTo = $this->parseSafeDate($request->query('date_to'));
        if ($dateTo !== null) {
            $query->whereDate('scheduled_date', '<=', $dateTo);
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $like = '%'.$this->escapeLike($search).'%';
            $op = $this->likeOperator();
            $query->where(function (Builder $q) use ($like, $op): void {
                $q->where('booking_code', $op, $like)
                    ->orWhere('address', $op, $like)
                    ->orWhereHas('customer', function (Builder $cq) use ($like, $op): void {
                        $cq->where('name', $op, $like)
                            ->orWhere('email', $op, $like);
                    })
                    ->orWhereHas('mitra', function (Builder $mq) use ($like, $op): void {
                        $mq->where('name', $op, $like);
                    });
            });
        }

        $auditStatus = trim((string) $request->query('audit_status', ''));
        if ($auditStatus !== '') {
            if ($auditStatus === BookingEvidence::AUDIT_PENDING) {
                $query->where(function (Builder $q): void {
                    $q->whereHas('evidence', fn (Builder $eq) => $eq->where('audit_status', BookingEvidence::AUDIT_PENDING))
                        ->orWhere(function (Builder $sub): void {
                            $sub->where('status', Booking::STATUS_SELESAI)->whereDoesntHave('evidence');
                        });
                });
            } else {
                $query->whereHas('evidence', fn (Builder $eq) => $eq->where('audit_status', $auditStatus));
            }
        }

        if ($request->boolean('has_evidence')) {
            $query->whereHas('evidence');
        }

        return $query;
    }

    /**
     * @param  Collection<int, Booking>  $bookings
     * @return array<string, int>
     */
    private function computeMetrics(Collection $bookings): array
    {
        $activeStatuses = [
            Booking::STATUS_MENUNGGU_PEMBAYARAN,
            Booking::STATUS_MENCARI_MITRA,
            Booking::STATUS_DITERIMA,
            Booking::STATUS_DALAM_PERJALANAN,
            Booking::STATUS_DIKERJAKAN,
            Booking::STATUS_MENUNGGU_KONFIRMASI,
        ];

        $activeOrders = $bookings->filter(fn (Booking $b) => in_array($b->status, $activeStatuses, true))->count();

        $paidBookings = $bookings->filter(function (Booking $b): bool {
            if ($b->latestPayment) {
                return $b->latestPayment->status === Payment::STATUS_PAID;
            }

            return ! in_array($b->status, [Booking::STATUS_MENUNGGU_PEMBAYARAN, Booking::STATUS_DIBATALKAN], true);
        });

        $pendingPaymentCount = $bookings->filter(function (Booking $b): bool {
            return $b->status === Booking::STATUS_MENUNGGU_PEMBAYARAN
                || $b->latestPayment?->status === Payment::STATUS_PENDING;
        })->count();

        $pendingAuditCount = $bookings->filter(function (Booking $b): bool {
            return ($b->evidence && $b->evidence->audit_status === BookingEvidence::AUDIT_PENDING)
                || ($b->status === Booking::STATUS_SELESAI && ! $b->evidence);
        })->count();

        $issueCount = $bookings->filter(fn (Booking $b) => $b->evidence?->audit_status === BookingEvidence::AUDIT_ISSUE)->count();
        $verifiedAuditCount = $bookings->filter(fn (Booking $b) => $b->evidence?->audit_status === BookingEvidence::AUDIT_VERIFIED)->count();
        $disputedCount = $bookings->filter(fn (Booking $b) => $b->escrow_status === Booking::ESCROW_DISPUTED)->count();
        $heldEscrowCount = $bookings->filter(fn (Booking $b) => in_array($b->escrow_status, [Booking::ESCROW_HELD, Booking::ESCROW_DISPUTED], true))->count();

        return [
            'total_count' => $bookings->count(),
            'active_orders_count' => $activeOrders,
            'paid_payments_count' => $paidBookings->count(),
            'pending_payments_count' => $pendingPaymentCount,
            'confirmed_revenue' => (int) $paidBookings->sum('total_price'),
            'pending_audit_count' => $pendingAuditCount,
            'issue_reported_count' => $issueCount,
            'verified_audit_count' => $verifiedAuditCount,
            'disputed_count' => $disputedCount,
            'held_escrow_count' => $heldEscrowCount,
        ];
    }

    /**
     * @param  Collection<int, ServiceAddon>|null  $selectedAddons
     * @return array<string, mixed>
     */
    private function formatTransaction(Booking $booking, ?Collection $selectedAddons = null): array
    {
        $addons = $selectedAddons ?? (! empty($booking->addon_ids)
            ? ServiceAddon::whereIn('id', $booking->addon_ids)->orderBy('id')->get(['id', 'name', 'slug', 'price'])
            : collect());

        $pkgName = $booking->servicePackage?->name ?? 'Paket Reguler';
        $serviceSummary = sprintf('%s • %d Kamar • %d m²', $pkgName, $booking->room_count, $booking->area_sqm);

        $data = $booking->toArray();
        $data['service_summary'] = $serviceSummary;
        $data['selected_addons'] = $addons->values()->toArray();
        $data['invoice_number'] = $booking->latestPayment?->invoice_number;
        $data['payment_status'] = $booking->latestPayment?->status
            ?? ($booking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN ? Payment::STATUS_PENDING : Payment::STATUS_PAID);
        $data['payment_channel'] = $booking->latestPayment?->channel ?? '-';
        $data['audit_status'] = $booking->evidence?->audit_status ?? BookingEvidence::AUDIT_PENDING;

        return $data;
    }

    /**
     * Generate a clean valid PDF-1.4 document with transaction summary & rows without external dependencies.
     *
     * @param  Collection<int, Booking>  $bookings
     * @param  array<string, int>  $metrics
     */
    private function buildPdfReport(Collection $bookings, array $metrics): string
    {
        $lines = [
            'LAPORAN TRANSAKSI & AUDIT RAPI.IN',
            'Dicetak: '.Carbon::now('Asia/Jakarta')->format('d M Y H:i').' WIB',
            sprintf(
                'Ringkasan: %d Transaksi | %d Lunas | Omzet Terkonfirmasi Rp %s',
                $metrics['total_count'],
                $metrics['paid_payments_count'],
                number_format($metrics['confirmed_revenue'], 0, ',', '.')
            ),
            str_repeat('-', 78),
        ];

        foreach ($bookings->take(35) as $booking) {
            $payment = $booking->latestPayment;
            $lines[] = sprintf(
                '%s | %s | %s | %s | Rp %s',
                $booking->booking_code,
                substr((string) ($booking->customer?->name ?? '-'), 0, 18),
                substr((string) ($booking->mitra?->name ?? 'Belum ada mitra'), 0, 16),
                $payment?->status ?? $booking->status,
                number_format($booking->total_price, 0, ',', '.')
            );
        }

        if ($bookings->isEmpty()) {
            $lines[] = 'Tidak ada data transaksi pada filter yang dipilih.';
        }

        $stream = "BT\n/F1 10 Tf\n40 760 Td\n14 TL\n";
        foreach ($lines as $idx => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\x20-\x7E]/', ' ', $line) ?? '');
            $stream .= $idx === 0 ? "({$escaped}) Tj\n" : "T* ({$escaped}) Tj\n";
        }
        $stream .= "ET\n";

        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>",
            4 => "<< /Length ".strlen($stream)." >>\nstream\n{$stream}endstream",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $num => $body) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    /**
     * Neutralize spreadsheet formula injection characters (=, +, -, @, tab, CR) on CSV export cells (SEC-10).
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str === '') {
            return '';
        }

        if (preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }

    /**
     * Escape SQL LIKE wildcard characters so search input behaves literally (SEC-15).
     */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    private function likeOperator(): string
    {
        return DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    /**
     * Safely validate YYYY-MM-DD query filter dates (SEC-15).
     */
    private function parseSafeDate(mixed $raw): ?string
    {
        $str = trim((string) ($raw ?? ''));
        if ($str === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $str) !== 1) {
            return null;
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $str);

            return $parsed && $parsed->format('Y-m-d') === $str ? $str : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
