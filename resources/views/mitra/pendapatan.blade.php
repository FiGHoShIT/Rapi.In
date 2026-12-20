<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Pendapatan Clean Hero — Rapi.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body, h1, h2, h3, p, span:not(.material-symbols-outlined):not(.font-mono), a, label, input, button {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined', sans-serif !important;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
        }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        ::-webkit-scrollbar { display: none; }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] flex flex-col min-h-screen antialiased">
    <header class="fixed top-0 inset-x-0 z-50 bg-white border-b border-[#E2E8F0] pt-safe">
        <div class="h-16 px-4 flex items-center justify-between gap-2 max-w-md mx-auto">
            <div class="flex items-center gap-1.5 min-w-0">
                <a href="{{ route('mitra.profil') }}" aria-label="Kembali"
                   class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-[#0B3154] hover:bg-[#F8FAFC] transition-colors shrink-0">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <h1 class="text-base font-bold text-[#0B3154] truncate">Pendapatan Clean Hero</h1>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <span class="px-2.5 py-1 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[#64748B] text-xs font-semibold" id="period-badge">
                    Des 2026
                </span>
                <a href="{{ route('mitra.profil') }}" aria-label="Profil Clean Hero"
                   class="w-8 h-8 rounded-full bg-[#0077CC] flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </a>
            </div>
        </div>
    </header>

    <main class="flex flex-col relative w-full max-w-md mx-auto px-4 pt-20 pb-24 flex-1 gap-5">
        <!-- 1. Kartu Ringkasan Saldo Dapat Ditarik -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-[#64748B]">Saldo Dapat Ditarik (Bagian 85%)</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-bold shrink-0">
                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                    Terverifikasi
                </span>
            </div>
            <div class="flex flex-col gap-1">
                <div class="text-3xl font-extrabold text-[#0B3154] tracking-tight" id="available-balance">Rp 0</div>
                <p class="text-xs text-[#64748B]">
                    Akumulasi bagian bersih Clean Hero setelah potongan platform 15%. Pencairan diproses dalam 1x24 jam.
                </p>
            </div>
            <button id="btn-tarik-saldo" type="button"
                    class="w-full h-11 rounded-full bg-[#0077CC] hover:bg-[#0062A8] text-white text-sm font-semibold flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-[19px]">account_balance_wallet</span>
                <span>Tarik Saldo Sekarang</span>
            </button>
        </section>

        <!-- 2. Kartu Saldo Ditahan Aman di Admin (Escrow & Mediasi) -->
        <section class="grid grid-cols-2 gap-3">
            <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-xl p-4 flex flex-col justify-between gap-2 min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs font-semibold text-[#92400E] truncate">Ditahan di Admin</span>
                    <span class="material-symbols-outlined text-[#D97706] text-[18px]">lock_clock</span>
                </div>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="text-base font-extrabold text-[#0B3154] truncate" id="held-balance">Rp 0</span>
                    <span class="text-[11px] text-[#92400E] truncate">Menunggu konfirmasi</span>
                </div>
            </div>

            <div class="bg-[#FEF2F2] border border-[#FECACA] rounded-xl p-4 flex flex-col justify-between gap-2 min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs font-semibold text-[#991B1B] truncate">Dalam Mediasi</span>
                    <span class="material-symbols-outlined text-[#DC2626] text-[18px]">gavel</span>
                </div>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="text-base font-extrabold text-[#0B3154] truncate" id="disputed-balance">Rp 0</span>
                    <span class="text-[11px] text-[#991B1B] truncate">Menunggu keputusan Admin</span>
                </div>
            </div>
        </section>

        <!-- 2b. Dua Kartu Metrik Kecil -->
        <section class="grid grid-cols-2 gap-3">
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between gap-2 min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs font-medium text-[#64748B] truncate">Nilai Kotor Cair</span>
                    <span class="material-symbols-outlined text-[#2E9E5B] text-[18px]">trending_up</span>
                </div>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="text-base font-bold text-[#0B3154] truncate" id="gross-total">Rp 0</span>
                    <span class="text-[11px] font-semibold text-[#2E9E5B] truncate">Terkonfirmasi Selesai</span>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between gap-2 min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs font-medium text-[#64748B] truncate">Pesanan Cair</span>
                    <span class="material-symbols-outlined text-[#0077CC] text-[18px]">task_alt</span>
                </div>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="text-base font-bold text-[#0B3154] truncate" id="completed-count">0 Pekerjaan</span>
                    <span class="text-[11px] text-[#64748B] truncate">Clean Hero Rapi.in</span>
                </div>
            </div>
        </section>

        <!-- 3. Riwayat Transaksi -->
        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0B3154]">Riwayat Transaksi</h2>
                <span class="text-xs text-[#64748B]" id="tx-count-label">0 transaksi</span>
            </div>

            <!-- Filter Chip Horizontal -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="filter-chips">
                <button class="filter-chip px-4 py-1.5 rounded-full bg-[#0077CC] text-white text-xs font-semibold shrink-0 transition-colors"
                        data-filter="semua" type="button">Semua</button>
                <button class="filter-chip px-4 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[#64748B] text-xs font-semibold shrink-0 transition-colors"
                        data-filter="cair" type="button">Saldo Cair</button>
                <button class="filter-chip px-4 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[#64748B] text-xs font-semibold shrink-0 transition-colors"
                        data-filter="ditahan" type="button">Ditahan / Mediasi</button>
            </div>

            <!-- Daftar Kartu Transaksi -->
            <div class="flex flex-col gap-2.5" id="transaction-list">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 text-center text-xs text-[#64748B]">
                    Memuat riwayat pendapatan...
                </div>
            </div>
        </section>

        @include('partials.device-switch-footer')
    </main>

    <!-- Toast Notifikasi Pencairan -->
    <div id="payout-toast"
         class="hidden fixed bottom-20 left-4 right-4 max-w-md mx-auto z-50 bg-[#0B3154] text-white rounded-xl p-3.5 shadow-lg items-center justify-between gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <span class="material-symbols-outlined text-[#2E9E5B] text-[20px] shrink-0">check_circle</span>
            <span class="text-xs font-medium truncate" id="payout-toast-msg">Permintaan pencairan sedang diproses.</span>
        </div>
        <button class="text-[#BAE6FD] text-xs font-bold shrink-0" id="close-toast" type="button">Tutup</button>
    </div>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-white border-t border-[#E2E8F0]">
        <div class="max-w-md mx-auto grid grid-cols-4 items-center h-16 px-2">
            <a href="{{ route('mitra.dashboard') }}" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">assignment</span>
                <span class="text-[12px]">Order</span>
            </a>
            <a href="{{ route('mitra.dashboard') }}?tab=history" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">history</span>
                <span class="text-[12px]">Riwayat</span>
            </a>
            <a href="{{ route('mitra.pendapatan') }}" aria-current="page" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#0077CC] font-semibold">
                <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                <span class="text-[12px]">Pendapatan</span>
            </a>
            <a href="{{ route('mitra.profil') }}" class="flex flex-col items-center justify-center gap-1 min-h-[44px] text-[#64748B] hover:text-[#0B3154]">
                <span class="material-symbols-outlined text-[22px]">person</span>
                <span class="text-[12px]">Profil</span>
            </a>
        </div>
    </nav>

    <script>
        (function () {
            const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
            if (!token) {
                window.location.replace('{{ route('login') }}');
                return;
            }

            const headers = { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token };
            let currentFilter = 'semua';
            let allTransactions = [];
            let currentNet = 0;

            function formatRupiah(v) {
                return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
            }

            function renderList() {
                const list = document.getElementById('transaction-list');
                const filtered = allTransactions.filter(t => currentFilter === 'semua' || t.type === currentFilter);
                document.getElementById('tx-count-label').textContent = `${filtered.length} transaksi`;

                if (!filtered.length) {
                    list.innerHTML = '<div class="bg-white border border-[#E2E8F0] rounded-xl p-6 text-center text-xs text-[#64748B]">Belum ada riwayat transaksi untuk filter ini.</div>';
                    return;
                }

                const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                list.innerHTML = filtered.map(t => {
                    const isDisputed = t.escrowStatus === 'disputed';
                    const isHeld = t.type === 'ditahan';
                    const badgeCls = isDisputed
                        ? 'bg-[#FEF2F2] text-[#DC2626]'
                        : (isHeld ? 'bg-[#FFFBEB] text-[#B45309]' : 'bg-[#ECFDF3] text-[#2E9E5B]');
                    const badgeLabel = isDisputed
                        ? 'Mediasi Admin'
                        : (isHeld ? 'Ditahan di Admin' : 'Saldo Cair');
                    const amountCls = isHeld ? 'text-[#B45309]' : 'text-[#2E9E5B]';
                    return `
                    <article class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[20px]">${isHeld ? 'lock_clock' : 'cleaning_services'}</span>
                            </div>
                            <div class="flex flex-col gap-0.5 min-w-0">
                                <h3 class="text-xs font-bold text-[#0B3154] line-clamp-2">${esc(t.title)}</h3>
                                <span class="text-[11px] font-mono text-[#64748B]">${esc(t.code)} &middot; ${esc(t.date)}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="text-xs font-extrabold ${amountCls} whitespace-nowrap">${isHeld ? '' : '+ '}${formatRupiah(t.share)}</span>
                            <span class="px-2 py-0.5 rounded-full ${badgeCls} text-[10px] font-bold">${badgeLabel}</span>
                        </div>
                    </article>
                `;
                }).join('');
            }

            async function loadEarnings() {
                try {
                    const res = await fetch('/api/mitra/profile', { headers });
                    if (res.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }
                    if (res.status === 403) {
                        const err = await res.json();
                        if (err.redirect_to) window.location.replace(err.redirect_to);
                        return;
                    }
                    if (!res.ok) return;

                    const json = await res.json();
                    const earn = json.earnings || {};
                    currentNet = Number(earn.available_balance ?? json.total_earnings ?? 0);
                    const held = Number(earn.held_earnings ?? json.held_earnings ?? 0);
                    const disputed = Number(earn.disputed_earnings ?? json.disputed_earnings ?? 0);
                    const gross = Number(earn.gross_earnings ?? 0);
                    const completedCount = Number(earn.completed_orders_count ?? 0);

                    document.getElementById('available-balance').textContent = formatRupiah(currentNet);
                    document.getElementById('held-balance').textContent = formatRupiah(held);
                    document.getElementById('disputed-balance').textContent = formatRupiah(disputed);
                    document.getElementById('gross-total').textContent = formatRupiah(gross);
                    document.getElementById('completed-count').textContent = `${completedCount} Pekerjaan`;

                    const escrowTx = (earn.escrow_items || []).map(item => ({
                        type: 'ditahan',
                        escrowStatus: item.escrow_status,
                        code: item.booking_code,
                        title: `${item.service_name} • ${item.customer_name || ''}`,
                        date: item.status === 'menunggu_konfirmasi' ? 'Menunggu Konfirmasi' : 'Berjalan',
                        share: Number(item.mitra_earning || 0),
                    }));

                    const releasedTx = (earn.items || []).map(item => ({
                        type: 'cair',
                        escrowStatus: item.escrow_status || 'released',
                        code: item.booking_code,
                        title: `${item.service_name} • ${item.customer_name || ''}`,
                        date: item.scheduled_date || '-',
                        share: Number(item.mitra_earning || 0),
                    }));

                    allTransactions = [...escrowTx, ...releasedTx];
                    renderList();
                } catch {}
            }

            document.querySelectorAll('.filter-chip').forEach(chip => {
                chip.addEventListener('click', () => {
                    currentFilter = chip.getAttribute('data-filter');
                    document.querySelectorAll('.filter-chip').forEach(c => {
                        const active = c.getAttribute('data-filter') === currentFilter;
                        c.className = active
                            ? 'filter-chip px-4 py-1.5 rounded-full bg-[#0077CC] text-white text-xs font-semibold shrink-0 transition-colors'
                            : 'filter-chip px-4 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[#64748B] text-xs font-semibold shrink-0 transition-colors';
                    });
                    renderList();
                });
            });

            const toast = document.getElementById('payout-toast');
            let toastTimer;
            document.getElementById('btn-tarik-saldo').addEventListener('click', () => {
                document.getElementById('payout-toast-msg').textContent = currentNet > 0
                    ? `Permintaan pencairan ${formatRupiah(currentNet)} sedang diproses.`
                    : 'Belum ada saldo tersedia untuk dicairkan.';
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 4000);
            });

            document.getElementById('close-toast').addEventListener('click', () => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
                clearTimeout(toastTimer);
            });

            loadEarnings();
        })();
    </script>
</body>
</html>
