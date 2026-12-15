<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

#[Fillable(['user_id', 'ktp_path', 'skck_path', 'status', 'rejection_reason', 'verified_at'])]
class MitraVerification extends Model
{
    public const STATUS_UNVERIFIED = 'unverified';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'ktp_url',
        'skck_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    /**
     * The mitra user that owns this verification record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function ktpUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ($this->ktp_path && $this->id)
                ? URL::temporarySignedRoute(
                    'media.verification',
                    now()->addMinutes(30),
                    ['verification' => $this->id, 'type' => 'ktp'],
                    false
                )
                : null
        );
    }

    protected function skckUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ($this->skck_path && $this->id)
                ? URL::temporarySignedRoute(
                    'media.verification',
                    now()->addMinutes(30),
                    ['verification' => $this->id, 'type' => 'skck'],
                    false
                )
                : null
        );
    }
}
