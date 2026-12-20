@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Detail Pesanan & Rute Clean Hero — Rapi.in Desktop')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="/desktop/mitra/dashboard" class="text-xs font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1 mb-2">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>Kembali ke Dashboard Clean Hero</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#0B3154]" id="order-title">Detail Pesanan</h1>
            <p class="text-xs font-mono text-[#64748B]" id="order-code">-</p>
        </div>
        <span id="order-status" class="px-4 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold uppercase">-</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Map & Address -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
                <div id="mitra-order-map" class="w-full h-72 z-0"></div>
                <div class="p-6 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-base font-bold text-[#0B3154]">Lokasi Pelanggan</h2>
                        <a id="gmaps-link" href="#" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0077CC] text-white text-xs font-semibold">
                            <span class="material-symbols-outlined text-[16px]">near_me</span>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>
                    <p id="order-address" class="text-sm text-[#0B3154] font-medium">-</p>
                    <p id="order-notes" class="text-xs text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3">Tidak ada catatan akses.</p>
                </div>
            </div>
        </div>

        <!-- Right Controls & Contact -->
        <aside class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-[#0B3154]">Kontak &amp; Reputasi Pelanggan</h2>
                    <a id="d-cust-profile-link" href="#" class="hidden text-xs font-bold text-[#0077CC] hover:underline">Lihat Profil &amp; Rating →</a>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-[#0B3154]" id="cust-name">-</p>
                        <p class="text-xs text-[#64748B]" id="cust-phone">-</p>
                    </div>
                    <a id="wa-link" href="#" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 rounded-xl bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">chat</span>
                        <span>Hubungi WA</span>
                    </a>
                </div>
                <div id="d-cust-rep-banner" class="hidden rounded-xl border px-3.5 py-2.5 text-xs font-semibold flex items-center justify-between">
                    <span id="d-cust-rep-label">-</span>
                    <span id="d-cust-rep-score">-</span>
                </div>
            </div>

            <div id="d-mitra-escrow-notice" class="hidden rounded-2xl border p-5 space-y-1">
                <p id="d-mitra-escrow-title" class="text-sm font-bold"></p>
                <p id="d-mitra-escrow-desc" class="text-xs leading-relaxed"></p>
            </div>

            <div id="d-mitra-review-cust-card" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B3154]">Beri Rating &amp; Catatan Pelanggan</h2>
                    <p class="text-xs text-[#64748B] mt-0.5">Bantu Clean Hero lain mengetahui apakah pelanggan kooperatif atau bermasalah.</p>
                </div>
                <div id="d-cust-rev-err" class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-3 py-2 text-xs text-[#B91C1C]"></div>
                <form id="d-mitra-review-cust-form" class="space-y-3">
                    <div class="flex items-center gap-1.5" id="d-cstar-wrap">
                        @for($s = 1; $s <= 5; $s++)
                        <button type="button" data-star="{{ $s }}" class="dc-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center"><span class="material-symbols-outlined text-[20px] material-symbols-filled">star</span></button>
                        @endfor
                        <span id="d-cstar-text" class="text-xs font-bold text-[#0B3154] ml-1">5 / 5</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5" id="d-ctag-wrap">
                        @foreach(['Ramah & Kooperatif', 'Alamat Akurat', 'Lokasi Aman', 'Sulit Dihubungi', 'Perilaku Bermasalah'] as $tg)
                        <button type="button" data-tag="{{ $tg }}" class="dc-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]">{{ $tg }}</button>
                        @endforeach
                    </div>
                    <label class="flex items-center gap-2 text-xs font-medium text-[#991B1B] bg-[#FEF2F2] border border-[#FECACA] rounded-xl px-3 py-2 cursor-pointer">
                        <input id="d-cust-problematic" type="checkbox" class="rounded border-[#FCA5A5] text-[#DC2626]"/>
                        <span>Tandai pelanggan ini bermasalah / perlu perhatian</span>
                    </label>
                    <textarea id="d-cust-rev-comment" rows="2" placeholder="Catatan singkat mengenai pelanggan (opsional)..."
                              class="w-full px-3.5 py-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-xs text-[#0B3154]"></textarea>
                    <button type="submit" id="d-btn-submit-cust-rev" class="w-full py-2.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold">
                        Kirim Penilaian Pelanggan
                    </button>
                </form>
            </div>
            <div id="d-mitra-review-done" class="hidden rounded-2xl bg-[#ECFDF3] border border-[#BBF7D0] px-4 py-3 text-xs font-bold text-[#166534]">
                Penilaian keamanan pelanggan untuk pesanan ini sudah tersimpan.
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Aksi Status Pesanan</h2>
                <div class="space-y-3">
                    <button type="button" id="btn-enroute"
                            class="w-full py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold">
                        Mulai Perjalanan ke Lokasi
                    </button>
                    <a href="/desktop/mitra/pesanan/{{ $orderId }}/progres"
                       class="block w-full py-3 rounded-xl bg-[#2E9E5B] hover:bg-[#25854B] text-white text-xs font-bold text-center">
                        Kelola Progres &amp; Bukti Foto
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.href = '/desktop/login';
        return;
    }

    const orderId = {{ (int) $orderId }};
    const res = await fetch(`/api/mitra/orders/${orderId}`, { headers: window.RapiinDesktop.headers() });
    if (!res.ok) return;
    const json = await res.json();
    const o = json.order || json.data || json;

    document.getElementById('order-title').textContent = o.service_package?.name || 'Detail Pesanan';
    document.getElementById('order-code').textContent = o.booking_code;
    document.getElementById('order-status').textContent = (o.status || '').replaceAll('_', ' ');
    document.getElementById('order-address').textContent = o.address || '-';
    if (o.address_notes) document.getElementById('order-notes').textContent = 'Catatan Akses: ' + o.address_notes;

    document.getElementById('cust-name').textContent = o.customer?.name || '-';
    document.getElementById('cust-phone').textContent = o.customer?.phone || '-';
    if (o.customer?.phone) {
        const clean = o.customer.phone.replace(/^0/, '62').replace(/\D/g, '');
        document.getElementById('wa-link').href = `https://wa.me/${clean}`;
    }
    const cid = o.customer?.id || o.customer_id;
    if (cid) {
        const pLink = document.getElementById('d-cust-profile-link');
        pLink.href = `/desktop/mitra/pelanggan/${cid}`;
        pLink.classList.remove('hidden');
    }
    if (o.customer_reputation) {
        const rep = o.customer_reputation;
        const b = document.getElementById('d-cust-rep-banner');
        b.className = 'rounded-xl border px-3.5 py-2.5 text-xs font-semibold flex items-center justify-between ' + (
            rep.reputation_level === 'warning'
                ? 'bg-[#FEF2F2] border-[#FECACA] text-[#DC2626]'
                : (rep.reputation_level === 'trusted' ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]' : 'bg-[#F0F9FF] border-[#BAE6FD] text-[#0077CC]')
        );
        document.getElementById('d-cust-rep-label').textContent = rep.reputation_label || 'Pelanggan Baru';
        document.getElementById('d-cust-rep-score').textContent = rep.avg_rating ? `★ ${Number(rep.avg_rating).toFixed(1)} (${rep.reviews_count})` : 'Baru';
    }
    const escNotice = document.getElementById('d-mitra-escrow-notice');
    if (o.escrow_status === 'disputed') {
        escNotice.className = 'rounded-2xl border border-[#FECACA] bg-[#FEF2F2] p-5 space-y-1 text-[#991B1B]';
        document.getElementById('d-mitra-escrow-title').textContent = 'Saldo Ditahan — Sedang Dimediasi Admin';
        document.getElementById('d-mitra-escrow-desc').textContent = 'Pelanggan melaporkan kendala. Admin akan menghubungi Anda via WhatsApp untuk meminta penjelasan sebelum saldo diteruskan.';
    } else if (o.status === 'menunggu_konfirmasi') {
        escNotice.className = 'rounded-2xl border border-[#FDE68A] bg-[#FFFBEB] p-5 space-y-1 text-[#92400E]';
        document.getElementById('d-mitra-escrow-title').textContent = 'Saldo Ditahan Aman di Admin';
        document.getElementById('d-mitra-escrow-desc').textContent = 'Menunggu konfirmasi & rating pelanggan. Saldo otomatis cair ke dompet Clean Hero setelah dikonfirmasi atau dalam 24 jam tanpa kendala.';
    }
    if (o.status === 'menunggu_konfirmasi' || o.status === 'selesai') {
        if (o.mitra_has_reviewed_customer) {
            document.getElementById('d-mitra-review-done').classList.remove('hidden');
        } else {
            document.getElementById('d-mitra-review-cust-card').classList.remove('hidden');
        }
    }

    let dCustStar = 5;
    const dTags = new Set();
    document.querySelectorAll('#d-cstar-wrap .dc-star').forEach(btn => {
        btn.addEventListener('click', () => {
            dCustStar = Number(btn.dataset.star);
            document.querySelectorAll('#d-cstar-wrap .dc-star').forEach(b => {
                const s = Number(b.dataset.star);
                b.className = s <= dCustStar
                    ? 'dc-star w-9 h-9 rounded-lg border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center'
                    : 'dc-star w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white text-[#CBD5E1] flex items-center justify-center';
            });
            document.getElementById('d-cstar-text').textContent = `${dCustStar} / 5`;
        });
    });
    document.querySelectorAll('#d-ctag-wrap .dc-tag').forEach(btn => {
        btn.addEventListener('click', () => {
            const tg = btn.dataset.tag;
            if (dTags.has(tg)) {
                dTags.delete(tg);
                btn.className = 'dc-tag px-2.5 py-1 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-medium text-[#475569]';
            } else {
                dTags.add(tg);
                btn.className = 'dc-tag px-2.5 py-1 rounded-full border border-[#0077CC] bg-[#F0F9FF] text-[11px] font-semibold text-[#0077CC]';
            }
        });
    });
    document.getElementById('d-mitra-review-cust-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('d-cust-rev-err');
        errBox.classList.add('hidden');
        const btn = document.getElementById('d-btn-submit-cust-rev');
        btn.disabled = true;
        try {
            const r = await fetch(`/api/mitra/orders/${orderId}/review-customer`, {
                method: 'POST',
                headers: window.RapiinDesktop.headers(),
                body: JSON.stringify({
                    rating: dCustStar,
                    comment: document.getElementById('d-cust-rev-comment').value.trim() || null,
                    behavior_tags: Array.from(dTags),
                    is_problematic: document.getElementById('d-cust-problematic').checked,
                }),
            });
            const d = await r.json();
            if (!r.ok) {
                errBox.textContent = d.message || 'Gagal menyimpan penilaian.';
                errBox.classList.remove('hidden');
                return;
            }
            document.getElementById('d-mitra-review-cust-card').classList.add('hidden');
            document.getElementById('d-mitra-review-done').classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });

    const lat = Number(o.latitude || -6.2088);
    const lng = Number(o.longitude || 106.8456);
    document.getElementById('gmaps-link').href = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;

    const map = L.map('mitra-order-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
    L.marker([lat, lng]).addTo(map);

    document.getElementById('btn-enroute').addEventListener('click', async () => {
        const r = await fetch(`/api/mitra/orders/${orderId}/status`, {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({ status: 'dalam_perjalanan' }),
        });
        if (r.ok) {
            document.getElementById('order-status').textContent = 'dalam perjalanan';
            window.location.href = `/desktop/mitra/pesanan/${orderId}/progres`;
        }
    });
});
</script>
@endpush
