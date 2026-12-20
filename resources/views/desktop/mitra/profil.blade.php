@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Profil Clean Hero — Rapi.in Desktop')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Akun Clean Hero</p>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Profil Clean Hero</h1>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span>Clean Hero Terverifikasi KTP &amp; SKCK</span>
        </span>
    </div>

    <div id="prof-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Profile Form -->
        <div class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-3.5 min-w-0">
                    <label for="avatar-file-input" class="relative w-16 h-16 rounded-full bg-[#F0F9FF] border-2 border-[#BAE6FD] text-[#0077CC] flex items-center justify-center font-bold text-lg shrink-0 cursor-pointer" title="Ubah foto profil">
                        <img id="avatar-preview-img" src="" alt="Foto Profil Clean Hero" class="hidden w-full h-full object-cover rounded-full"/>
                        <span id="avatar-initials">MT</span>
                        <span class="absolute -bottom-0.5 -right-0.5 w-6 h-6 rounded-full bg-[#0077CC] text-white border-2 border-white flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[13px]">photo_camera</span>
                        </span>
                    </label>
                    <input id="avatar-file-input" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"/>
                    <div class="min-w-0">
                        <h2 class="text-lg font-bold text-[#0B3154] truncate" id="display-name">Memuat...</h2>
                        <p class="text-xs text-[#64748B]" id="display-phone">-</p>
                        <p class="text-xs text-[#64748B]" id="display-email">-</p>
                        <div class="flex items-center gap-2 mt-1.5">
                            <button type="button" id="btn-change-avatar" class="px-3 py-1 rounded-lg bg-[#F0F9FF] hover:bg-[#E0F2FE] text-[#0077CC] border border-[#BAE6FD] text-[11px] font-semibold">
                                Unggah Foto
                            </button>
                            <button type="button" id="btn-remove-avatar" class="hidden px-2.5 py-1 rounded-lg bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#DC2626] border border-[#FECACA] text-[11px] font-semibold">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <button type="button" id="availabilityToggle"
                        class="shrink-0 px-3.5 py-1.5 rounded-full bg-[#F1F5F9] text-[#64748B] text-xs font-bold inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#64748B]" id="availabilityDot"></span>
                    <span id="availabilityText">Offline</span>
                </button>
            </div>

            <form id="desktop-mitra-profile-form" class="space-y-4">
                <div>
                    <label for="namaLengkap" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Nama Lengkap</label>
                    <input id="namaLengkap" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="noHp" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">No. HP</label>
                        <input id="noHp" type="tel" class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label for="emailMitra" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Email</label>
                        <input id="emailMitra" type="email" class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                    </div>
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Biodata</span>
                </button>
            </form>
        </div>

        <!-- Right Stats & Rincian Pendapatan -->
        <aside class="lg:col-span-5 space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-2">
                    <p class="text-xs font-bold uppercase text-[#64748B]">Total Pesanan</p>
                    <p class="text-2xl font-extrabold text-[#0B3154]" id="stat-total-orders">0</p>
                    <p class="text-xs text-[#64748B]" id="stat-completed-orders">0 selesai</p>
                </div>

                <div class="bg-[#ECFDF3] border border-[#BBF7D0] rounded-2xl p-5 space-y-2">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase text-[#166534]">Saldo Cair</p>
                        <a href="/desktop/mitra/pendapatan" class="text-xs font-bold text-[#2E9E5B] underline">Rincian</a>
                    </div>
                    <p class="text-xl font-extrabold text-[#0B3154]" id="stat-earnings">Rp 0</p>
                    <p class="text-[11px] font-semibold text-[#92400E]" id="stat-held-earnings">Ditahan Admin: Rp 0</p>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-[#64748B]">Rating Publik Anda</p>
                    <p class="text-xs text-[#64748B] mt-0.5" id="d-mitra-rep-sub">Belum ada ulasan pelanggan</p>
                </div>
                <span id="d-mitra-rep-score" class="px-3.5 py-1.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-sm font-extrabold">Baru</span>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-3 space-y-1">
                <a href="/desktop/mitra/dashboard" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-[#F8FAFC] text-sm font-semibold text-[#0B3154]">
                    <span>Dashboard &amp; Pesanan Masuk</span>
                    <span class="material-symbols-outlined text-[#64748B] text-[18px]">chevron_right</span>
                </a>
                <a href="/desktop/mitra/pendapatan" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-[#F8FAFC] text-sm font-semibold text-[#0B3154]">
                    <span>Rincian Pendapatan Clean Hero</span>
                    <span class="material-symbols-outlined text-[#64748B] text-[18px]">chevron_right</span>
                </a>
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

    let isOnline = false;
    const alertBox = document.getElementById('prof-alert');

    function showAlert(msg, type = 'success') {
        alertBox.className = 'px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success' ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]' : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    function renderAvailability(online) {
        isOnline = Boolean(online);
        const btn = document.getElementById('availabilityToggle');
        const dot = document.getElementById('availabilityDot');
        const text = document.getElementById('availabilityText');
        if (isOnline) {
            btn.className = 'shrink-0 px-3.5 py-1.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold inline-flex items-center gap-1.5';
            dot.className = 'w-2 h-2 rounded-full bg-[#2E9E5B]';
            text.textContent = 'Online';
        } else {
            btn.className = 'shrink-0 px-3.5 py-1.5 rounded-full bg-[#F1F5F9] text-[#64748B] text-xs font-bold inline-flex items-center gap-1.5';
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
        const safe = window.RapiinDesktop.safeMediaUrl(url);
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

    function renderUser(u) {
        if (!u) return;
        document.getElementById('display-name').textContent = u.name || 'Clean Hero';
        document.getElementById('display-phone').textContent = u.phone || '-';
        document.getElementById('display-email').textContent = u.email || '-';
        document.getElementById('namaLengkap').value = u.name || '';
        document.getElementById('noHp').value = u.phone || '';
        document.getElementById('emailMitra').value = u.email || '';
        const parts = (u.name || 'MT').trim().split(/\s+/);
        avatarInitials.textContent = ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
        renderAvatar(u.avatar_url || u.avatar);
        if (window.RapiinDesktop.refreshNavAvatar) window.RapiinDesktop.refreshNavAvatar(u);
    }

    btnChangeAvatar.addEventListener('click', () => avatarInput.click());

    avatarInput.addEventListener('change', async () => {
        const file = avatarInput.files && avatarInput.files[0];
        if (!file) return;
        if (file.size > 4 * 1024 * 1024) {
            showAlert('Ukuran foto profil maksimal 4 MB.', 'error');
            avatarInput.value = '';
            return;
        }
        btnChangeAvatar.disabled = true;
        btnChangeAvatar.textContent = 'Mengunggah...';
        try {
            const fd = new FormData();
            fd.append('avatar', file);
            const res = await fetch('/api/profile/avatar', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.RapiinDesktop.getToken() },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal mengunggah foto profil.', 'error');
                return;
            }
            if (data.user) {
                if (window.RapiinAuth) window.RapiinAuth.updateUser(data.user);
                else localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                renderUser(data.user);
            }
            showAlert('Foto profil publik berhasil diperbarui!');
        } catch {
            showAlert('Gagal terhubung ke server saat mengunggah foto.', 'error');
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
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.RapiinDesktop.getToken() },
            });
            const data = await res.json();
            if (res.ok && data.user) {
                if (window.RapiinAuth) window.RapiinAuth.updateUser(data.user);
                else localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                renderUser(data.user);
                showAlert('Foto profil berhasil dihapus.');
            }
        } catch {} finally {
            btnRemoveAvatar.disabled = false;
        }
    });

    renderUser(window.RapiinDesktop.getUser());

    try {
        const profRes = await fetch('/api/mitra/profile', { headers: window.RapiinDesktop.headers() });
        if (profRes.ok) {
            const prof = await profRes.json();
            if (prof.user) {
                localStorage.setItem('rapiin_user', JSON.stringify(prof.user));
                renderUser(prof.user);
                renderAvailability(prof.user.is_online);
            }
            const totalAllTime = Number(prof.total_orders_all_time ?? 0);
            const completedCount = Number(prof.earnings?.completed_orders_count ?? 0);
            const totalEarnings = Number(prof.total_earnings ?? prof.earnings?.total_earnings ?? 0);
            const heldTotal = Number(prof.held_earnings ?? 0) + Number(prof.disputed_earnings ?? 0);
            document.getElementById('stat-total-orders').textContent = `${totalAllTime}`;
            document.getElementById('stat-completed-orders').textContent = `${completedCount} selesai`;
            document.getElementById('stat-earnings').textContent = window.RapiinDesktop.formatRupiah(totalEarnings);
            document.getElementById('stat-held-earnings').textContent = 'Ditahan Admin: ' + window.RapiinDesktop.formatRupiah(heldTotal);
            if (prof.reputation) {
                document.getElementById('d-mitra-rep-score').textContent = prof.reputation.avg_rating ? `${Number(prof.reputation.avg_rating).toFixed(1)} ★` : 'Baru';
                document.getElementById('d-mitra-rep-sub').textContent = `${prof.reputation.reviews_count || 0} ulasan · ${prof.reputation.reputation_label || 'Clean Hero Terverifikasi'}`;
            }
        }
    } catch {}

    document.getElementById('availabilityToggle').addEventListener('click', async () => {
        const res = await fetch('/api/mitra/availability', {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({ is_online: !isOnline }),
        });
        if (res.ok) {
            const data = await res.json();
            renderAvailability(data.is_online);
        }
    });

    document.getElementById('desktop-mitra-profile-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const res = await fetch('/api/mitra/profile', {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({
                name: document.getElementById('namaLengkap').value.trim(),
                phone: document.getElementById('noHp').value.trim() || null,
                email: document.getElementById('emailMitra').value.trim() || null,
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            showAlert(data.message || 'Gagal menyimpan biodata.', 'error');
            return;
        }
        if (data.user) {
            localStorage.setItem('rapiin_user', JSON.stringify(data.user));
            renderUser(data.user);
        }
        showAlert('Biodata berhasil disimpan!');
    });
});
</script>
@endpush
