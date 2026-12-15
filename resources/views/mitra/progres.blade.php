<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_stack" name="shell-type" />
    <title>Progres &amp; Bukti Pekerjaan - Rapi.in Partner</title>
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
                <a aria-label="Kembali ke Detail Pesanan"
                    class="w-10 h-10 -ml-2 shrink-0 flex items-center justify-center rounded-full text-[#0B3154] hover:bg-[#F8FAFC] transition-colors"
                    href="{{ route('mitra.pesanan.show', ['id' => $bookingId]) }}">
                    <span class="material-symbols-outlined text-[22px]">arrow_back</span>
                </a>
                <h1 class="text-[16px] font-semibold text-[#0B3154] truncate">Progres &amp; Bukti Pekerjaan</h1>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] font-mono text-[11px] font-medium shrink-0"
                id="header-booking-code">#RPI-...</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full pt-16 pb-32">
        <div class="w-full max-w-md mx-auto px-4 pt-4 pb-6 flex flex-col gap-4">
            <!-- Inline Error Alert -->
            <div class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-3 text-[13px] text-[#B42318] items-center gap-2"
                id="progres-error" role="alert">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span id="progres-error-text">Terjadi kesalahan.</span>
            </div>

            <!-- Order Summary Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F0F9FF] text-[#0077CC] text-[12px] font-semibold"
                        id="status-badge">
                        <span class="w-2 h-2 rounded-full bg-[#0077CC]"></span>
                        <span id="status-badge-text">Memuat...</span>
                    </span>
                    <span class="font-mono text-[12px] text-[#64748B]" id="card-booking-code">-</span>
                </div>
                <h2 class="text-[16px] font-semibold text-[#0B3154]" id="summary-service">Memuat detail pesanan...</h2>
                <div class="flex flex-col gap-1.5 pt-1 text-[13px] text-[#64748B]">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-[#0077CC] shrink-0">person</span>
                        <span class="truncate" id="summary-customer">-</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-[17px] text-[#0077CC] shrink-0 mt-0.5">location_on</span>
                        <span id="summary-address">-</span>
                    </div>
                </div>
            </section>

            <!-- Status Progres Pekerjaan (3 Tahap) -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-[15px] font-semibold text-[#0B3154]">Status Progres Pekerjaan</h3>
                    <span class="text-[11px] font-medium text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-0.5 rounded-full">
                        3 Tahap
                    </span>
                </div>

                <div class="flex flex-col gap-2.5">
                    <button type="button" data-stage="dalam_perjalanan"
                        class="stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] transition-colors">
                        <div class="stage-icon w-9 h-9 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[19px]">directions_car</span>
                        </div>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[14px] font-semibold text-[#0B3154]">Menuju Lokasi</span>
                            <span class="text-[12px] text-[#64748B] stage-sub" id="sub-dalam_perjalanan">Pilih saat berangkat ke lokasi</span>
                        </div>
                        <span class="stage-pill px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 hidden"></span>
                    </button>

                    <button type="button" data-stage="dikerjakan"
                        class="stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] transition-colors">
                        <div class="stage-icon w-9 h-9 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[19px]">cleaning_services</span>
                        </div>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[14px] font-semibold text-[#0B3154]">Sedang Dikerjakan</span>
                            <span class="text-[12px] text-[#64748B] stage-sub" id="sub-dikerjakan">Pilih saat mulai membersihkan</span>
                        </div>
                        <span class="stage-pill px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 hidden"></span>
                    </button>

                    <button type="button" data-stage="selesai" id="stage-selesai-btn"
                        class="stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                        <div class="stage-icon w-9 h-9 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[19px]">task_alt</span>
                        </div>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[14px] font-semibold text-[#0B3154]">Selesai Dikerjakan</span>
                            <span class="text-[12px] text-[#64748B] stage-sub" id="sub-selesai">Wajib unggah Foto Before &amp; After</span>
                        </div>
                        <span class="stage-pill px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 hidden"></span>
                    </button>
                </div>

                <!-- Guard Helper Note when Before/After not complete -->
                <div class="flex items-start gap-2 rounded-lg bg-[#FFFBEB] border border-[#FDE68A] px-3 py-2.5 text-[12px] text-[#92400E]"
                    id="photo-requirement-warning">
                    <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">info</span>
                    <span>Tombol <strong>Selesai Dikerjakan</strong> aktif setelah Foto Before dan Foto After diunggah.</span>
                </div>

                <!-- Escrow Notice when Menunggu Konfirmasi -->
                <div class="hidden items-start gap-2 rounded-lg bg-[#F0F9FF] border border-[#BAE6FD] px-3 py-2.5 text-[12px] text-[#0B3154]"
                    id="escrow-wait-notice">
                    <span class="material-symbols-outlined text-[16px] text-[#0077CC] shrink-0 mt-0.5">verified_user</span>
                    <span id="escrow-wait-text">Pekerjaan telah dikirim ke pelanggan. Saldo bagian Anda (85%) ditahan aman di Admin hingga pelanggan mengonfirmasi selesai &amp; memberi rating (atau otomatis cair dalam 24 jam).</span>
                </div>
            </section>

            <!-- Photo Evidence Cards -->
            <section class="flex flex-col gap-4">
                <!-- Before Photo -->
                <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[15px] font-semibold text-[#0B3154]">Foto Before (Sebelum Dibersihkan)</h3>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#F1F5F9] text-[#64748B]"
                            id="badge-before">Wajib</span>
                    </div>

                    <div class="relative w-full h-44 rounded-xl overflow-hidden bg-[#F8FAFC] border border-dashed border-[#CBD5E1] flex items-center justify-center">
                        <img alt="Preview Foto Before" class="hidden w-full h-full object-cover" id="img-before" src="" />
                        <div class="flex flex-col items-center gap-1 text-[#64748B] text-center px-4" id="empty-before">
                            <span class="material-symbols-outlined text-[28px]">add_a_photo</span>
                            <span class="text-[12px]">Belum ada foto Before dipilih</span>
                        </div>
                        <span class="hidden absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#0B3154] text-white text-[11px] font-semibold"
                            id="tag-before">Before</span>
                    </div>

                    <span class="text-[12px] text-[#64748B]" id="note-before">Format JPG/PNG • Maks. 5 MB</span>

                    <input accept="image/jpeg,image/png" class="sr-only" id="input-before" type="file" />
                    <label for="input-before"
                        class="cursor-pointer w-full h-11 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#0B3154] text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-[#0077CC]">photo_camera</span>
                        <span id="btn-label-before">Pilih / Unggah Foto Before</span>
                    </label>
                </div>

                <!-- After Photo -->
                <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[15px] font-semibold text-[#0B3154]">Foto After (Sesudah Dibersihkan)</h3>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#F1F5F9] text-[#64748B]"
                            id="badge-after">Wajib</span>
                    </div>

                    <div class="relative w-full h-44 rounded-xl overflow-hidden bg-[#F8FAFC] border border-dashed border-[#CBD5E1] flex items-center justify-center">
                        <img alt="Preview Foto After" class="hidden w-full h-full object-cover" id="img-after" src="" />
                        <div class="flex flex-col items-center gap-1 text-[#64748B] text-center px-4" id="empty-after">
                            <span class="material-symbols-outlined text-[28px]">add_a_photo</span>
                            <span class="text-[12px]">Belum ada foto After dipilih</span>
                        </div>
                        <span class="hidden absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#2E9E5B] text-white text-[11px] font-semibold"
                            id="tag-after">After</span>
                    </div>

                    <span class="text-[12px] text-[#64748B]" id="note-after">Format JPG/PNG • Maks. 5 MB</span>

                    <input accept="image/jpeg,image/png" class="sr-only" id="input-after" type="file" />
                    <label for="input-after"
                        class="cursor-pointer w-full h-11 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#0B3154] text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-[#2E9E5B]">photo_camera</span>
                        <span id="btn-label-after">Pilih / Unggah Foto After</span>
                    </label>
                </div>
            </section>

            <!-- Work Notes Card -->
            <section class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col gap-2">
                <label class="text-[14px] font-semibold text-[#0B3154]" for="job-note">Catatan Pekerjaan (Opsional)</label>
                <textarea
                    class="w-full rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-3 text-[13px] text-[#0B3154] placeholder:text-[#64748B] focus:outline-none focus:border-[#0077CC] transition-colors resize-none"
                    id="job-note" placeholder="Tambahkan catatan kondisi ruangan atau area khusus yang dibersihkan..."
                    rows="3"></textarea>
            </section>
        </div>
    </main>

    <!-- Sticky Bottom Action Bar -->
    <footer class="fixed bottom-0 inset-x-0 z-40 bg-[#FFFFFF] border-t border-[#E2E8F0] pb-safe">
        <div class="w-full max-w-md mx-auto px-4 py-3 flex flex-col gap-2">
            <div class="hidden items-center justify-center gap-1.5 text-[#2E9E5B] text-[13px] font-semibold"
                id="save-feedback">
                <span class="material-symbols-outlined text-[18px]"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <span id="save-feedback-text">Progres &amp; bukti foto berhasil disimpan!</span>
            </div>
            <button
                class="w-full h-12 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[14px] font-semibold flex items-center justify-center gap-2 transition-colors disabled:opacity-60"
                id="save-progress-btn" type="button">
                <span class="material-symbols-outlined text-[20px]">cloud_done</span>
                <span id="save-btn-text">Simpan Progres &amp; Bukti Foto</span>
            </button>
        </div>
    </footer>

    <script>
        (function () {
            const bookingId = @json($bookingId);
            const errorBox = document.getElementById('progres-error');
            const errorText = document.getElementById('progres-error-text');
            const feedbackBox = document.getElementById('save-feedback');
            const feedbackText = document.getElementById('save-feedback-text');
            const saveBtn = document.getElementById('save-progress-btn');
            const saveBtnText = document.getElementById('save-btn-text');
            const inputBefore = document.getElementById('input-before');
            const inputAfter = document.getElementById('input-after');
            const jobNoteInput = document.getElementById('job-note');
            const warningBox = document.getElementById('photo-requirement-warning');

            let currentOrder = null;
            let selectedStage = null;
            let selectedBeforeFile = null;
            let selectedAfterFile = null;
            let serverHasBefore = false;
            let serverHasAfter = false;

            const STATUS_RANK = {
                diterima: 1,
                dalam_perjalanan: 2,
                dikerjakan: 3,
                menunggu_konfirmasi: 4,
                selesai: 5,
            };

            const STATUS_LABELS = {
                diterima: 'Diterima',
                dalam_perjalanan: 'Menuju Lokasi',
                dikerjakan: 'Sedang Dikerjakan',
                menunggu_konfirmasi: 'Menunggu Konfirmasi Pelanggan',
                selesai: 'Selesai & Saldo Cair',
            };

            function getAuthHeaders() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) return null;
                return {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                };
            }

            function showError(msg) {
                errorText.textContent = msg;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('flex');
                feedbackBox.classList.add('hidden');
                feedbackBox.classList.remove('flex');
            }

            function clearError() {
                errorBox.classList.add('hidden');
                errorBox.classList.remove('flex');
            }

            function showSuccess(msg) {
                feedbackText.textContent = msg;
                feedbackBox.classList.remove('hidden');
                feedbackBox.classList.add('flex');
            }

            function formatWibTime(isoStr) {
                if (!isoStr) return '';
                const d = new Date(isoStr);
                if (Number.isNaN(d.getTime())) return '';
                return d.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta',
                }).replace('.', ':') + ' WIB';
            }

            function hasBothPhotosReady() {
                return (serverHasBefore || selectedBeforeFile !== null)
                    && (serverHasAfter || selectedAfterFile !== null);
            }

            function renderPhotoPreview(type, url, timeLabel) {
                const img = document.getElementById(`img-${type}`);
                const empty = document.getElementById(`empty-${type}`);
                const tag = document.getElementById(`tag-${type}`);
                const note = document.getElementById(`note-${type}`);
                const badge = document.getElementById(`badge-${type}`);
                const btnLabel = document.getElementById(`btn-label-${type}`);

                if (url) {
                    img.src = url;
                    img.classList.remove('hidden');
                    empty.classList.add('hidden');
                    tag.classList.remove('hidden');
                    badge.textContent = 'Terunggah';
                    badge.className = 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B]';
                    btnLabel.textContent = type === 'before' ? 'Ganti Foto Before' : 'Ganti Foto After';
                    if (timeLabel) {
                        note.textContent = `JPG/PNG • Maks. 5 MB • ${timeLabel}`;
                    }
                }
            }

            function updateStageButtons() {
                if (!currentOrder) return;
                const currentRank = STATUS_RANK[currentOrder.status] || 1;
                const readyForSelesai = hasBothPhotosReady();
                const isMitraDone = currentOrder.status === 'menunggu_konfirmasi' || currentOrder.status === 'selesai';

                if (readyForSelesai || isMitraDone) {
                    warningBox.classList.add('hidden');
                } else {
                    warningBox.classList.remove('hidden');
                }

                const escrowNotice = document.getElementById('escrow-wait-notice');
                const escrowWaitText = document.getElementById('escrow-wait-text');
                if (currentOrder.status === 'menunggu_konfirmasi' && escrowNotice) {
                    escrowNotice.classList.remove('hidden');
                    escrowNotice.classList.add('flex');
                    if (currentOrder.escrow_status === 'disputed' && escrowWaitText) {
                        escrowWaitText.textContent = 'Saldo sedang ditahan karena pelanggan mengajukan kendala. Admin akan menghubungi Anda via WhatsApp untuk mediasi.';
                    }
                } else if (escrowNotice) {
                    escrowNotice.classList.add('hidden');
                    escrowNotice.classList.remove('flex');
                }

                document.querySelectorAll('.stage-btn').forEach((btn) => {
                    const stage = btn.dataset.stage;
                    const rank = stage === 'selesai' ? 4 : STATUS_RANK[stage];
                    const iconBox = btn.querySelector('.stage-icon');
                    const pill = btn.querySelector('.stage-pill');

                    const isCompleted = rank < currentRank || (isMitraDone && stage === 'selesai');
                    const isCurrent = stage === currentOrder.status && !isMitraDone;
                    const isChosenTarget = selectedStage === stage;

                    if (stage === 'selesai' && !readyForSelesai && !isMitraDone) {
                        btn.disabled = true;
                        if (selectedStage === 'selesai') {
                            selectedStage = currentOrder.status === 'diterima' ? 'dalam_perjalanan' : currentOrder.status;
                        }
                    } else if (rank < currentRank || isMitraDone) {
                        btn.disabled = true;
                    } else {
                        btn.disabled = false;
                    }

                    if (isCompleted) {
                        btn.className = 'stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#2E9E5B]/30 bg-[#ECFDF3] transition-colors';
                        iconBox.className = 'stage-icon w-9 h-9 rounded-full bg-[#2E9E5B] text-white flex items-center justify-center shrink-0';
                        pill.className = 'stage-pill px-2.5 py-1 rounded-full bg-[#FFFFFF] text-[#2E9E5B] text-[11px] font-semibold shrink-0';
                        pill.textContent = 'Selesai';
                        pill.classList.remove('hidden');
                    } else if (isCurrent || isChosenTarget) {
                        btn.className = 'stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#0077CC] bg-[#F0F9FF] transition-colors';
                        iconBox.className = 'stage-icon w-9 h-9 rounded-full bg-[#0077CC] text-white flex items-center justify-center shrink-0';
                        pill.className = 'stage-pill px-2.5 py-1 rounded-full bg-[#0077CC] text-white text-[11px] font-semibold shrink-0';
                        pill.textContent = isCurrent ? 'Aktif' : 'Dipilih';
                        pill.classList.remove('hidden');
                    } else {
                        btn.className = 'stage-btn w-full text-left flex items-center gap-3 p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] transition-colors disabled:opacity-60 disabled:cursor-not-allowed';
                        iconBox.className = 'stage-icon w-9 h-9 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] flex items-center justify-center shrink-0';
                        pill.classList.add('hidden');
                    }
                });
            }

            function renderOrder(order) {
                currentOrder = order;
                document.getElementById('header-booking-code').textContent = `#${order.booking_code}`;
                document.getElementById('card-booking-code').textContent = `#${order.booking_code}`;
                document.getElementById('summary-service').textContent = order.service_summary || '-';

                const customerName = order.customer?.name || 'Pelanggan';
                document.getElementById('summary-customer').textContent =
                    `Pelanggan: ${customerName} • ${order.scheduled_date} • ${order.scheduled_time} WIB`;
                document.getElementById('summary-address').textContent = order.address || '-';

                const badge = document.getElementById('status-badge');
                const badgeText = document.getElementById('status-badge-text');
                badgeText.textContent = STATUS_LABELS[order.status] || order.status;

                if (order.status === 'selesai') {
                    badge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold';
                }

                if (order.en_route_at) {
                    document.getElementById('sub-dalam_perjalanan').textContent = `Tercatat ${formatWibTime(order.en_route_at)}`;
                }
                if (order.started_at) {
                    document.getElementById('sub-dikerjakan').textContent = `Dimulai ${formatWibTime(order.started_at)}`;
                }
                if (order.completed_at) {
                    document.getElementById('sub-selesai').textContent = `Selesai pada ${formatWibTime(order.completed_at)}`;
                }

                const ev = order.evidence || null;
                serverHasBefore = Boolean(ev?.before_photo_path);
                serverHasAfter = Boolean(ev?.after_photo_path);

                if (ev?.before_photo_url) {
                    const t = ev.before_uploaded_at ? `Terunggah ${formatWibTime(ev.before_uploaded_at)}` : 'Terunggah';
                    renderPhotoPreview('before', ev.before_photo_url, t);
                }
                if (ev?.after_photo_url) {
                    const t = ev.after_uploaded_at ? `Terunggah ${formatWibTime(ev.after_uploaded_at)}` : 'Terunggah';
                    renderPhotoPreview('after', ev.after_photo_url, t);
                }
                if (ev?.work_notes && !jobNoteInput.value) {
                    jobNoteInput.value = ev.work_notes;
                }

                if (!selectedStage) {
                    selectedStage = order.status === 'diterima' ? 'dalam_perjalanan' : order.status;
                }

                updateStageButtons();
            }

            function handleFileSelect(type, inputEl) {
                clearError();
                const file = inputEl.files && inputEl.files[0];
                if (!file) return;

                const validTypes = ['image/jpeg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    showError(`Foto ${type === 'before' ? 'Before' : 'After'} harus berformat JPG atau PNG.`);
                    inputEl.value = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showError(`Ukuran Foto ${type === 'before' ? 'Before' : 'After'} maksimal 5 MB.`);
                    inputEl.value = '';
                    return;
                }

                if (type === 'before') {
                    selectedBeforeFile = file;
                } else {
                    selectedAfterFile = file;
                }

                const previewUrl = URL.createObjectURL(file);
                renderPhotoPreview(type, previewUrl, 'Siap diunggah');
                updateStageButtons();
            }

            inputBefore.addEventListener('change', () => handleFileSelect('before', inputBefore));
            inputAfter.addEventListener('change', () => handleFileSelect('after', inputAfter));

            document.querySelectorAll('.stage-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    clearError();
                    selectedStage = btn.dataset.stage;
                    updateStageButtons();
                });
            });

            saveBtn.addEventListener('click', async () => {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                clearError();
                feedbackBox.classList.add('hidden');
                feedbackBox.classList.remove('flex');

                if (selectedStage === 'selesai' && !hasBothPhotosReady()) {
                    showError('Foto Before dan Foto After wajib diunggah sebelum menyelesaikan pekerjaan.');
                    return;
                }

                saveBtn.disabled = true;
                saveBtnText.textContent = 'Menyimpan...';

                try {
                    if (selectedBeforeFile || selectedAfterFile || jobNoteInput.value.trim() !== '') {
                        const formData = new FormData();
                        if (selectedBeforeFile) formData.append('before_photo', selectedBeforeFile);
                        if (selectedAfterFile) formData.append('after_photo', selectedAfterFile);
                        formData.append('work_notes', jobNoteInput.value.trim());

                        const evRes = await fetch(`/api/bookings/${bookingId}/evidences`, {
                            method: 'POST',
                            headers,
                            body: formData,
                        });

                        const evData = await evRes.json();
                        if (!evRes.ok) {
                            showError(evData.message || 'Gagal mengunggah bukti foto.');
                            return;
                        }

                        selectedBeforeFile = null;
                        selectedAfterFile = null;
                        if (evData.booking) {
                            renderOrder({ ...currentOrder, ...evData.booking, evidence: evData.evidence });
                        }
                    }

                    if (selectedStage && selectedStage !== 'diterima' && currentOrder.status !== 'selesai' && currentOrder.status !== 'menunggu_konfirmasi') {
                        const progRes = await fetch(`/api/bookings/${bookingId}/progress`, {
                            method: 'PATCH',
                            headers: {
                                ...headers,
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                status: selectedStage,
                                work_notes: jobNoteInput.value.trim(),
                            }),
                        });

                        const progData = await progRes.json();
                        if (!progRes.ok) {
                            showError(progData.message || 'Gagal memperbarui status progres.');
                            return;
                        }

                        if (progData.booking) {
                            selectedStage = progData.booking.status;
                            renderOrder({ ...currentOrder, ...progData.booking, evidence: progData.evidence });
                        }
                    }

                    showSuccess('Progres & bukti foto berhasil disimpan!');
                } catch (err) {
                    showError('Gagal terhubung ke server. Silakan coba lagi.');
                } finally {
                    saveBtn.disabled = false;
                    saveBtnText.textContent = 'Simpan Progres & Bukti Foto';
                }
            });

            async function loadOrder() {
                const headers = getAuthHeaders();
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const res = await fetch(`/api/mitra/orders/${bookingId}`, { headers });

                    if (res.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    const data = await res.json();
                    if (res.status === 403 && data.redirect_to) {
                        window.location.replace(data.redirect_to);
                        return;
                    }

                    if (!res.ok) {
                        showError(data.message || 'Gagal memuat detail pesanan.');
                        return;
                    }

                    renderOrder(data.order || data.booking);
                } catch (err) {
                    showError('Gagal memuat detail pesanan.');
                }
            }

            loadOrder();
        })();
    </script>
</body>

</html>
