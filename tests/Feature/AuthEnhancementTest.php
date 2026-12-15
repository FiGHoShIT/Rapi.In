<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AuthEnhancementTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_and_reset_password_hybrid_otp_flow_works_and_revokes_old_tokens(): void
    {
        $user = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti@rapi.in',
            'phone' => '081234500001',
            'password' => Hash::make('OldPass123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Issue an existing active token to verify it gets revoked on password reset
        $oldToken = $user->createToken('old_session')->plainTextToken;
        $this->assertDatabaseCount('personal_access_tokens', 1);

        // Unknown account -> 404
        $this->postJson('/api/forgot-password', [
            'identifier' => 'tidakada@rapi.in',
        ])->assertStatus(404);

        // Request reset OTP
        $req = $this->postJson('/api/forgot-password', [
            'identifier' => 'siti@rapi.in',
        ]);
        $req->assertStatus(200)
            ->assertJsonPath('channel', 'email')
            ->assertJsonPath('delivery_mode', 'local_demo');

        $demoOtp = $req->json('demo_otp');
        $this->assertNotEmpty($demoOtp);
        $this->assertSame(6, strlen($demoOtp));

        // Reset password without verified reset_token is rejected
        $this->postJson('/api/reset-password', [
            'identifier' => 'siti@rapi.in',
            'reset_token' => str_repeat('a', 64),
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertStatus(422);

        // Wrong OTP rejected on verify-otp step
        $this->postJson('/api/forgot-password/verify-otp', [
            'identifier' => 'siti@rapi.in',
            'otp' => '000000',
        ])->assertStatus(422);

        // Step 2: Valid OTP issues single-use reset_token
        $verifyRes = $this->postJson('/api/forgot-password/verify-otp', [
            'identifier' => 'siti@rapi.in',
            'otp' => $demoOtp,
        ]);
        $verifyRes->assertStatus(200)
            ->assertJsonStructure(['message', 'reset_token', 'expires_in_minutes']);

        $resetToken = $verifyRes->json('reset_token');
        $this->assertSame(64, strlen($resetToken));

        // Same OTP cannot be verified twice
        $this->postJson('/api/forgot-password/verify-otp', [
            'identifier' => 'siti@rapi.in',
            'otp' => $demoOtp,
        ])->assertStatus(422);

        // Step 3: Identical old password MUST be rejected (422) without invalidating reset_token
        $this->postJson('/api/reset-password', [
            'identifier' => 'siti@rapi.in',
            'reset_token' => $resetToken,
            'password' => 'OldPass123!',
            'password_confirmation' => 'OldPass123!',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['password']);

        // Step 3: Valid new different password resets password & revokes old token
        $this->postJson('/api/reset-password', [
            'identifier' => 'siti@rapi.in',
            'reset_token' => $resetToken,
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertStatus(200);

        // Single-use reset_token cannot be reused after successful reset
        $this->postJson('/api/reset-password', [
            'identifier' => 'siti@rapi.in',
            'reset_token' => $resetToken,
            'password' => 'AnotherPass123!',
            'password_confirmation' => 'AnotherPass123!',
        ])->assertStatus(422);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Old password fails, new password succeeds
        $this->postJson('/api/login', [
            'login' => 'siti@rapi.in',
            'password' => 'OldPass123!',
        ])->assertStatus(401);

        $this->postJson('/api/login', [
            'login' => 'siti@rapi.in',
            'password' => 'NewPass123!',
        ])->assertStatus(200);

        $this->assertNotEmpty($oldToken);
    }

    public function test_whatsapp_otp_login_supports_existing_and_new_customer_accounts(): void
    {
        // New user via WhatsApp OTP
        $req = $this->postJson('/api/auth/whatsapp/request-otp', [
            'phone' => '+62812-8888-9999',
        ]);
        $req->assertStatus(200)
            ->assertJsonPath('phone', '081288889999')
            ->assertJsonPath('is_registered', false);

        $otp = $req->json('demo_otp');
        $this->assertSame(6, strlen($otp));

        $verify = $this->postJson('/api/auth/whatsapp/verify-otp', [
            'phone' => '081288889999',
            'otp' => $otp,
            'name' => 'Rafi WhatsApp',
            'remember' => true,
        ]);
        $verify->assertStatus(201)
            ->assertJsonPath('user.name', 'Rafi WhatsApp')
            ->assertJsonPath('user.phone', '081288889999')
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonPath('remember', true);

        // Existing user requesting OTP again gets is_registered = true & HTTP 200 on verify
        $req2 = $this->postJson('/api/auth/whatsapp/request-otp', [
            'phone' => '081288889999',
        ]);
        $req2->assertStatus(200)
            ->assertJsonPath('is_registered', true);

        $this->postJson('/api/auth/whatsapp/verify-otp', [
            'phone' => '081288889999',
            'otp' => $req2->json('demo_otp'),
            'remember' => false,
        ])->assertStatus(200)
            ->assertJsonPath('remember', false);
    }

    public function test_login_remember_flag_controls_sanctum_token_expiration(): void
    {
        $user = User::create([
            'name' => 'Budi Remember',
            'email' => 'budi.rem@rapi.in',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $resShort = $this->postJson('/api/login', [
            'login' => 'budi.rem@rapi.in',
            'password' => 'Password123!',
            'remember' => false,
        ]);
        $resShort->assertStatus(200)->assertJsonPath('remember', false);

        $shortToken = $user->tokens()->latest('id')->first();
        $this->assertNotNull($shortToken->expires_at);
        $this->assertTrue($shortToken->expires_at->lessThan(now()->addDays(2)));

        $resLong = $this->postJson('/api/login', [
            'login' => 'budi.rem@rapi.in',
            'password' => 'Password123!',
            'remember' => true,
        ]);
        $resLong->assertStatus(200)->assertJsonPath('remember', true);

        $longToken = $user->tokens()->latest('id')->first();
        $this->assertNotNull($longToken->expires_at);
        $this->assertTrue($longToken->expires_at->greaterThan(now()->addDays(25)));
    }

    public function test_google_oauth_redirect_handles_missing_credentials_gracefully_and_callback_creates_user(): void
    {
        config()->set('services.google.client_id', '');
        config()->set('services.google.client_secret', '');

        $this->get('/auth/google/redirect?mode=desktop')
            ->assertRedirectContains('/desktop/login?google_error=');

        $socialUser = new SocialiteUser();
        $socialUser->id = 'google-uid-998877';
        $socialUser->name = 'Dina Google';
        $socialUser->email = 'dina.google@example.com';
        $socialUser->avatar = 'https://example.com/avatar.jpg';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $response = $this->withSession([
            'google_auth_mode' => 'mobile',
            'google_auth_remember' => true,
        ])->get('/auth/google/callback');

        $response->assertStatus(200)
            ->assertSee('Berhasil Masuk via Google')
            ->assertSee('dina.google@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'dina.google@example.com',
            'google_id' => 'google-uid-998877',
            'role' => 'customer',
        ]);
    }

    public function test_new_forgot_password_legal_and_enhanced_login_views_render_cleanly(): void
    {
        $this->get('/lupa-sandi')->assertStatus(200)->assertSee('Lupa Kata Sandi');
        $this->get('/desktop/lupa-sandi')->assertStatus(200)->assertSee('Atur Ulang Kata Sandi');
        $this->get('/ketentuan-layanan')->assertStatus(200)->assertSee('Ketentuan Layanan Rapi.in');
        $this->get('/kebijakan-privasi')->assertStatus(200)->assertSee('Kebijakan Privasi Rapi.in');

        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('Ganti Bahasa')
            ->assertSee('google-login-btn')
            ->assertSee('whatsapp-login-btn')
            ->assertSee('/lupa-sandi');

        $this->get('/desktop/login')
            ->assertStatus(200)
            ->assertSee('desktop-remember-me')
            ->assertSee('desktop-google-login-btn')
            ->assertSee('desktop-whatsapp-login-btn')
            ->assertSee('/desktop/lupa-sandi');
    }

    public function test_otp_never_falls_back_to_demo_otp_in_production_environment(): void
    {
        User::create([
            'name' => 'Pelanggan Prod',
            'email' => 'prod.user@rapi.in',
            'phone' => '081277770001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        config()->set('mail.default', 'log');
        config()->set('services.whatsapp.gateway_url', '');
        config()->set('services.whatsapp.gateway_token', '');

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $forgotRes = $this->postJson('/api/forgot-password', [
                'identifier' => 'prod.user@rapi.in',
            ]);
            $forgotRes->assertStatus(503)
                ->assertJsonMissingPath('demo_otp');

            $waRes = $this->postJson('/api/auth/whatsapp/request-otp', [
                'phone' => '081277770001',
            ]);
            $waRes->assertStatus(503)
                ->assertJsonMissingPath('demo_otp');
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_admin_account_cannot_login_via_whatsapp_otp(): void
    {
        User::create([
            'name' => 'Admin Rapiin',
            'email' => 'admin.sec@rapi.in',
            'phone' => '081100009999',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->postJson('/api/auth/whatsapp/request-otp', [
            'phone' => '081100009999',
        ])->assertStatus(403);

        $this->postJson('/api/auth/whatsapp/verify-otp', [
            'phone' => '081100009999',
            'otp' => '123456',
        ])->assertStatus(403);
    }

    public function test_otp_resend_cooldown_blocks_rapid_duplicate_requests(): void
    {
        User::create([
            'name' => 'Cooldown User',
            'email' => 'cooldown@rapi.in',
            'phone' => '081266660001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->postJson('/api/forgot-password', [
            'identifier' => 'cooldown@rapi.in',
        ])->assertStatus(200);

        $this->postJson('/api/forgot-password', [
            'identifier' => 'cooldown@rapi.in',
        ])->assertStatus(429)
            ->assertJsonStructure(['message', 'retry_after_seconds']);
    }

    public function test_login_endpoint_enforces_rate_limiting(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/login', [
                'login' => 'bruteforce@rapi.in',
                'password' => 'WrongPassword123',
            ])->assertStatus(401);
        }

        $this->postJson('/api/login', [
            'login' => 'bruteforce@rapi.in',
            'password' => 'WrongPassword123',
        ])->assertStatus(429);
    }
}
