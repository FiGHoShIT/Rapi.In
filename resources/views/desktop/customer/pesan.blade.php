@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Jadwal & Lokasi Pemesanan — Rapi.in Desktop')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Langkah Pemesanan</p>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Jadwal &amp; Lokasi Layanan</h1>
            <p class="text-sm text-[#64748B] mt-1">Tentukan waktu kedatangan Clean Hero dan tandai titik lokasi Anda di peta.</p>
        </div>
        <a href="/desktop/customer/kalkulator" class="text-sm font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">tune</span>
            <span>Ubah Paket / Ukuran</span>
        </a>
    </div>

    <!-- Reorder / Preferred Mitra Banner -->
    <div id="preferred-mitra-banner" class="hidden mb-6 p-4 rounded-2xl bg-[#ECFDF3] border border-[#BBF7D0] flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[#2E9E5B] text-[24px]">favorite</span>
            <div>
                <p class="text-sm font-bold text-[#0B3154]">Pesan Ulang Clean Hero Favorit: <span id="pref-mitra-name">-</span></p>
                <p class="text-xs text-[#166534]">Sistem akan memprioritaskan penugasan Clean Hero pilihan Anda.</p>
            </div>
        </div>
        <button type="button" id="clear-pref-mitra" class="text-xs font-semibold text-[#64748B] hover:text-[#DC2626]">Hapus Pilihan</button>
    </div>

    <div id="pesan-alert" class="hidden mb-6 px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <form id="desktop-booking-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Form -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Paket & Ruangan Ringkas -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">1. Detail Layanan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Paket Layanan</label>
                        <select id="book-package" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm font-medium text-[#0B3154]"></select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Jumlah Ruangan</label>
                        <input id="book-rooms" type="number" min="1" max="20" value="2" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Luas Area (m&sup2;)</label>
                        <input id="book-area" type="number" min="10" max="500" value="36" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Tanggal</label>
                        <input id="book-date" type="date" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#0B3154]"/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Jam Kedatangan Clean Hero</label>
                    <select id="book-time" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#0B3154]">
                        <option value="08:00">08:00 WIB (Pagi)</option>
                        <option value="09:00" selected>09:00 WIB (Pagi)</option>
                        <option value="11:00">11:00 WIB (Siang)</option>
                        <option value="13:00">13:00 WIB (Siang)</option>
                        <option value="15:00">15:00 WIB (Sore)</option>
                    </select>
                </div>
            </div>

            <!-- Lokasi & Peta -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0B3154]">2. Titik Lokasi &amp; Alamat</h2>
                    <button type="button" id="detect-gps-btn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F0F9FF] text-xs font-semibold text-[#0077CC]">
                        <span class="material-symbols-outlined text-[16px]">my_location</span>
                        <span>Gunakan Lokasi Saat Ini</span>
                    </button>
                </div>

                <div id="desktop-booking-map" class="w-full h-72 rounded-xl border border-[#E2E8F0] z-0"></div>
                <p class="text-[11px] text-[#64748B]">Geser penanda (pin) pada peta untuk menyesuaikan titik lokasi tepat rumah/kos Anda. Koordinat: <span id="coords-label" class="font-mono text-[#0B3154]">-6.208800, 106.845600</span></p>

                <input type="hidden" id="book-lat" value="-6.2088"/>
                <input type="hidden" id="book-lng" value="106.8456"/>

                <div>
                    <label for="book-address" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Alamat Lengkap</label>
                    <textarea id="book-address" rows="2" required placeholder="Contoh: Jl. Kemang Timur No. 42, Kos Melati Lantai 2"
                              class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"></textarea>
                </div>

                <div>
                    <label for="book-notes" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Catatan untuk Clean Hero (Opsional)</label>
                    <input id="book-notes" type="text" placeholder="Contoh: Pagar hitam, hubungi via WA saat tiba"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                </div>
            </div>

            <!-- 3. Pilih & Filter Mitra Cleaner -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-[#0B3154]">3. Pilih &amp; Filter Clean Hero (Opsional)</h2>
                        <p class="text-xs text-[#64748B] mt-0.5">Filter Clean Hero berdasarkan rating bintang minimal, atau biarkan otomatis mencarikan Clean Hero terdekat.</p>
                    </div>
                    <button type="button" id="btn-auto-mitra"
                            class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-xs font-semibold text-[#0B3154] whitespace-nowrap">
                        Otomatis (Clean Hero Terdekat)
                    </button>
                </div>

                <!-- Filter Bar -->
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative flex-1 min-w-[180px]">
                            <span class="material-symbols-outlined text-[17px] text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2">search</span>
                            <input id="picker-mitra-search" type="text" placeholder="Cari nama mitra..."
                                   class="w-full h-10 pl-9 pr-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-xs text-[#0B3154]"/>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5" id="picker-rating-pills">
                            <button type="button" data-rating="0" class="dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#0077CC] text-white whitespace-nowrap">Semua Rating</button>
                            <button type="button" data-rating="4" class="dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">★ 4.0+</button>
                            <button type="button" data-rating="4.5" class="dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">★ 4.5+</button>
                            <button type="button" data-rating="5" class="dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">★ 5.0</button>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5" id="picker-distance-pills">
                            <span class="text-[11px] font-semibold text-[#64748B] mr-1">Radius Lokasi:</span>
                            <button type="button" data-dist="0" class="dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#0B3154] text-white whitespace-nowrap">Semua Jarak</button>
                            <button type="button" data-dist="5" class="dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">&le; 5 km</button>
                            <button type="button" data-dist="10" class="dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">&le; 10 km</button>
                            <button type="button" data-dist="25" class="dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap">&le; 25 km</button>
                        </div>
                        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-[#475569] cursor-pointer">
                            <input id="picker-online-only" type="checkbox" class="rounded border-[#CBD5E1] text-[#0077CC]"/>
                            <span>Online Saja</span>
                        </label>
                    </div>
                </div>

                <!-- Live Matching Status Banner -->
                <div id="picker-status-banner" class="hidden rounded-xl border px-3.5 py-2.5 text-xs font-medium flex items-center justify-between gap-2">
                    <span id="picker-status-text">-</span>
                    <button type="button" id="picker-reset-filter-btn" class="hidden shrink-0 underline font-bold">Reset Filter</button>
                </div>

                <!-- Mitra List -->
                <div id="picker-mitra-list" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-80 overflow-y-auto pr-1">
                    <div class="col-span-full text-center py-6 text-xs text-[#64748B]">Memuat daftar Clean Hero terverifikasi...</div>
                </div>
            </div>
        </div>

        <!-- Right Sticky Summary -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24 bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
            <h2 class="text-lg font-bold text-[#0B3154] pb-3 border-b border-[#E2E8F0]">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-[#64748B]">
                    <span>Paket</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-pkg">-</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Dimensi</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-dim">-</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Pilihan Clean Hero</span>
                    <span class="font-semibold text-[#0B3154] truncate max-w-[180px]" id="sum-mitra">Otomatis (Terdekat)</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Biaya Dasar + Ruangan + Area</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-sub">Rp 0</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Add-ons</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-addon">Rp 0</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F0F9FF] border border-[#BAE6FD] flex items-center justify-between">
                <span class="text-xs font-bold text-[#0077CC]">Total Tagihan</span>
                <span class="text-2xl font-extrabold text-[#0B3154]" id="sum-total">Rp 0</span>
            </div>

            <button type="submit" id="submit-booking-btn"
                    class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                <span>Buat Pesanan &amp; Lanjut Bayar</span>
                <span class="material-symbols-outlined text-[18px]">payments</span>
            </button>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.href = '/desktop/login';
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const pkgSelect = document.getElementById('book-package');
    const roomsInput = document.getElementById('book-rooms');
    const areaInput = document.getElementById('book-area');
    const dateInput = document.getElementById('book-date');
    const timeInput = document.getElementById('book-time');
    const latInput = document.getElementById('book-lat');
    const lngInput = document.getElementById('book-lng');
    const addressInput = document.getElementById('book-address');
    const notesInput = document.getElementById('book-notes');
    const alertBox = document.getElementById('pesan-alert');

    // Default tomorrow date
    const tomorrow = new Date(Date.now() + 86400000);
    dateInput.value = tomorrow.toISOString().split('T')[0];

    let preferredMitraId = params.get('preferred_mitra_id') || '';
    let addonIds = (params.get('addon_ids') || '').split(',').filter(Boolean).map(Number);

    if (params.get('room_count')) roomsInput.value = params.get('room_count');
    if (params.get('area_sqm')) areaInput.value = params.get('area_sqm');

    // Initialize Leaflet map
    const initLat = -6.2088;
    const initLng = 106.8456;
    const map = L.map('desktop-booking-map').setView([initLat, initLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

    function setCoords(lat, lng) {
        latInput.value = Number(lat).toFixed(6);
        lngInput.value = Number(lng).toFixed(6);
        document.getElementById('coords-label').textContent = `${latInput.value}, ${lngInput.value}`;
        if (typeof loadMitraPicker === 'function') loadMitraPicker();
    }

    marker.on('dragend', () => {
        const pos = marker.getLatLng();
        setCoords(pos.lat, pos.lng);
    });
    map.on('click', (e) => {
        marker.setLatLng(e.latlng);
        setCoords(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('detect-gps-btn').addEventListener('click', () => {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition((pos) => {
            const { latitude, longitude } = pos.coords;
            map.setView([latitude, longitude], 16);
            marker.setLatLng([latitude, longitude]);
            setCoords(latitude, longitude);
        });
    });

    // Load packages
    const svcRes = await fetch('/api/services', { headers: { 'Accept': 'application/json' } });
    const svcData = await svcRes.json();
    const packages = svcData.packages || svcData.data?.packages || [];
    const targetSlug = params.get('package_slug') || params.get('package') || '';

    const esc = window.RapiinDesktop.escapeHtml;
    pkgSelect.innerHTML = packages.map(p =>
        `<option value="${esc(p.slug)}" ${p.slug === targetSlug ? 'selected' : ''}>${esc(p.name)}</option>`
    ).join('');

    // Handle reorder or preferred mitra
    const reorderFrom = params.get('reorder_from');
    if (reorderFrom) {
        try {
            const prevRes = await fetch(`/api/bookings/${reorderFrom}`, { headers: window.RapiinDesktop.headers() });
            if (prevRes.ok) {
                const prevJson = await prevRes.json();
                const b = prevJson.booking || prevJson.data || prevJson;
                if (b.service_package?.slug) pkgSelect.value = b.service_package.slug;
                if (b.room_count) roomsInput.value = b.room_count;
                if (b.area_sqm) areaInput.value = b.area_sqm;
                if (b.address) addressInput.value = b.address;
                if (b.address_notes) notesInput.value = b.address_notes;
                if (b.latitude && b.longitude) {
                    map.setView([b.latitude, b.longitude], 15);
                    marker.setLatLng([b.latitude, b.longitude]);
                    setCoords(b.latitude, b.longitude);
                }
                if (b.mitra) {
                    preferredMitraId = b.mitra.id;
                    document.getElementById('pref-mitra-name').textContent = b.mitra.name;
                    document.getElementById('preferred-mitra-banner').classList.remove('hidden');
                }
            }
        } catch {}
    } else if (preferredMitraId) {
        if (params.get('mitra_name')) {
            document.getElementById('pref-mitra-name').textContent = params.get('mitra_name');
            document.getElementById('preferred-mitra-banner').classList.remove('hidden');
        } else {
            try {
                const mRes = await fetch(`/api/mitras/${encodeURIComponent(preferredMitraId)}/public-profile`, {
                    headers: window.RapiinDesktop.headers(),
                });
                if (mRes.ok) {
                    const mJson = await mRes.json();
                    const mName = mJson.mitra?.name || `Clean Hero #${preferredMitraId}`;
                    const mRating = mJson.reputation?.avg_rating;
                    document.getElementById('pref-mitra-name').textContent = mRating
                        ? `${mName} (Rating ${Number(mRating).toFixed(1)}★)`
                        : mName;
                    document.getElementById('preferred-mitra-banner').classList.remove('hidden');
                }
            } catch {}
        }
    }

    function setPreferredMitra(id, label) {
        preferredMitraId = id ? String(id) : '';
        const sumMitra = document.getElementById('sum-mitra');
        if (preferredMitraId) {
            document.getElementById('pref-mitra-name').textContent = label || `Clean Hero #${preferredMitraId}`;
            document.getElementById('preferred-mitra-banner').classList.remove('hidden');
            if (sumMitra) sumMitra.textContent = label || `Clean Hero #${preferredMitraId}`;
        } else {
            document.getElementById('preferred-mitra-banner').classList.add('hidden');
            if (sumMitra) sumMitra.textContent = 'Otomatis (Terdekat)';
        }
        renderPickerSelection();
    }

    document.getElementById('clear-pref-mitra')?.addEventListener('click', () => setPreferredMitra('', ''));
    document.getElementById('btn-auto-mitra')?.addEventListener('click', () => setPreferredMitra('', ''));

    // Integrated Mitra Picker with Rating & Location Radius Filter
    let pickerMinRating = 0;
    let pickerMaxDist = 0;
    let pickerMitras = [];
    let pickerSearchTimer = null;

    function updatePickerSummaryLabel() {
        if (preferredMitraId) return;
        const sumMitra = document.getElementById('sum-mitra');
        if (!sumMitra) return;
        const parts = [];
        if (pickerMinRating > 0) parts.push(`Min. ★${pickerMinRating}`);
        if (pickerMaxDist > 0) parts.push(`≤${pickerMaxDist} km`);
        sumMitra.textContent = parts.length ? `Filter: ${parts.join(' · ')}` : 'Otomatis (Terdekat)';
    }

    function renderPickerSelection() {
        const listEl = document.getElementById('picker-mitra-list');
        const banner = document.getElementById('picker-status-banner');
        const bannerText = document.getElementById('picker-status-text');
        const resetBtn = document.getElementById('picker-reset-filter-btn');
        if (!listEl) return;

        const hasCriteria = pickerMinRating > 0 || pickerMaxDist > 0;
        if (!pickerMitras.length) {
            if (banner) {
                banner.className = 'rounded-xl border border-[#FECACA] bg-[#FEF2F2] text-[#991B1B] px-3.5 py-2.5 text-xs font-semibold flex items-center justify-between gap-2';
                bannerText.textContent = 'Tidak ada Clean Hero yang sesuai kriteria di dekat lokasi Anda.';
                resetBtn?.classList.remove('hidden');
            }
            listEl.innerHTML = '<div class="col-span-full text-center py-6 px-4 text-xs font-medium text-[#991B1B] bg-[#FEF2F2] rounded-xl border border-[#FECACA]">Tidak ada Clean Hero yang sesuai kriteria di dekat lokasi Anda. Silakan turunkan batas minimal rating atau perbesar radius jarak.</div>';
            return;
        }

        if (banner) {
            if (hasCriteria) {
                banner.className = 'rounded-xl border border-[#BBF7D0] bg-[#ECFDF3] text-[#166534] px-3.5 py-2.5 text-xs font-medium flex items-center justify-between gap-2';
                bannerText.textContent = `Ditemukan ${pickerMitras.length} Clean Hero sesuai kriteria di dekat lokasi Anda. Notifikasi pesanan hanya akan dikirim ke Clean Hero yang memenuhi filter ini.`;
                resetBtn?.classList.add('hidden');
            } else {
                banner.classList.add('hidden');
            }
        }

        listEl.innerHTML = pickerMitras.map((m) => {
            const isSelected = String(m.id) === String(preferredMitraId);
            const ratingTxt = m.avg_rating !== null && m.avg_rating !== undefined ? `★ ${Number(m.avg_rating).toFixed(1)}` : 'Baru';
            const distTxt = m.distance_km !== null && m.distance_km !== undefined ? ` · ${Number(m.distance_km).toFixed(1)} km` : '';
            const label = m.avg_rating !== null && m.avg_rating !== undefined ? `${m.name} (${Number(m.avg_rating).toFixed(1)}★)` : m.name;
            const initials = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
            return `
                <div class="rounded-xl border p-3.5 flex flex-col justify-between gap-3 transition-colors ${isSelected ? 'border-[#0077CC] bg-[#F0F9FF]' : 'border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white'}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            ${window.RapiinDesktop.safeMediaUrl(m.avatar_url || m.avatar)
                                ? `<img src="${esc(window.RapiinDesktop.safeMediaUrl(m.avatar_url || m.avatar))}" alt="${esc(m.name)}" class="w-9 h-9 rounded-full object-cover border border-[#BAE6FD] shrink-0"/>`
                                : `<div class="w-9 h-9 rounded-full bg-white border border-[#BAE6FD] text-[#0077CC] font-bold text-xs flex items-center justify-center shrink-0">${esc(initials)}</div>`}
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-[#0B3154] truncate">${esc(m.name)}</p>
                                <p class="text-[11px] text-[#64748B]">${Number(m.completed_orders_count)} order · ${Number(m.reviews_count)} ulasan${esc(distTxt)}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-block px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-bold">${esc(ratingTxt)}</span>
                            <p class="text-[10px] font-semibold mt-0.5 ${m.is_online ? 'text-[#2E9E5B]' : 'text-[#94A3B8]'}">${m.is_online ? '● Online' : '○ Offline'}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="/desktop/customer/mitra/${Number(m.id)}" target="_blank" rel="noopener noreferrer"
                           class="py-1.5 px-2 rounded-lg border border-[#E2E8F0] bg-white text-[#0B3154] text-[11px] font-semibold text-center hover:border-[#0077CC]">
                            Profil &amp; Foto
                        </a>
                        <button type="button" data-pick-id="${Number(m.id)}" data-pick-label="${esc(label)}"
                                class="js-pick-mitra py-1.5 px-2 rounded-lg text-[11px] font-bold text-center transition-colors ${isSelected ? 'bg-[#2E9E5B] text-white' : 'bg-[#0077CC] hover:bg-[#0062A8] text-white'}">
                            ${isSelected ? 'Terpilih ✓' : 'Pilih Clean Hero'}
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        listEl.querySelectorAll('.js-pick-mitra').forEach((btn) => {
            btn.addEventListener('click', () => {
                const pid = btn.getAttribute('data-pick-id');
                const plabel = btn.getAttribute('data-pick-label');
                if (String(pid) === String(preferredMitraId)) {
                    setPreferredMitra('', '');
                } else {
                    setPreferredMitra(pid, plabel);
                }
                updatePickerSummaryLabel();
            });
        });
    }

    async function loadMitraPicker() {
        const listEl = document.getElementById('picker-mitra-list');
        if (!listEl) return;
        const q = new URLSearchParams();
        if (pickerMinRating > 0) q.set('min_rating', String(pickerMinRating));
        if (pickerMaxDist > 0) q.set('max_distance_km', String(pickerMaxDist));
        if (latInput.value && lngInput.value) {
            q.set('lat', latInput.value);
            q.set('lng', lngInput.value);
        }
        const term = document.getElementById('picker-mitra-search')?.value.trim();
        if (term) q.set('search', term);
        if (document.getElementById('picker-online-only')?.checked) q.set('online_only', '1');
        updatePickerSummaryLabel();
        try {
            const r = await fetch(`/api/mitras?${q.toString()}`, { headers: window.RapiinDesktop.headers() });
            if (!r.ok) return;
            const d = await r.json();
            pickerMitras = d.mitras || [];
            renderPickerSelection();
        } catch {}
    }

    function resetDesktopMitraFilters() {
        pickerMinRating = 0;
        pickerMaxDist = 0;
        const sEl = document.getElementById('picker-mitra-search');
        if (sEl) sEl.value = '';
        const oEl = document.getElementById('picker-online-only');
        if (oEl) oEl.checked = false;
        document.querySelectorAll('#picker-rating-pills .dp-rf').forEach((b) => {
            const act = Number(b.dataset.rating || 0) === 0;
            b.className = act
                ? 'dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#0077CC] text-white whitespace-nowrap'
                : 'dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap';
        });
        document.querySelectorAll('#picker-distance-pills .dp-df').forEach((b) => {
            const act = Number(b.dataset.dist || 0) === 0;
            b.className = act
                ? 'dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#0B3154] text-white whitespace-nowrap'
                : 'dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap';
        });
        loadMitraPicker();
    }

    document.getElementById('picker-reset-filter-btn')?.addEventListener('click', resetDesktopMitraFilters);

    document.querySelectorAll('#picker-distance-pills .dp-df').forEach((btn) => {
        btn.addEventListener('click', () => {
            pickerMaxDist = Number(btn.dataset.dist || 0);
            document.querySelectorAll('#picker-distance-pills .dp-df').forEach((b) => {
                const act = Number(b.dataset.dist || 0) === pickerMaxDist;
                b.className = act
                    ? 'dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#0B3154] text-white whitespace-nowrap'
                    : 'dp-df px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap';
            });
            loadMitraPicker();
        });
    });

    document.querySelectorAll('#picker-rating-pills .dp-rf').forEach((btn) => {
        btn.addEventListener('click', () => {
            pickerMinRating = Number(btn.dataset.rating || 0);
            document.querySelectorAll('#picker-rating-pills .dp-rf').forEach((b) => {
                const act = Number(b.dataset.rating || 0) === pickerMinRating;
                b.className = act
                    ? 'dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#0077CC] text-white whitespace-nowrap'
                    : 'dp-rf px-3 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC] whitespace-nowrap';
            });
            loadMitraPicker();
        });
    });
    document.getElementById('picker-mitra-search')?.addEventListener('input', () => {
        clearTimeout(pickerSearchTimer);
        pickerSearchTimer = setTimeout(loadMitraPicker, 300);
    });
    document.getElementById('picker-online-only')?.addEventListener('change', loadMitraPicker);

    if (preferredMitraId) {
        const sumEl = document.getElementById('sum-mitra');
        const curName = document.getElementById('pref-mitra-name')?.textContent;
        if (sumEl && curName && curName !== '-') sumEl.textContent = curName;
    }
    loadMitraPicker();

    async function refreshEstimate() {
        const slug = pkgSelect.value;
        if (!slug) return;
        const rooms = Number(roomsInput.value || 1);
        const area = Number(areaInput.value || 20);
        const pkg = packages.find(p => p.slug === slug);
        document.getElementById('sum-pkg').textContent = pkg?.name || slug;
        document.getElementById('sum-dim').textContent = `${rooms} ruang · ${area} m²`;

        const res = await fetch('/api/services/calculate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ package_slug: slug, room_count: rooms, area_sqm: area, addon_ids: addonIds }),
        });
        const data = await res.json();
        const total = data.total_price ?? 0;
        const addonsCost = data.breakdown?.addons_cost ?? 0;
        document.getElementById('sum-sub').textContent = window.RapiinDesktop.formatRupiah(total - addonsCost);
        document.getElementById('sum-addon').textContent = window.RapiinDesktop.formatRupiah(addonsCost);
        document.getElementById('sum-total').textContent = window.RapiinDesktop.formatRupiah(total);
    }

    [pkgSelect, roomsInput, areaInput].forEach(el => el.addEventListener('change', refreshEstimate));
    await refreshEstimate();

    document.getElementById('desktop-booking-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        const btn = document.getElementById('submit-booking-btn');
        btn.disabled = true;

        try {
            const payload = {
                package_slug: pkgSelect.value,
                room_count: Number(roomsInput.value),
                area_sqm: Number(areaInput.value),
                addon_ids: addonIds,
                scheduled_date: dateInput.value,
                scheduled_time: timeInput.value,
                latitude: Number(latInput.value),
                longitude: Number(lngInput.value),
                address: addressInput.value.trim(),
                address_notes: notesInput.value.trim() || null,
                preferred_mitra_id: preferredMitraId ? Number(preferredMitraId) : null,
                min_mitra_rating: !preferredMitraId && pickerMinRating > 0 ? pickerMinRating : null,
                max_mitra_distance_km: !preferredMitraId && pickerMaxDist > 0 ? pickerMaxDist : null,
            };

            const res = await fetch('/api/bookings', {
                method: 'POST',
                headers: window.RapiinDesktop.headers(),
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                alertBox.className = 'mb-6 px-4 py-3 rounded-xl border bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C] text-sm font-medium';
                alertBox.textContent = firstErr || data.message || 'Gagal membuat pesanan.';
                alertBox.classList.remove('hidden');
                return;
            }

            const bookingId = data.booking?.id || data.data?.id || data.id;
            window.location.href = `/desktop/customer/pembayaran/${bookingId}`;
        } catch (err) {
            alertBox.className = 'mb-6 px-4 py-3 rounded-xl border bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C] text-sm font-medium';
            alertBox.textContent = 'Terjadi kesalahan jaringan.';
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
@endpush
