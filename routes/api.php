<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\BookingProgressController;
use App\Http\Controllers\Api\MitraVerificationController;
use App\Http\Controllers\Api\PartnerOrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReviewAndEscrowController;
use App\Http\Controllers\Api\ServiceCatalogController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth-register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth-login');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:otp-request');
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyForgotPasswordOtp'])->middleware('throttle:otp-verify');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:otp-verify');
Route::post('/auth/whatsapp/request-otp', [AuthController::class, 'requestWhatsappOtp'])->middleware('throttle:otp-request');
Route::post('/auth/whatsapp/verify-otp', [AuthController::class, 'verifyWhatsappOtp'])->middleware('throttle:otp-verify');

Route::get('/services', [ServiceCatalogController::class, 'index']);
Route::post('/services/calculate', [ServiceCatalogController::class, 'calculate']);
Route::post('/payments/webhook', [PaymentController::class, 'webhook'])->middleware('throttle:payment-webhook');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'updateProfile']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/mitras', [ReviewAndEscrowController::class, 'listMitras']);
    Route::get('/mitras/{id}/public-profile', [ReviewAndEscrowController::class, 'mitraPublicProfile']);

    Route::middleware('role:customer')->group(function () {
        Route::get('/customer/profile', [ProfileController::class, 'showCustomer']);
        Route::match(['put', 'patch'], '/customer/profile', [ProfileController::class, 'updateCustomer']);
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::get('/bookings/history', [BookingController::class, 'history']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::get('/bookings/{id}', [BookingController::class, 'show']);
        Route::post('/bookings/{booking}/confirm-complete', [ReviewAndEscrowController::class, 'confirmComplete']);
        Route::post('/bookings/{booking}/dispute', [ReviewAndEscrowController::class, 'dispute']);
        Route::post('/bookings/{booking}/payments', [PaymentController::class, 'store']);
        Route::get('/payments/{payment}', [PaymentController::class, 'show']);
        Route::post('/payments/{payment}/simulate', [PaymentController::class, 'simulate']);
    });

    Route::middleware('role:mitra')->prefix('mitra')->group(function () {
        Route::get('/profile', [ProfileController::class, 'showMitra']);
        Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'updateMitra']);
        Route::post('/verifikasi', [MitraVerificationController::class, 'store']);
        Route::get('/verifikasi/status', [MitraVerificationController::class, 'status']);

        Route::middleware('mitra.verified')->group(function () {
            Route::get('/dashboard', [MitraVerificationController::class, 'dashboard']);
            Route::patch('/availability', [PartnerOrderController::class, 'updateAvailability']);
            Route::get('/orders', [PartnerOrderController::class, 'index']);
            Route::get('/orders/{id}', [PartnerOrderController::class, 'show']);
            Route::post('/orders/{id}/accept', [PartnerOrderController::class, 'accept']);
            Route::post('/orders/{id}/reject', [PartnerOrderController::class, 'reject']);
            Route::patch('/orders/{id}/status', [PartnerOrderController::class, 'updateStatus']);
            Route::post('/orders/{booking}/review-customer', [ReviewAndEscrowController::class, 'reviewCustomer']);
        });
    });

    Route::middleware('role:mitra,admin')->group(function () {
        Route::get('/customers/{id}/public-profile', [ReviewAndEscrowController::class, 'customerPublicProfile']);
    });

    Route::middleware(['role:mitra', 'mitra.verified'])->group(function () {
        Route::post('/bookings/{booking}/evidences', [BookingProgressController::class, 'storeEvidence']);
        Route::match(['patch', 'post'], '/bookings/{booking}/progress', [BookingProgressController::class, 'updateProgress']);
    });

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/mitra/pending', [AdminController::class, 'pendingMitras']);
        Route::patch('/mitra/{id}/verify', [AdminController::class, 'verifyMitra']);
        Route::get('/transactions', [AdminController::class, 'transactions']);
        Route::get('/transactions/export', [AdminController::class, 'exportTransactions']);
        Route::get('/transactions/{id}', [AdminController::class, 'showTransaction']);
        Route::patch('/transactions/{id}/audit', [AdminController::class, 'auditTransaction']);
        Route::patch('/transactions/{id}/escrow', [AdminController::class, 'resolveEscrow']);
    });
});
