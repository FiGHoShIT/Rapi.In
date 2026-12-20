@extends('layouts.desktop', ['navMode' => 'auth'])

@section('title', 'Masuk Akun — Rapi.in Desktop')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
        <!-- Left Brand Panel -->
        <div class="lg:col-span-5 bg-[#0B3154] text-white p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/10 text-xs font-semibold mb-8">
                    <span class="w-2 h-2 rounded-full bg-[#2E9E5B]"></span>
                    <span>Layanan Eco-Cleaning #1</span>
                </div>
                <h1 class="text-3xl font-extrabold leading-tight tracking-tight mb-4">
                    Kebersihan Rumah Terjaga, Bumi Tetap Lestari.
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Pesan Clean Hero terverifikasi untuk perawatan kos, apartemen, maupun rumah Anda dengan cairan pembersih ramah lingkungan dan harga transparan.
                </p>
            </div>

            <div class="mt-10 pt-8 border-t border-white/15 space-y-3 text-xs text-slate-300">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]">verified_user</span>
                    <span>100% Clean Hero Terverifikasi KTP &amp; SKCK</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]">eco</span>
                    <span>Formula Pembersih Biodegradable &amp; Aman Anak</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]">photo_camera</span>
                    <span>Laporan Bukti Foto Before &amp; After Transparan</span>
                </div>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-2">
                <img src="/images/logo-rapiin.png" alt="Rapi.in Logo" class="h-9 w-9 rounded-lg object-contain"/>
                <div>
                    <h2 class="text-2xl font-bold text-[#0B3154] tracking-tight">Masuk ke Akun Rapi.in</h2>
                    <p class="text-sm text-[#64748B]">Masuk sebagai Pelanggan, Clean Hero, atau Admin.</p>
                </div>
            </div>

            <div id="login-alert" class="hidden mt-5 px-4 py-3 rounded-xl border text-sm font-medium"></div>

            <form id="desktop-login-form" class="mt-6 space-y-5">
                <div>
                    <label for="login-identifier" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">
                        Email atau Nomor HP
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-[#64748B] text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2">person</span>
                        <input id="login-identifier" type="text" required autocomplete="username"
                               placeholder="contoh@email.com atau 0812xxxxxxxx"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                    </div>
                </div>

                <div>
                    <label for="login-password" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-[#64748B] text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2">lock</span>
                        <input id="login-password" type="password" required autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="w-full pl-11 pr-11 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                        <button type="button" id="toggle-password"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#64748B] hover:text-[#0B3154]">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs font-medium text-[#475569]">
                        <input id="desktop-remember-me" type="checkbox" class="w-4 h-4 rounded accent-[#0077CC] cursor-pointer" />
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="{{ route('desktop.password.forgot') }}" class="text-xs font-semibold text-[#0077CC] hover:underline">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" id="login-submit-btn"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <span>Masuk Sekarang</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <div class="relative my-5 flex items-center justify-center">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-[#E2E8F0]"></div></div>
                <span class="relative px-3 bg-white text-xs font-medium text-[#64748B]">atau masuk lebih cepat dengan</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" id="desktop-google-login-btn"
                        class="h-11 px-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#0B3154] text-sm font-semibold flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                    </svg>
                    <span>Google</span>
                </button>
                <button type="button" id="desktop-whatsapp-login-btn"
                        class="h-11 px-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#ECFDF3] hover:border-[#BBF7D0] text-[#0B3154] text-sm font-semibold flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-4 h-4 shrink-0 text-[#2E9E5B]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.45 0-2.87-.38-4.12-1.1l-.3-.17-3.12.82.83-3.04-.19-.3a8.216 8.216 0 0 1-1.26-4.45c0-4.54 3.7-8.24 8.24-8.24m4.52 11.59c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.07-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.39-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.12.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.53.61.2 1.16.17 1.6-.11.49-.31 1.47-1.2 1.68-1.76.2-.56.2-1.04.14-1.16-.06-.13-.22-.2-.47-.33z"/>
                    </svg>
                    <span>WhatsApp</span>
                </button>
            </div>

            <div class="mt-6 pt-6 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
                <span class="text-[#64748B]">Belum punya akun Rapi.in?</span>
                <a href="/desktop/register" class="font-semibold text-[#0077CC] hover:underline">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('desktop-login-form');
    const alertBox = document.getElementById('login-alert');
    const toggleBtn = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('login-password');
    const submitBtn = document.getElementById('login-submit-btn');

    toggleBtn?.addEventListener('click', () => {
        const isPass = passwordInput.type === 'password';
        passwordInput.type = isPass ? 'text' : 'password';
        toggleBtn.querySelector('.material-symbols-outlined').textContent = isPass ? 'visibility_off' : 'visibility';
    });

    function showAlert(message, type = 'error') {
        alertBox.className = 'mt-5 px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-70');
        if (window.RapiinMotion) {
            window.RapiinMotion.showLoader('Memverifikasi akun...', 'Menyiapkan akses Rapi.in Anda');
        }

        try {
            const res = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    login: document.getElementById('login-identifier').value.trim(),
                    password: passwordInput.value,
                    remember: document.getElementById('desktop-remember-me')?.checked || false,
                }),
            });

            const data = await res.json();
            if (!res.ok) {
                if (window.RapiinMotion) window.RapiinMotion.hideLoader();
                showAlert(data.message || 'Email/HP atau kata sandi salah.');
                return;
            }

            const remember = document.getElementById('desktop-remember-me')?.checked || false;
            if (window.RapiinAuth) {
                window.RapiinAuth.saveSession(data.token, data.user, remember);
                showAlert('Login berhasil! Mengarahkan ke dashboard...', 'success');
                window.RapiinAuth.redirectByRole(data.user, data.verification_status, 'desktop');
                return;
            }
            localStorage.setItem('rapiin_token', data.token);
            localStorage.setItem('rapiin_user', JSON.stringify(data.user));
            showAlert('Login berhasil! Mengarahkan ke dashboard...', 'success');

            const role = data.user?.role;
            if (role === 'admin') {
                window.location.href = '/admin/dashboard';
            } else if (role === 'mitra') {
                const status = data.verification_status || data.user?.verification_status || 'unverified';
                if (status === 'approved') {
                    window.location.href = '/desktop/mitra/dashboard';
                } else if (status === 'pending') {
                    window.location.href = '/desktop/mitra/pending';
                } else {
                    window.location.href = '/desktop/mitra/verifikasi';
                }
            } else {
                window.location.href = '/desktop/customer/beranda';
            }
        } catch (err) {
            if (window.RapiinMotion) window.RapiinMotion.hideLoader();
            showAlert('Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-70');
        }
    });

    document.getElementById('desktop-google-login-btn')?.addEventListener('click', () => {
        const remember = document.getElementById('desktop-remember-me')?.checked ? '1' : '0';
        const url = `/auth/google/redirect?mode=desktop&remember=${remember}`;
        if (window.RapiinMotion) {
            window.RapiinMotion.navigateWithLoader(url, 'Menghubungkan ke Google...', 'Mengalihkan ke akun Google Anda', 420);
            return;
        }
        window.location.href = url;
    });

    document.getElementById('desktop-whatsapp-login-btn')?.addEventListener('click', () => {
        if (typeof window.openWhatsappOtpModal === 'function') {
            window.openWhatsappOtpModal('desktop');
        }
    });

    const params = new URLSearchParams(window.location.search);
    if (params.get('google_error')) {
        showAlert(params.get('google_error'), 'error');
    }

    if (window.RapiinAuth) {
        window.RapiinAuth.restoreSavedSession('desktop');
    }
});
</script>
@include('partials.whatsapp-otp-modal')
@endpush
