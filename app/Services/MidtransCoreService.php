<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransCoreService
{
    public function isConfiguredDriver(): bool
    {
        return strtolower((string) config('services.payment.driver', 'sandbox')) === 'midtrans';
    }

    public function isEnabled(): bool
    {
        return $this->isConfiguredDriver()
            && $this->serverKey() !== '';
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key', ''));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key', ''));
    }

    public function notificationUrl(): ?string
    {
        $appUrl = rtrim((string) config('app.url', ''), '/');
        if ($appUrl === '' || ! str_starts_with(strtolower($appUrl), 'https://')) {
            return null;
        }

        $host = strtolower((string) parse_url($appUrl, PHP_URL_HOST));
        if ($host === '' || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return null;
        }

        return $appUrl.'/api/payments/webhook';
    }

    public function baseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    public function snapJsUrl(): string
    {
        return $this->snapBaseUrl().'/snap/snap.js';
    }

    /**
     * Create a Midtrans Snap Checkout transaction (/snap/v1/transactions) returning official popup token & redirect_url.
     *
     * @return array{
     *     token: string,
     *     redirect_url: string,
     *     expired_at: Carbon,
     *     raw: array<string, mixed>
     * }
     */
    public function createSnapTransaction(Booking $booking, string $paymentCode): array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi pada server.');
        }

        $booking->loadMissing(['customer', 'servicePackage']);
        $amount = (int) $booking->total_price;
        $appUrl = rtrim((string) config('app.url', 'https://rapi-in.biz.id'), '/');

        $payload = [
            'transaction_details' => [
                'order_id' => $paymentCode,
                'gross_amount' => $amount,
            ],
            'item_details' => [
                [
                    'id' => (string) ($booking->servicePackage?->slug ?? 'rapiin-service'),
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => mb_substr(
                        sprintf('Rapi.in %s (%s)', $booking->servicePackage?->name ?? 'Cleaning', $booking->booking_code),
                        0,
                        50
                    ),
                ],
            ],
            'customer_details' => [
                'first_name' => mb_substr((string) ($booking->customer?->name ?? 'Pelanggan Rapi.in'), 0, 50),
                'email' => $booking->customer?->email ?: 'pelanggan@rapi.in',
                'phone' => $booking->customer?->phone ?: '081200000000',
            ],
            'expiry' => [
                'duration' => 15,
                'unit' => 'minutes',
            ],
            'callbacks' => [
                'finish' => $appUrl.'/customer/invoice/'.$booking->id,
            ],
        ];

        $request = Http::timeout(15)
            ->acceptJson()
            ->withBasicAuth($serverKey, '');

        $notifyUrl = $this->notificationUrl();
        if ($notifyUrl !== null) {
            $request = $request->withHeaders([
                'X-Append-Notification' => $notifyUrl,
            ]);
        }

        $response = $request->post($this->snapBaseUrl().'/snap/v1/transactions', $payload);
        $data = $response->json();

        if (! is_array($data)) {
            Log::error('Midtrans Snap API returned non-JSON response', [
                'http_status' => $response->status(),
                'payment_code' => $paymentCode,
            ]);
            throw new RuntimeException('Gagal menghubungi server Midtrans Snap. Silakan coba lagi.');
        }

        if (! $response->successful() || empty($data['token'])) {
            $errors = $data['error_messages'] ?? [];
            $msg = is_array($errors) && $errors !== []
                ? implode(', ', array_map('strval', $errors))
                : (string) ($data['status_message'] ?? 'Transaksi ditolak oleh Midtrans Snap.');

            Log::warning('Midtrans Snap transaction rejected', [
                'http_status' => $response->status(),
                'message' => $msg,
                'payment_code' => $paymentCode,
                'is_production' => $this->isProduction(),
            ]);

            if ($response->status() === 401) {
                $modeLabel = $this->isProduction() ? 'Production' : 'Sandbox';
                throw new RuntimeException("Kunci API Midtrans tidak valid untuk mode {$modeLabel}. Pastikan MIDTRANS_SERVER_KEY sesuai di Dashboard Midtrans.");
            }

            if (str_contains(strtolower($msg), 'not activated') || str_contains(strtolower($msg), 'no payment')) {
                throw new RuntimeException('Belum ada metode pembayaran yang aktif pada akun Midtrans Production Anda. Aktifkan QRIS/VA di Midtrans Dashboard terlebih dahulu.');
            }

            throw new RuntimeException('Midtrans: '.$msg);
        }

        return [
            'token' => (string) $data['token'],
            'redirect_url' => (string) ($data['redirect_url'] ?? ($this->snapBaseUrl().'/snap/v4/redirection/'.$data['token'])),
            'expired_at' => Carbon::now('Asia/Jakarta')->addMinutes(15),
            'raw' => $data,
        ];
    }

    /**
     * Resolve a clean human-readable payment channel from Midtrans notification/status payload.
     *
     * @param  array<string, mixed>  $payload
     */
    public function resolveChannelLabel(array $payload): ?string
    {
        $type = strtolower((string) ($payload['payment_type'] ?? ''));
        if ($type === '') {
            return null;
        }

        return match ($type) {
            'qris' => 'QRIS',
            'gopay' => 'GoPay / QRIS',
            'shopeepay' => 'ShopeePay',
            'echannel' => 'Mandiri Bill',
            'credit_card' => 'Kartu Kredit/Debit',
            'cstore' => strtoupper((string) ($payload['store'] ?? 'Minimarket')),
            'bank_transfer' => ! empty($payload['va_numbers'][0]['bank'])
                ? strtoupper((string) $payload['va_numbers'][0]['bank']).' VA'
                : (! empty($payload['permata_va_number']) ? 'Permata VA' : 'Virtual Account'),
            default => strtoupper(str_replace('_', ' ', $type)),
        };
    }

    /**
     * Charge a QRIS or Virtual Account transaction via Midtrans Core API (/v2/charge).
     *
     * @return array{
     *     va_number: ?string,
     *     qris_payload: ?string,
     *     external_reference: ?string,
     *     expired_at: Carbon,
     *     raw: array<string, mixed>
     * }
     */
    public function charge(Booking $booking, string $paymentCode, string $method, ?string $bank): array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi pada file .env.');
        }

        $booking->loadMissing(['customer', 'servicePackage']);
        $amount = (int) $booking->total_price;

        $payload = [
            'transaction_details' => [
                'order_id' => $paymentCode,
                'gross_amount' => $amount,
            ],
            'item_details' => [
                [
                    'id' => (string) ($booking->servicePackage?->slug ?? 'rapiin-service'),
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => mb_substr(
                        sprintf('Rapi.in %s (%s)', $booking->servicePackage?->name ?? 'Cleaning', $booking->booking_code),
                        0,
                        50
                    ),
                ],
            ],
            'customer_details' => [
                'first_name' => mb_substr((string) ($booking->customer?->name ?? 'Pelanggan Rapi.in'), 0, 50),
                'email' => $booking->customer?->email ?: 'pelanggan@rapi.in',
                'phone' => $booking->customer?->phone ?: '081200000000',
            ],
            'custom_expiry' => [
                'expiry_duration' => 15,
                'unit' => 'minute',
            ],
        ];

        if ($method === Payment::METHOD_QRIS) {
            $payload['payment_type'] = 'qris';
            $acquirer = trim((string) config('services.midtrans.qris_acquirer', 'gopay'));
            if ($acquirer !== '') {
                $payload['qris'] = ['acquirer' => $acquirer];
            }
        } elseif ($bank === 'Mandiri') {
            $payload['payment_type'] = 'echannel';
            $payload['echannel'] = [
                'bill_info1' => 'Pembayaran Rapi.in',
                'bill_info2' => mb_substr((string) $booking->booking_code, 0, 30),
            ];
        } else {
            $payload['payment_type'] = 'bank_transfer';
            $payload['bank_transfer'] = [
                'bank' => strtolower((string) ($bank ?: 'bca')),
            ];
        }

        $request = Http::timeout(15)
            ->acceptJson()
            ->withBasicAuth($serverKey, '');

        $notifyUrl = $this->notificationUrl();
        if ($notifyUrl !== null) {
            $request = $request->withHeaders([
                'X-Append-Notification' => $notifyUrl,
            ]);
        }

        $response = $request->post($this->baseUrl().'/v2/charge', $payload);

        $data = $response->json();
        if (! is_array($data)) {
            Log::error('Midtrans Core API returned non-JSON response', [
                'http_status' => $response->status(),
                'payment_code' => $paymentCode,
            ]);
            throw new RuntimeException('Gagal menghubungi server Midtrans. Silakan coba lagi.');
        }

        $statusCode = (string) ($data['status_code'] ?? (string) $response->status());
        if (! $response->successful() || ! in_array($statusCode, ['200', '201'], true)) {
            $msg = (string) ($data['status_message'] ?? 'Transaksi ditolak oleh Midtrans.');
            Log::warning('Midtrans Core API charge rejected', [
                'http_status' => $response->status(),
                'status_code' => $statusCode,
                'status_message' => $msg,
                'payment_code' => $paymentCode,
                'is_production' => $this->isProduction(),
            ]);

            if ($response->status() === 401 || $statusCode === '401') {
                $modeLabel = $this->isProduction() ? 'Production' : 'Sandbox';
                throw new RuntimeException("Kunci API Midtrans tidak valid untuk mode {$modeLabel}. Pastikan MIDTRANS_SERVER_KEY sesuai dengan mode {$modeLabel} di Dashboard Midtrans.");
            }

            if ($statusCode === '402' || str_contains(strtolower($msg), 'not activated')) {
                throw new RuntimeException('Metode pembayaran ini belum diaktifkan pada akun Midtrans Anda. Silakan pilih metode lain atau aktifkan channel di Dashboard Midtrans.');
            }

            throw new RuntimeException('Midtrans: '.$msg);
        }

        $vaNumber = null;
        $qrisPayload = null;

        if ($method === Payment::METHOD_QRIS) {
            $qrUrl = null;
            if (! empty($data['actions']) && is_array($data['actions'])) {
                foreach ($data['actions'] as $action) {
                    if (
                        is_array($action)
                        && in_array($action['name'] ?? '', ['generate-qr-code', 'generate-qr-code-v2'], true)
                        && ! empty($action['url'])
                    ) {
                        $qrUrl = (string) $action['url'];
                        if (($action['name'] ?? '') === 'generate-qr-code') {
                            break;
                        }
                    }
                }
            }
            $qrisPayload = $qrUrl ?: (isset($data['qr_string']) ? (string) $data['qr_string'] : null);
        } elseif ($bank === 'Mandiri') {
            $billerCode = trim((string) ($data['biller_code'] ?? ''));
            $billKey = trim((string) ($data['bill_key'] ?? ''));
            if ($billerCode !== '' && $billKey !== '') {
                $vaNumber = $billerCode.' - '.$billKey;
            } elseif ($billKey !== '') {
                $vaNumber = $billKey;
            }
        } else {
            if (! empty($data['va_numbers'][0]['va_number'])) {
                $vaNumber = (string) $data['va_numbers'][0]['va_number'];
            } elseif (! empty($data['permata_va_number'])) {
                $vaNumber = (string) $data['permata_va_number'];
            }
        }

        $expiredAt = Carbon::now('Asia/Jakarta')->addMinutes(15);
        if (! empty($data['expiry_time'])) {
            try {
                $expiredAt = Carbon::parse((string) $data['expiry_time'], 'Asia/Jakarta');
            } catch (\Throwable) {
                // Keep default 15 minutes
            }
        }

        return [
            'va_number' => $vaNumber,
            'qris_payload' => $qrisPayload,
            'external_reference' => isset($data['transaction_id']) ? (string) $data['transaction_id'] : null,
            'expired_at' => $expiredAt,
            'raw' => $data,
        ];
    }

    /**
     * Actively fetch live transaction status from Midtrans (/v2/{order_id}/status).
     *
     * @return array{
     *     mapped_status: string,
     *     gross_amount: ?int,
     *     transaction_id: ?string,
     *     raw: array<string, mixed>
     * }|null
     */
    public function fetchStatus(string $paymentCode): ?array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withBasicAuth($serverKey, '')
                ->get($this->baseUrl().'/v2/'.urlencode($paymentCode).'/status');

            $data = $response->json();
            if (! $response->successful() || ! is_array($data)) {
                return null;
            }

            $txStatus = strtolower((string) ($data['transaction_status'] ?? ''));
            if ($txStatus === '') {
                return null;
            }

            $fraudStatus = isset($data['fraud_status']) ? strtolower((string) $data['fraud_status']) : null;
            $grossAmount = isset($data['gross_amount']) ? (int) round((float) $data['gross_amount']) : null;

            return [
                'mapped_status' => $this->mapTransactionStatus($txStatus, $fraudStatus),
                'gross_amount' => $grossAmount,
                'transaction_id' => isset($data['transaction_id']) ? (string) $data['transaction_id'] : null,
                'channel_label' => $this->resolveChannelLabel($data),
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::warning('Midtrans status poll failed: '.$e->getMessage(), [
                'payment_code' => $paymentCode,
            ]);

            return null;
        }
    }

    /**
     * Verify Midtrans HTTP webhook notification signature (SHA-512).
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyNotificationSignature(array $payload): bool
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, strtolower($signatureKey));
    }

    /**
     * Map Midtrans transaction_status + fraud_status to Rapi.in Payment status.
     */
    public function mapTransactionStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        $tx = strtolower($transactionStatus);
        $fraud = $fraudStatus !== null ? strtolower($fraudStatus) : null;

        if ($tx === 'settlement') {
            return Payment::STATUS_PAID;
        }

        if ($tx === 'capture') {
            return ($fraud === null || $fraud === 'accept')
                ? Payment::STATUS_PAID
                : Payment::STATUS_PENDING;
        }

        if ($tx === 'expire') {
            return Payment::STATUS_EXPIRED;
        }

        if (in_array($tx, ['cancel', 'deny', 'failure'], true)) {
            return Payment::STATUS_FAILED;
        }

        return Payment::STATUS_PENDING;
    }
}
