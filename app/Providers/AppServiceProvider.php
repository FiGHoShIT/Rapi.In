<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        $tooManyResponse = fn (string $message) => fn (Request $request, array $headers) => response()->json([
            'message' => $message,
        ], 429, $headers);

        RateLimiter::for('auth-login', function (Request $request) use ($tooManyResponse) {
            $loginKey = strtolower(trim((string) $request->input('login', '')));

            return Limit::perMinute(10)
                ->by($request->ip().'|'.$loginKey)
                ->response($tooManyResponse('Terlalu banyak percobaan masuk. Coba lagi dalam 1 menit.'));
        });

        RateLimiter::for('auth-register', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinutes(10, 5)
                ->by((string) $request->ip())
                ->response($tooManyResponse('Terlalu banyak permintaan pendaftaran dari perangkat ini. Coba lagi nanti.'));
        });

        RateLimiter::for('otp-request', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinute(5)
                ->by((string) $request->ip())
                ->response($tooManyResponse('Terlalu banyak permintaan kode OTP. Tunggu 1 menit lalu coba lagi.'));
        });

        RateLimiter::for('otp-verify', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinute(10)
                ->by((string) $request->ip())
                ->response($tooManyResponse('Terlalu banyak percobaan verifikasi OTP. Tunggu 1 menit lalu coba lagi.'));
        });

        RateLimiter::for('payment-webhook', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinute(60)
                ->by((string) $request->ip())
                ->response($tooManyResponse('Terlalu banyak permintaan webhook.'));
        });
    }
}
