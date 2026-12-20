@extends('layouts.desktop', ['navMode' => 'auth'])

@section('title', 'Daftar Akun — Rapi.in Desktop')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center px-6 py-10">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
        <!-- Left Info Panel -->
        <div class="lg:col-span-5 bg-[#F8FAFC] border-b lg:border-b-0 lg:border-r border-[#E2E8F0] p-10 flex flex-col justify-between">
            <div>
                <img src="/images/logo-rapiin.png" alt="Rapi.in Logo" class="h-10 w-10 rounded-xl object-contain mb-6"/>
                <h1 class="text-2xl font-extrabold text-[#0B3154] tracking-tight mb-3">
                    Bergabung Bersama Rapi.in
                </h1>
                <p class="text-sm text-[#64748B] leading-relaxed mb-8">
                    Pilih peran Anda dan mulai nikmati layanan kebersihan profesional ramah lingkungan ataupun peluang penghasilan sebagai Clean Hero Rapi.in.
                </p>

                <div class="space-y-4">
                    <div class="p-4 rounded-xl bg-white border border-[#E2E8F0]">
                        <div class="flex items-center gap-2 font-bold text-sm text-[#0B3154] mb-1">
                            <span class="material-symbols-outlined text-[#0077CC] text-[18px]">home</span>
                            <span>Untuk Pelanggan</span>
                        </div>
                        <p class="text-xs text-[#64748B]">Kalkulasi harga instan, pilih jam layanan fleksibel, dan lacak progres secara real-time.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#E2E8F0]">
                        <div class="flex items-center gap-2 font-bold text-sm text-[#0B3154] mb-1">
                            <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]">cleaning_services</span>
                            <span>Untuk Clean Hero Kebersihan</span>
                        </div>
                        <p class="text-xs text-[#64748B]">Atur jam kerja fleksibel, terima pesanan sekitar, dan pantau pendapatan transparan.</p>
                    </div>
                </div>
            </div>

            <p class="mt-8 text-xs text-[#64748B]">
                Sudah punya akun? <a href="/desktop/login" class="font-semibold text-[#0077CC] hover:underline">Masuk di sini</a>
            </p>
        </div>

        <!-- Right Register Form -->
        <div class="lg:col-span-7 p-8 sm:p-10">
            <h2 class="text-xl font-bold text-[#0B3154]">Buat Akun Baru</h2>
            <p class="text-sm text-[#64748B] mt-1">Lengkapi data diri Anda di bawah ini.</p>

            <div id="register-alert" class="hidden mt-4 px-4 py-3 rounded-xl border text-sm font-medium"></div>

            <form id="desktop-register-form" class="mt-6 space-y-4">
                <!-- Role selector -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="customer" checked class="sr-only peer"/>
                            <div class="p-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] peer-checked:bg-[#F0F9FF] peer-checked:border-[#0077CC] flex items-center gap-2.5 transition-colors">
                                <span class="material-symbols-outlined text-[#0077CC] text-[20px]">person</span>
                                <div>
                                    <p class="text-sm font-bold text-[#0B3154]">Pelanggan</p>
                                    <p class="text-[11px] text-[#64748B]">Pesan layanan bersih</p>
                                </div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="mitra" class="sr-only peer"/>
                            <div class="p-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] peer-checked:bg-[#ECFDF3] peer-checked:border-[#2E9E5B] flex items-center gap-2.5 transition-colors">
                                <span class="material-symbols-outlined text-[#2E9E5B] text-[20px]">badge</span>
                                <div>
                                    <p class="text-sm font-bold text-[#0B3154]">Clean Hero</p>
                                    <p class="text-[11px] text-[#64748B]">Terima order &amp; penghasilan</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="reg-name" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Nama Lengkap</label>
                    <input id="reg-name" type="text" required placeholder="Nama lengkap sesuai KTP"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-email" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Email</label>
                        <input id="reg-email" type="email" required placeholder="nama@email.com"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label for="reg-phone" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Nomor HP / WhatsApp</label>
                        <input id="reg-phone" type="text" required placeholder="0812xxxxxxxx"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-password" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Kata Sandi</label>
                        <input id="reg-password" type="password" required minlength="8" placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                    </div>
                    <div>
                        <label for="reg-password-confirm" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Konfirmasi Sandi</label>
                        <input id="reg-password-confirm" type="password" required minlength="8" placeholder="Ulangi kata sandi"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] focus:ring-2 focus:ring-[#0077CC]/15 text-sm text-[#0B3154]"/>
                    </div>
                </div>

                <p class="text-xs text-[#64748B] leading-relaxed">
                    Dengan mendaftar, Anda menyetujui
                    <a href="{{ route('legal.terms') }}" class="text-[#0077CC] font-semibold hover:underline">Ketentuan Layanan</a>
                    &amp;
                    <a href="{{ route('legal.privacy') }}" class="text-[#0077CC] font-semibold hover:underline">Kebijakan Privasi</a>
                    Rapi.in.
                </p>

                <button type="submit" id="register-submit-btn"
                        class="w-full mt-2 py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <span>Buat Akun Sekarang</span>
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
                <span class="text-[#64748B]">Sudah punya akun Rapi.in?</span>
                <a href="/desktop/login" class="font-semibold text-[#0077CC] hover:underline">Kembali ke Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('desktop-register-form');
    const alertBox = document.getElementById('register-alert');
    const submitBtn = document.getElementById('register-submit-btn');

    function showAlert(msg, type = 'error') {
        alertBox.className = 'mt-4 px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        submitBtn.disabled = true;

        const role = document.querySelector('input[name="role"]:checked')?.value || 'customer';

        try {
            const res = await fetch('/api/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    name: document.getElementById('reg-name').value.trim(),
                    email: document.getElementById('reg-email').value.trim(),
                    phone: document.getElementById('reg-phone').value.trim(),
                    password: document.getElementById('reg-password').value,
                    password_confirmation: document.getElementById('reg-password-confirm').value,
                    role,
                }),
            });

            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                showAlert(firstErr || data.message || 'Pendaftaran gagal.');
                return;
            }

            if (window.RapiinAuth) { window.RapiinAuth.saveSession(data.token, data.user, true); } else { localStorage.setItem('rapiin_token', data.token); localStorage.setItem('rapiin_user', JSON.stringify(data.user)); }
            showAlert('Akun berhasil dibuat! Mengalihkan...', 'success');

            if (role === 'mitra') {
                window.location.href = '/desktop/mitra/verifikasi';
            } else {
                window.location.href = '/desktop/customer/beranda';
            }
        } catch (err) {
            showAlert('Gagal terhubung ke server.');
        } finally {
            submitBtn.disabled = false;
        }
    });
});
</script>
@endpush
