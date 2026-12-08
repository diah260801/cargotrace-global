<?php

namespace App\Services;

use App\Models\Shipment;

/**
 * CarbonFootprintService: Computes maritime & aviation ESG emissions
 * and assigns Green Supply Chain certifications.
 */
class CarbonFootprintService
{
    /**
     * Compute emissions based on transport mode, weight in metric tons, and distance in km
     */
    public function calculateEmissions(string $mode, float $weightKg, float $distanceKm): array
    {
        $weightTons = $weightKg / 1000.0;
        $factors = config('cargotrace.co2_emission_factors', [
            'SEA' => 16.0,
            'AIR' => 500.0,
            'TRUCK' => 95.0,
            'MULTIMODAL' => 62.0,
        ]);

        $factor = $factors[$mode] ?? 16.0; // g CO2 per ton-km
        $totalCo2Grams = $weightTons * $distanceKm * $factor;
        $totalCo2Kg = $totalCo2Grams / 1000.0;
        $totalCo2Tons = $totalCo2Kg / 1000.0;

        // Tree absorption: ~22kg of CO2 per tree per year
        $treesRequired = ceil($totalCo2Kg / 22.0);

        // Grade rating:
        $grade = match ($mode) {
            'SEA' => $totalCo2Kg < 500 ? 'A+' : 'A',
            'MULTIMODAL' => 'B',
            'TRUCK' => 'C',
            'AIR' => $totalCo2Kg > 5000 ? 'D' : 'C',
            default => 'B',
        };

        return [
            'mode' => $mode,
            'weight_tons' => round($weightTons, 2),
            'distance_km' => round($distanceKm, 1),
            'factor_g_per_ton_km' => $factor,
            'total_co2_kg' => round($totalCo2Kg, 2),
            'total_co2_tons' => round($totalCo2Tons, 3),
            'trees_to_offset_yearly' => (int) $treesRequired,
            'green_rating' => $grade,
            'is_eco_friendly' => $mode === 'SEA',
        ];
    }

    /**
     * Great Circle distance formula between two lat/lon coordinates in kilometers
     */
    public function calculateDistanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }

    public function evaluateShipment(Shipment $shipment): array
    {
        $origin = $shipment->origin;
        $destination = $shipment->destination;

        $distance = 3500.0;
        if ($origin && $destination) {
            $distance = $this->calculateDistanceKm(
                $origin->latitude,
                $origin->longitude,
                $destination->latitude,
                $destination->longitude
            );
        }

        $mode = $shipment->carrier?->mode ?? 'SEA';
        return $this->calculateEmissions($mode, (float) $shipment->weight_kg, $distance);
    }
}
