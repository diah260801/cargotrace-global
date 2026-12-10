@extends('layouts.app')

@section('title', 'Berita Terkini & Viral — Dalam & Luar Negeri')

@section('content')
<div class="space-y-6">

    <!-- Header & Live Auto-Update Controls -->
    <div class="bg-surface border border-theme rounded-3xl p-5 lg:p-6 shadow-md">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] mono-font font-bold bg-pink-500/20 text-pink-300 border border-pink-400/40 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>LIVE AUTO-UPDATE</span>
                    </span>
                    <span id="last-sync-label" class="text-xs text-gray-300 font-mono">
                        Update terakhir: {{ $lastSyncAt->format('d M Y H:i') }} WIB &bull; Otomatis tiap 10 menit
                    </span>
                    <span id="new-items-badge" class="hidden text-xs px-3 py-0.5 rounded-full bg-gradient-to-r from-sky-500 to-pink-500 text-white font-mono font-bold animate-bounce cursor-pointer shadow" onclick="location.reload()">
                        + BERITA BARU
                    </span>
                </div>

                <h1 class="text-2xl lg:text-3xl font-extrabold heading-font bg-gradient-to-r from-sky-400 via-indigo-300 to-pink-400 bg-clip-text text-transparent">
                    Berita Terkini &amp; Viral — Dalam &amp; Luar Negeri
                </h1>
                <p class="text-xs sm:text-sm text-gray-300 max-w-3xl">
                    Pantau berita terbaru dan topik yang sedang ramai dibicarakan dari media resmi Indonesia (CNN Indonesia, Antara, CNBC) maupun internasional (BBC, NYTimes, Al Jazeera, The Guardian, FreightWaves).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Search Form -->
                <form action="{{ route('news.index') }}" method="GET" class="relative">
                    @if($region) <input type="hidden" name="region" value="{{ $region }}"> @endif
                    @if($tab) <input type="hidden" name="tab" value="{{ $tab }}"> @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita viral, topik, sumber..." class="bg-darkBg/70 border border-theme rounded-xl pl-8 pr-7 py-2 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-pink-400 w-56 sm:w-64">
                    <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    @if($search)
                    <a href="{{ route('news.index', array_filter(['region' => $region, 'tab' => $tab])) }}" class="absolute right-2.5 top-2 text-xs text-gray-400 hover:text-white">✕</a>
                    @endif
                </form>

                <!-- Trending Topics Page -->
                <a href="{{ route('news.trending') }}" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-pink-500 to-sky-500 text-white text-xs font-semibold flex items-center gap-1.5 shadow hover:opacity-90 transition">
                    <span>🔥</span>
                    <span>Topik Trending</span>
                </a>

                <!-- Manual Sync Button -->
                <form action="{{ route('news.refresh') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-darkBg/70 border border-theme hover:border-sky-400 text-gray-200 hover:text-white text-xs font-mono flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Update Sekarang</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Filter Tabs: Semua / Sedang Viral / Dalam Negeri / Luar Negeri -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 mt-4 border-t border-theme text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('news.index', array_filter(['q' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-xl font-semibold transition {{ empty($region) && empty($tab) ? 'bg-gradient-to-r from-sky-500 to-pink-500 text-white shadow' : 'bg-darkBg/60 border border-theme text-gray-300 hover:text-white' }}">
                    🌐 Semua Berita ({{ $idCount + $intlCount }})
                </a>
                <a href="{{ route('news.index', array_filter(['tab' => 'viral', 'region' => $region, 'q' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-xl font-semibold transition {{ $tab === 'viral' ? 'bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow' : 'bg-darkBg/60 border border-theme text-gray-300 hover:text-white' }}">
                    🔥 Sedang Viral &amp; Booming
                </a>
                <a href="{{ route('news.index', array_filter(['region' => 'id', 'tab' => $tab, 'q' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-xl font-semibold transition {{ $region === 'id' ? 'bg-sky-500 text-white shadow' : 'bg-darkBg/60 border border-theme text-gray-300 hover:text-white' }}">
                    🇮🇩 Dalam Negeri ({{ $idCount }})
                </a>
                <a href="{{ route('news.index', array_filter(['region' => 'intl', 'tab' => $tab, 'q' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-xl font-semibold transition {{ $region === 'intl' ? 'bg-pink-500 text-white shadow' : 'bg-darkBg/60 border border-theme text-gray-300 hover:text-white' }}">
                    🌍 Luar Negeri ({{ $intlCount }})
                </a>
            </div>

            <div class="text-[11px] font-mono text-gray-400">
                Kurs Acuan USD/IDR: <span class="text-pink-400 font-bold">Rp {{ number_format($forex['rates']['IDR'] ?? 16250, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Strip: Sedang Viral & Booming Hari Ini -->
    @if($viralHighlights->count() > 0 && empty($search) && $tab !== 'viral')
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-base sm:text-lg font-bold heading-font text-white flex items-center gap-2">
                <span>🔥 Sedang Viral &amp; Ramai Dibicarakan</span>
                <span class="text-[11px] font-mono font-normal text-pink-400">(Dalam &amp; Luar Negeri)</span>
            </h2>
            <a href="{{ route('news.trending') }}" class="text-xs font-semibold text-sky-400 hover:underline">
                Lihat Klaster Topik Viral &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($viralHighlights as $idx => $vItem)
            <div class="bg-surface border border-pink-400/30 hover:border-pink-400 rounded-2xl p-4 flex flex-col justify-between gap-3 shadow-sm transition">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-1.5 text-[10px] font-mono">
                        <span class="px-2 py-0.5 rounded-full font-bold bg-gradient-to-r from-pink-500 to-amber-400 text-slate-950">
                            🔥 VIRAL #{{ $idx + 1 }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full border border-theme bg-darkBg/70 {{ $vItem->region === 'id' ? 'text-pink-300' : 'text-sky-300' }}">
                            {{ $vItem->region === 'id' ? '🇮🇩 Dalam Negeri' : '🌍 Luar Negeri' }}
                        </span>
                    </div>
                    <a href="{{ route('news.show', $vItem->id) }}" class="block text-sm font-bold text-white hover:text-sky-400 transition line-clamp-3 leading-snug">
                        {{ $vItem->title }}
                    </a>
                </div>
                <div class="pt-2 border-t border-theme/60 flex items-center justify-between text-[11px] font-mono text-gray-400">
                    <span class="truncate max-w-[125px]">{{ $vItem->source }}</span>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('news.show', $vItem->id) }}" class="text-sky-400 hover:underline font-semibold">Detail</a>
                        <span>&bull;</span>
                        <a href="{{ $vItem->url }}" target="_blank" rel="noopener noreferrer" class="text-pink-400 hover:underline">Sumber &nearr;</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Editorial Hero Story -->
    @if($heroArticle && empty($search))
    <div class="bg-surface border border-theme hover:border-sky-400/60 rounded-3xl overflow-hidden shadow-xl transition duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
            <!-- Hero Image with Soft Pink-Blue Galaxy Fallback (No Navy) -->
            <a href="{{ route('news.show', $heroArticle->id) }}" class="lg:col-span-7 h-64 lg:h-88 w-full relative overflow-hidden block" style="background: linear-gradient(135deg, #352352 0%, #2a2248 50%, #233254 100%);">
                @if(!empty($heroArticle->image_url))
                <img src="{{ $heroArticle->image_url }}" alt="{{ $heroArticle->title }}" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition duration-500" onerror="this.style.display='none'">
                @else
                <div class="w-full h-full flex flex-col items-center justify-center text-center p-6 opacity-80">
                    <span class="text-4xl mb-2">📰</span>
                    <span class="text-xs font-mono text-pink-300">{{ $heroArticle->source }}</span>
                </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-gradient-to-r from-sky-500 to-pink-500 text-white font-mono text-xs font-bold shadow">
                        SOROTAN UTAMA
                    </span>
                    <span class="px-3 py-1 rounded-full bg-black/65 backdrop-blur border border-white/20 text-white font-mono text-xs">
                        {{ $heroArticle->region === 'id' ? '🇮🇩 Dalam Negeri' : '🌍 Luar Negeri' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-black/65 backdrop-blur border border-white/20 text-pink-300 font-mono text-xs">
                        {{ $heroArticle->source }}
                    </span>
                </div>
            </a>

            <!-- Hero Body -->
            <div class="lg:col-span-5 p-6 lg:p-7 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-xs font-mono text-gray-400">
                        <span>{{ $heroArticle->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }}</span>
                        @if($heroArticle->published_at)
                        <span>&bull;</span>
                        <span>{{ $heroArticle->published_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                        @endif
                    </div>

                    <h2 class="text-xl lg:text-2xl font-bold heading-font text-white leading-snug">
                        <a href="{{ route('news.show', $heroArticle->id) }}" class="hover:text-sky-400 transition">
                            {{ $heroArticle->title }}
                        </a>
                    </h2>

                    <p class="text-xs sm:text-sm text-gray-300 leading-relaxed line-clamp-4">
                        {{ $heroArticle->summary }}
                    </p>

                    @if(!empty($heroImpact) && $heroImpact['count'] > 0 && auth()->check())
                    <div class="p-3 rounded-xl bg-pink-500/10 border border-pink-400/30 text-xs space-y-1">
                        <div class="text-pink-300 font-mono font-bold">
                            ⚠️ Info Jalur Logistik Terkait: {{ $heroImpact['chokepoint'] }}
                        </div>
                        <p class="text-[11px] text-gray-300">
                            {{ $heroImpact['count'] }} pengiriman aktif melewati koridor wilayah berita ini.
                        </p>
                    </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-theme flex flex-wrap items-center justify-between gap-2 text-xs">
                    <a href="{{ route('news.show', $heroArticle->id) }}" class="px-4 py-2 rounded-xl bg-darkBg/70 border border-theme hover:border-sky-400 text-white font-semibold transition">
                        Baca Detail Berita
                    </a>
                    <a href="{{ $heroArticle->url }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold hover:opacity-90 flex items-center gap-1.5 shadow transition">
                        <span>Buka Sumber Asli</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main News Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($news as $article)
        <article class="bg-surface border border-theme rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between hover:border-sky-400/60 transition group">
            <div>
                <!-- Thumbnail Container (Themed Plum-Pink-Sky Fallback, No Navy) -->
                <a href="{{ route('news.show', $article->id) }}" class="h-44 w-full relative overflow-hidden block" style="background: linear-gradient(135deg, #352352 0%, #292042 55%, #202e4a 100%);">
                    @if(!empty($article->image_url))
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none'">
                    @else
                    <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center opacity-80">
                        <span class="text-3xl mb-1">{{ $article->region === 'id' ? '🇮🇩' : '🌍' }}</span>
                        <span class="text-[11px] font-mono text-pink-300">{{ $article->source }}</span>
                    </div>
                    @endif

                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-black/70 backdrop-blur text-[10px] mono-font text-white border border-white/15 truncate max-w-[170px]">
                            {{ $article->source }}
                        </span>
                        <div class="flex items-center gap-1 shrink-0">
                            @if(!empty($article->is_viral))
                            <span class="px-2 py-0.5 rounded-full bg-gradient-to-r from-pink-500 to-amber-400 text-slate-950 text-[10px] font-mono font-bold shadow">
                                🔥 VIRAL
                            </span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-black/70 backdrop-blur text-[10px] font-mono {{ $article->region === 'id' ? 'text-pink-300' : 'text-sky-300' }} border border-white/15">
                                {{ $article->region === 'id' ? '🇮🇩 ID' : '🌍 INTL' }}
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Card Body -->
                <div class="p-4 space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] font-mono text-gray-400">
                        <span>{{ $article->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }}</span>
                        <span>{{ $article->region === 'id' ? 'Dalam Negeri' : 'Luar Negeri' }}</span>
                    </div>

                    <h2 class="text-sm sm:text-base font-bold text-white group-hover:text-sky-400 transition line-clamp-2 leading-snug">
                        <a href="{{ route('news.show', $article->id) }}">
                            {{ $article->title }}
                        </a>
                    </h2>

                    <p class="text-xs text-gray-300 line-clamp-3 leading-relaxed">
                        {{ $article->summary }}
                    </p>
                </div>
            </div>

            <!-- Accessible Action Links -->
            <div class="px-4 py-3 border-t border-theme/60 flex justify-between items-center text-xs bg-darkBg/30">
                <a href="{{ route('news.show', $article->id) }}" class="text-sky-400 hover:underline font-semibold flex items-center gap-1">
                    <span>Baca Berita</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer" class="text-pink-400 hover:underline flex items-center gap-1 font-mono text-[11px]">
                    <span>Sumber Asli</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </article>
        @empty
        <div class="col-span-full py-12 px-6 text-center bg-surface border border-theme rounded-3xl space-y-3">
            <div class="text-3xl">📰</div>
            <div class="text-base font-bold text-white">Belum ada berita yang cocok dengan pencarian ini</div>
            <p class="text-xs text-gray-400 max-w-md mx-auto">Coba reset filter pencarian atau tekan tombol <strong>Update Sekarang</strong> untuk mengambil berita terbaru dari sumber dalam &amp; luar negeri.</p>
            <div class="flex items-center justify-center gap-2 pt-1">
                <a href="{{ route('news.index') }}" class="px-4 py-2 rounded-xl bg-darkBg/70 border border-theme text-xs font-semibold text-white">Reset Filter</a>
                <form action="{{ route('news.refresh') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs shadow">
                        Muat Berita Sekarang
                    </button>
                </form>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pt-4">
        {{ $news->links() }}
    </div>

</div>

<!-- Realtime Auto-Update Polling Script -->
<script>
    let latestNewsId = {{ $news->first()?->id ?? 0 }};

    function pollNews() {
        fetch(`{{ route('news.poll') }}?last_id=${latestNewsId}`)
            .then(res => res.json())
            .then(data => {
                if (data.last_sync) {
                    const syncEl = document.getElementById('last-sync-label');
                    if (syncEl) {
                        syncEl.textContent = `Update terakhir: ${data.last_sync} • Otomatis tiap 10 menit`;
                    }
                }
                if (data.has_new) {
                    const badge = document.getElementById('new-items-badge');
                    if (badge) {
                        badge.innerText = `+${data.new_count} BERITA BARU • KLIK MUAT`;
                        badge.classList.remove('hidden');
                    }
                }
            })
            .catch(() => {});
    }

    setInterval(pollNews, 25000);
</script>
@endsection
