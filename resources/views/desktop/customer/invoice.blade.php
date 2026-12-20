@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Invoice Pembayaran — Rapi.in Desktop')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 space-y-8">
    <!-- Success Hero -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 sm:p-10 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined material-symbols-filled text-[36px]">check_circle</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B3154] tracking-tight">Pembayaran Berhasil!</h1>
        <p class="text-sm text-[#64748B] max-w-md mx-auto">
            Pesanan Anda otomatis terkonfirmasi. Sistem sedang mencarikan Clean Hero terdekat untuk jadwal yang dipilih.
        </p>
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-[#0077CC] animate-pulse"></span>
            <span id="di-status">Status: {{ ucfirst(str_replace('_', ' ', $booking?->status ?? 'Mencari Clean Hero')) }}</span>
        </div>
    </div>

    <!-- Digital Invoice Card -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">No. Invoice</p>
                <p id="di-invoice-number" class="font-mono font-bold text-base text-[#0B3154]">
                    {{ $booking?->latestPayment?->invoice_number ?? 'Memuat...' }}
                </p>
            </div>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-xs font-semibold text-[#0B3154]">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak / PDF</span>
            </button>
        </div>

        <div class="p-6 space-y-4 text-sm">
            <div class="flex justify-between py-2 border-b border-[#F1F5F9]">
                <span class="text-[#64748B]">Kode Booking</span>
                <span id="di-booking-code" class="font-mono font-semibold text-[#0B3154]">{{ $booking?->booking_code ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[#F1F5F9]">
                <span class="text-[#64748B]">Paket Layanan</span>
                <span id="di-pkg-name" class="font-semibold text-[#0B3154]">{{ $booking?->servicePackage?->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[#F1F5F9]">
                <span class="text-[#64748B]">Ruangan &amp; Luas</span>
                <span id="di-size" class="font-semibold text-[#0B3154]">{{ $booking ? ($booking->room_count . ' ruang · ' . $booking->area_sqm . ' m²') : '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[#F1F5F9]">
                <span class="text-[#64748B]">Jadwal Kedatangan</span>
                <span id="di-schedule" class="font-semibold text-[#0B3154]">{{ $booking ? ($booking->scheduled_date . ' · ' . $booking->scheduled_time . ' WIB') : '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[#F1F5F9] gap-6">
                <span class="text-[#64748B] shrink-0">Alamat Layanan</span>
                <span id="di-address" class="font-medium text-[#0B3154] text-right">{{ $booking?->address ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[#F1F5F9]">
                <span class="text-[#64748B]">Metode Pembayaran</span>
                <span id="di-method" class="font-semibold text-[#0B3154]">{{ $booking?->latestPayment?->method_label ?? '-' }}</span>
            </div>
            <div class="pt-3 flex items-center justify-between">
                <span class="text-base font-bold text-[#0B3154]">Total Dibayarkan</span>
                <span id="di-total" class="text-2xl font-extrabold text-[#2E9E5B]">Rp {{ number_format((float) ($booking?->total_price ?? 0), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="/desktop/customer/pesanan/{{ $bookingId }}"
           class="py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm text-center inline-flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">location_searching</span>
            <span>Lacak Status &amp; Progres</span>
        </a>
        <a href="/desktop/customer/beranda"
           class="py-3.5 px-6 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0B3154] font-semibold text-sm text-center inline-flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">home</span>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const token = window.RapiinDesktop.getToken();
    if (!token) {
        window.location.replace('/desktop/login');
        return;
    }

    const bookingId = {{ (int) $bookingId }};
    const STATUS_LABELS = {
        menunggu_pembayaran: 'Status: Menunggu Pembayaran',
        mencari_mitra: 'Status: Mencari Clean Hero',
        diterima: 'Status: Clean Hero Ditemukan',
        dalam_perjalanan: 'Status: Dalam Perjalanan',
        dikerjakan: 'Status: Sedang Dikerjakan',
        selesai: 'Status: Selesai',
        dibatalkan: 'Status: Dibatalkan',
    };

    try {
        const res = await fetch(`/api/bookings/${bookingId}`, {
            headers: window.RapiinDesktop.headers(),
        });
        if (res.status === 401) {
            if (window.RapiinAuth) window.RapiinAuth.clearSession();
            window.location.replace('/desktop/login');
            return;
        }
        if (res.status === 403 || res.status === 404) {
            window.location.replace('/desktop/customer/riwayat');
            return;
        }
        if (!res.ok) return;

        const json = await res.json();
        const b = json.booking;
        if (!b) return;
        const p = b.latest_payment;

        if (b.status === 'menunggu_pembayaran') {
            window.location.replace(`/desktop/customer/pembayaran/${bookingId}`);
            return;
        }

        document.getElementById('di-status').textContent = STATUS_LABELS[b.status] || 'Status: Mencari Clean Hero';
        document.getElementById('di-invoice-number').textContent = p?.invoice_number || (`INV-${b.booking_code}`);
        document.getElementById('di-booking-code').textContent = b.booking_code || '-';
        document.getElementById('di-pkg-name').textContent = b.service_package?.name || '-';
        document.getElementById('di-size').textContent = `${b.room_count ?? '-'} ruang · ${b.area_sqm ?? '-'} m²`;
        document.getElementById('di-schedule').textContent = `${b.scheduled_date || '-'} · ${b.scheduled_time || ''} WIB`;
        document.getElementById('di-address').textContent = b.address || '-';
        document.getElementById('di-method').textContent = p?.method_label || (p?.channel || 'QRIS');
        document.getElementById('di-total').textContent = window.RapiinDesktop.formatRupiah(b.total_price);
    } catch {}
});
</script>
@endpush
