<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Verifikasi Dokumen Clean Hero - Rapi.in</title>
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
                    class="min-w-[44px] min-h-[44px] flex items-center justify-center gap-1 text-on-surface hover:text-primary transition-colors font-label-md text-label-md"
                    id="logout-back-btn" onclick="logoutMitra()" type="button">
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
        <div class="flex flex-col w-full max-w-md mx-auto px-gutter-mobile pb-space-xl gap-space-lg">
            <section class="flex flex-col gap-space-xs pt-space-sm">
                <h1 class="font-headline-md text-headline-md text-on-surface">Lengkapi Dokumen Identitas</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Unggah foto KTP dan SKCK aktif agar akun Anda terverifikasi dan dipercaya pelanggan.
                </p>
            </section>

            <!-- Rejection Notice Banner (Shown if status is rejected) -->
            <section class="hidden bg-error-container text-on-error-container rounded-xl p-space-md items-start gap-space-sm"
                id="rejection-banner">
                <span class="material-symbols-outlined text-[20px] text-error shrink-0 mt-0.5">warning</span>
                <div class="flex flex-col gap-1">
                    <span class="font-label-lg text-label-lg font-semibold">Verifikasi Sebelumnya Ditolak</span>
                    <p class="font-label-md text-label-md leading-relaxed" id="rejection-reason-text">
                        Silakan unggah ulang foto e-KTP dan SKCK yang jelas dan masih berlaku.
                    </p>
                </div>
            </section>

            <form class="flex flex-col gap-space-lg" id="verification-form" novalidate>
                <input accept="image/jpeg,image/png" class="hidden" id="ktp-input" name="ktp" type="file" />
                <input accept="image/jpeg,image/png" class="hidden" id="skck-input" name="skck" type="file" />

                <section class="flex flex-col gap-space-md">
                    <!-- KTP Card -->
                    <div class="w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md transition-colors cursor-pointer"
                        id="ktp-card" onclick="triggerFileSelect('ktp')">
                        <div class="flex items-start justify-between gap-space-sm">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-surface-container-low text-on-surface-variant flex items-center justify-center shrink-0 transition-colors"
                                    id="ktp-icon-wrap">
                                    <span class="material-symbols-outlined text-[22px]">photo_camera</span>
                                </div>
                                <div class="flex flex-col gap-space-xs min-w-0">
                                    <span class="font-label-lg text-label-lg text-on-surface">Foto e-KTP Asli</span>
                                    <span class="font-label-md text-label-md text-on-surface-variant">
                                        Pastikan NIK dan foto terlihat jelas (JPG/PNG, maks. 5 MB)
                                    </span>
                                </div>
                            </div>
                            <button
                                class="shrink-0 font-label-md text-label-md text-primary bg-primary-fixed/60 px-space-sm py-space-xs rounded-full hover:bg-surface-container transition-colors"
                                id="ktp-action-pill" onclick="event.stopPropagation(); triggerFileSelect('ktp');"
                                type="button">
                                Unggah
                            </button>
                        </div>

                        <!-- Preview + File Info Badge -->
                        <div class="hidden flex-col gap-space-sm" id="ktp-preview-wrap">
                            <img alt="Preview e-KTP"
                                class="w-full h-36 object-cover rounded-lg bg-surface-container-low border border-surface-container"
                                id="ktp-preview-img" src="" />
                            <div class="flex items-center justify-between bg-secondary-container/40 text-on-secondary-container rounded-lg px-space-md py-space-sm"
                                id="ktp-badge">
                                <div class="flex items-center gap-space-sm min-w-0">
                                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0"
                                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="font-label-md text-label-md truncate" id="ktp-badge-text"></span>
                                </div>
                                <span
                                    class="material-symbols-outlined text-[18px] text-on-secondary-container shrink-0">image</span>
                            </div>
                        </div>

                        <!-- Inline Error -->
                        <div class="hidden items-center gap-1.5 px-1" id="ktp-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error font-normal"
                                id="ktp-error-text"></span>
                        </div>
                    </div>

                    <!-- SKCK Card -->
                    <div class="w-full text-left bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md hover:bg-surface-container-low/50 transition-all cursor-pointer"
                        id="skck-card" onclick="triggerFileSelect('skck')">
                        <div class="flex items-start justify-between gap-space-sm w-full">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-surface-container-low text-on-surface-variant flex items-center justify-center shrink-0 transition-colors"
                                    id="skck-icon-wrap">
                                    <span class="material-symbols-outlined text-[22px]">description</span>
                                </div>
                                <div class="flex flex-col gap-space-xs min-w-0">
                                    <span class="font-label-lg text-label-lg text-on-surface">Foto SKCK Aktif</span>
                                    <span class="font-label-md text-label-md text-on-surface-variant">
                                        Surat Keterangan Catatan Kepolisian yang masih berlaku (JPG/PNG, maks. 5 MB)
                                    </span>
                                </div>
                            </div>
                            <button
                                class="shrink-0 font-label-md text-label-md text-primary bg-primary-fixed/60 px-space-sm py-space-xs rounded-full hover:bg-surface-container transition-colors"
                                id="skck-action-pill" onclick="event.stopPropagation(); triggerFileSelect('skck');"
                                type="button">
                                Unggah
                            </button>
                        </div>

                        <!-- Preview + File Info Badge -->
                        <div class="hidden flex-col gap-space-sm w-full" id="skck-preview-wrap">
                            <img alt="Preview SKCK"
                                class="w-full h-36 object-cover rounded-lg bg-surface-container-low border border-surface-container"
                                id="skck-preview-img" src="" />
                            <div class="flex items-center justify-between bg-secondary-container/40 text-on-secondary-container rounded-lg px-space-md py-space-sm w-full"
                                id="skck-badge">
                                <div class="flex items-center gap-space-sm min-w-0">
                                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0"
                                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="font-label-md text-label-md truncate" id="skck-badge-text"></span>
                                </div>
                                <span
                                    class="material-symbols-outlined text-[18px] text-on-secondary-container shrink-0">image</span>
                            </div>
                        </div>

                        <!-- Inline Error -->
                        <div class="hidden items-center gap-1.5 px-1" id="skck-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error font-normal"
                                id="skck-error-text"></span>
                        </div>
                    </div>
                </section>

                <!-- General Error Notice -->
                <div class="hidden bg-error-container text-on-error-container rounded-xl px-space-md py-space-sm items-center gap-space-sm"
                    id="form-error">
                    <span class="material-symbols-outlined text-[18px] text-error shrink-0">error</span>
                    <span class="font-label-md text-label-md" id="form-error-text"></span>
                </div>

                <!-- Security Assurance -->
                <section class="bg-surface-container-low rounded-xl p-space-md flex items-start gap-space-md">
                    <span class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5"
                        style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <p class="font-label-md text-label-md text-on-surface-variant leading-relaxed">
                        Data Anda dienkripsi dan hanya digunakan untuk proses verifikasi internal Rapi.in. Gambar
                        otomatis dikompresi di server untuk menghemat kuota.
                    </p>
                </section>

                <!-- Submit Button -->
                <section class="pt-space-sm">
                    <button
                        class="w-full h-12 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-sm hover:bg-primary active:scale-[0.99] transition-all disabled:opacity-60 disabled:cursor-not-allowed"
                        id="submit-btn" type="submit">
                        <span id="submit-text">Kirim Dokumen Verifikasi</span>
                        <span class="material-symbols-outlined text-[18px]" id="submit-icon">arrow_forward</span>
                    </button>
                </section>
            </form>
        </div>
    </main>

    <script>
        const MAX_FILE_SIZE = 5 * 1024 * 1024;
        const ALLOWED_TYPES = ['image/jpeg', 'image/png'];
        const objectUrls = { ktp: null, skck: null };

        function formatFileSize(bytes) {
            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }
            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }

        function triggerFileSelect(type) {
            const input = document.getElementById(`${type}-input`);
            if (input) input.click();
        }

        function setCardError(type, message) {
            const errBox = document.getElementById(`${type}-error`);
            const errText = document.getElementById(`${type}-error-text`);
            errText.textContent = message;
            errBox.classList.remove('hidden');
            errBox.classList.add('flex');
        }

        function clearCardError(type) {
            const errBox = document.getElementById(`${type}-error`);
            errBox.classList.add('hidden');
            errBox.classList.remove('flex');
        }

        function setFormError(message) {
            const box = document.getElementById('form-error');
            const text = document.getElementById('form-error-text');
            text.textContent = message;
            box.classList.remove('hidden');
            box.classList.add('flex');
        }

        function clearFormError() {
            const box = document.getElementById('form-error');
            box.classList.add('hidden');
            box.classList.remove('flex');
        }

        function handleFileChange(type, event) {
            clearCardError(type);
            clearFormError();

            const file = event.target.files[0];
            if (!file) return;

            if (!ALLOWED_TYPES.includes(file.type)) {
                event.target.value = '';
                setCardError(type, 'Format file harus JPG atau PNG.');
                return;
            }

            if (file.size > MAX_FILE_SIZE) {
                event.target.value = '';
                setCardError(type, 'Ukuran file melebihi batas maksimal 5 MB.');
                return;
            }

            if (objectUrls[type]) {
                URL.revokeObjectURL(objectUrls[type]);
            }
            objectUrls[type] = URL.createObjectURL(file);

            const iconWrap = document.getElementById(`${type}-icon-wrap`);
            const actionPill = document.getElementById(`${type}-action-pill`);
            const previewWrap = document.getElementById(`${type}-preview-wrap`);
            const previewImg = document.getElementById(`${type}-preview-img`);
            const badgeText = document.getElementById(`${type}-badge-text`);

            iconWrap.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
            iconWrap.classList.add('bg-primary-fixed', 'text-on-primary-fixed');

            actionPill.textContent = 'Ganti';
            actionPill.classList.remove('bg-primary-fixed/60');
            actionPill.classList.add('bg-surface-container-low');

            previewImg.src = objectUrls[type];
            badgeText.textContent = `${file.name} • ${formatFileSize(file.size)} (kompresi otomatis)`;

            previewWrap.classList.remove('hidden');
            previewWrap.classList.add('flex');
        }

        document.getElementById('ktp-input').addEventListener('change', (e) => handleFileChange('ktp', e));
        document.getElementById('skck-input').addEventListener('change', (e) => handleFileChange('skck', e));

        async function logoutMitra() {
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
                    // ignore
                }
            }
            if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
            window.location.href = '{{ route('login') }}';
        }

        async function guardMitraVerificationPage() {
            const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
            if (!token) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            try {
                const res = await fetch('/api/mitra/verifikasi/status', {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                    },
                });

                if (res.status === 401) {
                    if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                if (res.status === 403) {
                    window.location.href = '/customer/beranda';
                    return;
                }

                if (res.ok) {
                    const data = await res.json();
                    if (data.verification_status === 'pending') {
                        window.location.replace('/mitra/pending');
                        return;
                    }
                    if (data.verification_status === 'approved') {
                        window.location.replace('/mitra/dashboard');
                        return;
                    }
                    if (data.verification_status === 'rejected') {
                        const banner = document.getElementById('rejection-banner');
                        const reasonText = document.getElementById('rejection-reason-text');
                        if (data.rejection_reason) {
                            reasonText.textContent = data.rejection_reason;
                        }
                        banner.classList.remove('hidden');
                        banner.classList.add('flex');
                    }
                }
            } catch (error) {
                // Keep page usable if offline temporarily
            }
        }

        document.getElementById('verification-form').addEventListener('submit', async function (event) {
            event.preventDefault();
            clearCardError('ktp');
            clearCardError('skck');
            clearFormError();

            const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
            if (!token) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            const ktpFile = document.getElementById('ktp-input').files[0];
            const skckFile = document.getElementById('skck-input').files[0];

            let hasError = false;
            if (!ktpFile) {
                setCardError('ktp', 'Foto e-KTP asli wajib diunggah.');
                hasError = true;
            }
            if (!skckFile) {
                setCardError('skck', 'Foto SKCK aktif wajib diunggah.');
                hasError = true;
            }
            if (hasError) return;

            const btn = document.getElementById('submit-btn');
            const text = document.getElementById('submit-text');
            const icon = document.getElementById('submit-icon');

            btn.disabled = true;
            text.textContent = 'Mengirim Dokumen...';
            icon.textContent = 'sync';
            icon.classList.add('animate-spin');

            const formData = new FormData();
            formData.append('ktp', ktpFile);
            formData.append('skck', skckFile);

            try {
                const response = await fetch('/api/mitra/verifikasi', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                    },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok) {
                    if (response.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    if (data.errors) {
                        if (data.errors.ktp) setCardError('ktp', data.errors.ktp[0]);
                        if (data.errors.skck) setCardError('skck', data.errors.skck[0]);
                    } else {
                        setFormError(data.message || 'Gagal mengunggah dokumen verifikasi.');
                    }
                    btn.disabled = false;
                    text.textContent = 'Kirim Dokumen Verifikasi';
                    icon.classList.remove('animate-spin');
                    icon.textContent = 'arrow_forward';
                    return;
                }

                try {
                    const storedUser = JSON.parse((sessionStorage.getItem('rapiin_user') || localStorage.getItem('rapiin_user')) || '{}');
                    storedUser.verification_status = data.verification_status || 'pending';
                    localStorage.setItem('rapiin_user', JSON.stringify(storedUser));
                } catch (e) {
                    // ignore JSON parse issues
                }

                btn.classList.remove('bg-primary-container', 'hover:bg-primary');
                btn.classList.add('bg-secondary');
                text.textContent = 'Dokumen Terkirim';
                icon.classList.remove('animate-spin');
                icon.textContent = 'check_circle';
                icon.style.fontVariationSettings = "'FILL' 1";

                window.location.replace(data.redirect_to || '/mitra/pending');
            } catch (error) {
                setFormError('Terjadi kesalahan jaringan. Silakan coba lagi.');
                btn.disabled = false;
                text.textContent = 'Kirim Dokumen Verifikasi';
                icon.classList.remove('animate-spin');
                icon.textContent = 'arrow_forward';
            }
        });

        guardMitraVerificationPage();
    </script>
</body>

</html>
