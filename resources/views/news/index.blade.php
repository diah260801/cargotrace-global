@extends('layouts.app')

@section('title', 'Maritime Trade & Export Newsroom')

@section('content')
<div class="space-y-6">

    <!-- Header & Controls -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] mono-font uppercase font-bold bg-brandBlue/20 text-brandBlue border border-brandBlue/30">
                    Live Trade Intelligence
                </span>
                <span class="text-xs text-gray-400 font-mono">Real RSS Feeds &bull; Continuous Sync</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white mt-1 flex items-center gap-3">
                <span>Berita & Intelijen Maritim Global</span>
                <span id="new-items-badge" class="hidden text-xs px-2.5 py-1 rounded-full bg-accentGold text-darkBg font-mono font-bold animate-bounce cursor-pointer" onclick="location.reload()">
                    BARU TERSEDIA
                </span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Data dan wawasan aktual dari Antara Ekonomi, CNBC Indonesia, FreightWaves, Supply Chain Dive, gCaptain, The Loadstar, & BBC.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Search Form -->
            <form action="{{ route('news.index') }}" method="GET" class="relative">
                @if($region) <input type="hidden" name="region" value="{{ $region }}"> @endif
                @if($category) <input type="hidden" name="category" value="{{ $category }}"> @endif
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari isu, rute, kapal..." class="bg-surface border border-theme rounded-lg pl-8 pr-3 py-1.5 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-brandBlue w-56 font-sans">
                <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                @if($search)
                <a href="{{ route('news.index', array_filter(['region' => $region, 'category' => $category])) }}" class="absolute right-2.5 top-2 text-xs text-gray-400 hover:text-white">✕</a>
                @endif
            </form>

            <!-- Trending Now Link -->
            <a href="{{ route('news.trending') }}" class="px-3.5 py-2 rounded-lg grad-badge-viral text-xs font-mono font-bold flex items-center gap-1.5 shadow hover:brightness-110 transition">
                <span>🔥</span>
                <span>Trending Now</span>
            </a>

            <!-- Sync Button -->
            <form action="{{ route('news.refresh') }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-darkBg border border-theme hover:border-brandBlue text-gray-200 hover:text-white text-xs font-mono flex items-center gap-2 shadow transition">
                    <svg class="w-3.5 h-3.5 text-accentGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Refresh News</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Live Market Ticker & Benchmarks Widget -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Live Forex Rates Card -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm space-y-2">
            <div class="flex items-center justify-between border-b border-theme pb-1.5 text-xs">
                <span class="font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Kurs Valas Ekspor (USD Base)</span>
                </span>
                <span class="text-[10px] mono-font text-gray-400">{{ $forex['source'] ?? 'Frankfurter ECB' }}</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-xs font-mono pt-1">
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">USD / IDR</div>
                    <div class="font-bold text-accentGold">Rp {{ number_format($forex['rates']['IDR'] ?? 16250, 0, ',', '.') }}</div>
                </div>
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">EUR / USD</div>
                    <div class="font-bold text-white">{{ number_format($forex['rates']['EUR'] ?? 0.92, 4) }}</div>
                </div>
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">SGD / USD</div>
                    <div class="font-bold text-white">{{ number_format($forex['rates']['SGD'] ?? 1.34, 4) }}</div>
                </div>
            </div>
        </div>

        <!-- Container Freight Index Card (Drewry WCI) -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm space-y-2">
            <div class="flex items-center justify-between border-b border-theme pb-1.5 text-xs">
                <span class="font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>📊 Indeks Tarif Kontainer (WCI)</span>
                </span>
                <span class="text-[10px] mono-font text-accentGold">Drewry Benchmark</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs font-mono pt-1">
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">Drewry World Index</div>
                    <div class="font-bold text-emerald-400">$3,444 / 40ft</div>
                    <div class="text-[9px] text-gray-400 mt-0.5">Global Composite</div>
                </div>
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">Shanghai &rarr; Rotterdam</div>
                    <div class="font-bold text-amber-400">$4,120 / 40ft</div>
                    <div class="text-[9px] text-gray-400 mt-0.5">Via Cape / Suez Surcharge</div>
                </div>
            </div>
        </div>

        <!-- Bunker Marine Fuel Benchmark Card -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm space-y-2">
            <div class="flex items-center justify-between border-b border-theme pb-1.5 text-xs">
                <span class="font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>⛽ Bahan Bakar Kapal (Bunker)</span>
                </span>
                <span class="text-[10px] mono-font text-gray-400">Port of Singapore / Priok</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs font-mono pt-1">
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">VLSFO (0.5% Sulfur)</div>
                    <div class="font-bold text-white">$615 / MT</div>
                    <div class="text-[9px] text-emerald-400 mt-0.5">-1.2% weekly</div>
                </div>
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400">MGO (Marine Gasoil)</div>
                    <div class="font-bold text-white">$785 / MT</div>
                    <div class="text-[9px] text-gray-400 mt-0.5">Stable benchmark</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Filter Pills & Region Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-theme pb-2 text-xs font-mono">
        <!-- Region Tabs -->
        <div class="flex items-center gap-1.5">
            <a href="{{ route('news.index', array_filter(['category' => $category, 'q' => $search])) }}" class="px-3 py-1.5 rounded-lg transition {{ empty($region) ? 'bg-brandBlue text-darkBg font-bold' : 'text-gray-400 hover:text-white' }}">
                Semua Sumber
            </a>
            <a href="{{ route('news.index', array_filter(['region' => 'intl', 'category' => $category, 'q' => $search])) }}" class="px-3 py-1.5 rounded-lg transition {{ $region === 'intl' ? 'bg-brandBlue text-darkBg font-bold' : 'text-gray-400 hover:text-white' }}">
                🌍 Internasional
            </a>
            <a href="{{ route('news.index', array_filter(['region' => 'id', 'category' => $category, 'q' => $search])) }}" class="px-3 py-1.5 rounded-lg transition {{ $region === 'id' ? 'bg-brandBlue text-darkBg font-bold' : 'text-gray-400 hover:text-white' }}">
                🇮🇩 Ekspor Indonesia
            </a>
        </div>

        <!-- Category Dropdown / Tags -->
        <div class="flex items-center gap-1.5 overflow-x-auto py-1">
            <span class="text-gray-500 uppercase text-[10px]">Kategori:</span>
            <a href="{{ route('news.index', array_filter(['region' => $region, 'q' => $search])) }}" class="px-2 py-1 rounded text-[11px] {{ empty($category) ? 'bg-darkBg border border-theme text-white font-bold' : 'text-gray-400 hover:text-white' }}">Semua</a>
            @foreach($categories as $cat)
            <a href="{{ route('news.index', array_filter(['region' => $region, 'category' => $cat, 'q' => $search])) }}" class="px-2 py-1 rounded text-[11px] whitespace-nowrap {{ $category === $cat ? 'bg-accentGold/20 border border-accentGold/40 text-accentGold font-bold' : 'text-gray-400 hover:text-white' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>

    <!-- Editorial Hero Story (Card Besar Redaksi) -->
    @if($heroArticle && empty($search) && empty($category))
    <div class="bg-surface border border-theme hover:border-brandBlue/60 rounded-3xl overflow-hidden shadow-2xl transition duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
            <!-- Hero Image -->
            <div class="lg:col-span-7 h-72 lg:h-96 w-full relative overflow-hidden bg-gradient-to-tr from-seaDeep to-seaBlue">
                @if($heroArticle->image_url)
                <img src="{{ $heroArticle->image_url }}" alt="{{ $heroArticle->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none'">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/30 to-transparent"></div>
                <div class="absolute top-4 left-4 flex gap-2">
                    <span class="px-3 py-1 rounded-full bg-accentGold text-darkBg font-mono text-xs font-bold shadow-lg">
                        TOP STORY &bull; {{ $heroArticle->category }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-darkBg/90 backdrop-blur border border-white/20 text-white font-mono text-xs shadow-lg">
                        {{ $heroArticle->source }}
                    </span>
                </div>
            </div>

            <!-- Hero Body & Impact Banner -->
            <div class="lg:col-span-5 p-6 lg:p-8 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-xs font-mono text-gray-400">
                        <span>{{ $heroArticle->published_at?->diffForHumans() ?? 'Baru saja' }}</span>
                        <span>&bull;</span>
                        <span class="uppercase text-brandBlue">{{ $heroArticle->region === 'id' ? 'Indonesia' : 'Global' }}</span>
                    </div>

                    <h2 class="text-xl lg:text-2xl font-bold heading-font text-white leading-snug">
                        {{ $heroArticle->title }}
                    </h2>

                    <p class="text-xs text-gray-300 leading-relaxed line-clamp-4">
                        {{ $heroArticle->summary }}
                    </p>

                    <!-- Impact Warning Banner if shipments affected -->
                    @if(!empty($heroImpact) && $heroImpact['count'] > 0)
                    <div class="p-3 rounded-xl bg-amber-500/15 border border-amber-500/40 text-xs space-y-1.5">
                        <div class="flex items-center gap-2 text-amber-300 font-mono font-bold">
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                            <span>⚠️ Peringatan Risiko Koridor: {{ $heroImpact['chokepoint'] }}</span>
                        </div>
                        <p class="text-[11px] text-gray-300">
                            {{ $heroImpact['count'] }} pengiriman ekspor Indonesia terdeteksi berlayar melalui zona terkait ini:
                        </p>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($heroImpact['shipments']->take(3) as $affShip)
                            <a href="{{ route('shipments.show', $affShip->id) }}" class="px-2 py-0.5 rounded bg-darkBg border border-theme text-[10px] font-mono text-accentGold hover:border-brandBlue transition">
                                {{ $affShip->reference }} ({{ $affShip->destination?->city }}) &rarr;
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-theme/60 flex items-center justify-between text-xs">
                    <span class="text-[11px] text-gray-400 font-mono">Verified RSS Editorial</span>
                    <a href="{{ $heroArticle->url }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 flex items-center gap-1.5 transition">
                        <span>Baca di Sumber Asli</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- News Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($news as $article)
        <article class="bg-surface border border-theme rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between hover:border-brandBlue/50 transition group">
            <div>
                <!-- Image Container with fallback -->
                <div class="h-44 w-full bg-gradient-to-tr from-seaDeep to-seaBlue relative overflow-hidden">
                    @if(!empty($article->image_url))
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none'">
                    @endif
                    <div class="absolute top-3 left-3 flex gap-1.5">
                        <span class="px-2 py-0.5 rounded bg-darkBg/90 backdrop-blur text-[10px] mono-font text-white border border-white/10">
                            {{ $article->source }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-accentGold/90 backdrop-blur text-[10px] mono-font text-darkBg font-bold">
                            {{ $article->category }}
                        </span>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-mono text-gray-400">
                        <span>{{ $article->published_at?->diffForHumans() ?? 'Baru saja' }}</span>
                        <span class="uppercase text-brandBlue">{{ $article->region }}</span>
                    </div>

                    <h2 class="text-sm font-bold text-white group-hover:text-brandBlue transition line-clamp-2">
                        {{ $article->title }}
                    </h2>

                    <p class="text-xs text-gray-300 line-clamp-3 leading-relaxed">
                        {{ $article->summary }}
                    </p>

                    <!-- Impact Warning on Individual Article -->
                    @if(!empty($article->impact) && $article->impact['count'] > 0)
                    <div class="mt-2 p-2 rounded-lg bg-amber-500/10 border border-amber-500/30 text-[10px] space-y-1">
                        <div class="flex items-center gap-1.5 text-amber-300 font-mono font-bold">
                            <span>⚠️ Jalur: {{ $article->impact['chokepoint'] }}</span>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            @foreach($article->impact['shipments']->take(2) as $affShip)
                            <a href="{{ route('shipments.show', $affShip->id) }}" class="text-accentGold underline hover:text-white">
                                {{ $affShip->reference }}
                            </a>
                            @endforeach
                            @if($article->impact['count'] > 2)
                            <span class="text-gray-400">+{{ $article->impact['count'] - 2 }} lainnya</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Footer Link -->
            <div class="p-4 pt-0 border-t border-theme/40 flex justify-between items-center text-xs">
                <span class="text-[10px] text-gray-400 font-mono">Verified Source</span>
                <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer" class="text-brandBlue hover:underline flex items-center gap-1 font-mono text-xs">
                    <span>Baca Sumber</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </article>
        @empty
        <div class="col-span-full py-12 text-center bg-surface border border-theme rounded-2xl space-y-3">
            <svg class="w-12 h-12 text-gray-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <div class="text-sm font-bold text-white">Tidak ada artikel berita yang cocok</div>
            <p class="text-xs text-gray-400">Coba ubah kata kunci pencarian atau ganti filter kategori.</p>
            <a href="{{ route('news.index') }}" class="inline-block px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs">Reset Filter</a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pt-4">
        {{ $news->links() }}
    </div>

</div>

<!-- Realtime News Polling Script -->
<script>
    let latestNewsId = {{ $news->first()?->id ?? 0 }};

    function pollNews() {
        fetch(`/news/poll?last_id=${latestNewsId}`)
            .then(res => res.json())
            .then(data => {
                if (data.has_new) {
                    const badge = document.getElementById('new-items-badge');
                    if (badge) {
                        badge.innerText = `+${data.new_count} BERITA BARU`;
                        badge.classList.remove('hidden');
                    }
                }
            })
            .catch(err => console.log('News poll error', err));
    }

    // Poll every 25 seconds
    setInterval(pollNews, 25000);
</script>
@endsection
