<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace Global') - Global Shipment Visibility & Tracking</title>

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
                        darkBg: '#0A0F20',
                        darkSurface: '#121A34',
                        darkBorder: '#1E294B',
                        darkInk: '#E9EDF8',
                        brandBlue: '#9DB0FF',
                        accentGold: '#E3B95F',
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
            --bg: #0A0F20;
            --bg-0: #0a0d1c;
            --bg-1: #1a2140;
            --bg-2: #0f1630;
            --surface: #121A34;
            --border: #1E294B;
            --ink: #E9EDF8;
            --brand: #9DB0FF;
            --accent: #E3B95F;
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
        html.light #animated-bg { opacity: 0.08 !important; }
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

        /* Responsive navigation rail */
        @media (max-width: 900px) {
            .nav-rail {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 64px;
                flex-direction: row;
                z-index: 50;
                width: 100% !important;
                border-top: 1px solid var(--border);
                border-right: none !important;
                background-color: var(--surface);
            }
            .main-content {
                padding-bottom: 80px;
                margin-left: 0 !important;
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
    </style>
</head>
<body class="flex flex-col min-h-screen selection:bg-brandBlue selection:text-darkBg">

    <!-- Aesthetic Animated Background (Fixed, Non-Interactive) -->
    <div id="animated-bg" data-variant="{{ request()->routeIs('dashboard') ? 'stars' : 'aurora' }}" style="position:fixed;inset:0;z-index:-1;pointer-events:none;overflow:hidden;">
        @if(!request()->routeIs('dashboard'))
        <div class="aurora-blob" style="width:420px;height:420px;background:var(--lavender);top:-10%;left:-5%;animation:auroraFloat1 30s ease-in-out infinite;"></div>
        <div class="aurora-blob" style="width:380px;height:380px;background:var(--teal);bottom:-10%;right:-5%;animation:auroraFloat2 36s ease-in-out infinite;"></div>
        <div class="aurora-blob" style="width:320px;height:320px;background:var(--rose);top:35%;left:55%;opacity:0.20;animation:auroraFloat1 26s ease-in-out infinite reverse;"></div>
        @endif
        <canvas id="bg-stars-canvas" style="position:absolute;inset:0;width:100%;height:100%;opacity:{{ request()->routeIs('dashboard') ? '0.35' : '0.75' }};"></canvas>
    </div>

    <!-- Top Status & Ticker Bar -->
    <header class="border-b border-theme bg-surface/80 backdrop-blur px-4 py-2.5 flex items-center justify-between text-xs sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brandBlue to-accentGold flex items-center justify-center font-bold text-darkBg shadow-md">
                    CT
                </div>
                <div>
                    <span class="heading-font font-bold text-sm text-brandBlue tracking-wide">CargoTrace</span>
                    <span class="text-[10px] text-accentGold font-mono uppercase tracking-widest block -mt-1">Global Visibility</span>
                </div>
            </a>

            <!-- Maritime Strait Status Pill -->
            <div class="hidden lg:flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Malacca Strait: Open & Clear</span>
            </div>
            <div class="hidden xl:flex items-center gap-2 px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Suez / Red Sea: Diversions Active</span>
            </div>
        </div>

        <!-- Right Controls -->
        <div class="flex items-center gap-3">
            <!-- Ctrl+K Command Palette Trigger -->
            <button onclick="toggleCommandPalette()" class="hidden sm:flex items-center gap-2 px-2.5 py-1 rounded-md bg-darkBg/60 border border-theme text-gray-400 hover:text-white transition">
                <span>Search / Action</span>
                <kbd class="px-1.5 py-0.5 rounded bg-darkSurface border border-theme text-[10px] mono-font">Ctrl+K</kbd>
            </button>

            <!-- Language Switcher -->
            <div class="flex items-center border border-theme rounded-md overflow-hidden text-[11px] mono-font">
                <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 {{ app()->getLocale() == 'en' ? 'bg-brandBlue text-darkBg font-bold' : 'text-gray-400 hover:text-white' }}">EN</a>
                <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-1 {{ app()->getLocale() == 'id' ? 'bg-brandBlue text-darkBg font-bold' : 'text-gray-400 hover:text-white' }}">ID</a>
            </div>

            <!-- Animation Toggle -->
            <button id="btn-anim-toggle" onclick="toggleBgAnimation()" class="px-2 py-1 rounded-md border border-theme text-[11px] font-mono text-gray-300 hover:text-white hover:border-brandBlue transition" title="Toggle Background Animation">
                Animasi: Nyala
            </button>

            <!-- Theme Toggle -->
            <button onclick="toggleTheme()" class="p-1.5 rounded-md border border-theme text-gray-400 hover:text-accentGold transition" title="Toggle Dark/Light Mode">
                <svg id="theme-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>

            <!-- Public Demo Launcher -->
            <a href="{{ route('demo.index') }}" target="_blank" class="px-2.5 py-1 rounded-md bg-accentGold text-darkBg font-semibold text-[11px] hover:brightness-110 shadow flex items-center gap-1">
                <span>Interactive Web Demo</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            @auth
            <!-- User Profile & Role -->
            <div class="flex items-center gap-2 pl-2 border-l border-theme">
                <div class="text-right hidden md:block">
                    <div class="font-medium text-xs">{{ Auth::user()->name }}</div>
                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] mono-font uppercase font-bold
                        {{ Auth::user()->role === 'admin' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : (Auth::user()->role === 'operator' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-brandBlue/20 text-brandBlue border border-brandBlue/30') }}">
                        {{ Auth::user()->role }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-1.5 rounded-md hover:bg-rose-500/20 text-gray-400 hover:text-rose-400 transition" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </header>

    <div class="flex flex-1">
        <!-- Left Navigation Rail (Desktop) -->
        <nav class="nav-rail w-60 border-r border-theme bg-surface shrink-0 flex flex-col justify-between p-3">
            <div class="space-y-1">
                <div class="text-[10px] uppercase font-mono tracking-wider text-gray-400 px-3 py-1">Main Visibility</div>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>{{ __('ui.dashboard') }}</span>
                </a>

                <a href="{{ route('map.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('map.index') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Peta 3D Globe</span>
                </a>

                <a href="{{ route('map.leaflet') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('map.leaflet') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4 text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>Peta 2D Satelit (Esri)</span>
                </a>

                <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('shipments.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>{{ __('ui.shipments') }}</span>
                </a>

                <a href="{{ route('calculator.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('calculator.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>{{ __('ui.calculator') }}</span>
                </a>

                <a href="{{ route('news.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('news.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>{{ __('ui.news') }}</span>
                </a>

                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-gray-400 px-3 py-1">Produk &amp; Pesanan</div>

                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>🛍️</span>
                    <span>Katalog Produk Lokal</span>
                </a>

                @auth
                @if(Auth::user()->isCustomer())
                <a href="{{ route('cart.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('cart.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>🛒</span>
                    <span>Keranjang Belanja</span>
                </a>

                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>📋</span>
                    <span>Riwayat Pesanan</span>
                </a>
                @endif
                @endauth

                @auth
                @if(Auth::user()->isStaff())
                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-accentGold px-3 py-1">Panel Operator</div>

                <a href="{{ route('operator.products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('operator.products.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>🏷️</span>
                    <span>Kelola Produk &amp; Stok</span>
                </a>

                <a href="{{ route('operator.orders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('operator.orders.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>💳</span>
                    <span>Kelola Pesanan Ekspor</span>
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-amber-300 px-3 py-1">Administrasi</div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <span>👥</span>
                    <span>Kelola Pengguna &amp; Peran</span>
                </a>
                @endif
                @endauth

                <div class="pt-4 text-[10px] uppercase font-mono tracking-wider text-gray-400 px-3 py-1">Public &amp; Tools</div>

                <a href="{{ route('public.search') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('public.*') ? 'bg-brandBlue/15 text-brandBlue font-semibold' : 'text-gray-300 hover:bg-darkBg/40 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>{{ __('ui.track_public') }}</span>
                </a>

                <a href="{{ route('demo.index') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-accentGold hover:bg-darkBg/40 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Peta Interaktif (Artifact)</span>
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
    <div id="command-palette" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden flex items-start justify-center pt-24">
        <div class="bg-darkSurface border border-theme w-full max-w-lg rounded-xl shadow-2xl p-4 space-y-3">
            <div class="flex items-center gap-2 border-b border-theme pb-2">
                <svg class="w-5 h-5 text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="command-input" type="text" placeholder="Type a reference (CT-2411-...) or navigation..." class="bg-transparent text-sm w-full outline-none text-white placeholder-gray-400">
                <kbd class="text-[10px] mono-font text-gray-400 border border-theme px-1.5 py-0.5 rounded">ESC</kbd>
            </div>
            <div class="text-xs space-y-1">
                <div class="text-gray-400 text-[10px] uppercase font-mono">Quick Links</div>
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-gray-200">📊 Open Dashboard</a>
                <a href="{{ route('shipments.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-gray-200">🚢 View All Shipments</a>
                <a href="{{ route('calculator.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-gray-200">🧮 Freight & Incoterm Calculator</a>
                <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-gray-200">📰 Maritime & Trade News</a>
                <a href="{{ route('demo.index') }}" target="_blank" class="block px-3 py-2 rounded hover:bg-brandBlue/20 text-accentGold">🗺️ Launch SVG World Map Artifact</a>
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
                ctx.clearRect(0, 0, w, h);
                for (const s of stars) {
                    s.a += s.da;
                    if (s.a <= 0.1 || s.a >= 0.9) s.da *= -1;
                    ctx.fillStyle = `rgba(226, 232, 240, ${s.a.toFixed(2)})`;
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
