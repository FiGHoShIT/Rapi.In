<?php

namespace Database\Seeders;

use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use Illuminate\Database\Seeder;

class ServiceCatalogSeeder extends Seeder
{
    /**
     * Seed the service packages and add-ons catalog.
     */
    public function run(): void
    {
        $packages = [
            [
                'slug' => 'express-kos',
                'name' => 'Express Kos',
                'badge' => 'Favorit Mahasiswa',
                'description' => 'Pembersihan cepat kamar kos, sapu, pel, & rapikan kasur.',
                'base_price' => 70000,
                'price_per_room' => 20000,
                'price_per_sqm' => 2000,
                'standard_sqm' => 15,
                'estimated_duration' => '~60-90 Menit',
                'is_active' => true,
            ],
            [
                'slug' => 'reguler',
                'name' => 'Reguler',
                'badge' => 'Rumah & Apartemen',
                'description' => 'Pembersihan menyeluruh ruang tamu, kamar tidur, dapur, & kamar mandi.',
                'base_price' => 120000,
                'price_per_room' => 25000,
                'price_per_sqm' => 2500,
                'standard_sqm' => 30,
                'estimated_duration' => '~2-3 Jam',
                'is_active' => true,
            ],
            [
                'slug' => 'deep-cleaning',
                'name' => 'Deep Cleaning',
                'badge' => 'Pembersihan Ekstra',
                'description' => 'Pembersihan mendalam kerak kamar mandi, kolong furnitur, & sterilisasi.',
                'base_price' => 200000,
                'price_per_room' => 35000,
                'price_per_sqm' => 3500,
                'standard_sqm' => 30,
                'estimated_duration' => '~3-5 Jam',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            ServicePackage::updateOrCreate(
                ['slug' => $package['slug']],
                $package
            );
        }

        $addons = [
            [
                'slug' => 'cuci-piring-alat-dapur',
                'name' => 'Cuci Piring & Alat Dapur',
                'price' => 20000,
                'is_eco' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'setrika-pakaian',
                'name' => 'Setrika Pakaian (per jam)',
                'price' => 30000,
                'is_eco' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'pembersihan-kaca-jendela',
                'name' => 'Pembersihan Kaca & Jendela',
                'price' => 25000,
                'is_eco' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'sterilisasi-disinfektan',
                'name' => 'Sterilisasi Disinfektan',
                'price' => 35000,
                'is_eco' => true,
                'is_active' => true,
            ],
        ];

        foreach ($addons as $addon) {
            ServiceAddon::updateOrCreate(
                ['slug' => $addon['slug']],
                $addon
            );
        }
    }
}
