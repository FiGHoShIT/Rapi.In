<?php

namespace Tests\Feature;

use App\Models\MitraVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MitraVerificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a realistic high-resolution PNG UploadedFile with pixel detail
     * so GD resizing + JPEG compression noticeably reduces its file size.
     */
    private function makeLargePngUpload(string $filename, int $width = 1400, int $height = 950): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        for ($y = 0; $y < $height; $y += 4) {
            for ($x = 0; $x < $width; $x += 4) {
                $color = imagecolorallocate(
                    $image,
                    ($x * 3 + $y) % 256,
                    ($y * 5 + $x) % 256,
                    (($x + $y) * 7) % 256
                );
                imagefilledrectangle($image, $x, $y, $x + 3, $y + 3, $color);
            }
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'rapiin_test_');
        imagepng($image, $tmpPath, 0); // Uncompressed PNG for realistic large upload
        imagedestroy($image);

        return new UploadedFile($tmpPath, $filename, 'image/png', null, true);
    }

    public function test_mitra_can_upload_ktp_and_skck_with_compression_and_status_becomes_pending(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $mitra = User::create([
            'name' => 'Rina Cleaner',
            'email' => null,
            'phone' => '081234500001',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        Sanctum::actingAs($mitra);

        $ktpFile = $this->makeLargePngUpload('ktp.png');
        $skckFile = $this->makeLargePngUpload('skck.png');
        $originalKtpSize = $ktpFile->getSize();
        $originalSkckSize = $skckFile->getSize();

        $response = $this->post('/api/mitra/verifikasi', [
            'ktp' => $ktpFile,
            'skck' => $skckFile,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('ktp_uploaded', true)
            ->assertJsonPath('skck_uploaded', true)
            ->assertJsonPath('redirect_to', '/mitra/pending');

        $verification = MitraVerification::where('user_id', $mitra->id)->first();
        $this->assertNotNull($verification);
        $this->assertSame('pending', $verification->status);

        Storage::disk('local')->assertExists($verification->ktp_path);
        Storage::disk('local')->assertExists($verification->skck_path);
        Storage::disk('public')->assertMissing($verification->ktp_path);
        Storage::disk('public')->assertMissing($verification->skck_path);

        $compressedKtpBytes = Storage::disk('local')->get($verification->ktp_path);
        $compressedSkckBytes = Storage::disk('local')->get($verification->skck_path);

        // Signed URL succeeds (200), unsigned/tampered URL rejected (403)
        $this->get($verification->ktp_url)->assertStatus(200);
        $this->get("/media/verifications/{$verification->id}/ktp")->assertStatus(403);

        $this->assertLessThan($originalKtpSize, strlen($compressedKtpBytes));
        $this->assertLessThan($originalSkckSize, strlen($compressedSkckBytes));

        $ktpInfo = getimagesizefromstring($compressedKtpBytes);
        $this->assertNotFalse($ktpInfo);
        $this->assertLessThanOrEqual(1280, $ktpInfo[0]);
        $this->assertLessThanOrEqual(1280, $ktpInfo[1]);

        $this->getJson('/api/mitra/verifikasi/status')
            ->assertStatus(200)
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('ktp_uploaded', true)
            ->assertJsonPath('skck_uploaded', true);
    }

    public function test_customer_is_forbidden_from_accessing_mitra_verification_endpoints(): void
    {
        Storage::fake('public');

        $customer = User::create([
            'name' => 'Andi Pelanggan',
            'email' => 'andi@example.com',
            'phone' => null,
            'password' => Hash::make('Customer123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        Sanctum::actingAs($customer);

        $this->post('/api/mitra/verifikasi', [
            'ktp' => UploadedFile::fake()->image('ktp.jpg', 800, 600),
            'skck' => UploadedFile::fake()->image('skck.jpg', 800, 600),
        ], ['Accept' => 'application/json'])->assertStatus(403);

        $this->getJson('/api/mitra/verifikasi/status')->assertStatus(403);
    }

    public function test_mitra_login_returns_unverified_before_upload_and_pending_after_upload(): void
    {
        Storage::fake('public');

        $mitra = User::create([
            'name' => 'Dedi Mitra',
            'email' => null,
            'phone' => '081355566677',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        $beforeLogin = $this->postJson('/api/login', [
            'login' => '081355566677',
            'password' => 'MitraPass123!',
        ]);

        $beforeLogin->assertStatus(200)
            ->assertJsonPath('user.role', 'mitra')
            ->assertJsonPath('verification_status', 'unverified')
            ->assertJsonPath('user.verification_status', 'unverified');

        $token = $beforeLogin->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('verification_status', 'unverified')
            ->assertJsonPath('user.verification_status', 'unverified');

        $this->withToken($token)
            ->post('/api/mitra/verifikasi', [
                'ktp' => UploadedFile::fake()->image('ktp.jpg', 900, 600),
                'skck' => UploadedFile::fake()->image('skck.png', 900, 600),
            ], ['Accept' => 'application/json'])
            ->assertStatus(201);

        $afterLogin = $this->postJson('/api/login', [
            'login' => '081355566677',
            'password' => 'MitraPass123!',
        ]);

        $afterLogin->assertStatus(200)
            ->assertJsonPath('user.role', 'mitra')
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('user.verification_status', 'pending');

        $this->withToken($afterLogin->json('token'))
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('user.verification_status', 'pending');
    }

    public function test_unverified_pending_and_rejected_mitra_are_blocked_from_verified_dashboard_and_orders(): void
    {
        $pendingMitra = User::create([
            'name' => 'Mitra Pending',
            'email' => 'pending.mitra@example.com',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $pendingMitra->id,
            'ktp_path' => 'verifications/ktp.jpg',
            'skck_path' => 'verifications/skck.jpg',
            'status' => MitraVerification::STATUS_PENDING,
        ]);

        // API blocks pending mitra with HTTP 403 and redirect hint to /mitra/pending
        Sanctum::actingAs($pendingMitra);
        $this->getJson('/api/mitra/dashboard')
            ->assertStatus(403)
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('redirect_to', '/mitra/pending');

        $this->getJson('/api/mitra/orders')
            ->assertStatus(403)
            ->assertJsonPath('verification_status', 'pending')
            ->assertJsonPath('redirect_to', '/mitra/pending');

        // Web dashboard middleware redirects pending mitra to /mitra/pending
        $this->actingAs($pendingMitra)
            ->get('/mitra/dashboard')
            ->assertRedirect('/mitra/pending');

        // Unverified mitra is blocked and redirected to /mitra/verifikasi
        $unverifiedMitra = User::create([
            'name' => 'Mitra Unverified',
            'email' => 'unverified.mitra@example.com',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        Sanctum::actingAs($unverifiedMitra);
        $this->getJson('/api/mitra/orders')
            ->assertStatus(403)
            ->assertJsonPath('verification_status', 'unverified')
            ->assertJsonPath('redirect_to', '/mitra/verifikasi');

        $this->actingAs($unverifiedMitra)
            ->get('/mitra/dashboard')
            ->assertRedirect('/mitra/verifikasi');

        // Rejected mitra is blocked and redirected to /mitra/verifikasi
        $rejectedMitra = User::create([
            'name' => 'Mitra Rejected',
            'email' => 'rejected.mitra@example.com',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $rejectedMitra->id,
            'ktp_path' => 'verifications/ktp-bad.jpg',
            'skck_path' => 'verifications/skck-bad.jpg',
            'status' => MitraVerification::STATUS_REJECTED,
            'rejection_reason' => 'Foto KTP buram.',
        ]);

        Sanctum::actingAs($rejectedMitra);
        $this->getJson('/api/mitra/dashboard')
            ->assertStatus(403)
            ->assertJsonPath('verification_status', 'rejected')
            ->assertJsonPath('redirect_to', '/mitra/verifikasi');

        $this->actingAs($rejectedMitra)
            ->get('/mitra/dashboard')
            ->assertRedirect('/mitra/verifikasi');

        // Approved mitra is allowed to access both API and web dashboard
        $approvedMitra = User::create([
            'name' => 'Mitra Approved',
            'email' => 'approved.mitra@example.com',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $approvedMitra->id,
            'ktp_path' => 'verifications/ktp-ok.jpg',
            'skck_path' => 'verifications/skck-ok.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        Sanctum::actingAs($approvedMitra);
        $this->getJson('/api/mitra/dashboard')
            ->assertStatus(200)
            ->assertJsonPath('verification_status', 'approved');

        $this->getJson('/api/mitra/orders')
            ->assertStatus(200);

        $this->actingAs($approvedMitra)
            ->get('/mitra/dashboard')
            ->assertStatus(200);
    }

    public function test_mitra_verification_and_pending_views_render_successfully(): void
    {
        $this->get('/mitra/verifikasi')
            ->assertStatus(200)
            ->assertSee('Lengkapi Dokumen Identitas')
            ->assertSee('Kirim Dokumen Verifikasi');

        $this->get('/mitra/pending')
            ->assertStatus(200)
            ->assertSee('Dokumen Sedang Ditinjau')
            ->assertSee('Periksa Status Terbaru')
            ->assertSee('Keluar');
    }
}
