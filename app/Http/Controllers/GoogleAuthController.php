<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user to Google OAuth consent screen using Laravel Socialite.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $host = strtolower((string) $request->getHost());
        $appUrl = rtrim((string) config('app.url', ''), '/');
        $appHost = strtolower((string) parse_url($appUrl, PHP_URL_HOST));
        $appScheme = strtolower((string) parse_url($appUrl, PHP_URL_SCHEME));

        // Canonicalize ephemeral Vercel deployment preview URLs (e.g. rapi-xxxxx-team.vercel.app)
        // to the registered production domain so Google OAuth redirect_uri always matches.
        if (
            $appScheme === 'https'
            && $appHost !== ''
            && $host !== $appHost
            && str_ends_with($host, '.vercel.app')
            && str_contains($host, '-')
        ) {
            $query = $request->getQueryString();
            $target = $appUrl.'/auth/google/redirect'.($query ? '?'.$query : '');

            return redirect()->away($target);
        }

        $mode = $request->query('mode') === 'desktop' ? 'desktop' : 'mobile';
        $remember = filter_var($request->query('remember', '1'), FILTER_VALIDATE_BOOLEAN);

        $request->session()->put('google_auth_mode', $mode);
        $request->session()->put('google_auth_remember', $remember);

        $clientId = trim((string) config('services.google.client_id', ''));
        $clientSecret = trim((string) config('services.google.client_secret', ''));

        if ($clientId === '' || $clientSecret === '') {
            $loginPath = $mode === 'desktop' ? '/desktop/login' : '/login';

            return redirect($loginPath.'?google_error='.urlencode(
                'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET pada file .env terlebih dahulu.'
            ));
        }

        config(['services.google.redirect' => $request->getSchemeAndHttpHost().'/auth/google/callback']);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback, link/create user safely, issue Sanctum token, and hand off with no-store headers (SEC-09).
     */
    public function callback(Request $request): Response|RedirectResponse
    {
        $mode = $request->session()->pull('google_auth_mode', 'mobile');
        $remember = (bool) $request->session()->pull('google_auth_remember', true);
        $loginPath = $mode === 'desktop' ? '/desktop/login' : '/login';
        config(['services.google.redirect' => $request->getSchemeAndHttpHost().'/auth/google/callback']);

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'host' => $request->getHost(),
                'has_code' => $request->has('code'),
                'has_state' => $request->has('state'),
                'oauth_error' => $request->query('error'),
            ]);

            return redirect($loginPath.'?google_error='.urlencode(
                'Autentikasi Google dibatalkan atau gagal diproses. Pastikan URL callback sudah terdaftar di Google Cloud Console dan coba lagi.'
            ));
        }

        $rawGoogleProfile = is_array($googleUser->user ?? null) ? $googleUser->user : [];
        if (array_key_exists('email_verified', $rawGoogleProfile) && $rawGoogleProfile['email_verified'] === false) {
            return redirect($loginPath.'?google_error='.urlencode(
                'Email akun Google Anda belum terverifikasi. Gunakan akun Google dengan email terverifikasi.'
            ));
        }

        $googleId = (string) $googleUser->getId();
        $email = $googleUser->getEmail() ? strtolower(trim((string) $googleUser->getEmail())) : null;
        $name = trim((string) ($googleUser->getName() ?: 'Pengguna Google'));
        $avatar = $googleUser->getAvatar();

        $user = User::where('google_id', $googleId)
            ->when($email, fn ($q) => $q->orWhere('email', $email))
            ->first();

        if ($user && $user->role === User::ROLE_ADMIN) {
            return redirect($loginPath.'?google_error='.urlencode(
                'Akun Admin wajib masuk menggunakan email dan kata sandi.'
            ));
        }

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => null,
                'password' => Hash::make(Str::random(32)),
                'role' => User::ROLE_CUSTOMER,
                'google_id' => $googleId,
                'avatar' => $avatar,
            ]);
        } else {
            $updates = [];
            $isFirstGoogleLink = ! $user->google_id;
            if ($isFirstGoogleLink) {
                $updates['google_id'] = $googleId;
            }
            $hasCustomUploadedAvatar = str_starts_with((string) ($user->avatar ?? ''), 'avatars/');
            if ($avatar && ! $hasCustomUploadedAvatar && $user->avatar !== $avatar) {
                $updates['avatar'] = $avatar;
            }
            if ($updates !== []) {
                $user->update($updates);
            }
            // Prevent pre-account hijacking when linking an existing email account for the first time
            if ($isFirstGoogleLink) {
                $user->tokens()->delete();
            }
        }

        $expiresAt = $remember ? now()->addDays(30) : now()->addDay();
        $token = $user->createToken('google_oauth_token', ['*'], $expiresAt)->plainTextToken;

        $userPayload = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'avatar' => $user->avatar,
            'avatar_url' => $user->avatar_url,
        ];

        $verificationStatus = null;
        if ($user->role === User::ROLE_MITRA) {
            $user->load('mitraVerification');
            $verificationStatus = $user->verification_status;
            $userPayload['verification_status'] = $verificationStatus;
            $userPayload['is_online'] = (bool) $user->is_online;
        }

        return response()
            ->view('auth.google-callback', [
                'token' => $token,
                'user' => $userPayload,
                'remember' => $remember,
                'mode' => $mode,
                'verificationStatus' => $verificationStatus,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private')
            ->header('Pragma', 'no-cache');
    }
}
