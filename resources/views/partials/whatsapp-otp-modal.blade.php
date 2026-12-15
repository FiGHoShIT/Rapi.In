<!-- Modal Login WhatsApp OTP (Dipakai di Mobile & Desktop Login) -->
<div id="wa-otp-modal" class="hidden fixed inset-0 z-[70] bg-[#0B3154]/45 backdrop-blur-xs items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4 shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">chat</span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-[#0B3154]">Masuk dengan WhatsApp</h3>
                    <p class="text-xs text-[#64748B]">Verifikasi cepat dengan kode OTP 6 digit</p>
                </div>
            </div>
            <button type="button" id="wa-modal-close" aria-label="Tutup"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-[#64748B] hover:bg-[#F1F5F9]">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div id="wa-otp-alert" class="hidden rounded-xl border px-3.5 py-2.5 text-xs font-medium"></div>

        <div id="wa-demo-box" class="hidden rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] px-3.5 py-3 text-xs text-[#0B3154] space-y-1">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-[#005EA3]">Mode Hybrid Lokal — Kode OTP Anda:</span>
                <button type="button" id="wa-fill-otp" class="text-xs font-semibold text-[#0077CC] underline">Isi Otomatis</button>
            </div>
            <p id="wa-demo-code" class="font-mono text-xl font-bold tracking-[0.26em] text-[#0B3154]">------</p>
        </div>

        <!-- Step 1: Nomor WhatsApp -->
        <form id="wa-step-1" class="space-y-3.5" novalidate>
            <div>
                <label for="wa-phone-input" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Nomor WhatsApp</label>
                <input id="wa-phone-input" type="tel" required placeholder="0812xxxxxxxx"
                       class="w-full h-11 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]" />
            </div>
            <button type="submit" id="wa-req-btn"
                    class="w-full h-11 rounded-full bg-[#2E9E5B] hover:bg-[#238148] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                Kirim Kode OTP WhatsApp
            </button>
        </form>

        <!-- Step 2: Kode OTP -->
        <form id="wa-step-2" class="hidden space-y-3.5" novalidate>
            <div class="flex items-center justify-between text-xs text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3 py-2">
                <span>Nomor: <strong id="wa-target-phone" class="text-[#0B3154]">-</strong></span>
                <button type="button" id="wa-change-phone" class="text-[#0077CC] font-semibold">Ganti</button>
            </div>
            <div id="wa-name-wrap" class="hidden">
                <label for="wa-name-input" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Nama Lengkap (Akun Baru)</label>
                <input id="wa-name-input" type="text" placeholder="Masukkan nama Anda"
                       class="w-full h-11 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none text-sm text-[#0B3154]" />
            </div>
            <div>
                <label for="wa-otp-input" class="block text-xs font-semibold text-[#0B3154] mb-1.5">Kode OTP (6 Digit)</label>
                <input id="wa-otp-input" type="text" inputmode="numeric" maxlength="6" required placeholder="000000"
                       class="w-full h-11 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:border-[#0077CC] focus:outline-none font-mono text-base tracking-[0.25em] text-[#0B3154]" />
            </div>
            <button type="submit" id="wa-verify-btn"
                    class="w-full h-11 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white font-semibold text-sm transition-colors disabled:opacity-60">
                Verifikasi &amp; Masuk
            </button>
            <button type="button" id="wa-resend-btn"
                    class="w-full h-9 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                Kirim Ulang Kode OTP
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('wa-otp-modal');
    if (!modal) return;

    const closeBtn = document.getElementById('wa-modal-close');
    const alertBox = document.getElementById('wa-otp-alert');
    const demoBox = document.getElementById('wa-demo-box');
    const demoCode = document.getElementById('wa-demo-code');
    const fillOtpBtn = document.getElementById('wa-fill-otp');
    const step1 = document.getElementById('wa-step-1');
    const step2 = document.getElementById('wa-step-2');
    const phoneInput = document.getElementById('wa-phone-input');
    const nameWrap = document.getElementById('wa-name-wrap');
    const nameInput = document.getElementById('wa-name-input');
    const otpInput = document.getElementById('wa-otp-input');
    const targetPhoneEl = document.getElementById('wa-target-phone');
    const reqBtn = document.getElementById('wa-req-btn');
    const verifyBtn = document.getElementById('wa-verify-btn');

    let currentMode = 'mobile';
    let activePhone = '';
    let lastDemoOtp = '';

    function showAlert(msg, type) {
        alertBox.className = 'rounded-xl border px-3.5 py-2.5 text-xs font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    function resetModal() {
        alertBox.classList.add('hidden');
        demoBox.classList.add('hidden');
        step2.classList.add('hidden');
        step1.classList.remove('hidden');
        nameWrap.classList.add('hidden');
        otpInput.value = '';
        lastDemoOtp = '';
    }

    window.openWhatsappOtpModal = function (mode) {
        currentMode = mode === 'desktop' ? 'desktop' : 'mobile';
        resetModal();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        phoneInput.focus();
    };

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    async function requestWaOtp(phone) {
        alertBox.classList.add('hidden');
        reqBtn.disabled = true;
        reqBtn.textContent = 'Mengirim OTP...';
        try {
            const res = await fetch('/api/auth/whatsapp/request-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ phone }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal mengirim OTP WhatsApp.', 'error');
                return;
            }
            activePhone = data.phone || phone;
            targetPhoneEl.textContent = data.masked_target || activePhone;
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
            if (!data.is_registered) {
                nameWrap.classList.remove('hidden');
            } else {
                nameWrap.classList.add('hidden');
            }
            showAlert(data.message, 'success');
            if (data.demo_otp) {
                lastDemoOtp = data.demo_otp;
                demoCode.textContent = data.demo_otp;
                demoBox.classList.remove('hidden');
            } else {
                demoBox.classList.add('hidden');
            }
            otpInput.focus();
        } catch (err) {
            showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
        } finally {
            reqBtn.disabled = false;
            reqBtn.textContent = 'Kirim Kode OTP WhatsApp';
        }
    }

    step1.addEventListener('submit', (e) => {
        e.preventDefault();
        const phone = phoneInput.value.trim();
        if (!phone) return showAlert('Masukkan nomor WhatsApp Anda.', 'error');
        requestWaOtp(phone);
    });

    document.getElementById('wa-resend-btn').addEventListener('click', () => {
        if (activePhone) requestWaOtp(activePhone);
    });

    document.getElementById('wa-change-phone').addEventListener('click', () => {
        resetModal();
        phoneInput.focus();
    });

    fillOtpBtn.addEventListener('click', () => {
        if (lastDemoOtp) otpInput.value = lastDemoOtp;
    });

    step2.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        const otp = otpInput.value.trim();
        if (otp.length !== 6) return showAlert('Masukkan 6 digit kode OTP.', 'error');

        const rememberCheckbox = document.getElementById('remember-me') || document.getElementById('desktop-remember-me');
        const remember = rememberCheckbox ? rememberCheckbox.checked : true;

        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Memverifikasi...';
        if (window.RapiinMotion) {
            window.RapiinMotion.showLoader('Memverifikasi kode OTP...', 'Menyiapkan akun Rapi.in Anda');
        }
        try {
            const res = await fetch('/api/auth/whatsapp/verify-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    phone: activePhone,
                    otp,
                    name: nameInput.value.trim() || null,
                    remember,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                if (window.RapiinMotion) window.RapiinMotion.hideLoader();
                showAlert(data.message || 'Kode OTP tidak valid.', 'error');
                return;
            }
            if (window.RapiinAuth) {
                window.RapiinAuth.saveSession(data.token, data.user, remember);
                window.RapiinAuth.redirectByRole(data.user, data.verification_status, currentMode);
            }
        } catch (err) {
            if (window.RapiinMotion) window.RapiinMotion.hideLoader();
            showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
        } finally {
            verifyBtn.disabled = false;
            verifyBtn.textContent = 'Verifikasi & Masuk';
        }
    });
})();
</script>
