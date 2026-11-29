<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthMultiRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_registration_succeeds_and_returns_sanctum_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Siti Rahmawati',
            'email' => 'siti.rahmawati@example.com',
            'password' => 'EcoClean123!',
            'password_confirmation' => 'EcoClean123!',
            'role' => 'customer',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'phone', 'role'],
            ])
            ->assertJsonPath('user.name', 'Siti Rahmawati')
            ->assertJsonPath('user.email', 'siti.rahmawati@example.com')
            ->assertJsonPath('user.role', 'customer');

        $this->assertDatabaseHas('users', [
            'email' => 'siti.rahmawati@example.com',
            'role' => 'customer',
        ]);

        $token = $response->json('token');
        $this->assertNotEmpty($token);

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'siti.rahmawati@example.com')
            ->assertJsonPath('user.role', 'customer');
    }

    public function test_registration_is_rejected_when_email_or_phone_is_already_registered(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'phone' => '081234567890',
            'password' => Hash::make('Secret123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $duplicateEmailResponse = $this->postJson('/api/register', [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'customer',
        ]);

        $duplicateEmailResponse->assertStatus(422)
            ->assertJsonPath('message', 'Email atau nomor ponsel sudah terdaftar')
            ->assertJsonValidationErrors(['email'])
            ->assertJsonPath('errors.email.0', 'Email atau nomor ponsel sudah terdaftar');

        $duplicatePhoneResponse = $this->postJson('/api/register', [
            'name' => 'Another Mitra',
            'phone' => '081234567890',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'mitra',
        ]);

        $duplicatePhoneResponse->assertStatus(422)
            ->assertJsonPath('message', 'Email atau nomor ponsel sudah terdaftar')
            ->assertJsonValidationErrors(['phone'])
            ->assertJsonPath('errors.phone.0', 'Email atau nomor ponsel sudah terdaftar');
    }

    public function test_registration_rejects_admin_role(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Unauthorized Admin',
            'email' => 'fakeadmin@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['role']);

        $this->assertDatabaseMissing('users', [
            'email' => 'fakeadmin@example.com',
        ]);
    }

    public function test_mitra_login_using_phone_number_succeeds_and_returns_correct_role(): void
    {
        User::create([
            'name' => 'Budi Cleaner',
            'email' => null,
            'phone' => '081398765432',
            'password' => Hash::make('MitraPass123!'),
            'role' => User::ROLE_MITRA,
        ]);

        $response = $this->postJson('/api/login', [
            'login' => '081398765432',
            'password' => 'MitraPass123!',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'phone', 'role'],
            ])
            ->assertJsonPath('user.name', 'Budi Cleaner')
            ->assertJsonPath('user.phone', '081398765432')
            ->assertJsonPath('user.role', 'mitra');

        $this->assertNotEmpty($response->json('token'));
    }

    public function test_sanctum_protected_me_and_logout_endpoints(): void
    {
        $this->getJson('/api/me')->assertStatus(401);

        $user = User::create([
            'name' => 'Admin Rapi',
            'email' => 'admin@rapi.in',
            'phone' => null,
            'password' => Hash::make('AdminPass123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'login' => 'admin@rapi.in',
            'password' => 'AdminPass123!',
        ]);

        $token = $loginResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'admin');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Logout berhasil.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_auth_and_role_placeholder_views_render_successfully(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('/images/logo-rapiin.png')
            ->assertSee('Selamat Datang Kembali');

        $this->get('/register')
            ->assertStatus(200)
            ->assertSee('/images/logo-rapiin.png')
            ->assertSee('Buat Akun Rapi.in');

        $this->get('/customer/beranda')->assertStatus(200);
        $this->get('/mitra/verifikasi')->assertStatus(200);
        $this->get('/admin/dashboard')->assertStatus(200);
    }
}
