<?php

namespace App\Http\Controllers;

use App\Models\BookingEvidence;
use App\Models\BookingReview;
use App\Models\MitraVerification;
use App\Models\User;
use App\Services\PersistentMediaStore;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrivateMediaController extends Controller
{
    public function __construct(private readonly PersistentMediaStore $mediaStore)
    {
    }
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

        $file = $this->mediaStore->get($cleanPath);
        if (! $file) {
            abort(404);
        }

        return response($file['bytes'], 200, [
            'Content-Type' => $file['mime'],
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }

    private function streamPrivateFile(?string $path): Response
    {
        $file = $this->mediaStore->get((string) $path);
        if (! $file) {
            abort(404);
        }

        return response($file['bytes'], 200, [
            'Content-Type' => $file['mime'],
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }
}
