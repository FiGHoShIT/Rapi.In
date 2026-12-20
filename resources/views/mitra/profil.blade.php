<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Profil Clean Hero — Rapi.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body, h1, h2, h3, p, span:not(.material-symbols-outlined):not(.font-mono), a, label, input, button {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined', sans-serif !important;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
        }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        ::-webkit-scrollbar { display: none; }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen antialiased">
    <header class="fixed top-0 inset-x-0 z-50 bg-white border-b border-[#E2E8F0] pt-safe">
        <div class="h-16 px-4 flex items-center justify-between max-w-md mx-auto">
            <div class="flex items-center gap-2.5 min-w-0">
                <img src="/images/logo-rapiin.png" alt="Rapi.in" class="h-7 w-7 rounded-lg object-contain"/>
                <h1 class="text-[18px] font-bold text-[#0B3154] truncate">Profil Clean Hero</h1>
            </div>
            <button type="button" id="btn-logout-header"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#DC2626] hover:bg-[#FEF2F2]">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                <span>Keluar</span>
            </button>
        </div>
    </header>

    <main class="flex flex-col relative w-full max-w-md mx-auto px-4 pt-20 pb-24 flex-1 gap-4">
        <!-- Verification Status Banner -->
        <div class="flex items-center justify-between bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-full bg-[#ECFDF3] flex items-center justify-center text-[#2E9E5B]">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#64748B]">Status Akun</span>
                    <span class="text-sm font-bold text-[#0B3154]" id="verif-status-label">Clean Hero Terverifikasi</span>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                KTP &amp; SKCK
            </span>
        </div>

        <!-- Biodata Card + Availability -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <label for="avatar-file-input" class="relative w-14 h-14 rounded-full bg-[#F0F9FF] border-2 border-[#BAE6FD] text-[#0077CC] flex items-center justify-center font-bold text-base shrink-0 cursor-pointer" title="Ubah foto profil">
                        <img id="avatar-preview-img" src="" alt="Foto Profil Clean Hero" class="hidden w-full h-full object-cover rounded-full"/>
                        <span id="avatar-initials">MT</span>
                        <span class="absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full bg-[#0077CC] text-white border-2 border-white flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[12px]">photo_camera</span>
                        </span>
                    </label>
                    <input id="avatar-file-input" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"/>
                    <div class="flex flex-col min-w-0">
                        <h2 class="text-sm font-bold text-[#0B3154] truncate" id="display-name">Memuat...</h2>
                        <p class="text-xs text-[#64748B] truncate" id="display-phone">-</p>
                        <p class="text-xs text-[#64748B] truncate" id="display-email">-</p>
                        <div class="flex items-center gap-1.5 mt-1.5">
                            <button type="button" id="btn-change-avatar" class="px-2.5 py-0.5 rounded-full bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD] text-[11px] font-semibold">
                                Unggah Foto
                            </button>
                            <button type="button" id="btn-remove-avatar" class="hidden px-2 py-0.5 rounded-full bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] text-[11px] font-semibold">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <button type="button" id="availabilityToggle"
                        class="shrink-0 px-3 py-1.5 rounded-full bg-[#F1F5F9] text-[#64748B] text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                    <span class="w-2 h-2 rounded-full bg-[#64748B]" id="availabilityDot"></span>
                    <span id="availabilityText">Offline</span>
                </button>
            </div>

            <form class="flex flex-col gap-3" id="biodataForm">
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="namaLengkap">Nama Lengkap</label>
                    <input id="namaLengkap" type="text" required
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="noHp">No. HP</label>
                    <input id="noHp" type="tel"
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="emailMitra">Email</label>
                    <input id="emailMitra" type="email"
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>

                <div id="form-error" class="hidden px-3 py-2 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-xs text-[#B91C1C]"></div>

                <button id="saveBtn" type="submit"
                        class="mt-1 w-full h-11 rounded-full bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold flex items-center justify-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span id="saveBtnText">Simpan Biodata</span>
                </button>
            </form>
        </section>

        <!-- Stats Row (with Rincian link to /mitra/pendapatan) -->
        <section class="grid grid-cols-2 gap-3">
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#64748B]">Total Pesanan All-Time</span>
                    <span class="material-symbols-outlined text-[#0077CC] text-[18px]">cleaning_services</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-bold text-[#0B3154]" id="stat-total-orders">0 Pesanan</span>
                    <span class="text-[11px] text-[#64748B]" id="stat-completed-orders">0 selesai</span>
                </div>
            </div>

            <div class="bg-[#ECFDF3] border border-[#BBF7D0] rounded-xl p-4 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#166534]">Saldo Cair</span>
                    <a href="{{ route('mitra.pendapatan') }}" id="link-rincian-pendapatan"
                       class="text-xs font-bold text-[#2E9E5B] underline hover:text-[#166534]">Rincian</a>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-extrabold text-[#0B3154]" id="stat-earnings">Rp 0</span>
                    <span class="text-[11px] text-[#92400E] font-medium" id="stat-held-earnings">Ditahan: Rp 0</span>
                </div>
            </div>
        </section>

        <!-- Rating Mitra Banner -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[#F59E0B] text-[22px]" style="font-variation-settings:'FILL' 1;">star</span>
                <div>
                    <p class="text-xs font-bold text-[#0B3154]" id="mitra-rating-title">Rating Pelanggan</p>
                    <p class="text-[11px] text-[#64748B]" id="mitra-rating-sub">Belum ada ulasan</p>
                </div>
            </div>
            <span id="mitra-rating-badge" class="px-3 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-xs font-extrabold">- ★</span>
        </section>

        <!-- Ringkasan Rincian Pendapatan Order Selesai -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#0B3154]">Ringkasan Pendapatan Order Selesai</h3>
                <a href="{{ route('mitra.pendapatan') }}" class="text-xs font-semibold text-[#0077CC] hover:underline">Lihat semua</a>
            </div>
            <div id="earnings-summary-list" class="flex flex-col divide-y divide-[#F1F5F9]">
                <p class="text-xs text-[#64748B] py-2">Memuat rincian pendapatan...</p>
            </div>
        </section>

        <!-- Quick Navigation Links -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col">
            <a href="{{ route('mitra.dashboard') }}" class="flex items-center justify-between p-4 hover:bg-[#F8FAFC] transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">inbox</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-[#0B3154]">Daftar Pesanan Masuk</span>
                        <span class="text-xs text-[#64748B]" id="incoming-count-text">0 permintaan baru menunggu</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[#64748B] text-[20px]">chevron_right</span>
            </a>
            <div class="h-px bg-[#F1F5F9] mx-4"></div>
            <a href="{{ route('mitra.pendapatan') }}" class="flex items-center justify-between p-4 hover:bg-[#F8FAFC] transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-[#0B3154]">Pendapatan &amp; Riwayat Transaksi</span>
                        <span class="text-xs text-[#64748B]">Lihat rincian saldo &amp; penarikan</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[#64748B] text-[20px]">chevron_right</span>
            </a>
        </section>

        @include('partials.device-switch-footer')
    </main>

    <!-- Toast -->
    <div id="toastBanner"
         class="hidden fixed bottom-20 left-1/2 -translate-x-1/2 bg-[#0B3154] text-white px-4 py-2.5 rounded-full text-xs font-semibold items-center gap-2 shadow-md z-50 whitespace-nowrap">
        <span class="material-symbols-outlined text-[17px] text-[#2E9E5B]">check_circle</span>
        <span id="toastMessage">Biodata berhasil disimpan</span>
    </div>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-white border-t border-[#E2E8F0]">
        <div class="max-w-md mx-auto grid grid-cols-4 items-center h-16 px-2">
            <a href="{{ route('mitra.dashboard') }}" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">assignment</span>
                <span class="text-[12px]">Order</span>
            </a>
            <a href="{{ route('mitra.dashboard') }}?tab=history" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">history</span>
                <span class="text-[12px]">Riwayat</span>
            </a>
            <a href="{{ route('mitra.pendapatan') }}" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
                <span class="text-[12px]">Pendapatan</span>
            </a>
            <a href="{{ route('mitra.profil') }}" aria-current="page" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#0077CC] font-semibold">
                <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">person</span>
                <span class="text-[12px]">Profil</span>
            </a>
        </div>
    </nav>

    <script>
        (function () {
            const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
            if (!token) {
                window.location.replace('{{ route('login') }}');
                return;
            }

            const headers = { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token };
            let isOnline = false;

            function formatRupiah(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            }

            function showToast(msg) {
                const t = document.getElementById('toastBanner');
                document.getElementById('toastMessage').textContent = msg;
                t.classList.remove('hidden');
                t.classList.add('flex');
                setTimeout(() => {
                    t.classList.add('hidden');
                    t.classList.remove('flex');
                }, 2500);
            }

            function renderAvailability(online) {
                isOnline = Boolean(online);
                const btn = document.getElementById('availabilityToggle');
                const dot = document.getElementById('availabilityDot');
                const text = document.getElementById('availabilityText');
                if (isOnline) {
                    btn.className = 'shrink-0 px-3 py-1.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold inline-flex items-center gap-1.5 transition-colors';
                    dot.className = 'w-2 h-2 rounded-full bg-[#2E9E5B]';
                    text.textContent = 'Online';
                } else {
                    btn.className = 'shrink-0 px-3 py-1.5 rounded-full bg-[#F1F5F9] text-[#64748B] text-xs font-bold inline-flex items-center gap-1.5 transition-colors';
                    dot.className = 'w-2 h-2 rounded-full bg-[#64748B]';
                    text.textContent = 'Offline';
                }
            }

            const avatarImg = document.getElementById('avatar-preview-img');
            const avatarInitials = document.getElementById('avatar-initials');
            const avatarInput = document.getElementById('avatar-file-input');
            const btnChangeAvatar = document.getElementById('btn-change-avatar');
            const btnRemoveAvatar = document.getElementById('btn-remove-avatar');

            function renderAvatar(url) {
                const safe = window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(url) : (url || '');
                if (safe) {
                    avatarImg.src = safe;
                    avatarImg.classList.remove('hidden');
                    avatarInitials.classList.add('hidden');
                    btnChangeAvatar.textContent = 'Ganti Foto';
                    btnRemoveAvatar.classList.remove('hidden');
                } else {
                    avatarImg.src = '';
                    avatarImg.classList.add('hidden');
                    avatarInitials.classList.remove('hidden');
                    btnChangeAvatar.textContent = 'Unggah Foto';
                    btnRemoveAvatar.classList.add('hidden');
                }
            }

            function renderUser(user) {
                if (!user) return;
                const name = user.name || 'Clean Hero Rapi.in';
                document.getElementById('display-name').textContent = name;
                document.getElementById('display-phone').textContent = user.phone || '-';
                document.getElementById('display-email').textContent = user.email || '-';
                document.getElementById('namaLengkap').value = user.name || '';
                document.getElementById('noHp').value = user.phone || '';
                document.getElementById('emailMitra').value = user.email || '';

                const parts = name.trim().split(/\s+/);
                avatarInitials.textContent = parts.length > 1
                    ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                    : name.slice(0, 2).toUpperCase();
                renderAvatar(user.avatar_url || user.avatar);

                if (user.is_online !== undefined) renderAvailability(user.is_online);
            }

            btnChangeAvatar.addEventListener('click', () => avatarInput.click());

            avatarInput.addEventListener('change', async () => {
                const file = avatarInput.files && avatarInput.files[0];
                if (!file) return;
                const errBox = document.getElementById('form-error');
                if (file.size > 4 * 1024 * 1024) {
                    errBox.textContent = 'Ukuran foto profil maksimal 4 MB.';
                    errBox.classList.remove('hidden');
                    avatarInput.value = '';
                    return;
                }
                errBox.classList.add('hidden');
                btnChangeAvatar.disabled = true;
                btnChangeAvatar.textContent = 'Mengunggah...';
                try {
                    const fd = new FormData();
                    fd.append('avatar', file);
                    const res = await fetch('/api/profile/avatar', {
                        method: 'POST',
                        headers,
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        errBox.textContent = data.message || 'Gagal mengunggah foto profil.';
                        errBox.classList.remove('hidden');
                        return;
                    }
                    if (data.user) {
                        if (window.RapiinAuth) window.RapiinAuth.updateUser(data.user);
                        renderUser(data.user);
                    }
                    showToast('Foto profil publik berhasil diperbarui');
                } catch {
                    errBox.textContent = 'Gagal terhubung ke server saat mengunggah foto.';
                    errBox.classList.remove('hidden');
                } finally {
                    btnChangeAvatar.disabled = false;
                    avatarInput.value = '';
                }
            });

            btnRemoveAvatar.addEventListener('click', async () => {
                btnRemoveAvatar.disabled = true;
                try {
                    const res = await fetch('/api/profile/avatar', {
                        method: 'DELETE',
                        headers,
                    });
                    const data = await res.json();
                    if (res.ok && data.user) {
                        if (window.RapiinAuth) window.RapiinAuth.updateUser(data.user);
                        renderUser(data.user);
                        showToast('Foto profil dihapus');
                    }
                } catch {} finally {
                    btnRemoveAvatar.disabled = false;
                }
            });

            async function loadData() {
                try {
                    const cached = JSON.parse((sessionStorage.getItem('rapiin_user') || localStorage.getItem('rapiin_user')) || 'null');
                    if (cached) renderUser(cached);
                } catch {}

                try {
                    const [profileRes, ordersRes] = await Promise.all([
                        fetch('/api/mitra/profile', { headers }),
                        fetch('/api/mitra/orders', { headers }),
                    ]);

                    if (profileRes.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (profileRes.ok) {
                        const prof = await profileRes.json();
                        if (prof.user) {
                            localStorage.setItem('rapiin_user', JSON.stringify(prof.user));
                            renderUser(prof.user);
                        }
                        const totalAllTime = Number(prof.total_orders_all_time ?? 0);
                        const completedCount = Number(prof.earnings?.completed_orders_count ?? 0);
                        const totalEarnings = Number(prof.total_earnings ?? prof.earnings?.total_earnings ?? 0);
                        const heldTotal = Number(prof.held_earnings ?? 0) + Number(prof.disputed_earnings ?? 0);
                        document.getElementById('stat-total-orders').textContent = `${totalAllTime} Pesanan`;
                        document.getElementById('stat-completed-orders').textContent = `${completedCount} selesai`;
                        document.getElementById('stat-earnings').textContent = formatRupiah(totalEarnings);
                        document.getElementById('stat-held-earnings').textContent = `Ditahan Admin: ${formatRupiah(heldTotal)}`;

                        const rep = prof.reputation;
                        if (rep) {
                            document.getElementById('mitra-rating-badge').textContent = rep.avg_rating ? `${Number(rep.avg_rating).toFixed(1)} ★` : 'Baru';
                            document.getElementById('mitra-rating-sub').textContent = `${rep.reviews_count || 0} ulasan · ${rep.reputation_label || 'Clean Hero Terverifikasi'}`;
                        }

                        const summaryList = document.getElementById('earnings-summary-list');
                        const items = (prof.earnings?.items || []).slice(0, 3);
                        if (!items.length) {
                            summaryList.innerHTML = '<p class="text-xs text-[#64748B] py-2">Belum ada pesanan selesai yang terkonfirmasi.</p>';
                        } else {
                            const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                            summaryList.innerHTML = items.map(item => `
                                <div class="py-2.5 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-[#0B3154] truncate">${esc(item.service_name)}</p>
                                        <p class="text-[11px] text-[#64748B] truncate">${esc(item.booking_code)} • ${esc(item.scheduled_date || '-')}</p>
                                    </div>
                                    <span class="text-xs font-bold text-[#2E9E5B] shrink-0">+ ${formatRupiah(item.mitra_earning)}</span>
                                </div>
                            `).join('');
                        }
                    }

                    if (ordersRes.status === 403) {
                        const err = await ordersRes.json();
                        if (err.redirect_to) window.location.replace(err.redirect_to);
                        return;
                    }

                    if (ordersRes.ok) {
                        const ord = await ordersRes.json();
                        renderAvailability(ord.is_online);
                        const incoming = ord.incoming_orders || [];
                        document.getElementById('incoming-count-text').textContent = `${incoming.length} permintaan baru menunggu`;
                    }
                } catch {}
            }

            document.getElementById('availabilityToggle').addEventListener('click', async () => {
                try {
                    const res = await fetch('/api/mitra/availability', {
                        method: 'PATCH',
                        headers: { ...headers, 'Content-Type': 'application/json' },
                        body: JSON.stringify({ is_online: !isOnline }),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        renderAvailability(data.is_online);
                        showToast(data.is_online ? 'Status Online diaktifkan' : 'Status berubah ke Offline');
                    }
                } catch {}
            });

            document.getElementById('biodataForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const errBox = document.getElementById('form-error');
                errBox.classList.add('hidden');
                const btn = document.getElementById('saveBtn');
                const btnText = document.getElementById('saveBtnText');
                btn.disabled = true;
                btnText.textContent = 'Menyimpan...';

                try {
                    const res = await fetch('/api/mitra/profile', {
                        method: 'PATCH',
                        headers: { ...headers, 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            name: document.getElementById('namaLengkap').value.trim(),
                            phone: document.getElementById('noHp').value.trim() || null,
                            email: document.getElementById('emailMitra').value.trim() || null,
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        errBox.textContent = firstErr || data.message || 'Gagal menyimpan biodata.';
                        errBox.classList.remove('hidden');
                        return;
                    }

                    if (data.user) {
                        localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                        renderUser(data.user);
                    }
                    showToast('Biodata berhasil disimpan');
                } catch {
                    errBox.textContent = 'Terjadi kesalahan koneksi.';
                    errBox.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                    btnText.textContent = 'Simpan Biodata';
                }
            });

            document.getElementById('btn-logout-header').addEventListener('click', async () => {
                try {
                    await fetch('/api/logout', { method: 'POST', headers });
                } catch {}
                if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                window.location.replace('{{ route('login') }}');
            });

            loadData();
        })();
    </script>
</body>
</html>
