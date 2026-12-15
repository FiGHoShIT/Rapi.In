<?php

namespace App\Http\Controllers;

use App\Models\BookingEvidence;
use App\Models\BookingReview;
use App\Models\MitraVerification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PrivateMediaController extends Controller
{
    /**
     * Serve private Mitra KYC documents (KTP / SKCK) strictly via valid temporary signed URL (SEC-05).
     */
    public function verification(Request $request, MitraVerification $verification, string $type): Response
    {
        $path = $type === 'ktp' ? $verification->ktp_path : $verification->skck_path;

        return $this->streamPrivateFile($path);
    }

    /**
     * Serve private Before / After booking evidence photos strictly via valid temporary signed URL (SEC-05).
     */
    public function evidence(Request $request, BookingEvidence $evidence, string $type): Response
    {
        $path = $type === 'before' ? $evidence->before_photo_path : $evidence->after_photo_path;

        return $this->streamPrivateFile($path);
    }

    /**
     * Serve private Customer review photos strictly via valid temporary signed URL.
     */
    public function review(Request $request, BookingReview $review): Response
    {
        return $this->streamPrivateFile($review->photo_path);
    }

    /**
     * Serve public user profile avatar (Customer & Mitra) strictly from the 'avatars/' namespace.
     */
    public function avatar(User $user): Response
    {
        $cleanPath = ltrim((string) $user->avatar, '/');
        if ($cleanPath === '' || ! str_starts_with($cleanPath, 'avatars/') || str_contains($cleanPath, '..')) {
            abort(404);
        }

        if (! Storage::disk('local')->exists($cleanPath)) {
            abort(404);
        }

        $bytes = Storage::disk('local')->get($cleanPath);
        $mime = Storage::disk('local')->mimeType($cleanPath) ?: 'image/jpeg';

        return response($bytes, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }

    private function streamPrivateFile(?string $path): Response
    {
        $cleanPath = ltrim((string) $path, '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        // Prefer private 'local' disk; fall back read-only to 'public' for any legacy seeded files
        $disk = null;
        if (Storage::disk('local')->exists($cleanPath)) {
            $disk = Storage::disk('local');
        } elseif (Storage::disk('public')->exists($cleanPath)) {
            $disk = Storage::disk('public');
        }

        if (! $disk) {
            abort(404);
        }

        $bytes = $disk->get($cleanPath);
        $mime = $disk->mimeType($cleanPath) ?: 'image/jpeg';

        return response($bytes, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }
}
