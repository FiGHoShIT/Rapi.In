@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Detail & Progres Pesanan — Rapi.in Desktop')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="/desktop/customer/riwayat" class="text-xs font-semibold text-[#0077CC] hover:underline inline-flex items-center gap-1 mb-2">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>Kembali ke Riwayat</span>
            </a>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight" id="detail-pkg-name">Memuat Detail Pesanan...</h1>
            <p class="text-xs text-[#64748B] mt-1 font-mono" id="detail-code">-</p>
        </div>
        <span id="detail-status-pill" class="px-4 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold">-</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Timeline & Evidence -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Map -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden">
                <div id="detail-map" class="w-full h-64 z-0"></div>
                <div class="p-4 flex items-center justify-between gap-3 text-xs text-[#64748B]">
                    <span id="detail-address" class="truncate">-</span>
                    <span id="detail-schedule" class="font-semibold text-[#0B3154] shrink-0">-</span>
                </div>
            </div>

            <!-- Timeline Progres -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <h2 class="text-base font-bold text-[#0B3154]">Progres Pengerjaan</h2>
                <div id="timeline-steps" class="space-y-4"></div>
            </div>

            <!-- Before & After Comparison -->
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Bukti Foto Before &amp; After</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <span class="inline-block px-2 py-0.5 rounded bg-[#E2E8F0] text-[#0B3154] text-[10px] font-bold uppercase">Before</span>
                        <div id="before-photo-box" class="aspect-video rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-xs text-[#64748B] overflow-hidden">
                            Belum diunggah
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                        <span class="inline-block px-2 py-0.5 rounded bg-[#ECFDF3] text-[#2E9E5B] text-[10px] font-bold uppercase">After</span>
                        <div id="after-photo-box" class="aspect-video rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-xs text-[#64748B] overflow-hidden">
                            Belum diunggah
                        </div>
                    </div>
                </div>
                <p id="work-notes-text" class="text-xs text-[#64748B] italic hidden"></p>
            </div>

            <!-- Panel Escrow: Konfirmasi Selesai & Rating / Ajukan Kendala -->
            <div id="desktop-escrow-confirm" class="hidden bg-white border-2 border-[#BAE6FD] rounded-2xl p-6 space-y-5">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">verified_user</span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#0B3154]">Konfirmasi Pesanan Selesai &amp; Beri Rating</h2>
                        <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                            Saldo pembayaran Anda ditahan aman di Admin Rapi.in. Periksa hasil foto Before &amp; After, lalu konfirmasi selesai beserta rating agar saldo diteruskan ke Mitra.
                        </p>
                        <p id="desktop-auto-release-hint" class="hidden text-xs font-semibold text-[#0077CC] mt-1"></p>
                    </div>
                </div>

                <div id="desktop-escrow-error" class="hidden rounded-xl bg-[#FEF2F2] border border-[#FECACA] px-4 py-2.5 text-xs text-[#B91C1C] font-medium"></div>

                <form id="desktop-confirm-form" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Rating Kualitas Layanan Clean Hero *</label>
                        <div id="desktop-stars-wrap" class="flex items-center gap-2">
                            @for($s = 1; $s <= 5; $s++)
                            <button type="button" data-star="{{ $s }}" class="d-star-btn w-10 h-10 rounded-xl border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[22px] material-symbols-filled">star</span>
                            </button>
                            @endfor
                            <span id="desktop-rating-text" class="text-sm font-bold text-[#0B3154] ml-2">5 / 5</span>
                        </div>
                    </div>
                    <div>
                        <label for="desktop-review-comment" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Ulasan untuk Clean Hero (Opsional)</label>
                        <textarea id="desktop-review-comment" rows="3" placeholder="Bagikan pengalaman Anda mengenai hasil pembersihan Mitra..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#0077CC] text-sm text-[#0B3154]"></textarea>
                    </div>
                    <div>
                        <label for="desktop-review-photo" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">Foto Hasil dari Anda (Opsional)</label>
                        <input id="desktop-review-photo" type="file" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-xs text-[#64748B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F0F9FF] file:text-[#0077CC]"/>
                    </div>
                    <button type="submit" id="desktop-btn-confirm" class="w-full py-3 px-5 rounded-xl bg-[#2E9E5B] hover:bg-[#248049] text-white text-sm font-bold flex items-center justify-center gap-2 transition-colors disabled:opacity-60">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Konfirmasi Selesai &amp; Teruskan Saldo ke Clean Hero</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-[#E2E8F0] space-y-3">
                    <button type="button" id="desktop-toggle-dispute" class="w-full py-2.5 px-4 rounded-xl border border-[#FECACA] bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#B91C1C] text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">report_problem</span>
                        <span>Tidak Puas? Ajukan Kendala &amp; Tahan Saldo</span>
                    </button>
                    <form id="desktop-dispute-form" class="hidden space-y-3 p-4 rounded-xl bg-[#FFF7ED] border border-[#FED7AA]">
                        <p class="text-xs text-[#9A3412]">Saldo Clean Hero akan <strong>ditahan di Admin</strong> sampai masalah selesai dimediasi via WhatsApp Admin.</p>
                        <textarea id="desktop-dispute-reason" rows="3" placeholder="Jelaskan bagian yang kurang sesuai atau kendala Anda (minimal 10 karakter)..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-[#FDBA74] bg-white text-sm text-[#0B3154]"></textarea>
                        <button type="submit" id="desktop-btn-dispute" class="w-full py-2.5 px-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-white text-xs font-bold flex items-center justify-center gap-1.5 disabled:opacity-60">
                            <span class="material-symbols-outlined text-[17px]">gavel</span>
                            <span>Tahan Saldo &amp; Ajukan Mediasi Admin</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Status Mediasi Sengketa -->
            <div id="desktop-escrow-disputed" class="hidden bg-[#FEF2F2] border border-[#FECACA] rounded-2xl p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[#DC2626] text-[24px]">gavel</span>
                    <div>
                        <h2 class="text-base font-bold text-[#991B1B]">Saldo Ditahan — Dalam Mediasi Admin</h2>
                        <p class="text-xs text-[#7F1D1D] mt-1">Saldo tidak akan diteruskan ke Clean Hero sebelum Admin menyelesaikan mediasi bersama Anda dan Clean Hero melalui WhatsApp.</p>
                    </div>
                </div>
                <div class="bg-white border border-[#FECACA] rounded-xl p-4 text-xs text-[#0B3154]">
                    <p class="font-bold text-[#991B1B] mb-1">Alasan Kendala Anda:</p>
                    <p id="desktop-disputed-reason-text">-</p>
                </div>
                <a id="desktop-btn-wa-admin" href="#" target="_blank" rel="noopener noreferrer"
                   class="w-full py-3 px-5 rounded-xl bg-[#2E9E5B] hover:bg-[#248049] text-white text-sm font-bold flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>Hubungi Admin via WhatsApp</span>
                </a>
            </div>

            <!-- Submitted Review -->
            <div id="desktop-submitted-review" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0B3154]">Ulasan Anda untuk Clean Hero</h2>
                    <span id="desktop-submitted-stars" class="px-3 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-xs font-bold">★ 5 / 5</span>
                </div>
                <p id="desktop-submitted-comment" class="text-sm text-[#475569]"></p>
                <img id="desktop-submitted-photo" src="" alt="Foto Ulasan Pelanggan" class="hidden max-h-60 rounded-xl border border-[#E2E8F0] object-cover"/>
            </div>

            <!-- Admin Resolution -->
            <div id="desktop-admin-resolution" class="hidden bg-[#F8FAFC] border border-[#E2E8F0] rounded-2xl p-5 space-y-1">
                <p id="desktop-admin-res-title" class="text-xs font-bold text-[#0B3154]">Keputusan Mediasi Admin</p>
                <p id="desktop-admin-res-notes" class="text-xs text-[#475569]"></p>
            </div>
        </div>

        <!-- Right Mitra & Payment Info -->
        <aside class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Informasi Clean Hero</h2>
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center font-bold text-base">M</div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#0B3154]" id="mitra-name">Menunggu Clean Hero</p>
                        <p class="text-xs text-[#64748B]" id="mitra-phone">Sistem sedang memproses penugasan</p>
                        <a id="desktop-mitra-profile-link" href="#" class="hidden text-xs font-semibold text-[#0077CC] hover:underline mt-1 inline-block">Lihat Profil &amp; Ulasan Clean Hero →</a>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-[#0B3154]">Rincian Biaya</h2>
                <div class="flex justify-between text-sm">
                    <span class="text-[#64748B]">Total Tagihan</span>
                    <span class="font-extrabold text-[#0B3154]" id="detail-total">Rp 0</span>
                </div>
                <div id="detail-actions" class="pt-2 space-y-2"></div>
            </div>
        </aside>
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

    const bookingId = {{ (int) $bookingId }};
    let map = null;
    let marker = null;
    let selectedRating = 5;
    let isEditingForm = false;

    const stepsOrder = [
        { key: 'diterima', label: 'Pesanan Diterima Clean Hero' },
        { key: 'dalam_perjalanan', label: 'Clean Hero Dalam Perjalanan' },
        { key: 'dikerjakan', label: 'Sedang Dikerjakan' },
        { key: 'menunggu_konfirmasi', label: 'Menunggu Konfirmasi Pelanggan (Saldo di Admin)' },
        { key: 'selesai', label: 'Pekerjaan Selesai & Saldo Diteruskan' },
    ];
    const rank = { mencari_mitra: 0, diterima: 1, dalam_perjalanan: 2, dikerjakan: 3, menunggu_konfirmasi: 4, selesai: 5 };

    function setDesktopStars(val) {
        selectedRating = val;
        document.querySelectorAll('#desktop-stars-wrap .d-star-btn').forEach(btn => {
            const s = Number(btn.dataset.star);
            btn.className = s <= val
                ? 'd-star-btn w-10 h-10 rounded-xl border border-[#FDE68A] bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center transition-colors'
                : 'd-star-btn w-10 h-10 rounded-xl border border-[#E2E8F0] bg-white text-[#CBD5E1] flex items-center justify-center transition-colors';
        });
        document.getElementById('desktop-rating-text').textContent = `${val} / 5`;
    }
    document.querySelectorAll('#desktop-stars-wrap .d-star-btn').forEach(btn => {
        btn.addEventListener('click', () => setDesktopStars(Number(btn.dataset.star)));
    });
    ['desktop-review-comment', 'desktop-review-photo', 'desktop-dispute-reason'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('focus', () => { isEditingForm = true; });
        el.addEventListener('input', () => { isEditingForm = true; });
        el.addEventListener('change', () => { isEditingForm = true; });
    });

    document.getElementById('desktop-toggle-dispute')?.addEventListener('click', () => {
        const df = document.getElementById('desktop-dispute-form');
        df.classList.toggle('hidden');
        if (!df.classList.contains('hidden')) isEditingForm = true;
    });

    document.getElementById('desktop-confirm-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('desktop-escrow-error');
        errBox.classList.add('hidden');
        const btn = document.getElementById('desktop-btn-confirm');
        btn.disabled = true;
        try {
            const fd = new FormData();
            fd.append('rating', String(selectedRating));
            const comment = document.getElementById('desktop-review-comment').value.trim();
            if (comment) fd.append('comment', comment);
            const photoEl = document.getElementById('desktop-review-photo');
            if (photoEl.files && photoEl.files[0]) fd.append('photo', photoEl.files[0]);

            const res = await fetch(`/api/bookings/${bookingId}/confirm-complete`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.RapiinDesktop.getToken() },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) {
                errBox.textContent = (data.errors ? Object.values(data.errors).flat()[0] : null) || data.message || 'Gagal mengonfirmasi pesanan.';
                errBox.classList.remove('hidden');
                return;
            }
            isEditingForm = false;
            await fetchDetail();
        } catch {
            errBox.textContent = 'Terjadi kesalahan jaringan.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });

    document.getElementById('desktop-dispute-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('desktop-escrow-error');
        errBox.classList.add('hidden');
        const reason = document.getElementById('desktop-dispute-reason').value.trim();
        if (reason.length < 10) {
            errBox.textContent = 'Jelaskan kendala minimal 10 karakter agar Admin dapat membantu mediasi.';
            errBox.classList.remove('hidden');
            return;
        }
        const btn = document.getElementById('desktop-btn-dispute');
        btn.disabled = true;
        try {
            const res = await fetch(`/api/bookings/${bookingId}/dispute`, {
                method: 'POST',
                headers: window.RapiinDesktop.headers(),
                body: JSON.stringify({ reason }),
            });
            const data = await res.json();
            if (!res.ok) {
                errBox.textContent = (data.errors ? Object.values(data.errors).flat()[0] : null) || data.message || 'Gagal mengajukan kendala.';
                errBox.classList.remove('hidden');
                return;
            }
            isEditingForm = false;
            await fetchDetail();
        } catch {
            errBox.textContent = 'Terjadi kesalahan jaringan.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });

    async function fetchDetail() {
        const res = await fetch(`/api/bookings/${bookingId}`, { headers: window.RapiinDesktop.headers() });
        if (!res.ok) return;
        const json = await res.json();
        const b = json.booking || json.data || json;

        document.getElementById('detail-pkg-name').textContent = b.service_package?.name || 'Detail Pesanan';
        document.getElementById('detail-code').textContent = b.booking_code;
        const pill = document.getElementById('detail-status-pill');
        if (b.escrow_status === 'disputed') {
            pill.textContent = 'MEDIASI ADMIN (SALDO DITAHAN)';
            pill.className = 'px-4 py-1.5 rounded-full bg-[#FEF2F2] text-[#DC2626] text-xs font-bold';
        } else if (b.status === 'menunggu_konfirmasi') {
            pill.textContent = 'MENUNGGU KONFIRMASI ANDA';
            pill.className = 'px-4 py-1.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-xs font-bold';
        } else if (b.status === 'selesai') {
            pill.textContent = 'SELESAI';
            pill.className = 'px-4 py-1.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-xs font-bold';
        } else {
            pill.textContent = (b.status || '').replaceAll('_', ' ').toUpperCase();
            pill.className = 'px-4 py-1.5 rounded-full bg-[#F0F9FF] text-[#0077CC] text-xs font-bold';
        }
        document.getElementById('detail-address').textContent = b.address || '-';
        document.getElementById('detail-schedule').textContent = `${b.scheduled_date || '-'} · ${b.scheduled_time || ''} WIB`;
        document.getElementById('detail-total').textContent = window.RapiinDesktop.formatRupiah(b.total_price);

        if (b.mitra) {
            document.getElementById('mitra-name').textContent = b.mitra.name;
            const rep = json.mitra_reputation;
            document.getElementById('mitra-phone').textContent = rep && rep.avg_rating
                ? `Rating ${Number(rep.avg_rating).toFixed(1)}★ (${rep.reviews_count} ulasan) · ${b.mitra.phone || 'Terverifikasi'}`
                : (b.mitra.phone || 'Clean Hero Terverifikasi KTP');
            const pLink = document.getElementById('desktop-mitra-profile-link');
            pLink.href = `/desktop/customer/mitra/${b.mitra.id}`;
            pLink.classList.remove('hidden');
        }

        const lat = Number(b.latitude || -6.2088);
        const lng = Number(b.longitude || 106.8456);
        if (!map) {
            map = L.map('detail-map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
            marker = L.marker([lat, lng]).addTo(map);
        }

        const currentRank = rank[b.status] ?? 0;
        document.getElementById('timeline-steps').innerHTML = stepsOrder.map((st, idx) => {
            const done = currentRank >= idx + 1;
            return `
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center ${done ? 'bg-[#2E9E5B] text-white' : 'bg-[#F1F5F9] text-[#94A3B8]'}">
                        <span class="material-symbols-outlined text-[16px]">${done ? 'check' : 'schedule'}</span>
                    </div>
                    <span class="text-sm ${done ? 'font-bold text-[#0B3154]' : 'text-[#64748B]'}">${st.label}</span>
                </div>
            `;
        }).join('');

        const ev = b.evidence;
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
            renderSafePhoto('before-photo-box', ev.before_photo_url || `/storage/${ev.before_photo_path}`, 'Before');
        }
        if (ev?.after_photo_url || ev?.after_photo_path) {
            renderSafePhoto('after-photo-box', ev.after_photo_url || `/storage/${ev.after_photo_path}`, 'After');
        }
        if (ev?.work_notes) {
            const n = document.getElementById('work-notes-text');
            n.textContent = 'Catatan Clean Hero: ' + ev.work_notes;
            n.classList.remove('hidden');
        }

        // Render Escrow / Dispute / Review Panels
        const confirmCard = document.getElementById('desktop-escrow-confirm');
        const disputedCard = document.getElementById('desktop-escrow-disputed');
        const reviewCard = document.getElementById('desktop-submitted-review');
        const resCard = document.getElementById('desktop-admin-resolution');

        const showConfirm = b.status === 'menunggu_konfirmasi' && b.escrow_status !== 'disputed';
        confirmCard.classList.toggle('hidden', !showConfirm);
        if (showConfirm && json.auto_release_at) {
            const d = new Date(json.auto_release_at);
            const hint = document.getElementById('desktop-auto-release-hint');
            if (!Number.isNaN(d.getTime())) {
                hint.textContent = 'Otomatis selesai & saldo cair pada ' + d.toLocaleString('id-ID', {
                    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta'
                }) + ' WIB jika tidak ada kendala.';
                hint.classList.remove('hidden');
            }
        }

        const isDisputed = b.escrow_status === 'disputed';
        disputedCard.classList.toggle('hidden', !isDisputed);
        if (isDisputed) {
            document.getElementById('desktop-disputed-reason-text').textContent = b.dispute_reason || '-';
            document.getElementById('desktop-btn-wa-admin').href = json.admin_wa_url || '#';
        }

        const review = json.customer_review || b.customer_review || null;
        if (review) {
            reviewCard.classList.remove('hidden');
            document.getElementById('desktop-submitted-stars').textContent = `★ ${review.rating} / 5`;
            document.getElementById('desktop-submitted-comment').textContent = review.comment || 'Terima kasih atas ulasan Anda.';
            const pImg = document.getElementById('desktop-submitted-photo');
            const safeP = window.RapiinDesktop.safeMediaUrl(review.photo_url);
            if (safeP) {
                pImg.src = safeP;
                pImg.classList.remove('hidden');
            } else {
                pImg.classList.add('hidden');
            }
        } else {
            reviewCard.classList.add('hidden');
        }

        if (b.escrow_resolution_notes || b.escrow_status === 'refunded') {
            resCard.classList.remove('hidden');
            document.getElementById('desktop-admin-res-title').textContent =
                b.escrow_status === 'refunded' ? 'Mediasi Selesai — Saldo Ditahan / Refund' : 'Keputusan Mediasi Admin';
            document.getElementById('desktop-admin-res-notes').textContent = b.escrow_resolution_notes || 'Admin telah menyelesaikan mediasi.';
        } else {
            resCard.classList.add('hidden');
        }

        const actionsEl = document.getElementById('detail-actions');
        if (b.status === 'selesai') {
            actionsEl.innerHTML = `<a href="/desktop/customer/pesan?reorder_from=${b.id}" class="block w-full py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold text-center">Pesan Ulang Clean Hero Ini</a>`;
        } else if (b.status === 'menunggu_pembayaran') {
            actionsEl.innerHTML = `<a href="/desktop/customer/pembayaran/${b.id}" class="block w-full py-3 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold text-center">Lanjutkan Pembayaran</a>`;
        } else {
            actionsEl.innerHTML = `<a href="/desktop/customer/invoice/${b.id}" class="block w-full py-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white text-[#0B3154] text-xs font-bold text-center">Lihat Invoice Pembayaran</a>`;
        }
    }

    fetchDetail();
    setInterval(() => {
        if (!isEditingForm) fetchDetail();
    }, 8000);
});
</script>
@endpush
