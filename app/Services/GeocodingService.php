<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    /**
     * Search coordinates for a place using Open-Meteo Geocoding API with fallback
     */
    public function search(string $query): array
    {
        try {
            $response = Http::timeout(3)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $query,
                'count' => 5,
                'language' => 'en',
                'format' => 'json',
            ]);

            if ($response->successful()) {
                $results = $response->json()['results'] ?? [];
                return array_map(function ($item) {
                    return [
                        'name' => $item['name'] ?? '',
                        'country' => $item['country'] ?? '',
                        'country_code' => $item['country_code'] ?? '',
                        'latitude' => $item['latitude'] ?? 0.0,
                        'longitude' => $item['longitude'] ?? 0.0,
                        'timezone' => $item['timezone'] ?? 'UTC',
                        'is_simulated' => false,
                    ];
                }, $results);
            }
        } catch (\Throwable $e) {
            Log::warning("Geocoding API unavailable: " . $e->getMessage());
        }

        return [
            [
                'name' => $query,
                'country' => 'Unknown',
                'country_code' => 'ID',
                'latitude' => -6.1044,
                'longitude' => 106.8833,
                'timezone' => 'Asia/Jakarta',
                'is_simulated' => true,
            ]
        ];
    }
}
