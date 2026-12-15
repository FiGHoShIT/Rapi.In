/**
 * Rapi.in Global Motion & Dissected Animated Logo Engine
 * Applies across Desktop Web, Mobile Web, Admin, and Android Capacitor WebView.
 *
 * Features:
 * 1. Faithful dissected SVG animation of the official Rapi.in logo
 *    (house roof + chimney, 4 glowing window panes, swaying eco-leaf,
 *     sweeping blue broom + bristle swoosh, 2 twinkling sparkles, Rapi.in wordmark).
 * 2. Smooth login & async loader overlay using the dissected animated logo.
 * 3. Lightweight, non-rigid page enter/leave transitions (bfcache-safe, fixed-header-safe).
 * 4. Tactile button press/shift & navigation micro-interactions across touch and desktop.
 */
(function (global) {
    'use strict';

    if (global.RapiinMotion) {
        return;
    }

    const STYLE_ID = 'rapiin-motion-styles';
    const LOADER_ID = 'rapiin-logo-loader';

    function buildDissectedLogoSvg(opts) {
        const options = opts || {};
        const uid = options.uid || ('rl' + Math.random().toString(36).slice(2, 7));
        const width = options.width || 168;
        const showWordmark = options.wordmark !== false;
        const viewBox = showWordmark ? '0 0 260 226' : '0 0 260 166';
        const height = Math.round(width * (showWordmark ? 226 / 260 : 166 / 260));

        return `
<svg class="rapiin-dissected-logo" viewBox="${viewBox}" width="${width}" height="${height}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Animasi Rapi.in">
    <defs>
        <linearGradient id="${uid}-roof" x1="42" y1="22" x2="206" y2="96" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#22B4FF"/>
            <stop offset="52%" stop-color="#0B70CE"/>
            <stop offset="100%" stop-color="#044EA6"/>
        </linearGradient>
        <linearGradient id="${uid}-leaf" x1="68" y1="74" x2="132" y2="154" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#96D626"/>
            <stop offset="50%" stop-color="#2BA74E"/>
            <stop offset="100%" stop-color="#0F7B4A"/>
        </linearGradient>
        <linearGradient id="${uid}-broom" x1="120" y1="138" x2="224" y2="54" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#26B6FF"/>
            <stop offset="55%" stop-color="#0A74D5"/>
            <stop offset="100%" stop-color="#024CA3"/>
        </linearGradient>
        <linearGradient id="${uid}-spark" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#38C2FF"/>
            <stop offset="100%" stop-color="#0984E3"/>
        </linearGradient>
        <linearGradient id="${uid}-in" x1="184" y1="158" x2="228" y2="212" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#8FD129"/>
            <stop offset="100%" stop-color="#178D4E"/>
        </linearGradient>
    </defs>

    <!-- 1. Blue House Roof + Chimney -->
    <g class="rl-roof">
        <path d="M51 86C46.8 89.2 46 95.3 49.2 99.6C52.4 103.8 58.5 104.7 62.8 101.4L123.5 55.2C127.3 52.3 132.7 52.3 136.5 55.2L193.2 98.4C197.4 101.6 203.4 100.8 206.6 96.5L210.2 91.5C212.4 88.4 211.7 84.1 208.7 81.8L192 69.1V41.5C192 38.5 189.5 36 186.5 36H172.5C169.5 36 167 38.5 167 41.5V50.1L141.4 30.6C134.7 25.5 125.3 25.5 118.6 30.6L51 86Z" fill="url(#${uid}-roof)"/>
    </g>

    <!-- 2. 4-Pane Dark Navy Window -->
    <g class="rl-windows">
        <rect class="rl-pane rl-pane-1" x="112" y="71" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
        <rect class="rl-pane rl-pane-2" x="129.5" y="71" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
        <rect class="rl-pane rl-pane-3" x="112" y="88.5" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
        <rect class="rl-pane rl-pane-4" x="129.5" y="88.5" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
    </g>

    <!-- 3. Curved Green Eco-Leaf Crescent -->
    <g class="rl-leaf">
        <path d="M84 82C60 97 53 125 69 145C86 166 124 167 156 151C126 153 96 144 82 128C72 117 70 107 72 99C77 118 98 134 140 134C131 124 117 119 103 116C88 112 81 101 84 82Z" fill="url(#${uid}-leaf)"/>
    </g>

    <!-- 4. Two 4-Point Clean Sparkles -->
    <g class="rl-sparkle-lg">
        <path d="M167 84C167.8 94.5 170.5 97.2 181 98C170.5 98.8 167.8 101.5 167 112C166.2 101.5 163.5 98.8 153 98C163.5 97.2 166.2 94.5 167 84Z" fill="url(#${uid}-spark)"/>
    </g>
    <g class="rl-sparkle-sm">
        <path d="M148 105C148.5 111.5 150.2 113.2 156.5 113.7C150.2 114.2 148.5 115.9 148 122.4C147.5 115.9 145.8 114.2 139.5 113.7C145.8 113.2 147.5 111.5 148 105Z" fill="url(#${uid}-spark)"/>
    </g>

    <!-- 5. Blue Sweeping Broom (Handle + Cap + Flowing Bristles) -->
    <g class="rl-broom">
        <!-- Diagonal Broom Handle -->
        <path d="M225 57.5C228.2 59.3 229.3 63.3 227.5 66.5L204.6 107.6L194.2 101.8L217.1 60.7C218.9 57.5 222.9 56.4 225 57.5Z" fill="url(#${uid}-broom)"/>
        <!-- Broom Collar / Cap -->
        <path d="M180.5 104.5C183.4 99.6 190 98.4 196.2 101.4L209.6 108.2C215.2 111.1 217.5 116.8 214.8 122L213.4 124.6L179 107.2L180.5 104.5Z" fill="url(#${uid}-broom)"/>
        <!-- Flowing Sweeping Bristles + Dynamic Swoosh Tail -->
        <path class="rl-bristles" d="M177.2 111.4L211.2 128.6C210 144.8 203.2 159.2 187.4 162.8C194.2 154.6 198.2 144.6 198.6 136.5C194.2 146.5 186.8 156.2 175.8 160.2C171.6 158.8 167.2 157.2 163.2 155.4C175.6 149.4 184.4 140.2 189.2 130.6C180.6 141.2 169.5 148.6 157.2 152.2C146.8 148.6 130.5 149.2 116.2 145.6C141.6 145.8 162.6 138.8 175.6 124.6C159.4 136.8 135.2 143.2 101.2 137.4C129.4 139.2 152.2 132.4 168.6 119.2C171.8 116.4 174.8 113.8 177.2 111.4Z" fill="url(#${uid}-broom)"/>
    </g>

    ${showWordmark ? `
    <!-- 6. Brand Wordmark: Rapi.in with Eco Leaf inside 'R' -->
    <g class="rl-wordmark">
        <text x="128" y="210" text-anchor="middle" font-family="'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="52" font-weight="800" letter-spacing="-1.6">
            <tspan fill="#083B6E">Rapi</tspan><tspan fill="url(#${uid}-in)">.in</tspan>
        </text>
        <!-- Eco leaf accent tucked cleanly over the left foot of 'R' -->
        <path d="M40 202C42 191 51 186 63 185C60 194 52 199 40 202Z" fill="url(#${uid}-leaf)"/>
    </g>
    ` : ''}
</svg>`.trim();
    }

    function injectStyles() {
        if (document.getElementById(STYLE_ID)) return;
        const style = document.createElement('style');
        style.id = STYLE_ID;
        style.textContent = `
/* === Dissected Rapi.in Logo Keyframes === */
.rapiin-dissected-logo {
    display: block;
    overflow: visible;
}
.rapiin-dissected-logo .rl-roof {
    transform-box: fill-box;
    transform-origin: center bottom;
    animation: rlRoofSettle 1.9s cubic-bezier(0.22, 1, 0.36, 1) infinite;
}
.rapiin-dissected-logo .rl-pane {
    transform-box: fill-box;
    transform-origin: center;
    animation: rlPaneGlow 1.9s ease-in-out infinite;
}
.rapiin-dissected-logo .rl-pane-1 { animation-delay: 0.05s; }
.rapiin-dissected-logo .rl-pane-2 { animation-delay: 0.22s; }
.rapiin-dissected-logo .rl-pane-3 { animation-delay: 0.39s; }
.rapiin-dissected-logo .rl-pane-4 { animation-delay: 0.56s; }

.rapiin-dissected-logo .rl-leaf {
    transform-origin: 112px 138px;
    animation: rlLeafSway 1.9s ease-in-out infinite;
}
.rapiin-dissected-logo .rl-broom {
    transform-origin: 210px 64px;
    animation: rlBroomSweep 1.15s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
}
.rapiin-dissected-logo .rl-sparkle-lg {
    transform-box: fill-box;
    transform-origin: center;
    animation: rlSparklePop 1.15s ease-in-out infinite;
}
.rapiin-dissected-logo .rl-sparkle-sm {
    transform-box: fill-box;
    transform-origin: center;
    animation: rlSparklePop 1.15s ease-in-out 0.42s infinite;
}
.rapiin-dissected-logo .rl-wordmark {
    animation: rlWordmarkFade 1.9s ease-in-out infinite;
}

@keyframes rlRoofSettle {
    0%, 100% { transform: translateY(0) scale(1); }
    45% { transform: translateY(-2.5px) scale(1.015); }
}
@keyframes rlPaneGlow {
    0%, 100% { opacity: 0.78; transform: scale(0.95); }
    40% { opacity: 1; transform: scale(1.07); fill: #0E69C2; }
    65% { opacity: 0.92; transform: scale(1); }
}
@keyframes rlLeafSway {
    0%, 100% { transform: rotate(-3.5deg) scale(0.99); }
    50% { transform: rotate(3.2deg) scale(1.02); }
}
@keyframes rlBroomSweep {
    0%, 100% { transform: rotate(-8.5deg); }
    50% { transform: rotate(9.5deg); }
}
@keyframes rlSparklePop {
    0%, 100% { opacity: 0.32; transform: scale(0.55) rotate(-10deg); }
    50% { opacity: 1; transform: scale(1.18) rotate(12deg); }
}
@keyframes rlWordmarkFade {
    0%, 100% { opacity: 0.92; }
    50% { opacity: 1; }
}

/* === Minimalist Frosted-Blur Animated Fill-In Logo Loader === */
#${LOADER_ID} {
    position: fixed;
    inset: 0;
    z-index: 99990;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(248, 250, 252, 0.38);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 140ms ease-out;
    will-change: opacity;
}
#${LOADER_ID}.is-visible {
    opacity: 1;
    pointer-events: auto;
}
#${LOADER_ID} .rapiin-loader-minimal {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: scale(0.94);
    transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
}
#${LOADER_ID}.is-visible .rapiin-loader-minimal {
    transform: scale(1);
}
#${LOADER_ID} .rapiin-loader-logo-stage {
    position: relative;
    width: 112px;
    height: 98px;
    filter: drop-shadow(0 6px 16px rgba(11, 49, 84, 0.14));
}
#${LOADER_ID} .rapiin-loader-logo-ghost {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0.2;
    filter: grayscale(100%);
    pointer-events: none;
}
#${LOADER_ID} .rapiin-loader-logo-ghost * {
    animation: none !important;
}
#${LOADER_ID} .rapiin-loader-logo-fill {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    animation: rapiinLogoFillIn 950ms cubic-bezier(0.22, 1, 0.36, 1) infinite;
}
#${LOADER_ID} .rapiin-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
@keyframes rapiinLogoFillIn {
    0% {
        clip-path: inset(78% 0 0 0);
        -webkit-clip-path: inset(78% 0 0 0);
    }
    58% {
        clip-path: inset(0% 0 0 0);
        -webkit-clip-path: inset(0% 0 0 0);
    }
    88% {
        clip-path: inset(0% 0 0 0);
        -webkit-clip-path: inset(0% 0 0 0);
    }
    100% {
        clip-path: inset(78% 0 0 0);
        -webkit-clip-path: inset(78% 0 0 0);
    }
}

/* === Simple, Instant-Feeling Screen Glide & Button Tactile Shift === */
@keyframes rapiinPageGlideIn {
    from {
        opacity: 0.25;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: none;
    }
}
main.rapiin-page-enter {
    animation: rapiinPageGlideIn 180ms cubic-bezier(0.22, 1, 0.36, 1) backwards;
}
main.rapiin-page-leave {
    opacity: 0.88 !important;
    transition: opacity 100ms ease !important;
}

/* Tactile button & navigation shift across Desktop, Mobile, and Android */
button:not(:disabled),
a[href],
[role="button"] {
    transition: transform 160ms cubic-bezier(0.22, 1, 0.36, 1),
                background-color 160ms ease,
                color 160ms ease,
                border-color 160ms ease,
                box-shadow 180ms ease,
                opacity 160ms ease;
    -webkit-tap-highlight-color: transparent;
}
button:not(:disabled):active,
[role="button"]:active,
nav a[href]:active,
header a[href]:active {
    transform: scale(0.965);
}
nav a[href] .material-symbols-outlined {
    transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1);
}
nav a[href]:active .material-symbols-outlined {
    transform: translateY(-2px) scale(1.08);
}

@media (hover: hover) and (pointer: fine) {
    button:not(:disabled):hover,
    [role="button"]:hover {
        transform: translateY(-1px);
    }
    button:not(:disabled):active,
    [role="button"]:active {
        transform: translateY(0) scale(0.97);
    }
    header nav a[href]:hover {
        transform: translateY(-1px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .rapiin-dissected-logo *,
    #${LOADER_ID} .rapiin-loader-logo-stage,
    #${LOADER_ID} .rapiin-loader-logo-fill,
    main.rapiin-page-enter,
    main.rapiin-page-leave {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
    #${LOADER_ID} .rapiin-loader-logo-fill {
        clip-path: none !important;
        -webkit-clip-path: none !important;
        opacity: 1 !important;
    }
}
        `.trim();
        document.head.appendChild(style);
    }

    let loaderEl = null;
    let loaderShownAt = 0;

    function ensureLoaderEl() {
        if (loaderEl && document.body.contains(loaderEl)) {
            return loaderEl;
        }
        injectStyles();
        const wrapper = document.createElement('div');
        wrapper.id = LOADER_ID;
        wrapper.setAttribute('role', 'status');
        wrapper.setAttribute('aria-live', 'polite');
        wrapper.innerHTML = `
            <div class="rapiin-loader-minimal">
                <div class="rapiin-loader-logo-stage">
                    <div class="rapiin-loader-logo-ghost">${buildDissectedLogoSvg({ uid: 'rlgh', width: 112, wordmark: true })}</div>
                    <div class="rapiin-loader-logo-fill">${buildDissectedLogoSvg({ uid: 'rlfl', width: 112, wordmark: true })}</div>
                </div>
                <span class="rapiin-sr-only" id="rapiin-loader-title">Memuat...</span>
                <span class="rapiin-sr-only" id="rapiin-loader-sub">Mohon tunggu sebentar</span>
            </div>
        `;
        document.body.appendChild(wrapper);
        loaderEl = wrapper;
        return wrapper;
    }

    function showLoader(title, subtext) {
        if (!document.body) return;
        const el = ensureLoaderEl();
        const titleNode = el.querySelector('#rapiin-loader-title');
        const subNode = el.querySelector('#rapiin-loader-sub');
        if (titleNode) titleNode.textContent = title || 'Memproses...';
        if (subNode) subNode.textContent = subtext || 'Menyiapkan layanan Rapi.in';
        loaderShownAt = Date.now();
        requestAnimationFrame(function () {
            el.classList.add('is-visible');
        });
    }

    function updateLoader(title, subtext) {
        if (!loaderEl) return;
        const titleNode = loaderEl.querySelector('#rapiin-loader-title');
        const subNode = loaderEl.querySelector('#rapiin-loader-sub');
        if (titleNode && title) titleNode.textContent = title;
        if (subNode && subtext) subNode.textContent = subtext;
    }

    function hideLoader() {
        if (!loaderEl) return;
        loaderEl.classList.remove('is-visible');
    }

    function navigateWithLoader(url, title, subtext, minDelayMs) {
        const minMs = typeof minDelayMs === 'number' ? minDelayMs : 320;
        showLoader(title || 'Berhasil masuk!', subtext || 'Mengarahkan ke dashboard Rapi.in...');
        const elapsed = Date.now() - loaderShownAt;
        const wait = Math.max(80, minMs - elapsed);
        setTimeout(function () {
            window.location.href = url;
        }, wait);
    }

    function initPageTransitions() {
        injectStyles();

        const main = document.querySelector('main');
        if (main) {
            main.classList.remove('rapiin-page-leave');
            main.classList.add('rapiin-page-enter');
        }

        // Reset state cleanly if page is restored from back/forward cache (bfcache)
        window.addEventListener('pageshow', function () {
            const currentMain = document.querySelector('main');
            if (currentMain) {
                currentMain.classList.remove('rapiin-page-leave');
            }
            hideLoader();
        });

        // Lightweight slide-fade transition on internal link clicks
        document.addEventListener('click', function (event) {
            if (event.defaultPrevented) return;
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            const anchor = event.target && event.target.closest ? event.target.closest('a[href]') : null;
            if (!anchor) return;
            if (anchor.target && anchor.target !== '_self') return;
            if (anchor.hasAttribute('download') || anchor.dataset.noTransition !== undefined) return;

            const rawHref = anchor.getAttribute('href');
            if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(anchor.href, window.location.href);
            } catch (_) {
                return;
            }

            // Only animate same-origin navigations (not external wa.me / Google Maps / Midtrans)
            if (targetUrl.origin !== window.location.origin) return;
            if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
                return;
            }

            // Don't intercept media file downloads or API links
            if (targetUrl.pathname.startsWith('/media/') || targetUrl.pathname.startsWith('/api/')) return;

            // ZERO artificial delay: do NOT call preventDefault() so browser starts fetching immediately at 0ms!
            const currentMain = document.querySelector('main');
            if (currentMain) {
                currentMain.classList.remove('rapiin-page-enter');
                currentMain.classList.add('rapiin-page-leave');
            }

            // Show minimalist blurred animated fill-in logo only if page fetch takes > 90ms
            const loaderTimer = setTimeout(function () {
                showLoader('Membuka halaman...', 'Mohon tunggu sebentar');
            }, 90);

            window.addEventListener('pagehide', function () {
                clearTimeout(loaderTimer);
            }, { once: true });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPageTransitions, { once: true });
    } else {
        initPageTransitions();
    }

    global.RapiinMotion = {
        getAnimatedLogoSvg: buildDissectedLogoSvg,
        showLoader: showLoader,
        updateLoader: updateLoader,
        hideLoader: hideLoader,
        navigateWithLoader: navigateWithLoader,
    };
})(window);
