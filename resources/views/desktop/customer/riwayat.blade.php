@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Riwayat Pesanan — Rapi.in Desktop')

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Aktivitas Kebersihan</p>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Riwayat Pesanan</h1>
            <p class="text-sm text-[#64748B] mt-1">Pantau jadwal aktif, cek bukti before-after, dan pesan ulang Clean Hero favorit Anda.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2" role="tablist">
            @foreach(['semua' => 'Semua', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $key => $label)
            <button type="button" data-filter="{{ $key }}"
                    class="history-tab px-4 py-2 rounded-full text-xs font-bold border transition-colors {{ $key === 'semua' ? 'bg-[#0077CC] text-white border-[#0077CC]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:text-[#0B3154]' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>
    </div>

    <div id="history-list" class="space-y-4">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center text-sm text-[#64748B]">
            Memuat riwayat pesanan...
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

    const listEl = document.getElementById('history-list');
    let currentFilter = 'semua';

    const statusBadge = (status, escrowStatus = null) => {
        if (escrowStatus === 'disputed') {
            return { label: 'Mediasi Admin (Saldo Ditahan)', cls: 'bg-[#FEF2F2] text-[#DC2626]' };
        }
        const map = {
            selesai: { label: 'Selesai', cls: 'bg-[#ECFDF3] text-[#2E9E5B]' },
            menunggu_konfirmasi: { label: 'Menunggu Konfirmasi Anda', cls: 'bg-[#FFFBEB] text-[#B45309]' },
            dikerjakan: { label: 'Sedang Dikerjakan', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
            dalam_perjalanan: { label: 'Dalam Perjalanan', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
            diterima: { label: 'Clean Hero Ditemukan', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
            mencari_mitra: { label: 'Mencari Clean Hero', cls: 'bg-[#FEF3C7] text-[#B45309]' },
            menunggu_pembayaran: { label: 'Menunggu Pembayaran', cls: 'bg-[#FEF3C7] text-[#B45309]' },
            dibatalkan: { label: 'Dibatalkan', cls: 'bg-[#FEF2F2] text-[#DC2626]' },
        };
        return map[status] || { label: status, cls: 'bg-[#F1F5F9] text-[#64748B]' };
    };

    async function loadHistory(filter = 'semua') {
        listEl.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center text-sm text-[#64748B]">Memuat riwayat pesanan...</div>';
        try {
            const url = filter === 'semua' ? '/api/bookings/history' : `/api/bookings/history?status=${encodeURIComponent(filter)}`;
            const res = await fetch(url, { headers: window.RapiinDesktop.headers() });
            const json = await res.json();
            const items = json.bookings || json.data || [];

            if (!items.length) {
                listEl.innerHTML = `
                    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-12 text-center space-y-3">
                        <span class="material-symbols-outlined text-[40px] text-[#CBD5E1]">cleaning_services</span>
                        <p class="text-sm font-bold text-[#0B3154]">Belum ada pesanan untuk kategori ini.</p>
                        <a href="/desktop/customer/pesan" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0077CC] text-white text-xs font-semibold">Pesan Layanan Sekarang</a>
                    </div>
                `;
                return;
            }

            const esc = window.RapiinDesktop.escapeHtml;
            listEl.innerHTML = items.map(b => {
                const badge = statusBadge(b.status, b.escrow_status);
                const pkgName = esc(b.service_package?.name || 'Paket Rapi.in');
                const mitraName = esc(b.mitra?.name || (b.status === 'mencari_mitra' ? 'Sedang mencarikan mitra...' : 'Belum ditugaskan'));
                const bid = Number(b.id);
                const payLink = b.status === 'menunggu_pembayaran'
                    ? `<a href="/desktop/customer/pembayaran/${bid}" class="px-4 py-2 rounded-xl bg-[#0077CC] text-white text-xs font-semibold">Bayar Sekarang</a>`
                    : (b.status === 'menunggu_konfirmasi'
                        ? `<a href="/desktop/customer/pesanan/${bid}" class="px-4 py-2 rounded-xl bg-[#2E9E5B] hover:bg-[#248049] text-white text-xs font-semibold">Konfirmasi &amp; Beri Rating</a>`
                        : `<a href="/desktop/customer/pesanan/${bid}" class="px-4 py-2 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0B3154] text-xs font-semibold">Lacak &amp; Detail</a>`);

                const reorderBtn = b.status === 'selesai'
                    ? `<a href="/desktop/customer/pesan?reorder_from=${bid}" class="px-4 py-2 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-semibold inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">replay</span>Pesan Lagi</a>`
                    : '';

                return `
                    <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3 text-xs">
                                <span class="font-mono font-bold text-[#0B3154]">${esc(b.booking_code)}</span>
                                <span class="text-[#CBD5E1]">&bull;</span>
                                <span class="text-[#64748B]">${esc(b.scheduled_date || '-')} ${esc(b.scheduled_time || '')} WIB</span>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold ${badge.cls}">${esc(badge.label)}</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                            <div class="md:col-span-5">
                                <p class="text-[11px] font-bold uppercase text-[#0077CC]">Paket Layanan</p>
                                <h2 class="text-base font-bold text-[#0B3154]">${pkgName}</h2>
                                <p class="text-xs text-[#64748B] mt-0.5">${Number(b.room_count || 0)} ruang &middot; ${Number(b.area_sqm || 0)} m&sup2;</p>
                            </div>
                            <div class="md:col-span-4">
                                <p class="text-[11px] text-[#64748B]">Clean Hero Bertugas</p>
                                <p class="text-sm font-bold text-[#0B3154] flex items-center gap-1">${mitraName}</p>
                            </div>
                            <div class="md:col-span-3 md:text-right">
                                <p class="text-[11px] text-[#64748B]">Total Biaya</p>
                                <p class="text-base font-extrabold text-[#0B3154]">${window.RapiinDesktop.formatRupiah(b.total_price)}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-[#64748B] flex items-center gap-1.5 truncate max-w-md">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                <span class="truncate">${esc(b.address || '-')}</span>
                            </p>
                            <div class="flex items-center gap-2">
                                ${payLink}
                                ${reorderBtn}
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        } catch (err) {
            listEl.innerHTML = '<div class="bg-white border border-[#FECACA] rounded-2xl p-8 text-center text-sm text-[#B91C1C]">Gagal memuat riwayat pesanan.</div>';
        }
    }

    document.querySelectorAll('.history-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            currentFilter = btn.dataset.filter;
            document.querySelectorAll('.history-tab').forEach(b => {
                const active = b.dataset.filter === currentFilter;
                b.className = 'history-tab px-4 py-2 rounded-full text-xs font-bold border transition-colors ' +
                    (active ? 'bg-[#0077CC] text-white border-[#0077CC]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:text-[#0B3154]');
            });
            loadHistory(currentFilter);
        });
    });

    loadHistory('semua');
});
</script>
@endpush
