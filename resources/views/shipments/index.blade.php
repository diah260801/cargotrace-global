@extends('layouts.app')

@section('title', 'Export Shipments')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            @if(auth()->user()?->isCustomer())
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded text-[10px] mono-font uppercase font-bold bg-sky-500/20 text-sky-300 border border-sky-400/30 shadow">
                    📋 RIWAYAT &amp; DAFTAR KIRIMAN SAYA
                </span>
            </div>
            <h1 class="text-2xl font-bold heading-font text-white flex items-center gap-2 mt-1">
                <span>Pengiriman Saya</span>
                <span class="text-xs px-2.5 py-1 rounded bg-pink-500/20 text-pink-300 mono-font font-bold">
                    {{ $shipments->total() }} Kiriman
                </span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Cari nomor resi, filter status, dan buka detail perjalanan setiap kiriman ekspor milik Anda.
            </p>
            @else
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded text-[10px] mono-font uppercase font-bold bg-pink-500/20 text-pink-300 border border-pink-400/30 shadow">
                    📦 DIREKTORI PENGIRIMAN
                </span>
                <span class="text-xs text-gray-400 font-mono">Pencarian &amp; Filter Data Ekspor</span>
            </div>
            <h1 class="text-2xl font-bold heading-font text-white flex items-center gap-2 mt-1">
                <span>{{ __('ui.shipments') }}</span>
                <span class="text-xs px-2.5 py-1 rounded bg-brandBlue/15 text-brandBlue mono-font font-bold">
                    {{ $shipments->total() }} Total
                </span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Daftar lengkap pengiriman ekspor beserta pencarian nomor resi, filter status, dan detail rute.
            </p>
            @endif
        </div>
        @if(auth()->user()?->isStaff())
        <a href="{{ route('shipments.create') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold text-xs hover:opacity-90 shadow flex items-center gap-1.5 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>+ Buat Pengiriman</span>
        </a>
        @endif
    </div>

    <!-- Filters & Search Toolbar -->
    <form method="GET" action="{{ route('shipments.index') }}" class="bg-surface border border-theme rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- Search Keyword -->
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Cari Resi / Komoditas</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="CT-2411-... atau 'Kopi'" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white placeholder-gray-500 focus:outline-none focus:border-brandBlue">
        </div>

        <!-- Status Filter -->
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                <option value="">Semua Status</option>
                @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <!-- Carrier Filter -->
        <div>
            <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Carrier</label>
            <select name="carrier_id" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                <option value="">All Carriers</option>
                @foreach($carriers as $c)
                <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }} - {{ $c->mode }})</option>
                @endforeach
            </select>
        </div>

        <!-- Submit & Reset -->
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 py-2 rounded-lg bg-brandBlue/20 border border-brandBlue/40 text-brandBlue font-bold text-xs hover:bg-brandBlue/30 transition">
                Filter
            </button>
            <a href="{{ route('shipments.index') }}" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-gray-400 hover:text-white text-xs transition">
                Reset
            </a>
        </div>
    </form>

    <!-- Shipments Table -->
    <div class="bg-surface border border-theme rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-gray-400 font-mono uppercase bg-darkBg/60 border-b border-theme">
                    <tr>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'No. Resi' : 'Reference' }}</th>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'Moda' : 'Transport Mode' }}</th>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'Asal' : 'Origin Port (Indonesia)' }}</th>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'Tujuan' : 'Destination Port' }}</th>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'Komoditas' : 'Export Commodity' }}</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">{{ auth()->user()?->isCustomer() ? 'Estimasi Tiba (ETA)' : 'ETA & Delay' }}</th>
                        <th class="p-3.5 text-right">{{ auth()->user()?->isCustomer() ? 'Detail' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-theme/60 text-gray-200">
                    @forelse($shipments as $s)
                    <tr class="hover:bg-darkBg/30 transition">
                        <td class="p-3.5 font-mono font-bold text-brandBlue">
                            <a href="{{ route('shipments.show', $s->id) }}" class="hover:underline flex items-center gap-1.5">
                                <span>{{ $s->reference }}</span>
                                @if($s->share_token)
                                <span class="text-[9px] px-1 py-0.2 rounded bg-accentGold/20 text-accentGold border border-accentGold/30" title="Public Share Link Active">Shared</span>
                                @endif
                            </a>
                        </td>
                        <td class="p-3.5">
                            @php
                                $mode = $s->carrier?->mode ?? 'SEA';
                                $modeIcon = match($mode) {
                                    'AIR' => '✈️',
                                    'TRUCK', 'LAND' => '🚚',
                                    'MULTIMODAL' => '🔄',
                                    default => '🚢',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-darkBg border border-theme mono-font text-[11px]">
                                <span>{{ $modeIcon }}</span>
                                <span>{{ $s->carrier?->code }} ({{ $mode }})</span>
                            </span>
                        </td>
                        <td class="p-3.5">
                            <div class="flex items-center gap-1.5">
                                <img src="https://flagcdn.com/w20/id.png" class="w-4 h-3 object-cover rounded shadow" title="Indonesia">
                                <div class="font-medium text-white">{{ $s->origin?->city }}</div>
                            </div>
                            <div class="text-[10px] text-gray-400 pl-5.5">{{ $s->origin?->code }}</div>
                        </td>
                        <td class="p-3.5">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('map.index') }}?country={{ $s->destination?->country_code }}" title="Buka Profil Negara {{ $s->destination?->country_name }}" class="hover:scale-110 transition">
                                    <img src="https://flagcdn.com/w20/{{ strtolower($s->destination?->country_code ?? 'id') }}.png" class="w-4 h-3 object-cover rounded shadow border border-white/20">
                                </a>
                                <a href="{{ route('map.index') }}?country={{ $s->destination?->country_code }}" class="font-medium text-white hover:text-brandBlue transition">
                                    {{ $s->destination?->city }} ({{ $s->destination?->country_code }})
                                </a>
                            </div>
                            <div class="text-[10px] text-gray-400 pl-5.5">{{ $s->destination?->name }}</div>
                        </td>
                        <td class="p-3.5 max-w-xs">
                            <div class="truncate text-gray-200 font-medium">{{ $s->cargo_type }}</div>
                            <div class="text-[10px] text-gray-400 font-mono">{{ number_format($s->weight_kg) }} kg | {{ $s->volume_m3 }} m³</div>
                        </td>
                        <td class="p-3.5">
                            @php
                                $statusClass = match($s->status) {
                                    'CREATED' => 'bg-slate-500/20 text-slate-300 border-slate-500/40',
                                    'BOOKED' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                                    'PICKED_UP' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40',
                                    'IN_TRANSIT' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                                    'DELIVERED' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                                    default => 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono border font-bold {{ $statusClass }}">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="p-3.5 font-mono">
                            @if(isset($s->eta_analysis))
                                <div class="{{ $s->eta_analysis['is_delayed'] ? 'text-amber-300 font-bold' : 'text-gray-300' }}">
                                    {{ \Carbon\Carbon::parse($s->eta_analysis['estimated_arrival'])->format('d M H:i') }}
                                </div>
                                @if($s->eta_analysis['is_delayed'])
                                <span class="text-[9px] px-1.5 py-0.2 rounded font-bold
                                    {{ $s->eta_analysis['severity'] === 'HIGH' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    +{{ $s->eta_analysis['total_delay_hours'] }}h ({{ $s->eta_analysis['severity'] }})
                                </span>
                                @else
                                <span class="text-[9px] text-emerald-400">On Time</span>
                                @endif
                            @endif
                        </td>
                        <td class="p-3.5 text-right space-x-1">
                            <a href="{{ route('shipments.show', $s->id) }}" class="px-2.5 py-1 rounded bg-brandBlue/15 text-brandBlue hover:bg-brandBlue/25 transition">
                                Details
                            </a>
                            @if($s->share_token)
                            <a href="{{ route('public.track', $s->share_token) }}" target="_blank" class="px-2 py-1 rounded bg-accentGold/20 text-accentGold hover:bg-accentGold/30 transition" title="Open Public Link">
                                🔗
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">
                            No shipments found matching your filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-3 border-t border-theme bg-darkBg/30 flex items-center justify-between text-xs text-gray-400">
            <div>Showing {{ $shipments->firstItem() ?? 0 }} to {{ $shipments->lastItem() ?? 0 }} of {{ $shipments->total() }} export shipments</div>
            <div>
                {{ $shipments->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
