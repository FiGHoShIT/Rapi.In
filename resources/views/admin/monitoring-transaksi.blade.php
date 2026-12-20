@extends('layouts.admin', ['activeNav' => 'monitoring-transaksi'])

@section('title', 'Monitoring Transaksi & Status Pesanan - Rapi.in Admin')

@section('content')
    <div class="flex flex-col w-full gap-6">
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-semibold uppercase text-[#0077CC] tracking-wider">Operasional Real-Time</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[11px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#2E9E5B]"></span>
                        Live Sync
                    </span>
                </div>
                <h1 class="text-[24px] font-bold text-[#0B3154]">Monitoring Transaksi &amp; Status Pesanan</h1>
                <p class="text-[14px] text-[#64748B]">
                    Pantau seluruh pesanan aktif, status pembayaran QRIS/VA, dan alur Clean Hero secara real-time
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    class="inline-flex items-center gap-2 px-4 h-10 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#0B3154] text-[13px] font-semibold hover:bg-[#F8FAFC] transition-colors"
                    id="resetFiltersBtn" type="button">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    <span>Reset Filter</span>
                </button>
                <button
                    class="inline-flex items-center gap-2 px-4 h-10 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#0B3154] text-[13px] font-semibold hover:border-[#0077CC] transition-colors"
                    id="exportPdfBtn" type="button">
                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                    <span>Ekspor PDF</span>
                </button>
                <button
                    class="inline-flex items-center gap-2 px-5 h-10 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold transition-colors"
                    id="exportCsvBtn" type="button">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Ekspor CSV</span>
                </button>
            </div>
        </div>

        <!-- Top Metrics Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#64748B]">Pesanan Aktif</span>
                    <div class="w-9 h-9 rounded-lg bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">cleaning_services</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-[28px] font-bold text-[#0B3154] tabular-nums" id="metricActive">0</span>
                    <span class="text-[12px] text-[#64748B]">Sedang berjalan</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#FECACA] rounded-xl p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-semibold text-[#991B1B]">Sengketa / Mediasi</span>
                    <div class="w-9 h-9 rounded-lg bg-[#FEF2F2] text-[#DC2626] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">gavel</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-[28px] font-bold text-[#DC2626] tabular-nums" id="metricDisputed">0</span>
                    <span class="text-[12px] text-[#64748B]" id="metricHeldLabel">0 ditahan</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#64748B]">Pembayaran Lunas (QRIS/VA)</span>
                    <div class="w-9 h-9 rounded-lg bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-[28px] font-bold text-[#2E9E5B] tabular-nums" id="metricPaid">0</span>
                    <span class="text-[12px] text-[#2E9E5B] font-medium">Terkonfirmasi</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#64748B]">Menunggu Pembayaran</span>
                    <div class="w-9 h-9 rounded-lg bg-[#FEF3C7] text-[#B45309] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">schedule</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-[28px] font-bold text-[#B45309] tabular-nums" id="metricPending">0</span>
                    <span class="text-[12px] text-[#64748B]">Batas 15 menit</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#64748B]">Omzet Terkonfirmasi</span>
                    <div class="w-9 h-9 rounded-lg bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-[22px] font-bold text-[#0B3154] tabular-nums" id="metricRevenue">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <div class="relative flex-1 min-w-0">
                <span class="material-symbols-outlined text-[19px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                <input
                    class="w-full h-10 pl-10 pr-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] placeholder:text-[#64748B] text-[13px] focus:outline-none focus:border-[#0077CC]"
                    id="searchInput" placeholder="Cari kode booking, pelanggan, atau mitra..." type="text" />
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select class="h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] font-medium text-[#0B3154] outline-none"
                    id="orderStatusFilter">
                    <option value="">Semua Status Pesanan</option>
                    <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
                    <option value="mencari_mitra">Mencari Clean Hero</option>
                    <option value="diterima">Diterima</option>
                    <option value="dalam_perjalanan">Dalam Perjalanan</option>
                    <option value="dikerjakan">Dikerjakan</option>
                    <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>

                <select class="h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] font-medium text-[#0B3154] outline-none"
                    id="escrowStatusFilter">
                    <option value="">Semua Status Escrow</option>
                    <option value="disputed">Sengketa / Mediasi</option>
                    <option value="held">Saldo Ditahan</option>
                    <option value="released">Saldo Cair ke Clean Hero</option>
                    <option value="refunded">Refund / Batal</option>
                </select>

                <select class="h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] font-medium text-[#0B3154] outline-none"
                    id="paymentStatusFilter">
                    <option value="">Semua Status Bayar</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="expired">Expired</option>
                    <option value="failed">Failed</option>
                </select>

                <input class="h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] text-[#0B3154] outline-none"
                    id="dateFromInput" title="Dari tanggal" type="date" />
                <input class="h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[13px] text-[#0B3154] outline-none"
                    id="dateToInput" title="Sampai tanggal" type="date" />
            </div>
        </div>

        <!-- Unified Transaction Table -->
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="text-[16px] font-semibold text-[#0B3154]">Daftar Transaksi</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] text-[12px] font-medium"
                        id="rowCountBadge">0 Pesanan</span>
                </div>
                <span class="text-[12px] text-[#64748B]">Klik Detail / Audit untuk tinjauan foto</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] font-semibold uppercase tracking-wider">
                            <th class="px-6 py-3">Kode Booking</th>
                            <th class="px-6 py-3">Pelanggan &amp; Clean Hero</th>
                            <th class="px-6 py-3">Layanan &amp; Jadwal</th>
                            <th class="px-6 py-3">Status Pesanan</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3 text-right">Total</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]" id="transactionTableBody">
                        <tr>
                            <td class="px-6 py-8 text-center text-[13px] text-[#64748B]" colspan="7">
                                Memuat daftar transaksi...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const tbody = document.getElementById('transactionTableBody');
            const searchInput = document.getElementById('searchInput');
            const orderStatusFilter = document.getElementById('orderStatusFilter');
            const escrowStatusFilter = document.getElementById('escrowStatusFilter');
            const paymentStatusFilter = document.getElementById('paymentStatusFilter');
            const dateFromInput = document.getElementById('dateFromInput');
            const dateToInput = document.getElementById('dateToInput');

            const ORDER_BADGES = {
                menunggu_pembayaran: { label: 'Menunggu Pembayaran', cls: 'bg-[#FEF3C7] text-[#B45309]' },
                mencari_mitra: { label: 'Mencari Clean Hero', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
                diterima: { label: 'Diterima', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
                dalam_perjalanan: { label: 'Dalam Perjalanan', cls: 'bg-[#F0F9FF] text-[#0077CC]' },
                dikerjakan: { label: 'Dikerjakan', cls: 'bg-[#FEF3C7] text-[#B45309]' },
                menunggu_konfirmasi: { label: 'Menunggu Konfirmasi', cls: 'bg-[#FFFBEB] text-[#B45309]' },
                selesai: { label: 'Selesai', cls: 'bg-[#ECFDF3] text-[#2E9E5B]' },
                dibatalkan: { label: 'Dibatalkan', cls: 'bg-[#FEF2F2] text-[#DC2626]' },
            };

            const ESCROW_BADGES = {
                held: { label: 'Saldo Ditahan', cls: 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]' },
                disputed: { label: 'Sengketa Mediasi', cls: 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' },
                released: { label: 'Saldo Cair', cls: 'bg-[#ECFDF3] text-[#2E9E5B]' },
                refunded: { label: 'Refund', cls: 'bg-[#F1F5F9] text-[#64748B]' },
            };

            const PAYMENT_BADGES = {
                paid: { label: 'Paid', cls: 'bg-[#ECFDF3] text-[#2E9E5B]' },
                pending: { label: 'Pending', cls: 'bg-[#FEF3C7] text-[#B45309]' },
                expired: { label: 'Expired', cls: 'bg-[#FEF2F2] text-[#DC2626]' },
                failed: { label: 'Failed', cls: 'bg-[#FEF2F2] text-[#DC2626]' },
            };

            function buildQueryString() {
                const params = new URLSearchParams();
                if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
                if (orderStatusFilter.value) params.set('order_status', orderStatusFilter.value);
                if (escrowStatusFilter.value) params.set('escrow_status', escrowStatusFilter.value);
                if (paymentStatusFilter.value) params.set('payment_status', paymentStatusFilter.value);
                if (dateFromInput.value) params.set('date_from', dateFromInput.value);
                if (dateToInput.value) params.set('date_to', dateToInput.value);
                return params.toString();
            }

            function renderTable(transactions) {
                document.getElementById('rowCountBadge').textContent = `${transactions.length} Pesanan`;

                if (!transactions.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-[13px] text-[#64748B]">Tidak ada transaksi sesuai filter yang dipilih.</td></tr>';
                    return;
                }

                tbody.innerHTML = '';
                transactions.forEach((tx) => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-[#F8FAFC] transition-colors';

                    const orderCfg = ORDER_BADGES[tx.status] || { label: tx.status, cls: 'bg-[#F1F5F9] text-[#64748B]' };
                    const escrowCfg = ESCROW_BADGES[tx.escrow_status] || null;
                    const payCfg = PAYMENT_BADGES[tx.payment_status] || { label: tx.payment_status || 'Pending', cls: 'bg-[#F1F5F9] text-[#64748B]' };

                    tr.innerHTML = `
                        <td class="px-6 py-4 align-top">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-mono text-[13px] font-semibold text-[#0077CC] js-code"></span>
                                <span class="font-mono text-[11px] text-[#64748B] js-inv"></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 align-top">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-semibold text-[#0B3154] js-customer"></span>
                                <span class="text-[12px] text-[#64748B] js-mitra"></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 align-top">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] text-[#0B3154] js-service"></span>
                                <span class="text-[12px] text-[#64748B] js-schedule"></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 align-top">
                            <div class="flex flex-col items-start gap-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[12px] font-semibold ${orderCfg.cls}">${orderCfg.label}</span>
                                ${escrowCfg ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${escrowCfg.cls}">${escrowCfg.label}</span>` : ''}
                            </div>
                        </td>
                        <td class="px-6 py-4 align-top">
                            <div class="flex items-center gap-2">
                                <span class="text-[12px] font-medium text-[#0B3154] js-channel"></span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${payCfg.cls}">${payCfg.label}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 align-top text-right">
                            <span class="text-[13px] font-semibold text-[#0B3154] tabular-nums js-total"></span>
                        </td>
                        <td class="px-6 py-4 align-top text-right">
                            <a href="/admin/transactions/${tx.id}"
                                class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] hover:bg-[#0077CC] hover:text-white hover:border-[#0077CC] text-[#0B3154] text-[12px] font-semibold transition-colors">
                                Detail / Audit
                            </a>
                        </td>
                    `;

                    tr.querySelector('.js-code').textContent = tx.booking_code;
                    tr.querySelector('.js-inv').textContent = tx.invoice_number || '';
                    tr.querySelector('.js-customer').textContent = tx.customer?.name || '-';
                    tr.querySelector('.js-mitra').textContent = `Clean Hero: ${tx.mitra?.name || 'Belum Ditugaskan'}`;
                    tr.querySelector('.js-service').textContent = tx.service_summary || '-';
                    tr.querySelector('.js-schedule').textContent = `${tx.scheduled_date} • ${tx.scheduled_time} WIB`;
                    tr.querySelector('.js-channel').textContent = tx.payment_channel || '-';
                    tr.querySelector('.js-total').textContent = window.RapiinAdmin.formatRupiah(tx.total_price);

                    tbody.appendChild(tr);
                });
            }

            async function loadTransactions() {
                const headers = window.RapiinAdmin.getHeaders(false);
                if (!headers) return;

                const qs = buildQueryString();
                const url = `/api/admin/transactions${qs ? '?' + qs : ''}`;

                try {
                    const res = await fetch(url, { headers });
                    if (!res.ok) throw new Error('Gagal memuat daftar transaksi.');
                    const data = await res.json();

                    document.getElementById('metricActive').textContent = data.metrics?.active_orders_count ?? 0;
                    document.getElementById('metricDisputed').textContent = data.metrics?.disputed_count ?? 0;
                    document.getElementById('metricHeldLabel').textContent = `${data.metrics?.held_escrow_count ?? 0} total ditahan`;
                    document.getElementById('metricPaid').textContent = data.metrics?.paid_payments_count ?? 0;
                    document.getElementById('metricPending').textContent = data.metrics?.pending_payments_count ?? 0;
                    document.getElementById('metricRevenue').textContent = window.RapiinAdmin.formatRupiah(data.metrics?.confirmed_revenue ?? 0);

                    renderTable(data.transactions || []);
                } catch (err) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-[13px] text-[#DC2626]">Gagal memuat data transaksi.</td></tr>';
                }
            }

            document.getElementById('resetFiltersBtn').addEventListener('click', () => {
                searchInput.value = '';
                orderStatusFilter.value = '';
                escrowStatusFilter.value = '';
                paymentStatusFilter.value = '';
                dateFromInput.value = '';
                dateToInput.value = '';
                loadTransactions();
            });

            document.getElementById('exportCsvBtn').addEventListener('click', () => {
                const qs = buildQueryString();
                const url = `/api/admin/transactions/export?format=csv${qs ? '&' + qs : ''}`;
                window.RapiinAdmin.downloadExport(url, 'laporan-transaksi-rapiin.csv');
            });

            document.getElementById('exportPdfBtn').addEventListener('click', () => {
                const qs = buildQueryString();
                const url = `/api/admin/transactions/export?format=pdf${qs ? '&' + qs : ''}`;
                window.RapiinAdmin.downloadExport(url, 'laporan-transaksi-rapiin.pdf');
            });

            [orderStatusFilter, escrowStatusFilter, paymentStatusFilter, dateFromInput, dateToInput].forEach((el) => {
                el.addEventListener('change', loadTransactions);
            });
            searchInput.addEventListener('input', () => {
                clearTimeout(window.__txSearchTimer);
                window.__txSearchTimer = setTimeout(loadTransactions, 250);
            });

            window.RapiinAdmin.ensureAdminSession().then((user) => {
                if (user) loadTransactions();
            });
        })();
    </script>
@endpush
