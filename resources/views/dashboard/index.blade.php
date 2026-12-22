@extends('layouts.app')

@section('title', $user && $user->isCustomer() ? 'Dashboard Pengiriman' : 'Dashboard Operasional')

@section('content')
<div class="space-y-6">

    <!-- Header Dashboard -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-theme pb-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold heading-font text-white flex flex-wrap items-center gap-3">
                @if($user && $user->isCustomer())
                <span>Halo, {{ $user->name }}</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono font-bold border border-emerald-500/30">
                    {{ $totalShipments }} Pengiriman ({{ $inTransitCount }} Dalam Perjalanan)
                </span>
                @else
                <span>Dashboard Pengiriman Internasional</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono font-bold border border-emerald-500/30">
                    {{ $totalShipments }} Pengiriman ({{ $inTransitCount }} Aktif)
                </span>
                @endif
            </h1>

            <p class="text-xs text-gray-400 mt-1">
                @if($user && $user->isCustomer())
                Pantau status pengiriman internasional, dokumen ekspor, dan estimasi waktu tiba (ETA).
                @else
                Ringkasan pengiriman antar negara, peta rute aktif, dan pemantauan jadwal pengiriman.
                @endif
            </p>
        </div>

        <!-- Navigasi Cepat -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('map.index') }}" class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold font-mono flex items-center gap-1.5 shadow hover:brightness-110 transition">
                <span>🌐</span>
                <span>Peta 3D Globe</span>
            </a>

            <a href="{{ route('map.leaflet') }}" class="px-3.5 py-2 rounded-lg bg-surface border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-mono flex items-center gap-1.5 shadow transition">
                <span>🗺️</span>
                <span>Peta 2D</span>
            </a>

            <button onclick="exportShipmentsToCSV()" class="px-3 py-2 rounded-lg bg-darkBg border border-theme hover:border-brandBlue text-gray-300 hover:text-white font-mono flex items-center gap-1.5 transition" title="Unduh data ke CSV">
                <span>Ekspor CSV</span>
            </button>

            @if($user && $user->isOperator())
            <a href="{{ route('shipments.create') }}" class="px-3.5 py-2 rounded-lg bg-brandBlue text-white font-bold hover:brightness-110 shadow flex items-center gap-1.5 transition">
                <span>+ Buat Pengiriman</span>
            </a>
            @elseif($user && $user->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-lg bg-brandBlue text-white font-bold hover:brightness-110 shadow flex items-center gap-1.5 transition">
                <span>Pengguna &amp; Operator</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-lg bg-surface border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-mono flex items-center gap-1.5 shadow transition">
                <span>Shipments</span>
            </a>
            <a href="{{ route('reports.index') }}" class="px-3.5 py-2 rounded-lg bg-surface border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-mono flex items-center gap-1.5 shadow transition">
                <span>Laporan</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Desktop Real Logistics Visual Banner (All Roles) -->
    <div class="hidden lg:flex items-center justify-between gap-6 rounded-2xl border border-theme bg-surface overflow-hidden shadow-sm">
        <div class="p-5 space-y-2 max-w-xl">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-pink-500/15 text-pink-300 border border-pink-400/30">
                GLOBAL LOGISTICS &amp; 3D TRACKING
            </span>
            <h2 class="text-base font-bold text-white heading-font">
                Pantau Pengiriman Laut, Udara &amp; Darat Secara Interaktif
            </h2>
            <p class="text-xs text-gray-300 leading-relaxed">
                Akses tampilan bola dunia 3D interaktif atau peta 2D lengkap dengan rute pelabuhan, jalur penerbangan, dan rute jalan raya OSRM.
            </p>
            <div class="flex items-center gap-2.5 pt-1">
                <a href="{{ route('map.index') }}" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-sky-500 to-pink-500 text-white text-xs font-semibold shadow hover:opacity-90 transition">
                    🌐 Buka Bola Dunia 3D
                </a>
                <a href="{{ route('map.leaflet') }}" class="px-3.5 py-1.5 rounded-xl bg-darkBg/70 border border-theme hover:border-sky-400 text-xs font-semibold text-white transition">
                    🗺️ Buka Peta 2D
                </a>
            </div>
        </div>
        <div class="relative w-80 h-40 shrink-0 overflow-hidden">
            <img src="{{ asset('images/features/feature-tracking.jpg') }}" alt="Pengiriman Kontainer & Logistik Global Nst Track" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-[#2a1f40] via-transparent to-transparent"></div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5 CORE KPI HERO STAT CARDS (SWIPEABLE ON MOBILE, 5-COL ON DESKTOP)       -->
    <!-- ========================================================================= -->
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-3 pb-2 sm:grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 sm:gap-4 sm:overflow-visible sm:pb-0">
        <!-- Card 1: Total Shipments -->
        <div class="min-w-[210px] snap-start shrink-0 sm:min-w-0 bg-surface border border-theme rounded-2xl p-4 shadow-sm relative overflow-hidden group hover:border-brandBlue/50 transition">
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

    @if($user && $user->isCustomer())
    <!-- Customer Shipments & Tracking Lookup -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-theme pb-3">
            <div>
                <h2 class="text-base font-bold text-white heading-font">Kiriman Anda</h2>
                <p class="text-xs text-gray-400">Cari nomor resi untuk melihat status terbaru, estimasi kedatangan (ETA), dan detail perjalanan.</p>
            </div>
            <input id="cust-res-search" type="search" placeholder="Cari nomor resi atau kota tujuan..." class="w-full sm:w-72 px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="cust-ship-grid">
            @forelse($allShipments as $s)
            @php
                $m = strtoupper($s->carrier?->mode ?? 'SEA');
                $mIcon = $m === 'AIR' ? '✈️' : ($m === 'TRUCK' ? '🚚' : '🚢');
                $stBadge = match($s->status) {
                    'IN_TRANSIT', 'PICKED_UP' => 'bg-blue-500/20 text-blue-300 border-blue-400/40',
                    'BOOKED' => 'bg-amber-500/20 text-amber-300 border-amber-400/40',
                    'DELIVERED' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40',
                    default => 'bg-slate-500/20 text-slate-300 border-slate-400/35',
                };
            @endphp
            <article class="cust-ship-card h-full min-w-0 bg-[#2a1f3d] border border-[#3d3260] rounded-xl p-4 flex flex-col gap-1.5"
                 data-search="{{ strtolower($s->reference . ' ' . ($s->origin?->city ?? '') . ' ' . ($s->destination?->city ?? '') . ' ' . $s->cargo_type) }}">
                <div class="block w-full font-mono text-xs font-bold text-blue-400 whitespace-nowrap truncate">
                    {{ $mIcon }} {{ $s->reference }}
                </div>
                <div class="block">
                    <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $stBadge }}">
                        {{ $s->status }}
                    </span>
                </div>
                <h3 class="text-base font-bold text-white leading-snug mt-2 mb-1 break-words">
                    {{ $s->origin?->city ?? '-' }} &rarr; {{ $s->destination?->city ?? '-' }} ({{ $s->destination?->country_name ?? '-' }})
                </h3>
                <p class="text-[13px] text-slate-300 leading-snug line-clamp-2 break-words m-0">
                    {{ $s->cargo_type }}
                </p>
                <div class="mt-2 font-mono text-[11px] text-pink-400 break-words">
                    ETA: {{ $s->expected_arrival ? $s->expected_arrival->format('d M Y H:i') : 'Belum tersedia' }}
                </div>
                <div class="mt-auto pt-3 border-t border-[#3d3260] flex justify-end relative z-10">
                    <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white text-[13px] font-semibold shadow hover:opacity-90 transition cursor-pointer">
                        <span>Lihat Detail</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-full py-6 text-center text-xs text-gray-400">Belum ada kiriman terdaftar untuk akun Anda.</div>
            @endforelse
        </div>
    </div>

    <script>
        (function () {
            const inp = document.getElementById('cust-res-search');
            if (!inp) return;
            inp.addEventListener('input', () => {
                const q = inp.value.trim().toLowerCase();
                document.querySelectorAll('.cust-ship-card').forEach(c => {
                    c.style.display = !q || (c.getAttribute('data-search') || '').includes(q) ? '' : 'none';
                });
            });
        })();
    </script>
    @endif

    @if($user && $user->isOperator())
    <!-- Operator Operational Work Queue & Quick Tracking Update -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left 8 Cols: Work Table with Search & Filter -->
        <div class="lg:col-span-8 min-w-0 bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-theme pb-3">
                <div>
                    <h2 class="text-base font-bold text-white heading-font">Antrean Pekerjaan Pengiriman</h2>
                    <p class="text-xs text-gray-400">
                        Perlu diproses: <b class="text-sky-400">{{ $pendingCount }}</b> &bull;
                        Dalam perjalanan: <b class="text-amber-300">{{ $inTransitCount }}</b> &bull;
                        Terlambat/Bermasalah: <b class="text-rose-400">{{ $delayedCount }}</b>
                    </p>
                </div>
                <a href="{{ route('shipments.create') }}" class="px-3 py-1.5 rounded-lg bg-brandBlue text-white text-xs font-bold hover:brightness-110 self-start">
                    + Buat Pengiriman
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                <input id="op-search" type="search" placeholder="Cari resi, kota, komoditas..." class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white focus:outline-none">
                <select id="op-status-filter" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                    <option value="ALL">Semua Status</option>
                    <option value="PROCESS">Perlu Diproses (Created / Booked)</option>
                    <option value="TRANSIT">Dalam Perjalanan (Picked Up / In Transit)</option>
                    <option value="DELAYED">Terlambat / Bermasalah</option>
                    <option value="DELIVERED">Terkirim</option>
                </select>
                <select id="op-mode-filter" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                    <option value="ALL">Semua Moda</option>
                    <option value="SEA">🚢 Laut (Sea)</option>
                    <option value="AIR">✈️ Udara (Air)</option>
                    <option value="TRUCK">🚚 Darat (Truck)</option>
                </select>
            </div>

            <div class="overflow-x-auto max-h-96 overflow-y-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[10px] font-mono uppercase text-gray-400 bg-darkBg/60 border-b border-theme sticky top-0">
                        <tr>
                            <th class="p-2.5">Resi</th>
                            <th class="p-2.5">Rute &amp; Muatan</th>
                            <th class="p-2.5">Moda</th>
                            <th class="p-2.5">Status</th>
                            <th class="p-2.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-theme/50">
                        @foreach($allShipments as $s)
                        @php
                            $m = strtoupper($s->carrier?->mode ?? 'SEA');
                            $isDel = (($s->manual_shift_hours ?? 0) > 0) || $s->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->isNotEmpty();
                            $stGroup = in_array($s->status, ['CREATED', 'BOOKED']) ? 'PROCESS' : (in_array($s->status, ['PICKED_UP', 'IN_TRANSIT']) ? 'TRANSIT' : $s->status);
                        @endphp
                        <tr class="op-work-row hover:bg-darkBg/30"
                            data-search="{{ strtolower($s->reference . ' ' . ($s->origin?->city ?? '') . ' ' . ($s->destination?->city ?? '') . ' ' . $s->cargo_type) }}"
                            data-status="{{ $stGroup }}"
                            data-delayed="{{ $isDel ? '1' : '0' }}"
                            data-mode="{{ $m }}">
                            <td class="p-2.5 font-mono font-bold text-brandBlue">{{ $s->reference }}</td>
                            <td class="p-2.5">
                                <div class="font-medium text-white">{{ $s->origin?->city ?? '-' }} &rarr; {{ $s->destination?->city ?? '-' }}</div>
                                <div class="text-[10px] text-gray-400">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="p-2.5 font-mono">{{ $m === 'AIR' ? '✈️' : ($m === 'TRUCK' ? '🚚' : '🚢') }} {{ $m }}</td>
                            <td class="p-2.5 font-mono">
                                <span>{{ $s->status }}</span>
                                @if($isDel)<span class="block text-[10px] text-rose-400 font-bold">Terlambat / Exception</span>@endif
                            </td>
                            <td class="p-2.5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($s->status !== 'DELIVERED')
                                    <button type="button" onclick="opSelectShipment({{ $s->id }})" class="px-2.5 py-1 rounded bg-brandBlue/20 text-brandBlue hover:bg-brandBlue/30 font-semibold">
                                        Update
                                    </button>
                                    @endif
                                    <a href="{{ route('shipments.show', $s->id) }}" class="px-2.5 py-1 rounded bg-darkBg border border-theme text-gray-300 hover:text-white">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 4 Cols: Quick Status & Tracking Event Form -->
        <div class="lg:col-span-4 min-w-0 bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <div class="border-b border-theme pb-2">
                <h2 class="text-base font-bold text-white heading-font">Pembaruan Status &amp; Tracking</h2>
                <p class="text-xs text-gray-400">Catat tracking event baru langsung dari dashboard.</p>
            </div>

            <form id="op-tracking-form" method="POST" action="{{ $allShipments->first() ? route('shipments.tracking', $allShipments->first()->id) : '#' }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Pilih Pengiriman</label>
                    <select id="op-shipment-select" class="w-full max-w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                        @foreach($allShipments->where('status', '!=', 'DELIVERED') as $s)
                        <option value="{{ $s->id }}">{{ $s->reference }} &mdash; {{ $s->status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Status Terbaru</label>
                    <select name="status_at_time" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white" required>
                        <option value="BOOKED">BOOKED (Terjadwal)</option>
                        <option value="PICKED_UP">PICKED_UP (Diambil Carrier)</option>
                        <option value="IN_TRANSIT" selected>IN_TRANSIT (Dalam Perjalanan)</option>
                        <option value="DELIVERED">DELIVERED (Terkirim)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Lokasi Saat Ini</label>
                    <input type="text" name="location_name" placeholder="Contoh: Pelabuhan Tanjung Priok / Singapura" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                </div>

                <div>
                    <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Keterangan Tracking Event</label>
                    <textarea name="description" rows="2" placeholder="Contoh: Kontainer selesai muat dan berangkat sesuai jadwal." required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold shadow hover:opacity-90 transition">
                    Simpan Status &amp; Tracking Event
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('op-tracking-form');
            const sel = document.getElementById('op-shipment-select');
            if (sel && form) {
                sel.addEventListener('change', () => {
                    form.action = '/shipments/' + sel.value + '/tracking';
                });
            }
            window.opSelectShipment = function (id) {
                if (sel && form) {
                    sel.value = String(id);
                    form.action = '/shipments/' + id + '/tracking';
                    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            };

            const sInput = document.getElementById('op-search');
            const stSel = document.getElementById('op-status-filter');
            const mSel = document.getElementById('op-mode-filter');
            function filterOpRows() {
                const q = (sInput?.value || '').trim().toLowerCase();
                const st = stSel?.value || 'ALL';
                const md = mSel?.value || 'ALL';
                document.querySelectorAll('.op-work-row').forEach(tr => {
                    const hay = tr.getAttribute('data-search') || '';
                    const rSt = tr.getAttribute('data-status') || '';
                    const rDel = tr.getAttribute('data-delayed') === '1';
                    const rMd = tr.getAttribute('data-mode') || '';
                    let ok = true;
                    if (q && !hay.includes(q)) ok = false;
                    if (st === 'DELAYED' && !rDel) ok = false;
                    else if (st !== 'ALL' && st !== 'DELAYED' && rSt !== st) ok = false;
                    if (md !== 'ALL' && rMd !== md) ok = false;
                    tr.style.display = ok ? '' : 'none';
                });
            }
            [sInput, stSel, mSel].forEach(el => el && el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', filterOpRows));
        })();
    </script>
    @endif

    <!-- ========================================================================= -->
    <!-- HERO FEATURE: EMBEDDED LIVE FLEET TELEMETRY & WORLD CORRIDOR RADAR MAP   -->
    <!-- ========================================================================= -->
    <div class="bg-surface border border-theme rounded-2xl p-4 shadow-xl space-y-3 relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-theme pb-3">
            <div>
                <h2 class="text-base sm:text-lg font-bold heading-font text-white">Peta Pengiriman Aktif</h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Pantau pengiriman laut, udara, dan darat antar negara dengan pilihan peta Street, Satelit, Terrain, dan Dark.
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
            <div id="dash-legend-box" class="absolute bottom-3 left-3 z-[400] hidden sm:flex flex-wrap items-center gap-x-3 gap-y-1 max-w-[calc(100%-24px)] px-3 py-1.5 rounded-lg bg-surface border border-theme text-[10px] font-mono text-white shadow-md">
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

    @if($user && $user->isAdmin())
    <!-- Executive Analytics Bento Grid (Admin Only) -->
    @php
        $statusPalette = [
            'CREATED'    => ['label' => 'Dibuat',           'dot' => 'bg-slate-400',  'hex' => '#94A3B8'],
            'BOOKED'     => ['label' => 'Dipesan',          'dot' => 'bg-sky-400',    'hex' => '#38BDF8'],
            'PICKED_UP'  => ['label' => 'Diambil',          'dot' => 'bg-violet-400', 'hex' => '#A78BFA'],
            'IN_TRANSIT' => ['label' => 'Dalam Perjalanan', 'dot' => 'bg-pink-400',   'hex' => '#F472B6'],
            'DELIVERED'  => ['label' => 'Terkirim',         'dot' => 'bg-teal-400',   'hex' => '#2DD4BF'],
        ];
        $totalStatusCount = max(1, array_sum($statusCounts));
    @endphp
    <section class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 px-1">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-white heading-font">Ringkasan Analitik Pengiriman</h2>
                <p class="text-xs text-gray-400">Visualisasi status pengiriman, negara tujuan utama, ketepatan jadwal, dan emisi karbon per moda.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-[11px] font-mono bg-pink-500/15 text-pink-300 border border-pink-400/30">
                Sinkron Data Aktif
            </span>
        </div>

        <!-- Row 1: Asymmetric 5 / 7 Split -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Card 1 (5 cols): Status Pengiriman — Thin Ring + Clean Legend List -->
            <div class="lg:col-span-5 bg-surface border border-theme rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-white heading-font">Status Pengiriman</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Sebaran siklus kiriman aktif saat ini</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-darkBg/70 border border-theme text-[10px] font-mono text-sky-300">
                        {{ array_sum($statusCounts) }} Total
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-4 my-auto">
                    <div class="sm:col-span-6 relative h-48 flex items-center justify-center">
                        <canvas id="statusChart"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span id="status-center-total" class="text-2xl font-extrabold font-mono text-white leading-none">{{ array_sum($statusCounts) }}</span>
                            <span class="text-[10px] font-mono text-gray-400 mt-1 uppercase tracking-wider">Kiriman</span>
                        </div>
                    </div>
                    <div class="sm:col-span-6 space-y-2">
                        @foreach($statusCounts as $stKey => $stVal)
                        @php
                            $meta = $statusPalette[$stKey] ?? ['label' => $stKey, 'dot' => 'bg-sky-400'];
                            $pct = round(($stVal / $totalStatusCount) * 100);
                        @endphp
                        <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-darkBg/50 border border-theme/60 text-xs">
                            <span class="flex items-center gap-2 text-gray-200 truncate">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $meta['dot'] }}"></span>
                                <span class="truncate">{{ $meta['label'] }}</span>
                            </span>
                            <span class="font-mono font-semibold text-white shrink-0">
                                {{ $stVal }} <span class="text-[10px] text-gray-400 font-normal">({{ $pct }}%)</span>
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Card 2 (7 cols): Negara Tujuan Utama — Pill Horizontal Bar with Integer Ticks -->
            <div class="lg:col-span-7 bg-surface border border-theme rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-white heading-font">Negara Tujuan Ekspor Terbesar</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Jumlah pengiriman berdasarkan negara tujuan</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-darkBg/70 border border-theme text-[10px] font-mono text-pink-300">
                        Top {{ count($topDestinations) }} Negara
                    </span>
                </div>
                <div class="h-56 w-full">
                    <canvas id="destinationChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Row 2: Balanced 6 / 6 Split with Mini KPI Strips -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Card 3 (6 cols): Ketepatan Jadwal (ETA) — Clean Bar + 4 Metric Pills -->
            <div class="lg:col-span-6 bg-surface border border-theme rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-white heading-font">Ketepatan Jadwal Pengiriman</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Perbandingan kiriman tepat waktu dan tingkat keterlambatan</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-darkBg/70 border border-theme text-[10px] font-mono text-teal-300">
                        ETA Monitor
                    </span>
                </div>

                <div class="grid grid-cols-4 gap-2 text-center">
                    <div class="px-2 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">Tepat Waktu</div>
                        <div id="sev-ontime-val" class="text-base font-bold font-mono text-teal-300 mt-0.5">0</div>
                    </div>
                    <div class="px-2 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">Delay &le;6j</div>
                        <div id="sev-low-val" class="text-base font-bold font-mono text-sky-300 mt-0.5">0</div>
                    </div>
                    <div class="px-2 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">Delay &le;18j</div>
                        <div id="sev-med-val" class="text-base font-bold font-mono text-amber-300 mt-0.5">0</div>
                    </div>
                    <div class="px-2 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">Delay &gt;18j</div>
                        <div id="sev-high-val" class="text-base font-bold font-mono text-pink-400 mt-0.5">0</div>
                    </div>
                </div>

                <div class="h-44 w-full">
                    <canvas id="severityChart"></canvas>
                </div>
            </div>

            <!-- Card 4 (6 cols): Estimasi Emisi Karbon per Moda — Theme-Harmonized Slim Bars + Summary -->
            <div class="lg:col-span-6 bg-surface border border-theme rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-white heading-font">Estimasi Emisi Karbon per Moda</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Total estimasi jejak karbon (kg CO&#8322;) untuk jalur laut, udara, dan darat</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-darkBg/70 border border-theme text-[10px] font-mono text-sky-300">
                        kg CO&#8322;
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="px-2.5 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">🚢 Laut</div>
                        <div id="co2-sea-val" class="text-sm font-bold font-mono text-sky-300 mt-0.5">0 kg</div>
                    </div>
                    <div class="px-2.5 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">✈️ Udara</div>
                        <div id="co2-air-val" class="text-sm font-bold font-mono text-pink-400 mt-0.5">0 kg</div>
                    </div>
                    <div class="px-2.5 py-2 rounded-xl bg-darkBg/55 border border-theme">
                        <div class="text-[10px] text-gray-400">🚚 Darat</div>
                        <div id="co2-truck-val" class="text-sm font-bold font-mono text-violet-300 mt-0.5">0 kg</div>
                    </div>
                </div>

                <div class="h-44 w-full">
                    <canvas id="carbonChart"></canvas>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if($user && !$user->isCustomer())
    <!-- Kendala Pengiriman Aktif (Clean & Compact Table Layout) -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-theme pb-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h3 class="text-base font-bold text-white heading-font">Kendala Pengiriman Aktif</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] mono-font font-semibold bg-rose-500/15 text-rose-300 border border-rose-500/30">
                        {{ $activeExceptionsCount }} Perlu Ditangani
                    </span>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">
                    Daftar pengiriman yang mengalami keterlambatan atau kendala beserta langkah penanganannya.
                </p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-brandBlue hover:underline shrink-0">
                Lihat Semua Pengiriman &rarr;
            </a>
        </div>

        @if($openExceptions->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-theme text-[11px] font-mono uppercase text-gray-400">
                        <th class="py-2.5 px-3 whitespace-nowrap">No. Resi</th>
                        <th class="py-2.5 px-3">Jenis &amp; Keterangan Kendala</th>
                        <th class="py-2.5 px-3">Saran Penanganan</th>
                        <th class="py-2.5 px-3 whitespace-nowrap">Prioritas</th>
                        <th class="py-2.5 px-3 whitespace-nowrap">Keterlambatan</th>
                        <th class="py-2.5 px-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($openExceptions as $exc)
                    @php
                        $rec = $ruleRecommendations[$exc->type] ?? [
                            'action' => 'Inspeksi Dokumen & Koordinasi Carrier',
                            'steps' => 'Hubungi operator kapal untuk konfirmasi status kargo.',
                            'priority' => 'HIGH'
                        ];
                        $prio = $rec['priority'] ?? 'HIGH';
                        $prioBadge = $prio === 'CRITICAL'
                            ? 'bg-rose-500/15 text-rose-300 border-rose-500/30'
                            : ($prio === 'MEDIUM'
                                ? 'bg-sky-500/15 text-sky-300 border-sky-500/30'
                                : 'bg-amber-500/15 text-amber-300 border-amber-500/30');
                    @endphp
                    <tr class="hover:bg-darkBg/40 transition align-middle">
                        <td class="py-3 px-3 whitespace-nowrap">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="font-mono font-bold text-brandBlue hover:underline">
                                {{ $exc->shipment?->reference ?? '-' }}
                            </a>
                        </td>
                        <td class="py-3 px-3 max-w-xs">
                            <div class="font-semibold text-white">
                                {{ ucwords(strtolower(str_replace('_', ' ', $exc->type))) }}
                            </div>
                            <p class="text-[11px] text-gray-400 line-clamp-1 mt-0.5" title="{{ $exc->description }}">
                                {{ $exc->description }}
                            </p>
                        </td>
                        <td class="py-3 px-3 max-w-xs">
                            <div class="text-gray-200 font-medium line-clamp-1" title="{{ $rec['steps'] }}">
                                {{ $rec['action'] }}
                            </div>
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md border text-[10px] mono-font font-bold {{ $prioBadge }}">
                                {{ $prio }}
                            </span>
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap font-mono text-rose-300 font-semibold">
                            +{{ $exc->delay_hours }} jam
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="inline-block px-3 py-1.5 rounded-lg bg-darkBg/70 border border-theme hover:border-brandBlue text-gray-200 hover:text-white font-semibold transition">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="py-6 text-center text-gray-400 text-xs">
            Tidak ada kendala pengiriman aktif. Seluruh pengiriman berjalan sesuai jadwal.
        </div>
        @endif
    </div>
    @endif

    <!-- Live Milestone & Telemetry Event Stream -->
    <div class="grid grid-cols-1 gap-5">
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-theme pb-3">
                <div>
                    <h3 class="text-base font-bold text-white heading-font">Aktivitas Terbaru</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Catatan pembaruan status pengiriman terbaru di sistem.
                    </p>
                </div>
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
    /* 3. CHART.JS ANALYTICAL VISUALIZERS (THEME-AWARE & CLEAN BENTO)            */
    /* ========================================================================= */
    function getChartPalette() {
        const isLight = document.documentElement.classList.contains('light');
        return {
            tick: isLight ? '#475569' : '#CBD5E1',
            mutedTick: isLight ? '#64748B' : '#94A3B8',
            grid: isLight ? 'rgba(91, 141, 239, 0.14)' : 'rgba(255, 255, 255, 0.06)',
            tooltipBg: isLight ? '#27324A' : '#1b1429',
            tooltipBorder: isLight ? '#dfc8ea' : '#423363',
        };
    }

    const chartPal = getChartPalette();

    // Chart 1: Status Thin-Ring Doughnut
    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        window.statusChartInstance = new Chart(statusCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Dibuat', 'Dipesan', 'Diambil', 'Dalam Perjalanan', 'Terkirim'],
                datasets: [{
                    data: {!! json_encode(array_values($statusCounts)) !!},
                    backgroundColor: ['#94A3B8', '#38BDF8', '#A78BFA', '#F472B6', '#2DD4BF'],
                    hoverOffset: 6,
                    borderWidth: 0,
                    borderRadius: 6,
                    spacing: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: chartPal.tooltipBg,
                        borderColor: chartPal.tooltipBorder,
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    }

    // Chart 2: Top Destinations Sleek Horizontal Pill Bar (Integer Ticks)
    const destCanvas = document.getElementById('destinationChart');
    if (destCanvas) {
        const destCtx = destCanvas.getContext('2d');
        const destGrad = destCtx.createLinearGradient(0, 0, 420, 0);
        destGrad.addColorStop(0, '#60A5FA');
        destGrad.addColorStop(1, '#F472B6');

        window.destChartInstance = new Chart(destCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($topDestinations)) !!},
                datasets: [{
                    label: 'Jumlah Kiriman',
                    data: {!! json_encode(array_values($topDestinations)) !!},
                    backgroundColor: destGrad,
                    borderRadius: 999,
                    borderSkipped: false,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            color: chartPal.mutedTick,
                            font: { family: 'IBM Plex Mono', size: 10 }
                        },
                        grid: { color: chartPal.grid }
                    },
                    y: {
                        ticks: { color: chartPal.tick, font: { family: 'IBM Plex Sans', size: 11, weight: '500' } },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: chartPal.tooltipBg,
                        borderColor: chartPal.tooltipBorder,
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ` ${ctx.raw} pengiriman`
                        }
                    }
                }
            }
        });
    }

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

    function updateSeverityPills(sev) {
        const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        setTxt('sev-ontime-val', sev.ON_TIME);
        setTxt('sev-low-val', sev.LOW);
        setTxt('sev-med-val', sev.MEDIUM);
        setTxt('sev-high-val', sev.HIGH);
    }

    function updateCo2Pills(co2) {
        const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = `${Number(val).toLocaleString('id-ID')} kg`; };
        setTxt('co2-sea-val', co2.SEA);
        setTxt('co2-air-val', co2.AIR);
        setTxt('co2-truck-val', co2.TRUCK);
    }

    // Chart 3: Schedule Reliability Clean Rounded Bar (Replaces lopsided Polar Area)
    const initialSev = computeSeverityCounts(window.CARGOTRACE_SHIPMENTS);
    updateSeverityPills(initialSev);
    const sevCanvas = document.getElementById('severityChart');
    if (sevCanvas) {
        window.severityChartInstance = new Chart(sevCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Tepat Waktu', 'Delay ≤6j', 'Delay ≤18j', 'Delay >18j'],
                datasets: [{
                    label: 'Jumlah Kiriman',
                    data: [initialSev.ON_TIME, initialSev.LOW, initialSev.MEDIUM, initialSev.HIGH],
                    backgroundColor: ['#2DD4BF', '#38BDF8', '#FBBF24', '#F472B6'],
                    borderRadius: 10,
                    borderSkipped: false,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: chartPal.tick, font: { family: 'IBM Plex Sans', size: 11 } },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: chartPal.mutedTick, font: { family: 'IBM Plex Mono', size: 10 } },
                        grid: { color: chartPal.grid }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: chartPal.tooltipBg,
                        borderColor: chartPal.tooltipBorder,
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ` ${ctx.raw} kiriman`
                        }
                    }
                }
            }
        });
    }

    // Chart 4: Carbon Emission by Mode (Theme-Harmonized Sky, Pink, Violet Slim Bars)
    const initialCo2 = computeCo2ByMode(window.CARGOTRACE_SHIPMENTS);
    updateCo2Pills(initialCo2);
    const carbonCanvas = document.getElementById('carbonChart');
    if (carbonCanvas) {
        window.carbonChartInstance = new Chart(carbonCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Laut (16g/t.km)', 'Udara (500g/t.km)', 'Darat (95g/t.km)'],
                datasets: [{
                    label: 'Total Emisi (kg CO2)',
                    data: [initialCo2.SEA, initialCo2.AIR, initialCo2.TRUCK],
                    backgroundColor: ['#38BDF8', '#F472B6', '#A78BFA'],
                    borderRadius: 10,
                    borderSkipped: false,
                    maxBarThickness: 44
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: chartPal.tick, font: { family: 'IBM Plex Sans', size: 11 } },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: chartPal.mutedTick,
                            font: { family: 'IBM Plex Mono', size: 10 },
                            callback: v => Number(v).toLocaleString('id-ID') + ' kg'
                        },
                        grid: { color: chartPal.grid }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: chartPal.tooltipBg,
                        borderColor: chartPal.tooltipBorder,
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ` ${Number(ctx.raw).toLocaleString('id-ID')} kg CO2`
                        }
                    }
                }
            }
        });
    }

    function applyThemeToCharts() {
        const p = getChartPalette();
        [window.destChartInstance, window.severityChartInstance, window.carbonChartInstance].forEach(ch => {
            if (!ch) return;
            if (ch.options.scales?.x?.ticks) ch.options.scales.x.ticks.color = p.tick;
            if (ch.options.scales?.x?.grid) ch.options.scales.x.grid.color = p.grid;
            if (ch.options.scales?.y?.ticks) ch.options.scales.y.ticks.color = p.mutedTick;
            if (ch.options.scales?.y?.grid) ch.options.scales.y.grid.color = p.grid;
            ch.update('none');
        });
    }
    window.addEventListener('cargotrace:theme-changed', applyThemeToCharts);

    function syncChartsWithData(modeFilter = 'ALL') {
        const activeItems = modeFilter === 'ALL'
            ? window.CARGOTRACE_SHIPMENTS
            : window.CARGOTRACE_SHIPMENTS.filter(s => (s.mode || 'SEA').toUpperCase() === modeFilter);

        const sev = computeSeverityCounts(activeItems);
        updateSeverityPills(sev);
        if (window.severityChartInstance) {
            window.severityChartInstance.data.datasets[0].data = [sev.ON_TIME, sev.LOW, sev.MEDIUM, sev.HIGH];
            window.severityChartInstance.update();
        }

        const co2 = computeCo2ByMode(activeItems);
        updateCo2Pills(co2);
        if (window.carbonChartInstance) {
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
    function unwrapAntimeridian(pts) {
        if (!Array.isArray(pts) || pts.length < 2) return pts;
        const out = [[Number(pts[0][0]), Number(pts[0][1])]];
        for (let i = 1; i < pts.length; i++) {
            const lat = Number(pts[i][0]);
            let lon = Number(pts[i][1]);
            const prevLon = out[i - 1][1];
            while (lon - prevLon > 180) lon -= 360;
            while (lon - prevLon < -180) lon += 360;
            out.push([lat, lon]);
        }
        return out;
    }

    function dashRouteOf(s) {
        if (Array.isArray(s.route_pts) && s.route_pts.length >= 2) {
            return unwrapAntimeridian(s.route_pts);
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
            inertia: true,
            inertiaDeceleration: 2400,
            scrollWheelZoom: true,
            touchZoom: true,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true,
            worldCopyJump: true,
            zoomControl: false,
            attributionControl: true
        });
        el.style.cursor = 'grab';
        el.style.touchAction = 'none';
        dashMap.dragging.enable();
        dashMap.touchZoom.enable();
        dashMap.doubleClickZoom.enable();
        dashMap.scrollWheelZoom.enable();
        dashMap.on('dragstart', () => {
            el.style.cursor = 'grabbing';
            if (dashState.follow) {
                dashState.follow = false;
                const btn = document.getElementById('dash-btn-follow');
                if (btn) btn.classList.remove('text-accentGold');
            }
        });
        dashMap.on('dragend', () => { el.style.cursor = 'grab'; });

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
        const darkCarto = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            subdomains: 'abcd',
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        });
        let darkTileFallbackDone = false;
        darkCarto.on('tileerror', () => {
            if (!darkTileFallbackDone && dashMap && dashMap.hasLayer(darkCarto)) {
                darkTileFallbackDone = true;
                dashMap.removeLayer(darkCarto);
                osmStreet.addTo(dashMap);
            }
        });

        const isLightTheme = document.documentElement.classList.contains('light');
        if (isLightTheme) {
            osmStreet.addTo(dashMap);
        } else {
            darkCarto.addTo(dashMap);
        }

        window.addEventListener('cargotrace:theme-changed', () => {
            if (!dashMap) return;
            const toLight = document.documentElement.classList.contains('light');
            if (toLight) {
                if (dashMap.hasLayer(darkCarto)) dashMap.removeLayer(darkCarto);
                if (!dashMap.hasLayer(osmStreet)) osmStreet.addTo(dashMap);
            } else {
                if (dashMap.hasLayer(osmStreet)) dashMap.removeLayer(osmStreet);
                if (!dashMap.hasLayer(darkCarto)) darkCarto.addTo(dashMap);
            }
        });

        dashMap.on('click', () => {
            dashState.sel = null;
            dashState.items.forEach(x => {
                x.layerDone?.setStyle({ weight: 3, opacity: 0.92 });
                x.layerRest?.setStyle({ weight: 2.2, opacity: 0.82 });
            });
        });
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
                    draggable: true,
                    autoPan: true,
                    icon: L.divIcon({
                        className: '',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                        html: `<div class="dash-mk" style="width:32px;height:32px;display:grid;place-items:center;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.8));cursor:grab;">
                            <div class="dash-rot" style="transform:rotate(0deg);width:28px;height:28px;">
                                ${s.mode === 'AIR' ? PLANE_ICON_SVG : (s.mode === 'TRUCK' ? TRUCK_ICON_SVG : SHIP_ICON_SVG)}
                            </div>
                        </div>`
                    }),
                    zIndexOffset: 500
                });
                if (window.dashVehicleCluster) window.dashVehicleCluster.addLayer(s.marker);
                else s.marker.addTo(dashMap);

                s.marker.on('dragstart', () => {
                    s.isCustomDragged = true;
                });
                s.marker.on('drag', (ev) => {
                    const pos = ev.target.getLatLng();
                    const originPt = s.pts[0] || [pos.lat, pos.lng];
                    const destPt = s.pts[s.pts.length - 1] || [pos.lat, pos.lng];
                    if (s.layerDone) s.layerDone.setLatLngs([originPt, [pos.lat, pos.lng]]);
                    if (s.layerRest) s.layerRest.setLatLngs([[pos.lat, pos.lng], destPt]);
                });
                s.marker.on('dragend', (ev) => {
                    const pos = ev.target.getLatLng();
                    const originPt = s.pts[0] || [pos.lat, pos.lng];
                    const destPt = s.pts[s.pts.length - 1] || [pos.lat, pos.lng];
                    s.route_pts = [originPt, [pos.lat, pos.lng], destPt];
                    s.pts = s.route_pts;
                    s.cum = dashMetrics(s.pts);
                    if (s.layerDone) s.layerDone.setLatLngs([originPt, [pos.lat, pos.lng]]);
                    if (s.layerRest) s.layerRest.setLatLngs([[pos.lat, pos.lng], destPt]);
                    s.marker.bindTooltip(`<b>${s.ref}</b> (Titik diubah manual)<br>Lat: ${pos.lat.toFixed(2)}, Lng: ${pos.lng.toFixed(2)}`, { direction: 'top', offset: [0, -12] }).openTooltip();
                });

                s.marker.bindTooltip(vehicleTooltip, { direction: 'top', offset: [0, -12] });
                s.marker.bindPopup(vehicleTooltip + `<a href="${s.detail_url}" style="display:inline-block;margin-top:4px;color:#38BDF8;font-weight:700;text-decoration:underline">Detail Pengiriman &rarr;</a>`);
                s.marker.on('click', () => dashSelectShipment(s.ref));

                dashState.items.push(s);
            });
            dashUpdateVessels();
            setDashFilter(dashState.filter || 'ALL');
        }
        window.rebuildDashMapItems = rebuildDashMapItems;
        rebuildDashMapItems();

        // Sync exact SEA/AIR/TRUCK routes from /api/map/shipments so Dashboard, 2D Map, and 3D Globe share one route source
        async function syncDashRoutesFromApi() {
            try {
                const res = await fetch('/api/map/shipments', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const geo = await res.json();
                const routeByRef = {};
                (geo.features || []).forEach(f => {
                    if (f.geometry?.type === 'LineString' && f.properties?.reference && Array.isArray(f.geometry.coordinates)) {
                        routeByRef[f.properties.reference] = f.geometry.coordinates.map(c => [Number(c[1]), Number(c[0])]);
                    }
                });
                let updated = false;
                (window.CARGOTRACE_SHIPMENTS || []).forEach(s => {
                    if (routeByRef[s.ref] && routeByRef[s.ref].length >= 2) {
                        s.route_pts = routeByRef[s.ref];
                        updated = true;
                    }
                });
                if (updated) rebuildDashMapItems();
            } catch (e) {}
        }
        syncDashRoutesFromApi();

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
            const placed = [];
            for (const [code, p] of Object.entries(DASH_PORTS)) {
                if (!dashState.wxOn) break;
                const lat = p[3], lon = p[4];
                if (placed.some(pt => Math.abs(pt[0] - lat) < 3.2 && Math.abs(pt[1] - lon) < 3.8)) {
                    continue;
                }
                placed.push([lat, lon]);
                try {
                    const r = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m`);
                    if (r.ok) {
                        const j = await r.json();
                        const wm = L.marker([lat, lon], {
                            interactive: false,
                            icon: L.divIcon({
                                className: '',
                                html: `<div style="transform:translate(8px,-16px);display:inline-flex;align-items:center;gap:3px;background:linear-gradient(135deg,rgba(255,255,255,0.96),rgba(252,231,243,0.96));color:#27324A;border:1.5px solid #ec4899;border-radius:999px;padding:2px 7px;font-size:10px;font-family:'IBM Plex Mono',monospace;white-space:nowrap;font-weight:700;box-shadow:0 3px 10px rgba(59,130,246,0.22);"><span>☀️</span><span>${Math.round(j.current.temperature_2m)}&deg;C</span></div>`,
                                iconSize: null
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
            if (s.isCustomDragged) return;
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
            if (s.isCustomDragged) return;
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
            const isSel = x === s;
            x.layerDone?.setStyle({ weight: isSel ? 4.5 : 1.5, opacity: isSel ? 1 : 0.14 });
            x.layerRest?.setStyle({ weight: isSel ? 3.5 : 1.2, opacity: isSel ? 0.95 : 0.14 });
            if (isSel) {
                x.layerDone?.bringToFront();
                x.layerRest?.bringToFront();
            }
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
