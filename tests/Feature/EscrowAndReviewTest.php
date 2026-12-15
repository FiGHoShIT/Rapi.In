<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Models\BookingReview;
use App\Models\MitraVerification;
use App\Models\ServicePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EscrowAndReviewTest extends TestCase
{
    use RefreshDatabase;

    private ServicePackage $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->package = ServicePackage::create([
            'slug' => 'reguler',
            'name' => 'Paket Reguler',
            'badge' => 'Reguler',
            'description' => 'Pembersihan standar ramah lingkungan.',
            'base_price' => 100000,
            'price_per_room' => 25000,
            'price_per_sqm' => 1500,
            'standard_sqm' => 20,
            'estimated_duration' => '90 Menit',
            'is_active' => true,
        ]);
    }

    private function createVerifiedMitra(string $name = 'Mitra Handal', string $phone = '081234567890'): User
    {
        $mitra = User::factory()->create([
            'name' => $name,
            'phone' => $phone,
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $mitra->id,
            'ktp_path' => 'verifications/ktp-dummy.jpg',
            'skck_path' => 'verifications/skck-dummy.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        return $mitra;
    }

    private function createWorkingBooking(User $customer, User $mitra, int $price = 200000): Booking
    {
        $booking = Booking::create([
            'booking_code' => 'RPI-'.strtoupper(substr(md5((string) microtime(true).random_int(1, 9999)), 0, 8)),
            'customer_id' => $customer->id,
            'mitra_id' => $mitra->id,
            'service_package_id' => $this->package->id,
            'room_count' => 2,
            'area_sqm' => 30,
            'addon_ids' => [],
            'scheduled_date' => now()->addDay()->toDateString(),
            'scheduled_time' => '10:00',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'address' => 'Jl. Kebersihan No. 10',
            'address_notes' => 'Pagar putih',
            'total_price' => $price,
            'status' => Booking::STATUS_DIKERJAKAN,
            'escrow_status' => Booking::ESCROW_HELD,
            'accepted_at' => now()->subHours(2),
            'en_route_at' => now()->subHour(),
            'started_at' => now()->subMinutes(45),
        ]);

        BookingEvidence::create([
            'booking_id' => $booking->id,
            'mitra_id' => $mitra->id,
            'before_photo_path' => 'evidences/before-dummy.jpg',
            'after_photo_path' => 'evidences/after-dummy.jpg',
            'before_uploaded_at' => now()->subMinutes(40),
            'after_uploaded_at' => now()->subMinutes(5),
        ]);

        return $booking;
    }

    public function test_mitra_finish_holds_balance_in_escrow_until_customer_confirms_with_rating_and_photo(): void
    {
        Storage::fake('local');

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'phone' => '081111111111']);
        $mitra = $this->createVerifiedMitra('Budi Cleaner', '081222222222');
        $booking = $this->createWorkingBooking($customer, $mitra, 200000);

        // 1. Mitra marks work finished -> status becomes menunggu_konfirmasi, escrow remains held
        Sanctum::actingAs($mitra);
        $this->patchJson("/api/bookings/{$booking->id}/progress", ['status' => 'selesai'])
            ->assertOk()
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_KONFIRMASI)
            ->assertJsonPath('booking.escrow_status', Booking::ESCROW_HELD);

        // 2. Mitra profile shows 0 available balance and 170000 (85%) held at Admin
        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('total_earnings', 0)
            ->assertJsonPath('held_earnings', 170000)
            ->assertJsonPath('disputed_earnings', 0);

        // 3. Customer confirms completion with 5-star rating, comment, and optional review photo
        Sanctum::actingAs($customer);
        $photo = UploadedFile::fake()->image('hasil-bersih.jpg', 640, 480);

        $confirmRes = $this->post("/api/bookings/{$booking->id}/confirm-complete", [
            'rating' => 5,
            'comment' => 'Sangat bersih dan wangi eco-friendly!',
            'photo' => $photo,
        ], ['Accept' => 'application/json']);

        $confirmRes->assertOk()
            ->assertJsonPath('booking.status', Booking::STATUS_SELESAI)
            ->assertJsonPath('booking.escrow_status', Booking::ESCROW_RELEASED)
            ->assertJsonPath('review.rating', 5);

        $review = BookingReview::where('booking_id', $booking->id)
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
            ->firstOrFail();

        $this->assertNotNull($review->photo_path);
        Storage::disk('local')->assertExists($review->photo_path);

        // Signed review photo URL works; unsigned URL returns 403
        $signedUrl = URL::temporarySignedRoute('media.review', now()->addMinutes(10), ['review' => $review->id], false);
        $this->get($signedUrl)->assertOk();
        $this->get("/media/reviews/{$review->id}")->assertForbidden();

        // 4. Mitra available balance is now 170000 and held_earnings is 0
        Sanctum::actingAs($mitra);
        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('total_earnings', 170000)
            ->assertJsonPath('held_earnings', 0)
            ->assertJsonPath('reputation.avg_rating', 5);
    }

    public function test_customer_dispute_freezes_escrow_blocks_auto_release_and_admin_mediates_release_or_refund(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'phone' => '081333333333']);
        $mitra = $this->createVerifiedMitra('Siti Cleaner', '081444444444');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'phone' => '081555555555']);

        $booking = $this->createWorkingBooking($customer, $mitra, 200000);
        $booking->update([
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_HELD,
            'mitra_finished_at' => Carbon::now('Asia/Jakarta')->subHours(30),
        ]);

        // Customer files dissatisfaction dispute
        Sanctum::actingAs($customer);
        $disputeRes = $this->postJson("/api/bookings/{$booking->id}/dispute", [
            'reason' => 'Sudut kamar mandi dan kolong kasur masih kotor belum dibersihkan.',
        ]);

        $disputeRes->assertOk()
            ->assertJsonPath('booking.escrow_status', Booking::ESCROW_DISPUTED);
        $this->assertStringContainsString('https://wa.me/', (string) $disputeRes->json('admin_wa_url'));

        // Auto-release command MUST NOT release a disputed order even after >24h
        $this->artisan('rapiin:release-escrow')->assertSuccessful();
        $booking->refresh();
        $this->assertSame(Booking::ESCROW_DISPUTED, $booking->escrow_status);

        // Mitra sees disputed_earnings = 170000 and total_earnings = 0
        Sanctum::actingAs($mitra);
        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('total_earnings', 0)
            ->assertJsonPath('disputed_earnings', 170000);

        // Admin inspects detail & gets WhatsApp mediation links for both Mitra and Customer
        Sanctum::actingAs($admin);
        $adminDetail = $this->getJson("/api/admin/transactions/{$booking->id}")->assertOk();
        $this->assertStringContainsString('https://wa.me/6281444444444', (string) $adminDetail->json('mitra_wa_url'));
        $this->assertStringContainsString('https://wa.me/6281333333333', (string) $adminDetail->json('customer_wa_url'));

        // Admin resolves dispute by releasing balance to Mitra after mediation
        $this->patchJson("/api/admin/transactions/{$booking->id}/escrow", [
            'action' => 'release',
            'notes' => 'Mitra sudah kembali membersihkan ulang dan pelanggan sepakat selesai.',
        ])->assertOk()
            ->assertJsonPath('transaction.status', Booking::STATUS_SELESAI)
            ->assertJsonPath('transaction.escrow_status', Booking::ESCROW_RELEASED);

        Sanctum::actingAs($mitra);
        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('total_earnings', 170000)
            ->assertJsonPath('disputed_earnings', 0);

        // Test Refund branch on a second booking
        $booking2 = $this->createWorkingBooking($customer, $mitra, 100000);
        $booking2->update([
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_DISPUTED,
            'dispute_reason' => 'Mitra meninggalkan lokasi sebelum selesai.',
        ]);

        Sanctum::actingAs($admin);
        $this->patchJson("/api/admin/transactions/{$booking2->id}/escrow", [
            'action' => 'refund',
            'notes' => 'Terbukti pekerjaan tidak tuntas, saldo dikembalikan ke pelanggan.',
        ])->assertOk()
            ->assertJsonPath('transaction.status', Booking::STATUS_DIBATALKAN)
            ->assertJsonPath('transaction.escrow_status', Booking::ESCROW_REFUNDED);

        // Mitra balance stays 170000 (booking2 NOT credited)
        Sanctum::actingAs($mitra);
        $this->getJson('/api/mitra/profile')
            ->assertOk()
            ->assertJsonPath('total_earnings', 170000)
            ->assertJsonPath('disputed_earnings', 0);
    }

    public function test_auto_release_releases_non_disputed_escrow_after_24_hours(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $mitra = $this->createVerifiedMitra();
        $booking = $this->createWorkingBooking($customer, $mitra, 100000);

        $booking->update([
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_HELD,
            'mitra_finished_at' => Carbon::now('Asia/Jakarta')->subHours(25),
        ]);

        $this->artisan('rapiin:release-escrow')->assertSuccessful();

        $booking->refresh();
        $this->assertSame(Booking::STATUS_SELESAI, $booking->status);
        $this->assertSame(Booking::ESCROW_RELEASED, $booking->escrow_status);
        $this->assertNotNull($booking->escrow_released_at);
    }

    public function test_mitra_directory_min_rating_filter_and_public_profile_privacy(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'name' => 'Andi Pratama']);
        $topMitra = $this->createVerifiedMitra('Mitra Bintang Lima', '081999900001');
        $lowMitra = $this->createVerifiedMitra('Mitra Rating Rendah', '081999900002');

        $b1 = $this->createWorkingBooking($customer, $topMitra);
        $b1->update(['status' => Booking::STATUS_SELESAI, 'escrow_status' => Booking::ESCROW_RELEASED]);
        BookingReview::create([
            'booking_id' => $b1->id,
            'reviewer_id' => $customer->id,
            'reviewee_id' => $topMitra->id,
            'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
            'rating' => 5,
            'comment' => 'Rapi banget!',
        ]);

        $b2 = $this->createWorkingBooking($customer, $lowMitra);
        $b2->update(['status' => Booking::STATUS_SELESAI, 'escrow_status' => Booking::ESCROW_RELEASED]);
        BookingReview::create([
            'booking_id' => $b2->id,
            'reviewer_id' => $customer->id,
            'reviewee_id' => $lowMitra->id,
            'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
            'rating' => 2,
            'comment' => 'Kurang teliti.',
        ]);

        // Unauthenticated guest cannot scrape Mitra directory
        $this->getJson('/api/mitras?min_rating=4')->assertUnauthorized();

        // Filter min_rating=4 returns only topMitra for authenticated Customer
        Sanctum::actingAs($customer);
        $res = $this->getJson('/api/mitras?min_rating=4')->assertOk();
        $ids = collect($res->json('mitras'))->pluck('id')->all();
        $this->assertContains($topMitra->id, $ids);
        $this->assertNotContains($lowMitra->id, $ids);

        // Public profile must not leak private phone, email, ktp_path, or skck_path
        $profileRes = $this->getJson("/api/mitras/{$topMitra->id}/public-profile")
            ->assertOk()
            ->assertJsonPath('mitra.name', 'Mitra Bintang Lima')
            ->assertJsonPath('reputation.avg_rating', 5);

        $mitraPayload = $profileRes->json('mitra');
        $this->assertArrayNotHasKey('phone', $mitraPayload);
        $this->assertArrayNotHasKey('email', $mitraPayload);
        $this->assertArrayNotHasKey('ktp_path', $mitraPayload);
        $this->assertArrayNotHasKey('skck_path', $mitraPayload);
    }

    public function test_mitra_can_rate_customer_and_view_customer_safety_profile_while_customer_is_forbidden(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'name' => 'Pelanggan Uji']);
        $otherCustomer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $mitra = $this->createVerifiedMitra();
        $booking = $this->createWorkingBooking($customer, $mitra);
        $booking->update([
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_HELD,
        ]);

        // Mitra rates customer as problematic
        Sanctum::actingAs($mitra);
        $this->postJson("/api/mitra/orders/{$booking->id}/review-customer", [
            'rating' => 2,
            'comment' => 'Sulit dihubungi saat kedatangan dan memaksa kerja di luar paket.',
            'behavior_tags' => ['Sulit Dihubungi', 'Perilaku Bermasalah'],
            'is_problematic' => true,
        ])->assertCreated()
            ->assertJsonPath('review.is_problematic', true);

        // Verified Mitra can inspect customer safety profile and sees warning badge
        $this->getJson("/api/customers/{$customer->id}/public-profile")
            ->assertOk()
            ->assertJsonPath('reputation.reputation_level', 'warning')
            ->assertJsonPath('reputation.problematic_count', 1);

        // Customer role cannot access other customer's safety profile
        Sanctum::actingAs($otherCustomer);
        $this->getJson("/api/customers/{$customer->id}/public-profile")->assertForbidden();
    }

    public function test_filtered_order_notifies_only_matching_mitras_and_rejects_booking_when_none_nearby(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'phone' => '081777700001']);

        // 1. Mitra A: High rating (5.0), NEAR Jakarta center (-6.2088, 106.8456 -> ~1.1 km away)
        $mitraNearTop = $this->createVerifiedMitra('Mitra Dekat Bintang 5', '081777700002');
        $mitraNearTop->update(['latitude' => -6.2150, 'longitude' => 106.8456]);
        $pastA = $this->createWorkingBooking($customer, $mitraNearTop);
        $pastA->update(['status' => Booking::STATUS_SELESAI, 'escrow_status' => Booking::ESCROW_RELEASED]);
        BookingReview::create([
            'booking_id' => $pastA->id,
            'reviewer_id' => $customer->id,
            'reviewee_id' => $mitraNearTop->id,
            'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
            'rating' => 5,
        ]);

        // 2. Mitra B: Low rating (2.0), NEAR Jakarta center
        $mitraNearLow = $this->createVerifiedMitra('Mitra Dekat Rating Rendah', '081777700003');
        $mitraNearLow->update(['latitude' => -6.2100, 'longitude' => 106.8456]);
        $pastB = $this->createWorkingBooking($customer, $mitraNearLow);
        $pastB->update(['status' => Booking::STATUS_SELESAI, 'escrow_status' => Booking::ESCROW_RELEASED]);
        BookingReview::create([
            'booking_id' => $pastB->id,
            'reviewer_id' => $customer->id,
            'reviewee_id' => $mitraNearLow->id,
            'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
            'rating' => 2,
        ]);

        // 3. Mitra C: High rating (5.0), FAR away in Bandung (-6.9175, 107.6191 -> ~116 km away)
        $mitraFarTop = $this->createVerifiedMitra('Mitra Jauh Bintang 5', '081777700004');
        $mitraFarTop->update(['latitude' => -6.9175, 'longitude' => 107.6191]);
        $pastC = $this->createWorkingBooking($customer, $mitraFarTop);
        $pastC->update(['status' => Booking::STATUS_SELESAI, 'escrow_status' => Booking::ESCROW_RELEASED]);
        BookingReview::create([
            'booking_id' => $pastC->id,
            'reviewer_id' => $customer->id,
            'reviewee_id' => $mitraFarTop->id,
            'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
            'rating' => 5,
        ]);

        // Customer filters min_rating=4 & max_distance_km=10 at Jakarta center -> ONLY Mitra A matches
        Sanctum::actingAs($customer);
        $dirRes = $this->getJson('/api/mitras?min_rating=4&lat=-6.2088&lng=106.8456&max_distance_km=10')->assertOk();
        $this->assertSame([$mitraNearTop->id], collect($dirRes->json('mitras'))->pluck('id')->all());

        // Customer filters at Surabaya (-7.2575, 112.7521) within 10 km -> 0 match & clear empty_message
        $emptyDirRes = $this->getJson('/api/mitras?min_rating=4&lat=-7.2575&lng=112.7521&max_distance_km=10')->assertOk();
        $this->assertSame(0, $emptyDirRes->json('matched_count'));
        $this->assertStringContainsString('Tidak ada mitra yang sesuai', (string) $emptyDirRes->json('empty_message'));

        // Booking at Surabaya with filter min_mitra_rating=4 & max_mitra_distance_km=10 -> rejected 422!
        $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 20,
            'scheduled_date' => now()->addDay()->toDateString(),
            'scheduled_time' => '10:00',
            'latitude' => -7.2575,
            'longitude' => 112.7521,
            'address' => 'Jl. Tunjungan No. 1, Surabaya',
            'address_notes' => 'Pagar biru',
            'min_mitra_rating' => 4,
            'max_mitra_distance_km' => 10,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['mitra_filter']);

        // Booking at Jakarta with filter min_mitra_rating=4 & max_mitra_distance_km=10 -> succeeds & matched_mitras_count=1
        $createRes = $this->postJson('/api/bookings', [
            'package_slug' => 'reguler',
            'room_count' => 1,
            'area_sqm' => 20,
            'scheduled_date' => now()->addDay()->toDateString(),
            'scheduled_time' => '10:00',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'address' => 'Jl. Sudirman No. 1, Jakarta',
            'address_notes' => 'Lobby depan',
            'min_mitra_rating' => 4,
            'max_mitra_distance_km' => 10,
        ])->assertCreated()
            ->assertJsonPath('matched_mitras_count', 1);

        $filteredBooking = Booking::findOrFail($createRes->json('booking.id'));
        $filteredBooking->update(['status' => Booking::STATUS_MENCARI_MITRA]);

        // Mitra A (Near + 5★) RECEIVES the notification and can see filter_criteria_label
        Sanctum::actingAs($mitraNearTop);
        $inA = $this->getJson('/api/mitra/orders')->assertOk();
        $this->assertContains($filteredBooking->id, collect($inA->json('incoming_orders'))->pluck('id')->all());

        // Mitra B (Near + 2★) does NOT receive notification & gets 403 on accept
        Sanctum::actingAs($mitraNearLow);
        $inB = $this->getJson('/api/mitra/orders')->assertOk();
        $this->assertNotContains($filteredBooking->id, collect($inB->json('incoming_orders'))->pluck('id')->all());
        $this->postJson("/api/mitra/orders/{$filteredBooking->id}/accept")->assertForbidden();

        // Mitra C (Far + 5★) does NOT receive notification & gets 403 on accept
        Sanctum::actingAs($mitraFarTop);
        $inC = $this->getJson('/api/mitra/orders')->assertOk();
        $this->assertNotContains($filteredBooking->id, collect($inC->json('incoming_orders'))->pluck('id')->all());
        $this->postJson("/api/mitra/orders/{$filteredBooking->id}/accept")->assertForbidden();

        // Mitra A CAN accept the order
        Sanctum::actingAs($mitraNearTop);
        $this->postJson("/api/mitra/orders/{$filteredBooking->id}/accept")->assertOk();
    }

    public function test_new_public_profile_and_directory_web_routes_render_successfully(): void
    {
        $this->get('/customer/mitra')->assertOk();
        $this->get('/customer/mitra/1')->assertOk();
        $this->get('/desktop/customer/mitra')->assertOk();
        $this->get('/desktop/customer/mitra/1')->assertOk();
        $this->get('/mitra/pelanggan/1')->assertOk();
        $this->get('/desktop/mitra/pelanggan/1')->assertOk();
    }
}
