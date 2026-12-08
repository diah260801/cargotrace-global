@extends('layouts.app')

@section('title', 'Buat Pengiriman Ekspor Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="border-b border-theme pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white flex items-center gap-2">
                <span>Buat Pengiriman Ekspor Baru</span>
                <span class="text-xs px-2.5 py-1 rounded bg-brandBlue/20 text-brandBlue font-mono">PEB Export</span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Nomor referensi otomatis (format CT/EXP) akan dibuat oleh sistem setelah pengiriman disimpan.
            </p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Daftar</a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="bg-surface border border-theme rounded-2xl p-6 space-y-5 shadow-lg">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Pelabuhan / Bandara Asal (Indonesia) *</label>
                <select name="origin_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($origins as $orig)
                    <option value="{{ $orig->id }}" {{ old('origin_id') == $orig->id ? 'selected' : '' }}>{{ $orig->name }} ({{ $orig->city }})</option>
                    @endforeach
                </select>
                @error('origin_id')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Pelabuhan / Bandara Tujuan *</label>
                <select name="destination_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ old('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->name }} ({{ $dest->country_name }}) - {{ $dest->currency }}</option>
                    @endforeach
                </select>
                @error('destination_id')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Moda Transportasi &amp; Pengangkut *</label>
                <select name="carrier_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($carriers as $car)
                    <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>{{ $car->name }} ({{ $car->code }} - {{ $car->mode }})</option>
                    @endforeach
                </select>
                @error('carrier_id')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Komoditas Ekspor *</label>
                <input type="text" name="cargo_type" value="{{ old('cargo_type') }}" placeholder="Contoh: Kopi Arabika Gayo, Furnitur Jati" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('cargo_type')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Berat Kotor (kg) *</label>
                <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', 15000) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('weight_kg')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Volume Muatan (m³) *</label>
                <input type="number" step="0.1" name="volume_m3" value="{{ old('volume_m3', 32.5) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('volume_m3')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Tanggal Perkiraan Berangkat *</label>
                <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->addDays(2)->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('expected_departure')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Tanggal Perkiraan Tiba (ETA) *</label>
                <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(18)->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('expected_arrival')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="border-t border-theme pt-4 space-y-3">
            <h3 class="text-xs font-bold font-mono uppercase text-accentGold">Detail Barang &amp; Kemasan Awal</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-[10px] text-gray-400 mb-1">Deskripsi Barang</label>
                    <input type="text" name="item_description" value="{{ old('item_description') }}" placeholder="Contoh: Biji Kopi Gayo Karung Goni" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Kode HS</label>
                    <input type="text" name="hs_code" value="{{ old('hs_code') }}" placeholder="0901.11.10" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Nilai Barang (USD)</label>
                    <input type="number" step="0.01" name="unit_value" value="{{ old('unit_value', 28500) }}" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-theme">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 rounded-lg bg-darkBg border border-theme text-gray-300 text-xs hover:text-white transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow-lg transition">
                Konfirmasi &amp; Buat Pengiriman
            </button>
        </div>
    </form>

</div>
@endsection
