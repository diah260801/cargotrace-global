@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between border-b border-theme pb-4">
        <h1 class="text-2xl font-bold heading-font text-white">📋 Riwayat Pesanan Produk</h1>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs">
            + Belanja Produk Lokal
        </a>
    </div>

    <div class="bg-surface border border-theme rounded-2xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-darkBg/60 border-b border-theme text-gray-400 font-mono uppercase">
                <tr>
                    <th class="p-3.5">No. Pesanan</th>
                    <th class="p-3.5">Tanggal</th>
                    <th class="p-3.5">Tujuan</th>
                    <th class="p-3.5">Total</th>
                    <th class="p-3.5">Status Pesanan</th>
                    <th class="p-3.5">Pembayaran</th>
                    <th class="p-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/60 text-gray-200">
                @forelse($orders as $order)
                <tr>
                    <td class="p-3.5 font-mono font-bold text-brandBlue">{{ $order->order_number }}</td>
                    <td class="p-3.5 text-gray-400">{{ $order->created_at?->format('d M Y H:i') }}</td>
                    <td class="p-3.5">{{ $order->destination_country }}</td>
                    <td class="p-3.5 font-mono text-accentGold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-darkBg border border-theme font-mono">{{ $order->status }}</span></td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-darkBg border border-theme font-mono">{{ $order->payment?->status ?? '-' }}</span></td>
                    <td class="p-3.5 text-right">
                        <a href="{{ route('orders.show', $order) }}" class="text-brandBlue hover:underline font-bold">Detail &rarr;</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-400">Belum ada pesanan produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
@endsection
