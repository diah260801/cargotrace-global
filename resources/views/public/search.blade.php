<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Export Reference Search - CargoTrace Global</title>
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

    <div class="w-full max-w-2xl space-y-6">

        <div class="text-center space-y-2">
            <h1 class="text-3xl font-bold font-['Bricolage_Grotesque'] text-white">CargoTrace Global</h1>
            <p class="text-xs text-gray-400">Enter your Indonesian Export Reference Number (e.g. CT-2411-0001)</p>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('public.search') }}" class="flex gap-2">
            <input type="text" name="ref" value="{{ $reference ?? 'CT-2411-0001' }}" placeholder="CT-YYMM-NNNN" required class="flex-1 px-4 py-3 rounded-xl bg-darkSurface border border-darkBorder text-sm font-mono text-white focus:outline-none focus:border-brandBlue shadow-lg">
            <button type="submit" class="px-6 py-3 rounded-xl bg-brandBlue text-darkBg font-bold text-xs uppercase tracking-wider hover:brightness-110 shadow-lg transition">
                Track
            </button>
        </form>

        @if(!empty($reference))
            @if($shipment)
            <div class="bg-darkSurface border border-darkBorder rounded-2xl p-6 shadow-2xl space-y-5">
                <div class="flex justify-between items-start border-b border-darkBorder pb-4">
                    <div>
                        <span class="text-[10px] font-mono uppercase text-gray-400 block">Export Shipment</span>
                        <h2 class="text-2xl font-bold font-mono text-brandBlue">{{ $shipment->reference }}</h2>
                        <div class="text-xs text-gray-300 mt-1">
                            {{ $shipment->origin?->city }} &rarr; {{ $shipment->destination?->city }} ({{ $shipment->destination?->country_code }})
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold border bg-amber-500/20 text-amber-300 border-amber-500/40">
                        {{ $shipment->status }}
                    </span>
                </div>

                <div class="p-3.5 rounded-xl bg-darkBg border border-darkBorder text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Carrier:</span>
                        <span class="font-bold text-white">{{ $shipment->carrier?->name }} ({{ $shipment->carrier?->mode }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Estimated Arrival (ETA):</span>
                        <span class="font-bold text-accentGold font-mono">
                            {{ \Carbon\Carbon::parse($eta['estimated_arrival'])->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>

                @if($shipment->share_token)
                <div class="text-center pt-2">
                    <a href="{{ route('public.track', $shipment->share_token) }}" class="inline-flex items-center gap-1.5 text-xs text-accentGold hover:underline font-mono">
                        <span>Open Full Public Tracking Page &rarr;</span>
                    </a>
                </div>
                @endif
            </div>
            @else
            <div class="p-8 text-center bg-darkSurface border border-darkBorder rounded-2xl text-xs text-gray-400">
                No active export shipment found for reference <span class="font-mono text-white">{{ $reference }}</span>.
            </div>
            @endif
        @endif

        <div class="text-center text-xs text-gray-500">
            <a href="{{ route('login') }}" class="text-brandBlue hover:underline">Sign In as Staff / Exporter</a>
        </div>

    </div>

</body>
</html>
