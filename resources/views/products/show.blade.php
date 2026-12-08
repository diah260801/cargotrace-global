@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('products.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Katalog Produk</a>

    <div class="bg-surface border border-theme rounded-2xl p-6 grid grid-cols-1 md:grid-cols-12 gap-6 shadow-xl">
        <div class="md:col-span-5 space-y-3">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-72 object-cover rounded-xl border border-theme bg-darkBg" onerror="this.src='{{ asset('assets/images/products/kopi-gayo-bubuk.svg') }}'">

            @if($product->certification_info)
            <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-xs text-emerald-300">
                <strong class="block text-[11px] uppercase font-mono mb-0.5">Informasi Sertifikasi &amp; Kepatuhan</strong>
                {{ $product->certification_info }}
            </div>
            @endif
        </div>

        <div class="md:col-span-7 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
                    <span class="px-2.5 py-0.5 rounded bg-brandBlue/15 text-brandBlue border border-brandBlue/30">{{ $product->category?->name }}</span>
                    <span class="text-gray-400">SKU: {{ $product->sku }}</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-cyan-300 border border-slate-700">MOQ: {{ $product->moq ?? 1 }} {{ $product->unit }}</span>
                </div>

                <h1 class="text-2xl font-bold heading-font text-white">{{ $product->name }}</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs bg-darkBg/60 border border-theme rounded-xl p-3">
                    <div><span class="text-gray-400">Asal Daerah:</span> <strong class="text-white">{{ $product->origin_region ?? 'Indonesia' }}</strong></div>
                    @if($product->producer_name)
                    <div><span class="text-gray-400">Produsen:</span> <strong class="text-white">{{ $product->producer_name }}</strong></div>
                    @endif
                    @if($product->packaging_info)
                    <div class="sm:col-span-2"><span class="text-gray-400">Kemasan Ekspor:</span> <strong class="text-slate-200">{{ $product->packaging_info }}</strong></div>
                    @endif
                    @if($product->weight_kg || $product->dimensions_cm)
                    <div><span class="text-gray-400">Berat Satuan:</span> <strong class="text-white">{{ $product->weight_kg ? number_format($product->weight_kg, 2) . ' kg' : '-' }}</strong></div>
                    <div><span class="text-gray-400">Dimensi:</span> <strong class="text-white">{{ $product->dimensions_cm ? $product->dimensions_cm . ' cm' : '-' }}</strong></div>
                    @endif
                </div>

                <div class="text-2xl font-bold font-mono text-accentGold pt-1">
                    @if($product->is_quote_only)
                        <span class="text-lg text-cyan-300">Harga Ekspor Berdasarkan Penawaran (Request a Quote)</span>
                    @else
                        {{ $product->currency ?? 'IDR' }} {{ number_format($product->price, 0, ',', '.') }}
                        <span class="text-xs text-gray-400 font-normal">/ {{ $product->unit }}</span>
                    @endif
                </div>

                <p class="text-sm text-gray-300 leading-relaxed">{{ $product->description }}</p>
            </div>

            <div class="pt-4 border-t border-theme space-y-3">
                <div class="text-xs font-mono">
                    Status Ketersediaan:
                    <strong class="{{ $product->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                        {{ $product->stock > 0 ? "Tersedia ({$product->stock} {$product->unit})" : 'Stok Habis' }}
                    </strong>
                </div>

                @if($product->stock > 0 && !$product->is_quote_only && (!auth()->check() || auth()->user()->isCustomer()))
                <form method="POST" action="{{ route('cart.add', $product) }}" class="flex flex-wrap items-center gap-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-24 px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-white text-xs font-mono">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                        🛒 Tambah ke Keranjang
                    </button>
                </form>
                @elseif(auth()->check() && auth()->user()->isStaff())
                <div class="text-xs text-gray-400 font-mono">
                    Anda masuk sebagai {{ auth()->user()->role }} (mode pengawasan katalog).
                    <a href="{{ route('operator.products.index') }}" class="text-brandBlue underline ml-1">Kelola Produk &amp; Stok &rarr;</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Request a Quote (Minta Penawaran Ekspor) Form (Customer / Guest only) -->
    @if($product->stock > 0 && (!auth()->check() || auth()->user()->isCustomer()))
    <div id="rfq-form" class="bg-surface border border-theme rounded-2xl p-6 space-y-4 shadow-xl">
        <div>
            <span class="px-2.5 py-0.5 rounded text-[10px] font-mono uppercase font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                REQUEST FOR QUOTATION (RFQ)
            </span>
            <h2 class="text-lg font-bold text-white mt-1">Minta Penawaran Ekspor untuk {{ $product->name }}</h2>
            <p class="text-xs text-gray-400">Ajukan kebutuhan jumlah ekspor (minimal {{ $product->moq ?? 1 }} {{ $product->unit }}), negara tujuan, moda transportasi, dan Incoterms untuk ditinjau oleh Operator CargoTrace.</p>
        </div>

        @auth
        <form method="POST" action="{{ route('orders.quote') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div>
                <label class="block text-gray-400 mb-1">Jumlah ({{ $product->unit }}, min {{ $product->moq ?? 1 }})</label>
                <input type="number" name="quantity" value="{{ max(1, $product->moq ?? 1) }}" min="{{ max(1, $product->moq ?? 1) }}" max="{{ $product->stock }}" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white font-mono">
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Negara Tujuan Ekspor</label>
                <input type="text" name="destination_country" placeholder="contoh: Netherlands / Japan / USA" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-gray-400 mb-1">Moda</label>
                    <select name="transport_mode" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                        <option value="SEA">Laut (Sea)</option>
                        <option value="AIR">Udara (Air)</option>
                        <option value="TRUCK">Darat (Truck)</option>
                        <option value="MULTIMODAL">Multimoda</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 mb-1">Incoterms</label>
                    <select name="incoterms" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                        <option value="FOB">FOB</option>
                        <option value="CIF">CIF</option>
                        <option value="EXW">EXW</option>
                        <option value="DDP">DDP</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Nama Penerima / Perusahaan</label>
                <input type="text" name="recipient_name" value="{{ auth()->user()->company_name ?? auth()->user()->name }}" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Telepon / WhatsApp Penerima</label>
                <input type="text" name="recipient_phone" value="{{ auth()->user()->phone }}" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Alamat Tujuan / Pelabuhan Bongkar</label>
                <input type="text" name="shipping_address" placeholder="Alamat lengkap & pelabuhan/bandara tujuan" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>

            <div class="md:col-span-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input type="text" name="notes" placeholder="Catatan kemasan, dokumen karantina, atau jadwal pengiriman yang diinginkan..." class="flex-1 px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-cyan-500 text-slate-950 font-bold hover:brightness-110 transition">
                    Kirim Permintaan Penawaran
                </button>
            </div>
        </form>
        @else
        <div class="p-4 rounded-xl bg-darkBg border border-theme flex flex-wrap items-center justify-between gap-3 text-xs">
            <span class="text-gray-300">Silakan masuk ke akun Customer Anda untuk mengajukan permintaan penawaran atau menambahkan produk ke keranjang.</span>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold">Masuk ke Portal</a>
        </div>
        @endauth
    </div>
    @endif
</div>
@endsection
