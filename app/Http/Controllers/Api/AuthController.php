<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\OtpDeliveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(private readonly OtpDeliveryService $otpService)
    {
    }

    /**
     * Format user payload and attach verification_status for mitra accounts.
     *
     * @return array<string, mixed>
     */
    private function formatUser(User $user): array
    {
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'avatar' => $user->avatar,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];

        if ($user->role === User::ROLE_MITRA) {
            $user->load('mitraVerification');
            $data['verification_status'] = $user->verification_status;
            $data['is_online'] = (bool) $user->is_online;
        }

        return $data;
    }

    /**
     * Find a user by email or normalized Indonesian phone number.
     */
    private function findUserByIdentifier(string $identifier): ?User
    {
        $trimmed = trim($identifier);
        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', strtolower($trimmed))->first();
        }

        $norm = $this->otpService->normalizePhone($trimmed);

        return User::where('phone', $trimmed)
            ->orWhere('phone', $norm['local'])
            ->orWhere('phone', $norm['international'])
            ->orWhere('phone', '+' . $norm['international'])
            ->orWhere('email', strtolower($trimmed))
            ->first();
    }

    /**
     * Register a new customer or mitra user and issue a Sanctum token.
     */
    public function register(Request $request): JsonResponse
    {
        $request->merge([
            'email' => $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null,
            'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
        ]);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required_without:phone', 'nullable', 'string', 'email', 'max:255', 'unique:users,email'],
                'phone' => ['required_without:email', 'nullable', 'string', 'max:20', 'unique:users,phone'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role' => ['sometimes', 'nullable', 'string', Rule::in([User::ROLE_CUSTOMER, User::ROLE_MITRA])],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required_without' => 'Email atau nomor ponsel wajib diisi.',
                'phone.required_without' => 'Email atau nomor ponsel wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email atau nomor ponsel sudah terdaftar',
                'phone.unique' => 'Email atau nomor ponsel sudah terdaftar',
                'phone.max' => 'Nomor ponsel maksimal 20 karakter.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'role.in' => 'Peran akun hanya boleh customer atau mitra.',
            ]
        );

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'] ?? User::ROLE_CUSTOMER,
        ]);

        $expiresAt = now()->addDays(7);
        $token = $user->createToken('auth_token', ['*'], $expiresAt)->plainTextToken;

        $payload = [
            'message' => 'Registrasi berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'remember' => true,
            'expires_at' => $expiresAt->toIso8601String(),
            'user' => $this->formatUser($user),
        ];

        if ($user->role === User::ROLE_MITRA) {
            $payload['verification_status'] = $user->verification_status;
        }

        return response()->json($payload, 201);
    }

    /**
     * Authenticate a user using email or phone number and issue a Sanctum token.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'login' => ['required', 'string'],
                'password' => ['required', 'string'],
                'remember' => ['sometimes', 'boolean'],
            ],
            [
                'login.required' => 'Email atau nomor ponsel wajib diisi.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        $user = $this->findUserByIdentifier($validated['login']);

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email/nomor ponsel atau kata sandi salah.',
                'errors' => [
                    'login' => ['Email/nomor ponsel atau kata sandi salah.'],
                ],
            ], 401);
        }

        $remember = filter_var($request->input('remember', false), FILTER_VALIDATE_BOOLEAN);
        $expiresAt = $remember ? now()->addDays(30) : now()->addDay();
        $token = $user->createToken('auth_token', ['*'], $expiresAt)->plainTextToken;

        $payload = [
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'remember' => $remember,
            'expires_at' => $expiresAt->toIso8601String(),
            'user' => $this->formatUser($user),
        ];

        if ($user->role === User::ROLE_MITRA) {
            $payload['verification_status'] = $user->verification_status;
        }

        return response()->json($payload);
    }

    /**
     * Send a 6-digit password reset OTP via Email or WhatsApp (hybrid delivery).
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'identifier' => ['required', 'string', 'max:255'],
            ],
            [
                'identifier.required' => 'Masukkan email atau nomor WhatsApp yang terdaftar.',
            ]
        );

        $identifier = trim($validated['identifier']);
        $user = $this->findUserByIdentifier($identifier);

        if (! $user) {
            return response()->json([
                'message' => 'Akun dengan email atau nomor WhatsApp tersebut tidak ditemukan.',
                'errors' => [
                    'identifier' => ['Akun dengan email atau nomor WhatsApp tersebut tidak ditemukan.'],
                ],
            ], 404);
        }

        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $channel = $isEmail ? 'email' : 'whatsapp';
        $target = $isEmail ? (string) $user->email : (string) ($user->phone ?: $identifier);

        $cooldown = $this->otpService->remainingCooldownSeconds($target, $channel, OtpCode::PURPOSE_PASSWORD_RESET);
        if ($cooldown > 0) {
            return response()->json([
                'message' => "Tunggu {$cooldown} detik sebelum meminta kode OTP reset kata sandi baru.",
                'retry_after_seconds' => $cooldown,
            ], 429);
        }

        try {
            $delivery = $this->otpService->issue(
                $target,
                $channel,
                OtpCode::PURPOSE_PASSWORD_RESET,
                'Kode reset kata sandi Rapi.in Anda adalah :code. Berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.'
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 503);
        }

        $payload = [
            'message' => $delivery['delivery_mode'] === 'local_demo'
                ? 'Kode reset 6 digit berhasil dibuat (Mode Hybrid Lokal — belum tersambung SMTP/WA Gateway).'
                : ($channel === 'email'
                    ? 'Kode reset 6 digit telah dikirim ke email Anda.'
                    : 'Kode reset 6 digit telah dikirim ke WhatsApp Anda.'),
            'channel' => $channel,
            'delivery_mode' => $delivery['delivery_mode'],
            'masked_target' => $delivery['masked_target'],
            'expires_in_minutes' => $delivery['expires_in_minutes'],
        ];

        if ($delivery['demo_otp'] !== null) {
            $payload['demo_otp'] = $delivery['demo_otp'];
        }

        return response()->json($payload);
    }

    /**
     * Step 2: Verify the 6-digit password reset OTP and issue a short-lived single-use reset token.
     */
    public function verifyForgotPasswordOtp(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'identifier' => ['required', 'string', 'max:255'],
                'otp' => ['required', 'string', 'size:6'],
            ],
            [
                'identifier.required' => 'Email atau nomor WhatsApp wajib diisi.',
                'otp.required' => 'Kode OTP 6 digit wajib diisi.',
                'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
            ]
        );

        $identifier = trim($validated['identifier']);
        $user = $this->findUserByIdentifier($identifier);

        if (! $user) {
            return response()->json([
                'message' => 'Akun tidak ditemukan.',
                'errors' => ['identifier' => ['Akun tidak ditemukan.']],
            ], 404);
        }

        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $channel = $isEmail ? 'email' : 'whatsapp';
        $target = $isEmail ? (string) $user->email : (string) ($user->phone ?: $identifier);

        $otpError = $this->otpService->verify(
            $target,
            $channel,
            OtpCode::PURPOSE_PASSWORD_RESET,
            $validated['otp']
        );

        if ($otpError !== null) {
            return response()->json([
                'message' => $otpError,
                'errors' => ['otp' => [$otpError]],
            ], 422);
        }

        $resetToken = bin2hex(random_bytes(32));
        $cacheKey = 'pwd_reset:'.hash('sha256', $resetToken);
        Cache::put($cacheKey, [
            'user_id' => $user->id,
        ], now()->addMinutes(10));

        return response()->json([
            'message' => 'Kode OTP terverifikasi. Silakan buat kata sandi baru Anda.',
            'reset_token' => $resetToken,
            'expires_in_minutes' => 10,
            'masked_target' => $this->otpService->maskIdentifier($target, $channel),
        ]);
    }

    /**
     * Step 3: Update password using the verified single-use reset token, reject identical old password, and revoke active tokens.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'identifier' => ['required', 'string', 'max:255'],
                'reset_token' => ['required', 'string', 'size:64'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'identifier.required' => 'Email atau nomor WhatsApp wajib diisi.',
                'reset_token.required' => 'Verifikasi OTP diperlukan sebelum mengatur ulang kata sandi.',
                'reset_token.size' => 'Token verifikasi reset kata sandi tidak valid.',
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.min' => 'Kata sandi baru minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        $identifier = trim($validated['identifier']);
        $user = $this->findUserByIdentifier($identifier);
        $cacheKey = 'pwd_reset:'.hash('sha256', $validated['reset_token']);
        $tokenData = Cache::get($cacheKey);

        if (! $user || ! is_array($tokenData) || (int) ($tokenData['user_id'] ?? 0) !== (int) $user->id) {
            return response()->json([
                'message' => 'Sesi verifikasi OTP tidak valid atau sudah kedaluwarsa. Silakan verifikasi ulang kode OTP Anda.',
                'errors' => [
                    'reset_token' => ['Sesi verifikasi OTP tidak valid atau sudah kedaluwarsa.'],
                ],
            ], 422);
        }

        if (Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Kata sandi baru tidak boleh sama dengan kata sandi lama Anda.',
                'errors' => [
                    'password' => ['Kata sandi baru tidak boleh sama dengan kata sandi lama Anda.'],
                ],
            ], 422);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        // Consume the single-use reset token and revoke all active sessions
        Cache::forget($cacheKey);
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.',
        ]);
    }

    /**
     * Request a 6-digit WhatsApp OTP for instant login / registration (hybrid delivery).
     */
    public function requestWhatsappOtp(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'phone' => ['required', 'string', 'min:9', 'max:20'],
            ],
            [
                'phone.required' => 'Nomor WhatsApp wajib diisi.',
                'phone.min' => 'Format nomor WhatsApp terlalu pendek.',
            ]
        );

        $norm = $this->otpService->normalizePhone($validated['phone']);
        if (strlen($norm['local']) < 10 || strlen($norm['local']) > 15) {
            return response()->json([
                'message' => 'Masukkan nomor WhatsApp Indonesia yang valid (contoh: 0812xxxxxxxx).',
                'errors' => ['phone' => ['Nomor WhatsApp harus 10–15 digit angka.']],
            ], 422);
        }

        $existingUser = $this->findUserByIdentifier($norm['local']);

        if ($existingUser && $existingUser->role === User::ROLE_ADMIN) {
            return response()->json([
                'message' => 'Akun Admin wajib masuk menggunakan email dan kata sandi.',
            ], 403);
        }

        $cooldown = $this->otpService->remainingCooldownSeconds($norm['local'], 'whatsapp', OtpCode::PURPOSE_WHATSAPP_LOGIN);
        if ($cooldown > 0) {
            return response()->json([
                'message' => "Tunggu {$cooldown} detik sebelum meminta kode OTP WhatsApp baru.",
                'retry_after_seconds' => $cooldown,
            ], 429);
        }

        try {
            $delivery = $this->otpService->issue(
                $norm['local'],
                'whatsapp',
                OtpCode::PURPOSE_WHATSAPP_LOGIN,
                'Kode masuk WhatsApp Rapi.in Anda adalah :code. Berlaku selama 10 menit. Jangan bagikan kode ini.'
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 503);
        }

        $payload = [
            'message' => $delivery['delivery_mode'] === 'local_demo'
                ? 'Kode OTP WhatsApp 6 digit dibuat (Mode Hybrid Lokal — siap disambungkan ke WA Gateway di .env).'
                : 'Kode OTP 6 digit telah dikirim ke WhatsApp Anda.',
            'phone' => $norm['local'],
            'is_registered' => $existingUser !== null,
            'delivery_mode' => $delivery['delivery_mode'],
            'masked_target' => $delivery['masked_target'],
            'expires_in_minutes' => $delivery['expires_in_minutes'],
        ];

        if ($delivery['demo_otp'] !== null) {
            $payload['demo_otp'] = $delivery['demo_otp'];
        }

        return response()->json($payload);
    }

    /**
     * Verify WhatsApp OTP and sign in (or auto-register customer account) with Sanctum token.
     */
    public function verifyWhatsappOtp(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'phone' => ['required', 'string', 'min:9', 'max:20'],
                'otp' => ['required', 'string', 'size:6'],
                'name' => ['sometimes', 'nullable', 'string', 'max:255'],
                'remember' => ['sometimes', 'boolean'],
            ],
            [
                'phone.required' => 'Nomor WhatsApp wajib diisi.',
                'otp.required' => 'Kode OTP 6 digit wajib diisi.',
                'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
            ]
        );

        $norm = $this->otpService->normalizePhone($validated['phone']);

        $existingUser = $this->findUserByIdentifier($norm['local']);
        if ($existingUser && $existingUser->role === User::ROLE_ADMIN) {
            return response()->json([
                'message' => 'Akun Admin wajib masuk menggunakan email dan kata sandi.',
            ], 403);
        }

        $otpError = $this->otpService->verify(
            $norm['local'],
            'whatsapp',
            OtpCode::PURPOSE_WHATSAPP_LOGIN,
            $validated['otp']
        );

        if ($otpError !== null) {
            return response()->json([
                'message' => $otpError,
                'errors' => ['otp' => [$otpError]],
            ], 422);
        }

        $user = $existingUser;
        $created = false;

        if (! $user) {
            $fallbackName = trim((string) ($validated['name'] ?? ''));
            if ($fallbackName === '') {
                $fallbackName = 'Pelanggan ' . substr($norm['local'], -4);
            }

            $user = User::create([
                'name' => $fallbackName,
                'email' => null,
                'phone' => $norm['local'],
                'password' => Hash::make(Str::random(32)),
                'role' => User::ROLE_CUSTOMER,
            ]);
            $created = true;
        }

        $remember = filter_var($request->input('remember', true), FILTER_VALIDATE_BOOLEAN);
        $expiresAt = $remember ? now()->addDays(30) : now()->addDay();
        $token = $user->createToken('whatsapp_otp_token', ['*'], $expiresAt)->plainTextToken;

        $payload = [
            'message' => $created
                ? 'Akun Pelanggan berhasil dibuat dan masuk melalui WhatsApp.'
                : 'Login melalui WhatsApp berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'remember' => $remember,
            'expires_at' => $expiresAt->toIso8601String(),
            'user' => $this->formatUser($user),
        ];

        if ($user->role === User::ROLE_MITRA) {
            $payload['verification_status'] = $user->verification_status;
        }

        return response()->json($payload, $created ? 201 : 200);
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        $payload = [
            'user' => $this->formatUser($user),
        ];

        if ($user->role === User::ROLE_MITRA) {
            $payload['verification_status'] = $user->verification_status;
        }

        return response()->json($payload);
    }

    /**
     * Update the authenticated user's profile (name, phone, email).
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->merge([
            'email' => $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null,
            'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required_without:phone',
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'required_without:email',
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'phone.unique' => 'Nomor ponsel sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return response()->json([
            'message' => 'Biodata berhasil disimpan.',
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    /**
     * Revoke the current Sanctum access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
