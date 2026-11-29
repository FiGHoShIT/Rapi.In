<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport">
    <meta content="mobile_stack" name="shell-type">
    <title>Daftar Akun - Rapi.in</title>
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
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen">
    <header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-16 px-gutter-mobile flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
                <a aria-label="Kembali"
                    class="min-w-[44px] min-h-[44px] flex items-center justify-center text-on-surface hover:text-primary transition-colors"
                    href="{{ route('login') }}">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
            </div>
            <div class="flex items-center">
                <button aria-label="Ganti Bahasa"
                    class="min-w-[44px] min-h-[44px] flex items-center justify-center font-label-md text-label-md text-on-surface-variant font-medium hover:text-on-surface transition-colors"
                    type="button">
                    <span class="material-symbols-outlined text-[18px] mr-1">language</span>ID
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 bg-surface pb-safe">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-md mx-auto px-margin-mobile py-space-md flex flex-col gap-space-lg">
                <!-- Header Section with Logo & Brand Subtitle -->
                <div class="flex flex-col items-center text-center gap-space-xs">
                    <div
                        class="w-16 h-16 rounded-2xl bg-surface-container-low flex items-center justify-center overflow-hidden mb-1 shadow-sm">
                        <img alt="Rapi.in Eco-Cleaning Logo" class="w-full h-full object-contain p-1.5"
                            src="/images/logo-rapiin.png">
                    </div>
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface"
                        style="font-size: 22px; line-height: 28px; font-weight: 600; letter-spacing: -0.02em;">
                        Buat Akun Rapi.in
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs"
                        style="font-size: 13px; line-height: 18px; font-weight: 400; color: rgb(100, 116, 139);">
                        Layanan pembersihan rumah ramah lingkungan &amp; tepercaya
                    </p>
                </div>

                <!-- Role Selection Selector Cards -->
                <div class="flex flex-col gap-space-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant"
                        style="font-weight: 600; letter-spacing: -0.02em;">
                        Pilih Peran Akun
                    </label>
                    <div aria-label="Pilih Tipe Akun" class="grid grid-cols-2 gap-space-sm" role="radiogroup">
                        <!-- Role: Pelanggan (Selected) -->
                        <button aria-checked="true"
                            class="relative text-left p-space-md rounded-xl bg-surface-container-high transition-colors flex flex-col justify-between h-36"
                            id="role-customer" onclick="selectRole('customer')" role="radio" type="button">
                            <div class="flex items-start justify-between w-full">
                                <div
                                    class="w-7 h-7 rounded-full bg-primary-container flex items-center justify-center text-on-primary">
                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                </div>
                                <span class="material-symbols-outlined text-primary-container text-[20px]">home</span>
                            </div>
                            <div>
                                <span class="font-title-md text-title-md text-primary-container block leading-tight"
                                    style="font-weight: 600;">Pelanggan</span>
                                <span
                                    class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">
                                    Pesan jasa pembersih rumah &amp; kos
                                </span>
                            </div>
                        </button>

                        <!-- Role: Mitra Cleaner (Unselected) -->
                        <button aria-checked="false"
                            class="relative text-left p-space-md rounded-xl bg-surface-container-lowest transition-colors flex flex-col justify-between h-36"
                            id="role-mitra" onclick="selectRole('mitra')" role="radio" type="button">
                            <div class="flex items-start justify-between w-full">
                                <div
                                    class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-surface-container-lowest"></div>
                                </div>
                                <span
                                    class="material-symbols-outlined text-on-surface-variant text-[20px]">sanitizer</span>
                            </div>
                            <div>
                                <span class="font-title-md text-title-md text-on-surface block leading-tight"
                                    style="font-weight: 600;">Mitra Cleaner</span>
                                <span
                                    class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">
                                    Gabung sebagai tenaga kebersihan
                                </span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Registration Form -->
                <form class="flex flex-col gap-space-md" id="register-form" novalidate>
                    <input id="selected-role" name="role" type="hidden" value="customer">

                    <!-- Field 1: Nama Lengkap -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-lg text-label-lg text-on-surface" for="full-name"
                            style="font-weight: 500;">Nama Lengkap</label>
                        <div class="w-full rounded-xl bg-surface-container-lowest flex items-center px-space-md h-12 focus-within:bg-surface-container-high transition-colors"
                            id="name-wrapper">
                            <input
                                class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none"
                                id="full-name" name="name" placeholder="mis. Siti Rahmawati" required type="text"
                                autocomplete="name" style="font-size: 14px; font-weight: 400;">
                            <span class="material-symbols-outlined text-on-surface-variant text-[20px] ml-2"
                                id="name-icon">person</span>
                        </div>
                        <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="name-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error" id="name-error-text"
                                style="font-size: 12px; font-weight: 400;"></span>
                        </div>
                    </div>

                    <!-- Field 2: Email atau Nomor Ponsel -->
                    <div class="flex flex-col gap-space-xs">
                        <div class="flex justify-between items-center">
                            <label class="font-label-lg text-label-lg text-on-surface" for="identifier"
                                style="font-weight: 500;">Email atau Nomor Ponsel</label>
                        </div>
                        <div class="w-full rounded-xl bg-surface-container-lowest flex items-center px-space-md h-12 focus-within:bg-surface-container-high transition-colors"
                            id="identifier-wrapper">
                            <input
                                class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none"
                                id="identifier" name="identifier" placeholder="contoh@email.com atau 0812xxxx" required
                                type="text" autocomplete="username" style="font-size: 14px; font-weight: 400;">
                            <span class="material-symbols-outlined text-on-surface-variant text-[20px] ml-2"
                                id="identifier-icon">alternate_email</span>
                        </div>
                        <!-- Inline Error Helper Text -->
                        <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="identifier-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error" id="identifier-error-text"
                                style="font-size: 12px; font-weight: 400;">Email atau nomor ponsel sudah
                                terdaftar</span>
                        </div>
                    </div>

                    <!-- Field 3: Kata Sandi (Masked with Eye Toggle) -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-lg text-label-lg text-on-surface" for="password"
                            style="font-weight: 500;">Kata Sandi</label>
                        <div class="w-full rounded-xl bg-surface-container-lowest flex items-center px-space-md h-12 focus-within:bg-surface-container-high transition-colors"
                            id="password-wrapper">
                            <input
                                class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none"
                                id="password" name="password" placeholder="Minimal 8 karakter" required type="password"
                                autocomplete="new-password" style="font-size: 14px; font-weight: 400;">
                            <button aria-label="Tampilkan kata sandi"
                                class="min-w-[36px] min-h-[36px] flex items-center justify-center text-on-surface-variant hover:text-on-surface focus:outline-none"
                                onclick="togglePasswordVisibility('password', 'password-toggle-icon')" type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    id="password-toggle-icon">visibility</span>
                            </button>
                        </div>
                        <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="password-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error" id="password-error-text"
                                style="font-size: 12px; font-weight: 400;"></span>
                        </div>
                    </div>

                    <!-- Field 4: Konfirmasi Kata Sandi -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-lg text-label-lg text-on-surface" for="confirm-password"
                            style="font-weight: 500;">Konfirmasi Kata Sandi</label>
                        <div class="w-full rounded-xl bg-surface-container-lowest flex items-center px-space-md h-12 focus-within:bg-surface-container-high transition-colors"
                            id="confirm-password-wrapper">
                            <input
                                class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none"
                                id="confirm-password" name="password_confirmation" placeholder="Ulangi kata sandi Anda"
                                required type="password" autocomplete="new-password"
                                style="font-size: 14px; font-weight: 400;">
                            <button aria-label="Tampilkan konfirmasi kata sandi"
                                class="min-w-[36px] min-h-[36px] flex items-center justify-center text-on-surface-variant hover:text-on-surface focus:outline-none"
                                onclick="togglePasswordVisibility('confirm-password', 'confirm-toggle-icon')"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]"
                                    id="confirm-toggle-icon">visibility</span>
                            </button>
                        </div>
                        <div class="hidden items-center gap-1.5 mt-0.5 px-1" id="confirm-password-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error" id="confirm-password-error-text"
                                style="font-size: 12px; font-weight: 400;"></span>
                        </div>
                    </div>

                    <!-- Eco Trust & Terms Notice -->
                    <div class="p-space-sm rounded-xl bg-surface-container-lowest flex items-start gap-space-sm mt-1">
                        <span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">eco</span>
                        <p class="font-label-sm text-label-sm text-on-surface-variant leading-relaxed">
                            Dengan mendaftar, Anda menyetujui <a class="text-primary hover:underline font-medium"
                                href="#">Ketentuan Layanan</a> &amp; <a class="text-primary hover:underline font-medium"
                                href="#">Kebijakan Privasi</a> 100% Produk Eco-Friendly Rapi.in.
                        </p>
                    </div>

                    <!-- Submit Primary CTA -->
                    <button
                        class="w-full h-12 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-medium flex items-center justify-center gap-space-xs hover:bg-primary active:scale-[0.99] transition-all shadow-sm mt-2 disabled:opacity-60 disabled:cursor-not-allowed"
                        id="register-submit-btn" type="submit" style="font-weight: 500;">
                        <span id="register-submit-label">Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

                <!-- Clean Direct Footer Link -->
                <div class="text-center pb-space-lg">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Sudah punya akun?
                        <a class="font-label-lg text-label-lg font-semibold text-primary hover:underline ml-1"
                            href="{{ route('login') }}">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script>
        function selectRole(role) {
            const customerCard = document.getElementById('role-customer');
            const mitraCard = document.getElementById('role-mitra');
            const roleInput = document.getElementById('selected-role');

            roleInput.value = role === 'mitra' ? 'mitra' : 'customer';

            if (roleInput.value === 'customer') {
                customerCard.className = 'relative text-left p-space-md rounded-xl bg-surface-container-high transition-colors flex flex-col justify-between h-36';
                customerCard.setAttribute('aria-checked', 'true');
                customerCard.innerHTML = `
                    <div class="flex items-start justify-between w-full">
                        <div class="w-7 h-7 rounded-full bg-primary-container flex items-center justify-center text-on-primary">
                            <span class="material-symbols-outlined text-[16px]">check</span>
                        </div>
                        <span class="material-symbols-outlined text-primary-container text-[20px]">home</span>
                    </div>
                    <div>
                        <span class="font-title-md text-title-md text-primary-container block leading-tight" style="font-weight: 600;">Pelanggan</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">Pesan jasa pembersih rumah &amp; kos</span>
                    </div>
                `;

                mitraCard.className = 'relative text-left p-space-md rounded-xl bg-surface-container-lowest transition-colors flex flex-col justify-between h-36';
                mitraCard.setAttribute('aria-checked', 'false');
                mitraCard.innerHTML = `
                    <div class="flex items-start justify-between w-full">
                        <div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center">
                            <div class="w-2.5 h-2.5 rounded-full bg-surface-container-lowest"></div>
                        </div>
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px]">sanitizer</span>
                    </div>
                    <div>
                        <span class="font-title-md text-title-md text-on-surface block leading-tight" style="font-weight: 600;">Mitra Cleaner</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">Gabung sebagai tenaga kebersihan</span>
                    </div>
                `;
            } else {
                mitraCard.className = 'relative text-left p-space-md rounded-xl bg-surface-container-high transition-colors flex flex-col justify-between h-36';
                mitraCard.setAttribute('aria-checked', 'true');
                mitraCard.innerHTML = `
                    <div class="flex items-start justify-between w-full">
                        <div class="w-7 h-7 rounded-full bg-primary-container flex items-center justify-center text-on-primary">
                            <span class="material-symbols-outlined text-[16px]">check</span>
                        </div>
                        <span class="material-symbols-outlined text-primary-container text-[20px]">sanitizer</span>
                    </div>
                    <div>
                        <span class="font-title-md text-title-md text-primary-container block leading-tight" style="font-weight: 600;">Mitra Cleaner</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">Gabung sebagai tenaga kebersihan</span>
                    </div>
                `;

                customerCard.className = 'relative text-left p-space-md rounded-xl bg-surface-container-lowest transition-colors flex flex-col justify-between h-36';
                customerCard.setAttribute('aria-checked', 'false');
                customerCard.innerHTML = `
                    <div class="flex items-start justify-between w-full">
                        <div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center">
                            <div class="w-2.5 h-2.5 rounded-full bg-surface-container-lowest"></div>
                        </div>
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px]">home</span>
                    </div>
                    <div>
                        <span class="font-title-md text-title-md text-on-surface block leading-tight" style="font-weight: 600;">Pelanggan</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 block leading-snug">Pesan jasa pembersih rumah &amp; kos</span>
                    </div>
                `;
            }
        }

        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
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

        const fieldConfig = {
            name: {
                wrapper: 'name-wrapper',
                input: 'full-name',
                icon: 'name-icon',
                defaultIcon: 'person',
                errorBox: 'name-error',
                errorText: 'name-error-text',
            },
            identifier: {
                wrapper: 'identifier-wrapper',
                input: 'identifier',
                icon: 'identifier-icon',
                defaultIcon: 'alternate_email',
                errorBox: 'identifier-error',
                errorText: 'identifier-error-text',
            },
            password: {
                wrapper: 'password-wrapper',
                input: 'password',
                errorBox: 'password-error',
                errorText: 'password-error-text',
            },
            confirmPassword: {
                wrapper: 'confirm-password-wrapper',
                input: 'confirm-password',
                errorBox: 'confirm-password-error',
                errorText: 'confirm-password-error-text',
            },
        };

        function setFieldError(key, message) {
            const cfg = fieldConfig[key];
            if (!cfg) return;

            const wrapper = document.getElementById(cfg.wrapper);
            const input = document.getElementById(cfg.input);
            const errorBox = document.getElementById(cfg.errorBox);
            const errorText = document.getElementById(cfg.errorText);

            wrapper.classList.remove('bg-surface-container-lowest', 'focus-within:bg-surface-container-high');
            wrapper.classList.add('bg-error-container');
            input.classList.remove('text-on-surface');
            input.classList.add('text-on-error-container');
            input.setAttribute('aria-invalid', 'true');
            input.setAttribute('aria-describedby', cfg.errorBox);

            if (cfg.icon) {
                const iconEl = document.getElementById(cfg.icon);
                iconEl.textContent = 'error';
                iconEl.classList.remove('text-on-surface-variant');
                iconEl.classList.add('text-error');
            }

            errorText.textContent = message;
            errorBox.classList.remove('hidden');
            errorBox.classList.add('flex');
        }

        function clearFieldError(key) {
            const cfg = fieldConfig[key];
            if (!cfg) return;

            const wrapper = document.getElementById(cfg.wrapper);
            const input = document.getElementById(cfg.input);
            const errorBox = document.getElementById(cfg.errorBox);

            wrapper.classList.remove('bg-error-container');
            wrapper.classList.add('bg-surface-container-lowest', 'focus-within:bg-surface-container-high');
            input.classList.remove('text-on-error-container');
            input.classList.add('text-on-surface');
            input.removeAttribute('aria-invalid');
            input.removeAttribute('aria-describedby');

            if (cfg.icon) {
                const iconEl = document.getElementById(cfg.icon);
                iconEl.textContent = cfg.defaultIcon;
                iconEl.classList.remove('text-error');
                iconEl.classList.add('text-on-surface-variant');
            }

            errorBox.classList.add('hidden');
            errorBox.classList.remove('flex');
        }

        function clearAllErrors() {
            Object.keys(fieldConfig).forEach(clearFieldError);
        }

        document.getElementById('full-name').addEventListener('input', () => clearFieldError('name'));
        document.getElementById('identifier').addEventListener('input', () => clearFieldError('identifier'));
        document.getElementById('password').addEventListener('input', () => clearFieldError('password'));
        document.getElementById('confirm-password').addEventListener('input', () => clearFieldError('confirmPassword'));

        document.getElementById('register-form').addEventListener('submit', async function (event) {
            event.preventDefault();
            clearAllErrors();

            const name = document.getElementById('full-name').value.trim();
            const identifier = document.getElementById('identifier').value.trim();
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('confirm-password').value;
            const role = document.getElementById('selected-role').value;
            const submitBtn = document.getElementById('register-submit-btn');
            const submitLabel = document.getElementById('register-submit-label');

            let hasClientError = false;
            if (!name) {
                setFieldError('name', 'Nama lengkap wajib diisi.');
                hasClientError = true;
            }
            if (!identifier) {
                setFieldError('identifier', 'Email atau nomor ponsel wajib diisi.');
                hasClientError = true;
            }
            if (!password) {
                setFieldError('password', 'Kata sandi wajib diisi.');
                hasClientError = true;
            } else if (password.length < 8) {
                setFieldError('password', 'Kata sandi minimal 8 karakter.');
                hasClientError = true;
            }
            if (password !== passwordConfirmation) {
                setFieldError('confirmPassword', 'Konfirmasi kata sandi tidak cocok.');
                hasClientError = true;
            }
            if (hasClientError) {
                return;
            }

            const payload = {
                name: name,
                password: password,
                password_confirmation: passwordConfirmation,
                role: role,
            };

            if (identifier.includes('@')) {
                payload.email = identifier;
            } else {
                payload.phone = identifier;
            }

            submitBtn.disabled = true;
            submitLabel.textContent = 'Mendaftarkan...';

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok) {
                    if (data.errors) {
                        if (data.errors.name) {
                            setFieldError('name', data.errors.name[0]);
                        }
                        if (data.errors.email) {
                            setFieldError('identifier', data.errors.email[0]);
                        } else if (data.errors.phone) {
                            setFieldError('identifier', data.errors.phone[0]);
                        }
                        if (data.errors.password) {
                            const pwdMsg = data.errors.password[0];
                            if (pwdMsg.toLowerCase().includes('konfirmasi')) {
                                setFieldError('confirmPassword', pwdMsg);
                            } else {
                                setFieldError('password', pwdMsg);
                            }
                        }
                        if (data.errors.role) {
                            setFieldError('identifier', data.errors.role[0]);
                        }
                    } else {
                        setFieldError('identifier', data.message || 'Registrasi gagal. Periksa kembali data Anda.');
                    }
                    return;
                }

                localStorage.setItem('rapiin_token', data.token);
                localStorage.setItem('rapiin_user', JSON.stringify(data.user));

                redirectByRole(data.user, data.verification_status);
            } catch (error) {
                setFieldError('identifier', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                submitLabel.textContent = 'Daftar Sekarang';
            }
        });
    </script>
</body>

</html>
