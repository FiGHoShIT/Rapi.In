@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Profil & Reputasi Pelanggan — Rapi.in Desktop')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div>
        <button type="button" onclick="if (history.length > 1) history.back(); else window.location.href='/desktop/mitra/dashboard';"
                class="text-xs font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1 mb-2">
            <span class="material-symbols-outlined text-[15px]">arrow_back</span>
            <span>Kembali</span>
        </button>
        <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Profil &amp; Reputasi Pelanggan</h1>
        <p class="text-sm text-[#64748B] mt-1">Lihat riwayat rating dan catatan keamanan dari Clean Hero lain agar Anda merasa aman menerima pesanan.</p>
    </div>

    <div id="desk-cust-err" class="hidden px-4 py-3 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-sm text-[#B91C1C]"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <aside class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <div class="flex items-center gap-3.5">
                    <div id="d-cust-initials" class="w-14 h-14 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center font-bold text-lg shrink-0">PL</div>
                    <div class="min-w-0">
                        <h2 id="d-cust-name" class="text-lg font-bold text-[#0B3154] truncate">Memuat...</h2>
                        <p id="d-cust-joined" class="text-xs text-[#64748B]">-</p>
                    </div>
                </div>

                <div id="d-safety-banner" class="rounded-xl p-4 border bg-[#F8FAFC] border-[#E2E8F0] flex items-start gap-3">
                    <span id="d-safety-icon" class="material-symbols-outlined text-[22px] text-[#64748B]">shield</span>
                    <div>
                        <p id="d-safety-label" class="text-sm font-bold text-[#0B3154]">Memeriksa reputasi...</p>
                        <p id="d-safety-desc" class="text-xs text-[#64748B] mt-1 leading-relaxed">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <p class="text-[11px] text-[#64748B]">Rating</p>
                        <p id="d-stat-rating" class="text-lg font-extrabold text-[#0B3154] mt-0.5">-</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <p class="text-[11px] text-[#64748B]">Selesai</p>
                        <p id="d-stat-completed" class="text-lg font-extrabold text-[#2E9E5B] mt-0.5">0</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <p class="text-[11px] text-[#64748B]">Kendala</p>
                        <p id="d-stat-problematic" class="text-lg font-extrabold text-[#DC2626] mt-0.5">0</p>
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-[#F1F5F9]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Distribusi Rating</p>
                    <div id="d-rating-bars" class="space-y-1.5"></div>
                </div>

                <div id="d-tags-wrap" class="hidden pt-2 border-t border-[#F1F5F9]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Tag Perilaku Pelanggan</p>
                    <div id="d-tags-list" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>
        </aside>

        <section class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0B3154]">Catatan &amp; Ulasan dari Clean Hero Lain</h2>
                <span id="d-reviews-count" class="text-xs font-semibold text-[#64748B]">0 ulasan</span>
            </div>
            <div id="d-reviews-list" class="space-y-3">
                <p class="text-sm text-[#64748B]">Memuat ulasan mitra...</p>
            </div>
        </section>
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

    const customerId = {{ (int) $customerId }};
    const esc = window.RapiinDesktop.escapeHtml;
    const errBox = document.getElementById('desk-cust-err');

    try {
        const res = await fetch(`/api/customers/${customerId}/public-profile`, {
            headers: window.RapiinDesktop.headers(),
        });
        const data = await res.json();
        if (!res.ok) {
            errBox.textContent = data.message || 'Gagal memuat profil pelanggan.';
            errBox.classList.remove('hidden');
            return;
        }

        const c = data.customer;
        const rep = data.reputation || {};
        const reviews = data.reviews || [];

        document.getElementById('d-cust-name').textContent = c.name || 'Pelanggan';
        const dCustAvBox = document.getElementById('d-cust-initials');
        const dCustAvUrl = window.RapiinDesktop.safeMediaUrl(c.avatar_url || c.avatar);
        if (dCustAvUrl) {
            dCustAvBox.innerHTML = `<img src="${esc(dCustAvUrl)}" alt="${esc(c.name || 'Pelanggan')}" class="w-full h-full object-cover rounded-full"/>`;
            dCustAvBox.classList.add('overflow-hidden', 'border-2', 'border-[#BAE6FD]');
        } else {
            const parts = String(c.name || 'PL').trim().split(/\s+/);
            dCustAvBox.textContent = ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
        }
        if (c.joined_at) {
            document.getElementById('d-cust-joined').textContent = 'Bergabung sejak ' + new Date(c.joined_at).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        }

        document.getElementById('d-stat-rating').textContent = rep.avg_rating ? `${Number(rep.avg_rating).toFixed(1)} ★` : 'Baru';
        document.getElementById('d-stat-completed').textContent = `${c.completed_orders_count || 0}/${c.total_orders_count || 0}`;
        document.getElementById('d-stat-problematic').textContent = String(rep.problematic_count || 0);

        const banner = document.getElementById('d-safety-banner');
        const icon = document.getElementById('d-safety-icon');
        const label = document.getElementById('d-safety-label');
        const desc = document.getElementById('d-safety-desc');

        if (rep.reputation_level === 'warning') {
            banner.className = 'rounded-xl p-4 border bg-[#FEF2F2] border-[#FECACA] flex items-start gap-3';
            icon.className = 'material-symbols-outlined text-[22px] text-[#DC2626]';
            icon.textContent = 'warning';
            label.className = 'text-sm font-bold text-[#991B1B]';
            label.textContent = rep.reputation_label || 'Perlu Perhatian (Riwayat Kendala)';
            desc.className = 'text-xs text-[#7F1D1D] mt-1 leading-relaxed';
            desc.textContent = `Terdapat ${rep.problematic_count || 0} laporan kendala dari Clean Hero sebelumnya dan ${c.disputed_orders_count || 0} riwayat sengketa.`;
        } else if (rep.reputation_level === 'trusted') {
            banner.className = 'rounded-xl p-4 border bg-[#ECFDF3] border-[#BBF7D0] flex items-start gap-3';
            icon.className = 'material-symbols-outlined text-[22px] text-[#2E9E5B]';
            icon.textContent = 'verified_user';
            label.className = 'text-sm font-bold text-[#166534]';
            label.textContent = rep.reputation_label || 'Pelanggan Terpercaya';
            desc.className = 'text-xs text-[#166534] mt-1 leading-relaxed';
            desc.textContent = `Dinilai baik dan kooperatif oleh ${rep.reviews_count || 0} Clean Hero Rapi.in tanpa laporan kendala.`;
        } else {
            banner.className = 'rounded-xl p-4 border bg-[#F0F9FF] border-[#BAE6FD] flex items-start gap-3';
            icon.className = 'material-symbols-outlined text-[22px] text-[#0077CC]';
            icon.textContent = 'person_check';
            label.className = 'text-sm font-bold text-[#0B3154]';
            label.textContent = rep.reputation_label || 'Pelanggan Baru';
            desc.className = 'text-xs text-[#475569] mt-1 leading-relaxed';
            desc.textContent = 'Belum ada riwayat ulasan dari Clean Hero lain.';
        }

        const dist = rep.rating_distribution || {};
        const total = Number(rep.reviews_count || 0);
        document.getElementById('d-rating-bars').innerHTML = [5, 4, 3, 2, 1].map(s => {
            const cnt = Number(dist[s] || 0);
            const pct = total > 0 ? Math.round((cnt / total) * 100) : 0;
            return `
                <div class="flex items-center gap-2 text-xs">
                    <span class="w-8 font-bold text-[#0B3154]">${s} ★</span>
                    <div class="flex-1 h-2 rounded-full bg-[#F1F5F9] overflow-hidden"><div class="h-full bg-[#F59E0B] rounded-full" style="width:${pct}%"></div></div>
                    <span class="w-7 text-right text-[#64748B]">${cnt}</span>
                </div>
            `;
        }).join('');

        if (Array.isArray(rep.top_tags) && rep.top_tags.length) {
            document.getElementById('d-tags-wrap').classList.remove('hidden');
            document.getElementById('d-tags-list').innerHTML = rep.top_tags.map(t =>
                `<span class="px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#0B3154] text-xs font-medium">${esc(t)}</span>`
            ).join('');
        }

        document.getElementById('d-reviews-count').textContent = `${reviews.length} ulasan`;
        const listEl = document.getElementById('d-reviews-list');
        if (!reviews.length) {
            listEl.innerHTML = '<div class="p-8 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-center text-sm text-[#64748B]">Belum ada catatan dari Clean Hero untuk pelanggan ini.</div>';
        } else {
            listEl.innerHTML = reviews.map(r => {
                const warn = r.is_problematic
                    ? '<span class="px-2 py-0.5 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[11px] font-bold">Dilaporkan Bermasalah</span>'
                    : '';
                const tags = (r.behavior_tags || []).map(t =>
                    `<span class="px-2.5 py-0.5 rounded-full bg-white border border-[#E2E8F0] text-[11px] text-[#475569]">${esc(t)}</span>`
                ).join('');
                return `
                    <article class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-[#0B3154]">${esc(r.mitra_name)}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-xs font-bold">★ ${Number(r.rating)} / 5</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">${warn}${tags}</div>
                        ${r.comment ? `<p class="text-sm text-[#475569] leading-relaxed">${esc(r.comment)}</p>` : ''}
                        <p class="text-xs text-[#94A3B8]">${esc(r.service_name)}</p>
                    </article>
                `;
            }).join('');
        }
    } catch {
        errBox.textContent = 'Terjadi kesalahan jaringan.';
        errBox.classList.remove('hidden');
    }
});
</script>
@endpush
