<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nst Track &bull; International Logistics &amp; Global Tracking</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg: linear-gradient(135deg, #1b1429 0%, #241938 55%, #1d1630 100%);
            --surface: #2a1f40;
            --inner: #211833;
            --border: #423363;
            --ink: #F6F7FF;
            --muted: #C4B5DC;
        }
        html.light {
            --bg: linear-gradient(135deg, #e5e8fb 0%, #efe4f7 50%, #f9e2ef 100%);
            --surface: #f6effa;
            --inner: #ece0f4;
            --border: #dfc8ea;
            --ink: #27324A;
            --muted: #5A6782;
        }
        body { background: var(--bg); color: var(--ink); font-family: system-ui, -apple-system, sans-serif; }
        .card-box { background-color: var(--surface); border-color: var(--border); }
        .inner-box { background-color: var(--inner); border-color: var(--border); }
        .muted-txt { color: var(--muted); }
        @keyframes cardIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .card-anim { animation: cardIn 0.4s ease both; transition: transform 0.2s ease; }
        .card-anim:hover { transform: translateY(-2px); }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }
    </script>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased">

    <header class="border-b card-box px-4 sm:px-6 py-3.5 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/logo.svg') }}" alt="Nst Track Logo" class="w-9 h-9 rounded-xl shadow-sm">
                <div>
                    <span class="font-bold text-base tracking-tight block leading-none bg-gradient-to-r from-sky-400 to-pink-400 bg-clip-text text-transparent">Nst Track</span>
                    <span class="text-[11px] muted-txt">International Logistics</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 text-xs sm:text-sm">
                <button id="theme-toggle" type="button" class="px-3 py-1.5 rounded-lg border inner-box hover:opacity-85 transition" title="Ganti Mode Terang / Gelap">
                    ☀️ / 🌙
                </button>
                <a href="{{ route('public.search') }}" class="px-3 py-1.5 rounded-lg border inner-box hover:opacity-85 transition">
                    Lacak Resi
                </a>
                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg border inner-box hover:opacity-85 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold shadow hover:opacity-90 transition">
                    Daftar
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 space-y-10 flex-1">
        <!-- Hero -->
        <section class="rounded-3xl border card-box p-7 sm:p-12 shadow-xl card-anim text-center space-y-5">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold border inner-box text-pink-400">
                International Shipment &amp; Global Tracking
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">
                Nst Track &mdash; Pengiriman Antar Negara Lebih Mudah
            </h1>
            <p class="text-sm sm:text-base muted-txt max-w-2xl mx-auto">
                Pantau pengiriman laut, udara, dan darat antar negara melalui peta 2D interaktif &amp; pelacakan satelit, kelola muatan &amp; laporan kinerja, serta bandingkan mata uang setiap negara tujuan.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-sm shadow-lg hover:opacity-90 transition">
                    Daftar Akun Baru
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl border inner-box font-semibold text-sm hover:opacity-85 transition">
                    Masuk Portal
                </a>
                <a href="{{ route('public.search') }}" class="px-6 py-3 rounded-xl border inner-box font-semibold text-sm hover:opacity-85 transition">
                    Lacak Pengiriman
                </a>
            </div>
        </section>

        <!-- Live Stats Bar -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border card-box p-5 card-anim">
                <div class="text-xs muted-txt font-mono">Total Pengiriman</div>
                <div class="text-2xl font-bold font-mono text-sky-400 mt-1">{{ $totalShipments }}</div>
            </div>
            <div class="rounded-2xl border card-box p-5 card-anim">
                <div class="text-xs muted-txt font-mono">Titik Asal</div>
                <div class="text-2xl font-bold font-mono text-pink-400 mt-1">{{ $originCount }}</div>
            </div>
            <div class="rounded-2xl border card-box p-5 card-anim">
                <div class="text-xs muted-txt font-mono">Negara / Pelabuhan Tujuan</div>
                <div class="text-2xl font-bold font-mono text-sky-400 mt-1">{{ $destCount }}</div>
            </div>
            <div class="rounded-2xl border card-box p-5 card-anim">
                <div class="text-xs muted-txt font-mono">Total Muatan</div>
                <div class="text-2xl font-bold font-mono text-pink-400 mt-1">{{ $totalTonnage }} Ton</div>
            </div>
        </section>

        <!-- Sample Active Shipments -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Pengiriman Internasional Terkini</h2>
                <a href="{{ route('public.search') }}" class="text-xs font-semibold text-sky-400 hover:underline">Lacak Berdasarkan Resi &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($sampleShipments as $s)
                @php
                    $mode = strtoupper($s->carrier?->mode ?? 'SEA');
                    $icon = $mode === 'AIR' ? '✈️' : ($mode === 'TRUCK' ? '🚚' : '🚢');
                @endphp
                <div class="rounded-2xl border card-box p-4 space-y-2 card-anim">
                    <div class="flex items-center justify-between text-xs font-mono">
                        <span class="font-bold text-sky-400">{{ $icon }} {{ $s->reference }}</span>
                        <span class="px-2 py-0.5 rounded-full border inner-box text-[10px]">{{ $s->status }}</span>
                    </div>
                    <div class="text-sm font-semibold">
                        {{ $s->origin?->city ?? '-' }} &rarr; {{ $s->destination?->city ?? '-' }} ({{ $s->destination?->country_code ?? '-' }})
                    </div>
                    <div class="text-xs muted-txt">{{ $s->cargo_type }} &bull; {{ number_format($s->weight_kg) }} kg</div>
                </div>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t card-box px-6 py-4 text-center text-xs muted-txt">
        &copy; {{ date('Y') }} Nst Track. International Shipment &amp; Global Tracking Platform.
    </footer>

    <script>
        document.getElementById('theme-toggle').addEventListener('click', () => {
            const html = document.documentElement;
            const toLight = !html.classList.contains('light');
            html.classList.toggle('light', toLight);
            html.classList.toggle('dark', !toLight);
            localStorage.setItem('theme', toLight ? 'light' : 'dark');
        });
    </script>
</body>
</html>
