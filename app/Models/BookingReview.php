<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

#[Fillable([
    'booking_id',
    'reviewer_id',
    'reviewee_id',
    'direction',
    'rating',
    'comment',
    'photo_path',
    'behavior_tags',
    'is_problematic',
])]
class BookingReview extends Model
{
    public const DIRECTION_CUSTOMER_TO_MITRA = 'customer_to_mitra';

    public const DIRECTION_MITRA_TO_CUSTOMER = 'mitra_to_customer';

    protected $table = 'booking_reviews';

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'photo_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'behavior_tags' => 'array',
            'is_problematic' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewee_id');
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ($this->photo_path && $this->id)
                ? URL::temporarySignedRoute(
                    'media.review',
                    now()->addMinutes(30),
                    ['review' => $this->id],
                    false
                )
                : null
        );
    }
}
