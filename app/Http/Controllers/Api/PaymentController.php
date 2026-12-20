<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransCoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(private readonly MidtransCoreService $midtrans)
    {
    }

    /**
     * Create (or regenerate) a payment transaction for a booking owned by the customer.
     */
    public function store(Request $request, Booking $booking): JsonResponse
    {
        if ((int) $booking->customer_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        if ($booking->status !== Booking::STATUS_MENUNGGU_PEMBAYARAN) {
            return response()->json([
                'message' => 'Pesanan ini tidak lagi berada pada status menunggu pembayaran.',
            ], 422);
        }

        $validated = $request->validate(
            [
                'method' => ['required', 'string', Rule::in(['snap', 'qris', 'va', 'va_bca', 'va_bni', 'va_bri', 'va_mandiri'])],
                'bank' => ['nullable', 'string', Rule::in(['BCA', 'BNI', 'BRI', 'MANDIRI', 'Mandiri', 'bca', 'bni', 'bri', 'mandiri'])],
            ],
            [
                'method.required' => 'Metode pembayaran wajib dipilih.',
                'method.in' => 'Metode pembayaran harus Midtrans Snap, QRIS, atau Virtual Account.',
                'bank.in' => 'Bank Virtual Account harus BCA, BNI, BRI, atau Mandiri.',
            ]
        );

        $rawMethod = strtolower($validated['method']);
        $isSnap = $rawMethod === Payment::METHOD_SNAP;
        $isQris = $rawMethod === Payment::METHOD_QRIS;

        $method = $isSnap ? Payment::METHOD_SNAP : ($isQris ? Payment::METHOD_QRIS : Payment::METHOD_VA);
        $bank = null;

        if (! $isQris && ! $isSnap) {
            $bankInput = $validated['bank'] ?? match ($rawMethod) {
                'va_bca' => 'BCA',
                'va_bni' => 'BNI',
                'va_bri' => 'BRI',
                'va_mandiri' => 'Mandiri',
                default => null,
            };

            if (empty($bankInput)) {
                return response()->json([
                    'message' => 'Bank Virtual Account wajib dipilih.',
                    'errors' => [
                        'bank' => ['Bank Virtual Account wajib dipilih (BCA, BNI, BRI, atau Mandiri).'],
                    ],
                ], 422);
            }

            $bank = Payment::normalizeBank($bankInput);
        }

        $paymentCode = Payment::generatePaymentCode();
        $useMidtrans = $this->midtrans->isConfiguredDriver();

        if ($useMidtrans && ! $this->midtrans->isEnabled()) {
            return response()->json([
                'message' => 'Konfigurasi Midtrans belum lengkap (MIDTRANS_SERVER_KEY kosong). Hubungi administrator.',
            ], 503);
        }

        $vaNumber = null;
        $qrisPayload = null;
        $externalReference = 'SBX-'.$paymentCode;
        $expiredAt = Carbon::now('Asia/Jakarta')->addMinutes(15);

        if ($useMidtrans) {
            try {
                if ($isSnap) {
                    $snap = $this->midtrans->createSnapTransaction($booking, $paymentCode);
                    $vaNumber = null;
                    $qrisPayload = $snap['redirect_url'];
                    $externalReference = $snap['token'];
                    $expiredAt = $snap['expired_at'];
                } else {
                    $charged = $this->midtrans->charge($booking, $paymentCode, $method, $bank);
                    $vaNumber = $charged['va_number'];
                    $qrisPayload = $charged['qris_payload'];
                    $externalReference = $charged['external_reference'] ?? $paymentCode;
                    $expiredAt = $charged['expired_at'];
                }
            } catch (\Throwable $e) {
                return response()->json([
                    'message' => $e->getMessage() ?: 'Gagal membuat transaksi pada payment gateway Midtrans.',
                ], 502);
            }
        } else {
            if ($isSnap) {
                return response()->json([
                    'message' => 'Midtrans Snap hanya tersedia ketika PAYMENT_DRIVER=midtrans aktif.',
                ], 422);
            }
            $vaNumber = $method === Payment::METHOD_VA ? Payment::generateVaNumber($bank, $booking->id) : null;
            $qrisPayload = $method === Payment::METHOD_QRIS ? Payment::generateQrisPayload($booking, $paymentCode) : null;
        }

        $payment = DB::transaction(function () use ($booking, $paymentCode, $method, $bank, $vaNumber, $qrisPayload, $externalReference, $expiredAt): Payment {
            Payment::where('booking_id', $booking->id)
                ->where('status', Payment::STATUS_PENDING)
                ->update(['status' => Payment::STATUS_EXPIRED]);

            $channel = match ($method) {
                Payment::METHOD_SNAP => 'Midtrans Snap',
                Payment::METHOD_QRIS => 'QRIS',
                default => $bank,
            };

            return Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => $paymentCode,
                'invoice_number' => null,
                'method' => $method,
                'channel' => $channel,
                'va_number' => $vaNumber,
                'qris_payload' => $qrisPayload,
                'amount' => $booking->total_price,
                'status' => Payment::STATUS_PENDING,
                'external_reference' => $externalReference,
                'paid_at' => null,
                'expired_at' => $expiredAt,
            ]);
        });

        $payment->load('booking.servicePackage');

        return response()->json([
            'message' => 'Kode pembayaran berhasil dibuat.',
            'gateway' => $useMidtrans ? ($this->midtrans->isProduction() ? 'midtrans_production' : 'midtrans_sandbox') : 'sandbox',
            'snap_token' => $payment->snap_token,
            'snap_redirect_url' => $payment->snap_redirect_url,
            'payment' => $payment,
            'booking' => $payment->booking,
        ], 201);
    }

    /**
     * Poll current status of a payment owned by the authenticated customer.
     * Actively syncs with Midtrans Core API when enabled so local & production stay accurate.
     */
    public function show(Request $request, Payment $payment): JsonResponse
    {
        $payment->load('booking.servicePackage');

        if ((int) $payment->booking->customer_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke transaksi pembayaran ini.',
            ], 403);
        }

        if (
            in_array($payment->status, [Payment::STATUS_PENDING, Payment::STATUS_EXPIRED], true)
            && $this->midtrans->isEnabled()
            && ! str_starts_with((string) $payment->external_reference, 'SBX-')
        ) {
            // Check this payment and any recent Midtrans payment on the same booking (handles regenerated QRIS paid in simulator)
            $candidates = Payment::where('booking_id', $payment->booking_id)
                ->whereNotNull('external_reference')
                ->orderByDesc('id')
                ->limit(3)
                ->get();

            foreach ($candidates as $candidate) {
                if (str_starts_with((string) $candidate->external_reference, 'SBX-')) {
                    continue;
                }
                $remote = $this->midtrans->fetchStatus($candidate->payment_code);
                if (! $remote || $remote['mapped_status'] === Payment::STATUS_PENDING) {
                    continue;
                }
                if ($remote['mapped_status'] === Payment::STATUS_PAID) {
                    $transition = $this->applyPaymentTransition(
                        $candidate->payment_code,
                        Payment::STATUS_PAID,
                        $remote['gross_amount'],
                        $remote['transaction_id'],
                        true,
                        $remote['channel_label'] ?? null
                    );
                    $payment = $transition['payment'];
                    break;
                }
                if ((int) $candidate->id === (int) $payment->id && $payment->status === Payment::STATUS_PENDING) {
                    $transition = $this->applyPaymentTransition(
                        $payment->payment_code,
                        $remote['mapped_status'],
                        $remote['gross_amount'],
                        $remote['transaction_id'],
                        true,
                        $remote['channel_label'] ?? null
                    );
                    $payment = $transition['payment'];
                }
            }
        }

        if ($payment->status === Payment::STATUS_PENDING && $payment->expired_at && $payment->expired_at->isPast()) {
            $payment->update(['status' => Payment::STATUS_EXPIRED]);
            $payment->refresh()->load('booking.servicePackage');
        }

        return response()->json([
            'payment' => $payment,
            'booking' => $payment->booking,
            'redirect_to' => $payment->status === Payment::STATUS_PAID
                ? '/customer/invoice/'.$payment->booking_id
                : null,
        ]);
    }

    /**
     * Local-only sandbox simulator for authenticated booking owners (strictly disabled outside local/testing or when Midtrans is active).
     */
    public function simulate(Request $request, Payment $payment): JsonResponse
    {
        if (! app()->environment(['local', 'testing']) || $this->midtrans->isConfiguredDriver()) {
            return response()->json([
                'message' => 'Simulasi pembayaran tidak tersedia saat Midtrans aktif.',
            ], 403);
        }

        $payment->load('booking');
        if ((int) $payment->booking->customer_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke transaksi pembayaran ini.',
            ], 403);
        }

        $validated = $request->validate(
            [
                'status' => ['required', 'string', Rule::in([Payment::STATUS_PAID, Payment::STATUS_EXPIRED, Payment::STATUS_FAILED])],
            ],
            [
                'status.required' => 'Status simulasi wajib diisi.',
                'status.in' => 'Status simulasi tidak valid.',
            ]
        );

        $paidAmount = $validated['status'] === Payment::STATUS_PAID ? (int) $payment->amount : null;
        $result = $this->applyPaymentTransition($payment->payment_code, $validated['status'], $paidAmount, null);

        return response()->json([
            'message' => $result['message'],
            'payment' => $result['payment'],
            'booking' => $result['booking'],
            'invoice_url' => $result['payment']->status === Payment::STATUS_PAID
                ? '/customer/invoice/'.$result['booking']->id
                : null,
        ], $result['status_code']);
    }

    /**
     * Handle cryptographically verified payment gateway webhook callback (Midtrans SHA-512 or HMAC-SHA256).
     */
    public function webhook(Request $request): JsonResponse
    {
        $isMidtransPayload = $request->hasAny(['signature_key', 'order_id', 'transaction_status']);

        if ($isMidtransPayload || $this->midtrans->isEnabled()) {
            return $this->handleMidtransWebhook($request);
        }

        return $this->handleSignedSandboxWebhook($request);
    }

    private function handleMidtransWebhook(Request $request): JsonResponse
    {
        if ($this->midtrans->serverKey() === '') {
            return response()->json([
                'message' => 'Server key Midtrans belum dikonfigurasi.',
            ], 503);
        }

        $validated = $request->validate(
            [
                'order_id' => ['required', 'string', 'exists:payments,payment_code'],
                'status_code' => ['required', 'string'],
                'gross_amount' => ['required'],
                'transaction_status' => ['required', 'string'],
                'fraud_status' => ['sometimes', 'nullable', 'string'],
                'signature_key' => ['required', 'string'],
                'transaction_id' => ['sometimes', 'nullable', 'string', 'max:100'],
            ],
            [
                'order_id.required' => 'Order ID Midtrans wajib diisi.',
                'order_id.exists' => 'Kode pembayaran tidak ditemukan.',
                'signature_key.required' => 'Signature webhook Midtrans wajib disertakan.',
            ]
        );

        if (! $this->midtrans->verifyNotificationSignature($request->all())) {
            return response()->json([
                'message' => 'Signature webhook Midtrans tidak valid.',
            ], 403);
        }

        $mappedStatus = $this->midtrans->mapTransactionStatus(
            (string) $validated['transaction_status'],
            isset($validated['fraud_status']) ? (string) $validated['fraud_status'] : null
        );

        if ($mappedStatus === Payment::STATUS_PENDING) {
            $payment = Payment::with('booking.servicePackage')
                ->where('payment_code', $validated['order_id'])
                ->firstOrFail();

            return response()->json([
                'message' => 'Notifikasi status pending diterima.',
                'payment' => $payment,
                'booking' => $payment->booking,
                'invoice_url' => null,
            ]);
        }

        $grossAmount = (int) round((float) $validated['gross_amount']);
        $channelLabel = $this->midtrans->resolveChannelLabel($request->all());
        $result = $this->applyPaymentTransition(
            (string) $validated['order_id'],
            $mappedStatus,
            $grossAmount,
            $validated['transaction_id'] ?? null,
            true,
            $channelLabel
        );

        return response()->json([
            'message' => $result['message'],
            'payment' => $result['payment'],
            'booking' => $result['booking'],
            'invoice_url' => $result['payment']->status === Payment::STATUS_PAID
                ? '/customer/invoice/'.$result['booking']->id
                : null,
        ], $result['status_code']);
    }

    private function handleSignedSandboxWebhook(Request $request): JsonResponse
    {
        $secret = trim((string) config('services.payment.webhook_secret', ''));
        $providedSig = trim((string) $request->header('X-Webhook-Signature', ''));

        if ($secret === '' || $providedSig === '') {
            return response()->json([
                'message' => 'Signature webhook tidak valid atau tidak ditemukan.',
            ], 403);
        }

        $providedClean = str_starts_with(strtolower($providedSig), 'sha256=')
            ? substr($providedSig, 7)
            : $providedSig;
        $expectedSig = hash_hmac('sha256', $request->getContent(), $secret);

        if (! hash_equals($expectedSig, strtolower($providedClean))) {
            return response()->json([
                'message' => 'Signature webhook tidak valid.',
            ], 403);
        }

        $validated = $request->validate(
            [
                'payment_code' => ['required', 'string', 'exists:payments,payment_code'],
                'status' => ['required', 'string', Rule::in([Payment::STATUS_PAID, Payment::STATUS_EXPIRED, Payment::STATUS_FAILED])],
                'paid_amount' => ['required_if:status,paid', 'nullable', 'integer', 'min:0'],
                'external_reference' => ['sometimes', 'nullable', 'string', 'max:100'],
            ],
            [
                'payment_code.required' => 'Kode pembayaran wajib diisi.',
                'payment_code.exists' => 'Kode pembayaran tidak ditemukan.',
                'status.required' => 'Status webhook wajib diisi.',
                'status.in' => 'Status webhook tidak valid.',
                'paid_amount.required_if' => 'Nominal pembayaran wajib disertakan untuk status paid.',
            ]
        );

        $paidAmount = array_key_exists('paid_amount', $validated) && $validated['paid_amount'] !== null
            ? (int) $validated['paid_amount']
            : null;

        $result = $this->applyPaymentTransition(
            (string) $validated['payment_code'],
            (string) $validated['status'],
            $paidAmount,
            $validated['external_reference'] ?? null
        );

        return response()->json([
            'message' => $result['message'],
            'payment' => $result['payment'],
            'booking' => $result['booking'],
            'invoice_url' => $result['payment']->status === Payment::STATUS_PAID
                ? '/customer/invoice/'.$result['booking']->id
                : null,
        ], $result['status_code']);
    }

    /**
     * Atomically apply a verified payment status transition with row locking.
     *
     * @return array{status_code: int, message: string, payment: Payment, booking: Booking}
     */
    private function applyPaymentTransition(
        string $paymentCode,
        string $incomingStatus,
        ?int $paidAmount,
        ?string $externalReference,
        bool $trustedGatewaySettlement = false,
        ?string $resolvedChannel = null
    ): array {
        return DB::transaction(function () use ($paymentCode, $incomingStatus, $paidAmount, $externalReference, $trustedGatewaySettlement, $resolvedChannel): array {
            /** @var Payment $payment */
            $payment = Payment::where('payment_code', $paymentCode)->lockForUpdate()->firstOrFail();

            /** @var Booking $booking */
            $booking = Booking::where('id', $payment->booking_id)->lockForUpdate()->firstOrFail();

            if ($payment->status === Payment::STATUS_PAID) {
                return [
                    'status_code' => 200,
                    'message' => 'Pembayaran sudah terverifikasi sebelumnya.',
                    'payment' => $payment->load('booking.servicePackage'),
                    'booking' => $booking->load('servicePackage'),
                ];
            }

            if ($incomingStatus === Payment::STATUS_PAID) {
                if (
                    ! $trustedGatewaySettlement
                    && ($payment->status === Payment::STATUS_EXPIRED || ($payment->expired_at && $payment->expired_at->isPast()))
                ) {
                    if ($payment->status === Payment::STATUS_PENDING) {
                        $payment->update(['status' => Payment::STATUS_EXPIRED]);
                    }

                    return [
                        'status_code' => 422,
                        'message' => 'Transaksi pembayaran sudah kadaluarsa. Silakan buat kode pembayaran baru.',
                        'payment' => $payment->fresh('booking.servicePackage'),
                        'booking' => $booking->fresh('servicePackage'),
                    ];
                }

                if ($paidAmount === null || $paidAmount !== (int) $payment->amount) {
                    return [
                        'status_code' => 422,
                        'message' => 'Nominal pembayaran tidak sesuai dengan total tagihan.',
                        'payment' => $payment->load('booking.servicePackage'),
                        'booking' => $booking->load('servicePackage'),
                    ];
                }

                $updatePayload = [
                    'status' => Payment::STATUS_PAID,
                    'invoice_number' => $payment->invoice_number ?? Payment::generateInvoiceNumber($booking->id),
                    'paid_at' => Carbon::now('Asia/Jakarta'),
                    'external_reference' => $externalReference ?? $payment->external_reference,
                ];
                if ($resolvedChannel !== null && $payment->method === Payment::METHOD_SNAP) {
                    $updatePayload['channel'] = $resolvedChannel;
                }
                $payment->update($updatePayload);

                if ($booking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN) {
                    $booking->update([
                        'status' => Booking::STATUS_MENCARI_MITRA,
                        'escrow_status' => Booking::ESCROW_HELD,
                    ]);
                } elseif ($booking->escrow_status === Booking::ESCROW_NONE) {
                    $booking->update([
                        'escrow_status' => Booking::ESCROW_HELD,
                    ]);
                }

                return [
                    'status_code' => 200,
                    'message' => 'Pembayaran berhasil diverifikasi.',
                    'payment' => $payment->fresh('booking.servicePackage'),
                    'booking' => $booking->fresh('servicePackage'),
                ];
            }

            $payment->update([
                'status' => $incomingStatus,
                'external_reference' => $externalReference ?? $payment->external_reference,
            ]);

            return [
                'status_code' => 200,
                'message' => $incomingStatus === Payment::STATUS_EXPIRED
                    ? 'Transaksi pembayaran ditandai kadaluarsa.'
                    : 'Transaksi pembayaran gagal.',
                'payment' => $payment->fresh('booking.servicePackage'),
                'booking' => $booking->fresh('servicePackage'),
            ];
        });
    }
}
