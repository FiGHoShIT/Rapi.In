<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk dengan Google - Rapi.in</title>
    <script src="/js/rapiin-motion.js?v=2.2"></script>
    <script src="/js/rapiin-auth.js"></script>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F8FAFC;
            color: #0B3154;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 28px 32px;
            text-align: center;
            max-width: 360px;
            width: 90%;
        }
        img { width: 52px; height: 52px; object-fit: contain; margin-bottom: 12px; }
        h1 { font-size: 18px; margin: 0 0 6px; }
        p { font-size: 13.5px; color: #64748B; margin: 0; }
    </style>
</head>
<body>
    <div class="card">
        <img src="/images/logo-rapiin.png" alt="Rapi.in" />
        <h1>Berhasil Masuk via Google</h1>
        @if (!empty($apkDeepLink))
            <p style="margin-bottom: 16px;">Mengembalikan Anda ke aplikasi Rapi.in...</p>
            <a href="{{ $apkDeepLink }}" id="open-apk-btn"
               style="display:inline-block;padding:10px 18px;border-radius:999px;background:#0077CC;color:#FFFFFF;font-weight:700;font-size:13px;text-decoration:none;">
                Buka Aplikasi Rapi.in
            </a>
        @else
            <p>Menyiapkan akun Rapi.in Anda...</p>
        @endif
    </div>

    <script>
        (function () {
            const apkDeepLink = @json($apkDeepLink ?? null);
            if (apkDeepLink) {
                window.location.replace(apkDeepLink);
                return;
            }

            const token = @json($token);
            const user = @json($user);
            const remember = @json($remember);
            const mode = @json($mode);
            const verificationStatus = @json($verificationStatus);

            if (window.RapiinAuth) {
                window.RapiinAuth.saveSession(token, user, remember);
                window.RapiinAuth.redirectByRole(user, verificationStatus, mode);
            } else {
                localStorage.setItem('rapiin_token', token);
                localStorage.setItem('rapiin_user', JSON.stringify(user));
                window.location.replace(mode === 'desktop' ? '/desktop/customer/beranda' : '/customer/beranda');
            }
        })();
    </script>
</body>
</html>
