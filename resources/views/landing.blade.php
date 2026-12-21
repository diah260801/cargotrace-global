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
        html, body { overflow-x: hidden; }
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

            <nav class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm overflow-x-auto max-w-full pb-0.5 sm:pb-0">
                @include('partials.world-language-switcher')
                <button id="theme-toggle" type="button" class="shrink-0 px-2.5 py-1.5 rounded-lg border inner-box hover:opacity-85 transition" title="Ganti Mode Terang / Gelap">
                    ☀️ / 🌙
                </button>
                <a href="{{ route('news.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-lg border inner-box text-pink-400 font-semibold hover:opacity-85 transition whitespace-nowrap">
                    🔥 Berita
                </a>
                <a href="{{ route('public.search') }}" class="shrink-0 px-2.5 py-1.5 rounded-lg border inner-box hover:opacity-85 transition whitespace-nowrap">
                    Lacak Resi
                </a>
                <a href="{{ route('login') }}" class="shrink-0 px-3 py-1.5 rounded-lg border inner-box hover:opacity-85 transition whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="shrink-0 px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-semibold shadow hover:opacity-90 transition whitespace-nowrap">
                    Daftar
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl w-full mx-auto px-3 sm:px-6 py-6 sm:py-10 space-y-8 sm:space-y-10 flex-1">
        <!-- Hero with Real Logistics Visual -->
        <section class="rounded-3xl border card-box p-5 sm:p-10 shadow-xl card-anim grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 text-center lg:text-left space-y-4">
                <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold border inner-box text-pink-400">
                    Pengiriman Internasional
                </span>
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Nst Track &mdash; Pelacakan &amp; Manajemen Pengiriman Antar Negara
                </h1>
                <p class="text-xs sm:text-base muted-txt max-w-2xl mx-auto lg:mx-0">
                    Kelola pengiriman laut, udara, dan darat, pantau lokasi di peta global, cek kondisi cuaca jalur, serta bandingkan biaya dan mata uang negara tujuan.
                </p>
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5 sm:gap-3 pt-1">
                    <a href="{{ route('register') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs sm:text-sm shadow-lg hover:opacity-90 transition">
                        Daftar Akun Baru
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl border inner-box font-semibold text-xs sm:text-sm hover:opacity-85 transition">
                        Masuk Portal
                    </a>
                    <a href="{{ route('public.search') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl border inner-box font-semibold text-xs sm:text-sm hover:opacity-85 transition">
                        Lacak Pengiriman
                    </a>
                    <a href="{{ route('news.index') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl border inner-box font-semibold text-xs sm:text-sm text-pink-400 hover:opacity-85 transition">
                        🔥 Berita Terkini &amp; Viral
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden border inner-box shadow-lg aspect-[16/10] lg:aspect-[4/3]">
                    <img src="{{ asset('images/hero-logistics.jpg') }}" alt="Kapal Kargo Kontainer Internasional Nst Track" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-[11px] font-mono text-white">
                        <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur border border-white/15">🚢 Laut &bull; ✈️ Udara &bull; 🚚 Darat</span>
                    </div>
                </div>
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
                <a href="{{ route('shipments.show', $s->id) }}" class="block rounded-2xl border card-box p-4 space-y-2 card-anim hover:border-sky-400/60 transition">
                    <div class="flex items-center justify-between text-xs font-mono">
                        <span class="font-bold text-sky-400">{{ $icon }} {{ $s->reference }}</span>
                        <span class="px-2 py-0.5 rounded-full border inner-box text-[10px]">{{ $s->status }}</span>
                    </div>
                    <div class="text-sm font-semibold">
                        {{ $s->origin?->city ?? '-' }} &rarr; {{ $s->destination?->city ?? '-' }} ({{ $s->destination?->country_code ?? '-' }})
                    </div>
                    <div class="text-xs muted-txt">{{ $s->cargo_type }} &bull; {{ number_format($s->weight_kg) }} kg</div>
                </a>
                @endforeach
            </div>
        </section>

        <!-- Live Viral & Breaking News (Domestic & International) -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold flex items-center gap-2">
                        <span>🔥 Berita Terkini &amp; Sedang Viral</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-gradient-to-r from-sky-500 to-pink-500 text-white">AUTO-UPDATE</span>
                    </h2>
                    <p class="text-xs muted-txt">Berita terbaru yang sedang ramai dari dalam negeri (Indonesia) maupun luar negeri.</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-semibold">
                    <a href="{{ route('news.trending') }}" class="text-pink-400 hover:underline">Topik Trending &rarr;</a>
                    <a href="{{ route('news.index') }}" class="text-sky-400 hover:underline">Semua Berita &rarr;</a>
                </div>
            </div>

            @if(isset($latestNews) && $latestNews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($latestNews as $n)
                <article class="rounded-2xl border card-box overflow-hidden flex flex-col justify-between card-anim">
                    <div>
                        <a href="{{ route('news.show', $n->id) }}" class="block h-40 w-full relative overflow-hidden" style="background: linear-gradient(135deg, #352352 0%, #2a2248 55%, #22304c 100%);">
                            @if(!empty($n->image_url))
                            <img src="{{ $n->image_url }}" alt="{{ $n->title }}" loading="lazy" class="w-full h-full object-cover" onerror="this.style.display='none'">
                            @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-center p-4 opacity-80">
                                <span class="text-2xl mb-1">{{ $n->region === 'id' ? '🇮🇩' : '🌍' }}</span>
                                <span class="text-[11px] font-mono text-pink-300">{{ $n->source }}</span>
                            </div>
                            @endif
                            <div class="absolute top-2.5 left-2.5 right-2.5 flex items-center justify-between gap-1 text-[10px] font-mono">
                                <span class="px-2 py-0.5 rounded-full bg-black/70 text-white truncate max-w-[140px]">{{ $n->source }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-black/70 {{ $n->region === 'id' ? 'text-pink-300' : 'text-sky-300' }}">
                                    {{ $n->region === 'id' ? '🇮🇩 Dalam Negeri' : '🌍 Luar Negeri' }}
                                </span>
                            </div>
                        </a>
                        <div class="p-4 space-y-2">
                            <div class="text-[11px] font-mono muted-txt">
                                {{ $n->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }}
                            </div>
                            <h3 class="text-sm font-bold leading-snug line-clamp-2">
                                <a href="{{ route('news.show', $n->id) }}" class="hover:text-sky-400 transition">{{ $n->title }}</a>
                            </h3>
                            <p class="text-xs muted-txt line-clamp-2">{{ $n->summary }}</p>
                        </div>
                    </div>
                    <div class="px-4 py-2.5 border-t inner-box flex items-center justify-between text-xs">
                        <a href="{{ route('news.show', $n->id) }}" class="text-sky-400 font-semibold hover:underline">Login untuk Baca &rarr;</a>
                        <a href="{{ route('news.index') }}" class="text-pink-400 font-mono text-[11px] hover:underline">Portal Berita &rarr;</a>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <div class="rounded-2xl border card-box p-6 text-center space-y-2">
                <p class="text-xs muted-txt">Klik tombol di bawah untuk membuka halaman berita terkini dalam &amp; luar negeri.</p>
                <a href="{{ route('news.index') }}" class="inline-block px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white text-xs font-bold">Buka Portal Berita</a>
            </div>
            @endif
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
