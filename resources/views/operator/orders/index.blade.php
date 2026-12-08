@extends('layouts.app')

@section('title', 'Operator - Verifikasi Pesanan & Pembayaran')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between border-b border-theme pb-4">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">💳 Kelola Pesanan &amp; Verifikasi Pembayaran</h1>
            <p class="text-xs text-gray-400">Verifikasi bukti transfer Customer dan perbarui status pemrosesan pesanan.</p>
        </div>
    </div>

    <div class="bg-surface border border-theme rounded-2xl overflow-hidden text-xs">
        <table class="w-full text-left">
            <thead class="bg-darkBg/60 border-b border-theme text-gray-400 font-mono uppercase">
                <tr>
                    <th class="p-3.5">No. Pesanan</th>
                    <th class="p-3.5">Customer</th>
                    <th class="p-3.5">Total</th>
                    <th class="p-3.5">Pembayaran</th>
                    <th class="p-3.5">Status Pesanan</th>
                    <th class="p-3.5 text-right">Aksi Operator</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/60 text-gray-200">
                @forelse($orders as $order)
                <tr>
                    <td class="p-3.5 font-mono font-bold text-brandBlue">
                        <a href="{{ route('orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                    </td>
                    <td class="p-3.5">{{ $order->user?->name }}<br><span class="text-[10px] text-gray-400">{{ $order->destination_country }}</span></td>
                    <td class="p-3.5 font-mono text-accentGold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="p-3.5">
                        <div class="font-mono">{{ $order->payment?->status }}</div>
                        @if($order->payment?->reference_code)
                        <div class="text-[10px] text-gray-400">Ref: {{ $order->payment->reference_code }}</div>
                        @endif
                    </td>
                    <td class="p-3.5">
                        <form method="POST" action="{{ route('operator.orders.status', $order) }}" class="flex items-center gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="px-2 py-1 rounded bg-darkBg border border-theme text-white">
                                @foreach(['PENDING_PAYMENT', 'PAID', 'PROCESSING', 'SHIPPED', 'COMPLETED', 'CANCELLED'] as $st)
                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-2 py-1 rounded bg-darkBg border border-theme text-brandBlue">Ubah</button>
                        </form>
                    </td>
                    <td class="p-3.5 text-right">
                        @if($order->payment && $order->payment->status !== 'VERIFIED')
                        <div class="inline-flex gap-1">
                            <form method="POST" action="{{ route('operator.orders.verify-payment', $order) }}">
                                @csrf
                                <input type="hidden" name="action" value="VERIFY">
                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 font-bold">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('operator.orders.verify-payment', $order) }}">
                                @csrf
                                <input type="hidden" name="action" value="REJECT">
                                <button type="submit" class="px-2.5 py-1 rounded bg-rose-500/20 text-rose-300 border border-rose-500/40">Tolak</button>
                            </form>
                        </div>
                        @else
                        <span class="text-emerald-400 font-mono">Terverifikasi</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-8 text-center text-gray-400">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
@endsection
