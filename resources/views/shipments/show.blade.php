@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->reference)

@section('content')
<div class="space-y-6">

    <!-- Top Action & Meta Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shipments.index') }}" class="text-xs text-brandBlue hover:underline">&larr; Back to Shipments</a>
                <span class="text-gray-500">/</span>
                <span class="text-xs text-gray-400 font-mono">{{ $shipment->reference }}</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white mt-1 flex items-center gap-3">
                <span>{{ $shipment->reference }}</span>
                @php
                    $statusClass = match($shipment->status) {
                        'CREATED' => 'bg-slate-500/20 text-slate-300 border-slate-500/40',
                        'BOOKED' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                        'PICKED_UP' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40',
                        'IN_TRANSIT' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                        'DELIVERED' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                        default => 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                    };
                @endphp
                <span class="text-xs px-3 py-1 rounded-full font-mono font-bold border {{ $statusClass }}">
                    {{ $shipment->status }}
                </span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                {{ $shipment->cargo_type }} &bull; Consignee: <span class="text-white">{{ $shipment->customer?->name }}</span>
            </p>
        </div>

        <!-- Document Shortcuts & Public Sharing -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Printable Export Documents Dropdown -->
            <div class="relative group">
                <button class="px-3.5 py-2 rounded-lg bg-darkBg border border-theme text-xs font-medium text-white flex items-center gap-1.5 hover:border-brandBlue transition">
                    <svg class="w-4 h-4 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Print Documents</span>
                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="absolute right-0 mt-1 w-52 bg-darkSurface border border-theme rounded-xl shadow-2xl p-1.5 hidden group-hover:block z-30 text-xs space-y-1">
                    <a href="{{ route('documents.invoice', $shipment->id) }}" target="_blank" class="block px-3 py-2 rounded hover:bg-brandBlue/15 text-gray-200">
                        📄 Commercial Invoice
                    </a>
                    <a href="{{ route('documents.packing-list', $shipment->id) }}" target="_blank" class="block px-3 py-2 rounded hover:bg-brandBlue/15 text-gray-200">
                        📦 Export Packing List
                    </a>
                    <a href="{{ route('documents.bill-of-lading', $shipment->id) }}" target="_blank" class="block px-3 py-2 rounded hover:bg-brandBlue/15 text-gray-200">
                        📑 {{ $shipment->carrier?->mode === 'AIR' ? 'Air Waybill (AWB)' : ($shipment->carrier?->mode === 'TRUCK' ? 'Road Waybill (CMR)' : 'Ocean Bill of Lading (B/L)') }}
                    </a>
                    <a href="{{ route('documents.customs-checklist', $shipment->id) }}" target="_blank" class="block px-3 py-2 rounded hover:bg-brandBlue/15 text-accentGold">
                        📋 Customs Clearance Checklist
                    </a>
                </div>
            </div>

            <!-- Public Share Token Generation/Revoke -->
            @can('share', $shipment)
                @if($shipment->share_token)
                <div class="flex items-center gap-1">
                    <a href="{{ route('public.track', $shipment->share_token) }}" target="_blank" class="px-3 py-2 rounded-lg bg-accentGold/20 border border-accentGold/40 text-accentGold text-xs font-mono font-bold flex items-center gap-1 hover:bg-accentGold/30 transition">
                        <span>🔗 Public Link Active</span>
                    </a>
                    <form action="{{ route('shipments.revoke', $shipment->id) }}" method="POST" onsubmit="return confirm('Revoke public tracking link?');">
                        @csrf
                        <button type="submit" class="px-2.5 py-2 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs hover:bg-rose-500/25 transition" title="Revoke Link">
                            Revoke
                        </button>
                    </form>
                </div>
                @else
                <form action="{{ route('shipments.share', $shipment->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow transition flex items-center gap-1">
                        <span>Generate Public Link</span>
                    </button>
                </form>
                @endif
            @endcan
        </div>
    </div>

    <!-- Stepper Lifecycle Progress -->
    @php
        $steps = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
        $currentIdx = array_search($shipment->status, $steps);
        if ($currentIdx === false) $currentIdx = 3;
    @endphp
    <div class="bg-surface border border-theme rounded-xl p-4 shadow-sm">
        <div class="flex items-center justify-between max-w-4xl mx-auto relative">
            <div class="absolute left-6 right-6 top-1/2 -translate-y-1/2 h-0.5 bg-darkBorder -z-0"></div>
            @foreach($steps as $idx => $step)
            @php
                $isCompleted = $idx <= $currentIdx;
                $isCurrent = $idx === $currentIdx;
            @endphp
            <div class="flex flex-col items-center relative z-10">
                <div class="w-8 h-8 rounded-full flex items-center justify-center font-mono text-xs font-bold transition
                    {{ $isCompleted ? 'bg-brandBlue text-darkBg ring-4 ring-brandBlue/20 shadow-lg' : 'bg-darkBg border border-theme text-gray-500' }}">
                    {{ $idx + 1 }}
                </div>
                <span class="text-[10px] font-mono mt-1.5 uppercase font-medium {{ $isCompleted ? 'text-white' : 'text-gray-500' }}">
                    {{ str_replace('_', ' ', $step) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Main Grid: Leaflet Map (Left) + ETA & Weather Widgets (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Column 1 & 2: Leaflet World Map Container -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-surface border border-theme rounded-2xl p-4 shadow-lg space-y-3">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-white font-mono uppercase">
                            {{ $shipment->carrier?->mode === 'AIR' ? '✈️ Aviation Flight Route' : ($shipment->carrier?->mode === 'TRUCK' ? '🚚 Overland Trucking Corridor' : '🚢 Maritime Shipping Corridor') }}
                        </span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-darkBg border border-theme mono-font text-brandBlue">
                            {{ $shipment->origin?->city }} &rarr; {{ $shipment->destination?->city }}
                        </span>
                    </div>
                    <div class="text-[10px] text-gray-400 font-mono">
                        OpenStreetMap &bull; Leaflet.js
                    </div>
                </div>

                @if(isset($routeMeta) && !empty($routeMeta['route_note']))
                <div class="px-3 py-2 rounded-xl text-xs font-mono border {{ ($routeMeta['route_available'] ?? true) ? 'bg-darkBg/60 border-theme text-cyan-300' : 'bg-amber-500/15 border-amber-500/40 text-amber-300' }}">
                    {{ $routeMeta['route_note'] }}
                </div>
                @endif

                <!-- Leaflet Interactive Map Div -->
                <div id="shipment-map" class="w-full h-96 rounded-xl border border-darkBorder overflow-hidden bg-darkBg"></div>

                <!-- Map Info Banner -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1 text-xs">
                    <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Carrier</div>
                        <div class="font-bold text-white">{{ $shipment->carrier?->name }}</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Voyage Mode</div>
                        <div class="font-bold text-brandBlue">{{ $shipment->carrier?->mode }}</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Origin Port</div>
                        <div class="font-bold text-white">{{ $shipment->origin?->name }}</div>
                    </div>
                    <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                        <div class="text-[10px] text-gray-400">Destination Port</div>
                        <a href="{{ route('map.index') }}?country={{ $shipment->destination?->country_code }}" class="font-bold text-accentGold hover:underline flex items-center gap-1.5 mt-0.5" title="Buka Profil Negara {{ $shipment->destination?->country_name }} di Peta 3D">
                            <img src="https://flagcdn.com/w20/{{ strtolower($shipment->destination?->country_code ?? 'id') }}.png" class="w-4 h-3 object-cover rounded shadow border border-white/20">
                            <span>{{ $shipment->destination?->name }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tracking Events Timeline (Append-Only) -->
            <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-2">
                        <span>{{ __('ui.timeline') }}</span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-darkBg border border-theme text-gray-400">Append-Only</span>
                    </h3>
                    <span class="text-xs text-gray-400 font-mono">{{ $shipment->trackingEvents->count() }} Events</span>
                </div>

                @can('update', $shipment)
                @if(!$shipment->isTerminal())
                @php
                    $nextStatuses = match($shipment->status) {
                        'CREATED' => ['CREATED', 'BOOKED', 'CANCELLED'],
                        'BOOKED' => ['BOOKED', 'PICKED_UP', 'CANCELLED'],
                        'PICKED_UP' => ['PICKED_UP', 'IN_TRANSIT'],
                        'IN_TRANSIT' => ['IN_TRANSIT', 'DELIVERED'],
                        default => [$shipment->status],
                    };
                @endphp
                <form method="POST" action="{{ route('shipments.tracking', $shipment->id) }}" class="p-3.5 rounded-xl bg-darkBg/60 border border-theme space-y-2.5 text-xs">
                    @csrf
                    <div class="font-mono text-[10px] uppercase text-cyan-300 font-bold">Perbarui Status &amp; Catat Peristiwa Perjalanan</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <select name="status_at_time" required class="px-2.5 py-2 rounded-lg bg-darkBg border border-theme text-white font-mono">
                            @foreach($nextStatuses as $ns)
                            <option value="{{ $ns }}" {{ $ns === $shipment->status ? 'selected' : '' }}>{{ $ns }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="location_name" placeholder="Lokasi saat ini (mis. Pelabuhan Tanjung Priok)" required class="sm:col-span-2 px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" name="description" placeholder="Catatan perjalanan / serah terima logistik..." required class="flex-1 px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition shrink-0">Catat Event</button>
                    </div>
                </form>
                @endif
                @endcan

                <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-darkBorder">
                    @forelse($shipment->trackingEvents as $ev)
                    <div class="relative group">
                        <!-- Dot -->
                        <div class="absolute -left-6 top-1.5 w-3.5 h-3.5 rounded-full border-2 border-darkSurface transition
                            {{ $ev->kind === 'EXCEPTION' ? 'bg-rose-500 ring-4 ring-rose-500/20' : ($loop->first ? 'bg-brandBlue ring-4 ring-brandBlue/20 animate-pulse' : 'bg-gray-500') }}">
                        </div>

                        <div class="bg-darkBg/60 border border-theme rounded-xl p-3 space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-white font-mono flex items-center gap-1.5">
                                    <span>{{ $ev->location_name }}</span>
                                    @if($ev->milestone_percentage)
                                    <span class="px-1.5 py-0.2 rounded bg-accentGold/20 text-accentGold text-[10px]">
                                        {{ $ev->milestone_percentage }}% Milestone
                                    </span>
                                    @endif
                                    @if($ev->kind === 'EXCEPTION')
                                    <span class="px-1.5 py-0.2 rounded bg-rose-500/20 text-rose-300 text-[10px]">
                                        EXCEPTION
                                    </span>
                                    @endif
                                </span>
                                <span class="text-[10px] font-mono text-gray-400">
                                    {{ $ev->recorded_at?->format('d M Y H:i') }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-300 leading-relaxed">{{ $ev->description }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-gray-400 py-3">No tracking events recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Column 3: ETA Analysis & Weather & ESG Carbon Card -->
        <div class="space-y-4">

            <!-- ETA Analysis Card -->
            <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <h3 class="text-sm font-bold text-white font-mono uppercase">ETA & Delay Analysis</h3>
                    @php
                        $sevBadge = match($eta['severity']) {
                            'HIGH' => 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                            'MEDIUM' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                            'LOW' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                            default => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] mono-font border font-bold {{ $sevBadge }}">
                        {{ $eta['severity'] }}
                    </span>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between text-gray-400">
                        <span>Expected Arrival:</span>
                        <span class="font-mono text-white">{{ \Carbon\Carbon::parse($eta['expected_arrival'])->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Manual Schedule Shift:</span>
                        <span class="font-mono text-white">+{{ $eta['manual_shift_hours'] }} hrs</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Active Exceptions Delay:</span>
                        <span class="font-mono text-rose-400">+{{ $eta['active_exception_delay_hours'] }} hrs</span>
                    </div>
                    <div class="pt-2 border-t border-theme flex justify-between items-center">
                        <span class="font-bold text-white">Final Calculated ETA:</span>
                        <span class="font-mono text-sm font-bold text-accentGold">
                            {{ \Carbon\Carbon::parse($eta['estimated_arrival'])->format('d M Y H:i') }}
                        </span>
                    </div>
                    <div class="text-[10px] text-gray-400 leading-tight pt-1">
                        Group Threshold: Scenario B (18 hrs). Delay &gt; 18h triggers HIGH alert.
                    </div>
                </div>
            </div>

            <!-- Live Weather at Destination Port (Open-Meteo Integration) -->
            @if($destWeather)
            <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                        <span>Destination Weather</span>
                    </h3>
                    <span class="text-[9px] mono-font px-1.5 py-0.5 rounded
                        {{ $destWeather['is_simulated'] ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                        {{ $destWeather['source'] }}
                    </span>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <div>
                        <div class="text-2xl font-bold font-mono text-white">{{ $destWeather['temperature_c'] }}&deg;C</div>
                        <div class="text-xs text-gray-300 mt-0.5">{{ $destWeather['condition'] }}</div>
                        <div class="text-[10px] text-gray-400">Feels like {{ $destWeather['apparent_temp_c'] }}&deg;C</div>
                    </div>
                    <div class="text-right text-xs space-y-1">
                        <div class="text-gray-400">Wind: <span class="font-mono text-white">{{ $destWeather['wind_speed_kmh'] }} km/h</span></div>
                        <div class="text-gray-400">Humidity: <span class="font-mono text-white">{{ $destWeather['humidity_pct'] }}%</span></div>
                        @php
                            $riskClass = match($destWeather['risk_level']) {
                                'HIGH_RISK' => 'text-rose-400 font-bold',
                                'MODERATE_RISK' => 'text-amber-400 font-bold',
                                default => 'text-emerald-400',
                            };
                        @endphp
                        <div class="text-[10px] {{ $riskClass }}">Maritime Risk: {{ $destWeather['risk_level'] }}</div>
                    </div>
                </div>
            </div>
            @endif

            <!-- ESG Carbon Footprint Impact Card (Innovation Idea) -->
            <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                        <span>🌱 ESG Carbon Impact</span>
                    </h3>
                    <span class="text-[10px] mono-font px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-bold">
                        Rating: {{ $carbon['green_rating'] }}
                    </span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-gray-400">
                        <span>Route Great-Circle Distance:</span>
                        <span class="font-mono text-white">{{ number_format($carbon['distance_km']) }} km</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Consignment Weight:</span>
                        <span class="font-mono text-white">{{ $carbon['weight_tons'] }} tons</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Emission Factor:</span>
                        <span class="font-mono text-white">{{ $carbon['factor_g_per_ton_km'] }} g CO2/ton-km</span>
                    </div>
                    <div class="pt-2 border-t border-theme flex justify-between font-bold text-white">
                        <span>Total Voyage CO2:</span>
                        <span class="font-mono text-emerald-400">{{ number_format($carbon['total_co2_kg']) }} kg</span>
                    </div>
                    <div class="text-[10px] text-gray-400">
                        Carbon offset requirement: <span class="text-accentGold font-bold">{{ $carbon['trees_to_offset_yearly'] }} mature trees</span> per year.
                    </div>
                </div>
            </div>

            <!-- Cargo Spec Details -->
            <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
                <div class="border-b border-theme pb-2">
                    <h3 class="text-sm font-bold text-white font-mono uppercase">Export Manifest</h3>
                </div>
                <div class="space-y-2 text-xs">
                    @foreach($shipment->items as $it)
                    <div class="p-2.5 rounded-lg bg-darkBg/60 border border-theme space-y-1">
                        <div class="font-medium text-white">{{ $it->description }}</div>
                        <div class="flex justify-between text-[10px] text-gray-400 font-mono">
                            <span>HS: {{ $it->hs_code ?? 'N/A' }}</span>
                            <span>{{ $it->quantity }} {{ $it->unit }}</span>
                            <span class="text-accentGold">${{ number_format($it->total_value, 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const originLat = {{ $shipment->origin?->latitude ?? -6.1044 }};
        const originLon = {{ $shipment->origin?->longitude ?? 106.8833 }};
        const destLat = {{ $shipment->destination?->latitude ?? 51.95 }};
        const destLon = {{ $shipment->destination?->longitude ?? 4.13 }};
        const mode = "{{ $shipment->carrier?->mode ?? 'SEA' }}";
        const rawRoute = @json($routeCoordinates);

        // Map base layers (Esri Dark Gray Canvas - no API key / no watermark)
        const darkBase = L.tileLayer('{{ config('cargotrace.map.dark_base_url') }}', {
            attribution: 'Tiles &copy; Esri &mdash; World Dark Gray Canvas',
            maxZoom: 16
        });
        const darkRef = L.tileLayer('{{ config('cargotrace.map.dark_ref_url') }}', {
            maxZoom: 16,
            opacity: 0.65
        });
        const cartoDark = L.layerGroup([darkBase, darkRef]);
        const esriSatellite = L.tileLayer('{{ config('cargotrace.map.satellite_url') }}', {
            attribution: 'Tiles &copy; Esri World Imagery',
            maxZoom: 19
        });

        // Initialize Map with Dark Gray Canvas theme by default
        const map = L.map('shipment-map', {
            center: [(originLat + destLat)/2, (originLon + destLon)/2],
            zoom: 3,
            layers: [cartoDark]
        });

        L.control.layers({
            "🌌 Esri Dark Gray": cartoDark,
            "🛰️ Esri Satellite": esriSatellite
        }).addTo(map);

        // Realistic Route Polyline (Never draw fake straight line when route is unavailable)
        const hasValidRoute = Array.isArray(rawRoute) && rawRoute.length >= 2;
        const latlngs = hasValidRoute ? rawRoute.map(p => [p[0], p[1]]) : [];

        // Completed vs remaining segment
        const progressPct = {{ match($shipment->status) {
            'CREATED' => 5,
            'BOOKED' => 15,
            'PICKED_UP' => 30,
            'IN_TRANSIT' => 60,
            'DELIVERED' => 100,
            default => 50,
        } }};

        let targetIdx = 0;
        if (hasValidRoute) {
            targetIdx = Math.min(Math.floor((progressPct / 100) * (latlngs.length - 1)), latlngs.length - 1);
            const completedSegment = latlngs.slice(0, targetIdx + 1);
            const remainingSegment = latlngs.slice(targetIdx);

            if (completedSegment.length >= 2) {
                L.polyline(completedSegment, {
                    color: '{{ $shipment->status === 'DELIVERED' ? '#10B981' : ($shipment->carrier?->mode === 'TRUCK' ? '#F97316' : '#E3B95F') }}',
                    weight: 3.5,
                    opacity: 0.9
                }).addTo(map);
            }

            if (remainingSegment.length > 1 && '{{ $shipment->status }}' !== 'DELIVERED') {
                L.polyline(remainingSegment, {
                    color: mode === 'TRUCK' ? '#FB923C' : '#94A3B8',
                    weight: 2,
                    dashArray: '4, 8',
                    opacity: 0.75
                }).addTo(map);
            }
        }

        // Port markers
        L.circleMarker([originLat, originLon], { radius: 7, fillColor: '#9DB0FF', color: '#fff', weight: 2, fillOpacity: 1 }).addTo(map)
            .bindPopup("<b>Origin Gateway: {{ $shipment->origin?->name }}</b><br>{{ $shipment->origin?->city }}, Indonesia");

        L.circleMarker([destLat, destLon], { radius: 7, fillColor: '#E3B95F', color: '#fff', weight: 2, fillOpacity: 1 }).addTo(map)
            .bindPopup("<b>Destination: {{ $shipment->destination?->name }}</b><br>{{ $shipment->destination?->city }}, {{ $shipment->destination?->country_name }}");

        // Vehicle position & heading
        const currentCoord = hasValidRoute ? (latlngs[targetIdx] || [originLat, originLon]) : [originLat, originLon];
        const nextCoord = hasValidRoute ? (latlngs[Math.min(targetIdx + 1, latlngs.length - 1)] || currentCoord) : currentCoord;

        // Calculate heading bearing
        const dLon = (nextCoord[1] - currentCoord[1]) * Math.PI / 180;
        const lat1 = currentCoord[0] * Math.PI / 180;
        const lat2 = nextCoord[0] * Math.PI / 180;
        const y = Math.sin(dLon) * Math.cos(lat2);
        const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLon);
        const bearing = (Math.atan2(y, x) * 180 / Math.PI + 360) % 360;

        const vehicleSvg = mode === 'AIR'
            ? `<div style="transform: rotate(${bearing}deg);"><svg class="w-7 h-7 text-cyan-300 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg></div>`
            : (mode === 'TRUCK'
                ? `<div><svg class="w-7 h-7 text-orange-400 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg></div>`
                : `<div style="transform: rotate(${bearing}deg);"><svg class="w-7 h-7 text-amber-400 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor"><path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.65 2.62.99 4 .99h2v-2h-2zM3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.34-.42-.6-.47L20 11V6c0-1.1-.9-2-2-2h-3V2h-2v2h-2V2H9v2H6c-1.1 0-2 .9-2 2v5l-1.28.27c-.26.05-.48.23-.6.47s-.14.52-.06.78L3.95 19zM6 6h12v5.62l-6-1.26-6 1.26V6z"/></svg></div>`);

        const vehicleIcon = L.divIcon({
            html: vehicleSvg,
            className: 'vessel-live-icon',
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        L.marker(currentCoord, { icon: vehicleIcon }).addTo(map)
            .bindPopup(`<b>{{ $shipment->reference }} &bull; ${progressPct}% Complete</b><br>{{ $shipment->carrier?->name }}<br>Heading: ${Math.round(bearing)}&deg;<br><span style="font-size:10px;color:#94A3B8;">Estimasi posisi berdasarkan status/jadwal (belum ada GPS/AIS real-time)</span>`)
            .openPopup();

        // Fit bounds to route if available, otherwise fit to origin & destination markers
        const fullBounds = hasValidRoute
            ? L.polyline(latlngs).getBounds()
            : L.latLngBounds([[originLat, originLon], [destLat, destLon]]);
        map.fitBounds(fullBounds, { padding: [40, 40] });
    });
</script>
@endpush
@endsection
