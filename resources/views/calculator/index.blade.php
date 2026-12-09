@extends('layouts.app')

@section('title', 'Global Orders & Freight Calculator')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="border-b border-theme pb-4">
        <h1 class="text-2xl font-bold heading-font text-white flex items-center gap-2">
            <span>{{ __('ui.calculator') }}</span>
            <span class="text-xs px-2.5 py-1 rounded bg-accentGold/20 text-accentGold mono-font font-bold">
                Incoterms 2020 + ESG CO2
            </span>
        </h1>
        <p class="text-xs text-gray-400 mt-1">
            Simulate total landed costs, customs duty, marine insurance, and compare Maritime vs Aviation vs Multimodal emissions.
        </p>
    </div>

    <!-- Interactive Calculator Form -->
    <form method="GET" action="{{ route('calculator.index') }}" class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <!-- Origin Port -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Origin Port (Indonesia)</label>
                <select name="origin_id" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                    @foreach($origins as $orig)
                    <option value="{{ $orig->id }}" {{ $origin->id == $orig->id ? 'selected' : '' }}>{{ $orig->city }} ({{ $orig->code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Destination Port -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Destination Port</label>
                <select name="destination_id" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                    @foreach($destinations as $dst)
                    <option value="{{ $dst->id }}" {{ $dest->id == $dst->id ? 'selected' : '' }}>{{ $dst->city }} ({{ $dst->country_code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Cargo Value USD -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Cargo Value (USD)</label>
                <input type="number" name="cargo_value" value="{{ $cargoValueUsd }}" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
            </div>

            <!-- Cargo Weight (kg) -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Gross Weight (kg)</label>
                <input type="number" name="weight_kg" value="{{ $weightKg }}" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
            </div>

            <!-- Incoterm -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Incoterm</label>
                <select name="incoterm" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                    @foreach(['CIF', 'FOB', 'EXW', 'DDP'] as $term)
                    <option value="{{ $term }}" {{ $incoterm === $term ? 'selected' : '' }}>{{ $term }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Mata Uang Negara -->
            <div>
                <label class="block text-[10px] font-mono uppercase text-gray-400 mb-1">Mata Uang ({{ $dest?->country_code ?? 'USD' }})</label>
                <select name="currency" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-xs text-white">
                    @foreach($currencies as $code => $meta)
                    <option value="{{ $code }}" {{ $currency === $code ? 'selected' : '' }}>{{ $code }} &mdash; {{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2">
            <div class="text-xs text-gray-400 font-mono">
                Great Circle Distance: <span class="text-white font-bold">{{ number_format($distanceKm) }} km</span> &bull; Estimated Customs Tariff: <span class="text-accentGold font-bold">{{ $customsDutyPct }}%</span>
            </div>
            <button type="submit" class="px-5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold text-xs hover:brightness-110 shadow transition">
                Recalculate Landed Cost
            </button>
        </div>
    </form>

    <!-- Compare Transport Modes Table (Termurah / Tercepat / Terhijau) -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="border-b border-theme pb-2 flex items-center justify-between">
            <h3 class="text-base font-bold text-white font-mono uppercase flex items-center gap-2">
                <span>Multi-Modal Trade Comparison</span>
                <span class="text-xs text-gray-400 font-normal">(Decision Optimization Matrix)</span>
            </h3>
            <span class="text-xs text-accentGold font-mono">Incoterm: {{ $incoterm }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 pt-2">
            @foreach($comparison as $key => $mode)
            <div class="bg-darkBg/70 border border-theme rounded-xl p-5 space-y-4 flex flex-col justify-between hover:border-brandBlue transition">
                <div class="space-y-3">
                    <!-- Badge Tag -->
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] mono-font border font-bold whitespace-nowrap {{ $mode['tag_class'] }}">
                            {{ $mode['tag'] }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] mono-font font-bold bg-[#1e1b3a] border border-theme text-emerald-400 whitespace-nowrap">
                            ESG: {{ $mode['green_grade'] }}
                        </span>
                    </div>

                    <div>
                        <h4 class="text-lg font-bold text-white">{{ $mode['name'] }}</h4>
                        <div class="text-xs text-gray-400">{{ $mode['carrier'] }}</div>
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="p-3.5 rounded-lg bg-[#1e1b3a] border border-theme space-y-2 text-xs">
                        <div class="flex justify-between text-slate-200">
                            <span>Base Freight Charge:</span>
                            <span class="font-mono font-semibold text-white">${{ number_format($mode['freight_only_usd'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-200">
                            <span>Marine Insurance (0.35%):</span>
                            <span class="font-mono font-semibold text-white">${{ number_format($insuranceUsd, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-200">
                            <span>Estimated Duty ({{ $customsDutyPct }}%):</span>
                            <span class="font-mono font-semibold text-white">${{ number_format($customsDutyUsd, 2) }}</span>
                        </div>
                        <div class="pt-2 border-t border-theme flex justify-between items-start">
                            <span class="font-bold text-white">Estimated Total:</span>
                            <div class="text-right">
                                <span class="text-lg font-bold font-mono text-sky-400 block">${{ number_format($mode['cost_usd'], 2) }}</span>
                                @if($currency !== 'USD')
                                <span class="text-xs font-mono font-semibold text-pink-400 block">
                                    {{ $currencyMeta['symbol'] }}{{ number_format($mode['cost_usd'] * $currencyMeta['rate'], in_array($currency, ['IDR', 'JPY', 'KRW']) ? 0 : 2) }} {{ $currency }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Transit Time & Emissions -->
                    <div class="grid grid-cols-2 gap-2 text-xs font-mono">
                        <div class="p-2.5 rounded bg-[#1e1b3a] border border-theme text-center">
                            <span class="text-[10px] text-slate-200 block">Transit Time</span>
                            <span class="text-sm font-bold text-white">~{{ $mode['duration_days'] }} Days</span>
                        </div>
                        <div class="p-2.5 rounded bg-[#1e1b3a] border border-theme text-center">
                            <span class="text-[10px] text-slate-200 block">Carbon Footprint</span>
                            <span class="text-sm font-bold text-emerald-400">{{ number_format($mode['co2_kg']) }} kg</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('shipments.create') }}" class="w-full py-2.5 rounded-lg bg-blue-500 hover:bg-blue-400 text-white text-center font-bold text-xs transition">
                    Book with this Mode &rarr;
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Perbandingan Mata Uang Antar Negara (Contoh: Rp 18.300 di Indonesia vs Luar Negeri) -->
    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-4">
        <div class="border-b border-theme pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-white font-mono uppercase">Perbandingan Nilai Mata Uang Antar Negara</h3>
                <p class="text-xs text-gray-400">Masukkan nominal Rupiah (contoh: 18.300) untuk melihat perbandingannya di berbagai negara tujuan.</p>
            </div>
            <div class="flex items-center gap-2">
                <label for="idr-compare-input" class="text-xs font-mono text-pink-300">Nominal IDR (Rp):</label>
                <input id="idr-compare-input" type="number" value="18300" min="0" step="100"
                    class="w-36 px-3 py-1.5 rounded-lg bg-darkBg border border-theme text-xs text-white font-mono focus:outline-none focus:border-pink-400">
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3" id="currency-compare-grid">
            @foreach($currencies as $code => $meta)
            @if($code !== 'IDR')
            <div class="p-3 rounded-xl bg-darkBg/70 border border-theme space-y-1">
                <div class="flex items-center justify-between text-[11px] font-mono">
                    <span class="font-bold text-sky-300">{{ $code }}</span>
                    <span class="text-gray-400">{{ $meta['symbol'] }}</span>
                </div>
                <div class="text-sm font-bold font-mono text-pink-300" data-cur-code="{{ $code }}" data-cur-rate="{{ $meta['rate'] }}" data-cur-sym="{{ $meta['symbol'] }}">
                    -
                </div>
                <div class="text-[10px] text-gray-400 truncate">{{ $meta['label'] }}</div>
            </div>
            @endif
            @endforeach
        </div>
    </div>

</div>

<script>
    (function () {
        const input = document.getElementById('idr-compare-input');
        const cells = document.querySelectorAll('[data-cur-code]');
        const idrRate = {{ $currencies['IDR']['rate'] ?? 15850 }};

        function updateCompare() {
            const idr = parseFloat(input?.value || '0') || 0;
            const usd = idr / idrRate;
            cells.forEach(el => {
                const code = el.getAttribute('data-cur-code');
                const rate = parseFloat(el.getAttribute('data-cur-rate') || '1');
                const sym = el.getAttribute('data-cur-sym') || '';
                const val = usd * rate;
                const decimals = (code === 'JPY' || code === 'KRW') ? 0 : (val < 1 ? 4 : 2);
                el.textContent = sym + val.toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            });
        }
        if (input) {
            input.addEventListener('input', updateCompare);
            updateCompare();
        }
    })();
</script>
@endsection
