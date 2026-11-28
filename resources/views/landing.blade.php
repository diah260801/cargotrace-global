<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace Global - Next-Gen Indonesian Export Tracking & Maritime Visibility</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
        
        /* Subtle globe rotation keyframe */
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 60s linear infinite;
        }
    </style>
</head>
<body class="selection:bg-brandBlue selection:text-darkBg min-h-screen flex flex-col justify-between">

    <!-- Top Floating Navbar -->
    <header class="border-b border-darkBorder/60 bg-darkBg/80 backdrop-blur-md sticky top-0 z-50 px-6 py-3.5">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brandBlue to-accentGold flex items-center justify-center font-bold text-darkBg shadow-lg">
                    CT
                </div>
                <div>
                    <span class="heading-font font-bold text-lg text-brandBlue tracking-wide">CargoTrace</span>
                    <span class="text-[10px] text-accentGold font-mono uppercase tracking-widest block -mt-1">Global Visibility</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-mono">
                <a href="#features" class="text-gray-300 hover:text-white transition">Fitur Utama</a>
                <a href="{{ route('map.index') }}" class="text-gray-300 hover:text-accentGold transition flex items-center gap-1">
                    <span>Peta 3D Globe</span>
                    <span class="px-1.5 py-0.2 rounded bg-accentGold/20 text-accentGold text-[9px] font-bold">LIVE</span>
                </a>
                <a href="#pricing" class="text-gray-300 hover:text-white transition">Harga</a>
                <a href="{{ route('news.index') }}" class="text-gray-300 hover:text-white transition">Berita & Valas</a>
                <a href="#about" class="text-gray-300 hover:text-white transition">Tentang</a>
                <a href="#contact" class="text-gray-300 hover:text-white transition">Kontak</a>
            </nav>

            <!-- CTA Buttons -->
            <div class="flex items-center gap-3">
                <a href="{{ route('public.search') }}" class="px-3.5 py-2 rounded-lg bg-darkSurface border border-darkBorder hover:border-brandBlue text-gray-200 text-xs font-mono transition hidden sm:inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Lacak Publik</span>
                </a>
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow-lg transition">
                    Masuk Portal &rarr;
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>

        <!-- Hero Section with Glowing Globe & Live Tracking Lookup -->
        <section class="relative pt-12 pb-24 overflow-hidden">
            <!-- Background Glows -->
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-brandBlue/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
            <div class="absolute top-1/3 right-10 w-[400px] h-[400px] bg-accentGold/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Hero Copy -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-darkSurface border border-brandBlue/30 text-xs font-mono text-brandBlue">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Enterprise Export Tracking &bull; Flexport / Windward Caliber</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold heading-font text-white leading-tight">
                        Pelacakan Ekspor Indonesia ke Seluruh Dunia Secara Real-Time.
                    </h1>

                    <p class="text-base text-gray-300 leading-relaxed max-w-2xl font-light">
                        Pantau kontainer kopi Gayo, furnitur jati Jepara, batik Pekalongan, dan rempah Nusantara melalui koridor laut nyata Selat Malaka, Suez, Bab-el-Mandeb, dan rute udara global dengan presisi tinggi.
                    </p>

                    <!-- Quick Tracking Form -->
                    <div class="p-3 bg-darkSurface/90 border border-darkBorder rounded-2xl shadow-2xl max-w-xl">
                        <form action="{{ route('public.search') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                            <div class="relative flex-1">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="token" placeholder="Masukkan Nomor Referensi (EXP-2026-001) / Token" class="w-full bg-darkBg border border-darkBorder rounded-xl pl-9 pr-3 py-2.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-brandBlue font-mono">
                            </div>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-accentGold text-darkBg font-bold text-xs hover:brightness-110 shadow flex items-center justify-center gap-1.5 transition whitespace-nowrap">
                                <span>Lacak Kiriman</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>
                        <div class="flex items-center gap-2 mt-2 px-1 text-[11px] font-mono text-gray-400">
                            <span>Contoh Cepat:</span>
                            <a href="/track/EXP-2026-001" class="text-brandBlue hover:underline">EXP-2026-001 (Rotterdam)</a>
                            <span>&bull;</span>
                            <a href="/track/EXP-2026-005" class="text-brandBlue hover:underline">EXP-2026-005 (Dubai)</a>
                        </div>
                    </div>

                    <!-- Live KPI Counters -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-darkBorder/60 max-w-2xl font-mono text-xs">
                        <div>
                            <div class="text-2xl font-bold text-white">{{ $totalTonnage }}k+</div>
                            <div class="text-[11px] text-gray-400">Ton Ekspor Terlacak</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-brandBlue">{{ $originCount }}</div>
                            <div class="text-[11px] text-gray-400">Pelabuhan Muat RI</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-accentGold">{{ $destCount }}</div>
                            <div class="text-[11px] text-gray-400">Gerbang Tujuan Global</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-emerald-400">96.8%</div>
                            <div class="text-[11px] text-gray-400">Akurasi Prediksi ETA</div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero: 3D Globe Visualizer Representation -->
                <div class="lg:col-span-5 flex justify-center relative">
                    <div class="relative w-80 h-80 sm:w-96 sm:h-96 rounded-full border border-brandBlue/20 shadow-[0_0_80px_rgba(157,176,255,0.15)] flex items-center justify-center bg-gradient-to-tr from-darkBg via-darkSurface to-seaDeep overflow-hidden">
                        
                        <!-- Rotating Earth Rings -->
                        <div class="absolute inset-4 rounded-full border border-dashed border-brandBlue/30 animate-spin-slow"></div>
                        <div class="absolute inset-12 rounded-full border border-accentGold/20"></div>

                        <!-- Center Telemetry Sphere -->
                        <div class="relative text-center p-6 space-y-3 z-10">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brandBlue to-accentGold mx-auto flex items-center justify-center text-3xl shadow-xl">
                                🌏
                            </div>
                            <h3 class="font-bold heading-font text-white text-base">Interactive 3D Globe</h3>
                            <p class="text-xs text-gray-300 max-w-xs font-light">
                                Didukung ubin satelit NASA GIBS / Esri, proyeksi bola bumi 3D, dan interpolasi jalur AIS sekunder.
                            </p>
                            <a href="{{ route('map.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow transition">
                                <span>Buka Peta 3D Penuh</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>

                        <!-- Orbiting Vessel Pills -->
                        <div class="absolute top-6 left-6 px-2.5 py-1 rounded-full bg-darkBg/90 border border-brandBlue/40 text-[10px] font-mono text-brandBlue shadow flex items-center gap-1 animate-pulse">
                            <span>🚢 MV Nusantara (Suez)</span>
                        </div>
                        <div class="absolute bottom-8 right-6 px-2.5 py-1 rounded-full bg-darkBg/90 border border-accentGold/40 text-[10px] font-mono text-accentGold shadow flex items-center gap-1">
                            <span>✈️ Garuda Cargo (Tokyo)</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Feature Grid (Fitur Utama Produk) -->
        <section id="features" class="py-20 border-t border-darkBorder/60 bg-darkSurface/40">
            <div class="max-w-7xl mx-auto px-6 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-mono uppercase text-accentGold font-bold tracking-wider">Keunggulan Sistem</span>
                    <h2 class="text-3xl font-bold heading-font text-white">Dirancang untuk Standar Logistik Internasional</h2>
                    <p class="text-xs text-gray-400">
                        Bukan sekadar penampil database biasa—CargoTrace Global mengintegrasikan sains rute maritim, cuaca live, dan dokumen kepabeanan otomatis.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Feature 1 -->
                    <div class="p-6 rounded-2xl bg-darkSurface border border-darkBorder hover:border-brandBlue/50 transition space-y-3 group">
                        <div class="w-10 h-10 rounded-xl bg-brandBlue/15 text-brandBlue flex items-center justify-center font-bold text-lg group-hover:scale-110 transition">
                            🧭
                        </div>
                        <h3 class="text-base font-bold text-white heading-font">Rute Laut & Udara Nyata</h3>
                        <p class="text-xs text-gray-300 leading-relaxed font-light">
                            Algoritma maritim menavigasi Selat Malaka, Laut Merah, Bab-el-Mandeb, Terusan Suez, dan Gibraltar secara akurat, bukan garis lurus melintasi daratan.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="p-6 rounded-2xl bg-darkSurface border border-darkBorder hover:border-brandBlue/50 transition space-y-3 group">
                        <div class="w-10 h-10 rounded-xl bg-accentGold/15 text-accentGold flex items-center justify-center font-bold text-lg group-hover:scale-110 transition">
                            ⏱️
                        </div>
                        <h3 class="text-base font-bold text-white heading-font">Kalkulasi ETA Otonom</h3>
                        <p class="text-xs text-gray-300 leading-relaxed font-light">
                            EtaService mengevaluasi deviasi jadwal dan exception kumulatif. Ambang Scenario B (18 jam) otomatis memicu sinyal peringatan HIGH severity.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="p-6 rounded-2xl bg-darkSurface border border-darkBorder hover:border-brandBlue/50 transition space-y-3 group">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition">
                            📄
                        </div>
                        <h3 class="text-base font-bold text-white heading-font">Dokumen Ekspor Digital</h3>
                        <p class="text-xs text-gray-300 leading-relaxed font-light">
                            Penerbitan otomatis Commercial Invoice, Packing List, Ocean Bill of Lading / Air Waybill, dan Customs Checklist lengkap dengan QR Code validasi.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="p-6 rounded-2xl bg-darkSurface border border-darkBorder hover:border-brandBlue/50 transition space-y-3 group">
                        <div class="w-10 h-10 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition">
                            🌱
                        </div>
                        <h3 class="text-base font-bold text-white heading-font">Analisis Emisi Karbon ESG</h3>
                        <p class="text-xs text-gray-300 leading-relaxed font-light">
                            Hitung emisi CO2 berdasarkan metodologi ton-kilometer (Laut 16g vs Udara 500g CO2/t.km), rating hijau, dan ekuivalen penanaman pohon mangrove.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Simulation Section (Simulasi Harga) -->
        <section id="pricing" class="py-20 max-w-7xl mx-auto px-6 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-mono uppercase text-brandBlue font-bold tracking-wider">Simulasi Skema Langganan</span>
                <h2 class="text-3xl font-bold heading-font text-white">Transparan untuk Eksportir UMKM hingga Korporasi</h2>
                <p class="text-xs text-gray-400">
                    Pilih paket visibilitas yang sesuai dengan volume kontainer ekspor Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Tier 1 -->
                <div class="p-6 rounded-3xl bg-darkSurface border border-darkBorder space-y-5 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="text-xs font-mono text-gray-400 uppercase">Starter Exporter</div>
                        <h3 class="text-2xl font-bold text-white heading-font">Gratis</h3>
                        <p class="text-xs text-gray-300 font-light">Ideal untuk pengrajin, koperasi kopi, dan eksportir pemula.</p>
                        <div class="border-t border-darkBorder/60 pt-4 space-y-2 text-xs text-gray-300 font-mono">
                            <div>✓ Lacak hingga 5 konsinyasi aktif</div>
                            <div>✓ Peta Web 2D Leaflet</div>
                            <div>✓ Public Tracking Link</div>
                            <div>✓ Unduh Commercial Invoice</div>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="w-full py-2.5 rounded-xl bg-darkBg border border-darkBorder hover:border-brandBlue text-center text-xs font-bold text-white block transition">
                        Mulai Gratis
                    </a>
                </div>

                <!-- Tier 2 (Highlighted) -->
                <div class="p-6 rounded-3xl bg-gradient-to-b from-darkSurface to-seaDeep/40 border-2 border-brandBlue space-y-5 flex flex-col justify-between shadow-2xl relative">
                    <span class="absolute -top-3 right-6 px-3 py-1 rounded-full bg-accentGold text-darkBg font-mono text-[10px] font-bold shadow">
                        POPULER
                    </span>
                    <div class="space-y-3">
                        <div class="text-xs font-mono text-brandBlue uppercase font-bold">Freight Forwarder Pro</div>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-bold text-white heading-font">Rp 1.490.000</span>
                            <span class="text-xs text-gray-400 font-mono">/ bulan</span>
                        </div>
                        <p class="text-xs text-gray-300 font-light">Untuk perusahaan forwarder & eksportir skala menengah.</p>
                        <div class="border-t border-darkBorder/60 pt-4 space-y-2 text-xs text-gray-200 font-mono">
                            <div>✓ Konsinyasi tanpa batas</div>
                            <div>✓ Peta 3D Globe MapLibre + Satelit Esri</div>
                            <div>✓ Cuaca Pelabuhan Open-Meteo Realtime</div>
                            <div>✓ Papan Triage Exception & Rekomendasi</div>
                            <div>✓ Dokumen Lengkap (B/L, AWB, CoO)</div>
                            <div>✓ Kalkulator Incoterms 2020</div>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="w-full py-2.5 rounded-xl bg-brandBlue text-darkBg font-bold text-center text-xs hover:brightness-110 shadow transition block">
                        Coba Pro 14 Hari
                    </a>
                </div>

                <!-- Tier 3 -->
                <div class="p-6 rounded-3xl bg-darkSurface border border-darkBorder space-y-5 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="text-xs font-mono text-gray-400 uppercase">Global Enterprise</div>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-bold text-white heading-font">Rp 4.900.000</span>
                            <span class="text-xs text-gray-400 font-mono">/ bulan</span>
                        </div>
                        <p class="text-xs text-gray-300 font-light">Untuk pelayaran kontainer, maskapai kargo, dan BUMN ekspor.</p>
                        <div class="border-t border-darkBorder/60 pt-4 space-y-2 text-xs text-gray-300 font-mono">
                            <div>✓ Akses REST API Sanctum Penuh</div>
                            <div>✓ Webhook Notifikasi & AIS Telemetri Dedikasi</div>
                            <div>✓ Laporan Audit Log & Keamanan ISO 27001</div>
                            <div>✓ Multi-User Role & Policy RBAC</div>
                            <div>✓ SLA Dukungan 24/7 Dedicated Support</div>
                        </div>
                    </div>
                    <a href="#contact" class="w-full py-2.5 rounded-xl bg-darkBg border border-darkBorder hover:border-brandBlue text-center text-xs font-bold text-white block transition">
                        Hubungi Tim Enterprise
                    </a>
                </div>
            </div>
        </section>

        <!-- About Section (Tentang CargoTrace Global) -->
        <section id="about" class="py-20 border-t border-darkBorder/60 bg-darkSurface/30">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-4">
                    <span class="text-xs font-mono uppercase text-accentGold font-bold tracking-wider">Tentang Platform</span>
                    <h2 class="text-3xl font-bold heading-font text-white">Mendukung Kedaulatan Rantai Pasok Ekspor Indonesia</h2>
                    <p class="text-xs text-gray-300 leading-relaxed font-light">
                        CargoTrace Global dikembangkan sebagai platform pelacakan ekspor berstandar enterprise yang menghubungkan pelabuhan-pelabuhan utama Indonesia (Tanjung Priok, Tanjung Perak, Belawan, Makassar, Bitung, Benoa, Lhokseumawe) dengan pasar global di Uni Eropa, Timur Tengah, Asia Timur, dan Amerika Serikat.
                    </p>
                    <p class="text-xs text-gray-400 leading-relaxed font-light">
                        Dibangun dengan arsitektur modern Laravel 12, MapLibre GL JS 3D Globe, Chart.js, dan REST API Sanctum, platform ini menyatukan telemetri pelayaran nyata, intelijen berita maritim RSS live, serta kalkulator kepabeanan dan emisi karbon.
                    </p>
                </div>

                <div class="p-6 rounded-3xl bg-darkBg border border-darkBorder space-y-3 font-mono text-xs">
                    <div class="text-accentGold font-bold uppercase tracking-wider text-[11px]">Gerbang Ekspor Terlayani</div>
                    <div class="grid grid-cols-2 gap-2 text-gray-300">
                        <div class="p-2.5 rounded-xl bg-darkSurface border border-darkBorder">
                            <div class="text-white font-bold">IDJKT - Tanjung Priok</div>
                            <div class="text-[10px] text-gray-400">Pintu Utama Ekspor Jawa</div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-darkSurface border border-darkBorder">
                            <div class="text-white font-bold">IDSUB - Tanjung Perak</div>
                            <div class="text-[10px] text-gray-400">Hub Manufaktur & Mamin</div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-darkSurface border border-darkBorder">
                            <div class="text-white font-bold">IDBLW - Belawan</div>
                            <div class="text-[10px] text-gray-400">Pintu Ekspor Sawit & Kopi</div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-darkSurface border border-darkBorder">
                            <div class="text-white font-bold">IDMAK - Port of Makassar</div>
                            <div class="text-[10px] text-gray-400">Gerbang Indonesia Timur</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact & Inquiry Section -->
        <section id="contact" class="py-20 max-w-4xl mx-auto px-6">
            <div class="p-8 sm:p-10 rounded-3xl bg-darkSurface border border-darkBorder shadow-2xl space-y-6">
                <div class="text-center space-y-2">
                    <span class="text-xs font-mono uppercase text-brandBlue font-bold tracking-wider">Hubungi Kami</span>
                    <h2 class="text-2xl sm:text-3xl font-bold heading-font text-white">Konsultasikan Kebutuhan Integrasi Logistik Anda</h2>
                    <p class="text-xs text-gray-400">
                        Tim teknis kami siap membantu integrasi EDI, API, dan kustomisasi pelacakan armada kapal ekspor Anda.
                    </p>
                </div>

                <form onsubmit="event.preventDefault(); alert('Terima kasih! Permintaan konsultasi Anda telah diterima. Tim CargoTrace Global akan menghubungi Anda.');" class="space-y-4 text-xs font-sans">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-300 font-mono text-[11px] mb-1">Nama Lengkap</label>
                            <input type="text" required placeholder="Budi Santoso" class="w-full bg-darkBg border border-darkBorder rounded-xl px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue">
                        </div>
                        <div>
                            <label class="block text-gray-300 font-mono text-[11px] mb-1">Email Perusahaan</label>
                            <input type="email" required placeholder="budi@eksportir.id" class="w-full bg-darkBg border border-darkBorder rounded-xl px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-300 font-mono text-[11px] mb-1">Perusahaan / Asosiasi Ekspor</label>
                        <input type="text" placeholder="PT Nusantara Agro Export" class="w-full bg-darkBg border border-darkBorder rounded-xl px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue">
                    </div>

                    <div>
                        <label class="block text-gray-300 font-mono text-[11px] mb-1">Pesan atau Kebutuhan Pelacakan</label>
                        <textarea rows="3" placeholder="Jelaskan kebutuhan integrasi rute kapal atau volume kontainer per bulan..." class="w-full bg-darkBg border border-darkBorder rounded-xl px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow-lg transition">
                        Kirim Formulir Konsultasi &rarr;
                    </button>
                </form>
            </div>
        </section>

    </main>

    <!-- Comprehensive Corporate Footer -->
    <footer class="border-t border-darkBorder/60 bg-darkBg py-12 px-6 text-xs text-gray-400">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-brandBlue to-accentGold flex items-center justify-center font-bold text-darkBg text-xs">
                        CT
                    </div>
                    <span class="heading-font font-bold text-sm text-white">CargoTrace Global</span>
                </div>
                <p class="text-[11px] text-gray-400 leading-relaxed font-light">
                    Sistem Visibilitas Ekspor Indonesia & Pemantauan Telemetri Kapal Kontainer Global.
                </p>
                <div class="text-[10px] font-mono text-gray-500">
                    &copy; 2026 CargoTrace Global. UAS Pemrograman Web 2.
                </div>
            </div>

            <div class="space-y-2 font-mono text-[11px]">
                <div class="text-white font-bold uppercase text-xs">Navigasi Platform</div>
                <div><a href="{{ route('map.index') }}" class="hover:text-brandBlue transition">Peta 3D Globe</a></div>
                <div><a href="{{ route('public.search') }}" class="hover:text-brandBlue transition">Lacak Pengiriman Publik</a></div>
                <div><a href="{{ route('news.index') }}" class="hover:text-brandBlue transition">Portal Berita Maritim RSS</a></div>
                <div><a href="{{ route('login') }}" class="hover:text-brandBlue transition">Login Operator / Admin</a></div>
            </div>

            <div class="space-y-2 font-mono text-[11px]">
                <div class="text-white font-bold uppercase text-xs">Kepatuhan Maritim</div>
                <div class="text-gray-400">IMO 2020 Low Sulfur Verified</div>
                <div class="text-gray-400">SOLAS Container Weight (VGM)</div>
                <div class="text-gray-400">Incoterms 2020 Compliance</div>
                <div class="text-gray-400">EUDR Deforestation Ready</div>
            </div>

            <div class="space-y-2 font-mono text-[11px]">
                <div class="text-white font-bold uppercase text-xs">Atribusi Data & Peta</div>
                <div class="text-gray-400">Peta: &copy; OpenStreetMap &copy; CARTO</div>
                <div class="text-gray-400">Satelit: Esri World Imagery &bull; NASA GIBS</div>
                <div class="text-gray-400">Cuaca: Open-Meteo Free Weather API</div>
                <div class="text-gray-400">Valas: European Central Bank / Frankfurter</div>
            </div>
        </div>
    </footer>

</body>
</html>
