@extends('layouts.app')

@section('title', 'Global Fleet 3D Globe & Sea Corridors')

@section('content')
<div class="space-y-4">

    <!-- Top Action & Telemetry Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-3">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] mono-font uppercase font-bold bg-accentGold text-darkBg shadow">
                    MapLibre 3D Globe
                </span>
                <span class="text-xs text-gray-400 font-mono">Ekspor Indonesia Global Visibility &bull; Carto Dark &amp; OpenSeaMap</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white mt-1 flex flex-wrap items-center gap-3">
                <span>Peta Pelacakan Ekspor Indonesia ke Dunia</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono font-bold border border-emerald-500/30 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    {{ $stats['total'] }} Active Consignments ({{ $stats['sea'] }} Laut &bull; {{ $stats['air'] }} Udara)
                </span>
            </h1>
        </div>

        <!-- Filter & Action Controls -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <!-- Mode Filter Buttons -->
            <div class="inline-flex rounded-lg border border-theme bg-darkBg p-1 font-mono text-[11px]">
                <button type="button" onclick="setModeFilter('ALL')" id="btn-mode-all" class="px-3 py-1 rounded bg-brandBlue text-darkBg font-bold transition">Semua ({{ $stats['total'] }})</button>
                <button type="button" onclick="setModeFilter('SEA')" id="btn-mode-sea" class="px-3 py-1 rounded text-gray-300 hover:text-white transition">🚢 Laut ({{ $stats['sea'] }})</button>
                <button type="button" onclick="setModeFilter('AIR')" id="btn-mode-air" class="px-3 py-1 rounded text-gray-300 hover:text-white transition">✈️ Udara ({{ $stats['air'] }})</button>
                <button type="button" onclick="setModeFilter('TRUCK')" id="btn-mode-truck" class="px-3 py-1 rounded text-gray-300 hover:text-white transition">🚚 Darat ({{ $stats['truck'] ?? 0 }})</button>
            </div>

            <!-- Status Filter -->
            <select id="map-status-filter" onchange="setStatusFilter(this.value)" class="px-2.5 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 text-xs font-mono focus:outline-none">
                <option value="ALL">Status: Semua</option>
                <option value="PREPARING">Dalam Persiapan</option>
                <option value="IN_TRANSIT">Dalam Pengiriman</option>
                <option value="DELIVERED">Terkirim</option>
                <option value="ISSUE">Bermasalah</option>
            </select>

            <!-- Reset View & Fit All -->
            <button type="button" onclick="resetMapView()" class="px-2.5 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 hover:border-brandBlue text-xs font-mono transition" title="Kembali ke posisi awal">
                Reset Peta
            </button>
            <button type="button" onclick="fitAllShipments()" class="px-2.5 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 hover:border-brandBlue text-xs font-mono transition" title="Tampilkan seluruh marker shipment">
                Semua Marker
            </button>

            <!-- Projection Toggle (3D Globe vs 2D Mercator) -->
            <button onclick="toggleProjection()" id="btn-proj" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 hover:text-white hover:border-brandBlue text-xs font-mono flex items-center gap-1.5 transition">
                <svg class="w-3.5 h-3.5 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span id="proj-label">Mode: 3D Globe</span>
            </button>

            <!-- Auto-Rotate Globe Toggle -->
            <button type="button" onclick="toggleGlobeSpin()" id="btn-spin-globe" class="px-3 py-1.5 rounded-lg bg-surface border border-pink-400/40 text-pink-300 hover:text-white text-xs font-mono transition">
                🌐 Putar Globe: Nyala
            </button>

            <!-- 2D Leaflet World Map View -->
            <a href="{{ route('map.leaflet') }}" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 hover:text-white hover:border-brandBlue text-xs font-mono flex items-center gap-1.5 transition" title="Buka Peta 2D Dark Matter (Leaflet)">
                <svg class="w-3.5 h-3.5 text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                <span>Peta 2D (Dark)</span>
            </a>

            <!-- Mode Comparison Toggle (Idea #4) -->
            <button onclick="toggleRouteComparison()" id="btn-compare-routes" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-gray-200 hover:text-white hover:border-brandBlue text-xs font-mono flex items-center gap-1.5 transition">
                <span class="text-accentGold">🔄</span>
                <span>Bandingkan 3 Moda</span>
            </button>

            <!-- Presentation Auto-Tour Button -->
            <button onclick="startPresentationTour()" id="btn-demo-tour" class="px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-accentGold to-amber-500 text-darkBg font-bold text-xs font-mono flex items-center gap-1.5 shadow hover:brightness-110 transition">
                <span>🎬</span>
                <span>Tur Rute Global</span>
            </button>

            <!-- Fullscreen Toggle -->
            <button onclick="toggleFullscreen()" class="p-1.5 rounded-lg bg-surface border border-theme text-gray-300 hover:text-white transition" title="Layar Penuh">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4h-4"/></svg>
            </button>
        </div>
    </div>

    <!-- Live World Clocks Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-xs font-mono">
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇮🇩 Jakarta (WIB)</span>
            <span id="clock-jkt" class="text-brandBlue font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇸🇬 Singapore (SGT)</span>
            <span id="clock-sin" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇯🇵 Tokyo (JST)</span>
            <span id="clock-tyo" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇦🇪 Dubai (GST)</span>
            <span id="clock-dxb" class="text-accentGold font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇳🇱 Rotterdam (CET)</span>
            <span id="clock-rtm" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/80 border border-theme p-2 rounded-xl flex items-center justify-between">
            <span class="text-gray-400">🇺🇸 New York (EST)</span>
            <span id="clock-nyc" class="text-white font-bold">--:--:--</span>
        </div>
    </div>

    <!-- 5 Strategic Maritime Chokepoints Monitor HUD (Idea #1) -->
    <div class="bg-surface/90 border border-theme rounded-xl p-2.5">
        <div class="flex items-center justify-between text-xs font-mono mb-2 pb-1.5 border-b border-theme/60">
            <span class="text-white font-bold flex items-center gap-1.5">
                <span>🛡️ Radar 5 Selat Strategis Dunia</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            </span>
            <span class="text-[10px] text-gray-400">Klik nama selat untuk terbang ke lokasi & pantau advisory</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2 text-[11px] font-mono">
            @foreach($chokepoints as $cp)
            @php
                $statusBadge = match($cp['status']) {
                    'NORMAL' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                    'CONGESTED' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                    'ALERT' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                    default => 'bg-sky-500/20 text-sky-300 border-sky-500/30',
                };
            @endphp
            <div onclick="flyToChokepoint({{ json_encode($cp) }})" class="p-2 rounded-lg bg-darkBg/60 border border-theme hover:border-brandBlue/60 cursor-pointer transition space-y-1 group">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-white group-hover:text-brandBlue transition truncate">{{ $cp['name'] }}</span>
                    <span class="text-[9px] px-1.5 py-0.2 rounded border font-bold {{ $statusBadge }}">{{ $cp['status'] }}</span>
                </div>
                <div class="text-[10px] text-gray-400 truncate">{{ $cp['region'] }}</div>
                <div class="text-[9px] text-gray-300 line-clamp-1 group-hover:line-clamp-none transition">{{ $cp['advisory'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Main Map Container & Interactive Overlays -->
    <div id="map-wrapper" class="relative w-full rounded-2xl border border-darkBorder overflow-hidden bg-darkBg shadow-2xl h-[720px]">

        <!-- MapLibre GL JS Target -->
        <div id="maplibre-container" class="w-full h-full"></div>

        <!-- Presentation Tour Narration Banner (Hidden by default, shown during tour) -->
        <div id="tour-banner" class="hidden absolute top-4 left-1/2 -translate-x-1/2 z-30 max-w-xl w-[90%] bg-darkSurface/95 backdrop-blur-md border border-accentGold/60 rounded-2xl p-4 shadow-2xl space-y-2">
            <div class="flex items-center justify-between text-xs font-mono">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-accentGold animate-ping"></span>
                    <span class="font-bold text-accentGold uppercase">Tur Rute Global CargoTrace</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="tour-step-indicator" class="text-gray-400">Langkah 1/5</span>
                    <button onclick="stopPresentationTour()" class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-300 hover:bg-rose-500/30 text-[10px]">Hentikan</button>
                </div>
            </div>
            <p id="tour-narration" class="text-xs text-white leading-relaxed font-sans">
                Memulai demonstrasi global: Memutar globe 3D dan menampilkan koridor pelayaran ekspor komoditas nusantara ke dunia.
            </p>
        </div>

        <!-- Search & Fly-To Geocoding Bar (Top Left) -->
        <div class="absolute top-4 left-4 z-20 w-84 max-w-[calc(100%-2rem)]">
            <div class="relative bg-surface/95 backdrop-blur-md border border-white/10 rounded-xl shadow-xl overflow-hidden">
                <div class="flex items-center px-3 py-2.5 gap-2">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="map-search" placeholder="Cari negara (Belanda, Jepang, AS), pelabuhan, atau ref..." class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none font-sans" oninput="handleMapSearch(this.value)">
                    <button onclick="clearSearch()" class="text-gray-400 hover:text-white text-xs">✕</button>
                </div>
                <div id="search-results" class="hidden max-h-64 overflow-y-auto border-t border-theme text-xs divide-y divide-theme/50 bg-darkSurface/95"></div>
            </div>
        </div>

        <!-- Tile Layer & Overlays Switcher (Top Right) -->
        <div class="absolute top-4 right-4 z-20 flex flex-col gap-1.5">
            <div class="bg-surface/95 backdrop-blur-md border border-white/10 rounded-xl p-2 shadow-xl flex flex-col gap-1 text-[11px] font-mono">
                <button onclick="switchTileLayer('satellite')" id="btn-tile-satellite" class="px-2.5 py-1.5 rounded text-gray-300 hover:text-white transition flex items-center gap-1.5 text-left">
                    <span>🛰️ Esri World Imagery (Satelit)</span>
                </button>
                <button onclick="switchTileLayer('dark')" id="btn-tile-dark" class="px-2.5 py-1.5 rounded bg-brandBlue text-darkBg font-bold transition flex items-center gap-1.5 text-left">
                    <span>🌌 Esri Dark Gray (Gelap)</span>
                </button>
                <button onclick="switchTileLayer('light')" id="btn-tile-light" class="px-2.5 py-1.5 rounded text-gray-300 hover:text-white transition flex items-center gap-1.5 text-left">
                    <span>🗺️ OpenStreetMap (Terang)</span>
                </button>
                <div class="border-t border-theme/60 my-0.5"></div>
                <button onclick="toggleNauticalLayer()" id="btn-tile-nautical" class="px-2.5 py-1 rounded text-gray-300 hover:text-accentGold transition flex items-center gap-1.5 text-left">
                    <span id="nautical-check">☐</span>
                    <span>⚓ OpenSeaMap (Rambu Laut)</span>
                </button>
                <button onclick="toggleWeatherLayer()" id="btn-tile-weather" class="px-2.5 py-1 rounded text-gray-300 hover:text-brandBlue transition flex items-center gap-1.5 text-left">
                    <span id="weather-check">☑</span>
                    <span>🌦️ Open-Meteo Cuaca Pelabuhan</span>
                </button>
            </div>
        </div>

        <!-- Follow Ship HUD Banner (Center Top) -->
        <div id="follow-hud" class="hidden absolute top-4 left-1/2 -translate-x-1/2 z-20 bg-darkSurface/90 backdrop-blur-md border border-accentGold/40 text-white px-4 py-2 rounded-full shadow-2xl flex items-center gap-3 text-xs font-mono">
            <span class="w-2 h-2 rounded-full bg-accentGold animate-ping"></span>
            <span>Mengikuti Kapal: <strong id="follow-vessel-ref" class="text-accentGold">CT-2411-0001</strong></span>
            <button onclick="stopFollowing()" class="text-gray-400 hover:text-white underline text-[10px]">Lepas Kamera</button>
        </div>

        <!-- Mode Comparison Spec Card (Floating Modal bottom-left when Idea #4 is active) -->
        <div id="comparison-modal" class="hidden absolute top-20 left-4 z-20 max-w-md w-full bg-darkSurface/95 backdrop-blur-md border border-accentGold/40 rounded-2xl p-4 shadow-2xl space-y-3 font-sans text-xs">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <div class="flex items-center gap-2">
                    <span class="text-accentGold font-bold font-mono">🔄 Perbandingan 3 Moda Ekspor</span>
                </div>
                <button onclick="toggleRouteComparison()" class="text-gray-400 hover:text-white">✕</button>
            </div>
            <div class="text-[11px] text-gray-300">
                Koridor: <strong class="text-white" id="comp-route-title">Tanjung Priok (JKT) &rarr; Rotterdam (NLD)</strong>
            </div>
            <div class="space-y-2 font-mono text-[11px]" id="comp-modes-list">
                <!-- Injected via JavaScript -->
            </div>
        </div>

        <!-- Slide-out Country Profile Drawer (Left Side - Point C) -->
        <div id="country-drawer" class="absolute top-0 left-0 bottom-0 w-96 max-w-[95%] bg-surface/98 backdrop-blur-xl border-r border-theme shadow-2xl z-40 transform -translate-x-full transition-transform duration-300 flex flex-col justify-between overflow-y-auto">
            <div class="p-5 space-y-4">
                
                <!-- Drawer Header with Flag and Close Button -->
                <div class="flex items-center justify-between border-b border-theme pb-3">
                    <div class="flex items-center gap-3">
                        <img id="drawer-flag" src="" alt="Bendera Negara" class="w-12 h-8 object-cover rounded shadow border border-white/20">
                        <div>
                            <h3 id="drawer-name" class="text-lg font-bold text-white heading-font leading-tight">Nama Negara</h3>
                            <span id="drawer-official" class="text-[10px] text-gray-400 font-mono block">Nama Resmi</span>
                        </div>
                    </div>
                    <button onclick="closeCountryDrawer()" class="p-1 rounded-md text-gray-400 hover:text-white hover:bg-darkBg transition">✕</button>
                </div>

                <!-- Coat of Arms & Official Attribution (Point C.2) -->
                <div id="drawer-coat-container" class="p-3 rounded-xl bg-darkBg/60 border border-theme flex items-center gap-3">
                    <img id="drawer-coat-img" src="" alt="Lambang Negara" class="w-12 h-12 object-contain shrink-0">
                    <div class="space-y-0.5 text-xs">
                        <div class="text-[10px] font-mono font-bold text-accentGold uppercase">Lambang Negara Resmi</div>
                        <div id="drawer-coat-text" class="text-[11px] text-gray-200">Official Coat of Arms</div>
                        <div class="text-[9px] text-gray-400 font-mono">© Wikimedia Commons via REST Countries API</div>
                    </div>
                </div>

                <!-- Live Exchange Rate & Capital Clock Banner (Point C.3) -->
                <div class="grid grid-cols-2 gap-2 text-xs font-mono">
                    <div class="p-2.5 rounded-xl bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Kurs Mata Uang (Live)</div>
                        <div id="drawer-exchange" class="font-bold text-accentGold text-xs">1 EUR ≈ Rp 17.250</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Jam Lokal Tujuan</div>
                        <div id="drawer-local-clock" class="font-bold text-brandBlue text-xs">--:--:--</div>
                    </div>
                </div>

                <!-- Country Metadata Grid -->
                <div class="grid grid-cols-2 gap-2 text-[11px] font-mono">
                    <div class="p-2 rounded-lg bg-darkBg/40 border border-theme">
                        <div class="text-[9px] text-gray-400">Ibukota</div>
                        <div id="drawer-capital" class="font-bold text-white">Amsterdam</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/40 border border-theme">
                        <div class="text-[9px] text-gray-400">Populasi</div>
                        <div id="drawer-pop" class="font-bold text-white">17.8 Juta</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/40 border border-theme">
                        <div class="text-[9px] text-gray-400">Zona Waktu</div>
                        <div id="drawer-tz" class="font-bold text-white">UTC+01:00</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/40 border border-theme">
                        <div class="text-[9px] text-gray-400">Kode Telepon / Stir</div>
                        <div id="drawer-dial-drive" class="font-bold text-white">+31 &bull; Kanan</div>
                    </div>
                </div>

                <!-- Capital Weather from Open-Meteo -->
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme space-y-1">
                    <div class="flex items-center justify-between text-[10px] font-mono">
                        <span class="text-accentGold font-bold">🌦️ Cuaca Ibukota (Open-Meteo)</span>
                        <span id="drawer-weather-source" class="text-gray-400">Live API</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div id="drawer-weather-temp" class="text-white font-bold font-mono">16°C &bull; Clear Sky</div>
                        <div id="drawer-weather-wind" class="text-gray-400 font-mono text-[10px]">Angin: 12 km/h</div>
                    </div>
                </div>

                <!-- Customs Holidays Alert (Nager.Date / Point C.3) -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-bold text-accentGold font-mono uppercase tracking-wider flex items-center gap-1.5">
                        <span>📅 Kalender Libur Kepabeanan / Pelabuhan</span>
                    </h4>
                    <div id="drawer-holidays-list" class="space-y-1 text-xs"></div>
                </div>

                <!-- Export Document Checklist for this country (Point C.3) -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-bold text-emerald-400 font-mono uppercase tracking-wider flex items-center gap-1.5">
                        <span>📋 Checklist Dokumen Ekspor ke Negara Ini</span>
                    </h4>
                    <div id="drawer-docs-list" class="space-y-1 text-xs"></div>
                </div>

                <!-- Ports in this Country -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-bold text-gray-300 font-mono uppercase tracking-wider">Pelabuhan & Terminal Impor</h4>
                    <div id="drawer-ports-list" class="space-y-1 text-xs"></div>
                </div>

                <!-- Active Indonesian Shipments heading here -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-bold text-gray-300 font-mono uppercase tracking-wider">Pengiriman Ekspor Aktif</h4>
                    <div id="drawer-shipments-list" class="space-y-1.5 text-xs"></div>
                </div>

                <!-- Related Maritime News (Point C.3) -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-bold text-gray-300 font-mono uppercase tracking-wider">Berita Terkait Negara Ini</h4>
                    <div id="drawer-news-list" class="space-y-1.5 text-xs"></div>
                </div>

            </div>

            <!-- Drawer Footer CTA -->
            <div class="p-4 border-t border-theme bg-darkBg/60 text-center">
                <a id="drawer-view-all-link" href="{{ route('shipments.index') }}" class="block w-full py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow transition">
                    Lihat Semua Konsinyasi ke Negara Ini &rarr;
                </a>
            </div>
        </div>

        <!-- Vessel HUD Detail Modal (Appears when clicking a ship/plane) -->
        <div id="vessel-hud-modal" class="hidden absolute bottom-24 left-4 z-30 max-w-sm w-full bg-darkSurface/95 backdrop-blur-md border border-brandBlue/40 rounded-2xl p-4 shadow-2xl space-y-3 font-sans text-xs">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <div class="flex items-center gap-2">
                    <span id="vhud-icon" class="text-base">🚢</span>
                    <strong id="vhud-ref" class="font-mono text-brandBlue text-sm">CT-2411-0001</strong>
                </div>
                <button onclick="closeVesselHud()" class="text-gray-400 hover:text-white">✕</button>
            </div>
            
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                    <img id="vhud-orig-flag" src="https://flagcdn.com/w40/id.png" class="w-5 h-3.5 object-cover rounded border border-white/20">
                    <span id="vhud-orig-city" class="text-white font-medium">Jakarta</span>
                </div>
                <span class="text-accentGold font-mono">&rarr;</span>
                <div class="flex items-center gap-1.5">
                    <img id="vhud-dest-flag" src="https://flagcdn.com/w40/nl.png" class="w-5 h-3.5 object-cover rounded border border-white/20">
                    <span id="vhud-dest-city" class="text-white font-medium">Rotterdam</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="space-y-1">
                <div class="flex justify-between text-[10px] font-mono">
                    <span class="text-gray-400">Progres Pelayaran</span>
                    <span id="vhud-progress" class="text-accentGold font-bold">60%</span>
                </div>
                <div class="w-full h-1.5 bg-darkBg rounded-full overflow-hidden">
                    <div id="vhud-progress-bar" class="h-full bg-accentGold rounded-full transition-all duration-500" style="width: 60%"></div>
                </div>
            </div>

            <div class="space-y-1 text-[11px] text-gray-300 font-mono">
                <div><strong>Komoditas:</strong> <span id="vhud-cargo" class="text-white font-sans">Kopi Gayo Arabica</span></div>
                <div><strong>Pengangkut:</strong> <span id="vhud-carrier">Oceanic Arrow (SEA)</span></div>
                <div><strong>ETA Tujuan:</strong> <span id="vhud-eta" class="text-accentGold">28 Nov 2026 14:00 CET</span></div>
                <div><strong>Status:</strong> <span id="vhud-status" class="px-1.5 rounded bg-amber-500/20 text-amber-300">IN_TRANSIT</span></div>
            </div>

            <!-- Exception Banner if exists -->
            <div id="vhud-exception-box" class="hidden p-2 rounded-lg bg-rose-500/15 border border-rose-500/30 text-[10px] text-rose-300">
                <strong id="vhud-exc-type">CUSTOMS_HOLD</strong>
                <p id="vhud-exc-desc" class="mt-0.5 text-gray-300">Menunggu inspeksi dokumen phytosanitary.</p>
            </div>

            <!-- Action buttons -->
            <div class="pt-2 border-t border-theme/60 flex items-center justify-between gap-2">
                <button id="vhud-follow-btn" onclick="toggleFollowVesselHud()" class="flex-1 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold font-mono text-[11px] hover:brightness-110 transition">
                    Ikuti Kapal
                </button>
                <a id="vhud-detail-link" href="#" target="_blank" class="px-3 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-300 hover:text-white font-mono text-[11px] transition">
                    Dokumen &rarr;
                </a>
            </div>
        </div>

        <!-- Voyage Replay & Time Slider Bar (Bottom Center - Point B.4) -->
        <div class="absolute bottom-4 left-4 right-4 sm:left-24 sm:right-24 z-20">
            <div class="bg-surface/95 backdrop-blur-md border border-white/10 rounded-2xl p-3 shadow-2xl space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <button onclick="toggleReplayPlay()" id="btn-replay-play" class="w-8 h-8 rounded-lg bg-brandBlue text-darkBg flex items-center justify-center font-bold hover:brightness-110 shadow transition">
                            ▶
                        </button>
                        <span class="font-mono text-white text-[11px] font-bold">Voyage Replay & Scrubber</span>
                        <span id="replay-vessel-name" class="text-accentGold font-mono text-[10px] hidden sm:inline">&bull; Seluruh Rute Ekspor Indonesia</span>
                    </div>
                    <div class="flex items-center gap-3 font-mono text-[11px]">
                        <span class="text-gray-400">Timeline: <span id="replay-pct-label" class="text-brandBlue font-bold">60% (Aktif)</span></span>
                        <button onclick="resetReplay()" class="text-gray-400 hover:text-white text-[10px] underline">Reset</button>
                    </div>
                </div>
                <input type="range" id="voyage-scrubber" min="0" max="100" value="60" class="w-full h-1.5 bg-darkBorder rounded-lg appearance-none cursor-pointer accent-brandBlue" oninput="handleReplayScrub(this.value)">
                <div class="flex justify-between text-[10px] font-mono text-gray-400">
                    <span>0% Keberangkatan Pelabuhan RI</span>
                    <span>25% Transit Selat</span>
                    <span>50% Koridor Samudra</span>
                    <span>75% Perairan Tujuan</span>
                    <span>100% Dermaga Pelabuhan</span>
                </div>
            </div>
        </div>

        <!-- Legal Tile Attribution Overlay (Bottom Left) -->
        <div class="absolute bottom-2 left-2 z-10 text-[9px] text-gray-400/80 font-mono pointer-events-none select-none max-w-sm">
            <span id="tile-attribution">Tiles &copy; Esri &bull; GEBCO &bull; Open-Meteo &bull; FlagCDN &bull; REST Countries</span>
        </div>
    </div>

    <!-- Active Fleet Quick Selection Carousel with Country Flags -->
    <div class="space-y-2">
        <div class="flex items-center justify-between text-xs">
            <h3 class="font-bold text-white font-mono uppercase tracking-wider">17 Konsinyasi Ekspor Indonesia (Klik Kartu Untuk Terbang ke Lokasi)</h3>
            <span class="text-gray-400 font-mono">Telemetri Real-Time & Interpolasi Mulus</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 text-xs">
            @foreach($initialGeoJson['features'] as $f)
                @if($f['geometry']['type'] === 'Point')
                @php $p = $f['properties']; @endphp
                <div onclick="selectShipmentFromCard({{ $p['id'] }}, {{ $f['geometry']['coordinates'][0] }}, {{ $f['geometry']['coordinates'][1] }})" class="cursor-pointer bg-surface border border-theme hover:border-brandBlue/60 rounded-xl p-3 shadow-sm hover:shadow-lg transition space-y-2 group">
                    <div class="flex items-center justify-between">
                        <span class="font-bold font-mono text-white group-hover:text-brandBlue transition flex items-center gap-1.5">
                            <span>{{ $p['icon'] === 'plane' ? '✈️' : '🚢' }}</span>
                            <span>{{ $p['reference'] }}</span>
                        </span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded font-bold
                            {{ $p['status'] === 'DELIVERED' ? 'bg-emerald-500/20 text-emerald-300' : ($p['status'] === 'IN_TRANSIT' ? 'bg-amber-500/20 text-amber-300' : 'bg-brandBlue/20 text-brandBlue') }}">
                            {{ $p['status'] }}
                        </span>
                    </div>
                    <div class="text-[11px] text-gray-300 truncate font-medium">
                        {{ $p['cargo'] }}
                    </div>
                    <div class="flex items-center justify-between text-[10px] font-mono text-gray-400 pt-1 border-t border-theme/50">
                        <div class="flex items-center gap-1.5">
                            <img src="{{ $p['origin_flag'] ?? 'https://flagcdn.com/w40/id.png' }}" class="w-4 h-2.5 object-cover rounded shadow" title="Indonesia">
                            <span>{{ $p['origin_city'] }}</span>
                            <span>&rarr;</span>
                            <img src="{{ $p['destination_flag'] ?? 'https://flagcdn.com/w40/nl.png' }}" class="w-4 h-2.5 object-cover rounded shadow" title="{{ $p['destination_country'] ?? '' }}">
                            <span>{{ $p['destination_city'] }}</span>
                        </div>
                        <span class="text-accentGold font-bold">{{ $p['progress_pct'] }}%</span>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>

</div>

<!-- MapLibre GL JS Assets -->
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" />
<script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>

<script>
    // Global Datasets from Backend
    const geojsonData = @json($initialGeoJson);
    const destinationCountries = @json($destinationCountries);
    const originPorts = @json($origins);
    const destinationPorts = @json($destinations);
    const chokepoints = @json($chokepoints);

    let map = null;
    let isGlobeProjection = true;
    let currentTileMode = 'dark';
    let isNauticalActive = false;
    let isWeatherActive = true;
    let activeFilterMode = 'ALL';
    let followingShipmentId = null;
    let replayInterval = null;
    let tourTimeout = null;
    let isTourRunning = false;
    let isComparisonActive = false;
    let weatherMarkers = [];
    let customVesselMarkers = [];
    let selectedVesselId = null;

    // Tile Layer Definitions (NASA/Esri Satellite, Carto Dark, Carto Light)
    const TILE_STYLES = {
        satellite: {
            version: 8,
            sources: {
                'esri-satellite': {
                    type: 'raster',
                    tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    attribution: 'Tiles &copy; Esri World Imagery'
                }
            },
            layers: [{
                id: 'esri-satellite-layer',
                type: 'raster',
                source: 'esri-satellite',
                minzoom: 0,
                maxzoom: 19
            }]
        },
        dark: {
            version: 8,
            sources: {
                'esri-dark-base': {
                    type: 'raster',
                    tiles: ['{{ config('cargotrace.map.dark_base_url') }}'],
                    tileSize: 256,
                    attribution: 'Tiles &copy; Esri &mdash; World Dark Gray Canvas'
                },
                'esri-dark-ref': {
                    type: 'raster',
                    tiles: ['{{ config('cargotrace.map.dark_ref_url') }}'],
                    tileSize: 256
                }
            },
            layers: [
                { id: 'esri-dark-base-layer', type: 'raster', source: 'esri-dark-base', minzoom: 0, maxzoom: 16 },
                { id: 'esri-dark-ref-layer', type: 'raster', source: 'esri-dark-ref', minzoom: 0, maxzoom: 16, paint: { 'raster-opacity': 0.65 } }
            ]
        },
        light: {
            version: 8,
            sources: {
                'osm-light': {
                    type: 'raster',
                    tiles: ['{{ config('cargotrace.map.osm_url') }}'],
                    tileSize: 256,
                    attribution: '&copy; OpenStreetMap contributors'
                }
            },
            layers: [{
                id: 'osm-light-layer',
                type: 'raster',
                source: 'osm-light',
                minzoom: 0,
                maxzoom: 19
            }]
        }
    };

    // Initialize Map on Page Ready
    document.addEventListener('DOMContentLoaded', () => {
        initMap();
        startWorldClocks();

        // Check if query param ?country=XX is provided to auto-open drawer
        const urlParams = new URLSearchParams(window.location.search);
        const autoCountry = urlParams.get('country');
        if (autoCountry) {
            setTimeout(() => openCountryDrawer(autoCountry), 1000);
        }
    });

    function initMap() {
        map = new maplibregl.Map({
            container: 'maplibre-container',
            style: TILE_STYLES.dark,
            center: [106.88, -6.10], // Centered on Tanjung Priok, Jakarta
            zoom: 2.8,
            pitch: 35,
            bearing: 0,
            antialias: true,
            dragPan: true,
            scrollZoom: true,
            boxZoom: true,
            dragRotate: true,
            touchZoomRotate: true,
            doubleClickZoom: true,
            keyboard: true
        });

        // Keep map responsive when sidebar opens/closes
        const mapContainer = document.getElementById('maplibre-container');
        if (mapContainer && typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(() => {
                if (map) map.resize();
            }).observe(mapContainer);
        }

        // Set 3D Globe Projection
        map.on('style.load', () => {
            if (isGlobeProjection && map.setProjection) {
                try {
                    map.setProjection({ type: 'globe' });
                } catch(e) {
                    console.log('Globe projection fallback:', e);
                }
            }
            renderRoutesAndVessels();
            loadPortWeatherMarkers();
        });

        // Navigation and Scale Controls
        map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-left');
        map.addControl(new maplibregl.ScaleControl({ unit: 'nautical' }), 'bottom-left');
    }

    // Render Maritime Corridors & Animated Vessel Markers
    function renderRoutesAndVessels() {
        if (!map) return;

        // Clear existing custom vessel DOM markers
        customVesselMarkers.forEach(m => m.remove());
        customVesselMarkers = [];

        // Add Route Lines Source
        if (map.getSource('routes-source')) {
            map.getSource('routes-source').setData(geojsonData);
        } else {
            map.addSource('routes-source', {
                type: 'geojson',
                data: geojsonData
            });

            // Completed Segment: Solid Gold / Emerald Line
            map.addLayer({
                id: 'routes-completed-layer',
                type: 'line',
                source: 'routes-source',
                filter: ['==', 'segment', 'completed'],
                paint: {
                    'line-color': ['get', 'color'],
                    'line-width': 3.5,
                    'line-opacity': 0.9
                }
            });

            // Remaining Segment: Dashed Gray Line
            map.addLayer({
                id: 'routes-remaining-layer',
                type: 'line',
                source: 'routes-source',
                filter: ['==', 'segment', 'remaining'],
                paint: {
                    'line-color': '#94A3B8',
                    'line-width': 2,
                    'line-dasharray': [2, 2],
                    'line-opacity': 0.65
                }
            });
        }

        // Render Animated Vessel & Aircraft DOM Markers with Headings
        geojsonData.features.forEach(feature => {
            if (feature.geometry.type !== 'Point') return;

            const p = feature.properties;
            const coords = feature.geometry.coordinates;

            if (activeFilterMode !== 'ALL' && p.mode !== activeFilterMode) return;
            if (typeof activeStatusFilter !== 'undefined' && activeStatusFilter !== 'ALL') {
                if (activeStatusFilter === 'PREPARING' && !['CREATED', 'BOOKED', 'PICKED_UP'].includes(p.status)) return;
                if (activeStatusFilter === 'IN_TRANSIT' && p.status !== 'IN_TRANSIT') return;
                if (activeStatusFilter === 'DELIVERED' && p.status !== 'DELIVERED') return;
                if (activeStatusFilter === 'ISSUE' && !p.has_exception && !(p.delay_hours > 0)) return;
            }

            const el = document.createElement('div');
            el.className = 'vessel-marker cursor-pointer group relative';
            el.id = `vessel-marker-${p.id}`;

            const iconSvg = p.icon === 'plane' 
                ? `<svg class="w-6 h-6 text-cyan-300 drop-shadow" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>`
                : (p.icon === 'truck'
                    ? `<svg class="w-6 h-6 text-emerald-400 drop-shadow" viewBox="0 0 24 24" fill="currentColor"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>`
                    : `<svg class="w-6 h-6 text-amber-400 drop-shadow" viewBox="0 0 24 24" fill="currentColor"><path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.65 2.62.99 4 .99h2v-2h-2zM3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.34-.42-.6-.47L20 11V6c0-1.1-.9-2-2-2h-3V2h-2v2h-2V2H9v2H6c-1.1 0-2 .9-2 2v5l-1.28.27c-.26.05-.48.23-.6.47s-.14.52-.06.78L3.95 19zM6 6h12v5.62l-6-1.26-6 1.26V6z"/></svg>`);

            el.innerHTML = `
                <div class="relative flex flex-col items-center">
                    <div class="p-1 rounded-full bg-darkBg/95 border border-white/20 shadow-xl transform transition-transform duration-500 ease-out" style="transform: rotate(${p.heading || 0}deg);">
                        ${iconSvg}
                    </div>
                    <div class="absolute -bottom-1 w-3 h-3 rounded-full ${p.icon === 'plane' ? 'bg-cyan-400' : 'bg-amber-400'} opacity-40 animate-ping -z-10"></div>
                    <span class="mt-1 px-1.5 py-0.2 rounded bg-darkBg/90 border border-theme text-[9px] mono-font text-white font-bold whitespace-nowrap shadow">
                        ${p.progress_pct}%
                    </span>
                </div>
            `;

            // Click marker opens rich HUD
            el.onclick = (e) => {
                e.stopPropagation();
                openVesselHud(p, coords);
            };

            const marker = new maplibregl.Marker({ element: el })
                .setLngLat(coords)
                .addTo(map);

            customVesselMarkers.push(marker);

            // Render milestone markers at 25%, 50%, 75%
            if (p.milestones) {
                Object.entries(p.milestones).forEach(([pct, ms]) => {
                    const mEl = document.createElement('div');
                    mEl.className = 'w-2 h-2 rounded-full bg-accentGold/60 border border-darkBg cursor-pointer hover:scale-150 transition';
                    mEl.title = `Milestone ${pct}%: ${ms.label}`;
                    mEl.onclick = (ev) => {
                        ev.stopPropagation();
                        openVesselHud(p, coords);
                    };
                    const mMarker = new maplibregl.Marker({ element: mEl })
                        .setLngLat(ms.coords)
                        .addTo(map);
                    customVesselMarkers.push(mMarker);
                });
            }
        });
    }

    // Open Vessel HUD Cockpit Modal (Point B.3)
    function openVesselHud(p, coords) {
        selectedVesselId = p.id;
        document.getElementById('vhud-icon').innerText = p.icon === 'plane' ? '✈️' : (p.icon === 'truck' ? '🚚' : '🚢');
        document.getElementById('vhud-ref').innerText = p.order_number ? `${p.reference} • ${p.order_number}` : p.reference;
        document.getElementById('vhud-orig-city').innerText = p.origin_city;
        document.getElementById('vhud-dest-city').innerText = p.destination_city;
        document.getElementById('vhud-orig-flag').src = p.origin_flag || 'https://flagcdn.com/w40/id.png';
        document.getElementById('vhud-dest-flag').src = p.destination_flag || 'https://flagcdn.com/w40/nl.png';
        document.getElementById('vhud-progress').innerText = `${p.progress_pct}%`;
        document.getElementById('vhud-progress-bar').style.width = `${p.progress_pct}%`;
        document.getElementById('vhud-cargo').innerText = p.cargo;
        document.getElementById('vhud-carrier').innerText = `${p.carrier} (${p.mode})${p.route_note ? ' • ' + p.route_note : ''}`;
        document.getElementById('vhud-eta').innerText = p.eta || 'Calculating';
        document.getElementById('vhud-status').innerText = p.status;
        document.getElementById('vhud-detail-link').href = `/shipments/${p.id}`;

        const excBox = document.getElementById('vhud-exception-box');
        if (p.has_exception) {
            excBox.classList.remove('hidden');
            document.getElementById('vhud-exc-type').innerText = `⚠️ ${p.exception_type || 'INCIDENT'}`;
            document.getElementById('vhud-exc-desc').innerText = p.exception_desc || 'Pemeriksaan dokumen & koordinasi rute aktif.';
        } else {
            excBox.classList.add('hidden');
        }

        const followBtn = document.getElementById('vhud-follow-btn');
        followBtn.innerText = (followingShipmentId === p.id) ? 'Lepas Kamera' : 'Ikuti Kapal';

        document.getElementById('vessel-hud-modal').classList.remove('hidden');

        if (coords) {
            map.flyTo({ center: coords, zoom: 6.5, pitch: 45, duration: 2000 });
        }
    }

    function closeVesselHud() {
        document.getElementById('vessel-hud-modal').classList.add('hidden');
    }

    function toggleFollowVesselHud() {
        if (followingShipmentId === selectedVesselId) {
            stopFollowing();
            document.getElementById('vhud-follow-btn').innerText = 'Ikuti Kapal';
        } else {
            const target = geojsonData.features.find(f => f.properties?.id === selectedVesselId && f.geometry.type === 'Point');
            if (target) {
                startFollowing(selectedVesselId, target.properties.reference);
                document.getElementById('vhud-follow-btn').innerText = 'Lepas Kamera';
            }
        }
    }

    function selectShipmentFromCard(id, lon, lat) {
        const target = geojsonData.features.find(f => f.properties?.id === id && f.geometry.type === 'Point');
        if (target) {
            openVesselHud(target.properties, [lon, lat]);
        }
    }

    // Follow Vessel Mode (Camera Lock)
    function startFollowing(id, ref) {
        followingShipmentId = id;
        document.getElementById('follow-hud').classList.remove('hidden');
        document.getElementById('follow-vessel-ref').innerText = ref;
    }

    function stopFollowing() {
        followingShipmentId = null;
        document.getElementById('follow-hud').classList.add('hidden');
    }

    // Fly to Strategic Chokepoint (Idea #1)
    function flyToChokepoint(cp) {
        map.flyTo({
            center: cp.coords,
            zoom: 6.8,
            pitch: 50,
            bearing: 20,
            duration: 2500,
            essential: true
        });

        // Flash notification popup
        new maplibregl.Popup({ closeOnClick: true })
            .setLngLat(cp.coords)
            .setHTML(`
                <div class="p-3 bg-darkSurface text-white rounded-xl border border-theme text-xs space-y-1">
                    <div class="font-bold font-mono text-accentGold flex items-center justify-between">
                        <span>${cp.name}</span>
                        <span class="text-[9px] px-1.5 rounded bg-brandBlue/20 text-brandBlue">${cp.status}</span>
                    </div>
                    <p class="text-gray-300">${cp.advisory}</p>
                    <div class="text-[10px] text-gray-400 font-mono">Dampak: ${cp.impacted_routes}</div>
                </div>
            `)
            .addTo(map);
    }

    // Toggle Mode Comparison (Idea #4: Sea vs Air vs Multimodal)
    async function toggleRouteComparison() {
        isComparisonActive = !isComparisonActive;
        const modal = document.getElementById('comparison-modal');

        if (!isComparisonActive) {
            modal.classList.add('hidden');
            if (map.getSource('comparison-source')) {
                map.removeLayer('comparison-lines');
                map.removeSource('comparison-source');
            }
            return;
        }

        modal.classList.remove('hidden');
        try {
            const res = await fetch('/api/map/compare-routes?origin=IDJKT&destination=NLRTM');
            if (!res.ok) return;
            const data = await res.json();

            document.getElementById('comp-route-title').innerText = `${data.origin.city} (ID) &rarr; ${data.destination.city} (${data.destination.country})`;

            const compFeatures = [];
            const listEl = document.getElementById('comp-modes-list');
            listEl.innerHTML = '';

            Object.entries(data.modes).forEach(([key, m]) => {
                compFeatures.push({
                    type: 'Feature',
                    geometry: { type: 'LineString', coordinates: m.coordinates },
                    properties: { color: m.color, mode: key }
                });

                listEl.innerHTML += `
                    <div class="p-2.5 rounded-xl bg-darkBg border border-theme space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-white flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: ${m.color}"></span>
                                <span>${m.label}</span>
                            </span>
                            <span class="text-accentGold font-bold">${m.transit_days} Hari</span>
                        </div>
                        <div class="text-[10px] text-gray-400 flex justify-between">
                            <span>Biaya: ~USD ${m.cost_usd_est.toLocaleString()}</span>
                            <span>Emisi CO2: ${m.co2_kg_per_ton} kg/ton</span>
                        </div>
                        <div class="text-[10px] text-emerald-400">${m.sustainability}</div>
                    </div>
                `;
            });

            if (map.getSource('comparison-source')) {
                map.getSource('comparison-source').setData({ type: 'FeatureCollection', features: compFeatures });
            } else {
                map.addSource('comparison-source', { type: 'geojson', data: { type: 'FeatureCollection', features: compFeatures } });
                map.addLayer({
                    id: 'comparison-lines',
                    type: 'line',
                    source: 'comparison-source',
                    paint: {
                        'line-color': ['get', 'color'],
                        'line-width': 4,
                        'line-opacity': 0.85
                    }
                });
            }

            map.flyTo({ center: [65.0, 20.0], zoom: 3, duration: 2500 });
        } catch(e) {
            console.log('Error comparing routes:', e);
        }
    }

    // Presentation Demo Auto-Tour (Idea #10 - UAS Showstopper)
    function startPresentationTour() {
        if (isTourRunning) {
            stopPresentationTour();
            return;
        }

        isTourRunning = true;
        document.getElementById('btn-demo-tour').innerText = '⏹ Hentikan Tur';
        const banner = document.getElementById('tour-banner');
        const narration = document.getElementById('tour-narration');
        const indicator = document.getElementById('tour-step-indicator');
        banner.classList.remove('hidden');

        // Step 1: Global View (Spinning Globe)
        indicator.innerText = 'Langkah 1/5: Tinjauan Samudra Global';
        narration.innerText = '1. Selamat datang di CargoTrace Global: Memantau 17 konsinyasi ekspor Indonesia melintasi jalur laut dan udara internasional.';
        map.flyTo({ center: [100.0, 10.0], zoom: 2.2, pitch: 30, bearing: 0, duration: 3000 });

        // Step 2: Fly to Indonesian Origin Port (Tanjung Priok)
        tourTimeout = setTimeout(() => {
            indicator.innerText = 'Langkah 2/5: Pusat Pelabuhan Asal Indonesia';
            narration.innerText = '2. Terbang ke Pelabuhan Tanjung Priok (Jakarta): Pintu gerbang utama ekspor kopi Gayo, batik Solo, dan mebel jati Jepara ke pasar Eropa dan Asia.';
            map.flyTo({ center: [106.88, -6.10], zoom: 8.5, pitch: 50, bearing: 30, duration: 3500 });
        }, 5000);

        // Step 3: Fly through Selat Malaka corridor
        tourTimeout = setTimeout(() => {
            indicator.innerText = 'Langkah 3/5: Transit Selat Malaka';
            narration.innerText = '3. Menelusuri Selat Malaka & Selat Singapura: Kapal kargo melaju dengan rotasi haluan (heading) dinamis dan interpolasi telemetri per detik.';
            map.flyTo({ center: [101.50, 2.50], zoom: 6.0, pitch: 45, bearing: -20, duration: 4000 });
        }, 11000);

        // Step 4: Fly to Suez & Red Sea Chokepoint
        tourTimeout = setTimeout(() => {
            indicator.innerText = 'Langkah 4/5: Chokepoint Terusan Suez';
            narration.innerText = '4. Melewati Selat Bab-el-Mandeb & Terusan Suez: Sistem mendeteksi peringatan maritim otomatis untuk kapal tujuan Eropa.';
            map.flyTo({ center: [33.50, 27.50], zoom: 5.5, pitch: 45, bearing: 10, duration: 4500 });
        }, 17000);

        // Step 5: Land at Port of Rotterdam & Open Country Profile
        tourTimeout = setTimeout(() => {
            indicator.innerText = 'Langkah 5/5: Pelabuhan Tujuan Rotterdam & Profil Negara';
            narration.innerText = '5. Berlabuh di Port of Rotterdam (Belanda): Membuka profil negara dengan Bendera, Lambang Negara resmi, kurs valas, dan dokumen ekspor EUR.1 & EUDR.';
            map.flyTo({ center: [4.13, 51.95], zoom: 7.5, pitch: 40, bearing: 0, duration: 4000 });
            setTimeout(() => {
                openCountryDrawer('NL', 'Netherlands');
            }, 3000);
        }, 23000);

        // Completion
        tourTimeout = setTimeout(() => {
            narration.innerText = 'Tur presentasi selesai! Anda dapat menjelajahi peta bebas atau menguji pencarian negara lain.';
        }, 32000);
    }

    function stopPresentationTour() {
        if (tourTimeout) clearTimeout(tourTimeout);
        isTourRunning = false;
        document.getElementById('btn-demo-tour').innerHTML = '<span>🎬</span><span>Tur Rute Global</span>';
        document.getElementById('tour-banner').classList.add('hidden');
    }

    // Open Country Profile Drawer with Official Flags & Coat of Arms (Point C)
    async function openCountryDrawer(countryCode, countryName = '') {
        const drawer = document.getElementById('country-drawer');
        const code = countryCode.toUpperCase();

        document.getElementById('drawer-flag').src = `https://flagcdn.com/w80/${code.toLowerCase()}.png`;
        document.getElementById('drawer-name').innerText = countryName || code;
        drawer.classList.remove('-translate-x-full');

        try {
            const res = await fetch(`/api/map/country/${code}`);
            if (!res.ok) return;
            const data = await res.json();

            // Flags and Official Name
            document.getElementById('drawer-flag').src = data.flag_svg || `https://flagcdn.com/w80/${code.toLowerCase()}.png`;
            document.getElementById('drawer-name').innerText = `${data.name_id} (${data.common_name})`;
            document.getElementById('drawer-official').innerText = data.official_name;

            // Coat of Arms (Point C.2)
            const coatContainer = document.getElementById('drawer-coat-container');
            const coatImg = document.getElementById('drawer-coat-img');
            const coatText = document.getElementById('drawer-coat-text');

            if (data.coat_of_arms) {
                coatContainer.classList.remove('hidden');
                coatImg.src = data.coat_of_arms;
                coatImg.classList.remove('hidden');
                coatText.innerText = `Lambang Negara ${data.common_name}`;
            } else {
                // If coat of arms is not available, show flag only and DO NOT fabricate fake ones
                coatImg.classList.add('hidden');
                coatText.innerText = 'Lambang negara tidak tersedia pada database resmi Wikimedia Commons.';
            }

            // Exchange rate & Local Time
            document.getElementById('drawer-exchange').innerText = data.exchange_rate_text;
            startCountryClock(data.timezone);

            // Metadata
            document.getElementById('drawer-capital').innerText = data.capital;
            document.getElementById('drawer-pop').innerText = `${data.population_formatted} Jiwa`;
            document.getElementById('drawer-tz').innerText = data.timezone;
            document.getElementById('drawer-dial-drive').innerText = `${data.dialing_code} &bull; Stir ${data.driving_side}`;

            // Weather from Open-Meteo
            if (data.capital_weather) {
                document.getElementById('drawer-weather-temp').innerText = `${data.capital_weather.temperature_c}°C &bull; ${data.capital_weather.condition}`;
                document.getElementById('drawer-weather-wind').innerText = `Angin: ${data.capital_weather.wind_speed_kmh} km/h`;
            }

            // Customs Public Holidays (Nager.Date)
            const holList = document.getElementById('drawer-holidays-list');
            holList.innerHTML = (data.holidays || []).map(h => `
                <div class="p-2 rounded bg-darkBg/60 border border-theme flex justify-between items-center">
                    <div>
                        <span class="text-white font-medium block">${h.name}</span>
                        <span class="text-[10px] text-gray-400 font-mono">${h.date}</span>
                    </div>
                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/20 text-amber-300 font-mono">${h.impact}</span>
                </div>
            `).join('') || '<div class="text-gray-400 text-[10px]">Tidak ada libur terdekat.</div>';

            // Export Documents Checklist (Point C.3)
            const docList = document.getElementById('drawer-docs-list');
            docList.innerHTML = (data.export_documents || []).map(d => `
                <div class="p-2 rounded bg-darkBg/60 border border-theme flex items-center gap-2">
                    <span class="text-emerald-400 font-bold">✓</span>
                    <span class="text-gray-200 text-[11px]">${d}</span>
                </div>
            `).join('');

            // Ports list
            const portList = document.getElementById('drawer-ports-list');
            portList.innerHTML = (data.ports || []).map(p => `
                <div onclick="map.flyTo({ center: [${p.longitude}, ${p.latitude}], zoom: 8, duration: 2000 })" class="p-2 rounded bg-darkBg/60 border border-theme flex justify-between items-center cursor-pointer hover:border-brandBlue transition">
                    <span class="text-white font-medium">${p.name}</span>
                    <span class="text-[10px] mono-font text-accentGold">${p.code}</span>
                </div>
            `).join('') || '<div class="text-gray-400 text-[10px]">Belum ada pelabuhan terdaftar.</div>';

            // Shipments list
            const shipList = document.getElementById('drawer-shipments-list');
            shipList.innerHTML = (data.shipments || []).map(s => `
                <div onclick="openShipmentFromDrawer(${s.id})" class="p-2.5 rounded bg-darkBg/60 border border-theme hover:border-brandBlue cursor-pointer transition space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold font-mono text-brandBlue">${s.reference}</span>
                        <span class="text-[10px] px-1.5 rounded bg-brandBlue/20 text-brandBlue mono-font">${s.status}</span>
                    </div>
                    <div class="text-[11px] text-gray-300 truncate">${s.cargo_type} (${(s.weight_kg / 1000).toFixed(1)} Ton)</div>
                </div>
            `).join('') || '<div class="text-gray-400 text-[10px]">Tidak ada pengiriman aktif ke negara ini.</div>';

            // Related News list
            const newsList = document.getElementById('drawer-news-list');
            newsList.innerHTML = (data.news || []).map(n => `
                <div class="p-2 rounded bg-darkBg/60 border border-theme space-y-0.5">
                    <a href="${n.source_url || '#'}" target="_blank" class="text-white font-medium hover:underline line-clamp-1">${n.title}</a>
                    <div class="text-[9px] text-gray-400 font-mono">${n.source_name || 'Berita Maritim'} &bull; ${n.published_at ? n.published_at.substring(0, 10) : ''}</div>
                </div>
            `).join('') || '<div class="text-gray-400 text-[10px]">Belum ada berita spesifik.</div>';

            // Fly camera to country capital
            if (data.capital_coords && data.capital_coords.length === 2) {
                map.flyTo({ center: [data.capital_coords[1], data.capital_coords[0]], zoom: 5.2, duration: 2500 });
            }

        } catch(e) {
            console.log('Error opening country drawer:', e);
        }
    }

    function closeCountryDrawer() {
        document.getElementById('country-drawer').classList.add('-translate-x-full');
    }

    function openShipmentFromDrawer(id) {
        const feature = geojsonData.features.find(f => f.properties?.id === id && f.geometry.type === 'Point');
        if (feature) {
            openVesselHud(feature.properties, feature.geometry.coordinates);
        }
    }

    let countryClockInterval = null;
    function startCountryClock(tz) {
        if (countryClockInterval) clearInterval(countryClockInterval);
        function update() {
            try {
                const now = new Date();
                const str = new Intl.DateTimeFormat('en-GB', {
                    timeZone: tz,
                    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
                }).format(now);
                document.getElementById('drawer-local-clock').innerText = `${str} (${tz.split('/')[1] || tz})`;
            } catch(e) {
                document.getElementById('drawer-local-clock').innerText = 'UTC Active';
            }
        }
        update();
        countryClockInterval = setInterval(update, 1000);
    }

    // Geocoding & Typo-Tolerant Country/Port Search (Point C.1)
    function handleMapSearch(query) {
        const resultsEl = document.getElementById('search-results');
        const clean = query.trim().toLowerCase();

        if (clean.length < 2) {
            resultsEl.classList.add('hidden');
            return;
        }

        const matches = [];

        // Indonesian and English country aliases mapping
        const countryAliases = {
            'belanda': 'NL', 'netherlands': 'NL', 'holland': 'NL',
            'jerman': 'DE', 'germany': 'DE', 'deutschland': 'DE',
            'inggris': 'GB', 'united kingdom': 'GB', 'uk': 'GB', 'britania': 'GB',
            'amerika': 'US', 'united states': 'US', 'usa': 'US', 'as': 'US',
            'jepang': 'JP', 'japan': 'JP',
            'uni emirat arab': 'AE', 'uae': 'AE', 'dubai': 'AE',
            'arab saudi': 'SA', 'saudi': 'SA', 'saudi arabia': 'SA',
            'singapura': 'SG', 'singapore': 'SG',
            'tiongkok': 'CN', 'china': 'CN', 'shanghai': 'CN',
            'australia': 'AU', 'sydney': 'AU',
            'india': 'IN', 'mumbai': 'IN',
            'malaysia': 'MY',
            'indonesia': 'ID', 'jakarta': 'ID', 'priok': 'ID'
        };

        // Check aliases
        Object.entries(countryAliases).forEach(([alias, code]) => {
            if (alias.includes(clean) || clean.includes(alias)) {
                if (!matches.some(m => m.code === code)) {
                    matches.push({ type: 'NEGARA', name: `${alias.toUpperCase()} (${code})`, code: code });
                }
            }
        });

        // Search destination countries
        destinationCountries.forEach(c => {
            if (c.country_name.toLowerCase().includes(clean) || c.country_code.toLowerCase().includes(clean)) {
                if (!matches.some(m => m.code === c.country_code)) {
                    matches.push({ type: 'NEGARA', name: c.country_name, code: c.country_code });
                }
            }
        });

        // Search ports
        [...originPorts, ...destinationPorts].forEach(p => {
            if (p.name.toLowerCase().includes(clean) || p.city.toLowerCase().includes(clean) || p.code.toLowerCase().includes(clean)) {
                matches.push({ type: 'PELABUHAN', name: `${p.name} (${p.code})`, city: p.city, lat: p.latitude, lon: p.longitude, country_code: p.country_code });
            }
        });

        // Search shipments
        geojsonData.features.forEach(f => {
            if (f.geometry.type === 'Point') {
                const p = f.properties;
                if (p.reference.toLowerCase().includes(clean) || p.cargo.toLowerCase().includes(clean)) {
                    matches.push({ type: 'KONSINYASI', name: `${p.reference} - ${p.cargo}`, lon: f.geometry.coordinates[0], lat: f.geometry.coordinates[1], id: p.id });
                }
            }
        });

        if (matches.length === 0) {
            resultsEl.innerHTML = `<div class="p-3 text-gray-400 text-center">Tidak ada hasil untuk "${query}"</div>`;
            resultsEl.classList.remove('hidden');
            return;
        }

        resultsEl.innerHTML = matches.slice(0, 6).map(m => `
            <div class="p-2.5 hover:bg-brandBlue/15 cursor-pointer flex items-center justify-between text-xs transition" onclick="selectSearchResult(${JSON.stringify(m).replace(/"/g, '&quot;')})">
                <span class="font-medium text-white">${m.name}</span>
                <span class="text-[9px] mono-font px-1.5 py-0.5 rounded bg-darkBg border border-theme text-gray-400">${m.type}</span>
            </div>
        `).join('');

        resultsEl.classList.remove('hidden');
    }

    function clearSearch() {
        document.getElementById('map-search').value = '';
        document.getElementById('search-results').classList.add('hidden');
    }

    function selectSearchResult(item) {
        clearSearch();
        if (item.type === 'NEGARA') {
            openCountryDrawer(item.code, item.name);
        } else if (item.type === 'PELABUHAN') {
            map.flyTo({ center: [item.lon, item.lat], zoom: 8.5, duration: 2500 });
            openCountryDrawer(item.country_code);
        } else if (item.type === 'KONSINYASI') {
            selectShipmentFromCard(item.id, item.lon, item.lat);
        }
    }

    // Real Open-Meteo Port Weather
    async function loadPortWeatherMarkers() {
        if (!isWeatherActive || !map) return;
        weatherMarkers.forEach(m => m.remove());
        weatherMarkers = [];

        const portsToPoll = [
            { name: 'Tanjung Priok (JKT)', lat: -6.10, lon: 106.88 },
            { name: 'Tanjung Perak (SUB)', lat: -7.20, lon: 112.73 },
            { name: 'Belawan (BLW)', lat: 3.78, lon: 98.69 },
            { name: 'Port of Singapore', lat: 1.26, lon: 103.82 },
            { name: 'Port of Rotterdam', lat: 51.92, lon: 4.47 },
            { name: 'Port of Shanghai', lat: 31.23, lon: 121.47 },
            { name: 'Jebel Ali (Dubai)', lat: 25.01, lon: 55.06 },
            { name: 'Port of Tokyo', lat: 35.65, lon: 139.77 },
        ];

        for (const port of portsToPoll) {
            try {
                const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${port.lat}&longitude=${port.lon}&current=temperature_2m,wind_speed_10m,weather_code`);
                if (!res.ok) continue;
                const data = await res.json();
                const cur = data.current;

                const temp = Math.round(cur.temperature_2m);
                const wind = Math.round(cur.wind_speed_10m);

                const el = document.createElement('div');
                el.className = 'port-weather-tag px-2 py-0.5 rounded-full bg-darkBg/95 border border-brandBlue/30 text-[10px] font-mono text-gray-200 shadow flex items-center gap-1 cursor-pointer hover:scale-105 transition';
                el.innerHTML = `
                    <span class="text-accentGold">⚓ ${port.name.split(' ')[0]}</span>
                    <span class="text-white font-bold">${temp}&deg;C</span>
                    <span class="text-gray-400 text-[8px]">${wind}km/h</span>
                `;

                el.onclick = () => {
                    map.flyTo({ center: [port.lon, port.lat], zoom: 8.5, duration: 2000 });
                };

                const marker = new maplibregl.Marker({ element: el })
                    .setLngLat([port.lon, port.lat])
                    .addTo(map);

                weatherMarkers.push(marker);
            } catch(e) {
                console.log('Open-Meteo poll fallback for', port.name);
            }
        }
    }

    // Projection & Layer Toggles
    function toggleProjection() {
        if (!map || !map.setProjection) return;
        isGlobeProjection = !isGlobeProjection;
        const newProj = isGlobeProjection ? 'globe' : 'mercator';
        map.setProjection({ type: newProj });
        document.getElementById('proj-label').innerText = isGlobeProjection ? 'Mode: 3D Globe' : 'Mode: 2D Mercator';
    }

    // Gentle Auto-Rotation for 3D Globe (pauses on user interaction)
    let globeSpinEnabled = true;
    let userInteracting = false;

    window.toggleGlobeSpin = function () {
        globeSpinEnabled = !globeSpinEnabled;
        const btn = document.getElementById('btn-spin-globe');
        if (btn) btn.textContent = globeSpinEnabled ? '🌐 Putar Globe: Nyala' : '⏸️ Putar Globe: Mati';
    };

    if (typeof map !== 'undefined' && map) {
        map.on('mousedown', () => { userInteracting = true; });
        map.on('touchstart', () => { userInteracting = true; });
        map.on('mouseup', () => { userInteracting = false; });
        map.on('touchend', () => { userInteracting = false; });
    }

    setInterval(() => {
        if (!map || !globeSpinEnabled || !isGlobeProjection || userInteracting || document.hidden) return;
        const c = map.getCenter();
        c.lng -= 0.45;
        map.easeTo({ center: c, duration: 950, easing: t => t });
    }, 1000);

    // Real-time 15s sync from /api/map/shipments without resetting camera
    setInterval(async () => {
        if (!map || document.hidden) return;
        try {
            const res = await fetch('/api/map/shipments', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const liveGeo = await res.json();
            if (liveGeo && Array.isArray(liveGeo.features)) {
                currentGeoJson = liveGeo;
                if (map.getSource('shipments-source')) {
                    map.getSource('shipments-source').setData(currentGeoJson);
                }
            }
        } catch (e) {}
    }, 15000);

    function switchTileLayer(mode) {
        if (!map || mode === currentTileMode) return;
        currentTileMode = mode;

        ['satellite', 'dark', 'light'].forEach(m => {
            document.getElementById(`btn-tile-${m}`).className = (m === mode)
                ? 'px-2.5 py-1.5 rounded bg-brandBlue text-darkBg font-bold transition flex items-center gap-1.5 text-left'
                : 'px-2.5 py-1.5 rounded text-gray-300 hover:text-white transition flex items-center gap-1.5 text-left';
        });

        map.setStyle(TILE_STYLES[mode]);
    }

    function toggleNauticalLayer() {
        if (!map) return;
        isNauticalActive = !isNauticalActive;
        document.getElementById('nautical-check').innerText = isNauticalActive ? '☑' : '☐';

        if (isNauticalActive) {
            if (!map.getSource('openseamap')) {
                map.addSource('openseamap', {
                    type: 'raster',
                    tiles: ['https://tiles.openseamap.org/seamark/{z}/{x}/{y}.png'],
                    tileSize: 256
                });
            }
            if (!map.getLayer('openseamap-layer')) {
                map.addLayer({
                    id: 'openseamap-layer',
                    type: 'raster',
                    source: 'openseamap',
                    minzoom: 0,
                    maxzoom: 18
                });
            }
        } else {
            if (map.getLayer('openseamap-layer')) {
                map.removeLayer('openseamap-layer');
            }
        }
    }

    function toggleWeatherLayer() {
        isWeatherActive = !isWeatherActive;
        document.getElementById('weather-check').innerText = isWeatherActive ? '☑' : '☐';
        if (isWeatherActive) {
            loadPortWeatherMarkers();
        } else {
            weatherMarkers.forEach(m => m.remove());
            weatherMarkers = [];
        }
    }

    let activeStatusFilter = 'ALL';

    function setStatusFilter(status) {
        activeStatusFilter = status || 'ALL';
        renderRoutesAndVessels();
    }

    function resetMapView() {
        if (!map) return;
        map.flyTo({ center: [106.88, -6.10], zoom: 2.8, pitch: isGlobeProjection ? 35 : 0, bearing: 0, duration: 900 });
    }

    function fitAllShipments() {
        if (!map || !geojsonData || !geojsonData.features) return;
        const pts = geojsonData.features.filter(f => f.geometry && f.geometry.type === 'Point').map(f => f.geometry.coordinates);
        if (!pts.length) return;
        const bounds = new maplibregl.LngLatBounds(pts[0], pts[0]);
        pts.forEach(c => bounds.extend(c));
        map.fitBounds(bounds, { padding: 60, maxZoom: 6, duration: 900 });
    }

    function setModeFilter(mode) {
        activeFilterMode = mode;
        ['all', 'sea', 'air', 'truck'].forEach(m => {
            const el = document.getElementById(`btn-mode-${m}`);
            if (!el) return;
            if (m.toUpperCase() === mode) {
                el.className = 'px-3 py-1 rounded bg-brandBlue text-darkBg font-bold transition';
            } else {
                el.className = 'px-3 py-1 rounded text-gray-300 hover:text-white transition';
            }
        });
        renderRoutesAndVessels();
    }

    // Voyage Replay Scrubber (Point B.4)
    function handleReplayScrub(val) {
        const pct = parseInt(val);
        document.getElementById('replay-pct-label').innerText = `${pct}%`;

        geojsonData.features.forEach(feature => {
            if (feature.geometry.type !== 'Point') return;
            const p = feature.properties;
            const pts = p.route_points;
            if (!pts || pts.length < 2) return;

            const targetIdx = Math.min(Math.floor((pct / 100) * (pts.length - 1)), pts.length - 1);
            const targetCoords = pts[targetIdx];

            const marker = customVesselMarkers.find(m => m.getElement() && m.getElement().id === `vessel-marker-${p.id}`);
            if (marker) {
                marker.setLngLat(targetCoords);
            }
        });
    }

    function toggleReplayPlay() {
        const btn = document.getElementById('btn-replay-play');
        const scrubber = document.getElementById('voyage-scrubber');

        if (replayInterval) {
            clearInterval(replayInterval);
            replayInterval = null;
            btn.innerText = '▶';
        } else {
            btn.innerText = '❚❚';
            replayInterval = setInterval(() => {
                let cur = parseInt(scrubber.value);
                if (cur >= 100) cur = 0;
                else cur += 2;
                scrubber.value = cur;
                handleReplayScrub(cur);
            }, 300);
        }
    }

    function resetReplay() {
        if (replayInterval) {
            clearInterval(replayInterval);
            replayInterval = null;
            document.getElementById('btn-replay-play').innerText = '▶';
        }
        document.getElementById('voyage-scrubber').value = 60;
        handleReplayScrub(60);
    }

    function toggleFullscreen() {
        const el = document.getElementById('map-wrapper');
        if (!document.fullscreenElement) {
            el.requestFullscreen().catch(err => alert(`Fullscreen error: ${err.message}`));
        } else {
            document.exitFullscreen();
        }
    }

    // Live World Clocks (Jakarta, Singapore, Tokyo, Dubai, Rotterdam, New York)
    function startWorldClocks() {
        function update() {
            const now = new Date();
            const formatTime = (tz) => new Intl.DateTimeFormat('en-GB', {
                timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            }).format(now);

            document.getElementById('clock-jkt').innerText = formatTime('Asia/Jakarta');
            document.getElementById('clock-sin').innerText = formatTime('Asia/Singapore');
            document.getElementById('clock-tyo').innerText = formatTime('Asia/Tokyo');
            document.getElementById('clock-dxb').innerText = formatTime('Asia/Dubai');
            document.getElementById('clock-rtm').innerText = formatTime('Europe/Amsterdam');
            document.getElementById('clock-nyc').innerText = formatTime('America/New_York');
        }
        update();
        setInterval(update, 1000);
    }
</script>
@endsection
