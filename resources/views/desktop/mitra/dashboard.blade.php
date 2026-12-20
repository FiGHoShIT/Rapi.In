@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Dashboard Clean Hero — Rapi.in Desktop')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <!-- Top Availability & KPI Banner -->
    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 lg:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#2E9E5B]">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                <span>Clean Hero Terverifikasi Resmi</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Dashboard &amp; Pesanan Clean Hero</h1>
            <p class="text-sm text-[#64748B]">Aktifkan status Online untuk mulai menerima penawaran pekerjaan baru.</p>
        </div>

        <div class="flex items-center gap-4 p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] shrink-0">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Status Ketersediaan</p>
                <p id="avail-status-text" class="text-base font-extrabold text-[#64748B]">Offline</p>
            </div>
            <button type="button" id="toggle-online-btn"
                    class="px-5 py-2.5 rounded-xl text-xs font-bold transition-colors bg-[#0B3154] text-white hover:bg-[#0077CC]">
                Ubah ke Online
            </button>
        </div>
    </section>

    <!-- KPI Row -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-[#64748B]">Pesanan Masuk</p>
                <p class="text-3xl font-extrabold text-[#0B3154] mt-1" id="kpi-incoming">0</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">notifications_active</span>
            </div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-[#64748B]">Sedang Berjalan</p>
                <p class="text-3xl font-extrabold text-[#0B3154] mt-1" id="kpi-active">0</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">cleaning_services</span>
            </div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-[#64748B]">Pesanan Selesai</p>
                <p class="text-3xl font-extrabold text-[#2E9E5B] mt-1" id="kpi-completed">0</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">task_alt</span>
            </div>
        </div>
    </section>

    <div id="mitra-dash-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <!-- Main 2-Col Orders Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Incoming Orders -->
        <section class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0B3154]">Penawaran Pesanan Masuk</h2>
                <span class="text-xs text-[#64748B]">Auto-refresh 10 dtk</span>
            </div>
            <div id="incoming-orders-list" class="space-y-4">
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">Memuat pesanan masuk...</div>
            </div>
        </section>

        <!-- Active Orders -->
        <section class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0B3154]">Pesanan Aktif Saya</h2>
                <a href="/desktop/mitra/pendapatan" class="text-xs font-semibold text-[#0077CC] hover:underline">Lihat Pendapatan &rarr;</a>
            </div>
            <div id="active-orders-list" class="space-y-4">
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">Memuat pesanan aktif...</div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.href = '/desktop/login';
        return;
    }

    let isOnline = false;
    const statusText = document.getElementById('avail-status-text');
    const toggleBtn = document.getElementById('toggle-online-btn');
    const alertBox = document.getElementById('mitra-dash-alert');

    function showAlert(msg, type = 'success') {
        alertBox.className = 'px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    function updateAvailabilityUI(online) {
        isOnline = Boolean(online);
        statusText.textContent = isOnline ? 'Online (Siap Terima Order)' : 'Offline';
        statusText.className = 'text-base font-extrabold ' + (isOnline ? 'text-[#2E9E5B]' : 'text-[#64748B]');
        toggleBtn.textContent = isOnline ? 'Matikan (Offline)' : 'Aktifkan Online';
        toggleBtn.className = 'px-5 py-2.5 rounded-xl text-xs font-bold transition-colors ' +
            (isOnline ? 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' : 'bg-[#2E9E5B] text-white hover:bg-[#25854B]');
    }

    async function loadOrders() {
        try {
            const res = await fetch('/api/mitra/orders', { headers: window.RapiinDesktop.headers() });
            if (res.status === 403) {
                window.location.href = '/desktop/mitra/verifikasi';
                return;
            }
            const json = await res.json();
            updateAvailabilityUI(json.is_online);

            const incoming = json.incoming_orders || [];
            const active = json.active_orders || [];
            const completed = json.completed_orders || [];

            document.getElementById('kpi-incoming').textContent = incoming.length;
            document.getElementById('kpi-active').textContent = active.length;
            document.getElementById('kpi-completed').textContent = completed.length;

            const esc = window.RapiinDesktop.escapeHtml;
            function custRepRow(o) {
                const rep = o.customer_reputation;
                const cid = o.customer?.id || o.customer_id;
                if (!cid) return '';
                let cls = 'bg-[#F0F9FF] text-[#0077CC] border-[#BAE6FD]';
                if (rep?.reputation_level === 'warning') cls = 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]';
                else if (rep?.reputation_level === 'trusted') cls = 'bg-[#ECFDF3] text-[#166534] border-[#BBF7D0]';
                const ratingStr = rep?.avg_rating ? `★ ${Number(rep.avg_rating).toFixed(1)}` : 'Baru';
                const lbl = rep?.reputation_label || 'Pelanggan Baru';
                return `
                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl border text-xs font-semibold ${cls}">
                        <span class="truncate">${esc(o.customer?.name || 'Pelanggan')} · ${esc(ratingStr)} · ${esc(lbl)}</span>
                        <a href="/desktop/mitra/pelanggan/${Number(cid)}" class="shrink-0 underline">Lihat Profil</a>
                    </div>
                `;
            }

            const inEl = document.getElementById('incoming-orders-list');
            if (!isOnline) {
                inEl.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">Status Anda sedang <strong>Offline</strong>. Aktifkan Online untuk menerima penawaran pesanan.</div>';
            } else if (!incoming.length) {
                inEl.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">Belum ada pesanan masuk saat ini.</div>';
            } else {
                inEl.innerHTML = incoming.map(o => `
                    <article class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-mono text-xs font-bold text-[#0077CC]">${esc(o.booking_code)}</span>
                                    ${o.filter_criteria_label ? `<span class="px-2 py-0.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-[10px] font-bold">Sesuai Kriteria: ${esc(o.filter_criteria_label)}</span>` : ''}
                                    ${o.distance_km !== null && o.distance_km !== undefined ? `<span class="px-2 py-0.5 rounded-full bg-[#F1F5F9] text-[#475569] text-[10px] font-bold">${Number(o.distance_km).toFixed(1)} km</span>` : ''}
                                </div>
                                <h3 class="text-base font-bold text-[#0B3154] mt-0.5">${esc(o.service_package?.name || 'Layanan Cleaning')}</h3>
                                <p class="text-xs text-[#64748B]">${esc(o.scheduled_date || '-')} · ${esc(o.scheduled_time || '')} WIB</p>
                            </div>
                            <span class="text-base font-extrabold text-[#2E9E5B]">${window.RapiinDesktop.formatRupiah(o.total_price)}</span>
                        </div>
                        <p class="text-xs text-[#64748B] flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">location_on</span>
                            <span>${esc(o.address || '-')}</span>
                        </p>
                        ${custRepRow(o)}
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <button type="button" onclick="handleDecision(${Number(o.id)}, 'reject')" class="py-2.5 rounded-xl border border-[#FECACA] text-[#DC2626] text-xs font-bold hover:bg-[#FEF2F2]">Tolak</button>
                            <button type="button" onclick="handleDecision(${Number(o.id)}, 'accept')" class="py-2.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold">Terima Order</button>
                        </div>
                    </article>
                `).join('');
            }

            const actEl = document.getElementById('active-orders-list');
            if (!active.length) {
                actEl.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">Tidak ada pesanan aktif yang sedang berjalan.</div>';
            } else {
                actEl.innerHTML = active.map(o => {
                    const isDisputed = o.escrow_status === 'disputed';
                    const badgeCls = isDisputed
                        ? 'bg-[#FEF2F2] text-[#DC2626]'
                        : (o.status === 'menunggu_konfirmasi' ? 'bg-[#FFFBEB] text-[#B45309]' : 'bg-[#F0F9FF] text-[#0077CC]');
                    const badgeText = isDisputed ? 'MEDIASI ADMIN' : (o.status || '').replaceAll('_', ' ');
                    return `
                    <article class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="font-mono text-xs font-bold text-[#0077CC]">${esc(o.booking_code)}</span>
                                <h3 class="text-base font-bold text-[#0B3154] mt-0.5">${esc(o.service_package?.name || 'Layanan Cleaning')}</h3>
                                <p class="text-xs text-[#64748B]">Pelanggan: ${esc(o.customer?.name || '-')}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full ${badgeCls} text-[11px] font-bold uppercase">${esc(badgeText)}</span>
                        </div>
                        ${custRepRow(o)}
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <a href="/desktop/mitra/pesanan/${Number(o.id)}" class="py-2.5 rounded-xl border border-[#E2E8F0] text-[#0B3154] text-xs font-bold text-center hover:bg-[#F8FAFC]">Detail &amp; Rute</a>
                            <a href="/desktop/mitra/pesanan/${Number(o.id)}/progres" class="py-2.5 rounded-xl bg-[#2E9E5B] hover:bg-[#25854B] text-white text-xs font-bold text-center">Progres &amp; Foto</a>
                        </div>
                    </article>
                `;
                }).join('');
            }
        } catch {}
    }

    window.handleDecision = async (id, action) => {
        const res = await fetch(`/api/mitra/orders/${id}/${action}`, {
            method: 'POST',
            headers: window.RapiinDesktop.headers(),
        });
        const data = await res.json();
        if (res.ok) {
            showAlert(action === 'accept' ? 'Pesanan diterima! Silakan cek daftar Pesanan Aktif.' : 'Pesanan dilewati.');
            loadOrders();
        } else {
            showAlert(data.message || 'Gagal memproses pesanan.', 'error');
        }
    };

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
        const nextOnline = !isOnline;
        const payload = { is_online: nextOnline };
        if (nextOnline) {
            const coords = await getQuickCoords();
            if (coords) {
                payload.latitude = coords.latitude;
                payload.longitude = coords.longitude;
            }
        }
        const res = await fetch('/api/mitra/availability', {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify(payload),
        });
        if (res.ok) {
            await loadOrders();
        }
    });

    loadOrders();
    setInterval(loadOrders, 10000);
});
</script>
@endpush
