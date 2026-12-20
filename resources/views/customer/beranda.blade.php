<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_tab" name="shell-type" />
    <title>Beranda Pelanggan - Rapi.in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20,400,0,0"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        surface: "#F7F9FC",
                        "surface-card": "#FFFFFF",
                        "surface-raised": "#F1F5F9",
                        ink: "#0B2540",
                        "ink-secondary": "#475569",
                        "ink-muted": "#64748B",
                        brand: "#005EA3",
                        "brand-hover": "#004B82",
                        "brand-soft": "#EFF6FF",
                        "eco-dot": "#2E9E5B",
                        "eco-ink": "#166534",
                        "eco-soft": "#F2FAF5",
                        "danger-ink": "#B42318",
                        "danger-soft": "#FEF2F2",
                        "danger-hover": "#DC2626",
                        hairline: "rgba(11, 37, 64, 0.08)",
                        "hairline-strong": "rgba(11, 37, 64, 0.16)",
                    },
                    fontFamily: {
                        sans: ["Inter", "-apple-system", "BlinkMacSystemFont", "Segoe UI", "Roboto", "sans-serif"],
                        mono: ["JetBrains Mono", "ui-monospace", "SFMono-Regular", "monospace"],
                    },
                    boxShadow: {
                        card: "0 1px 2px rgba(11, 37, 64, 0.05)",
                        sheet: "0 8px 24px rgba(11, 37, 64, 0.08)",
                    },
                    transitionTimingFunction: {
                        rapi: "cubic-bezier(0.22, 1, 0.36, 1)",
                    },
                },
            },
        };
    </script>
    <style>
        html,
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            overscroll-behavior: none;
            -webkit-font-smoothing: antialiased;
        }

        .material-symbols-outlined {
            font-family: "Material Symbols Outlined", sans-serif !important;
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 20;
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

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-enter {
            animation: cardEnter 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes sheetRiseIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-open {
            animation: modalFadeIn 180ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .modal-open .modal-sheet {
            animation: sheetRiseIn 220ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .card-enter,
            .modal-open,
            .modal-open .modal-sheet {
                animation: none !important;
            }
        }
    </style>
    <script src="/js/rapiin-auth.js"></script>
</head>

<body class="bg-surface text-ink flex flex-col min-h-screen font-sans">
    @include('partials.splash-screen')
    <!-- Top Header -->
    <header class="fixed top-0 inset-x-0 z-50 pt-safe bg-surface/90 backdrop-blur-md border-b border-hairline">
        <div class="h-16 px-4 max-w-md mx-auto flex items-center justify-between gap-4">
            <a class="flex items-center gap-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                href="{{ route('customer.beranda') }}">
                <img alt="Rapi.in" class="h-7 w-auto object-contain" src="/images/logo-rapiin.png" />
                <span class="text-base leading-none font-semibold text-ink">Rapi.in</span>
            </a>
            <div class="flex items-center gap-1">
                <a aria-label="Riwayat & Notifikasi Pesanan"
                    class="w-10 h-10 rounded-[10px] flex items-center justify-center text-ink-secondary hover:text-ink hover:bg-surface-raised transition-[color,background-color] duration-150 ease-rapi focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                    href="{{ route('customer.riwayat') }}">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                </a>
                <button aria-label="Profil dan keluar"
                    class="w-10 h-10 rounded-[10px] flex items-center justify-center hover:bg-surface-raised transition-[background-color,transform] duration-150 ease-rapi active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                    id="profile-trigger-btn" type="button">
                    <span
                        class="w-8 h-8 rounded-full bg-surface-card border border-hairline-strong text-ink flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col relative w-full bg-surface"
        style="padding-top: calc(4rem + env(safe-area-inset-top, 0px)); padding-bottom: calc(5.5rem + env(safe-area-inset-bottom, 0px));">
        <div class="flex flex-col w-full max-w-md mx-auto px-4 pt-6 pb-6 gap-6">
            <!-- Greeting Header -->
            <section class="flex flex-col gap-1">
                <div class="flex items-baseline justify-between gap-3">
                    <h1 class="text-[22px] leading-7 font-semibold tracking-[-0.01em] text-ink truncate"
                        id="greeting-title">
                        Halo, Pelanggan
                    </h1>
                    <span class="inline-flex items-center gap-2 text-xs leading-4 font-medium text-eco-ink shrink-0"
                        id="user-verified-badge">
                        <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full bg-eco-dot"></span>
                        <span id="user-verified-text">Akun aktif</span>
                    </span>
                </div>
                <p class="text-sm leading-5 font-normal text-ink-secondary">
                    Pilih paket kebersihan ramah lingkungan untuk ruangan Anda
                </p>
            </section>

            <!-- Eco-Assurance Strip -->
            <section
                class="w-full bg-surface-card rounded-xl border border-hairline px-4 py-3 flex items-start gap-3 shadow-card">
                <span aria-hidden="true" class="w-2 h-2 rounded-full bg-eco-dot mt-1.5 shrink-0"></span>
                <div class="flex-1 min-w-0 flex flex-col gap-0.5">
                    <p class="text-sm leading-5 font-medium text-ink">
                        100% cairan pembersih ramah lingkungan
                    </p>
                    <p class="text-xs leading-4 font-normal text-ink-secondary">
                        Clean Hero terverifikasi dan bebas bahan kimia keras
                    </p>
                </div>
            </section>

            <!-- Cari & Filter Mitra Shortcut -->
            <a href="{{ route('customer.mitra.index') }}"
                class="w-full bg-surface-card rounded-xl border border-brand/25 hover:border-brand/50 px-4 py-3.5 flex items-center justify-between gap-3 shadow-card transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">stars</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink truncate">Cari &amp; Filter Clean Hero Terbaik</p>
                        <p class="text-xs text-ink-secondary truncate">Filter rating bintang 4+, lihat ulasan &amp; foto pelanggan</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[20px] text-brand shrink-0">chevron_right</span>
            </a>

            <!-- Service Catalog Section (tightly grouped header + cards) -->
            <section class="flex flex-col gap-3">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="text-base leading-6 font-medium text-ink">Katalog Paket Layanan</h2>
                    <span class="font-mono text-xs leading-4 text-ink-muted tabular-nums" id="package-count-label">
                        3 paket
                    </span>
                </div>

                <!-- Dynamic Service Package Cards -->
                <div class="flex flex-col gap-4" id="packages-container">
                    <div
                        class="w-full bg-surface-card rounded-2xl border border-hairline p-5 shadow-card text-center text-sm text-ink-muted">
                        Memuat katalog paket layanan
                    </div>
                </div>
            </section>

            <!-- Trust Assurance Footnote -->
            <section class="flex items-center justify-center gap-6 pt-2 text-ink-muted">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-ink-muted shrink-0">verified_user</span>
                    <span class="text-xs leading-4 font-normal">Garansi bersih ulang</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-ink-muted shrink-0">assignment_turned_in</span>
                    <span class="text-xs leading-4 font-normal">Clean Hero lolos SKCK</span>
                </div>
            </section>
        </div>
    </main>

    <!-- Profile & Logout Modal -->
    <div class="hidden fixed inset-0 z-50 bg-ink/35 backdrop-blur-[2px] items-end sm:items-center justify-center p-4"
        id="profile-modal">
        <div
            class="modal-sheet w-full max-w-md bg-surface-card rounded-2xl border border-hairline p-5 shadow-sheet flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-10 h-10 rounded-full bg-surface-raised border border-hairline text-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-base leading-5 font-semibold text-ink truncate" id="profile-modal-name">
                            Pelanggan
                        </p>
                        <p class="text-xs leading-4 text-ink-muted truncate mt-0.5" id="profile-modal-contact">-</p>
                    </div>
                </div>
                <button aria-label="Tutup"
                    class="w-9 h-9 rounded-[10px] hover:bg-surface-raised flex items-center justify-center text-ink-muted hover:text-ink transition-[color,background-color] duration-150 ease-rapi focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40"
                    id="profile-close-btn" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="rounded-[10px] bg-surface-raised px-4 py-3 flex items-center justify-between text-xs leading-4">
                <span class="text-ink-secondary">Peran akun</span>
                <span class="font-medium text-eco-ink" id="profile-modal-role">Pelanggan</span>
            </div>
            <button
                class="w-full h-11 rounded-[10px] bg-danger-soft text-danger-ink hover:bg-danger-hover hover:text-white text-sm font-medium flex items-center justify-center gap-2 transition-[background-color,color,transform] duration-150 ease-rapi active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger-hover/40 focus-visible:ring-offset-2"
                id="logout-btn" type="button">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar dari akun</span>
            </button>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 pb-safe bg-surface/95 backdrop-blur-md border-t border-hairline"
        data-active-classes="text-brand font-medium">
        <div class="h-16 px-2 max-w-md mx-auto grid grid-cols-5 items-center">
            <a aria-current="page"
                class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-brand font-semibold transition-colors duration-150 ease-rapi"
                data-path="beranda" href="{{ route('customer.beranda') }}">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Beranda</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-ink-muted hover:text-ink transition-colors duration-150 ease-rapi"
                data-path="mitra" href="{{ route('customer.mitra.index') }}">
                <span class="material-symbols-outlined text-[20px]">stars</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Clean Hero</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-ink-muted hover:text-ink transition-colors duration-150 ease-rapi"
                data-path="kalkulator" href="{{ route('customer.kalkulator') }}">
                <span class="material-symbols-outlined text-[20px]">calculate</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Kalkulator</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-ink-muted hover:text-ink transition-colors duration-150 ease-rapi"
                data-path="pesanan" href="{{ route('customer.riwayat') }}">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Pesanan</span>
            </a>
            <a class="h-12 flex flex-col items-center justify-center gap-0.5 rounded-[10px] text-ink-muted hover:text-ink transition-colors duration-150 ease-rapi"
                href="{{ route('customer.profil') }}" id="nav-profile-btn">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span class="text-[11px] leading-4 whitespace-nowrap">Profil</span>
            </a>
        </div>
    </nav>

    <script>
        (function () {
            const profileModal = document.getElementById('profile-modal');
            const profileTriggerBtn = document.getElementById('profile-trigger-btn');
            const navProfileBtn = document.getElementById('nav-profile-btn');
            const profileCloseBtn = document.getElementById('profile-close-btn');
            const logoutBtn = document.getElementById('logout-btn');

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            }

            function formatRoleLabel(role) {
                const map = {
                    customer: 'Pelanggan',
                    mitra: 'Clean Hero',
                    admin: 'Admin',
                };
                const key = String(role || 'customer').toLowerCase();
                return map[key] || key.charAt(0).toUpperCase() + key.slice(1);
            }

            function openProfileModal() {
                profileModal.classList.remove('hidden');
                profileModal.classList.add('flex', 'modal-open');
            }

            function closeProfileModal() {
                profileModal.classList.add('hidden');
                profileModal.classList.remove('flex', 'modal-open');
            }

            profileTriggerBtn.addEventListener('click', openProfileModal);
            profileCloseBtn.addEventListener('click', closeProfileModal);
            profileModal.addEventListener('click', function (e) {
                if (e.target === profileModal) closeProfileModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !profileModal.classList.contains('hidden')) {
                    closeProfileModal();
                }
            });

            logoutBtn.addEventListener('click', async function () {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (token) {
                    try {
                        await fetch('/api/logout', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Authorization': `Bearer ${token}`,
                            },
                        });
                    } catch (e) {
                        // ignore network error on logout
                    }
                }
                if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                window.location.replace('{{ route('login') }}');
            });

            async function loadCurrentUser() {
                const token = (window.RapiinAuth ? window.RapiinAuth.getToken() : localStorage.getItem('rapiin_token'));
                if (!token) {
                    window.location.replace('{{ route('login') }}');
                    return;
                }

                try {
                    const response = await fetch('/api/me', {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                    });

                    if (response.status === 401) {
                        if (window.RapiinAuth) { window.RapiinAuth.clearSession(); } else { localStorage.removeItem('rapiin_token'); localStorage.removeItem('rapiin_user'); localStorage.removeItem('rapiin_remember'); }
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (!response.ok) return;

                    const data = await response.json();
                    const user = data.user;
                    localStorage.setItem('rapiin_user', JSON.stringify(user));

                    const firstName = (user.name || 'Pelanggan').trim().split(/\s+/)[0];
                    document.getElementById('greeting-title').textContent = `Halo, ${firstName}`;
                    document.getElementById('user-verified-text').textContent = 'Terverifikasi';
                    document.getElementById('profile-modal-name').textContent = user.name || 'Pelanggan';
                    document.getElementById('profile-modal-contact').textContent = user.email || user.phone || '-';
                    document.getElementById('profile-modal-role').textContent = formatRoleLabel(user.role);
                } catch (error) {
                    // keep cached info if available
                }
            }

            function getCardVisualMeta(pkg) {
                const primaryCtaClass =
                    'inline-flex items-center justify-center gap-2 h-10 px-4 rounded-[10px] bg-brand hover:bg-brand-hover text-white text-sm font-medium transition-[background-color,transform] duration-150 ease-rapi active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 focus-visible:ring-offset-2 shrink-0';

                if (pkg.slug === 'reguler') {
                    return {
                        popular: true,
                        specs: [
                            { icon: 'check_circle', label: 'Alat & sabun lengkap' },
                            { icon: 'eco', label: 'Bahan pembersih nabati' },
                        ],
                        ctaClass: primaryCtaClass,
                    };
                }
                if (pkg.slug === 'deep-cleaning') {
                    return {
                        popular: false,
                        specs: [
                            { icon: 'verified', label: 'Cairan eco bersertifikat' },
                            { icon: 'clean_hands', label: 'Sterilisasi uap' },
                        ],
                        ctaClass: primaryCtaClass,
                    };
                }
                return {
                    popular: false,
                    specs: [
                        { icon: 'check_circle', label: 'Alat & sabun lengkap' },
                        { icon: 'person', label: '1 Clean Hero terverifikasi' },
                    ],
                    ctaClass: primaryCtaClass,
                };
            }

            function renderPackages(packages) {
                const container = document.getElementById('packages-container');
                const countLabel = document.getElementById('package-count-label');
                container.innerHTML = '';
                countLabel.textContent = `${packages.length} paket`;

                packages.forEach((pkg, index) => {
                    const meta = getCardVisualMeta(pkg);
                    const card = document.createElement('article');
                    card.className = [
                        'card-enter w-full bg-surface-card rounded-2xl border p-5 shadow-card flex flex-col gap-4 transition-[border-color] duration-150 ease-rapi',
                        meta.popular
                            ? 'border-brand/30 hover:border-brand/50'
                            : 'border-hairline hover:border-hairline-strong',
                    ].join(' ');
                    card.style.animationDelay = `${Math.min(index, 5) * 45}ms`;

                    // Top meta row: category tag (+ popular indicator) & duration
                    const topRow = document.createElement('div');
                    topRow.className = 'flex items-center justify-between gap-2';

                    const tagsGroup = document.createElement('div');
                    tagsGroup.className = 'flex items-center gap-2 flex-wrap min-w-0';

                    const categoryTag = document.createElement('span');
                    categoryTag.className =
                        'inline-flex items-center px-2 py-1 rounded-md bg-surface-raised text-ink-secondary text-xs leading-4 font-medium';
                    categoryTag.textContent = pkg.badge || pkg.name;
                    tagsGroup.appendChild(categoryTag);

                    if (meta.popular) {
                        const popTag = document.createElement('span');
                        popTag.className =
                            'inline-flex items-center gap-2 px-2 py-1 rounded-md bg-eco-soft text-eco-ink text-xs leading-4 font-medium';
                        popTag.innerHTML =
                            '<span aria-hidden="true" class="w-1.5 h-1.5 rounded-full bg-eco-dot"></span><span>Paling populer</span>';
                        tagsGroup.appendChild(popTag);
                    }

                    topRow.appendChild(tagsGroup);

                    if (pkg.estimated_duration) {
                        const durationEl = document.createElement('span');
                        durationEl.className =
                            'inline-flex items-center gap-1 font-mono text-xs leading-4 text-ink-muted tabular-nums shrink-0';
                        const durIcon = document.createElement('span');
                        durIcon.className = 'material-symbols-outlined text-[16px] text-ink-muted';
                        durIcon.textContent = 'schedule';
                        const durText = document.createElement('span');
                        durText.textContent = pkg.estimated_duration;
                        durationEl.append(durIcon, durText);
                        topRow.appendChild(durationEl);
                    }

                    // Body: Title & description
                    const bodyBlock = document.createElement('div');
                    bodyBlock.className = 'flex flex-col gap-1';

                    const titleEl = document.createElement('h3');
                    titleEl.className = 'text-lg leading-6 font-semibold text-ink';
                    titleEl.textContent = pkg.name;

                    const descEl = document.createElement('p');
                    descEl.className = 'text-sm leading-5 font-normal text-ink-secondary';
                    descEl.textContent = pkg.description;

                    bodyBlock.append(titleEl, descEl);

                    // Signature clean checklist specs (no pill clutter)
                    const specsList = document.createElement('ul');
                    specsList.className = 'flex flex-wrap items-center gap-x-4 gap-y-2';
                    meta.specs.forEach((spec) => {
                        const item = document.createElement('li');
                        item.className = 'inline-flex items-center gap-2 text-xs leading-4 text-ink-secondary';
                        const specIcon = document.createElement('span');
                        specIcon.className = 'material-symbols-outlined text-[16px] text-ink-muted shrink-0';
                        specIcon.textContent = spec.icon;
                        const specText = document.createElement('span');
                        specText.textContent = spec.label;
                        item.append(specIcon, specText);
                        specsList.appendChild(item);
                    });

                    // Footer: Price & CTA separated by crisp hairline
                    const bottomRow = document.createElement('div');
                    bottomRow.className = 'pt-4 border-t border-hairline flex items-center justify-between gap-4';

                    const priceWrap = document.createElement('div');
                    priceWrap.className = 'flex flex-col gap-0.5 min-w-0';

                    const startLabel = document.createElement('span');
                    startLabel.className = 'text-xs leading-4 font-normal text-ink-muted';
                    startLabel.textContent = 'Mulai dari';

                    const priceVal = document.createElement('span');
                    priceVal.className = 'font-mono text-lg leading-6 font-medium text-ink tabular-nums';
                    priceVal.textContent = formatRupiah(pkg.base_price);

                    priceWrap.append(startLabel, priceVal);

                    const ctaLink = document.createElement('a');
                    ctaLink.href = `/customer/kalkulator?paket=${encodeURIComponent(pkg.slug)}`;
                    ctaLink.className = meta.ctaClass;
                    ctaLink.innerHTML =
                        '<span>Hitung biaya</span><span class="material-symbols-outlined text-[18px]">arrow_forward</span>';

                    bottomRow.append(priceWrap, ctaLink);

                    card.append(topRow, bodyBlock, specsList, bottomRow);
                    container.appendChild(card);
                });
            }

            async function loadServiceCatalog() {
                try {
                    const response = await fetch('/api/services', {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) throw new Error('Gagal memuat layanan');
                    const data = await response.json();
                    renderPackages(data.packages || []);
                } catch (error) {
                    const container = document.getElementById('packages-container');
                    container.innerHTML =
                        '<div class="w-full bg-danger-soft text-danger-ink rounded-2xl border border-danger-ink/15 p-4 text-sm text-center">Gagal memuat katalog paket layanan. Silakan muat ulang halaman.</div>';
                }
            }

            loadCurrentUser();
            loadServiceCatalog();
        })();
    </script>
    @include('partials.device-switch-footer')
</body>

</html>
