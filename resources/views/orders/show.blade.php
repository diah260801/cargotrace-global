@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between border-b border-theme pb-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Riwayat Pesanan</a>
            <h1 class="text-2xl font-bold heading-font text-white mt-1">{{ $order->order_number }}</h1>
        </div>
        <span class="px-3 py-1 rounded-full bg-brandBlue/15 text-brandBlue border border-brandBlue/30 text-xs font-mono font-bold">
            {{ $order->status }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-2">
            <h2 class="font-bold text-white text-sm">Informasi Penerima</h2>
            <div><span class="text-gray-400">Nama:</span> {{ $order->recipient_name }}</div>
            <div><span class="text-gray-400">Telepon:</span> {{ $order->recipient_phone }}</div>
            <div><span class="text-gray-400">Negara Tujuan:</span> {{ $order->destination_country }}</div>
            <div><span class="text-gray-400">Alamat:</span> {{ $order->shipping_address }}</div>
        </div>

        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3">
            <h2 class="font-bold text-white text-sm">Status Pembayaran</h2>
            <div class="font-mono text-accentGold text-lg font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            <div>Metode: <strong>{{ $order->payment?->payment_method }}</strong></div>
            <div>Status: <strong class="text-brandBlue">{{ $order->payment?->status }}</strong></div>

            @if($order->payment && $order->payment->status !== 'VERIFIED' && $order->user_id === Auth::id())
            <form method="POST" action="{{ route('orders.confirm-payment', $order) }}" class="space-y-2 pt-2 border-t border-theme">
                @csrf
                <input type="text" name="reference_code" value="{{ $order->payment->reference_code }}" required placeholder="Kode Referensi Transfer / Bukti" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="proof_notes" value="{{ $order->payment->proof_notes }}" placeholder="Catatan (mis. Bank Mandiri a.n. Budi)" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <button type="submit" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">
                    Kirim Konfirmasi Pembayaran
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="bg-surface border border-theme rounded-2xl overflow-hidden text-xs">
        <table class="w-full text-left">
            <thead class="bg-darkBg/60 border-b border-theme text-gray-400 font-mono uppercase">
                <tr>
                    <th class="p-3.5">Produk</th>
                    <th class="p-3.5">Harga Satuan</th>
                    <th class="p-3.5">Jumlah</th>
                    <th class="p-3.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/60 text-gray-200">
                @foreach($order->items as $it)
                <tr>
                    <td class="p-3.5 font-medium text-white">{{ $it->product_name }}</td>
                    <td class="p-3.5 font-mono">Rp {{ number_format($it->unit_price, 0, ',', '.') }} / {{ $it->unit }}</td>
                    <td class="p-3.5">{{ $it->quantity }}</td>
                    <td class="p-3.5 text-right font-mono text-accentGold">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
