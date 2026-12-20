<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReorderBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $otherCustomer;

    private User $mitra;

    private ServicePackage $package;

    private ServiceAddon $addon;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);

        $this->customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti.reorder@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->otherCustomer = User::create([
            'name' => 'Andi Pelanggan',
            'email' => 'andi.reorder@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->mitra = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'rahmawati.mitra@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
        ]);

        $this->package = ServicePackage::where('slug', 'reguler')->firstOrFail();
        $this->addon = ServiceAddon::where('slug', 'cuci-piring-alat-dapur')->firstOrFail();
    }

    public function test_customer_can_fetch_own_booking_history_with_mitra_and_package_and_filter_by_status(): void
    {
        $completed = Booking::create([
            'booking_code' => 'RPI-20261201-0019',
            'customer_id' => $this->customer->id,
            'mitra_id' => $this->mitra->id,
            'preferred_mitra_id' => null,
            'service_package_id' => $this->package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$this->addon->id],
            'scheduled_date' => '2026-12-01',
            'scheduled_time' => '10:00',
            'latitude' => -6.2088123,
            'longitude' => 106.8456789,
            'address' => 'Jl. Sudirman No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Apartemen Taman Sari Unit 4B',
            'total_price' => 202500,
            'status' => Booking::STATUS_SELESAI,
        ]);

        $ongoing = Booking::create([
            'booking_code' => 'RPI-20261203-0042',
            'customer_id' => $this->customer->id,
            'mitra_id' => $this->mitra->id,
            'preferred_mitra_id' => $this->mitra->id,
            'service_package_id' => $this->package->id,
            'room_count' => 1,
            'area_sqm' => 30,
            'addon_ids' => [],
            'scheduled_date' => '2026-12-04',
            'scheduled_time' => '13:00',
            'latitude' => -6.2100000,
            'longitude' => 106.8500000,
            'address' => 'Jl. Karet Pedurenan No. 12, Setiabudi',
            'address_notes' => 'Pagar biru lantai 2',
            'total_price' => 120000,
            'status' => Booking::STATUS_DALAM_PERJALANAN,
        ]);

        // Booking owned by another customer must never appear
        Booking::create([
            'booking_code' => 'RPI-20261202-9999',
            'customer_id' => $this->otherCustomer->id,
            'mitra_id' => $this->mitra->id,
            'service_package_id' => $this->package->id,
            'room_count' => 1,
            'area_sqm' => 30,
            'addon_ids' => [],
            'scheduled_date' => '2026-12-02',
            'scheduled_time' => '10:00',
            'latitude' => -6.2000,
            'longitude' => 106.8000,
            'address' => 'Jl. Rahasia Orang Lain No. 99',
            'address_notes' => 'Bukan milik Siti',
            'total_price' => 120000,
            'status' => Booking::STATUS_SELESAI,
        ]);

        Sanctum::actingAs($this->customer);

        // All bookings of Siti (2 items)
        $allRes = $this->getJson('/api/bookings/history');
        $allRes->assertStatus(200)
            ->assertJsonCount(2, 'bookings')
            ->assertJsonMissing(['booking_code' => 'RPI-20261202-9999']);

        // Filter selesai
        $selesaiRes = $this->getJson('/api/bookings/history?status=selesai');
        $selesaiRes->assertStatus(200)
            ->assertJsonCount(1, 'bookings')
            ->assertJsonPath('bookings.0.id', $completed->id)
            ->assertJsonPath('bookings.0.booking_code', 'RPI-20261201-0019')
            ->assertJsonPath('bookings.0.mitra.name', 'Siti Rahmawati')
            ->assertJsonPath('bookings.0.service_package.slug', 'reguler');

        // Filter berjalan
        $berjalanRes = $this->getJson('/api/bookings/history?status=berjalan');
        $berjalanRes->assertStatus(200)
            ->assertJsonCount(1, 'bookings')
            ->assertJsonPath('bookings.0.id', $ongoing->id)
            ->assertJsonPath('bookings.0.preferred_mitra.id', $this->mitra->id);
    }

    public function test_reorder_booking_saves_valid_preferred_mitra_id_and_recalculates_total_price(): void
    {
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');

        Sanctum::actingAs($this->customer);

        $response = $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$this->addon->id],
            'scheduled_date' => $tomorrow,
            'scheduled_time' => '10:00',
            'latitude' => -6.2088123,
            'longitude' => 106.8456789,
            'address' => 'Jl. Sudirman No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Apartemen Taman Sari Unit 4B',
            'preferred_mitra_id' => $this->mitra->id,
            'total_price' => 5000, // tampered price must be ignored
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('booking.preferred_mitra_id', $this->mitra->id)
            ->assertJsonPath('booking.preferred_mitra.name', 'Siti Rahmawati')
            ->assertJsonPath('booking.total_price', 202500)
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_PEMBAYARAN);

        $this->assertDatabaseHas('bookings', [
            'id' => $response->json('booking.id'),
            'customer_id' => $this->customer->id,
            'preferred_mitra_id' => $this->mitra->id,
            'total_price' => 202500,
        ]);
    }

    public function test_reorder_booking_still_rejects_past_schedule(): void
    {
        Sanctum::actingAs($this->customer);

        Carbon::setTestNow(Carbon::create(2026, 12, 3, 14, 0, 0, 'Asia/Jakarta'));

        try {
            $this->postJson('/api/bookings', [
                'package_slug' => 'reguler',
                'room_count' => 2,
                'area_sqm' => 45,
                'addon_ids' => [$this->addon->id],
                'scheduled_date' => '2026-12-03',
                'scheduled_time' => '10:00',
                'latitude' => -6.2088123,
                'longitude' => 106.8456789,
                'address' => 'Jl. Sudirman No. 12, Setiabudi, Jakarta Selatan',
                'address_notes' => 'Apartemen Taman Sari Unit 4B',
                'preferred_mitra_id' => $this->mitra->id,
            ])->assertStatus(422)
                ->assertJsonValidationErrors(['scheduled_time'])
                ->assertJsonPath('errors.scheduled_time.0', 'Tanggal atau jam kedatangan sudah terlewat.');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_booking_rejects_preferred_mitra_id_when_user_is_not_mitra_role(): void
    {
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');

        Sanctum::actingAs($this->customer);

        // Passing another customer's ID as preferred_mitra_id must fail with 422
        $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 30,
            'scheduled_date' => $tomorrow,
            'scheduled_time' => '10:00',
            'latitude' => -6.2088123,
            'longitude' => 106.8456789,
            'address' => 'Jl. Sudirman No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Unit 4B',
            'preferred_mitra_id' => $this->otherCustomer->id,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['preferred_mitra_id']);
    }

    public function test_customer_riwayat_and_pesan_pages_render_successfully(): void
    {
        $this->get('/customer/riwayat')
            ->assertStatus(200)
            ->assertSee('Riwayat Pesanan')
            ->assertSee('Semua')
            ->assertSee('Selesai')
            ->assertSee('Berjalan')
            ->assertSee('Pesan Lagi')
            ->assertSee('/api/bookings/history');

        $this->get('/customer/pesan')
            ->assertStatus(200)
            ->assertSee('Preferensi Clean Hero')
            ->assertSee('Lepas Preferensi')
            ->assertSee('rapiin_reorder_draft');
    }
}
