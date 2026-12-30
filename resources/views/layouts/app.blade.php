<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nst Track') - International Logistics</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind Play CDN for immediate zero-build styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkBg: '#e8f0fe',
                        darkSurface: '#f3f6ff',
                        darkBorder: '#c7d7fe',
                        darkInk: '#1e293b',
                        brandBlue: '#3b82f6',
                        accentGold: '#ec4899',
                        seaBlue: '#12498F',
                        seaDeep: '#082A5C',
                        lightBg: '#D6DCEB',
                        lightSurface: '#E6EAF5',
                        lightInk: '#141F3D',
                    },
                    fontFamily: {
                        heading: ['"Bricolage Grotesque"', 'sans-serif'],
                        sans: ['"IBM Plex Sans"', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --bg: #e8f0fe;
            --bg-0: #dce8ff;
            --bg-1: #fce7f3;
            --bg-2: #f3f6ff;
            --surface: #f3f6ff;
            --border: #c7d7fe;
            --ink: #1e293b;
            --brand: #3b82f6;
            --accent: #ec4899;
            --sea: #12498F;
            --lavender: #a5b4fc;
            --gold: #facc15;
            --teal: #2dd4bf;
            --rose: #f472b6;
            --violet: #818cf8;
            --sky: #38bdf8;
        }

        .grad-text {
            color: var(--lavender);
            background: linear-gradient(90deg, var(--lavender), var(--sky), var(--teal));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .grad-badge-viral {
            background: var(--gold);
            background: linear-gradient(90deg, var(--gold), var(--rose));
            color: #0a0d1c;
        }
        .aurora-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.28;
            will-change: transform;
        }
        @keyframes auroraFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(60px, 40px) scale(1.12); }
        }
        @keyframes auroraFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-50px, -30px) scale(1.08); }
        }
        @media (prefers-reduced-motion: reduce) {
            .aurora-blob { animation: none !important; }
        }

        html.light {
            --bg: #f1f5f9;
            --bg-0: #f1f5f9;
            --bg-1: #f8fafc;
            --bg-2: #e2e8f0;
            --surface: #ffffff;
            --border: #cbd5e1;
            --ink: #0f172a;
            --brand: #0284c7;
            --accent: #b45309;
            --sea: #0369a1;
            color-scheme: light;
        }

        html.light body {
            background-color: #f1f5f9;
            background-image: radial-gradient(circle at 15% 10%, rgba(14, 165, 233, 0.06), transparent 40%), linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            color: #0f172a;
        }
        html.light #animated-bg { opacity: 0.65 !important; }
        html.light .bg-surface,
        html.light .bg-surface\/90,
        html.light .bg-surface\/80 { background-color: #ffffff !important; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); }
        html.light .bg-darkBg,
        html.light .bg-darkBg\/40,
        html.light .bg-darkBg\/50,
        html.light .bg-darkBg\/60,
        html.light .bg-darkBg\/70,
        html.light .bg-darkBg\/90,
        html.light .bg-slate-800 { background-color: #f8fafc !important; }
        html.light .text-white,
        html.light .text-gray-100,
        html.light .text-gray-200,
        html.light .text-slate-200 { color: #0f172a !important; }
        html.light .text-gray-300,
        html.light .text-slate-300 { color: #334155 !important; }
        html.light .text-gray-400,
        html.light .text-gray-500,
        html.light .text-slate-400 { color: #64748b !important; }
        html.light .text-brandBlue { color: #0284c7 !important; }
        html.light .text-cyan-300,
        html.light .text-cyan-400 { color: #0369a1 !important; }
        html.light .text-accentGold,
        html.light .text-amber-300 { color: #b45309 !important; }
        html.light .text-emerald-300,
        html.light .text-emerald-400 { color: #047857 !important; }
        html.light .text-rose-300,
        html.light .text-rose-400 { color: #be123c !important; }
        html.light .bg-brandBlue { background-color: #0284c7 !important; color: #ffffff !important; }
        html.light .bg-brandBlue.text-darkBg { color: #ffffff !important; }
        html.light .border-theme { border-color: #cbd5e1 !important; }
        html.light input,
        html.light select,
        html.light textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        html.light .nav-rail { background-color: #ffffff !important; }

        body {
            background-color: var(--bg-0);
            background-image: linear-gradient(160deg, var(--bg-0), var(--bg-2) 45%, var(--bg-1));
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }

        .heading-font {
            font-family: 'Bricolage Grotesque', sans-serif;
        }

        .mono-font {
            font-family: 'IBM Plex Mono', monospace;
        }

        .bg-surface {
            background-color: var(--surface);
        }

        .border-theme {
            border-color: var(--border);
        }

        /* Responsive navigation rail: Right-side slide-in drawer on mobile */
        @media (max-width: 900px) {
            html, body {
                overflow-x: hidden;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }
            .nav-rail {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                left: auto;
                width: 265px !important;
                max-width: 82vw;
                height: 100dvh;
                flex-direction: column;
                z-index: 60;
                border-left: 1px solid var(--border);
                border-right: none !important;
                background-color: var(--surface);
                transform: translateX(100%);
                transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                box-shadow: -8px 0 28px rgba(0, 0, 0, 0.35);
                padding-bottom: 24px !important;
            }
            .nav-rail.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                padding: 14px 12px 32px 12px !important;
                margin-left: 0 !important;
                min-width: 0;
                width: 100%;
                overflow-x: hidden;
                overflow-y: visible;
                -webkit-overflow-scrolling: touch;
            }
            .main-content .overflow-x-auto {
                -webkit-overflow-scrolling: touch;
            }
            .main-content h1 {
                font-size: 1.35rem !important;
                line-height: 1.3 !important;
            }
            .main-content .rounded-2xl,
            .main-content .rounded-3xl {
                padding: 14px !important;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(10, 15, 32, 0.5);
        }
        ::-webkit-scrollbar-thumb {
            background: #2A365D;
            border-radius: 4px;
        }
        /* Motion Card Entrance & Hover + Galaxy Light/Dark Surfaces */
        @keyframes nstCardEnter {
            from { opacity: 0; transform: translateY(10px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        main .rounded-2xl, main .rounded-xl {
            animation: nstCardEnter 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        main .rounded-2xl:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -8px rgba(59, 130, 246, 0.18), 0 4px 12px -4px rgba(236, 72, 153, 0.14);
        }
        /* Pink & Blue Design System: Soft Blush-Lavender Light & Deep Plum-Violet Dark (No Navy, No Stark White) */
        html.light body {
            background: linear-gradient(135deg, #e5e8fb 0%, #efe4f7 50%, #f9e2ef 100%) !important;
            color: #27324A !important;
        }
        html.light .bg-surface {
            background-color: #f6effa !important;
            border-color: #dfc8ea !important;
            box-shadow: 0 4px 18px rgba(91, 141, 239, 0.08);
        }
        html.light .bg-darkBg,
        html.light .bg-darkBg\/30,
        html.light .bg-darkBg\/40,
        html.light .bg-darkBg\/50,
        html.light .bg-darkBg\/55,
        html.light .bg-darkBg\/60,
        html.light .bg-darkBg\/70,
        html.light .bg-darkBg\/80,
        html.light .bg-darkBg\/90 {
            background-color: #ece0f4 !important;
            color: #27324A !important;
            border-color: #d8c0e6 !important;
        }
        html.light .text-white { color: #27324A !important; }
        html.light .text-gray-300,
        html.light .text-gray-400 { color: #4A5568 !important; }

        /* Keep light-mode pastel accent texts crisp & readable on soft lavender/blush */
        html.light .text-sky-300,
        html.light .text-sky-400 { color: #0369a1 !important; }
        html.light .text-pink-300,
        html.light .text-pink-400 { color: #be185d !important; }
        html.light .text-teal-300,
        html.light .text-teal-400 { color: #0f766e !important; }
        html.light .text-violet-300,
        html.light .text-violet-400 { color: #6d28d9 !important; }
        html.light .text-amber-300,
        html.light .text-amber-400 { color: #b45309 !important; }
        html.light .text-rose-300,
        html.light .text-rose-400 { color: #be123c !important; }
        html.light .text-emerald-300,
        html.light .text-emerald-400 { color: #047857 !important; }

        /* Preserve white text on solid/gradient CTA buttons & dark image overlays in Light Mode */
        html.light [class*="bg-gradient-to-"].text-white,
        html.light [class*="bg-gradient-to-"] .text-white,
        html.light .bg-sky-500.text-white,
        html.light .bg-pink-500.text-white,
        html.light .bg-blue-500.text-white,
        html.light .bg-blue-600.text-white,
        html.light .bg-black\/65 .text-white,
        html.light .bg-black\/70 .text-white,
        html.light .bg-black\/65.text-white,
        html.light .bg-black\/70.text-white {
            color: #ffffff !important;
        }
        html.light .bg-black\/65 .text-pink-300,
        html.light .bg-black\/70 .text-pink-300 { color: #f9a8d4 !important; }
        html.light .bg-black\/65 .text-sky-300,
        html.light .bg-black\/70 .text-sky-300 { color: #7dd3fc !important; }

        html.dark body {
            background: linear-gradient(135deg, #1b1429 0%, #241938 55%, #1d1630 100%) !important;
            color: #F6F7FF !important;
        }
        html.dark .bg-surface {
            background-color: #2a1f40 !important;
            border-color: #423363 !important;
        }
        html.dark .bg-darkBg,
        html.dark .bg-darkBg\/30,
        html.dark .bg-darkBg\/40,
        html.dark .bg-darkBg\/50,
        html.dark .bg-darkBg\/55,
        html.dark .bg-darkBg\/60,
        html.dark .bg-darkBg\/70,
        html.dark .bg-darkBg\/80,
        html.dark .bg-darkBg\/90 {
            background-color: #211833 !important;
            color: #F6F7FF !important;
            border-color: #423363 !important;
        }
        html.dark select option {
            background-color: #211833;
            color: #F6F7FF;
        }
        @media (prefers-reduced-motion: reduce) {
            main .rounded-2xl, main .rounded-xl { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen selection:bg-brandBlue selection:text-darkBg">

    <!-- Sea & Air Soft Pink-Blue Horizon Background (Always On, Non-Interactive) -->
    <div id="animated-bg" data-variant="space-ocean" style="position:fixed;inset:0;z-index:-1;pointer-events:none;overflow:hidden;">
        <div class="aurora-blob" style="width:440px;height:440px;top:-90px;left:-70px;background:radial-gradient(circle,rgba(244,114,182,0.38),transparent 70%);animation:auroraFloat1 16s ease-in-out infinite;"></div>
        <div class="aurora-blob" style="width:480px;height:480px;bottom:-110px;right:-80px;background:radial-gradient(circle,rgba(56,189,248,0.36),transparent 70%);animation:auroraFloat2 20s ease-in-out infinite;"></div>
        <!-- Air Plane 1 & 2 -->
        <div style="position:absolute;top:13%;left:-10%;opacity:0.42;animation:airDrift 28s linear infinite;">
            <svg width="38" height="38" viewBox="0 0 24 24" fill="none">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" fill="#f472b6" transform="rotate(90 12 12)"/>
            </svg>
        </div>
        <div style="position:absolute;top:26%;left:-14%;opacity:0.28;animation:airDrift 40s linear infinite 9s;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" fill="#38bdf8" transform="rotate(90 12 12)"/>
            </svg>
        </div>
        <!-- Animated Layered Sea Waves -->
        <div style="position:absolute;bottom:0;left:0;width:200%;height:125px;opacity:0.36;animation:waveSlide 18s linear infinite;">
            <svg viewBox="0 0 1440 160" preserveAspectRatio="none" style="width:100%;height:100%;">
                <path d="M0,96 C240,140 480,50 720,96 C960,142 1200,56 1440,96 L1440,160 L0,160 Z" fill="rgba(56,189,248,0.42)"/>
                <path d="M0,118 C320,76 640,152 960,112 C1180,86 1320,118 1440,124 L1440,160 L0,160 Z" fill="rgba(244,114,182,0.34)"/>
            </svg>
        </div>
        <canvas id="bg-stars-canvas" style="position:absolute;inset:0;width:100%;height:100%;opacity:{{ request()->routeIs('dashboard') ? '0.35' : '0.48' }};"></canvas>
    </div>
    <style>
        @keyframes airDrift {
            0% { transform: translateX(0) translateY(0); }
            50% { transform: translateX(58vw) translateY(-14px); }
            100% { transform: translateX(120vw) translateY(6px); }
        }
        @keyframes waveSlide {
            0% { transform: translateX(0); }
            50% { transform: translateX(-25%); }
            100% { transform: translateX(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            #animated-bg div { animation: none !important; }
        }
    </style>

    <!-- Top Status & Ticker Bar -->
    <header class="border-b border-theme bg-surface/80 backdrop-blur px-3 sm:px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sticky top-0 z-40">
        <!-- Mobile Top Row: Keluar (Left), Nst Track (Center/Top), Menu (Right) | Desktop: Left Brand -->
        <div class="flex items-center justify-between w-full sm:w-auto gap-3">
            @auth
            <form action="{{ route('logout') }}" method="POST" class="sm:hidden">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-500/30 bg-rose-500/15 text-rose-300 text-xs font-semibold" title="Keluar">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
            @endauth

            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/logo.svg') }}" alt="Nst Track Logo" class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl shadow-md">
                <div>
                    <span class="heading-font font-bold text-sm bg-gradient-to-r from-sky-400 to-pink-400 bg-clip-text text-transparent tracking-wide">Nst Track</span>
                    <span class="text-[10px] text-pink-400 font-mono uppercase tracking-widest block -mt-1">International Logistics</span>
                </div>
            </a>

            <button type="button" onclick="toggleMobileNav()" class="lg:hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold text-xs shadow">
                <span>☰</span>
                <span>Menu</span>
            </button>

            <!-- Maritime Strait Status Pill -->
            <div class="hidden lg:flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Malacca Strait: Open &amp; Clear</span>
            </div>
            <div class="hidden xl:flex items-center gap-2 px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Suez / Red Sea: Diversions Active</span>
            </div>
        </div>

        <!-- Right Controls (Desktop: right side; Mobile: compact scrollable row below brand) -->
        <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto sm:overflow-visible pb-0.5 sm:pb-0">
            <!-- Ctrl+K Command Palette Trigger -->
            <button onclick="toggleCommandPalette()" class="hidden sm:flex items-center gap-2 px-2.5 py-1 rounded-md bg-darkBg/60 border border-theme text-gray-400 hover:text-white transition">
                <span>Search / Action</span>
                <kbd class="px-1.5 py-0.5 rounded bg-surface border border-theme text-[10px] mono-font">Ctrl+K</kbd>
            </button>

            <!-- World Language Switcher -->
            @include('partials.world-language-switcher')

            <!-- Theme Toggle -->
            <button onclick="toggleTheme()" class="p-1.5 rounded-md border border-theme text-gray-400 hover:text-accentGold transition" title="Toggle Dark/Light Mode">
                <svg id="theme-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>

            @auth
            @php
                $unreadNotifs = \App\Models\UserNotification::where('user_id', Auth::id())->where('is_read', false)->count();
            @endphp
            <a href="{{ route('notifications.index') }}" class="relative p-1.5 rounded-md border border-theme text-gray-300 hover:text-white transition" title="Notifikasi">
                <span>🔔</span>
                @if($unreadNotifs > 0)
                <span class="absolute -top-1.5 -right-1.5 px-1.5 py-0.2 rounded-full bg-pink-500 text-white text-[9px] font-mono font-bold">{{ $unreadNotifs }}</span>
                @endif
            </a>
            <!-- User Profile & Role -->
            <div class="flex items-center gap-2 pl-2 border-l border-theme">
                <div class="text-right hidden md:block">
                    <div class="font-medium text-xs">{{ Auth::user()->name }}</div>
                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] mono-font uppercase font-bold
                        {{ Auth::user()->role === 'admin' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : (Auth::user()->role === 'operator' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-brandBlue/20 text-brandBlue border border-brandBlue/30') }}">
                        {{ Auth::user()->role }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="p-1.5 rounded-md hover:bg-rose-500/20 text-gray-400 hover:text-rose-400 transition" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
            @else
            <div class="flex items-center gap-2 pl-2 border-l border-theme">
                <a href="{{ route('login') }}" class="px-2.5 py-1 rounded-md border border-theme text-gray-200 hover:text-white transition">Masuk</a>
                <a href="{{ route('register') }}" class="px-3 py-1 rounded-md bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold shadow hover:opacity-90 transition">Daftar</a>
            </div>
            @endauth
        </div>
    </header>

    <!-- Mobile Drawer Backdrop -->
    <div id="mobile-nav-backdrop" onclick="toggleMobileNav()" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden"></div>
    <script>
        function toggleMobileNav() {
            const nav = document.querySelector('.nav-rail');
            const bd = document.getElementById('mobile-nav-backdrop');
            if (!nav) return;
            const isOpen = nav.classList.toggle('mobile-open');
            if (bd) bd.classList.toggle('hidden', !isOpen);
        }
    </script>

    <div class="flex flex-1">
        <!-- Left Navigation Rail (Desktop) -->
        <nav class="nav-rail w-60 border-r border-theme bg-surface shrink-0 flex flex-col justify-between p-3">
            <div class="space-y-1">
                <div class="text-[10px] uppercase font-mono tracking-wider text-gray-400 px-3 py-1">Main Visibility</div>

                @auth
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>{{ __('ui.dashboard') }}</span>
                </a>
                @else
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </a>
                @endauth

                <a href="{{ route('news.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('news.*') ? 'bg-pink-500/20 text-pink-300 font-semibold border border-pink-400/30' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>Berita &amp; Viral</span>
                    </span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-mono font-bold bg-gradient-to-r from-pink-500 to-sky-500 text-white">LIVE</span>
                </a>

                <a href="{{ route('map.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('map.index') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Peta 3D Globe</span>
                </a>

                <a href="{{ route('map.leaflet') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('map.leaflet') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4 text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>Peta 2D</span>
                </a>

                @auth
                <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('shipments.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>{{ __('ui.shipments') }}</span>
                </a>

                <a href="{{ route('calculator.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('calculator.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Tarif &amp; Mata Uang</span>
                </a>
                @endauth

                @auth
                @if(Auth::user()->isStaff())
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('reports.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Performance &amp; Cargo</span>
                </a>
                @endif
                @endauth

                @auth
                @if(auth()->user()->isAdmin())
                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-amber-300 px-3 py-1">Administrasi</div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>👥</span>
                    <span>Kelola Pengguna &amp; Peran</span>
                </a>
                <a href="{{ route('admin.master-data') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.master-data') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>🏢</span>
                    <span>Carrier &amp; Lokasi</span>
                </a>
                <a href="{{ route('admin.audit-logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.audit-logs') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>📜</span>
                    <span>Audit Log Sistem</span>
                </a>
                @endif
                @endauth

                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-gray-400 px-3 py-1">Public &amp; Tools</div>

                <a href="{{ route('public.search') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('public.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>{{ __('ui.track_public') }}</span>
                </a>
            </div>

            <!-- System Info -->
            <div class="p-3 rounded-lg bg-darkBg/60 border border-theme text-xs space-y-1">
                <div class="flex justify-between text-gray-400">
                    <span>Threshold:</span>
                    <span class="mono-font text-brandBlue">Scenario B (18h)</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>Engine:</span>
                    <span class="mono-font text-emerald-400">Laravel 12.73</span>
                </div>
                <div class="text-[10px] text-gray-400 pt-1 border-t border-theme/40 leading-relaxed">
                    CargoTrace Global Platform
                </div>
            </div>
        </nav>

        <!-- Main Content View -->
        <main class="main-content flex-1 p-4 md:p-6 lg:p-8 overflow-y-auto">
            @if(session('success'))
            <div class="mb-5 p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white">&times;</button>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Quick Command Palette Modal (Ctrl+K) -->
    <div id="command-palette" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden flex items-start justify-center pt-24 px-4">
        <div class="bg-surface border border-theme w-full max-w-lg rounded-xl shadow-2xl p-4 space-y-3">
            <div class="flex items-center gap-2 border-b border-theme pb-2">
                <svg class="w-5 h-5 text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="command-input" type="text" placeholder="Type a reference (CT-2411-...) or navigation..." class="bg-transparent text-sm w-full outline-none text-white placeholder-gray-400">
                <kbd class="text-[10px] mono-font text-gray-400 border border-theme px-1.5 py-0.5 rounded">ESC</kbd>
            </div>
            <div class="text-xs space-y-1">
                <div class="text-gray-400 text-[10px] uppercase font-mono">Quick Links</div>
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-white">📊 Open Dashboard</a>
                <a href="{{ route('shipments.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-white">🚢 View All Shipments</a>
                <a href="{{ route('calculator.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-white">🧮 Freight &amp; Incoterm Calculator</a>
                <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-white">📰 Berita &amp; Viral</a>
                <a href="{{ route('map.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-pink-400 font-semibold">🌐 Buka Peta 3D Globe &amp; Rute</a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Dark/Light Theme Switcher
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                html.classList.add('light');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.remove('light');
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            window.dispatchEvent(new CustomEvent('cargotrace:theme-changed'));
        }

        // Apply saved theme
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }

        // Command Palette Toggle
        function toggleCommandPalette() {
            const el = document.getElementById('command-palette');
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                document.getElementById('command-input').focus();
            } else {
                el.classList.add('hidden');
            }
        }

        window.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                toggleCommandPalette();
            }
            if (e.key === 'Escape') {
                document.getElementById('command-palette').classList.add('hidden');
            }
        });
    </script>
    <script>
    (() => {
        const ANIM_KEY = 'cargotrace_bg_anim';
        const bgEl = document.getElementById('animated-bg');
        const btn = document.getElementById('btn-anim-toggle');
        const canvas = document.getElementById('bg-stars-canvas');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let animOn = true;
        try {
            const saved = localStorage.getItem(ANIM_KEY);
            if (saved === 'off') animOn = false;
        } catch (e) {}
        if (reduceMotion) animOn = false;

        function updateAnimUI() {
            if (bgEl) bgEl.style.display = animOn ? 'block' : 'none';
            if (btn) btn.textContent = animOn ? 'Animasi: Nyala' : 'Animasi: Mati';
        }
        window.toggleBgAnimation = function () {
            animOn = !animOn;
            try { localStorage.setItem(ANIM_KEY, animOn ? 'on' : 'off'); } catch (e) {}
            updateAnimUI();
        };
        updateAnimUI();

        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let stars = [];
        let rafId = null;

        function resize() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const w = window.innerWidth;
            const h = window.innerHeight;
            canvas.width = w * dpr;
            canvas.height = h * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            const count = w < 640 ? 90 : 150;
            stars = Array.from({ length: count }, () => ({
                x: Math.random() * w,
                y: Math.random() * h,
                r: 0.6 + Math.random() * 1.2,
                a: Math.random(),
                da: (0.004 + Math.random() * 0.008) * (Math.random() < 0.5 ? 1 : -1)
            }));
        }

        function draw() {
            if (animOn && !document.hidden) {
                const w = window.innerWidth;
                const h = window.innerHeight;
                const isLight = document.documentElement.classList.contains('light');
                ctx.clearRect(0, 0, w, h);
                for (let i = 0; i < stars.length; i++) {
                    const s = stars[i];
                    s.a += s.da;
                    if (s.a <= 0.1 || s.a >= 0.9) s.da *= -1;
                    ctx.fillStyle = isLight
                        ? (i % 2 === 0 ? `rgba(91, 141, 239, ${(s.a * 0.55).toFixed(2)})` : `rgba(236, 72, 153, ${(s.a * 0.48).toFixed(2)})`)
                        : `rgba(226, 232, 240, ${s.a.toFixed(2)})`;
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
            rafId = requestAnimationFrame(draw);
        }

        window.addEventListener('resize', resize);
        resize();
        if (!reduceMotion) rafId = requestAnimationFrame(draw);
    })();
    </script>
    @stack('scripts')
</body>
</html>
