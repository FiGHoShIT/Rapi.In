<?php

namespace App\Services;

use App\Models\ServiceAddon;
use App\Models\ServicePackage;

class ServicePricingCalculator
{
    /**
     * Calculate authoritative server-side price breakdown for a service configuration.
     *
     * @param  array<int, int|string>  $addonIds
     * @return array{
     *     package: ServicePackage,
     *     addon_ids: array<int, int>,
     *     breakdown: array<string, mixed>,
     *     total_price: int
     * }
     */
    public function calculate(ServicePackage $package, int $roomCount, int $areaSqm, array $addonIds = []): array
    {
        $normalizedAddonIds = array_values(array_unique(array_map('intval', $addonIds)));

        $extraRooms = max(0, $roomCount - 1);
        $extraRoomsCost = $extraRooms * $package->price_per_room;

        $extraSqm = max(0, $areaSqm - $package->standard_sqm);
        $extraSqmCost = $extraSqm * $package->price_per_sqm;

        $selectedAddons = $normalizedAddonIds !== []
            ? ServiceAddon::active()->whereIn('id', $normalizedAddonIds)->orderBy('id')->get()
            : collect();

        $addonsCost = (int) $selectedAddons->sum('price');
        $totalPrice = $package->base_price + $extraRoomsCost + $extraSqmCost + $addonsCost;

        return [
            'package' => $package,
            'addon_ids' => $selectedAddons->pluck('id')->values()->all(),
            'breakdown' => [
                'base_price' => $package->base_price,
                'extra_rooms' => $extraRooms,
                'extra_rooms_cost' => $extraRoomsCost,
                'standard_sqm' => $package->standard_sqm,
                'extra_sqm' => $extraSqm,
                'extra_sqm_cost' => $extraSqmCost,
                'addons_cost' => $addonsCost,
                'selected_addons' => $selectedAddons->map(fn (ServiceAddon $addon) => [
                    'id' => $addon->id,
                    'slug' => $addon->slug,
                    'name' => $addon->name,
                    'price' => $addon->price,
                    'is_eco' => $addon->is_eco,
                ])->values()->all(),
            ],
            'total_price' => $totalPrice,
        ];
    }
}
