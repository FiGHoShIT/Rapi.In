<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Services\ServicePricingCalculator;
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
    public function calculate(Request $request, ServicePricingCalculator $calculator): JsonResponse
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
        $calc = $calculator->calculate($package, $roomCount, $areaSqm, $validated['addon_ids'] ?? []);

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
                'addon_ids' => $calc['addon_ids'],
            ],
            'breakdown' => $calc['breakdown'],
            'total_price' => $calc['total_price'],
        ]);
    }
}
