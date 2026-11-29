<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::get('/customer/beranda', function () {
    return view('placeholders.role-dashboard', [
        'title' => 'Beranda Pelanggan',
        'subtitle' => 'Halaman placeholder beranda pelanggan Rapi.in (Sprint selanjutnya).',
        'badge' => 'Pelanggan Eco-Friendly',
        'expectedRole' => 'customer',
    ]);
})->name('customer.beranda');

Route::get('/mitra/verifikasi', function () {
    return view('placeholders.role-dashboard', [
        'title' => 'Verifikasi Mitra Cleaner',
        'subtitle' => 'Halaman placeholder onboarding dan verifikasi mitra Rapi.in.',
        'badge' => 'Mitra Cleaner',
        'expectedRole' => 'mitra',
    ]);
})->name('mitra.verifikasi');

Route::get('/admin/dashboard', function () {
    return view('placeholders.role-dashboard', [
        'title' => 'Dashboard Admin',
        'subtitle' => 'Halaman placeholder panel operasional admin Rapi.in.',
        'badge' => 'Administrator',
        'expectedRole' => 'admin',
    ]);
})->name('admin.dashboard');
