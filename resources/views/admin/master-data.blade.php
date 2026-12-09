@extends('layouts.app')

@section('title', 'Master Data Carrier & Lokasi')

@section('content')
<div class="space-y-6">
    <div class="border-b border-theme pb-4">
        <h1 class="text-2xl font-bold heading-font text-white">Kelola Carrier &amp; Lokasi</h1>
        <p class="text-xs text-gray-400 mt-1">Manajemen data master operator logistik (laut, udara, darat) serta pelabuhan/bandara asal dan tujuan.</p>
    </div>

    @if(session('success'))
    <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Carriers -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <h2 class="text-base font-bold text-white border-b border-theme pb-2">Daftar Carrier ({{ $carriers->count() }})</h2>
            <form action="{{ route('admin.carriers.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                @csrf
                <input type="text" name="code" placeholder="Kode (cth: NSL)" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="name" placeholder="Nama Carrier" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <select name="mode" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                    <option value="SEA">SEA (Laut)</option>
                    <option value="AIR">AIR (Udara)</option>
                    <option value="TRUCK">TRUCK (Darat)</option>
                    <option value="MULTIMODAL">MULTIMODAL</option>
                </select>
                <input type="text" name="contact" placeholder="Kontak / Email" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <button type="submit" class="sm:col-span-2 py-2 rounded-lg bg-brandBlue text-white font-bold hover:brightness-110 transition">+ Tambah Carrier</button>
            </form>

            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[10px] font-mono uppercase text-gray-400 border-b border-theme">
                        <tr><th class="py-2 pr-2">Kode</th><th class="py-2 pr-2">Nama</th><th class="py-2">Moda</th></tr>
                    </thead>
                    <tbody class="divide-y divide-theme/40">
                        @foreach($carriers as $c)
                        <tr>
                            <td class="py-2 pr-2 font-mono font-bold text-brandBlue">{{ $c->code }}</td>
                            <td class="py-2 pr-2 text-white">{{ $c->name }}</td>
                            <td class="py-2 font-mono">{{ $c->mode }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Locations -->
        <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
            <h2 class="text-base font-bold text-white border-b border-theme pb-2">Daftar Lokasi &amp; Pelabuhan ({{ $locations->count() }})</h2>
            <form action="{{ route('admin.locations.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                @csrf
                <input type="text" name="code" placeholder="Kode (cth: IDBDG)" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="name" placeholder="Nama Pelabuhan / Hub" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="city" placeholder="Kota" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="country_code" placeholder="Kode Negara (ID, NL)" maxlength="2" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="country_name" placeholder="Nama Negara" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="text" name="currency" placeholder="Mata Uang (IDR, EUR)" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="number" step="any" name="latitude" placeholder="Latitude (cth: -6.10)" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <input type="number" step="any" name="longitude" placeholder="Longitude (cth: 106.88)" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <label class="sm:col-span-2 inline-flex items-center gap-2 text-gray-300">
                    <input type="checkbox" name="is_origin" value="1"> Lokasi Asal (Indonesia)
                </label>
                <button type="submit" class="sm:col-span-2 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-pink-500 text-white font-bold hover:opacity-90 transition">+ Tambah Lokasi</button>
            </form>

            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[10px] font-mono uppercase text-gray-400 border-b border-theme">
                        <tr><th class="py-2 pr-2">Kode</th><th class="py-2 pr-2">Kota &amp; Negara</th><th class="py-2">Koordinat</th></tr>
                    </thead>
                    <tbody class="divide-y divide-theme/40">
                        @foreach($locations as $loc)
                        <tr>
                            <td class="py-2 pr-2 font-mono font-bold text-brandBlue">{{ $loc->code }}</td>
                            <td class="py-2 pr-2 text-white">{{ $loc->city }}, {{ $loc->country_code }}</td>
                            <td class="py-2 font-mono text-gray-400">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
