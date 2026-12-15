<?php

namespace Database\Seeders;

use App\Models\MitraVerification;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ServiceCatalogSeeder::class,
        ]);

        // Never seed predictable demo accounts in production (SEC-14)
        if (app()->environment('production')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'phone' => '081200000001',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        $verifiedMitra = User::firstOrCreate(
            ['email' => 'mitra@rapi.in'],
            [
                'name' => 'Rina Mitra Terverifikasi',
                'phone' => '081234567899',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_MITRA,
                'is_online' => false,
            ]
        );

        MitraVerification::updateOrCreate(
            ['user_id' => $verifiedMitra->id],
            [
                'ktp_path' => 'verifications/demo-ktp.jpg',
                'skck_path' => 'verifications/demo-skck.jpg',
                'status' => MitraVerification::STATUS_APPROVED,
                'rejection_reason' => null,
                'verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@rapi.in'],
            [
                'name' => 'Admin Rapi.in',
                'phone' => '081100000001',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
