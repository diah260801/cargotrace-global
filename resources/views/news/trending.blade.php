@extends('layouts.app')

@section('title', 'Trending Now - Topik Viral Indonesia & Dunia')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] mono-font uppercase font-bold grad-badge-viral">
                    🔥 TRENDING &amp; VIRAL
                </span>
                <span class="text-xs text-gray-400 font-mono">Dihitung dari jumlah sumber media unik &amp; kebaruan (Asia/Jakarta)</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font grad-text mt-1">
                Trending Now: Indonesia &amp; Internasional
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Membedakan topik yang sedang ramai dibicarakan lintas media dari sekadar berita terbaru.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('news.index') }}" class="px-3.5 py-2 rounded-lg bg-darkBg border border-theme hover:border-brandBlue text-gray-200 text-xs font-mono transition">
                &larr; Kembali ke News Hub
            </a>
            <form action="{{ route('news.refresh') }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs font-mono hover:brightness-110 transition">
                    Refresh News
                </button>
            </form>
        </div>
    </div>

    <!-- Scope & Category Filters -->
    <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('news.trending', array_filter(['category' => $category])) }}" class="px-3 py-1.5 rounded-full border {{ !$region ? 'bg-brandBlue text-darkBg border-brandBlue font-bold' : 'bg-surface border-theme text-gray-300' }}">
            Semua Wilayah
        </a>
        <a href="{{ route('news.trending', array_filter(['region' => 'id', 'category' => $category])) }}" class="px-3 py-1.5 rounded-full border {{ $region === 'id' ? 'bg-brandBlue text-darkBg border-brandBlue font-bold' : 'bg-surface border-theme text-gray-300' }}">
            🇮🇩 Trending Indonesia
        </a>
        <a href="{{ route('news.trending', array_filter(['region' => 'intl', 'category' => $category])) }}" class="px-3 py-1.5 rounded-full border {{ $region === 'intl' ? 'bg-brandBlue text-darkBg border-brandBlue font-bold' : 'bg-surface border-theme text-gray-300' }}">
            🌐 Trending Dunia
        </a>
    </div>

    <div class="flex flex-wrap gap-1.5 text-[11px] font-mono">
        <a href="{{ route('news.trending', array_filter(['region' => $region])) }}" class="px-2.5 py-1 rounded-lg border {{ !$category ? 'bg-accentGold text-darkBg border-accentGold font-bold' : 'bg-darkBg/60 border-theme text-gray-300' }}">
            Semua Topik
        </a>
        @foreach($trendingCategories as $cat)
        <a href="{{ route('news.trending', array_filter(['region' => $region, 'category' => $cat])) }}" class="px-2.5 py-1 rounded-lg border {{ $category === $cat ? 'bg-accentGold text-darkBg border-accentGold font-bold' : 'bg-darkBg/60 border-theme text-gray-300 hover:border-brandBlue' }}">
            {{ $cat }}
        </a>
        @endforeach
    </div>

    <!-- Trending Clusters -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($topics as $idx => $topic)
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3 hover:border-accentGold/60 transition">
            <div class="flex items-center justify-between gap-2 text-xs font-mono">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded font-bold grad-badge-viral">#{{ $idx + 1 }} TRENDING</span>
                    <span class="px-2 py-0.5 rounded bg-darkBg border border-theme text-brandBlue">{{ $topic['category'] }}</span>
                </div>
                <span class="text-emerald-400 font-bold">{{ $topic['source_count'] }} Sumber Media</span>
            </div>

            <h2 class="text-base font-bold text-white leading-snug">{{ $topic['headline'] }}</h2>

            <div class="text-[11px] text-gray-400 font-mono">
                Sumber: {{ implode(', ', $topic['sources']) }}
                @if($topic['published_at'])
                &bull; {{ $topic['published_at']->setTimezone('Asia/Jakarta')->diffForHumans() }} ({{ $topic['published_at']->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB)
                @else
                &bull; Waktu publikasi tidak diketahui
                @endif
            </div>

            <div class="pt-2 border-t border-theme/60 space-y-1.5">
                @foreach(array_slice($topic['articles'], 0, 3) as $art)
                <a href="{{ $art->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between gap-2 text-xs text-gray-300 hover:text-brandBlue transition">
                    <span class="truncate">&bull; [{{ $art->source }}] {{ $art->title }}</span>
                    <span class="shrink-0 text-[10px] font-mono text-accentGold">Baca &nearr;</span>
                </a>
                @endforeach
            </div>
        </div>
        @empty
        <div class="col-span-full bg-surface border border-theme rounded-2xl p-8 text-center text-sm text-gray-400">
            Belum ada topik trending untuk filter ini. Klik <strong>Refresh News</strong> untuk mengambil berita terbaru dari RSS resmi.
        </div>
        @endforelse
    </div>
</div>
@endsection
