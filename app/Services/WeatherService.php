<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch current weather from Open-Meteo API with timeout and robust fallback
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        try {
            $response = Http::timeout(3)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => round($latitude, 4),
                'longitude' => round($longitude, 4),
                'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m,wind_direction_10m',
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current'] ?? [];

                return [
                    'temperature_c' => $current['temperature_2m'] ?? 28.0,
                    'apparent_temp_c' => $current['apparent_temperature'] ?? 30.0,
                    'humidity_pct' => $current['relative_humidity_2m'] ?? 75,
                    'wind_speed_kmh' => $current['wind_speed_10m'] ?? 14.0,
                    'wind_direction_deg' => $current['wind_direction_10m'] ?? 120,
                    'weather_code' => $current['weather_code'] ?? 0,
                    'condition' => $this->interpretWeatherCode($current['weather_code'] ?? 0),
                    'risk_level' => $this->assessMaritimeRisk($current['wind_speed_10m'] ?? 14.0, $current['weather_code'] ?? 0),
                    'is_simulated' => false,
                    'source' => 'Open-Meteo Live API',
                    'updated_at' => now()->toIso8601String(),
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("Open-Meteo API unavailable or timed out: " . $e->getMessage());
        }

        // Graceful fallback labeled explicitly as simulated data
        return $this->getSimulatedWeather($latitude, $longitude);
    }

    public function interpretWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear Sky',
            in_array($code, [1, 2, 3]) => 'Partly Cloudy',
            in_array($code, [45, 48]) => 'Foggy / Reduced Visibility',
            in_array($code, [51, 53, 55, 61, 63, 65]) => 'Rain / Maritime Swell',
            in_array($code, [71, 73, 75, 77]) => 'Snow / Freezing Conditions',
            in_array($code, [80, 81, 82]) => 'Heavy Showers',
            in_array($code, [95, 96, 99]) => 'Severe Thunderstorm & Gale',
            default => 'Fair Weather',
        };
    }

    public function assessMaritimeRisk(float $windSpeedKmh, int $code): string
    {
        if ($windSpeedKmh > 55 || in_array($code, [95, 96, 99])) {
            return 'HIGH_RISK';
        }
        if ($windSpeedKmh > 35 || in_array($code, [45, 48, 65, 82])) {
            return 'MODERATE_RISK';
        }
        return 'LOW_RISK';
    }

    protected function getSimulatedWeather(float $lat, float $lon): array
    {
        // Tropical latitudes (around Indonesia / Equator)
        $isTropical = abs($lat) < 15;
        $temp = $isTropical ? 29.5 : 18.0;
        $wind = 16.5;

        return [
            'temperature_c' => $temp,
            'apparent_temp_c' => $temp + 2.5,
            'humidity_pct' => $isTropical ? 82 : 65,
            'wind_speed_kmh' => $wind,
            'wind_direction_deg' => 135,
            'weather_code' => 2,
            'condition' => 'Partly Cloudy (Simulated)',
            'risk_level' => 'LOW_RISK',
            'is_simulated' => true,
            'source' => 'Simulated Fallback (Open-Meteo Offline)',
            'updated_at' => now()->toIso8601String(),
        ];
    }
}
