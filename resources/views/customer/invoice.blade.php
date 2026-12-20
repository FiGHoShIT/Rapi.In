@php
    $payment = $booking?->latestPayment;
    $invoiceNumber = $payment?->invoice_number ?? '-';
    $bookingCode = $booking?->booking_code ?? '-';
    $paidAtText = $payment?->paid_at
        ? $payment->paid_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i').' WIB'
        : '-';
    $methodLabel = $payment?->method_label ?? 'QRIS (Terverifikasi Otomatis)';
    $serviceLabel = $booking
        ? sprintf('%s • %d Kamar • %d m²', $booking->servicePackage?->name ?? 'Paket Reguler', $booking->room_count, $booking->area_sqm)
        : '-';
    $scheduledText = $booking
        ? sprintf('%s, %s WIB', \Illuminate\Support\Carbon::parse($booking->scheduled_date, 'Asia/Jakarta')->locale('id')->translatedFormat('j M Y'), $booking->scheduled_time)
        : '-';
    $totalText = $booking ? 'Rp '.number_format($booking->total_price, 0, ',', '.') : 'Rp 0';
    $statusMap = [
        'menunggu_pembayaran' => 'Status: Menunggu Pembayaran',
        'mencari_mitra' => 'Status: Mencari Mitra',
        'diterima' => 'Status: Mitra Ditemukan',
        'dalam_perjalanan' => 'Status: Dalam Perjalanan',
        'dikerjakan' => 'Status: Sedang Dikerjakan',
        'selesai' => 'Status: Selesai',
        'dibatalkan' => 'Status: Dibatalkan',
    ];
    $statusPillText = $statusMap[$booking?->status ?? 'mencari_mitra'] ?? 'Status: Mencari Mitra';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Invoice Pembayaran - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alabaster: "#F8FAFC",
                        navy: "#0B3154",
                        slateMuted: "#64748B",
                        ocean: "#0077CC",
                        oceanDark: "#005EA3",
                        oceanTint: "#F0F9FF",
                        leaf: "#2E9E5B",
                        leafTint: "#ECFDF3",
                        hairline: "#E2E8F0",
                        divider: "#F1F5F9"
                    }
                }
            }
        };
    </script>
    <style>
        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            background-color: #F8FAFC;
            color: #0B3154;
            overscroll-behavior-y: none;
            -webkit-font-smoothing: antialiased;
        }

        body,
        h1,
        h2,
        h3,
        h4,
        p,
        span:not(.material-symbols-outlined):not(.material-icons):not(.font-mono),
        a,
        label,
        input,
        textarea,
        button {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
            line-height: 1;
            user-select: none;
        }

        .pt-safe {
            padding-top: env(safe-area-inset-top, 0px);
        }

        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        @keyframes pulse-dot {
            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.4;
                transform: scale(0.85);
            }
        }

        .status-dot-pulse {
            animation: pulse-dot 1.8s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @media print {
            header,
            footer,
            #copy-order-btn {
                display: none !important;
            }

            body {
                background-color: #FFFFFF !important;
            }

            main {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen">
    <!-- Top Header -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#FFFFFF] border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-14 px-4 flex items-center justify-between">
            <div class="w-10 h-10 shrink-0" aria-hidden="true"></div>
            <h1 class="text-[16px] leading-6 font-semibold text-[#0B3154] text-center truncate">
                Invoice Pembayaran
            </h1>
            <a href="{{ route('customer.beranda') }}" aria-label="Kembali ke Beranda"
                class="w-10 h-10 -mr-1.5 rounded-full flex items-center justify-center text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0077CC]/30">
                <span class="material-symbols-outlined text-[22px]">home</span>
            </a>
        </div>
    </header>

    <!-- Main Scrollable Content -->
    <main class="flex-1 w-full pt-14 pb-44">
        <div class="w-full max-w-md mx-auto px-4 pt-8 pb-6 flex flex-col">
            <!-- Success Hero Section -->
            <section class="flex flex-col items-center text-center pb-8">
                <div class="w-16 h-16 rounded-full bg-[#ECFDF3] flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-[36px] text-[#2E9E5B]"
                        style="font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;">check_circle</span>
                </div>

                <h2 class="text-[22px] leading-7 font-bold text-[#0B3154] tracking-[-0.015em] mb-2">
                    Pembayaran Berhasil!
                </h2>

                <p class="text-[14px] leading-5 text-[#64748B] max-w-[300px] mb-5">
                    Pesanan Anda otomatis terkonfirmasi. Sistem sedang mencarikan Clean Hero terdekat.
                </p>

                <!-- Status Pill Badge -->
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F0F9FF] border border-[#0077CC]/15 text-[#0077CC] text-[12px] leading-4 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#0077CC] status-dot-pulse shrink-0" aria-hidden="true"></span>
                    <span id="invoice-status-pill">{{ $statusPillText }}</span>
                </div>
            </section>

            <!-- Digital Invoice Card -->
            <section aria-label="Rincian Invoice Digital"
                class="w-full bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden">
                <!-- Invoice Header Strip -->
                <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between gap-3">
                    <span class="text-[13px] leading-5 font-medium text-[#64748B]">No. Invoice</span>
                    <span id="invoice-number-text"
                        class="font-mono text-[13px] leading-5 font-semibold text-[#0B3154] tabular-nums">
                        {{ $invoiceNumber }}
                    </span>
                </div>

                <!-- Key-Value Details -->
                <div class="px-4 divide-y divide-[#F1F5F9]">
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-[13px] leading-5 text-[#64748B] shrink-0">Kode Pesanan</span>
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span id="order-code-text"
                                class="text-[13px] leading-5 font-medium text-[#0B3154] tabular-nums truncate">
                                {{ $bookingCode }}
                            </span>
                            <button id="copy-order-btn" type="button" aria-label="Salin kode pesanan"
                                class="w-6 h-6 rounded flex items-center justify-center text-[#64748B] hover:text-[#0077CC] hover:bg-[#F8FAFC] transition-colors shrink-0 focus:outline-none">
                                <span id="copy-icon" class="material-symbols-outlined text-[15px]">content_copy</span>
                            </button>
                        </div>
                    </div>

                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-[13px] leading-5 text-[#64748B] shrink-0">Tanggal Bayar</span>
                        <span id="paid-at-text"
                            class="text-[13px] leading-5 font-medium text-[#0B3154] text-right tabular-nums">
                            {{ $paidAtText }}
                        </span>
                    </div>

                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <span class="text-[13px] leading-5 text-[#64748B] shrink-0">Metode Pembayaran</span>
                        <span id="payment-method-text"
                            class="text-[13px] leading-5 font-medium text-[#0B3154] text-right">
                            {{ $methodLabel }}
                        </span>
                    </div>

                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <span class="text-[13px] leading-5 text-[#64748B] shrink-0">Layanan</span>
                        <span id="service-summary-text"
                            class="text-[13px] leading-5 font-medium text-[#0B3154] text-right">
                            {{ $serviceLabel }}
                        </span>
                    </div>

                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <span class="text-[13px] leading-5 text-[#64748B] shrink-0">Jadwal Kedatangan</span>
                        <span id="schedule-text"
                            class="text-[13px] leading-5 font-medium text-[#0B3154] text-right tabular-nums">
                            {{ $scheduledText }}
                        </span>
                    </div>
                </div>

                <!-- Total Row -->
                <div class="px-4 py-4 border-t border-[#E2E8F0] flex items-center justify-between gap-4">
                    <span class="text-[14px] leading-5 font-semibold text-[#0B3154]">Total Dibayar</span>
                    <span id="total-paid-text"
                        class="text-[18px] leading-6 font-bold text-[#0B3154] tabular-nums">{{ $totalText }}</span>
                </div>
            </section>

            <!-- Quiet Verification Footnote -->
            <div class="mt-4 flex items-center justify-center gap-1.5 text-[12px] leading-4 text-[#64748B]">
                <span class="material-symbols-outlined text-[15px] text-[#2E9E5B]"
                    style="font-variation-settings: 'FILL' 1;">verified_user</span>
                <span>Invoice digital sah diterbitkan otomatis oleh Rapi.in</span>
            </div>
        </div>
    </main>

    <!-- Sticky Bottom Action Bar -->
    <footer class="fixed bottom-0 inset-x-0 z-40 bg-[#FFFFFF] border-t border-[#E2E8F0] pb-safe">
        <div class="w-full max-w-md mx-auto px-4 py-3.5 flex flex-col gap-2.5">
            <a href="{{ route('customer.riwayat') }}" id="track-order-btn"
                class="w-full h-12 rounded-xl bg-[#0077CC] hover:bg-[#005EA3] active:scale-[0.99] text-[#FFFFFF] text-[14px] font-semibold flex items-center justify-center transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0077CC]/40 focus-visible:ring-offset-2">
                Pantau Status Pesanan
            </a>
            <button type="button" id="download-invoice-btn"
                class="w-full h-11 rounded-xl bg-[#FFFFFF] border border-[#E2E8F0] hover:bg-[#F8FAFC] active:scale-[0.99] text-[#0B3154] text-[14px] font-medium flex items-center justify-center gap-2 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B3154]/20">
                <span class="material-symbols-outlined text-[18px] text-[#64748B]">download</span>
                <span>Unduh / Cetak Invoice</span>
            </button>
        </div>
    </footer>

    <script>
        (function () {
            const bookingId = @json($bookingId);
            const copyBtn = document.getElementById('copy-order-btn');
            const codeText = document.getElementById('order-code-text');
            const copyIcon = document.getElementById('copy-icon');
            const downloadBtn = document.getElementById('download-invoice-btn');

            const STATUS_LABELS = {
                menunggu_pembayaran: 'Status: Menunggu Pembayaran',
                mencari_mitra: 'Status: Mencari Clean Hero',
                diterima: 'Status: Clean Hero Ditemukan',
                dalam_perjalanan: 'Status: Dalam Perjalanan',
                dikerjakan: 'Status: Sedang Dikerjakan',
                selesai: 'Status: Selesai',
                dibatalkan: 'Status: Dibatalkan',
            };

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function formatWibDateTime(isoStr) {
                if (!isoStr) return '-';
                const d = new Date(isoStr);
                if (Number.isNaN(d.getTime())) return '-';
                const datePart = d.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    timeZone: 'Asia/Jakarta',
                });
                const timePart = d.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta',
                }).replace('.', ':');
                return `${datePart}, ${timePart} WIB`;
            }

            function formatScheduledDate(dateStr, timeStr) {
                if (!dateStr) return '-';
                const d = new Date(`${dateStr}T00:00:00+07:00`);
                const datePart = Number.isNaN(d.getTime())
                    ? dateStr
                    : d.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric',
                        timeZone: 'Asia/Jakarta',
                    });
                return `${datePart}, ${timeStr || '00:00'} WIB`;
            }

            async function hydrateInvoiceFromApi() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const res = await fetch(`/api/bookings/${bookingId}`, {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                    });

                    if (res.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }
                    if (res.status === 403 || res.status === 404) {
                        window.location.replace('{{ route('customer.riwayat') }}');
                        return;
                    }
                    if (!res.ok) return;
                    const data = await res.json();
                    const b = data.booking;
                    if (!b) return;
                    const p = b.latest_payment;

                    if (b.status === 'menunggu_pembayaran') {
                        window.location.replace(`/customer/pembayaran/${bookingId}`);
                        return;
                    }

                    if (p?.invoice_number) {
                        document.getElementById('invoice-number-text').textContent = p.invoice_number;
                    }
                    if (b.booking_code) {
                        document.getElementById('order-code-text').textContent = b.booking_code;
                    }
                    if (p?.paid_at) {
                        document.getElementById('paid-at-text').textContent = formatWibDateTime(p.paid_at);
                    }
                    if (p?.method_label) {
                        document.getElementById('payment-method-text').textContent = p.method_label;
                    }
                    document.getElementById('service-summary-text').textContent =
                        `${b.service_package?.name || 'Paket Reguler'} • ${b.room_count} Kamar • ${b.area_sqm} m²`;
                    document.getElementById('schedule-text').textContent =
                        formatScheduledDate(b.scheduled_date, b.scheduled_time);
                    document.getElementById('total-paid-text').textContent = formatRupiah(b.total_price);
                    document.getElementById('invoice-status-pill').textContent =
                        STATUS_LABELS[b.status] || 'Status: Mencari Clean Hero';
                } catch (e) {
                    // Keep server-rendered values
                }
            }

            if (copyBtn && codeText && copyIcon) {
                copyBtn.addEventListener('click', function () {
                    const value = codeText.textContent.trim();
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(value).catch(function () { });
                    }
                    copyIcon.textContent = 'check';
                    copyBtn.classList.remove('text-[#64748B]');
                    copyBtn.classList.add('text-[#2E9E5B]');
                    setTimeout(function () {
                        copyIcon.textContent = 'content_copy';
                        copyBtn.classList.remove('text-[#2E9E5B]');
                        copyBtn.classList.add('text-[#64748B]');
                    }, 1800);
                });
            }

            if (downloadBtn) {
                downloadBtn.addEventListener('click', function () {
                    if (window.RapiInNative && typeof window.RapiInNative.printPage === 'function') {
                        window.RapiInNative.printPage();
                        return;
                    }
                    window.print();
                });
            }

            hydrateInvoiceFromApi();
        })();
    </script>
</body>

</html>
