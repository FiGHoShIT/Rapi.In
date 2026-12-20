<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Pembayaran - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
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

        body,
        h1,
        h2,
        h3,
        h4,
        p,
        span:not(.material-symbols-outlined):not(.material-icons),
        a,
        label,
        input,
        textarea,
        button {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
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
                        "surface-bright": "#f8f9ff",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#404752",
                        "surface-container-highest": "#d3e4fe",
                        "tertiary-fixed-dim": "#a9c9f4",
                        "background": "#f8f9ff",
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
                        "surface-container-lowest": "#ffffff",
                        "outline": "#717783",
                        "surface": "#f8f9ff",
                        "tertiary-container": "#57769d",
                        "on-secondary-fixed-variant": "#005229",
                        "tertiary-fixed": "#d2e4ff",
                        "secondary": "#006d38",
                        "surface-container-high": "#dce9ff",
                        "on-background": "#0b1c30",
                        "on-primary-fixed": "#001c37",
                        "on-error": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-tint": "#0061a7",
                        "primary-fixed-dim": "#a1c9ff",
                        "primary-container": "#0077cc",
                        "on-primary-container": "#fdfcff",
                        "secondary-fixed-dim": "#71dc92",
                        "on-surface": "#0b1c30"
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
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-lg": ["Inter"],
                        "display": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "title-md": ["Inter"],
                        "label-md": ["Inter"],
                        "display-mobile": ["Inter"],
                        "headline-sm": ["Inter"]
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
    <script src="/js/rapiin-auth.js"></script>
    @if (!empty($midtransEnabled))
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endif
</head>

<body class="bg-surface text-on-surface antialiased flex flex-col min-h-screen">
    <header
        class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="w-full max-w-md mx-auto h-16 px-gutter-mobile flex items-center justify-between relative">
            <button aria-label="Kembali"
                class="w-11 h-11 -ml-2 rounded-full flex items-center justify-center text-on-surface hover:text-primary transition-colors focus:outline-none"
                onclick="history.back()" type="button">
                <span class="material-symbols-outlined text-[24px]">arrow_back</span>
            </button>
            <div class="absolute inset-x-14 flex items-center justify-center pointer-events-none">
                <h1 class="font-title-md text-title-md text-on-surface text-center truncate">Pembayaran</h1>
            </div>
            <div class="flex items-center gap-space-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Langkah 3/3</span>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-surface px-gutter-mobile">
        <div class="w-full max-w-md mx-auto flex flex-col gap-space-md pb-28 pt-2">
            <!-- Inline Alert Banner -->
            <div class="hidden w-full rounded-xl bg-error-container px-space-md py-space-sm items-center gap-space-sm text-on-error-container"
                id="payment-error-banner" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span class="font-body-sm text-body-sm" id="payment-error-text">Terjadi kesalahan.</span>
            </div>

            <!-- Countdown Timer Banner -->
            <div class="w-full rounded-xl bg-error-container/60 px-space-md py-space-sm flex items-center justify-between gap-space-sm"
                id="timer-banner">
                <div class="flex items-center gap-space-sm min-w-0">
                    <span class="material-symbols-outlined text-[18px] text-on-error-container shrink-0"
                        style="font-variation-settings: 'FILL' 1;">schedule</span>
                    <span class="font-label-md text-label-md text-on-error-container truncate" id="timer-label">
                        Selesaikan pembayaran dalam
                    </span>
                </div>
                <span class="font-title-md text-title-md text-on-error-container tabular-nums shrink-0"
                    id="countdown-display">15:00</span>
            </div>

            <!-- Compact Order Summary Card -->
            <section
                class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-space-sm">
                    <span class="font-label-md text-label-md text-on-surface-variant truncate"
                        id="summary-booking-code">{{ $booking?->booking_code ?? 'Memuat pesanan...' }}</span>
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-surface-container px-2.5 py-1 font-label-sm text-label-sm text-on-surface-variant shrink-0"
                        id="order-status-badge">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                        Menunggu Pembayaran
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-space-sm pt-space-xs">
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate" id="summary-service-meta">
                        @if ($booking)
                            {{ $booking->servicePackage?->name ?? 'Paket Reguler' }} • {{ $booking->room_count }} Kamar • {{ $booking->area_sqm }} m²
                        @else
                            Paket Reguler • - Kamar • - m²
                        @endif
                    </p>
                    <p class="font-headline-sm text-headline-sm text-on-surface shrink-0 tabular-nums"
                        id="summary-total-price">
                        @if ($booking)
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </p>
                </div>
            </section>

            @if (!empty($midtransEnabled))
            <!-- Midtrans Snap Official Payment Gateway Card (Mobile & APK) -->
            <section
                class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-md"
                id="midtrans-snap-section">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-title-md text-title-md text-on-surface">Midtrans Payment Gateway</h2>
                    <span class="font-label-sm text-label-sm text-on-surface-variant" id="payment-code-label"></span>
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Pilih metode pembayaran resmi langsung melalui jendela Midtrans: <strong>QRIS, GoPay, ShopeePay, Virtual Account (BCA, BNI, BRI, Mandiri), atau Kartu</strong>.
                </p>

                <div class="grid grid-cols-2 gap-space-sm">
                    <div class="rounded-xl bg-surface-container-low p-3 flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-primary">qr_code_2</span>
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface leading-tight">QRIS &amp; E-Wallet</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">GoPay, OVO, DANA, Shopee</p>
                        </div>
                    </div>
                    <div class="rounded-xl bg-surface-container-low p-3 flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-primary">account_balance</span>
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface leading-tight">Virtual Account</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">BCA, BNI, BRI, Mandiri</p>
                        </div>
                    </div>
                </div>

                <button
                    class="w-full h-12 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-sm active:scale-[0.99] transition-transform disabled:opacity-60"
                    id="open-snap-btn" onclick="launchMidtransSnap()" type="button">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                    <span>Bayar Sekarang via Midtrans</span>
                </button>

                <a class="hidden w-full h-11 rounded-full bg-surface-container-low text-primary font-label-md text-label-md items-center justify-center gap-1.5"
                    href="#" id="mobile-snap-redirect-link" rel="noopener noreferrer" target="_blank">
                    <span>Buka Halaman Midtrans Penuh</span>
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                </a>

                <button
                    class="hidden w-full h-11 rounded-full bg-primary-fixed/50 text-primary font-label-lg text-label-lg items-center justify-center gap-2 hover:bg-primary-fixed transition-colors"
                    id="regenerate-payment-btn" onclick="regeneratePayment()" type="button">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    <span>Buat Ulang Transaksi Midtrans</span>
                </button>

                <div
                    class="w-full rounded-xl bg-secondary-container/40 px-space-md py-space-sm flex items-start gap-space-sm">
                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-0.5"
                        style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <p class="font-body-sm text-body-sm text-on-secondary-container">
                        Diproses resmi oleh <strong>Midtrans Payment Gateway</strong>. Status terverifikasi otomatis tanpa unggah bukti manual.
                    </p>
                </div>
            </section>
            @else
            <!-- Section Card 1: Pilih Metode Pembayaran -->
            <section
                class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-md">
                <h2 class="font-title-md text-title-md text-on-surface">Pilih Metode Pembayaran</h2>
                <div class="grid grid-cols-2 gap-space-sm">
                    <!-- Tab 1: QRIS -->
                    <button
                        class="w-full text-left rounded-xl bg-primary-fixed/40 p-space-md flex flex-col gap-space-xs transition-colors"
                        id="tab-qris" onclick="selectMethod('qris')" type="button">
                        <div class="flex items-center justify-between">
                            <span class="font-title-md text-title-md text-primary" id="title-qris">QRIS</span>
                            <span class="material-symbols-outlined text-[20px] text-primary" id="icon-qris"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <span class="font-label-md text-label-md text-on-surface-variant line-clamp-2">Instan semua
                            e-wallet &amp; m-banking</span>
                    </button>
                    <!-- Tab 2: Virtual Account -->
                    <button
                        class="w-full text-left rounded-xl bg-surface-container-low p-space-md flex flex-col gap-space-xs transition-colors"
                        id="tab-va" onclick="selectMethod('va')" type="button">
                        <div class="flex items-center justify-between">
                            <span class="font-title-md text-title-md text-on-surface" id="title-va">Virtual Account</span>
                            <span class="material-symbols-outlined text-[20px] text-primary hidden" id="icon-va"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <span class="font-label-md text-label-md text-on-surface-variant line-clamp-2">BCA, BNI, BRI,
                            Mandiri</span>
                    </button>
                </div>

                <!-- Compact Bank Selector Row -->
                <div class="grid grid-cols-4 gap-space-sm hidden" id="bank-selector">
                    <button
                        class="bank-pill rounded-full bg-primary-container text-on-primary py-2 px-2 font-label-md text-label-md text-center transition-colors"
                        data-bank="BCA" onclick="selectBank('BCA', this)" type="button">BCA</button>
                    <button
                        class="bank-pill rounded-full bg-surface-container-low text-on-surface-variant py-2 px-2 font-label-md text-label-md text-center transition-colors"
                        data-bank="BNI" onclick="selectBank('BNI', this)" type="button">BNI</button>
                    <button
                        class="bank-pill rounded-full bg-surface-container-low text-on-surface-variant py-2 px-2 font-label-md text-label-md text-center transition-colors"
                        data-bank="BRI" onclick="selectBank('BRI', this)" type="button">BRI</button>
                    <button
                        class="bank-pill rounded-full bg-surface-container-low text-on-surface-variant py-2 px-2 font-label-md text-label-md text-center transition-colors"
                        data-bank="Mandiri" onclick="selectBank('Mandiri', this)" type="button">Mandiri</button>
                </div>
            </section>

            <!-- Section Card 2: Instruksi & Kode Pembayaran -->
            <section
                class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-title-md text-title-md text-on-surface">Instruksi &amp; Kode Pembayaran</h2>
                    <span class="font-label-sm text-label-sm text-on-surface-variant" id="payment-code-label"></span>
                </div>

                <!-- QRIS Code Box -->
                <div class="flex flex-col items-center gap-space-sm py-space-sm" id="qris-panel">
                    <div class="w-48 h-48 rounded-xl bg-surface-container-low p-4 flex items-center justify-center overflow-hidden">
                        <img alt="Kode QRIS Resmi Midtrans" class="hidden w-full h-full object-contain rounded-lg bg-white" id="qris-img" src="" />
                        <svg aria-label="Kode QRIS Pembayaran" class="w-full h-full text-on-surface" id="qris-svg"
                            viewBox="0 0 100 100">
                            <rect fill="none" height="26" rx="3" stroke="currentColor" stroke-width="5" width="26" x="6"
                                y="6"></rect>
                            <rect fill="currentColor" height="12" rx="1.5" width="12" x="13" y="13"></rect>
                            <rect fill="none" height="26" rx="3" stroke="currentColor" stroke-width="5" width="26"
                                x="68" y="6"></rect>
                            <rect fill="currentColor" height="12" rx="1.5" width="12" x="75" y="13"></rect>
                            <rect fill="none" height="26" rx="3" stroke="currentColor" stroke-width="5" width="26" x="6"
                                y="68"></rect>
                            <rect fill="currentColor" height="12" rx="1.5" width="12" x="13" y="75"></rect>
                            <rect fill="currentColor" height="6" width="6" x="40" y="8"></rect>
                            <rect fill="currentColor" height="6" width="8" x="52" y="8"></rect>
                            <rect fill="currentColor" height="6" width="8" x="40" y="20"></rect>
                            <rect fill="currentColor" height="12" width="6" x="54" y="20"></rect>
                            <rect fill="currentColor" height="8" width="6" x="8" y="40"></rect>
                            <rect fill="currentColor" height="6" width="12" x="20" y="40"></rect>
                            <rect fill="currentColor" height="6" width="10" x="8" y="54"></rect>
                            <rect fill="currentColor" height="8" width="8" x="24" y="52"></rect>
                            <rect fill="currentColor" height="20" opacity="0.15" rx="2" width="20" x="40" y="40"></rect>
                            <rect fill="currentColor" height="12" rx="1.5" width="12" x="44" y="44"></rect>
                            <rect fill="currentColor" height="6" width="8" x="68" y="40"></rect>
                            <rect fill="currentColor" height="8" width="12" x="82" y="40"></rect>
                            <rect fill="currentColor" height="8" width="14" x="68" y="52"></rect>
                            <rect fill="currentColor" height="6" width="6" x="88" y="54"></rect>
                            <rect fill="currentColor" height="12" width="6" x="40" y="68"></rect>
                            <rect fill="currentColor" height="6" width="8" x="52" y="68"></rect>
                            <rect fill="currentColor" height="8" width="14" x="40" y="86"></rect>
                            <rect fill="currentColor" height="14" width="6" x="60" y="80"></rect>
                            <rect fill="currentColor" height="10" width="10" x="72" y="70"></rect>
                            <rect fill="currentColor" height="6" width="8" x="86" y="70"></rect>
                            <rect fill="currentColor" height="8" width="22" x="72" y="86"></rect>
                        </svg>
                    </div>
                    <p class="font-label-md text-label-md text-on-surface-variant text-center" id="qris-nmid-label">
                        Pindai QRIS dengan GoPay, OVO, DANA, ShopeePay, atau m-Banking
                    </p>
                    <a class="hidden items-center justify-center gap-1.5 rounded-full bg-primary-fixed/50 px-4 py-2 font-label-md text-label-md text-primary"
                        download="QRIS-Rapiin.png" href="#" id="download-qris-btn" rel="noopener noreferrer" target="_blank">
                        <span class="material-symbols-outlined text-[16px]">download</span>
                        <span>Simpan / Buka Gambar QRIS</span>
                    </a>
                </div>

                <!-- Payment Code / VA Number Copy Strip -->
                <div class="w-full rounded-xl bg-surface-container-low p-space-md flex items-center justify-between gap-space-sm"
                    id="payment-copy-strip">
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="font-label-sm text-label-sm text-on-surface-variant" id="copy-box-label">
                            Kode Pembayaran QRIS
                        </span>
                        <span class="font-title-md text-title-md text-on-surface tabular-nums truncate"
                            id="payment-account-number">Menyiapkan kode...</span>
                    </div>
                    <button
                        class="rounded-full bg-surface-container-lowest px-space-md py-2 font-label-md text-label-md text-primary shrink-0 shadow-sm active:scale-95 transition-transform"
                        id="copy-payment-btn" onclick="copyPaymentAccount()" type="button">Salin</button>
                </div>

                <!-- Regenerate button shown when expired -->
                <button
                    class="hidden w-full h-11 rounded-full bg-primary-fixed/50 text-primary font-label-lg text-label-lg items-center justify-center gap-2 hover:bg-primary-fixed transition-colors"
                    id="regenerate-payment-btn" onclick="regeneratePayment()" type="button">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    <span>Buat Ulang Kode Pembayaran</span>
                </button>

                <!-- Verified Auto-Check Note -->
                <div
                    class="w-full rounded-xl bg-secondary-container/40 px-space-md py-space-sm flex items-start gap-space-sm">
                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-0.5"
                        style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    <p class="font-body-sm text-body-sm text-on-secondary-container">
                        Pembayaran terverifikasi otomatis. Tidak perlu unggah bukti transfer manual.
                    </p>
                </div>
            </section>
            @endif

            @if (app()->environment(['local', 'testing']) && config('services.payment.driver', 'sandbox') === 'sandbox')
            <!-- Sandbox Demo Action Strip (Local Only) -->
            <section class="w-full rounded-xl bg-surface-container-low p-space-md flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant">science</span>
                    <span class="font-label-md text-label-md text-on-surface-variant">Mode Simulasi Sandbox</span>
                </div>
                <div class="grid grid-cols-2 gap-space-sm">
                    <button
                        class="w-full rounded-full bg-secondary-container/50 text-on-secondary-container py-2 px-3 font-label-md text-label-md text-center active:scale-95 transition-transform disabled:opacity-50"
                        id="simulate-success-btn" onclick="simulateStatus('paid')" type="button">
                        Simulasi Bayar Sukses
                    </button>
                    <button
                        class="w-full rounded-full bg-surface-container-lowest text-on-surface-variant py-2 px-3 font-label-md text-label-md text-center shadow-sm active:scale-95 transition-transform disabled:opacity-50"
                        id="simulate-expired-btn" onclick="simulateStatus('expired')" type="button">
                        Simulasi Kadaluarsa
                    </button>
                </div>
            </section>
            @endif
        </div>

        <!-- Sticky Bottom Bar -->
        <div
            class="fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md px-gutter-mobile py-space-md pb-safe shadow-[0_-4px_16px_rgba(11,28,48,0.06)]">
            <div class="w-full max-w-md mx-auto">
                <button
                    class="w-full h-12 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-sm active:scale-[0.99] transition-transform disabled:opacity-60"
                    id="check-status-btn" onclick="checkPaymentStatus()" type="button">
                    <span>Cek Status Pembayaran</span>
                </button>
            </div>
        </div>
    </main>

    <script>
        const bookingId = @json($bookingId);
        const initialBooking = @json($booking ? $booking->loadMissing(['servicePackage', 'latestPayment']) : null);
        const isMidtransEnabled = @json(!empty($midtransEnabled));
        const isMidtransProduction = @json(!empty($midtransIsProduction));

        let selectedMethod = isMidtransEnabled ? 'snap' : 'qris';
        let selectedBank = 'BCA';
        let currentBooking = initialBooking || null;
        let currentPayment = initialBooking?.latest_payment || null;
        let countdownTimer = null;
        let pollTimer = null;
        let isCreatingPayment = false;
        let isRedirecting = false;

        function formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function showError(message) {
            const banner = document.getElementById('payment-error-banner');
            const text = document.getElementById('payment-error-text');
            if (banner && text) {
                text.textContent = message;
                banner.classList.remove('hidden');
                banner.classList.add('flex');
            }
        }

        function clearError() {
            const banner = document.getElementById('payment-error-banner');
            if (banner) {
                banner.classList.add('hidden');
                banner.classList.remove('flex');
            }
        }

        function getAuthHeaders() {
            const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
            if (!token) {
                return null;
            }
            return {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`,
            };
        }

        function redirectToInvoice() {
            if (isRedirecting) return;
            isRedirecting = true;
            stopTimers();
            window.location.replace(`/customer/invoice/${bookingId}`);
        }

        function stopTimers() {
            if (countdownTimer) {
                clearInterval(countdownTimer);
                countdownTimer = null;
            }
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        }

        function updateOrderSummaryUI(booking) {
            if (!booking) return;
            currentBooking = booking;

            const codeEl = document.getElementById('summary-booking-code');
            const metaEl = document.getElementById('summary-service-meta');
            const priceEl = document.getElementById('summary-total-price');

            if (codeEl) codeEl.textContent = booking.booking_code || '-';
            if (metaEl) {
                const pkgName = booking.service_package?.name || 'Paket Reguler';
                metaEl.textContent = `${pkgName} • ${booking.room_count} Kamar • ${booking.area_sqm} m²`;
            }
            if (priceEl) priceEl.textContent = formatRupiah(booking.total_price);

            if (booking.status && booking.status !== 'menunggu_pembayaran') {
                updateStatusBadge('paid');
                redirectToInvoice();
            }
        }

        function updateStatusBadge(status) {
            const badge = document.getElementById('order-status-badge');
            const regenBtn = document.getElementById('regenerate-payment-btn');
            const simSuccessBtn = document.getElementById('simulate-success-btn');
            const simExpiredBtn = document.getElementById('simulate-expired-btn');

            if (!badge) return;

            if (status === 'paid') {
                badge.className = 'inline-flex items-center gap-1 rounded-full bg-secondary-container px-2.5 py-1 font-label-sm text-label-sm text-on-secondary-container shrink-0';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Pembayaran Berhasil';
                if (regenBtn) regenBtn.classList.add('hidden');
            } else if (status === 'expired' || status === 'failed') {
                badge.className = 'inline-flex items-center gap-1 rounded-full bg-error-container px-2.5 py-1 font-label-sm text-label-sm text-on-error-container shrink-0';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-error"></span> Kadaluarsa';
                if (regenBtn) {
                    regenBtn.classList.remove('hidden');
                    regenBtn.classList.add('flex');
                }
                if (simSuccessBtn) simSuccessBtn.disabled = true;
                if (simExpiredBtn) simExpiredBtn.disabled = true;
            } else {
                badge.className = 'inline-flex items-center gap-1 rounded-full bg-surface-container px-2.5 py-1 font-label-sm text-label-sm text-on-surface-variant shrink-0';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Menunggu Pembayaran';
                if (regenBtn) {
                    regenBtn.classList.add('hidden');
                    regenBtn.classList.remove('flex');
                }
                if (simSuccessBtn) simSuccessBtn.disabled = false;
                if (simExpiredBtn) simExpiredBtn.disabled = false;
            }
        }

        function startCountdown(expiredAtIso) {
            if (countdownTimer) {
                clearInterval(countdownTimer);
                countdownTimer = null;
            }

            const displayEl = document.getElementById('countdown-display');
            const labelEl = document.getElementById('timer-label');

            if (!expiredAtIso) {
                if (displayEl) displayEl.textContent = '15:00';
                return;
            }

            const targetMs = new Date(expiredAtIso).getTime();

            const tick = () => {
                const diffSeconds = Math.min(15 * 60, Math.max(0, Math.floor((targetMs - Date.now()) / 1000)));
                const mins = String(Math.floor(diffSeconds / 60)).padStart(2, '0');
                const secs = String(diffSeconds % 60).padStart(2, '0');

                if (displayEl) displayEl.textContent = `${mins}:${secs}`;

                if (diffSeconds <= 0) {
                    clearInterval(countdownTimer);
                    countdownTimer = null;
                    if (labelEl) labelEl.textContent = 'Batas waktu pembayaran berakhir';
                    if (currentPayment && currentPayment.status === 'pending') {
                        pollPaymentOnce();
                    }
                } else {
                    if (labelEl) labelEl.textContent = 'Selesaikan pembayaran dalam';
                }
            };

            tick();
            countdownTimer = setInterval(tick, 1000);
        }

        function renderMethodTabs(method, bank) {
            const tabQris = document.getElementById('tab-qris');
            const tabVa = document.getElementById('tab-va');
            if (!tabQris || !tabVa) return;
            const titleQris = document.getElementById('title-qris');
            const titleVa = document.getElementById('title-va');
            const iconQris = document.getElementById('icon-qris');
            const iconVa = document.getElementById('icon-va');
            const bankSelector = document.getElementById('bank-selector');
            const qrisPanel = document.getElementById('qris-panel');

            if (method === 'qris') {
                tabQris.classList.remove('bg-surface-container-low');
                tabQris.classList.add('bg-primary-fixed/40');
                titleQris.classList.replace('text-on-surface', 'text-primary');
                iconQris.classList.remove('hidden');

                tabVa.classList.remove('bg-primary-fixed/40');
                tabVa.classList.add('bg-surface-container-low');
                titleVa.classList.replace('text-primary', 'text-on-surface');
                iconVa.classList.add('hidden');

                bankSelector.classList.add('hidden');
                qrisPanel.classList.remove('hidden');
            } else {
                tabVa.classList.remove('bg-surface-container-low');
                tabVa.classList.add('bg-primary-fixed/40');
                titleVa.classList.replace('text-on-surface', 'text-primary');
                iconVa.classList.remove('hidden');

                tabQris.classList.remove('bg-primary-fixed/40');
                tabQris.classList.add('bg-surface-container-low');
                titleQris.classList.replace('text-primary', 'text-on-surface');
                iconQris.classList.add('hidden');

                bankSelector.classList.remove('hidden');
                qrisPanel.classList.add('hidden');

                document.querySelectorAll('.bank-pill').forEach((btn) => {
                    const isActive = (btn.dataset.bank || '').toLowerCase() === (bank || 'BCA').toLowerCase();
                    if (isActive) {
                        btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
                        btn.classList.add('bg-primary-container', 'text-on-primary');
                    } else {
                        btn.classList.remove('bg-primary-container', 'text-on-primary');
                        btn.classList.add('bg-surface-container-low', 'text-on-surface-variant');
                    }
                });
            }
        }

        function renderPaymentDetails(payment) {
            if (!payment) return;
            currentPayment = payment;
            selectedMethod = payment.method === 'snap' ? 'snap' : (payment.method === 'va' ? 'va' : 'qris');
            if (payment.method === 'va' && payment.channel) {
                selectedBank = payment.channel;
            }

            const codeLabel = document.getElementById('payment-code-label');
            if (codeLabel) codeLabel.textContent = payment.payment_code || '';

            if (selectedMethod === 'snap') {
                const redirectLink = document.getElementById('mobile-snap-redirect-link');
                if (redirectLink && payment.snap_redirect_url) {
                    redirectLink.href = payment.snap_redirect_url;
                    redirectLink.classList.remove('hidden');
                    redirectLink.classList.add('flex');
                }
            } else {
                renderMethodTabs(selectedMethod, selectedBank);

                const copyBoxLabel = document.getElementById('copy-box-label');
                const accountNumberEl = document.getElementById('payment-account-number');
                const nmidLabel = document.getElementById('qris-nmid-label');
                const qrisImg = document.getElementById('qris-img');
                const qrisSvg = document.getElementById('qris-svg');
                const downloadQrisBtn = document.getElementById('download-qris-btn');

                if (selectedMethod === 'qris') {
                    if (qrisImg && qrisSvg) {
                        if (payment.qris_image_url) {
                            qrisImg.src = payment.qris_image_url;
                            qrisImg.classList.remove('hidden');
                            qrisSvg.classList.add('hidden');
                            if (downloadQrisBtn) {
                                downloadQrisBtn.href = payment.qris_image_url;
                                downloadQrisBtn.setAttribute('download', `QRIS-${payment.payment_code || 'Rapiin'}.png`);
                                downloadQrisBtn.classList.remove('hidden');
                                downloadQrisBtn.classList.add('inline-flex');
                            }
                        } else {
                            qrisImg.classList.add('hidden');
                            qrisSvg.classList.remove('hidden');
                            if (downloadQrisBtn) {
                                downloadQrisBtn.classList.add('hidden');
                                downloadQrisBtn.classList.remove('inline-flex');
                            }
                        }
                    }
                    if (nmidLabel) nmidLabel.textContent = 'Pindai QRIS dengan GoPay, OVO, DANA, ShopeePay, atau m-Banking';
                    if (isMidtransProduction) {
                        if (copyBoxLabel) copyBoxLabel.textContent = 'Kode Transaksi QRIS';
                        if (accountNumberEl) accountNumberEl.textContent = payment.payment_code || '-';
                    } else {
                        if (copyBoxLabel) copyBoxLabel.textContent = payment.qris_image_url ? 'URL / Kode QRIS Midtrans' : 'Kode Pembayaran QRIS';
                        if (accountNumberEl) accountNumberEl.textContent = payment.qris_image_url || payment.payment_code || '-';
                    }
                } else {
                    const channelName = payment.channel || selectedBank;
                    if (copyBoxLabel) {
                        copyBoxLabel.textContent = channelName === 'Mandiri'
                            ? 'Kode Bayar Mandiri (Biller - Bill Key)'
                            : `Nomor Virtual Account ${channelName}`;
                    }
                    if (accountNumberEl) accountNumberEl.textContent = payment.va_number || '-';
                }
            }

            updateStatusBadge(payment.status);

            if (payment.status === 'paid') {
                const displayEl = document.getElementById('countdown-display');
                if (displayEl) displayEl.textContent = 'Lunas';
                redirectToInvoice();
                return;
            }

            if (payment.status === 'expired' || payment.status === 'failed') {
                if (countdownTimer) clearInterval(countdownTimer);
                const displayEl = document.getElementById('countdown-display');
                if (displayEl) displayEl.textContent = '00:00';
                return;
            }

            startCountdown(payment.expired_at);
            ensurePollingStarted();
        }

        async function createPayment(method, bank) {
            if (isCreatingPayment) return;
            const headers = getAuthHeaders();
            if (!headers) {
                window.location.replace('{{ route('login') }}');
                return;
            }

            clearError();
            isCreatingPayment = true;

            try {
                const payload = method === 'snap'
                    ? { method: 'snap' }
                    : (method === 'va' ? { method: 'va', bank: bank || selectedBank } : { method: 'qris' });

                const res = await fetch(`/api/bookings/${bookingId}/payments`, {
                    method: 'POST',
                    headers,
                    body: JSON.stringify(payload),
                });

                if (res.status === 401) {
                    if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                const data = await res.json();

                if (!res.ok) {
                    showError(data.message || 'Gagal membuat transaksi pembayaran.');
                    return;
                }

                if (data.booking) {
                    updateOrderSummaryUI(data.booking);
                }
                if (data.payment) {
                    renderPaymentDetails(data.payment);
                }
            } catch (err) {
                showError('Gagal terhubung ke server pembayaran. Silakan coba lagi.');
            } finally {
                isCreatingPayment = false;
            }
        }

        async function selectMethod(method) {
            if (selectedMethod === method && currentPayment && currentPayment.status === 'pending') {
                return;
            }
            selectedMethod = method;
            renderMethodTabs(selectedMethod, selectedBank);
            await createPayment(selectedMethod, selectedBank);
        }

        async function selectBank(bankName) {
            selectedMethod = 'va';
            selectedBank = bankName;
            renderMethodTabs('va', selectedBank);
            await createPayment('va', selectedBank);
        }

        function openSnapPopupMobile(payment) {
            if (!payment) return;
            const token = payment.snap_token;
            const redirectUrl = payment.snap_redirect_url;
            if (window.snap && typeof window.snap.pay === 'function' && token) {
                window.snap.pay(token, {
                    onSuccess: function () {
                        pollPaymentOnce();
                    },
                    onPending: function () {
                        ensurePollingStarted();
                        pollPaymentOnce();
                    },
                    onError: function () {
                        showError('Pembayaran gagal diproses oleh Midtrans. Silakan coba lagi.');
                    },
                    onClose: function () {
                        pollPaymentOnce();
                    },
                });
                return;
            }
            if (redirectUrl) {
                window.location.href = redirectUrl;
            } else {
                showError('Jendela Midtrans Snap belum siap. Silakan muat ulang halaman.');
            }
        }

        async function launchMidtransSnap() {
            const btn = document.getElementById('open-snap-btn');
            if (currentPayment && currentPayment.method === 'snap' && currentPayment.status === 'pending' && currentPayment.snap_token) {
                openSnapPopupMobile(currentPayment);
                return;
            }
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Membuka Midtrans...</span>';
            }
            await createPayment('snap', null);
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">lock</span><span>Bayar Sekarang via Midtrans</span>';
            }
            if (currentPayment && currentPayment.method === 'snap' && currentPayment.snap_token) {
                openSnapPopupMobile(currentPayment);
            }
        }

        function regeneratePayment() {
            if (isMidtransEnabled) {
                currentPayment = null;
                launchMidtransSnap();
                return;
            }
            createPayment(selectedMethod, selectedBank);
        }

        function copyPaymentAccount() {
            const rawText = document.getElementById('payment-account-number')?.textContent || '';
            const cleanText = selectedMethod === 'va' ? rawText.replace(/\s+/g, '') : rawText.trim();
            if (!cleanText || cleanText === '-') return;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(cleanText).catch(() => { });
            }

            const btn = document.getElementById('copy-payment-btn');
            if (!btn) return;
            btn.textContent = 'Tersalin';
            btn.classList.replace('text-primary', 'text-secondary');
            setTimeout(() => {
                btn.textContent = 'Salin';
                btn.classList.replace('text-secondary', 'text-primary');
            }, 1800);
        }

        async function pollPaymentOnce() {
            if (!currentPayment || isRedirecting) return null;
            const targetPaymentId = currentPayment.id;
            const headers = getAuthHeaders();
            if (!headers) return null;

            try {
                const res = await fetch(`/api/payments/${targetPaymentId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': headers.Authorization,
                    },
                });

                if (res.status === 401) {
                    if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                    window.location.replace('{{ route('login') }}');
                    return null;
                }

                if (!res.ok) return null;
                const data = await res.json();

                if (data.payment && data.payment.status !== 'paid' && currentPayment && currentPayment.id !== targetPaymentId) {
                    return null;
                }

                if (data.booking) {
                    updateOrderSummaryUI(data.booking);
                }
                if (data.payment) {
                    renderPaymentDetails(data.payment);
                }

                return data;
            } catch (e) {
                return null;
            }
        }

        function ensurePollingStarted() {
            if (pollTimer || !currentPayment || currentPayment.status !== 'pending') {
                return;
            }
            pollTimer = setInterval(() => {
                if (!currentPayment || currentPayment.status !== 'pending' || isRedirecting) {
                    clearInterval(pollTimer);
                    pollTimer = null;
                    return;
                }
                pollPaymentOnce();
            }, 3000);
        }

        async function simulateStatus(status) {
            if (!currentPayment) {
                await createPayment(selectedMethod, selectedBank);
                if (!currentPayment) return;
            }

            clearError();

            const simSuccessBtn = document.getElementById('simulate-success-btn');
            const simExpiredBtn = document.getElementById('simulate-expired-btn');
            if (simSuccessBtn) simSuccessBtn.disabled = true;
            if (simExpiredBtn) simExpiredBtn.disabled = true;

            const headers = getAuthHeaders();
            if (!headers) {
                window.location.replace('{{ route('login') }}');
                return;
            }

            try {
                const res = await fetch(`/api/payments/${currentPayment.id}/simulate`, {
                    method: 'POST',
                    headers,
                    body: JSON.stringify({
                        status: status,
                    }),
                });

                const data = await res.json();

                if (!res.ok) {
                    showError(data.message || 'Simulasi webhook gagal diproses.');
                    updateStatusBadge(currentPayment.status);
                    return;
                }

                if (data.booking) {
                    updateOrderSummaryUI(data.booking);
                }
                if (data.payment) {
                    renderPaymentDetails(data.payment);
                }
            } catch (err) {
                showError('Gagal mengirim simulasi webhook pembayaran.');
            }
        }

        async function checkPaymentStatus() {
            const btn = document.getElementById('check-status-btn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Memeriksa Status...</span>';
            }

            if (!currentPayment) {
                await createPayment(selectedMethod, selectedBank);
            } else {
                await pollPaymentOnce();
            }

            if (btn && !isRedirecting) {
                btn.disabled = false;
                btn.innerHTML = '<span>Cek Status Pembayaran</span>';
            }
        }

        async function initPaymentPage() {
            if (initialBooking) {
                updateOrderSummaryUI(initialBooking);
                if (initialBooking.latest_payment) {
                    renderPaymentDetails(initialBooking.latest_payment);
                }
            }

            const headers = getAuthHeaders();
            if (!headers) {
                if (!initialBooking) {
                    window.location.replace('{{ route('login') }}');
                }
                return;
            }

            try {
                const res = await fetch(`/api/bookings/${bookingId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': headers.Authorization,
                    },
                });

                if (res.status === 401) {
                    if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                if (res.status === 403 || res.status === 404) {
                    showError('Pesanan tidak ditemukan atau bukan milik akun Anda.');
                    return;
                }

                if (!res.ok) {
                    throw new Error('Gagal memuat detail pesanan.');
                }

                const data = await res.json();
                const booking = data.booking;
                updateOrderSummaryUI(booking);

                if (booking.status !== 'menunggu_pembayaran') {
                    redirectToInvoice();
                    return;
                }

                if (booking.latest_payment && booking.latest_payment.status === 'pending') {
                    renderPaymentDetails(booking.latest_payment);
                    await pollPaymentOnce();
                } else if (booking.latest_payment) {
                    currentPayment = booking.latest_payment;
                    const synced = await pollPaymentOnce();
                    if ((!synced || synced.payment?.status !== 'paid') && !isMidtransEnabled) {
                        await createPayment(selectedMethod, selectedBank);
                    }
                } else if (!isMidtransEnabled) {
                    await createPayment(selectedMethod, selectedBank);
                }
            } catch (err) {
                showError('Tidak dapat memuat detail pembayaran. Silakan muat ulang halaman.');
            }
        }

        initPaymentPage();
    </script>
</body>

</html>
