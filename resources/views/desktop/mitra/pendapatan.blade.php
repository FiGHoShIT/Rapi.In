@extends('layouts.desktop', ['navMode' => 'mitra'])

@section('title', 'Pendapatan Clean Hero — Rapi.in Desktop')

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div>
        <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Ringkasan Finansial</p>
        <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Pendapatan Clean Hero</h1>
        <p class="text-sm text-[#64748B] mt-1">Akumulasi pendapatan bersih dari pesanan yang telah selesai dikerjakan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-[#ECFDF3] border border-[#BBF7D0] rounded-2xl p-5 space-y-1.5">
            <p class="text-xs font-bold uppercase text-[#166534]">Saldo Dapat Ditarik (85%)</p>
            <p class="text-2xl font-extrabold text-[#2E9E5B]" id="earn-net">Rp 0</p>
            <p class="text-xs text-[#166534]">Sudah dikonfirmasi pelanggan / Admin</p>
        </div>
        <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-2xl p-5 space-y-1.5">
            <p class="text-xs font-bold uppercase text-[#92400E]">Ditahan Aman di Admin</p>
            <p class="text-2xl font-extrabold text-[#B45309]" id="earn-held">Rp 0</p>
            <p class="text-xs text-[#92400E]">Menunggu konfirmasi pelanggan (maks. 24 jam)</p>
        </div>
        <div class="bg-[#FEF2F2] border border-[#FECACA] rounded-2xl p-5 space-y-1.5">
            <p class="text-xs font-bold uppercase text-[#991B1B]">Dalam Mediasi Admin</p>
            <p class="text-2xl font-extrabold text-[#DC2626]" id="earn-disputed">Rp 0</p>
            <p class="text-xs text-[#991B1B]">Menunggu penyelesaian kendala via WA Admin</p>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 space-y-1.5">
            <p class="text-xs font-bold uppercase text-[#64748B]">Pesanan Cair / Kotor</p>
            <p class="text-2xl font-extrabold text-[#0B3154]" id="earn-count">0</p>
            <p class="text-xs text-[#64748B]">Nilai kotor: <span id="earn-total" class="font-bold text-[#0B3154]">Rp 0</span></p>
        </div>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-base font-bold text-[#0B3154]">Saldo Ditahan di Admin (Menunggu Konfirmasi / Mediasi)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-bold uppercase text-[#64748B]">
                        <th class="px-6 py-3">Kode Booking</th>
                        <th class="px-6 py-3">Layanan &amp; Pelanggan</th>
                        <th class="px-6 py-3">Status Escrow</th>
                        <th class="px-6 py-3 text-right">Estimasi Bagian (85%)</th>
                    </tr>
                </thead>
                <tbody id="escrow-tbody" class="divide-y divide-[#F1F5F9]">
                    <tr><td colspan="4" class="px-6 py-6 text-center text-[#64748B]">Memuat data escrow...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-base font-bold text-[#0B3154]">Riwayat Saldo Cair (Selesai &amp; Terkonfirmasi)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-bold uppercase text-[#64748B]">
                        <th class="px-6 py-3.5">Kode Booking</th>
                        <th class="px-6 py-3.5">Paket Layanan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-right">Nilai Transaksi</th>
                        <th class="px-6 py-3.5 text-right">Bagian Clean Hero (85%)</th>
                    </tr>
                </thead>
                <tbody id="earn-tbody" class="divide-y divide-[#F1F5F9]">
                    <tr><td colspan="5" class="px-6 py-8 text-center text-[#64748B]">Memuat riwayat pendapatan...</td></tr>
                </tbody>
            </table>
        </div>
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

    try {
        const res = await fetch('/api/mitra/profile', { headers: window.RapiinDesktop.headers() });
        if (!res.ok) return;
        const json = await res.json();
        const earn = json.earnings || {};
        const items = earn.items || [];
        const escrowItems = earn.escrow_items || [];

        document.getElementById('earn-total').textContent = window.RapiinDesktop.formatRupiah(earn.gross_earnings || 0);
        document.getElementById('earn-net').textContent = window.RapiinDesktop.formatRupiah(earn.available_balance ?? json.total_earnings ?? 0);
        document.getElementById('earn-held').textContent = window.RapiinDesktop.formatRupiah(earn.held_earnings ?? json.held_earnings ?? 0);
        document.getElementById('earn-disputed').textContent = window.RapiinDesktop.formatRupiah(earn.disputed_earnings ?? json.disputed_earnings ?? 0);
        document.getElementById('earn-count').textContent = earn.completed_orders_count ?? items.length;

        const esc = window.RapiinDesktop.escapeHtml;
        const escrowTbody = document.getElementById('escrow-tbody');
        if (!escrowItems.length) {
            escrowTbody.innerHTML = '<tr><td colspan="4" class="px-6 py-6 text-center text-[#64748B]">Tidak ada saldo yang sedang ditahan saat ini.</td></tr>';
        } else {
            escrowTbody.innerHTML = escrowItems.map(item => {
                const isDisputed = item.escrow_status === 'disputed';
                const badge = isDisputed
                    ? '<span class="px-2.5 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] text-xs font-bold">Mediasi Admin</span>'
                    : '<span class="px-2.5 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-xs font-bold">Ditahan Aman (Menunggu Konfirmasi)</span>';
                return `
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="px-6 py-4 font-mono font-bold text-[#0B3154]">${esc(item.booking_code)}</td>
                        <td class="px-6 py-4 text-[#0B3154]">${esc(item.service_name)} <span class="text-xs text-[#64748B]">· ${esc(item.customer_name || '-')}</span></td>
                        <td class="px-6 py-4">${badge}</td>
                        <td class="px-6 py-4 text-right font-bold text-[#B45309]">${window.RapiinDesktop.formatRupiah(item.mitra_earning)}</td>
                    </tr>
                `;
            }).join('');
        }

        const tbody = document.getElementById('earn-tbody');
        if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center text-[#64748B]">Belum ada saldo cair yang tercatat.</td></tr>';
            return;
        }

        tbody.innerHTML = items.map(o => `
            <tr class="hover:bg-[#F8FAFC]">
                <td class="px-6 py-4 font-mono font-bold text-[#0B3154]">${esc(o.booking_code)}</td>
                <td class="px-6 py-4 text-[#0B3154] font-medium">${esc(o.service_name || '-')}</td>
                <td class="px-6 py-4 text-[#64748B]">${esc(o.scheduled_date || '-')}</td>
                <td class="px-6 py-4 text-right text-[#64748B]">${window.RapiinDesktop.formatRupiah(o.total_price)}</td>
                <td class="px-6 py-4 text-right font-bold text-[#2E9E5B]">+${window.RapiinDesktop.formatRupiah(o.mitra_earning)}</td>
            </tr>
        `).join('');
    } catch {}
});
</script>
@endpush
