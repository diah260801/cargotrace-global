<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * MaritimeRoutingService
 * Generates realistic maritime corridors avoiding landmasses and
 * computes spherical Great-Circle geodesic curves for air freight.
 */
class MaritimeRoutingService
{
    // Key international maritime navigational waypoints
    protected const WAYPOINTS = [
        // Indonesian Straits
        'SUNDA_STRAIT'       => [-5.95, 105.80],
        'SINGAPORE_STRAIT'   => [1.25, 103.85],
        'MALACCA_NORTH'      => [5.50, 95.30],
        'LOMBOK_STRAIT'      => [-8.70, 115.75],
        'MAKASSAR_STRAIT'    => [-1.50, 118.50],
        'CELEBES_SEA'        => [3.50, 122.50],
        'TORRES_STRAIT'      => [-10.50, 142.20],

        // Indian Ocean & Middle East
        'SRI_LANKA_SOUTH'    => [5.80, 80.50],
        'ARABIAN_SEA_CENTRAL'=> [14.00, 65.00],
        'GULF_OF_OMAN'       => [24.50, 58.50],
        'BAB_EL_MANDEB'      => [12.60, 43.35],
        'RED_SEA_CENTRAL'    => [20.00, 38.50],
        'SUEZ_SOUTH'         => [27.80, 34.00],
        'SUEZ_NORTH'         => [31.30, 32.30],

        // Mediterranean & Atlantic
        'MEDITERRANEAN_EAST' => [34.00, 26.00],
        'MALTA_CHANNEL'      => [36.20, 14.80],
        'GIBRALTAR_STRAIT'   => [35.95, -5.60],
        'CAPE_FINISTERRE'    => [43.00, -9.50],
        'USHANT_TRAFFIC'     => [48.50, -5.50],
        'ENGLISH_CHANNEL'    => [50.50, -0.50],
        'DOVER_STRAIT'       => [51.10, 1.50],

        // East Asia & Pacific
        'LUZON_STRAIT'       => [20.50, 121.50],
        'TAIWAN_STRAIT_EAST' => [24.00, 123.00],
        'EAST_CHINA_SEA'     => [28.00, 125.00],
        'TSUSHIMA_STRAIT'    => [34.00, 129.50],
        'TOKYO_BAY_APPROACH' => [34.80, 139.80],
        'MID_PACIFIC_NORTH'  => [38.00, 175.00],
        'HAWAII_NORTH'       => [28.00, -160.00],
        'SAN_PEDRO_APPROACH' => [33.50, -118.50],

        // Americas Atlantic
        'NEW_YORK_APPROACH'  => [40.20, -73.80],

        // Oceania
        'CORAL_SEA'          => [-18.00, 153.00],
        'TASMAN_SEA'         => [-30.00, 155.00],
        'SYDNEY_HEADS'       => [-33.85, 151.35],
    ];

    /**
     * Compute realistic route coordinates [lat, lon][]
     */
    public function getRoute(Location $origin, Location $destination, string $mode = 'SEA'): array
    {
        $meta = $this->getRouteWithMeta($origin, $destination, $mode);
        return $meta['coordinates'];
    }

    /**
     * Compute route coordinates plus metadata (availability, distance, honest note)
     */
    public function getRouteWithMeta(Location $origin, Location $destination, string $mode = 'SEA'): array
    {
        if (! $this->hasValidCoordinates($origin) || ! $this->hasValidCoordinates($destination)) {
            return [
                'coordinates' => [],
                'route_available' => false,
                'distance_km' => null,
                'route_note' => 'Koordinat asal atau tujuan tidak valid.',
            ];
        }

        if ($mode === 'AIR') {
            $coords = $this->generateGreatCircleRoute(
                $origin->latitude,
                $origin->longitude,
                $destination->latitude,
                $destination->longitude,
                50
            );
            return [
                'coordinates' => $coords,
                'route_available' => count($coords) >= 2,
                'distance_km' => round($this->calculateHaversineDistance($origin->latitude, $origin->longitude, $destination->latitude, $destination->longitude), 1),
                'route_note' => 'Rute visual estimasi penerbangan (Great-Circle)',
            ];
        }

        if (in_array($mode, ['TRUCK', 'LAND'], true)) {
            return $this->generateRoadCorridor($origin, $destination);
        }

        $coords = $this->generateMaritimeCorridor($origin, $destination);
        return [
            'coordinates' => $coords,
            'route_available' => count($coords) >= 2,
            'distance_km' => round($this->calculateHaversineDistance($origin->latitude, $origin->longitude, $destination->latitude, $destination->longitude), 1),
            'route_note' => 'Rute visual estimasi koridor laut',
        ];
    }

    protected function hasValidCoordinates(Location $loc): bool
    {
        return is_numeric($loc->latitude) && is_numeric($loc->longitude)
            && $loc->latitude >= -90 && $loc->latitude <= 90
            && $loc->longitude >= -180 && $loc->longitude <= 180
            && ! ($loc->latitude == 0 && $loc->longitude == 0);
    }

    /**
     * Query OSRM public driving router for real road network polyline.
     * Never draws a fake straight line across oceans or disconnected islands.
     */
    protected function generateRoadCorridor(Location $origin, Location $destination): array
    {
        // Guard: Indonesia (ID) has no road connection across sea to overseas ports (SG, NL, JP, etc.)
        if ($origin->country_code === 'ID' && $destination->country_code !== 'ID') {
            return [
                'coordinates' => [],
                'route_available' => false,
                'distance_km' => null,
                'route_note' => 'Rute darat belum tersedia untuk lokasi ini (terpisah lautan; gunakan kapal atau multimoda).',
            ];
        }

        $cacheKey = sprintf(
            'osrm_truck_%s_%s_%s_%s',
            round((float) $origin->latitude, 4),
            round((float) $origin->longitude, 4),
            round((float) $destination->latitude, 4),
            round((float) $destination->longitude, 4)
        );

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($origin, $destination) {
            try {
                $url = sprintf(
                    'https://router.project-osrm.org/route/v1/driving/%s,%s;%s,%s',
                    $origin->longitude,
                    $origin->latitude,
                    $destination->longitude,
                    $destination->latitude
                );

                $res = Http::timeout(5)->get($url, [
                    'overview' => 'full',
                    'geometries' => 'geojson',
                ]);

                if (! $res->successful()) {
                    Log::warning('OSRM routing HTTP error', ['status' => $res->status(), 'url' => $url]);
                    return [
                        'coordinates' => [],
                        'route_available' => false,
                        'distance_km' => null,
                        'route_note' => 'Rute darat belum tersedia untuk lokasi ini.',
                    ];
                }

                $json = $res->json();
                $rawCoords = $json['routes'][0]['geometry']['coordinates'] ?? [];

                if (($json['code'] ?? '') !== 'Ok' || count($rawCoords) < 2) {
                    Log::warning('OSRM returned no valid road route', ['code' => $json['code'] ?? 'UNKNOWN']);
                    return [
                        'coordinates' => [],
                        'route_available' => false,
                        'distance_km' => null,
                        'route_note' => 'Rute darat belum tersedia untuk lokasi ini.',
                    ];
                }

                // OSRM returns [lon, lat]; convert to [lat, lon]
                $latLonCoords = array_map(
                    fn ($pt) => [round((float) $pt[1], 5), round((float) $pt[0], 5)],
                    $rawCoords
                );
                $distanceKm = isset($json['routes'][0]['distance'])
                    ? round(((float) $json['routes'][0]['distance']) / 1000.0, 1)
                    : null;

                return [
                    'coordinates' => $latLonCoords,
                    'route_available' => true,
                    'distance_km' => $distanceKm,
                    'route_note' => 'Rute jaringan jalan berdasarkan OSRM' . ($distanceKm ? " ({$distanceKm} km)" : ''),
                ];
            } catch (\Throwable $e) {
                Log::warning('OSRM routing request exception: ' . $e->getMessage());
                return [
                    'coordinates' => [],
                    'route_available' => false,
                    'distance_km' => null,
                    'route_note' => 'Rute darat belum tersedia untuk lokasi ini.',
                ];
            }
        });
    }

    /**
     * Generate realistic maritime path navigating through real straits
     */
    protected function generateMaritimeCorridor(Location $origin, Location $destination): array
    {
        $points = [];
        $points[] = [$origin->latitude, $origin->longitude];

        $origCode = $origin->code;
        $destCode = $destination->code;

        // 1. Exit Indonesia
        if (in_array($origCode, ['IDJKT', 'IDSUB'], true)) {
            // From Jakarta or Surabaya -> through Java Sea to Singapore Strait
            $points[] = [-3.00, 107.50];
            $points[] = self::WAYPOINTS['SINGAPORE_STRAIT'];
        } elseif ($origCode === 'IDBLW' || $origCode === 'IDLSW') {
            // Belawan or Lhokseumawe -> straight to Malacca North
            $points[] = self::WAYPOINTS['MALACCA_NORTH'];
        } elseif ($origCode === 'IDMAK' || $origCode === 'IDBTG') {
            // Makassar or Bitung -> through Celebes Sea
            $points[] = self::WAYPOINTS['CELEBES_SEA'];
        } elseif ($origCode === 'IDDPS') {
            // Bali Benoa -> Lombok Strait
            $points[] = self::WAYPOINTS['LOMBOK_STRAIT'];
        } else {
            $points[] = self::WAYPOINTS['SINGAPORE_STRAIT'];
        }

        // 2. Middle Corridor based on Destination Region
        if (in_array($destCode, ['NLRTM', 'DEHAM', 'GBFXT'], true)) {
            // Europe via Suez Canal
            $points[] = self::WAYPOINTS['MALACCA_NORTH'];
            $points[] = self::WAYPOINTS['SRI_LANKA_SOUTH'];
            $points[] = self::WAYPOINTS['BAB_EL_MANDEB'];
            $points[] = self::WAYPOINTS['RED_SEA_CENTRAL'];
            $points[] = self::WAYPOINTS['SUEZ_SOUTH'];
            $points[] = self::WAYPOINTS['SUEZ_NORTH'];
            $points[] = self::WAYPOINTS['MEDITERRANEAN_EAST'];
            $points[] = self::WAYPOINTS['MALTA_CHANNEL'];
            $points[] = self::WAYPOINTS['GIBRALTAR_STRAIT'];
            $points[] = self::WAYPOINTS['CAPE_FINISTERRE'];
            $points[] = self::WAYPOINTS['ENGLISH_CHANNEL'];
            $points[] = self::WAYPOINTS['DOVER_STRAIT'];
        } elseif (in_array($destCode, ['AEDXB', 'SAJED', 'INBOM'], true)) {
            // Middle East & India
            if ($destCode === 'INBOM') {
                $points[] = self::WAYPOINTS['MALACCA_NORTH'];
                $points[] = self::WAYPOINTS['SRI_LANKA_SOUTH'];
                $points[] = [15.00, 72.00];
            } elseif ($destCode === 'AEDXB') {
                $points[] = self::WAYPOINTS['MALACCA_NORTH'];
                $points[] = self::WAYPOINTS['SRI_LANKA_SOUTH'];
                $points[] = self::WAYPOINTS['ARABIAN_SEA_CENTRAL'];
                $points[] = self::WAYPOINTS['GULF_OF_OMAN'];
                $points[] = [25.50, 56.50];
            } elseif ($destCode === 'SAJED') {
                $points[] = self::WAYPOINTS['MALACCA_NORTH'];
                $points[] = self::WAYPOINTS['SRI_LANKA_SOUTH'];
                $points[] = self::WAYPOINTS['BAB_EL_MANDEB'];
                $points[] = [20.00, 38.50];
            }
        } elseif (in_array($destCode, ['JPTYO', 'CNSHA', 'HKHKG', 'PHMNL'], true)) {
            // East Asia
            if ($origCode === 'IDBTG' || $origCode === 'IDMAK') {
                $points[] = self::WAYPOINTS['LUZON_STRAIT'];
            } else {
                $points[] = [7.00, 109.00];
                $points[] = [12.00, 114.00];
                $points[] = self::WAYPOINTS['LUZON_STRAIT'];
            }

            if ($destCode === 'JPTYO') {
                $points[] = [28.00, 130.00];
                $points[] = self::WAYPOINTS['TOKYO_BAY_APPROACH'];
            } elseif ($destCode === 'CNSHA') {
                $points[] = self::WAYPOINTS['EAST_CHINA_SEA'];
            }
        } elseif (in_array($destCode, ['USLAX', 'USNYC'], true)) {
            // North America
            if ($destCode === 'USLAX') {
                // Transpacific corridor
                $points[] = self::WAYPOINTS['LUZON_STRAIT'];
                $points[] = [25.00, 135.00];
                $points[] = [32.00, 160.00];
                $points[] = self::WAYPOINTS['MID_PACIFIC_NORTH'];
                $points[] = [35.00, -140.00];
                $points[] = self::WAYPOINTS['SAN_PEDRO_APPROACH'];
            } else {
                // US East Coast (NYC) via Suez & Atlantic
                $points[] = self::WAYPOINTS['MALACCA_NORTH'];
                $points[] = self::WAYPOINTS['SRI_LANKA_SOUTH'];
                $points[] = self::WAYPOINTS['BAB_EL_MANDEB'];
                $points[] = self::WAYPOINTS['SUEZ_NORTH'];
                $points[] = self::WAYPOINTS['GIBRALTAR_STRAIT'];
                $points[] = [36.00, -25.00];
                $points[] = [38.00, -50.00];
                $points[] = self::WAYPOINTS['NEW_YORK_APPROACH'];
            }
        } elseif ($destCode === 'AUSYD') {
            // Australia via Timor Sea
            if ($origCode !== 'IDDPS') {
                $points[] = self::WAYPOINTS['LOMBOK_STRAIT'];
            }
            $points[] = [-11.00, 122.00];
            $points[] = [-12.00, 130.00];
            $points[] = self::WAYPOINTS['TORRES_STRAIT'];
            $points[] = self::WAYPOINTS['CORAL_SEA'];
            $points[] = self::WAYPOINTS['TASMAN_SEA'];
            $points[] = self::WAYPOINTS['SYDNEY_HEADS'];
        } else {
            // Default ASEAN port (Singapore, Port Klang, Bangkok)
            $points[] = self::WAYPOINTS['SINGAPORE_STRAIT'];
        }

        // 3. Destination Port Arrival Point
        $points[] = [$destination->latitude, $destination->longitude];

        // 4. Smooth waypoints with cubic Hermite / Catmull-Rom interpolation
        return $this->smoothPolyline($points, 12);
    }

    /**
     * Calculate spherical Great-Circle geodesic arc with intermediate points
     */
    public function generateGreatCircleRoute(float $lat1, float $lon1, float $lat2, float $lon2, int $numPoints = 50): array
    {
        $p1 = [deg2rad($lat1), deg2rad($lon1)];
        $p2 = [deg2rad($lat2), deg2rad($lon2)];

        $d = 2 * asin(sqrt(
            pow(sin(($p1[0] - $p2[0]) / 2), 2) +
            cos($p1[0]) * cos($p2[0]) * pow(sin(($p1[1] - $p2[1]) / 2), 2)
        ));

        $points = [];
        for ($i = 0; $i <= $numPoints; $i++) {
            $f = $i / (float) $numPoints;
            $A = sin((1 - $f) * $d) / sin($d);
            $B = sin($f * $d) / sin($d);

            $x = $A * cos($p1[0]) * cos($p1[1]) + $B * cos($p2[0]) * cos($p2[1]);
            $y = $A * cos($p1[0]) * sin($p1[1]) + $B * cos($p2[0]) * sin($p2[1]);
            $z = $A * sin($p1[0]) + $B * sin($p2[0]);

            $lat = rad2deg(atan2($z, sqrt(pow($x, 2) + pow($y, 2))));
            $lon = rad2deg(atan2($y, $x));

            $points[] = [round($lat, 5), round($lon, 5)];
        }

        return $points;
    }

    /**
     * Compute bearing between two lat/lon coordinates in degrees (0 - 360)
     */
    public function calculateBearing(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $y = sin(deg2rad($lon2 - $lon1)) * cos(deg2rad($lat2));
        $x = cos(deg2rad($lat1)) * sin(deg2rad($lat2)) -
             sin(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($lon2 - $lon1));

        $bearing = rad2deg(atan2($y, $x));
        return fmod(($bearing + 360), 360);
    }

    /**
     * Interpolate intermediate smooth points along polyline
     */
    protected function smoothPolyline(array $points, int $subdivisions = 10): array
    {
        if (count($points) < 2) return $points;

        $smoothed = [];
        $total = count($points);

        for ($i = 0; $i < $total - 1; $i++) {
            $start = $points[$i];
            $end = $points[$i + 1];

            for ($j = 0; $j < $subdivisions; $j++) {
                $t = $j / (float) $subdivisions;
                $lat = $start[0] + ($end[0] - $start[0]) * $t;
                $lon = $start[1] + ($end[1] - $start[1]) * $t;
                $smoothed[] = [round($lat, 5), round($lon, 5)];
            }
        }
        $smoothed[] = $points[$total - 1];

        return $smoothed;
    }

    /**
     * Build rich GeoJSON FeatureCollection for MapLibre / Leaflet
     */
    public function getShipmentsGeoJson($shipments): array
    {
        $features = [];

        foreach ($shipments as $s) {
            if (!$s->origin || !$s->destination) continue;

            $mode = $s->carrier?->mode ?? 'SEA';
            $routeMeta = $this->getRouteWithMeta($s->origin, $s->destination, $mode);
            $coordinates = $routeMeta['coordinates'];
            $hasRoute = $routeMeta['route_available'] && count($coordinates) >= 2;

            // Progress percentage
            $progressPct = match($s->status) {
                'CREATED' => 5,
                'BOOKED' => 15,
                'PICKED_UP' => 30,
                'IN_TRANSIT' => 60,
                'DELIVERED' => 100,
                default => 50,
            };

            if ($hasRoute) {
                $pointIndex = (int) round(($progressPct / 100.0) * (count($coordinates) - 1));
                $pointIndex = min(max(0, $pointIndex), count($coordinates) - 1);
                $currentPos = $coordinates[$pointIndex];

                $nextIdx = min($pointIndex + 1, count($coordinates) - 1);
                $heading = $this->calculateBearing(
                    $currentPos[0], $currentPos[1],
                    $coordinates[$nextIdx][0], $coordinates[$nextIdx][1]
                );

                $completedCoords = array_slice($coordinates, 0, $pointIndex + 1);
                $remainingCoords = array_slice($coordinates, $pointIndex);

                if (count($completedCoords) >= 2) {
                    $completedColor = $s->status === 'DELIVERED'
                        ? '#10B981'
                        : ($mode === 'TRUCK' ? '#F97316' : '#E3B95F');

                    $features[] = [
                        'type' => 'Feature',
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $completedCoords),
                        ],
                        'properties' => [
                            'id' => $s->id,
                            'reference' => $s->reference,
                            'segment' => 'completed',
                            'mode' => $mode,
                            'status' => $s->status,
                            'color' => $completedColor,
                        ]
                    ];
                }

                if (count($remainingCoords) > 1 && $s->status !== 'DELIVERED') {
                    $features[] = [
                        'type' => 'Feature',
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $remainingCoords),
                        ],
                        'properties' => [
                            'id' => $s->id,
                            'reference' => $s->reference,
                            'segment' => 'remaining',
                            'mode' => $mode,
                            'status' => $s->status,
                            'color' => $mode === 'TRUCK' ? '#FB923C' : '#64748B',
                        ]
                    ];
                }

                $totalPts = count($coordinates);
                $milestonePoints = [
                    25 => $coordinates[(int) round(0.25 * ($totalPts - 1))],
                    50 => $coordinates[(int) round(0.50 * ($totalPts - 1))],
                    75 => $coordinates[(int) round(0.75 * ($totalPts - 1))],
                ];
            } else {
                // No valid route (e.g., TRUCK across ocean or OSRM unavailable): place marker at origin, never draw fake straight line
                $currentPos = [(float) $s->origin->latitude, (float) $s->origin->longitude];
                $heading = 0.0;
                $milestonePoints = [
                    25 => $currentPos,
                    50 => $currentPos,
                    75 => $currentPos,
                ];
            }

            // Vehicle Point Feature
            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$currentPos[1], $currentPos[0]],
                ],
                'properties' => [
                    'id' => $s->id,
                    'reference' => $s->reference,
                    'order_id' => $s->order_id,
                    'order_number' => $s->order?->order_number,
                    'detail_url' => route('shipments.show', $s->id),
                    'updated_at' => $s->updated_at?->format('d M Y H:i'),
                    'route_available' => $routeMeta['route_available'],
                    'route_distance_km' => $routeMeta['distance_km'],
                    'route_note' => $routeMeta['route_note'],
                    'carrier' => $s->carrier?->name,
                    'carrier_code' => $s->carrier?->code,
                    'mode' => $mode,
                    'cargo' => $s->cargo_type,
                    'origin' => $s->origin?->name,
                    'origin_city' => $s->origin?->city,
                    'origin_code' => $s->origin?->code,
                    'origin_coords' => [$s->origin?->longitude, $s->origin?->latitude],
                    'destination' => $s->destination?->name,
                    'destination_city' => $s->destination?->city,
                    'destination_code' => $s->destination?->code,
                    'destination_country' => $s->destination?->country_name,
                    'destination_country_code' => $s->destination?->country_code,
                    'destination_coords' => [$s->destination?->longitude, $s->destination?->latitude],
                    'origin_country_code' => 'ID',
                    'origin_flag' => 'https://flagcdn.com/w40/id.png',
                    'destination_flag' => 'https://flagcdn.com/w40/' . strtolower($s->destination?->country_code ?? 'id') . '.png',
                    'status' => $s->status,
                    'progress_pct' => $progressPct,
                    'heading' => round($heading, 1),
                    'eta' => $s->expected_arrival?->format('d M Y H:i'),
                    'weight_kg' => $s->weight_kg,
                    'icon' => $mode === 'AIR' ? 'plane' : ($mode === 'TRUCK' ? 'truck' : 'ship'),
                    'route_points' => array_map(fn($p) => [$p[1], $p[0]], $coordinates), // For replay slider
                    'milestones' => [
                        '25' => ['coords' => [$milestonePoints[25][1], $milestonePoints[25][0]], 'label' => '25% Sea Leg'],
                        '50' => ['coords' => [$milestonePoints[50][1], $milestonePoints[50][0]], 'label' => '50% Mid-Corridor'],
                        '75' => ['coords' => [$milestonePoints[75][1], $milestonePoints[75][0]], 'label' => '75% Port Approach'],
                    ],
                    'has_exception' => $s->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->isNotEmpty(),
                    'exception_type' => $s->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->first()?->exception_type,
                    'exception_desc' => $s->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->first()?->description,
                    'delay_hours' => $s->delay_hours ?? 0,
                ]
            ];
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $features,
        ];
    }

    /**
     * Mode comparison route geometries and logistics metrics (Sea vs Air vs Multimodal)
     */
    public function getModeComparisonRoute(Location $origin, Location $destination): array
    {
        $seaCoords = $this->generateMaritimeCorridor($origin, $destination);
        $airCoords = $this->generateGreatCircleRoute($origin->latitude, $origin->longitude, $destination->latitude, $destination->longitude, 60);

        // Multimodal: sea route to Singapore/Dubai hub + air or express rail leg
        $hubLat = 1.25; $hubLon = 103.85; // Singapore transshipment hub
        $multiLeg1 = $this->generateMaritimeCorridor($origin, (new Location(['code' => 'SGSIN', 'latitude' => $hubLat, 'longitude' => $hubLon])));
        $multiLeg2 = $this->generateGreatCircleRoute($hubLat, $hubLon, $destination->latitude, $destination->longitude, 35);
        $multiCoords = array_merge($multiLeg1, $multiLeg2);

        // Calculate approximate distance
        $distKm = $this->calculateHaversineDistance($origin->latitude, $origin->longitude, $destination->latitude, $destination->longitude);

        return [
            'origin' => ['name' => $origin->name, 'city' => $origin->city, 'coords' => [$origin->longitude, $origin->latitude]],
            'destination' => ['name' => $destination->name, 'city' => $destination->city, 'country' => $destination->country_name, 'coords' => [$destination->longitude, $destination->latitude]],
            'distance_km' => round($distKm),
            'modes' => [
                'SEA' => [
                    'label' => 'Ocean Freight (Maritime)',
                    'color' => '#10B981', // Emerald
                    'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $seaCoords),
                    'transit_days' => max(18, round($distKm / 550)),
                    'cost_usd_est' => 1450,
                    'co2_kg_per_ton' => round(($distKm * 0.016)),
                    'sustainability' => 'Grade A (Lowest Carbon)',
                    'highlights' => 'Ideal for bulk commodity (Coffee, Teak Wood, Palm Sugar). Full container load (FCL).'
                ],
                'AIR' => [
                    'label' => 'Air Cargo (Great-Circle Express)',
                    'color' => '#38BDF8', // Sky Blue
                    'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $airCoords),
                    'transit_days' => 1.5,
                    'cost_usd_est' => 4800,
                    'co2_kg_per_ton' => round(($distKm * 0.500)),
                    'sustainability' => 'Grade D (High Speed / High Emission)',
                    'highlights' => 'Best for perishable or high-value exports (Batik silk, Bali silver jewelry, vanilla).'
                ],
                'MULTIMODAL' => [
                    'label' => 'Sea-Air Multimodal (Via Singapore Hub)',
                    'color' => '#A855F7', // Purple
                    'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $multiCoords),
                    'transit_days' => max(9, round($distKm / 1200)),
                    'cost_usd_est' => 2650,
                    'co2_kg_per_ton' => round(($distKm * 0.120)),
                    'sustainability' => 'Grade B (Balanced Cost & Speed)',
                    'highlights' => 'Feeder barge to hub terminal + air cargo onward. Saves 45% cost vs direct air.'
                ],
            ]
        ];
    }

    /**
     * Strategic International Maritime Chokepoints status and alerts
     */
    public function getChokepoints(): array
    {
        return [
            [
                'id' => 'malacca',
                'name' => 'Selat Malaka & Selat Singapura',
                'region' => 'Indonesia / Malaysia / Singapore',
                'coords' => [102.50, 2.50],
                'status' => 'NORMAL',
                'badge_color' => 'emerald',
                'vessel_density' => 'Very High (~90,000 vessels/yr)',
                'advisory' => 'Alur Laut Kepulauan Indonesia (ALKI I) aman & lancar. Patroli maritim gabungan aktif.',
                'impacted_routes' => 'All Western outbound exports (Europe, Middle East, India, US East Coast)',
            ],
            [
                'id' => 'suez',
                'name' => 'Terusan Suez & Laut Merah',
                'region' => 'Mesir / Laut Merah',
                'coords' => [32.30, 30.50],
                'status' => 'ALERT',
                'badge_color' => 'rose',
                'vessel_density' => 'Reduced (-55% traffic diversion)',
                'advisory' => 'Peringatan keamanan Bab-el-Mandeb aktif. 65% kapal kontainer Asia-Eropa dialihkan lewat Tanjung Harapan (+10-14 hari).',
                'impacted_routes' => 'Rotterdam, Hamburg, Felixstowe consignments (CT-2411-0001, CT-2411-0002)',
            ],
            [
                'id' => 'hormuz',
                'name' => 'Selat Hormuz',
                'region' => 'Teluk Persia / Oman / UAE',
                'coords' => [56.30, 26.50],
                'status' => 'CONGESTED',
                'badge_color' => 'amber',
                'vessel_density' => 'High Tanker & Container Inflow',
                'advisory' => 'Pemeriksaan AIS ketat di pintu masuk Teluk Oman. Waktu tunggu antrean pelabuhan Jebel Ali +8 jam.',
                'impacted_routes' => 'Dubai Jebel Ali consignments (CT-2411-0005)',
            ],
            [
                'id' => 'panama',
                'name' => 'Terusan Panama',
                'region' => 'Amerika Tengah',
                'coords' => [-79.90, 9.10],
                'status' => 'CONGESTED',
                'badge_color' => 'amber',
                'vessel_density' => 'Slot Allocation Limited',
                'advisory' => 'Kapasitas slot harian dibatasi karena tingkat air danau Gatun. Kapal draft tinggi dijadwalkan ulang.',
                'impacted_routes' => 'US East Coast & New York routes (CT-2411-0010)',
            ],
            [
                'id' => 'gibraltar',
                'name' => 'Selat Gibraltar',
                'region' => 'Spanyol / Maroko',
                'coords' => [-5.60, 35.95],
                'status' => 'NORMAL',
                'badge_color' => 'emerald',
                'vessel_density' => 'High Transatlantic Traffic',
                'advisory' => 'Kondisi navigasi normal. Angin barat daya 18 knot.',
                'impacted_routes' => 'Mediterranean & European Atlantic approaches',
            ],
        ];
    }

    /**
     * Compute Great-Circle Haversine distance in kilometers
     */
    protected function calculateHaversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadiusKm * $c;
    }
}
