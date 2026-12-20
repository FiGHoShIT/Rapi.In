@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Beranda & Katalog Layanan — Rapi.in Desktop')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-12">
    <!-- Hero Banner -->
    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-8 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold">
                <span class="material-symbols-outlined text-[16px]">eco</span>
                <span>100% Eco-Friendly Home &amp; Kos Cleaning</span>
            </div>
            <h1 class="text-3xl lg:text-4xl font-extrabold text-[#0B3154] tracking-tight leading-tight">
                Rumah &amp; Kos Bersih Maksimal Tanpa Residu Kimia Berbahaya.
            </h1>
            <p class="text-sm lg:text-base text-[#64748B] leading-relaxed max-w-2xl">
                Pilih paket pembersihan sesuai kebutuhan ruangan Anda, hitung estimasi biaya secara transparan, dan biarkan Clean Hero terverifikasi Rapi.in bekerja dengan standar tinggi.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="/desktop/customer/kalkulator"
                   class="px-5 py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm inline-flex items-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">calculate</span>
                    <span>Hitung Estimasi Harga</span>
                </a>
                <a href="/desktop/customer/mitra"
                   class="px-5 py-3 rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] hover:bg-[#E0F2FE] text-[#0077CC] font-semibold text-sm inline-flex items-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">stars</span>
                    <span>Cari &amp; Filter Clean Hero</span>
                </a>
                <a href="/desktop/customer/pesan"
                   class="px-5 py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-[#0B3154] font-semibold text-sm inline-flex items-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">calendar_add_on</span>
                    <span>Pesan Layanan Sekarang</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                <span class="material-symbols-outlined text-[#0077CC] text-[28px]">verified_user</span>
                <h3 class="font-bold text-sm text-[#0B3154]">Clean Hero Terverifikasi</h3>
                <p class="text-xs text-[#64748B]">Seleksi KTP, SKCK, dan pelatihan standar kebersihan.</p>
            </div>
            <div class="p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                <span class="material-symbols-outlined text-[#2E9E5B] text-[28px]">spa</span>
                <h3 class="font-bold text-sm text-[#0B3154]">Cairan Organik</h3>
                <p class="text-xs text-[#64748B]">Bebas pewangi sintetis keras, aman untuk hewan &amp; anak.</p>
            </div>
            <div class="p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                <span class="material-symbols-outlined text-[#0077CC] text-[28px]">payments</span>
                <h3 class="font-bold text-sm text-[#0B3154]">Harga Transparan</h3>
                <p class="text-xs text-[#64748B]">Kalkulasi otomatis per ruangan dan luas area di muka.</p>
            </div>
            <div class="p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                <span class="material-symbols-outlined text-[#2E9E5B] text-[28px]">photo_library</span>
                <h3 class="font-bold text-sm text-[#0B3154]">Bukti Before-After</h3>
                <p class="text-xs text-[#64748B]">Dokumentasi foto hasil pembersihan langsung di aplikasi.</p>
            </div>
        </div>
    </section>

    <!-- Katalog Paket Layanan -->
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Pilihan Paket</p>
                <h2 class="text-2xl font-bold text-[#0B3154] tracking-tight">Katalog Paket Layanan</h2>
            </div>
            <a href="/desktop/customer/riwayat" class="text-sm font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1">
                <span>Lihat Riwayat Pesanan</span>
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </a>
        </div>

        <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="col-span-full bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center text-sm text-[#64748B]">
                Memuat katalog layanan Rapi.in...
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const grid = document.getElementById('catalog-grid');
    try {
        const res = await fetch('/api/services', { headers: { 'Accept': 'application/json' } });
        const payload = await res.json();
        const packages = payload.packages || payload.data?.packages || payload.data || [];

        if (!packages.length) {
            grid.innerHTML = '<div class="col-span-full bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center text-sm text-[#64748B]">Belum ada paket layanan tersedia.</div>';
            return;
        }

        const iconMap = {
            'cuci-setrika-kos': 'local_laundry_service',
            'deep-clean-kos': 'cleaning_services',
            'eco-home-clean': 'home',
            'pembersihan-kamar-mandi': 'bathtub',
        };

        const esc = window.RapiinDesktop.escapeHtml;
        grid.innerHTML = packages.map((pkg) => {
            const icon = iconMap[pkg.slug] || 'cleaning_services';
            return `
                <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex flex-col justify-between hover:border-[#0077CC] transition-colors">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-12 h-12 rounded-xl bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[24px]">${icon}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold">
                                ${Number(pkg.duration_minutes || 90)} Menit
                            </span>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-[#0B3154]">${esc(pkg.name)}</h3>
                            <p class="text-sm text-[#64748B] mt-1.5 leading-relaxed">${esc(pkg.description || 'Pembersihan menyeluruh menggunakan cairan eco-friendly.')}</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                            <div class="flex items-baseline justify-between">
                                <span class="text-xs text-[#64748B]">Mulai dari</span>
                                <span class="text-lg font-extrabold text-[#0B3154]">${window.RapiinDesktop.formatRupiah(pkg.base_price)}</span>
                            </div>
                            <p class="text-[11px] text-[#64748B]">
                                +${window.RapiinDesktop.formatRupiah(pkg.price_per_room)}/ruangan &middot; +${window.RapiinDesktop.formatRupiah(pkg.price_per_sqm)}/m&sup2;
                            </p>
                        </div>
                    </div>

                    <div class="pt-5 mt-5 border-t border-[#E2E8F0] grid grid-cols-2 gap-2.5">
                        <a href="/desktop/customer/kalkulator?package=${encodeURIComponent(pkg.slug)}"
                           class="py-2.5 px-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-[#0B3154] text-xs font-semibold text-center transition-colors">
                            Hitung Biaya
                        </a>
                        <a href="/desktop/customer/pesan?package=${encodeURIComponent(pkg.slug)}"
                           class="py-2.5 px-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-semibold text-center transition-colors">
                            Pesan Paket
                        </a>
                    </div>
                </article>
            `;
        }).join('');
    } catch (e) {
        grid.innerHTML = '<div class="col-span-full bg-white border border-[#FECACA] rounded-2xl p-8 text-center text-sm text-[#B91C1C]">Gagal memuat katalog layanan.</div>';
    }
});
</script>
@endpush
