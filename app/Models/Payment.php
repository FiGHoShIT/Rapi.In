<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable([
    'booking_id',
    'payment_code',
    'invoice_number',
    'method',
    'channel',
    'va_number',
    'qris_payload',
    'amount',
    'status',
    'external_reference',
    'paid_at',
    'expired_at',
])]
class Payment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_FAILED = 'failed';

    public const METHOD_QRIS = 'qris';

    public const METHOD_VA = 'va';

    public const METHOD_SNAP = 'snap';

    public const VA_BANKS = [
        'BCA' => '8801',
        'BNI' => '8802',
        'BRI' => '8803',
        'Mandiri' => '8804',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'method_label',
        'qris_image_url',
        'snap_token',
        'snap_redirect_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    protected function methodLabel(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if ($this->method === self::METHOD_SNAP) {
                    return sprintf('%s (Midtrans)', $this->channel ?: 'Pembayaran Digital');
                }

                if ($this->method === self::METHOD_QRIS) {
                    return 'QRIS (Terverifikasi Otomatis)';
                }

                return sprintf('Virtual Account %s (Terverifikasi Otomatis)', $this->channel ?: 'BCA');
            }
        );
    }

    protected function snapToken(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if ($this->method !== self::METHOD_SNAP) {
                    return null;
                }

                $token = trim((string) ($this->external_reference ?? ''));

                return $token !== '' && ! str_starts_with($token, 'SBX-') ? $token : null;
            }
        );
    }

    protected function snapRedirectUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if ($this->method !== self::METHOD_SNAP) {
                    return null;
                }

                $url = trim((string) ($this->qris_payload ?? ''));
                if (
                    str_starts_with($url, 'https://app.midtrans.com/')
                    || str_starts_with($url, 'https://app.sandbox.midtrans.com/')
                ) {
                    return $url;
                }

                return null;
            }
        );
    }

    protected function qrisImageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                $payload = trim((string) ($this->qris_payload ?? ''));
                if ($payload === '') {
                    return null;
                }

                if (
                    str_starts_with($payload, 'https://api.sandbox.midtrans.com/')
                    || str_starts_with($payload, 'https://api.midtrans.com/')
                ) {
                    return $payload;
                }

                return null;
            }
        );
    }

    public static function generatePaymentCode(): string
    {
        $datePrefix = Carbon::now('Asia/Jakarta')->format('Ymd');

        do {
            $suffix = strtoupper(Str::random(6));
            $code = sprintf('PAY-%s-%s', $datePrefix, $suffix);
        } while (self::where('payment_code', $code)->exists());

        return $code;
    }

    public static function generateInvoiceNumber(int $bookingId): string
    {
        $datePrefix = Carbon::now('Asia/Jakarta')->format('Ymd');
        $candidate = sprintf('INV-%s-%04d', $datePrefix, $bookingId);

        if (! self::where('invoice_number', $candidate)->exists()) {
            return $candidate;
        }

        do {
            $suffix = strtoupper(Str::random(4));
            $code = sprintf('INV-%s-%s', $datePrefix, $suffix);
        } while (self::where('invoice_number', $code)->exists());

        return $code;
    }

    public static function generateVaNumber(string $bank, int $bookingId): string
    {
        $prefix = self::VA_BANKS[$bank] ?? '8801';
        $accountSuffix = str_pad((string) $bookingId, 8, '0', STR_PAD_LEFT);

        return sprintf('%s 0812 %s %s', $prefix, substr($accountSuffix, 0, 4), substr($accountSuffix, 4, 4));
    }

    public static function generateQrisPayload(Booking $booking, string $paymentCode): string
    {
        return sprintf(
            '00020101021226590014ID.CO.RAPIIN.WWW011893600503000008982452047349530336054%02d%d5802ID5907Rapi.in6007Jakarta62%s6304',
            strlen((string) $booking->total_price),
            $booking->total_price,
            $paymentCode
        );
    }

    public static function normalizeBank(?string $bank): string
    {
        $upper = strtoupper(trim((string) $bank));

        return match ($upper) {
            'BNI' => 'BNI',
            'BRI' => 'BRI',
            'MANDIRI' => 'Mandiri',
            default => 'BCA',
        };
    }
}
