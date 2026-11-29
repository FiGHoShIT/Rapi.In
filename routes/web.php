<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::view('/customer/beranda', 'customer.beranda')->name('customer.beranda');
Route::view('/customer/kalkulator', 'customer.kalkulator')->name('customer.kalkulator');

Route::view('/mitra/verifikasi', 'mitra.verifikasi')->name('mitra.verifikasi');
Route::view('/mitra/pending', 'mitra.pending')->name('mitra.pending');

Route::get('/mitra/dashboard', function () {
    return view('placeholders.role-dashboard', [
        'title' => 'Dashboard Mitra Cleaner',
        'subtitle' => 'Akun Anda telah terverifikasi. Siap menerima pesanan kebersihan Rapi.in.',
        'badge' => 'Mitra Terverifikasi',
        'expectedRole' => 'mitra',
        'apiEndpoint' => '/api/mitra/dashboard',
    ]);
})->middleware('mitra.verified')->name('mitra.dashboard');

Route::get('/admin/dashboard', function () {
    return view('placeholders.role-dashboard', [
        'title' => 'Dashboard Admin',
        'subtitle' => 'Halaman placeholder panel operasional admin Rapi.in.',
        'badge' => 'Administrator',
        'expectedRole' => 'admin',
        'apiEndpoint' => '/api/me',
    ]);
})->name('admin.dashboard');
