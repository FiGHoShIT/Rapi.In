@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Profil Saya — Rapi.in Desktop')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div>
        <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Akun Pelanggan</p>
        <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Profil Saya</h1>
        <p class="text-sm text-[#64748B] mt-1">Kelola informasi akun dan lihat ringkasan pemesanan Anda.</p>
    </div>

    <div id="prof-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Profile Form -->
        <div class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-4 min-w-0">
                    <label for="avatar-file-input" class="relative w-16 h-16 rounded-full bg-[#F0F9FF] border-2 border-[#BAE6FD] text-[#0077CC] flex items-center justify-center font-bold text-lg shrink-0 cursor-pointer group" title="Ubah foto profil">
                        <img id="avatar-preview-img" src="" alt="Foto Profil" class="hidden w-full h-full object-cover rounded-full"/>
                        <span id="avatar-initials">RP</span>
                        <span class="absolute -bottom-0.5 -right-0.5 w-6 h-6 rounded-full bg-[#0077CC] text-white border-2 border-white flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[13px]">photo_camera</span>
                        </span>
                    </label>
                    <input id="avatar-file-input" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"/>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-bold text-[#0B3154] truncate" id="display-name">Memuat...</h2>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold">Member</span>
                        </div>
                        <p class="text-xs text-[#64748B]" id="display-phone">-</p>
                        <p class="text-xs text-[#64748B]" id="display-email">-</p>
                        <p class="text-[11px] text-[#64748B] mt-1">Foto profil tampil publik di profil &amp; pesanan Anda.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-change-avatar" class="px-3.5 py-2 rounded-xl bg-[#F0F9FF] hover:bg-[#E0F2FE] text-[#0077CC] border border-[#BAE6FD] text-xs font-semibold">
                        Unggah Foto
                    </button>
                    <button type="button" id="btn-remove-avatar" class="hidden px-3 py-2 rounded-xl bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#DC2626] border border-[#FECACA] text-xs font-semibold">
                        Hapus
                    </button>
                </div>
            </div>

            <form id="desktop-cust-profile-form" class="space-y-4">
                <div>
                    <label for="input-nama" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Nama Lengkap</label>
                    <input id="input-nama" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="input-hp" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Nomor HP</label>
                        <input id="input-hp" type="tel" class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label for="input-email" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Email</label>
                        <input id="input-email" type="email" class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"/>
                    </div>
                </div>
                <button type="submit" id="save-btn" class="px-6 py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Biodata</span>
                </button>
            </form>
        </div>

        <!-- Right Stats & Links -->
        <aside class="lg:col-span-5 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">cleaning_services</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase text-[#64748B]">Total Pesanan All-Time</p>
                        <p class="text-xl font-extrabold text-[#0B3154]" id="total-orders-stat">0 Pesanan</p>
                    </div>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#FFFBEB] text-[#D97706] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px] material-symbols-filled">star</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase text-[#64748B]">Reputasi Anda</p>
                        <p class="text-xl font-extrabold text-[#0B3154]" id="d-cust-rep-score">Baru</p>
                        <p class="text-[11px] font-semibold text-[#2E9E5B] truncate" id="d-cust-rep-label">Pelanggan Baru</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-3 space-y-1">
                <a href="/desktop/customer/mitra" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-[#F8FAFC] text-sm font-semibold text-[#0B3154]">
                    <span>Cari &amp; Filter Clean Hero Terbaik</span>
                    <span class="material-symbols-outlined text-[#64748B] text-[18px]">chevron_right</span>
                </a>
                <a href="/desktop/customer/riwayat" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-[#F8FAFC] text-sm font-semibold text-[#0B3154]">
                    <span>Riwayat Pesanan</span>
                    <span class="material-symbols-outlined text-[#64748B] text-[18px]">chevron_right</span>
                </a>
                <a href="/desktop/customer/pesan" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-[#F8FAFC] text-sm font-semibold text-[#0B3154]">
                    <span>Pesan Layanan Baru</span>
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

    const alertBox = document.getElementById('prof-alert');
    function showAlert(msg, type = 'success') {
        alertBox.className = 'px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success' ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]' : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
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
        document.getElementById('display-name').textContent = u.name || 'Pelanggan';
        document.getElementById('display-phone').textContent = u.phone || '-';
        document.getElementById('display-email').textContent = u.email || '-';
        document.getElementById('input-nama').value = u.name || '';
        document.getElementById('input-hp').value = u.phone || '';
        document.getElementById('input-email').value = u.email || '';
        const parts = (u.name || 'RP').trim().split(/\s+/);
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
        const res = await fetch('/api/customer/profile', { headers: window.RapiinDesktop.headers() });
        if (res.ok) {
            const data = await res.json();
            if (data.user) {
                localStorage.setItem('rapiin_user', JSON.stringify(data.user));
                renderUser(data.user);
            }
            const totalAllTime = Number(data.total_orders_all_time ?? data.metrics?.total_orders_all_time ?? 0);
            document.getElementById('total-orders-stat').textContent = `${totalAllTime} Pesanan`;
            if (data.reputation) {
                document.getElementById('d-cust-rep-score').textContent = data.reputation.avg_rating
                    ? `${Number(data.reputation.avg_rating).toFixed(1)} ★`
                    : 'Baru';
                const rLbl = document.getElementById('d-cust-rep-label');
                rLbl.textContent = data.reputation.reputation_label || 'Pelanggan Baru';
                if (data.reputation.reputation_level === 'warning') {
                    rLbl.className = 'text-[11px] font-semibold text-[#DC2626] truncate';
                }
            }
        }
    } catch {}

    document.getElementById('desktop-cust-profile-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const res = await fetch('/api/customer/profile', {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({
                name: document.getElementById('input-nama').value.trim(),
                phone: document.getElementById('input-hp').value.trim() || null,
                email: document.getElementById('input-email').value.trim() || null,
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
