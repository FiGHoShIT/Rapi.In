<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport">
    <meta content="mobile_stack" name="shell-type">
    <title>Masuk - Rapi.in</title>
    <style>
        @layer base {
            html,
            body {
                width: 100vw;
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            .pb-safe {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }

            .pt-safe {
                padding-top: env(safe-area-inset-top, 0px);
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "tertiary-fixed": "#d2e4ff",
                        "surface-container-highest": "#d3e4fe",
                        "on-tertiary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#dce9ff",
                        "inverse-surface": "#213145",
                        "tertiary-fixed-dim": "#a9c9f4",
                        "on-primary-container": "#fdfcff",
                        "primary-container": "#0077CC",
                        "secondary-fixed-dim": "#71dc92",
                        "error-container": "#ffdad6",
                        "surface": "#F8FAFC",
                        "primary-fixed": "#d2e4ff",
                        "surface-tint": "#0061a7",
                        "on-primary": "#ffffff",
                        "on-secondary": "#ffffff",
                        "background": "#F8FAFC",
                        "on-surface-variant": "#404752",
                        "on-tertiary-container": "#fcfbff",
                        "on-error": "#ffffff",
                        "on-secondary-fixed": "#00210d",
                        "tertiary-container": "#57769d",
                        "secondary-container": "#8af6a9",
                        "surface-container-low": "#eff4ff",
                        "surface-variant": "#d3e4fe",
                        "secondary": "#2E9E5B",
                        "tertiary": "#3e5d83",
                        "secondary-fixed": "#8df9ac",
                        "surface-container": "#e5eeff",
                        "surface-bright": "#F8FAFC",
                        "surface-container-lowest": "#FFFFFF",
                        "inverse-on-surface": "#eaf1ff",
                        "primary-fixed-dim": "#a1c9ff",
                        "primary": "#005ea3",
                        "inverse-primary": "#a1c9ff",
                        "on-tertiary-fixed": "#001c37",
                        "on-surface": "#0B3154",
                        "on-primary-fixed-variant": "#00487f",
                        "on-primary-fixed": "#001c37",
                        "on-background": "#0B3154",
                        "outline-variant": "#c0c7d3",
                        "on-tertiary-fixed-variant": "#28486d",
                        "on-secondary-fixed-variant": "#005229",
                        "on-secondary-container": "#2E9E5B",
                        "surface-dim": "#cbdbf5",
                        "outline": "#717783"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-sm": "0.5rem",
                        "gutter": "1.5rem",
                        "space-xl": "2.5rem",
                        "space-xs": "0.25rem",
                        "margin-mobile": "1rem",
                        "gutter-mobile": "1rem",
                        "space-lg": "1.5rem",
                        "space-md": "1rem",
                        "margin": "3rem"
                    },
                    fontFamily: {
                        "label-md": ["Inter", "sans-serif"],
                        "display": ["Inter", "sans-serif"],
                        "headline-lg-mobile": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "headline-md": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "display-mobile": ["Inter", "sans-serif"],
                        "headline-lg": ["Inter", "sans-serif"],
                        "title-md": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "headline-sm": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "label-md": ["0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "display": ["3.5rem", { "lineHeight": "4rem", "letterSpacing": "-0.03em", "fontWeight": "600" }],
                        "headline-lg-mobile": ["1.75rem", { "lineHeight": "2.25rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "label-sm": ["0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "body-sm": ["0.875rem", { "lineHeight": "1.25rem", "fontWeight": "400" }],
                        "headline-md": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "body-md": ["1rem", { "lineHeight": "1.5rem", "fontWeight": "400" }],
                        "display-mobile": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "headline-lg": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "title-md": ["1.125rem", { "lineHeight": "1.5rem", "fontWeight": "600" }],
                        "label-lg": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "body-lg": ["1.125rem", { "lineHeight": "1.75rem", "fontWeight": "400" }],
                        "headline-sm": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    }
                }
            }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        html,
        body,
        h1,
        h2,
        h3,
        h4,
        p,
        div,
        span:not(.material-symbols-outlined):not(.material-icons),
        a,
        label,
        input,
        select,
        textarea,
        optgroup,
        button,
        ::placeholder {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
        }
    </style>
    <script src="/js/rapiin-motion.js?v=2.2"></script>
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen">
    @include('partials.splash-screen')
    <main class="flex-1 flex flex-col relative w-full pt-8 bg-surface pb-safe">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-md mx-auto px-gutter-mobile py-space-lg flex flex-col">
                <!-- Header Block -->
                <div class="flex flex-col items-center text-center mb-space-lg">
                    <div class="mb-space-sm flex items-center justify-center w-16 h-16">
                        <img alt="Rapi.in Logo" class="object-contain w-16 h-16" src="/images/logo-rapiin.png">
                    </div>
                    <h1
                        class="font-headline-md text-headline-md text-on-surface tracking-tight font-semibold mb-space-xs">
                        Selamat Datang Kembali
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                        Masuk untuk mengelola pesanan atau jadwal kerja Anda
                    </p>
                </div>

                <!-- Main Card Container -->
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
                    <!-- Eco Trust Indicator -->
                    <div
                        class="flex items-center justify-center gap-space-xs py-1.5 px-3 rounded-full bg-secondary-container/30 text-on-secondary-fixed-variant mb-space-lg">
                        <span class="material-symbols-outlined text-[16px] text-secondary">eco</span>
                        <span class="font-label-sm text-label-sm text-secondary">
                            100% Pembersih Ramah Lingkungan &amp; Terverifikasi
                        </span>
                    </div>

                    <!-- Login Form -->
                    <form class="flex flex-col gap-space-md" id="login-form" novalidate>
                        <!-- Input: Identifier -->
                        <div class="flex flex-col gap-space-xs text-left">
                            <label class="font-label-lg text-label-lg text-on-surface font-medium"
                                for="user-identifier">
                                Email atau Nomor Ponsel
                            </label>
                            <div class="relative w-full flex items-center rounded-xl bg-surface-container-low transition-colors"
                                id="login-identifier-wrapper">
                                <input
                                    class="w-full h-12 px-space-md rounded-xl bg-transparent text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none transition-colors"
                                    id="user-identifier" name="login" placeholder="contoh@email.com atau 0812xxxx"
                                    required type="text" autocomplete="username">
                                <span
                                    class="material-symbols-outlined text-error text-[20px] mr-space-md hidden"
                                    id="login-identifier-error-icon">error</span>
                            </div>
                            <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="login-identifier-error">
                                <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                                <span class="font-label-sm text-label-sm text-error font-normal"
                                    id="login-identifier-error-text"></span>
                            </div>
                        </div>

                        <!-- Input: Password -->
                        <div class="flex flex-col gap-space-xs text-left">
                            <label class="font-label-lg text-label-lg text-on-surface font-medium" for="user-password">
                                Kata Sandi
                            </label>
                            <div class="relative w-full flex items-center rounded-xl bg-surface-container-low transition-colors"
                                id="login-password-wrapper">
                                <input
                                    class="w-full h-12 pl-space-md pr-12 rounded-xl bg-transparent text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none transition-colors"
                                    id="user-password" name="password" placeholder="Masukkan kata sandi" required
                                    type="password" autocomplete="current-password">
                                <button aria-label="Lihat kata sandi"
                                    class="absolute right-0 top-0 bottom-0 w-12 flex items-center justify-center text-outline hover:text-on-surface transition-colors"
                                    id="toggle-pwd-btn" onclick="togglePassword()" type="button">
                                    <span class="material-symbols-outlined text-[20px]" id="pwd-icon">visibility</span>
                                </button>
                            </div>
                            <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="login-password-error">
                                <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                                <span class="font-label-sm text-label-sm text-error font-normal"
                                    id="login-password-error-text"></span>
                            </div>
                        </div>

                        <!-- Session Controls -->
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input class="w-4 h-4 rounded text-primary-container accent-[#0077CC] cursor-pointer"
                                    id="remember-me" name="remember" type="checkbox">
                                <span class="font-label-md text-label-md text-on-surface-variant font-medium">Ingat sesi
                                    saya</span>
                            </label>
                            <a class="font-label-md text-label-md text-primary font-medium hover:underline" href="{{ route('password.forgot') }}">
                                Lupa kata sandi?
                            </a>
                        </div>

                        <!-- CTA Button -->
                        <button
                            class="w-full h-12 mt-space-xs rounded-full bg-primary-container hover:bg-primary text-on-primary font-title-md text-title-md font-medium tracking-wide transition-colors flex items-center justify-center disabled:opacity-60 disabled:cursor-not-allowed"
                            id="login-submit-btn" type="submit">
                            <span id="login-submit-label">Masuk</span>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-space-lg flex items-center justify-center">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full bg-surface-container h-[1px]"></div>
                        </div>
                        <span
                            class="relative px-3 bg-surface-container-lowest font-label-sm text-label-sm text-outline">
                            atau masuk lebih cepat dengan
                        </span>
                    </div>

                    <!-- Quick Social Buttons -->
                    <div class="grid grid-cols-2 gap-space-sm">
                        <button
                            id="google-login-btn"
                            class="h-11 px-3 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center gap-space-xs transition-colors"
                            type="button">
                            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24">
                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                    fill="#4285F4"></path>
                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                    fill="#34A853"></path>
                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                    fill="#FBBC05"></path>
                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                                    fill="#EA4335"></path>
                            </svg>
                            <span class="font-label-md text-label-md font-medium">Google</span>
                        </button>
                        <button
                            id="whatsapp-login-btn"
                            class="h-11 px-3 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center gap-space-xs transition-colors"
                            type="button">
                            <svg class="w-4 h-4 flex-shrink-0 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.45 0-2.87-.38-4.12-1.1l-.3-.17-3.12.82.83-3.04-.19-.3a8.216 8.216 0 0 1-1.26-4.45c0-4.54 3.7-8.24 8.24-8.24m4.52 11.59c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.07-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.39-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.12.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.53.61.2 1.16.17 1.6-.11.49-.31 1.47-1.2 1.68-1.76.2-.56.2-1.04.14-1.16-.06-.13-.22-.2-.47-.33z">
                                </path>
                            </svg>
                            <span class="font-label-md text-label-md font-medium">WhatsApp</span>
                        </button>
                    </div>
                </div>

                <!-- Registration Link Footer -->
                <div class="mt-space-lg text-center">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Belum punya akun?
                        <a class="font-title-md text-body-sm text-primary font-semibold hover:underline ml-1"
                            href="{{ route('register') }}">
                            Daftar sekarang
                        </a>
                    </p>
                </div>

                <!-- Ambient Assurance Metric -->
                <div class="mt-space-xl flex items-center justify-center gap-space-sm text-outline">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    <span class="font-label-sm text-label-sm">Enkripsi Data Standar Industri &amp; Proteksi
                        Privasi</span>
                </div>
            </div>
        </div>
    </main>

    <script src="/js/rapiin-auth.js"></script>
    <script>
        function togglePassword() {
            const pwdInput = document.getElementById('user-password');
            const icon = document.getElementById('pwd-icon');
            if (!pwdInput || !icon) return;
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                pwdInput.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        function redirectByRole(user, verificationStatus) {
            const role = user?.role;
            if (role === 'mitra') {
                const status = verificationStatus || user?.verification_status || 'unverified';
                if (status === 'approved') {
                    window.location.href = '/mitra/dashboard';
                } else if (status === 'pending') {
                    window.location.href = '/mitra/pending';
                } else {
                    window.location.href = '/mitra/verifikasi';
                }
                return;
            }
            if (role === 'admin') {
                window.location.href = '/admin/dashboard';
                return;
            }
            window.location.href = '/customer/beranda';
        }

        function setLoginFieldError(field, message) {
            if (field === 'login') {
                const wrapper = document.getElementById('login-identifier-wrapper');
                const input = document.getElementById('user-identifier');
                const icon = document.getElementById('login-identifier-error-icon');
                const errorBox = document.getElementById('login-identifier-error');
                const errorText = document.getElementById('login-identifier-error-text');

                wrapper.classList.remove('bg-surface-container-low');
                wrapper.classList.add('bg-error-container');
                input.classList.remove('text-on-surface');
                input.classList.add('text-on-error-container');
                input.setAttribute('aria-invalid', 'true');
                icon.classList.remove('hidden');
                errorText.textContent = message;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('flex');
            } else if (field === 'password') {
                const wrapper = document.getElementById('login-password-wrapper');
                const input = document.getElementById('user-password');
                const errorBox = document.getElementById('login-password-error');
                const errorText = document.getElementById('login-password-error-text');

                wrapper.classList.remove('bg-surface-container-low');
                wrapper.classList.add('bg-error-container');
                input.classList.remove('text-on-surface');
                input.classList.add('text-on-error-container');
                input.setAttribute('aria-invalid', 'true');
                errorText.textContent = message;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('flex');
            }
        }

        function clearLoginErrors() {
            const idWrapper = document.getElementById('login-identifier-wrapper');
            const idInput = document.getElementById('user-identifier');
            const idIcon = document.getElementById('login-identifier-error-icon');
            const idErrorBox = document.getElementById('login-identifier-error');

            idWrapper.classList.remove('bg-error-container');
            idWrapper.classList.add('bg-surface-container-low');
            idInput.classList.remove('text-on-error-container');
            idInput.classList.add('text-on-surface');
            idInput.removeAttribute('aria-invalid');
            idIcon.classList.add('hidden');
            idErrorBox.classList.add('hidden');
            idErrorBox.classList.remove('flex');

            const pwdWrapper = document.getElementById('login-password-wrapper');
            const pwdInput = document.getElementById('user-password');
            const pwdErrorBox = document.getElementById('login-password-error');

            pwdWrapper.classList.remove('bg-error-container');
            pwdWrapper.classList.add('bg-surface-container-low');
            pwdInput.classList.remove('text-on-error-container');
            pwdInput.classList.add('text-on-surface');
            pwdInput.removeAttribute('aria-invalid');
            pwdErrorBox.classList.add('hidden');
            pwdErrorBox.classList.remove('flex');
        }

        document.getElementById('user-identifier').addEventListener('input', clearLoginErrors);
        document.getElementById('user-password').addEventListener('input', clearLoginErrors);

        document.getElementById('login-form').addEventListener('submit', async function (event) {
            event.preventDefault();
            clearLoginErrors();

            const loginValue = document.getElementById('user-identifier').value.trim();
            const passwordValue = document.getElementById('user-password').value;
            const remember = document.getElementById('remember-me').checked;
            const submitBtn = document.getElementById('login-submit-btn');
            const submitLabel = document.getElementById('login-submit-label');

            if (!loginValue) {
                setLoginFieldError('login', 'Email atau nomor ponsel wajib diisi.');
                return;
            }
            if (!passwordValue) {
                setLoginFieldError('password', 'Kata sandi wajib diisi.');
                return;
            }

            submitBtn.disabled = true;
            submitLabel.textContent = 'Memproses...';
            if (window.RapiinMotion) {
                window.RapiinMotion.showLoader('Memverifikasi akun...', 'Menyiapkan akses Rapi.in Anda');
            }

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        login: loginValue,
                        password: passwordValue,
                        remember: remember,
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    if (window.RapiinMotion) window.RapiinMotion.hideLoader();
                    if (data.errors) {
                        if (data.errors.login) {
                            setLoginFieldError('login', data.errors.login[0]);
                        }
                        if (data.errors.password) {
                            setLoginFieldError('password', data.errors.password[0]);
                        }
                    } else {
                        setLoginFieldError('login', data.message || 'Gagal masuk. Periksa kembali kredensial Anda.');
                    }
                    return;
                }

                if (window.RapiinAuth) {
                    window.RapiinAuth.saveSession(data.token, data.user, remember);
                    window.RapiinAuth.redirectByRole(data.user, data.verification_status, 'mobile');
                } else {
                    redirectByRole(data.user, data.verification_status);
                }
            } catch (error) {
                if (window.RapiinMotion) window.RapiinMotion.hideLoader();
                setLoginFieldError('login', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                submitLabel.textContent = 'Masuk';
            }
        });

        document.getElementById('google-login-btn')?.addEventListener('click', () => {
            const remember = document.getElementById('remember-me')?.checked ? '1' : '0';
            const url = `/auth/google/redirect?mode=mobile&remember=${remember}`;
            if (window.RapiinMotion) {
                window.RapiinMotion.navigateWithLoader(url, 'Menghubungkan ke Google...', 'Mengalihkan ke akun Google Anda', 420);
                return;
            }
            window.location.href = url;
        });

        document.getElementById('whatsapp-login-btn')?.addEventListener('click', () => {
            if (typeof window.openWhatsappOtpModal === 'function') {
                window.openWhatsappOtpModal('mobile');
            }
        });

        // Show Google OAuth error message if redirected back with ?google_error=...
        (function showGoogleErrorIfAny() {
            const params = new URLSearchParams(window.location.search);
            const gErr = params.get('google_error');
            if (gErr) {
                setLoginFieldError('login', gErr);
            }
        })();

        // Restore active or remembered session cleanly without stale-flag bugs
        if (window.RapiinAuth) {
            window.RapiinAuth.restoreSavedSession('mobile');
        }
    </script>
    @include('partials.whatsapp-otp-modal')
    @include('partials.device-switch-footer')
</body>

</html>
