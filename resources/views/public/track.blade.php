<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Tracking - {{ $shipment->reference }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        brandBlue: '#9DB0FF',
                        accentGold: '#E3B95F',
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
            background-image: radial-gradient(circle at 50% 10%, rgba(18, 73, 143, 0.25) 0%, transparent 60%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center p-4 sm:p-6 lg:p-10">

    <div class="w-full max-w-3xl space-y-6">

        <!-- Public Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brandBlue/15 border border-brandBlue/30 text-brandBlue text-xs font-mono">
                <span>🌐 Public Live Tracking Link</span>
            </div>
            <h1 class="text-3xl font-bold font-['Bricolage_Grotesque'] text-white">CargoTrace Global</h1>
            <p class="text-xs text-gray-400">Secure real-time transit visibility for Indonesian export freight</p>
        </div>

        <!-- Main Tracking Card -->
        <div class="bg-darkSurface/90 border border-darkBorder rounded-2xl p-6 shadow-2xl space-y-6">

            <!-- Route Summary -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-darkBorder pb-5">
                <div>
                    <span class="text-[10px] font-mono uppercase text-gray-400 block">Export Tracking Reference</span>
                    <span class="text-2xl font-bold font-mono text-brandBlue">{{ $shipment->reference }}</span>
                    <div class="text-xs text-gray-300 mt-1">
                        Carrier: <span class="font-bold text-white">{{ $shipment->carrier?->name }}</span>
                        ({{ $shipment->carrier?->mode === 'AIR' ? '✈️ Air Cargo' : ($shipment->carrier?->mode === 'TRUCK' ? '🚚 Overland Truck' : '🚢 Ocean Container') }})
                    </div>
                </div>

                <div class="text-right">
                    <span class="text-[10px] font-mono uppercase text-gray-400 block">Current Status</span>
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
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold border {{ $statusClass }}">
                        {{ $shipment->status }}
                    </span>
                </div>
            </div>

            <!-- Ports & ETA Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-xl bg-darkBg/60 border border-darkBorder text-xs">
                <div>
                    <span class="text-[10px] uppercase font-mono text-gray-400 block">Origin (Indonesia)</span>
                    <span class="font-bold text-white text-sm block">{{ $shipment->origin?->city }}</span>
                    <span class="text-gray-400 text-[11px]">{{ $shipment->origin?->name }}</span>
                </div>
                <div class="flex items-center justify-center">
                    <div class="text-center font-mono text-[11px] text-accentGold">
                        {{ $shipment->carrier?->mode === 'AIR' ? '✈️ Flight Corridor' : ($shipment->carrier?->mode === 'TRUCK' ? '🚚 Road Corridor' : '🚢 Maritime Lane') }}
                        <div class="w-24 h-0.5 bg-brandBlue/30 mx-auto my-1 relative">
                            <span class="w-2 h-2 rounded-full bg-accentGold absolute left-1/2 -top-0.75 -translate-x-1/2"></span>
                        </div>
                    </div>
                </div>
                <div class="sm:text-right">
                    <span class="text-[10px] uppercase font-mono text-gray-400 block">Destination</span>
                    <span class="font-bold text-white text-sm block">{{ $shipment->destination?->city }} ({{ $shipment->destination?->country_code }})</span>
                    <span class="text-gray-400 text-[11px]">{{ $shipment->destination?->name }}</span>
                </div>
            </div>

            <!-- ETA Banner -->
            <div class="p-3.5 rounded-xl bg-gradient-to-r from-brandBlue/15 to-transparent border border-brandBlue/30 flex items-center justify-between text-xs">
                <div>
                    <span class="font-bold text-white">Estimated Time of Arrival (ETA):</span>
                    <span class="font-mono text-sm text-accentGold font-bold ml-2">
                        {{ \Carbon\Carbon::parse($eta['estimated_arrival'])->format('d F Y - H:i') }}
                    </span>
                </div>
                <div>
                    @if($eta['is_delayed'])
                    <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        Delayed +{{ $eta['total_delay_hours'] }}h
                    </span>
                    @else
                    <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        On Schedule
                    </span>
                    @endif
                </div>
            </div>

            <!-- Timeline of NORMAL Events (Redacted for privacy) -->
            <div class="space-y-3 pt-2">
                <h3 class="text-xs font-mono uppercase text-gray-400 font-bold">Verified Waypoints & Progress</h3>
                <div class="space-y-3">
                    @forelse($normalEvents as $ev)
                    <div class="p-3 rounded-lg bg-darkBg border border-darkBorder flex items-start justify-between text-xs">
                        <div class="space-y-0.5">
                            <div class="font-bold text-white font-mono flex items-center gap-2">
                                <span>{{ $ev->location_name }}</span>
                                @if($ev->milestone_percentage)
                                <span class="px-1.5 py-0.2 rounded bg-accentGold/20 text-accentGold text-[10px]">
                                    {{ $ev->milestone_percentage }}% Milestone
                                </span>
                                @endif
                            </div>
                            <p class="text-gray-300 text-[11px]">{{ $ev->description }}</p>
                        </div>
                        <span class="text-[10px] font-mono text-gray-500 shrink-0">
                            {{ $ev->recorded_at?->format('d M H:i') }}
                        </span>
                    </div>
                    @empty
                    <div class="text-xs text-gray-500">Tracking updates are being synchronized with satellite telemetry.</div>
                    @endforelse
                </div>
            </div>

            <!-- Privacy Notice -->
            <div class="pt-4 border-t border-darkBorder text-[10px] text-gray-500 text-center leading-relaxed">
                🔒 Privacy Protection Notice: Commercial details (shipper identity, gross tonnage, cargo value, internal exceptions) are protected and redacted from public view under international maritime compliance.
            </div>

        </div>

        <div class="text-center text-xs text-gray-500">
            Powered by CargoTrace Global &bull; Indonesian Export Visibility Engine
        </div>

    </div>

</body>
</html>
