@extends('layouts.app')

@section('title', 'Katalog Produk Lokal Ekspor')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <span class="px-2.5 py-0.5 rounded text-[10px] font-mono uppercase font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30">
                🛍️ KATALOG KOMODITAS INDONESIA
            </span>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white mt-1">
                Katalog Produk Lokal Ekspor
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Kopi Gayo, Batik Nusantara, Furnitur Jati SVLK, Biji Kakao, dan Rempah pilihan langsung dari produsen Indonesia.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(!auth()->check() || auth()->user()->isCustomer())
            <a href="{{ route('cart.index') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                🛒 Keranjang Belanja
            </a>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-lg bg-surface border border-theme text-gray-200 hover:border-brandBlue text-xs font-mono transition">
                📋 Pesanan Saya
            </a>
            @else
            <a href="{{ route('operator.products.index') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                Kelola Produk &amp; Stok
            </a>
            <a href="{{ route('operator.orders.index') }}" class="px-4 py-2 rounded-lg bg-surface border border-theme text-gray-200 hover:border-brandBlue text-xs font-mono transition">
                Kelola Pesanan Ekspor
            </a>
            @endif
        </div>
    </div>

    <!-- Search & Category Filter -->
    <form method="GET" action="{{ route('products.index') }}" class="bg-surface border border-theme rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <div class="sm:col-span-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari Kopi Gayo, Batik, Jati, Aceh..." class="w-full px-3.5 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
        </div>
        <div>
            <select name="category" class="w-full px-3.5 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ $catSlug === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">Filter</button>
            <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-gray-300 hover:text-white">Reset</a>
        </div>
    </form>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($products as $product)
        <div class="bg-surface border border-theme rounded-2xl overflow-hidden flex flex-col justify-between hover:border-brandBlue/60 transition shadow-lg">
            <div>
                <div class="h-44 bg-darkBg relative overflow-hidden">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover" onerror="this.src='{{ asset('assets/images/products/kopi-gayo-bubuk.svg') }}'">
                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-darkBg/90 text-accentGold border border-accentGold/30">
                        {{ $product->category?->name }}
                    </span>
                    @if($product->is_quote_only)
                    <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-cyan-500/90 text-slate-950">
                        Penawaran Ekspor
                    </span>
                    @endif
                </div>
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between text-[11px] font-mono text-gray-400">
                        <span>{{ $product->origin_region ?? 'Indonesia' }}</span>
                        <span class="{{ $product->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $product->stock > 0 ? "Stok: {$product->stock} {$product->unit}" : 'Stok Habis' }}
                        </span>
                    </div>
                    <h2 class="text-sm font-bold text-white leading-snug">
                        <a href="{{ route('products.show', $product) }}" class="hover:text-brandBlue transition">{{ $product->name }}</a>
                    </h2>
                    <p class="text-xs text-gray-400 line-clamp-2">{{ $product->description }}</p>
                    <div class="flex items-center justify-between text-[11px] font-mono text-slate-400">
                        <span>MOQ: <strong class="text-slate-200">{{ $product->moq ?? 1 }} {{ $product->unit }}</strong></span>
                        @if($product->weight_kg)
                        <span>{{ number_format($product->weight_kg, 2) }} kg/{{ $product->unit }}</span>
                        @endif
                    </div>
                    <div class="text-base font-bold font-mono text-accentGold pt-1">
                        @if($product->is_quote_only)
                            <span class="text-sm text-cyan-300">Harga Sesuai Penawaran (RFQ)</span>
                        @else
                            {{ $product->currency ?? 'IDR' }} {{ number_format($product->price, 0, ',', '.') }}
                            <span class="text-[11px] text-gray-400 font-normal">/ {{ $product->unit }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-4 pt-0 flex items-center gap-2">
                <a href="{{ route('products.show', $product) }}" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-gray-200 hover:border-brandBlue transition">
                    Detail
                </a>
                @if((!auth()->check() || auth()->user()->isCustomer()) && $product->stock > 0 && !$product->is_quote_only)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-full py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                        + Keranjang
                    </button>
                </form>
                @elseif((!auth()->check() || auth()->user()->isCustomer()) && $product->stock > 0 && $product->is_quote_only)
                <a href="{{ route('products.show', $product) }}#rfq-form" class="flex-1 text-center py-2 rounded-lg bg-cyan-500 text-slate-950 font-bold text-xs hover:brightness-110 transition">
                    Minta Penawaran
                </a>
                @elseif(auth()->check() && auth()->user()->isStaff())
                <span class="flex-1 text-center py-2 rounded-lg bg-darkBg border border-theme text-[11px] font-mono text-gray-400">
                    Mode Pengawasan
                </span>
                @else
                <span class="flex-1 py-2 rounded-lg bg-slate-700/40 text-gray-400 text-xs text-center">Habis</span>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full bg-surface border border-theme rounded-2xl p-10 text-center text-sm text-gray-400">
            Produk tidak ditemukan. Coba ubah kata kunci pencarian.
        </div>
        @endforelse
    </div>

    <div>{{ $products->links() }}</div>
</div>
@endsection
