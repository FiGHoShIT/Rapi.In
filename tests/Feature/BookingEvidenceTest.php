<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Models\MitraVerification;
use App\Models\ServicePackage;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingEvidenceTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $otherCustomer;

    private User $mitra;

    private User $otherMitra;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);

        $this->customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti.evidence@example.com',
            'phone' => '081211112222',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->otherCustomer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi.evidence@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->mitra = User::create([
            'name' => 'Rina Cleaner',
            'email' => 'rina.evidence@example.com',
            'phone' => '081233334444',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $this->mitra->id,
            'ktp_path' => 'verifications/rina-ktp.jpg',
            'skck_path' => 'verifications/rina-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $this->otherMitra = User::create([
            'name' => 'Dedi Cleaner',
            'email' => 'dedi.evidence@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $this->otherMitra->id,
            'ktp_path' => 'verifications/dedi-ktp.jpg',
            'skck_path' => 'verifications/dedi-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $package = ServicePackage::where('slug', 'reguler')->firstOrFail();

        $this->booking = Booking::create([
            'booking_code' => 'RPI-20261203-0808',
            'customer_id' => $this->customer->id,
            'mitra_id' => $this->mitra->id,
            'service_package_id' => $package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [],
            'scheduled_date' => Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d'),
            'scheduled_time' => '10:00',
            'latitude' => -6.2241,
            'longitude' => 106.8265,
            'address' => 'Jl. Karet Pedurenan No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Kos Putri Melati Kamar 2B',
            'total_price' => 182500,
            'status' => Booking::STATUS_DITERIMA,
            'accepted_at' => Carbon::now('Asia/Jakarta'),
        ]);
    }

    public function test_mitra_cannot_complete_booking_without_both_before_and_after_photos(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->mitra);

        // Attempt to complete with zero photos -> HTTP 422
        $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => Booking::STATUS_SELESAI,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => Booking::STATUS_DITERIMA,
        ]);

        // Upload only before_photo
        $this->post("/api/bookings/{$this->booking->id}/evidences", [
            'before_photo' => UploadedFile::fake()->image('before.jpg', 800, 600),
            'work_notes' => 'Mulai pembersihan kamar.',
        ], ['Accept' => 'application/json'])->assertStatus(201);

        // Still cannot mark selesai without after_photo -> HTTP 422
        $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => Booking::STATUS_SELESAI,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_mitra_can_upload_before_and_after_photos_and_complete_booking(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::fake('public');

        Sanctum::actingAs($this->mitra);

        // Move through en_route and in_progress
        $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => 'menuju_lokasi',
        ])->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_DALAM_PERJALANAN);

        $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => 'sedang_dikerjakan',
        ])->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_DIKERJAKAN);

        // Upload before & after photos + work notes
        $beforeFile = UploadedFile::fake()->image('before.png', 1000, 750);
        $afterFile = UploadedFile::fake()->image('after.jpg', 1000, 750);

        $evResponse = $this->post("/api/bookings/{$this->booking->id}/evidences", [
            'before_photo' => $beforeFile,
            'after_photo' => $afterFile,
            'work_notes' => 'Area kamar tidur, meja kerja, dan kamar mandi selesai dibersihkan dengan eco-clean.',
        ], ['Accept' => 'application/json']);

        $evResponse->assertStatus(201)
            ->assertJsonPath('evidence.work_notes', 'Area kamar tidur, meja kerja, dan kamar mandi selesai dibersihkan dengan eco-clean.');

        $evidence = BookingEvidence::where('booking_id', $this->booking->id)->firstOrFail();
        $this->assertNotNull($evidence->before_photo_path);
        $this->assertNotNull($evidence->after_photo_path);
        $this->assertNotNull($evidence->before_uploaded_at);
        $this->assertNotNull($evidence->after_uploaded_at);
        Storage::disk('local')->assertExists($evidence->before_photo_path);
        Storage::disk('local')->assertExists($evidence->after_photo_path);
        Storage::disk('public')->assertMissing($evidence->before_photo_path);
        Storage::disk('public')->assertMissing($evidence->after_photo_path);
        $this->assertStringEndsWith('.jpg', $evidence->before_photo_path);

        // Now finishing job moves booking to menunggu_konfirmasi (escrow held until Customer confirms)
        $completeRes = $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => Booking::STATUS_SELESAI,
        ]);

        $completeRes->assertStatus(200)
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_KONFIRMASI)
            ->assertJsonPath('booking.escrow_status', Booking::ESCROW_HELD);

        $beforeUrl = (string) $completeRes->json('evidence.before_photo_url');
        $afterUrl = (string) $completeRes->json('evidence.after_photo_url');
        $this->assertStringContainsString("/media/evidences/{$evidence->id}/before", $beforeUrl);
        $this->assertStringContainsString('signature=', $beforeUrl);
        $this->assertStringContainsString("/media/evidences/{$evidence->id}/after", $afterUrl);
        $this->get($beforeUrl)->assertStatus(200);
        $this->get("/media/evidences/{$evidence->id}/before")->assertStatus(403);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => Booking::STATUS_MENUNGGU_KONFIRMASI,
            'escrow_status' => Booking::ESCROW_HELD,
        ]);
    }

    public function test_customer_owner_can_view_evidence_while_other_users_receive_403(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Sanctum::actingAs($this->mitra);
        $this->post("/api/bookings/{$this->booking->id}/evidences", [
            'before_photo' => UploadedFile::fake()->image('before.jpg', 800, 600),
            'after_photo' => UploadedFile::fake()->image('after.jpg', 800, 600),
            'work_notes' => 'Sudah bersih tuntas.',
        ], ['Accept' => 'application/json'])->assertStatus(201);

        // Other mitra cannot upload evidence or update progress (HTTP 403)
        Sanctum::actingAs($this->otherMitra);
        $this->post("/api/bookings/{$this->booking->id}/evidences", [
            'work_notes' => 'Bukan order saya',
        ], ['Accept' => 'application/json'])->assertStatus(403);

        $this->patchJson("/api/bookings/{$this->booking->id}/progress", [
            'status' => Booking::STATUS_DIKERJAKAN,
        ])->assertStatus(403);

        // Other customer cannot view booking progress/evidence (HTTP 403)
        Sanctum::actingAs($this->otherCustomer);
        $this->getJson("/api/bookings/{$this->booking->id}")->assertStatus(403);

        // Owner customer sees evidence URLs & notes
        Sanctum::actingAs($this->customer);
        $detailRes = $this->getJson("/api/bookings/{$this->booking->id}");
        $detailRes->assertStatus(200)
            ->assertJsonPath('booking.booking_code', 'RPI-20261203-0808')
            ->assertJsonPath('evidence.work_notes', 'Sudah bersih tuntas.');

        $this->assertStringContainsString('/media/evidences/', (string) $detailRes->json('evidence.before_photo_url'));
        $this->assertStringContainsString('signature=', (string) $detailRes->json('evidence.before_photo_url'));
        $this->assertStringContainsString('/media/evidences/', (string) $detailRes->json('evidence.after_photo_url'));
    }

    public function test_mitra_progress_and_customer_detail_pages_render_successfully(): void
    {
        $this->actingAs($this->mitra)
            ->get("/mitra/pesanan/{$this->booking->id}/progres")
            ->assertStatus(200)
            ->assertSee('Progres &amp; Bukti Pekerjaan', false)
            ->assertSee('Foto Before')
            ->assertSee('Foto After')
            ->assertSee('Simpan Progres &amp; Bukti Foto', false);

        $this->get("/customer/pesanan/{$this->booking->id}")
            ->assertStatus(200)
            ->assertSee('Progres Pembersihan')
            ->assertSee('Linimasa Progres Real-Time')
            ->assertSee('Perbandingan Foto Before &amp; After', false)
            ->assertSee('Berdampingan')
            ->assertSee('Geser');
    }
}
