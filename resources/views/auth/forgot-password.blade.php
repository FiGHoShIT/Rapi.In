<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <title>Lupa Kata Sandi - Rapi.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .material-symbols-outlined { font-family: 'Material Symbols Outlined', sans-serif !important; }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
    </style>
    <script src="/js/rapiin-motion.js?v=2.2"></script>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen flex flex-col">
    <header class="fixed top-0 inset-x-0 z-50 bg-white border-b border-[#E2E8F0] pt-safe">
        <div class="h-16 max-w-md mx-auto px-4 flex items-center justify-between">
            <a href="{{ route('login') }}" class="w-10 h-10 rounded-xl flex items-center justify-center text-[#0B3154] hover:bg-[#F1F5F9]" aria-label="Kembali ke Masuk">
                <span class="material-symbols-outlined text-[22px]">arrow_back</span>
            </a>
            <span class="text-base font-semibold text-[#0B3154]">Atur Ulang Kata Sandi</span>
            <span id="fp-step-badge" class="text-xs font-semibold text-[#0077CC] bg-[#F0F9FF] px-2.5 py-1 rounded-full">1 / 3</span>
        </div>
    </header>

    <main class="flex-1 w-full pt-20 pb-10 px-4 pb-safe">
        <div class="w-full max-w-md mx-auto space-y-5">
            <div class="text-center space-y-1.5">
                <img src="/images/logo-rapiin.png" alt="Rapi.in Logo" class="w-14 h-14 mx-auto object-contain" />
                <h1 class="text-xl font-bold text-[#0B3154]" id="fp-heading">Lupa Kata Sandi?</h1>
                <p class="text-xs text-[#64748B]" id="fp-subtitle">Masukkan email atau nomor WhatsApp terdaftar untuk menerima kode OTP 6 digit.</p>
            </div>

            <div id="fp-alert" class="hidden rounded-xl border px-4 py-3 text-xs font-medium"></div>

            <!-- Demo / Hybrid OTP Box (hanya tampil pada mode lokal) -->
            <div id="fp-demo-box" class="hidden rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] px-4 py-3 text-xs text-[#0B3154] space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-semibold text-[#005EA3]">Mode Hybrid Lokal — Kode OTP Anda:</span>
                    <button type="button" id="fp-fill-otp-btn" class="text-[11px] font-semibold text-[#0077CC] underline">Isi Otomatis</button>
                </div>
                <p id="fp-demo-code" class="font-mono text-xl font-bold tracking-[0.28em] text-[#0B3154]">------</p>
                <p class="text-[11px] text-[#475569]">Setelah SMTP / WA Gateway aktif di produksi, kode dikirim langsung ke Email/WhatsApp asli.</p>
            </div>

            <!-- Step 1: Request OTP -->
            <section id="fp-step-1" class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                <form id="fp-request-form" class="space-y-4" novalidate>
                    <div>
                        <label for="fp-identifier" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Email atau Nomor WhatsApp</label>
                        <input id="fp-identifier" type="text" required placeholder="contoh@email.com atau 0812xxxx"
                               class="w-full h-12 px-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]" />
                    </div>
                    <button type="submit" id="fp-request-btn"
                            class="w-full h-12 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                        Kirim Kode OTP
                    </button>
                </form>
            </section>

            <!-- Step 2: Verify OTP First -->
            <section id="fp-step-2" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between text-xs text-[#64748B]">
                    <span>Target: <strong id="fp-target-label" class="text-[#0B3154]">-</strong></span>
                    <button type="button" id="fp-change-target" class="text-[#0077CC] font-semibold">Ubah</button>
                </div>

                <form id="fp-verify-form" class="space-y-3.5" novalidate>
                    <div>
                        <label for="fp-otp" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Kode OTP (6 Digit)</label>
                        <input id="fp-otp" type="text" inputmode="numeric" maxlength="6" required placeholder="Masukkan 6 digit kode"
                               class="w-full h-12 px-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm font-mono tracking-[0.2em] text-[#0B3154]" />
                    </div>
                    <button type="submit" id="fp-verify-btn"
                            class="w-full h-12 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                        Verifikasi Kode OTP
                    </button>
                    <button type="button" id="fp-resend-btn"
                            class="w-full h-10 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        Kirim Ulang Kode OTP
                    </button>
                </form>
            </section>

            <!-- Step 3: Set New Password (Unlocked Only After Verified OTP) -->
            <section id="fp-step-3" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-4">
                <div class="flex items-center gap-2 rounded-xl bg-[#ECFDF3] border border-[#BBF7D0] px-3 py-2 text-xs text-[#166534] font-medium">
                    <span class="material-symbols-outlined text-[16px]">verified_user</span>
                    <span>OTP terverifikasi untuk <strong id="fp-verified-target">-</strong></span>
                </div>

                <form id="fp-reset-form" class="space-y-3.5" novalidate>
                    <div>
                        <label for="fp-password" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Kata Sandi Baru</label>
                        <input id="fp-password" type="password" minlength="8" required placeholder="Minimal 8 karakter & berbeda dari sandi lama"
                               class="w-full h-12 px-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]" />
                    </div>
                    <div>
                        <label for="fp-password-confirm" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input id="fp-password-confirm" type="password" minlength="8" required placeholder="Ulangi kata sandi baru"
                               class="w-full h-12 px-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]" />
                    </div>
                    <p class="text-[11px] text-[#64748B]">Kata sandi baru minimal 8 karakter dan tidak boleh sama dengan kata sandi sebelumnya.</p>
                    <button type="submit" id="fp-reset-btn"
                            class="w-full h-12 rounded-full bg-[#2E9E5B] hover:bg-[#238148] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                        Simpan Kata Sandi Baru
                    </button>
                </form>
            </section>

            <p class="text-center text-xs text-[#64748B]">
                Sudah ingat kata sandi? <a href="{{ route('login') }}" class="text-[#0077CC] font-semibold hover:underline">Masuk kembali</a>
            </p>
        </div>
    </main>

    @include('partials.device-switch-footer')

    <script>
        (function () {
            const alertBox = document.getElementById('fp-alert');
            const demoBox = document.getElementById('fp-demo-box');
            const demoCodeEl = document.getElementById('fp-demo-code');
            const stepBadge = document.getElementById('fp-step-badge');
            const headingEl = document.getElementById('fp-heading');
            const subtitleEl = document.getElementById('fp-subtitle');
            const step1 = document.getElementById('fp-step-1');
            const step2 = document.getElementById('fp-step-2');
            const step3 = document.getElementById('fp-step-3');
            const idInput = document.getElementById('fp-identifier');
            const otpInput = document.getElementById('fp-otp');
            const pwdInput = document.getElementById('fp-password');
            const pwdConfInput = document.getElementById('fp-password-confirm');
            const targetLabel = document.getElementById('fp-target-label');
            const verifiedTargetLabel = document.getElementById('fp-verified-target');
            const reqBtn = document.getElementById('fp-request-btn');
            const verifyBtn = document.getElementById('fp-verify-btn');
            const resetBtn = document.getElementById('fp-reset-btn');

            let activeIdentifier = '';
            let verifiedResetToken = '';
            let lastDemoOtp = '';

            function showStep(n) {
                step1.classList.toggle('hidden', n !== 1);
                step2.classList.toggle('hidden', n !== 2);
                step3.classList.toggle('hidden', n !== 3);
                stepBadge.textContent = `${n} / 3`;
                if (n === 1) {
                    headingEl.textContent = 'Lupa Kata Sandi?';
                    subtitleEl.textContent = 'Masukkan email atau nomor WhatsApp terdaftar untuk menerima kode OTP 6 digit.';
                } else if (n === 2) {
                    headingEl.textContent = 'Verifikasi Kode OTP';
                    subtitleEl.textContent = 'Masukkan 6 digit kode OTP terlebih dahulu untuk membuka akses atur ulang kata sandi.';
                } else {
                    headingEl.textContent = 'Buat Kata Sandi Baru';
                    subtitleEl.textContent = 'Gunakan kata sandi baru yang kuat dan berbeda dari kata sandi sebelumnya.';
                }
            }

            function showAlert(msg, type) {
                alertBox.className = 'rounded-xl border px-4 py-3 text-xs font-medium ' + (
                    type === 'success'
                        ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                        : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
                );
                alertBox.textContent = msg;
                alertBox.classList.remove('hidden');
            }

            async function requestOtp(identifier) {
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
                        showAlert(data.message || 'Gagal mengirim kode OTP.', 'error');
                        return;
                    }
                    activeIdentifier = identifier;
                    verifiedResetToken = '';
                    targetLabel.textContent = data.masked_target || identifier;
                    showStep(2);
                    showAlert(data.message, 'success');
                    if (data.demo_otp) {
                        lastDemoOtp = data.demo_otp;
                        demoCodeEl.textContent = data.demo_otp;
                        demoBox.classList.remove('hidden');
                    } else {
                        demoBox.classList.add('hidden');
                    }
                    otpInput.value = '';
                    otpInput.focus();
                } catch (e) {
                    showAlert('Terjadi kesalahan koneksi. Silakan coba lagi.', 'error');
                } finally {
                    reqBtn.disabled = false;
                    reqBtn.textContent = 'Kirim Kode OTP';
                }
            }

            document.getElementById('fp-request-form').addEventListener('submit', (e) => {
                e.preventDefault();
                const val = idInput.value.trim();
                if (!val) {
                    showAlert('Masukkan email atau nomor WhatsApp Anda.', 'error');
                    return;
                }
                requestOtp(val);
            });

            document.getElementById('fp-resend-btn').addEventListener('click', () => {
                if (activeIdentifier) requestOtp(activeIdentifier);
            });

            document.getElementById('fp-change-target').addEventListener('click', () => {
                verifiedResetToken = '';
                demoBox.classList.add('hidden');
                alertBox.classList.add('hidden');
                showStep(1);
            });

            document.getElementById('fp-fill-otp-btn').addEventListener('click', () => {
                if (lastDemoOtp) otpInput.value = lastDemoOtp;
            });

            document.getElementById('fp-verify-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                alertBox.classList.add('hidden');
                const otp = otpInput.value.trim();
                if (otp.length !== 6) {
                    showAlert('Kode OTP harus 6 digit angka.', 'error');
                    return;
                }

                verifyBtn.disabled = true;
                verifyBtn.textContent = 'Memverifikasi...';
                try {
                    const res = await fetch('/api/forgot-password/verify-otp', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ identifier: activeIdentifier, otp }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showAlert(data.message || 'Kode OTP tidak valid.', 'error');
                        return;
                    }
                    verifiedResetToken = data.reset_token || '';
                    verifiedTargetLabel.textContent = data.masked_target || targetLabel.textContent;
                    demoBox.classList.add('hidden');
                    showStep(3);
                    showAlert(data.message || 'Kode OTP terverifikasi.', 'success');
                    pwdInput.focus();
                } catch (err) {
                    showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtn.textContent = 'Verifikasi Kode OTP';
                }
            });

            document.getElementById('fp-reset-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                alertBox.classList.add('hidden');
                const password = pwdInput.value;
                const password_confirmation = pwdConfInput.value;

                if (!verifiedResetToken) {
                    showAlert('Silakan verifikasi kode OTP terlebih dahulu.', 'error');
                    showStep(2);
                    return;
                }
                if (password.length < 8) {
                    showAlert('Kata sandi baru minimal 8 karakter.', 'error');
                    return;
                }
                if (password !== password_confirmation) {
                    showAlert('Konfirmasi kata sandi baru tidak cocok.', 'error');
                    return;
                }

                resetBtn.disabled = true;
                resetBtn.textContent = 'Menyimpan...';
                try {
                    const res = await fetch('/api/reset-password', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            identifier: activeIdentifier,
                            reset_token: verifiedResetToken,
                            password,
                            password_confirmation,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showAlert(data.message || 'Gagal memperbarui kata sandi.', 'error');
                        return;
                    }
                    verifiedResetToken = '';
                    showAlert(data.message || 'Kata sandi berhasil diperbarui!', 'success');
                    setTimeout(() => {
                        window.location.replace('/login?logged_out=1');
                    }, 1200);
                } catch (err) {
                    showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
                } finally {
                    resetBtn.disabled = false;
                    resetBtn.textContent = 'Simpan Kata Sandi Baru';
                }
            });
        })();
    </script>
</body>
</html>
