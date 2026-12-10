@extends('layouts.app')

@section('title', 'Trending Now — Topik Viral Dalam & Luar Negeri')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-surface border border-theme rounded-3xl p-5 lg:p-6 shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] mono-font uppercase font-bold bg-gradient-to-r from-pink-500 to-amber-400 text-slate-950">
                    🔥 TRENDING &amp; VIRAL
                </span>
                <span class="text-xs text-gray-300 font-mono">
                    Update: {{ $lastSyncAt->format('d M Y H:i') }} WIB &bull; Berdasarkan liputan lintas media &amp; berita terbaru
                </span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold heading-font bg-gradient-to-r from-pink-400 via-indigo-300 to-sky-400 bg-clip-text text-transparent">
                Trending Now: Topik Booming Dalam &amp; Luar Negeri
            </h1>
            <p class="text-xs sm:text-sm text-gray-300">
                Kumpulan isu dan berita yang sedang viral serta paling ramai diberitakan oleh media nasional Indonesia maupun internasional.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('news.index') }}" class="px-4 py-2 rounded-xl bg-darkBg/70 border border-theme hover:border-sky-400 text-gray-200 text-xs font-semibold transition">
                &larr; Semua Berita
            </a>
            <form action="{{ route('news.refresh') }}" method="POST">
                @csrf
                <input type="hidden" name="redirect_to" value="trending">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs shadow hover:opacity-90 transition">
                    🔄 Refresh Trending
                </button>
            </form>
        </div>
    </div>

    <!-- Region Scope Filters -->
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <a href="{{ route('news.trending') }}" class="px-4 py-1.5 rounded-full border transition {{ !$region ? 'bg-gradient-to-r from-sky-500 to-pink-500 text-white border-transparent shadow' : 'bg-surface border-theme text-gray-300 hover:text-white' }}">
            🌐 Semua Wilayah
        </a>
        <a href="{{ route('news.trending', ['region' => 'id']) }}" class="px-4 py-1.5 rounded-full border transition {{ $region === 'id' ? 'bg-sky-500 text-white border-sky-400 shadow' : 'bg-surface border-theme text-gray-300 hover:text-white' }}">
            🇮🇩 Viral Dalam Negeri
        </a>
        <a href="{{ route('news.trending', ['region' => 'intl']) }}" class="px-4 py-1.5 rounded-full border transition {{ $region === 'intl' ? 'bg-pink-500 text-white border-pink-400 shadow' : 'bg-surface border-theme text-gray-300 hover:text-white' }}">
            🌍 Viral Luar Negeri
        </a>
    </div>

    <!-- Trending Clusters -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($topics as $idx => $topic)
        @php
            $leadArticle = $topic['articles'][0] ?? null;
        @endphp
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3.5 hover:border-pink-400/60 transition flex flex-col justify-between shadow-sm">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2 text-xs font-mono">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full font-bold bg-gradient-to-r from-pink-500 to-amber-400 text-slate-950">
                            #{{ $idx + 1 }} TRENDING
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-darkBg/70 border border-theme text-[10px] {{ $topic['region'] === 'id' ? 'text-pink-300' : 'text-sky-300' }}">
                            {{ $topic['region'] === 'id' ? '🇮🇩 Dalam Negeri' : '🌍 Luar Negeri' }}
                        </span>
                    </div>
                    <span class="text-emerald-400 font-bold">{{ $topic['source_count'] }} Sumber Media</span>
                </div>

                <h2 class="text-base sm:text-lg font-bold text-white leading-snug">
                    @if($leadArticle)
                    <a href="{{ route('news.show', $leadArticle->id) }}" class="hover:text-sky-400 transition">
                        {{ $topic['headline'] }}
                    </a>
                    @else
                        {{ $topic['headline'] }}
                    @endif
                </h2>

                <div class="text-[11px] text-gray-400 font-mono">
                    Sumber: {{ implode(', ', $topic['sources']) }}
                    @if($topic['published_at'])
                    &bull; {{ $topic['published_at']->setTimezone('Asia/Jakarta')->diffForHumans() }} ({{ $topic['published_at']->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB)
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-theme/60 space-y-2">
                @foreach(array_slice($topic['articles'], 0, 3) as $art)
                <div class="flex items-center justify-between gap-2 text-xs">
                    <a href="{{ route('news.show', $art->id) }}" class="text-gray-200 hover:text-sky-400 transition truncate">
                        &bull; [{{ $art->source }}] {{ $art->title }}
                    </a>
                    <a href="{{ $art->url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-[11px] font-mono text-pink-400 hover:underline">
                        Sumber &nearr;
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="col-span-full bg-surface border border-theme rounded-2xl p-8 text-center text-sm text-gray-300 space-y-3">
            <div>Belum ada topik trending untuk filter ini.</div>
            <form action="{{ route('news.refresh') }}" method="POST">
                @csrf
                <input type="hidden" name="redirect_to" value="trending">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs">
                    Ambil Berita Terbaru Sekarang
                </button>
            </form>
        </div>
        @endforelse
    </div>
</div>
@endsection
