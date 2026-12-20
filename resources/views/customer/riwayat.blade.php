<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_tab" name="shell-type" />
    <title>Riwayat Pesanan - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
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

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen">
    <!-- Top Header -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#FFFFFF] border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-14 px-4 flex items-center justify-between relative">
            <a aria-label="Beranda Rapi.in"
                class="flex items-center gap-2 focus:outline-none"
                href="{{ route('customer.beranda') }}">
                <img alt="Rapi.in" class="h-7 w-7 object-contain" src="/images/logo-rapiin.png" />
            </a>
            <div class="absolute inset-x-14 flex items-center justify-center pointer-events-none">
                <h1 class="text-[16px] leading-6 font-semibold text-[#0B3154] text-center truncate">
                    Riwayat Pesanan
                </h1>
            </div>
            <a aria-label="Buat Pesanan Baru"
                class="w-10 h-10 -mr-1.5 rounded-full flex items-center justify-center text-[#64748B] hover:text-[#0077CC] hover:bg-[#F8FAFC] transition-colors focus:outline-none"
                href="{{ route('customer.kalkulator') }}">
                <span class="material-symbols-outlined text-[22px]">add_circle</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full pt-14 pb-24">
        <div class="w-full max-w-md mx-auto px-4 flex flex-col">
            <!-- Filter Pills -->
            <div aria-label="Filter status pesanan" class="flex items-center gap-2 py-4 overflow-x-auto" role="tablist">
                <button aria-selected="true"
                    class="filter-tab px-4 py-2 rounded-full text-[13px] font-semibold transition-colors whitespace-nowrap bg-[#0077CC] text-white border border-[#0077CC]"
                    data-filter="semua" role="tab" type="button">
                    Semua
                </button>
                <button aria-selected="false"
                    class="filter-tab px-4 py-2 rounded-full text-[13px] font-medium transition-colors whitespace-nowrap bg-[#FFFFFF] text-[#64748B] border border-[#E2E8F0] hover:text-[#0B3154]"
                    data-filter="selesai" role="tab" type="button">
                    Selesai
                </button>
                <button aria-selected="false"
                    class="filter-tab px-4 py-2 rounded-full text-[13px] font-medium transition-colors whitespace-nowrap bg-[#FFFFFF] text-[#64748B] border border-[#E2E8F0] hover:text-[#0B3154]"
                    data-filter="berjalan" role="tab" type="button">
                    Berjalan
                </button>
            </div>

            <!-- Inline Error -->
            <div class="hidden mb-4 rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-[13px] text-[#B42318] items-center gap-2"
                id="history-error" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span id="history-error-text">Gagal memuat riwayat pesanan.</span>
            </div>

            <!-- Booking List -->
            <div class="flex flex-col gap-4" id="booking-list">
                <div class="w-full bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 text-center text-[13px] text-[#64748B]">
                    Memuat riwayat pesanan...
                </div>
            </div>

            <!-- Empty State -->
            <div class="hidden flex-col items-center justify-center text-center py-12 px-6 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl mt-2"
                id="empty-state">
                <div
                    class="w-14 h-14 rounded-full bg-[#F0F9FF] flex items-center justify-center text-[#0077CC] mb-4">
                    <span class="material-symbols-outlined text-[28px]">cleaning_services</span>
                </div>
                <h2 class="text-[16px] font-semibold text-[#0B3154] mb-1" id="empty-state-title">
                    Belum ada pesanan
                </h2>
                <p class="text-[13px] leading-5 text-[#64748B] max-w-xs mb-5" id="empty-state-desc">
                    Jadwalkan pembersihan ramah lingkungan untuk kamar atau rumah Anda sekarang.
                </p>
                <a class="px-6 py-2.5 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold transition-colors"
                    href="{{ route('customer.kalkulator') }}">
                    Pesan Sekarang
                </a>
            </div>
            <div class="mt-4">
                @include('partials.device-switch-footer')
            </div>
        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-[#FFFFFF] border-t border-[#E2E8F0]">
        <div class="h-16 px-2 max-w-md mx-auto grid grid-cols-5 items-center">
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                href="{{ route('customer.beranda') }}">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Beranda</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                href="{{ route('customer.mitra.index') }}">
                <span class="material-symbols-outlined text-[20px]">stars</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Clean Hero</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                href="{{ route('customer.kalkulator') }}">
                <span class="material-symbols-outlined text-[20px]">calculate</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Kalkulator</span>
            </a>
            <a aria-current="page"
                class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-[#0077CC] font-semibold"
                href="{{ route('customer.riwayat') }}">
                <span class="material-symbols-outlined text-[20px]"
                    style="font-variation-settings: 'FILL' 1;">receipt_long</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Pesanan</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                href="{{ route('customer.profil') }}">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Profil</span>
            </a>
        </div>
    </nav>

    <script>
        (function () {
            const listEl = document.getElementById('booking-list');
            const emptyStateEl = document.getElementById('empty-state');
            const emptyTitleEl = document.getElementById('empty-state-title');
            const emptyDescEl = document.getElementById('empty-state-desc');
            const errorBox = document.getElementById('history-error');
            const errorText = document.getElementById('history-error-text');
            const filterTabs = document.querySelectorAll('.filter-tab');

            let activeFilter = 'semua';

            const STATUS_BADGES = {
                menunggu_pembayaran: {
                    label: 'Menunggu Pembayaran',
                    icon: 'schedule',
                    classes: 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]',
                },
                mencari_mitra: {
                    label: 'Mencari Clean Hero',
                    icon: 'person_search',
                    classes: 'bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD]',
                },
                diterima: {
                    label: 'Clean Hero Ditemukan',
                    icon: 'how_to_reg',
                    classes: 'bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD]',
                },
                dalam_perjalanan: {
                    label: 'Dalam Perjalanan',
                    icon: 'local_shipping',
                    classes: 'bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD]',
                },
                dikerjakan: {
                    label: 'Sedang Dikerjakan',
                    icon: 'cleaning_services',
                    classes: 'bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD]',
                },
                menunggu_konfirmasi: {
                    label: 'Menunggu Konfirmasi',
                    icon: 'fact_check',
                    classes: 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]',
                },
                selesai: {
                    label: 'Selesai',
                    icon: 'check_circle',
                    classes: 'bg-[#ECFDF3] text-[#2E9E5B]',
                },
                dibatalkan: {
                    label: 'Dibatalkan',
                    icon: 'cancel',
                    classes: 'bg-[#FEF2F2] text-[#B42318]',
                },
            };

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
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
                return `${datePart}, ${timeStr || '10:00'} WIB`;
            }

            function getInitials(name) {
                if (!name) return 'RP';
                const parts = String(name).trim().split(/\s+/).slice(0, 2);
                return parts.map((p) => p.charAt(0).toUpperCase()).join('') || 'RP';
            }

            function getStepperIndex(status) {
                switch (status) {
                    case 'menunggu_pembayaran':
                    case 'mencari_mitra':
                        return 0;
                    case 'diterima':
                        return 1;
                    case 'dalam_perjalanan':
                        return 2;
                    case 'dikerjakan':
                        return 3;
                    case 'menunggu_konfirmasi':
                        return 3;
                    case 'selesai':
                        return 4;
                    default:
                        return 0;
                }
            }

            function buildStepperHtml(status) {
                const steps = [
                    'Clean Hero Ditemukan',
                    'Menuju Lokasi',
                    'Pembersihan Dimulai',
                    'Selesai',
                ];
                const activeIdx = getStepperIndex(status);

                return `
                    <div class="mt-3 pt-3 border-t border-[#E2E8F0] flex flex-col">
                        ${steps.map((label, idx) => {
                            const isDone = idx < activeIdx;
                            const isActive = idx === activeIdx;
                            const hasNext = idx < steps.length - 1;
                            const lineColor = isDone ? 'bg-[#2E9E5B]' : 'bg-[#E2E8F0]';

                            let dotHtml = '<div class="w-5 h-5 rounded-full bg-[#F1F5F9] border border-[#CBD5E1] shrink-0"></div>';
                            let textClass = 'text-[13px] font-normal text-[#64748B]';

                            if (isDone) {
                                dotHtml = '<div class="w-5 h-5 rounded-full bg-[#2E9E5B] text-white flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[14px]">check</span></div>';
                                textClass = 'text-[13px] font-medium text-[#2E9E5B]';
                            } else if (isActive) {
                                dotHtml = '<div class="w-5 h-5 rounded-full bg-[#0077CC] flex items-center justify-center shrink-0 ring-4 ring-[#F0F9FF]"><span class="w-2 h-2 rounded-full bg-white"></span></div>';
                                textClass = 'text-[13px] font-semibold text-[#0077CC]';
                            }

                            return `
                                <div class="flex items-start gap-3">
                                    <div class="flex flex-col items-center">
                                        ${dotHtml}
                                        ${hasNext ? `<div class="w-0.5 h-5 ${lineColor}"></div>` : ''}
                                    </div>
                                    <div class="pt-0.5 pb-2">
                                        <span class="${textClass}">${label}</span>
                                    </div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            }

            function handleReorderClick(booking) {
                const favMitra = booking.mitra || booking.preferred_mitra || null;
                const reorderPayload = {
                    package_slug: booking.service_package?.slug || 'reguler',
                    package_name: booking.service_package?.name || 'Reguler',
                    room_count: Math.max(1, parseInt(booking.room_count, 10) || 1),
                    area_sqm: Math.max(10, parseInt(booking.area_sqm, 10) || 30),
                    addon_ids: Array.isArray(booking.addon_ids) ? booking.addon_ids : [],
                    total_price: parseInt(booking.total_price, 10) || 120000,
                    address: booking.address || '',
                    address_notes: booking.address_notes || '',
                    latitude: booking.latitude !== null && booking.latitude !== undefined ? Number(booking.latitude) : -6.2088,
                    longitude: booking.longitude !== null && booking.longitude !== undefined ? Number(booking.longitude) : 106.8456,
                    preferred_mitra_id: favMitra?.id || booking.preferred_mitra_id || null,
                    preferred_mitra_name: favMitra?.name || null,
                    scheduled_date: null,
                    scheduled_time: null,
                };

                localStorage.setItem('rapiin_reorder_draft', JSON.stringify(reorderPayload));
                localStorage.setItem('rapiin_booking_draft', JSON.stringify({
                    package_slug: reorderPayload.package_slug,
                    package_name: reorderPayload.package_name,
                    room_count: reorderPayload.room_count,
                    area_sqm: reorderPayload.area_sqm,
                    addon_ids: reorderPayload.addon_ids,
                    total_price: reorderPayload.total_price,
                }));

                window.location.href = '/customer/pesan?reorder=1';
            }

            function createCompletedCard(booking) {
                const article = document.createElement('article');
                article.className = 'booking-card bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col';

                const pkgName = booking.service_package?.name || 'Paket Reguler';
                const mitraObj = booking.mitra || booking.preferred_mitra || null;
                const mitraLabel = mitraObj?.name ? `Clean Hero: ${mitraObj.name} (Favorit)` : 'Clean Hero Terverifikasi Rapi.in';

                article.innerHTML = `
                    <div class="p-4 flex flex-col gap-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[12px] font-medium text-[#64748B] tracking-wide"></span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-semibold">
                                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                Selesai
                            </span>
                        </div>
                        <h2 class="text-[16px] leading-6 font-semibold text-[#0B3154] mt-0.5"></h2>
                        <div class="flex flex-col gap-1.5 mt-0.5 text-[#64748B]">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[17px] shrink-0">calendar_today</span>
                                <span class="text-[13px] leading-5 js-schedule"></span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[17px] shrink-0 mt-0.5">location_on</span>
                                <span class="text-[13px] leading-5 line-clamp-2 js-address"></span>
                            </div>
                        </div>
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[12px] font-medium border border-[#0077CC]/15">
                                <span class="material-symbols-outlined text-[15px] text-[#0077CC]" style="font-variation-settings: 'FILL' 1;">verified</span>
                                <span class="js-mitra-name"></span>
                            </span>
                        </div>
                    </div>
                    <div class="bg-[#F8FAFC] border-t border-[#E2E8F0] px-4 py-3 flex items-center justify-between gap-2">
                        <div class="flex flex-col">
                            <span class="text-[12px] text-[#64748B]">Total Pembayaran</span>
                            <span class="text-[16px] font-bold text-[#0B3154] tabular-nums js-total"></span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="/customer/pesanan/${booking.id}"
                                class="px-3.5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#0B3154] text-[12px] font-semibold transition-colors">
                                Foto &amp; Detail
                            </a>
                            <button type="button"
                                class="js-reorder-btn px-4 py-2.5 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[12px] font-semibold transition-colors">
                                Pesan Lagi
                            </button>
                        </div>
                    </div>
                `;

                article.querySelector('.font-mono').textContent = booking.booking_code;
                article.querySelector('h2').textContent = `${pkgName} • ${booking.room_count} Kamar • ${booking.area_sqm} m²`;
                article.querySelector('.js-schedule').textContent = formatScheduledDate(booking.scheduled_date, booking.scheduled_time);
                article.querySelector('.js-address').textContent = booking.address || '-';
                article.querySelector('.js-mitra-name').textContent = mitraLabel;
                article.querySelector('.js-total').textContent = formatRupiah(booking.total_price);

                article.querySelector('.js-reorder-btn').addEventListener('click', () => handleReorderClick(booking));

                return article;
            }

            function createOngoingCard(booking) {
                const article = document.createElement('article');
                article.className = 'booking-card bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col';

                const pkgName = booking.service_package?.name || 'Paket Reguler';
                const badge = booking.escrow_status === 'disputed'
                    ? { label: 'Mediasi Admin', icon: 'gavel', classes: 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' }
                    : (STATUS_BADGES[booking.status] || STATUS_BADGES.mencari_mitra);
                const mitraObj = booking.mitra || booking.preferred_mitra || null;
                const mitraName = mitraObj?.name || 'Mencari Clean Hero Terdekat';
                const mitraSub = booking.mitra
                    ? 'Clean Hero Terverifikasi'
                    : (booking.preferred_mitra ? 'Preferensi Clean Hero Favorit' : 'Penugasan Otomatis Rapi.in');

                const actionHref = booking.status === 'menunggu_pembayaran'
                    ? `/customer/pembayaran/${booking.id}`
                    : `/customer/pesanan/${booking.id}`;
                const actionLabel = booking.status === 'menunggu_pembayaran'
                    ? 'Lanjut Bayar'
                    : (booking.status === 'menunggu_konfirmasi' ? 'Konfirmasi & Ulas' : 'Pantau Progres');

                article.innerHTML = `
                    <div class="p-4 flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[12px] font-medium text-[#64748B] tracking-wide"></span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold ${badge.classes}">
                                <span class="material-symbols-outlined text-[14px]">${badge.icon}</span>
                                <span>${badge.label}</span>
                            </span>
                        </div>
                        <h2 class="text-[16px] leading-6 font-semibold text-[#0B3154] mt-0.5"></h2>
                        <div class="flex flex-col gap-1.5 mt-0.5 text-[#64748B]">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[17px] shrink-0">calendar_today</span>
                                <span class="text-[13px] leading-5 js-schedule"></span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[17px] shrink-0 mt-0.5">location_on</span>
                                <span class="text-[13px] leading-5 line-clamp-2 js-address"></span>
                            </div>
                        </div>
                        ${booking.status === 'dibatalkan' ? '' : buildStepperHtml(booking.status)}
                    </div>
                    <div class="bg-[#F8FAFC] border-t border-[#E2E8F0] px-4 py-3 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center font-semibold text-[13px] shrink-0 js-initials"></div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-[13px] font-semibold text-[#0B3154] truncate js-mitra-title"></span>
                                <span class="text-[12px] text-[#64748B] truncate js-mitra-sub"></span>
                            </div>
                        </div>
                        <a href="${actionHref}"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[12px] font-semibold transition-colors shrink-0">
                            ${actionLabel}
                        </a>
                    </div>
                `;

                article.querySelector('.font-mono').textContent = booking.booking_code;
                article.querySelector('h2').textContent = `${pkgName} • ${booking.room_count} Kamar • ${booking.area_sqm} m²`;
                article.querySelector('.js-schedule').textContent = formatScheduledDate(booking.scheduled_date, booking.scheduled_time);
                article.querySelector('.js-address').textContent = booking.address || '-';
                article.querySelector('.js-initials').textContent = getInitials(mitraObj?.name || 'Rapi');
                article.querySelector('.js-mitra-title').textContent = mitraName;
                article.querySelector('.js-mitra-sub').textContent = mitraSub;

                return article;
            }

            function renderBookings(bookings) {
                listEl.innerHTML = '';

                if (!Array.isArray(bookings) || bookings.length === 0) {
                    emptyStateEl.classList.remove('hidden');
                    emptyStateEl.classList.add('flex');

                    if (activeFilter === 'selesai') {
                        emptyTitleEl.textContent = 'Belum ada pesanan selesai';
                        emptyDescEl.textContent = 'Pesanan yang telah selesai dibersihkan akan muncul di sini untuk pemesanan ulang cepat.';
                    } else if (activeFilter === 'berjalan') {
                        emptyTitleEl.textContent = 'Belum ada pesanan berjalan';
                        emptyDescEl.textContent = 'Jadwalkan pembersihan ramah lingkungan untuk kamar atau rumah Anda sekarang.';
                    } else {
                        emptyTitleEl.textContent = 'Belum ada riwayat pesanan';
                        emptyDescEl.textContent = 'Anda belum memiliki pesanan kebersihan. Mulai pesan layanan pertama Anda.';
                    }
                    return;
                }

                emptyStateEl.classList.add('hidden');
                emptyStateEl.classList.remove('flex');

                bookings.forEach((booking) => {
                    const card = booking.status === 'selesai'
                        ? createCompletedCard(booking)
                        : createOngoingCard(booking);
                    listEl.appendChild(card);
                });
            }

            async function loadHistory(filter) {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                errorBox.classList.add('hidden');
                errorBox.classList.remove('flex');

                try {
                    const res = await fetch(`/api/bookings/history?status=${encodeURIComponent(filter)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                    });

                    if (res.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (!res.ok) {
                        throw new Error('Gagal memuat riwayat pesanan.');
                    }

                    const data = await res.json();
                    renderBookings(data.bookings || []);
                } catch (err) {
                    errorText.textContent = err.message || 'Gagal memuat riwayat pesanan.';
                    errorBox.classList.remove('hidden');
                    errorBox.classList.add('flex');
                    listEl.innerHTML = '';
                }
            }

            filterTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const filter = tab.getAttribute('data-filter') || 'semua';
                    activeFilter = filter;

                    filterTabs.forEach((t) => {
                        t.setAttribute('aria-selected', 'false');
                        t.className = 'filter-tab px-4 py-2 rounded-full text-[13px] font-medium transition-colors whitespace-nowrap bg-[#FFFFFF] text-[#64748B] border border-[#E2E8F0] hover:text-[#0B3154]';
                    });
                    tab.setAttribute('aria-selected', 'true');
                    tab.className = 'filter-tab px-4 py-2 rounded-full text-[13px] font-semibold transition-colors whitespace-nowrap bg-[#0077CC] text-white border border-[#0077CC]';

                    loadHistory(filter);
                });
            });

            loadHistory('semua');
        })();
    </script>
</body>

</html>
