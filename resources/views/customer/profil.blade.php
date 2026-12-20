<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Profil Saya — Rapi.in</title>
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
                <h1 class="text-[#0B3154] font-bold text-[18px] truncate">Profil Saya</h1>
            </div>
            <button type="button" id="btn-logout-header"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#DC2626] hover:bg-[#FEF2F2]">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                <span>Keluar</span>
            </button>
        </div>
    </header>

    <main class="flex flex-col relative w-full max-w-md mx-auto px-4 pt-20 pb-24 flex-1 gap-4">
        <!-- Biodata Card -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-4">
            <div class="flex items-center gap-3.5">
                <label for="avatar-file-input" class="relative w-16 h-16 rounded-full bg-[#F0F9FF] border-2 border-[#BAE6FD] text-[#0077CC] flex items-center justify-center shrink-0 text-lg font-bold cursor-pointer overflow-visible group" title="Ubah foto profil">
                    <img id="avatar-preview-img" src="" alt="Foto Profil" class="hidden w-full h-full object-cover rounded-full"/>
                    <span id="avatar-initials">RP</span>
                    <span class="absolute -bottom-0.5 -right-0.5 w-6 h-6 rounded-full bg-[#0077CC] text-white border-2 border-white flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[13px]">photo_camera</span>
                    </span>
                </label>
                <input id="avatar-file-input" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"/>
                <div class="flex flex-col min-w-0 flex-1">
                    <div class="flex items-center gap-1.5">
                        <h2 class="text-base font-bold text-[#0B3154] truncate" id="display-name">Memuat...</h2>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold shrink-0">
                            <span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                            Member
                        </span>
                    </div>
                    <p class="text-xs text-[#64748B] truncate" id="display-phone">-</p>
                    <p class="text-xs text-[#64748B] truncate" id="display-email">-</p>
                    <div class="flex items-center gap-2 mt-1.5">
                        <button type="button" id="btn-change-avatar" class="px-2.5 py-1 rounded-full bg-[#F0F9FF] text-[#0077CC] border border-[#BAE6FD] text-[11px] font-semibold">
                            Unggah Foto
                        </button>
                        <button type="button" id="btn-remove-avatar" class="hidden px-2.5 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] text-[11px] font-semibold">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            <p class="text-[11px] text-[#64748B] -mt-2">Foto profil tampil secara publik untuk memudahkan pengenalan oleh Mitra.</p>

            <form class="flex flex-col gap-3 pt-1" id="biodata-form">
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="input-nama">Nama Lengkap</label>
                    <input id="input-nama" type="text" required placeholder="Masukkan nama lengkap"
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="input-hp">No. HP</label>
                    <input id="input-hp" type="tel" placeholder="0812xxxxxxxx"
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-[#0B3154]" for="input-email">Email</label>
                    <input id="input-email" type="email" placeholder="nama@email.com"
                           class="w-full h-11 px-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]"/>
                </div>

                <div id="form-error" class="hidden px-3 py-2 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-xs text-[#B91C1C]"></div>

                <button id="save-btn" type="submit"
                        class="w-full h-11 mt-1 rounded-full bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span id="save-btn-text">Simpan Biodata</span>
                </button>
            </form>
        </section>

        <!-- Stats & Customer Reputation Cards -->
        <section class="grid grid-cols-2 gap-3">
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] font-medium text-[#64748B] truncate">Total Pesanan All-Time</span>
                    <span class="material-symbols-outlined text-[#0077CC] text-[18px] shrink-0">cleaning_services</span>
                </div>
                <div>
                    <span class="text-lg font-bold text-[#0B3154] block" id="total-orders-stat">0 Pesanan</span>
                    <span class="text-[11px] text-[#64748B]">Sepanjang waktu</span>
                </div>
            </div>
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#64748B]">Rating Anda</span>
                    <span class="material-symbols-outlined text-[#F59E0B] text-[18px]" style="font-variation-settings:'FILL' 1;">star</span>
                </div>
                <div>
                    <span class="text-lg font-bold text-[#0B3154] block" id="cust-rep-score">Baru</span>
                    <span class="text-[11px] font-semibold text-[#2E9E5B] block truncate" id="cust-rep-label">Pelanggan Baru</span>
                </div>
            </div>
        </section>

        <!-- Quick Navigation Links -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-2 flex flex-col">
            <a href="{{ route('customer.mitra.index') }}"
               class="flex items-center justify-between p-3 rounded-lg hover:bg-[#F8FAFC] transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#FFFBEB] text-[#D97706] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[19px]">stars</span>
                    </div>
                    <span class="text-sm font-semibold text-[#0B3154] truncate">Cari &amp; Filter Clean Hero Terbaik</span>
                </div>
                <span class="material-symbols-outlined text-[#64748B] text-[20px]">chevron_right</span>
            </a>
            <div class="h-px bg-[#F1F5F9] mx-3"></div>
            <a href="{{ route('customer.riwayat') }}"
               class="flex items-center justify-between p-3 rounded-lg hover:bg-[#F8FAFC] transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[19px]">receipt_long</span>
                    </div>
                    <span class="text-sm font-semibold text-[#0B3154] truncate">Riwayat Pesanan</span>
                </div>
                <span class="material-symbols-outlined text-[#64748B] text-[20px]">chevron_right</span>
            </a>
            <div class="h-px bg-[#F1F5F9] mx-3"></div>
            <a href="{{ route('customer.pesan') }}"
               class="flex items-center justify-between p-3 rounded-lg hover:bg-[#F8FAFC] transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[19px]">add_circle</span>
                    </div>
                    <span class="text-sm font-semibold text-[#0B3154] truncate">Pesan Layanan Baru</span>
                </div>
                <span class="material-symbols-outlined text-[#64748B] text-[20px]">chevron_right</span>
            </a>
        </section>

        @include('partials.device-switch-footer')
    </main>

    <!-- Toast -->
    <div id="save-toast"
         class="hidden fixed bottom-20 left-1/2 -translate-x-1/2 z-50 px-4 py-2.5 rounded-full bg-[#0B3154] text-white text-xs font-semibold shadow-md items-center gap-2 whitespace-nowrap">
        <span class="material-symbols-outlined text-[17px] text-[#2E9E5B]">check_circle</span>
        <span id="save-toast-text">Biodata berhasil disimpan</span>
    </div>

    <!-- Bottom Navigation -->
    <nav aria-label="Navigasi Utama" class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-white border-t border-[#E2E8F0]">
        <div class="max-w-md mx-auto h-16 px-2 grid grid-cols-5 items-center">
            <a href="{{ route('customer.beranda') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Beranda</span>
            </a>
            <a href="{{ route('customer.mitra.index') }}" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[20px]">stars</span>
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
            <a href="{{ route('customer.profil') }}" aria-current="page" class="h-12 flex flex-col items-center justify-center gap-0.5 text-[#0077CC] font-semibold">
                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">person</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Profil</span>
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

            const inputNama = document.getElementById('input-nama');
            const inputHp = document.getElementById('input-hp');
            const inputEmail = document.getElementById('input-email');
            const displayName = document.getElementById('display-name');
            const displayPhone = document.getElementById('display-phone');
            const displayEmail = document.getElementById('display-email');
            const avatarInitials = document.getElementById('avatar-initials');
            const avatarImg = document.getElementById('avatar-preview-img');
            const avatarInput = document.getElementById('avatar-file-input');
            const btnChangeAvatar = document.getElementById('btn-change-avatar');
            const btnRemoveAvatar = document.getElementById('btn-remove-avatar');
            const formError = document.getElementById('form-error');
            const toast = document.getElementById('save-toast');

            function showToast(msg) {
                document.getElementById('save-toast-text').textContent = msg;
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                setTimeout(() => {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 2500);
            }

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
                const name = user.name || 'Pelanggan';
                displayName.textContent = name;
                displayPhone.textContent = user.phone || '-';
                displayEmail.textContent = user.email || '-';
                inputNama.value = user.name || '';
                inputHp.value = user.phone || '';
                inputEmail.value = user.email || '';

                const parts = name.trim().split(/\s+/);
                avatarInitials.textContent = parts.length > 1
                    ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                    : name.slice(0, 2).toUpperCase();
                renderAvatar(user.avatar_url || user.avatar);
            }

            btnChangeAvatar.addEventListener('click', () => avatarInput.click());

            avatarInput.addEventListener('change', async () => {
                const file = avatarInput.files && avatarInput.files[0];
                if (!file) return;
                if (file.size > 4 * 1024 * 1024) {
                    formError.textContent = 'Ukuran foto profil maksimal 4 MB.';
                    formError.classList.remove('hidden');
                    avatarInput.value = '';
                    return;
                }
                formError.classList.add('hidden');
                btnChangeAvatar.disabled = true;
                btnChangeAvatar.textContent = 'Mengunggah...';
                try {
                    const fd = new FormData();
                    fd.append('avatar', file);
                    const res = await fetch('/api/profile/avatar', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        formError.textContent = data.message || 'Gagal mengunggah foto profil.';
                        formError.classList.remove('hidden');
                        return;
                    }
                    if (data.user) {
                        if (window.RapiinAuth) window.RapiinAuth.updateUser(data.user);
                        renderUser(data.user);
                    }
                    showToast('Foto profil publik berhasil diperbarui');
                } catch {
                    formError.textContent = 'Gagal terhubung ke server saat mengunggah foto.';
                    formError.classList.remove('hidden');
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
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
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

            async function loadProfile() {
                try {
                    const cached = JSON.parse((sessionStorage.getItem('rapiin_user') || localStorage.getItem('rapiin_user')) || 'null');
                    if (cached) renderUser(cached);
                } catch {}

                const headers = { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token };
                try {
                    const profileRes = await fetch('/api/customer/profile', { headers });

                    if (profileRes.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (profileRes.status === 403) {
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (profileRes.ok) {
                        const data = await profileRes.json();
                        if (data.user) {
                            localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                            renderUser(data.user);
                        }
                        const totalAllTime = Number(data.total_orders_all_time ?? data.metrics?.total_orders_all_time ?? 0);
                        document.getElementById('total-orders-stat').textContent = `${totalAllTime} Pesanan`;
                        const rep = data.reputation;
                        if (rep) {
                            document.getElementById('cust-rep-score').textContent = rep.avg_rating ? `${Number(rep.avg_rating).toFixed(1)} ★` : 'Baru';
                            const lbl = document.getElementById('cust-rep-label');
                            lbl.textContent = rep.reputation_label || 'Pelanggan Baru';
                            if (rep.reputation_level === 'warning') lbl.className = 'text-[11px] font-semibold text-[#DC2626] block truncate';
                        }
                    }
                } catch {}
            }

            document.getElementById('biodata-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                formError.classList.add('hidden');
                const btn = document.getElementById('save-btn');
                const btnText = document.getElementById('save-btn-text');
                btn.disabled = true;
                btnText.textContent = 'Menyimpan...';

                try {
                    const res = await fetch('/api/customer/profile', {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer ' + token,
                        },
                        body: JSON.stringify({
                            name: inputNama.value.trim(),
                            phone: inputHp.value.trim() || null,
                            email: inputEmail.value.trim() || null,
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        formError.textContent = firstErr || data.message || 'Gagal menyimpan biodata.';
                        formError.classList.remove('hidden');
                        return;
                    }

                    if (data.user) {
                        localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                        renderUser(data.user);
                    }
                    showToast('Biodata berhasil disimpan');
                } catch {
                    formError.textContent = 'Terjadi kesalahan koneksi.';
                    formError.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                    btnText.textContent = 'Simpan Biodata';
                }
            });

            document.getElementById('btn-logout-header').addEventListener('click', async () => {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                    });
                } catch {}
                if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                window.location.replace('{{ route('login') }}');
            });

            loadProfile();
        })();
    </script>
</body>
</html>
