@extends('layouts.admin', ['activeNav' => 'audit-foto-laporan'])

@section('title', 'Audit Foto & Laporan - Rapi.in Admin')

@section('content')
    <div class="flex flex-col w-full gap-6">
        <!-- Page Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-[24px] font-bold text-[#0B3154]">Audit Foto &amp; Laporan</h1>
                <p class="text-[14px] text-[#64748B]">
                    Tinjau bukti foto Before-After pekerjaan Clean Hero, tindak lanjuti kendala, dan ekspor laporan transaksi
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-64">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#64748B] text-[18px]">search</span>
                    <input
                        class="w-full h-10 pl-10 pr-4 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#0B3154] placeholder:text-[#64748B] text-[13px] focus:outline-none focus:border-[#0077CC]"
                        id="audit-search" placeholder="Cari ID pesanan, Clean Hero, pelanggan..." type="text" />
                </div>
                <button
                    class="inline-flex items-center gap-1.5 px-4 h-10 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#0B3154] text-[13px] font-semibold hover:border-[#0077CC] transition-colors"
                    id="audit-export-csv" type="button">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>CSV</span>
                </button>
                <button
                    class="inline-flex items-center gap-1.5 px-4 h-10 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[13px] font-semibold transition-colors"
                    id="audit-export-pdf" type="button">
                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                    <span>PDF</span>
                </button>
            </div>
        </div>

        <!-- Summary Strip -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Perlu Audit Foto</span>
                    <span class="text-[30px] font-bold text-[#0B3154] tabular-nums" id="countNeedAudit">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">pending_actions</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Laporan Kendala Aktif</span>
                    <span class="text-[30px] font-bold text-[#DC2626] tabular-nums" id="countIssues">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FEF2F2] text-[#DC2626] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">report_problem</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Audit Terverifikasi</span>
                    <span class="text-[30px] font-bold text-[#2E9E5B] tabular-nums" id="countVerified">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">task_alt</span>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2" id="audit-tabs">
            <button class="audit-tab px-4 py-2 rounded-full text-[13px] font-semibold bg-[#0077CC] text-white"
                data-audit="" type="button">Semua</button>
            <button class="audit-tab px-4 py-2 rounded-full text-[13px] font-medium bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B]"
                data-audit="pending_audit" type="button">Perlu Audit</button>
            <button class="audit-tab px-4 py-2 rounded-full text-[13px] font-medium bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B]"
                data-audit="issue_reported" type="button">Kendala Dilaporkan</button>
            <button class="audit-tab px-4 py-2 rounded-full text-[13px] font-medium bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B]"
                data-audit="verified" type="button">Terverifikasi</button>
        </div>

        <!-- Audit Table -->
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] font-semibold uppercase tracking-wider">
                            <th class="py-3.5 px-6">ID Pesanan &amp; Jadwal</th>
                            <th class="py-3.5 px-4">Clean Hero &amp; Pelanggan</th>
                            <th class="py-3.5 px-4">Paket Layanan</th>
                            <th class="py-3.5 px-4">Bukti Foto</th>
                            <th class="py-3.5 px-4">Catatan / Kendala</th>
                            <th class="py-3.5 px-4">Status Audit</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]" id="audit-table-body">
                        <tr>
                            <td class="px-6 py-8 text-center text-[13px] text-[#64748B]" colspan="7">
                                Memuat daftar audit foto &amp; laporan...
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
            const tbody = document.getElementById('audit-table-body');
            const searchInput = document.getElementById('audit-search');
            const tabs = document.querySelectorAll('.audit-tab');
            let currentAuditFilter = '';

            function auditPill(status) {
                if (status === 'verified') {
                    return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#2E9E5B]"></span>Terverifikasi</span>';
                }
                if (status === 'issue_reported') {
                    return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>Kendala Dilaporkan</span>';
                }
                return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#B45309]"></span>Perlu Audit</span>';
            }

            function thumbHtml(url, label, isAfter = false) {
                const safeUrl = window.RapiinAuth ? window.RapiinAuth.safeMediaUrl(url) : '';
                if (!safeUrl) {
                    return `<div class="w-12 h-12 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-[10px] text-[#64748B]">-</div>`;
                }
                const esc = (v) => window.RapiinAuth ? window.RapiinAuth.escapeHtml(v) : String(v ?? '');
                const barCls = isAfter ? 'bg-[#2E9E5B]/90 text-white' : 'bg-[#0B3154]/80 text-white';
                return `
                    <div class="relative w-12 h-12 rounded-lg overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0]">
                        <img src="${esc(safeUrl)}" alt="${esc(label)}" class="w-full h-full object-cover" />
                        <span class="absolute bottom-0 inset-x-0 ${barCls} text-[9px] text-center py-0.5 font-semibold">${esc(label)}</span>
                    </div>
                `;
            }

            function renderRows(list) {
                if (!list.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-[13px] text-[#64748B]">Tidak ada data audit ditemukan.</td></tr>';
                    return;
                }

                tbody.innerHTML = '';
                list.forEach((tx) => {
                    const ev = tx.evidence || null;
                    const auditStatus = ev?.audit_status || 'pending_audit';
                    const noteText = ev?.admin_audit_notes || ev?.work_notes || 'Belum ada catatan';

                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-[#F8FAFC] transition-colors';
                    tr.innerHTML = `
                        <td class="py-4 px-6 align-middle">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-mono text-[13px] font-semibold text-[#0077CC] js-code"></span>
                                <span class="text-[12px] text-[#64748B] js-schedule"></span>
                            </div>
                        </td>
                        <td class="py-4 px-4 align-middle">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-semibold text-[#0B3154] js-mitra"></span>
                                <span class="text-[12px] text-[#64748B] js-customer"></span>
                            </div>
                        </td>
                        <td class="py-4 px-4 align-middle text-[13px] text-[#0B3154] js-service"></td>
                        <td class="py-4 px-4 align-middle">
                            <div class="flex items-center gap-2">
                                ${thumbHtml(ev?.before_photo_url, 'Before', false)}
                                ${thumbHtml(ev?.after_photo_url, 'After', true)}
                            </div>
                        </td>
                        <td class="py-4 px-4 align-middle max-w-xs">
                            <p class="text-[13px] text-[#64748B] line-clamp-2 js-note"></p>
                        </td>
                        <td class="py-4 px-4 align-middle">${auditPill(auditStatus)}</td>
                        <td class="py-4 px-6 align-middle text-right">
                            <a href="/admin/transactions/${tx.id}"
                                class="inline-flex items-center px-4 py-2 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[12px] font-semibold transition-colors">
                                Periksa Foto
                            </a>
                        </td>
                    `;

                    tr.querySelector('.js-code').textContent = `#${tx.booking_code}`;
                    tr.querySelector('.js-schedule').textContent = `${tx.scheduled_date} • ${tx.scheduled_time} WIB`;
                    tr.querySelector('.js-mitra').textContent = `Clean Hero: ${tx.mitra?.name || 'Belum Ditugaskan'}`;
                    tr.querySelector('.js-customer').textContent = `Pelanggan: ${tx.customer?.name || '-'}`;
                    tr.querySelector('.js-service').textContent = tx.service_summary || '-';
                    tr.querySelector('.js-note').textContent = noteText;

                    tbody.appendChild(tr);
                });
            }

            async function loadAuditData() {
                const headers = window.RapiinAdmin.getHeaders(false);
                if (!headers) return;

                const params = new URLSearchParams({ has_evidence: '1' });
                if (currentAuditFilter) params.set('audit_status', currentAuditFilter);
                if (searchInput.value.trim()) params.set('search', searchInput.value.trim());

                try {
                    const res = await fetch(`/api/admin/transactions?${params.toString()}`, { headers });
                    if (!res.ok) throw new Error('Gagal memuat data audit.');
                    const data = await res.json();

                    document.getElementById('countNeedAudit').textContent = data.metrics?.pending_audit_count ?? 0;
                    document.getElementById('countIssues').textContent = data.metrics?.issue_reported_count ?? 0;
                    document.getElementById('countVerified').textContent = data.metrics?.verified_audit_count ?? 0;

                    renderRows(data.transactions || []);
                } catch (e) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-[13px] text-[#DC2626]">Gagal memuat daftar audit.</td></tr>';
                }
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    currentAuditFilter = tab.dataset.audit || '';
                    tabs.forEach((t) => {
                        t.className = 'audit-tab px-4 py-2 rounded-full text-[13px] font-medium bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B]';
                    });
                    tab.className = 'audit-tab px-4 py-2 rounded-full text-[13px] font-semibold bg-[#0077CC] text-white';
                    loadAuditData();
                });
            });

            searchInput.addEventListener('input', () => {
                clearTimeout(window.__auditSearchTimer);
                window.__auditSearchTimer = setTimeout(loadAuditData, 250);
            });

            document.getElementById('audit-export-csv').addEventListener('click', () => {
                const search = searchInput.value.trim() ? `&search=${encodeURIComponent(searchInput.value.trim())}` : '';
                window.RapiinAdmin.downloadExport(`/api/admin/transactions/export?format=csv${search}`, 'laporan-audit-rapiin.csv');
            });

            document.getElementById('audit-export-pdf').addEventListener('click', () => {
                const search = searchInput.value.trim() ? `&search=${encodeURIComponent(searchInput.value.trim())}` : '';
                window.RapiinAdmin.downloadExport(`/api/admin/transactions/export?format=pdf${search}`, 'laporan-audit-rapiin.pdf');
            });

            window.RapiinAdmin.ensureAdminSession().then((user) => {
                if (user) loadAuditData();
            });
        })();
    </script>
@endpush
