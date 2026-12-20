<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Detail Pesanan Clean Hero - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link crossorigin="" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" rel="stylesheet" />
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
    <!-- Top Header -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#FFFFFF] border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-16 px-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1 min-w-0">
                <a aria-label="Kembali ke Dashboard Clean Hero"
                    class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-[#0B3154] hover:bg-[#F8FAFC] transition-colors shrink-0"
                    href="{{ route('mitra.dashboard') }}">
                    <span class="material-symbols-outlined text-[22px]">arrow_back</span>
                </a>
                <h1 class="text-[16px] font-semibold text-[#0B3154] truncate">Detail Pesanan</h1>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="font-mono text-[11px] font-medium bg-[#F1F5F9] text-[#64748B] px-2.5 py-1 rounded-full"
                    id="header-booking-code">#RPI-...</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full pt-16 pb-36">
        <div class="w-full max-w-md mx-auto px-4 pt-4 pb-4 flex flex-col gap-4">
            <!-- Inline Error -->
            <div class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-[13px] text-[#B42318] items-center gap-2"
                id="detail-error" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span id="detail-error-text">Gagal memuat detail pesanan.</span>
            </div>

            <!-- 1. Service & Schedule Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="inline-flex items-center gap-1.5 bg-[#ECFDF3] text-[#2E9E5B] px-3 py-1 rounded-full"
                        id="order-status-badge">
                        <span class="w-2 h-2 rounded-full bg-[#2E9E5B]" id="order-status-dot"></span>
                        <span class="text-[12px] font-semibold" id="order-status-text">Diterima</span>
                    </div>
                    <div class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-[#E2E8F0] text-[#64748B] px-2.5 py-1 rounded-full">
                        <span class="material-symbols-outlined text-[14px] text-[#2E9E5B]">eco</span>
                        <span class="text-[11px] font-semibold">Eco-Clean</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <span class="text-[12px] font-medium text-[#64748B]">Jenis Layanan</span>
                    <h2 class="text-[16px] leading-6 font-semibold text-[#0B3154]" id="detail-service-summary">
                        Memuat detail layanan...
                    </h2>
                </div>

                <div class="flex items-center gap-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3">
                    <div class="w-9 h-9 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0] flex items-center justify-center shrink-0 text-[#0077CC]">
                        <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-[11px] font-medium text-[#64748B]">Jadwal Layanan</span>
                        <span class="text-[13px] font-semibold text-[#0B3154] truncate" id="detail-schedule">-</span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-[#F1F5F9]">
                    <span class="text-[13px] font-medium text-[#64748B]">Total Pendapatan</span>
                    <span class="text-[18px] font-bold text-[#0077CC] tabular-nums" id="detail-total-price">Rp 0</span>
                </div>
            </section>

            <!-- 2. Address & Specific Notes Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0077CC] text-[20px]">location_on</span>
                    <h3 class="text-[15px] font-semibold text-[#0B3154]">Alamat &amp; Catatan</h3>
                </div>

                <p class="text-[14px] leading-5 text-[#0B3154]" id="detail-address">-</p>

                <div class="bg-[#F0F9FF] border border-[#0077CC]/15 rounded-lg p-3 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[#0077CC] text-[18px] mt-0.5 shrink-0">sticky_note_2</span>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="text-[11px] font-semibold text-[#0077CC]">Catatan Alamat Spesifik</span>
                        <p class="text-[13px] leading-5 text-[#0B3154]" id="detail-address-notes">-</p>
                    </div>
                </div>
            </section>

            <!-- 3. Route & Google Maps Navigation Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#0077CC] text-[20px]">route</span>
                        <h3 class="text-[15px] font-semibold text-[#0B3154]">Rute &amp; Navigasi</h3>
                    </div>
                    <button
                        class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-[#E2E8F0] text-[#64748B] px-2.5 py-1 rounded-full hover:text-[#0B3154] transition-colors"
                        id="copy-coords-btn" type="button">
                        <span class="material-symbols-outlined text-[14px]">content_copy</span>
                        <span class="font-mono text-[11px]" id="coords-label">-6.2088, 106.8456</span>
                    </button>
                </div>

                <div class="relative w-full h-44 rounded-xl overflow-hidden bg-[#F1F5F9] border border-[#E2E8F0] isolate z-0">
                    <div class="w-full h-full" id="detail-map"></div>
                </div>

                <a class="w-full h-11 rounded-full bg-[#F0F9FF] border border-[#0077CC]/20 text-[#0077CC] hover:bg-[#E0F2FE] text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors"
                    href="https://www.google.com/maps/dir/?api=1&destination=-6.2088,106.8456" id="google-maps-link"
                    rel="noopener noreferrer" target="_blank">
                    <span class="material-symbols-outlined text-[19px]">directions</span>
                    <span>Buka Rute di Google Maps</span>
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                </a>
            </section>

            <!-- 4. Customer Contact, Reputation & WhatsApp Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3 min-w-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center font-semibold text-[15px] shrink-0"
                            id="customer-initials">
                            PL
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-[11px] font-medium text-[#64748B]">Pelanggan</span>
                            <div class="flex items-center gap-1">
                                <span class="text-[15px] font-semibold text-[#0B3154] truncate" id="customer-name">-</span>
                                <span class="material-symbols-outlined text-[16px] text-[#2E9E5B]"
                                    style="font-variation-settings: 'FILL' 1;">verified</span>
                            </div>
                        </div>
                    </div>
                    <a id="customer-profile-link" href="#"
                       class="hidden shrink-0 px-3 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[11px] font-semibold border border-[#BAE6FD]">
                        Profil &amp; Rating
                    </a>
                </div>

                <div id="customer-rep-box" class="hidden rounded-lg border px-3 py-2 text-[12px] font-semibold flex items-center justify-between gap-2">
                    <span id="customer-rep-label">-</span>
                    <span id="customer-rep-rating">-</span>
                </div>

                <a class="w-full h-11 rounded-full bg-[#ECFDF3] border border-[#2E9E5B]/20 text-[#2E9E5B] hover:bg-[#DCFCE7] text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors"
                    href="https://wa.me/" id="whatsapp-link" rel="noopener noreferrer" target="_blank">
                    <span class="material-symbols-outlined text-[19px]">chat</span>
                    <span>Hubungi via WhatsApp</span>
                </a>
            </section>

            <!-- 5. Escrow Hold Notice (Menunggu Konfirmasi / Mediasi) -->
            <section id="mitra-escrow-notice" class="hidden rounded-xl border p-4 flex-col gap-1.5">
                <p id="mitra-escrow-title" class="text-[14px] font-semibold"></p>
                <p id="mitra-escrow-desc" class="text-[12px] leading-5"></p>
            </section>

            <!-- 6. Form Rating & Catatan Keamanan Pelanggan -->
            <section id="mitra-review-customer-card" class="hidden bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex-col gap-3">
                <div>
                    <h3 class="text-[15px] font-semibold text-[#0B3154]">Beri Rating &amp; Catatan Keamanan Pelanggan</h3>
                    <p class="text-[12px] text-[#64748B] mt-0.5">Penilaian Anda membantu Clean Hero lain mengenali pelanggan yang kooperatif atau perlu perhatian.</p>
                </div>
                <div id="cust-rev-err" class="hidden rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-3 py-2 text-[12px] text-[#B91C1C]"></div>
                <form id="mitra-review-customer-form" class="flex flex-col gap-3">
                    <div class="flex items-center gap-1.5" id="cust-star-wrap">
                        <button type="button" data-star="1" class="c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">star</span></button>
                        <button type="button" data-star="2" class="c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">star</span></button>
                        <button type="button" data-star="3" class="c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">star</span></button>
                        <button type="button" data-star="4" class="c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">star</span></button>
                        <button type="button" data-star="5" class="c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">star</span></button>
                        <span id="cust-star-text" class="text-xs font-bold text-[#0B3154] ml-1">5 / 5</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5" id="cust-tags-wrap">
                        <button type="button" data-tag="Ramah & Kooperatif" class="c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">Ramah &amp; Kooperatif</button>
                        <button type="button" data-tag="Alamat Akurat" class="c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">Alamat Akurat</button>
                        <button type="button" data-tag="Lokasi Aman" class="c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">Lokasi Aman</button>
                        <button type="button" data-tag="Sulit Dihubungi" class="c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">Sulit Dihubungi</button>
                        <button type="button" data-tag="Perilaku Bermasalah" class="c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">Perilaku Bermasalah</button>
                    </div>
                    <label class="flex items-center gap-2 text-[12px] font-medium text-[#991B1B] bg-[#FEF2F2] border border-[#FECACA] rounded-lg px-3 py-2 cursor-pointer">
                        <input id="cust-problematic-check" type="checkbox" class="rounded border-[#FCA5A5] text-[#DC2626]"/>
                        <span>Tandai pelanggan ini bermasalah / perlu perhatian Clean Hero lain</span>
                    </label>
                    <textarea id="cust-rev-comment" rows="2" placeholder="Catatan singkat untuk Clean Hero lain (opsional)..."
                              class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[13px] text-[#0B3154] focus:bg-white focus:border-[#0077CC] focus:outline-none"></textarea>
                    <button type="submit" id="btn-submit-cust-rev"
                            class="w-full h-11 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold transition-colors disabled:opacity-60">
                        Kirim Penilaian Pelanggan
                    </button>
                </form>
            </section>
            <section id="mitra-review-done-badge" class="hidden rounded-xl bg-[#ECFDF3] border border-[#BBF7D0] px-4 py-3 text-[12px] font-semibold text-[#166534] items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span>Anda sudah memberikan penilaian keamanan untuk pelanggan ini.</span>
            </section>
        </div>
    </main>

    <!-- Sticky Bottom Action Bar -->
    <footer class="fixed bottom-0 inset-x-0 z-40 bg-[#FFFFFF] border-t border-[#E2E8F0] pb-safe">
        <div class="w-full max-w-md mx-auto px-4 py-3 flex flex-col gap-2.5">
            <div class="flex items-center justify-between gap-1 px-1">
                <div class="flex items-center gap-1 text-[#0077CC]" id="step-1">
                    <span class="w-2 h-2 rounded-full bg-[#0077CC]"></span>
                    <span class="text-[11px] font-medium">Mulai Perjalanan</span>
                </div>
                <span class="material-symbols-outlined text-[14px] text-[#64748B]">chevron_right</span>
                <div class="flex items-center gap-1 text-[#64748B]" id="step-2">
                    <span class="w-2 h-2 rounded-full bg-[#CBD5E1]"></span>
                    <span class="text-[11px] font-medium">Mulai Bersihkan</span>
                </div>
                <span class="material-symbols-outlined text-[14px] text-[#64748B]">chevron_right</span>
                <div class="flex items-center gap-1 text-[#64748B]" id="step-3">
                    <span class="w-2 h-2 rounded-full bg-[#CBD5E1]"></span>
                    <span class="text-[11px] font-medium">Selesaikan</span>
                </div>
            </div>

            <button
                class="w-full h-12 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[14px] font-semibold flex items-center justify-center gap-2 transition-colors disabled:opacity-70"
                id="progress-action-btn" type="button">
                <span class="material-symbols-outlined text-[20px]" id="progress-btn-icon">directions_car</span>
                <span id="progress-btn-text">Mulai Perjalanan</span>
            </button>
            <a class="w-full h-10 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#0B3154] text-[13px] font-medium flex items-center justify-center gap-1.5 transition-colors"
                href="{{ route('mitra.pesanan.progres', ['booking' => $orderId]) }}" id="open-evidence-link">
                <span class="material-symbols-outlined text-[18px] text-[#0077CC]">photo_camera</span>
                <span>Progres &amp; Unggah Bukti Foto</span>
            </a>
        </div>
    </footer>

    <script crossorigin="" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const orderId = @json($orderId);
            const errorBox = document.getElementById('detail-error');
            const errorText = document.getElementById('detail-error-text');
            const actionBtn = document.getElementById('progress-action-btn');
            const btnText = document.getElementById('progress-btn-text');
            const btnIcon = document.getElementById('progress-btn-icon');
            const copyBtn = document.getElementById('copy-coords-btn');
            const coordsLabel = document.getElementById('coords-label');

            let currentOrder = null;
            let mapInstance = null;

            const STATUS_TRANSITIONS = {
                diterima: {
                    nextStatus: 'dalam_perjalanan',
                    btnText: 'Mulai Perjalanan',
                    btnIcon: 'directions_car',
                    badgeText: 'Diterima',
                    stepLevel: 0,
                },
                dalam_perjalanan: {
                    nextStatus: 'dikerjakan',
                    btnText: 'Mulai Bersihkan',
                    btnIcon: 'cleaning_services',
                    badgeText: 'Dalam Perjalanan',
                    stepLevel: 1,
                },
                dikerjakan: {
                    nextStatus: 'selesai',
                    btnText: 'Selesai Dikerjakan (Kirim ke Pelanggan)',
                    btnIcon: 'task_alt',
                    badgeText: 'Sedang Dikerjakan',
                    stepLevel: 2,
                },
                menunggu_konfirmasi: {
                    nextStatus: null,
                    btnText: 'Menunggu Konfirmasi Pelanggan',
                    btnIcon: 'hourglass_top',
                    badgeText: 'Menunggu Konfirmasi',
                    stepLevel: 3,
                },
                selesai: {
                    nextStatus: null,
                    btnText: 'Pesanan Selesai',
                    btnIcon: 'check_circle',
                    badgeText: 'Selesai',
                    stepLevel: 3,
                },
            };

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
                        year: 'numeric',
                        timeZone: 'Asia/Jakarta',
                    });
                return `${datePart} • ${timeStr || '10:00'} WIB`;
            }

            function getInitials(name) {
                if (!name) return 'PL';
                const parts = String(name).trim().split(/\s+/).slice(0, 2);
                return parts.map((p) => p.charAt(0).toUpperCase()).join('') || 'PL';
            }

            function renderMap(lat, lng) {
                if (typeof L === 'undefined') return;
                if (mapInstance) {
                    mapInstance.setView([lat, lng], 15);
                    return;
                }
                mapInstance = L.map('detail-map', {
                    zoomControl: true,
                    attributionControl: false,
                }).setView([lat, lng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                }).addTo(mapInstance);

                L.marker([lat, lng]).addTo(mapInstance);
            }

            function renderOrderDetail(order) {
                currentOrder = order;

                document.getElementById('header-booking-code').textContent = `#${order.booking_code}`;
                document.getElementById('detail-service-summary').textContent = order.service_summary || '-';
                document.getElementById('detail-schedule').textContent = formatSchedule(order.scheduled_date, order.scheduled_time);
                document.getElementById('detail-total-price').textContent = formatRupiah(order.total_price);
                document.getElementById('detail-address').textContent = order.address || '-';
                document.getElementById('detail-address-notes').textContent = order.address_notes || '-';

                const lat = Number(order.latitude ?? -6.2088);
                const lng = Number(order.longitude ?? 106.8456);
                coordsLabel.textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                renderMap(lat, lng);

                const mapsLink = document.getElementById('google-maps-link');
                mapsLink.href = order.google_maps_url || `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;

                const customerName = order.customer?.name || 'Pelanggan';
                const custAvBox = document.getElementById('customer-initials');
                const custAvUrl = window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(order.customer_avatar_url || order.customer?.avatar_url || order.customer?.avatar) : '';
                if (custAvUrl) {
                    custAvBox.innerHTML = `<img src="${escapeHtml(custAvUrl)}" alt="${escapeHtml(customerName)}" class="w-full h-full object-cover rounded-full"/>`;
                    custAvBox.classList.add('overflow-hidden');
                } else {
                    custAvBox.textContent = getInitials(customerName);
                }
                document.getElementById('customer-name').textContent = customerName;

                const custId = order.customer?.id || order.customer_id;
                const custProfLink = document.getElementById('customer-profile-link');
                if (custId && custProfLink) {
                    custProfLink.href = `/mitra/pelanggan/${custId}`;
                    custProfLink.classList.remove('hidden');
                }

                const rep = order.customer_reputation;
                const repBox = document.getElementById('customer-rep-box');
                if (rep && repBox) {
                    repBox.classList.remove('hidden');
                    const lvl = rep.reputation_level;
                    repBox.className = 'rounded-lg border px-3 py-2 text-[12px] font-semibold flex items-center justify-between gap-2 ' + (
                        lvl === 'warning'
                            ? 'bg-[#FEF2F2] border-[#FECACA] text-[#DC2626]'
                            : (lvl === 'trusted' ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]' : 'bg-[#F0F9FF] border-[#BAE6FD] text-[#0077CC]')
                    );
                    document.getElementById('customer-rep-label').textContent = rep.reputation_label || 'Pelanggan Baru';
                    document.getElementById('customer-rep-rating').textContent = rep.avg_rating ? `★ ${Number(rep.avg_rating).toFixed(1)} (${rep.reviews_count})` : 'Belum ada rating';
                }

                const escrowNotice = document.getElementById('mitra-escrow-notice');
                if (order.escrow_status === 'disputed') {
                    escrowNotice.className = 'rounded-xl border border-[#FECACA] bg-[#FEF2F2] p-4 flex flex-col gap-1.5 text-[#991B1B]';
                    document.getElementById('mitra-escrow-title').textContent = 'Saldo Ditahan — Sedang Dimediasi Admin';
                    document.getElementById('mitra-escrow-desc').textContent = 'Pelanggan mengajukan kendala. Admin akan menghubungi Anda via WhatsApp untuk meminta penjelasan sebelum meneruskan saldo.';
                } else if (order.status === 'menunggu_konfirmasi') {
                    escrowNotice.className = 'rounded-xl border border-[#FDE68A] bg-[#FFFBEB] p-4 flex flex-col gap-1.5 text-[#92400E]';
                    document.getElementById('mitra-escrow-title').textContent = 'Saldo Aman di Admin (Menunggu Konfirmasi Pelanggan)';
                    document.getElementById('mitra-escrow-desc').textContent = 'Saldo bagian Anda (85%) akan cair otomatis setelah pelanggan mengonfirmasi selesai & memberi rating, atau otomatis dalam 24 jam tanpa kendala.';
                } else {
                    escrowNotice.classList.add('hidden');
                }

                const canRateCust = (order.status === 'menunggu_konfirmasi' || order.status === 'selesai');
                const reviewCard = document.getElementById('mitra-review-customer-card');
                const doneBadge = document.getElementById('mitra-review-done-badge');
                if (canRateCust && !order.mitra_has_reviewed_customer) {
                    reviewCard.classList.remove('hidden');
                    reviewCard.classList.add('flex');
                    doneBadge.classList.add('hidden');
                } else if (canRateCust && order.mitra_has_reviewed_customer) {
                    reviewCard.classList.add('hidden');
                    doneBadge.classList.remove('hidden');
                    doneBadge.classList.add('flex');
                }

                const waLink = document.getElementById('whatsapp-link');
                waLink.href = order.wa_link || 'https://wa.me/';

                const cfg = STATUS_TRANSITIONS[order.status] || {
                    nextStatus: null,
                    btnText: 'Menunggu Penugasan',
                    btnIcon: 'hourglass_top',
                    badgeText: order.status || 'Menunggu',
                    stepLevel: 0,
                };

                document.getElementById('order-status-text').textContent = cfg.badgeText;
                btnText.textContent = cfg.btnText;
                btnIcon.textContent = cfg.btnIcon;

                const steps = [
                    document.getElementById('step-1'),
                    document.getElementById('step-2'),
                    document.getElementById('step-3'),
                ];
                steps.forEach((el, idx) => {
                    if (!el) return;
                    const dot = el.querySelector('span');
                    if (idx <= cfg.stepLevel) {
                        el.classList.remove('text-[#64748B]');
                        el.classList.add('text-[#0077CC]');
                        if (dot) {
                            dot.classList.remove('bg-[#CBD5E1]');
                            dot.classList.add('bg-[#0077CC]');
                        }
                    } else {
                        el.classList.remove('text-[#0077CC]');
                        el.classList.add('text-[#64748B]');
                        if (dot) {
                            dot.classList.remove('bg-[#0077CC]');
                            dot.classList.add('bg-[#CBD5E1]');
                        }
                    }
                });

                if (!cfg.nextStatus) {
                    actionBtn.disabled = true;
                    actionBtn.classList.remove('bg-[#0077CC]', 'hover:bg-[#005EA3]', 'text-white');
                    actionBtn.classList.add('bg-[#ECFDF3]', 'text-[#2E9E5B]');
                } else {
                    actionBtn.disabled = false;
                    actionBtn.classList.add('bg-[#0077CC]', 'hover:bg-[#005EA3]', 'text-white');
                    actionBtn.classList.remove('bg-[#ECFDF3]', 'text-[#2E9E5B]');
                }
            }

            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    if (!currentOrder) return;
                    const lat = Number(currentOrder.latitude ?? -6.2088);
                    const lng = Number(currentOrder.longitude ?? 106.8456);
                    const text = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(text).catch(() => { });
                    }
                    coordsLabel.textContent = 'Tersalin!';
                    setTimeout(() => {
                        coordsLabel.textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                    }, 1500);
                });
            }

            actionBtn.addEventListener('click', async () => {
                if (!currentOrder) return;
                const cfg = STATUS_TRANSITIONS[currentOrder.status];
                if (!cfg || !cfg.nextStatus) return;

                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                clearError();
                actionBtn.disabled = true;
                btnText.textContent = 'Memperbarui...';

                try {
                    const res = await fetch(`/api/mitra/orders/${orderId}/status`, {
                        method: 'PATCH',
                        headers,
                        body: JSON.stringify({ status: cfg.nextStatus }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        showError(data.message || 'Gagal memperbarui status pesanan.');
                        renderOrderDetail(currentOrder);
                        return;
                    }

                    renderOrderDetail(data.order || data.booking);
                } catch (err) {
                    showError('Gagal terhubung ke server.');
                    renderOrderDetail(currentOrder);
                }
            });

            async function loadOrderDetail() {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const res = await fetch(`/api/mitra/orders/${orderId}`, {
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

                    if (!res.ok) {
                        showError(data.message || 'Detail pesanan tidak dapat diakses.');
                        return;
                    }

                    renderOrderDetail(data.order || data.booking);
                } catch (err) {
                    showError('Gagal memuat detail pesanan.');
                }
            }

            // Customer Review Form Logic
            let custStarVal = 5;
            const selectedTags = new Set();

            function updateCustStars(val) {
                custStarVal = val;
                document.querySelectorAll('#cust-star-wrap .c-star').forEach((btn) => {
                    const s = Number(btn.dataset.star);
                    btn.className = s <= val
                        ? 'c-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center'
                        : 'c-star w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white text-[#CBD5E1] flex items-center justify-center';
                });
                const txt = document.getElementById('cust-star-text');
                if (txt) txt.textContent = `${val} / 5`;
            }

            document.querySelectorAll('#cust-star-wrap .c-star').forEach((btn) => {
                btn.addEventListener('click', () => updateCustStars(Number(btn.dataset.star)));
            });

            document.querySelectorAll('#cust-tags-wrap .c-tag').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const tag = btn.dataset.tag;
                    if (selectedTags.has(tag)) {
                        selectedTags.delete(tag);
                        btn.className = 'c-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]';
                    } else {
                        selectedTags.add(tag);
                        btn.className = 'c-tag px-2.5 py-1 rounded-full border border-[#0077CC] bg-[#F0F9FF] text-[11px] font-semibold text-[#0077CC]';
                    }
                });
            });

            document.getElementById('mitra-review-customer-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('cust-rev-err');
                errEl.classList.add('hidden');
                const headers = getAuthHeaders();
                if (!headers) return;
                const btn = document.getElementById('btn-submit-cust-rev');
                btn.disabled = true;
                try {
                    const res = await fetch(`/api/mitra/orders/${orderId}/review-customer`, {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({
                            rating: custStarVal,
                            comment: document.getElementById('cust-rev-comment').value.trim() || null,
                            behavior_tags: Array.from(selectedTags),
                            is_problematic: document.getElementById('cust-problematic-check').checked,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        errEl.textContent = data.message || 'Gagal menyimpan penilaian pelanggan.';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    await loadOrderDetail();
                } catch {
                    errEl.textContent = 'Terjadi kesalahan jaringan.';
                    errEl.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                }
            });

            loadOrderDetail();
        })();
    </script>
</body>

</html>
