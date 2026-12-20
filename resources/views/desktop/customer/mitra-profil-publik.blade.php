@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Profil Publik Clean Hero & Ulasan — Rapi.in Desktop')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <a href="/desktop/customer/mitra" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#0077CC]">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        <span>Kembali ke Daftar Clean Hero</span>
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Profile Summary -->
        <aside class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
            <div class="flex items-center gap-4">
                <div id="dmp-initials" class="w-16 h-16 rounded-full bg-[#F0F9FF] text-[#0077CC] font-extrabold text-xl flex items-center justify-center shrink-0">M</div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h1 id="dmp-name" class="text-lg font-extrabold text-[#0B3154] truncate">Memuat...</h1>
                        <span class="material-symbols-outlined text-[18px] text-[#2E9E5B]">verified</span>
                    </div>
                    <p id="dmp-label" class="text-xs font-semibold text-[#2E9E5B]">Clean Hero Terverifikasi</p>
                    <p id="dmp-online" class="text-xs text-[#64748B] mt-0.5">-</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3.5">
                <div>
                    <p id="dmp-rating" class="text-lg font-extrabold text-[#B45309]">-</p>
                    <p class="text-[11px] text-[#64748B]">Rating</p>
                </div>
                <div class="border-x border-[#E2E8F0]">
                    <p id="dmp-reviews-count" class="text-lg font-extrabold text-[#0B3154]">0</p>
                    <p class="text-[11px] text-[#64748B]">Ulasan</p>
                </div>
                <div>
                    <p id="dmp-orders-count" class="text-lg font-extrabold text-[#2E9E5B]">0</p>
                    <p class="text-[11px] text-[#64748B]">Selesai</p>
                </div>
            </div>

            <div id="dmp-dist" class="space-y-2"></div>

            <a href="/desktop/customer/pesan?preferred_mitra_id={{ (int) $mitraId }}"
               class="block w-full py-3.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold text-center transition-colors">
                Pesan Layanan dengan Clean Hero Ini
            </a>
        </aside>

        <!-- Right Gallery & Reviews -->
        <div class="lg:col-span-8 space-y-6">
            <section id="dmp-photo-section" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Galeri Foto Hasil dari Pelanggan Lain</h2>
                <div id="dmp-photos" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
            </section>

            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Ulasan Pelanggan</h2>
                <div id="dmp-reviews" class="divide-y divide-[#F1F5F9]"></div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    if (!window.RapiinDesktop.getToken()) { window.location.replace('/desktop/login'); return; }
    const esc = window.RapiinDesktop.escapeHtml;
    const safeUrl = window.RapiinDesktop.safeMediaUrl;
    const mitraId = {{ (int) $mitraId }};

    try {
        const res = await fetch(`/api/mitras/${mitraId}/public-profile`, { headers: window.RapiinDesktop.headers() });
        if (!res.ok) { document.getElementById('dmp-name').textContent = 'Clean Hero tidak ditemukan'; return; }
        const data = await res.json();
        const m = data.mitra;
        const rep = data.reputation || {};
        const reviews = data.reviews || [];
        const photos = data.review_photos || [];

        document.getElementById('dmp-name').textContent = m.name || 'Clean Hero Rapi.in';
        const dmpAvatarBox = document.getElementById('dmp-initials');
        const dmpAvatarUrl = safeUrl(m.avatar_url || m.avatar);
        if (dmpAvatarUrl) {
            dmpAvatarBox.innerHTML = `<img src="${esc(dmpAvatarUrl)}" alt="${esc(m.name || 'Clean Hero')}" class="w-full h-full object-cover rounded-full"/>`;
            dmpAvatarBox.classList.add('overflow-hidden', 'border-2', 'border-[#BAE6FD]');
        } else {
            dmpAvatarBox.textContent = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
        }
        document.getElementById('dmp-label').textContent = rep.reputation_label || 'Clean Hero Terverifikasi';
        document.getElementById('dmp-online').textContent = m.is_online ? '● Online — Siap Menerima Pesanan' : '○ Offline';
        document.getElementById('dmp-rating').textContent = rep.avg_rating !== null && rep.avg_rating !== undefined ? `★ ${Number(rep.avg_rating).toFixed(1)}` : 'Baru';
        document.getElementById('dmp-reviews-count').textContent = String(rep.reviews_count || 0);
        document.getElementById('dmp-orders-count').textContent = String(m.completed_orders_count || 0);

        const totalRev = Number(rep.reviews_count || 0);
        const dist = rep.rating_distribution || { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
        document.getElementById('dmp-dist').innerHTML = [5, 4, 3, 2, 1].map((star) => {
            const cnt = Number(dist[star] || 0);
            const pct = totalRev > 0 ? Math.round((cnt / totalRev) * 100) : 0;
            return `<div class="flex items-center gap-2 text-xs"><span class="w-8 font-bold text-[#B45309]">${star}★</span><div class="flex-1 h-2 rounded-full bg-[#F1F5F9] overflow-hidden"><div class="h-full bg-[#F59E0B] rounded-full" style="width:${pct}%"></div></div><span class="w-6 text-right text-[#64748B]">${cnt}</span></div>`;
        }).join('');

        if (photos.length) {
            document.getElementById('dmp-photo-section').classList.remove('hidden');
            const pGrid = document.getElementById('dmp-photos');
            pGrid.textContent = '';
            photos.forEach((item) => {
                const url = safeUrl(item.photo_url);
                if (!url) return;
                const a = document.createElement('a');
                a.href = url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                a.className = 'aspect-square rounded-xl overflow-hidden border border-[#E2E8F0] block bg-[#F8FAFC]';
                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Foto ulasan pelanggan';
                img.className = 'w-full h-full object-cover';
                a.appendChild(img);
                pGrid.appendChild(a);
            });
        }

        const revEl = document.getElementById('dmp-reviews');
        if (!reviews.length) {
            revEl.innerHTML = '<p class="text-sm text-[#64748B] py-6 text-center">Belum ada ulasan dari pelanggan lain.</p>';
        } else {
            revEl.innerHTML = reviews.map((r) => {
                const stars = '★'.repeat(Number(r.rating || 0)) + '☆'.repeat(5 - Number(r.rating || 0));
                const url = safeUrl(r.photo_url);
                const revAv = safeUrl(r.reviewer_avatar_url);
                const revInit = String(r.reviewer_name || 'P').trim().slice(0, 1).toUpperCase();
                return `
                    <div class="py-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                ${revAv
                                    ? `<img src="${esc(revAv)}" alt="${esc(r.reviewer_name)}" class="w-8 h-8 rounded-full object-cover border border-[#E2E8F0] shrink-0"/>`
                                    : `<span class="w-8 h-8 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold flex items-center justify-center shrink-0">${esc(revInit)}</span>`}
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#0B3154] truncate">${esc(r.reviewer_name)}</p>
                                    <p class="text-xs text-[#64748B]">${esc(r.service_name)}</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-[#F59E0B] shrink-0">${stars}</span>
                        </div>
                        ${r.comment ? `<p class="text-sm text-[#334155] leading-relaxed">${esc(r.comment)}</p>` : ''}
                        ${url ? `<a href="${esc(url)}" target="_blank" rel="noopener noreferrer" class="inline-block"><img src="${esc(url)}" alt="Foto ulasan" class="w-28 h-28 object-cover rounded-xl border border-[#E2E8F0]" /></a>` : ''}
                    </div>
                `;
            }).join('');
        }
    } catch {}
});
</script>
@endpush
