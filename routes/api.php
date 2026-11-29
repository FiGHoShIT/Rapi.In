<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MitraVerificationController;
use App\Http\Controllers\Api\ServiceCatalogController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/services', [ServiceCatalogController::class, 'index']);
Route::post('/services/calculate', [ServiceCatalogController::class, 'calculate']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:mitra')->prefix('mitra')->group(function () {
        Route::post('/verifikasi', [MitraVerificationController::class, 'store']);
        Route::get('/verifikasi/status', [MitraVerificationController::class, 'status']);

        Route::middleware('mitra.verified')->group(function () {
            Route::get('/dashboard', [MitraVerificationController::class, 'dashboard']);
            Route::get('/orders', [MitraVerificationController::class, 'orders']);
        });
    });
});
