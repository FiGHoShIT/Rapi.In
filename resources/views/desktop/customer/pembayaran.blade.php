@extends('layouts.desktop', ['navMode' => 'customer'])

@section('title', 'Pembayaran Digital — Rapi.in Desktop')

@if (!empty($midtransEnabled))
@push('head')
<script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endpush
@endif

@section('content')
@php
    $isMidtransEnabled = !empty($midtransEnabled);
    $isMidtransProduction = !empty($midtransIsProduction);
@endphp
<div class="max-w-6xl mx-auto px-6 lg:px-10 py-10">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#0077CC] mb-1">Pembayaran Aman</p>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#0B3154] tracking-tight">Selesaikan Pembayaran</h1>
            <p class="text-sm text-[#64748B] mt-1">Pilih metode pembayaran QRIS atau Virtual Account untuk mengonfirmasi pesanan Anda.</p>
        </div>
        <div class="px-4 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-semibold text-[#0B3154]">
            Kode Booking: <span id="dp-booking-code" class="font-mono text-[#0077CC]">{{ $booking?->booking_code ?? ('#' . $bookingId) }}</span>
        </div>
    </div>

    <div id="pay-alert" class="hidden mb-6 px-4 py-3 rounded-xl border text-sm font-medium"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Payment Selection & Active Payment -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Step 1: Select Method -->
            @if ($isMidtransEnabled)
            <div id="method-selector-card" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-[#0B3154]">Pembayaran Resmi Midtrans</h2>
                        <p class="text-xs text-[#64748B] mt-1">Pilih QRIS, GoPay, ShopeePay, Virtual Account Bank, atau Kartu langsung melalui Payment Gateway Midtrans.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#166534] text-[11px] font-bold shrink-0">Terverifikasi Otomatis</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="material-symbols-outlined text-[#0077CC] text-[22px]">qr_code_2</span>
                        <p class="text-xs font-bold text-[#0B3154] mt-1">QRIS</p>
                        <p class="text-[11px] text-[#64748B]">Semua e-wallet</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="material-symbols-outlined text-[#0077CC] text-[22px]">account_balance</span>
                        <p class="text-xs font-bold text-[#0B3154] mt-1">Virtual Account</p>
                        <p class="text-[11px] text-[#64748B]">BCA, BNI, BRI, Mandiri</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="material-symbols-outlined text-[#0077CC] text-[22px]">account_balance_wallet</span>
                        <p class="text-xs font-bold text-[#0B3154] mt-1">E-Wallet</p>
                        <p class="text-[11px] text-[#64748B]">GoPay &amp; ShopeePay</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="material-symbols-outlined text-[#0077CC] text-[22px]">credit_card</span>
                        <p class="text-xs font-bold text-[#0B3154] mt-1">Kartu</p>
                        <p class="text-[11px] text-[#64748B]">Debit &amp; Kredit</p>
                    </div>
                </div>

                <button type="button" id="pay-midtrans-btn"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                    <span>Bayar Sekarang via Midtrans</span>
                </button>

                <div class="p-3.5 rounded-xl bg-[#ECFDF3] border border-[#BBF7D0] flex items-start gap-2.5 text-xs text-[#166534]">
                    <span class="material-symbols-outlined text-[18px] text-[#2E9E5B] shrink-0">verified_user</span>
                    <span>Transaksi diproses langsung oleh <strong>Midtrans Payment Gateway</strong>. Dana Anda ditahan aman di Admin Rapi.in sampai pekerjaan selesai.</span>
                </div>
            </div>
            @else
            <div id="method-selector-card" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <h2 class="text-base font-bold text-[#0B3154]">Pilih Metode Pembayaran</h2>

                <!-- QRIS Option -->
                <label class="cursor-pointer block">
                    <input type="radio" name="pay_method" value="qris" checked class="sr-only peer"/>
                    <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] peer-checked:bg-[#F0F9FF] peer-checked:border-[#0077CC] flex items-center justify-between transition-colors">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-[#0077CC]">
                                <span class="material-symbols-outlined text-[22px]">qr_code_2</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#0B3154]">QRIS Instan</p>
                                <p class="text-xs text-[#64748B]">Scan dengan GoPay, OVO, DANA, ShopeePay, atau m-Banking</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold">Otomatis</span>
                    </div>
                </label>

                <!-- Virtual Account Option -->
                <div class="space-y-3">
                    <label class="cursor-pointer block">
                        <input type="radio" name="pay_method" value="va" class="sr-only peer"/>
                        <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] peer-checked:bg-[#F0F9FF] peer-checked:border-[#0077CC] flex items-center justify-between transition-colors">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-[#0077CC]">
                                    <span class="material-symbols-outlined text-[22px]">account_balance</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#0B3154]">Virtual Account Bank</p>
                                    <p class="text-xs text-[#64748B]">Transfer mudah via ATM, Mobile Banking, atau Internet Banking</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <div id="va-bank-selector" class="hidden pl-4 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach(['BCA', 'BNI', 'BRI', 'Mandiri'] as $bank)
                        <label class="cursor-pointer">
                            <input type="radio" name="va_bank" value="{{ $bank }}" {{ $bank === 'BCA' ? 'checked' : '' }} class="sr-only peer"/>
                            <div class="py-2.5 px-3 rounded-xl border border-[#E2E8F0] bg-white peer-checked:border-[#0077CC] peer-checked:bg-[#F0F9FF] text-center text-xs font-bold text-[#0B3154]">
                                {{ $bank }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="button" id="create-payment-btn"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <span>Buat Kode Pembayaran</span>
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                </button>
            </div>
            @endif

            <!-- Step 2: Active Payment Instructions -->
            <div id="payment-instruction-card" class="hidden bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
                    <div>
                        <p class="text-xs text-[#64748B]">Kode Pembayaran</p>
                        <p class="font-mono font-bold text-sm text-[#0B3154]" id="pay-code-display">-</p>
                    </div>
                    <div class="px-3 py-1.5 rounded-xl bg-[#FEF3C7] text-[#B45309] text-xs font-bold inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">timer</span>
                        <span>Batas Waktu: <span id="pay-countdown" class="font-mono">--:--</span></span>
                    </div>
                </div>

                <!-- Midtrans Snap Active Session View -->
                <div id="snap-box" class="hidden p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F0F9FF] border border-[#BAE6FD] text-[#0077CC] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">payments</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#0B3154]">Sesi Pembayaran Midtrans Aktif</p>
                            <p class="text-xs text-[#64748B] mt-0.5">Selesaikan pembayaran pada jendela Midtrans. Status pesanan diperbarui otomatis begitu pembayaran masuk.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <button type="button" id="reopen-snap-btn"
                                class="flex-1 min-w-[200px] py-2.5 px-4 rounded-xl bg-[#0077CC] hover:bg-[#0062A8] text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">open_in_browser</span>
                            <span>Lanjutkan Pembayaran Midtrans</span>
                        </button>
                        <a id="snap-redirect-link" href="#" target="_blank" rel="noopener noreferrer"
                           class="hidden py-2.5 px-4 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F0F9FF] text-[#0077CC] text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                            <span>Buka Halaman Penuh</span>
                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                        </a>
                    </div>
                </div>

                <!-- QRIS View -->
                <div id="qris-box" class="hidden flex flex-col items-center text-center py-4 space-y-4">
                    <div class="p-4 bg-white border border-[#E2E8F0] rounded-2xl w-56 h-56 flex items-center justify-center">
                        <img id="qris-img" src="" alt="QRIS Code" class="hidden w-48 h-48 object-contain mx-auto"/>
                        <div id="qris-fallback" class="flex flex-col items-center justify-center text-center gap-2 text-[#0B3154]">
                            <span class="material-symbols-outlined text-[72px] text-[#0B3154]">qr_code_2</span>
                            <span class="font-mono text-xs text-[#64748B]" id="qris-fallback-code">-</span>
                        </div>
                    </div>
                    <p class="text-xs text-[#64748B] max-w-sm">Pindai kode QRIS di atas melalui aplikasi GoPay, OVO, DANA, ShopeePay, atau mobile banking Anda.</p>
                    <a id="download-qris-btn" href="#" target="_blank" rel="noopener noreferrer" download="QRIS-Rapiin.png"
                       class="hidden inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F0F9FF] text-xs font-semibold text-[#0077CC] transition-colors">
                        <span class="material-symbols-outlined text-[16px]">download</span>
                        <span>Simpan / Buka Gambar QRIS</span>
                    </a>
                    @if (! $isMidtransProduction)
                    <div id="qris-url-copy-box" class="hidden w-full max-w-md p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between gap-2 text-left">
                        <span id="qris-url-text" class="font-mono text-[11px] text-[#475569] truncate"></span>
                        <button type="button" id="copy-qris-btn" class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0F9FF] text-xs font-semibold text-[#0077CC] shrink-0">Salin URL QR</button>
                    </div>
                    @endif
                </div>

                <!-- VA View -->
                <div id="va-box" class="hidden p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Nomor Virtual Account (<span id="va-bank-label">BCA</span>)</p>
                    <div class="flex items-center justify-between gap-3">
                        <span id="va-number-display" class="font-mono text-xl font-extrabold text-[#0B3154] tracking-wider">-</span>
                        <button type="button" id="copy-va-btn"
                                class="px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0F9FF] text-xs font-semibold text-[#0077CC] inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">content_copy</span>
                            <span>Salin</span>
                        </button>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="button" id="check-status-now-btn"
                            class="w-full py-3 px-4 rounded-xl bg-[#2E9E5B] hover:bg-[#25854B] text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        <span>Saya Sudah Bayar — Cek Status Sekarang</span>
                    </button>
                </div>

                @if (app()->environment(['local', 'testing']) && config('services.payment.driver', 'sandbox') === 'sandbox')
                <!-- Sandbox Simulation Controls (Local Only) -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-dashed border-[#CBD5E1] space-y-3">
                    <p class="text-xs font-bold text-[#0B3154] flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-[#0077CC]">science</span>
                        <span>Simulasi Webhook Sandbox (Testing)</span>
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" id="sim-paid-btn"
                                class="py-2.5 px-4 rounded-xl bg-[#2E9E5B] hover:bg-[#25854B] text-white text-xs font-bold transition-colors">
                            Simulasi Bayar Sukses
                        </button>
                        <button type="button" id="sim-expired-btn"
                                class="py-2.5 px-4 rounded-xl border border-[#FECACA] bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#DC2626] text-xs font-bold transition-colors">
                            Simulasi Kadaluarsa
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Order Summary -->
        <aside class="lg:col-span-5 bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
            <h2 class="text-lg font-bold text-[#0B3154] pb-3 border-b border-[#E2E8F0]">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-[#64748B]">
                    <span>Paket Layanan</span>
                    <span id="dp-pkg-name" class="font-semibold text-[#0B3154]">{{ $booking?->servicePackage?->name ?? 'Memuat...' }}</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Ukuran</span>
                    <span id="dp-size" class="font-semibold text-[#0B3154]">{{ $booking ? ($booking->room_count . ' ruang · ' . $booking->area_sqm . ' m²') : '-' }}</span>
                </div>
                <div class="flex justify-between text-[#64748B]">
                    <span>Jadwal</span>
                    <span id="dp-schedule" class="font-semibold text-[#0B3154]">{{ $booking ? ($booking->scheduled_date . ' ' . $booking->scheduled_time) : '-' }}</span>
                </div>
                <div class="flex justify-between text-[#64748B] gap-4">
                    <span class="shrink-0">Alamat</span>
                    <span id="dp-address" class="font-medium text-[#0B3154] text-right">{{ $booking?->address ?? '-' }}</span>
                </div>
            </div>
            <div class="p-4 rounded-xl bg-[#F0F9FF] border border-[#BAE6FD] flex items-center justify-between">
                <span class="text-xs font-bold text-[#0077CC]">Total Pembayaran</span>
                <span id="dp-total-price" class="text-2xl font-extrabold text-[#0B3154]">Rp {{ number_format((float) ($booking?->total_price ?? 0), 0, ',', '.') }}</span>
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
    let activePayment = @json($booking?->latestPayment);
    let pollTimer = null;
    let countdownTimer = null;
    let isCreatingPayment = false;

    const vaSelector = document.getElementById('va-bank-selector');
    const alertBox = document.getElementById('pay-alert');

    function showAlert(msg, type = 'error') {
        alertBox.className = 'mb-6 px-4 py-3 rounded-xl border text-sm font-medium ' + (
            type === 'success'
                ? 'bg-[#ECFDF3] border-[#BBF7D0] text-[#166534]'
                : 'bg-[#FEF2F2] border-[#FECACA] text-[#B91C1C]'
        );
        alertBox.textContent = msg;
        alertBox.classList.remove('hidden');
    }

    document.querySelectorAll('input[name="pay_method"]').forEach(radio => {
        radio.addEventListener('change', () => {
            vaSelector.classList.toggle('hidden', radio.value !== 'va' || !radio.checked);
        });
    });

    function startCountdown(expiredAt) {
        if (countdownTimer) clearInterval(countdownTimer);
        if (!expiredAt) return;
        const target = new Date(expiredAt).getTime();
        const el = document.getElementById('pay-countdown');

        const tick = () => {
            const diff = Math.min(15 * 60, Math.max(0, Math.floor((target - Date.now()) / 1000)));
            const m = String(Math.floor(diff / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            el.textContent = `${m}:${s}`;
            if (diff <= 0) clearInterval(countdownTimer);
        };
        tick();
        countdownTimer = setInterval(tick, 1000);
    }

    function renderPaymentInstruction(payment) {
        activePayment = payment;
        if (payment.status === 'paid') {
            window.location.href = `/desktop/customer/invoice/${bookingId}`;
            return;
        }

        document.getElementById('payment-instruction-card').classList.remove('hidden');
        document.getElementById('pay-code-display').textContent = payment.payment_code;
        startCountdown(payment.expired_at);

        const snapBox = document.getElementById('snap-box');
        const qrisBox = document.getElementById('qris-box');
        const vaBox = document.getElementById('va-box');

        if (payment.method === 'snap') {
            snapBox?.classList.remove('hidden');
            qrisBox.classList.add('hidden');
            vaBox.classList.add('hidden');
            const redirectLink = document.getElementById('snap-redirect-link');
            if (redirectLink && payment.snap_redirect_url) {
                redirectLink.href = payment.snap_redirect_url;
                redirectLink.classList.remove('hidden');
            }
        } else if (payment.method === 'qris') {
            snapBox?.classList.add('hidden');
            qrisBox.classList.remove('hidden');
            vaBox.classList.add('hidden');
            const qrisImg = document.getElementById('qris-img');
            const qrisFallback = document.getElementById('qris-fallback');
            const qrisFallbackCode = document.getElementById('qris-fallback-code');
            const qrisUrlBox = document.getElementById('qris-url-copy-box');
            const qrisUrlText = document.getElementById('qris-url-text');
            const downloadQrisBtn = document.getElementById('download-qris-btn');

            if (payment.qris_image_url) {
                qrisImg.src = payment.qris_image_url;
                qrisImg.classList.remove('hidden');
                qrisFallback.classList.add('hidden');
                if (downloadQrisBtn) {
                    downloadQrisBtn.href = payment.qris_image_url;
                    downloadQrisBtn.setAttribute('download', `QRIS-${payment.payment_code || 'Rapiin'}.png`);
                    downloadQrisBtn.classList.remove('hidden');
                }
                if (qrisUrlText && qrisUrlBox) {
                    qrisUrlText.textContent = payment.qris_image_url;
                    qrisUrlBox.classList.remove('hidden');
                }
            } else {
                qrisImg.classList.add('hidden');
                qrisFallback.classList.remove('hidden');
                qrisFallbackCode.textContent = payment.payment_code || '-';
                if (downloadQrisBtn) downloadQrisBtn.classList.add('hidden');
                if (qrisUrlBox) qrisUrlBox.classList.add('hidden');
            }
        } else {
            snapBox?.classList.add('hidden');
            vaBox.classList.remove('hidden');
            qrisBox.classList.add('hidden');
            const ch = payment.channel || 'VA';
            document.getElementById('va-bank-label').textContent = ch === 'Mandiri' ? 'Mandiri Bill (Biller - Bill Key)' : ch;
            document.getElementById('va-number-display').textContent = payment.va_number || payment.payment_code;
        }

        if (pollTimer) clearInterval(pollTimer);
        pollTimer = setInterval(async () => {
            await pollPaymentOnce(false);
        }, 4000);
    }

    async function pollPaymentOnce(showFeedback = false) {
        if (!activePayment) return;
        const targetPaymentId = activePayment.id;
        const btn = document.getElementById('check-status-now-btn');
        if (showFeedback && btn) {
            btn.disabled = true;
            btn.classList.add('opacity-70');
        }
        try {
            const res = await fetch(`/api/payments/${targetPaymentId}`, { headers: window.RapiinDesktop.headers() });
            if (!res.ok) {
                if (showFeedback) showAlert('Gagal memeriksa status pembayaran. Coba lagi sebentar.');
                return;
            }
            const d = await res.json();
            const p = d.payment || d.data || d;
            if (p.status === 'paid') {
                activePayment = p;
                if (pollTimer) clearInterval(pollTimer);
                showAlert('Pembayaran terverifikasi! Mengarahkan ke invoice...', 'success');
                window.location.href = `/desktop/customer/invoice/${bookingId}`;
                return;
            }
            // Ignore stale poll response if a newer payment was generated while this request was in flight
            if (activePayment && activePayment.id !== targetPaymentId) {
                return;
            }
            activePayment = p;
            if (p.status === 'expired') {
                if (pollTimer) clearInterval(pollTimer);
                showAlert('Pembayaran telah kadaluarsa. Silakan buat kode pembayaran baru.');
            } else if (showFeedback) {
                showAlert('Pembayaran masih berstatus Menunggu. Jika baru saja membayar, tunggu 3 detik lalu klik lagi.');
            }
        } catch {
            if (showFeedback) showAlert('Gagal terhubung ke server pembayaran.');
        } finally {
            if (showFeedback && btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-70');
            }
        }
    }

    document.getElementById('check-status-now-btn')?.addEventListener('click', () => pollPaymentOnce(true));

    if (activePayment && activePayment.status === 'pending') {
        renderPaymentInstruction(activePayment);
    } else if (activePayment && activePayment.status === 'paid') {
        window.location.href = `/desktop/customer/invoice/${bookingId}`;
    }

    // Hydrate booking & payment securely via Sanctum API (no server-side PII leak)
    (async function hydrateBookingFromApi() {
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
                showAlert('Pesanan tidak ditemukan atau bukan milik akun Anda.');
                return;
            }
            if (!res.ok) return;
            const json = await res.json();
            const b = json.booking;
            if (!b) return;

            document.getElementById('dp-booking-code').textContent = b.booking_code || ('#' + bookingId);
            document.getElementById('dp-pkg-name').textContent = b.service_package?.name || 'Layanan Rapi.in';
            document.getElementById('dp-size').textContent = `${b.room_count ?? '-'} ruang · ${b.area_sqm ?? '-'} m²`;
            document.getElementById('dp-schedule').textContent = `${b.scheduled_date || '-'} ${b.scheduled_time || ''}`.trim();
            document.getElementById('dp-address').textContent = b.address || '-';
            document.getElementById('dp-total-price').textContent = window.RapiinDesktop.formatRupiah(b.total_price);

            if (b.status && b.status !== 'menunggu_pembayaran') {
                window.location.replace(`/desktop/customer/invoice/${bookingId}`);
                return;
            }
            if (b.latest_payment) {
                activePayment = b.latest_payment;
                if (b.latest_payment.status === 'pending') {
                    renderPaymentInstruction(b.latest_payment);
                }
                pollPaymentOnce(false);
            }
        } catch {}
    })();

    function openSnapPopup(payment) {
        if (!payment) return;
        const token = payment.snap_token;
        const redirectUrl = payment.snap_redirect_url;
        if (window.snap && typeof window.snap.pay === 'function' && token) {
            window.snap.pay(token, {
                onSuccess: function () {
                    showAlert('Pembayaran berhasil diterima! Memverifikasi pesanan...', 'success');
                    pollPaymentOnce(true);
                },
                onPending: function () {
                    showAlert('Instruksi pembayaran telah dibuat. Selesaikan pembayaran sebelum batas waktu berakhir.', 'success');
                    pollPaymentOnce(false);
                },
                onError: function () {
                    showAlert('Pembayaran gagal diproses oleh Midtrans. Silakan coba lagi.');
                },
                onClose: function () {
                    pollPaymentOnce(false);
                },
            });
            return;
        }
        if (redirectUrl) {
            window.open(redirectUrl, '_blank', 'noopener,noreferrer');
        } else {
            showAlert('Jendela Midtrans Snap belum siap. Muat ulang halaman lalu coba lagi.');
        }
    }

    document.getElementById('pay-midtrans-btn')?.addEventListener('click', async () => {
        if (activePayment && activePayment.method === 'snap' && activePayment.status === 'pending' && activePayment.snap_token) {
            renderPaymentInstruction(activePayment);
            openSnapPopup(activePayment);
            return;
        }
        if (isCreatingPayment) return;
        const btn = document.getElementById('pay-midtrans-btn');
        const originalHtml = btn.innerHTML;
        isCreatingPayment = true;
        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        btn.innerHTML = '<span>Membuka Midtrans Payment Gateway...</span>';

        try {
            const res = await fetch(`/api/bookings/${bookingId}/payments`, {
                method: 'POST',
                headers: window.RapiinDesktop.headers(),
                body: JSON.stringify({ method: 'snap' }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal membuka Midtrans Payment Gateway.');
                return;
            }
            const payment = data.payment || data.data || data;
            renderPaymentInstruction(payment);
            openSnapPopup(payment);
        } catch {
            showAlert('Gagal terhubung ke server pembayaran. Coba lagi sebentar.');
        } finally {
            isCreatingPayment = false;
            btn.disabled = false;
            btn.classList.remove('opacity-70', 'cursor-not-allowed');
            btn.innerHTML = originalHtml;
        }
    });

    document.getElementById('reopen-snap-btn')?.addEventListener('click', () => {
        if (activePayment && activePayment.snap_token) {
            openSnapPopup(activePayment);
        }
    });

    document.getElementById('create-payment-btn')?.addEventListener('click', async () => {
        if (isCreatingPayment) return;
        const btn = document.getElementById('create-payment-btn');
        const originalHtml = btn.innerHTML;
        isCreatingPayment = true;
        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        btn.innerHTML = '<span>Menyiapkan kode pembayaran...</span>';

        try {
            const method = document.querySelector('input[name="pay_method"]:checked')?.value || 'qris';
            const bank = document.querySelector('input[name="va_bank"]:checked')?.value || 'BCA';
            const body = method === 'va' ? { method: 'va', bank } : { method: 'qris' };

            const res = await fetch(`/api/bookings/${bookingId}/payments`, {
                method: 'POST',
                headers: window.RapiinDesktop.headers(),
                body: JSON.stringify(body),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Gagal membuat pembayaran.');
                return;
            }
            renderPaymentInstruction(data.payment || data.data || data);
        } catch {
            showAlert('Gagal terhubung ke server pembayaran. Coba lagi sebentar.');
        } finally {
            isCreatingPayment = false;
            btn.disabled = false;
            btn.classList.remove('opacity-70', 'cursor-not-allowed');
            btn.innerHTML = originalHtml;
        }
    });

    document.getElementById('copy-va-btn')?.addEventListener('click', () => {
        const txt = document.getElementById('va-number-display').textContent.trim();
        navigator.clipboard?.writeText(txt);
        showAlert('Nomor Virtual Account disalin ke clipboard.', 'success');
    });

    document.getElementById('copy-qris-btn')?.addEventListener('click', () => {
        const txt = document.getElementById('qris-url-text')?.textContent?.trim();
        if (txt) {
            navigator.clipboard?.writeText(txt);
            showAlert('URL QRIS Midtrans disalin ke clipboard.', 'success');
        }
    });

    async function sendSimulation(status) {
        if (!activePayment) return;
        const res = await fetch(`/api/payments/${activePayment.id}/simulate`, {
            method: 'POST',
            headers: window.RapiinDesktop.headers(),
            body: JSON.stringify({ status }),
        });
        if (res.ok && status === 'paid') {
            window.location.href = `/desktop/customer/invoice/${bookingId}`;
        } else if (res.ok) {
            showAlert('Pembayaran disimulasikan kadaluarsa.');
        } else {
            const d = await res.json().catch(() => ({}));
            showAlert(d.message || 'Gagal menjalankan simulasi pembayaran.');
        }
    }

    document.getElementById('sim-paid-btn')?.addEventListener('click', () => sendSimulation('paid'));
    document.getElementById('sim-expired-btn')?.addEventListener('click', () => sendSimulation('expired'));
});
</script>
@endpush
