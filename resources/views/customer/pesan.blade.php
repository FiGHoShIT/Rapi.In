<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Jadwal &amp; Lokasi - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link crossorigin="" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" rel="stylesheet" />
    <style>
        @layer base {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                min-height: 100%;
            }

            body {
                overscroll-behavior-y: none;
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
                        "tertiary": "#3e5d83",
                        "on-tertiary-container": "#fcfbff",
                        "on-tertiary-fixed-variant": "#28486d",
                        "surface-container-low": "#eff4ff",
                        "on-primary": "#ffffff",
                        "on-primary-fixed-variant": "#00487f",
                        "on-tertiary-fixed": "#001c37",
                        "on-secondary-container": "#00723b",
                        "on-error-container": "#93000a",
                        "on-secondary": "#ffffff",
                        "surface-bright": "#F8FAFC",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#404752",
                        "surface-container-highest": "#d3e4fe",
                        "tertiary-fixed-dim": "#a9c9f4",
                        "background": "#F8FAFC",
                        "secondary-fixed": "#8df9ac",
                        "primary": "#005ea3",
                        "primary-fixed": "#d2e4ff",
                        "surface-container": "#e5eeff",
                        "surface-variant": "#d3e4fe",
                        "inverse-surface": "#213145",
                        "outline-variant": "#c0c7d3",
                        "inverse-primary": "#a1c9ff",
                        "error-container": "#ffdad6",
                        "on-secondary-fixed": "#00210d",
                        "secondary-container": "#8af6a9",
                        "surface-dim": "#cbdbf5",
                        "error": "#ba1a1a",
                        "surface-container-lowest": "#FFFFFF",
                        "outline": "#717783",
                        "surface": "#F8FAFC",
                        "tertiary-container": "#57769d",
                        "on-secondary-fixed-variant": "#005229",
                        "tertiary-fixed": "#d2e4ff",
                        "secondary": "#2E9E5B",
                        "surface-container-high": "#dce9ff",
                        "on-background": "#0B3154",
                        "on-primary-fixed": "#001c37",
                        "on-error": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-tint": "#0061a7",
                        "primary-fixed-dim": "#a1c9ff",
                        "primary-container": "#0077CC",
                        "on-primary-container": "#fdfcff",
                        "secondary-fixed-dim": "#71dc92",
                        "on-surface": "#0B3154"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-md": "1rem",
                        "space-xl": "2.5rem",
                        "gutter": "1.5rem",
                        "gutter-mobile": "1rem",
                        "margin": "3rem",
                        "margin-mobile": "1rem",
                        "space-sm": "0.5rem",
                        "space-lg": "1.5rem",
                        "space-xs": "0.25rem"
                    },
                    fontFamily: {
                        "headline-md": ["Inter", "sans-serif"],
                        "headline-lg": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "display": ["Inter", "sans-serif"],
                        "headline-lg-mobile": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "title-md": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "display-mobile": ["Inter", "sans-serif"],
                        "headline-sm": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-md": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "headline-lg": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "label-lg": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "display": ["3.5rem", { "lineHeight": "4rem", "letterSpacing": "-0.03em", "fontWeight": "600" }],
                        "headline-lg-mobile": ["1.75rem", { "lineHeight": "2.25rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "body-sm": ["0.875rem", { "lineHeight": "1.25rem", "fontWeight": "400" }],
                        "label-sm": ["0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "body-lg": ["1.125rem", { "lineHeight": "1.75rem", "fontWeight": "400" }],
                        "body-md": ["1rem", { "lineHeight": "1.5rem", "fontWeight": "400" }],
                        "title-md": ["1.125rem", { "lineHeight": "1.5rem", "fontWeight": "600" }],
                        "label-md": ["0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "display-mobile": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "headline-sm": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" }]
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

        .leaflet-container {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-surface text-on-surface antialiased flex flex-col min-h-screen">
    <header
        class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-16 px-gutter-mobile max-w-md mx-auto flex items-center justify-between relative">
            <a aria-label="Kembali ke Kalkulator"
                class="w-11 h-11 -ml-2 rounded-full flex items-center justify-center text-on-surface hover:text-primary transition-colors focus:outline-none"
                href="{{ route('customer.kalkulator') }}" id="back-to-calc-link">
                <span class="material-symbols-outlined text-[24px]">arrow_back</span>
            </a>
            <div class="absolute inset-x-14 flex items-center justify-center pointer-events-none">
                <h1 class="font-title-md text-title-md text-on-surface text-center truncate">Jadwal &amp; Lokasi</h1>
            </div>
            <div class="flex items-center gap-space-sm">
                <a aria-label="Beranda"
                    class="w-8 h-8 rounded-full bg-primary-container hover:bg-primary flex items-center justify-center transition-colors"
                    href="{{ route('customer.beranda') }}">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-surface px-gutter-mobile">
        <div class="flex flex-col w-full max-w-md mx-auto pb-28 pt-2">
            <!-- Micro Trust Banner -->
            <div class="w-full bg-secondary-container/40 rounded-xl p-3 mb-3 flex items-center justify-between gap-2">
                <div class="flex items-center gap-space-sm min-w-0">
                    <span class="material-symbols-outlined text-secondary text-[18px] shrink-0"
                        style="font-variation-settings: 'FILL' 1;">eco</span>
                    <p class="font-body-sm text-body-sm text-on-secondary-container truncate font-medium">
                        100% Pembersih Organik &amp; Clean Hero Terverifikasi SKCK
                    </p>
                </div>
                <span
                    class="font-label-sm text-label-sm text-secondary bg-surface-container-lowest px-2 py-0.5 rounded-full shrink-0 font-medium">
                    Garansi Rapi
                </span>
            </div>

            <!-- 1. Compact Order Summary Strip -->
            <div
                class="w-full bg-surface-container-lowest rounded-xl p-3.5 mb-3 shadow-sm flex items-center justify-between gap-2">
                <div class="flex items-center gap-space-sm min-w-0">
                    <div
                        class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[20px]"
                            style="font-variation-settings: 'FILL' 1;">cleaning_services</span>
                    </div>
                    <div class="min-w-0 flex flex-col">
                        <div class="flex items-center gap-1.5">
                            <span class="font-title-md text-[13px] text-on-surface font-semibold tracking-tight"
                                id="summary-package-name">Paket Reguler</span>
                            <span
                                class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-surface-container text-on-surface-variant"
                                id="summary-package-badge">Reguler</span>
                        </div>
                        <p class="font-body-sm text-[12px] text-on-surface-variant truncate" id="summary-package-meta">
                            1 Kamar • 30 m²
                        </p>
                    </div>
                </div>
                <a class="font-label-md text-label-md text-primary-container font-semibold hover:underline shrink-0 px-2 py-1"
                    href="{{ route('customer.kalkulator') }}" id="change-package-link">
                    Ubah
                </a>
            </div>

            <!-- 1b. Preferred Mitra Banner (Reorder Mode) -->
            <div class="hidden w-full bg-[#F0F9FF] border border-[#0077CC]/20 rounded-xl p-3.5 mb-3 items-center justify-between gap-2"
                id="preferred-mitra-card">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div
                        class="w-9 h-9 rounded-full bg-[#FFFFFF] border border-[#0077CC]/20 flex items-center justify-center text-[#0077CC] shrink-0">
                        <span class="material-symbols-outlined text-[19px]"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                    </div>
                    <div class="min-w-0 flex flex-col">
                        <span class="text-[13px] font-semibold text-[#0B3154] truncate">
                            Preferensi Clean Hero: <span id="preferred-mitra-name">-</span>
                        </span>
                        <span class="text-[11px] text-[#64748B] truncate">
                            Pesanan ulang diprioritaskan ke Clean Hero favorit Anda
                        </span>
                    </div>
                </div>
                <button
                    class="px-3 py-1.5 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[12px] font-medium text-[#64748B] hover:text-[#0B3154] transition-colors shrink-0"
                    id="clear-preferred-mitra-btn" type="button">
                    Lepas Preferensi
                </button>
            </div>

            <!-- 2. Section Card: Tanggal & Waktu Kedatangan -->
            <section class="w-full bg-surface-container-lowest rounded-xl p-4 mb-3 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-3.5">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[17px]">calendar_month</span>
                        </div>
                        <h2 class="font-title-md text-[14px] text-on-surface font-bold tracking-tight">
                            Pilih Tanggal &amp; Waktu Kedatangan
                        </h2>
                    </div>
                    <span class="font-label-sm text-[10px] text-outline bg-surface-container-low px-2 py-0.5 rounded-full">
                        WIB
                    </span>
                </div>

                <!-- Date selector horizontal scroll row (Today + 7 days) -->
                <div aria-label="Pilihan Tanggal"
                    class="flex gap-2 overflow-x-auto pb-1 mb-3.5 snap-x" id="date-chips-container" role="radiogroup">
                    <!-- Rendered dynamically -->
                </div>

                <div class="flex items-center justify-between mt-1 mb-2">
                    <span
                        class="font-label-sm text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider">
                        Jam Mulai Layanan
                    </span>
                    <span class="font-label-sm text-[11px] text-secondary font-medium flex items-center gap-1"
                        id="available-slots-badge">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                        <span id="available-slots-count">5 Slot Tersedia</span>
                    </span>
                </div>

                <!-- Time slot grid (08:00, 10:00, 13:00, 15:00, 17:00) -->
                <div class="grid grid-cols-3 gap-2" id="time-slots-container" role="radiogroup">
                    <!-- Rendered dynamically -->
                </div>

                <!-- Schedule Inline Error -->
                <div class="hidden items-center gap-1.5 mt-2.5 px-1" id="schedule-error">
                    <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                    <span class="font-label-sm text-label-sm text-error font-normal" id="schedule-error-text"></span>
                </div>

                <!-- Helper Note -->
                <div class="flex items-start gap-1.5 mt-3 pt-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[15px] shrink-0 text-outline mt-0.5">info</span>
                    <p class="font-body-sm text-[11px] leading-relaxed">
                        Petugas Clean Hero tiba 10 menit sebelum waktu terpilih. Slot jam yang sudah lewat pada hari ini
                        otomatis dinonaktifkan.
                    </p>
                </div>
            </section>

            <!-- 3. Section Card: Titik Temu & Detail Alamat -->
            <section class="w-full bg-surface-container-lowest rounded-xl p-4 mb-3 shadow-sm flex flex-col">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[17px]">location_on</span>
                    </div>
                    <h2 class="font-title-md text-[14px] text-on-surface font-bold tracking-tight">
                        Titik Temu &amp; Detail Alamat
                    </h2>
                </div>

                <!-- Interactive Leaflet.js Map Box -->
                <div
                    class="w-full h-48 rounded-xl overflow-hidden relative bg-surface-container-low isolate z-0 border border-surface-container">
                    <div class="w-full h-full" id="booking-map"></div>

                    <!-- Accurate Pin Badge Top Left -->
                    <div
                        class="absolute top-2.5 left-2.5 z-[500] bg-surface-container-lowest/95 backdrop-blur px-2 py-1 rounded-md flex items-center gap-1 shadow-sm pointer-events-none">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                        <span class="font-label-sm text-[10px] font-semibold text-on-surface">
                            Geser pin / klik peta
                        </span>
                    </div>

                    <!-- Quick GPS floating trigger -->
                    <button
                        class="absolute bottom-2.5 right-2.5 z-[500] bg-surface-container-lowest text-on-surface px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 shadow-md hover:bg-surface-container transition-all active:scale-95"
                        id="btn-gps" type="button">
                        <span class="material-symbols-outlined text-[16px] text-primary-container"
                            id="gps-icon">my_location</span>
                        <span class="font-label-sm text-[11px] font-semibold" id="gps-label">
                            Gunakan Lokasi Saat Ini
                        </span>
                    </button>
                </div>

                <!-- Coordinate & Area Tag -->
                <div class="flex items-center justify-between gap-2 mt-2.5">
                    <span
                        class="font-label-sm text-[11px] font-mono text-outline bg-surface-container-low px-2 py-0.5 rounded truncate"
                        id="coords-display">
                        GPS: -6.2088000, 106.8456000
                    </span>
                    <span class="font-label-sm text-[11px] text-secondary font-medium flex items-center gap-0.5 shrink-0">
                        <span class="material-symbols-outlined text-[13px]">check_circle</span> Terjangkau Armada
                    </span>
                </div>

                <!-- GPS Fallback / Feedback Helper -->
                <div class="hidden items-center gap-1.5 mt-2 px-1" id="gps-status-msg">
                    <span class="material-symbols-outlined text-[15px] text-primary">info</span>
                    <span class="font-label-sm text-[11px] text-on-surface-variant font-normal"
                        id="gps-status-text"></span>
                </div>

                <!-- Form Inputs -->
                <div class="mt-3.5 flex flex-col gap-3">
                    <div>
                        <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1.5"
                            for="address-input">
                            Alamat Lengkap Penjemputan <span class="text-error">*</span>
                        </label>
                        <div class="relative rounded-xl bg-surface-container-low overflow-hidden focus-within:bg-surface-container-lowest focus-within:ring-1 focus-within:ring-primary-container/30 transition-colors"
                            id="address-wrapper">
                            <div class="absolute top-3 left-3 text-outline pointer-events-none">
                                <span class="material-symbols-outlined text-[18px]">home</span>
                            </div>
                            <textarea
                                class="w-full pl-9 pr-3 py-2.5 bg-transparent font-body-sm text-[13px] text-on-surface placeholder:text-outline/80 focus:outline-none resize-none leading-relaxed"
                                id="address-input" name="address"
                                placeholder="Contoh: Jl. Karet Pedurenan No. 12, Setiabudi, Jakarta Selatan"
                                required rows="2"></textarea>
                        </div>
                        <div class="hidden items-center gap-1.5 mt-1 px-1" id="address-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error font-normal"
                                id="address-error-text"></span>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block font-label-md text-label-md font-semibold text-on-surface"
                                for="note-input">
                                Catatan Patokan &amp; Kamar <span class="text-error">*</span>
                            </label>
                            <span class="font-label-sm text-[10px] text-on-surface-variant">
                                Detail mempermudah Clean Hero
                            </span>
                        </div>
                        <div class="relative rounded-xl bg-surface-container-low overflow-hidden focus-within:bg-surface-container-lowest focus-within:ring-1 focus-within:ring-primary-container/30 transition-colors"
                            id="note-wrapper">
                            <div class="absolute top-3 left-3 text-outline pointer-events-none">
                                <span class="material-symbols-outlined text-[18px]">edit_note</span>
                            </div>
                            <textarea
                                class="w-full pl-9 pr-3 py-2.5 bg-transparent font-body-sm text-[13px] text-on-surface placeholder:text-outline/80 focus:outline-none resize-none leading-relaxed"
                                id="note-input" name="address_notes"
                                placeholder="Contoh: Kos Putri Melati Kamar 2B, lantai 2 pagar hijau sebelah minimarket"
                                required rows="2"></textarea>
                        </div>
                        <div class="hidden items-center gap-1.5 mt-1 px-1" id="note-error">
                            <span class="material-symbols-outlined text-error text-[15px]">warning</span>
                            <span class="font-label-sm text-label-sm text-error font-normal"
                                id="note-error-text"></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3b. Section Card: Pilih & Filter Mitra Cleaner (Opsional) -->
            <section class="w-full bg-surface-container-lowest rounded-xl p-4 mb-3 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined text-[17px]">stars</span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-title-md text-[14px] text-on-surface font-bold tracking-tight truncate">
                                Pilih &amp; Filter Clean Hero (Opsional)
                            </h2>
                            <p class="text-[11px] text-on-surface-variant">Filter minimal rating bintang atau otomatis</p>
                        </div>
                    </div>
                    <button type="button" id="mobile-auto-mitra-btn"
                        class="px-2.5 py-1 rounded-full bg-surface-container-low text-[11px] font-semibold text-primary shrink-0">
                        Otomatis
                    </button>
                </div>

                <div class="relative">
                    <span class="material-symbols-outlined text-[17px] text-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
                    <input id="mobile-mitra-search" type="text" placeholder="Cari nama mitra..."
                        class="w-full h-10 pl-9 pr-3 rounded-xl bg-surface-container-low text-[13px] text-on-surface placeholder:text-outline/80 focus:bg-white focus:outline-none focus:ring-1 focus:ring-primary-container/30" />
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5" id="mobile-rating-pills">
                    <button type="button" data-rating="0" class="mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-primary-container text-white shrink-0">Semua Rating</button>
                    <button type="button" data-rating="4" class="mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">★ 4.0+</button>
                    <button type="button" data-rating="4.5" class="mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">★ 4.5+</button>
                    <button type="button" data-rating="5" class="mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">★ 5.0</button>
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5" id="mobile-distance-pills">
                    <span class="text-[11px] font-semibold text-on-surface-variant shrink-0">Radius:</span>
                    <button type="button" data-dist="0" class="mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#0B3154] text-white shrink-0">Semua</button>
                    <button type="button" data-dist="5" class="mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">&le; 5 km</button>
                    <button type="button" data-dist="10" class="mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">&le; 10 km</button>
                    <button type="button" data-dist="25" class="mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0">&le; 25 km</button>
                </div>

                <label class="inline-flex items-center gap-2 text-[11px] text-on-surface-variant cursor-pointer">
                    <input id="mobile-mitra-online-only" type="checkbox" class="rounded border-outline-variant text-primary-container" />
                    <span>Hanya tampilkan Clean Hero yang sedang Online</span>
                </label>

                <div id="mobile-picker-status" class="hidden rounded-xl border px-3 py-2 text-[11px] font-semibold flex items-center justify-between gap-2">
                    <span id="mobile-picker-status-text">-</span>
                    <button type="button" id="mobile-picker-reset-btn" class="hidden underline shrink-0">Reset</button>
                </div>

                <div id="mobile-mitra-picker-list" class="flex flex-col gap-2.5 max-h-64 overflow-y-auto">
                    <p class="text-[12px] text-outline text-center py-3">Memuat daftar Clean Hero terverifikasi...</p>
                </div>
            </section>

            <!-- General Form Error -->
            <div class="hidden bg-error-container text-on-error-container rounded-xl px-3.5 py-2.5 mb-3 items-center gap-2 text-xs font-medium"
                id="form-error">
                <span class="material-symbols-outlined text-[18px] text-error shrink-0">error</span>
                <span id="form-error-text"></span>
            </div>

            <!-- Eco Commitment Micro Box -->
            <div class="w-full bg-surface-container-low rounded-xl p-3.5 mb-2 flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]"
                        style="font-variation-settings: 'FILL' 1;">compost</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-title-md text-[12px] text-on-surface font-semibold">
                        Dampak Lingkungan Bersama Anda
                    </p>
                    <p class="font-body-sm text-[11px] text-on-surface-variant truncate">
                        Menghemat ~140g plastik sekali pakai &amp; limbah air kimia
                    </p>
                </div>
            </div>
        </div>

        <!-- 4. Fixed Bottom Checkout Bar -->
        <div
            class="fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md px-gutter-mobile py-3 pb-safe shadow-[0_-4px_16px_rgba(11,28,48,0.06)]">
            <div class="max-w-md mx-auto flex items-center justify-between gap-3">
                <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-[11px] text-on-surface-variant font-medium">
                        Total Pembayaran
                    </span>
                    <div class="flex items-baseline gap-1">
                        <span class="font-title-md text-[18px] font-bold text-on-surface tracking-tight"
                            id="checkout-total-price">Rp 120.000</span>
                    </div>
                    <div class="flex items-center gap-1 mt-0.5">
                        <span class="material-symbols-outlined text-secondary text-[12px]"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                        <span class="font-label-sm text-[10px] text-secondary font-semibold">
                            Bebas Biaya Admin
                        </span>
                    </div>
                </div>
                <button
                    class="flex-1 max-w-[220px] h-12 bg-primary-container hover:bg-primary text-on-primary rounded-xl font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5 transition-all active:scale-[0.98] disabled:opacity-60 disabled:cursor-not-allowed"
                    id="btn-next" type="button">
                    <span id="btn-next-label">Lanjut ke Pembayaran</span>
                    <span class="material-symbols-outlined text-[18px]" id="btn-next-icon">arrow_forward</span>
                </button>
            </div>
        </div>
    </main>

    <script crossorigin="" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const TIME_SLOTS = ['08:00', '10:00', '13:00', '15:00', '17:00'];
            const DAY_NAMES = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            let draft = {
                package_slug: 'reguler',
                package_name: 'Reguler',
                room_count: 1,
                area_sqm: 30,
                addon_ids: [],
                total_price: 120000,
                preferred_mitra_id: null,
                preferred_mitra_name: null,
            };

            let isReorderMode = false;
            let dateOptions = [];
            let selectedDate = null;
            let selectedTime = null;
            let currentLat = -6.2088000;
            let currentLng = 106.8456000;
            let map = null;
            let marker = null;

            const dateContainer = document.getElementById('date-chips-container');
            const timeContainer = document.getElementById('time-slots-container');
            const availableSlotsCountEl = document.getElementById('available-slots-count');
            const coordsDisplayEl = document.getElementById('coords-display');
            const gpsBtn = document.getElementById('btn-gps');
            const gpsIcon = document.getElementById('gps-icon');
            const gpsLabel = document.getElementById('gps-label');
            const gpsStatusMsg = document.getElementById('gps-status-msg');
            const gpsStatusText = document.getElementById('gps-status-text');
            const addressInput = document.getElementById('address-input');
            const noteInput = document.getElementById('note-input');
            const submitBtn = document.getElementById('btn-next');
            const submitLabel = document.getElementById('btn-next-label');
            const submitIcon = document.getElementById('btn-next-icon');

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function getJakartaNowParts() {
                const formatter = new Intl.DateTimeFormat('en-CA', {
                    timeZone: 'Asia/Jakarta',
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                });
                const parts = {};
                formatter.formatToParts(new Date()).forEach((p) => {
                    parts[p.type] = p.value;
                });
                return {
                    year: parseInt(parts.year, 10),
                    month: parseInt(parts.month, 10),
                    day: parseInt(parts.day, 10),
                    hour: parseInt(parts.hour, 10) % 24,
                    minute: parseInt(parts.minute, 10),
                    dateStr: `${parts.year}-${parts.month}-${parts.day}`,
                };
            }

            function buildDateOptions() {
                const nowJkt = getJakartaNowParts();
                const baseUtc = new Date(Date.UTC(nowJkt.year, nowJkt.month - 1, nowJkt.day));
                const list = [];

                for (let offset = 0; offset <= 7; offset++) {
                    const d = new Date(baseUtc.getTime() + offset * 86400000);
                    const y = d.getUTCFullYear();
                    const m = String(d.getUTCMonth() + 1).padStart(2, '0');
                    const day = String(d.getUTCDate()).padStart(2, '0');
                    const dateStr = `${y}-${m}-${day}`;
                    const dayLabel = offset === 0 ? 'Hari Ini' : DAY_NAMES[d.getUTCDay()];
                    const shortDate = `${d.getUTCDate()} ${MONTH_SHORT[d.getUTCMonth()]}`;
                    list.push({ dateStr, dayLabel, shortDate, isToday: offset === 0 });
                }
                return list;
            }

            function isSlotPastForDate(dateStr, slotTime) {
                if (!dateStr) return false;
                const nowJkt = getJakartaNowParts();
                if (dateStr > nowJkt.dateStr) return false;
                if (dateStr < nowJkt.dateStr) return true;

                const [slotH, slotM] = slotTime.split(':').map(Number);
                return slotH < nowJkt.hour || (slotH === nowJkt.hour && slotM <= nowJkt.minute);
            }

            function renderDateChips() {
                dateContainer.innerHTML = '';
                dateOptions.forEach((opt) => {
                    const isActive = selectedDate === opt.dateStr;
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('role', 'radio');
                    btn.setAttribute('aria-checked', isActive ? 'true' : 'false');
                    btn.className = isActive
                        ? 'date-chip shrink-0 min-w-[78px] snap-start flex flex-col items-center justify-center py-2 px-2 rounded-xl bg-primary-container text-on-primary font-semibold transition-all'
                        : 'date-chip shrink-0 min-w-[78px] snap-start flex flex-col items-center justify-center py-2 px-2 rounded-xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all';

                    const daySpan = document.createElement('span');
                    daySpan.className = isActive
                        ? 'font-label-sm text-[10px] text-on-primary/85 uppercase'
                        : 'font-label-sm text-[10px] text-on-surface-variant uppercase';
                    daySpan.textContent = opt.dayLabel;

                    const dateSpan = document.createElement('span');
                    dateSpan.className = isActive
                        ? 'font-title-md text-[13px] font-bold text-on-primary'
                        : 'font-title-md text-[13px] font-medium text-on-surface';
                    dateSpan.textContent = opt.shortDate;

                    btn.append(daySpan, dateSpan);
                    btn.addEventListener('click', () => {
                        clearInlineError('schedule');
                        selectedDate = opt.dateStr;
                        renderDateChips();
                        renderTimeSlots(!isReorderMode);
                    });
                    dateContainer.appendChild(btn);
                });
            }

            function renderTimeSlots(autoPickFirstAvailable) {
                timeContainer.innerHTML = '';
                if (!selectedDate) {
                    availableSlotsCountEl.textContent = 'Pilih Tanggal Dulu';
                    TIME_SLOTS.forEach((slot) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'time-slot flex flex-col items-center justify-center py-2.5 rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all';
                        btn.innerHTML = `<span class="font-label-md text-label-md font-medium">${slot} WIB</span><span class="font-label-sm text-[9px] text-outline font-medium">Pilih Tanggal</span>`;
                        btn.addEventListener('click', () => {
                            setInlineError('schedule', 'Pilih tanggal kedatangan baru terlebih dahulu.');
                        });
                        timeContainer.appendChild(btn);
                    });
                    return;
                }

                let availableCount = 0;
                const availableList = [];

                TIME_SLOTS.forEach((slot) => {
                    if (!isSlotPastForDate(selectedDate, slot)) {
                        availableCount++;
                        availableList.push(slot);
                    }
                });

                if (autoPickFirstAvailable && (!selectedTime || isSlotPastForDate(selectedDate, selectedTime))) {
                    selectedTime = availableList.length > 0 ? availableList[0] : null;
                }

                availableSlotsCountEl.textContent = availableCount > 0
                    ? `${availableCount} Slot Tersedia`
                    : 'Semua Slot Terlewat';

                TIME_SLOTS.forEach((slot) => {
                    const past = isSlotPastForDate(selectedDate, slot);
                    const isActive = !past && selectedTime === slot;

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('role', 'radio');

                    if (past) {
                        btn.disabled = true;
                        btn.className = 'flex flex-col items-center justify-center py-2.5 rounded-xl bg-surface-container-low text-outline cursor-not-allowed opacity-60';
                        btn.innerHTML = `<span class="font-label-md text-label-md line-through">${slot} WIB</span><span class="font-label-sm text-[9px] uppercase tracking-tight">Terlewat</span>`;
                    } else if (isActive) {
                        btn.setAttribute('aria-checked', 'true');
                        btn.className = 'time-slot flex flex-col items-center justify-center py-2.5 rounded-xl bg-primary-container text-on-primary transition-all';
                        btn.innerHTML = `<span class="font-label-md text-label-md font-bold">${slot} WIB</span><span class="font-label-sm text-[9px] text-on-primary/90 font-medium">Terpilih</span>`;
                    } else {
                        btn.setAttribute('aria-checked', 'false');
                        btn.className = 'time-slot flex flex-col items-center justify-center py-2.5 rounded-xl bg-surface-container text-on-surface hover:bg-surface-container-high transition-all';
                        btn.innerHTML = `<span class="font-label-md text-label-md font-semibold">${slot} WIB</span><span class="font-label-sm text-[9px] text-secondary font-medium">Tersedia</span>`;
                    }

                    if (!past) {
                        btn.addEventListener('click', () => {
                            clearInlineError('schedule');
                            selectedTime = slot;
                            renderTimeSlots(false);
                        });
                    }

                    timeContainer.appendChild(btn);
                });
            }

            function updateCoordinateDisplay(lat, lng) {
                currentLat = Number(lat);
                currentLng = Number(lng);
                coordsDisplayEl.textContent = `GPS: ${currentLat.toFixed(7)}, ${currentLng.toFixed(7)}`;
                if (typeof loadMobileMitraPicker === 'function') loadMobileMitraPicker();
            }

            function showGpsMessage(msg) {
                gpsStatusText.textContent = msg;
                gpsStatusMsg.classList.remove('hidden');
                gpsStatusMsg.classList.add('flex');
            }

            function initMap() {
                if (typeof L === 'undefined') {
                    showGpsMessage('Peta offline sementara. Koordinat default Jakarta digunakan.');
                    return;
                }

                map = L.map('booking-map', {
                    zoomControl: true,
                    attributionControl: false,
                }).setView([currentLat, currentLng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                }).addTo(map);

                marker = L.marker([currentLat, currentLng], { draggable: true }).addTo(map);

                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    updateCoordinateDisplay(pos.lat, pos.lng);
                });

                map.on('click', (e) => {
                    marker.setLatLng(e.latlng);
                    updateCoordinateDisplay(e.latlng.lat, e.latlng.lng);
                });

                updateCoordinateDisplay(currentLat, currentLng);
            }

            gpsBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    showGpsMessage('Browser tidak mendukung Geolocation. Silakan geser pin pada peta.');
                    return;
                }

                gpsIcon.textContent = 'autorenew';
                gpsIcon.classList.add('animate-spin');
                gpsLabel.textContent = 'Mendeteksi...';
                gpsBtn.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        updateCoordinateDisplay(lat, lng);
                        if (map && marker) {
                            marker.setLatLng([lat, lng]);
                            map.setView([lat, lng], 16);
                        }
                        gpsIcon.classList.remove('animate-spin');
                        gpsIcon.textContent = 'check';
                        gpsIcon.classList.remove('text-primary-container');
                        gpsIcon.classList.add('text-secondary');
                        gpsLabel.textContent = 'Lokasi Terdeteksi';
                        showGpsMessage('Lokasi Anda berhasil terdeteksi. Anda masih dapat menggeser pin bila perlu.');

                        setTimeout(() => {
                            gpsIcon.textContent = 'my_location';
                            gpsIcon.classList.remove('text-secondary');
                            gpsIcon.classList.add('text-primary-container');
                            gpsLabel.textContent = 'Gunakan Lokasi Saat Ini';
                            gpsBtn.disabled = false;
                        }, 1800);
                    },
                    () => {
                        gpsIcon.classList.remove('animate-spin');
                        gpsIcon.textContent = 'my_location';
                        gpsLabel.textContent = 'Gunakan Lokasi Saat Ini';
                        gpsBtn.disabled = false;
                        showGpsMessage('Izin lokasi ditolak atau tidak tersedia. Silakan geser pin atau klik peta.');
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            });

            function setInlineError(field, message) {
                if (field === 'form') {
                    document.getElementById('form-error-text').textContent = message;
                    const box = document.getElementById('form-error');
                    box.classList.remove('hidden');
                    box.classList.add('flex');
                    return;
                }
                const box = document.getElementById(`${field}-error`);
                const text = document.getElementById(`${field}-error-text`);
                if (box && text) {
                    text.textContent = message;
                    box.classList.remove('hidden');
                    box.classList.add('flex');
                }
                const wrapper = document.getElementById(`${field}-wrapper`);
                if (wrapper) {
                    wrapper.classList.remove('bg-surface-container-low');
                    wrapper.classList.add('bg-error-container');
                }
            }

            function clearInlineError(field) {
                if (field === 'form') {
                    const box = document.getElementById('form-error');
                    box.classList.add('hidden');
                    box.classList.remove('flex');
                    return;
                }
                const box = document.getElementById(`${field}-error`);
                if (box) {
                    box.classList.add('hidden');
                    box.classList.remove('flex');
                }
                const wrapper = document.getElementById(`${field}-wrapper`);
                if (wrapper) {
                    wrapper.classList.remove('bg-error-container');
                    wrapper.classList.add('bg-surface-container-low');
                }
            }

            addressInput.addEventListener('input', () => {
                clearInlineError('address');
                clearInlineError('form');
            });
            noteInput.addEventListener('input', () => {
                clearInlineError('note');
                clearInlineError('form');
            });

            function renderSummaryUI() {
                document.getElementById('summary-package-name').textContent = `Paket ${draft.package_name || 'Reguler'}`;
                document.getElementById('summary-package-badge').textContent = draft.package_name || 'Reguler';

                const addonCount = Array.isArray(draft.addon_ids) ? draft.addon_ids.length : 0;
                const metaEl = document.getElementById('summary-package-meta');
                metaEl.textContent = '';
                const baseText = document.createTextNode(`${draft.room_count} Kamar • ${draft.area_sqm} m²`);
                metaEl.appendChild(baseText);
                if (addonCount > 0) {
                    const addonSpan = document.createElement('span');
                    addonSpan.className = 'text-secondary font-medium';
                    addonSpan.textContent = ` (+${addonCount} Add-on)`;
                    metaEl.appendChild(addonSpan);
                }

                document.getElementById('checkout-total-price').textContent = formatRupiah(draft.total_price);

                const calcUrl = `/customer/kalkulator?paket=${encodeURIComponent(draft.package_slug || 'reguler')}`;
                document.getElementById('change-package-link').href = calcUrl;
                document.getElementById('back-to-calc-link').href = calcUrl;

                const mitraCard = document.getElementById('preferred-mitra-card');
                const mitraNameEl = document.getElementById('preferred-mitra-name');
                if (mitraCard && mitraNameEl) {
                    if (draft.preferred_mitra_id) {
                        mitraNameEl.textContent = draft.preferred_mitra_name || `Clean Hero #${draft.preferred_mitra_id}`;
                        mitraCard.classList.remove('hidden');
                        mitraCard.classList.add('flex');
                    } else {
                        mitraCard.classList.add('hidden');
                        mitraCard.classList.remove('flex');
                    }
                }
            }

            const clearPreferredMitraBtn = document.getElementById('clear-preferred-mitra-btn');
            if (clearPreferredMitraBtn) {
                clearPreferredMitraBtn.addEventListener('click', () => {
                    draft.preferred_mitra_id = null;
                    draft.preferred_mitra_name = null;
                    try {
                        const rawReorder = localStorage.getItem('rapiin_reorder_draft');
                        if (rawReorder) {
                            const parsed = JSON.parse(rawReorder);
                            parsed.preferred_mitra_id = null;
                            parsed.preferred_mitra_name = null;
                            localStorage.setItem('rapiin_reorder_draft', JSON.stringify(parsed));
                        }
                    } catch (e) {
                        // ignore
                    }
                    renderSummaryUI();
                });
            }

            async function loadOrderDraft() {
                try {
                    const rawReorder = localStorage.getItem('rapiin_reorder_draft');
                    if (rawReorder) {
                        const parsed = JSON.parse(rawReorder);
                        if (parsed && parsed.package_slug) {
                            isReorderMode = true;
                            draft = {
                                package_slug: parsed.package_slug,
                                package_name: parsed.package_name || parsed.package_slug,
                                room_count: Math.max(1, parseInt(parsed.room_count, 10) || 1),
                                area_sqm: Math.max(10, parseInt(parsed.area_sqm, 10) || 30),
                                addon_ids: Array.isArray(parsed.addon_ids) ? parsed.addon_ids : [],
                                total_price: parseInt(parsed.total_price, 10) || 120000,
                                preferred_mitra_id: parsed.preferred_mitra_id ? parseInt(parsed.preferred_mitra_id, 10) : null,
                                preferred_mitra_name: parsed.preferred_mitra_name || null,
                            };

                            if (parsed.address) {
                                addressInput.value = parsed.address;
                            }
                            if (parsed.address_notes) {
                                noteInput.value = parsed.address_notes;
                            }
                            if (parsed.latitude !== null && parsed.latitude !== undefined && parsed.longitude !== null && parsed.longitude !== undefined) {
                                updateCoordinateDisplay(Number(parsed.latitude), Number(parsed.longitude));
                                if (map && marker) {
                                    marker.setLatLng([currentLat, currentLng]);
                                    map.setView([currentLat, currentLng], 15);
                                }
                            }
                        }
                    } else {
                        const raw = localStorage.getItem('rapiin_booking_draft');
                        if (raw) {
                            const parsed = JSON.parse(raw);
                            if (parsed && parsed.package_slug) {
                                draft = {
                                    package_slug: parsed.package_slug,
                                    package_name: parsed.package_name || parsed.package_slug,
                                    room_count: Math.max(1, parseInt(parsed.room_count, 10) || 1),
                                    area_sqm: Math.max(10, parseInt(parsed.area_sqm, 10) || 30),
                                    addon_ids: Array.isArray(parsed.addon_ids) ? parsed.addon_ids : [],
                                    total_price: parseInt(parsed.total_price, 10) || 120000,
                                    preferred_mitra_id: null,
                                    preferred_mitra_name: null,
                                };
                            }
                        }
                    }
                } catch (e) {
                    // Use Reguler fallback
                }

                const urlParams = new URLSearchParams(window.location.search);
                const queryMitraId = parseInt(urlParams.get('preferred_mitra_id') || '0', 10);
                if (queryMitraId > 0) {
                    draft.preferred_mitra_id = queryMitraId;
                    draft.preferred_mitra_name = urlParams.get('mitra_name') || draft.preferred_mitra_name;
                    if (!draft.preferred_mitra_name) {
                        try {
                            const tok = window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token');
                            const mRes = await fetch(`/api/mitras/${queryMitraId}/public-profile`, {
                                headers: {
                                    'Accept': 'application/json',
                                    ...(tok ? { 'Authorization': `Bearer ${tok}` } : {}),
                                },
                            });
                            if (mRes.ok) {
                                const mJson = await mRes.json();
                                const mName = mJson.mitra?.name;
                                const mRating = mJson.reputation?.avg_rating;
                                draft.preferred_mitra_name = mName
                                    ? (mRating ? `${mName} (${Number(mRating).toFixed(1)}★)` : mName)
                                    : `Clean Hero #${queryMitraId}`;
                            }
                        } catch (e) {
                            // keep default
                        }
                    }
                }

                renderSummaryUI();

                // Verify latest server price for the loaded draft
                try {
                    const res = await fetch('/api/services/calculate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            package_slug: draft.package_slug,
                            room_count: draft.room_count,
                            area_sqm: draft.area_sqm,
                            addon_ids: draft.addon_ids,
                        }),
                    });

                    if (res.ok) {
                        const data = await res.json();
                        draft.package_name = data.package?.name || draft.package_name;
                        draft.total_price = data.total_price;
                        renderSummaryUI();
                    }
                } catch (e) {
                    // keep local draft price
                }
            }

            submitBtn.addEventListener('click', async () => {
                clearInlineError('schedule');
                clearInlineError('address');
                clearInlineError('note');
                clearInlineError('form');

                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const addressVal = addressInput.value.trim();
                const noteVal = noteInput.value.trim();

                let hasError = false;
                if (!selectedDate || !selectedTime) {
                    setInlineError('schedule', 'Pilih tanggal dan jam kedatangan yang masih tersedia.');
                    hasError = true;
                }
                if (addressVal.length < 5) {
                    setInlineError('address', 'Alamat lengkap minimal 5 karakter.');
                    hasError = true;
                }
                if (noteVal.length < 3) {
                    setInlineError('note', 'Catatan patokan & kamar minimal 3 karakter.');
                    hasError = true;
                }
                if (hasError) return;

                submitBtn.disabled = true;
                submitLabel.textContent = 'Memproses...';
                submitIcon.textContent = 'sync';
                submitIcon.classList.add('animate-spin');

                try {
                    const response = await fetch('/api/bookings', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                        body: JSON.stringify({
                            package_slug: draft.package_slug,
                            room_count: draft.room_count,
                            area_sqm: draft.area_sqm,
                            addon_ids: draft.addon_ids,
                            scheduled_date: selectedDate,
                            scheduled_time: selectedTime,
                            latitude: Number(currentLat.toFixed(7)),
                            longitude: Number(currentLng.toFixed(7)),
                            address: addressVal,
                            address_notes: noteVal,
                            preferred_mitra_id: draft.preferred_mitra_id || null,
                            min_mitra_rating: !draft.preferred_mitra_id && mobileMinRating > 0 ? mobileMinRating : null,
                            max_mitra_distance_km: !draft.preferred_mitra_id && mobileMaxDist > 0 ? mobileMaxDist : null,
                        }),
                    });

                    const data = await response.json();

                    if (response.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.href = '{{ route('login') }}';
                        return;
                    }

                    if (!response.ok) {
                        if (data.errors) {
                            if (data.errors.scheduled_date || data.errors.scheduled_time) {
                                setInlineError('schedule', (data.errors.scheduled_time || data.errors.scheduled_date)[0]);
                            }
                            if (data.errors.address) {
                                setInlineError('address', data.errors.address[0]);
                            }
                            if (data.errors.address_notes) {
                                setInlineError('note', data.errors.address_notes[0]);
                            }
                            if (data.errors.latitude || data.errors.longitude) {
                                setInlineError('form', (data.errors.latitude || data.errors.longitude)[0]);
                            }
                            if (data.errors.preferred_mitra_id) {
                                setInlineError('form', data.errors.preferred_mitra_id[0]);
                            }
                            if (data.errors.mitra_filter) {
                                setInlineError('form', data.errors.mitra_filter[0]);
                            }
                        } else {
                            setInlineError('form', data.message || 'Gagal membuat pesanan. Silakan periksa kembali data Anda.');
                        }
                        submitBtn.disabled = false;
                        submitLabel.textContent = 'Lanjut ke Pembayaran';
                        submitIcon.classList.remove('animate-spin');
                        submitIcon.textContent = 'arrow_forward';
                        return;
                    }

                    localStorage.removeItem('rapiin_reorder_draft');
                    localStorage.setItem('rapiin_last_booking', JSON.stringify({
                        id: data.booking.id,
                        booking_code: data.booking.booking_code,
                        total_price: data.booking.total_price,
                        status: data.booking.status,
                    }));

                    window.location.href = data.redirect_to || `/customer/pembayaran/${data.booking.id}`;
                } catch (error) {
                    setInlineError('form', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
                    submitBtn.disabled = false;
                    submitLabel.textContent = 'Lanjut ke Pembayaran';
                    submitIcon.classList.remove('animate-spin');
                    submitIcon.textContent = 'arrow_forward';
                }
            });

            // Mobile Integrated Mitra Picker with Rating & Distance Filter
            let mobileMinRating = 0;
            let mobileMaxDist = 0;
            let mobileMitras = [];
            let mobileMitraTimer = null;

            function renderMobileMitraPicker() {
                const listEl = document.getElementById('mobile-mitra-picker-list');
                const statusEl = document.getElementById('mobile-picker-status');
                const statusTxt = document.getElementById('mobile-picker-status-text');
                const resetBtn = document.getElementById('mobile-picker-reset-btn');
                if (!listEl) return;
                const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                const hasCriteria = mobileMinRating > 0 || mobileMaxDist > 0;
                if (!mobileMitras.length) {
                    if (statusEl) {
                        statusEl.className = 'rounded-xl border border-[#FECACA] bg-[#FEF2F2] text-[#991B1B] px-3 py-2 text-[11px] font-semibold flex items-center justify-between gap-2';
                        statusTxt.textContent = 'Tidak ada Clean Hero yang sesuai di dekat lokasi Anda.';
                        resetBtn?.classList.remove('hidden');
                    }
                    listEl.innerHTML = '<p class="text-[12px] text-[#991B1B] text-center py-3 px-3 bg-[#FEF2F2] border border-[#FECACA] rounded-xl font-medium">Tidak ada Clean Hero yang sesuai kriteria di dekat lokasi Anda. Turunkan minimal rating atau perbesar radius jarak.</p>';
                    return;
                }
                if (statusEl) {
                    if (hasCriteria) {
                        statusEl.className = 'rounded-xl border border-[#BBF7D0] bg-[#ECFDF3] text-[#166534] px-3 py-2 text-[11px] font-medium flex items-center justify-between gap-2';
                        statusTxt.textContent = `${mobileMitras.length} Clean Hero cocok. Notifikasi hanya dikirim ke Clean Hero yang sesuai kriteria ini.`;
                        resetBtn?.classList.add('hidden');
                    } else {
                        statusEl.classList.add('hidden');
                    }
                }
                listEl.innerHTML = mobileMitras.map((m) => {
                    const isSelected = Number(draft.preferred_mitra_id) === Number(m.id);
                    const ratingTxt = m.avg_rating !== null && m.avg_rating !== undefined ? `★ ${Number(m.avg_rating).toFixed(1)}` : 'Baru';
                    const distTxt = m.distance_km !== null && m.distance_km !== undefined ? ` · ${Number(m.distance_km).toFixed(1)} km` : '';
                    const label = m.avg_rating !== null && m.avg_rating !== undefined ? `${m.name} (${Number(m.avg_rating).toFixed(1)}★)` : m.name;
                    const initials = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
                    return `
                        <div class="rounded-xl border p-3 flex flex-col gap-2.5 ${isSelected ? 'border-[#0077CC] bg-[#F0F9FF]' : 'border-[#E2E8F0] bg-[#F8FAFC]'}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    ${(window.RapiinAuth && window.RapiinAuth.safeMediaUrl(m.avatar_url || m.avatar))
                                        ? `<img src="${esc(window.RapiinAuth.safeMediaUrl(m.avatar_url || m.avatar))}" alt="${esc(m.name)}" class="w-9 h-9 rounded-full object-cover border border-[#BAE6FD] shrink-0"/>`
                                        : `<div class="w-9 h-9 rounded-full bg-white border border-[#BAE6FD] text-[#0077CC] font-bold text-xs flex items-center justify-center shrink-0">${esc(initials)}</div>`}
                                    <div class="min-w-0">
                                        <p class="text-[13px] font-semibold text-[#0B3154] truncate">${esc(m.name)}</p>
                                        <p class="text-[11px] text-[#64748B]">${Number(m.completed_orders_count)} selesai · ${Number(m.reviews_count)} ulasan${esc(distTxt)}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-bold">${esc(ratingTxt)}</span>
                                    <p class="text-[10px] font-semibold mt-0.5 ${m.is_online ? 'text-[#2E9E5B]' : 'text-[#94A3B8]'}">${m.is_online ? '● Online' : '○ Offline'}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <a href="/customer/mitra/${Number(m.id)}"
                                   class="h-8 rounded-full border border-[#E2E8F0] bg-white text-[#0B3154] text-[11px] font-semibold flex items-center justify-center">
                                    Profil &amp; Foto
                                </a>
                                <button type="button" data-mid="${Number(m.id)}" data-mlabel="${esc(label)}"
                                   class="js-mobile-pick-mitra h-8 rounded-full text-[11px] font-semibold flex items-center justify-center ${isSelected ? 'bg-[#2E9E5B] text-white' : 'bg-[#0077CC] text-white'}">
                                    ${isSelected ? 'Terpilih ✓' : 'Pilih Clean Hero'}
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');

                listEl.querySelectorAll('.js-mobile-pick-mitra').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const mid = Number(btn.getAttribute('data-mid'));
                        const mlabel = btn.getAttribute('data-mlabel');
                        if (Number(draft.preferred_mitra_id) === mid) {
                            draft.preferred_mitra_id = null;
                            draft.preferred_mitra_name = null;
                        } else {
                            draft.preferred_mitra_id = mid;
                            draft.preferred_mitra_name = mlabel;
                        }
                        renderSummaryUI();
                        renderMobileMitraPicker();
                    });
                });
            }

            async function loadMobileMitraPicker() {
                const tok = window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token');
                if (!tok) return;
                const q = new URLSearchParams();
                if (mobileMinRating > 0) q.set('min_rating', String(mobileMinRating));
                if (mobileMaxDist > 0) q.set('max_distance_km', String(mobileMaxDist));
                q.set('lat', String(currentLat.toFixed(6)));
                q.set('lng', String(currentLng.toFixed(6)));
                const term = document.getElementById('mobile-mitra-search')?.value.trim();
                if (term) q.set('search', term);
                if (document.getElementById('mobile-mitra-online-only')?.checked) q.set('online_only', '1');
                try {
                    const r = await fetch(`/api/mitras?${q.toString()}`, {
                        headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${tok}` },
                    });
                    if (!r.ok) return;
                    const d = await r.json();
                    mobileMitras = d.mitras || [];
                    renderMobileMitraPicker();
                } catch {}
            }

            document.querySelectorAll('#mobile-distance-pills .mp-df').forEach((btn) => {
                btn.addEventListener('click', () => {
                    mobileMaxDist = Number(btn.dataset.dist || 0);
                    document.querySelectorAll('#mobile-distance-pills .mp-df').forEach((b) => {
                        const act = Number(b.dataset.dist || 0) === mobileMaxDist;
                        b.className = act
                            ? 'mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#0B3154] text-white shrink-0'
                            : 'mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0';
                    });
                    loadMobileMitraPicker();
                });
            });

            document.getElementById('mobile-picker-reset-btn')?.addEventListener('click', () => {
                mobileMinRating = 0;
                mobileMaxDist = 0;
                const s = document.getElementById('mobile-mitra-search');
                if (s) s.value = '';
                const o = document.getElementById('mobile-mitra-online-only');
                if (o) o.checked = false;
                document.querySelectorAll('#mobile-rating-pills .mp-rf').forEach((b) => {
                    b.className = Number(b.dataset.rating || 0) === 0
                        ? 'mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-primary-container text-white shrink-0'
                        : 'mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0';
                });
                document.querySelectorAll('#mobile-distance-pills .mp-df').forEach((b) => {
                    b.className = Number(b.dataset.dist || 0) === 0
                        ? 'mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#0B3154] text-white shrink-0'
                        : 'mp-df px-2.5 py-1 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0';
                });
                loadMobileMitraPicker();
            });

            document.querySelectorAll('#mobile-rating-pills .mp-rf').forEach((btn) => {
                btn.addEventListener('click', () => {
                    mobileMinRating = Number(btn.dataset.rating || 0);
                    document.querySelectorAll('#mobile-rating-pills .mp-rf').forEach((b) => {
                        const act = Number(b.dataset.rating || 0) === mobileMinRating;
                        b.className = act
                            ? 'mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-primary-container text-white shrink-0'
                            : 'mp-rf px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface-container-low text-on-surface shrink-0';
                    });
                    loadMobileMitraPicker();
                });
            });
            document.getElementById('mobile-mitra-search')?.addEventListener('input', () => {
                clearTimeout(mobileMitraTimer);
                mobileMitraTimer = setTimeout(loadMobileMitraPicker, 300);
            });
            document.getElementById('mobile-mitra-online-only')?.addEventListener('change', loadMobileMitraPicker);
            document.getElementById('mobile-auto-mitra-btn')?.addEventListener('click', () => {
                draft.preferred_mitra_id = null;
                draft.preferred_mitra_name = null;
                renderSummaryUI();
                renderMobileMitraPicker();
            });

            // Initialize Schedule and Draft
            dateOptions = buildDateOptions();
            loadOrderDraft().then(() => loadMobileMitraPicker());
            if (!isReorderMode) {
                const todayOption = dateOptions[0];
                const todayHasSlots = TIME_SLOTS.some((slot) => !isSlotPastForDate(todayOption.dateStr, slot));
                selectedDate = todayHasSlots ? todayOption.dateStr : dateOptions[1].dateStr;
            } else {
                selectedDate = null;
                selectedTime = null;
            }
            renderDateChips();
            renderTimeSlots(!isReorderMode);
            initMap();
        })();
    </script>
</body>

</html>
