<?php

namespace Tests\Feature;

use App\Models\Booking;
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
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_http_security_headers_are_attached_on_web_and_api_responses(): void
    {
        $webRes = $this->get('/login');
        $webRes->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=()');

        $apiRes = $this->getJson('/api/services');
        $apiRes->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_google_oauth_rejects_unverified_email_blocks_admin_and_revokes_tokens_on_first_link(): void
    {
        // 1. Unverified email from Google is rejected
        $unverified = new SocialiteUser();
        $unverified->id = 'g-unverified-1';
        $unverified->name = 'Unverified User';
        $unverified->email = 'unverified@example.com';
        $unverified->user = ['email_verified' => false];

        $provider1 = Mockery::mock(Provider::class);
        $provider1->shouldReceive('user')->once()->andReturn($unverified);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider1);

        $this->withSession(['google_auth_mode' => 'desktop'])
            ->get('/auth/google/callback')
            ->assertRedirectContains('/desktop/login?google_error=');

        // 2. Admin account cannot login via Google OAuth
        User::create([
            'name' => 'Admin Boss',
            'email' => 'admin.oauth@rapi.in',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $adminSocial = new SocialiteUser();
        $adminSocial->id = 'g-admin-1';
        $adminSocial->name = 'Admin Boss';
        $adminSocial->email = 'admin.oauth@rapi.in';
        $adminSocial->user = ['email_verified' => true];

        $provider2 = Mockery::mock(Provider::class);
        $provider2->shouldReceive('user')->once()->andReturn($adminSocial);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider2);

        $this->withSession(['google_auth_mode' => 'desktop'])
            ->get('/auth/google/callback')
            ->assertRedirectContains('/desktop/login?google_error=');

        // 3. First-time Google link to existing email revokes pre-existing tokens & sends no-store headers
        $existingCustomer = User::create([
            'name' => 'Pre-registered Customer',
            'email' => 'linkme@example.com',
            'password' => Hash::make('AttackerPass123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);
        $existingCustomer->createToken('pre_existing_session');
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $verifiedCustomer = new SocialiteUser();
        $verifiedCustomer->id = 'g-cust-valid-99';
        $verifiedCustomer->name = 'Real Owner';
        $verifiedCustomer->email = 'linkme@example.com';
        $verifiedCustomer->user = ['email_verified' => true];

        $provider3 = Mockery::mock(Provider::class);
        $provider3->shouldReceive('user')->once()->andReturn($verifiedCustomer);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider3);

        $res = $this->withSession(['google_auth_mode' => 'mobile'])
            ->get('/auth/google/callback');

        $res->assertStatus(200)
            ->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));

        // Old token revoked; only 1 fresh google_oauth_token exists
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $existingCustomer->id,
            'name' => 'google_oauth_token',
        ]);
    }

    public function test_admin_csv_export_neutralizes_spreadsheet_formula_injection(): void
    {
        $this->seed(ServiceCatalogSeeder::class);

        $admin = User::create([
            'name' => 'Admin Audit',
            'email' => 'admin.csv@rapi.in',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::create([
            'name' => '=HYPERLINK("http://evil.example","Click")',
            'email' => 'formula@example.com',
            'phone' => '081299990001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $package = ServicePackage::firstOrFail();

        Booking::create([
            'booking_code' => 'RPI-CSV-0001',
            'customer_id' => $customer->id,
            'service_package_id' => $package->id,
            'room_count' => 1,
            'area_sqm' => 20,
            'scheduled_date' => Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d'),
            'scheduled_time' => '10:00',
            'latitude' => -6.2,
            'longitude' => 106.8,
            'address' => '+SUM(1+1) Jl. Kemang Raya No. 1',
            'address_notes' => 'Patokan pagar',
            'total_price' => 70000,
            'status' => Booking::STATUS_MENCARI_MITRA,
        ]);

        Sanctum::actingAs($admin);
        $res = $this->get('/api/admin/transactions/export?format=csv');
        $res->assertStatus(200);

        $csv = $res->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK(", $csv);
        $this->assertStringContainsString("'+SUM(1+1)", $csv);
    }

    public function test_already_approved_mitra_cannot_reupload_kyc_to_downgrade_status(): void
    {
        Storage::fake('local');

        $mitra = User::create([
            'name' => 'Approved Mitra',
            'email' => 'approved.mitra@rapi.in',
            'phone' => '081288887777',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_MITRA,
        ]);

        MitraVerification::create([
            'user_id' => $mitra->id,
            'ktp_path' => 'verifications/existing-ktp.jpg',
            'skck_path' => 'verifications/existing-skck.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        Sanctum::actingAs($mitra);
        $this->post('/api/mitra/verifikasi', [
            'ktp' => UploadedFile::fake()->image('ktp.jpg', 400, 300),
            'skck' => UploadedFile::fake()->image('skck.jpg', 400, 300),
        ], ['Accept' => 'application/json'])
            ->assertStatus(422);

        $this->assertDatabaseHas('mitra_verifications', [
            'user_id' => $mitra->id,
            'status' => MitraVerification::STATUS_APPROVED,
        ]);
    }

    public function test_device_override_cookie_sets_httponly_and_samesite_lax(): void
    {
        $res = $this->get('/login?device=desktop');
        $res->assertStatus(302);

        $cookie = collect($res->headers->getCookies())
            ->first(fn ($c) => $c->getName() === 'rapiin_device');

        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax', strtolower((string) $cookie->getSameSite()));
    }

    public function test_production_admin_command_rejects_weak_password_and_creates_strong_admin(): void
    {
        // Weak / default password rejected
        $this->artisan('rapiin:create-admin', [
            '--name' => 'Admin Rapiin',
            '--email' => 'owner@rapi.in',
            '--password' => 'Password123!',
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'owner@rapi.in']);

        // Strong password (>= 12 chars with upper, lower, digit, symbol) succeeds
        $this->artisan('rapiin:create-admin', [
            '--name' => 'Owner Rapiin',
            '--email' => 'owner@rapi.in',
            '--phone' => '081122334455',
            '--password' => 'RapiIn#Prod2026!',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'owner@rapi.in',
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
