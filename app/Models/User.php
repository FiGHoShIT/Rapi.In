<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'phone', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_MITRA = 'mitra';
    public const ROLE_ADMIN = 'admin';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the mitra verification record associated with the user.
     */
    public function mitraVerification(): HasOne
    {
        return $this->hasOne(MitraVerification::class);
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
     * Determine whether the user is an approved mitra.
     */
    public function isVerifiedMitra(): bool
    {
        return $this->role === self::ROLE_MITRA
            && $this->verification_status === MitraVerification::STATUS_APPROVED;
    }
}
