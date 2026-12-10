@extends('layouts.app')

@section('title', $newsItem->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back Navigation -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-surface border border-theme hover:border-sky-400 text-xs font-semibold text-white transition">
            <span>&larr;</span>
            <span>Kembali ke Daftar Berita</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('news.trending') }}" class="px-3.5 py-2 rounded-xl bg-darkBg/70 border border-theme hover:border-pink-400 text-xs font-semibold text-pink-300 transition">
                🔥 Lihat Topik Viral
            </a>
            <a href="{{ $newsItem->url }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white text-xs font-bold shadow hover:opacity-90 transition flex items-center gap-1.5">
                <span>Buka Sumber Asli ({{ $newsItem->source }})</span>
                <span>&nearr;</span>
            </a>
        </div>
    </div>

    <!-- Main Article Card -->
    <article class="bg-surface border border-theme rounded-3xl overflow-hidden shadow-xl">
        @if(!empty($newsItem->image_url))
        <div class="w-full h-64 sm:h-96 relative overflow-hidden" style="background: linear-gradient(135deg, #352352 0%, #2a2248 50%, #233254 100%);">
            <img src="{{ $newsItem->image_url }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover" onerror="this.parentElement.style.display='none'">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
        </div>
        @endif

        <div class="p-6 sm:p-8 space-y-5">
            <!-- Badges -->
            <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
                <span class="px-3 py-1 rounded-full bg-darkBg/80 border border-theme font-bold {{ $newsItem->region === 'id' ? 'text-pink-300' : 'text-sky-300' }}">
                    {{ $newsItem->region === 'id' ? '🇮🇩 Berita Dalam Negeri (Indonesia)' : '🌍 Berita Luar Negeri (Internasional)' }}
                </span>
                <span class="px-3 py-1 rounded-full bg-darkBg/80 border border-theme text-white">
                    Sumber: {{ $newsItem->source }}
                </span>
                @if(!empty($newsItem->is_viral))
                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-pink-500 to-amber-400 text-slate-950 font-bold">
                    🔥 SEDANG VIRAL
                </span>
                @endif
                <span class="text-gray-400">
                    {{ $newsItem->published_at?->setTimezone('Asia/Jakarta')->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }} WIB
                    ({{ $newsItem->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }})
                </span>
            </div>

            <!-- Headline -->
            <h1 class="text-2xl sm:text-3xl font-extrabold heading-font text-white leading-tight">
                {{ $newsItem->title }}
            </h1>

            <!-- Summary Body -->
            <div class="p-5 rounded-2xl bg-darkBg/60 border border-theme text-sm sm:text-base text-gray-200 leading-relaxed space-y-3">
                <p>{{ $newsItem->summary }}</p>
            </div>

            <!-- Route Impact Alert if applicable -->
            @if(!empty($impact) && $impact['count'] > 0 && auth()->check())
            <div class="p-4 rounded-2xl bg-pink-500/10 border border-pink-400/30 text-xs space-y-2">
                <div class="font-mono font-bold text-pink-300">
                    ⚠️ Informasi Jalur Pengiriman Terkait: {{ $impact['chokepoint'] }}
                </div>
                <p class="text-gray-300">
                    Terdapat {{ $impact['count'] }} pengiriman aktif yang melewati koridor wilayah terkait berita ini.
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach($impact['shipments']->take(4) as $affShip)
                    <a href="{{ route('shipments.show', $affShip->id) }}" class="px-2.5 py-1 rounded-lg bg-darkBg border border-theme font-mono text-sky-300 hover:border-sky-400 transition">
                        {{ $affShip->reference }} ({{ $affShip->destination?->city }}) &rarr;
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Primary CTA to Full Source Article -->
            <div class="pt-4 border-t border-theme flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-gray-400">
                    Ringkasan berita disinkronkan otomatis dari feed resmi <strong>{{ $newsItem->source }}</strong>. Klik tombol di samping untuk membaca artikel lengkap langsung di portal sumber.
                </div>
                <a href="{{ $newsItem->url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 px-5 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs sm:text-sm shadow-lg hover:opacity-90 transition inline-flex items-center justify-center gap-2">
                    <span>Baca Artikel Lengkap di {{ $newsItem->source }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </article>

    <!-- Related & Opposite Region Viral News -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3">
            <h2 class="text-sm font-bold heading-font text-white">
                {{ $newsItem->region === 'id' ? '🇮🇩 Berita Dalam Negeri Lainnya' : '🌍 Berita Luar Negeri Lainnya' }}
            </h2>
            <div class="space-y-2.5">
                @forelse($relatedRegion as $rel)
                <div class="p-3 rounded-xl bg-darkBg/50 border border-theme flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <a href="{{ route('news.show', $rel->id) }}" class="text-xs sm:text-sm font-semibold text-white hover:text-sky-400 transition line-clamp-2 block">
                            {{ $rel->title }}
                        </a>
                        <div class="text-[11px] font-mono text-gray-400">
                            {{ $rel->source }} &bull; {{ $rel->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }}
                        </div>
                    </div>
                    <a href="{{ $rel->url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-[11px] font-mono text-pink-400 hover:underline">
                        Sumber &nearr;
                    </a>
                </div>
                @empty
                <div class="text-xs text-gray-400">Belum ada berita terkait lainnya.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3">
            <h2 class="text-sm font-bold heading-font text-white">
                {{ $newsItem->region === 'id' ? '🔥 Sedang Viral di Luar Negeri' : '🔥 Sedang Viral di Dalam Negeri' }}
            </h2>
            <div class="space-y-2.5">
                @forelse($viralOther as $vo)
                <div class="p-3 rounded-xl bg-darkBg/50 border border-theme flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <a href="{{ route('news.show', $vo->id) }}" class="text-xs sm:text-sm font-semibold text-white hover:text-pink-400 transition line-clamp-2 block">
                            {{ $vo->title }}
                        </a>
                        <div class="text-[11px] font-mono text-gray-400">
                            {{ $vo->source }} &bull; {{ $vo->published_at?->setTimezone('Asia/Jakarta')->diffForHumans() ?? 'Baru saja' }}
                        </div>
                    </div>
                    <a href="{{ $vo->url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-[11px] font-mono text-sky-400 hover:underline">
                        Sumber &nearr;
                    </a>
                </div>
                @empty
                <div class="text-xs text-gray-400">Belum ada berita viral lainnya.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
