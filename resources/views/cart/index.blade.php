@extends('layouts.app')

@section('title', 'Keranjang Belanja & Checkout')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between border-b border-theme pb-4">
        <h1 class="text-2xl font-bold heading-font text-white">🛒 Keranjang Belanja</h1>
        <a href="{{ route('products.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Lanjut Belanja</a>
    </div>

    @if($cart->items->isEmpty())
    <div class="bg-surface border border-theme rounded-2xl p-10 text-center space-y-3">
        <p class="text-sm text-gray-400">Keranjang belanja Anda masih kosong.</p>
        <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs">
            Lihat Katalog Produk Lokal
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Items -->
        <div class="lg:col-span-7 bg-surface border border-theme rounded-2xl p-5 space-y-4">
            @foreach($cart->items as $item)
            <div class="flex items-center justify-between gap-4 border-b border-theme/60 pb-4 last:border-0 last:pb-0">
                <div class="flex items-center gap-3">
                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-16 h-16 rounded-lg object-cover border border-theme">
                    <div>
                        <div class="font-bold text-sm text-white">{{ $item->product->name }}</div>
                        <div class="text-xs text-accentGold font-mono">Rp {{ number_format($item->product->price, 0, ',', '.') }} / {{ $item->product->unit }}</div>
                        <div class="text-[11px] text-gray-400">Subtotal: Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-1">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 px-2 py-1 rounded bg-darkBg border border-theme text-xs text-white font-mono">
                        <button type="submit" class="px-2 py-1 rounded bg-darkBg border border-theme text-[11px] text-brandBlue hover:border-brandBlue">Ubah</button>
                    </form>
                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2 py-1 rounded bg-rose-500/15 text-rose-300 text-[11px] hover:bg-rose-500/25">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Checkout Form -->
        <div class="lg:col-span-5 bg-surface border border-theme rounded-2xl p-5 space-y-4">
            <h2 class="text-base font-bold text-white border-b border-theme pb-2">Ringkasan &amp; Checkout</h2>
            <div class="space-y-1 text-xs font-mono">
                <div class="flex justify-between text-gray-300"><span>Subtotal Produk:</span> <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-gray-300"><span>Biaya Pengiriman Ekspor:</span> <span>Rp 150.000</span></div>
                <div class="flex justify-between text-base font-bold text-accentGold pt-2 border-t border-theme">
                    <span>Total Bayar:</span>
                    <span>Rp {{ number_format($subtotal + 150000, 0, ',', '.') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-3 text-xs pt-2">
                @csrf
                <div>
                    <label class="block text-gray-400 mb-1">Nama Penerima *</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', Auth::user()->name) }}" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                </div>
                <div>
                    <label class="block text-gray-400 mb-1">No. Telepon *</label>
                    <input type="text" name="recipient_phone" value="{{ old('recipient_phone', Auth::user()->phone) }}" required placeholder="+62..." class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                </div>
                <div>
                    <label class="block text-gray-400 mb-1">Negara Tujuan *</label>
                    <input type="text" name="destination_country" value="{{ old('destination_country', 'Netherlands') }}" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                </div>
                <div>
                    <label class="block text-gray-400 mb-1">Alamat Lengkap *</label>
                    <textarea name="shipping_address" rows="2" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">{{ old('shipping_address') }}</textarea>
                </div>
                <div>
                    <label class="block text-gray-400 mb-1">Metode Pembayaran *</label>
                    <select name="payment_method" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                        <option value="BANK_TRANSFER">Transfer Bank (Verifikasi Manual)</option>
                        <option value="LETTER_OF_CREDIT">Letter of Credit (L/C Ekspor)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">
                    Buat Pesanan Sekarang
                </button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
