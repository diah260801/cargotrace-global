@extends('layouts.app')

@section('title', 'Performance Report & Cargo Load')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="border-b border-theme pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">Performance Report &amp; Cargo Load Management</h1>
            <p class="text-xs text-gray-400 mt-1">
                Operational KPI overview in English, cargo weight distribution by transport mode, and live route weather conditions.
            </p>
        </div>
        <div class="flex items-center gap-2 self-start">
            <span class="px-3 py-1.5 rounded-full text-xs font-mono bg-brandBlue/20 text-brandBlue border border-brandBlue/30">
                Total Shipments: {{ $total }}
            </span>
            <button type="button" onclick="window.print()" class="no-print px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white text-xs font-semibold shadow hover:opacity-90 transition">
                Print / Save PDF
            </button>
        </div>
    </div>

    <!-- 1. Performance Report (English) -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="border-b border-theme pb-2 flex items-center justify-between">
            <h2 class="text-base font-bold text-white font-mono uppercase">Performance Report (EN)</h2>
            <span class="text-xs text-gray-400 font-mono">Computed from live database</span>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-darkBg/60 border border-theme">
                <div class="text-xs text-gray-400 font-mono">On-Time Delivery Rate</div>
                <div class="text-2xl font-bold text-emerald-400 font-mono mt-1">{{ $onTimeRate }}%</div>
            </div>
            <div class="p-4 rounded-xl bg-darkBg/60 border border-theme">
                <div class="text-xs text-gray-400 font-mono">Active Shipments</div>
                <div class="text-2xl font-bold text-brandBlue font-mono mt-1">{{ $active }}</div>
            </div>
            <div class="p-4 rounded-xl bg-darkBg/60 border border-theme">
                <div class="text-xs text-gray-400 font-mono">Delivered Shipments</div>
                <div class="text-2xl font-bold text-accentGold font-mono mt-1">{{ $delivered }}</div>
            </div>
            <div class="p-4 rounded-xl bg-darkBg/60 border border-theme">
                <div class="text-xs text-gray-400 font-mono">Average Delay</div>
                <div class="text-2xl font-bold text-white font-mono mt-1">{{ $avgDelayHours }} hrs</div>
            </div>
        </div>
    </div>

    <!-- 2. Cargo Load Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <div class="border-b border-theme pb-2 flex items-center justify-between">
                <h2 class="text-base font-bold text-white font-mono uppercase">Cargo Load Management</h2>
                <span class="text-xs font-mono text-accentGold font-bold">
                    {{ number_format($totalWeightKg, 0) }} kg &bull; {{ number_format($totalVolumeM3, 1) }} m&sup3;
                </span>
            </div>

            <div class="space-y-4 text-xs">
                @php
                    $modeLabels = ['SEA' => '🚢 Sea Freight (Ocean)', 'AIR' => '✈️ Air Freight (Aviation)', 'TRUCK' => '🚚 Overland Truck (Road)'];
                    $modeColors = ['SEA' => 'bg-sky-400', 'AIR' => 'bg-pink-400', 'TRUCK' => 'bg-amber-400'];
                @endphp
                @foreach($loadByMode as $mKey => $kg)
                @php $pct = $totalWeightKg > 0 ? round(($kg / $totalWeightKg) * 100, 1) : 0; @endphp
                <div>
                    <div class="flex justify-between mb-1.5 font-mono">
                        <span class="text-white font-semibold">{{ $modeLabels[$mKey] }} ({{ $countByMode[$mKey] }} shipments)</span>
                        <span class="text-gray-400">{{ number_format($kg, 0) }} kg ({{ $pct }}%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-darkBg overflow-hidden">
                        <div class="h-full {{ $modeColors[$mKey] }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Live Weather Conditions -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <div class="border-b border-theme pb-2 flex items-center justify-between">
                <h2 class="text-base font-bold text-white font-mono uppercase">Route Weather Conditions</h2>
                <span class="text-xs text-gray-400 font-mono">Open-Meteo Live</span>
            </div>

            <div id="report-weather-grid" class="grid grid-cols-2 gap-3 text-xs">
                <div class="col-span-2 text-gray-400 font-mono">Loading live weather for major hubs...</div>
            </div>
        </div>
    </div>

    <!-- 4. Cargo Load Breakdown Table -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="border-b border-theme pb-2 flex items-center justify-between">
            <h2 class="text-base font-bold text-white font-mono uppercase">Cargo Load Breakdown by Shipment</h2>
            <span class="text-xs text-gray-400 font-mono">{{ $shipments->count() }} records</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] font-mono uppercase text-gray-400 border-b border-theme">
                    <tr>
                        <th class="py-2.5 pr-3">Reference</th>
                        <th class="py-2.5 pr-3">Cargo</th>
                        <th class="py-2.5 pr-3">Route</th>
                        <th class="py-2.5 pr-3">Mode</th>
                        <th class="py-2.5 pr-3 text-right">Weight (kg)</th>
                        <th class="py-2.5 pr-3 text-right">Volume (m&sup3;)</th>
                        <th class="py-2.5 pr-3">Status</th>
                        <th class="py-2.5 text-right">Delay</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-theme/40">
                    @forelse($shipments as $s)
                    @php
                        $mode = strtoupper($s->carrier?->mode ?? 'SEA');
                        $modeIcon = $mode === 'AIR' ? '✈️' : ($mode === 'TRUCK' ? '🚚' : '🚢');
                    @endphp
                    <tr class="hover:bg-darkBg/30">
                        <td class="py-2.5 pr-3 font-mono font-bold text-brandBlue">
                            <a href="{{ route('shipments.show', $s->id) }}" class="hover:underline">{{ $s->reference }}</a>
                        </td>
                        <td class="py-2.5 pr-3 text-white">{{ $s->cargo_type }}</td>
                        <td class="py-2.5 pr-3 text-gray-300">{{ $s->origin?->city ?? '-' }} &rarr; {{ $s->destination?->city ?? '-' }}</td>
                        <td class="py-2.5 pr-3 font-mono">{{ $modeIcon }} {{ $mode }}</td>
                        <td class="py-2.5 pr-3 font-mono text-right text-white">{{ number_format((float) ($s->weight_kg ?? 0), 0) }}</td>
                        <td class="py-2.5 pr-3 font-mono text-right text-gray-300">{{ number_format((float) ($s->volume_m3 ?? 0), 1) }}</td>
                        <td class="py-2.5 pr-3 font-mono">{{ $s->status }}</td>
                        <td class="py-2.5 font-mono text-right {{ ($s->manual_shift_hours ?? 0) > 0 ? 'text-rose-400 font-bold' : 'text-emerald-400' }}">
                            {{ ($s->manual_shift_hours ?? 0) > 0 ? '+' . $s->manual_shift_hours . 'h' : 'On Time' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-6 text-center text-gray-400 font-mono">No shipment load records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { size: A4 landscape; margin: 12mm; }
        header, nav, .no-print, #animated-bg { display: none !important; }
        body { background: #ffffff !important; color: #111827 !important; }
        .bg-surface, .bg-darkBg\/60 { background: #ffffff !important; border: 1px solid #cbd5e1 !important; box-shadow: none !important; }
        .text-white, .text-gray-300, .text-gray-400 { color: #111827 !important; }
    }
</style>

<script>
    (async function () {
        const box = document.getElementById('report-weather-grid');
        if (!box) return;
        const hubs = [
            ['Jakarta (IDJKT)', -6.10, 106.88],
            ['Surabaya (IDSUB)', -7.21, 112.73],
            ['Rotterdam (NLRTM)', 51.95, 4.14],
            ['Tokyo (JPTYO)', 35.45, 139.65],
            ['Sydney (AUSYD)', -33.85, 151.25],
            ['Singapore (SGSIN)', 1.26, 103.82]
        ];
        const cards = [];
        for (const [name, lat, lon] of hubs) {
            try {
                const r = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,wind_speed_10m,weather_code`);
                if (r.ok) {
                    const j = await r.json();
                    const t = Math.round(j.current.temperature_2m);
                    const w = Math.round(j.current.wind_speed_10m);
                    const c = j.current.weather_code;
                    const desc = c === 0 ? 'Clear' : (c < 4 ? 'Partly Cloudy' : (c < 60 ? 'Fog / Drizzle' : 'Rain / Storm'));
                    cards.push(`<div class="p-3 rounded-xl bg-darkBg/60 border border-theme">
                        <div class="font-bold text-white">${name}</div>
                        <div class="font-mono text-brandBlue mt-1">${t}&deg;C &bull; ${w} km/h</div>
                        <div class="text-[10px] text-gray-400">${desc}</div>
                    </div>`);
                }
            } catch (e) {}
        }
        if (cards.length) box.innerHTML = cards.join('');
    })();
</script>
@endsection
