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
    public function isEnabled(): bool
    {
        return strtolower((string) config('services.payment.driver', 'sandbox')) === 'midtrans'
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

    public function baseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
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
            $payload['qris'] = ['acquirer' => 'gopay'];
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

        $response = Http::timeout(15)
            ->acceptJson()
            ->withBasicAuth($serverKey, '')
            ->post($this->baseUrl().'/v2/charge', $payload);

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
            ]);
            throw new RuntimeException('Midtrans: '.$msg);
        }

        $vaNumber = null;
        $qrisPayload = null;

        if ($method === Payment::METHOD_QRIS) {
            $qrUrl = null;
            if (! empty($data['actions']) && is_array($data['actions'])) {
                foreach ($data['actions'] as $action) {
                    if (is_array($action) && ($action['name'] ?? '') === 'generate-qr-code' && ! empty($action['url'])) {
                        $qrUrl = (string) $action['url'];
                        break;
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
