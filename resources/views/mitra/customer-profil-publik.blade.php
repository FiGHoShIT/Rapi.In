<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Profil &amp; Reputasi Pelanggan — Rapi.in Partner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body, h1, h2, h3, p, span:not(.material-symbols-outlined):not(.font-mono), a, button {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined', sans-serif !important;
            line-height: 1;
            user-select: none;
        }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen antialiased">
    <header class="fixed top-0 inset-x-0 z-50 bg-white border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-16 px-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1 min-w-0">
                <button type="button" onclick="if (history.length > 1) history.back(); else window.location.href='/mitra/dashboard';"
                        aria-label="Kembali"
                        class="w-10 h-10 -ml-2 shrink-0 flex items-center justify-center rounded-full text-[#0B3154] hover:bg-[#F8FAFC]">
                    <span class="material-symbols-outlined text-[22px]">arrow_back</span>
                </button>
                <h1 class="text-[16px] font-bold text-[#0B3154] truncate">Profil &amp; Reputasi Pelanggan</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full pt-20 pb-10">
        <div class="w-full max-w-md mx-auto px-4 flex flex-col gap-4">
            <div id="error-box" class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-xs text-[#B91C1C]"></div>

            <!-- Header & Safety Badge Card -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5">
                <div class="flex items-center gap-3">
                    <div id="cust-initials" class="w-12 h-12 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center font-bold text-base shrink-0">PL</div>
                    <div class="min-w-0 flex-1">
                        <h2 id="cust-name" class="text-base font-bold text-[#0B3154] truncate">Memuat...</h2>
                        <p id="cust-joined" class="text-xs text-[#64748B]">-</p>
                    </div>
                </div>

                <div id="safety-banner" class="rounded-xl p-3.5 border flex items-start gap-2.5 bg-[#F8FAFC] border-[#E2E8F0]">
                    <span id="safety-icon" class="material-symbols-outlined text-[20px] text-[#64748B] shrink-0">shield</span>
                    <div class="min-w-0">
                        <p id="safety-label" class="text-xs font-bold text-[#0B3154]">Memeriksa reputasi...</p>
                        <p id="safety-desc" class="text-[11px] text-[#64748B] mt-0.5">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] p-2.5">
                        <p class="text-[11px] text-[#64748B]">Rating</p>
                        <p id="stat-rating" class="text-sm font-extrabold text-[#0B3154] mt-0.5">-</p>
                    </div>
                    <div class="rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] p-2.5">
                        <p class="text-[11px] text-[#64748B]">Order Selesai</p>
                        <p id="stat-completed" class="text-sm font-extrabold text-[#2E9E5B] mt-0.5">0</p>
                    </div>
                    <div class="rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] p-2.5">
                        <p class="text-[11px] text-[#64748B]">Laporan Kendala</p>
                        <p id="stat-problematic" class="text-sm font-extrabold text-[#DC2626] mt-0.5">0</p>
                    </div>
                </div>
            </section>

            <!-- Distribusi Rating & Tag Perilaku -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <h3 class="text-sm font-bold text-[#0B3154]">Distribusi Rating dari Clean Hero</h3>
                <div id="rating-bars" class="flex flex-col gap-1.5"></div>
                <div id="top-tags-wrap" class="hidden pt-2 border-t border-[#F1F5F9]">
                    <p class="text-[11px] font-semibold text-[#64748B] mb-1.5">Karakteristik yang Sering Dilaporkan Clean Hero:</p>
                    <div id="top-tags-list" class="flex flex-wrap gap-1.5"></div>
                </div>
            </section>

            <!-- Ulasan dari Mitra Lain -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#0B3154]">Catatan &amp; Ulasan dari Clean Hero Lain</h3>
                    <span id="reviews-count-pill" class="text-[11px] font-semibold text-[#64748B]">0 ulasan</span>
                </div>
                <div id="reviews-list" class="flex flex-col gap-3">
                    <p class="text-xs text-[#64748B]">Memuat catatan mitra...</p>
                </div>
            </section>
            @include('partials.device-switch-footer')
        </div>
    </main>

    <script>
        (function () {
            const customerId = @json((int) $customerId);
            const token = window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token');
            if (!token) {
                window.location.replace('{{ route('login') }}');
                return;
            }
            const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');

            async function loadProfile() {
                const errBox = document.getElementById('error-box');
                try {
                    const res = await fetch(`/api/customers/${customerId}/public-profile`, {
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                    });
                    if (res.status === 401) {
                        window.location.replace('{{ route('login') }}');
                        return;
                    }
                    const data = await res.json();
                    if (!res.ok) {
                        errBox.textContent = data.message || 'Gagal memuat profil pelanggan.';
                        errBox.classList.remove('hidden');
                        return;
                    }

                    const c = data.customer;
                    const rep = data.reputation || {};
                    const reviews = data.reviews || [];

                    document.getElementById('cust-name').textContent = c.name || 'Pelanggan';
                    const custAvBox = document.getElementById('cust-initials');
                    const custAvUrl = window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(c.avatar_url || c.avatar) : '';
                    if (custAvUrl) {
                        custAvBox.innerHTML = `<img src="${esc(custAvUrl)}" alt="${esc(c.name || 'Pelanggan')}" class="w-full h-full object-cover rounded-full"/>`;
                        custAvBox.classList.add('overflow-hidden', 'border-2', 'border-[#BAE6FD]');
                    } else {
                        const parts = String(c.name || 'PL').trim().split(/\s+/);
                        custAvBox.textContent = ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
                    }
                    if (c.joined_at) {
                        const d = new Date(c.joined_at);
                        document.getElementById('cust-joined').textContent = 'Bergabung sejak ' + d.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
                    }

                    document.getElementById('stat-rating').textContent = rep.avg_rating ? `${Number(rep.avg_rating).toFixed(1)} ★` : 'Baru';
                    document.getElementById('stat-completed').textContent = `${c.completed_orders_count || 0}/${c.total_orders_count || 0}`;
                    document.getElementById('stat-problematic').textContent = String(rep.problematic_count || 0);

                    const banner = document.getElementById('safety-banner');
                    const icon = document.getElementById('safety-icon');
                    const label = document.getElementById('safety-label');
                    const desc = document.getElementById('safety-desc');

                    if (rep.reputation_level === 'warning') {
                        banner.className = 'rounded-xl p-3.5 border flex items-start gap-2.5 bg-[#FEF2F2] border-[#FECACA]';
                        icon.className = 'material-symbols-outlined text-[20px] text-[#DC2626] shrink-0';
                        icon.textContent = 'warning';
                        label.className = 'text-xs font-bold text-[#991B1B]';
                        label.textContent = rep.reputation_label || 'Perlu Perhatian (Riwayat Kendala)';
                        desc.className = 'text-[11px] text-[#7F1D1D] mt-0.5';
                        desc.textContent = `Terdapat ${rep.problematic_count || 0} catatan kendala dari Clean Hero sebelumnya dan ${c.disputed_orders_count || 0} riwayat sengketa. Harap konfirmasi detail order dengan teliti.`;
                    } else if (rep.reputation_level === 'trusted') {
                        banner.className = 'rounded-xl p-3.5 border flex items-start gap-2.5 bg-[#ECFDF3] border-[#BBF7D0]';
                        icon.className = 'material-symbols-outlined text-[20px] text-[#2E9E5B] shrink-0';
                        icon.textContent = 'verified_user';
                        label.className = 'text-xs font-bold text-[#166534]';
                        label.textContent = rep.reputation_label || 'Pelanggan Terpercaya';
                        desc.className = 'text-[11px] text-[#166534] mt-0.5';
                        desc.textContent = `Pelanggan ini dinilai kooperatif oleh ${rep.reviews_count || 0} Clean Hero Rapi.in tanpa catatan kendala.`;
                    } else {
                        banner.className = 'rounded-xl p-3.5 border flex items-start gap-2.5 bg-[#F0F9FF] border-[#BAE6FD]';
                        icon.className = 'material-symbols-outlined text-[20px] text-[#0077CC] shrink-0';
                        icon.textContent = 'person_check';
                        label.className = 'text-xs font-bold text-[#0B3154]';
                        label.textContent = rep.reputation_label || 'Pelanggan Baru';
                        desc.className = 'text-[11px] text-[#475569] mt-0.5';
                        desc.textContent = 'Belum ada riwayat penilaian dari Mitra. Berikan penilaian setelah menyelesaikan pekerjaan.';
                    }

                    // Rating bars
                    const dist = rep.rating_distribution || { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
                    const totalRev = Number(rep.reviews_count || 0);
                    document.getElementById('rating-bars').innerHTML = [5, 4, 3, 2, 1].map(star => {
                        const cnt = Number(dist[star] || 0);
                        const pct = totalRev > 0 ? Math.round((cnt / totalRev) * 100) : 0;
                        return `
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-8 font-semibold text-[#0B3154] shrink-0">${star} ★</span>
                                <div class="flex-1 h-2 rounded-full bg-[#F1F5F9] overflow-hidden">
                                    <div class="h-full rounded-full bg-[#F59E0B]" style="width:${pct}%"></div>
                                </div>
                                <span class="w-7 text-right text-[#64748B] tabular-nums">${cnt}</span>
                            </div>
                        `;
                    }).join('');

                    if (Array.isArray(rep.top_tags) && rep.top_tags.length > 0) {
                        document.getElementById('top-tags-wrap').classList.remove('hidden');
                        document.getElementById('top-tags-list').innerHTML = rep.top_tags.map(t =>
                            `<span class="px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#0B3154] text-[11px] font-medium">${esc(t)}</span>`
                        ).join('');
                    }

                    document.getElementById('reviews-count-pill').textContent = `${reviews.length} ulasan`;
                    const listEl = document.getElementById('reviews-list');
                    if (!reviews.length) {
                        listEl.innerHTML = '<p class="text-xs text-[#64748B]">Belum ada catatan dari Clean Hero untuk pelanggan ini.</p>';
                    } else {
                        listEl.innerHTML = reviews.map(r => {
                            const tagsHtml = (r.behavior_tags || []).map(tag =>
                                `<span class="px-2 py-0.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[10px] font-medium text-[#475569]">${esc(tag)}</span>`
                            ).join('');
                            const warnBadge = r.is_problematic
                                ? '<span class="px-2 py-0.5 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[10px] font-bold">Dilaporkan Bermasalah</span>'
                                : '';
                            return `
                                <article class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-[#0B3154]">${esc(r.mitra_name)}</span>
                                        <span class="text-xs font-bold text-[#B45309]">★ ${Number(r.rating)}</span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        ${warnBadge}
                                        ${tagsHtml}
                                    </div>
                                    ${r.comment ? `<p class="text-xs text-[#475569] leading-5">${esc(r.comment)}</p>` : ''}
                                    <p class="text-[10px] text-[#94A3B8]">${esc(r.service_name)}</p>
                                </article>
                            `;
                        }).join('');
                    }
                } catch {
                    errBox.textContent = 'Terjadi kesalahan jaringan saat memuat profil pelanggan.';
                    errBox.classList.remove('hidden');
                }
            }

            loadProfile();
        })();
    </script>
</body>
</html>
