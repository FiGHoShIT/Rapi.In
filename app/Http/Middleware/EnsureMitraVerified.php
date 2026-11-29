<?php

namespace App\Http\Middleware;

use App\Models\MitraVerification;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMitraVerified
{
    /**
     * Block mitra whose verification status is not 'approved'.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            // Allow token-based browser pages to render and verify via Sanctum API JS guard.
            return $next($request);
        }

        if ($user->role !== User::ROLE_MITRA) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akses khusus untuk Mitra Cleaner.',
                ], 403);
            }

            abort(403, 'Akses khusus untuk Mitra Cleaner.');
        }

        $user->load('mitraVerification');
        $status = $user->verification_status;

        if ($status !== MitraVerification::STATUS_APPROVED) {
            $redirectTo = $status === MitraVerification::STATUS_PENDING
                ? '/mitra/pending'
                : '/mitra/verifikasi';

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akun mitra Anda belum terverifikasi.',
                    'verification_status' => $status,
                    'redirect_to' => $redirectTo,
                ], 403);
            }

            return redirect($redirectTo);
        }

        return $next($request);
    }
}
