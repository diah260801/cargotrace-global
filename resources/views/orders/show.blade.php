@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-theme pb-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Riwayat Pesanan</a>
            <h1 class="text-2xl font-bold heading-font text-white mt-1">
                {{ $order->order_number }}
                <span class="ml-2 text-xs font-mono px-2 py-0.5 rounded bg-slate-800 text-cyan-300 border border-slate-700">
                    {{ $order->order_type === 'QUOTE' ? 'Permintaan Penawaran (RFQ)' : 'Pesanan Langsung' }}
                </span>
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('orders.print', $order) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-xs text-gray-200 hover:border-brandBlue transition">
                Cetak Pesanan
            </a>
            <a href="{{ route('orders.payment-receipt', $order) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-xs text-cyan-300 hover:border-cyan-400 transition">
                Cetak Bukti Pembayaran
            </a>
            <span class="px-3 py-1 rounded-full bg-brandBlue/15 text-brandBlue border border-brandBlue/30 text-xs font-mono font-bold">
                {{ $order->status_label }}
            </span>
        </div>
    </div>

    <!-- Real DB-driven Order Timeline -->
    @php
        $isCancelled = in_array($order->status, ['CANCELLED', 'DIBATALKAN']);
        $isPaid = $order->payment?->status === 'VERIFIED' || $order->payment_status === 'VERIFIED' || in_array($order->status, ['PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PROCESSING', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'SHIPPED', 'DALAM_PENGIRIMAN', 'TERKIRIM', 'COMPLETED', 'SELESAI']);
        $isPreparing = in_array($order->preparation_status, ['PREPARING', 'READY_TO_SHIP', 'HANDED_OVER']) || in_array($order->status, ['PROCESSING', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'SHIPPED', 'DALAM_PENGIRIMAN', 'TERKIRIM', 'COMPLETED', 'SELESAI']);
        $hasShipment = (bool) $order->shipment;
        $isCompleted = ($order->shipment && $order->shipment->status === 'DELIVERED') || in_array($order->status, ['TERKIRIM', 'COMPLETED', 'SELESAI']);

        $steps = [
            ['label' => 'Pesanan Dibuat', 'done' => true, 'time' => $order->created_at?->format('d M Y H:i')],
            ['label' => $order->order_type === 'QUOTE' ? 'Penawaran Disetujui' : 'Konfirmasi Order', 'done' => $order->order_type !== 'QUOTE' || (bool) $order->customer_approved_at, 'time' => $order->customer_approved_at?->format('d M Y H:i')],
            ['label' => 'Pembayaran Diverifikasi', 'done' => $isPaid, 'time' => $order->payment?->verified_at?->format('d M Y H:i')],
            ['label' => 'Persiapan Barang', 'done' => $isPreparing, 'time' => null],
            ['label' => 'Shipment & Resi Terbit', 'done' => $hasShipment, 'time' => $order->shipment?->created_at?->format('d M Y H:i')],
            ['label' => 'Selesai / Terkirim', 'done' => $isCompleted, 'time' => $order->shipment?->actual_arrival?->format('d M Y H:i')],
        ];
    @endphp
    <div class="bg-surface border border-theme rounded-2xl p-4">
        <div class="text-[10px] font-mono uppercase text-gray-400 mb-3">
            Timeline Proses Pesanan {{ $isCancelled ? '(Pesanan Dibatalkan)' : '' }}
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-xs">
            @foreach($steps as $idx => $step)
            <div class="p-2.5 rounded-xl border {{ $step['done'] ? 'bg-emerald-500/10 border-emerald-500/40 text-emerald-200' : 'bg-darkBg/50 border-theme text-gray-500' }}">
                <div class="font-mono text-[10px]">{{ $idx + 1 }}. {{ $step['done'] ? 'Tercatat' : 'Menunggu' }}</div>
                <div class="font-semibold mt-0.5 {{ $step['done'] ? 'text-white' : 'text-gray-400' }}">{{ $step['label'] }}</div>
                @if($step['time'])
                <div class="text-[10px] font-mono text-gray-400 mt-0.5">{{ $step['time'] }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <!-- Clear 4-Stage Status Breakdown -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-[10px] font-mono text-gray-400 uppercase">Status Order</div>
            <div class="font-bold text-white mt-1">{{ $order->status_label }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-[10px] font-mono text-gray-400 uppercase">Status Pembayaran</div>
            <div class="font-bold text-cyan-300 mt-1">{{ $order->payment?->status ?? $order->payment_status ?? 'UNPAID' }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-[10px] font-mono text-gray-400 uppercase">Persiapan Barang</div>
            <div class="font-bold text-amber-300 mt-1">{{ $order->preparation_status ?? 'NOT_STARTED' }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-[10px] font-mono text-gray-400 uppercase">Status Pengiriman</div>
            <div class="font-bold text-emerald-300 mt-1">
                @if($order->shipment)
                    {{ $order->shipment->status }} ({{ $order->shipment->reference }})
                @else
                    Belum Dijadwalkan
                @endif
            </div>
        </div>
    </div>

    <!-- Customer Quote Approval Banner -->
    @if($order->status === 'MENUNGGU_PERSETUJUAN_CUSTOMER' && $order->user_id === Auth::id())
    <div class="bg-cyan-500/10 border border-cyan-500/40 rounded-2xl p-5 space-y-3 text-xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-cyan-300">Penawaran Resmi dari Operator CargoTrace</h2>
                <p class="text-gray-300 mt-0.5">Silakan tinjau rincian biaya pengiriman dan catatan ekspor di bawah sebelum menyetujui.</p>
            </div>
            <div class="text-right font-mono">
                <div class="text-gray-400">Ongkos Kirim Ekspor: <strong class="text-white">Rp {{ number_format($order->quoted_shipping_fee ?? $order->shipping_fee, 0, ',', '.') }}</strong></div>
                <div class="text-base text-accentGold font-bold">Total Penawaran: Rp {{ number_format($order->quoted_total_amount ?? $order->total_amount, 0, ',', '.') }}</div>
            </div>
        </div>
        @if($order->quote_notes)
        <div class="p-3 rounded-lg bg-darkBg/70 border border-theme text-gray-300">
            <strong>Catatan Operator:</strong> {{ $order->quote_notes }}
        </div>
        @endif
        <div class="flex flex-wrap items-center gap-3 pt-1">
            <form method="POST" action="{{ route('orders.respond-quote', $order) }}">
                @csrf
                <input type="hidden" name="decision" value="APPROVE">
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-500 text-slate-950 font-bold hover:brightness-110 transition">
                    Setujui Penawaran &amp; Lanjut Pembayaran
                </button>
            </form>
            <form method="POST" action="{{ route('orders.respond-quote', $order) }}">
                @csrf
                <input type="hidden" name="decision" value="REJECT">
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30 transition">
                    Tolak Penawaran
                </button>
            </form>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-2">
            <h2 class="font-bold text-white text-sm">Informasi Penerima &amp; Ekspor</h2>
            <div><span class="text-gray-400">Nama:</span> {{ $order->recipient_name }}</div>
            <div><span class="text-gray-400">Telepon:</span> {{ $order->recipient_phone }}</div>
            <div><span class="text-gray-400">Negara Tujuan:</span> {{ $order->destination_country }}</div>
            <div><span class="text-gray-400">Moda &amp; Incoterms:</span> <strong>{{ $order->transport_mode ?? 'SEA' }} / {{ $order->incoterms ?? 'FOB' }}</strong></div>
            <div><span class="text-gray-400">Alamat:</span> {{ $order->shipping_address }}</div>
            @if($order->notes)
            <div><span class="text-gray-400">Catatan:</span> {{ $order->notes }}</div>
            @endif
        </div>

        <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3">
            <h2 class="font-bold text-white text-sm">Ringkasan Nilai &amp; Pembayaran</h2>
            <div class="space-y-1 text-gray-300">
                <div class="flex justify-between"><span>Subtotal Produk:</span><span class="font-mono">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Biaya Pengiriman Ekspor:</span><span class="font-mono">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span></div>
            </div>
            <div class="font-mono text-accentGold text-lg font-bold pt-1 border-t border-theme">
                Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </div>
            @if($order->payment)
            <div>Metode: <strong>{{ $order->payment->payment_method }}</strong> &bull; Status: <strong class="text-brandBlue">{{ $order->payment->status }}</strong></div>
            @endif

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

    <!-- Linked Shipments & Tracking -->
    @php
        $linkedShipments = $order->shipments->isNotEmpty() ? $order->shipments : ($order->shipment ? collect([$order->shipment]) : collect());
    @endphp
    @if($linkedShipments->isNotEmpty())
    <div class="bg-surface border border-theme rounded-2xl p-5 space-y-3 text-xs">
        <h2 class="font-bold text-white text-sm">Pengiriman Internasional Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($linkedShipments as $ship)
            <div class="p-3.5 rounded-xl bg-darkBg border border-theme flex items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="font-mono font-bold text-cyan-300">{{ $ship->reference }}</div>
                    <div class="text-gray-300">{{ $ship->origin?->city ?? 'Indonesia' }} &rarr; {{ $ship->destination?->city ?? $order->destination_country }}</div>
                    <div class="text-[11px] text-gray-400">Moda: {{ $ship->carrier?->mode ?? 'SEA' }} &bull; Status: <strong class="text-emerald-300">{{ $ship->status }}</strong></div>
                </div>
                <div class="flex flex-col gap-1.5 text-right">
                    <a href="{{ route('shipments.show', $ship) }}" class="px-3 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110">Detail &amp; Timeline</a>
                    @if($ship->share_token)
                    <a href="{{ route('public.track', $ship->share_token) }}" class="text-[11px] font-mono text-cyan-300 hover:underline">Lacak Publik &rarr;</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Order Items Table -->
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
                    <td class="p-3.5">{{ $it->quantity }} {{ $it->unit }}</td>
                    <td class="p-3.5 text-right font-mono text-accentGold">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
