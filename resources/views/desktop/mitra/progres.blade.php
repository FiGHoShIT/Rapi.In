@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Progres & Bukti Pekerjaan — Rapi.in Desktop')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="/desktop/mitra/pesanan/{{ $bookingId }}" class="text-xs font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1 mb-2">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>Kembali ke Detail Pesanan</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#0B3154]">Progres &amp; Bukti Foto Pekerjaan</h1>
            <p class="text-xs text-[#64748B]" id="prog-subtitle">Memuat data pesanan...</p>
        </div>
        <span id="prog-status-pill" class="px-4 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold uppercase">-</span>
    </div>

    <div id="prog-alert" class="hidden px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <!-- Step Status Controls -->
    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
        <h2 class="text-base font-bold text-[#0B3154]">1. Perbarui Tahap Pengerjaan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <button type="button" onclick="updateStage('dalam_perjalanan')" class="py-3 px-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#0077CC] text-xs font-bold text-[#0B3154]">
                Dalam Perjalanan
            </button>
            <button type="button" onclick="updateStage('dikerjakan')" class="py-3 px-4 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold">
                Mulai Kerjakan
            </button>
            <button type="button" onclick="updateStage('selesai')" class="py-3 px-4 rounded-xl bg-[#2E9E5B] hover:bg-[#25854B] text-white text-xs font-bold">
                Selesai Dikerjakan (Kirim ke Pelanggan)
            </button>
        </div>
        <div id="d-escrow-wait" class="hidden rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] px-4 py-3 text-xs text-[#0B3154]">
            Pekerjaan selesai di sisi Mitra. Saldo bagian Anda (85%) ditahan aman di Admin sampai pelanggan mengonfirmasi selesai &amp; memberi rating (atau otomatis cair dalam 24 jam tanpa kendala).
        </div>
    </section>

    <!-- Evidence Photo Upload -->
    <form id="evidence-form" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-6">
        <h2 class="text-base font-bold text-[#0B3154]">2. Unggah Bukti Foto Before &amp; After</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase text-[#64748B]">Foto Before (Sebelum Dibersihkan)</label>
                <div id="preview-before" class="aspect-video rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-xs text-[#64748B] overflow-hidden">
                    Belum ada foto
                </div>
                <input id="input-before" type="file" accept="image/*" class="block w-full text-xs text-[#64748B]"/>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase text-[#64748B]">Foto After (Sesudah Dibersihkan)</label>
                <div id="preview-after" class="aspect-video rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-xs text-[#64748B] overflow-hidden">
                    Belum ada foto
                </div>
                <input id="input-after" type="file" accept="image/*" class="block w-full text-xs text-[#64748B]"/>
            </div>
        </div>

        <div>
            <label for="work-notes" class="block text-xs font-bold uppercase text-[#64748B] mb-1.5">Catatan Pekerjaan</label>
            <textarea id="work-notes" rows="2" placeholder="Contoh: Seluruh kamar & kamar mandi selesai dibersihkan menggunakan cairan disinfektan eco."
                      class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#0B3154]"></textarea>
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold">
            Simpan Foto &amp; Catatan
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

    const bookingId = {{ (int) $bookingId }};
    const alertBox = document.getElementById('prog-alert');

    function showAlert(msg, type = 'success') {
        alertBox.className = 'px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    async function loadOrder() {
        const res = await fetch(`/api/mitra/orders/${bookingId}`, { headers: window.RapiinDesktop.headers() });
        if (!res.ok) return;
        const json = await res.json();
        const o = json.order || json.data || json;

        document.getElementById('prog-subtitle').textContent = `${o.booking_code} · ${o.service_package?.name || ''}`;
        document.getElementById('prog-status-pill').textContent = o.escrow_status === 'disputed'
            ? 'MEDIASI ADMIN (SALDO DITAHAN)'
            : (o.status || '').replaceAll('_', ' ');
        const waitBox = document.getElementById('d-escrow-wait');
        if (o.status === 'menunggu_konfirmasi') {
            waitBox.classList.remove('hidden');
            if (o.escrow_status === 'disputed') {
                waitBox.className = 'rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs text-[#991B1B] font-medium';
                waitBox.textContent = 'Saldo sedang ditahan karena pelanggan melaporkan kendala. Admin akan menghubungi Anda via WhatsApp untuk mediasi.';
            }
        } else {
            waitBox.classList.add('hidden');
        }

        const ev = o.evidence;
        function renderSafePhoto(boxId, rawUrl, altText) {
            const safeUrl = window.RapiinDesktop.safeMediaUrl(rawUrl);
            if (!safeUrl) return;
            const box = document.getElementById(boxId);
            if (!box) return;
            box.textContent = '';
            const img = document.createElement('img');
            img.src = safeUrl;
            img.alt = altText;
            img.className = 'w-full h-full object-cover';
            box.appendChild(img);
        }
        if (ev?.before_photo_url || ev?.before_photo_path) {
            renderSafePhoto('preview-before', ev.before_photo_url || `/storage/${ev.before_photo_path}`, 'Before');
        }
        if (ev?.after_photo_url || ev?.after_photo_path) {
            renderSafePhoto('preview-after', ev.after_photo_url || `/storage/${ev.after_photo_path}`, 'After');
        }
        if (ev?.work_notes) {
            document.getElementById('work-notes').value = ev.work_notes;
        }
    }

    window.updateStage = async (status) => {
        const notes = document.getElementById('work-notes').value.trim();
        const res = await fetch(`/api/bookings/${bookingId}/progress`, {
            method: 'PATCH',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({ status, work_notes: notes || null }),
        });
        const data = await res.json();
        if (!res.ok) {
            showAlert(data.message || 'Gagal memperbarui status.', 'error');
            return;
        }
        showAlert(data.message || ('Status pekerjaan berhasil diperbarui menjadi: ' + status.replaceAll('_', ' ')));
        await loadOrder();
    };

    document.getElementById('evidence-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData();
        const bFile = document.getElementById('input-before').files[0];
        const aFile = document.getElementById('input-after').files[0];
        if (bFile) fd.append('before_photo', bFile);
        if (aFile) fd.append('after_photo', aFile);
        const notes = document.getElementById('work-notes').value.trim();
        if (notes) fd.append('work_notes', notes);

        const res = await fetch(`/api/bookings/${bookingId}/evidences`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.RapiinDesktop.getToken() },
            body: fd,
        });
        const data = await res.json();
        if (!res.ok) {
            showAlert(data.message || 'Gagal mengunggah bukti foto.', 'error');
            return;
        }
        showAlert('Bukti foto & catatan berhasil disimpan!');
        await loadOrder();
    });

    loadOrder();
});
</script>
@endpush
