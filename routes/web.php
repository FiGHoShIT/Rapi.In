<?php

use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PrivateMediaController;
use App\Http\Controllers\WebPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Device-Aware Smartphone & Desktop Routes
|--------------------------------------------------------------------------
| Middleware `device.detect` inspects User-Agent, Client Hints, and the
| optional `?device=desktop|mobile` switcher cookie (`rapiin_device`):
| - Desktop UA -> redirects smartphone routes to `/desktop/*`
| - Smartphone UA -> redirects `/desktop/*` routes back to smartphone routes
| - Admin routes (`/admin/*`) are untouched since they are desktop-only.
*/

Route::middleware('device.detect')->group(function () {
    Route::get('/', function () {
        return response(file_get_contents(public_path('promo.html')), 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    })->name('promo.home');

    Route::get('/promo', function () {
        return response(file_get_contents(public_path('promo.html')), 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    })->name('promo');

    // Smartphone / Mobile Auth, Customer & Mitra Routes
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/lupa-sandi', 'auth.forgot-password')->name('password.forgot');

    Route::view('/customer/beranda', 'customer.beranda')->name('customer.beranda');
    Route::view('/customer/mitra', 'customer.mitra-list')->name('customer.mitra.index');
    Route::get('/customer/mitra/{id}', [WebPageController::class, 'customerMitraShow'])->name('customer.mitra.show');
    Route::view('/customer/kalkulator', 'customer.kalkulator')->name('customer.kalkulator');
    Route::view('/customer/pesan', 'customer.pesan')->name('customer.pesan');
    Route::get('/customer/pesanan/{booking}', [WebPageController::class, 'customerPesananShow'])->name('customer.pesanan.show');
    Route::view('/customer/riwayat', 'customer.riwayat')->name('customer.riwayat');
    Route::view('/customer/profil', 'customer.profil')->name('customer.profil');
    Route::get('/customer/pembayaran/{booking}', [CustomerPaymentController::class, 'pembayaran'])->name('customer.pembayaran');
    Route::get('/customer/invoice/{booking}', [CustomerPaymentController::class, 'invoice'])->name('customer.invoice');

    Route::view('/mitra/verifikasi', 'mitra.verifikasi')->name('mitra.verifikasi');
    Route::view('/mitra/pending', 'mitra.pending')->name('mitra.pending');

    Route::view('/mitra/dashboard', 'mitra.dashboard')
        ->middleware('mitra.verified')
        ->name('mitra.dashboard');

    Route::get('/mitra/pesanan/{id}', [WebPageController::class, 'mitraPesananShow'])
        ->middleware('mitra.verified')
        ->name('mitra.pesanan.show');

    Route::get('/mitra/pesanan/{booking}/progres', [WebPageController::class, 'mitraPesananProgres'])
        ->middleware('mitra.verified')
        ->name('mitra.pesanan.progres');

    Route::get('/mitra/pelanggan/{id}', [WebPageController::class, 'mitraCustomerShow'])
        ->middleware('mitra.verified')
        ->name('mitra.customer.show');

    Route::view('/mitra/profil', 'mitra.profil')
        ->middleware('mitra.verified')
        ->name('mitra.profil');

    Route::view('/mitra/pendapatan', 'mitra.pendapatan')
        ->middleware('mitra.verified')
        ->name('mitra.pendapatan');

    // Desktop Routes (/desktop/*)
    Route::prefix('desktop')->name('desktop.')->group(function () {
        Route::redirect('/', '/desktop/login');
        Route::view('/login', 'desktop.auth.login')->name('login');
        Route::view('/register', 'desktop.auth.register')->name('register');
        Route::view('/lupa-sandi', 'desktop.auth.forgot-password')->name('password.forgot');

        Route::view('/customer/beranda', 'desktop.customer.beranda')->name('customer.beranda');
        Route::view('/customer/mitra', 'desktop.customer.mitra-list')->name('customer.mitra.index');
        Route::get('/customer/mitra/{id}', [WebPageController::class, 'desktopCustomerMitraShow'])->name('customer.mitra.show');
        Route::view('/customer/kalkulator', 'desktop.customer.kalkulator')->name('customer.kalkulator');
        Route::view('/customer/pesan', 'desktop.customer.pesan')->name('customer.pesan');
        Route::get('/customer/pesanan/{booking}', [WebPageController::class, 'desktopCustomerPesananShow'])->name('customer.pesanan.show');
        Route::view('/customer/riwayat', 'desktop.customer.riwayat')->name('customer.riwayat');
        Route::view('/customer/profil', 'desktop.customer.profil')->name('customer.profil');
        Route::get('/customer/pembayaran/{booking}', [CustomerPaymentController::class, 'desktopPembayaran'])->name('customer.pembayaran');
        Route::get('/customer/invoice/{booking}', [CustomerPaymentController::class, 'desktopInvoice'])->name('customer.invoice');

        Route::view('/mitra/verifikasi', 'desktop.mitra.verifikasi')->name('mitra.verifikasi');
        Route::view('/mitra/pending', 'desktop.mitra.pending')->name('mitra.pending');

        Route::view('/mitra/dashboard', 'desktop.mitra.dashboard')
            ->middleware('mitra.verified')
            ->name('mitra.dashboard');

        Route::get('/mitra/pesanan/{id}', [WebPageController::class, 'desktopMitraPesananShow'])
            ->middleware('mitra.verified')
            ->name('mitra.pesanan.show');

        Route::get('/mitra/pesanan/{booking}/progres', [WebPageController::class, 'desktopMitraPesananProgres'])
            ->middleware('mitra.verified')
            ->name('mitra.pesanan.progres');

        Route::get('/mitra/pelanggan/{id}', [WebPageController::class, 'desktopMitraCustomerShow'])
            ->middleware('mitra.verified')
            ->name('mitra.customer.show');

        Route::view('/mitra/pendapatan', 'desktop.mitra.pendapatan')
            ->middleware('mitra.verified')
            ->name('mitra.pendapatan');

        Route::view('/mitra/profil', 'desktop.mitra.profil')
            ->middleware('mitra.verified')
            ->name('mitra.profil');
    });
});

// Google OAuth Routes (Laravel Socialite — untouched by device.detect)
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::get('/auth/google/apk-handoff', [GoogleAuthController::class, 'apkHandoff'])->name('auth.google.apk-handoff');

// Signed Private Media Routes (KYC KTP/SKCK & Before-After Evidence — SEC-05)
Route::get('/media/verifications/{verification}/{type}', [PrivateMediaController::class, 'verification'])
    ->whereIn('type', ['ktp', 'skck'])
    ->middleware('signed:relative')
    ->name('media.verification');

Route::get('/media/evidences/{evidence}/{type}', [PrivateMediaController::class, 'evidence'])
    ->whereIn('type', ['before', 'after'])
    ->middleware('signed:relative')
    ->name('media.evidence');

Route::get('/media/reviews/{review}', [PrivateMediaController::class, 'review'])
    ->middleware('signed:relative')
    ->name('media.review');

// Public Profile Avatars (Customer & Mitra — strictly namespaced to avatars/)
Route::get('/media/avatars/{user}', [PrivateMediaController::class, 'avatar'])
    ->name('media.avatar');

// Legal Pages (Ketentuan Layanan & Kebijakan Privasi)
Route::view('/ketentuan-layanan', 'legal.terms')->name('legal.terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('legal.privacy');

// Admin Dashboard Routes (Desktop-first SB-09, untouched by device.detect)
Route::middleware('admin.web')->group(function () {
    Route::view('/admin/dashboard', 'admin.verifikasi-mitra')->name('admin.dashboard');
    Route::view('/admin/mitra/pending', 'admin.verifikasi-mitra')->name('admin.mitra.pending');
    Route::view('/admin/transactions', 'admin.monitoring-transaksi')->name('admin.transactions.index');
    Route::get('/admin/transactions/{id}', [WebPageController::class, 'adminTransactionShow'])->name('admin.transactions.show');
    Route::view('/admin/audit-laporan', 'admin.audit-laporan')->name('admin.audit.index');
});
