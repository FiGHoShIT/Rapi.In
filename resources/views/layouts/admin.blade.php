<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="web_dashboard" name="shell-type" />
    <title>@yield('title', 'Admin Panel - Rapi.in')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/rapiin-motion.js?v=2.2"></script>
    <style>
        html,
        body {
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
        select,
        textarea,
        button,
        th,
        td {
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
    </style>
</head>

<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen antialiased">
    @php
        $activeNav = $activeNav ?? 'verifikasi-mitra';
    @endphp

    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 bg-[#FFFFFF] border-r border-[#E2E8F0] z-50 hidden md:flex flex-col">
        <div class="h-16 px-5 flex items-center justify-between border-b border-[#E2E8F0]">
            <a class="flex items-center gap-2.5" href="{{ route('admin.mitra.pending') }}">
                <img alt="Rapi.in" class="h-7 w-auto object-contain" src="/images/logo-rapiin.png" />
                <span class="text-[16px] font-bold text-[#0B3154]">Rapi.in</span>
            </a>
            <span class="px-2 py-0.5 rounded-full bg-[#F0F9FF] text-[#0077CC] border border-[#0077CC]/15 text-[11px] font-semibold">
                Admin
            </span>
        </div>

        <nav class="flex-1 px-3 py-5 flex flex-col gap-1.5">
            <a class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[14px] transition-colors {{ $activeNav === 'verifikasi-mitra' ? 'bg-[#F0F9FF] text-[#0077CC] font-semibold border border-[#0077CC]/15' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0B3154] font-medium' }}"
                href="{{ route('admin.mitra.pending') }}">
                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                <span>Verifikasi Clean Hero</span>
            </a>
            <a class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[14px] transition-colors {{ $activeNav === 'monitoring-transaksi' ? 'bg-[#F0F9FF] text-[#0077CC] font-semibold border border-[#0077CC]/15' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0B3154] font-medium' }}"
                href="{{ route('admin.transactions.index') }}">
                <span class="material-symbols-outlined text-[20px]">monitoring</span>
                <span>Monitoring Transaksi</span>
            </a>
            <a class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[14px] transition-colors {{ $activeNav === 'audit-foto-laporan' ? 'bg-[#F0F9FF] text-[#0077CC] font-semibold border border-[#0077CC]/15' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0B3154] font-medium' }}"
                href="{{ route('admin.audit.index') }}">
                <span class="material-symbols-outlined text-[20px]">photo_library</span>
                <span>Audit Foto &amp; Laporan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-[#E2E8F0]">
            <button
                class="w-full h-10 rounded-xl bg-[#FEF2F2] text-[#DC2626] hover:bg-[#DC2626] hover:text-white text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors"
                id="admin-logout-btn" type="button">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar Admin</span>
            </button>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="md:pl-64 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="sticky top-0 h-16 bg-[#FFFFFF] border-b border-[#E2E8F0] z-40">
            <div class="h-16 w-full px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <img alt="Rapi.in" class="h-7 w-auto object-contain md:hidden" src="/images/logo-rapiin.png" />
                    <span class="text-[14px] font-medium text-[#64748B] truncate">Rapi.in Operations</span>
                </div>

                <!-- Mobile nav switcher -->
                <div class="flex md:hidden items-center gap-1.5 text-[12px]">
                    <a class="px-2.5 py-1 rounded-full {{ $activeNav === 'verifikasi-mitra' ? 'bg-[#0077CC] text-white' : 'bg-[#F8FAFC] text-[#64748B]' }}"
                        href="{{ route('admin.mitra.pending') }}">Clean Hero</a>
                    <a class="px-2.5 py-1 rounded-full {{ $activeNav === 'monitoring-transaksi' ? 'bg-[#0077CC] text-white' : 'bg-[#F8FAFC] text-[#64748B]' }}"
                        href="{{ route('admin.transactions.index') }}">Transaksi</a>
                    <a class="px-2.5 py-1 rounded-full {{ $activeNav === 'audit-foto-laporan' ? 'bg-[#0077CC] text-white' : 'bg-[#F8FAFC] text-[#64748B]' }}"
                        href="{{ route('admin.audit.index') }}">Audit</a>
                </div>

                <div class="hidden md:flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[13px] font-medium text-[#0B3154]" id="admin-display-name">Admin Rapi.in</span>
                    <div class="w-7 h-7 rounded-full bg-[#0077CC] text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">person</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 w-full p-6">
            @yield('content')
        </main>
    </div>

    <script src="/js/rapiin-auth.js"></script>
    <script>
        window.RapiinAdmin = {
            getToken() {
                return window.RapiinAuth ? window.RapiinAuth.getToken() : (sessionStorage.getItem('rapiin_token') || localStorage.getItem('rapiin_token'));
            },
            getHeaders(isJson = true) {
                const token = this.getToken();
                if (!token) return null;
                const h = {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                };
                if (isJson) h['Content-Type'] = 'application/json';
                return h;
            },
            formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            },
            formatDateTime(iso) {
                if (!iso) return '-';
                const d = new Date(iso);
                if (Number.isNaN(d.getTime())) return '-';
                return d.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    timeZone: 'Asia/Jakarta',
                }) + ' • ' + d.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta',
                }).replace('.', ':') + ' WIB';
            },
            async downloadExport(url, filename) {
                const headers = this.getHeaders(false);
                if (!headers) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }
                const res = await fetch(url, { headers });
                if (!res.ok) {
                    throw new Error('Gagal mengunduh laporan.');
                }
                const blob = await res.blob();
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();
            },
            async ensureAdminSession() {
                const headers = this.getHeaders(false);
                if (!headers) {
                    return null;
                }
                try {
                    const res = await fetch('/api/me', { headers });
                    if (res.status === 401) {
                        if (window.RapiinAuth) window.RapiinAuth.clearSession();
                        window.location.replace('{{ route('login') }}?logged_out=1');
                        return null;
                    }
                    const data = await res.json();
                    if (data.user) {
                        if (data.user.role !== 'admin') {
                            window.location.replace(data.user.role === 'mitra' ? '/mitra/dashboard' : '/customer/beranda');
                            return null;
                        }
                        const nameEl = document.getElementById('admin-display-name');
                        if (nameEl) nameEl.textContent = data.user.name || 'Admin Rapi.in';
                        return data.user;
                    }
                } catch (e) {
                    return null;
                }
                return null;
            }
        };

        document.getElementById('admin-logout-btn')?.addEventListener('click', async () => {
            if (window.RapiinAuth) {
                await window.RapiinAuth.logout('{{ route('login') }}?logged_out=1');
                return;
            }
            localStorage.removeItem('rapiin_token');
            localStorage.removeItem('rapiin_user');
            localStorage.removeItem('rapiin_remember');
            sessionStorage.removeItem('rapiin_token');
            sessionStorage.removeItem('rapiin_user');
            window.location.replace('{{ route('login') }}?logged_out=1');
        });
    </script>
    @stack('scripts')
</body>

</html>
