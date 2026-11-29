<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'name',
    'badge',
    'description',
    'base_price',
    'price_per_room',
    'price_per_sqm',
    'standard_sqm',
    'estimated_duration',
    'is_active',
])]
class ServicePackage extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'price_per_room' => 'integer',
            'price_per_sqm' => 'integer',
            'standard_sqm' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope query to only active packages.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
