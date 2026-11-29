<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceCatalogController extends Controller
{
    /**
     * Return all active service packages and add-ons.
     */
    public function index(): JsonResponse
    {
        $packages = ServicePackage::active()
            ->orderBy('id')
            ->get();

        $addons = ServiceAddon::active()
            ->orderBy('id')
            ->get();

        return response()->json([
            'packages' => $packages,
            'addons' => $addons,
        ]);
    }

    /**
     * Calculate dynamic service price breakdown and total price on the server.
     */
    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'package_slug' => [
                    'required',
                    'string',
                    Rule::exists('service_packages', 'slug')->where('is_active', true),
                ],
                'room_count' => ['required', 'integer', 'min:1', 'max:50'],
                'area_sqm' => ['required', 'integer', 'min:10', 'max:1000'],
                'addon_ids' => ['sometimes', 'nullable', 'array'],
                'addon_ids.*' => [
                    'integer',
                    Rule::exists('service_addons', 'id')->where('is_active', true),
                ],
            ],
            [
                'package_slug.required' => 'Paket layanan wajib dipilih.',
                'package_slug.exists' => 'Paket layanan tidak ditemukan atau tidak aktif.',
                'room_count.required' => 'Jumlah kamar wajib diisi.',
                'room_count.integer' => 'Jumlah kamar harus berupa angka bulat.',
                'room_count.min' => 'Jumlah kamar minimal 1.',
                'area_sqm.required' => 'Luas ruangan wajib diisi.',
                'area_sqm.integer' => 'Luas ruangan harus berupa angka bulat.',
                'area_sqm.min' => 'Luas ruangan minimal 10 m².',
                'addon_ids.array' => 'Format layanan tambahan tidak valid.',
                'addon_ids.*.exists' => 'Salah satu layanan tambahan tidak ditemukan atau tidak aktif.',
            ]
        );

        $package = ServicePackage::active()
            ->where('slug', $validated['package_slug'])
            ->firstOrFail();

        $roomCount = (int) $validated['room_count'];
        $areaSqm = (int) $validated['area_sqm'];
        $addonIds = array_values(array_unique(array_map('intval', $validated['addon_ids'] ?? [])));

        $extraRooms = max(0, $roomCount - 1);
        $extraRoomsCost = $extraRooms * $package->price_per_room;

        $extraSqm = max(0, $areaSqm - $package->standard_sqm);
        $extraSqmCost = $extraSqm * $package->price_per_sqm;

        $selectedAddons = $addonIds !== []
            ? ServiceAddon::active()->whereIn('id', $addonIds)->orderBy('id')->get()
            : collect();

        $addonsCost = (int) $selectedAddons->sum('price');
        $totalPrice = $package->base_price + $extraRoomsCost + $extraSqmCost + $addonsCost;

        return response()->json([
            'package' => [
                'id' => $package->id,
                'slug' => $package->slug,
                'name' => $package->name,
                'badge' => $package->badge,
                'estimated_duration' => $package->estimated_duration,
            ],
            'input' => [
                'package_slug' => $package->slug,
                'room_count' => $roomCount,
                'area_sqm' => $areaSqm,
                'addon_ids' => $selectedAddons->pluck('id')->values()->all(),
            ],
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
        ]);
    }
}
