<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

#[Fillable([
    'booking_id',
    'mitra_id',
    'before_photo_path',
    'after_photo_path',
    'before_uploaded_at',
    'after_uploaded_at',
    'work_notes',
    'audit_status',
    'admin_audit_notes',
    'audited_at',
    'audited_by',
])]
class BookingEvidence extends Model
{
    public const AUDIT_PENDING = 'pending_audit';

    public const AUDIT_VERIFIED = 'verified';

    public const AUDIT_ISSUE = 'issue_reported';

    protected $table = 'booking_evidences';

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'before_photo_url',
        'after_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'before_uploaded_at' => 'datetime',
            'after_uploaded_at' => 'datetime',
            'audited_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'audited_by');
    }

    protected function beforePhotoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ($this->before_photo_path && $this->id)
                ? URL::temporarySignedRoute(
                    'media.evidence',
                    now()->addMinutes(30),
                    ['evidence' => $this->id, 'type' => 'before'],
                    false
                )
                : null
        );
    }

    protected function afterPhotoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ($this->after_photo_path && $this->id)
                ? URL::temporarySignedRoute(
                    'media.evidence',
                    now()->addMinutes(30),
                    ['evidence' => $this->id, 'type' => 'after'],
                    false
                )
                : null
        );
    }
}
