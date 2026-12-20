@extends('layouts.admin', ['activeNav' => 'verifikasi-mitra'])

@section('title', 'Verifikasi Pendaftaran Clean Hero - Rapi.in Admin')

@section('content')
    <div class="flex flex-col w-full gap-6">
        <!-- Header & Search -->
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#F0F9FF] text-[#0077CC] border border-[#0077CC]/15 text-[11px] font-semibold uppercase tracking-wider">
                        Operasional Clean Hero
                    </span>
                    <span class="text-[12px] text-[#64748B]">Antrean Verifikasi</span>
                </div>
                <h1 class="text-[24px] font-bold text-[#0B3154]">Verifikasi Pendaftaran Clean Hero</h1>
                <p class="text-[14px] text-[#64748B]">
                    Periksa berkas KTP dan SKCK calon Clean Hero sebelum mengaktifkan akun untuk menerima pesanan
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="material-symbols-outlined text-[18px] text-[#64748B]">search</span>
                    <input class="bg-transparent outline-none text-[13px] text-[#0B3154] placeholder:text-[#64748B] w-56"
                        id="searchInput" placeholder="Cari nama, email, atau ponsel..." type="text" />
                </div>
                <select class="h-10 px-4 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[13px] font-medium text-[#0B3154] outline-none"
                    id="statusFilter">
                    <option value="pending">Menunggu Verifikasi</option>
                    <option value="approved">Sudah Terverifikasi</option>
                    <option value="rejected">Ditolak</option>
                    <option value="all">Semua Status</option>
                </select>
            </div>
        </div>

        <!-- Inline Feedback Banner -->
        <div class="hidden rounded-xl px-4 py-3 text-[13px] items-center justify-between gap-2 border" id="admin-alert-box">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" id="admin-alert-icon">info</span>
                <span id="admin-alert-text">-</span>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Menunggu Verifikasi</span>
                    <span class="text-[32px] font-bold text-[#0B3154] tabular-nums" id="countPending">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">hourglass_top</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Terverifikasi Aktif</span>
                    <span class="text-[32px] font-bold text-[#2E9E5B] tabular-nums" id="countApproved">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#ECFDF3] text-[#2E9E5B] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">verified</span>
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex items-center justify-between">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-medium text-[#64748B]">Ditolak</span>
                    <span class="text-[32px] font-bold text-[#DC2626] tabular-nums" id="countRejected">0</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FEF2F2] text-[#DC2626] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">cancel</span>
                </div>
            </div>
        </div>

        <!-- Candidate Queue Table -->
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="text-[16px] font-semibold text-[#0B3154]">Daftar Calon Clean Hero</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFFFFF] border border-[#E2E8F0] text-[#64748B] text-[12px] font-medium"
                        id="tableCountBadge">0 Pendaftar</span>
                </div>
                <span class="text-[12px] text-[#64748B]">Verifikasi KTP &amp; SKCK</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] font-semibold uppercase tracking-wider">
                            <th class="px-6 py-3">Calon Clean Hero</th>
                            <th class="px-6 py-3">Berkas</th>
                            <th class="px-6 py-3">Tanggal Unggah</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]" id="candidateTableBody">
                        <tr>
                            <td class="px-6 py-8 text-center text-[13px] text-[#64748B]" colspan="5">
                                Memuat daftar verifikasi mitra...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Document Preview & Decision Modal -->
    <div class="hidden fixed inset-0 z-50 items-center justify-center p-4" id="documentModal"
        style="background-color: rgba(11, 49, 84, 0.45);">
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl w-full max-w-2xl overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div class="flex flex-col gap-0.5">
                    <h2 class="text-[17px] font-semibold text-[#0B3154]" id="modalCandidateName">Pratinjau Berkas Calon Clean Hero</h2>
                    <span class="text-[13px] text-[#64748B]" id="modalCandidateMeta">-</span>
                </div>
                <button
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0B3154] transition-colors"
                    id="closeModalBtn" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-6 flex flex-col gap-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <span class="text-[13px] font-semibold text-[#0B3154]">Foto KTP</span>
                        <div class="rounded-xl overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0] aspect-[16/10] relative flex items-center justify-center">
                            <img alt="Foto KTP Calon Clean Hero" class="w-full h-full object-cover" id="modalKtpImg" src="" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <span class="text-[13px] font-semibold text-[#0B3154]">Foto SKCK</span>
                        <div class="rounded-xl overflow-hidden bg-[#F8FAFC] border border-[#E2E8F0] aspect-[16/10] relative flex items-center justify-center">
                            <img alt="Foto SKCK Calon Clean Hero" class="w-full h-full object-cover" id="modalSkckImg" src="" />
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-[#0B3154]" for="rejectionReason">
                        Alasan Penolakan (wajib jika memilih Reject)
                    </label>
                    <textarea
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0] text-[13px] text-[#0B3154] placeholder:text-[#64748B] outline-none focus:border-[#0077CC]"
                        id="rejectionReason"
                        placeholder="Tuliskan alasan penolakan berkas (mis. foto KTP buram atau SKCK kadaluarsa)..."
                        rows="2"></textarea>
                    <span class="hidden text-[12px] text-[#DC2626]" id="modalErrorText"></span>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#F8FAFC] border-t border-[#E2E8F0] flex items-center justify-end gap-3">
                <button
                    class="px-4 py-2 rounded-lg border border-[#DC2626] text-[#DC2626] bg-[#FFFFFF] hover:bg-[#FEF2F2] text-[13px] font-semibold transition-colors"
                    id="modalRejectBtn" type="button">
                    Tolak (Reject)
                </button>
                <button
                    class="px-4 py-2 rounded-lg bg-[#0077CC] hover:bg-[#005EA3] text-[#FFFFFF] text-[13px] font-semibold transition-colors"
                    id="modalApproveBtn" type="button">
                    Setujui (Approve)
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const tbody = document.getElementById('candidateTableBody');
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const modal = document.getElementById('documentModal');
            const rejectionInput = document.getElementById('rejectionReason');
            const modalError = document.getElementById('modalErrorText');
            const alertBox = document.getElementById('admin-alert-box');
            const alertIcon = document.getElementById('admin-alert-icon');
            const alertText = document.getElementById('admin-alert-text');

            let currentMitras = [];
            let activeMitra = null;

            function showAlert(msg, isError = false) {
                alertText.textContent = msg;
                alertBox.className = isError
                    ? 'flex rounded-xl px-4 py-3 text-[13px] items-center justify-between gap-2 border bg-[#FEF2F2] border-[#FECACA] text-[#DC2626]'
                    : 'flex rounded-xl px-4 py-3 text-[13px] items-center justify-between gap-2 border bg-[#ECFDF3] border-[#BBF7D0] text-[#2E9E5B]';
                alertIcon.textContent = isError ? 'error' : 'check_circle';
            }

            function getInitials(name) {
                return (name || 'M').trim().split(/\s+/).slice(0, 2).map((p) => p[0].toUpperCase()).join('') || 'M';
            }

            function statusBadgeHtml(status) {
                if (status === 'approved') {
                    return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF3] text-[#2E9E5B] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#2E9E5B]"></span>Terverifikasi</span>';
                }
                if (status === 'rejected') {
                    return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2F2] text-[#DC2626] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>Ditolak</span>';
                }
                return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[12px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#B45309]"></span>Menunggu</span>';
            }

            function renderTable(mitras) {
                document.getElementById('tableCountBadge').textContent = `${mitras.length} Pendaftar`;

                if (!mitras.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center text-[13px] text-[#64748B]">Tidak ada calon Clean Hero pada filter ini.</td></tr>';
                    return;
                }

                tbody.innerHTML = '';
                mitras.forEach((m) => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-[#F8FAFC] transition-colors';

                    const contact = [m.email, m.phone].filter(Boolean).join(' • ') || '-';
                    const submitted = window.RapiinAdmin.formatDateTime(m.verification?.submitted_at || m.created_at);

                    tr.innerHTML = `
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#F0F9FF] text-[#0077CC] flex items-center justify-center text-[13px] font-semibold shrink-0 js-initials"></div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-[14px] font-semibold text-[#0B3154] truncate js-name"></span>
                                    <span class="text-[12px] text-[#64748B] truncate js-contact"></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="js-preview-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] text-[12px] font-medium hover:border-[#0077CC]">
                                    <span class="material-symbols-outlined text-[14px]">badge</span>
                                    <span>KTP</span>
                                </button>
                                <button type="button" class="js-preview-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] text-[12px] font-medium hover:border-[#0077CC]">
                                    <span class="material-symbols-outlined text-[14px]">description</span>
                                    <span>SKCK</span>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-[13px] text-[#64748B] js-date"></td>
                        <td class="px-6 py-4">${statusBadgeHtml(m.verification_status)}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" class="js-preview-btn px-3 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B3154] text-[12px] font-medium hover:bg-[#F1F5F9]">Periksa Berkas</button>
                                <button type="button" class="js-approve-btn px-3 py-1.5 rounded-full bg-[#0077CC] hover:bg-[#005EA3] text-white text-[12px] font-semibold">Approve</button>
                                <button type="button" class="js-reject-btn px-3 py-1.5 rounded-full bg-[#FEF2F2] text-[#DC2626] hover:bg-[#DC2626] hover:text-white text-[12px] font-semibold">Reject</button>
                            </div>
                        </td>
                    `;

                    tr.querySelector('.js-initials').textContent = getInitials(m.name);
                    tr.querySelector('.js-name').textContent = m.name;
                    tr.querySelector('.js-contact').textContent = contact;
                    tr.querySelector('.js-date').textContent = submitted;

                    tr.querySelectorAll('.js-preview-btn').forEach((btn) => {
                        btn.addEventListener('click', () => openModal(m));
                    });
                    tr.querySelector('.js-approve-btn').addEventListener('click', () => submitDecision(m.id, 'verified', ''));
                    tr.querySelector('.js-reject-btn').addEventListener('click', () => openModal(m, true));

                    tbody.appendChild(tr);
                });
            }

            function openModal(mitra, focusReject = false) {
                activeMitra = mitra;
                document.getElementById('modalCandidateName').textContent = `Pratinjau Berkas • ${mitra.name}`;
                document.getElementById('modalCandidateMeta').textContent =
                    [mitra.email, mitra.phone].filter(Boolean).join(' • ') || '-';
                document.getElementById('modalKtpImg').src = mitra.verification?.ktp_url || '';
                document.getElementById('modalSkckImg').src = mitra.verification?.skck_url || '';
                rejectionInput.value = mitra.verification?.rejection_reason || '';
                modalError.classList.add('hidden');

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                if (focusReject) rejectionInput.focus();
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                activeMitra = null;
            }

            async function submitDecision(mitraId, status, reason) {
                const headers = window.RapiinAdmin.getHeaders(true);
                if (!headers) return;

                modalError.classList.add('hidden');

                try {
                    const res = await fetch(`/api/admin/mitra/${mitraId}/verify`, {
                        method: 'PATCH',
                        headers,
                        body: JSON.stringify({ status, reason }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        const msg = data.errors?.reason?.[0] || data.message || 'Gagal memproses keputusan verifikasi.';
                        if (!modal.classList.contains('hidden')) {
                            modalError.textContent = msg;
                            modalError.classList.remove('hidden');
                        } else {
                            showAlert(msg, true);
                        }
                        return;
                    }

                    closeModal();
                    showAlert(data.message || 'Status verifikasi Clean Hero diperbarui.');
                    await loadMitras();
                } catch (e) {
                    showAlert('Gagal menghubungi server.', true);
                }
            }

            async function loadMitras() {
                const headers = window.RapiinAdmin.getHeaders(false);
                if (!headers) return;

                const params = new URLSearchParams({
                    status: statusFilter.value,
                    search: searchInput.value.trim(),
                });

                try {
                    const res = await fetch(`/api/admin/mitra/pending?${params.toString()}`, { headers });
                    if (!res.ok) throw new Error('Gagal memuat antrean verifikasi mitra.');

                    const data = await res.json();
                    currentMitras = data.mitras || [];

                    document.getElementById('countPending').textContent = data.counts?.pending ?? 0;
                    document.getElementById('countApproved').textContent = data.counts?.approved ?? 0;
                    document.getElementById('countRejected').textContent = data.counts?.rejected ?? 0;

                    renderTable(currentMitras);
                } catch (err) {
                    showAlert(err.message || 'Gagal memuat data.', true);
                }
            }

            document.getElementById('closeModalBtn').addEventListener('click', closeModal);
            document.getElementById('modalApproveBtn').addEventListener('click', () => {
                if (activeMitra) submitDecision(activeMitra.id, 'verified', '');
            });
            document.getElementById('modalRejectBtn').addEventListener('click', () => {
                if (activeMitra) submitDecision(activeMitra.id, 'rejected', rejectionInput.value.trim());
            });

            statusFilter.addEventListener('change', loadMitras);
            searchInput.addEventListener('input', () => {
                clearTimeout(window.__mitraSearchTimer);
                window.__mitraSearchTimer = setTimeout(loadMitras, 250);
            });

            window.RapiinAdmin.ensureAdminSession().then((user) => {
                if (user) loadMitras();
            });
        })();
    </script>
@endpush
