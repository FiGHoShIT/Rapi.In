<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MitraVerification;
use App\Models\Payment;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private string $iphoneUa = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

    private function createServicePackage(): ServicePackage
    {
        return ServicePackage::create([
            'slug' => 'express-kos',
            'name' => 'Express Kos',
            'badge' => 'Favorit Mahasiswa',
            'description' => 'Pembersihan cepat kamar kos.',
            'base_price' => 70000,
            'price_per_room' => 20000,
            'price_per_sqm' => 2000,
            'standard_sqm' => 15,
            'estimated_duration' => '~60-90 Menit',
            'is_active' => true,
        ]);
    }

    private function createBooking(
        User $customer,
        ServicePackage $pkg,
        string $status,
        int $totalPrice,
        ?User $mitra = null
    ): Booking {
        return Booking::create([
            'booking_code' => Booking::generateBookingCode(),
            'customer_id' => $customer->id,
            'mitra_id' => $mitra?->id,
            'service_package_id' => $pkg->id,
            'room_count' => 1,
            'area_sqm' => 15,
            'addon_ids' => [],
            'scheduled_date' => now()->addDay()->format('Y-m-d'),
            'scheduled_time' => '10:00',
            'latitude' => 1.4800000,
            'longitude' => 102.1200000,
            'address' => 'Jl. Bathin Alam, Bengkalis',
            'address_notes' => 'Dekat gerbang kampus',
            'total_price' => $totalPrice,
            'status' => $status,
            'completed_at' => $status === Booking::STATUS_SELESAI ? now() : null,
        ]);
    }

    public function test_customer_can_view_profile_with_all_time_orders_and_update_biodata(): void
    {
        $pkg = $this->createServicePackage();
        $customer = User::factory()->create([
            'name' => 'Alya Customer',
            'email' => 'alya@rapi.in',
            'phone' => '081210000001',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $otherCustomer = User::factory()->create([
            'name' => 'Pelanggan Lain',
            'email' => 'lain@rapi.in',
            'phone' => '081210000099',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // 3 orders with mixed statuses (active, completed, cancelled) must all count in total_orders_all_time
        $this->createBooking($customer, $pkg, Booking::STATUS_MENUNGGU_PEMBAYARAN, 70000);
        $this->createBooking($customer, $pkg, Booking::STATUS_SELESAI, 120000);
        $this->createBooking($customer, $pkg, Booking::STATUS_DIBATALKAN, 70000);
        // Other customer's booking must NOT be counted
        $this->createBooking($otherCustomer, $pkg, Booking::STATUS_SELESAI, 200000);

        // Mobile view renders cleanly
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/customer/profil')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Total Pesanan All-Time');

        Sanctum::actingAs($customer);

        $this->getJson('/api/customer/profile')
            ->assertOk()
            ->assertJsonPath('user.id', $customer->id)
            ->assertJsonPath('user.name', 'Alya Customer')
            ->assertJsonPath('user.phone', '081210000001')
            ->assertJsonPath('user.email', 'alya@rapi.in')
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonPath('total_orders_all_time', 3)
            ->assertJsonPath('metrics.total_orders_all_time', 3);

        // Update biodata keeping own email (ignore self) and changing name/phone
        $this->patchJson('/api/customer/profile', [
            'name' => 'Alya Rahmawati',
            'email' => 'alya@rapi.in',
            'phone' => '081210000011',
        ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Alya Rahmawati')
            ->assertJsonPath('user.phone', '081210000011')
            ->assertJsonPath('total_orders_all_time', 3);

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Alya Rahmawati',
            'phone' => '081210000011',
            'email' => 'alya@rapi.in',
        ]);

        // Duplicate email belonging to another account must fail 422
        $this->patchJson('/api/customer/profile', [
            'name' => 'Alya Rahmawati',
            'email' => 'lain@rapi.in',
            'phone' => '081210000011',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_mitra_can_view_profile_with_all_time_orders_and_earnings_and_update_biodata(): void
    {
        $pkg = $this->createServicePackage();
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $mitra = User::factory()->create([
            'name' => 'Rina Mitra',
            'email' => 'rina.mitra@rapi.in',
            'phone' => '081320000001',
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $mitra->id,
            'ktp_path' => 'verifications/ktp-rina.jpg',
            'skck_path' => 'verifications/skck-rina.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        // 2 completed orders (Rp 100.000 + Rp 200.000 = Rp 300.000 gross => Rp 255.000 net at 85%)
        $completed1 = $this->createBooking($customer, $pkg, Booking::STATUS_SELESAI, 100000, $mitra);
        $completed2 = $this->createBooking($customer, $pkg, Booking::STATUS_SELESAI, 200000, $mitra);
        // 1 ongoing order (counted in total_orders_all_time = 3, NOT in completed earnings)
        $this->createBooking($customer, $pkg, Booking::STATUS_DIKERJAKAN, 70000, $mitra);

        Payment::create([
            'booking_id' => $completed1->id,
            'payment_code' => Payment::generatePaymentCode(),
            'invoice_number' => Payment::generateInvoiceNumber($completed1->id),
            'method' => Payment::METHOD_QRIS,
            'channel' => 'QRIS',
            'amount' => 100000,
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
            'expired_at' => now()->addMinutes(15),
        ]);

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/mitra/profil')
            ->assertOk()
            ->assertSee('Profil Clean Hero')
            ->assertSee('Total Pesanan All-Time')
            ->assertSee('Pendapatan')
            ->assertSee('Ringkasan Pendapatan Order Selesai');

        Sanctum::actingAs($mitra);

        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('user.id', $mitra->id)
            ->assertJsonPath('user.name', 'Rina Mitra')
            ->assertJsonPath('user.phone', '081320000001')
            ->assertJsonPath('user.email', 'rina.mitra@rapi.in')
            ->assertJsonPath('user.role', 'mitra')
            ->assertJsonPath('user.verification_status', 'approved')
            ->assertJsonPath('user.is_online', true)
            ->assertJsonPath('total_orders_all_time', 3)
            ->assertJsonPath('total_earnings', 255000)
            ->assertJsonPath('earnings.gross_earnings', 300000)
            ->assertJsonPath('earnings.completed_orders_count', 2)
            ->assertJsonCount(2, 'earnings.items');

        $this->patchJson('/api/mitra/profile', [
            'name' => 'Rina Sari Mitra',
            'email' => 'rina.mitra@rapi.in',
            'phone' => '081320000088',
        ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Rina Sari Mitra')
            ->assertJsonPath('user.phone', '081320000088')
            ->assertJsonPath('total_orders_all_time', 3)
            ->assertJsonPath('total_earnings', 255000);

        $this->assertDatabaseHas('users', [
            'id' => $mitra->id,
            'name' => 'Rina Sari Mitra',
            'phone' => '081320000088',
        ]);
    }

    public function test_unauthenticated_and_cross_role_access_to_profile_endpoints_are_rejected(): void
    {
        // Guest (unauthenticated) -> 401
        $this->getJson('/api/customer/profile')->assertStatus(401);
        $this->patchJson('/api/customer/profile', ['name' => 'Guest'])->assertStatus(401);
        $this->getJson('/api/mitra/profile')->assertStatus(401);
        $this->patchJson('/api/mitra/profile', ['name' => 'Guest'])->assertStatus(401);

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $mitra = User::factory()->create(['role' => User::ROLE_MITRA]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Customer cannot access Mitra profile -> 403
        Sanctum::actingAs($customer);
        $this->getJson('/api/mitra/profile')->assertStatus(403);
        $this->patchJson('/api/mitra/profile', ['name' => 'Hack'])->assertStatus(403);

        // Mitra cannot access Customer profile -> 403
        Sanctum::actingAs($mitra);
        $this->getJson('/api/customer/profile')->assertStatus(403);
        $this->patchJson('/api/customer/profile', ['name' => 'Hack'])->assertStatus(403);

        // Admin cannot access Customer or Mitra profile -> 403
        Sanctum::actingAs($admin);
        $this->getJson('/api/customer/profile')->assertStatus(403);
        $this->getJson('/api/mitra/profile')->assertStatus(403);
    }

    public function test_customer_and_mitra_can_upload_delete_and_publicly_view_profile_avatars(): void
    {
        Storage::fake('local');

        $customer = User::factory()->create([
            'name' => 'Figo Customer',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $mitra = User::factory()->create([
            'name' => 'Rina Cleaner',
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);
        MitraVerification::create([
            'user_id' => $mitra->id,
            'ktp_path' => 'verifications/ktp-test.jpg',
            'skck_path' => 'verifications/skck-test.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        // Guest cannot upload
        $this->postJson('/api/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('guest.jpg', 300, 300),
        ])->assertStatus(401);

        // Customer uploads avatar
        Sanctum::actingAs($customer);
        $custUpload = $this->post('/api/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('customer-face.jpg', 800, 800),
        ], ['Accept' => 'application/json'])
            ->assertOk();

        $custAvatarUrl = $custUpload->json('avatar_url');
        $this->assertNotEmpty($custAvatarUrl);
        $this->assertStringStartsWith('/media/avatars/'.$customer->id, $custAvatarUrl);
        $customer->refresh();
        $this->assertStringStartsWith('avatars/', (string) $customer->avatar);
        Storage::disk('local')->assertExists($customer->avatar);

        // Mitra uploads avatar
        Sanctum::actingAs($mitra);
        $mitraUpload = $this->post('/api/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('mitra-face.png', 900, 900),
        ], ['Accept' => 'application/json'])
            ->assertOk();

        $mitraAvatarUrl = $mitraUpload->json('avatar_url');
        $this->assertNotEmpty($mitraAvatarUrl);
        $mitra->refresh();
        $this->assertStringStartsWith('avatars/', (string) $mitra->avatar);
        Storage::disk('local')->assertExists($mitra->avatar);

        // Both avatars are publicly viewable via /media/avatars/{user}
        $this->get($custAvatarUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
        $this->get($mitraAvatarUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        // Customer sees Mitra avatar in directory & public profile
        Sanctum::actingAs($customer);
        $this->getJson('/api/mitras')
            ->assertOk()
            ->assertJsonPath('mitras.0.avatar_url', $mitraAvatarUrl);

        $this->getJson('/api/mitras/'.$mitra->id.'/public-profile')
            ->assertOk()
            ->assertJsonPath('mitra.avatar_url', $mitraAvatarUrl);

        // Verified Mitra sees Customer avatar in customer public profile
        Sanctum::actingAs($mitra);
        $this->getJson('/api/customers/'.$customer->id.'/public-profile')
            ->assertOk()
            ->assertJsonPath('customer.avatar_url', $custAvatarUrl);

        // Customer deletes avatar -> file deleted & /media/avatars returns 404
        $oldCustPath = $customer->avatar;
        Sanctum::actingAs($customer);
        $this->deleteJson('/api/profile/avatar')
            ->assertOk()
            ->assertJsonPath('avatar_url', null);

        Storage::disk('local')->assertMissing($oldCustPath);
        $this->get('/media/avatars/'.$customer->id)->assertNotFound();

        // Security: /media/avatars never serves non-avatars paths (e.g. KYC verifications)
        Storage::disk('local')->put('verifications/secret-ktp.jpg', 'secret');
        $customer->update(['avatar' => 'verifications/secret-ktp.jpg']);
        $this->get('/media/avatars/'.$customer->id)->assertNotFound();
    }
}
