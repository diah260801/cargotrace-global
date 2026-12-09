<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\CarbonFootprintService;
use Illuminate\Http\Request;

class CalculatorWebController extends Controller
{
    public const COUNTRY_CURRENCIES = [
        'ID' => 'IDR', 'US' => 'USD', 'NL' => 'EUR', 'DE' => 'EUR', 'FR' => 'EUR',
        'GB' => 'GBP', 'JP' => 'JPY', 'SG' => 'SGD', 'AU' => 'AUD', 'AE' => 'AED',
        'CN' => 'CNY', 'MY' => 'MYR', 'IN' => 'INR', 'SA' => 'SAR', 'KR' => 'KRW',
        'BR' => 'BRL',
    ];

    public const CURRENCY_RATES = [
        'USD' => ['symbol' => '$', 'rate' => 1.0, 'label' => 'US Dollar (USD)'],
        'IDR' => ['symbol' => 'Rp ', 'rate' => 15850.0, 'label' => 'Rupiah Indonesia (IDR)'],
        'EUR' => ['symbol' => '€', 'rate' => 0.92, 'label' => 'Euro (EUR)'],
        'GBP' => ['symbol' => '£', 'rate' => 0.79, 'label' => 'British Pound (GBP)'],
        'JPY' => ['symbol' => '¥', 'rate' => 154.0, 'label' => 'Japanese Yen (JPY)'],
        'SGD' => ['symbol' => 'S$', 'rate' => 1.34, 'label' => 'Singapore Dollar (SGD)'],
        'AUD' => ['symbol' => 'A$', 'rate' => 1.53, 'label' => 'Australian Dollar (AUD)'],
        'AED' => ['symbol' => 'AED ', 'rate' => 3.67, 'label' => 'UAE Dirham (AED)'],
        'CNY' => ['symbol' => '¥', 'rate' => 7.24, 'label' => 'Chinese Yuan (CNY)'],
        'MYR' => ['symbol' => 'RM ', 'rate' => 4.45, 'label' => 'Malaysian Ringgit (MYR)'],
        'INR' => ['symbol' => '₹', 'rate' => 84.5, 'label' => 'Indian Rupee (INR)'],
        'SAR' => ['symbol' => 'SAR ', 'rate' => 3.75, 'label' => 'Saudi Riyal (SAR)'],
        'KRW' => ['symbol' => '₩', 'rate' => 1395.0, 'label' => 'South Korean Won (KRW)'],
        'BRL' => ['symbol' => 'R$ ', 'rate' => 5.80, 'label' => 'Brazilian Real (BRL)'],
    ];

    public function __construct(protected CarbonFootprintService $carbonService) {}

    public function index(Request $request)
    {
        $origins = Location::where('is_origin', true)->get();
        $destinations = Location::where('is_origin', false)->get();

        $originId = $request->input('origin_id', $origins->first()?->id);
        $destId = $request->input('destination_id', $destinations->first()?->id);
        $cargoValueUsd = (float) $request->input('cargo_value', 25000);
        $weightKg = (float) $request->input('weight_kg', 12000);
        $incoterm = $request->input('incoterm', 'CIF');

        $origin = Location::find($originId) ?? $origins->first();
        $dest = Location::find($destId) ?? $destinations->first();

        $distanceKm = 4200.0;
        if ($origin && $dest) {
            $distanceKm = $this->carbonService->calculateDistanceKm(
                $origin->latitude,
                $origin->longitude,
                $dest->latitude,
                $dest->longitude
            );
        }

        // Mode comparison calculation
        // 1. SEA FREIGHT
        $seaFreightRate = 0.08 * $distanceKm * ($weightKg / 1000.0);
        $seaDurationDays = max(5, round($distanceKm / (18 * 24 * 1.852))); // avg 18 knots
        $seaCarbon = $this->carbonService->calculateEmissions('SEA', $weightKg, $distanceKm);

        // 2. AIR FREIGHT
        $airFreightRate = 1.85 * ($distanceKm / 1000.0) * $weightKg;
        $airDurationDays = max(1, round($distanceKm / (850 * 24))); // avg 850 km/h flight
        $airCarbon = $this->carbonService->calculateEmissions('AIR', $weightKg, $distanceKm);

        // 3. MULTIMODAL
        $multiFreightRate = $seaFreightRate * 1.35;
        $multiDurationDays = round($seaDurationDays * 0.75);
        $multiCarbon = $this->carbonService->calculateEmissions('MULTIMODAL', $weightKg, $distanceKm);

        // Customs and insurance simulation
        $customsDutyPct = $dest?->customs_duty_rate ?? 4.0;
        $customsDutyUsd = $cargoValueUsd * ($customsDutyPct / 100.0);
        $insuranceUsd = $cargoValueUsd * 0.0035; // 0.35% maritime cargo insurance

        $comparison = [
            'sea' => [
                'name' => 'Maritime Ocean Freight',
                'carrier' => 'Nusantara Lines / Oceanic Arrow',
                'cost_usd' => round($seaFreightRate + $insuranceUsd + $customsDutyUsd, 2),
                'freight_only_usd' => round($seaFreightRate, 2),
                'duration_days' => $seaDurationDays,
                'co2_kg' => $seaCarbon['total_co2_kg'],
                'tag' => 'Termurah (Most Cost-Effective)',
                'tag_class' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                'green_grade' => $seaCarbon['green_rating'],
            ],
            'air' => [
                'name' => 'Express Air Freight',
                'carrier' => 'SkyBridge Cargo Airlines',
                'cost_usd' => round($airFreightRate + $insuranceUsd + $customsDutyUsd, 2),
                'freight_only_usd' => round($airFreightRate, 2),
                'duration_days' => $airDurationDays,
                'co2_kg' => $airCarbon['total_co2_kg'],
                'tag' => 'Tercepat (Expedited Express)',
                'tag_class' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                'green_grade' => $airCarbon['green_rating'],
            ],
            'multimodal' => [
                'name' => 'Multimodal Sea + Feeder Air',
                'carrier' => 'Atlas Freight Solutions',
                'cost_usd' => round($multiFreightRate + $insuranceUsd + $customsDutyUsd, 2),
                'freight_only_usd' => round($multiFreightRate, 2),
                'duration_days' => $multiDurationDays,
                'co2_kg' => $multiCarbon['total_co2_kg'],
                'tag' => 'Terhijau & Seimbang (Balanced Transit)',
                'tag_class' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                'green_grade' => $multiCarbon['green_rating'],
            ],
        ];

        $destCountryCode = strtoupper($dest?->country_code ?? 'US');
        $defaultCurrency = self::COUNTRY_CURRENCIES[$destCountryCode] ?? 'USD';
        $currency = strtoupper($request->input('currency', $defaultCurrency));
        if (!isset(self::CURRENCY_RATES[$currency])) {
            $currency = 'USD';
        }
        $currencyMeta = self::CURRENCY_RATES[$currency];
        $currencies = self::CURRENCY_RATES;

        return view('calculator.index', compact(
            'origins',
            'destinations',
            'origin',
            'dest',
            'distanceKm',
            'cargoValueUsd',
            'weightKg',
            'incoterm',
            'customsDutyPct',
            'customsDutyUsd',
            'insuranceUsd',
            'comparison',
            'currency',
            'currencyMeta',
            'currencies'
        ));
    }
}
