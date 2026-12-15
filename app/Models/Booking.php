<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable([
    'booking_code',
    'customer_id',
    'mitra_id',
    'preferred_mitra_id',
    'min_mitra_rating',
    'max_mitra_distance_km',
    'service_package_id',
    'room_count',
    'area_sqm',
    'addon_ids',
    'scheduled_date',
    'scheduled_time',
    'latitude',
    'longitude',
    'address',
    'address_notes',
    'total_price',
    'status',
    'escrow_status',
    'accepted_at',
    'en_route_at',
    'started_at',
    'mitra_finished_at',
    'customer_confirmed_at',
    'completed_at',
    'escrow_released_at',
    'disputed_at',
    'dispute_reason',
    'escrow_resolution_notes',
    'escrow_resolved_by',
])]
class Booking extends Model
{
    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const STATUS_MENCARI_MITRA = 'mencari_mitra';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DALAM_PERJALANAN = 'dalam_perjalanan';
    public const STATUS_DIKERJAKAN = 'dikerjakan';
    public const STATUS_MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const ESCROW_NONE = 'none';
    public const ESCROW_HELD = 'held';
    public const ESCROW_RELEASED = 'released';
    public const ESCROW_DISPUTED = 'disputed';
    public const ESCROW_REFUNDED = 'refunded';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'room_count' => 'integer',
            'area_sqm' => 'integer',
            'addon_ids' => 'array',
            'scheduled_date' => 'date:Y-m-d',
            'latitude' => 'float',
            'longitude' => 'float',
            'min_mitra_rating' => 'float',
            'max_mitra_distance_km' => 'float',
            'total_price' => 'integer',
            'accepted_at' => 'datetime',
            'en_route_at' => 'datetime',
            'started_at' => 'datetime',
            'mitra_finished_at' => 'datetime',
            'customer_confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'escrow_released_at' => 'datetime',
            'disputed_at' => 'datetime',
        ];
    }

    /**
     * Generate a unique booking code such as RPI-20261130-A1B2.
     */
    public static function generateBookingCode(): string
    {
        $datePrefix = Carbon::now('Asia/Jakarta')->format('Ymd');

        do {
            $suffix = strtoupper(Str::random(4));
            $code = sprintf('RPI-%s-%s', $datePrefix, $suffix);
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function preferredMitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'preferred_mitra_id');
    }

    public function escrowResolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escrow_resolved_by');
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class, 'service_package_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function evidence(): HasOne
    {
        return $this->hasOne(BookingEvidence::class)->latestOfMany();
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(BookingEvidence::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookingReview::class);
    }

    public function customerReview(): HasOne
    {
        return $this->hasOne(BookingReview::class)
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA);
    }

    public function mitraReview(): HasOne
    {
        return $this->hasOne(BookingReview::class)
            ->where('direction', BookingReview::DIRECTION_MITRA_TO_CUSTOMER);
    }

    public function rejectedByMitras(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'booking_mitra_rejections', 'booking_id', 'mitra_id')
            ->withTimestamps();
    }

    public static function allowedNextMitraStatus(string $currentStatus): ?string
    {
        return match ($currentStatus) {
            self::STATUS_DITERIMA => self::STATUS_DALAM_PERJALANAN,
            self::STATUS_DALAM_PERJALANAN => self::STATUS_DIKERJAKAN,
            self::STATUS_DIKERJAKAN => self::STATUS_MENUNGGU_KONFIRMASI,
            default => null,
        };
    }
}
