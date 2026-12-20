<?php

namespace Tests\Feature;

use App\Models\MitraVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileAndEarningsTest extends TestCase
{
    use RefreshDatabase;

    private string $iphoneUa = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

    public function test_mobile_profile_and_earnings_views_render_with_proper_links(): void
    {
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/customer/profil')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Simpan Biodata');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/mitra/profil')
            ->assertOk()
            ->assertSee('Profil Clean Hero')
            ->assertSee('Rincian')
            ->assertSee('/mitra/pendapatan');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/mitra/pendapatan')
            ->assertOk()
            ->assertSee('Pendapatan Clean Hero')
            ->assertSee('Saldo Dapat Ditarik')
            ->assertSee('Tarik Saldo Sekarang');
    }

    public function test_authenticated_user_can_update_profile_via_patch_me(): void
    {
        $customer = User::factory()->create([
            'name' => 'Siti Lama',
            'email' => 'siti@rapi.in',
            'phone' => '081200000001',
            'role' => User::ROLE_CUSTOMER,
        ]);

        Sanctum::actingAs($customer);

        $response = $this->patchJson('/api/me', [
            'name' => 'Siti Baru',
            'email' => 'siti.baru@rapi.in',
            'phone' => '081299998888',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Biodata berhasil disimpan.')
            ->assertJsonPath('user.name', 'Siti Baru')
            ->assertJsonPath('user.email', 'siti.baru@rapi.in')
            ->assertJsonPath('user.phone', '081299998888');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Siti Baru',
            'email' => 'siti.baru@rapi.in',
            'phone' => '081299998888',
        ]);
    }

    public function test_verified_mitra_can_access_mobile_mitra_profil_and_pendapatan_and_update_profile(): void
    {
        $mitra = User::factory()->create([
            'name' => 'Budi Mitra',
            'email' => 'budi.mitra@rapi.in',
            'phone' => '081311112222',
            'role' => User::ROLE_MITRA,
            'is_online' => true,
        ]);

        MitraVerification::create([
            'user_id' => $mitra->id,
            'ktp_path' => 'mitra/ktp/test.jpg',
            'skck_path' => 'mitra/skck/test.jpg',
            'status' => MitraVerification::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        Sanctum::actingAs($mitra);

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/mitra/profil')
            ->assertOk()
            ->assertSee('Rincian');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/mitra/pendapatan')
            ->assertOk();

        $this->patchJson('/api/me', [
            'name' => 'Budi Santoso Updated',
            'email' => 'budi.mitra@rapi.in',
            'phone' => '081311112222',
        ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Budi Santoso Updated')
            ->assertJsonPath('user.is_online', true);
    }
}
