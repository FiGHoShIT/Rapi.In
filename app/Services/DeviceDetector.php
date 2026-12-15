<?php

namespace App\Services;

use Illuminate\Http\Request;

class DeviceDetector
{
    public const COOKIE_NAME = 'rapiin_device';

    public const ANDROID_APP_UA_TOKEN = 'RapiInAndroidApp';

    /**
     * Determine whether the request originates from the native Rapi.In Android WebView app.
     */
    public function isAndroidApp(Request $request): bool
    {
        return str_contains((string) $request->userAgent(), self::ANDROID_APP_UA_TOKEN);
    }

    /**
     * Detect natural device type ('mobile', 'desktop', or null if unknown/CLI)
     * strictly from Client Hints and User-Agent headers.
     */
    public function detectNatural(Request $request): ?string
    {
        $secChMobile = $request->header('Sec-CH-UA-Mobile');
        if ($secChMobile === '?1') {
            return 'mobile';
        }

        $userAgent = (string) $request->userAgent();
        if ($userAgent === '') {
            return null;
        }

        if ($this->isMobileUserAgent($userAgent)) {
            return 'mobile';
        }

        if ($secChMobile === '?0' || $this->isDesktopUserAgent($userAgent)) {
            return 'desktop';
        }

        return null;
    }

    /**
     * Resolve effective device mode factoring in explicit query overrides and cookies.
     */
    public function detect(Request $request): ?string
    {
        $override = strtolower((string) $request->query('device', ''));
        if (in_array($override, ['mobile', 'desktop'], true)) {
            return $override;
        }

        $cookie = strtolower((string) $request->cookie(self::COOKIE_NAME, ''));
        if (in_array($cookie, ['mobile', 'desktop'], true)) {
            return $cookie;
        }

        return $this->detectNatural($request);
    }

    public function isMobileUserAgent(string $userAgent): bool
    {
        return (bool) preg_match(
            '/RapiInAndroidApp|Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Opera Mobi|webOS|Windows Phone|Silk|Kindle|Tablet/i',
            $userAgent
        );
    }

    public function isDesktopUserAgent(string $userAgent): bool
    {
        return (bool) preg_match(
            '/Windows NT|Windows|Macintosh|Mac OS X|X11|CrOS|Linux x86_64|Linux i686|Linux aarch64|WOW64|Win64|Win32/i',
            $userAgent
        );
    }
}
