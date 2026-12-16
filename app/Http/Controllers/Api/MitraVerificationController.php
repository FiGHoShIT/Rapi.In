<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MitraVerification;
use App\Services\DocumentImageCompressor;
use App\Services\PersistentMediaStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MitraVerificationController extends Controller
{
    /**
     * Upload and compress KTP & SKCK documents for a mitra account.
     */
    public function store(Request $request, DocumentImageCompressor $compressor, PersistentMediaStore $mediaStore): JsonResponse
    {
        $request->validate(
            [
                'ktp' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
                'skck' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ],
            [
                'ktp.required' => 'Foto e-KTP asli wajib diunggah.',
                'ktp.image' => 'File e-KTP harus berupa gambar.',
                'ktp.mimes' => 'File e-KTP harus berformat JPG atau PNG.',
                'ktp.max' => 'Ukuran file e-KTP maksimal 5 MB.',
                'skck.required' => 'Foto SKCK aktif wajib diunggah.',
                'skck.image' => 'File SKCK harus berupa gambar.',
                'skck.mimes' => 'File SKCK harus berformat JPG atau PNG.',
                'skck.max' => 'Ukuran file SKCK maksimal 5 MB.',
            ]
        );

        $user = $request->user();
        $user->load('mitraVerification');
        if ($user->verification_status === MitraVerification::STATUS_APPROVED) {
            return response()->json([
                'message' => 'Akun mitra Anda sudah terverifikasi dan tidak perlu mengunggah ulang berkas.',
            ], 422);
        }

        $disk = Storage::disk('local');
        $publicDisk = Storage::disk('public');

        $ktpCompressed = $compressor->compress($request->file('ktp'));
        $skckCompressed = $compressor->compress($request->file('skck'));

        $ktpPath = sprintf('verifications/mitra_%d_ktp_%s.jpg', $user->id, Str::uuid());
        $skckPath = sprintf('verifications/mitra_%d_skck_%s.jpg', $user->id, Str::uuid());

        $mediaStore->put($ktpPath, $ktpCompressed['binary'], $ktpCompressed['mime_type'] ?? 'image/jpeg');
        $mediaStore->put($skckPath, $skckCompressed['binary'], $skckCompressed['mime_type'] ?? 'image/jpeg');

        $existing = $user->mitraVerification;
        if ($existing) {
            if ($existing->ktp_path) {
                $mediaStore->delete($existing->ktp_path);
            }
            if ($existing->skck_path) {
                $mediaStore->delete($existing->skck_path);
            }
            foreach ([$disk, $publicDisk] as $cleanupDisk) {
                if ($existing->ktp_path && $cleanupDisk->exists($existing->ktp_path)) {
                    $cleanupDisk->delete($existing->ktp_path);
                }
                if ($existing->skck_path && $cleanupDisk->exists($existing->skck_path)) {
                    $cleanupDisk->delete($existing->skck_path);
                }
            }
        }

        $verification = MitraVerification::updateOrCreate(
            ['user_id' => $user->id],
            [
                'ktp_path' => $ktpPath,
                'skck_path' => $skckPath,
                'status' => MitraVerification::STATUS_PENDING,
                'rejection_reason' => null,
                'verified_at' => null,
            ]
        );

        return response()->json([
            'message' => 'Dokumen verifikasi berhasil diunggah dan sedang ditinjau admin.',
            'verification_status' => $verification->status,
            'ktp_uploaded' => true,
            'skck_uploaded' => true,
            'ktp_size_kb' => (int) max(1, round($ktpCompressed['size_bytes'] / 1024)),
            'skck_size_kb' => (int) max(1, round($skckCompressed['size_bytes'] / 1024)),
            'redirect_to' => '/mitra/pending',
            'verification' => $verification,
        ], 201);
    }

    /**
     * Return the latest verification status and uploaded document flags for the mitra.
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load('mitraVerification');
        $verification = $user->mitraVerification;

        return response()->json([
            'verification_status' => $user->verification_status,
            'ktp_uploaded' => filled($verification?->ktp_path),
            'skck_uploaded' => filled($verification?->skck_path),
            'rejection_reason' => $verification?->rejection_reason,
            'verified_at' => $verification?->verified_at,
            'verification' => $verification,
        ]);
    }

    /**
     * Verified mitra dashboard data endpoint.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load('mitraVerification');

        return response()->json([
            'message' => 'Selamat datang di Dashboard Mitra Rapi.in.',
            'verification_status' => $user->verification_status,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'is_online' => (bool) $user->is_online,
                'verification_status' => $user->verification_status,
            ],
            'available_orders' => [],
        ]);
    }

    /**
     * Verified mitra order acceptance endpoint placeholder.
     */
    public function orders(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Daftar pesanan tersedia untuk mitra terverifikasi.',
            'orders' => [],
        ]);
    }
}
