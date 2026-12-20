<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Models\MitraVerification;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PartnerOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $mitra;

    private User $otherMitra;

    private ServicePackage $package;

    private ServiceAddon $addon;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);

        $this->customer = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti.customer@example.com',
            'phone' => '081234567890',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->mitra = User::create([
            'name' => 'Rina Cleaner',
            'email' => 'rina.mitra@example.com',
            'phone' => '081299990001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
            'is_online' => false,
        ]);

        MitraVerification::create([
            'user_id' => $this->mitra->id,
            'ktp_path' => 'verifications/rina-ktp.jpg',
            'skck_path' => 'verifications/rina-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $this->otherMitra = User::create([
            'name' => 'Budi Cleaner',
            'email' => 'budi.mitra@example.com',
            'phone' => '081299990002',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $this->otherMitra->id,
            'ktp_path' => 'verifications/budi-ktp.jpg',
            'skck_path' => 'verifications/budi-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $this->package = ServicePackage::where('slug', 'reguler')->firstOrFail();
        $this->addon = ServiceAddon::where('slug', 'cuci-piring-alat-dapur')->firstOrFail();
    }

    private function createOpenOrder(array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'booking_code' => Booking::generateBookingCode(),
            'customer_id' => $this->customer->id,
            'mitra_id' => null,
            'preferred_mitra_id' => null,
            'service_package_id' => $this->package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$this->addon->id],
            'scheduled_date' => Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d'),
            'scheduled_time' => '10:00',
            'latitude' => -6.2241,
            'longitude' => 106.8265,
            'address' => 'Jl. Karet Pedurenan No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Kos Putri Melati Kamar 2B, pagar hijau sebelah minimarket',
            'total_price' => 202500,
            'status' => Booking::STATUS_MENCARI_MITRA,
        ], $overrides));
    }

    public function test_mitra_can_toggle_availability_status_and_customer_is_forbidden(): void
    {
        Sanctum::actingAs($this->customer);
        $this->patchJson('/api/mitra/availability', ['is_online' => true])
            ->assertStatus(403);

        Sanctum::actingAs($this->mitra);

        $this->patchJson('/api/mitra/availability', ['is_online' => true])
            ->assertStatus(200)
            ->assertJsonPath('is_online', true);

        $this->assertDatabaseHas('users', [
            'id' => $this->mitra->id,
            'is_online' => 1,
        ]);

        $this->patchJson('/api/mitra/availability', ['is_online' => false])
            ->assertStatus(200)
            ->assertJsonPath('is_online', false);

        $this->assertDatabaseHas('users', [
            'id' => $this->mitra->id,
            'is_online' => 0,
        ]);
    }

    public function test_offline_mitra_receives_empty_incoming_orders_and_cannot_accept_new_order(): void
    {
        $openOrder = $this->createOpenOrder();
        $activeOrder = $this->createOpenOrder([
            'mitra_id' => $this->mitra->id,
            'status' => Booking::STATUS_DITERIMA,
        ]);

        Sanctum::actingAs($this->mitra);

        // Mitra is offline (is_online = false)
        $response = $this->getJson('/api/mitra/orders');
        $response->assertStatus(200)
            ->assertJsonPath('is_online', false)
            ->assertJsonCount(0, 'incoming_orders')
            ->assertJsonCount(1, 'active_orders')
            ->assertJsonPath('active_orders.0.id', $activeOrder->id);

        // Offline mitra cannot accept an incoming order
        $this->postJson("/api/mitra/orders/{$openOrder->id}/accept")
            ->assertStatus(422);

        $this->assertDatabaseHas('bookings', [
            'id' => $openOrder->id,
            'mitra_id' => null,
            'status' => Booking::STATUS_MENCARI_MITRA,
        ]);
    }

    public function test_online_mitra_can_view_accept_and_reject_orders(): void
    {
        $orderToAccept = $this->createOpenOrder();
        $orderToReject = $this->createOpenOrder();

        Sanctum::actingAs($this->mitra);

        // Turn Online
        $this->patchJson('/api/mitra/availability', ['is_online' => true])
            ->assertStatus(200);

        $this->getJson('/api/mitra/orders')
            ->assertStatus(200)
            ->assertJsonPath('is_online', true)
            ->assertJsonCount(2, 'incoming_orders');

        // Reject one order -> hidden for this mitra, still open globally
        $this->postJson("/api/mitra/orders/{$orderToReject->id}/reject")
            ->assertStatus(200);

        $this->assertDatabaseHas('bookings', [
            'id' => $orderToReject->id,
            'mitra_id' => null,
            'status' => Booking::STATUS_MENCARI_MITRA,
        ]);

        // Accept the other order
        $this->postJson("/api/mitra/orders/{$orderToAccept->id}/accept")
            ->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_DITERIMA)
            ->assertJsonPath('booking.mitra_id', $this->mitra->id);

        $this->assertDatabaseHas('bookings', [
            'id' => $orderToAccept->id,
            'mitra_id' => $this->mitra->id,
            'status' => Booking::STATUS_DITERIMA,
        ]);

        // Refresh list: 0 incoming for Rina, 1 active
        $this->getJson('/api/mitra/orders')
            ->assertStatus(200)
            ->assertJsonCount(0, 'incoming_orders')
            ->assertJsonCount(1, 'active_orders');

        // Other online mitra can still see the rejected order, but cannot accept the already accepted one
        Sanctum::actingAs($this->otherMitra);
        $this->getJson('/api/mitra/orders')
            ->assertStatus(200)
            ->assertJsonCount(1, 'incoming_orders')
            ->assertJsonPath('incoming_orders.0.id', $orderToReject->id);

        $this->postJson("/api/mitra/orders/{$orderToAccept->id}/accept")
            ->assertStatus(422);
    }

    public function test_mitra_order_detail_includes_service_address_notes_maps_and_whatsapp(): void
    {
        $order = $this->createOpenOrder([
            'mitra_id' => $this->mitra->id,
            'status' => Booking::STATUS_DITERIMA,
        ]);

        Sanctum::actingAs($this->mitra);

        $detail = $this->getJson("/api/mitra/orders/{$order->id}");

        $detail->assertStatus(200)
            ->assertJsonPath('order.id', $order->id)
            ->assertJsonPath('order.address_notes', 'Kos Putri Melati Kamar 2B, pagar hijau sebelah minimarket')
            ->assertJsonPath('google_maps_url', 'https://www.google.com/maps/dir/?api=1&destination=-6.2241,106.8265');

        $serviceSummary = $detail->json('order.service_summary');
        $this->assertStringContainsString('Reguler', $serviceSummary);
        $this->assertStringContainsString('2 Kamar', $serviceSummary);
        $this->assertStringContainsString('45 m²', $serviceSummary);

        $waLink = $detail->json('wa_link');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $waLink);

        // Other mitra cannot view assigned order detail
        Sanctum::actingAs($this->otherMitra);
        $this->getJson("/api/mitra/orders/{$order->id}")->assertStatus(403);
    }

    public function test_mitra_can_progress_order_status_step_by_step_and_views_render(): void
    {
        $order = $this->createOpenOrder([
            'mitra_id' => $this->mitra->id,
            'status' => Booking::STATUS_DITERIMA,
        ]);

        Sanctum::actingAs($this->mitra);

        // Jumping directly from diterima to selesai must be rejected (422)
        $this->patchJson("/api/mitra/orders/{$order->id}/status", [
            'status' => Booking::STATUS_SELESAI,
        ])->assertStatus(422);

        // Step 1: diterima -> dalam_perjalanan
        $this->patchJson("/api/mitra/orders/{$order->id}/status", [
            'status' => Booking::STATUS_DALAM_PERJALANAN,
        ])->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_DALAM_PERJALANAN);

        // Step 2: dalam_perjalanan -> dikerjakan
        $this->patchJson("/api/mitra/orders/{$order->id}/status", [
            'status' => Booking::STATUS_DIKERJAKAN,
        ])->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_DIKERJAKAN);

        // Step 3a: Completing without Before & After evidence photos MUST be rejected (SEC-06)
        $this->patchJson("/api/mitra/orders/{$order->id}/status", [
            'status' => Booking::STATUS_SELESAI,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // Attach Before & After evidence photos
        BookingEvidence::create([
            'booking_id' => $order->id,
            'mitra_id' => $this->mitra->id,
            'before_photo_path' => "booking-evidences/{$order->id}/before.jpg",
            'after_photo_path' => "booking-evidences/{$order->id}/after.jpg",
            'before_uploaded_at' => now(),
            'after_uploaded_at' => now(),
        ]);

        // Step 3b: dikerjakan -> menunggu_konfirmasi (saldo ditahan aman di Admin hingga Customer konfirmasi)
        $this->patchJson("/api/mitra/orders/{$order->id}/status", [
            'status' => Booking::STATUS_SELESAI,
        ])->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_KONFIRMASI)
            ->assertJsonPath('booking.escrow_status', Booking::ESCROW_HELD);

        $this->assertDatabaseHas('bookings', [
            'id' => $order->id,
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_HELD,
        ]);

        // Verify Blade routes render HTTP 200 for verified mitra
        $this->actingAs($this->mitra)
            ->get('/mitra/dashboard')
            ->assertStatus(200)
            ->assertSee('/images/logo-rapiin.png')
            ->assertSee('Status Ketersediaan Clean Hero')
            ->assertSee('Terima Order');

        $this->actingAs($this->mitra)
            ->get("/mitra/pesanan/{$order->id}")
            ->assertStatus(200)
            ->assertSee('Detail Pesanan')
            ->assertSee('Buka Rute di Google Maps')
            ->assertSee('Hubungi via WhatsApp')
            ->assertSee('/api/mitra/orders/');
    }

    public function test_other_mitra_cannot_view_or_accept_preferred_mitra_order(): void
    {
        $this->mitra->update(['is_online' => true]);
        $this->otherMitra->update(['is_online' => true]);

        $preferredOrder = $this->createOpenOrder([
            'preferred_mitra_id' => $this->mitra->id,
        ]);

        // Another online mitra must be rejected (403) when trying to inspect or hijack preferred order
        Sanctum::actingAs($this->otherMitra);
        $this->getJson("/api/mitra/orders/{$preferredOrder->id}")->assertStatus(403);
        $this->postJson("/api/mitra/orders/{$preferredOrder->id}/accept")->assertStatus(403);

        // Preferred mitra can view and accept cleanly
        Sanctum::actingAs($this->mitra);
        $this->getJson("/api/mitra/orders/{$preferredOrder->id}")->assertStatus(200);
        $this->postJson("/api/mitra/orders/{$preferredOrder->id}/accept")
            ->assertStatus(200)
            ->assertJsonPath('booking.mitra_id', $this->mitra->id);
    }
}
