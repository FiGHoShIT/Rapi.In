@extends('layouts.admin', ['activeNav' => 'monitoring-transaksi'])

@section('title', 'Detail Audit Transaksi - Rapi.in Admin')

@section('content')
    <div class="flex flex-col w-full gap-6">
        <!-- Header & Exports -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <a class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#0077CC] hover:text-[#005EA3] w-fit"
                    href="{{ route('admin.transactions.index') }}">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Monitoring</span>
                </a>
                <h1 class="text-[24px] font-bold text-[#0B3154]" id="audit-heading">Audit Transaksi</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <button
                    class="inline-flex items-center justify-center gap-2 px-5 h-10 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[13px] font-semibold text-[#0B3154] hover:border-[#0077CC] transition-colors"
                    id="btn-export-csv" type="button">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Unduh CSV</span>
                </button>
                <button
                    class="inline-flex items-center justify-center gap-2 px-5 h-10 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-[13px] font-semibold text-white transition-colors"
                    id="btn-export-pdf" type="button">
                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                    <span>Unduh Laporan PDF</span>
                </button>
            </div>
        </div>

        <!-- Inline Feedback -->
        <div class="hidden rounded-xl px-4 py-3 text-[13px] items-center gap-2 border" id="audit-alert-box">
            <span class="material-symbols-outlined text-[18px]" id="audit-alert-icon">info</span>
            <span id="audit-alert-text">-</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left 7 Cols: Before-After Photo Audit -->
            <div class="lg:col-span-7 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 flex flex-col gap-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[17px] font-semibold text-[#0B3154]">Audit Bukti Foto Before &amp; After</h2>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[12px] font-semibold text-[#64748B]"
                        id="audit-badge">
                        <span class="material-symbols-outlined text-[16px]">pending_actions</span>
                        <span>Menunggu Verifikasi</span>
                    </span>
                </div>

                <!-- Side-by-Side Before & After Photos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <span class="text-[13px] font-semibold text-[#0B3154]">Foto Before (Sebelum Dibersihkan)</span>
                        <div class="relative rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC] aspect-[4/3] flex items-center justify-center">
                            <img alt="Foto Before" class="hidden w-full h-full object-cover" id="audit-before-img" src="" />
                            <span class="text-[12px] text-[#64748B]" id="audit-before-empty">Belum ada foto Before</span>
                            <div class="hidden absolute bottom-2.5 left-2.5 items-center gap-1 px-2.5 py-1 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[11px] font-medium text-[#0B3154]"
                                id="audit-before-time-pill">
                                <span class="material-symbols-outlined text-[13px] text-[#64748B]">schedule</span>
                                <span id="audit-before-time">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <span class="text-[13px] font-semibold text-[#0B3154]">Foto After (Sesudah Dibersihkan)</span>
                        <div class="relative rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC] aspect-[4/3] flex items-center justify-center">
                            <img alt="Foto After" class="hidden w-full h-full object-cover" id="audit-after-img" src="" />
                            <span class="text-[12px] text-[#64748B]" id="audit-after-empty">Belum ada foto After</span>
                            <div class="hidden absolute bottom-2.5 left-2.5 items-center gap-1 px-2.5 py-1 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[11px] font-medium text-[#2E9E5B]"
                                id="audit-after-time-pill">
                                <span class="material-symbols-outlined text-[13px]"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                <span id="audit-after-time">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Work Notes from Mitra -->
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-1">
                    <div class="flex items-center gap-1.5 text-[12px] font-medium text-[#64748B]">
                        <span class="material-symbols-outlined text-[16px]">notes</span>
                        <span>Catatan Kerja Clean Hero</span>
                    </div>
                    <p class="text-[13px] text-[#0B3154]" id="audit-work-notes">Belum ada catatan kerja dari mitra.</p>
                </div>

                <!-- Admin Audit Notes -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-[#0B3154]" for="admin-audit-notes">
                        Catatan Audit / Kendala Admin
                    </label>
                    <textarea
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#FFFFFF] border border-[#E2E8F0] text-[13px] text-[#0B3154] placeholder:text-[#64748B] outline-none focus:border-[#0077CC]"
                        id="admin-audit-notes"
                        placeholder="Tambahkan hasil verifikasi foto atau catatan kendala untuk tindak lanjut..."
                        rows="2"></textarea>
                </div>

                <!-- Audit Action Buttons -->
                <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
                    <button
                        class="inline-flex items-center justify-center gap-2 px-5 h-11 rounded-full bg-[#2E9E5B] hover:bg-[#166534] text-white text-[13px] font-semibold transition-colors"
                        id="btn-verify-evidence" type="button">
                        <span class="material-symbols-outlined text-[18px]"
                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        <span>Tandai Bukti Terverifikasi</span>
                    </button>
                    <button
                        class="inline-flex items-center justify-center gap-2 px-5 h-11 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#0B3154] hover:border-[#DC2626] hover:text-[#DC2626] text-[13px] font-semibold transition-colors"
                        id="btn-flag-issue" type="button">
                        <span class="material-symbols-outlined text-[18px]">flag</span>
                        <span>Catatan Kendala</span>
                    </button>
                </div>
            </div>

            <!-- Right 5 Cols: Transaction Summary & Finalization -->
            <div class="lg:col-span-5 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 flex flex-col gap-5">
                <h2 class="text-[17px] font-semibold text-[#0B3154]">Ringkasan Transaksi &amp; Finalisasi</h2>

                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E2E8F0]">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold"
                        id="tx-order-status-pill">
                        <span class="material-symbols-outlined text-[15px]"
                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        <span id="tx-order-status">-</span>
                    </span>
                    <span class="font-mono text-[12px] text-[#64748B]" id="tx-payment-meta">-</span>
                </div>

                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] font-medium text-[#64748B]">Pelanggan</span>
                        <div class="text-[14px] text-[#0B3154]">
                            <span class="font-semibold" id="tx-customer-name">-</span>
                            <span class="text-[#64748B]"> • </span>
                            <span class="text-[#64748B]" id="tx-customer-contact">-</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] font-medium text-[#64748B]">Clean Hero Bertugas</span>
                        <div class="flex flex-wrap items-center gap-2 text-[14px] text-[#0B3154]">
                            <span class="font-semibold" id="tx-mitra-name">-</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-semibold">
                                <span class="material-symbols-outlined text-[13px]"
                                    style="font-variation-settings: 'FILL' 1;">verified</span>
                                <span>Clean Hero Terverifikasi</span>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] font-medium text-[#64748B]">Jadwal &amp; Lokasi</span>
                        <div class="flex flex-col gap-1.5 text-[13px] text-[#0B3154]">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-[#64748B]">calendar_today</span>
                                <span id="tx-schedule">-</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[16px] text-[#64748B] mt-0.5">location_on</span>
                                <span id="tx-address">-</span>
                            </div>
                            <div class="flex items-center gap-2 font-mono text-[11px] text-[#64748B]">
                                <span class="material-symbols-outlined text-[15px]">my_location</span>
                                <span id="tx-coords">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E2E8F0] flex flex-col gap-2">
                    <div class="flex items-center justify-between text-[13px] text-[#64748B]">
                        <span id="tx-service-label">Paket Layanan</span>
                        <span class="text-[#0B3154] font-medium" id="tx-service-summary">-</span>
                    </div>
                    <div class="pt-3 mt-1 border-t border-[#E2E8F0] flex items-center justify-between text-[16px] font-bold text-[#0B3154]">
                        <span>Total Pembayaran</span>
                        <span class="tabular-nums" id="tx-total-price">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Escrow Mediation & Mutual Reviews Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left 7 Cols: Kontrol Escrow & Mediasi WhatsApp -->
            <section class="lg:col-span-7 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 flex flex-col gap-4" id="escrow-mediation-panel">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#0077CC] text-[22px]">account_balance</span>
                        <h2 class="text-[17px] font-semibold text-[#0B3154]">Kontrol Escrow &amp; Mediasi Sengketa</h2>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] text-[12px] font-semibold" id="escrow-status-badge">-</span>
                </div>

                <!-- Dispute Alert Box -->
                <div class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] p-4 flex-col gap-1.5" id="admin-dispute-box">
                    <span class="text-[12px] font-bold uppercase tracking-wider text-[#991B1B]">Laporan Kendala dari Pelanggan</span>
                    <p class="text-[13px] text-[#7F1D1D]" id="admin-dispute-reason">-</p>
                </div>

                <!-- WhatsApp Mediation Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a id="admin-wa-mitra-btn" href="#" target="_blank" rel="noopener noreferrer"
                       class="h-11 px-4 rounded-xl bg-[#2E9E5B] hover:bg-[#166534] text-white text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        <span>Hubungi Clean Hero via WA (Minta Penjelasan)</span>
                    </a>
                    <a id="admin-wa-customer-btn" href="#" target="_blank" rel="noopener noreferrer"
                       class="h-11 px-4 rounded-xl bg-[#F0F9FF] border border-[#BAE6FD] hover:bg-[#E0F2FE] text-[#0077CC] text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">forum</span>
                        <span>Hubungi Pelanggan via WA</span>
                    </a>
                </div>

                <!-- Resolution Form (visible while held or disputed) -->
                <div class="hidden flex-col gap-3 pt-2 border-t border-[#E2E8F0]" id="escrow-action-box">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-[#0B3154]" for="escrow-resolution-notes">Catatan Hasil Mediasi Admin</label>
                        <textarea id="escrow-resolution-notes" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] text-[#0B3154] focus:bg-white focus:border-[#0077CC] outline-none"
                                  placeholder="Tulis ringkasan hasil klarifikasi dengan Clean Hero & Pelanggan (wajib diisi jika memilih Refund)..."></textarea>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" id="btn-escrow-release"
                                class="flex-1 min-w-[220px] h-11 px-5 rounded-full bg-[#2E9E5B] hover:bg-[#166534] text-white text-[13px] font-semibold inline-flex items-center justify-center gap-2 transition-colors disabled:opacity-60">
                            <span class="material-symbols-outlined text-[18px]">paid</span>
                            <span>Konfirmasi Selesai &amp; Teruskan Saldo ke Clean Hero</span>
                        </button>
                        <button type="button" id="btn-escrow-refund"
                                class="h-11 px-5 rounded-full bg-[#FEF2F2] border border-[#FECACA] hover:bg-[#DC2626] hover:text-white text-[#DC2626] text-[13px] font-semibold inline-flex items-center justify-center gap-2 transition-colors disabled:opacity-60">
                            <span class="material-symbols-outlined text-[18px]">money_off</span>
                            <span>Tahan / Refund ke Pelanggan</span>
                        </button>
                    </div>
                </div>

                <!-- Already Resolved Summary -->
                <div class="hidden rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 flex-col gap-1" id="escrow-resolved-box">
                    <span class="text-[12px] font-bold text-[#0B3154]" id="escrow-resolved-title">Status Keputusan Escrow</span>
                    <p class="text-[13px] text-[#475569]" id="escrow-resolved-notes">-</p>
                </div>
            </section>

            <!-- Right 5 Cols: Ulasan Dua Arah (Pelanggan <-> Mitra) -->
            <section class="lg:col-span-5 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 flex flex-col gap-4">
                <h2 class="text-[17px] font-semibold text-[#0B3154]">Ulasan &amp; Reputasi Transaksi</h2>

                <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-bold text-[#0B3154]">Ulasan Pelanggan → Clean Hero</span>
                        <span class="text-[12px] font-bold text-[#B45309]" id="admin-cust-rev-rating">Belum ada</span>
                    </div>
                    <p class="text-[13px] text-[#475569]" id="admin-cust-rev-comment">Pelanggan belum mengirimkan ulasan.</p>
                    <img id="admin-cust-rev-photo" src="" alt="Foto Ulasan Pelanggan" class="hidden max-h-40 rounded-lg border border-[#E2E8F0] object-cover"/>
                </div>

                <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-bold text-[#0B3154]">Penilaian Clean Hero → Pelanggan</span>
                        <span class="text-[12px] font-bold text-[#B45309]" id="admin-mitra-rev-rating">Belum ada</span>
                    </div>
                    <div id="admin-mitra-rev-tags" class="flex flex-wrap gap-1.5"></div>
                    <p class="text-[13px] text-[#475569]" id="admin-mitra-rev-comment">Clean Hero belum memberikan catatan reputasi pelanggan.</p>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const transactionId = @json($transactionId);
            const alertBox = document.getElementById('audit-alert-box');
            const alertIcon = document.getElementById('audit-alert-icon');
            const alertText = document.getElementById('audit-alert-text');
            const auditBadge = document.getElementById('audit-badge');
            const adminNotesInput = document.getElementById('admin-audit-notes');

            let currentTx = null;

            function showAlert(msg, isError = false) {
                alertText.textContent = msg;
                alertBox.className = isError
                    ? 'flex rounded-xl px-4 py-3 text-[13px] items-center gap-2 border bg-[#FEF2F2] border-[#FECACA] text-[#DC2626]'
                    : 'flex rounded-xl px-4 py-3 text-[13px] items-center gap-2 border bg-[#ECFDF3] border-[#BBF7D0] text-[#2E9E5B]';
                alertIcon.textContent = isError ? 'error' : 'check_circle';
            }

            function renderAuditBadge(status) {
                if (status === 'verified') {
                    auditBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold';
                    auditBadge.innerHTML = '<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: \'FILL\' 1;">check_circle</span><span>Bukti Terverifikasi</span>';
                } else if (status === 'issue_reported') {
                    auditBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[12px] font-semibold';
                    auditBadge.innerHTML = '<span class="material-symbols-outlined text-[16px]">flag</span><span>Perlu Tindak Lanjut</span>';
                } else {
                    auditBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[12px] font-semibold';
                    auditBadge.innerHTML = '<span class="material-symbols-outlined text-[16px]">pending_actions</span><span>Menunggu Verifikasi</span>';
                }
            }

            function renderEscrowAndReviews(tx, payload = {}) {
                const badge = document.getElementById('escrow-status-badge');
                const status = tx.escrow_status || 'none';
                const badgeMap = {
                    held: { label: 'Ditahan Aman di Admin', cls: 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]' },
                    disputed: { label: 'SENGKETA / MEDIASI AKTIF', cls: 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' },
                    released: { label: 'Saldo Diteruskan ke Clean Hero', cls: 'bg-[#ECFDF3] text-[#2E9E5B]' },
                    refunded: { label: 'Ditahan / Refund ke Pelanggan', cls: 'bg-[#F1F5F9] text-[#64748B]' },
                    none: { label: 'Belum Dibayar / Non-Escrow', cls: 'bg-[#F1F5F9] text-[#64748B]' },
                };
                const bCfg = badgeMap[status] || badgeMap.none;
                badge.textContent = bCfg.label;
                badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-[12px] font-semibold ' + bCfg.cls;

                const disputeBox = document.getElementById('admin-dispute-box');
                if (status === 'disputed' || tx.dispute_reason) {
                    disputeBox.classList.remove('hidden');
                    disputeBox.classList.add('flex');
                    document.getElementById('admin-dispute-reason').textContent = tx.dispute_reason || '-';
                } else {
                    disputeBox.classList.add('hidden');
                    disputeBox.classList.remove('flex');
                }

                const waMitraBtn = document.getElementById('admin-wa-mitra-btn');
                const waCustBtn = document.getElementById('admin-wa-customer-btn');
                if (payload.mitra_wa_url) {
                    waMitraBtn.href = payload.mitra_wa_url;
                    waMitraBtn.classList.remove('opacity-50', 'pointer-events-none');
                } else {
                    waMitraBtn.href = '#';
                    waMitraBtn.classList.add('opacity-50', 'pointer-events-none');
                }
                if (payload.customer_wa_url) {
                    waCustBtn.href = payload.customer_wa_url;
                    waCustBtn.classList.remove('opacity-50', 'pointer-events-none');
                } else {
                    waCustBtn.href = '#';
                    waCustBtn.classList.add('opacity-50', 'pointer-events-none');
                }

                const actionBox = document.getElementById('escrow-action-box');
                const resolvedBox = document.getElementById('escrow-resolved-box');
                if (status === 'held' || status === 'disputed') {
                    actionBox.classList.remove('hidden');
                    actionBox.classList.add('flex');
                    resolvedBox.classList.add('hidden');
                } else {
                    actionBox.classList.add('hidden');
                    actionBox.classList.remove('flex');
                    if (status === 'released' || status === 'refunded') {
                        resolvedBox.classList.remove('hidden');
                        resolvedBox.classList.add('flex');
                        document.getElementById('escrow-resolved-title').textContent =
                            status === 'released' ? 'Saldo Sudah Diteruskan ke Dompet Clean Hero' : 'Saldo Ditahan / Refund ke Pelanggan';
                        document.getElementById('escrow-resolved-notes').textContent =
                            tx.escrow_resolution_notes || 'Diselesaikan otomatis / dikonfirmasi pelanggan.';
                    } else {
                        resolvedBox.classList.add('hidden');
                    }
                }

                // Customer -> Mitra review
                const cRev = payload.customer_review || tx.customer_review || null;
                const cPhoto = document.getElementById('admin-cust-rev-photo');
                if (cRev) {
                    document.getElementById('admin-cust-rev-rating').textContent = `★ ${cRev.rating} / 5`;
                    document.getElementById('admin-cust-rev-comment').textContent = cRev.comment || '(Tanpa komentar tertulis)';
                    const safeUrl = window.RapiinAuth?.safeMediaUrl ? window.RapiinAuth.safeMediaUrl(cRev.photo_url) : cRev.photo_url;
                    if (safeUrl) {
                        cPhoto.src = safeUrl;
                        cPhoto.classList.remove('hidden');
                    } else {
                        cPhoto.classList.add('hidden');
                    }
                } else {
                    document.getElementById('admin-cust-rev-rating').textContent = 'Belum ada';
                    document.getElementById('admin-cust-rev-comment').textContent = 'Pelanggan belum mengirimkan ulasan.';
                    cPhoto.classList.add('hidden');
                }

                // Mitra -> Customer review
                const mRev = payload.mitra_review || tx.mitra_review || null;
                const tagsEl = document.getElementById('admin-mitra-rev-tags');
                if (mRev) {
                    document.getElementById('admin-mitra-rev-rating').textContent = `★ ${mRev.rating} / 5`;
                    document.getElementById('admin-mitra-rev-comment').textContent = mRev.comment || '(Tanpa catatan tertulis)';
                    tagsEl.textContent = '';
                    if (mRev.is_problematic) {
                        const warn = document.createElement('span');
                        warn.className = 'px-2 py-0.5 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[11px] font-bold';
                        warn.textContent = 'Dilaporkan Bermasalah';
                        tagsEl.appendChild(warn);
                    }
                    (mRev.behavior_tags || []).forEach((tg) => {
                        const sp = document.createElement('span');
                        sp.className = 'px-2 py-0.5 rounded-full bg-white border border-[#E2E8F0] text-[11px] text-[#475569]';
                        sp.textContent = tg;
                        tagsEl.appendChild(sp);
                    });
                } else {
                    document.getElementById('admin-mitra-rev-rating').textContent = 'Belum ada';
                    document.getElementById('admin-mitra-rev-comment').textContent = 'Clean Hero belum memberikan catatan reputasi pelanggan.';
                    tagsEl.textContent = '';
                }
            }

            async function submitEscrowDecision(action) {
                const headers = window.RapiinAdmin.getHeaders(true);
                if (!headers) return;
                const notes = document.getElementById('escrow-resolution-notes').value.trim();
                if (action === 'refund' && !notes) {
                    showAlert('Catatan hasil mediasi wajib diisi saat memutuskan Tahan / Refund.', true);
                    return;
                }
                const btnRel = document.getElementById('btn-escrow-release');
                const btnRef = document.getElementById('btn-escrow-refund');
                btnRel.disabled = true;
                btnRef.disabled = true;
                try {
                    const res = await fetch(`/api/admin/transactions/${transactionId}/escrow`, {
                        method: 'PATCH',
                        headers,
                        body: JSON.stringify({ action, notes }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showAlert(data.message || 'Gagal menyimpan keputusan escrow.', true);
                        return;
                    }
                    showAlert(data.message || 'Keputusan escrow berhasil disimpan.');
                    await loadDetail();
                } catch {
                    showAlert('Gagal menghubungi server.', true);
                } finally {
                    btnRel.disabled = false;
                    btnRef.disabled = false;
                }
            }

            function renderDetail(tx, payload = {}) {
                currentTx = tx;
                document.getElementById('audit-heading').textContent = `Audit Transaksi #${tx.booking_code}`;
                document.getElementById('tx-order-status').textContent = (tx.status || '').replaceAll('_', ' ').toUpperCase();
                document.getElementById('tx-payment-meta').textContent =
                    `${(tx.payment_status || 'pending').toUpperCase()} • ${tx.payment_channel || '-'} • ${tx.invoice_number || '-'}`;

                document.getElementById('tx-customer-name').textContent = tx.customer?.name || '-';
                document.getElementById('tx-customer-contact').textContent = tx.customer?.phone || tx.customer?.email || '-';
                document.getElementById('tx-mitra-name').textContent = tx.mitra?.name || 'Belum Ditugaskan';
                document.getElementById('tx-schedule').textContent = `${tx.scheduled_date} • ${tx.scheduled_time} WIB`;
                document.getElementById('tx-address').textContent = `${tx.address || '-'}${tx.address_notes ? ' (' + tx.address_notes + ')' : ''}`;
                document.getElementById('tx-coords').textContent = `${tx.latitude ?? '-'}, ${tx.longitude ?? '-'}`;
                document.getElementById('tx-service-summary').textContent = tx.service_summary || '-';
                document.getElementById('tx-total-price').textContent = window.RapiinAdmin.formatRupiah(tx.total_price);

                const ev = tx.evidence || null;
                renderAuditBadge(ev?.audit_status || 'pending_audit');

                if (ev?.before_photo_url) {
                    const img = document.getElementById('audit-before-img');
                    img.src = ev.before_photo_url;
                    img.classList.remove('hidden');
                    document.getElementById('audit-before-empty').classList.add('hidden');
                    if (ev.before_uploaded_at) {
                        document.getElementById('audit-before-time').textContent =
                            `Terunggah ${window.RapiinAdmin.formatDateTime(ev.before_uploaded_at)}`;
                        document.getElementById('audit-before-time-pill').classList.remove('hidden');
                        document.getElementById('audit-before-time-pill').classList.add('inline-flex');
                    }
                }

                if (ev?.after_photo_url) {
                    const img = document.getElementById('audit-after-img');
                    img.src = ev.after_photo_url;
                    img.classList.remove('hidden');
                    document.getElementById('audit-after-empty').classList.add('hidden');
                    if (ev.after_uploaded_at) {
                        document.getElementById('audit-after-time').textContent =
                            `Terunggah ${window.RapiinAdmin.formatDateTime(ev.after_uploaded_at)}`;
                        document.getElementById('audit-after-time-pill').classList.remove('hidden');
                        document.getElementById('audit-after-time-pill').classList.add('inline-flex');
                    }
                }

                document.getElementById('audit-work-notes').textContent =
                    ev?.work_notes || 'Belum ada catatan kerja dari mitra.';
                adminNotesInput.value = ev?.admin_audit_notes || '';
                renderEscrowAndReviews(tx, payload);
            }

            async function submitAudit(auditStatus) {
                const headers = window.RapiinAdmin.getHeaders(true);
                if (!headers) return;

                try {
                    const res = await fetch(`/api/admin/transactions/${transactionId}/audit`, {
                        method: 'PATCH',
                        headers,
                        body: JSON.stringify({
                            audit_status: auditStatus,
                            admin_audit_notes: adminNotesInput.value.trim(),
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        showAlert(data.message || 'Gagal menyimpan hasil audit.', true);
                        return;
                    }

                    showAlert(data.message || 'Status audit transaksi disimpan.');
                    if (data.transaction) renderDetail(data.transaction);
                } catch (e) {
                    showAlert('Gagal menghubungi server.', true);
                }
            }

            async function loadDetail() {
                const headers = window.RapiinAdmin.getHeaders(false);
                if (!headers) return;

                try {
                    const res = await fetch(`/api/admin/transactions/${transactionId}`, { headers });
                    if (!res.ok) throw new Error('Transaksi tidak ditemukan.');
                    const data = await res.json();
                    renderDetail(data.transaction || data.booking, data);
                } catch (err) {
                    showAlert(err.message || 'Gagal memuat detail transaksi.', true);
                }
            }

            document.getElementById('btn-verify-evidence').addEventListener('click', () => submitAudit('verified'));
            document.getElementById('btn-flag-issue').addEventListener('click', () => submitAudit('issue_reported'));
            document.getElementById('btn-escrow-release').addEventListener('click', () => submitEscrowDecision('release'));
            document.getElementById('btn-escrow-refund').addEventListener('click', () => submitEscrowDecision('refund'));

            document.getElementById('btn-export-csv').addEventListener('click', () => {
                const search = currentTx?.booking_code ? `&search=${encodeURIComponent(currentTx.booking_code)}` : '';
                window.RapiinAdmin.downloadExport(`/api/admin/transactions/export?format=csv${search}`, `transaksi-${transactionId}.csv`);
            });

            document.getElementById('btn-export-pdf').addEventListener('click', () => {
                const search = currentTx?.booking_code ? `&search=${encodeURIComponent(currentTx.booking_code)}` : '';
                window.RapiinAdmin.downloadExport(`/api/admin/transactions/export?format=pdf${search}`, `laporan-transaksi-${transactionId}.pdf`);
            });

            window.RapiinAdmin.ensureAdminSession().then((user) => {
                if (user) loadDetail();
            });
        })();
    </script>
@endpush
