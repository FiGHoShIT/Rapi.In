<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Models\MitraVerification;
use App\Models\Payment;
use App\Models\ServicePackage;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private User $pendingMitra;

    private User $approvedMitra;

    private ServicePackage $package;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Rapi.in',
            'email' => 'admin.test@rapi.in',
            'phone' => '081100000099',
            'password' => Hash::make('AdminPass123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti.admin@example.com',
            'phone' => '081211110001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->pendingMitra = User::create([
            'name' => 'Budi Calon Mitra',
            'email' => 'budi.pending@example.com',
            'phone' => '081322220002',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $this->pendingMitra->id,
            'ktp_path' => 'verifications/budi-ktp.jpg',
            'skck_path' => 'verifications/budi-skck.jpg',
            'status' => MitraVerification::STATUS_PENDING,
        ]);

        $this->approvedMitra = User::create([
            'name' => 'Rina Mitra Aktif',
            'email' => 'rina.aktif@example.com',
            'phone' => '081322220003',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $this->approvedMitra->id,
            'ktp_path' => 'verifications/rina-ktp.jpg',
            'skck_path' => 'verifications/rina-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $this->package = ServicePackage::where('slug', 'reguler')->firstOrFail();
    }

    public function test_non_admin_and_guest_are_denied_access_to_admin_endpoints_and_pages(): void
    {
        // Guest -> 401 on API
        $this->getJson('/api/admin/mitra/pending')->assertStatus(401);
        $this->getJson('/api/admin/transactions')->assertStatus(401);
        $this->getJson('/api/admin/transactions/export')->assertStatus(401);

        // Customer -> 403 on API and Web
        Sanctum::actingAs($this->customer);
        $this->getJson('/api/admin/mitra/pending')->assertStatus(403);
        $this->patchJson("/api/admin/mitra/{$this->pendingMitra->id}/verify", ['status' => 'verified'])
            ->assertStatus(403);
        $this->getJson('/api/admin/transactions')->assertStatus(403);

        $this->actingAs($this->customer)->get('/admin/mitra/pending')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/transactions')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/transactions/1')->assertStatus(403);

        // Mitra -> 403 on API and Web
        Sanctum::actingAs($this->approvedMitra);
        $this->getJson('/api/admin/mitra/pending')->assertStatus(403);
        $this->getJson('/api/admin/transactions')->assertStatus(403);
        $this->actingAs($this->approvedMitra)->get('/admin/mitra/pending')->assertStatus(403);
    }

    public function test_admin_can_list_pending_mitras_and_approve_or_reject_with_reason(): void
    {
        $secondPending = User::create([
            'name' => 'Dewi Calon Mitra',
            'email' => 'dewi.pending@example.com',
            'phone' => '081322220004',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $secondPending->id,
            'ktp_path' => 'verifications/dewi-ktp.jpg',
            'skck_path' => 'verifications/dewi-skck.jpg',
            'status' => MitraVerification::STATUS_PENDING,
        ]);

        Sanctum::actingAs($this->admin);

        // List pending mitras with KTP & SKCK URLs
        $listRes = $this->getJson('/api/admin/mitra/pending');
        $listRes->assertStatus(200)
            ->assertJsonCount(2, 'mitras')
            ->assertJsonPath('counts.pending', 2)
            ->assertJsonPath('counts.approved', 1);

        $firstMitra = collect($listRes->json('mitras'))->firstWhere('id', $this->pendingMitra->id);
        $this->assertNotNull($firstMitra);
        $this->assertStringContainsString('/media/verifications/', (string) $firstMitra['verification']['ktp_url']);
        $this->assertStringContainsString('/ktp', (string) $firstMitra['verification']['ktp_url']);
        $this->assertStringContainsString('signature=', (string) $firstMitra['verification']['ktp_url']);
        $this->assertStringContainsString('/media/verifications/', (string) $firstMitra['verification']['skck_url']);
        $this->assertStringContainsString('/skck', (string) $firstMitra['verification']['skck_url']);

        // Reject without reason must return HTTP 422
        $this->patchJson("/api/admin/mitra/{$secondPending->id}/verify", [
            'status' => 'rejected',
            'reason' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['reason']);

        // Reject with valid reason
        $this->patchJson("/api/admin/mitra/{$secondPending->id}/verify", [
            'status' => 'rejected',
            'reason' => 'Foto SKCK buram dan masa berlaku sudah lewat.',
        ])->assertStatus(200)
            ->assertJsonPath('verification_status', MitraVerification::STATUS_REJECTED)
            ->assertJsonPath('verification.rejection_reason', 'Foto SKCK buram dan masa berlaku sudah lewat.');

        // Approve Budi -> verified (approved in DB) and immediately active for partner dashboard
        $this->patchJson("/api/admin/mitra/{$this->pendingMitra->id}/verify", [
            'status' => 'verified',
        ])->assertStatus(200)
            ->assertJsonPath('verification_status', MitraVerification::STATUS_APPROVED);

        $this->assertDatabaseHas('mitra_verifications', [
            'user_id' => $this->pendingMitra->id,
            'status' => MitraVerification::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);

        Sanctum::actingAs($this->pendingMitra->fresh());
        $this->getJson('/api/mitra/dashboard')
            ->assertStatus(200)
            ->assertJsonPath('verification_status', MitraVerification::STATUS_APPROVED);
    }

    public function test_admin_can_filter_transactions_and_view_synchronized_metrics(): void
    {
        $paidBooking = Booking::create([
            'booking_code' => 'RPI-20261203-1001',
            'customer_id' => $this->customer->id,
            'mitra_id' => $this->approvedMitra->id,
            'service_package_id' => $this->package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [],
            'scheduled_date' => '2026-12-03',
            'scheduled_time' => '10:00',
            'latitude' => -6.2241,
            'longitude' => 106.8265,
            'address' => 'Jl. Kemang Raya No. 10, Jakarta Selatan',
            'address_notes' => 'Rumah cat putih',
            'total_price' => 202500,
            'status' => Booking::STATUS_SELESAI,
            'completed_at' => Carbon::now('Asia/Jakarta'),
        ]);

        Payment::create([
            'booking_id' => $paidBooking->id,
            'payment_code' => 'PAY-20261203-AA01',
            'invoice_number' => 'INV-20261203-1001',
            'method' => Payment::METHOD_QRIS,
            'channel' => 'QRIS',
            'amount' => 202500,
            'status' => Payment::STATUS_PAID,
            'paid_at' => Carbon::now('Asia/Jakarta'),
            'expired_at' => Carbon::now('Asia/Jakarta')->addMinutes(15),
        ]);

        $pendingBooking = Booking::create([
            'booking_code' => 'RPI-20261204-1002',
            'customer_id' => $this->customer->id,
            'mitra_id' => null,
            'service_package_id' => $this->package->id,
            'room_count' => 1,
            'area_sqm' => 30,
            'addon_ids' => [],
            'scheduled_date' => '2026-12-04',
            'scheduled_time' => '13:00',
            'latitude' => -6.2100,
            'longitude' => 106.8400,
            'address' => 'Jl. Sudirman No. 5, Jakarta Pusat',
            'address_notes' => 'Unit 8A',
            'total_price' => 120000,
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);

        Payment::create([
            'booking_id' => $pendingBooking->id,
            'payment_code' => 'PAY-20261204-BB02',
            'invoice_number' => null,
            'method' => Payment::METHOD_VA,
            'channel' => 'BCA',
            'va_number' => '8801 0812 0000 0002',
            'amount' => 120000,
            'status' => Payment::STATUS_PENDING,
            'expired_at' => Carbon::now('Asia/Jakarta')->addMinutes(15),
        ]);

        Sanctum::actingAs($this->admin);

        // Unfiltered metrics
        $allRes = $this->getJson('/api/admin/transactions');
        $allRes->assertStatus(200)
            ->assertJsonCount(2, 'transactions')
            ->assertJsonPath('metrics.total_count', 2)
            ->assertJsonPath('metrics.active_orders_count', 1)
            ->assertJsonPath('metrics.paid_payments_count', 1)
            ->assertJsonPath('metrics.pending_payments_count', 1)
            ->assertJsonPath('metrics.confirmed_revenue', 202500);

        // Filter by order_status
        $this->getJson('/api/admin/transactions?order_status=selesai')
            ->assertStatus(200)
            ->assertJsonCount(1, 'transactions')
            ->assertJsonPath('transactions.0.booking_code', 'RPI-20261203-1001');

        // Filter by payment_status
        $this->getJson('/api/admin/transactions?payment_status=pending')
            ->assertStatus(200)
            ->assertJsonCount(1, 'transactions')
            ->assertJsonPath('transactions.0.booking_code', 'RPI-20261204-1002');

        // Filter by search
        $this->getJson('/api/admin/transactions?search=Rina%20Mitra')
            ->assertStatus(200)
            ->assertJsonCount(1, 'transactions')
            ->assertJsonPath('transactions.0.booking_code', 'RPI-20261203-1001');
    }

    public function test_admin_can_view_detail_audit_evidence_and_export_reports_and_render_pages(): void
    {
        $booking = Booking::create([
            'booking_code' => 'RPI-20261203-2001',
            'customer_id' => $this->customer->id,
            'mitra_id' => $this->approvedMitra->id,
            'service_package_id' => $this->package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [],
            'scheduled_date' => '2026-12-03',
            'scheduled_time' => '10:00',
            'latitude' => -6.2241,
            'longitude' => 106.8265,
            'address' => 'Jl. Kemang Raya No. 45, Jakarta Selatan',
            'address_notes' => 'Pagar hitam',
            'total_price' => 202500,
            'status' => Booking::STATUS_SELESAI,
            'completed_at' => Carbon::now('Asia/Jakarta'),
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_code' => 'PAY-20261203-CC03',
            'invoice_number' => 'INV-20261203-2001',
            'method' => Payment::METHOD_QRIS,
            'channel' => 'QRIS',
            'amount' => 202500,
            'status' => Payment::STATUS_PAID,
            'paid_at' => Carbon::now('Asia/Jakarta'),
            'expired_at' => Carbon::now('Asia/Jakarta')->addMinutes(15),
        ]);

        BookingEvidence::create([
            'booking_id' => $booking->id,
            'mitra_id' => $this->approvedMitra->id,
            'before_photo_path' => 'booking-evidences/2001/before.jpg',
            'after_photo_path' => 'booking-evidences/2001/after.jpg',
            'before_uploaded_at' => Carbon::now('Asia/Jakarta')->subHour(),
            'after_uploaded_at' => Carbon::now('Asia/Jakarta'),
            'work_notes' => 'Area kamar mandi dan ruang tamu sudah bersih.',
        ]);

        Sanctum::actingAs($this->admin);

        // Detail endpoint includes signed private Before & After evidence URLs
        $detailRes = $this->getJson("/api/admin/transactions/{$booking->id}");
        $detailRes->assertStatus(200)
            ->assertJsonPath('transaction.booking_code', 'RPI-20261203-2001')
            ->assertJsonPath('transaction.invoice_number', 'INV-20261203-2001')
            ->assertJsonPath('evidence.work_notes', 'Area kamar mandi dan ruang tamu sudah bersih.');
        $this->assertStringContainsString('/media/evidences/', (string) $detailRes->json('evidence.before_photo_url'));
        $this->assertStringContainsString('signature=', (string) $detailRes->json('evidence.before_photo_url'));
        $this->assertStringContainsString('/media/evidences/', (string) $detailRes->json('evidence.after_photo_url'));

        // Audit verification
        $this->patchJson("/api/admin/transactions/{$booking->id}/audit", [
            'audit_status' => BookingEvidence::AUDIT_VERIFIED,
            'admin_audit_notes' => 'Bukti foto lengkap dan sesuai standar Rapi.in.',
        ])->assertStatus(200)
            ->assertJsonPath('evidence.audit_status', BookingEvidence::AUDIT_VERIFIED);

        // CSV Export
        $csvRes = $this->get('/api/admin/transactions/export?format=csv');
        $csvRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $csvBody = $csvRes->streamedContent();
        $this->assertStringContainsString('RPI-20261203-2001', $csvBody);
        $this->assertStringContainsString('INV-20261203-2001', $csvBody);

        // PDF Export
        $pdfRes = $this->get('/api/admin/transactions/export?format=pdf');
        $pdfRes->assertStatus(200);
        $this->assertSame('application/pdf', $pdfRes->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-1.4', (string) $pdfRes->getContent());

        // Web Pages render HTTP 200 for Admin
        $this->actingAs($this->admin)
            ->get('/admin/mitra/pending')
            ->assertStatus(200)
            ->assertSee('Verifikasi Pendaftaran Clean Hero');

        $this->actingAs($this->admin)
            ->get('/admin/transactions')
            ->assertStatus(200)
            ->assertSee('Monitoring Transaksi &amp; Status Pesanan', false);

        $this->actingAs($this->admin)
            ->get("/admin/transactions/{$booking->id}")
            ->assertStatus(200)
            ->assertSee('Audit Bukti Foto Before &amp; After', false)
            ->assertSee('Unduh CSV')
            ->assertSee('Unduh Laporan PDF');

        $this->actingAs($this->admin)
            ->get('/admin/audit-laporan')
            ->assertStatus(200)
            ->assertSee('Audit Foto &amp; Laporan', false);
    }
}
