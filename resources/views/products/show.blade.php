@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('products.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Katalog Produk</a>

    <div class="bg-surface border border-theme rounded-2xl p-6 grid grid-cols-1 md:grid-cols-12 gap-6 shadow-xl">
        <div class="md:col-span-5">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-72 object-cover rounded-xl border border-theme bg-darkBg" onerror="this.src='{{ asset('assets/images/products/kopi-gayo-bubuk.svg') }}'">
        </div>

        <div class="md:col-span-7 flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-mono">
                    <span class="px-2.5 py-0.5 rounded bg-brandBlue/15 text-brandBlue border border-brandBlue/30">{{ $product->category?->name }}</span>
                    <span class="text-gray-400">SKU: {{ $product->sku }}</span>
                </div>
                <h1 class="text-2xl font-bold heading-font text-white">{{ $product->name }}</h1>
                <div class="text-xs text-gray-400">Asal Daerah: <strong class="text-white">{{ $product->origin_region ?? 'Indonesia' }}</strong></div>
                <div class="text-2xl font-bold font-mono text-accentGold pt-1">
                    Rp {{ number_format($product->price, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal">/ {{ $product->unit }}</span>
                </div>
                <p class="text-sm text-gray-300 leading-relaxed pt-2">{{ $product->description }}</p>
            </div>

            <div class="pt-4 border-t border-theme space-y-3">
                <div class="text-xs font-mono">
                    Status Ketersediaan:
                    <strong class="{{ $product->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                        {{ $product->stock > 0 ? "Tersedia ({$product->stock} {$product->unit})" : 'Stok Habis' }}
                    </strong>
                </div>

                @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-24 px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-white text-xs font-mono">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                        🛒 Tambah ke Keranjang
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
