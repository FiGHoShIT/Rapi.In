<?php

namespace Tests\Feature;

use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);
    }

    public function test_services_endpoint_returns_three_active_packages_and_addons(): void
    {
        // Inactive entries should not appear in GET /api/services
        ServicePackage::create([
            'slug' => 'paket-nonaktif',
            'name' => 'Paket Nonaktif',
            'badge' => 'Nonaktif',
            'description' => 'Tidak aktif.',
            'base_price' => 50000,
            'price_per_room' => 10000,
            'price_per_sqm' => 1000,
            'standard_sqm' => 20,
            'estimated_duration' => '~1 Jam',
            'is_active' => false,
        ]);

        ServiceAddon::create([
            'slug' => 'addon-nonaktif',
            'name' => 'Addon Nonaktif',
            'price' => 15000,
            'is_eco' => false,
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'packages')
            ->assertJsonCount(4, 'addons')
            ->assertJsonPath('packages.0.slug', 'express-kos')
            ->assertJsonPath('packages.0.name', 'Express Kos')
            ->assertJsonPath('packages.1.slug', 'reguler')
            ->assertJsonPath('packages.1.name', 'Reguler')
            ->assertJsonPath('packages.2.slug', 'deep-cleaning')
            ->assertJsonPath('packages.2.name', 'Deep Cleaning')
            ->assertJsonFragment([
                'name' => 'Sterilisasi Disinfektan',
                'price' => 35000,
                'is_eco' => true,
            ]);
    }

    public function test_calculate_endpoint_computes_dynamic_pricing_accurately(): void
    {
        $cuciPiring = ServiceAddon::where('slug', 'cuci-piring-alat-dapur')->firstOrFail();
        $sterilisasi = ServiceAddon::where('slug', 'sterilisasi-disinfektan')->firstOrFail();
        $setrika = ServiceAddon::where('slug', 'setrika-pakaian')->firstOrFail();

        // Case 1: Reguler (base 120000, +1 extra room 25000, +15 extra sqm * 2500 = 37500, addons 20000 + 35000 = 55000)
        $regulerResponse = $this->postJson('/api/services/calculate', [
            'package_slug' => 'reguler',
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$cuciPiring->id, $sterilisasi->id],
        ]);

        $regulerResponse->assertStatus(200)
            ->assertJsonPath('breakdown.base_price', 120000)
            ->assertJsonPath('breakdown.extra_rooms', 1)
            ->assertJsonPath('breakdown.extra_rooms_cost', 25000)
            ->assertJsonPath('breakdown.extra_sqm', 15)
            ->assertJsonPath('breakdown.extra_sqm_cost', 37500)
            ->assertJsonPath('breakdown.addons_cost', 55000)
            ->assertJsonPath('total_price', 237500);

        // Case 2: Express Kos with area below standard_sqm (12 < 15) and 1 room -> no extra charges
        $expressResponse = $this->postJson('/api/services/calculate', [
            'package_slug' => 'express-kos',
            'room_count' => 1,
            'area_sqm' => 12,
        ]);

        $expressResponse->assertStatus(200)
            ->assertJsonPath('breakdown.base_price', 70000)
            ->assertJsonPath('breakdown.extra_rooms_cost', 0)
            ->assertJsonPath('breakdown.extra_sqm_cost', 0)
            ->assertJsonPath('breakdown.addons_cost', 0)
            ->assertJsonPath('total_price', 70000);

        // Case 3: Deep Cleaning (base 200000, +2 rooms 70000, +20 sqm 70000, Setrika 30000 = 370000)
        $deepResponse = $this->postJson('/api/services/calculate', [
            'package_slug' => 'deep-cleaning',
            'room_count' => 3,
            'area_sqm' => 50,
            'addon_ids' => [$setrika->id],
        ]);

        $deepResponse->assertStatus(200)
            ->assertJsonPath('breakdown.base_price', 200000)
            ->assertJsonPath('breakdown.extra_rooms_cost', 70000)
            ->assertJsonPath('breakdown.extra_sqm_cost', 70000)
            ->assertJsonPath('breakdown.addons_cost', 30000)
            ->assertJsonPath('total_price', 370000);
    }

    public function test_calculate_endpoint_rejects_invalid_inputs_with_422(): void
    {
        $this->postJson('/api/services/calculate', [
            'package_slug' => 'reguler',
            'room_count' => 0,
            'area_sqm' => 30,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['room_count']);

        $this->postJson('/api/services/calculate', [
            'package_slug' => 'paket-tidak-ada',
            'room_count' => 1,
            'area_sqm' => 30,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['package_slug']);

        $this->postJson('/api/services/calculate', [
            'package_slug' => 'express-kos',
            'room_count' => 1,
            'area_sqm' => 5,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['area_sqm']);

        $this->postJson('/api/services/calculate', [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 30,
            'addon_ids' => [999999],
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['addon_ids.0']);
    }

    public function test_customer_beranda_and_kalkulator_views_render_successfully(): void
    {
        $this->get('/customer/beranda')
            ->assertStatus(200)
            ->assertSee('/images/logo-rapiin.png')
            ->assertSee('Katalog Paket Layanan');

        $this->get('/customer/kalkulator?paket=express-kos')
            ->assertStatus(200)
            ->assertSee('Kalkulator Harga')
            ->assertSee('Estimasi Total Biaya')
            ->assertSee('Lanjut Pesan');
    }
}
