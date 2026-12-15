<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Menunggu Verifikasi Admin - Rapi.in</title>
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
                        "on-secondary-container": "#00723b",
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
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet" />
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
        button,
        ::placeholder {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen">
    <header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-16 px-gutter-mobile max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
                <button aria-label="Keluar"
                    class="min-w-[44px] min-h-[44px] px-2 flex items-center justify-center gap-1.5 text-on-surface hover:text-error transition-colors font-label-md text-label-md font-medium"
                    id="logoutBtn" type="button">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Keluar</span>
                </button>
            </div>
            <div class="flex items-center gap-1.5">
                <img alt="Rapi.in" class="h-7 w-7 object-contain" src="/images/logo-rapiin.png" />
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 bg-surface pb-safe">
        <div class="flex flex-col w-full max-w-md mx-auto px-gutter-mobile py-space-lg gap-space-lg">
            <div
                class="w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col items-center text-center gap-space-md">
                <div
                    class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-on-tertiary-fixed-variant">
                    <span class="material-symbols-outlined text-[16px] animate-pulse">schedule</span>
                    <span class="font-label-sm text-label-sm">Status: Menunggu Verifikasi Admin (Pending)</span>
                </div>

                <div
                    class="w-16 h-16 rounded-full bg-surface-container-low flex items-center justify-center text-primary mt-space-xs">
                    <span class="material-symbols-outlined text-[32px]"
                        style="font-variation-settings: 'FILL' 1;">hourglass_top</span>
                </div>

                <div class="flex flex-col gap-space-xs max-w-xs">
                    <h1 class="font-headline-sm text-headline-sm text-on-surface">Dokumen Sedang Ditinjau</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Tim Admin Rapi.in sedang memeriksa KTP dan SKCK Anda. Proses ini biasanya memakan waktu maksimal
                        1x24 jam.
                    </p>
                </div>

                <div
                    class="w-full bg-surface-container-low rounded-xl p-space-sm flex flex-col gap-space-xs mt-space-xs">
                    <div
                        class="flex items-center justify-between bg-surface-container-lowest rounded-lg px-space-md py-space-sm">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-[20px] text-primary">badge</span>
                            <span class="font-label-lg text-label-lg text-on-surface truncate">e-KTP Asli</span>
                        </div>
                        <span
                            class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm shrink-0"
                            id="ktpStatusBadge">
                            <span class="material-symbols-outlined text-[14px]"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            <span id="ktpStatusText">Terkirim</span>
                        </span>
                    </div>
                    <div
                        class="flex items-center justify-between bg-surface-container-lowest rounded-lg px-space-md py-space-sm">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-[20px] text-primary">description</span>
                            <span class="font-label-lg text-label-lg text-on-surface truncate">SKCK Aktif</span>
                        </div>
                        <span
                            class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm shrink-0"
                            id="skckStatusBadge">
                            <span class="material-symbols-outlined text-[14px]"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            <span id="skckStatusText">Terkirim</span>
                        </span>
                    </div>
                </div>

                <button
                    class="w-full h-12 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-xs hover:bg-primary transition-colors mt-space-xs disabled:opacity-60 disabled:cursor-not-allowed"
                    id="refreshStatusBtn" type="button">
                    <span class="material-symbols-outlined text-[18px]" id="refreshIcon">refresh</span>
                    <span id="refreshText">Periksa Status Terbaru</span>
                </button>

                <div class="hidden w-full rounded-lg bg-surface-container-low px-space-md py-space-sm text-on-surface-variant font-label-md text-label-md items-center justify-center gap-space-xs"
                    id="statusToast">
                    <span class="material-symbols-outlined text-[16px] text-primary">info</span>
                    <span id="statusToastText">Dokumen masih dalam antrean peninjauan admin.</span>
                </div>
            </div>

            <div class="flex items-center justify-center">
                <a class="inline-flex items-center gap-space-xs font-label-lg text-label-lg text-primary hover:text-on-primary-fixed-variant transition-colors py-space-xs px-space-sm"
                    href="https://wa.me/{{ config('services.whatsapp.cs_phone', '6281234567890') }}?text={{ urlencode('Halo Tim Rapi.in, saya membutuhkan bantuan terkait status verifikasi Mitra saya.') }}"
                    target="_blank" rel="noopener noreferrer">
                    <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    <span>Butuh bantuan? Hubungi Tim Rapi.in</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('refreshStatusBtn');
            const icon = document.getElementById('refreshIcon');
            const text = document.getElementById('refreshText');
            const toast = document.getElementById('statusToast');
            const toastText = document.getElementById('statusToastText');
            const logoutBtn = document.getElementById('logoutBtn');

            function showToast(message) {
                toastText.textContent = message;
                toast.classList.remove('hidden');
                toast.classList.add('flex');
            }

            async function handleLogout() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (token) {
                    try {
                        await fetch('/api/logout', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Authorization': `Bearer ${token}`,
                            },
                        });
                    } catch (e) {
                        // ignore network error on logout
                    }
                }
                if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                window.location.replace('{{ route('login') }}');
            }

            async function checkVerificationStatus(manualTrigger) {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                if (manualTrigger && btn) {
                    icon.classList.add('animate-spin');
                    text.textContent = 'Memeriksa...';
                    btn.disabled = true;
                }

                try {
                    const response = await fetch('/api/mitra/verifikasi/status', {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                    });

                    if (response.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (response.status === 403) {
                        window.location.replace('/customer/beranda');
                        return;
                    }

                    const data = await response.json();

                    try {
                        const storedUser = JSON.parse((sessionStorage.getItem('rapiin_user') || localStorage.getItem('rapiin_user')) || '{}');
                        storedUser.verification_status = data.verification_status;
                        localStorage.setItem('rapiin_user', JSON.stringify(storedUser));
                    } catch (e) {
                        // ignore
                    }

                    if (data.verification_status === 'approved') {
                        window.location.replace('/mitra/dashboard');
                        return;
                    }

                    if (data.verification_status === 'unverified' || data.verification_status === 'rejected') {
                        window.location.replace('/mitra/verifikasi');
                        return;
                    }

                    document.getElementById('ktpStatusText').textContent = data.ktp_uploaded ? 'Terkirim' : 'Belum';
                    document.getElementById('skckStatusText').textContent = data.skck_uploaded ? 'Terkirim' : 'Belum';

                    if (manualTrigger) {
                        showToast('Dokumen masih dalam antrean peninjauan admin.');
                    }
                } catch (error) {
                    if (manualTrigger) {
                        showToast('Gagal memeriksa status terbaru. Periksa koneksi Anda.');
                    }
                } finally {
                    if (manualTrigger && btn) {
                        icon.classList.remove('animate-spin');
                        text.textContent = 'Periksa Status Terbaru';
                        btn.disabled = false;
                    }
                }
            }

            if (logoutBtn) {
                logoutBtn.addEventListener('click', handleLogout);
            }

            if (btn) {
                btn.addEventListener('click', function () {
                    checkVerificationStatus(true);
                });
            }

            checkVerificationStatus(false);
        })();
    </script>
</body>

</html>
