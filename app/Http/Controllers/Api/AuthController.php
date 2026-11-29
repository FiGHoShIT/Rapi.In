<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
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

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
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
            ],
            [
                'login.required' => 'Email atau nomor ponsel wajib diisi.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        $loginInput = trim($validated['login']);

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', strtolower($loginInput))->first();
        } else {
            $user = User::where('phone', $loginInput)
                ->orWhere('email', strtolower($loginInput))
                ->first();
        }

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email/nomor ponsel atau kata sandi salah.',
                'errors' => [
                    'login' => ['Email/nomor ponsel atau kata sandi salah.'],
                ],
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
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
