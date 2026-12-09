@extends('layouts.app')

@section('title', $user && $user->isCustomer() ? 'Portal Konsinyasi Eksportir' : 'Executive Mission Control & Fleet Radar')

@section('content')
<div class="space-y-6">

    <!-- Top Mission Control Telemetry Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                @if($user && $user->isCustomer())
                <span class="px-2.5 py-1 rounded text-[10px] mono-font uppercase font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 shadow">
                    📦 PORTAL MITRA EKSPORTIR
                </span>
                <span class="text-xs text-gray-400 font-mono">{{ $user->company_name ?? 'Pelanggan Terdaftar' }} &bull; Akun ID #{{ $user->id }}</span>
                @else
                <span class="px-2.5 py-1 rounded text-[10px] mono-font uppercase font-bold bg-accentGold text-darkBg shadow">
                    🛰️ MISSION CONTROL COCKPIT
                </span>
                <span class="text-xs text-gray-400 font-mono">Ekspor Indonesia Global Visibility &bull; Global Fleet Telemetry 24/7</span>
                @endif
            </div>

            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white mt-1 flex flex-wrap items-center gap-3">
                @if($user && $user->isCustomer())
                <span>Selamat Datang, {{ $user->name }}</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono font-bold border border-emerald-500/30 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    {{ $totalShipments }} Konsinyasi Anda ({{ $inTransitCount }} Dalam Perjalanan)
                </span>
                @else
                <span>CargoTrace Global Mission Control</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono font-bold border border-emerald-500/30 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    {{ $totalShipments }} Active Consignments ({{ $inTransitCount }} Berlayar/Terbang)
                </span>
                @endif
            </h1>

            <p class="text-xs text-gray-400 mt-1">
                @if($user && $user->isCustomer())
                Pantau status pengiriman barang ekspor Anda ke pelabuhan dunia secara transparan, unduh dokumen pabean resmi, dan periksa estimasi waktu tiba (ETA).
                @else
                Pusat visualisasi komando: Peta telemetri armada ekspor, radar 5 selat strategis, jam dunia, analitik Chart.js, dan triage insiden operasional.
                @endif
            </p>
        </div>

        <!-- Action & Quick Navigation Toolbar -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <!-- Switch to 3D Globe View -->
            <a href="{{ route('map.index') }}" class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-accentGold to-amber-500 text-darkBg font-bold font-mono flex items-center gap-1.5 shadow hover:brightness-110 transition">
                <span>🌐</span>
                <span>Mode 3D Globe (/map)</span>
            </a>

            <!-- Standalone Leaflet Map View -->
            <a href="{{ route('map.leaflet') }}" class="px-3.5 py-2 rounded-lg bg-surface border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-mono flex items-center gap-1.5 shadow transition">
                <span>🗺️</span>
                <span>Peta Satelit 2D</span>
            </a>

            <!-- Export CSV -->
            <button onclick="exportShipmentsToCSV()" class="px-3 py-2 rounded-lg bg-darkBg border border-theme hover:border-brandBlue text-gray-300 hover:text-white font-mono flex items-center gap-1.5 transition" title="Unduh data konsinyasi ke format CSV">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Ekspor CSV</span>
            </button>

            <!-- Role-appropriate Primary Action -->
            @if($user && $user->isOperator())
            <a href="{{ route('shipments.create') }}" class="px-3.5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 shadow flex items-center gap-1.5 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Buat Pengiriman Baru</span>
            </a>
            @elseif($user && $user->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 shadow flex items-center gap-1.5 transition">
                <span>Kelola Pengguna &amp; Sistem</span>
            </a>
            @else
            <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 shadow flex items-center gap-1.5 transition">
                <span>Jelajahi Katalog Ekspor</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Role-Scoped Export Orders & Commerce Summary -->
    @if(isset($orderStats))
    <div class="bg-surface border border-theme rounded-2xl p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded font-mono font-bold uppercase bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                    {{ $user && $user->isCustomer() ? 'Pesanan Ekspor Anda' : ($user && $user->isAdmin() ? 'Ringkasan Bisnis Ekspor (Admin)' : 'Operasional Pesanan (Operator)') }}
                </span>
                <span class="text-gray-400">Terhubung langsung dengan alur pengiriman &amp; resi</span>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @if($user && $user->isCustomer())
                    <a href="{{ route('orders.index') }}" class="px-3 py-1 rounded-lg bg-darkBg border border-theme text-cyan-300 hover:border-cyan-400">Riwayat Pesanan ({{ $orderStats['total'] }})</a>
                    <a href="{{ route('cart.index') }}" class="px-3 py-1 rounded-lg bg-darkBg border border-theme text-gray-200 hover:border-brandBlue">Keranjang</a>
                @else
                    <a href="{{ route('operator.orders.index') }}" class="px-3 py-1 rounded-lg bg-darkBg border border-theme text-cyan-300 hover:border-cyan-400">Kelola Pesanan ({{ $orderStats['total'] }})</a>
                    <a href="{{ route('operator.products.index') }}" class="px-3 py-1 rounded-lg bg-darkBg border border-theme text-gray-200 hover:border-brandBlue">Kelola Produk</a>
                    @if($user && $user->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-1 rounded-lg bg-amber-500/20 border border-amber-500/40 text-amber-300 font-bold">Kelola Pengguna</a>
                    @endif
                @endif
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-darkBg/70 border border-theme">
                <div class="text-[10px] font-mono text-gray-400 uppercase">Total Pesanan</div>
                <div class="text-lg font-bold text-white mt-0.5">{{ $orderStats['total'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-darkBg/70 border border-theme">
                <div class="text-[10px] font-mono text-gray-400 uppercase">Penawaran (RFQ) Aktif</div>
                <div class="text-lg font-bold text-cyan-300 mt-0.5">{{ $orderStats['pending_quotes'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-darkBg/70 border border-theme">
                <div class="text-[10px] font-mono text-gray-400 uppercase">Menunggu Pembayaran</div>
                <div class="text-lg font-bold text-amber-300 mt-0.5">{{ $orderStats['pending_payment'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-darkBg/70 border border-theme">
                <div class="text-[10px] font-mono text-gray-400 uppercase">Diproses / Dikirim</div>
                <div class="text-lg font-bold text-emerald-300 mt-0.5">{{ $orderStats['active_processing'] }}</div>
            </div>
        </div>

        @if(isset($recentOrders) && $recentOrders->isNotEmpty())
        <div class="overflow-x-auto pt-2 border-t border-theme/60">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] font-mono uppercase text-gray-400">
                    <tr>
                        <th class="py-2 pr-3">No. Pesanan</th>
                        <th class="py-2 pr-3">Tujuan</th>
                        <th class="py-2 pr-3">Total</th>
                        <th class="py-2 pr-3">Status</th>
                        <th class="py-2 pr-3">Resi Shipment</th>
                        <th class="py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-theme/40">
                    @foreach($recentOrders as $ord)
                    <tr>
                        <td class="py-2 pr-3 font-mono font-bold text-brandBlue">{{ $ord->order_number }}</td>
                        <td class="py-2 pr-3 text-gray-300">{{ $ord->destination_country }}</td>
                        <td class="py-2 pr-3 font-mono text-accentGold">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                        <td class="py-2 pr-3 font-mono text-[11px] text-white">{{ $ord->status_label }}</td>
                        <td class="py-2 pr-3 font-mono text-[11px]">
                            @if($ord->shipment)
                                <a href="{{ route('shipments.show', $ord->shipment) }}" class="text-cyan-300 underline">{{ $ord->shipment->reference }}</a>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="py-2 text-right">
                            <a href="{{ route('orders.show', $ord) }}" class="text-brandBlue hover:underline font-semibold">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @elseif(isset($recentOrders))
        <div class="text-xs text-gray-400 pt-2 border-t border-theme/60 flex flex-wrap items-center justify-between gap-2">
            <span>Belum ada pesanan ekspor tercatat.</span>
            <a href="{{ route('products.index') }}" class="text-brandBlue hover:underline font-semibold">Mulai dari Katalog Produk &rarr;</a>
        </div>
        @endif
    </div>
    @endif

    <!-- Live World Clocks HUD -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-xs font-mono">
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇮🇩 Jakarta (WIB)</span>
            <span id="dash-clock-jkt" class="text-brandBlue font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇸🇬 Singapore (SGT)</span>
            <span id="dash-clock-sin" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇯🇵 Tokyo (JST)</span>
            <span id="dash-clock-tyo" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇦🇪 Dubai (GST)</span>
            <span id="dash-clock-dxb" class="text-accentGold font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇳🇱 Rotterdam (CET)</span>
            <span id="dash-clock-rtm" class="text-white font-bold">--:--:--</span>
        </div>
        <div class="bg-surface/90 border border-theme p-2.5 rounded-xl flex items-center justify-between shadow-sm">
            <span class="text-gray-400 flex items-center gap-1.5">🇺🇸 New York (EST)</span>
            <span id="dash-clock-nyc" class="text-white font-bold">--:--:--</span>
        </div>
    </div>

    <!-- 5 Strategic Maritime Chokepoints Radar Strip -->
    <div class="bg-surface/90 border border-theme rounded-2xl p-3 shadow-sm">
        <div class="flex items-center justify-between text-xs font-mono mb-2 pb-1.5 border-b border-theme/60">
            <span class="text-white font-bold flex items-center gap-2">
                <span>🛡️ Radar 5 Selat Strategis Pelayaran Dunia</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            </span>
            <span class="text-[10px] text-gray-400">Jalur Utama Ekspor Indonesia ke Eropa, Timur Tengah & Amerika</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2 text-[11px] font-mono">
            @foreach($chokepoints as $cp)
            @php
                $statusBadge = match($cp['status']) {
                    'NORMAL' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                    'CONGESTED' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                    'ALERT' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                    default => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                };
            @endphp
            <div class="p-2.5 rounded-xl bg-darkBg/60 border border-theme space-y-1">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-white truncate">{{ $cp['name'] }}</span>
                    <span class="px-1.5 py-0.2 rounded text-[9px] border {{ $statusBadge }} font-bold">{{ $cp['status'] }}</span>
                </div>
                <div class="text-[10px] text-gray-400 truncate">{{ $cp['region'] }}</div>
                <div class="text-[10px] text-gray-300 leading-tight line-clamp-2">{{ $cp['advisory'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5 CORE KPI HERO STAT CARDS (REAL DATABASE COMPUTATION)                    -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- Card 1: Total Shipments -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs font-mono uppercase">
                <span>Total Konsinyasi</span>
                <span class="p-1.5 rounded-lg bg-brandBlue/15 text-brandBlue">📦</span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono text-white flex items-baseline gap-1">
                <span class="count-up" data-target="{{ $totalShipments }}">{{ $totalShipments }}</span>
                <span class="text-xs font-normal text-gray-400">lot</span>
            </div>
            <div class="mt-1 text-xs text-gray-400 truncate">
                <span class="text-emerald-400 font-medium">100% Tercatat Resmi</span>
            </div>
        </div>

        <!-- Card 2: In-Transit -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs font-mono uppercase">
                <span>Dalam Perjalanan</span>
                <span class="p-1.5 rounded-lg bg-sky-500/15 text-sky-400">🌊</span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono text-sky-300 flex items-baseline gap-1">
                <span class="count-up" data-target="{{ $inTransitCount }}">{{ $inTransitCount }}</span>
                <span class="text-xs font-normal text-gray-400">armada</span>
            </div>
            <div class="mt-1 text-xs text-gray-400 truncate">
                Laut & udara sedang bergerak
            </div>
        </div>

        <!-- Card 3: Delivered -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs font-mono uppercase">
                <span>Berhasil Tiba</span>
                <span class="p-1.5 rounded-lg bg-emerald-500/15 text-emerald-400">✅</span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono text-emerald-300 flex items-baseline gap-1">
                <span class="count-up" data-target="{{ $deliveredCount }}">{{ $deliveredCount }}</span>
                <span class="text-xs font-normal text-gray-400">selesai</span>
            </div>
            <div class="mt-1 text-xs text-gray-400 truncate">
                Tuntas dibongkar di tujuan
            </div>
        </div>

        <!-- Card 4: Delayed / Exceptions -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs font-mono uppercase">
                <span>Terlambat / Kendala</span>
                <span class="p-1.5 rounded-lg bg-rose-500/15 text-rose-400">⚠️</span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono text-rose-300 flex items-baseline gap-1">
                <span class="count-up" data-target="{{ $delayedCount }}">{{ $delayedCount }}</span>
                <span class="text-xs font-normal text-rose-400">perlu atensi</span>
            </div>
            <div class="mt-1 text-xs text-gray-400 truncate">
                {{ $activeExceptionsCount }} exception aktif
            </div>
        </div>

        <!-- Card 5: Pending / Booked -->
        <div class="bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs font-mono uppercase">
                <span>Menunggu Pemuatan</span>
                <span class="p-1.5 rounded-lg bg-indigo-500/15 text-indigo-400">📋</span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono text-indigo-300 flex items-baseline gap-1">
                <span class="count-up" data-target="{{ $pendingCount }}">{{ $pendingCount }}</span>
                <span class="text-xs font-normal text-gray-400">lot</span>
            </div>
            <div class="mt-1 text-xs text-gray-400 truncate">
                Tahap verifikasi & stuffing
            </div>
        </div>
    </div>

    <!-- Green Logistics ESG Metric Banner -->
    <div class="bg-surface/80 border border-theme rounded-2xl p-3 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-lg shrink-0">
                🌱
            </span>
            <div>
                <span class="font-bold text-white flex items-center gap-2">
                    <span>Estimasi Jejak Karbon ESG Ekspor: <strong class="text-emerald-400 font-mono">{{ number_format($totalCo2Kg / 1000, 1) }} Ton CO2e</strong></span>
                    <span class="px-2 py-0.2 rounded text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Grade A (Maritime Efficiency)</span>
                </span>
                <p class="text-[11px] text-gray-400">
                    Dihitung berdasarkan koefisien standar IMO (16g CO2/ton.km untuk kapal laut vs 500g CO2/ton.km untuk pesawat udara).
                </p>
            </div>
        </div>
        <a href="{{ route('calculator.index') }}" class="px-3 py-1.5 rounded-lg bg-darkBg border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-mono text-[11px] shrink-0 text-center transition">
            Hitung Simulasi Emisi &rarr;
        </a>
    </div>

    <!-- ========================================================================= -->
    <!-- CUSTOMER ROLE: EXCLUSIVE CONSIGNMENT & DOCUMENT QUICK ACCESS BAR          -->
    <!-- ========================================================================= -->
    @if($user && $user->isCustomer())
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-theme pb-3">
            <div>
                <h3 class="text-base font-bold text-white heading-font flex items-center gap-2">
                    <span>📑 Dokumen Ekspor & Konsinyasi Aktif Anda</span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-mono bg-brandBlue/20 text-brandBlue font-bold border border-brandBlue/30">
                        {{ $allShipments->count() }} Terdaftar
                    </span>
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Akses instan cetak dokumen ekspor resmi untuk pengurusan pabean dan perbankan (L/C).
                </p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-mono text-brandBlue hover:underline flex items-center gap-1">
                <span>Lihat Semua Konsinyasi</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-gray-400 font-mono uppercase bg-darkBg/60 border-b border-theme text-[11px]">
                    <tr>
                        <th class="p-3">No. Referensi</th>
                        <th class="p-3">Komoditas & Rute</th>
                        <th class="p-3">Carrier / Moda</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Dokumen Siap Cetak</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-theme/60 text-gray-200">
                    @forelse($allShipments->take(5) as $s)
                    @php
                        $statusBadge = match($s->status) {
                            'CREATED' => 'bg-slate-500/20 text-slate-300 border-slate-500/40',
                            'BOOKED' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                            'PICKED_UP' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40',
                            'IN_TRANSIT' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                            'DELIVERED' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                            default => 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                        };
                    @endphp
                    <tr class="hover:bg-darkBg/30 transition dash-shipment-row" data-mode="{{ $s->carrier?->mode ?? 'SEA' }}">
                        <td class="p-3 font-mono font-bold text-brandBlue">
                            <a href="{{ route('shipments.show', $s->id) }}" class="hover:underline">
                                {{ $s->reference }}
                            </a>
                        </td>
                        <td class="p-3">
                            <div class="font-medium text-white">{{ $s->cargo_type }}</div>
                            <div class="text-[10px] text-gray-400">
                                {{ $s->origin?->city }} &rarr; {{ $s->destination?->city }} ({{ $s->destination?->country_name }})
                            </div>
                        </td>
                        <td class="p-3 font-mono text-[11px]">
                            <span>{{ $s->carrier?->mode === 'AIR' ? '✈️' : ($s->carrier?->mode === 'TRUCK' ? '🚚' : '🚢') }}</span>
                            <span>{{ $s->carrier?->name }}</span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono border font-bold {{ $statusBadge }}">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <a href="{{ route('documents.invoice', $s->id) }}" target="_blank" class="px-2 py-1 rounded bg-darkBg border border-theme hover:border-brandBlue text-gray-300 hover:text-white text-[10px] font-mono" title="Commercial Invoice">
                                    📄 Invoice
                                </a>
                                <a href="{{ route('documents.packing-list', $s->id) }}" target="_blank" class="px-2 py-1 rounded bg-darkBg border border-theme hover:border-brandBlue text-gray-300 hover:text-white text-[10px] font-mono" title="Packing List">
                                    📦 Packing List
                                </a>
                                <a href="{{ route('documents.bill-of-lading', $s->id) }}" target="_blank" class="px-2 py-1 rounded bg-darkBg border border-theme hover:border-brandBlue text-gray-300 hover:text-white text-[10px] font-mono" title="Bill of Lading / AWB">
                                    📑 B/L
                                </a>
                                <a href="{{ route('documents.customs-checklist', $s->id) }}" target="_blank" class="px-2 py-1 rounded bg-darkBg border border-theme hover:border-brandBlue text-accentGold text-[10px] font-mono" title="Checklist Bea Cukai">
                                    📋 BC 3.0
                                </a>
                            </div>
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('shipments.show', $s->id) }}" class="px-2.5 py-1 rounded bg-brandBlue/15 text-brandBlue hover:bg-brandBlue/25 font-bold font-mono text-[11px] transition">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-400 text-xs">
                            Anda belum memiliki konsinyasi ekspor aktif. Klik tombol "Buat Pengiriman Baru" di atas untuk mendaftarkan ekspor Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- HERO FEATURE: EMBEDDED LIVE FLEET TELEMETRY & WORLD CORRIDOR RADAR MAP   -->
    <!-- ========================================================================= -->
    <div class="bg-surface border border-theme rounded-2xl p-4 shadow-xl space-y-3 relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-theme pb-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] mono-font uppercase font-bold bg-brandBlue text-darkBg">
                        LIVE RADAR MAP
                    </span>
                    <h2 class="text-base sm:text-lg font-bold heading-font text-white flex items-center gap-2">
                        <span>Peta Armada Ekspor Indonesia Bergerak Real-Time</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    </h2>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">
                    Memantau kapal laut & penerbangan kargo ekspor Indonesia di perairan dunia dengan ubin Satelit Esri, rotasi haluan dinamis, dan cuaca Open-Meteo.
                </p>
            </div>

            <!-- Map Controls & Mode Toggles -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-mono">
                <!-- Mode Filter -->
                <div class="inline-flex rounded-lg border border-theme bg-darkBg p-1 text-[11px]">
                    <button type="button" onclick="setDashFilter('ALL')" id="dash-btn-all" class="px-2.5 py-1 rounded bg-brandBlue text-darkBg font-bold transition">Semua</button>
                    <button type="button" onclick="setDashFilter('SEA')" id="dash-btn-sea" class="px-2.5 py-1 rounded text-gray-300 hover:text-white transition">🚢 Laut</button>
                    <button type="button" onclick="setDashFilter('AIR')" id="dash-btn-air" class="px-2.5 py-1 rounded text-gray-300 hover:text-white transition">✈️ Udara</button>
                    <button type="button" onclick="setDashFilter('TRUCK')" id="dash-btn-truck" class="px-2.5 py-1 rounded text-gray-300 hover:text-white transition">🚚 Darat</button>
                </div>

                <!-- Navigation Quick Buttons -->
                <button type="button" onclick="dashFitIndonesia()" class="px-2.5 py-1.5 rounded-lg bg-darkBg border border-theme text-accentGold hover:text-white transition" title="Fokus Indonesia">
                    Indonesia
                </button>
                <button type="button" id="dash-btn-follow" onclick="dashToggleFollow()" class="px-2.5 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-300 hover:text-white transition" title="Ikuti Kapal Terpilih">
                    Ikuti
                </button>
                <button type="button" id="dash-btn-wx" onclick="dashToggleWeather()" class="px-2.5 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-300 hover:text-white transition" title="Prakiraan Cuaca Pelabuhan">
                    Cuaca
                </button>

                <!-- Fullscreen / 3D Globe Link -->
                <a href="{{ route('map.index') }}" class="px-3 py-1.5 rounded-lg bg-accentGold/20 border border-accentGold/40 text-accentGold font-bold hover:bg-accentGold hover:text-darkBg transition flex items-center gap-1">
                    <span>🌐 3D Globe</span>
                </a>
            </div>
        </div>

        <!-- Embedded Map Layout with Integrated Vessel Telemetry Sidebar -->
        <div class="relative w-full rounded-xl overflow-hidden border border-theme bg-[#0A0F20]" style="height: 480px;">
            <!-- Map Container -->
            <div id="dash-map" class="w-full h-full"></div>

            <!-- Country Search Overlay (Top Left inside map) -->
            <div id="dash-search-box" class="absolute top-3 left-3 z-[400] w-64 max-w-[calc(100%-24px)]">
                <div class="relative">
                    <input type="search" id="dash-search-input" placeholder="Cari negara (Belanda, Jepang, AS...)" autocomplete="off" class="w-full px-3 py-2 rounded-xl bg-darkSurface/90 border border-theme text-xs text-white placeholder-gray-400 focus:outline-none focus:border-accentGold shadow-lg backdrop-blur-md">
                    <div id="dash-search-hits" class="absolute top-full left-0 right-0 mt-1 max-h-48 overflow-y-auto space-y-1 z-[500]"></div>
                </div>
            </div>

            <!-- Slide-out Telemetry & Country Profile Drawer -->
            <div id="dash-drawer" class="hidden absolute top-3 right-3 bottom-3 w-80 max-w-[calc(100%-24px)] z-[500] bg-darkSurface/95 border border-theme rounded-2xl p-4 shadow-2xl overflow-y-auto backdrop-blur-md text-xs space-y-3">
                <div class="flex items-center justify-between border-b border-theme pb-2">
                    <span id="dash-drawer-tag" class="text-[10px] font-mono uppercase font-bold text-accentGold">Telemetri Konsinyasi</span>
                    <button onclick="dashCloseDrawer()" class="text-gray-400 hover:text-white text-lg">&times;</button>
                </div>
                <div id="dash-drawer-content" class="space-y-3">
                    <!-- Populated via JavaScript -->
                </div>
            </div>

            <!-- Bottom Left Telemetry Legend -->
            <div id="dash-legend-box" class="absolute bottom-3 left-3 z-[400] hidden sm:flex flex-wrap items-center gap-x-3 gap-y-1 max-w-[calc(100%-24px)] px-3 py-1.5 rounded-lg bg-darkSurface/90 border border-theme text-[10px] font-mono text-gray-300 backdrop-blur-md">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-1 bg-[#E0B050] rounded"></span> Rute Terlampaui</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-1 border-t-2 border-dashed border-[#38bdf8]"></span> Sisa Laut</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-1 border-t-2 border-dashed border-[#a78bfa]"></span> Sisa Udara</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-1 border-t-2 border-dashed border-[#f59e0b]"></span> Sisa Darat</span>
                <span class="flex items-center gap-1.5">🚢 Kapal Laut</span>
                <span class="flex items-center gap-1.5">✈️ Pesawat Kargo</span>
                <span class="flex items-center gap-1.5">🚚 Truk Darat</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 inline-block rounded-sm bg-[#E0B050]"></span> Pin Tujuan</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 inline-block rounded-full bg-[#facc15] border border-[#0A0F20]"></span> Pelabuhan / Bandara / Gudang Darat</span>
            </div>
        </div>
    </div>

    <!-- 4 Chart.js Visualizers Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Chart 1: Status Distribution -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>1. Siklus Status Pengiriman Ekspor</span>
                </h3>
                <span class="text-xs text-gray-400 font-mono">Doughnut</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Destination Countries -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>2. Negara Tujuan Mitra Ekspor Terbesar</span>
                </h3>
                <span class="text-xs text-gray-400 font-mono">Horizontal Bar</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="destinationChart"></canvas>
            </div>
        </div>

        <!-- Chart 3: Reliability & Delay Severity Radar -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>3. Tingkat Keandalan Jadwal (EtaService)</span>
                </h3>
                <span class="text-xs text-gray-400 font-mono">Polar Area</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="severityChart"></canvas>
            </div>
        </div>

        <!-- Chart 4: CO2 Emission Comparison (Sea vs Air) -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-theme pb-2">
                <h3 class="text-sm font-bold text-white font-mono uppercase flex items-center gap-1.5">
                    <span>4. Jejak Karbon ESG per Moda Angkutan</span>
                </h3>
                <span class="text-xs text-gray-400 font-mono">Bar Chart</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="carbonChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Exception Triage Board with Rule-Based Recommendations -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-theme pb-3">
            <div>
                <h3 class="text-base font-bold text-white heading-font flex items-center gap-2">
                    <span>Papan Triage Exception & Rekomendasi Tindakan</span>
                    <span class="px-2 py-0.5 rounded text-[10px] mono-font bg-rose-500/20 text-rose-300 border border-rose-500/30">
                        {{ $activeExceptionsCount }} Memerlukan Penanganan
                    </span>
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Rekomendasi otomatis berbasis aturan SOP logistik maritim untuk mitigasi hambatan pengiriman.
                </p>
            </div>
            <span class="text-xs text-gray-400 font-mono">Rule-Based Decision Engine</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($openExceptions as $exc)
            @php
                $rec = $ruleRecommendations[$exc->type] ?? [
                    'action' => 'Inspeksi Dokumen & Koordinasi Carrier',
                    'steps' => 'Hubungi operator kapal untuk konfirmasi status kargo.',
                    'priority' => 'HIGH'
                ];
            @endphp
            <div class="p-4 rounded-xl bg-darkBg/60 border border-theme hover:border-brandBlue/50 transition space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="font-mono font-bold text-brandBlue hover:underline">
                            {{ $exc->shipment?->reference }}
                        </a>
                        <span class="px-2 py-0.5 rounded text-[10px] mono-font font-bold
                            {{ $rec['priority'] === 'CRITICAL' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40' }}">
                            {{ $rec['priority'] }}
                        </span>
                    </div>

                    <div class="text-xs font-bold text-white flex items-center gap-1.5">
                        <span class="text-rose-400">⚠️</span>
                        <span>{{ str_replace('_', ' ', $exc->type) }}</span>
                    </div>

                    <p class="text-xs text-gray-300 leading-relaxed">
                        {{ $exc->description }}
                    </p>

                    <div class="p-2.5 rounded-lg bg-surface border border-theme space-y-1 text-xs">
                        <div class="text-[10px] font-mono font-bold text-accentGold flex items-center gap-1">
                            <span>💡 Rekomendasi Tindakan:</span>
                        </div>
                        <div class="font-semibold text-white text-[11px]">{{ $rec['action'] }}</div>
                        <div class="text-[10px] text-gray-400 leading-tight">{{ $rec['steps'] }}</div>
                    </div>
                </div>

                <div class="pt-2 border-t border-theme/50 flex items-center justify-between text-[11px] font-mono">
                    <span class="text-gray-400">Delay: <strong class="text-rose-300">+{{ $exc->delay_hours }} jam</strong></span>
                    <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-brandBlue hover:underline">
                        Buka Konsinyasi &rarr;
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-gray-400 text-xs">
                Tidak ada exception aktif. Seluruh pengiriman berjalan normal!
            </div>
            @endforelse
        </div>
    </div>

    <!-- Live Milestone & Telemetry Event Stream -->
    <div class="grid grid-cols-1 gap-5">
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-theme pb-3">
                <div>
                    <h3 class="text-base font-bold text-white heading-font flex items-center gap-2">
                        <span>Feed Peristiwa & Milestone Pelayaran Terkini</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Log append-only peristiwa armada kapal, pesawat, &amp; truk ekspor Indonesia yang tercatat di sistem.
                    </p>
                </div>
                <a href="{{ route('calculator.index') }}" class="px-3 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-200 font-mono text-xs hover:border-brandBlue transition">
                    🧮 Kalkulator Tarif &amp; Incoterms
                </a>
            </div>

            <div class="space-y-3">
                @forelse($recentEvents as $ev)
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-brandBlue/15 text-brandBlue flex items-center justify-center font-bold text-sm shrink-0">
                            {{ $ev->shipment?->carrier?->mode === 'AIR' ? '✈️' : ($ev->shipment?->carrier?->mode === 'TRUCK' ? '🚚' : '🚢') }}
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <a href="{{ route('shipments.show', $ev->shipment_id) }}" class="font-mono font-bold text-brandBlue hover:underline">
                                    {{ $ev->shipment?->reference }}
                                </a>
                                <span class="text-gray-400">&bull;</span>
                                <span class="font-medium text-white">{{ $ev->location_name }}</span>
                                @if($ev->milestone_percentage)
                                <span class="px-1.5 py-0.2 rounded bg-accentGold/20 text-accentGold text-[10px] mono-font font-bold">
                                    {{ $ev->milestone_percentage }}% Milestone
                                </span>
                                @endif
                            </div>
                            <p class="text-gray-300 text-xs leading-relaxed">
                                {{ $ev->description }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 font-mono text-[11px] text-gray-400">
                        {{ $ev->recorded_at?->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-gray-400 text-xs">Belum ada peristiwa tracking baru.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

    <!-- Performance Report (English), Cargo Load Management & Live Weather Conditions (All Roles) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-5">
        <!-- 1. Performance Report (English) -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-3">
            <div class="border-b border-theme pb-2 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white font-mono uppercase">Performance Report</h3>
                <span class="text-[10px] px-2 py-0.5 rounded bg-brandBlue/20 text-brandBlue font-mono">EN</span>
            </div>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400 font-mono">On-Time Rate</div>
                    <div id="perf-ontime" class="text-lg font-bold text-emerald-400 font-mono">-</div>
                </div>
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400 font-mono">Active Shipments</div>
                    <div id="perf-active" class="text-lg font-bold text-brandBlue font-mono">-</div>
                </div>
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400 font-mono">Delivered</div>
                    <div id="perf-delivered" class="text-lg font-bold text-accentGold font-mono">-</div>
                </div>
                <div class="p-3 rounded-xl bg-darkBg/60 border border-theme">
                    <div class="text-[10px] text-gray-400 font-mono">Avg Delay</div>
                    <div id="perf-delay" class="text-lg font-bold text-white font-mono">-</div>
                </div>
            </div>
        </div>

        <!-- 2. Cargo Load Management -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-3">
            <div class="border-b border-theme pb-2 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white font-mono uppercase">Manajemen Muatan</h3>
                <span id="load-total-kg" class="text-[10px] font-mono text-accentGold font-bold">0 kg</span>
            </div>
            <div id="cargo-load-bars" class="space-y-3 text-xs">
                <div class="text-gray-400 font-mono text-[11px]">Memuat kapasitas muatan...</div>
            </div>
        </div>

        <!-- 3. Live Weather Conditions -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-3">
            <div class="border-b border-theme pb-2 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white font-mono uppercase">Kondisi Cuaca Jalur</h3>
                <span class="text-[10px] text-gray-400 font-mono">Open-Meteo</span>
            </div>
            <div id="dash-weather-grid" class="grid grid-cols-2 gap-2 text-xs">
                <div class="col-span-2 text-gray-400 font-mono text-[11px]">Mengambil data cuaca...</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function renderOpsWidgets() {
                const list = window.CARGOTRACE_SHIPMENTS || [];
                const total = list.length || 1;
                const onTime = list.filter(s => (s.severity || 'ON_TIME') === 'ON_TIME').length;
                const active = list.filter(s => s.st !== 'DELIVERED' && s.st !== 'CANCELLED').length;
                const delivered = list.filter(s => s.st === 'DELIVERED').length;
                const avgDelay = list.reduce((a, b) => a + (Number(b.delay_hours) || 0), 0) / total;

                const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
                set('perf-ontime', Math.round((onTime / total) * 100) + '%');
                set('perf-active', active);
                set('perf-delivered', delivered);
                set('perf-delay', avgDelay.toFixed(1) + 'h');

                const modes = { SEA: 0, AIR: 0, TRUCK: 0 };
                let totalKg = 0;
                list.forEach(s => {
                    const w = Number(s.weight_kg) || 0;
                    totalKg += w;
                    const m = (s.mode === 'AIR' || s.mode === 'TRUCK') ? s.mode : 'SEA';
                    modes[m] += w;
                });
                set('load-total-kg', totalKg.toLocaleString('id-ID') + ' kg');

                const loadBox = document.getElementById('cargo-load-bars');
                if (loadBox) {
                    const labels = { SEA: '🚢 Laut (Sea)', AIR: '✈️ Udara (Air)', TRUCK: '🚚 Darat (Truck)' };
                    const colors = { SEA: 'bg-sky-400', AIR: 'bg-purple-400', TRUCK: 'bg-amber-400' };
                    loadBox.innerHTML = Object.entries(modes).map(([k, kg]) => {
                        const pct = totalKg > 0 ? Math.round((kg / totalKg) * 100) : 0;
                        return `<div>
                            <div class="flex justify-between mb-1 font-mono text-[11px]">
                                <span class="text-white">${labels[k]}</span>
                                <span class="text-gray-400">${kg.toLocaleString('id-ID')} kg (${pct}%)</span>
                            </div>
                            <div class="h-2 rounded-full bg-darkBg overflow-hidden"><div class="h-full ${colors[k]}" style="width:${pct}%"></div></div>
                        </div>`;
                    }).join('');
                }
            }

            async function loadWeatherWidget() {
                const box = document.getElementById('dash-weather-grid');
                if (!box) return;
                const hubs = [
                    ['Jakarta', -6.10, 106.88],
                    ['Surabaya', -7.21, 112.73],
                    ['Rotterdam', 51.95, 4.14],
                    ['Tokyo', 35.45, 139.65]
                ];
                const cards = [];
                for (const [name, lat, lon] of hubs) {
                    try {
                        const r = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,wind_speed_10m,weather_code`);
                        if (r.ok) {
                            const j = await r.json();
                            const t = Math.round(j.current.temperature_2m);
                            const w = Math.round(j.current.wind_speed_10m);
                            cards.push(`<div class="p-2.5 rounded-xl bg-darkBg/60 border border-theme">
                                <div class="font-bold text-white">${name}</div>
                                <div class="font-mono text-brandBlue">${t}&deg;C &bull; ${w} km/h</div>
                            </div>`);
                        }
                    } catch (e) {}
                }
                if (cards.length) box.innerHTML = cards.join('');
            }

            window.addEventListener('DOMContentLoaded', () => {
                renderOpsWidgets();
                loadWeatherWidget();
            });
        })();
    </script>

@push('scripts')
<!-- Leaflet & Leaflet.markercluster (v1.5.3) for embedded dashboard radar map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<style>
    .ct-cluster-vehicle div, .ct-cluster-dest div, .ct-cluster-node div {
        background: rgba(10, 15, 32, 0.92);
        color: #E0B050;
        border: 2px solid #E0B050;
        border-radius: 9999px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 10px rgba(224, 176, 80, 0.55);
    }
    .ct-cluster-vehicle div { width: 32px; height: 32px; font-size: 11px; }
    .ct-cluster-dest div { width: 26px; height: 26px; font-size: 10px; border-color: #38BDF8; color: #38BDF8; }
    .ct-cluster-node div { width: 22px; height: 22px; font-size: 10px; background: #E3B95F; color: #0A0F20; border-color: #0A0F20; }
</style>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
    /* ========================================================================= */
    /* 1. REAL-TIME WORLD CLOCKS (JAKARTA, SINGAPORE, TOKYO, DUBAI, ROTTERDAM, NYC) */
    /* ========================================================================= */
    function updateWorldClocks() {
        const now = new Date();
        const fmt = (tz) => new Intl.DateTimeFormat('en-GB', {
            timeZone: tz,
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            hour12: false
        }).format(now);

        const setClock = (id, tz) => {
            const el = document.getElementById(id);
            if(el) el.textContent = fmt(tz);
        };

        setClock('dash-clock-jkt', 'Asia/Jakarta');
        setClock('dash-clock-sin', 'Asia/Singapore');
        setClock('dash-clock-tyo', 'Asia/Tokyo');
        setClock('dash-clock-dxb', 'Asia/Dubai');
        setClock('dash-clock-rtm', 'Europe/Amsterdam');
        setClock('dash-clock-nyc', 'America/New_York');
    }
    updateWorldClocks();
    setInterval(updateWorldClocks, 1000);

    /* ========================================================================= */
    /* 2. KPI COUNT-UP ANIMATION                                                 */
    /* ========================================================================= */
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseFloat(el.getAttribute('data-target')) || 0;
        let count = 0;
        const step = Math.max(1, Math.ceil(target / 25));
        const timer = setInterval(() => {
            count += step;
            if (count >= target) {
                el.innerText = target;
                clearInterval(timer);
            } else {
                el.innerText = count;
            }
        }, 35);
    });

    /* ========================================================================= */
    /* 3. CHART.JS ANALYTICAL VISUALIZERS                                        */
    /* ========================================================================= */
    // Chart 1: Status Doughnut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($statusCounts)) !!},
            datasets: [{
                data: {!! json_encode(array_values($statusCounts)) !!},
                backgroundColor: ['#64748B', '#38BDF8', '#818CF8', '#F59E0B', '#10B981'],
                borderWidth: 2,
                borderColor: '#121A34'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#E9EDF8', font: { family: 'IBM Plex Mono', size: 10 } } }
            }
        }
    });

    // Chart 2: Top Destinations Horizontal Bar
    const destCtx = document.getElementById('destinationChart').getContext('2d');
    new Chart(destCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($topDestinations)) !!},
            datasets: [{
                label: 'Export Shipments',
                data: {!! json_encode(array_values($topDestinations)) !!},
                backgroundColor: '#9DB0FF',
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { ticks: { color: '#94A3B8', font: { family: 'IBM Plex Mono', size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#E9EDF8', font: { family: 'IBM Plex Sans', size: 11 } }, grid: { display: false } }
            },
            plugins: { legend: { display: false } }
        }
    });

    // Single Source of Truth from Database ($allShipments -> CARGOTRACE_SHIPMENTS)
    const EMISSION_FACTORS = @json(config('cargotrace.co2_emission_factors'));
    window.CARGOTRACE_SHIPMENTS = @json($dashboardShipmentsJson ?? []);

    function computeSeverityCounts(items) {
        const counts = { ON_TIME: 0, LOW: 0, MEDIUM: 0, HIGH: 0 };
        items.forEach(s => {
            const sev = s.severity || 'ON_TIME';
            counts[sev] = (counts[sev] || 0) + 1;
        });
        return counts;
    }

    function computeCo2ByMode(items) {
        const totals = { SEA: 0, AIR: 0, TRUCK: 0 };
        items.forEach(s => {
            const mode = (s.mode || 'SEA').toUpperCase();
            let co2 = Number(s.co2_kg || 0);
            if (!co2 && s.distance_km && s.weight_kg) {
                const factor = EMISSION_FACTORS[mode] ?? EMISSION_FACTORS.SEA ?? 16;
                co2 = (Number(s.weight_kg) / 1000) * Number(s.distance_km) * factor / 1000;
            }
            if (mode === 'TRUCK' || mode === 'LAND') totals.TRUCK += co2;
            else if (mode === 'AIR') totals.AIR += co2;
            else totals.SEA += co2;
        });
        return {
            SEA: Math.round(totals.SEA),
            AIR: Math.round(totals.AIR),
            TRUCK: Math.round(totals.TRUCK),
        };
    }

    // Chart 3: Schedule Severity Polar Area (Dynamic from Single Source)
    const initialSev = computeSeverityCounts(window.CARGOTRACE_SHIPMENTS);
    const sevCtx = document.getElementById('severityChart').getContext('2d');
    window.severityChartInstance = new Chart(sevCtx, {
        type: 'polarArea',
        data: {
            labels: ['On Time', 'Low Delay (<=6h)', 'Medium Delay (<=18h)', 'High Delay (>18h)'],
            datasets: [{
                data: [initialSev.ON_TIME, initialSev.LOW, initialSev.MEDIUM, initialSev.HIGH],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.75)',
                    'rgba(56, 189, 248, 0.75)',
                    'rgba(245, 158, 11, 0.75)',
                    'rgba(244, 63, 94, 0.75)'
                ],
                borderWidth: 1,
                borderColor: '#121A34'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { r: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.08)' }, ticks: { display: false } } },
            plugins: {
                legend: { position: 'bottom', labels: { color: '#E9EDF8', font: { family: 'IBM Plex Mono', size: 9 } } }
            }
        }
    });

    // Chart 4: Carbon Emission by Mode Bar (SEA, AIR, TRUCK in kg CO2)
    const initialCo2 = computeCo2ByMode(window.CARGOTRACE_SHIPMENTS);
    const carbonCtx = document.getElementById('carbonChart').getContext('2d');
    window.carbonChartInstance = new Chart(carbonCtx, {
        type: 'bar',
        data: {
            labels: ['🚢 Laut (16g/t.km)', '✈️ Udara (500g/t.km)', '🚚 Darat (95g/t.km)'],
            datasets: [{
                label: 'Total Emisi (kg CO2)',
                data: [initialCo2.SEA, initialCo2.AIR, initialCo2.TRUCK],
                backgroundColor: ['#10B981', '#38BDF8', '#E0B050'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { ticks: { color: '#E9EDF8', font: { family: 'IBM Plex Sans', size: 10 } }, grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#94A3B8', font: { family: 'IBM Plex Mono', size: 10 }, callback: v => v + ' kg' },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                }
            },
            plugins: { legend: { display: false } }
        }
    });

    function syncChartsWithData(modeFilter = 'ALL') {
        const activeItems = modeFilter === 'ALL'
            ? window.CARGOTRACE_SHIPMENTS
            : window.CARGOTRACE_SHIPMENTS.filter(s => (s.mode || 'SEA').toUpperCase() === modeFilter);

        if (window.severityChartInstance) {
            const sev = computeSeverityCounts(activeItems);
            window.severityChartInstance.data.datasets[0].data = [sev.ON_TIME, sev.LOW, sev.MEDIUM, sev.HIGH];
            window.severityChartInstance.update();
        }
        if (window.carbonChartInstance) {
            const co2 = computeCo2ByMode(activeItems);
            window.carbonChartInstance.data.datasets[0].data = [co2.SEA, co2.AIR, co2.TRUCK];
            window.carbonChartInstance.update();
        }
    }

    window.updateCargoTraceData = function (newShipments) {
        if (!Array.isArray(newShipments)) return;
        window.CARGOTRACE_SHIPMENTS = newShipments;
        syncChartsWithData(dashState?.filter || 'ALL');
        if (typeof rebuildDashMapItems === 'function') {
            rebuildDashMapItems();
        }
    };

    // CSV Export
    function exportShipmentsToCSV() {
        const rows = [
            ["Reference", "Status", "Mode", "Carrier", "Cargo", "Origin_Port", "Destination_Port", "Country", "Weight_KG", "ETA"]
        ];
        @foreach($allShipments as $s)
        rows.push([
            "{{ $s->reference }}",
            "{{ $s->status }}",
            "{{ $s->carrier?->mode }}",
            "{{ $s->carrier?->name }}",
            "{{ addslashes($s->cargo_type) }}",
            "{{ $s->origin?->name }}",
            "{{ $s->destination?->name }}",
            "{{ $s->destination?->country_name }}",
            "{{ $s->weight_kg }}",
            "{{ $s->expected_arrival?->format('Y-m-d H:i') }}"
        ]);
        @endforeach

        let csvContent = "data:text/csv;charset=utf-8," + rows.map(e => e.map(cell => `"${cell}"`).join(",")).join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `cargotrace_export_shipments_${new Date().toISOString().slice(0,10)}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    /* ========================================================================= */
    /* 4. EMBEDDED DASHBOARD FLEET RADAR MAP (LEAFLET + REAL TILES + ROTATION)   */
    /* ========================================================================= */
    const DASH_PORTS = {
        JKT: ['Tanjung Priok','Jakarta','id',-6.10,106.88], SUB: ['Tanjung Perak','Surabaya','id',-7.21,112.73], BLW: ['Belawan','Medan','id',3.78,98.70],
        LSW: ['Krueng Geukueh','Lhokseumawe','id',5.22,97.05], MAK: ['Soekarno-Hatta','Makassar','id',-5.12,119.41], BTG: ['Bitung','Bitung','id',1.44,125.19],
        SIN: ['Singapore Port','Singapura','sg',1.26,103.82], PKG: ['Port Klang','Klang','my',3.00,101.39], TYO: ['Yokohama','Tokyo','jp',35.45,139.65],
        BOM: ['Nhava Sheva','Mumbai','in',18.95,72.95], DXB: ['Jebel Ali','Dubai','ae',25.01,55.06], RTM: ['Maasvlakte','Rotterdam','nl',51.95,4.14],
        HAM: ['Hamburg','Hamburg','de',53.54,9.97], FXT: ['Felixstowe','Felixstowe','gb',51.96,1.35], LAX: ['Port of Los Angeles','Los Angeles','us',33.73,-118.26],
        SYD: ['Port Botany','Sydney','au',-33.97,151.21], BDG: ['Gedebage Hub','Bandung','id',-6.9445,107.6931]
    };

    const MALACCA_PRE = [[-5,108],[-2.5,109.2],[0,106.5],[1.2,104.0],[2.0,101.9],[4.2,99.5],[5.4,98.5],[6.0,95.0]];
    const IO_TO_ADEN  = [[5.5,80.5],[9.5,66],[12.0,52],[12.5,45.5],[12.6,43.4]];
    const RED_SEA     = [[15,41.5],[20,38.5],[25,36.3],[28,33.3],[29.5,32.6],[31.25,32.35]];
    const MED         = [[32.5,32],[33.5,27],[35,20],[35.8,12],[38,7],[36.7,-1],[35.95,-5.6]];
    const ATL_EU      = [[36.2,-9.8],[39,-10.6],[43.5,-10],[46,-6.5],[48.5,-5.8],[50.0,-3.0],[50.3,-0.5],[51.0,1.5]];
    const TO_EUROPE   = [...IO_TO_ADEN, ...RED_SEA, ...MED, ...ATL_EU];

    const DASH_LANES = {
        'JKT>RTM': [...MALACCA_PRE, ...TO_EUROPE, [52.0,3.2]],
        'BLW>HAM': [[4.2,98.9],[5.4,98.5],[6.0,95.0], ...TO_EUROPE, [52.5,3.5],[53.8,6.5],[53.9,8.3]],
        'MAK>FXT': [[-4.5,112],[-4,109],[-2.5,109.2],[0,106.5],[1.2,104.0],[2.0,101.9],[4.2,99.5],[5.4,98.5],[6.0,95.0], ...TO_EUROPE, [51.7,2.0]],
        'JKT>DXB': [...MALACCA_PRE, [6,88],[6.5,80.5],[10,70],[16,62],[24,60.5],[25.8,57.3],[26.5,56.3],[26.0,54.6]],
        'JKT>SIN': [[-5,108],[-2.5,109.2],[0,106.5]],
        'SUB>SYD': [[-8.7,114.6],[-8.8,115.8],[-10.8,120],[-11.2,125],[-9.8,134],[-10.4,141.5],[-12,144.5],[-17.5,148.8],[-24,153.5],[-33.2,152.4]],
        'BTG>LAX': [[8,135],[20,152],[33,175],[40,200],[36,225]],
        'LSW>PKG': [[5.7,98.4],[4.2,99.6]],
        'SUB>BOM': [[-6.0,112],[-5.9,105.8],[-8,102],[0,85],[5.5,80.5],[7.2,76],[12,73.5],[16.5,72.3]],
        'BDG>JKT': [[-6.88,107.54],[-6.72,107.43],[-6.54,107.42],[-6.35,107.28],[-6.25,107.02],[-6.18,106.89]]
    };

    const H = 3600e3, NOW_DASH = Date.now();
    // Single Source of Truth derived from DB ($dashboardShipmentsJson)
    const DASH_SHIPMENTS = window.CARGOTRACE_SHIPMENTS;

    const DASH_COUNTRIES = {
        nl: { cca2: 'NL', name_id: 'Belanda', common: 'Netherlands', capital: 'Amsterdam', population: 17800000, currencies: 'Euro (EUR)', flag: 'https://flagcdn.com/w160/nl.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/nl.svg' },
        jp: { cca2: 'JP', name_id: 'Jepang', common: 'Japan', capital: 'Tokyo', population: 125000000, currencies: 'Japanese Yen (JPY)', flag: 'https://flagcdn.com/w160/jp.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/jp.svg' },
        de: { cca2: 'DE', name_id: 'Jerman', common: 'Germany', capital: 'Berlin', population: 84400000, currencies: 'Euro (EUR)', flag: 'https://flagcdn.com/w160/de.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/de.svg' },
        us: { cca2: 'US', name_id: 'Amerika Serikat', common: 'United States', capital: 'Washington, D.C.', population: 335000000, currencies: 'US Dollar (USD)', flag: 'https://flagcdn.com/w160/us.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/us.svg' },
        id: { cca2: 'ID', name_id: 'Indonesia', common: 'Indonesia', capital: 'Jakarta / IKN', population: 278000000, currencies: 'Rupiah (IDR)', flag: 'https://flagcdn.com/w160/id.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/id.svg' },
        sg: { cca2: 'SG', name_id: 'Singapura', common: 'Singapore', capital: 'Singapura', population: 5900000, currencies: 'Singapore Dollar (SGD)', flag: 'https://flagcdn.com/w160/sg.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/sg.svg' },
        ae: { cca2: 'AE', name_id: 'Uni Emirat Arab', common: 'United Arab Emirates', capital: 'Abu Dhabi', population: 9500000, currencies: 'UAE Dirham (AED)', flag: 'https://flagcdn.com/w160/ae.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/ae.svg' },
        au: { cca2: 'AU', name_id: 'Australia', common: 'Australia', capital: 'Canberra', population: 26000000, currencies: 'Australian Dollar (AUD)', flag: 'https://flagcdn.com/w160/au.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/au.svg' },
        gb: { cca2: 'GB', name_id: 'Inggris', common: 'United Kingdom', capital: 'London', population: 67700000, currencies: 'British Pound (GBP)', flag: 'https://flagcdn.com/w160/gb.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/gb.svg' },
        in: { cca2: 'IN', name_id: 'India', common: 'India', capital: 'New Delhi', population: 1428000000, currencies: 'Indian Rupee (INR)', flag: 'https://flagcdn.com/w160/in.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/in.svg' },
        my: { cca2: 'MY', name_id: 'Malaysia', common: 'Malaysia', capital: 'Kuala Lumpur', population: 33900000, currencies: 'Malaysian Ringgit (MYR)', flag: 'https://flagcdn.com/w160/my.png', coat: 'https://mainfacts.com/media/images/coats_of_arms/my.svg' }
    };

    const RAD = Math.PI / 180;
    function dashHav(a, b) {
        const dLat = (b[0] - a[0]) * RAD, dLon = (b[1] - a[1]) * RAD;
        const x = Math.sin(dLat / 2) ** 2 + Math.cos(a[0] * RAD) * Math.cos(b[0] * RAD) * Math.sin(dLon / 2) ** 2;
        return 12742 * Math.asin(Math.sqrt(x));
    }
    function dashGreatCircle(a, b, n = 80) {
        const p = [a[0] * RAD, a[1] * RAD], q = [b[0] * RAD, b[1] * RAD];
        const d = 2 * Math.asin(Math.sqrt(Math.sin((q[0] - p[0]) / 2) ** 2 + Math.cos(p[0]) * Math.cos(q[0]) * Math.sin((q[1] - p[1]) / 2) ** 2));
        if (!d) return [a, b];
        const out = []; let prev = a[1];
        for (let i = 0; i <= n; i++) {
            const f = i / n, A = Math.sin((1 - f) * d) / Math.sin(d), B = Math.sin(f * d) / Math.sin(d);
            const x = A * Math.cos(p[0]) * Math.cos(p[1]) + B * Math.cos(q[0]) * Math.cos(q[1]);
            const y = A * Math.cos(p[0]) * Math.sin(p[1]) + B * Math.cos(q[0]) * Math.sin(q[1]);
            const z = A * Math.sin(p[0]) + B * Math.sin(q[0]);
            let lat = Math.atan2(z, Math.hypot(x, y)) / RAD, lon = Math.atan2(y, x) / RAD;
            while (lon - prev > 180) lon -= 360;
            while (lon - prev < -180) lon += 360;
            prev = lon;
            out.push([lat, lon]);
        }
        return out;
    }
    function dashRouteOf(s) {
        if (Array.isArray(s.route_pts) && s.route_pts.length >= 2) {
            return s.route_pts;
        }
        if (s.route_available === false) {
            return [[Number(s.origin_lat || -6.1), Number(s.origin_lon || 106.88)]];
        }
        const o = DASH_PORTS[s.o];
        const d = DASH_PORTS[s.d];
        const A = o ? [o[3], o[4]] : [Number(s.origin_lat || -6.1), Number(s.origin_lon || 106.88)];
        const B = d ? [d[3], d[4]] : [Number(s.dest_lat || 51.95), Number(s.dest_lon || 4.13)];
        if (s.mode === 'AIR') return dashGreatCircle(A, B);
        const mid = DASH_LANES[s.o + '>' + s.d] || [];
        let prev = A[1];
        return [A, ...mid, B].map(p => {
            let lon = p[1];
            while (lon - prev > 180) lon -= 360;
            while (lon - prev < -180) lon += 360;
            prev = lon;
            return [p[0], lon];
        });
    }
    function dashMetrics(pts) {
        const cum = [0];
        for (let i = 1; i < pts.length; i++) cum.push(cum[i - 1] + dashHav(pts[i - 1], pts[i]));
        return cum;
    }
    function dashPointAt(pts, cum, f) {
        if (!pts || pts.length < 2) {
            return { pos: (pts && pts[0]) ? pts[0] : [-6.1, 106.88], bearing: 0, i: 1 };
        }
        const total = cum[cum.length - 1];
        const T = total * Math.min(1, Math.max(0, f));
        let i = 1; while (i < cum.length - 1 && cum[i] < T) i++;
        const seg = (cum[i] - cum[i - 1]) || 1, t = (T - cum[i - 1]) / seg, a = pts[i - 1], b = pts[i];
        const lat = a[0] + (b[0] - a[0]) * t, lon = a[1] + (b[1] - a[1]) * t;
        const brg = (Math.atan2((b[1] - a[1]) * Math.cos(lat * RAD), b[0] - a[0]) / RAD + 360) % 360;
        return { pos: [lat, lon], bearing: brg, i };
    }
    function dashProgress(s, now) {
        if (s.st === 'DELIVERED') return 1;
        if (s.st === 'BOOKED' || s.st === 'CREATED') return 0;
        if (s.expected_departure_ts && s.expected_arrival_ts && s.expected_arrival_ts > s.expected_departure_ts) {
            const frac = (now - s.expected_departure_ts) / (s.expected_arrival_ts - s.expected_departure_ts);
            if (frac >= 0 && frac <= 1) return Math.min(0.995, Math.max(0.02, frac));
        }
        if (typeof s.progress_pct === 'number') return Math.min(1, Math.max(0, s.progress_pct / 100));
        return Math.min(0.995, Math.max(0, (now - (NOW_DASH + (s.dep || -24) * H)) / ((s.hrs || 120) * H)));
    }

    const SHIP_ICON_SVG = '<svg viewBox="0 0 24 24"><path d="M12 1.5 L17.2 9 V19 L12 22.5 L6.8 19 V9Z" fill="#E9EDF8" stroke="#0A0F20" stroke-width="1.2"/><rect x="9.2" y="11" width="5.6" height="5" fill="#E3B95F"/><rect x="9.6" y="5.5" width="4.8" height="3" fill="#7FA0FF"/></svg>';
    const PLANE_ICON_SVG = '<svg viewBox="0 0 24 24"><path d="M12 1.5 L14 8.5 L22.5 14 V16.2 L14 13.6 L14 19 L17 21 V22.6 L12 21.4 L7 22.6 V21 L10 19 L10 13.6 L1.5 16.2 V14 L10 8.5Z" fill="#7FD0FF" stroke="#0A0F20" stroke-width="1.1"/></svg>';
    const TRUCK_ICON_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect x="4" y="14" width="26" height="18" rx="2" fill="#E0B050"/><path d="M30 20h7l5 6v6h-12z" fill="#E0B050"/><circle cx="12" cy="35" r="4" fill="#0b1226" stroke="#E0B050" stroke-width="2"/><circle cx="34" cy="35" r="4" fill="#0b1226" stroke="#E0B050" stroke-width="2"/><rect x="30" y="22" width="7" height="5" fill="#0b1226"/></svg>';

    let dashMap = null;
    let dashState = { filter: 'ALL', sel: null, follow: false, items: [], wxOn: false };

    function initDashMap() {
        const el = document.getElementById('dash-map');
        if (!el || typeof L === 'undefined') return;

        dashMap = L.map('dash-map', {
            minZoom: 1.5,
            zoomSnap: 0.25,
            zoomDelta: 0.5,
            dragging: true,
            scrollWheelZoom: true,
            touchZoom: true,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true,
            worldCopyJump: true,
            zoomControl: false,
            attributionControl: true
        });

        ['dash-search-box', 'dash-drawer', 'dash-legend-box'].forEach(id => {
            const ov = document.getElementById(id);
            if (ov && L.DomEvent) {
                L.DomEvent.disableClickPropagation(ov);
                L.DomEvent.disableScrollPropagation(ov);
            }
        });

        const makeCluster = (cls, radius) => (typeof L.markerClusterGroup === 'function')
            ? L.markerClusterGroup({
                maxClusterRadius: radius,
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false,
                zoomToBoundsOnClick: true,
                iconCreateFunction: c => L.divIcon({
                    html: `<div>${c.getChildCount()}</div>`,
                    className: cls,
                    iconSize: [32, 32]
                })
            }).addTo(dashMap)
            : L.layerGroup().addTo(dashMap);

        window.dashVehicleCluster = makeCluster('ct-cluster-vehicle', 38);
        window.dashDestCluster = makeCluster('ct-cluster-dest', 34);
        window.dashNodeCluster = makeCluster('ct-cluster-node', 28);

        L.control.zoom({ position: 'topright' }).addTo(dashMap);

        const osmStreet = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        });
        const esriSat = L.tileLayer('{{ config('cargotrace.map.satellite_url') }}', {
            maxZoom: 18,
            attribution: 'Tiles &copy; Esri, Maxar'
        });
        const esriRef = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 18,
            attribution: 'Labels &copy; Esri'
        });
        const satWithLabels = L.layerGroup([esriSat, esriRef]);
        const topoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            maxZoom: 17,
            attribution: '&copy; OpenTopoMap'
        });
        const darkBase = L.tileLayer('{{ config('cargotrace.map.dark_base_url') }}', {
            maxZoom: 16,
            attribution: 'Tiles &copy; Esri &mdash; World Dark Gray Canvas'
        });
        const darkRef = L.tileLayer('{{ config('cargotrace.map.dark_ref_url') }}', {
            maxZoom: 16,
            opacity: 0.65
        });
        const darkCarto = L.layerGroup([darkBase, darkRef]);

        osmStreet.addTo(dashMap);
        window.addEventListener('resize', () => dashMap && dashMap.invalidateSize());
        setTimeout(() => dashMap && dashMap.invalidateSize(), 250);

        L.control.layers(
            {
                '🗺️ Peta Umum (Street)': osmStreet,
                '🛰️ Pelacakan Satelit': satWithLabels,
                '⛰️ Terrain (Topo)': topoMap,
                '🌙 Mode Gelap (Dark)': darkCarto
            },
            { 'Label Negara & Kota': esriRef },
            { position: 'bottomright', collapsed: true }
        ).addTo(dashMap);

        dashMap.setView([18, 105], Math.max(1.5, Math.log2((dashMap.getSize()?.x || 800) / 256)));

        const DEST_PIN_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="#E0B050" stroke="#0A0F20" stroke-width="1.5"/><circle cx="12" cy="9" r="2.6" fill="#0A0F20"/></svg>';
        let dashNodeMarkers = [];

        function getLocationRoleLabel(modesSet) {
            const labels = [];
            if (modesSet.has('SEA')) labels.push('Pelabuhan');
            if (modesSet.has('AIR')) labels.push('Bandara');
            if (modesSet.has('TRUCK') || modesSet.has('LAND')) labels.push('Gudang/Simpul Darat');
            return labels.length ? labels.join(' / ') : 'Simpul Logistik';
        }

        // Dynamic Yellow Location Nodes computed exclusively from active CARGOTRACE_SHIPMENTS
        function rebuildDashLocationNodes(modeFilter = 'ALL') {
            if (window.dashNodeCluster) window.dashNodeCluster.clearLayers();
            dashNodeMarkers = [];

            const active = (window.CARGOTRACE_SHIPMENTS || []).filter(s =>
                s.st !== 'CANCELLED' && (modeFilter === 'ALL' || (s.mode || 'SEA').toUpperCase() === modeFilter)
            );

            const groups = [];
            const addNode = (lat, lon, code, city, countryCode, mode) => {
                if (!lat || !lon) return;
                // Merge exact or very close nodes (< 0.35 deg) so Indonesia islands don't overlap
                let existing = groups.find(g => Math.hypot(g.lat - lat, g.lon - lon) < 0.35);
                if (!existing) {
                    existing = { lat, lon, codes: new Set(), cities: new Set(), countryCode: countryCode || 'id', modes: new Set(), count: 0 };
                    groups.push(existing);
                }
                existing.codes.add(code);
                existing.cities.add(city);
                existing.modes.add((mode || 'SEA').toUpperCase());
                existing.count += 1;
            };

            active.forEach(s => {
                addNode(Number(s.origin_lat), Number(s.origin_lon), s.o, s.origin_city, 'id', s.mode);
                addNode(Number(s.dest_lat), Number(s.dest_lon), s.d, s.dest_city, (s.dest_country_code || 'nl').toLowerCase(), s.mode);
            });

            groups.forEach(g => {
                const roleLabel = getLocationRoleLabel(g.modes);
                const cityTitle = Array.from(g.cities).join(', ');
                const codeTitle = Array.from(g.codes).join(', ');
                const badgeHtml = g.count > 1
                    ? `<div style="min-width:18px;height:18px;padding:0 4px;border-radius:999px;background:#E3B95F;color:#0A0F20;border:2px solid #0A0F20;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;box-shadow:0 0 6px rgba(227,185,95,0.85);cursor:pointer;">${g.count}</div>`
                    : `<div style="width:11px;height:11px;border-radius:50%;background:#E3B95F;border:2px solid #0A0F20;box-shadow:0 0 6px rgba(227,185,95,0.8);cursor:pointer;"></div>`;

                const m = L.marker([g.lat, g.lon], {
                    icon: L.divIcon({ className: '', html: badgeHtml, iconSize: [18, 18], iconAnchor: [9, 9] }),
                    riseOnHover: true
                });
                if (window.dashNodeCluster) window.dashNodeCluster.addLayer(m);
                else m.addTo(dashMap);

                m.bindTooltip(`<b>${roleLabel}</b>: ${cityTitle} (${codeTitle}) &bull; ${g.count} kiriman`, { direction: 'top', offset: [0, -8] });
                m.on('click', async () => {
                    m.bindPopup(`<b>${roleLabel}: ${cityTitle}</b> (${codeTitle})<br>Pengiriman aktif: <b>${g.count}</b><br><span style="color:#94A3B8;font-size:11px;">Mengambil cuaca Open-Meteo...</span>`).openPopup();
                    try {
                        const r = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${g.lat}&longitude=${g.lon}&current=temperature_2m,wind_speed_10m,weather_code&wind_speed_unit=kn`);
                        if (r.ok) {
                            const j = await r.json();
                            const w = j.current;
                            const wDesc = w.weather_code === 0 ? 'Cerah' : w.weather_code < 4 ? 'Berawan' : 'Hujan / Lembap';
                            m.setPopupContent(`<b>${roleLabel}: ${cityTitle}</b> (${codeTitle})<br>Pengiriman aktif: <b>${g.count}</b><div style="margin-top:4px;font-size:11px;"><b>${Math.round(w.temperature_2m)}&deg;C</b> &middot; ${wDesc}<br><span style="color:#94A3B8;">Angin: ${Math.round(w.wind_speed_10m)} knot (Open-Meteo)</span></div>`);
                        }
                    } catch (e) {}
                });
                dashNodeMarkers.push(m);
            });
        }
        window.rebuildDashLocationNodes = rebuildDashLocationNodes;

        // Initialize Shipments Routes, Vehicle Markers & Destination Pins from Single Source of Truth
        function rebuildDashMapItems() {
            if (window.dashVehicleCluster) window.dashVehicleCluster.clearLayers();
            if (window.dashDestCluster) window.dashDestCluster.clearLayers();
            dashState.items.forEach(old => {
                [old.layerDone, old.layerRest].forEach(l => l && dashMap.removeLayer(l));
            });
            dashState.items = [];

            (window.CARGOTRACE_SHIPMENTS || []).forEach(s => {
                s.pts = dashRouteOf(s);
                s.cum = dashMetrics(s.pts);
                const restColors = { SEA: '#38bdf8', AIR: '#a78bfa', TRUCK: '#f59e0b', MULTIMODAL: '#38bdf8' };
                s.layerDone = L.polyline([], { color: '#E0B050', weight: 3, opacity: 0.92 }).addTo(dashMap);
                s.layerRest = L.polyline(s.pts, {
                    color: restColors[s.mode] || '#38bdf8',
                    weight: 2.2,
                    opacity: 0.82,
                    dashArray: '6 6'
                }).addTo(dashMap);

                const vehicleTooltip = `<div style="font-size:11px;line-height:1.4"><b>${s.ref}</b><br>${s.origin_city} &rarr; ${s.dest_city} (${s.dest_country})<br>ETA: <b>${s.eta}</b><br><span style="color:#94A3B8;font-size:10px;">Estimasi posisi berdasarkan jadwal</span></div>`;

                s.marker = L.marker(s.pts[0], {
                    icon: L.divIcon({
                        className: '',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                        html: `<div class="dash-mk" style="width:32px;height:32px;display:grid;place-items:center;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.8));cursor:pointer;">
                            <div class="dash-rot" style="transform:rotate(0deg);width:28px;height:28px;">
                                ${s.mode === 'AIR' ? PLANE_ICON_SVG : (s.mode === 'TRUCK' ? TRUCK_ICON_SVG : SHIP_ICON_SVG)}
                            </div>
                        </div>`
                    }),
                    zIndexOffset: 500
                });
                if (window.dashVehicleCluster) window.dashVehicleCluster.addLayer(s.marker);
                else s.marker.addTo(dashMap);

                s.marker.bindTooltip(vehicleTooltip, { direction: 'top', offset: [0, -12] });
                s.marker.bindPopup(vehicleTooltip + `<a href="${s.detail_url}" style="display:inline-block;margin-top:4px;color:#38BDF8;font-weight:700;text-decoration:underline">Detail Pengiriman &rarr;</a>`);
                s.marker.on('click', () => dashSelectShipment(s.ref));

                // Destination Pin Marker (#E0B050) for active shipments
                if (s.st !== 'CANCELLED' && s.dest_lat && s.dest_lon) {
                    s.destMarker = L.marker([Number(s.dest_lat), Number(s.dest_lon)], {
                        icon: L.divIcon({
                            className: '',
                            iconSize: [22, 22],
                            iconAnchor: [11, 20],
                            html: `<div style="width:22px;height:22px;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.8));cursor:pointer;">${DEST_PIN_SVG}</div>`
                        }),
                        zIndexOffset: 420
                    });
                    if (window.dashDestCluster) window.dashDestCluster.addLayer(s.destMarker);
                    else s.destMarker.addTo(dashMap);
                    s.destMarker.bindTooltip(`<b>Tujuan ${s.ref}:</b> ${s.dest_city}, ${s.dest_country}`, { direction: 'top', offset: [0, -14] });
                }

                dashState.items.push(s);
            });
            dashUpdateVessels();
            setDashFilter(dashState.filter || 'ALL');
        }
        window.rebuildDashMapItems = rebuildDashMapItems;
        rebuildDashMapItems();

        dashUpdateVessels();
        setInterval(dashUpdateVessels, 5000);
        initDashCountrySearch();

        // Auto-sync store when tab regains focus or every 30s without full page refresh
        async function refreshCargoTraceStore() {
            try {
                const res = await fetch('{{ route('dashboard.shipments-data') }}', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const json = await res.json();
                if (json && Array.isArray(json.shipments)) {
                    window.updateCargoTraceData(json.shipments);
                }
            } catch (e) {}
        }
        window.refreshCargoTraceStore = refreshCargoTraceStore;
        window.addEventListener('focus', refreshCargoTraceStore);
        setInterval(() => { if (!document.hidden) refreshCargoTraceStore(); }, 30000);
    }

    function dashFitIndonesia() {
        if (!dashMap) return;
        dashMap.flyToBounds([[-11.5, 94.5], [6.5, 141.5]], { padding: [30, 30], duration: 1.2 });
    }

    function dashToggleFollow() {
        dashState.follow = !dashState.follow;
        const btn = document.getElementById('dash-btn-follow');
        if (btn) btn.classList.toggle('text-accentGold', dashState.follow);
        if (dashState.follow && !dashState.sel && dashState.items.length) {
            dashSelectShipment(dashState.items[0].ref);
        }
    }

    let dashWxMarkers = [];
    async function dashToggleWeather() {
        dashState.wxOn = !dashState.wxOn;
        const btn = document.getElementById('dash-btn-wx');
        if (btn) btn.classList.toggle('text-accentGold', dashState.wxOn);

        if (dashState.wxOn) {
            for (const [code, p] of Object.entries(DASH_PORTS)) {
                if (!dashState.wxOn) break;
                try {
                    const r = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${p[3]}&longitude=${p[4]}&current=temperature_2m`);
                    if (r.ok) {
                        const j = await r.json();
                        const wm = L.marker([p[3], p[4]], {
                            interactive: false,
                            icon: L.divIcon({
                                html: `<div style="transform:translate(8px,-18px);background:#0A0F20;color:#E9EDF8;border:1px solid #243060;border-radius:6px;padding:1px 5px;font-size:10px;font-family:monospace;white-space:nowrap;font-weight:bold;">${Math.round(j.current.temperature_2m)}&deg;C</div>`,
                                iconSize: [0, 0]
                            })
                        }).addTo(dashMap);
                        dashWxMarkers.push(wm);
                    }
                } catch(e){}
            }
        } else {
            dashWxMarkers.forEach(m => dashMap.removeLayer(m));
            dashWxMarkers = [];
        }
    }

    function setDashFilter(mode) {
        dashState.filter = mode;
        ['all', 'sea', 'air', 'truck'].forEach(k => {
            const b = document.getElementById('dash-btn-' + k);
            if (b) {
                if (k.toUpperCase() === mode) {
                    b.className = 'px-2.5 py-1 rounded bg-brandBlue text-darkBg font-bold transition';
                } else {
                    b.className = 'px-2.5 py-1 rounded text-gray-300 hover:text-white transition';
                }
            }
        });

        dashState.items.forEach(s => {
            const show = mode === 'ALL' || s.mode === mode;
            if (s.marker) {
                if (window.dashVehicleCluster) {
                    if (show && !window.dashVehicleCluster.hasLayer(s.marker)) window.dashVehicleCluster.addLayer(s.marker);
                    else if (!show && window.dashVehicleCluster.hasLayer(s.marker)) window.dashVehicleCluster.removeLayer(s.marker);
                } else {
                    if (show) s.marker.addTo(dashMap);
                    else dashMap.removeLayer(s.marker);
                }
            }
            if (s.destMarker) {
                if (window.dashDestCluster) {
                    if (show && !window.dashDestCluster.hasLayer(s.destMarker)) window.dashDestCluster.addLayer(s.destMarker);
                    else if (!show && window.dashDestCluster.hasLayer(s.destMarker)) window.dashDestCluster.removeLayer(s.destMarker);
                } else {
                    if (show) s.destMarker.addTo(dashMap);
                    else dashMap.removeLayer(s.destMarker);
                }
            }
            [s.layerDone, s.layerRest].forEach(l => {
                if (!l) return;
                if (show) l.addTo(dashMap);
                else dashMap.removeLayer(l);
            });
        });

        if (typeof rebuildDashLocationNodes === 'function') {
            rebuildDashLocationNodes(mode);
        }

        // Filter shipment table rows & recalculate Polar Area + ESG Bar Chart from same source
        document.querySelectorAll('.dash-shipment-row').forEach(tr => {
            const rowMode = (tr.getAttribute('data-mode') || 'SEA').toUpperCase();
            tr.style.display = (mode === 'ALL' || rowMode === mode) ? '' : 'none';
        });
        syncChartsWithData(mode);
    }

    function dashUpdateVessels() {
        const now = Date.now();
        dashState.items.forEach(s => {
            const f = dashProgress(s, now), p = dashPointAt(s.pts, s.cum, f);
            s.f = f;
            s.marker.setLatLng(p.pos);
            const el = s.marker.getElement();
            if (el) {
                const r = el.querySelector('.dash-rot');
                if (r) r.style.transform = `rotate(${p.bearing}deg)`;
                const mk = el.querySelector('.dash-mk');
                if (mk) {
                    mk.style.filter = dashState.sel === s.ref
                        ? 'drop-shadow(0 0 8px #E3B95F) drop-shadow(0 2px 4px rgba(0,0,0,0.8))'
                        : 'drop-shadow(0 2px 4px rgba(0,0,0,0.8))';
                }
            }
            if (s.pts && s.pts.length >= 2) {
                s.layerDone.setLatLngs([...s.pts.slice(0, p.i), p.pos]);
                s.layerRest.setLatLngs([p.pos, ...s.pts.slice(p.i)]);
            } else {
                s.layerDone.setLatLngs([]);
                s.layerRest.setLatLngs([]);
            }
        });

        if (dashState.follow && dashState.sel) {
            const active = dashState.items.find(x => x.ref === dashState.sel);
            if (active) dashMap.panTo(active.marker.getLatLng(), { animate: true, duration: 1 });
        }
    }

    function dashSelectShipment(ref) {
        dashState.sel = ref;
        const s = dashState.items.find(x => x.ref === ref);
        if (!s) return;

        dashState.items.forEach(x => {
            x.layerRest.setStyle({ weight: x === s ? 3 : 2, opacity: x === s ? 0.9 : 0.4 });
        });

        dashMap.flyToBounds(L.latLngBounds(s.pts), { padding: [50, 50], duration: 1.2, maxZoom: 6 });
        dashUpdateVessels();

        // Populate Telemetry Drawer
        const o = DASH_PORTS[s.o], d = DASH_PORTS[s.d];
        const drawer = document.getElementById('dash-drawer');
        const content = document.getElementById('dash-drawer-content');
        document.getElementById('dash-drawer-tag').textContent = 'Telemetri Armada Ekspor';

        const etaFormatted = new Date(NOW_DASH + (s.dep + s.hrs) * H).toLocaleString('id-ID', {
            day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit'
        });

        content.innerHTML = `
            <div>
                <span class="text-gray-400 font-mono text-[10px]">${s.mode === 'AIR' ? '✈️ KARGO UDARA' : '🚢 KARGO LAUT'} &bull; ${s.carrier}</span>
                <h3 class="text-base font-bold text-white font-mono mt-0.5">${s.ref}</h3>
            </div>
            <div class="p-2.5 rounded-xl bg-darkBg/80 border border-theme space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Asal:</span>
                    <span class="font-bold text-white flex items-center gap-1.5">
                        <img src="https://flagcdn.com/w20/${o[2]}.png" class="w-4 h-2.5 rounded"> ${o[1]} (${s.o})
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400">Tujuan:</span>
                    <span class="font-bold text-white flex items-center gap-1.5">
                        <img src="https://flagcdn.com/w20/${d[2]}.png" class="w-4 h-2.5 rounded"> ${d[1]} (${s.d})
                    </span>
                </div>
                <div class="flex items-center justify-between pt-1 border-t border-theme/40">
                    <span class="text-gray-400">Komoditas:</span>
                    <span class="text-accentGold font-medium">${s.cargo}</span>
                </div>
            </div>
            <div class="space-y-1">
                <div class="flex justify-between font-mono text-[11px]">
                    <span class="text-gray-400">Progres Pelayaran:</span>
                    <span class="font-bold text-white">${Math.round(s.f * 100)}%</span>
                </div>
                <div class="h-2 rounded-full bg-darkBg overflow-hidden border border-theme">
                    <div class="h-full bg-accentGold rounded-full" style="width: ${Math.round(s.f * 100)}%;"></div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 text-[11px] font-mono">
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-gray-400 text-[10px]">Status</div>
                    <div class="text-emerald-400 font-bold">${s.st}</div>
                </div>
                <div class="p-2 rounded-lg bg-darkBg/60 border border-theme">
                    <div class="text-gray-400 text-[10px]">Estimasi ETA</div>
                    <div class="text-white font-bold">${etaFormatted}</div>
                </div>
            </div>
            <div class="pt-2 border-t border-theme/60 space-y-2">
                <a href="/shipments" class="block w-full py-2 rounded-lg bg-brandBlue text-darkBg text-center font-bold font-mono text-xs hover:brightness-110 transition">
                    Buka di Direktori Shipments &rarr;
                </a>
            </div>
        `;
        drawer.classList.remove('hidden');
    }

    function dashCloseDrawer() {
        document.getElementById('dash-drawer')?.classList.add('hidden');
    }

    /* Country Search within Dashboard Map */
    function initDashCountrySearch() {
        const inp = document.getElementById('dash-search-input');
        const hits = document.getElementById('dash-search-hits');
        if (!inp || !hits) return;

        let debounce = null;
        inp.addEventListener('input', e => {
            clearTimeout(debounce);
            const val = e.target.value.trim().toLowerCase();
            if (val.length < 2) {
                hits.innerHTML = '';
                return;
            }

            debounce = setTimeout(() => {
                const matches = Object.entries(DASH_COUNTRIES).filter(([k, c]) => {
                    return k.includes(val) || c.name_id.toLowerCase().includes(val) || c.common.toLowerCase().includes(val);
                });

                hits.innerHTML = matches.map(([code, c]) => `
                    <button type="button" onclick="dashSelectCountry('${code}')" class="w-full p-2 rounded-xl bg-darkSurface border border-theme hover:border-accentGold text-left flex items-center gap-2.5 text-xs text-white shadow-lg backdrop-blur-md">
                        <img src="${c.flag}" class="w-6 h-4 object-cover rounded">
                        <div>
                            <div class="font-bold">${c.name_id}</div>
                            <div class="text-[10px] text-gray-400">${c.common}</div>
                        </div>
                    </button>
                `).join('') || '<div class="p-2 rounded-xl bg-darkSurface border border-theme text-gray-400 text-[11px]">Negara tidak ditemukan.</div>';
            }, 250);
        });
    }

    function dashSelectCountry(code) {
        const c = DASH_COUNTRIES[code];
        if (!c || !dashMap) return;

        document.getElementById('dash-search-hits').innerHTML = '';
        document.getElementById('dash-search-input').value = c.name_id;

        // Fly to country
        const port = Object.values(DASH_PORTS).find(p => p[2] === code);
        const coords = port ? [port[3], port[4]] : [20, 0];
        dashMap.flyTo(coords, 5, { duration: 1.4 });

        // Show Country Profile Drawer
        const drawer = document.getElementById('dash-drawer');
        const content = document.getElementById('dash-drawer-content');
        document.getElementById('dash-drawer-tag').textContent = 'Profil Mitra Ekspor Indonesia';

        content.innerHTML = `
            <div class="flex items-center gap-3">
                <img src="${c.flag}" class="w-16 h-10 object-cover rounded-lg border border-theme shadow">
                ${c.coat ? `<img src="${c.coat}" class="w-10 h-10 object-contain" title="Lambang Resmi">` : ''}
                <div>
                    <h3 class="text-base font-bold text-white">${c.name_id}</h3>
                    <div class="text-[10px] text-gray-400">${c.common} (${c.cca2})</div>
                </div>
            </div>
            <div class="p-2.5 rounded-xl bg-darkBg/80 border border-theme space-y-1 text-[11px] font-mono">
                <div class="flex justify-between"><span class="text-gray-400">Ibu Kota:</span> <span class="text-white font-bold">${c.capital}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Populasi:</span> <span class="text-white">${c.population.toLocaleString('id-ID')}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Mata Uang:</span> <span class="text-accentGold font-bold">${c.currencies}</span></div>
            </div>
            <div class="p-2.5 rounded-xl bg-darkBg/60 border border-theme text-xs space-y-1">
                <div class="font-bold text-white text-[11px]">Checklist Ekspor Indonesia:</div>
                <ul class="text-[10px] text-gray-300 space-y-0.5 list-disc list-inside">
                    <li>Pemberitahuan Ekspor Barang (PEB BC 3.0)</li>
                    <li>Certificate of Origin (Form D / EUR.1 / COO)</li>
                    <li>Bill of Lading & Commercial Invoice</li>
                </ul>
            </div>
            <div class="pt-2 border-t border-theme/60 space-y-2">
                <a href="/map" class="block w-full py-2 rounded-lg bg-accentGold text-darkBg text-center font-bold font-mono text-xs hover:brightness-110 transition">
                    🌐 Buka di Peta 3D Globe Penuh &rarr;
                </a>
            </div>
        `;
        drawer.classList.remove('hidden');
    }

    // Initialize Map after DOM is ready
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(initDashMap, 150);
    });
</script>
@endpush
@endsection
