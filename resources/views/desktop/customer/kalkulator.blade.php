@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Kalkulator Estimasi Harga — Rapi.in Desktop')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10">
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Estimasi Biaya Transparan</p>
        <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Kalkulator Estimasi Harga</h1>
        <p class="text-sm text-[#64748B] mt-1">Atur paket layanan, jumlah ruangan, dan luas area untuk melihat perkiraan total biaya secara real-time.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Configurator -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <h2 class="text-base font-bold text-[#0B3154]">1. Pilih Paket Layanan</h2>
                <select id="calc-package"
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm font-medium text-[#0B3154] focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15">
                    <option value="">Memuat daftar paket...</option>
                </select>
                <p id="calc-package-desc" class="text-xs text-[#64748B]"></p>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-6">
                <h2 class="text-base font-bold text-[#0B3154]">2. Ukuran &amp; Jumlah Ruangan</h2>

                <!-- Room Count Stepper -->
                <div class="flex items-center justify-between p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div>
                        <p class="text-sm font-bold text-[#0B3154]">Jumlah Ruangan</p>
                        <p class="text-xs text-[#64748B]">Kamar tidur, ruang tamu, atau ruang kerja</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" id="room-minus" class="w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] font-bold text-[#0B3154]">-</button>
                        <span id="room-display" class="w-8 text-center font-bold text-[#0B3154] text-base">2</span>
                        <button type="button" id="room-plus" class="w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] font-bold text-[#0B3154]">+</button>
                    </div>
                </div>

                <!-- Area Sqm Slider -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-[#0B3154]">Luas Area Estimasi</p>
                            <p class="text-xs text-[#64748B]">Geser slider sesuai perkiraan luas area (m&sup2;)</p>
                        </div>
                        <span class="px-3 py-1 rounded-lg bg-[#F0F9FF] text-[#0077CC] font-bold text-sm" id="area-display">36 m&sup2;</span>
                    </div>
                    <input id="calc-area" type="range" min="10" max="250" step="2" value="36"
                           class="w-full accent-[#0077CC] cursor-pointer"/>
                    <div class="flex justify-between text-[11px] text-[#64748B]">
                        <span>10 m&sup2; (Kamar Kos)</span>
                        <span>100 m&sup2; (Rumah Standar)</span>
                        <span>250 m&sup2; (Rumah Besar)</span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">3. Layanan Tambahan (Add-on)</h2>
                <div id="addons-list" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <p class="text-xs text-[#64748B] col-span-full">Memuat add-on...</p>
                </div>
            </div>
        </div>

        <!-- Right Sticky Summary -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24 bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Ringkasan Estimasi</p>
                    <h2 class="text-lg font-bold text-[#0B3154]" id="summary-pkg-name">-</h2>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold">Eco Certified</span>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-[#64748B]">
                    <span>Biaya Dasar Paket</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-base">Rp 0</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Biaya Ruangan (<span id="sum-rooms">2</span> ruang)</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-room-cost">Rp 0</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Biaya Luas Area (<span id="sum-area">36</span> m&sup2;)</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-area-cost">Rp 0</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Layanan Tambahan</span>
                    <span class="font-semibold text-[#0B3154]" id="sum-addons-cost">Rp 0</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F0F9FF] border border-[#BAE6FD] flex items-center justify-between">
                <div>
                    <p class="text-xs text-[#0077CC] font-semibold">Estimasi Total Biaya</p>
                    <p class="text-[11px] text-[#64748B]" id="sum-duration">Estimasi durasi ~90 menit</p>
                </div>
                <span class="text-2xl font-extrabold text-[#0B3154]" id="sum-total">Rp 0</span>
            </div>

            <button type="button" id="proceed-booking-btn"
                    class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                <span>Lanjut ke Jadwal &amp; Lokasi</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const pkgSelect = document.getElementById('calc-package');
    const pkgDesc = document.getElementById('calc-package-desc');
    const roomDisplay = document.getElementById('room-display');
    const areaInput = document.getElementById('calc-area');
    const areaDisplay = document.getElementById('area-display');
    const addonsList = document.getElementById('addons-list');

    let packages = [];
    let addons = [];
    let roomCount = 2;

    const params = new URLSearchParams(window.location.search);
    const initialSlug = params.get('package') || params.get('package_slug') || '';

    async function loadCatalog() {
        const res = await fetch('/api/services', { headers: { 'Accept': 'application/json' } });
        const payload = await res.json();
        packages = payload.packages || payload.data?.packages || [];
        addons = payload.addons || payload.data?.addons || [];

        const esc = window.RapiinDesktop.escapeHtml;
        pkgSelect.innerHTML = packages.map(p =>
            `<option value="${esc(p.slug)}" ${p.slug === initialSlug ? 'selected' : ''}>${esc(p.name)} (Mulai ${window.RapiinDesktop.formatRupiah(p.base_price)})</option>`
        ).join('');

        if (addons.length === 0) {
            addonsList.innerHTML = '<p class="text-xs text-[#64748B] col-span-full">Tidak ada layanan tambahan tersedia.</p>';
        } else {
            addonsList.innerHTML = addons.map(a => `
                <label class="cursor-pointer p-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#0077CC] flex items-start gap-3 transition-colors">
                    <input type="checkbox" class="addon-check mt-0.5 rounded border-[#CBD5E1] text-[#0077CC] focus:ring-[#0077CC]" value="${Number(a.id)}"/>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#0B3154]">${esc(a.name)}</p>
                        <p class="text-[11px] font-semibold text-[#0077CC] mt-0.5">+${window.RapiinDesktop.formatRupiah(a.price)}</p>
                    </div>
                </label>
            `).join('');
            document.querySelectorAll('.addon-check').forEach(cb => cb.addEventListener('change', recalculate));
        }

        await recalculate();
    }

    async function recalculate() {
        const slug = pkgSelect.value;
        if (!slug) return;
        const pkg = packages.find(p => p.slug === slug);
        if (pkg) {
            pkgDesc.textContent = pkg.description || '';
            document.getElementById('summary-pkg-name').textContent = pkg.name;
        }

        const areaSqm = Number(areaInput.value || 36);
        const addonIds = Array.from(document.querySelectorAll('.addon-check:checked')).map(el => Number(el.value));

        roomDisplay.textContent = roomCount;
        areaDisplay.textContent = areaSqm + ' m²';
        document.getElementById('sum-rooms').textContent = roomCount;
        document.getElementById('sum-area').textContent = areaSqm;

        try {
            const res = await fetch('/api/services/calculate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    package_slug: slug,
                    room_count: roomCount,
                    area_sqm: areaSqm,
                    addon_ids: addonIds,
                }),
            });
            const data = await res.json();
            const breakdown = data.breakdown || data.data?.breakdown || data;

            document.getElementById('sum-base').textContent = window.RapiinDesktop.formatRupiah(breakdown.base_price ?? pkg?.base_price ?? 0);
            document.getElementById('sum-room-cost').textContent = window.RapiinDesktop.formatRupiah(breakdown.room_cost ?? 0);
            document.getElementById('sum-area-cost').textContent = window.RapiinDesktop.formatRupiah(breakdown.area_cost ?? 0);
            document.getElementById('sum-addons-cost').textContent = window.RapiinDesktop.formatRupiah(breakdown.addons_cost ?? 0);
            document.getElementById('sum-total').textContent = window.RapiinDesktop.formatRupiah(data.total_price ?? breakdown.total_price ?? 0);
            const dur = data.estimated_duration_minutes ?? pkg?.duration_minutes ?? 90;
            document.getElementById('sum-duration').textContent = `Estimasi durasi ~${dur} menit`;
        } catch (err) {
            console.error(err);
        }
    }

    document.getElementById('room-minus').addEventListener('click', () => {
        if (roomCount > 1) { roomCount--; recalculate(); }
    });
    document.getElementById('room-plus').addEventListener('click', () => {
        if (roomCount < 20) { roomCount++; recalculate(); }
    });
    areaInput.addEventListener('input', () => {
        areaDisplay.textContent = areaInput.value + ' m²';
    });
    areaInput.addEventListener('change', recalculate);
    pkgSelect.addEventListener('change', recalculate);

    document.getElementById('proceed-booking-btn').addEventListener('click', () => {
        const slug = pkgSelect.value;
        const addonIds = Array.from(document.querySelectorAll('.addon-check:checked')).map(el => el.value).join(',');
        const q = new URLSearchParams({
            package_slug: slug,
            room_count: String(roomCount),
            area_sqm: String(areaInput.value),
        });
        if (addonIds) q.set('addon_ids', addonIds);
        window.location.href = '/desktop/customer/pesan?' + q.toString();
    });

    await loadCatalog();
});
</script>
@endpush
