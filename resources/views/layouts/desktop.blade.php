<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Rapi.in — Layanan Kebersihan Rumah Ramah Lingkungan')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#0B3154',
                        slateMuted: '#64748B',
                        ocean: '#0077CC',
                        oceanHover: '#0062A8',
                        leaf: '#2E9E5B',
                        leafSoft: '#ECFDF3',
                        alabaster: '#F8FAFC',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body, h1, h2, h3, h4, p, span:not(.material-symbols-outlined):not(.font-mono), a, label, input, select, textarea, button, td, th, li {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined', sans-serif !important;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
        }
        .material-symbols-filled {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
        [x-cloak] { display: none !important; }
    </style>
    <script src="/js/rapiin-motion.js?v=2.2"></script>
    @stack('head')
</head>
<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen flex flex-col antialiased selection:bg-[#E0F2FE] selection:text-[#0B3154]">
@include('partials.splash-screen')

@php
    $mode = $navMode ?? 'customer'; // 'auth' | 'customer' | 'mitra'
@endphp

@if($mode !== 'none')
<header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
        <!-- Brand Logo & Primary Nav -->
        <div class="flex items-center gap-4 xl:gap-6 min-w-0">
            <a href="{{ $mode === 'mitra' ? '/desktop/mitra/dashboard' : ($mode === 'auth' ? '/desktop/login' : '/desktop/customer/beranda') }}" class="flex items-center gap-2 shrink-0 whitespace-nowrap">
                <img src="/images/logo-rapiin.png" alt="Rapi.in Logo" class="h-8 w-8 rounded-lg object-contain shrink-0"/>
                <span class="text-lg xl:text-xl font-extrabold tracking-tight text-[#0B3154]">Rapi<span class="text-[#0077CC]">.in</span></span>
            </a>

            @if($mode === 'customer')
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1" aria-label="Navigasi Pelanggan">
                <a href="/desktop/customer/beranda" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/beranda') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Beranda
                </a>
                <a href="/desktop/customer/mitra" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/mitra*') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Cari Clean Hero
                </a>
                <a href="/desktop/customer/kalkulator" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/kalkulator') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Kalkulator
                </a>
                <a href="/desktop/customer/pesan" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/pesan') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Pesan
                </a>
                <a href="/desktop/customer/riwayat" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/riwayat*') || request()->is('desktop/customer/pesanan*') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Riwayat
                </a>
                <a href="/desktop/customer/profil" class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/customer/profil') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Profil
                </a>
            </nav>
            @elseif($mode === 'mitra')
            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Clean Hero">
                <a href="/desktop/mitra/dashboard" class="px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/mitra/dashboard') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Dashboard Order
                </a>
                <a href="/desktop/mitra/pendapatan" class="px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/mitra/pendapatan') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Pendapatan
                </a>
                <a href="/desktop/mitra/profil" class="px-3 py-2 rounded-lg text-[13px] font-semibold whitespace-nowrap shrink-0 transition-colors {{ request()->is('desktop/mitra/profil') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154] hover:bg-[#F8FAFC]' }}">
                    Profil Clean Hero
                </a>
            </nav>
            @endif
        </div>

        <!-- Right Controls -->
        <div class="flex items-center gap-2 shrink-0">
            @if($mode !== 'auth')
            <a href="{{ request()->fullUrlWithQuery(['device' => 'mobile']) }}"
               title="Beralih ke Tampilan Smartphone"
               class="inline-flex items-center gap-1.5 px-2.5 xl:px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F1F5F9] text-xs font-semibold text-[#64748B] hover:text-[#0B3154] whitespace-nowrap shrink-0 transition-colors">
                <span class="material-symbols-outlined text-[16px]">smartphone</span>
                <span class="hidden xl:inline">Mode Mobile</span>
            </a>

            <a href="{{ $mode === 'mitra' ? '/desktop/mitra/profil' : '/desktop/customer/profil' }}"
               id="desktop-user-pill"
               class="hidden sm:flex items-center gap-2 pl-2.5 border-l border-[#E2E8F0] hover:opacity-85 transition-opacity shrink-0">
                <div class="w-8 h-8 rounded-full bg-[#F0F9FF] border border-[#BAE6FD] flex items-center justify-center text-[#0077CC] font-bold text-xs shrink-0" id="desktop-user-initials">
                    RP
                </div>
                <div class="text-left leading-tight max-w-[115px] xl:max-w-[140px]">
                    <p class="text-xs font-bold text-[#0B3154] truncate" id="desktop-user-name">Pengguna</p>
                    <p class="text-[11px] text-[#64748B] truncate" id="desktop-user-role">{{ $mode === 'mitra' ? 'Clean Hero' : 'Pelanggan' }}</p>
                </div>
            </a>

            <button type="button" id="desktop-logout-btn"
                    class="hidden sm:inline-flex items-center gap-1.5 px-2.5 xl:px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FEF2F2] hover:border-[#FECACA] text-xs font-semibold text-[#64748B] hover:text-[#DC2626] whitespace-nowrap shrink-0 transition-colors">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                <span>Keluar</span>
            </button>

            <!-- Compact Responsive Menu Toggle (< lg) -->
            <button type="button" id="desktop-menu-toggle" aria-label="Buka Menu Navigasi" aria-expanded="false"
                    class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-[#0B3154] hover:bg-[#F1F5F9]">
                <span class="material-symbols-outlined text-[20px]" id="desktop-menu-icon">menu</span>
            </button>
            @else
            <div class="flex items-center gap-2">
                <a href="/desktop/login" class="px-3.5 py-2 rounded-lg text-sm font-semibold whitespace-nowrap {{ request()->is('desktop/login') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#64748B] hover:text-[#0B3154]' }}">Masuk</a>
                <a href="/desktop/register" class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap {{ request()->is('desktop/register') ? 'bg-[#0062A8]' : 'bg-[#0077CC] hover:bg-[#0062A8]' }} text-white transition-colors">Daftar</a>
            </div>
            @endif
        </div>
    </div>

    @if($mode !== 'auth')
    <!-- Responsive Dropdown Drawer for Tablet / Narrow Desktop (< lg) -->
    <div id="desktop-responsive-drawer" class="hidden lg:hidden border-t border-[#E2E8F0] bg-white px-4 py-3 space-y-1.5 shadow-sm">
        @if($mode === 'customer')
        <a href="/desktop/customer/beranda" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/beranda') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">home</span><span>Beranda</span>
        </a>
        <a href="/desktop/customer/mitra" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/mitra*') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">stars</span><span>Cari &amp; Filter Clean Hero</span>
        </a>
        <a href="/desktop/customer/kalkulator" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/kalkulator') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">calculate</span><span>Kalkulator Harga</span>
        </a>
        <a href="/desktop/customer/pesan" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/pesan') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">calendar_add_on</span><span>Pesan Sekarang</span>
        </a>
        <a href="/desktop/customer/riwayat" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/riwayat*') || request()->is('desktop/customer/pesanan*') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">receipt_long</span><span>Riwayat Pesanan</span>
        </a>
        <a href="/desktop/customer/profil" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/customer/profil') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">person</span><span>Profil Saya</span>
        </a>
        @elseif($mode === 'mitra')
        <a href="/desktop/mitra/dashboard" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/mitra/dashboard') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">assignment</span><span>Dashboard Order</span>
        </a>
        <a href="/desktop/mitra/pendapatan" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/mitra/pendapatan') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span><span>Pendapatan</span>
        </a>
        <a href="/desktop/mitra/profil" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('desktop/mitra/profil') ? 'bg-[#F0F9FF] text-[#0077CC]' : 'text-[#0B3154] hover:bg-[#F8FAFC]' }}">
            <span class="material-symbols-outlined text-[18px]">person</span><span>Profil Clean Hero</span>
        </a>
        @endif
        <div class="pt-2 mt-2 border-t border-[#E2E8F0] flex items-center justify-between gap-2">
            <a href="{{ request()->fullUrlWithQuery(['device' => 'mobile']) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs font-semibold text-[#0B3154]">
                <span class="material-symbols-outlined text-[16px]">smartphone</span>
                <span>Buka Mode Mobile</span>
            </a>
            <button type="button" id="desktop-logout-btn-drawer" class="inline-flex items-center justify-center gap-1.5 py-2 px-4 rounded-lg bg-[#FEF2F2] text-xs font-semibold text-[#DC2626]">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                <span>Keluar</span>
            </button>
        </div>
    </div>
    @endif
</header>
@endif

<main class="flex-1 w-full">
    @yield('content')
</main>

<footer class="bg-white border-t border-[#E2E8F0] mt-auto">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#64748B]">
        <div class="flex items-center gap-2">
            <img src="/images/logo-rapiin.png" alt="Rapi.in" class="h-5 w-5 rounded object-contain"/>
            <span class="font-semibold text-[#0B3154]">Rapi.in</span>
            <span>&middot; Layanan Kebersihan Rumah Ramah Lingkungan &amp; Terpercaya</span>
        </div>
        <div class="flex items-center gap-4">
            <span>Tampilan Desktop</span>
            <a href="{{ request()->fullUrlWithQuery(['device' => 'mobile']) }}" class="text-[#0077CC] hover:underline font-semibold inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">smartphone</span>
                Buka Versi Smartphone
            </a>
        </div>
    </div>
</footer>

<script src="/js/rapiin-auth.js"></script>
<script>
    window.RapiinDesktop = {
        getToken() {
            return window.RapiinAuth ? window.RapiinAuth.getToken() : (sessionStorage.getItem('rapiin_token') || localStorage.getItem('rapiin_token') || '');
        },
        getUser() {
            if (window.RapiinAuth) return window.RapiinAuth.getUser();
            try {
                return JSON.parse(sessionStorage.getItem('rapiin_user') || localStorage.getItem('rapiin_user') || 'null');
            } catch {
                return null;
            }
        },
        formatRupiah(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        },
        escapeHtml(value) {
            if (window.RapiinAuth && typeof window.RapiinAuth.escapeHtml === 'function') {
                return window.RapiinAuth.escapeHtml(value);
            }
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },
        safeMediaUrl(url) {
            if (window.RapiinAuth && typeof window.RapiinAuth.safeMediaUrl === 'function') {
                return window.RapiinAuth.safeMediaUrl(url);
            }
            const raw = String(url ?? '').trim();
            return (raw.startsWith('/media/') || raw.startsWith('/storage/') || raw.startsWith('/api/') || raw.startsWith('/images/') || raw.startsWith('https://')) ? raw : '';
        },
        headers(extra = {}) {
            const token = this.getToken();
            return {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                ...(token ? { 'Authorization': 'Bearer ' + token } : {}),
                ...extra,
            };
        },
        refreshNavAvatar(user) {
            const initialsEl = document.getElementById('desktop-user-initials');
            if (!initialsEl || !user) return;
            const safeUrl = this.safeMediaUrl(user.avatar_url || user.avatar);
            if (safeUrl) {
                initialsEl.innerHTML = `<img src="${this.escapeHtml(safeUrl)}" alt="Foto Profil" class="w-full h-full object-cover rounded-full"/>`;
                initialsEl.classList.add('overflow-hidden', 'p-0');
            } else {
                const parts = (user.name || 'RP').trim().split(/\s+/);
                initialsEl.textContent = ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
            }
        },
        async logout() {
            if (window.RapiinAuth) {
                await window.RapiinAuth.logout('/desktop/login?logged_out=1');
                return;
            }
            const token = this.getToken();
            if (token) {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                    });
                } catch {}
            }
            localStorage.removeItem('rapiin_token');
            localStorage.removeItem('rapiin_user');
            localStorage.removeItem('rapiin_remember');
            sessionStorage.removeItem('rapiin_token');
            sessionStorage.removeItem('rapiin_user');
            window.location.replace('/desktop/login?logged_out=1');
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const user = window.RapiinDesktop.getUser();
        const nameEl = document.getElementById('desktop-user-name');
        const initialsEl = document.getElementById('desktop-user-initials');
        const roleEl = document.getElementById('desktop-user-role');

        if (user && nameEl) {
            nameEl.textContent = user.name || 'Pengguna';
            window.RapiinDesktop.refreshNavAvatar(user);
            if (roleEl && user.role) {
                roleEl.textContent = user.role === 'mitra' ? 'Clean Hero Rapi.in' : (user.role === 'admin' ? 'Admin' : 'Pelanggan');
            }
        }

        const logoutBtn = document.getElementById('desktop-logout-btn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => window.RapiinDesktop.logout());
        }
        const logoutDrawerBtn = document.getElementById('desktop-logout-btn-drawer');
        if (logoutDrawerBtn) {
            logoutDrawerBtn.addEventListener('click', () => window.RapiinDesktop.logout());
        }

        const menuToggle = document.getElementById('desktop-menu-toggle');
        const menuDrawer = document.getElementById('desktop-responsive-drawer');
        const menuIcon = document.getElementById('desktop-menu-icon');
        if (menuToggle && menuDrawer) {
            menuToggle.addEventListener('click', () => {
                const isOpen = !menuDrawer.classList.contains('hidden');
                menuDrawer.classList.toggle('hidden', isOpen);
                menuToggle.setAttribute('aria-expanded', String(!isOpen));
                if (menuIcon) menuIcon.textContent = isOpen ? 'menu' : 'close';
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
