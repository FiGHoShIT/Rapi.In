<?php

namespace App\Http\Middleware;

use App\Services\DeviceDetector;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectDeviceRedirect
{
    public function __construct(private readonly DeviceDetector $detector)
    {
    }

    /**
     * Handle automatic device-based routing between smartphone (/) and desktop (/desktop/*).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');

        // Never intercept API, admin desktop dashboard, OAuth, legal, storage, or health endpoints
        if (
            str_starts_with($path, '/api')
            || str_starts_with($path, '/admin')
            || str_starts_with($path, '/auth/google')
            || str_starts_with($path, '/media')
            || str_starts_with($path, '/ketentuan-layanan')
            || str_starts_with($path, '/kebijakan-privasi')
            || str_starts_with($path, '/up')
            || str_starts_with($path, '/sanctum')
        ) {
            return $next($request);
        }

        $isDesktopRoute = $path === '/desktop' || str_starts_with($path, '/desktop/');

        // Native Rapi.In Android app always stays on mobile views and never routes to /desktop/*
        if ($this->detector->isAndroidApp($request)) {
            if ($isDesktopRoute) {
                $destination = $this->toMobilePath($path);
                $qs = $request->getQueryString();
                return redirect($qs ? "{$destination}?{$qs}" : $destination);
            }

            return $next($request);
        }

        $explicitDevice = strtolower((string) $request->query('device', ''));

        // Handle explicit ?device=desktop|mobile|auto toggle
        if (in_array($explicitDevice, ['mobile', 'desktop', 'auto'], true)) {
            $cleanQuery = $request->query();
            unset($cleanQuery['device']);

            $natural = $this->detector->detectNatural($request);
            $effective = $explicitDevice === 'auto' ? ($natural ?? 'mobile') : $explicitDevice;

            $destination = $this->resolvePathForDevice($path, $effective);
            if ($cleanQuery !== []) {
                $destination .= '?' . http_build_query($cleanQuery);
            }

            $response = redirect($destination);

            if ($explicitDevice === 'auto') {
                return $response->withoutCookie(DeviceDetector::COOKIE_NAME, '/');
            }

            // Session cookie (minutes = 0) with explicit Secure/HttpOnly/SameSite=Lax flags (SEC-16)
            return $response->cookie(
                DeviceDetector::COOKIE_NAME,
                $explicitDevice,
                0,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            );
        }

        $naturalDevice = $this->detector->detectNatural($request);
        $cookiePref = strtolower((string) $request->cookie(DeviceDetector::COOKIE_NAME, ''));
        $hasCookiePref = in_array($cookiePref, ['mobile', 'desktop'], true);

        // Root entry point '/' routes cleanly according to preference or natural device
        if ($path === '/') {
            $target = $hasCookiePref ? $cookiePref : $naturalDevice;
            if ($target === 'desktop') {
                return redirect('/desktop/login');
            }

            return $next($request);
        }

        if ($isDesktopRoute) {
            // Desktop UA opening any /desktop/* page explicitly stays on Desktop even if an old mobile override cookie lingered;
            // expire the stale mobile cookie so links like /desktop/register never bounce back to mobile.
            if ($naturalDevice === 'desktop') {
                $response = $next($request);
                if ($cookiePref === 'mobile') {
                    return $response->withoutCookie(DeviceDetector::COOKIE_NAME, '/');
                }
                return $response;
            }

            // Actual smartphone UA opening /desktop/* without explicit ?device=desktop cookie gets routed to smartphone view
            if ($naturalDevice === 'mobile' && $cookiePref !== 'desktop') {
                $destination = $this->toMobilePath($path);
                $qs = $request->getQueryString();
                return redirect($qs ? "{$destination}?{$qs}" : $destination);
            }

            return $next($request);
        }

        // Smartphone routes (/login, /register, /customer/*, /mitra/*):
        // Keep user on mobile if they explicitly chose mobile mode
        if ($cookiePref === 'mobile') {
            return $next($request);
        }

        // Redirect desktop browsers (or desktop override cookie) to the /desktop/* equivalent
        if ($cookiePref === 'desktop' || $naturalDevice === 'desktop') {
            $destination = $this->toDesktopPath($path);
            $qs = $request->getQueryString();
            return redirect($qs ? "{$destination}?{$qs}" : $destination);
        }

        return $next($request);
    }

    private function resolvePathForDevice(string $path, string $device): string
    {
        return $device === 'desktop'
            ? $this->toDesktopPath($path)
            : $this->toMobilePath($path);
    }

    private function toDesktopPath(string $path): string
    {
        if ($path === '/' || $path === '/desktop' || $path === '/desktop/') {
            return '/desktop/login';
        }

        if (str_starts_with($path, '/desktop/')) {
            return $path;
        }

        return '/desktop' . $path;
    }

    private function toMobilePath(string $path): string
    {
        if ($path === '/' || $path === '/desktop' || $path === '/desktop/') {
            return '/login';
        }

        if (str_starts_with($path, '/desktop/')) {
            $stripped = substr($path, strlen('/desktop'));

            return $stripped === '' ? '/login' : $stripped;
        }

        return $path;
    }
}
