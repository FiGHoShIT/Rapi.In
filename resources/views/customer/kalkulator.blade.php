<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Kalkulator Harga - Rapi.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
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
    <script src="/js/rapiin-motion.js?v=2.2"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary": "#2E9E5B",
                        "outline": "#717783",
                        "secondary-container": "#8af6a9",
                        "surface-container-low": "#eff4ff",
                        "tertiary-fixed": "#d2e4ff",
                        "on-primary-container": "#fdfcff",
                        "on-secondary-fixed-variant": "#005229",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c0c7d3",
                        "secondary-fixed": "#8df9ac",
                        "on-tertiary": "#ffffff",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-surface": "#0B3154",
                        "primary-container": "#0077CC",
                        "on-primary-fixed": "#001c37",
                        "surface-container-high": "#dce9ff",
                        "secondary-fixed-dim": "#71dc92",
                        "surface-container-highest": "#d3e4fe",
                        "on-tertiary-fixed-variant": "#28486d",
                        "background": "#F8FAFC",
                        "inverse-on-surface": "#eaf1ff",
                        "inverse-surface": "#213145",
                        "surface-variant": "#d3e4fe",
                        "primary": "#005ea3",
                        "on-secondary-fixed": "#00210d",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed": "#001c37",
                        "on-tertiary-container": "#fcfbff",
                        "surface-dim": "#cbdbf5",
                        "surface-bright": "#F8FAFC",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#FFFFFF",
                        "on-surface-variant": "#404752",
                        "on-primary-fixed-variant": "#00487f",
                        "primary-fixed-dim": "#a1c9ff",
                        "tertiary-container": "#57769d",
                        "surface": "#F8FAFC",
                        "tertiary-fixed-dim": "#a9c9f4",
                        "tertiary": "#3e5d83",
                        "inverse-primary": "#a1c9ff",
                        "on-error": "#ffffff",
                        "on-secondary-container": "#00723b",
                        "surface-container": "#e5eeff",
                        "primary-fixed": "#d2e4ff",
                        "surface-tint": "#0061a7",
                        "on-background": "#0B3154"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "gutter": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-xl": "2.5rem",
                        "space-lg": "1.5rem",
                        "margin-mobile": "1rem",
                        "margin": "3rem",
                        "space-md": "1rem",
                        "gutter-mobile": "1rem"
                    },
                    fontFamily: {
                        "headline-lg-mobile": ["Inter", "sans-serif"],
                        "headline-sm": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "display": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "headline-lg": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "display-mobile": ["Inter", "sans-serif"],
                        "title-md": ["Inter", "sans-serif"],
                        "headline-md": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-lg-mobile": ["1.75rem", { "lineHeight": "2.25rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "headline-sm": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "body-md": ["1rem", { "lineHeight": "1.5rem", "fontWeight": "400" }],
                        "display": ["3.5rem", { "lineHeight": "4rem", "letterSpacing": "-0.03em", "fontWeight": "600" }],
                        "label-sm": ["0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "headline-lg": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "body-sm": ["0.875rem", { "lineHeight": "1.25rem", "fontWeight": "400" }],
                        "body-lg": ["1.125rem", { "lineHeight": "1.75rem", "fontWeight": "400" }],
                        "label-md": ["0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "label-lg": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "display-mobile": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "title-md": ["1.125rem", { "lineHeight": "1.5rem", "fontWeight": "600" }],
                        "headline-md": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "600" }]
                    }
                }
            }
        };
    </script>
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
        button {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
        }
    </style>
</head>

<body class="bg-surface text-on-surface antialiased font-body-md flex flex-col min-h-screen">
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
        <div class="h-16 px-gutter-mobile max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
                <a aria-label="Kembali ke Beranda"
                    class="w-11 h-11 flex items-center justify-center text-on-surface hover:text-primary transition-colors -ml-space-xs"
                    href="{{ route('customer.beranda') }}">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <img alt="Rapi.in Eco-Cleaning Logo" class="h-6 w-auto object-contain hidden"
                    src="/images/logo-rapiin.png" />
            </div>
            <h1
                class="font-title-md text-title-md text-on-surface font-semibold text-center truncate px-space-xs flex-1">
                Kalkulator Harga
            </h1>
            <div class="flex items-center justify-end w-11">
                <a aria-label="Beranda"
                    class="w-8 h-8 rounded-full bg-primary-container hover:bg-primary flex items-center justify-center shrink-0 transition-colors"
                    href="{{ route('customer.beranda') }}">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-surface">
        <div class="flex flex-col w-full max-w-md mx-auto pb-32">
            <!-- Sub-header context & Eco Promise -->
            <div class="px-gutter-mobile pt-3 pb-2 flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-semibold tracking-wider text-outline uppercase">Simulasi
                        Transparan</span>
                    <h2 class="text-sm font-semibold text-on-surface">Hitung Sesuai Kebutuhan</h2>
                </div>
                <div class="flex items-center gap-1 bg-[#ECFDF3] px-2.5 py-1 rounded-full">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[15px]"
                        style="font-variation-settings: 'FILL' 1;">eco</span>
                    <span class="text-[11px] font-semibold text-[#2E9E5B]">100% Organik</span>
                </div>
            </div>

            <!-- 1. Package Switcher Pills -->
            <div class="px-gutter-mobile py-2">
                <div class="bg-surface-container-lowest p-1 rounded-full flex items-center gap-1 shadow-sm"
                    id="package-tabs" role="tablist">
                    <!-- Dynamically rendered from /api/services -->
                </div>
                <div class="flex items-center justify-between gap-2 px-2 pt-2 text-[11px] text-outline">
                    <span class="truncate" id="package-subtitle">Memuat detail paket...</span>
                    <span class="font-medium text-primary shrink-0" id="package-standard-badge">Standar 30 m²</span>
                </div>
            </div>

            <!-- 2. Parameter Card 1: Room & Area -->
            <div class="px-gutter-mobile pt-2">
                <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm">
                    <!-- Card Header -->
                    <div class="flex items-center gap-2 pb-3 mb-3 border-b border-surface-container">
                        <div
                            class="w-7 h-7 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">bed</span>
                        </div>
                        <div>
                            <h3 class="text-xs font-semibold text-on-surface leading-tight">Parameter Ruangan</h3>
                            <p class="text-[11px] text-outline">Tentukan volume area yang akan dibersihkan</p>
                        </div>
                    </div>

                    <!-- Stepper: Jumlah Kamar -->
                    <div class="flex items-center justify-between py-1">
                        <div>
                            <div class="text-xs font-medium text-on-surface">Jumlah Kamar / Ruangan</div>
                            <div class="text-[11px] text-outline" id="room-rate-hint">+Rp 25.000 / ruangan ekstra</div>
                        </div>
                        <div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-full">
                            <button aria-label="Kurangi Kamar"
                                class="w-7 h-7 rounded-full bg-surface-container-lowest text-on-surface flex items-center justify-center text-sm font-semibold active:scale-95 transition-transform hover:bg-surface-container"
                                id="room-minus" type="button">
                                -
                            </button>
                            <span class="w-6 text-center text-xs font-bold text-on-surface" id="room-count">1</span>
                            <button aria-label="Tambah Kamar"
                                class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center text-sm font-semibold active:scale-95 transition-transform"
                                id="room-plus" type="button">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Range Slider: Area Size -->
                    <div class="mt-4 pt-3 border-t border-surface-container">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <div class="text-xs font-medium text-on-surface">Perkiraan Luas Area</div>
                                <div class="text-[11px] text-outline" id="area-rate-hint">
                                    +Rp 2.500 / m² di atas standar
                                </div>
                            </div>
                            <span
                                class="text-xs font-bold text-primary bg-surface-container-low px-2.5 py-0.5 rounded-full"
                                id="area-val-badge">
                                30 m²
                            </span>
                        </div>

                        <!-- Custom Slider Control -->
                        <div class="relative py-2">
                            <input
                                class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-[#0077CC]"
                                id="area-slider" max="120" min="10" step="5" type="range" value="30" />
                        </div>

                        <!-- Min / Standard / Max Scale Indicators -->
                        <div
                            class="flex justify-between items-center text-[10px] text-outline font-medium px-0.5 pt-0.5">
                            <span class="flex items-center gap-0.5">10 m² <span
                                    class="text-[9px] opacity-60">(Minimal)</span></span>
                            <span class="text-primary font-semibold" id="area-standard-scale">30 m² <span
                                    class="text-[9px] opacity-75">(Standar)</span></span>
                            <span>120 m²</span>
                        </div>
                    </div>

                    <!-- Friendly Micro-tip -->
                    <div class="mt-3.5 bg-surface-container-low/60 rounded-xl p-2.5 flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-[16px] mt-0.5 shrink-0">info</span>
                        <p class="text-[11px] text-on-surface-variant leading-relaxed">
                            Kamar mandi kos termasuk dalam kalkulasi jika berada di dalam unit kamar.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. Parameter Card 2: Add-ons -->
            <div class="px-gutter-mobile pt-3">
                <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm">
                    <!-- Card Header -->
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-surface-container">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-7 h-7 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[18px]">add_task</span>
                            </div>
                            <div>
                                <h3 class="text-xs font-semibold text-on-surface leading-tight">
                                    Layanan Tambahan (Add-ons)
                                </h3>
                                <p class="text-[11px] text-outline">Pilih perlengkapan &amp; tugas pendukung</p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] font-semibold text-outline tracking-wider uppercase">Opsional</span>
                    </div>

                    <!-- Dynamic Add-on List -->
                    <div class="space-y-2" id="addons-list">
                        <p class="text-xs text-outline text-center py-2">Memuat layanan tambahan...</p>
                    </div>
                </div>
            </div>

            <!-- Live Cost Breakdown Summary Card -->
            <div class="px-gutter-mobile pt-3">
                <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm text-xs space-y-1.5"
                    id="breakdown-card">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Harga Dasar Paket</span>
                        <span class="font-medium text-on-surface" id="bd-base-price">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span id="bd-rooms-label">Tambahan Kamar</span>
                        <span class="font-medium text-on-surface" id="bd-rooms-cost">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span id="bd-sqm-label">Tambahan Luas Area</span>
                        <span class="font-medium text-on-surface" id="bd-sqm-cost">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Layanan Tambahan (Add-ons)</span>
                        <span class="font-medium text-on-surface" id="bd-addons-cost">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Draft Saved Toast -->
            <div class="hidden px-gutter-mobile pt-3" id="draft-toast">
                <div
                    class="rounded-xl bg-[#ECFDF3] text-[#005229] px-3.5 py-2.5 flex items-center gap-2 text-xs font-medium">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]"
                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span id="draft-toast-text">Konfigurasi pesanan disimpan! Siap lanjut ke jadwal &amp; lokasi.</span>
                </div>
            </div>

            <!-- Trust Credentials Tagline -->
            <div class="px-gutter-mobile py-4 flex items-center justify-center gap-3 text-[11px] text-outline">
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-secondary text-[14px]">verified</span>
                    <span>Clean Hero Terverifikasi KTP</span>
                </div>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <div class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-secondary text-[14px]">shield</span>
                    <span>Garansi 100% Higienis</span>
                </div>
            </div>
        </div>

        <!-- 4. Sticky Bottom Price Summary Bar -->
        <aside aria-label="Ringkasan Estimasi Biaya"
            class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-surface-container-lowest px-4 py-3 z-30 shadow-[0_-4px_16px_rgba(0,0,0,0.06)] pb-safe">
            <div class="flex items-center justify-between gap-3">
                <!-- Left side: Price & Eco Badge -->
                <div class="flex flex-col min-w-0">
                    <span class="text-[11px] text-outline font-medium leading-none">Estimasi Total Biaya</span>
                    <div class="flex items-baseline gap-1 my-0.5">
                        <span class="text-lg font-bold text-on-surface tracking-tight" id="total-price">Rp 0</span>
                    </div>
                    <div class="flex items-center gap-1 text-[10px] text-[#2E9E5B] font-medium leading-none">
                        <span class="material-symbols-outlined text-[12px]"
                            style="font-variation-settings: 'FILL' 1;">spa</span>
                        <span>Termasuk alat &amp; cairan eco</span>
                    </div>
                </div>
                <!-- Right side: CTA Button -->
                <button
                    class="bg-primary-container text-on-primary font-semibold text-xs px-5 py-3 rounded-full hover:bg-primary active:scale-[0.98] transition-all flex items-center justify-center gap-1.5 shrink-0 shadow-none cursor-pointer disabled:opacity-60"
                    id="continue-order-btn" type="button">
                    <span id="continue-order-label">Lanjut Pesan</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </button>
            </div>
        </aside>
    </main>

    <script>
        (function initCalculator() {
            let packages = [];
            let addons = [];
            let activePackage = null;
            let roomCount = 1;
            let currentArea = 30;
            let selectedAddonIds = new Set();
            let lastServerResult = null;
            let calcDebounceTimer = null;

            const packageTabsEl = document.getElementById('package-tabs');
            const packageSubtitleEl = document.getElementById('package-subtitle');
            const packageStandardBadgeEl = document.getElementById('package-standard-badge');
            const roomRateHintEl = document.getElementById('room-rate-hint');
            const areaRateHintEl = document.getElementById('area-rate-hint');
            const areaStandardScaleEl = document.getElementById('area-standard-scale');
            const roomCountEl = document.getElementById('room-count');
            const roomMinusBtn = document.getElementById('room-minus');
            const roomPlusBtn = document.getElementById('room-plus');
            const areaSlider = document.getElementById('area-slider');
            const areaValBadge = document.getElementById('area-val-badge');
            const addonsListEl = document.getElementById('addons-list');
            const totalPriceEl = document.getElementById('total-price');
            const continueOrderBtn = document.getElementById('continue-order-btn');
            const continueOrderLabel = document.getElementById('continue-order-label');
            const draftToastEl = document.getElementById('draft-toast');
            const draftToastTextEl = document.getElementById('draft-toast-text');

            const bdBasePriceEl = document.getElementById('bd-base-price');
            const bdRoomsLabelEl = document.getElementById('bd-rooms-label');
            const bdRoomsCostEl = document.getElementById('bd-rooms-cost');
            const bdSqmLabelEl = document.getElementById('bd-sqm-label');
            const bdSqmCostEl = document.getElementById('bd-sqm-cost');
            const bdAddonsCostEl = document.getElementById('bd-addons-cost');

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function getAddonIcon(slug, isEco) {
                if (isEco || slug.includes('sterilisasi')) return 'sanitizer';
                if (slug.includes('piring')) return 'countertops';
                if (slug.includes('setrika')) return 'iron';
                if (slug.includes('kaca')) return 'window';
                return 'add_task';
            }

            function renderPackageTabs() {
                packageTabsEl.innerHTML = '';
                packages.forEach((pkg) => {
                    const isActive = activePackage && pkg.slug === activePackage.slug;
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('role', 'tab');
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    btn.dataset.slug = pkg.slug;
                    btn.textContent = pkg.slug === 'deep-cleaning' ? 'Deep Clean' : pkg.name;
                    btn.className = isActive
                        ? 'flex-1 py-1.5 px-3 rounded-full text-xs font-semibold bg-primary-container text-on-primary shadow-none transition-all text-center'
                        : 'flex-1 py-1.5 px-3 rounded-full text-xs font-medium text-outline transition-colors text-center hover:text-on-surface';

                    btn.addEventListener('click', () => selectPackage(pkg.slug, true));
                    packageTabsEl.appendChild(btn);
                });
            }

            function selectPackage(slug, syncUrl) {
                const found = packages.find((p) => p.slug === slug) || packages[0];
                if (!found) return;
                activePackage = found;

                if (currentArea < found.standard_sqm) {
                    currentArea = found.standard_sqm;
                    areaSlider.value = String(currentArea);
                    areaValBadge.textContent = `${currentArea} m²`;
                }

                packageSubtitleEl.textContent = `Paket ${found.name}: ${found.description}`;
                packageStandardBadgeEl.textContent = `Standar ${found.standard_sqm} m²`;
                roomRateHintEl.textContent = `+${formatRupiah(found.price_per_room)} / ruangan ekstra`;
                areaRateHintEl.textContent = `+${formatRupiah(found.price_per_sqm)} / m² di atas standar (${found.standard_sqm} m²)`;
                areaStandardScaleEl.innerHTML = `${found.standard_sqm} m² <span class="text-[9px] opacity-75">(Standar)</span>`;

                if (syncUrl && window.history && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('paket', found.slug);
                    window.history.replaceState({}, '', url.toString());
                }

                renderPackageTabs();
                recalculate(true);
            }

            function applyAddonVisual(label, checkbox, isEco) {
                const visual = label.querySelector('.checkbox-visual');
                const iconContainer = label.querySelector('.addon-icon-box');
                const priceEl = label.querySelector('.addon-price-label');

                if (checkbox.checked) {
                    label.classList.remove('bg-surface-container-lowest');
                    label.classList.add('bg-surface-container-low/70');
                    if (isEco) {
                        visual.className = 'checkbox-visual w-5 h-5 rounded bg-[#2E9E5B] flex items-center justify-center text-white';
                    } else {
                        visual.className = 'checkbox-visual w-5 h-5 rounded bg-primary-container flex items-center justify-center text-on-primary';
                        iconContainer.classList.remove('bg-surface-container-low', 'text-outline');
                        iconContainer.classList.add('bg-surface-container-lowest', 'text-primary');
                        priceEl.classList.remove('text-outline');
                        priceEl.classList.add('text-primary');
                    }
                } else {
                    label.classList.remove('bg-surface-container-low/70');
                    label.classList.add('bg-surface-container-lowest');
                    visual.className = 'checkbox-visual w-5 h-5 rounded bg-surface-container flex items-center justify-center text-transparent';
                    if (!isEco) {
                        iconContainer.classList.remove('bg-surface-container-lowest', 'text-primary');
                        iconContainer.classList.add('bg-surface-container-low', 'text-outline');
                        priceEl.classList.remove('text-primary');
                        priceEl.classList.add('text-outline');
                    }
                }
            }

            function renderAddons() {
                addonsListEl.innerHTML = '';
                addons.forEach((addon) => {
                    const isChecked = selectedAddonIds.has(addon.id);
                    const isEco = Boolean(addon.is_eco);
                    const iconName = getAddonIcon(addon.slug, isEco);

                    const label = document.createElement('label');
                    label.className = 'addon-item flex items-center justify-between p-3 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low/40 transition-all cursor-pointer';

                    const left = document.createElement('div');
                    left.className = 'flex items-center gap-3 min-w-0 pr-2';

                    const iconBox = document.createElement('div');
                    iconBox.className = isEco
                        ? 'addon-icon-box w-8 h-8 rounded-lg bg-[#ECFDF3] flex items-center justify-center text-[#2E9E5B] shrink-0'
                        : 'addon-icon-box w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-outline shrink-0';
                    const iconSpan = document.createElement('span');
                    iconSpan.className = 'material-symbols-outlined text-[18px]';
                    if (isEco) iconSpan.style.fontVariationSettings = "'FILL' 1";
                    iconSpan.textContent = iconName;
                    iconBox.appendChild(iconSpan);

                    const textWrap = document.createElement('div');
                    textWrap.className = 'min-w-0';

                    const nameRow = document.createElement('div');
                    nameRow.className = 'flex items-center gap-1.5';
                    const nameSpan = document.createElement('span');
                    nameSpan.className = 'text-xs font-medium text-on-surface truncate';
                    nameSpan.textContent = addon.name;
                    nameRow.appendChild(nameSpan);

                    if (isEco) {
                        const ecoBadge = document.createElement('span');
                        ecoBadge.className = 'text-[9px] font-bold bg-[#ECFDF3] text-[#2E9E5B] px-1.5 py-0.5 rounded-full uppercase tracking-wide shrink-0';
                        ecoBadge.textContent = 'Eco';
                        nameRow.appendChild(ecoBadge);
                    }

                    const priceDiv = document.createElement('div');
                    priceDiv.className = isEco
                        ? 'addon-price-label text-[11px] font-semibold text-[#2E9E5B]'
                        : 'addon-price-label text-[11px] font-semibold text-outline';
                    priceDiv.textContent = `+${formatRupiah(addon.price)}`;

                    textWrap.append(nameRow, priceDiv);
                    left.append(iconBox, textWrap);

                    const right = document.createElement('div');
                    right.className = 'flex items-center';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.className = 'addon-check sr-only';
                    checkbox.value = String(addon.id);
                    checkbox.checked = isChecked;

                    const visual = document.createElement('div');
                    visual.className = 'checkbox-visual w-5 h-5 rounded bg-surface-container flex items-center justify-center text-transparent';
                    visual.innerHTML = '<span class="material-symbols-outlined text-[15px] font-bold">check</span>';

                    right.append(checkbox, visual);
                    label.append(left, right);

                    applyAddonVisual(label, checkbox, isEco);

                    checkbox.addEventListener('change', () => {
                        if (checkbox.checked) {
                            selectedAddonIds.add(addon.id);
                        } else {
                            selectedAddonIds.delete(addon.id);
                        }
                        applyAddonVisual(label, checkbox, isEco);
                        recalculate(true);
                    });

                    addonsListEl.appendChild(label);
                });
            }

            function updateBreakdownUI(breakdown, totalPrice) {
                bdBasePriceEl.textContent = formatRupiah(breakdown.base_price);
                bdRoomsLabelEl.textContent = breakdown.extra_rooms > 0
                    ? `Tambahan Kamar (+${breakdown.extra_rooms})`
                    : 'Tambahan Kamar';
                bdRoomsCostEl.textContent = formatRupiah(breakdown.extra_rooms_cost);

                bdSqmLabelEl.textContent = breakdown.extra_sqm > 0
                    ? `Tambahan Luas (+${breakdown.extra_sqm} m²)`
                    : 'Tambahan Luas Area';
                bdSqmCostEl.textContent = formatRupiah(breakdown.extra_sqm_cost);

                bdAddonsCostEl.textContent = formatRupiah(breakdown.addons_cost);
                totalPriceEl.textContent = formatRupiah(totalPrice);
            }

            function computeLocalEstimate() {
                if (!activePackage) return null;
                const extraRooms = Math.max(0, roomCount - 1);
                const extraRoomsCost = extraRooms * activePackage.price_per_room;
                const extraSqm = Math.max(0, currentArea - activePackage.standard_sqm);
                const extraSqmCost = extraSqm * activePackage.price_per_sqm;

                let addonsCost = 0;
                const selectedAddons = addons.filter((a) => selectedAddonIds.has(a.id));
                selectedAddons.forEach((a) => {
                    addonsCost += Number(a.price || 0);
                });

                const totalPrice = activePackage.base_price + extraRoomsCost + extraSqmCost + addonsCost;
                const breakdown = {
                    base_price: activePackage.base_price,
                    extra_rooms: extraRooms,
                    extra_rooms_cost: extraRoomsCost,
                    standard_sqm: activePackage.standard_sqm,
                    extra_sqm: extraSqm,
                    extra_sqm_cost: extraSqmCost,
                    addons_cost: addonsCost,
                    selected_addons: selectedAddons,
                };
                return { breakdown, total_price: totalPrice };
            }

            async function syncCalculationWithServer() {
                if (!activePackage) return null;
                try {
                    const response = await fetch('/api/services/calculate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            package_slug: activePackage.slug,
                            room_count: roomCount,
                            area_sqm: currentArea,
                            addon_ids: Array.from(selectedAddonIds),
                        }),
                    });

                    if (!response.ok) return null;
                    const data = await response.json();
                    lastServerResult = data;
                    updateBreakdownUI(data.breakdown, data.total_price);
                    return data;
                } catch (error) {
                    return null;
                }
            }

            function recalculate(triggerServer) {
                const local = computeLocalEstimate();
                if (local) {
                    updateBreakdownUI(local.breakdown, local.total_price);
                }
                if (triggerServer) {
                    clearTimeout(calcDebounceTimer);
                    calcDebounceTimer = setTimeout(() => {
                        syncCalculationWithServer();
                    }, 150);
                }
            }

            roomMinusBtn.addEventListener('click', () => {
                if (roomCount > 1) {
                    roomCount--;
                    roomCountEl.textContent = String(roomCount);
                    recalculate(true);
                }
            });

            roomPlusBtn.addEventListener('click', () => {
                if (roomCount < 12) {
                    roomCount++;
                    roomCountEl.textContent = String(roomCount);
                    recalculate(true);
                }
            });

            areaSlider.addEventListener('input', (e) => {
                currentArea = parseInt(e.target.value, 10);
                areaValBadge.textContent = `${currentArea} m²`;
                recalculate(true);
            });

            continueOrderBtn.addEventListener('click', async () => {
                if (!activePackage) return;
                continueOrderBtn.disabled = true;
                continueOrderLabel.textContent = 'Menyimpan...';

                const verified = await syncCalculationWithServer();
                const finalCalc = verified || computeLocalEstimate();

                const draft = {
                    package_slug: activePackage.slug,
                    package_name: activePackage.name,
                    room_count: roomCount,
                    area_sqm: currentArea,
                    addon_ids: Array.from(selectedAddonIds),
                    breakdown: finalCalc ? finalCalc.breakdown : null,
                    total_price: finalCalc ? finalCalc.total_price : 0,
                    saved_at: new Date().toISOString(),
                };

                localStorage.setItem('rapiin_booking_draft', JSON.stringify(draft));

                draftToastTextEl.textContent = `Konfigurasi ${draft.package_name} (${formatRupiah(draft.total_price)}) disimpan! Mengarahkan ke halaman jadwal & lokasi...`;
                draftToastEl.classList.remove('hidden');

                window.location.href = '{{ route('customer.pesan') }}';
            });

            async function loadCatalog() {
                const params = new URLSearchParams(window.location.search);
                const requestedSlug = params.get('paket') || 'reguler';

                try {
                    const response = await fetch('/api/services', {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) throw new Error('Gagal memuat katalog');
                    const data = await response.json();

                    packages = data.packages || [];
                    addons = data.addons || [];

                    const initialPkg = packages.find((p) => p.slug === requestedSlug)
                        || packages.find((p) => p.slug === 'reguler')
                        || packages[0];

                    if (initialPkg) {
                        currentArea = initialPkg.standard_sqm;
                        areaSlider.value = String(currentArea);
                        areaValBadge.textContent = `${currentArea} m²`;
                        roomCount = 1;
                        roomCountEl.textContent = String(roomCount);
                        renderAddons();
                        selectPackage(initialPkg.slug, false);
                    }
                } catch (error) {
                    packageSubtitleEl.textContent = 'Gagal memuat katalog layanan.';
                }
            }

            loadCatalog();
        })();
    </script>
</body>

</html>
