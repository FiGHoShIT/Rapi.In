<?php

namespace Tests\Feature;

use App\Services\DeviceDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceDetectionTest extends TestCase
{
    use RefreshDatabase;

    private string $desktopUa = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
    private string $macUa = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15';
    private string $iphoneUa = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';
    private string $androidUa = 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.144 Mobile Safari/537.36';

    public function test_desktop_user_agent_redirects_mobile_routes_to_desktop_versions(): void
    {
        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/')
            ->assertOk()
            ->assertSee('Masuk ke Website');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/login')
            ->assertRedirect('/desktop/login');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/register')
            ->assertRedirect('/desktop/register');

        $this->withHeader('User-Agent', $this->macUa)
            ->get('/customer/beranda')
            ->assertRedirect('/desktop/customer/beranda');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/customer/kalkulator?package=deep-clean-kos')
            ->assertRedirect('/desktop/customer/kalkulator?package=deep-clean-kos');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/mitra/dashboard')
            ->assertRedirect('/desktop/mitra/dashboard');
    }

    public function test_desktop_auth_navigation_login_to_register_and_back_stays_in_desktop_even_with_stale_mobile_cookie(): void
    {
        // Even if a stale mobile cookie existed on a desktop browser, opening /desktop/login or /desktop/register
        // MUST keep the user on desktop and expire the stale mobile override cookie (never kick to mobile /register or /login).
        $resLogin = $this->withHeader('User-Agent', $this->desktopUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'mobile')
            ->get('/desktop/login');
        $resLogin->assertOk()->assertSee('/desktop/register');

        $resRegister = $this->withHeader('User-Agent', $this->desktopUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'mobile')
            ->get('/desktop/register');
        $resRegister->assertOk()->assertSee('/desktop/login');

        // Normal desktop auth flow without cookies stays 200 on both desktop login and register
        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/desktop/login')
            ->assertOk()
            ->assertSee('Masuk ke Akun Rapi.in');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/desktop/register')
            ->assertOk()
            ->assertSee('Buat Akun Baru');
    }

    public function test_smartphone_user_agent_redirects_desktop_routes_to_smartphone_versions(): void
    {
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/desktop/login')
            ->assertRedirect('/login');

        $this->withHeader('User-Agent', $this->androidUa)
            ->get('/desktop/register')
            ->assertRedirect('/register');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/desktop/customer/beranda')
            ->assertRedirect('/customer/beranda');

        $this->withHeader('User-Agent', $this->androidUa)
            ->get('/desktop/customer/riwayat')
            ->assertRedirect('/customer/riwayat');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/desktop/mitra/pendapatan')
            ->assertRedirect('/mitra/pendapatan');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/mitra/pendapatan')
            ->assertRedirect('/desktop/mitra/pendapatan');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/desktop/customer/profil')
            ->assertRedirect('/customer/profil');

        $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/mitra/profil')
            ->assertRedirect('/desktop/mitra/profil');
    }

    public function test_smartphone_user_agent_serves_mobile_routes_with_200(): void
    {
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/login')
            ->assertOk()
            ->assertSee('Buka Versi Desktop');

        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/register')
            ->assertOk()
            ->assertSee('Buka Versi Desktop');

        $this->withHeader('User-Agent', $this->androidUa)
            ->get('/customer/beranda')
            ->assertOk()
            ->assertSee('Buka Versi Desktop');
    }

    public function test_desktop_user_agent_serves_all_desktop_routes_with_200(): void
    {
        $desktopUrls = [
            '/desktop/login',
            '/desktop/register',
            '/desktop/customer/beranda',
            '/desktop/customer/kalkulator',
            '/desktop/customer/pesan',
            '/desktop/customer/pembayaran/1',
            '/desktop/customer/invoice/1',
            '/desktop/customer/riwayat',
            '/desktop/customer/profil',
            '/desktop/customer/pesanan/1',
            '/desktop/mitra/verifikasi',
            '/desktop/mitra/pending',
            '/desktop/mitra/dashboard',
            '/desktop/mitra/pesanan/1',
            '/desktop/mitra/pesanan/1/progres',
            '/desktop/mitra/pendapatan',
            '/desktop/mitra/profil',
        ];

        foreach ($desktopUrls as $url) {
            $this->withHeader('User-Agent', $this->desktopUa)
                ->get($url)
                ->assertOk();
        }
    }

    public function test_manual_device_query_override_sets_cookie_and_respects_preference(): void
    {
        // Desktop user switching to mobile view manually
        $response = $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/desktop/customer/beranda?device=mobile');

        $response->assertRedirect('/customer/beranda');
        $response->assertPlainCookie(DeviceDetector::COOKIE_NAME, 'mobile');

        // Subsequent mobile route navigation stays on mobile without redirecting back to /desktop/*
        $this->withHeader('User-Agent', $this->desktopUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'mobile')
            ->get('/login')
            ->assertOk();

        $this->withHeader('User-Agent', $this->desktopUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'mobile')
            ->get('/register')
            ->assertOk();

        // Mobile user switching to desktop view manually
        $response2 = $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/customer/beranda?device=desktop');

        $response2->assertRedirect('/desktop/customer/beranda');
        $response2->assertPlainCookie(DeviceDetector::COOKIE_NAME, 'desktop');

        // Subsequent request with cookie stays on desktop without loop
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'desktop')
            ->get('/desktop/customer/beranda')
            ->assertOk();
    }

    public function test_client_hints_mobile_header_routes_to_mobile(): void
    {
        $this->withHeaders([
            'User-Agent' => $this->desktopUa,
            'Sec-CH-UA-Mobile' => '?1',
        ])
            ->get('/desktop/login')
            ->assertRedirect('/login');
    }

    public function test_admin_and_api_routes_are_never_redirected_by_device_detection(): void
    {
        $this->withHeader('User-Agent', $this->iphoneUa)
            ->get('/api/services')
            ->assertOk();

        $res = $this->withHeader('User-Agent', $this->desktopUa)
            ->get('/admin/dashboard');
        $this->assertNotEquals('/desktop/admin/dashboard', $res->headers->get('Location'));
    }

    public function test_android_native_app_stays_on_mobile_routes_and_hides_desktop_switcher(): void
    {
        $androidAppUa = $this->androidUa . ' RapiInAndroidApp/1.0';

        $this->withHeader('User-Agent', $androidAppUa)
            ->get('/login')
            ->assertOk()
            ->assertDontSee('Buka Versi Desktop');

        $this->withHeader('User-Agent', $androidAppUa)
            ->get('/desktop/customer/beranda')
            ->assertRedirect('/customer/beranda');

        $this->withHeader('User-Agent', $androidAppUa)
            ->withUnencryptedCookie(DeviceDetector::COOKIE_NAME, 'desktop')
            ->get('/customer/beranda')
            ->assertOk()
            ->assertDontSee('Buka Versi Desktop');
    }
}
