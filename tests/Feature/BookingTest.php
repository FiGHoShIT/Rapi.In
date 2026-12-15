<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServiceAddon;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);
    }

    public function test_customer_can_create_valid_booking_with_coordinates_and_address_notes(): void
    {
        $customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti.booking@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $otherCustomer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi.booking@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $cuciPiring = ServiceAddon::where('slug', 'cuci-piring-alat-dapur')->firstOrFail();
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');

        Sanctum::actingAs($customer);

        // Reguler (120000) + 1 extra room (25000) + 15 extra sqm * 2500 (37500) + cuci piring (20000) = 202500
        $response = $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$cuciPiring->id],
            'scheduled_date' => $tomorrow,
            'scheduled_time' => '10:00',
            'latitude' => -6.2088123,
            'longitude' => 106.8456789,
            'address' => 'Jl. Karet Pedurenan No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Kos Lavender House Kamar 104 lantai 1 pagar hijau',
            'total_price' => 1000, // Attempted client tamper must be ignored by server
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_PEMBAYARAN)
            ->assertJsonPath('booking.total_price', 202500)
            ->assertJsonPath('booking.address_notes', 'Kos Lavender House Kamar 104 lantai 1 pagar hijau');

        $bookingId = $response->json('booking.id');
        $bookingCode = $response->json('booking.booking_code');
        $this->assertMatchesRegularExpression('/^RPI-\d{8}-[A-Z0-9]{4}$/', $bookingCode);

        $this->assertDatabaseHas('bookings', [
            'id' => $bookingId,
            'customer_id' => $customer->id,
            'booking_code' => $bookingCode,
            'scheduled_time' => '10:00',
            'address_notes' => 'Kos Lavender House Kamar 104 lantai 1 pagar hijau',
            'total_price' => 202500,
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);

        $saved = Booking::findOrFail($bookingId);
        $this->assertEqualsWithDelta(-6.2088123, $saved->latitude, 0.000001);
        $this->assertEqualsWithDelta(106.8456789, $saved->longitude, 0.000001);

        // Customer can view their bookings list & detail
        $this->getJson('/api/bookings')
            ->assertStatus(200)
            ->assertJsonCount(1, 'bookings')
            ->assertJsonPath('bookings.0.booking_code', $bookingCode);

        $this->getJson("/api/bookings/{$bookingId}")
            ->assertStatus(200)
            ->assertJsonPath('booking.booking_code', $bookingCode);

        // Another customer gets HTTP 403 on detail
        Sanctum::actingAs($otherCustomer);
        $this->getJson("/api/bookings/{$bookingId}")->assertStatus(403);
    }

    public function test_booking_is_rejected_when_scheduled_date_or_time_is_in_the_past(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan Telat',
            'email' => 'telat@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        Sanctum::actingAs($customer);

        // Freeze time to 14:00 WIB so 10:00 WIB today and yesterday are both in the past
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 14, 0, 0, 'Asia/Jakarta'));

        try {
            // Earlier time today
            $this->postJson('/api/bookings', [
                'package_slug' => 'express-kos',
                'room_count' => 1,
                'area_sqm' => 15,
                'scheduled_date' => '2026-11-30',
                'scheduled_time' => '10:00',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'address' => 'Jl. Sudirman No. 1, Jakarta',
                'address_notes' => 'Kamar 2A lantai 2',
            ])->assertStatus(422)
                ->assertJsonValidationErrors(['scheduled_time'])
                ->assertJsonPath('errors.scheduled_time.0', 'Tanggal atau jam kedatangan sudah terlewat.');

            // Yesterday date
            $this->postJson('/api/bookings', [
                'package_slug' => 'express-kos',
                'room_count' => 1,
                'area_sqm' => 15,
                'scheduled_date' => '2026-11-29',
                'scheduled_time' => '17:00',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'address' => 'Jl. Sudirman No. 1, Jakarta',
                'address_notes' => 'Kamar 2A lantai 2',
            ])->assertStatus(422)
                ->assertJsonValidationErrors(['scheduled_time']);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_booking_is_rejected_when_address_notes_or_coordinates_are_missing(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan Validasi',
            'email' => 'validasi@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');

        Sanctum::actingAs($customer);

        $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 30,
            'scheduled_date' => $tomorrow,
            'scheduled_time' => '10:00',
            'address' => 'Jl. Melati No. 5, Jakarta Selatan',
            // Missing latitude, longitude, address_notes
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['latitude', 'longitude', 'address_notes']);
    }

    public function test_mitra_and_guest_cannot_create_customer_booking(): void
    {
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');
        $payload = [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 30,
            'scheduled_date' => $tomorrow,
            'scheduled_time' => '10:00',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'address' => 'Jl. Melati No. 5, Jakarta Selatan',
            'address_notes' => 'Pagar putih sebelah warung',
        ];

        // Guest -> HTTP 401
        $this->postJson('/api/bookings', $payload)->assertStatus(401);

        // Mitra -> HTTP 403
        $mitra = User::create([
            'name' => 'Mitra Cleaner',
            'email' => 'mitra.booking@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
        ]);

        Sanctum::actingAs($mitra);
        $this->postJson('/api/bookings', $payload)->assertStatus(403);
    }

    public function test_customer_pesan_and_pembayaran_pages_render_successfully(): void
    {
        $this->get('/customer/pesan')
            ->assertStatus(200)
            ->assertSee('Jadwal &amp; Lokasi', false)
            ->assertSee('Gunakan Lokasi Saat Ini')
            ->assertSee('leaflet');

        $this->get('/customer/pembayaran/1')
            ->assertStatus(200)
            ->assertSee('Menunggu Pembayaran');
    }
}
