@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Unggah Dokumen Identitas Clean Hero — Rapi.in Desktop')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12 space-y-8">
    <!-- Step Progress -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
        <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider">
            <span class="text-[#0077CC]">Langkah 2 dari 3</span>
            <span class="text-[#64748B]">Verifikasi Identitas Clean Hero</span>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <div class="h-1.5 rounded-full bg-[#2E9E5B]"></div>
                <p class="text-xs font-semibold text-[#0B3154]">1. Akun Terdaftar</p>
            </div>
            <div class="space-y-1.5">
                <div class="h-1.5 rounded-full bg-[#0077CC]"></div>
                <p class="text-xs font-bold text-[#0077CC]">2. Unggah KTP &amp; SKCK</p>
            </div>
            <div class="space-y-1.5">
                <div class="h-1.5 rounded-full bg-[#E2E8F0]"></div>
                <p class="text-xs font-medium text-[#64748B]">3. Verifikasi Admin</p>
            </div>
        </div>
    </div>

    <div class="space-y-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold">
            <span class="material-symbols-outlined text-[15px]">lock</span>
            Data Terenkripsi &amp; Aman
        </span>
        <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Unggah Dokumen Identitas Clean Hero</h1>
        <p class="text-sm text-[#64748B]">Lampirkan foto KTP dan SKCK asli untuk proses verifikasi Clean Hero resmi Rapi.in.</p>
    </div>

    <div id="verif-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <form id="mitra-verif-form" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- KTP Card -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-[#0077CC]">Wajib</span>
                        <h2 class="text-base font-bold text-[#0B3154]">Foto KTP</h2>
                    </div>
                    <span class="material-symbols-outlined text-[#0077CC] text-[24px]">id_card</span>
                </div>

                <label for="ktp-file" class="flex flex-col items-center justify-center p-6 rounded-xl border-2 border-dashed border-[#CBD5E1] bg-[#F8FAFC] hover:border-[#0077CC] cursor-pointer text-center min-h-[160px] transition-colors">
                    <input id="ktp-file" name="ktp" type="file" accept="image/jpeg,image/png,application/pdf" required class="sr-only"/>
                    <span class="material-symbols-outlined text-[#0077CC] text-[28px] mb-2">cloud_upload</span>
                    <span id="ktp-label" class="text-xs font-bold text-[#0077CC]">Pilih file KTP (JPG, PNG, PDF maks 5MB)</span>
                </label>
            </div>

            <!-- SKCK Card -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-[#0077CC]">Wajib</span>
                        <h2 class="text-base font-bold text-[#0B3154]">Foto SKCK</h2>
                    </div>
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[24px]">verified_user</span>
                </div>

                <label for="skck-file" class="flex flex-col items-center justify-center p-6 rounded-xl border-2 border-dashed border-[#CBD5E1] bg-[#F8FAFC] hover:border-[#0077CC] cursor-pointer text-center min-h-[160px] transition-colors">
                    <input id="skck-file" name="skck" type="file" accept="image/jpeg,image/png,application/pdf" required class="sr-only"/>
                    <span class="material-symbols-outlined text-[#0077CC] text-[28px] mb-2">cloud_upload</span>
                    <span id="skck-label" class="text-xs font-bold text-[#0077CC]">Pilih file SKCK (JPG, PNG, PDF maks 5MB)</span>
                </label>
            </div>
        </div>

        <button type="submit" id="submit-verif-btn"
                class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
            <span>Kirim Dokumen Verifikasi</span>
            <span class="material-symbols-outlined text-[18px]">send</span>
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.href = '/desktop/login';
        return;
    }

    const ktpInput = document.getElementById('ktp-file');
    const skckInput = document.getElementById('skck-file');
    const alertBox = document.getElementById('verif-alert');

    ktpInput.addEventListener('change', () => {
        if (ktpInput.files[0]) document.getElementById('ktp-label').textContent = 'Terpilih: ' + ktpInput.files[0].name;
    });
    skckInput.addEventListener('change', () => {
        if (skckInput.files[0]) document.getElementById('skck-label').textContent = 'Terpilih: ' + skckInput.files[0].name;
    });

    document.getElementById('mitra-verif-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');

        const fd = new FormData();
        if (ktpInput.files[0]) fd.append('ktp', ktpInput.files[0]);
        if (skckInput.files[0]) fd.append('skck', skckInput.files[0]);

        const btn = document.getElementById('submit-verif-btn');
        btn.disabled = true;

        try {
            const res = await fetch('/api/mitra/verifikasi', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + window.RapiinDesktop.getToken(),
                },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) {
                alertBox.className = 'px-4 py-3 rounded-xl border bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C] text-sm font-medium';
                alertBox.textContent = data.message || 'Gagal mengunggah dokumen.';
                alertBox.classList.remove('hidden');
                return;
            }
            window.location.href = '/desktop/mitra/pending';
        } catch {
            alertBox.className = 'px-4 py-3 rounded-xl border bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C] text-sm font-medium';
            alertBox.textContent = 'Terjadi kesalahan jaringan.';
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
@endpush
