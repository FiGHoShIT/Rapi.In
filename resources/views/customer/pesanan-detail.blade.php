<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Progres Pembersihan - Rapi.in</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            background-color: #F8FAFC;
            color: #0B3154;
            overscroll-behavior: none;
            -webkit-font-smoothing: antialiased;
        }

        body,
        h1,
        h2,
        h3,
        h4,
        p,
        span:not(.material-symbols-outlined):not(.material-icons):not(.font-mono),
        a,
        label,
        input,
        textarea,
        button {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
            line-height: 1;
            user-select: none;
        }

        .pt-safe {
            padding-top: env(safe-area-inset-top, 0px);
        }

        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen">
    <!-- Top Header -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#FFFFFF] border-b border-[#E2E8F0] pt-safe">
        <div class="w-full max-w-md mx-auto h-16 px-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1 min-w-0">
                <a aria-label="Kembali ke Riwayat Pesanan"
                    class="w-10 h-10 -ml-2 shrink-0 flex items-center justify-center rounded-full text-[#0B3154] hover:bg-[#F8FAFC] transition-colors"
                    href="{{ route('customer.riwayat') }}">
                    <span class="material-symbols-outlined text-[22px]">arrow_back</span>
                </a>
                <h1 class="text-[16px] font-semibold text-[#0B3154] truncate">Progres Pembersihan</h1>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] font-mono text-[11px] font-medium shrink-0"
                id="header-booking-code">#RPI-...</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full pt-16 pb-28">
        <div class="w-full max-w-md mx-auto px-4 pt-4 pb-6 flex flex-col gap-4">
            <!-- Inline Error -->
            <div class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-[13px] text-[#B42318] items-center gap-2"
                id="detail-error" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span id="detail-error-text">Gagal memuat progres pesanan.</span>
            </div>

            <!-- 1. Hero Status & Mitra Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[12px] font-semibold"
                        id="live-status-pill">
                        <span class="w-2 h-2 rounded-full bg-[#0077CC]" id="live-status-dot"></span>
                        <span id="live-status-text">Memuat status...</span>
                    </span>
                    <span class="font-mono text-[12px] text-[#64748B]" id="card-booking-code">-</span>
                </div>

                <div class="flex flex-col gap-0.5">
                    <p class="text-[12px] text-[#64748B]">Layanan Terjadwal</p>
                    <h2 class="text-[16px] font-semibold text-[#0B3154]" id="detail-service-title">-</h2>
                    <p class="text-[12px] text-[#64748B] mt-0.5" id="detail-schedule">-</p>
                </div>

                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-[#0077CC] text-white flex items-center justify-center shrink-0 text-[13px] font-semibold"
                            id="mitra-initials">RP</div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-[14px] font-semibold text-[#0B3154] truncate" id="mitra-name">Menunggu Clean Hero</span>
                            <span class="inline-flex items-center gap-1 text-[12px] text-[#2E9E5B] truncate" id="mitra-verified-row">
                                <span class="material-symbols-outlined text-[14px]"
                                    style="font-variation-settings: 'FILL' 1;">verified</span>
                                <span id="mitra-rating-summary">Clean Hero Terverifikasi Rapi.in</span>
                            </span>
                            <a class="hidden text-[11px] font-semibold text-[#0077CC] hover:underline mt-0.5"
                                href="#" id="mitra-public-profile-link">Lihat Profil &amp; Ulasan Clean Hero →</a>
                        </div>
                    </div>
                    <a class="hidden shrink-0 inline-flex items-center gap-1 px-3.5 py-2 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[12px] font-semibold transition-colors"
                        href="#" id="contact-mitra-link" rel="noopener noreferrer" target="_blank">
                        <span class="material-symbols-outlined text-[15px]">chat</span>
                        <span>Hubungi</span>
                    </a>
                </div>
            </section>

            <!-- 2. Linimasa Progres Real-Time -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[15px] font-semibold text-[#0B3154]">Linimasa Progres Real-Time</h2>
                    <span class="text-[11px] font-semibold text-[#0077CC] bg-[#F0F9FF] px-2.5 py-1 rounded-full tabular-nums"
                        id="timeline-counter">0 dari 4</span>
                </div>

                <div class="flex flex-col" id="timeline-container"></div>
            </section>

            <!-- 3. Perbandingan Foto Before & After -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[15px] font-semibold text-[#0B3154]">Perbandingan Foto Before &amp; After</h2>
                    <button aria-label="Perbesar Foto"
                        class="w-9 h-9 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] flex items-center justify-center shrink-0 hover:bg-[#F1F5F9] transition-colors disabled:opacity-40"
                        disabled id="btn-zoom" onclick="openPreview('after')" type="button">
                        <span class="material-symbols-outlined text-[18px]">zoom_in</span>
                    </button>
                </div>

                <!-- View Mode Switcher -->
                <div class="inline-flex p-1 rounded-full bg-[#F1F5F9] self-start">
                    <button
                        class="px-3.5 py-1.5 rounded-full bg-[#0077CC] text-white text-[12px] font-semibold transition-colors"
                        id="btn-side" onclick="setViewMode('side')" type="button">
                        Berdampingan
                    </button>
                    <button
                        class="px-3.5 py-1.5 rounded-full text-[#64748B] text-[12px] font-medium transition-colors"
                        id="btn-slider" onclick="setViewMode('slider')" type="button">
                        Geser
                    </button>
                </div>

                <!-- Side-by-Side Mode -->
                <div class="grid grid-cols-2 gap-2.5" id="view-side">
                    <button class="relative rounded-xl overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0] text-left"
                        id="card-before-btn" onclick="openPreview('before')" type="button">
                        <div class="w-full h-40 flex items-center justify-center bg-[#F8FAFC]" id="before-box">
                            <img alt="Foto Before" class="hidden w-full h-40 object-cover" id="side-img-before" src="" />
                            <div class="flex flex-col items-center gap-1 text-[#64748B] px-3 text-center" id="side-empty-before">
                                <span class="material-symbols-outlined text-[24px]">photo_camera</span>
                                <span class="text-[11px]">Menunggu foto Before</span>
                            </div>
                        </div>
                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-[#0B3154] text-white text-[11px] font-semibold">
                            Before
                        </span>
                        <div class="px-2.5 py-2 flex items-center justify-between bg-[#FFFFFF] border-t border-[#E2E8F0]">
                            <span class="text-[11px] text-[#64748B]" id="side-time-before">-</span>
                            <span class="material-symbols-outlined text-[14px] text-[#64748B]">open_in_full</span>
                        </div>
                    </button>

                    <button class="relative rounded-xl overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0] text-left"
                        id="card-after-btn" onclick="openPreview('after')" type="button">
                        <div class="w-full h-40 flex items-center justify-center bg-[#F8FAFC]" id="after-box">
                            <img alt="Foto After" class="hidden w-full h-40 object-cover" id="side-img-after" src="" />
                            <div class="flex flex-col items-center gap-1 text-[#64748B] px-3 text-center" id="side-empty-after">
                                <span class="material-symbols-outlined text-[24px]">photo_camera</span>
                                <span class="text-[11px]">Menunggu foto After</span>
                            </div>
                        </div>
                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-[#2E9E5B] text-white text-[11px] font-semibold">
                            After
                        </span>
                        <div class="px-2.5 py-2 flex items-center justify-between bg-[#FFFFFF] border-t border-[#E2E8F0]">
                            <span class="text-[11px] text-[#2E9E5B] font-medium" id="side-time-after">-</span>
                            <span class="material-symbols-outlined text-[14px] text-[#2E9E5B]">open_in_full</span>
                        </div>
                    </button>
                </div>

                <!-- Slider Comparison Mode -->
                <div class="hidden flex-col gap-2.5" id="view-slider">
                    <div class="relative w-full h-48 rounded-xl overflow-hidden bg-[#F1F5F9] border border-[#E2E8F0]">
                        <img alt="Foto After" class="hidden absolute inset-0 w-full h-full object-cover"
                            id="slider-img-after" src="" />
                        <div class="absolute inset-0 overflow-hidden" id="slider-before-clip" style="width: 50%;">
                            <img alt="Foto Before" class="hidden w-full h-full object-cover"
                                id="slider-img-before" src="" />
                        </div>
                        <div class="hidden absolute inset-0 items-center justify-center text-[12px] text-[#64748B] px-4 text-center"
                            id="slider-empty-msg">
                            Mode geser tersedia setelah Foto Before &amp; Foto After diunggah mitra.
                        </div>
                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-[#0B3154] text-white text-[11px] font-semibold">
                            Before
                        </span>
                        <span class="absolute top-2 right-2 px-2.5 py-0.5 rounded-full bg-[#2E9E5B] text-white text-[11px] font-semibold">
                            After
                        </span>
                    </div>
                    <input aria-label="Geser perbandingan Before dan After" class="w-full accent-[#0077CC]"
                        id="comparison-range" max="100" min="0"
                        oninput="document.getElementById('slider-before-clip').style.width = this.value + '%'"
                        type="range" value="50" />
                </div>

                <p class="text-[12px] text-[#64748B] text-center">Ketuk foto untuk melihat tampilan penuh</p>

                <!-- Catatan Mitra -->
                <div class="hidden bg-[#ECFDF3] border border-[#2E9E5B]/20 rounded-xl p-3 items-start gap-2"
                    id="mitra-notes-box">
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px] shrink-0 mt-0.5">eco</span>
                    <p class="text-[13px] leading-5 text-[#0B3154]">
                        <span class="font-semibold text-[#2E9E5B]">Catatan Clean Hero:</span>
                        <span id="mitra-notes-text"></span>
                    </p>
                </div>
            </section>

            <!-- 4. Panel Escrow: Konfirmasi Selesai & Rating / Ajukan Kendala -->
            <section class="hidden bg-[#FFFFFF] border border-[#BAE6FD] rounded-xl p-4 flex-col gap-3.5"
                id="escrow-confirm-card">
                <div class="flex items-start gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">verified_user</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-[15px] font-semibold text-[#0B3154]">Konfirmasi Pesanan &amp; Beri Rating</h2>
                        <p class="text-[12px] leading-5 text-[#64748B] mt-0.5">
                            Saldo pembayaran Anda masih ditahan aman di Admin Rapi.in. Periksa foto Before &amp; After, lalu konfirmasi pesanan selesai agar saldo diteruskan ke Mitra.
                        </p>
                        <p class="hidden text-[11px] font-medium text-[#0077CC] mt-1" id="auto-release-hint"></p>
                    </div>
                </div>

                <div class="hidden rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-3 py-2 text-[12px] text-[#B42318]"
                    id="escrow-form-error"></div>

                <form class="flex flex-col gap-3" id="confirm-complete-form">
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0B3154] mb-1.5">Rating Kualitas Layanan Clean Hero *</label>
                        <div class="flex items-center gap-1.5" id="rating-stars-wrap">
                            <button type="button" data-star="1" class="star-btn w-10 h-10 rounded-lg border border-[#E2E8F0] flex items-center justify-center text-[#CBD5E1] transition-colors">
                                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <button type="button" data-star="2" class="star-btn w-10 h-10 rounded-lg border border-[#E2E8F0] flex items-center justify-center text-[#CBD5E1] transition-colors">
                                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <button type="button" data-star="3" class="star-btn w-10 h-10 rounded-lg border border-[#E2E8F0] flex items-center justify-center text-[#CBD5E1] transition-colors">
                                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <button type="button" data-star="4" class="star-btn w-10 h-10 rounded-lg border border-[#E2E8F0] flex items-center justify-center text-[#CBD5E1] transition-colors">
                                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <button type="button" data-star="5" class="star-btn w-10 h-10 rounded-lg border border-[#E2E8F0] flex items-center justify-center text-[#F59E0B] transition-colors">
                                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <span class="text-[12px] font-semibold text-[#0B3154] ml-1" id="rating-label-text">5 / 5</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-[#0B3154] mb-1" for="review-comment-input">Ulasan untuk Clean Hero (Opsional)</label>
                        <textarea class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[13px] text-[#0B3154] focus:bg-white focus:border-[#0077CC] focus:outline-none"
                            id="review-comment-input" rows="2" placeholder="Ceritakan kerapihan, ketepatan waktu, atau sikap Mitra..."></textarea>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-[#0B3154] mb-1" for="review-photo-input">Foto Hasil Pembersihan dari Anda (Opsional)</label>
                        <input accept="image/jpeg,image/png,image/webp"
                            class="w-full text-[12px] text-[#64748B] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-[#F0F9FF] file:text-[#0077CC]"
                            id="review-photo-input" type="file" />
                        <p class="text-[11px] text-[#64748B] mt-1">Foto ulasan akan tampil di profil publik Clean Hero untuk membantu pelanggan lain.</p>
                    </div>

                    <button class="w-full h-11 rounded-full bg-[#2E9E5B] hover:bg-[#248049] text-white text-[13px] font-semibold flex items-center justify-center gap-1.5 transition-colors disabled:opacity-60"
                        id="btn-confirm-complete" type="submit">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Konfirmasi Selesai &amp; Teruskan Saldo</span>
                    </button>
                </form>

                <!-- Dispute Toggle -->
                <div class="pt-3 border-t border-[#E2E8F0]">
                    <button class="w-full py-2.5 px-3 rounded-xl border border-[#FECACA] bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#B42318] text-[12px] font-semibold flex items-center justify-center gap-1.5 transition-colors"
                        id="btn-toggle-dispute" type="button">
                        <span class="material-symbols-outlined text-[17px]">report_problem</span>
                        <span>Tidak Puas? Ajukan Kendala &amp; Tahan Saldo</span>
                    </button>

                    <form class="hidden mt-3 flex-col gap-2.5 bg-[#FFF7ED] border border-[#FED7AA] rounded-xl p-3"
                        id="dispute-form">
                        <p class="text-[12px] text-[#9A3412] leading-5">
                            Saldo Clean Hero akan <strong>ditahan di Admin</strong> sampai masalah selesai dimediasi via WhatsApp Admin.
                        </p>
                        <textarea class="w-full rounded-lg border border-[#FDBA74] bg-white px-3 py-2 text-[13px] text-[#0B3154] focus:outline-none focus:border-[#EA580C]"
                            id="dispute-reason-input" rows="3" placeholder="Jelaskan kendala atau bagian yang kurang memuaskan (minimal 10 karakter)..."></textarea>
                        <button class="w-full h-10 rounded-full bg-[#DC2626] hover:bg-[#B91C1C] text-white text-[12px] font-semibold flex items-center justify-center gap-1.5 transition-colors disabled:opacity-60"
                            id="btn-submit-dispute" type="submit">
                            <span class="material-symbols-outlined text-[17px]">gavel</span>
                            <span>Tahan Saldo &amp; Ajukan Mediasi Admin</span>
                        </button>
                    </form>
                </div>
            </section>

            <!-- 5. Status Mediasi Sengketa Aktif -->
            <section class="hidden bg-[#FEF2F2] border border-[#FECACA] rounded-xl p-4 flex-col gap-3"
                id="escrow-disputed-card">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[#DC2626] text-[22px] shrink-0">gavel</span>
                    <div class="min-w-0">
                        <h2 class="text-[15px] font-semibold text-[#991B1B]">Saldo Ditahan — Dalam Mediasi Admin</h2>
                        <p class="text-[12px] leading-5 text-[#7F1D1D] mt-0.5">
                            Saldo tidak akan diteruskan ke Clean Hero sebelum Admin menyelesaikan mediasi bersama Anda dan Mitra.
                        </p>
                    </div>
                </div>
                <div class="bg-white/90 border border-[#FECACA] rounded-lg p-3 text-[12px] text-[#0B3154]">
                    <span class="font-semibold text-[#991B1B] block mb-0.5">Alasan Kendala Anda:</span>
                    <span id="disputed-reason-text">-</span>
                </div>
                <a class="w-full h-11 rounded-full bg-[#2E9E5B] hover:bg-[#248049] text-white text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors"
                    href="#" id="btn-wa-admin-dispute" rel="noopener noreferrer" target="_blank">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>Hubungi Admin via WhatsApp</span>
                </a>
            </section>

            <!-- 6. Ulasan Pelanggan yang Sudah Dikirim -->
            <section class="hidden bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex-col gap-2.5"
                id="submitted-review-card">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[14px] font-semibold text-[#0B3154]">Ulasan Anda untuk Clean Hero</h2>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-[12px] font-bold"
                        id="submitted-review-stars">★ 5</span>
                </div>
                <p class="text-[13px] text-[#475569]" id="submitted-review-comment"></p>
                <img alt="Foto Ulasan Pelanggan" class="hidden w-full max-h-48 object-cover rounded-lg border border-[#E2E8F0]"
                    id="submitted-review-photo" src="" />
            </section>

            <!-- 7. Catatan Keputusan Admin (Jika Ada) -->
            <section class="hidden bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex-col gap-1.5"
                id="admin-resolution-card">
                <span class="text-[12px] font-semibold text-[#0B3154]" id="admin-resolution-title">Keputusan Mediasi Admin</span>
                <p class="text-[12px] text-[#475569]" id="admin-resolution-notes"></p>
            </section>
            @include('partials.device-switch-footer')
        </div>
    </main>

    <!-- Sticky Bottom Action Bar -->
    <footer class="fixed bottom-0 inset-x-0 z-40 bg-[#FFFFFF] border-t border-[#E2E8F0] pb-safe">
        <div class="w-full max-w-md mx-auto px-4 py-3 flex items-center gap-2.5">
            <a class="flex-1 h-11 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] hover:bg-[#F8FAFC] text-[#0B3154] text-[13px] font-semibold flex items-center justify-center transition-colors"
                href="{{ route('customer.invoice', ['booking' => $bookingId]) }}">
                Lihat Invoice
            </a>
            <button
                class="flex-1 h-11 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold flex items-center justify-center gap-1.5 transition-colors"
                id="bottom-primary-btn" type="button">
                <span class="material-symbols-outlined text-[18px]" id="bottom-primary-icon">refresh</span>
                <span id="bottom-primary-text">Segarkan Progres</span>
            </button>
        </div>
    </footer>

    <!-- Enlarged Photo Modal -->
    <div class="hidden fixed inset-0 z-50 bg-[#0B3154]/80 items-center justify-center p-4" id="photo-modal"
        onclick="closePreview()">
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-3 w-full max-w-sm flex flex-col gap-3"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full bg-[#2E9E5B] text-white text-[11px] font-semibold"
                    id="modal-badge">After</span>
                <button aria-label="Tutup"
                    class="w-8 h-8 rounded-full bg-[#F8FAFC] text-[#0B3154] flex items-center justify-center"
                    onclick="closePreview()" type="button">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <img alt="Foto Detail" class="w-full max-h-[70vh] object-contain rounded-lg bg-[#F8FAFC]" id="modal-img" src="" />
        </div>
    </div>

    <script>
        (function () {
            const bookingId = @json($bookingId);
            const errorBox = document.getElementById('detail-error');
            const errorText = document.getElementById('detail-error-text');
            const bottomBtn = document.getElementById('bottom-primary-btn');
            const bottomBtnText = document.getElementById('bottom-primary-text');
            const bottomBtnIcon = document.getElementById('bottom-primary-icon');

            let currentBooking = null;
            let currentEvidence = null;
            let currentAdminWaUrl = '#';
            let selectedRating = 5;
            let isUserEditingForm = false;
            let pollTimer = null;

            const STATUS_BADGES = {
                menunggu_pembayaran: 'Menunggu Pembayaran',
                mencari_mitra: 'Mencari Clean Hero',
                diterima: 'Clean Hero Ditemukan',
                dalam_perjalanan: 'Clean Hero Menuju Lokasi',
                dikerjakan: 'Sedang Dikerjakan',
                menunggu_konfirmasi: 'Menunggu Konfirmasi Anda',
                selesai: 'Selesai & Terverifikasi',
                dibatalkan: 'Dibatalkan',
            };

            function getAuthHeaders() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) return null;
                return {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                };
            }

            function formatWibTime(isoStr) {
                if (!isoStr) return '-';
                const d = new Date(isoStr);
                if (Number.isNaN(d.getTime())) return '-';
                return d.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta',
                }).replace('.', ':') + ' WIB';
            }

            function getInitials(name) {
                if (!name) return 'RP';
                const parts = String(name).trim().split(/\s+/).slice(0, 2);
                return parts.map((p) => p.charAt(0).toUpperCase()).join('') || 'RP';
            }

            function renderTimeline(booking, evidence) {
                const container = document.getElementById('timeline-container');
                const counter = document.getElementById('timeline-counter');

                const statusRank = {
                    menunggu_pembayaran: 0,
                    mencari_mitra: 0,
                    diterima: 1,
                    dalam_perjalanan: 2,
                    dikerjakan: 3,
                    menunggu_konfirmasi: 4,
                    selesai: 5,
                };
                const rank = statusRank[booking.status] ?? 0;
                counter.textContent = `${rank} dari 5`;

                const steps = [
                    {
                        label: 'Pesanan Diterima',
                        sub: null,
                        time: booking.accepted_at ? formatWibTime(booking.accepted_at) : (rank >= 1 ? 'Terkonfirmasi' : 'Menunggu'),
                        done: rank >= 1,
                        active: rank === 1,
                        icon: 'check',
                    },
                    {
                        label: 'Clean Hero Menuju Lokasi',
                        sub: null,
                        time: booking.en_route_at ? formatWibTime(booking.en_route_at) : (rank >= 2 ? 'Dalam perjalanan' : 'Menunggu'),
                        done: rank >= 2,
                        active: rank === 2,
                        icon: 'directions_car',
                    },
                    {
                        label: 'Pembersihan Dimulai',
                        sub: evidence?.before_photo_url ? 'Foto Before sudah diunggah' : null,
                        time: booking.started_at ? formatWibTime(booking.started_at) : (rank >= 3 ? 'Dikerjakan' : 'Menunggu'),
                        done: rank >= 3,
                        active: rank === 3,
                        icon: 'cleaning_services',
                    },
                    {
                        label: 'Menunggu Konfirmasi Anda',
                        sub: booking.escrow_status === 'disputed'
                            ? 'Saldo ditahan — dalam mediasi Admin'
                            : (evidence?.after_photo_url ? 'Foto After siap dicek & dikonfirmasi' : null),
                        time: booking.mitra_finished_at ? formatWibTime(booking.mitra_finished_at) : (rank >= 4 ? 'Siap dicek' : 'Menunggu'),
                        done: rank >= 4,
                        active: rank === 4,
                        icon: 'fact_check',
                    },
                    {
                        label: 'Selesai & Saldo Diteruskan',
                        sub: booking.escrow_status === 'released' ? 'Saldo telah diteruskan ke Clean Hero' : null,
                        time: booking.completed_at ? formatWibTime(booking.completed_at) : (rank >= 5 ? 'Selesai' : 'Menunggu'),
                        done: rank >= 5,
                        active: rank === 5,
                        icon: 'verified',
                    },
                ];

                container.innerHTML = steps.map((step, idx) => {
                    const hasNext = idx < steps.length - 1;
                    let circleClass = 'bg-[#F1F5F9] text-[#64748B]';
                    let lineClass = 'bg-[#E2E8F0]';
                    let labelClass = 'text-[#64748B]';
                    let timeClass = 'text-[#64748B]';
                    let iconName = step.icon;

                    if (step.done && !step.active) {
                        circleClass = 'bg-[#2E9E5B] text-white';
                        lineClass = 'bg-[#2E9E5B]';
                        labelClass = 'text-[#0B3154] font-medium';
                        timeClass = 'text-[#2E9E5B] font-medium';
                        iconName = 'check';
                    } else if (step.active) {
                        circleClass = step.done && idx === 4 ? 'bg-[#2E9E5B] text-white' : 'bg-[#0077CC] text-white';
                        labelClass = step.done && idx === 4 ? 'text-[#2E9E5B] font-semibold' : 'text-[#0077CC] font-semibold';
                        timeClass = step.done && idx === 4 ? 'text-[#2E9E5B] font-semibold' : 'text-[#0077CC] font-semibold';
                    }

                    return `
                        <div class="flex items-start gap-3">
                            <div class="flex flex-col items-center">
                                <div class="w-7 h-7 rounded-full ${circleClass} flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[15px]">${iconName}</span>
                                </div>
                                ${hasNext ? `<div class="w-0.5 h-7 ${lineClass}"></div>` : ''}
                            </div>
                            <div class="flex items-center justify-between w-full pt-0.5 ${hasNext ? 'pb-3' : ''} min-w-0 gap-2">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-[13px] ${labelClass} truncate">${step.label}</span>
                                    ${step.sub ? `<span class="text-[11px] text-[#64748B]">${step.sub}</span>` : ''}
                                </div>
                                <span class="text-[12px] ${timeClass} shrink-0 tabular-nums">${step.time}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            function renderPhotos(evidence) {
                currentEvidence = evidence || null;
                const beforeUrl = evidence?.before_photo_url || null;
                const afterUrl = evidence?.after_photo_url || null;

                const sideBefore = document.getElementById('side-img-before');
                const emptyBefore = document.getElementById('side-empty-before');
                const timeBefore = document.getElementById('side-time-before');

                const sideAfter = document.getElementById('side-img-after');
                const emptyAfter = document.getElementById('side-empty-after');
                const timeAfter = document.getElementById('side-time-after');

                const sliderBefore = document.getElementById('slider-img-before');
                const sliderAfter = document.getElementById('slider-img-after');
                const sliderEmpty = document.getElementById('slider-empty-msg');
                const zoomBtn = document.getElementById('btn-zoom');

                if (beforeUrl) {
                    sideBefore.src = beforeUrl;
                    sideBefore.classList.remove('hidden');
                    emptyBefore.classList.add('hidden');
                    timeBefore.textContent = evidence.before_uploaded_at ? formatWibTime(evidence.before_uploaded_at) : 'Terunggah';
                    sliderBefore.src = beforeUrl;
                    sliderBefore.classList.remove('hidden');
                }

                if (afterUrl) {
                    sideAfter.src = afterUrl;
                    sideAfter.classList.remove('hidden');
                    emptyAfter.classList.add('hidden');
                    timeAfter.textContent = evidence.after_uploaded_at ? formatWibTime(evidence.after_uploaded_at) : 'Terunggah';
                    sliderAfter.src = afterUrl;
                    sliderAfter.classList.remove('hidden');
                }

                if (beforeUrl && afterUrl) {
                    sliderEmpty.classList.add('hidden');
                    sliderEmpty.classList.remove('flex');
                } else {
                    sliderEmpty.classList.remove('hidden');
                    sliderEmpty.classList.add('flex');
                }

                zoomBtn.disabled = !(beforeUrl || afterUrl);

                const notesBox = document.getElementById('mitra-notes-box');
                const notesText = document.getElementById('mitra-notes-text');
                if (evidence?.work_notes) {
                    notesText.textContent = evidence.work_notes;
                    notesBox.classList.remove('hidden');
                    notesBox.classList.add('flex');
                } else {
                    notesBox.classList.add('hidden');
                    notesBox.classList.remove('flex');
                }
            }

            function updateStarButtons(val) {
                selectedRating = val;
                document.querySelectorAll('#rating-stars-wrap .star-btn').forEach((btn) => {
                    const s = Number(btn.getAttribute('data-star'));
                    btn.classList.toggle('text-[#F59E0B]', s <= val);
                    btn.classList.toggle('border-[#FDE68A]', s <= val);
                    btn.classList.toggle('bg-[#FFFBEB]', s <= val);
                    btn.classList.toggle('text-[#CBD5E1]', s > val);
                    btn.classList.toggle('border-[#E2E8F0]', s > val);
                });
                const lbl = document.getElementById('rating-label-text');
                if (lbl) lbl.textContent = `${val} / 5`;
            }

            document.querySelectorAll('#rating-stars-wrap .star-btn').forEach((btn) => {
                btn.addEventListener('click', () => updateStarButtons(Number(btn.getAttribute('data-star'))));
            });
            updateStarButtons(5);

            ['review-comment-input', 'review-photo-input', 'dispute-reason-input'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('focus', () => { isUserEditingForm = true; });
                el.addEventListener('input', () => { isUserEditingForm = true; });
                el.addEventListener('change', () => { isUserEditingForm = true; });
            });

            document.getElementById('btn-toggle-dispute')?.addEventListener('click', () => {
                const df = document.getElementById('dispute-form');
                const willShow = df.classList.contains('hidden');
                df.classList.toggle('hidden', !willShow);
                df.classList.toggle('flex', willShow);
                if (willShow) isUserEditingForm = true;
            });

            document.getElementById('confirm-complete-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('escrow-form-error');
                errEl.classList.add('hidden');
                const btn = document.getElementById('btn-confirm-complete');
                const headers = getAuthHeaders();
                if (!headers) return;

                btn.disabled = true;
                try {
                    const fd = new FormData();
                    fd.append('rating', String(selectedRating));
                    const comment = document.getElementById('review-comment-input').value.trim();
                    if (comment) fd.append('comment', comment);
                    const photoInput = document.getElementById('review-photo-input');
                    if (photoInput.files && photoInput.files[0]) {
                        fd.append('photo', photoInput.files[0]);
                    }

                    const res = await fetch(`/api/bookings/${bookingId}/confirm-complete`, {
                        method: 'POST',
                        headers,
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        errEl.textContent = firstErr || data.message || 'Gagal mengonfirmasi pesanan.';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    isUserEditingForm = false;
                    await loadBookingProgress();
                } catch (err) {
                    errEl.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                    errEl.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                }
            });

            document.getElementById('dispute-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('escrow-form-error');
                errEl.classList.add('hidden');
                const reason = document.getElementById('dispute-reason-input').value.trim();
                if (reason.length < 10) {
                    errEl.textContent = 'Jelaskan kendala minimal 10 karakter agar Admin dapat membantu mediasi.';
                    errEl.classList.remove('hidden');
                    return;
                }
                const btn = document.getElementById('btn-submit-dispute');
                const headers = getAuthHeaders();
                if (!headers) return;

                btn.disabled = true;
                try {
                    const res = await fetch(`/api/bookings/${bookingId}/dispute`, {
                        method: 'POST',
                        headers: { ...headers, 'Content-Type': 'application/json' },
                        body: JSON.stringify({ reason }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        errEl.textContent = firstErr || data.message || 'Gagal mengajukan kendala.';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    isUserEditingForm = false;
                    if (data.admin_wa_url) currentAdminWaUrl = data.admin_wa_url;
                    await loadBookingProgress();
                } catch (err) {
                    errEl.textContent = 'Terjadi kesalahan jaringan.';
                    errEl.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                }
            });

            function renderEscrowAndReview(payload) {
                const booking = payload.booking;
                const review = payload.customer_review || booking.customer_review || null;
                currentAdminWaUrl = payload.admin_wa_url || '#';

                const confirmCard = document.getElementById('escrow-confirm-card');
                const disputedCard = document.getElementById('escrow-disputed-card');
                const reviewCard = document.getElementById('submitted-review-card');
                const resCard = document.getElementById('admin-resolution-card');

                const showConfirm = booking.status === 'menunggu_konfirmasi' && booking.escrow_status !== 'disputed';
                confirmCard.classList.toggle('hidden', !showConfirm);
                confirmCard.classList.toggle('flex', showConfirm);

                if (showConfirm && payload.auto_release_at) {
                    const d = new Date(payload.auto_release_at);
                    const hint = document.getElementById('auto-release-hint');
                    if (!Number.isNaN(d.getTime()) && hint) {
                        hint.textContent = 'Otomatis selesai & saldo cair pada ' + d.toLocaleString('id-ID', {
                            day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta'
                        }) + ' WIB jika tidak ada kendala.';
                        hint.classList.remove('hidden');
                    }
                }

                const isDisputed = booking.escrow_status === 'disputed';
                disputedCard.classList.toggle('hidden', !isDisputed);
                disputedCard.classList.toggle('flex', isDisputed);
                if (isDisputed) {
                    document.getElementById('disputed-reason-text').textContent = booking.dispute_reason || '-';
                    document.getElementById('btn-wa-admin-dispute').href = currentAdminWaUrl;
                }

                if (review) {
                    reviewCard.classList.remove('hidden');
                    reviewCard.classList.add('flex');
                    document.getElementById('submitted-review-stars').textContent = `★ ${review.rating} / 5`;
                    document.getElementById('submitted-review-comment').textContent = review.comment || 'Terima kasih atas ulasan Anda.';
                    const photoEl = document.getElementById('submitted-review-photo');
                    const safeUrl = window.RapiinAuth?.safeMediaUrl ? window.RapiinAuth.safeMediaUrl(review.photo_url) : review.photo_url;
                    if (safeUrl) {
                        photoEl.src = safeUrl;
                        photoEl.classList.remove('hidden');
                    } else {
                        photoEl.classList.add('hidden');
                    }
                } else {
                    reviewCard.classList.add('hidden');
                    reviewCard.classList.remove('flex');
                }

                if (booking.escrow_resolution_notes || booking.escrow_status === 'refunded') {
                    resCard.classList.remove('hidden');
                    resCard.classList.add('flex');
                    document.getElementById('admin-resolution-title').textContent =
                        booking.escrow_status === 'refunded'
                            ? 'Mediasi Selesai — Saldo Ditahan / Diproses Refund'
                            : 'Mediasi Selesai — Keputusan Admin';
                    document.getElementById('admin-resolution-notes').textContent =
                        booking.escrow_resolution_notes || 'Admin telah menyelesaikan mediasi pesanan ini.';
                } else {
                    resCard.classList.add('hidden');
                    resCard.classList.remove('flex');
                }
            }

            function renderDetail(booking, evidence, payload = {}) {
                currentBooking = booking;
                document.getElementById('header-booking-code').textContent = `#${booking.booking_code}`;
                document.getElementById('card-booking-code').textContent = `#${booking.booking_code}`;

                const pkgName = booking.service_package?.name || 'Paket Reguler';
                document.getElementById('detail-service-title').textContent =
                    `${pkgName} • ${booking.room_count} Kamar • ${booking.area_sqm} m²`;
                document.getElementById('detail-schedule').textContent =
                    `${booking.scheduled_date} • ${booking.scheduled_time} WIB`;

                const pill = document.getElementById('live-status-pill');
                const dot = document.getElementById('live-status-dot');
                const pillText = document.getElementById('live-status-text');
                const statusLabel = booking.escrow_status === 'disputed'
                    ? 'Mediasi Admin (Saldo Ditahan)'
                    : (STATUS_BADGES[booking.status] || booking.status);
                pillText.textContent = `Live • ${statusLabel}`;

                if (booking.escrow_status === 'disputed') {
                    pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[12px] font-semibold';
                    dot.className = 'w-2 h-2 rounded-full bg-[#DC2626]';
                    bottomBtnText.textContent = 'Segarkan Status';
                    bottomBtnIcon.textContent = 'refresh';
                } else if (booking.status === 'menunggu_konfirmasi') {
                    pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-[12px] font-semibold';
                    dot.className = 'w-2 h-2 rounded-full bg-[#D97706] animate-pulse';
                    bottomBtnText.textContent = 'Segarkan Progres';
                    bottomBtnIcon.textContent = 'refresh';
                } else if (booking.status === 'selesai') {
                    pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold';
                    dot.className = 'w-2 h-2 rounded-full bg-[#2E9E5B]';
                    bottomBtnText.textContent = 'Pesan Lagi';
                    bottomBtnIcon.textContent = 'replay';
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                } else {
                    pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[12px] font-semibold';
                    dot.className = 'w-2 h-2 rounded-full bg-[#0077CC] animate-pulse';
                    bottomBtnText.textContent = 'Segarkan Progres';
                    bottomBtnIcon.textContent = 'refresh';
                }

                const mitra = booking.mitra || booking.preferred_mitra || null;
                if (mitra) {
                    const mitraAvBox = document.getElementById('mitra-initials');
                    const mitraAvUrl = window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(mitra.avatar_url || mitra.avatar) : '';
                    if (mitraAvUrl) {
                        mitraAvBox.innerHTML = `<img src="${escapeHtml(mitraAvUrl)}" alt="${escapeHtml(mitra.name)}" class="w-full h-full object-cover rounded-full"/>`;
                        mitraAvBox.classList.add('overflow-hidden');
                    } else {
                        mitraAvBox.textContent = getInitials(mitra.name);
                    }
                    document.getElementById('mitra-name').textContent = mitra.name;
                    const rep = payload.mitra_reputation;
                    if (rep && rep.avg_rating) {
                        document.getElementById('mitra-rating-summary').textContent =
                            `Rating ${Number(rep.avg_rating).toFixed(1)}★ (${rep.reviews_count} ulasan)`;
                    }
                    const profileLink = document.getElementById('mitra-public-profile-link');
                    if (profileLink && mitra.id) {
                        profileLink.href = `/customer/mitra/${mitra.id}`;
                        profileLink.classList.remove('hidden');
                    }
                    const contactLink = document.getElementById('contact-mitra-link');
                    if (mitra.phone) {
                        let digits = String(mitra.phone).replace(/\D+/g, '');
                        if (digits.startsWith('0')) digits = '62' + digits.slice(1);
                        contactLink.href = `https://wa.me/${digits}`;
                        contactLink.classList.remove('hidden');
                    }
                }

                renderTimeline(booking, evidence);
                renderPhotos(evidence);
                renderEscrowAndReview({ booking, ...payload });
            }

            bottomBtn.addEventListener('click', () => {
                if (currentBooking && currentBooking.status === 'selesai') {
                    const favMitra = currentBooking.mitra || currentBooking.preferred_mitra || null;
                    localStorage.setItem('rapiin_reorder_draft', JSON.stringify({
                        package_slug: currentBooking.service_package?.slug || 'reguler',
                        package_name: currentBooking.service_package?.name || 'Reguler',
                        room_count: Number(currentBooking.room_count) || 1,
                        area_sqm: Number(currentBooking.area_sqm) || 30,
                        addon_ids: Array.isArray(currentBooking.addon_ids) ? currentBooking.addon_ids : [],
                        total_price: Number(currentBooking.total_price) || 120000,
                        address: currentBooking.address || '',
                        address_notes: currentBooking.address_notes || '',
                        latitude: Number(currentBooking.latitude ?? -6.2088),
                        longitude: Number(currentBooking.longitude ?? 106.8456),
                        preferred_mitra_id: favMitra?.id || currentBooking.preferred_mitra_id || null,
                        preferred_mitra_name: favMitra?.name || null,
                        scheduled_date: null,
                        scheduled_time: null,
                    }));
                    window.location.href = '/customer/pesan?reorder=1';
                    return;
                }
                loadBookingProgress();
            });

            window.setViewMode = function (mode) {
                const side = document.getElementById('view-side');
                const slider = document.getElementById('view-slider');
                const btnSide = document.getElementById('btn-side');
                const btnSlider = document.getElementById('btn-slider');
                if (mode === 'side') {
                    side.classList.remove('hidden');
                    slider.classList.add('hidden');
                    slider.classList.remove('flex');
                    btnSide.className = 'px-3.5 py-1.5 rounded-full bg-[#0077CC] text-white text-[12px] font-semibold transition-colors';
                    btnSlider.className = 'px-3.5 py-1.5 rounded-full text-[#64748B] text-[12px] font-medium transition-colors';
                } else {
                    side.classList.add('hidden');
                    slider.classList.remove('hidden');
                    slider.classList.add('flex');
                    btnSlider.className = 'px-3.5 py-1.5 rounded-full bg-[#0077CC] text-white text-[12px] font-semibold transition-colors';
                    btnSide.className = 'px-3.5 py-1.5 rounded-full text-[#64748B] text-[12px] font-medium transition-colors';
                }
            };

            window.openPreview = function (type) {
                const url = type === 'before'
                    ? currentEvidence?.before_photo_url
                    : (currentEvidence?.after_photo_url || currentEvidence?.before_photo_url);
                if (!url) return;

                const modal = document.getElementById('photo-modal');
                const badge = document.getElementById('modal-badge');
                const img = document.getElementById('modal-img');
                img.src = url;

                if (type === 'before' || !currentEvidence?.after_photo_url) {
                    const t = currentEvidence?.before_uploaded_at ? `Before • ${formatWibTime(currentEvidence.before_uploaded_at)}` : 'Before';
                    badge.textContent = t;
                    badge.className = 'px-2.5 py-0.5 rounded-full bg-[#0B3154] text-white text-[11px] font-semibold';
                } else {
                    const t = currentEvidence?.after_uploaded_at ? `After • ${formatWibTime(currentEvidence.after_uploaded_at)}` : 'After';
                    badge.textContent = t;
                    badge.className = 'px-2.5 py-0.5 rounded-full bg-[#2E9E5B] text-white text-[11px] font-semibold';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closePreview = function () {
                const modal = document.getElementById('photo-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            async function loadBookingProgress() {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const res = await fetch(`/api/bookings/${bookingId}`, { headers });
                    if (res.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    const data = await res.json();
                    if (!res.ok) {
                        errorText.textContent = data.message || 'Gagal memuat progres pesanan.';
                        errorBox.classList.remove('hidden');
                        errorBox.classList.add('flex');
                        return;
                    }

                    errorBox.classList.add('hidden');
                    errorBox.classList.remove('flex');
                    renderDetail(data.booking, data.evidence || data.booking?.evidence, data);
                } catch (err) {
                    errorText.textContent = 'Gagal memuat progres pesanan.';
                    errorBox.classList.remove('hidden');
                    errorBox.classList.add('flex');
                }
            }

            loadBookingProgress();
            pollTimer = setInterval(() => {
                if (!isUserEditingForm && (!currentBooking || (currentBooking.status !== 'selesai' && currentBooking.status !== 'dibatalkan'))) {
                    loadBookingProgress();
                }
            }, 6000);
        })();
    </script>
</body>

</html>
