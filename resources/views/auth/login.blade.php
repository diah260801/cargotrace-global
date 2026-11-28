<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace Global &bull; Indonesian Export Visibility Portal & Sign In</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind Play CDN -->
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
        body {
            background-color: #0A0F20;
            color: #E9EDF8;
            font-family: 'IBM Plex Sans', sans-serif;
            overflow-x: hidden;
        }
        .heading-font { font-family: 'Bricolage Grotesque', sans-serif; }
        .mono-font { font-family: 'IBM Plex Mono', monospace; }
        
        .glow-sphere {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }

        .fade-in {
            animation: fadeIn 0.4s ease-in-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-brandBlue selection:text-darkBg relative bg-[#0A0F20]">

    <!-- Decorative Atmosphere Glows -->
    <div class="glow-sphere w-[550px] h-[550px] bg-brandBlue/10 -top-28 -left-28"></div>
    <div class="glow-sphere w-[650px] h-[650px] bg-accentGold/10 -bottom-36 -right-36"></div>

    <!-- Top Minimal Navigation Header -->
    <header class="relative z-30 border-b border-darkBorder/60 bg-darkSurface/50 backdrop-blur-md px-4 sm:px-6 py-3.5 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brandBlue to-accentGold flex items-center justify-center font-bold text-darkBg shadow-lg">
                CT
            </div>
            <div>
                <span class="heading-font font-bold text-base text-brandBlue tracking-wide">CargoTrace</span>
                <span class="text-[9px] text-accentGold font-mono uppercase tracking-widest block -mt-1">Global Visibility</span>
            </div>
        </a>

        <!-- Interactive View Switcher Tabs (Showcase vs Login) -->
        <div class="inline-flex rounded-xl border border-darkBorder bg-darkBg/90 p-1 font-mono text-xs shadow-inner">
            <button type="button" id="tab-btn-showcase" onclick="switchView('showcase')" class="px-3 sm:px-4 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold transition flex items-center gap-1.5">
                <span>🌟</span>
                <span class="hidden sm:inline">Pratinjau &</span> <span>Visual Proyek</span>
            </button>
            <button type="button" id="tab-btn-login" onclick="switchView('login')" class="px-3 sm:px-4 py-1.5 rounded-lg text-gray-300 hover:text-white transition flex items-center gap-1.5">
                <span>🔐</span>
                <span>Masuk Akun</span>
            </button>
        </div>

        <!-- Right Quick Navigation Links -->
        <div class="hidden md:flex items-center gap-3 text-xs font-mono">
            <a href="/" class="text-gray-300 hover:text-white transition flex items-center gap-1">
                <span>Beranda</span>
            </a>
            <span class="text-gray-600">&bull;</span>
            <a href="{{ route('map.index') }}" class="text-accentGold hover:text-white transition flex items-center gap-1">
                <span>🌐 Peta 3D Globe</span>
            </a>
            <span class="text-gray-600">&bull;</span>
            <a href="{{ route('public.search') }}" class="text-brandBlue hover:text-white transition flex items-center gap-1">
                <span>📦 Lacak Cepat</span>
            </a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-6xl">

            <!-- ========================================================================= -->
            <!-- VIEW 1: MODERN PROJECT SHOWCASE & VISUAL WELCOME SCREEN (DEFAULT VIEW)    -->
            <!-- ========================================================================= -->
            <div id="view-showcase" class="space-y-6 fade-in">
                
                <!-- Hero Visual Banner Card -->
                <div class="rounded-3xl border border-darkBorder bg-darkSurface/60 backdrop-blur-xl p-6 sm:p-10 shadow-2xl relative overflow-hidden group">
                    <!-- Background Visual Image -->
                    <div class="absolute inset-0 z-0">
                        <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80" alt="Ocean Cargo Ship Container Vessel" class="w-full h-full object-cover object-center opacity-30 filter saturate-150 transition-transform duration-1000 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/80 to-transparent"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-darkBg/95 via-darkBg/60 to-transparent"></div>
                    </div>

                    <!-- Content over image -->
                    <div class="relative z-10 max-w-3xl space-y-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-3 py-1 rounded-full text-[10px] mono-font uppercase font-bold bg-accentGold/20 text-accentGold border border-accentGold/40 flex items-center gap-1.5 shadow">
                                <span class="w-2 h-2 rounded-full bg-accentGold animate-ping"></span>
                                <span>PLATFORM PELACAKAN EKSPOR INDONESIA</span>
                            </span>
                            <span class="text-xs text-gray-400 font-mono">Standar Enterprise Flexport &bull; UAS Web Programming 2</span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold heading-font text-white leading-tight">
                            Pusat Komando & Intelijen Rute Pelayaran Ekspor Nusantara.
                        </h1>

                        <p class="text-sm sm:text-base text-gray-300 leading-relaxed font-light">
                            Selamat datang di <strong>CargoTrace Global</strong>. Platform modern untuk melacak kontainer komoditas ekspor Indonesia (Kopi Gayo, Furnitur Jati SVLK, Biji Kakao, Rempah, Batik) secara real-time melintasi perairan Selat Malaka, Terusan Suez, Bab-el-Mandeb, dan rute penerbangan kargo ke pelabuhan dunia.
                        </p>

                        <!-- Primary CTA Buttons -->
                        <div class="pt-2 flex flex-wrap items-center gap-3 font-mono text-xs">
                            <button type="button" onclick="switchView('login')" class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-accentGold to-amber-500 text-darkBg font-bold text-xs uppercase tracking-wider hover:brightness-110 shadow-xl shadow-accentGold/20 flex items-center gap-2 transition transform hover:-translate-y-0.5">
                                <span>🔐 Masuk ke Portal Operasional</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>

                            <a href="{{ route('map.index') }}" class="px-5 py-3.5 rounded-xl bg-darkSurface/90 border border-darkBorder hover:border-brandBlue text-white font-medium flex items-center gap-2 transition shadow-md">
                                <span>🌐 Buka Peta 3D Globe</span>
                            </a>

                            <a href="{{ route('map.leaflet') }}" class="px-5 py-3.5 rounded-xl bg-darkSurface/90 border border-darkBorder hover:border-accentGold text-gray-200 font-medium flex items-center gap-2 transition shadow-md">
                                <span>🗺️ Peta Satelit 2D</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4 Project Visual Feature Showcase Cards (With Thematic Imagery) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <!-- Feature 1: Ocean Freight Navigation -->
                    <div class="rounded-2xl border border-darkBorder bg-darkSurface/80 p-4 shadow-xl space-y-3 relative overflow-hidden group hover:border-brandBlue/60 transition">
                        <div class="h-28 rounded-xl overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80" alt="Harbor Container Port Tanjung Priok" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-darkSurface via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-darkBg/90 text-brandBlue border border-brandBlue/30">
                                🚢 PELAYARAN LAUT
                            </span>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-white heading-font">Pelabuhan Muat Nusantara</h3>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                Tanjung Priok (Jakarta), Belawan (Medan), Tanjung Perak (Surabaya), Makassar, dan Bitung terhubung ke jalur pelayaran resmi dunia.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2: Air Cargo Corridors -->
                    <div class="rounded-2xl border border-darkBorder bg-darkSurface/80 p-4 shadow-xl space-y-3 relative overflow-hidden group hover:border-sky-500/60 transition">
                        <div class="h-28 rounded-xl overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=600&q=80" alt="Cargo Aircraft Aviation" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-darkSurface via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-darkBg/90 text-sky-400 border border-sky-400/30">
                                ✈️ KARGO DIRGANTARA
                            </span>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-white heading-font">Penerbangan Great-Circle</h3>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                Pengiriman kilat hasil laut segar, anggrek, dan buah tropis ke Tokyo Narita, Dubai Al Maktoum, dan Frankfurt via rute melengkung bumi.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 3: World Globe & Satellite Tiles -->
                    <div class="rounded-2xl border border-darkBorder bg-darkSurface/80 p-4 shadow-xl space-y-3 relative overflow-hidden group hover:border-accentGold/60 transition">
                        <div class="h-28 rounded-xl overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=600&q=80" alt="World Navigation Map" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-darkSurface via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-darkBg/90 text-accentGold border border-accentGold/30">
                                🌐 PETA BOLA DUNIA 3D
                            </span>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-white heading-font">MapLibre Globe 3D & Esri</h3>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                Proyeksi bola bumi 3D interaktif dengan atmosfer, ubin satelit NASA/Esri asli, arah haluan kapal dinamis, dan cuaca Open-Meteo.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 4: Indonesian Export Commodities -->
                    <div class="rounded-2xl border border-darkBorder bg-darkSurface/80 p-4 shadow-xl space-y-3 relative overflow-hidden group hover:border-emerald-500/60 transition">
                        <div class="h-28 rounded-xl overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80" alt="Indonesian Coffee & Commodity Export" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-darkSurface via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-darkBg/90 text-emerald-400 border border-emerald-400/30">
                                📦 KOMODITAS NUSANTARA
                            </span>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-white heading-font">Dokumen & Pabean Resmi</h3>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                Dilengkapi dokumen PEB BC 3.0, sertifikat karantina tumbuhan Barantan, SVLK V-Legal furnitur jati, dan checklist bea cukai per negara.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Live World Clocks & Straits Radar Strip -->
                <div class="p-4 rounded-2xl border border-darkBorder bg-darkSurface/60 backdrop-blur-md grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    
                    <!-- World Clocks (7 Cols) -->
                    <div class="md:col-span-7 space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-mono text-gray-400">
                            <span class="font-bold text-white flex items-center gap-1.5">
                                <span>🌐 Jam Real-Time Pelabuhan Ekspor Utama:</span>
                            </span>
                            <span class="text-emerald-400 font-bold flex items-center gap-1 text-[10px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Sinkron Setiap Detik
                            </span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-mono">
                            <div class="p-2 rounded-xl bg-darkBg/80 border border-darkBorder">
                                <div class="text-[10px] text-gray-400">🇮🇩 Jakarta (WIB)</div>
                                <div id="pre-clock-jkt" class="font-bold text-brandBlue text-sm">--:--:--</div>
                            </div>
                            <div class="p-2 rounded-xl bg-darkBg/80 border border-darkBorder">
                                <div class="text-[10px] text-gray-400">🇳🇱 Rotterdam (CET)</div>
                                <div id="pre-clock-rtm" class="font-bold text-white text-sm">--:--:--</div>
                            </div>
                            <div class="p-2 rounded-xl bg-darkBg/80 border border-darkBorder">
                                <div class="text-[10px] text-gray-400">🇯🇵 Tokyo (JST)</div>
                                <div id="pre-clock-tyo" class="font-bold text-white text-sm">--:--:--</div>
                            </div>
                            <div class="p-2 rounded-xl bg-darkBg/80 border border-darkBorder">
                                <div class="text-[10px] text-gray-400">🇦🇪 Dubai (GST)</div>
                                <div id="pre-clock-dxb" class="font-bold text-accentGold text-sm">--:--:--</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Track Without Login (5 Cols) -->
                    <div class="md:col-span-5 p-3 rounded-xl bg-darkBg/80 border border-darkBorder space-y-1.5">
                        <div class="text-[11px] font-mono text-gray-300 flex items-center justify-between">
                            <span class="font-bold text-white">📦 Lacak Publik Tanpa Login</span>
                            <span class="text-[9px] text-accentGold">Demo Instan</span>
                        </div>
                        <form action="{{ route('public.search') }}" method="GET" class="flex gap-2">
                            <input type="text" name="token" placeholder="Nomor EXP-2026-001..." class="flex-1 px-3 py-1.5 rounded-lg bg-darkSurface border border-darkBorder text-xs text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue font-mono">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-accentGold text-darkBg font-bold text-xs hover:brightness-110 transition whitespace-nowrap">
                                Lacak
                            </button>
                        </form>
                        <div class="text-[10px] font-mono text-gray-400 truncate">
                            Contoh: <a href="/track/EXP-2026-001" class="text-brandBlue hover:underline">EXP-2026-001 (Rotterdam)</a> &bull; <a href="/track/EXP-2026-005" class="text-brandBlue hover:underline">EXP-2026-005 (Dubai)</a>
                        </div>
                    </div>

                </div>

            </div>

            <!-- ========================================================================= -->
            <!-- VIEW 2: GLASSMORPHIC SIGN-IN PORTAL & EXAMINER DEMO ACCOUNTS              -->
            <!-- ========================================================================= -->
            <div id="view-login" class="hidden fade-in">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    
                    <!-- Left Side: Visual Summary with Return Button (5 Cols) -->
                    <div class="lg:col-span-5 rounded-3xl border border-darkBorder bg-darkSurface/60 backdrop-blur-xl p-6 sm:p-8 flex flex-col justify-between shadow-2xl relative overflow-hidden">
                        <!-- Background image -->
                        <div class="absolute inset-0 z-0">
                            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80" alt="Port Logistics" class="w-full h-full object-cover opacity-20 filter saturate-150">
                            <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/90 to-transparent"></div>
                        </div>

                        <div class="relative z-10 space-y-4">
                            <button type="button" onclick="switchView('showcase')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-darkBg/80 border border-darkBorder text-xs text-gray-300 hover:text-white transition font-mono">
                                <span>&larr;</span>
                                <span>Kembali ke Pratinjau Visual</span>
                            </button>

                            <div class="pt-2">
                                <span class="px-2.5 py-0.5 rounded text-[10px] mono-font uppercase font-bold bg-brandBlue/20 text-brandBlue border border-brandBlue/40">
                                    AUTHENTICATION GATEWAY
                                </span>
                                <h2 class="text-2xl font-bold heading-font text-white mt-2">
                                    Pusat Masuk Operasional CargoTrace
                                </h2>
                                <p class="text-xs text-gray-300 mt-2 leading-relaxed">
                                    Silakan gunakan kredensial akun Anda, atau pilih salah satu tombol peran uji coba di sebelah kanan untuk simulasi penilaian penguji UAS tanpa perlu mengetik manual.
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-darkBg/70 border border-darkBorder space-y-2 text-xs font-mono">
                                <div class="text-accentGold font-bold text-[11px]">Sistem Keamanan Terintegrasi:</div>
                                <ul class="text-gray-400 space-y-1 text-[11px] list-disc list-inside">
                                    <li>Sanctum Stateful Web Session</li>
                                    <li>Rate Limiting 5x gagal / 60 detik</li>
                                    <li>Role-Based Access Control (RBAC)</li>
                                    <li>CSRF Protection & Token Security</li>
                                </ul>
                            </div>
                        </div>

                        <div class="relative z-10 pt-4 border-t border-darkBorder/60 text-[11px] font-mono text-gray-400 flex items-center justify-between">
                            <span>Status Server: <strong class="text-emerald-400">Online</strong></span>
                            <a href="{{ route('map.index') }}" class="text-accentGold hover:underline">Buka Peta 3D &rarr;</a>
                        </div>
                    </div>

                    <!-- Right Side: The Sign-In Form (7 Cols) -->
                    <div class="lg:col-span-7 bg-darkSurface/90 backdrop-blur-2xl border border-darkBorder rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-2xl space-y-6">
                        
                        <!-- Form Header -->
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <h1 class="text-2xl font-bold heading-font text-white">Masuk ke Akun Anda</h1>
                                <span class="text-[10px] font-mono uppercase px-2.5 py-1 rounded-full bg-brandBlue/15 text-brandBlue font-bold border border-brandBlue/30">
                                    PORTAL LOGIN
                                </span>
                            </div>
                            <p class="text-xs text-gray-400">
                                Masukkan email dan kata sandi Anda untuk mengakses dashboard komando.
                            </p>
                        </div>

                        <!-- Flash Error Messages -->
                        @if($errors->any())
                        <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2">
                            <span>⚠️</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                        @endif

                        <!-- The Actual POST /login Form -->
                        <form action="{{ route('login') }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label class="block text-[11px] font-mono uppercase text-gray-400 mb-1">Alamat Email Pengguna</label>
                                <div class="relative">
                                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@cargotrace.test') }}" required class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-darkBg border border-darkBorder text-white text-xs font-mono focus:outline-none focus:border-brandBlue transition">
                                    <svg class="w-4 h-4 text-gray-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-mono uppercase text-gray-400 mb-1">Kata Sandi (Password)</label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" value="password" required class="w-full pl-9 pr-10 py-2.5 rounded-xl bg-darkBg border border-darkBorder text-white text-xs font-mono focus:outline-none focus:border-brandBlue transition">
                                    <svg class="w-4 h-4 text-gray-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-2.5 text-gray-400 hover:text-white" title="Lihat/Sembunyikan password">
                                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-gray-400 font-mono">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="remember" class="rounded bg-darkBg border-darkBorder text-brandBlue focus:ring-0">
                                    <span>Ingat sesi login saya</span>
                                </label>
                                <a href="{{ route('public.search') }}" class="text-brandBlue hover:underline">Lacak Publik &rarr;</a>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-brandBlue to-sky-400 text-darkBg font-bold text-xs uppercase tracking-wider font-mono hover:brightness-110 shadow-lg shadow-brandBlue/20 transition flex items-center justify-center gap-2">
                                <span>Masuk ke Pusat Komando</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>

                        <!-- 1-Click Role Switcher Demo Buttons for Examiners / Lecturers -->
                        <div class="pt-4 border-t border-darkBorder space-y-2">
                            <div class="flex items-center justify-between text-[11px] font-mono">
                                <span class="text-accentGold font-bold flex items-center gap-1.5">
                                    <span>⚡ 1-Click Akun Simulasi Penguji UAS:</span>
                                </span>
                                <span class="text-gray-400 text-[10px]">Klik untuk isi otomatis</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-[11px] font-mono">
                                <!-- Admin -->
                                <button type="button" onclick="fillLogin('admin@cargotrace.test', 'Admin')" class="p-2.5 rounded-xl bg-darkBg/80 border border-rose-500/30 hover:border-rose-500 text-left transition group">
                                    <div class="font-bold text-rose-300 flex items-center gap-1 group-hover:text-rose-200">
                                        <span>👑 Admin Sistem</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 mt-0.5 truncate">Hak akses penuh & audit log</div>
                                </button>

                                <!-- Maritime Operator -->
                                <button type="button" onclick="fillLogin('operator1@cargotrace.test', 'Operator')" class="p-2.5 rounded-xl bg-darkBg/80 border border-amber-500/30 hover:border-amber-500 text-left transition group">
                                    <div class="font-bold text-amber-300 flex items-center gap-1 group-hover:text-amber-200">
                                        <span>🚢 Ops Maritim</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 mt-0.5 truncate">Tj. Priok & armada laut</div>
                                </button>

                                <!-- Air Cargo Operator -->
                                <button type="button" onclick="fillLogin('operator2@cargotrace.test', 'Operator')" class="p-2.5 rounded-xl bg-darkBg/80 border border-sky-500/30 hover:border-sky-500 text-left transition group">
                                    <div class="font-bold text-sky-300 flex items-center gap-1 group-hover:text-sky-200">
                                        <span>✈️ Ops Dirgantara</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 mt-0.5 truncate">Soetta & penerbangan kargo</div>
                                </button>

                                <!-- Exporter Customer -->
                                <button type="button" onclick="fillLogin('exporter@nusantara.id', 'Exporter')" class="p-2.5 rounded-xl bg-darkBg/80 border border-brandBlue/30 hover:border-brandBlue text-left transition group">
                                    <div class="font-bold text-brandBlue flex items-center gap-1 group-hover:text-white">
                                        <span>🏢 Eksportir Kopi</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 mt-0.5 truncate">Pelacakan konsinyasi Gayo</div>
                                </button>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Bottom Status Bar -->
    <footer class="relative z-30 border-t border-darkBorder/60 bg-darkSurface/50 backdrop-blur-md px-6 py-2.5 text-center text-[11px] font-mono text-gray-400">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} CargoTrace Global. Sistem Intelijen Rute Pelayaran Ekspor Indonesia.</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('calculator.index') }}" class="hover:text-white transition">Kalkulator Freight</a>
                <span>&bull;</span>
                <a href="{{ route('news.index') }}" class="hover:text-white transition">Berita Maritim</a>
                <span>&bull;</span>
                <a href="{{ route('map.leaflet') }}" class="text-accentGold hover:underline">Peta Satelit 2D</a>
            </div>
        </div>
    </footer>

    <!-- Interactive Scripts -->
    <script>
        // 1. Dual-View Mode Switcher (Showcase vs Login)
        function switchView(viewName) {
            const vShowcase = document.getElementById('view-showcase');
            const vLogin = document.getElementById('view-login');
            const btnShowcase = document.getElementById('tab-btn-showcase');
            const btnLogin = document.getElementById('tab-btn-login');

            if (viewName === 'login') {
                vShowcase.classList.add('hidden');
                vLogin.classList.remove('hidden');

                btnLogin.className = 'px-3 sm:px-4 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold transition flex items-center gap-1.5';
                btnShowcase.className = 'px-3 sm:px-4 py-1.5 rounded-lg text-gray-300 hover:text-white transition flex items-center gap-1.5';
                
                // Focus on email input
                setTimeout(() => {
                    const em = document.getElementById('email');
                    if (em) em.focus();
                }, 100);
            } else {
                vLogin.classList.add('hidden');
                vShowcase.classList.remove('hidden');

                btnShowcase.className = 'px-3 sm:px-4 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold transition flex items-center gap-1.5';
                btnLogin.className = 'px-3 sm:px-4 py-1.5 rounded-lg text-gray-300 hover:text-white transition flex items-center gap-1.5';
            }
        }

        // Initialize view based on URL parameter or validation error
        window.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
            
            if (hasErrors || urlParams.get('action') === 'login') {
                switchView('login');
            } else {
                switchView('showcase');
            }
        });

        // 2. Real-Time World Clocks
        function updatePreLoginClocks() {
            const now = new Date();
            const fmt = (tz) => new Intl.DateTimeFormat('en-GB', {
                timeZone: tz,
                hour: '2-digit', minute: '2-digit', second: '2-digit',
                hour12: false
            }).format(now);

            const setClock = (id, tz) => {
                const el = document.getElementById(id);
                if (el) el.textContent = fmt(tz);
            };

            setClock('pre-clock-jkt', 'Asia/Jakarta');
            setClock('pre-clock-rtm', 'Europe/Amsterdam');
            setClock('pre-clock-tyo', 'Asia/Tokyo');
            setClock('pre-clock-dxb', 'Asia/Dubai');
        }
        updatePreLoginClocks();
        setInterval(updatePreLoginClocks, 1000);

        // 3. Password Visibility Toggle
        function togglePasswordVisibility() {
            const pass = document.getElementById('password');
            if (pass.type === 'password') {
                pass.type = 'text';
            } else {
                pass.type = 'password';
            }
        }

        // 4. Fill 1-Click Role Accounts
        function fillLogin(email, roleLabel) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
            
            // Visual feedback
            const emailInput = document.getElementById('email');
            emailInput.classList.add('border-brandBlue', 'ring-2', 'ring-brandBlue/30');
            setTimeout(() => {
                emailInput.classList.remove('border-brandBlue', 'ring-2', 'ring-brandBlue/30');
            }, 600);
        }
    </script>
</body>
</html>
