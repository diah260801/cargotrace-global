@extends('layouts.app')

@section('title', 'Book New Export Shipment')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="border-b border-theme pb-4">
        <h1 class="text-2xl font-bold heading-font text-white flex items-center gap-2">
            <span>Book Indonesian Export Shipment</span>
            <span class="text-xs px-2.5 py-1 rounded bg-brandBlue/20 text-brandBlue font-mono">PEB Export</span>
        </h1>
        <p class="text-xs text-gray-400 mt-1">
            Create an official export visibility record from Indonesian maritime ports or international airports.
        </p>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="bg-surface border border-theme rounded-2xl p-6 space-y-5 shadow-lg">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Origin Port (Indonesia) -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Origin Port (Indonesia) *</label>
                <select name="origin_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($origins as $orig)
                    <option value="{{ $orig->id }}">{{ $orig->name }} ({{ $orig->city }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Destination Port (Foreign) -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Destination Port (International) *</label>
                <select name="destination_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}">{{ $dest->name }} ({{ $dest->country_name }}) - {{ $dest->currency }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Carrier -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Carrier & Transport Mode *</label>
                <select name="carrier_id" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
                    @foreach($carriers as $car)
                    <option value="{{ $car->id }}">{{ $car->name }} ({{ $car->code }} - {{ $car->mode }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Cargo Type / Commodity -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Export Commodity / Cargo *</label>
                <input type="text" name="cargo_type" placeholder="e.g. Arabica Gayo Coffee, Jepara Teak Furniture" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
            </div>

            <!-- Weight -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Gross Weight (kg) *</label>
                <input type="number" step="0.1" name="weight_kg" value="15000" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
            </div>

            <!-- Volume -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Measurement Volume (m³) *</label>
                <input type="number" step="0.1" name="volume_m3" value="32.5" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
            </div>

            <!-- Expected Departure -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Expected Departure Date *</label>
                <input type="datetime-local" name="expected_departure" value="{{ now()->addDays(2)->format('Y-m-d\TH:i') }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
            </div>

            <!-- Expected Arrival -->
            <div>
                <label class="block text-xs font-mono uppercase text-gray-400 mb-1">Expected Arrival Date (ETA) *</label>
                <input type="datetime-local" name="expected_arrival" value="{{ now()->addDays(18)->format('Y-m-d\TH:i') }}" required class="w-full px-3 py-2.5 rounded-lg bg-darkBg border border-theme text-xs text-white focus:outline-none focus:border-brandBlue">
            </div>
        </div>

        <!-- Initial Item Details -->
        <div class="border-t border-theme pt-4 space-y-3">
            <h3 class="text-xs font-bold font-mono uppercase text-accentGold">Initial Export Consignment Packing Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-[10px] text-gray-400 mb-1">Commercial Item Description</label>
                    <input type="text" name="item_description" placeholder="e.g. Single Origin Raw Green Beans in Jute Bags" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">HS Code</label>
                    <input type="text" name="hs_code" placeholder="0901.11.10" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] text-gray-400 mb-1">Declared Value (USD)</label>
                    <input type="number" step="0.01" name="unit_value" value="28500" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-theme">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 rounded-lg bg-darkBg border border-theme text-gray-300 text-xs hover:text-white transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow-lg transition">
                Confirm & Create Booking
            </button>
        </div>
    </form>

</div>
@endsection
