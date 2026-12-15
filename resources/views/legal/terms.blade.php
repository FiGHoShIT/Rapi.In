<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ketentuan Layanan — Rapi.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .material-symbols-outlined { font-family: 'Material Symbols Outlined', sans-serif !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-white border-b border-[#E2E8F0]">
        <div class="max-w-3xl mx-auto h-16 px-4 flex items-center justify-between">
            <a href="javascript:history.back()" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0B3154] hover:text-[#0077CC]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                <span>Kembali</span>
            </a>
            <div class="flex items-center gap-2">
                <img src="/images/logo-rapiin.png" alt="Rapi.in" class="h-7 w-7 object-contain" />
                <span class="font-bold text-sm text-[#0B3154]">Rapi.in</span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-3xl mx-auto w-full px-4 py-8">
        <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-[#E2E8F0] pb-4">
                <span class="inline-block px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-semibold mb-2">Dokumen Resmi Rapi.in</span>
                <h1 class="text-2xl font-bold text-[#0B3154]">Ketentuan Layanan Rapi.in</h1>
                <p class="text-xs text-[#64748B] mt-1">Pembaruan terakhir: Desember 2026</p>
            </div>

            <section class="space-y-2 text-sm text-[#334155] leading-relaxed">
                <h2 class="text-base font-bold text-[#0B3154]">1. Ruang Lingkup Layanan</h2>
                <p>Rapi.in menyediakan platform pemesanan layanan kebersihan rumah, kos, dan apartemen berbasis cairan pembersih ramah lingkungan (<i>eco-friendly</i>) yang menghubungkan Pelanggan dengan Mitra Cleaner terverifikasi.</p>
            </section>

            <section class="space-y-2 text-sm text-[#334155] leading-relaxed">
                <h2 class="text-base font-bold text-[#0B3154]">2. Pendaftaran &amp; Keamanan Akun</h2>
                <p>Pengguna wajib memberikan data identitas yang benar (nama lengkap, email, dan/atau nomor WhatsApp aktif). Mitra Cleaner wajib melengkapi dokumen verifikasi KTP dan SKCK yang disetujui Admin sebelum menerima pesanan.</p>
            </section>

            <section class="space-y-2 text-sm text-[#334155] leading-relaxed">
                <h2 class="text-base font-bold text-[#0B3154]">3. Pemesanan, Pembayaran &amp; Pembatalan</h2>
                <p>Harga layanan dihitung transparan berdasarkan paket, jumlah kamar, luas area, dan layanan tambahan. Pembayaran dilakukan secara digital melalui QRIS atau Virtual Account dengan batas waktu pembayaran 15 menit. Invoice diterbitkan otomatis setelah pembayaran terkonfirmasi.</p>
            </section>

            <section class="space-y-2 text-sm text-[#334155] leading-relaxed">
                <h2 class="text-base font-bold text-[#0B3154]">4. Dokumentasi Bukti Foto &amp; Garansi Bersih Ulang</h2>
                <p>Mitra wajib mengunggah foto kondisi ruangan sebelum (<i>Before</i>) dan sesudah (<i>After</i>) pembersihan sebagai bukti transparansi kualitas. Keluhan kualitas layanan dapat dilaporkan dalam 24 jam setelah pekerjaan selesai untuk ditindaklanjuti oleh tim Rapi.in.</p>
            </section>

            <div class="pt-4 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3 text-xs text-[#64748B]">
                <span>Lihat juga: <a href="{{ route('legal.privacy') }}" class="text-[#0077CC] font-semibold hover:underline">Kebijakan Privasi</a></span>
                <a href="{{ route('login') }}" class="text-[#0077CC] font-semibold hover:underline">Ke Halaman Masuk</a>
            </div>
        </article>
    </main>
</body>
</html>
