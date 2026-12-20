<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <title>Cari &amp; Filter Clean Hero - Rapi.in</title>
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
            <a href="{{ route('customer.beranda') }}" class="flex items-center gap-2">
                <img src="/images/logo-rapiin.png" alt="Rapi.in" class="h-7 w-7 object-contain" />
                <h1 class="text-[16px] font-bold text-[#0B3154]">Cari &amp; Filter Clean Hero</h1>
            </a>
            <a href="{{ route('customer.pesan') }}" class="px-3 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-semibold">
                Pesan
            </a>
        </div>
    </header>

    <main class="flex-1 w-full pt-16 pb-24 px-4 pb-safe">
        <div class="max-w-md mx-auto space-y-4">
            <!-- Search & Rating Filters -->
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-4 space-y-3">
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
                    <input id="mitra-search" type="text" placeholder="Cari nama mitra..."
                           class="w-full h-11 pl-10 pr-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#0B3154] focus:bg-white focus:border-[#0077CC] focus:outline-none" />
                </div>

                <div class="flex flex-wrap gap-2" id="rating-filter-pills">
                    <button type="button" data-rating="0" class="rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#0077CC] text-white">Semua</button>
                    <button type="button" data-rating="4" class="rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154]">★ 4.0+</button>
                    <button type="button" data-rating="4.5" class="rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154]">★ 4.5+</button>
                    <button type="button" data-rating="5" class="rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154]">★ 5.0</button>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#475569] cursor-pointer">
                    <input id="online-only" type="checkbox" class="rounded border-[#CBD5E1] text-[#0077CC]" />
                    <span>Hanya tampilkan Clean Hero yang sedang Online</span>
                </label>
            </section>

            <div class="flex items-center justify-between text-xs text-[#64748B] px-1">
                <span id="mitra-count-label">Memuat daftar mitra...</span>
                <span class="inline-flex items-center gap-1 text-[#2E9E5B] font-semibold">
                    <span class="material-symbols-outlined text-[14px]">verified</span>
                    KTP &amp; SKCK Terverifikasi
                </span>
            </div>

            <div id="mitra-list" class="space-y-3"></div>
            @include('partials.device-switch-footer')
        </div>
    </main>

    <!-- Bottom Navigation (5 Tabs Konsisten) -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-white border-t border-[#E2E8F0]">
        <div class="h-16 px-2 max-w-md mx-auto grid grid-cols-5 items-center">
            <a href="{{ route('customer.beranda') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Beranda</span>
            </a>
            <a href="{{ route('customer.mitra.index') }}" aria-current="page" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#0077CC] font-semibold">
                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">stars</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Clean Hero</span>
            </a>
            <a href="{{ route('customer.kalkulator') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">calculate</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Kalkulator</span>
            </a>
            <a href="{{ route('customer.riwayat') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Pesanan</span>
            </a>
            <a href="{{ route('customer.profil') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Profil</span>
            </a>
        </div>
    </nav>

    <script>
    (function () {
        const token = window.RapiinAuth ? window.RapiinAuth.getToken() : '';
        if (!token) {
            window.location.replace('{{ route('login') }}');
            return;
        }
        const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
        const listEl = document.getElementById('mitra-list');
        const countEl = document.getElementById('mitra-count-label');
        const searchInput = document.getElementById('mitra-search');
        const onlineCheck = document.getElementById('online-only');

        let minRating = 0;
        let searchTimer = null;

        async function loadMitras() {
            listEl.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 text-center text-xs text-[#64748B]">Memuat daftar mitra...</div>';
            const params = new URLSearchParams();
            if (minRating > 0) params.set('min_rating', String(minRating));
            if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
            if (onlineCheck.checked) params.set('online_only', '1');

            try {
                const res = await fetch(`/api/mitras?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` },
                });
                if (res.status === 401) {
                    if (window.RapiinAuth) window.RapiinAuth.clearSession();
                    window.location.replace('{{ route('login') }}');
                    return;
                }
                const data = await res.json();
                const mitras = data.mitras || [];
                countEl.textContent = `${mitras.length} Clean Hero ditemukan`;

                if (!mitras.length) {
                    listEl.innerHTML = `<div class="bg-[#FEF2F2] border border-[#FECACA] rounded-2xl p-6 text-center text-xs font-medium text-[#991B1B]">${esc(data.empty_message || 'Tidak ada Clean Hero yang sesuai kriteria di dekat lokasi Anda.')}</div>`;
                    return;
                }

                listEl.innerHTML = mitras.map((m) => {
                    const ratingText = m.avg_rating !== null ? `★ ${Number(m.avg_rating).toFixed(1)}` : 'Baru';
                    const initials = (m.name || 'M').trim().split(/\s+/).slice(0, 2).map(s => s[0]).join('').toUpperCase();
                    return `
                        <article class="bg-white border border-[#E2E8F0] rounded-2xl p-4 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    ${(window.RapiinAuth && window.RapiinAuth.safeMediaUrl(m.avatar_url || m.avatar))
                                        ? `<img src="${esc(window.RapiinAuth.safeMediaUrl(m.avatar_url || m.avatar))}" alt="${esc(m.name)}" class="w-11 h-11 rounded-full object-cover border border-[#BAE6FD] shrink-0"/>`
                                        : `<div class="w-11 h-11 rounded-full bg-[#F0F9FF] text-[#0077CC] font-bold text-sm flex items-center justify-center shrink-0">${esc(initials)}</div>`}
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h2 class="text-sm font-bold text-[#0B3154] truncate">${esc(m.name)}</h2>
                                            <span class="material-symbols-outlined text-[15px] text-[#2E9E5B]" title="Terverifikasi">verified</span>
                                        </div>
                                        <p class="text-[11px] text-[#64748B]">${Number(m.completed_orders_count)} selesai &middot; ${Number(m.reviews_count)} ulasan &middot; ${Number(m.photos_count)} foto</p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="px-2.5 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-xs font-bold">${esc(ratingText)}</span>
                                    <span class="text-[10px] font-semibold ${m.is_online ? 'text-[#2E9E5B]' : 'text-[#94A3B8]'}">${m.is_online ? '● Online' : '○ Offline'}</span>
                                </div>
                            </div>
                            ${m.latest_review?.comment ? `<p class="text-xs text-[#475569] bg-[#F8FAFC] border border-[#F1F5F9] rounded-xl px-3 py-2 line-clamp-2">"${esc(m.latest_review.comment)}" — <span class="font-semibold">${esc(m.latest_review.reviewer_name)}</span></p>` : ''}
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <a href="/customer/mitra/${Number(m.id)}" class="h-10 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#0B3154] text-xs font-semibold flex items-center justify-center">Lihat Profil &amp; Ulasan</a>
                                <a href="/customer/pesan?preferred_mitra_id=${Number(m.id)}" class="h-10 rounded-full bg-[#0077CC] text-white text-xs font-semibold flex items-center justify-center">Pilih Clean Hero Ini</a>
                            </div>
                        </article>
                    `;
                }).join('');
            } catch {
                listEl.innerHTML = '<div class="bg-white border border-[#FECACA] rounded-2xl p-6 text-center text-xs text-[#B91C1C]">Gagal memuat daftar mitra.</div>';
            }
        }

        document.querySelectorAll('.rf-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                minRating = Number(btn.dataset.rating || 0);
                document.querySelectorAll('.rf-btn').forEach((b) => {
                    const active = Number(b.dataset.rating || 0) === minRating;
                    b.className = active
                        ? 'rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#0077CC] text-white'
                        : 'rf-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154]';
                });
                loadMitras();
            });
        });

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(loadMitras, 300);
        });
        onlineCheck.addEventListener('change', loadMitras);

        loadMitras();
    })();
    </script>
</body>
</html>
