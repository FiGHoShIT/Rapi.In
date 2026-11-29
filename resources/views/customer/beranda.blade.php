<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_tab" name="shell-type" />
    <title>Beranda Pelanggan - Rapi.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <style>
        @layer base {
            html,
            body {
                width: 100vw;
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            .pb-safe {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }

            .pt-safe {
                padding-top: env(safe-area-inset-top, 0px);
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary": "#2E9E5B",
                        "outline": "#717783",
                        "secondary-container": "#8af6a9",
                        "surface-container-low": "#eff4ff",
                        "tertiary-fixed": "#d2e4ff",
                        "on-primary-container": "#fdfcff",
                        "on-secondary-fixed-variant": "#005229",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c0c7d3",
                        "secondary-fixed": "#8df9ac",
                        "on-tertiary": "#ffffff",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-surface": "#0B3154",
                        "primary-container": "#0077CC",
                        "on-primary-fixed": "#001c37",
                        "surface-container-high": "#dce9ff",
                        "secondary-fixed-dim": "#71dc92",
                        "surface-container-highest": "#d3e4fe",
                        "on-tertiary-fixed-variant": "#28486d",
                        "background": "#F8FAFC",
                        "inverse-on-surface": "#eaf1ff",
                        "inverse-surface": "#213145",
                        "surface-variant": "#d3e4fe",
                        "primary": "#005ea3",
                        "on-secondary-fixed": "#00210d",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed": "#001c37",
                        "on-tertiary-container": "#fcfbff",
                        "surface-dim": "#cbdbf5",
                        "surface-bright": "#F8FAFC",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#FFFFFF",
                        "on-surface-variant": "#404752",
                        "on-primary-fixed-variant": "#00487f",
                        "primary-fixed-dim": "#a1c9ff",
                        "tertiary-container": "#57769d",
                        "surface": "#F8FAFC",
                        "tertiary-fixed-dim": "#a9c9f4",
                        "tertiary": "#3e5d83",
                        "inverse-primary": "#a1c9ff",
                        "on-error": "#ffffff",
                        "on-secondary-container": "#00723b",
                        "surface-container": "#e5eeff",
                        "primary-fixed": "#d2e4ff",
                        "surface-tint": "#0061a7",
                        "on-background": "#0B3154"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "gutter": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-xl": "2.5rem",
                        "space-lg": "1.5rem",
                        "margin-mobile": "1rem",
                        "margin": "3rem",
                        "space-md": "1rem",
                        "gutter-mobile": "1rem"
                    },
                    fontFamily: {
                        "headline-lg-mobile": ["Inter", "sans-serif"],
                        "headline-sm": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "display": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "headline-lg": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "display-mobile": ["Inter", "sans-serif"],
                        "title-md": ["Inter", "sans-serif"],
                        "headline-md": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-lg-mobile": ["1.75rem", { "lineHeight": "2.25rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "headline-sm": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "body-md": ["1rem", { "lineHeight": "1.5rem", "fontWeight": "400" }],
                        "display": ["3.5rem", { "lineHeight": "4rem", "letterSpacing": "-0.03em", "fontWeight": "600" }],
                        "label-sm": ["0.6875rem", { "lineHeight": "0.875rem", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "headline-lg": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "body-sm": ["0.875rem", { "lineHeight": "1.25rem", "fontWeight": "400" }],
                        "body-lg": ["1.125rem", { "lineHeight": "1.75rem", "fontWeight": "400" }],
                        "label-md": ["0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "label-lg": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "display-mobile": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "title-md": ["1.125rem", { "lineHeight": "1.5rem", "fontWeight": "600" }],
                        "headline-md": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.015em", "fontWeight": "600" }]
                    }
                }
            }
        };
    </script>
    <style>
        html,
        body,
        h1,
        h2,
        h3,
        h4,
        p,
        div,
        span:not(.material-symbols-outlined):not(.material-icons),
        a,
        label,
        input,
        select,
        textarea,
        button {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .material-symbols-outlined,
        .material-icons {
            font-family: 'Material Symbols Outlined', 'Material Icons', sans-serif !important;
        }
    </style>
</head>

<body class="bg-surface text-on-surface antialiased font-body-md flex flex-col min-h-screen">
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
        <div class="h-16 px-gutter-mobile max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-space-sm">
                <img alt="Rapi.in Eco-Cleaning Logo" class="h-8 w-auto object-contain" src="/images/logo-rapiin.png" />
                <span class="font-title-md text-title-md text-on-surface font-bold tracking-tight">Rapi.in</span>
            </div>
            <div class="flex items-center gap-space-xs">
                <button aria-label="Notifikasi"
                    class="w-11 h-11 flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors"
                    type="button">
                    <span class="material-symbols-outlined text-[22px]">notifications</span>
                </button>
                <button aria-label="Profil & Keluar"
                    class="w-9 h-9 rounded-full bg-primary-container hover:bg-primary flex items-center justify-center shrink-0 transition-colors cursor-pointer"
                    id="profile-trigger-btn" type="button">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col relative w-full pt-16 pb-24 bg-surface">
        <div class="flex flex-col w-full max-w-md mx-auto px-gutter-mobile gap-space-lg pb-6">
            <!-- Greeting Header -->
            <div class="flex flex-col gap-1 pt-2">
                <div class="flex items-center justify-between gap-2">
                    <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight truncate"
                        id="greeting-title">
                        Halo, Pelanggan 👋
                    </h1>
                    <span
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary text-label-sm font-label-sm font-semibold shrink-0"
                        id="user-verified-badge">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        <span id="user-verified-text">Akun aktif</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-outline">
                    Pilih paket kebersihan ramah lingkungan untuk ruangan Anda.
                </p>
            </div>

            <!-- Eco-Trust Banner -->
            <div class="w-full bg-secondary-container/20 rounded-xl p-3 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-secondary text-[20px]"
                        style="font-variation-settings: 'FILL' 1;">eco</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-label-md text-label-md text-secondary font-semibold leading-tight">
                        100% Cairan Pembersih Eco-Friendly
                    </p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">
                        Mitra terverifikasi bebas bahan kimia keras
                    </p>
                </div>
            </div>

            <!-- Section Header -->
            <div class="flex items-center justify-between">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Katalog Paket Layanan</h2>
                <span class="font-label-sm text-label-sm text-outline" id="package-count-label">3 Pilihan Utama</span>
            </div>

            <!-- Dynamic Service Package Cards -->
            <div class="flex flex-col gap-space-md" id="packages-container">
                <div class="w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm text-center text-outline font-body-sm">
                    Memuat katalog paket layanan...
                </div>
            </div>

            <!-- Trust Assurance Footnote -->
            <div class="flex items-center justify-center gap-4 py-2 text-outline">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
                    <span class="font-label-sm text-label-sm">Garansi Bersih Ulang</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-secondary">assignment_turned_in</span>
                    <span class="font-label-sm text-label-sm">Mitra Lolos SKCK</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Profile & Logout Drawer Modal -->
    <div class="hidden fixed inset-0 z-50 bg-on-surface/40 backdrop-blur-xs items-end sm:items-center justify-center p-4"
        id="profile-modal">
        <div class="w-full max-w-md bg-surface-container-lowest rounded-2xl p-5 shadow-lg flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-title-md text-on-surface font-semibold truncate" id="profile-modal-name">Pelanggan</p>
                        <p class="font-label-md text-outline truncate" id="profile-modal-contact">-</p>
                    </div>
                </div>
                <button aria-label="Tutup"
                    class="w-9 h-9 rounded-full hover:bg-surface-container-low flex items-center justify-center text-outline"
                    id="profile-close-btn" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="rounded-xl bg-surface-container-low px-3.5 py-2.5 flex items-center justify-between text-xs">
                <span class="text-on-surface-variant">Peran Akun</span>
                <span class="font-semibold uppercase text-secondary" id="profile-modal-role">CUSTOMER</span>
            </div>
            <button
                class="w-full h-11 rounded-full bg-error-container text-on-error-container hover:bg-error hover:text-on-error font-label-lg font-semibold flex items-center justify-center gap-2 transition-colors"
                id="logout-btn" type="button">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar dari Akun</span>
            </button>
        </div>
    </div>

    <nav class="fixed bottom-0 w-full z-40 pb-safe bg-surface/85 backdrop-blur-xl shadow-[0_-1px_8px_rgba(0,0,0,0.04)]"
        data-active-classes="text-primary font-semibold">
        <div class="h-16 px-gutter-mobile max-w-md mx-auto flex items-center justify-around">
            <a aria-current="page"
                class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] min-h-[44px] transition-colors text-primary-container font-semibold"
                data-path="beranda" href="{{ route('customer.beranda') }}">
                <span class="material-symbols-outlined text-[22px]">home</span>
                <span class="font-label-sm text-label-sm">Beranda</span>
            </a>
            <a class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] min-h-[44px] text-on-surface-variant hover:text-primary transition-colors"
                data-path="kalkulator" href="{{ route('customer.kalkulator') }}">
                <span class="material-symbols-outlined text-[22px]">calculate</span>
                <span class="font-label-sm text-label-sm">Kalkulator</span>
            </a>
            <a class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] min-h-[44px] text-on-surface-variant hover:text-primary transition-colors"
                data-path="pesanan" href="#">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                <span class="font-label-sm text-label-sm">Pesanan</span>
            </a>
            <button
                class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] min-h-[44px] text-on-surface-variant hover:text-primary transition-colors"
                id="nav-profile-btn" type="button">
                <span class="material-symbols-outlined text-[22px]">person</span>
                <span class="font-label-sm text-label-sm">Profil</span>
            </button>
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

            function openProfileModal() {
                profileModal.classList.remove('hidden');
                profileModal.classList.add('flex');
            }

            function closeProfileModal() {
                profileModal.classList.add('hidden');
                profileModal.classList.remove('flex');
            }

            profileTriggerBtn.addEventListener('click', openProfileModal);
            navProfileBtn.addEventListener('click', openProfileModal);
            profileCloseBtn.addEventListener('click', closeProfileModal);
            profileModal.addEventListener('click', function (e) {
                if (e.target === profileModal) closeProfileModal();
            });

            logoutBtn.addEventListener('click', async function () {
                const token = localStorage.getItem('rapiin_token');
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
                localStorage.removeItem('rapiin_token');
                localStorage.removeItem('rapiin_user');
                window.location.replace('{{ route('login') }}');
            });

            async function loadCurrentUser() {
                const token = localStorage.getItem('rapiin_token');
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
                        localStorage.removeItem('rapiin_token');
                        localStorage.removeItem('rapiin_user');
                        window.location.replace('{{ route('login') }}');
                        return;
                    }

                    if (!response.ok) return;

                    const data = await response.json();
                    const user = data.user;
                    localStorage.setItem('rapiin_user', JSON.stringify(user));

                    const firstName = (user.name || 'Pelanggan').trim().split(/\s+/)[0];
                    document.getElementById('greeting-title').textContent = `Halo, ${firstName} 👋`;
                    document.getElementById('user-verified-text').textContent = `${firstName} terverifikasi`;
                    document.getElementById('profile-modal-name').textContent = user.name || 'Pelanggan';
                    document.getElementById('profile-modal-contact').textContent = user.email || user.phone || '-';
                    document.getElementById('profile-modal-role').textContent = (user.role || 'customer').toUpperCase();
                } catch (error) {
                    // keep cached info if available
                }
            }

            function getCardVisualMeta(pkg) {
                const primaryCtaClass = 'inline-flex items-center gap-1 bg-primary-container hover:bg-primary text-on-primary px-4 py-2 rounded-full font-label-lg text-label-lg font-semibold shadow-sm active:scale-95 transition-all';

                if (pkg.slug === 'reguler') {
                    return {
                        badgeClass: 'bg-surface-container-high text-on-surface',
                        iconWrapClass: 'bg-primary/10 text-primary',
                        icon: 'cleaning_services',
                        popular: true,
                        chips: [
                            { icon: 'verified', label: 'Alat & Sabun Lengkap' },
                            { icon: 'eco', label: 'Bahan Alami' },
                        ],
                        ctaClass: primaryCtaClass,
                    };
                }
                if (pkg.slug === 'deep-cleaning') {
                    return {
                        badgeClass: 'bg-secondary-container/30 text-secondary',
                        iconWrapClass: 'bg-secondary/10 text-secondary',
                        icon: 'sanitizer',
                        popular: false,
                        chips: [
                            { icon: 'science', label: 'Chemical Eco Certified' },
                            { icon: 'clean_hands', label: 'Sterilisasi Uap' },
                        ],
                        ctaClass: primaryCtaClass,
                    };
                }
                return {
                    badgeClass: 'bg-surface-container text-primary',
                    iconWrapClass: 'bg-surface-container text-primary',
                    icon: 'single_bed',
                    popular: false,
                    chips: [
                        { icon: 'schedule', label: pkg.estimated_duration || '~60-90 Menit' },
                        { icon: 'person', label: '1 Mitra' },
                    ],
                    ctaClass: primaryCtaClass,
                };
            }

            function renderPackages(packages) {
                const container = document.getElementById('packages-container');
                const countLabel = document.getElementById('package-count-label');
                container.innerHTML = '';
                countLabel.textContent = `${packages.length} Pilihan Utama`;

                packages.forEach((pkg) => {
                    const meta = getCardVisualMeta(pkg);
                    const card = document.createElement('div');
                    card.className = 'w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-3 transition-colors';

                    const topRow = document.createElement('div');
                    topRow.className = 'flex items-center justify-between';

                    const badgeEl = document.createElement('span');
                    badgeEl.className = `inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-semibold ${meta.badgeClass}`;
                    badgeEl.textContent = pkg.badge || pkg.name;

                    const iconWrap = document.createElement('div');
                    iconWrap.className = `w-8 h-8 rounded-lg flex items-center justify-center ${meta.iconWrapClass}`;
                    iconWrap.innerHTML = `<span class="material-symbols-outlined text-[20px]">${meta.icon}</span>`;

                    topRow.append(badgeEl, iconWrap);

                    const bodyBlock = document.createElement('div');
                    const titleRow = document.createElement('div');
                    titleRow.className = 'flex items-center gap-2 flex-wrap';

                    const titleEl = document.createElement('h3');
                    titleEl.className = 'font-title-md text-title-md text-on-surface font-bold';
                    titleEl.textContent = pkg.name;
                    titleRow.appendChild(titleEl);

                    if (meta.popular) {
                        const popBadge = document.createElement('span');
                        popBadge.className = 'inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-secondary-container/40 text-secondary font-label-sm text-label-sm font-semibold';
                        popBadge.innerHTML = '<span class="material-symbols-outlined text-[12px]">star</span>Paling Populer';
                        titleRow.appendChild(popBadge);
                    }

                    const descEl = document.createElement('p');
                    descEl.className = 'font-body-sm text-body-sm text-outline mt-1';
                    descEl.textContent = pkg.description;

                    bodyBlock.append(titleRow, descEl);

                    const chipsRow = document.createElement('div');
                    chipsRow.className = 'flex flex-wrap items-center gap-1.5 pt-1';
                    meta.chips.forEach((chip) => {
                        const chipEl = document.createElement('span');
                        chipEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm';
                        const chipIcon = document.createElement('span');
                        chipIcon.className = 'material-symbols-outlined text-[14px]';
                        chipIcon.textContent = chip.icon;
                        const chipText = document.createElement('span');
                        chipText.textContent = chip.label;
                        chipEl.append(chipIcon, chipText);
                        chipsRow.appendChild(chipEl);
                    });

                    const bottomRow = document.createElement('div');
                    bottomRow.className = 'pt-2 flex items-center justify-between';

                    const priceWrap = document.createElement('div');
                    const startLabel = document.createElement('span');
                    startLabel.className = 'font-label-sm text-label-sm text-outline block';
                    startLabel.textContent = 'Mulai dari';
                    const priceVal = document.createElement('span');
                    priceVal.className = 'font-title-md text-title-md text-on-surface font-bold';
                    priceVal.textContent = formatRupiah(pkg.base_price);
                    priceWrap.append(startLabel, priceVal);

                    const ctaLink = document.createElement('a');
                    ctaLink.href = `/customer/kalkulator?paket=${encodeURIComponent(pkg.slug)}`;
                    ctaLink.className = meta.ctaClass;
                    ctaLink.innerHTML = '<span>Hitung Biaya </span><span class="material-symbols-outlined text-[18px]">arrow_forward</span>';

                    bottomRow.append(priceWrap, ctaLink);

                    card.append(topRow, bodyBlock, chipsRow, bottomRow);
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
                    container.innerHTML = '<div class="w-full bg-error-container text-on-error-container rounded-xl p-4 text-sm text-center">Gagal memuat katalog paket layanan. Silakan muat ulang halaman.</div>';
                }
            }

            loadCurrentUser();
            loadServiceCatalog();
        })();
    </script>
</body>

</html>
