<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminWebAccess
{
    /**
     * Protect admin web views while allowing token-guarded SPA shells when unauthenticated.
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

        if ($user->role !== User::ROLE_ADMIN) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akses khusus untuk Admin Rapi.in.',
                ], 403);
            }

            abort(403, 'Akses khusus untuk Admin Rapi.in.');
        }

        return $next($request);
    }
}
