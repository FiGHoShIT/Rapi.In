<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_tab" name="shell-type" />
    <title>Dashboard Clean Hero - Rapi.in Partner</title>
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
            overscroll-behavior: none;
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
    @include('partials.splash-screen')
    <!-- Top Header (Logo only, no back button) -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#FFFFFF] border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-16 px-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <img alt="Rapi.in" class="h-7 w-auto object-contain" src="/images/logo-rapiin.png" />
                <span class="text-[12px] font-semibold text-[#0077CC] bg-[#F0F9FF] px-2 py-0.5 rounded-full border border-[#0077CC]/15">
                    Partner
                </span>
            </div>
            <div class="flex items-center gap-1.5">
                <button aria-label="Segarkan Pesanan"
                    class="w-10 h-10 flex items-center justify-center rounded-full text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC] transition-colors"
                    id="refresh-orders-btn" type="button">
                    <span class="material-symbols-outlined text-[21px]">refresh</span>
                </button>
                <button aria-label="Profil Clean Hero"
                    class="w-9 h-9 rounded-full bg-[#0077CC] text-white flex items-center justify-center hover:bg-[#005EA3] transition-colors"
                    id="profile-trigger-btn" type="button">
                    <span class="material-symbols-outlined text-[19px]">person</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full pt-16 pb-24">
        <div class="w-full max-w-md mx-auto px-4 pt-4 pb-6 flex flex-col gap-5">
            <!-- Inline Error Alert -->
            <div class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-[13px] text-[#B42318] items-center gap-2"
                id="dashboard-error" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span id="dashboard-error-text">Terjadi kesalahan.</span>
            </div>

            <!-- Availability Toggle Card -->
            <section class="w-full bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-2.5">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col min-w-0">
                        <span class="text-[16px] font-semibold text-[#0B3154]">Status Ketersediaan Clean Hero</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#64748B]" id="status-dot"></span>
                            <span class="text-[13px] font-semibold text-[#64748B]" id="status-label">Offline</span>
                        </div>
                    </div>
                    <button aria-checked="false" aria-label="Toggle Status Ketersediaan Clean Hero"
                        class="relative inline-flex h-8 w-14 shrink-0 cursor-pointer items-center rounded-full bg-[#CBD5E1] transition-colors duration-200 focus:outline-none disabled:opacity-60"
                        id="availability-toggle" role="switch" type="button">
                        <span
                            class="inline-block h-6 w-6 transform rounded-full bg-[#FFFFFF] shadow-sm transition-transform duration-200 translate-x-1"
                            id="toggle-knob"></span>
                    </button>
                </div>
                <p class="text-[13px] leading-5 text-[#64748B]" id="status-helper">
                    Anda sedang Offline dan tidak menerima notifikasi pesanan baru.
                </p>
            </section>

            <!-- Tab Content: Orders (Incoming & Active) -->
            <div class="flex flex-col gap-4" id="orders-tab-panel">
                <div class="flex items-center justify-between">
                    <h2 class="text-[17px] font-semibold text-[#0B3154]">Pesanan Masuk &amp; Aktif</h2>
                    <span class="text-[12px] font-medium text-[#64748B] bg-[#FFFFFF] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums"
                        id="orders-count-pill">
                        0 Pesanan
                    </span>
                </div>

                <!-- Offline Notice Banner -->
                <div class="hidden rounded-xl bg-[#FFFFFF] border border-[#E2E8F0] p-5 flex-col items-center text-center gap-2"
                    id="offline-notice-box">
                    <div class="w-11 h-11 rounded-full bg-[#F1F5F9] text-[#64748B] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">notifications_off</span>
                    </div>
                    <p class="text-[14px] font-semibold text-[#0B3154]">Status Anda Sedang Offline</p>
                    <p class="text-[13px] text-[#64748B] max-w-xs">
                        Anda tidak menerima notifikasi atau daftar pesanan baru. Aktifkan toggle Online di atas untuk mulai menerima order.
                    </p>
                </div>

                <!-- Active Orders List -->
                <div class="flex flex-col gap-3" id="active-orders-list"></div>

                <!-- Incoming Orders List -->
                <div class="flex flex-col gap-3" id="incoming-orders-list"></div>

                <!-- Empty State (Online & no orders) -->
                <div class="hidden rounded-xl bg-[#FFFFFF] border border-[#E2E8F0] p-6 flex-col items-center text-center gap-2"
                    id="orders-empty-state">
                    <div class="w-11 h-11 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">assignment</span>
                    </div>
                    <p class="text-[14px] font-semibold text-[#0B3154]">Belum ada pesanan masuk</p>
                    <p class="text-[13px] text-[#64748B] max-w-xs">
                        Pesanan baru yang sesuai area layanan Anda akan muncul otomatis di sini saat status Online aktif.
                    </p>
                </div>
            </div>

            <!-- Tab Content: History (Completed Orders) -->
            <div class="hidden flex-col gap-4" id="history-tab-panel">
                <div class="flex items-center justify-between">
                    <h2 class="text-[17px] font-semibold text-[#0B3154]">Riwayat Pekerjaan Selesai</h2>
                    <span class="text-[12px] font-medium text-[#64748B] bg-[#FFFFFF] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums"
                        id="history-count-pill">
                        0 Selesai
                    </span>
                </div>
                <div class="flex flex-col gap-3" id="completed-orders-list"></div>
            </div>
        </div>
    </main>

    <!-- Profile & Logout Modal -->
    <div class="hidden fixed inset-0 z-50 bg-[#0B3154]/35 items-end sm:items-center justify-center p-4" id="profile-modal">
        <div class="w-full max-w-md bg-[#FFFFFF] border border-[#E2E8F0] rounded-2xl p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[15px] font-semibold text-[#0B3154] truncate" id="profile-name">Clean Hero</p>
                        <p class="text-[12px] text-[#64748B] truncate" id="profile-contact">-</p>
                    </div>
                </div>
                <button aria-label="Tutup"
                    class="w-9 h-9 rounded-lg hover:bg-[#F8FAFC] flex items-center justify-center text-[#64748B]"
                    id="profile-close-btn" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="rounded-xl bg-[#ECFDF3] px-4 py-3 flex items-center justify-between text-[13px]">
                <span class="text-[#0B3154] font-medium">Status Verifikasi</span>
                <span class="font-semibold text-[#2E9E5B]">Clean Hero Terverifikasi</span>
            </div>
            <button
                class="w-full h-11 rounded-xl bg-[#FEF2F2] text-[#B42318] hover:bg-[#DC2626] hover:text-white text-[14px] font-medium flex items-center justify-center gap-2 transition-colors"
                id="logout-btn" type="button">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar dari Akun</span>
            </button>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-[#FFFFFF] border-t border-[#E2E8F0]">
        <div class="max-w-md mx-auto grid grid-cols-4 items-center h-16 px-2">
            <button aria-current="page"
                class="nav-tab flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#0077CC] font-semibold"
                data-tab="orders" type="button">
                <span class="material-symbols-outlined text-[22px]">assignment</span>
                <span class="text-[12px]">Order</span>
            </button>
            <button
                class="nav-tab flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                data-tab="history" type="button">
                <span class="material-symbols-outlined text-[22px]">history</span>
                <span class="text-[12px]">Riwayat</span>
            </button>
            <a href="{{ route('mitra.pendapatan') }}"
                class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154] transition-colors">
                <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
                <span class="text-[12px]">Pendapatan</span>
            </a>
            <a href="{{ route('mitra.profil') }}"
                class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154] transition-colors"
                id="nav-profile-btn">
                <span class="material-symbols-outlined text-[22px]">person</span>
                <span class="text-[12px]">Profil</span>
            </a>
        </div>
    </nav>

    <script>
        (function () {
            const toggleBtn = document.getElementById('availability-toggle');
            const toggleKnob = document.getElementById('toggle-knob');
            const statusLabel = document.getElementById('status-label');
            const statusDot = document.getElementById('status-dot');
            const statusHelper = document.getElementById('status-helper');
            const offlineNoticeBox = document.getElementById('offline-notice-box');
            const incomingListEl = document.getElementById('incoming-orders-list');
            const activeListEl = document.getElementById('active-orders-list');
            const completedListEl = document.getElementById('completed-orders-list');
            const emptyStateEl = document.getElementById('orders-empty-state');
            const countPillEl = document.getElementById('orders-count-pill');
            const historyCountEl = document.getElementById('history-count-pill');
            const errorBox = document.getElementById('dashboard-error');
            const errorText = document.getElementById('dashboard-error-text');
            const refreshBtn = document.getElementById('refresh-orders-btn');

            let currentUser = null;
            let isOnline = false;
            let pollTimer = null;

            const STATUS_CONFIG = {
                diterima: { label: 'Diterima', bg: 'bg-[#ECFDF3] text-[#2E9E5B]', dot: 'bg-[#2E9E5B]' },
                dalam_perjalanan: { label: 'Dalam Perjalanan', bg: 'bg-[#F0F9FF] text-[#0077CC]', dot: 'bg-[#0077CC]' },
                dikerjakan: { label: 'Sedang Dikerjakan', bg: 'bg-[#FFFBEB] text-[#B45309]', dot: 'bg-[#D97706]' },
                menunggu_konfirmasi: { label: 'Menunggu Konfirmasi Pelanggan', bg: 'bg-[#FFFBEB] text-[#B45309]', dot: 'bg-[#D97706]' },
                selesai: { label: 'Selesai', bg: 'bg-[#ECFDF3] text-[#2E9E5B]', dot: 'bg-[#2E9E5B]' },
            };

            function renderCustomerRepChip(order) {
                const rep = order.customer_reputation;
                const custId = order.customer?.id || order.customer_id;
                const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                if (!custId) return '';
                let cls = 'bg-[#F0F9FF] text-[#0077CC] border-[#BAE6FD]';
                let icon = 'person_check';
                let label = rep?.reputation_label || 'Pelanggan Baru';
                if (rep?.reputation_level === 'warning') {
                    cls = 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]';
                    icon = 'warning';
                } else if (rep?.reputation_level === 'trusted') {
                    cls = 'bg-[#ECFDF3] text-[#166534] border-[#BBF7D0]';
                    icon = 'verified_user';
                }
                const ratingTxt = rep?.avg_rating ? `★ ${Number(rep.avg_rating).toFixed(1)}` : 'Baru';
                return `
                    <a href="/mitra/pelanggan/${Number(custId)}"
                       class="inline-flex items-center justify-between gap-2 px-3 py-2 rounded-lg border text-[11px] font-semibold ${cls}">
                        <span class="inline-flex items-center gap-1.5 min-w-0 truncate">
                            <span class="material-symbols-outlined text-[15px] shrink-0">${icon}</span>
                            <span class="truncate">${esc(order.customer?.name || 'Pelanggan')} · ${esc(ratingTxt)} · ${esc(label)}</span>
                        </span>
                        <span class="shrink-0 underline">Profil</span>
                    </a>
                `;
            }

            function getAuthHeaders() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) return null;
                return {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                };
            }

            function showError(msg) {
                errorText.textContent = msg;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('flex');
            }

            function clearError() {
                errorBox.classList.add('hidden');
                errorBox.classList.remove('flex');
            }

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function formatSchedule(dateStr, timeStr) {
                if (!dateStr) return '-';
                const d = new Date(`${dateStr}T00:00:00+07:00`);
                const datePart = Number.isNaN(d.getTime())
                    ? dateStr
                    : d.toLocaleDateString('id-ID', {
                        weekday: 'short',
                        day: 'numeric',
                        month: 'short',
                        timeZone: 'Asia/Jakarta',
                    });
                return `${datePart} • ${timeStr || '10:00'} WIB`;
            }

            function renderAvailabilityUI(online) {
                isOnline = Boolean(online);
                toggleBtn.setAttribute('aria-checked', String(isOnline));

                if (isOnline) {
                    toggleBtn.classList.remove('bg-[#CBD5E1]');
                    toggleBtn.classList.add('bg-[#2E9E5B]');
                    toggleKnob.classList.remove('translate-x-1');
                    toggleKnob.classList.add('translate-x-7');
                    statusLabel.textContent = 'Online';
                    statusLabel.classList.remove('text-[#64748B]');
                    statusLabel.classList.add('text-[#2E9E5B]');
                    statusDot.classList.remove('bg-[#64748B]');
                    statusDot.classList.add('bg-[#2E9E5B]');
                    statusHelper.textContent = 'Anda sedang Online dan siap menerima pesanan baru dari pelanggan.';
                    offlineNoticeBox.classList.add('hidden');
                    offlineNoticeBox.classList.remove('flex');
                } else {
                    toggleBtn.classList.remove('bg-[#2E9E5B]');
                    toggleBtn.classList.add('bg-[#CBD5E1]');
                    toggleKnob.classList.remove('translate-x-7');
                    toggleKnob.classList.add('translate-x-1');
                    statusLabel.textContent = 'Offline';
                    statusLabel.classList.remove('text-[#2E9E5B]');
                    statusLabel.classList.add('text-[#64748B]');
                    statusDot.classList.remove('bg-[#2E9E5B]');
                    statusDot.classList.add('bg-[#64748B]');
                    statusHelper.textContent = 'Anda sedang Offline dan tidak menerima notifikasi pesanan baru.';
                    offlineNoticeBox.classList.remove('hidden');
                    offlineNoticeBox.classList.add('flex');
                }
            }

            function createIncomingCard(order) {
                const card = document.createElement('article');
                card.className = 'w-full bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5';

                const isFavorite = currentUser && Number(order.preferred_mitra_id) === Number(currentUser.id);
                const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                const favTag = isFavorite
                    ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-semibold">Clean Hero Favorit</span>'
                    : '';
                const criteriaTag = order.filter_criteria_label
                    ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-[11px] font-semibold">Sesuai Kriteria: ${esc(order.filter_criteria_label)}</span>`
                    : '';
                const distTag = order.distance_km !== null && order.distance_km !== undefined
                    ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#F1F5F9] text-[#475569] text-[11px] font-semibold">${Number(order.distance_km).toFixed(1)} km</span>`
                    : '';

                card.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[12px] font-semibold">
                                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">fiber_new</span>
                                Pesanan Baru
                            </span>
                            ${favTag}
                            ${criteriaTag}
                            ${distTag}
                        </div>
                        <span class="text-[16px] font-bold text-[#0B3154] tabular-nums js-price"></span>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <h3 class="text-[15px] font-semibold text-[#0B3154] js-service"></h3>
                        <div class="flex items-center gap-2 text-[#64748B] text-[13px]">
                            <span class="material-symbols-outlined text-[16px] shrink-0">calendar_today</span>
                            <span class="js-schedule"></span>
                        </div>
                        <div class="flex items-start gap-2 text-[#64748B] text-[13px]">
                            <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">location_on</span>
                            <span class="line-clamp-2 js-address"></span>
                        </div>
                        ${renderCustomerRepChip(order)}
                    </div>
                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                        <button type="button"
                            class="js-reject-btn h-11 w-full rounded-full bg-[#F1F5F9] text-[#64748B] hover:text-[#0B3154] hover:bg-[#E2E8F0] text-[13px] font-semibold transition-colors">
                            Tolak
                        </button>
                        <button type="button"
                            class="js-accept-btn h-11 w-full rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold transition-colors">
                            Terima Order
                        </button>
                    </div>
                `;

                card.querySelector('.js-price').textContent = formatRupiah(order.total_price);
                card.querySelector('.js-service').textContent = order.service_summary || '-';
                card.querySelector('.js-schedule').textContent = formatSchedule(order.scheduled_date, order.scheduled_time);
                card.querySelector('.js-address').textContent = order.address || '-';

                card.querySelector('.js-accept-btn').addEventListener('click', () => handleAccept(order.id, card));
                card.querySelector('.js-reject-btn').addEventListener('click', () => handleReject(order.id, card));

                return card;
            }

            function createActiveCard(order) {
                const card = document.createElement('article');
                card.className = 'w-full bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3';

                const cfg = order.escrow_status === 'disputed'
                    ? { label: 'Mediasi Admin (Saldo Ditahan)', bg: 'bg-[#FEF2F2] text-[#DC2626]', dot: 'bg-[#DC2626]' }
                    : (STATUS_CONFIG[order.status] || STATUS_CONFIG.diterima);

                card.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[12px] font-semibold ${cfg.bg}">
                            <span class="w-2 h-2 rounded-full ${cfg.dot}"></span>
                            <span>${cfg.label}</span>
                        </span>
                        <span class="font-mono text-[12px] text-[#64748B] js-code"></span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="text-[15px] font-semibold text-[#0B3154] js-service"></h3>
                        <div class="flex items-center gap-2 text-[#64748B] text-[13px]">
                            <span class="material-symbols-outlined text-[16px] shrink-0">schedule</span>
                            <span class="js-schedule"></span>
                        </div>
                        <div class="flex items-start gap-2 text-[#64748B] text-[13px]">
                            <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">location_on</span>
                            <span class="line-clamp-1 js-address"></span>
                        </div>
                        ${renderCustomerRepChip(order)}
                    </div>
                    <a href="/mitra/pesanan/${order.id}"
                        class="h-11 w-full rounded-full bg-[#F0F9FF] text-[#0077CC] hover:bg-[#E0F2FE] text-[13px] font-semibold flex items-center justify-center gap-1.5 transition-colors">
                        <span>Lihat Detail &amp; Rute</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                `;

                card.querySelector('.js-code').textContent = order.booking_code || '';
                card.querySelector('.js-service').textContent = order.service_summary || '-';
                card.querySelector('.js-schedule').textContent = formatSchedule(order.scheduled_date, order.scheduled_time);
                card.querySelector('.js-address').textContent = order.address || '-';

                return card;
            }

            function renderOrders(data) {
                renderAvailabilityUI(data.is_online);

                const incoming = Array.isArray(data.incoming_orders) ? data.incoming_orders : [];
                const active = Array.isArray(data.active_orders) ? data.active_orders : [];
                const completed = Array.isArray(data.completed_orders) ? data.completed_orders : [];

                activeListEl.innerHTML = '';
                incomingListEl.innerHTML = '';
                completedListEl.innerHTML = '';

                active.forEach((order) => activeListEl.appendChild(createActiveCard(order)));
                if (isOnline) {
                    incoming.forEach((order) => incomingListEl.appendChild(createIncomingCard(order)));
                }

                const totalShown = active.length + (isOnline ? incoming.length : 0);
                countPillEl.textContent = `${totalShown} Pesanan`;

                if (isOnline && totalShown === 0) {
                    emptyStateEl.classList.remove('hidden');
                    emptyStateEl.classList.add('flex');
                } else {
                    emptyStateEl.classList.add('hidden');
                    emptyStateEl.classList.remove('flex');
                }

                historyCountEl.textContent = `${completed.length} Selesai`;
                if (completed.length === 0) {
                    completedListEl.innerHTML = '<div class="rounded-xl bg-[#FFFFFF] border border-[#E2E8F0] p-6 text-center text-[13px] text-[#64748B]">Belum ada pekerjaan selesai.</div>';
                } else {
                    completed.forEach((order) => completedListEl.appendChild(createActiveCard(order)));
                }
            }

            async function loadOrders() {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                clearError();

                try {
                    const res = await fetch('/api/mitra/orders', {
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

                    const data = await res.json();

                    if (res.status === 403) {
                        if (data.redirect_to) {
                            window.location.replace(data.redirect_to);
                            return;
                        }
                        showError(data.message || 'Akses ditolak.');
                        return;
                    }

                    if (!res.ok) {
                        throw new Error(data.message || 'Gagal memuat daftar pesanan.');
                    }

                    renderOrders(data);
                } catch (err) {
                    showError(err.message || 'Gagal memuat daftar pesanan.');
                }
            }

            async function handleAccept(orderId, cardEl) {
                const headers = getAuthHeaders();
                if (!headers) return;

                clearError();
                const btn = cardEl.querySelector('.js-accept-btn');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Memproses...';
                }

                try {
                    const res = await fetch(`/api/mitra/orders/${orderId}/accept`, {
                        method: 'POST',
                        headers,
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        showError(data.message || 'Gagal menerima pesanan.');
                        if (btn) {
                            btn.disabled = false;
                            btn.textContent = 'Terima Order';
                        }
                        return;
                    }

                    await loadOrders();
                } catch (err) {
                    showError('Gagal terhubung ke server.');
                }
            }

            async function handleReject(orderId, cardEl) {
                const headers = getAuthHeaders();
                if (!headers) return;

                clearError();
                const btn = cardEl.querySelector('.js-reject-btn');
                if (btn) btn.disabled = true;

                try {
                    const res = await fetch(`/api/mitra/orders/${orderId}/reject`, {
                        method: 'POST',
                        headers,
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        showError(data.message || 'Gagal menolak pesanan.');
                        if (btn) btn.disabled = false;
                        return;
                    }

                    await loadOrders();
                } catch (err) {
                    showError('Gagal terhubung ke server.');
                }
            }

            function getQuickCoords() {
                return new Promise((resolve) => {
                    if (!navigator.geolocation) return resolve(null);
                    navigator.geolocation.getCurrentPosition(
                        (pos) => resolve({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
                        () => resolve(null),
                        { enableHighAccuracy: false, timeout: 3000, maximumAge: 60000 }
                    );
                });
            }

            toggleBtn.addEventListener('click', async () => {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                clearError();
                const nextState = !isOnline;
                toggleBtn.disabled = true;

                try {
                    const bodyPayload = { is_online: nextState };
                    if (nextState) {
                        const coords = await getQuickCoords();
                        if (coords) {
                            bodyPayload.latitude = coords.latitude;
                            bodyPayload.longitude = coords.longitude;
                        }
                    }

                    const res = await fetch('/api/mitra/availability', {
                        method: 'PATCH',
                        headers,
                        body: JSON.stringify(bodyPayload),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        showError(data.message || 'Gagal memperbarui status ketersediaan.');
                        return;
                    }

                    renderAvailabilityUI(data.is_online);
                    await loadOrders();
                } catch (err) {
                    showError('Gagal memperbarui status ketersediaan.');
                } finally {
                    toggleBtn.disabled = false;
                }
            });

            refreshBtn.addEventListener('click', loadOrders);

            // Bottom Nav Tabs
            const navTabs = document.querySelectorAll('.nav-tab');
            const ordersPanel = document.getElementById('orders-tab-panel');
            const historyPanel = document.getElementById('history-tab-panel');
            navTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;
                    navTabs.forEach((t) => {
                        t.classList.remove('text-[#0077CC]', 'font-semibold');
                        t.classList.add('text-[#64748B]');
                    });
                    tab.classList.remove('text-[#64748B]');
                    tab.classList.add('text-[#0077CC]', 'font-semibold');

                    if (target === 'history') {
                        ordersPanel.classList.add('hidden');
                        historyPanel.classList.remove('hidden');
                        historyPanel.classList.add('flex');
                    } else {
                        historyPanel.classList.add('hidden');
                        historyPanel.classList.remove('flex');
                        ordersPanel.classList.remove('hidden');
                    }
                });
            });

            // Profile modal & logout
            const profileModal = document.getElementById('profile-modal');
            const openProfile = () => {
                profileModal.classList.remove('hidden');
                profileModal.classList.add('flex');
            };
            const closeProfile = () => {
                profileModal.classList.add('hidden');
                profileModal.classList.remove('flex');
            };
            document.getElementById('profile-trigger-btn').addEventListener('click', openProfile);
            document.getElementById('profile-close-btn').addEventListener('click', closeProfile);
            profileModal.addEventListener('click', (e) => {
                if (e.target === profileModal) closeProfile();
            });

            document.getElementById('logout-btn').addEventListener('click', async () => {
                const headers = getAuthHeaders();
                if (headers) {
                    try {
                        await fetch('/api/logout', { method: 'POST', headers });
                    } catch (e) { }
                }
                if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                window.location.replace('{{ route('login') }}');
            });

            async function initDashboard() {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const res = await fetch('/api/mitra/dashboard', {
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

                    const data = await res.json();
                    if (res.status === 403 && data.redirect_to) {
                        window.location.replace(data.redirect_to);
                        return;
                    }

                    if (data.user) {
                        currentUser = data.user;
                        document.getElementById('profile-name').textContent = data.user.name || 'Clean Hero';
                        document.getElementById('profile-contact').textContent = data.user.phone || data.user.email || '-';
                        renderAvailabilityUI(data.user.is_online);
                    }
                } catch (e) {
                    // Proceed to loadOrders
                }

                await loadOrders();

                const urlTab = new URLSearchParams(window.location.search).get('tab');
                if (urlTab === 'history') {
                    const histBtn = document.querySelector('.nav-tab[data-tab="history"]');
                    if (histBtn) histBtn.click();
                }

                pollTimer = setInterval(() => {
                    if (isOnline) loadOrders();
                }, 8000);
            }

            initDashboard();
        })();
    </script>
    @include('partials.device-switch-footer')
</body>

</html>
