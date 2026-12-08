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
                Nomor resi unik (CT/EXP) akan dibuat otomatis dan terhubung ke tracking serta akun Customer terkait.
            </p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-mono text-brandBlue hover:underline">&larr; Kembali ke Daftar</a>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-xs text-rose-200 space-y-1">
        <div class="font-bold">Gagal menyimpan pengiriman. Periksa kolom berikut:</div>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('shipments.store') }}" class="bg-surface border border-theme rounded-2xl p-6 space-y-5 shadow-lg" onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.textContent = 'Menyimpan Pengiriman...';">
        @csrf

        @if(auth()->user()->isStaff())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-4 border-b border-theme">
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Customer / Eksportir Terkait *</label>
                <select name="customer_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $cust)
                    <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                        {{ $cust->name }} {{ $cust->company_name ? '(' . $cust->company_name . ')' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('customer_id')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Hubungkan ke Pesanan (Opsional)</label>
                <select name="order_id" class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    <option value="">-- Pengiriman Mandiri (Tanpa Order) --</option>
                    @foreach($orders as $ord)
                    <option value="{{ $ord->id }}" {{ old('order_id') == $ord->id ? 'selected' : '' }}>
                        {{ $ord->order_number }} - {{ $ord->user?->name }} ({{ $ord->destination_country }})
                    </option>
                    @endforeach
                </select>
                @error('order_id')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        @endif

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
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Status Awal Pengiriman *</label>
                <select name="initial_status" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    <option value="CREATED" {{ old('initial_status') === 'CREATED' ? 'selected' : '' }}>CREATED (Baru Dibuat / Persiapan)</option>
                    <option value="BOOKED" {{ old('initial_status') === 'BOOKED' ? 'selected' : '' }}>BOOKED (Jadwal Pengangkut Dikonfirmasi)</option>
                </select>
                @error('initial_status')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Ringkasan Komoditas / Barang Ekspor *</label>
                <input type="text" name="cargo_type" value="{{ old('cargo_type') }}" placeholder="Contoh: Kopi Arabika Gayo, Furnitur Jati" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('cargo_type')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Berat Kotor (kg) *</label>
                <input type="number" step="0.1" min="1" name="weight_kg" value="{{ old('weight_kg', 15000) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                @error('weight_kg')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Volume Muatan (m³) *</label>
                <input type="number" step="0.1" min="0.1" name="volume_m3" value="{{ old('volume_m3', 32.5) }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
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
            <h3 class="text-xs font-bold font-mono uppercase text-accentGold">Detail Barang &amp; Kemasan Awal (Opsional)</h3>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-[10px] text-gray-400 mb-1">Deskripsi Barang</label>
                    <input type="text" name="item_description" value="{{ old('item_description') }}" placeholder="Contoh: Biji Kopi Gayo Karung Goni" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Jumlah &amp; Satuan</label>
                    <div class="flex gap-1">
                        <input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" class="w-16 px-2 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                        <input type="text" name="unit" value="{{ old('unit', 'pkg') }}" class="w-16 px-2 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Kode HS</label>
                    <input type="text" name="hs_code" value="{{ old('hs_code') }}" placeholder="0901.11.10" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Nilai Barang (USD)</label>
                    <input type="number" step="0.01" min="0" name="unit_value" value="{{ old('unit_value', 28500) }}" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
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
