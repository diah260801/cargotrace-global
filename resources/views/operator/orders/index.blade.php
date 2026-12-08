@extends('layouts.app')

@section('title', 'Operator - Kelola Pesanan, Penawaran & Pengiriman Ekspor')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-theme pb-4">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">Kelola Pesanan, Penawaran &amp; Pengiriman Ekspor</h1>
            <p class="text-xs text-gray-400">Tinjau RFQ Customer, kirim penawaran resmi, verifikasi pembayaran, dan hubungkan pesanan ke data Shipment.</p>
        </div>
        <form method="GET" action="{{ route('operator.orders.index') }}" class="flex items-center gap-2 text-xs">
            <select name="status" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-white">
                <option value="">Semua Status</option>
                @foreach(['MENUNGGU_PENAWARAN', 'MENUNGGU_PERSETUJUAN_CUSTOMER', 'PENDING_PAYMENT', 'MENUNGGU_PEMBAYARAN', 'PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'DALAM_PENGIRIMAN', 'SELESAI', 'DIBATALKAN'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-4 text-xs">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-theme/60 pb-3">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('orders.show', $order) }}" class="font-mono text-sm font-bold text-brandBlue hover:underline">{{ $order->order_number }}</a>
                        <span class="px-2 py-0.5 rounded bg-slate-800 text-cyan-300 border border-slate-700 font-mono text-[10px]">
                            {{ $order->order_type === 'QUOTE' ? 'RFQ' : 'DIRECT' }} &bull; {{ $order->transport_mode ?? 'SEA' }} / {{ $order->incoterms ?? 'FOB' }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-brandBlue/15 text-brandBlue font-mono text-[10px] font-bold">
                            {{ $order->status_label }}
                        </span>
                    </div>
                    <div class="text-gray-300">
                        Customer: <strong>{{ $order->user?->name }}</strong> &bull; Tujuan: <strong>{{ $order->destination_country }}</strong>
                    </div>
                    <div class="text-gray-400">
                        Item: {{ $order->items->map(fn($i) => "{$i->product_name} ({$i->quantity} {$i->unit})")->implode(', ') }}
                    </div>
                </div>

                <div class="text-right space-y-1">
                    <div class="font-mono text-base font-bold text-accentGold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    <div class="text-gray-400">
                        Pembayaran: <strong class="text-white">{{ $order->payment?->status ?? $order->payment_status ?? 'UNPAID' }}</strong>
                        @if($order->payment?->reference_code)
                        &bull; Ref: <span class="font-mono text-cyan-300">{{ $order->payment->reference_code }}</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap justify-end gap-1.5 pt-1">
                        <a href="{{ route('orders.print', $order) }}" target="_blank" class="px-2.5 py-1 rounded bg-darkBg border border-theme text-gray-200 hover:border-brandBlue">Cetak Order</a>
                        <a href="{{ route('orders.payment-receipt', $order) }}" target="_blank" class="px-2.5 py-1 rounded bg-darkBg border border-theme text-cyan-300 hover:border-cyan-400">Bukti Bayar</a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <!-- 1. Update Status -->
                <div class="min-w-0 bg-darkBg/60 border border-theme rounded-xl p-3.5 space-y-2.5 flex flex-col justify-between">
                    <div class="font-mono text-[10px] tracking-wider text-gray-400 uppercase">Perbarui Status Order</div>
                    <form method="POST" action="{{ route('operator.orders.status', $order) }}" class="flex items-center gap-2 min-w-0">
                        @csrf @method('PATCH')
                        <select name="status" class="min-w-0 flex-1 w-full h-9 px-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white truncate">
                            @foreach(['MENUNGGU_PENINJAUAN', 'MENUNGGU_PENAWARAN', 'MENUNGGU_PERSETUJUAN_CUSTOMER', 'MENUNGGU_PEMBAYARAN', 'PENDING_PAYMENT', 'PEMBAYARAN_DIVERIFIKASI', 'PAID', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'DALAM_PENGIRIMAN', 'TERKIRIM', 'SELESAI', 'DIBATALKAN'] as $st)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="shrink-0 h-9 px-3.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">Simpan</button>
                    </form>
                </div>

                <!-- 2. Send Quote OR Verify Payment -->
                <div class="min-w-0 bg-darkBg/60 border border-theme rounded-xl p-3.5 space-y-2.5 flex flex-col justify-between">
                    @if($order->status === 'MENUNGGU_PENAWARAN')
                        <div class="font-mono text-[10px] tracking-wider text-cyan-300 uppercase">Kirim Penawaran Resmi (RFQ)</div>
                        <form method="POST" action="{{ route('operator.orders.send-quote', $order) }}" class="space-y-2 min-w-0">
                            @csrf
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" step="1000" min="0" name="quoted_shipping_fee" placeholder="Ongkir Ekspor (Rp)" required class="min-w-0 w-full h-9 px-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white font-mono">
                                <input type="number" step="1000" min="0" name="quoted_total_amount" placeholder="Total (opsional)" class="min-w-0 w-full h-9 px-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white font-mono">
                            </div>
                            <div class="flex items-center gap-2 min-w-0">
                                <input type="text" name="quote_notes" placeholder="Catatan penawaran / estimasi" class="min-w-0 flex-1 w-full h-9 px-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white">
                                <button type="submit" class="shrink-0 h-9 px-3.5 rounded-lg bg-cyan-500 text-slate-950 font-bold text-xs hover:brightness-110 transition">Kirim</button>
                            </div>
                        </form>
                    @elseif($order->payment && $order->payment->status !== 'VERIFIED')
                        <div class="font-mono text-[10px] tracking-wider text-gray-400 uppercase">Verifikasi Pembayaran</div>
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <form method="POST" action="{{ route('operator.orders.verify-payment', $order) }}">
                                @csrf
                                <input type="hidden" name="action" value="VERIFY">
                                <button type="submit" class="h-9 px-3 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 font-bold text-xs hover:bg-emerald-500/30 transition">Verifikasi Pembayaran</button>
                            </form>
                            <form method="POST" action="{{ route('operator.orders.verify-payment', $order) }}">
                                @csrf
                                <input type="hidden" name="action" value="REJECT">
                                <button type="submit" class="h-9 px-3 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-500/40 text-xs hover:bg-rose-500/30 transition">Tolak</button>
                            </form>
                        </div>
                    @else
                        @php
                            $payDisplay = $order->payment?->status === 'VERIFIED' ? 'Pembayaran Terverifikasi' : $order->status_label;
                        @endphp
                        <div class="font-mono text-[10px] tracking-wider text-gray-400 uppercase">Status Pembayaran</div>
                        <div class="text-emerald-400 font-bold text-sm leading-snug break-words" title="{{ $payDisplay }}">
                            {{ $payDisplay }}
                        </div>
                    @endif
                </div>

                <!-- 3. Shipment Linking / Creation -->
                <div class="min-w-0 md:col-span-2 xl:col-span-1 bg-darkBg/60 border border-theme rounded-xl p-3.5 space-y-2.5 flex flex-col justify-between">
                    <div class="font-mono text-[10px] tracking-wider text-gray-400 uppercase">Pengiriman Ekspor (Shipment)</div>
                    @if($order->shipment)
                        <div class="flex flex-wrap items-center justify-between gap-2 min-w-0">
                            <div class="min-w-0">
                                <div class="font-mono font-bold text-cyan-300 truncate" title="{{ $order->shipment->reference }}">{{ $order->shipment->reference }}</div>
                                <div class="text-[11px] text-gray-400">Status: {{ $order->shipment->status }}</div>
                            </div>
                            <a href="{{ route('shipments.show', $order->shipment) }}" class="shrink-0 h-9 px-3.5 inline-flex items-center rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 transition">Kelola Shipment</a>
                        </div>
                    @elseif($order->payment_status === 'VERIFIED' || in_array($order->status, ['PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PROCESSING', 'PERSIAPAN_BARANG']))
                        <form method="POST" action="{{ route('operator.orders.create-shipment', $order) }}" class="space-y-2 min-w-0">
                            @csrf
                            <div class="grid grid-cols-3 gap-1.5">
                                <select name="origin_id" required class="min-w-0 w-full h-8 px-2 rounded bg-darkBg border border-theme text-white text-[11px]">
                                    @foreach($origins as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->code }}</option>
                                    @endforeach
                                </select>
                                <select name="destination_id" required class="min-w-0 w-full h-8 px-2 rounded bg-darkBg border border-theme text-white text-[11px]">
                                    @foreach($destinations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->code }} ({{ $loc->country_name }})</option>
                                    @endforeach
                                </select>
                                <select name="carrier_id" required class="min-w-0 w-full h-8 px-2 rounded bg-darkBg border border-theme text-white text-[11px]">
                                    @foreach($carriers as $car)
                                    <option value="{{ $car->id }}">{{ $car->name }} ({{ $car->mode }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5">
                                <input type="date" name="expected_departure" value="{{ now()->addDay()->format('Y-m-d') }}" required class="min-w-0 w-full h-8 px-2 rounded bg-darkBg border border-theme text-white text-[11px]">
                                <input type="date" name="expected_arrival" value="{{ now()->addDays(14)->format('Y-m-d') }}" required class="min-w-0 w-full h-8 px-2 rounded bg-darkBg border border-theme text-white text-[11px]">
                            </div>
                            <button type="submit" class="w-full h-9 rounded-lg bg-emerald-500 text-slate-950 font-bold text-xs hover:brightness-110 transition">Buat &amp; Hubungkan Shipment</button>
                        </form>
                    @else
                        <div class="text-gray-500 italic">Shipment dapat dibuat setelah pembayaran diverifikasi.</div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-surface border border-theme rounded-2xl p-8 text-center text-gray-400 text-xs">Belum ada pesanan masuk.</div>
        @endforelse
    </div>

    {{ $orders->links() }}
</div>
@endsection
