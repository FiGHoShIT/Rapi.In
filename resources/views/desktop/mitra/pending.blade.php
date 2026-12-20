@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Menunggu Verifikasi — Rapi.in Desktop')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-16">
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 sm:p-10 text-center space-y-5">
        <div id="status-icon-wrap" class="w-16 h-16 rounded-full bg-[#FEF3C7] text-[#B45309] flex items-center justify-center mx-auto">
            <span id="status-icon" class="material-symbols-outlined text-[34px]">hourglass_top</span>
        </div>
        <h1 id="status-title" class="text-2xl font-extrabold text-[#0B3154]">Menunggu Verifikasi Admin</h1>
        <p id="status-desc" class="text-sm text-[#64748B] leading-relaxed">
            Dokumen KTP dan SKCK Anda sedang ditinjau oleh tim verifikasi Rapi.in. Anda akan otomatis diarahkan ke Dashboard Clean Hero setelah disetujui.
        </p>

        <div id="rejection-box" class="hidden p-4 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-left text-xs text-[#B91C1C] space-y-1">
            <p class="font-bold">Catatan Penolakan:</p>
            <p id="rejection-reason">-</p>
        </div>

        <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
            <button type="button" id="refresh-status-btn"
                    class="px-5 py-2.5 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">refresh</span>
                <span>Cek Status Sekarang</span>
            </button>
            <a href="/desktop/mitra/verifikasi" id="reupload-btn" class="hidden px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-[#0B3154] text-xs font-semibold">
                Unggah Ulang Dokumen
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.RapiinDesktop.getToken()) {
        window.location.href = '/desktop/login';
        return;
    }

    async function checkStatus() {
        try {
            const res = await fetch('/api/mitra/verifikasi/status', { headers: window.RapiinDesktop.headers() });
            if (!res.ok) return;
            const json = await res.json();
            const status = json.verification_status || json.data?.verification_status || 'pending';

            if (status === 'approved' || status === 'verified') {
                const user = window.RapiinDesktop.getUser() || {};
                user.verification_status = 'approved';
                localStorage.setItem('rapiin_user', JSON.stringify(user));
                window.location.href = '/desktop/mitra/dashboard';
            } else if (status === 'rejected') {
                document.getElementById('status-icon-wrap').className = 'w-16 h-16 rounded-full bg-[#FEF2F2] text-[#DC2626] flex items-center justify-center mx-auto';
                document.getElementById('status-icon').textContent = 'error';
                document.getElementById('status-title').textContent = 'Verifikasi Ditolak';
                document.getElementById('status-desc').textContent = 'Mohon periksa catatan penolakan dan unggah ulang dokumen Anda.';
                document.getElementById('rejection-reason').textContent = json.rejection_reason || 'Dokumen kurang jelas atau tidak sesuai.';
                document.getElementById('rejection-box').classList.remove('hidden');
                document.getElementById('reupload-btn').classList.remove('hidden');
            }
        } catch {}
    }

    document.getElementById('refresh-status-btn').addEventListener('click', checkStatus);
    checkStatus();
    setInterval(checkStatus, 8000);
});
</script>
@endpush
