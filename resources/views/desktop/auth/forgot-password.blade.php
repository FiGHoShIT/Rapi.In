@extends('layouts.desktop', ['navMode' => 'auth'])

@section('title', 'Lupa Kata Sandi — Rapi.in Desktop')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-lg bg-white border border-[#E2E8F0] rounded-2xl p-8 sm:p-10 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="/images/logo-rapiin.png" alt="Rapi.in Logo" class="h-10 w-10 object-contain" />
                <div>
                    <h1 class="text-xl font-bold text-[#0B3154]" id="dfp-heading">Atur Ulang Kata Sandi</h1>
                    <p class="text-xs text-[#64748B]" id="dfp-subtitle">Verifikasi akun Anda menggunakan kode OTP 6 digit via Email atau WhatsApp.</p>
                </div>
            </div>
            <span id="dfp-step-badge" class="shrink-0 text-xs font-semibold text-[#0077CC] bg-[#F0F9FF] px-3 py-1 rounded-full">Langkah 1 / 3</span>
        </div>

        <div id="dfp-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

        <div id="dfp-demo-box" class="hidden rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] px-4 py-3.5 text-xs text-[#0B3154] space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-[#005EA3]">Mode Hybrid Lokal — Kode OTP Reset Anda:</span>
                <button type="button" id="dfp-fill-otp" class="text-xs font-semibold text-[#0077CC] hover:underline">Isi Otomatis</button>
            </div>
            <p id="dfp-demo-code" class="font-mono text-2xl font-bold tracking-[0.28em] text-[#0B3154]">------</p>
            <p class="text-[11px] text-[#475569]">Setelah SMTP / WA Gateway aktif di produksi, kode dikirim langsung ke Email/WhatsApp pengguna.</p>
        </div>

        <!-- Step 1: Request OTP -->
        <form id="dfp-step-1" class="space-y-4" novalidate>
            <div>
                <label for="dfp-identifier" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">
                    Email atau Nomor WhatsApp Terdaftar
                </label>
                <input id="dfp-identifier" type="text" required placeholder="contoh@email.com atau 0812xxxxxxxx"
                       class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]" />
            </div>
            <button type="submit" id="dfp-req-btn"
                    class="w-full py-3.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                Kirim Kode OTP 6 Digit
            </button>
        </form>

        <!-- Step 2: Verify OTP First -->
        <form id="dfp-step-2" class="hidden space-y-4" novalidate>
            <div class="flex items-center justify-between text-xs text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5">
                <span>Akun target: <strong id="dfp-target" class="text-[#0B3154]">-</strong></span>
                <button type="button" id="dfp-back" class="font-semibold text-[#0077CC] hover:underline">Ubah Akun</button>
            </div>
            <div>
                <label for="dfp-otp" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Kode OTP (6 Digit)</label>
                <input id="dfp-otp" type="text" inputmode="numeric" maxlength="6" required placeholder="000000"
                       class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] font-mono text-base tracking-[0.24em] text-[#0B3154]" />
            </div>
            <button type="submit" id="dfp-verify-btn"
                    class="w-full py-3.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                Verifikasi Kode OTP
            </button>
            <button type="button" id="dfp-resend"
                    class="w-full py-2.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-[#475569] hover:bg-[#F8FAFC]">
                Kirim Ulang Kode OTP
            </button>
        </form>

        <!-- Step 3: Set New Password (Unlocked Only After Verified OTP) -->
        <form id="dfp-step-3" class="hidden space-y-4" novalidate>
            <div class="flex items-center gap-2 rounded-xl bg-[#ECFDF3] border border-[#BBF7D0] px-3.5 py-2.5 text-xs text-[#166534] font-medium">
                <span class="material-symbols-outlined text-[16px]">verified_user</span>
                <span>Kode OTP terverifikasi untuk <strong id="dfp-verified-target">-</strong></span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="dfp-pass" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Kata Sandi Baru</label>
                    <input id="dfp-pass" type="password" minlength="8" required placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]" />
                </div>
                <div>
                    <label for="dfp-pass-conf" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Konfirmasi Sandi</label>
                    <input id="dfp-pass-conf" type="password" minlength="8" required placeholder="Ulangi kata sandi"
                           class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]" />
                </div>
            </div>
            <p class="text-xs text-[#64748B]">Kata sandi baru minimal 8 karakter dan tidak boleh sama dengan kata sandi sebelumnya.</p>
            <button type="submit" id="dfp-reset-btn"
                    class="w-full py-3.5 rounded-xl bg-[#2E9E5B] hover:bg-[#238148] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-between text-sm">
            <span class="text-[#64748B]">Ingat kata sandi Anda?</span>
            <a href="/desktop/login" class="font-semibold text-[#0077CC] hover:underline">Kembali ke Masuk</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const alertBox = document.getElementById('dfp-alert');
    const demoBox = document.getElementById('dfp-demo-box');
    const demoCode = document.getElementById('dfp-demo-code');
    const stepBadge = document.getElementById('dfp-step-badge');
    const headingEl = document.getElementById('dfp-heading');
    const subtitleEl = document.getElementById('dfp-subtitle');
    const step1 = document.getElementById('dfp-step-1');
    const step2 = document.getElementById('dfp-step-2');
    const step3 = document.getElementById('dfp-step-3');
    const idInput = document.getElementById('dfp-identifier');
    const otpInput = document.getElementById('dfp-otp');
    const passInput = document.getElementById('dfp-pass');
    const confInput = document.getElementById('dfp-pass-conf');
    const reqBtn = document.getElementById('dfp-req-btn');
    const verifyBtn = document.getElementById('dfp-verify-btn');
    const resetBtn = document.getElementById('dfp-reset-btn');
    const targetEl = document.getElementById('dfp-target');
    const verifiedTargetEl = document.getElementById('dfp-verified-target');

    let activeId = '';
    let verifiedResetToken = '';
    let lastOtp = '';

    function showStep(n) {
        step1.classList.toggle('hidden', n !== 1);
        step2.classList.toggle('hidden', n !== 2);
        step3.classList.toggle('hidden', n !== 3);
        stepBadge.textContent = `Langkah ${n} / 3`;
        if (n === 1) {
            headingEl.textContent = 'Atur Ulang Kata Sandi';
            subtitleEl.textContent = 'Verifikasi akun Anda menggunakan kode OTP 6 digit via Email atau WhatsApp.';
        } else if (n === 2) {
            headingEl.textContent = 'Verifikasi Kode OTP';
            subtitleEl.textContent = 'Masukkan 6 digit kode OTP terlebih dahulu untuk membuka akses atur ulang kata sandi.';
        } else {
            headingEl.textContent = 'Buat Kata Sandi Baru';
            subtitleEl.textContent = 'Kata sandi baru minimal 8 karakter dan harus berbeda dari kata sandi sebelumnya.';
        }
    }

    function showAlert(msg, type = 'error') {
        alertBox.className = 'px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    async function sendOtp(identifier) {
        alertBox.classList.add('hidden');
        reqBtn.disabled = true;
        reqBtn.textContent = 'Mengirim...';
        try {
            const res = await fetch('/api/forgot-password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ identifier }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal mengirim kode OTP.');
                return;
            }
            activeId = identifier;
            verifiedResetToken = '';
            targetEl.textContent = data.masked_target || identifier;
            showStep(2);
            showAlert(data.message, 'success');
            if (data.demo_otp) {
                lastOtp = data.demo_otp;
                demoCode.textContent = data.demo_otp;
                demoBox.classList.remove('hidden');
            } else {
                demoBox.classList.add('hidden');
            }
            otpInput.value = '';
            otpInput.focus();
        } catch (err) {
            showAlert('Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            reqBtn.disabled = false;
            reqBtn.textContent = 'Kirim Kode OTP 6 Digit';
        }
    }

    step1.addEventListener('submit', (e) => {
        e.preventDefault();
        const val = idInput.value.trim();
        if (!val) return showAlert('Masukkan email atau nomor WhatsApp Anda.');
        sendOtp(val);
    });

    document.getElementById('dfp-resend').addEventListener('click', () => {
        if (activeId) sendOtp(activeId);
    });

    document.getElementById('dfp-back').addEventListener('click', () => {
        verifiedResetToken = '';
        demoBox.classList.add('hidden');
        alertBox.classList.add('hidden');
        showStep(1);
    });

    document.getElementById('dfp-fill-otp').addEventListener('click', () => {
        if (lastOtp) otpInput.value = lastOtp;
    });

    step2.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        const otp = otpInput.value.trim();
        if (otp.length !== 6) return showAlert('Kode OTP harus 6 digit angka.');

        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Memverifikasi...';
        try {
            const res = await fetch('/api/forgot-password/verify-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ identifier: activeId, otp }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Kode OTP tidak valid.');
                return;
            }
            verifiedResetToken = data.reset_token || '';
            verifiedTargetEl.textContent = data.masked_target || targetEl.textContent;
            demoBox.classList.add('hidden');
            showStep(3);
            showAlert(data.message || 'Kode OTP terverifikasi.', 'success');
            passInput.focus();
        } catch (err) {
            showAlert('Terjadi kesalahan jaringan.');
        } finally {
            verifyBtn.disabled = false;
            verifyBtn.textContent = 'Verifikasi Kode OTP';
        }
    });

    step3.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        const password = passInput.value;
        const password_confirmation = confInput.value;

        if (!verifiedResetToken) {
            showAlert('Silakan verifikasi kode OTP terlebih dahulu.');
            showStep(2);
            return;
        }
        if (password.length < 8) return showAlert('Kata sandi baru minimal 8 karakter.');
        if (password !== password_confirmation) return showAlert('Konfirmasi kata sandi baru tidak cocok.');

        resetBtn.disabled = true;
        resetBtn.textContent = 'Menyimpan...';
        try {
            const res = await fetch('/api/reset-password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    identifier: activeId,
                    reset_token: verifiedResetToken,
                    password,
                    password_confirmation,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal memperbarui kata sandi.');
                return;
            }
            verifiedResetToken = '';
            showAlert(data.message || 'Kata sandi berhasil diperbarui!', 'success');
            setTimeout(() => { window.location.replace('/desktop/login?logged_out=1'); }, 1200);
        } catch (err) {
            showAlert('Terjadi kesalahan jaringan.');
        } finally {
            resetBtn.disabled = false;
            resetBtn.textContent = 'Simpan Kata Sandi Baru';
        }
    });
});
</script>
@endpush
