<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <title>Profil Clean Hero &amp; Ulasan - Rapi.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/rapiin-auth.js"></script>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .material-symbols-outlined { font-family: 'Material Symbols Outlined', sans-serif !important; }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen flex flex-col">
    <header class="fixed top-0 inset-x-0 z-50 bg-white border-b border-[#E2E8F0] pt-safe">
        <div class="h-14 max-w-md mx-auto px-4 flex items-center justify-between">
            <button type="button" onclick="history.back()" class="w-10 h-10 -ml-2 rounded-full flex items-center justify-center text-[#0B3154] hover:bg-[#F1F5F9]" aria-label="Kembali">
                <span class="material-symbols-outlined text-[22px]">arrow_back</span>
            </button>
            <h1 class="text-[16px] font-bold text-[#0B3154]">Profil Clean Hero</h1>
            <div class="w-10"></div>
        </div>
    </header>

    <main class="flex-1 w-full pt-16 pb-24 px-4 pb-safe">
        <div class="max-w-md mx-auto space-y-4">
            <!-- Profile Header -->
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                <div class="flex items-center gap-3.5">
                    <div id="mp-initials" class="w-14 h-14 rounded-full bg-[#F0F9FF] text-[#0077CC] font-extrabold text-lg flex items-center justify-center shrink-0">M</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <h2 id="mp-name" class="text-base font-bold text-[#0B3154] truncate">Memuat...</h2>
                            <span class="material-symbols-outlined text-[18px] text-[#2E9E5B]">verified</span>
                        </div>
                        <p id="mp-badge" class="text-xs font-semibold text-[#2E9E5B]">Clean Hero Terverifikasi KTP &amp; SKCK</p>
                        <p id="mp-online" class="text-[11px] text-[#64748B] mt-0.5">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3">
                    <div>
                        <p id="mp-rating" class="text-base font-extrabold text-[#B45309]">-</p>
                        <p class="text-[11px] text-[#64748B]">Rating</p>
                    </div>
                    <div class="border-x border-[#E2E8F0]">
                        <p id="mp-reviews-count" class="text-base font-extrabold text-[#0B3154]">0</p>
                        <p class="text-[11px] text-[#64748B]">Ulasan</p>
                    </div>
                    <div>
                        <p id="mp-orders-count" class="text-base font-extrabold text-[#2E9E5B]">0</p>
                        <p class="text-[11px] text-[#64748B]">Selesai</p>
                    </div>
                </div>

                <div id="mp-dist" class="space-y-1.5"></div>
            </section>

            <!-- Photo Gallery from Customers -->
            <section id="mp-photo-section" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-4 space-y-3">
                <h3 class="text-sm font-bold text-[#0B3154]">Foto Hasil dari Pelanggan Lain</h3>
                <div id="mp-photos" class="grid grid-cols-3 gap-2"></div>
            </section>

            <!-- Reviews List -->
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-4 space-y-3">
                <h3 class="text-sm font-bold text-[#0B3154]">Ulasan Pelanggan</h3>
                <div id="mp-reviews" class="divide-y divide-[#F1F5F9]"></div>
            </section>
            @include('partials.device-switch-footer')
        </div>
    </main>

    <footer class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#E2E8F0] px-4 py-3 pb-safe">
        <div class="max-w-md mx-auto">
            <a id="mp-book-btn" href="/customer/pesan?preferred_mitra_id={{ (int) $mitraId }}"
               class="w-full h-12 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-sm font-semibold flex items-center justify-center gap-2">
                <span>Pesan Layanan dengan Clean Hero Ini</span>
            </a>
        </div>
    </footer>

    <script>
    (async function () {
        const token = window.RapiinAuth ? window.RapiinAuth.getToken() : '';
        if (!token) { window.location.replace('{{ route('login') }}'); return; }
        const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
        const safeUrl = (u) => window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(u) : '';
        const mitraId = {{ (int) $mitraId }};

        try {
            const res = await fetch(`/api/mitras/${mitraId}/public-profile`, {
                headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` },
            });
            if (res.status === 401) { window.location.replace('{{ route('login') }}'); return; }
            if (!res.ok) {
                document.getElementById('mp-name').textContent = 'Clean Hero tidak ditemukan';
                return;
            }
            const data = await res.json();
            const m = data.mitra;
            const rep = data.reputation || {};
            const reviews = data.reviews || [];
            const photos = data.review_photos || [];

            document.getElementById('mp-name').textContent = m.name || 'Clean Hero Rapi.in';
            const mpAvatarBox = document.getElementById('mp-initials');
            const mpAvatarUrl = safeUrl(m.avatar_url || m.avatar);
            if (mpAvatarUrl) {
                mpAvatarBox.innerHTML = `<img src="${esc(mpAvatarUrl)}" alt="${esc(m.name || 'Clean Hero')}" class="w-full h-full object-cover rounded-full"/>`;
                mpAvatarBox.classList.add('overflow-hidden', 'border-2', 'border-[#BAE6FD]');
            } else {
                mpAvatarBox.textContent = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
            }
            document.getElementById('mp-badge').textContent = rep.reputation_label || 'Clean Hero Terverifikasi';
            document.getElementById('mp-online').textContent = m.is_online ? '● Sedang Online & Siap Menerima Order' : '○ Sedang Offline';
            document.getElementById('mp-rating').textContent = rep.avg_rating !== null && rep.avg_rating !== undefined ? `★ ${Number(rep.avg_rating).toFixed(1)}` : 'Baru';
            document.getElementById('mp-reviews-count').textContent = String(rep.reviews_count || 0);
            document.getElementById('mp-orders-count').textContent = String(m.completed_orders_count || 0);

            const totalRev = Number(rep.reviews_count || 0);
            const dist = rep.rating_distribution || { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
            document.getElementById('mp-dist').innerHTML = [5, 4, 3, 2, 1].map((star) => {
                const cnt = Number(dist[star] || 0);
                const pct = totalRev > 0 ? Math.round((cnt / totalRev) * 100) : 0;
                return `<div class="flex items-center gap-2 text-[11px]"><span class="w-7 font-semibold text-[#B45309]">${star}★</span><div class="flex-1 h-2 rounded-full bg-[#F1F5F9] overflow-hidden"><div class="h-full bg-[#F59E0B] rounded-full" style="width:${pct}%"></div></div><span class="w-6 text-right text-[#64748B]">${cnt}</span></div>`;
            }).join('');

            if (photos.length) {
                document.getElementById('mp-photo-section').classList.remove('hidden');
                const pGrid = document.getElementById('mp-photos');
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
                    img.alt = 'Foto hasil pembersihan';
                    img.className = 'w-full h-full object-cover';
                    a.appendChild(img);
                    pGrid.appendChild(a);
                });
            }

            const revEl = document.getElementById('mp-reviews');
            if (!reviews.length) {
                revEl.innerHTML = '<p class="text-xs text-[#64748B] py-4 text-center">Belum ada ulasan dari pelanggan.</p>';
            } else {
                revEl.innerHTML = reviews.map((r) => {
                    const stars = '★'.repeat(Number(r.rating || 0)) + '☆'.repeat(5 - Number(r.rating || 0));
                    const url = safeUrl(r.photo_url);
                    const revAv = safeUrl(r.reviewer_avatar_url);
                    const revInit = String(r.reviewer_name || 'P').trim().slice(0, 1).toUpperCase();
                    return `
                        <div class="py-3 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    ${revAv
                                        ? `<img src="${esc(revAv)}" alt="${esc(r.reviewer_name)}" class="w-6 h-6 rounded-full object-cover border border-[#E2E8F0] shrink-0"/>`
                                        : `<span class="w-6 h-6 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[10px] font-bold flex items-center justify-center shrink-0">${esc(revInit)}</span>`}
                                    <span class="text-xs font-bold text-[#0B3154] truncate">${esc(r.reviewer_name)}</span>
                                </div>
                                <span class="text-xs font-bold text-[#F59E0B] shrink-0">${stars}</span>
                            </div>
                            <p class="text-[11px] text-[#64748B]">${esc(r.service_name)}</p>
                            ${r.comment ? `<p class="text-xs text-[#334155] leading-relaxed">${esc(r.comment)}</p>` : ''}
                            ${url ? `<a href="${esc(url)}" target="_blank" rel="noopener noreferrer" class="inline-block mt-1"><img src="${esc(url)}" alt="Foto ulasan" class="w-24 h-24 object-cover rounded-lg border border-[#E2E8F0]" /></a>` : ''}
                        </div>
                    `;
                }).join('');
            }
        } catch {}
    })();
    </script>
</body>
</html>
