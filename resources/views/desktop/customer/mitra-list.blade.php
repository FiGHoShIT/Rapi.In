@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Cari & Filter Clean Hero Terverifikasi — Rapi.in Desktop')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Direktori Clean Hero Terverifikasi</p>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Pilih Clean Hero Terbaik</h1>
            <p class="text-sm text-[#64748B] mt-1">Filter berdasarkan rating minimal bintang, cek ulasan &amp; foto hasil dari pelanggan lain sebelum memesan.</p>
        </div>
        <span id="d-mitra-count" class="px-4 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-semibold text-[#0B3154]">Memuat...</span>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 flex-1 min-w-[240px]">
            <div class="relative flex-1 max-w-sm">
                <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
                <input id="d-mitra-search" type="text" placeholder="Cari nama mitra..."
                       class="w-full h-11 pl-10 pr-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#0B3154] focus:bg-white focus:border-[#0077CC]" />
            </div>

            <div class="flex items-center gap-1.5">
                <button type="button" data-rating="0" class="drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0077CC] text-white">Semua Rating</button>
                <button type="button" data-rating="4" class="drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC]">★ Minimal 4.0</button>
                <button type="button" data-rating="4.5" class="drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC]">★ Minimal 4.5</button>
                <button type="button" data-rating="5" class="drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC]">★ 5.0</button>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#475569] cursor-pointer">
            <input id="d-online-only" type="checkbox" class="rounded border-[#CBD5E1] text-[#0077CC]" />
            <span>Hanya Clean Hero Online</span>
        </label>
    </div>

    <!-- Grid -->
    <div id="d-mitra-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.replace('/desktop/login');
        return;
    }

    const esc = window.RapiinDesktop.escapeHtml;
    const grid = document.getElementById('d-mitra-grid');
    const countEl = document.getElementById('d-mitra-count');
    const searchInput = document.getElementById('d-mitra-search');
    const onlineCheck = document.getElementById('d-online-only');

    let minRating = 0;
    let timer = null;

    async function loadMitras() {
        grid.innerHTML = '<div class="col-span-full bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center text-sm text-[#64748B]">Memuat daftar mitra...</div>';
        const params = new URLSearchParams();
        if (minRating > 0) params.set('min_rating', String(minRating));
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (onlineCheck.checked) params.set('online_only', '1');

        try {
            const res = await fetch(`/api/mitras?${params.toString()}`, { headers: window.RapiinDesktop.headers() });
            if (res.status === 401) {
                if (window.RapiinAuth) window.RapiinAuth.clearSession();
                window.location.replace('/desktop/login');
                return;
            }
            const data = await res.json();
            const mitras = data.mitras || [];
            countEl.textContent = `${mitras.length} Clean Hero Terverifikasi`;

            if (!mitras.length) {
                grid.innerHTML = `<div class="col-span-full bg-[#FEF2F2] border border-[#FECACA] rounded-2xl p-10 text-center text-sm font-semibold text-[#991B1B]">${esc(data.empty_message || 'Tidak ada Clean Hero yang sesuai kriteria di dekat lokasi Anda.')}</div>`;
                return;
            }

            grid.innerHTML = mitras.map((m) => {
                const ratingText = m.avg_rating !== null ? `★ ${Number(m.avg_rating).toFixed(1)}` : 'Clean Hero Baru';
                const initials = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
                return `
                    <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex flex-col justify-between gap-4 hover:border-[#0077CC] transition-colors">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    ${window.RapiinDesktop.safeMediaUrl(m.avatar_url || m.avatar)
                                        ? `<img src="${esc(window.RapiinDesktop.safeMediaUrl(m.avatar_url || m.avatar))}" alt="${esc(m.name)}" class="w-12 h-12 rounded-full object-cover border border-[#BAE6FD] shrink-0"/>`
                                        : `<div class="w-12 h-12 rounded-full bg-[#F0F9FF] text-[#0077CC] font-bold text-base flex items-center justify-center shrink-0">${esc(initials)}</div>`}
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h2 class="text-base font-bold text-[#0B3154] truncate">${esc(m.name)}</h2>
                                            <span class="material-symbols-outlined text-[16px] text-[#2E9E5B]">verified</span>
                                        </div>
                                        <p class="text-xs text-[#64748B] mt-0.5">${Number(m.completed_orders_count)} pekerjaan selesai &middot; ${Number(m.reviews_count)} ulasan</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-block px-2.5 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-xs font-bold">${esc(ratingText)}</span>
                                    <p class="text-[11px] font-semibold mt-1 ${m.is_online ? 'text-[#2E9E5B]' : 'text-[#94A3B8]'}">${m.is_online ? '● Online' : '○ Offline'}</p>
                                </div>
                            </div>
                            ${m.latest_review?.comment
                                ? `<div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#F1F5F9] text-xs text-[#475569] leading-relaxed">"${esc(m.latest_review.comment)}"<div class="text-[11px] font-semibold text-[#0B3154] mt-1">— ${esc(m.latest_review.reviewer_name)} (${Number(m.latest_review.rating)}★)</div></div>`
                                : `<p class="text-xs text-[#94A3B8]">Belum ada ulasan tertulis. ${Number(m.photos_count)} foto hasil.</p>`
                            }
                        </div>
                        <div class="pt-3 border-t border-[#F1F5F9] grid grid-cols-2 gap-2.5">
                            <a href="/desktop/customer/mitra/${Number(m.id)}" class="py-2.5 px-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-[#0B3154] text-xs font-semibold text-center">Profil &amp; Ulasan</a>
                            <a href="/desktop/customer/pesan?preferred_mitra_id=${Number(m.id)}" class="py-2.5 px-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-semibold text-center">Pesan Clean Hero Ini</a>
                        </div>
                    </article>
                `;
            }).join('');
        } catch {
            grid.innerHTML = '<div class="col-span-full bg-white border border-[#FECACA] rounded-2xl p-8 text-center text-sm text-[#B91C1C]">Gagal memuat daftar mitra.</div>';
        }
    }

    document.querySelectorAll('.drf-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            minRating = Number(btn.dataset.rating || 0);
            document.querySelectorAll('.drf-btn').forEach((b) => {
                const active = Number(b.dataset.rating || 0) === minRating;
                b.className = active
                    ? 'drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0077CC] text-white'
                    : 'drf-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] hover:border-[#0077CC]';
            });
            loadMitras();
        });
    });

    searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(loadMitras, 300); });
    onlineCheck.addEventListener('change', loadMitras);

    loadMitras();
});
</script>
@endpush
