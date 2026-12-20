{{-- Rapi.in Animated Dissected Logo & Eco-Cleaning Vector Splash Screen (Web) --}}
<div id="rapiin-splash" aria-hidden="true" style="display:none;">
    <style>
        #rapiin-splash {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at 50% 22%, #FFFFFF 0%, #F4F9FF 55%, #ECFDF5 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow: hidden;
            opacity: 1;
            transform: scale(1);
            transition: opacity 460ms cubic-bezier(0.22, 1, 0.36, 1), transform 460ms cubic-bezier(0.22, 1, 0.36, 1);
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        #rapiin-splash.rapiin-splash-exit {
            opacity: 0;
            transform: scale(1.03);
            pointer-events: none;
        }
        .rapiin-splash-stage {
            position: relative;
            width: 100%;
            max-width: 360px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
        }
        .rapiin-splash-emblem-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px 8px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(0, 119, 204, 0.12);
            box-shadow: 0 16px 36px rgba(11, 49, 84, 0.09), 0 3px 10px rgba(0, 119, 204, 0.06);
            animation: rapiinEmblemEnter 650ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .rapiin-splash-tagline {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            animation: rapiinFadeUp 540ms cubic-bezier(0.22, 1, 0.36, 1) 180ms both;
        }
        .rapiin-splash-eco-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #2E9E5B;
            display: inline-block;
        }
        .rapiin-splash-scene {
            width: 100%;
            max-width: 312px;
            margin-top: 2px;
            animation: rapiinFadeUp 620ms cubic-bezier(0.22, 1, 0.36, 1) 240ms both;
        }
        .rapiin-splash-progress-track {
            width: 176px;
            height: 5px;
            border-radius: 9999px;
            background: #E2E8F0;
            overflow: hidden;
            margin-top: 2px;
        }
        .rapiin-splash-progress-bar {
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #0077CC 0%, #2E9E5B 100%);
            transform-origin: left center;
            transform: scaleX(0.05);
            animation: rapiinProgressFill 1.95s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .rapiin-splash-hint {
            margin: 0;
            font-size: 11px;
            color: #94A3B8;
            font-weight: 500;
        }

        /* Dissected Logo Animations (self-contained for zero-delay splash) */
        .sp-roof {
            transform-box: fill-box;
            transform-origin: center bottom;
            animation: spRoofIn 720ms cubic-bezier(0.22, 1, 0.36, 1) both, spRoofBreath 2s ease-in-out 720ms infinite;
        }
        .sp-pane {
            transform-box: fill-box;
            transform-origin: center;
            animation: spPaneGlow 1.9s ease-in-out infinite;
        }
        .sp-pane-1 { animation-delay: 0.08s; }
        .sp-pane-2 { animation-delay: 0.24s; }
        .sp-pane-3 { animation-delay: 0.40s; }
        .sp-pane-4 { animation-delay: 0.56s; }
        .sp-leaf {
            transform-origin: 112px 138px;
            animation: spLeafSway 1.9s ease-in-out infinite;
        }
        .sp-broom {
            transform-origin: 210px 64px;
            animation: spBroomSweep 1.15s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
        }
        .sp-spark-lg {
            transform-box: fill-box;
            transform-origin: center;
            animation: spTwinkle 1.15s ease-in-out infinite;
        }
        .sp-spark-sm {
            transform-box: fill-box;
            transform-origin: center;
            animation: spTwinkle 1.15s ease-in-out 0.42s infinite;
        }

        /* Supporting Eco-Cleaning Scene Animations */
        .rapiin-broom-arm {
            transform-origin: 158px 64px;
            animation: rapiinSweep 1.15s ease-in-out infinite;
        }
        .rapiin-cleaner-head {
            transform-origin: 160px 44px;
            animation: rapiinHeadBob 1.15s ease-in-out infinite;
        }
        .rapiin-dust-1 { animation: rapiinDustPuff 1.15s ease-out infinite; }
        .rapiin-dust-2 { animation: rapiinDustPuff 1.15s ease-out 0.25s infinite; }
        .rapiin-mist-group {
            transform-origin: 68px 80px;
            animation: rapiinMistSpray 1.9s ease-out infinite;
        }
        .rapiin-bubble-1 { animation: rapiinBubbleFloat 2.2s ease-in-out infinite; }
        .rapiin-bubble-2 { animation: rapiinBubbleFloat 2.6s ease-in-out 0.45s infinite; }
        .rapiin-bubble-3 { animation: rapiinBubbleFloat 2.0s ease-in-out 0.9s infinite; }
        .rapiin-sparkle-svg {
            transform-box: fill-box;
            transform-origin: center;
            animation: spTwinkle 1.6s ease-in-out infinite;
        }
        .rapiin-sparkle-svg-2 { animation-delay: 0.55s; }
        .rapiin-sparkle-svg-3 { animation-delay: 1.05s; }

        @keyframes rapiinEmblemEnter {
            0% { opacity: 0; transform: scale(0.84) translateY(12px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes spRoofIn {
            0% { opacity: 0; transform: translateY(-10px) scale(0.92); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes spRoofBreath {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }
        @keyframes spPaneGlow {
            0%, 100% { opacity: 0.78; transform: scale(0.95); }
            40% { opacity: 1; transform: scale(1.08); fill: #0E69C2; }
            65% { opacity: 0.92; transform: scale(1); }
        }
        @keyframes spLeafSway {
            0%, 100% { transform: rotate(-3.5deg) scale(0.99); }
            50% { transform: rotate(3.2deg) scale(1.02); }
        }
        @keyframes spBroomSweep {
            0%, 100% { transform: rotate(-8.5deg); }
            50% { transform: rotate(9.5deg); }
        }
        @keyframes spTwinkle {
            0%, 100% { opacity: 0.32; transform: scale(0.58) rotate(-8deg); }
            50% { opacity: 1; transform: scale(1.16) rotate(12deg); }
        }
        @keyframes rapiinFadeUp {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes rapiinSweep {
            0%, 100% { transform: rotate(-11deg); }
            50% { transform: rotate(12deg); }
        }
        @keyframes rapiinHeadBob {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(4deg); }
        }
        @keyframes rapiinDustPuff {
            0% { opacity: 0; transform: translate(0, 0) scale(0.5); }
            35% { opacity: 0.85; transform: translate(-8px, -5px) scale(1); }
            100% { opacity: 0; transform: translate(-18px, -11px) scale(1.25); }
        }
        @keyframes rapiinMistSpray {
            0%, 15% { opacity: 0; transform: translateX(-4px) scale(0.7); }
            45% { opacity: 0.9; transform: translateX(4px) scale(1.02); }
            100% { opacity: 0; transform: translateX(12px) scale(1.15); }
        }
        @keyframes rapiinBubbleFloat {
            0% { opacity: 0; transform: translateY(6px) scale(0.7); }
            30% { opacity: 0.95; }
            85% { opacity: 0.8; }
            100% { opacity: 0; transform: translateY(-18px) scale(1.08); }
        }
        @keyframes rapiinProgressFill {
            0% { transform: scaleX(0.06); }
            65% { transform: scaleX(0.78); }
            100% { transform: scaleX(1); }
        }
        @media (prefers-reduced-motion: reduce) {
            #rapiin-splash *, #rapiin-splash *::after {
                animation: none !important;
                transition: none !important;
            }
            .rapiin-splash-progress-bar {
                transform: scaleX(1);
            }
        }
    </style>

    <div class="rapiin-splash-stage">
        <!-- Dissected Living Official Rapi.in Logo -->
        <div class="rapiin-splash-emblem-wrap">
            <svg viewBox="0 0 260 226" width="166" height="144" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Animasi Rapi.in">
                <defs>
                    <linearGradient id="sp-roof-g" x1="42" y1="22" x2="206" y2="96" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#22B4FF"/>
                        <stop offset="52%" stop-color="#0B70CE"/>
                        <stop offset="100%" stop-color="#044EA6"/>
                    </linearGradient>
                    <linearGradient id="sp-leaf-g" x1="68" y1="74" x2="132" y2="154" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#96D626"/>
                        <stop offset="50%" stop-color="#2BA74E"/>
                        <stop offset="100%" stop-color="#0F7B4A"/>
                    </linearGradient>
                    <linearGradient id="sp-broom-g" x1="120" y1="138" x2="224" y2="54" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#26B6FF"/>
                        <stop offset="55%" stop-color="#0A74D5"/>
                        <stop offset="100%" stop-color="#024CA3"/>
                    </linearGradient>
                    <linearGradient id="sp-spark-g" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#38C2FF"/>
                        <stop offset="100%" stop-color="#0984E3"/>
                    </linearGradient>
                    <linearGradient id="sp-in-g" x1="184" y1="158" x2="228" y2="212" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#8FD129"/>
                        <stop offset="100%" stop-color="#178D4E"/>
                    </linearGradient>
                </defs>

                <g class="sp-roof">
                    <path d="M51 86C46.8 89.2 46 95.3 49.2 99.6C52.4 103.8 58.5 104.7 62.8 101.4L123.5 55.2C127.3 52.3 132.7 52.3 136.5 55.2L193.2 98.4C197.4 101.6 203.4 100.8 206.6 96.5L210.2 91.5C212.4 88.4 211.7 84.1 208.7 81.8L192 69.1V41.5C192 38.5 189.5 36 186.5 36H172.5C169.5 36 167 38.5 167 41.5V50.1L141.4 30.6C134.7 25.5 125.3 25.5 118.6 30.6L51 86Z" fill="url(#sp-roof-g)"/>
                </g>

                <g>
                    <rect class="sp-pane sp-pane-1" x="112" y="71" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
                    <rect class="sp-pane sp-pane-2" x="129.5" y="71" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
                    <rect class="sp-pane sp-pane-3" x="112" y="88.5" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
                    <rect class="sp-pane sp-pane-4" x="129.5" y="88.5" width="13.5" height="13.5" rx="3.2" fill="#09417B"/>
                </g>

                <g class="sp-leaf">
                    <path d="M84 82C60 97 53 125 69 145C86 166 124 167 156 151C126 153 96 144 82 128C72 117 70 107 72 99C77 118 98 134 140 134C131 124 117 119 103 116C88 112 81 101 84 82Z" fill="url(#sp-leaf-g)"/>
                </g>

                <g class="sp-spark-lg">
                    <path d="M167 84C167.8 94.5 170.5 97.2 181 98C170.5 98.8 167.8 101.5 167 112C166.2 101.5 163.5 98.8 153 98C163.5 97.2 166.2 94.5 167 84Z" fill="url(#sp-spark-g)"/>
                </g>
                <g class="sp-spark-sm">
                    <path d="M148 105C148.5 111.5 150.2 113.2 156.5 113.7C150.2 114.2 148.5 115.9 148 122.4C147.5 115.9 145.8 114.2 139.5 113.7C145.8 113.2 147.5 111.5 148 105Z" fill="url(#sp-spark-g)"/>
                </g>

                <g class="sp-broom">
                    <path d="M225 57.5C228.2 59.3 229.3 63.3 227.5 66.5L204.6 107.6L194.2 101.8L217.1 60.7C218.9 57.5 222.9 56.4 225 57.5Z" fill="url(#sp-broom-g)"/>
                    <path d="M180.5 104.5C183.4 99.6 190 98.4 196.2 101.4L209.6 108.2C215.2 111.1 217.5 116.8 214.8 122L213.4 124.6L179 107.2L180.5 104.5Z" fill="url(#sp-broom-g)"/>
                    <path d="M177.2 111.4L211.2 128.6C210 144.8 203.2 159.2 187.4 162.8C194.2 154.6 198.2 144.6 198.6 136.5C194.2 146.5 186.8 156.2 175.8 160.2C171.6 158.8 167.2 157.2 163.2 155.4C175.6 149.4 184.4 140.2 189.2 130.6C180.6 141.2 169.5 148.6 157.2 152.2C146.8 148.6 130.5 149.2 116.2 145.6C141.6 145.8 162.6 138.8 175.6 124.6C159.4 136.8 135.2 143.2 101.2 137.4C129.4 139.2 152.2 132.4 168.6 119.2C171.8 116.4 174.8 113.8 177.2 111.4Z" fill="url(#sp-broom-g)"/>
                </g>

                <g>
                    <text x="128" y="210" text-anchor="middle" font-family="'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="52" font-weight="800" letter-spacing="-1.6">
                        <tspan fill="#083B6E">Rapi</tspan><tspan fill="url(#sp-in-g)">.in</tspan>
                    </text>
                    <path d="M40 202C42 191 51 186 63 185C60 194 52 199 40 202Z" fill="url(#sp-leaf-g)"/>
                </g>
            </svg>
        </div>

        <p class="rapiin-splash-tagline">
            <span class="rapiin-splash-eco-dot"></span>
            <span>Hunian Bersih, Bumi Tetap Asri</span>
        </p>

        <!-- Supporting Eco-Cleaning Illustrated Vector Scene (Cleaner Sweeping + Spray + Mop Bucket) -->
        <div class="rapiin-splash-scene">
            <svg viewBox="0 0 320 144" width="320" height="144" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Clean Hero Rapi.in sedang menyapu dan membersihkan ruangan">
                <ellipse cx="160" cy="126" rx="136" ry="9" fill="#E0F2FE" fill-opacity="0.7"/>
                <path d="M24 126H296" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"/>
                <path d="M92 126H198" stroke="#0077CC" stroke-opacity="0.35" stroke-width="2.5" stroke-linecap="round"/>

                <!-- Left Vector: Eco Cleaning Spray Bottle + Mist -->
                <g>
                    <path d="M36 92C36 86.5 40.5 82 46 82H52C57.5 82 62 86.5 62 92V120C62 123.3 59.3 126 56 126H42C38.7 126 36 123.3 36 120V92Z" fill="#FFFFFF" stroke="#0077CC" stroke-width="2.2"/>
                    <path d="M37.5 102H60.5V120C60.5 122.5 58.5 124.5 56 124.5H42C39.5 124.5 37.5 122.5 37.5 120V102Z" fill="#DCEEFF"/>
                    <path d="M49 107C44.8 107 43 110.2 43 113.5C46.5 113.5 49 111.5 49 107Z" fill="#2E9E5B"/>
                    <path d="M49 115.5C49 111.5 51.8 108.5 55.2 108.5C55.2 112 52.8 115.5 49 115.5Z" fill="#4ADE80"/>
                    <rect x="44" y="75" width="10" height="7" rx="2" fill="#0B3154"/>
                    <path d="M41 75H61C63.2 75 65 76.8 65 79V80.5H57L54 83.5" stroke="#0B3154" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <g class="rapiin-mist-group">
                        <circle cx="71" cy="77" r="2" fill="#0077CC"/>
                        <circle cx="77" cy="73" r="1.6" fill="#2E9E5B"/>
                        <circle cx="79" cy="80" r="1.8" fill="#38BDF8"/>
                        <circle cx="84" cy="76" r="1.3" fill="#0077CC" fill-opacity="0.7"/>
                    </g>
                </g>

                <!-- Center Hero Vector: Rapi.in Cleaner Person Sweeping -->
                <g>
                    <path d="M154 96L150 121" stroke="#0B3154" stroke-width="7" stroke-linecap="round"/>
                    <path d="M168 96L173 121" stroke="#0B3154" stroke-width="7" stroke-linecap="round"/>
                    <rect x="142" y="119" width="14" height="6.5" rx="3.2" fill="#0077CC"/>
                    <rect x="167" y="119" width="15" height="6.5" rx="3.2" fill="#0077CC"/>
                    <rect x="147" y="57" width="28" height="40" rx="11" fill="#0077CC"/>
                    <path d="M152 67H170V95C170 96.7 168.7 98 167 98H155C153.3 98 152 96.7 152 95V67Z" fill="#2E9E5B"/>
                    <rect x="156" y="75" width="10" height="7" rx="2" fill="#FFFFFF" fill-opacity="0.85"/>
                    <path d="M154 60V68M168 60V68" stroke="#2E9E5B" stroke-width="2.4" stroke-linecap="round"/>
                    <g class="rapiin-cleaner-head">
                        <circle cx="161" cy="43" r="12" fill="#FDE2C4"/>
                        <circle cx="157" cy="43" r="1.4" fill="#0B3154"/>
                        <circle cx="165" cy="43" r="1.4" fill="#0B3154"/>
                        <path d="M158 47.5C159.5 49.3 162.5 49.3 164 47.5" stroke="#0B3154" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M149 40C149 33.4 154.4 28 161 28C167.6 28 173 33.4 173 40H149Z" fill="#0077CC"/>
                        <path d="M147 40H178C178 40 176 42.5 171 42.5H149C147.8 42.5 147 41.3 147 40Z" fill="#0B3154"/>
                        <circle cx="161" cy="34.5" r="2.2" fill="#2E9E5B"/>
                    </g>
                    <g class="rapiin-broom-arm">
                        <path d="M152 65L140 77L146 84" stroke="#005EA3" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M156 54L129 112" stroke="#D97706" stroke-width="4" stroke-linecap="round"/>
                        <path d="M170 65L162 79L147 78" stroke="#38BDF8" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="146" cy="78" r="3.4" fill="#FDE2C4"/>
                        <circle cx="144" cy="84" r="3.4" fill="#FDE2C4"/>
                        <path d="M123 107L136 113L133 119L120 113L123 107Z" fill="#0077CC"/>
                        <path d="M120 113L133 119L129 127C128.5 128 127.3 128.4 126.3 128L112.5 122C111.5 121.6 111.1 120.4 111.6 119.4L120 113Z" fill="#2E9E5B"/>
                        <path d="M119 116L116 123M124 118L121 125M129 120L126 126.5" stroke="#ECFDF5" stroke-width="1.3" stroke-linecap="round"/>
                    </g>
                    <g class="rapiin-dust-1">
                        <circle cx="109" cy="122" r="3.5" fill="#94A3B8" fill-opacity="0.5"/>
                        <circle cx="103" cy="119" r="2.2" fill="#CBD5E1" fill-opacity="0.7"/>
                    </g>
                    <g class="rapiin-dust-2">
                        <circle cx="114" cy="117" r="2.4" fill="#BAE6FD" fill-opacity="0.8"/>
                    </g>
                </g>

                <!-- Right Vector: Soapy Mop Bucket + Bubbles -->
                <g>
                    <path d="M266 108L282 54" stroke="#F59E0B" stroke-width="3.6" stroke-linecap="round"/>
                    <circle cx="282.5" cy="52" r="2.6" fill="#0077CC"/>
                    <ellipse cx="262" cy="96" rx="18" ry="5" fill="#E0F2FE" stroke="#0077CC" stroke-width="2"/>
                    <circle cx="253" cy="94" r="4" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="1.2"/>
                    <circle cx="261" cy="92" r="5" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="1.2"/>
                    <circle cx="270" cy="94" r="3.8" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="1.2"/>
                    <path d="M245 97H279L274.5 122.5C274.1 124.5 272.4 126 270.4 126H253.6C251.6 126 249.9 124.5 249.5 122.5L245 97Z" fill="#0077CC"/>
                    <path d="M249 106H275" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                    <path d="M262 110C258.8 110 257.5 112.6 257.5 115.2C260.4 115.2 262 113.6 262 110Z" fill="#86EFAC"/>
                    <path d="M262 117C262 113.8 264.2 111.5 267 111.5C267 114.2 265 117 262 117Z" fill="#FFFFFF"/>
                    <g class="rapiin-bubble-1">
                        <circle cx="246" cy="82" r="5" fill="#E0F2FE" stroke="#0077CC" stroke-width="1.4"/>
                        <circle cx="244.5" cy="80.5" r="1.2" fill="#FFFFFF"/>
                    </g>
                    <g class="rapiin-bubble-2">
                        <circle cx="264" cy="74" r="6.5" fill="#DCFCE7" stroke="#2E9E5B" stroke-width="1.4"/>
                        <circle cx="262" cy="72" r="1.5" fill="#FFFFFF"/>
                    </g>
                    <g class="rapiin-bubble-3">
                        <circle cx="255" cy="65" r="3.6" fill="#E0F2FE" stroke="#38BDF8" stroke-width="1.3"/>
                    </g>
                </g>

                <path class="rapiin-sparkle-svg" d="M104 42L106 49L113 51L106 53L104 60L102 53L95 51L102 49L104 42Z" fill="#0077CC"/>
                <path class="rapiin-sparkle-svg rapiin-sparkle-svg-2" d="M214 38L215.6 43.4L221 45L215.6 46.6L214 52L212.4 46.6L207 45L212.4 43.4L214 38Z" fill="#2E9E5B"/>
                <path class="rapiin-sparkle-svg rapiin-sparkle-svg-3" d="M204 102L205.3 106.7L210 108L205.3 109.3L204 114L202.7 109.3L198 108L202.7 106.7L204 102Z" fill="#0077CC"/>
            </svg>
        </div>

        <div class="rapiin-splash-progress-track" role="progressbar" aria-label="Memuat Rapi.in">
            <div class="rapiin-splash-progress-bar"></div>
        </div>
        <p class="rapiin-splash-hint">Menyiapkan layanan kebersihan terbaik untuk Anda...</p>
    </div>

    <script>
        (function () {
            const splash = document.getElementById('rapiin-splash');
            if (!splash) return;

            const params = new URLSearchParams(window.location.search);
            const forceReplay = params.get('splash') === '1';
            const isAndroidApp = Boolean(window.RapiInNative) || /RapiInAndroidApp/i.test(navigator.userAgent || '');

            if (isAndroidApp && !forceReplay) {
                splash.remove();
                return;
            }

            let alreadySeen = false;
            try {
                alreadySeen = sessionStorage.getItem('rapiin_splash_seen') === '1';
            } catch (_) {
                alreadySeen = false;
            }

            if (alreadySeen && !forceReplay) {
                splash.remove();
                return;
            }

            splash.style.display = 'flex';
            splash.setAttribute('aria-hidden', 'false');
            try {
                sessionStorage.setItem('rapiin_splash_seen', '1');
            } catch (_) {}

            let dismissed = false;
            function dismissSplash() {
                if (dismissed) return;
                dismissed = true;
                splash.classList.add('rapiin-splash-exit');
                setTimeout(function () {
                    if (splash && splash.parentNode) {
                        splash.parentNode.removeChild(splash);
                    }
                }, 480);
            }

            splash.addEventListener('click', dismissSplash);

            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const durationMs = reducedMotion ? 600 : 1950;
            setTimeout(dismissSplash, durationMs);
        })();
    </script>
</div>
