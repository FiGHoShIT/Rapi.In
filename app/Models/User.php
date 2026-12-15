<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'phone', 'password', 'role', 'is_online', 'latitude', 'longitude', 'location_updated_at', 'google_id', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_MITRA = 'mitra';
    public const ROLE_ADMIN = 'admin';

    /** @var list<string> */
    protected $appends = ['avatar_url'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_online' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'location_updated_at' => 'datetime',
        ];
    }

    /**
     * Get the mitra verification record associated with the user.
     */
    public function mitraVerification(): HasOne
    {
        return $this->hasOne(MitraVerification::class);
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(BookingReview::class, 'reviewee_id');
    }

    /**
     * Return 'unverified' if no verification record exists, otherwise the record's status.
     */
    protected function verificationStatus(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->mitraVerification?->status ?? MitraVerification::STATUS_UNVERIFIED,
        );
    }

    /**
     * Publicly accessible profile photo URL (uploaded local avatar or Google OAuth HTTPS avatar).
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                $raw = trim((string) ($this->attributes['avatar'] ?? ''));
                if ($raw === '') {
                    return null;
                }
                if (str_starts_with($raw, 'https://') || str_starts_with($raw, 'http://')) {
                    return $raw;
                }
                if (str_starts_with($raw, 'avatars/') && ! empty($this->attributes['id'])) {
                    return route('media.avatar', ['user' => $this->attributes['id']], false)
                        .'?v='.substr(md5($raw), 0, 10);
                }

                return null;
            },
        );
    }

    /**
     * Determine whether the user is an approved mitra.
     */
    public function isVerifiedMitra(): bool
    {
        return $this->role === self::ROLE_MITRA
            && $this->verification_status === MitraVerification::STATUS_APPROVED;
    }
}
