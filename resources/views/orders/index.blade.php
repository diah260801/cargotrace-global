@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-theme pb-4">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">Riwayat Pesanan Ekspor</h1>
            <p class="text-xs text-gray-400 mt-0.5">Pantau status pesanan, verifikasi pembayaran, nomor resi pengiriman, dan cetak dokumen resmi.</p>
        </div>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
            + Jelajahi Produk Nusantara
        </a>
    </div>

    <!-- Search & Filter Toolbar -->
    <form method="GET" action="{{ route('orders.index') }}" class="bg-surface border border-theme rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs">
        <div class="lg:col-span-2">
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Cari No. Order / Resi / Negara</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="ORD-..., RFQ-..., CT-..., Japan" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
        </div>
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Status Order</label>
            <select name="status" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
                <option value="">Semua Status</option>
                @foreach(['MENUNGGU_PENAWARAN', 'MENUNGGU_PERSETUJUAN_CUSTOMER', 'PENDING_PAYMENT', 'MENUNGGU_PEMBAYARAN', 'PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'DALAM_PENGIRIMAN', 'SELESAI', 'DIBATALKAN'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Pembayaran</label>
            <select name="payment_status" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
                <option value="">Semua</option>
                <option value="UNPAID" {{ request('payment_status') === 'UNPAID' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="WAITING_VERIFICATION" {{ request('payment_status') === 'WAITING_VERIFICATION' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="VERIFIED" {{ request('payment_status') === 'VERIFIED' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="REJECTED" {{ request('payment_status') === 'REJECTED' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none focus:border-brandBlue">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">Filter</button>
            <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-gray-300 hover:text-white">Reset</a>
        </div>
    </form>

    <!-- Orders List -->
    <div class="space-y-4">
        @forelse($orders as $order)
        @php
            $firstItem = $order->items->first();
            $thumbUrl = $firstItem?->product?->image_url ?? asset('assets/images/products/kopi-gayo-bubuk.svg');
            $payStatus = $order->payment?->status ?? $order->payment_status ?? 'UNPAID';
        @endphp
        <div class="bg-surface border border-theme rounded-2xl p-4 sm:p-5 space-y-4 text-xs shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-theme/60 pb-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="font-mono font-bold text-sm text-brandBlue">{{ $order->order_number }}</span>
                    <span class="text-gray-400">{{ $order->created_at?->format('d M Y, H:i') }}</span>
                    <span class="px-2 py-0.5 rounded bg-darkBg border border-theme text-gray-200 font-mono">Tujuan: {{ $order->destination_country }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-brandBlue/15 text-brandBlue border border-brandBlue/30 font-mono font-bold">
                        {{ $order->status_label }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full font-mono {{ $payStatus === 'VERIFIED' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' }}">
                        Pembayaran: {{ $payStatus }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <img src="{{ $thumbUrl }}" alt="{{ $firstItem?->product_name ?? 'Produk Ekspor' }}" class="w-16 h-16 rounded-xl object-cover border border-theme bg-darkBg shrink-0" onerror="this.src='{{ asset('assets/images/products/kopi-gayo-bubuk.svg') }}'">
                    <div class="space-y-1">
                        @foreach($order->items as $it)
                        <div>
                            <strong class="text-white">{{ $it->product_name }}</strong>
                            <span class="text-gray-400 font-mono">
                                &bull; {{ $it->quantity }} {{ $it->unit }} &times; Rp {{ number_format($it->unit_price, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach

                        <div class="text-[11px] text-gray-400 pt-0.5">
                            Pengiriman:
                            @if($order->shipment)
                                <strong class="text-emerald-300">{{ $order->shipment->status }}</strong>
                                &bull; Resi: <a href="{{ route('shipments.show', $order->shipment) }}" class="font-mono text-cyan-300 underline">{{ $order->shipment->reference }}</a>
                            @else
                                <span>Belum dibuat</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end justify-between gap-2 shrink-0">
                    <div class="text-right">
                        <div class="text-[10px] font-mono text-gray-400 uppercase">Total Pesanan</div>
                        <div class="text-base font-bold font-mono text-accentGold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('orders.show', $order) }}" class="px-3 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">
                            Detail
                        </a>
                        <a href="{{ route('orders.print', $order) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-200 hover:border-brandBlue transition">
                            Cetak Pesanan
                        </a>
                        @if($order->payment || $order->payment_status !== 'UNPAID')
                        <a href="{{ route('orders.payment-receipt', $order) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-darkBg border border-theme text-cyan-300 hover:border-cyan-400 transition">
                            Bukti Bayar
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-surface border border-theme rounded-2xl p-10 text-center space-y-3">
            <div class="text-base font-bold text-white">Belum ada pesanan yang tercatat</div>
            <p class="text-xs text-gray-400 max-w-md mx-auto">Anda belum memiliki transaksi atau permintaan penawaran ekspor. Jelajahi katalog produk Nusantara untuk mulai memesan.</p>
            <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">
                Jelajahi Katalog Produk
            </a>
        </div>
        @endforelse
    </div>

    {{ $orders->links() }}
</div>
@endsection
