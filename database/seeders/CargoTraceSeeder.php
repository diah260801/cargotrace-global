<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Models\NewsItem;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CargoTraceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (1 Admin, 2 Operators, 3 Customers) - password: "password"
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'Capt. Hendra Wijaya (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'company_name' => 'CargoTrace Global Command Center',
                'phone' => '+62-811-9988-771',
            ]
        );

        $op1 = User::firstOrCreate(
            ['email' => 'operator1@cargotrace.test'],
            [
                'name' => 'Budi Santoso (Maritime Ops)',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'company_name' => 'CargoTrace Tanjung Priok Port Ops',
                'phone' => '+62-812-3344-551',
            ]
        );

        $op2 = User::firstOrCreate(
            ['email' => 'operator2@cargotrace.test'],
            [
                'name' => 'Siti Rahmawati (Air Cargo Ops)',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'company_name' => 'CargoTrace Soekarno-Hatta Air Ops',
                'phone' => '+62-813-5566-772',
            ]
        );

        $custExporter = User::firstOrCreate(
            ['email' => 'exporter@nusantara.id'],
            [
                'name' => 'PT Nusantara Mandiri Ekspor (Indonesian Exporter)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company_name' => 'PT Nusantara Mandiri Ekspor',
                'phone' => '+62-815-7788-990',
            ]
        );

        $custEu = User::firstOrCreate(
            ['email' => 'buyer.eu@eurogourmet.de'],
            [
                'name' => 'Hans Gruber (European Gourmet B.V.)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company_name' => 'European Gourmet Import B.V.',
                'phone' => '+31-20-884-219',
            ]
        );

        $custAsia = User::firstOrCreate(
            ['email' => 'buyer.asia@pacifickargo.jp'],
            [
                'name' => 'Kenji Tanaka (Pacific Trading Co.)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company_name' => 'Pacific Trading Tokyo Co.',
                'phone' => '+81-3-5555-1234',
            ]
        );

        // 2. Seed Carriers
        $carriersData = [
            ['code' => 'NSL', 'name' => 'Nusantara Lines', 'mode' => 'SEA', 'contact' => 'ops@nusantaralines.co.id'],
            ['code' => 'PMR', 'name' => 'Pacific Meridian', 'mode' => 'SEA', 'contact' => 'dispatch@pacificmeridian.sg'],
            ['code' => 'OCA', 'name' => 'Oceanic Arrow', 'mode' => 'SEA', 'contact' => 'cs@oceanicarrow.com'],
            ['code' => 'SKB', 'name' => 'SkyBridge Cargo', 'mode' => 'AIR', 'contact' => 'flightops@skybridgecargo.com'],
            ['code' => 'NTR', 'name' => 'Nusantara Overland Trucking', 'mode' => 'TRUCK', 'contact' => 'dispatch@nusantaratrucking.id'],
            ['code' => 'ATL', 'name' => 'Atlas Freight', 'mode' => 'MULTIMODAL', 'contact' => 'solutions@atlasfreight.id'],
        ];

        $carrierModels = [];
        foreach ($carriersData as $c) {
            $carrierModels[$c['code']] = Carrier::updateOrCreate(
                ['code' => $c['code']],
                ['name' => $c['name'], 'mode' => $c['mode'], 'contact' => $c['contact'], 'active' => true]
            );
        }

        // 3. Seed Locations (7 Indonesia Origins, 16 International Destinations)
        $locationsData = [
            // Indonesia Origins
            ['code' => 'IDJKT', 'name' => 'Port of Tanjung Priok (Jakarta)', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1044, 'longitude' => 106.8833, 'timezone' => 'Asia/Jakarta', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDBLW', 'name' => 'Port of Belawan (Medan)', 'city' => 'Medan', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => 3.7842, 'longitude' => 98.6923, 'timezone' => 'Asia/Jakarta', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDLSW', 'name' => 'Port of Lhokseumawe', 'city' => 'Lhokseumawe', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => 5.1801, 'longitude' => 97.1408, 'timezone' => 'Asia/Jakarta', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDSUB', 'name' => 'Port of Tanjung Perak (Surabaya)', 'city' => 'Surabaya', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -7.1990, 'longitude' => 112.7327, 'timezone' => 'Asia/Jakarta', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDMAK', 'name' => 'Port of Makassar (Soekarno-Hatta)', 'city' => 'Makassar', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -5.1214, 'longitude' => 119.4140, 'timezone' => 'Asia/Makassar', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDBTG', 'name' => 'Port of Bitung', 'city' => 'Bitung', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => 1.4428, 'longitude' => 125.1873, 'timezone' => 'Asia/Makassar', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],
            ['code' => 'IDDPS', 'name' => 'Port of Benoa (Denpasar)', 'city' => 'Denpasar', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -8.7490, 'longitude' => 115.2167, 'timezone' => 'Asia/Makassar', 'currency' => 'IDR', 'customs_duty_rate' => 0.0, 'is_origin' => true],

            // International Destinations
            ['code' => 'SGSIN', 'name' => 'Port of Singapore', 'city' => 'Singapore', 'country_code' => 'SG', 'country_name' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8400, 'timezone' => 'Asia/Singapore', 'currency' => 'SGD', 'customs_duty_rate' => 0.0, 'is_origin' => false],
            ['code' => 'MYPKG', 'name' => 'Port Klang', 'city' => 'Klang', 'country_code' => 'MY', 'country_name' => 'Malaysia', 'latitude' => 3.0000, 'longitude' => 101.3900, 'timezone' => 'Asia/Kuala_Lumpur', 'currency' => 'MYR', 'customs_duty_rate' => 0.0, 'is_origin' => false],
            ['code' => 'CNSHA', 'name' => 'Port of Shanghai (Yangshan)', 'city' => 'Shanghai', 'country_code' => 'CN', 'country_name' => 'China', 'latitude' => 30.6270, 'longitude' => 122.0640, 'timezone' => 'Asia/Shanghai', 'currency' => 'CNY', 'customs_duty_rate' => 5.5, 'is_origin' => false],
            ['code' => 'JPTYO', 'name' => 'Port of Tokyo / Haneda Airport', 'city' => 'Tokyo', 'country_code' => 'JP', 'country_name' => 'Japan', 'latitude' => 35.6190, 'longitude' => 139.7960, 'timezone' => 'Asia/Tokyo', 'currency' => 'JPY', 'customs_duty_rate' => 2.5, 'is_origin' => false],
            ['code' => 'INBOM', 'name' => 'Nhava Sheva Port (Mumbai)', 'city' => 'Mumbai', 'country_code' => 'IN', 'country_name' => 'India', 'latitude' => 18.9500, 'longitude' => 72.9500, 'timezone' => 'Asia/Kolkata', 'currency' => 'INR', 'customs_duty_rate' => 7.5, 'is_origin' => false],
            ['code' => 'AEDXB', 'name' => 'Port of Jebel Ali / Dubai World Central', 'city' => 'Dubai', 'country_code' => 'AE', 'country_name' => 'United Arab Emirates', 'latitude' => 24.9857, 'longitude' => 55.0273, 'timezone' => 'Asia/Dubai', 'currency' => 'AED', 'customs_duty_rate' => 5.0, 'is_origin' => false],
            ['code' => 'NLRTM', 'name' => 'Port of Rotterdam', 'city' => 'Rotterdam', 'country_code' => 'NL', 'country_name' => 'Netherlands', 'latitude' => 51.9500, 'longitude' => 4.1300, 'timezone' => 'Europe/Amsterdam', 'currency' => 'EUR', 'customs_duty_rate' => 4.0, 'is_origin' => false],
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg / Hamburg Airport', 'city' => 'Hamburg', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 53.5353, 'longitude' => 9.9673, 'timezone' => 'Europe/Berlin', 'currency' => 'EUR', 'customs_duty_rate' => 4.0, 'is_origin' => false],
            ['code' => 'GBFXT', 'name' => 'Port of Felixstowe', 'city' => 'Felixstowe', 'country_code' => 'GB', 'country_name' => 'United Kingdom', 'latitude' => 51.9566, 'longitude' => 1.3090, 'timezone' => 'Europe/London', 'currency' => 'GBP', 'customs_duty_rate' => 4.5, 'is_origin' => false],
            ['code' => 'USLAX', 'name' => 'Port of Los Angeles', 'city' => 'Los Angeles', 'country_code' => 'US', 'country_name' => 'United States', 'latitude' => 33.7432, 'longitude' => -118.2673, 'timezone' => 'America/Los_Angeles', 'currency' => 'USD', 'customs_duty_rate' => 3.5, 'is_origin' => false],
            ['code' => 'USNYC', 'name' => 'Port of New York and New Jersey', 'city' => 'New York', 'country_code' => 'US', 'country_name' => 'United States', 'latitude' => 40.6667, 'longitude' => -74.1500, 'timezone' => 'America/New_York', 'currency' => 'USD', 'customs_duty_rate' => 3.5, 'is_origin' => false],
            ['code' => 'AUSYD', 'name' => 'Port Botany (Sydney)', 'city' => 'Sydney', 'country_code' => 'AU', 'country_name' => 'Australia', 'latitude' => -33.9800, 'longitude' => 151.2100, 'timezone' => 'Australia/Sydney', 'currency' => 'AUD', 'customs_duty_rate' => 0.0, 'is_origin' => false],
            ['code' => 'SAJED', 'name' => 'Jeddah Islamic Port', 'city' => 'Jeddah', 'country_code' => 'SA', 'country_name' => 'Saudi Arabia', 'latitude' => 21.4858, 'longitude' => 39.1925, 'timezone' => 'Asia/Riyadh', 'currency' => 'SAR', 'customs_duty_rate' => 5.0, 'is_origin' => false],
            ['code' => 'HKHKG', 'name' => 'Port of Hong Kong (Kwai Tsing)', 'city' => 'Hong Kong', 'country_code' => 'HK', 'country_name' => 'Hong Kong', 'latitude' => 22.3364, 'longitude' => 114.1206, 'timezone' => 'Asia/Hong_Kong', 'currency' => 'HKD', 'customs_duty_rate' => 0.0, 'is_origin' => false],
            ['code' => 'THLCB', 'name' => 'Port of Laem Chabang', 'city' => 'Chonburi', 'country_code' => 'TH', 'country_name' => 'Thailand', 'latitude' => 13.0827, 'longitude' => 100.8844, 'timezone' => 'Asia/Bangkok', 'currency' => 'THB', 'customs_duty_rate' => 0.0, 'is_origin' => false],
            ['code' => 'PHMNL', 'name' => 'Manila South Harbor', 'city' => 'Manila', 'country_code' => 'PH', 'country_name' => 'Philippines', 'latitude' => 14.5833, 'longitude' => 120.9667, 'timezone' => 'Asia/Manila', 'currency' => 'PHP', 'customs_duty_rate' => 0.0, 'is_origin' => false],
        ];

        $locationModels = [];
        foreach ($locationsData as $loc) {
            $locationModels[$loc['code']] = Location::updateOrCreate(
                ['code' => $loc['code']],
                $loc
            );
        }

        // 4. Exactly 17 Shipments covering all status, origin ports, and 3 air routes
        // Air routes specified: JKT->DXB (Air), JKT->HAM (Air), JKT->TYO (Air)
        $shipmentsDefinitions = [
            // 1. DELIVERED - Kopi Gayo (Medan -> Rotterdam via Maritime)
            [
                'ref' => 'CT-2411-0001',
                'customer' => $custEu,
                'handler' => $op1,
                'carrier' => 'NSL',
                'origin' => 'IDBLW',
                'dest' => 'NLRTM',
                'cargo' => 'Organic Arabica Kopi Gayo Grade 1',
                'weight' => 19200.0,
                'volume' => 38.5,
                'dep' => Carbon::now()->subDays(28),
                'arr' => Carbon::now()->subDays(2),
                'actual_arr' => Carbon::now()->subDays(2),
                'status' => 'DELIVERED',
                'shift' => 0,
                'token' => 'sh_tok_rotterdam_kopi_gayo_998273',
                'item' => ['description' => 'Specialty Arabica Gayo Green Coffee Beans (60kg bags)', 'hs' => '0901.11.10', 'qty' => 320, 'unit' => 'bags', 'val' => 290.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Belawan Port Terminal', 'status' => 'CREATED', 'desc' => 'Container stuffed and customs seal verified.', 'time' => Carbon::now()->subDays(28)],
                    ['milestone' => 10, 'loc' => 'Strait of Malacca', 'status' => 'PICKED_UP', 'desc' => 'Vessel departed Belawan, entering outbound shipping lane.', 'time' => Carbon::now()->subDays(27)],
                    ['milestone' => 25, 'loc' => 'Bay of Bengal / Indian Ocean', 'status' => 'IN_TRANSIT', 'desc' => 'Voyage milestone 25% reached. Cruising at 18.5 knots.', 'time' => Carbon::now()->subDays(22)],
                    ['milestone' => 50, 'loc' => 'Bab-el-Mandeb Strait', 'status' => 'IN_TRANSIT', 'desc' => 'Voyage milestone 50% reached. Escorted naval transit in Red Sea.', 'time' => Carbon::now()->subDays(15)],
                    ['milestone' => 75, 'loc' => 'Strait of Gibraltar', 'status' => 'IN_TRANSIT', 'desc' => 'Voyage milestone 75% reached. Entering North Atlantic.', 'time' => Carbon::now()->subDays(7)],
                    ['milestone' => 100, 'loc' => 'Port of Rotterdam', 'status' => 'DELIVERED', 'desc' => 'Discharged at Maasvlakte II. Delivery order released to consignee.', 'time' => Carbon::now()->subDays(2)],
                ]
            ],

            // 2. IN_TRANSIT with CUSTOMS_HOLD (Jakarta -> Hamburg via Air Cargo - Mode AIR)
            [
                'ref' => 'CT-2411-0002',
                'customer' => $custEu,
                'handler' => $op2,
                'carrier' => 'SKB', // AIR
                'origin' => 'IDJKT',
                'dest' => 'DEHAM',
                'cargo' => 'High-Fashion Batik Tulis Sutra Solo & Yogyakarta',
                'weight' => 850.0,
                'volume' => 4.2,
                'dep' => Carbon::now()->subDays(3),
                'arr' => Carbon::now()->addHours(14),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 6,
                'token' => 'sh_tok_hamburg_air_batik_881729',
                'item' => ['description' => 'Hand-drawn Natural Silk Batik Textiles (Certified Artisan)', 'hs' => '5007.20.00', 'qty' => 450, 'unit' => 'pcs', 'val' => 180.0],
                'exception' => [
                    'type' => 'CUSTOMS_HOLD',
                    'severity' => 'MEDIUM',
                    'delay' => 12,
                    'status' => 'INVESTIGATING',
                    'desc' => 'German Zoll customs clearance holding shipment for cultural heritage & botanical dye inspection certification.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Jakarta Soekarno-Hatta Cargo Area', 'status' => 'CREATED', 'desc' => 'Air cargo pallet built and security screened.', 'time' => Carbon::now()->subDays(3)],
                    ['milestone' => 25, 'loc' => 'Singapore Changi Air Freight Center', 'status' => 'PICKED_UP', 'desc' => 'Connecting freight flight boarded on SkyBridge 777F.', 'time' => Carbon::now()->subDays(2)],
                    ['milestone' => 50, 'loc' => 'Dubai Al Maktoum Cargo Hub', 'status' => 'IN_TRANSIT', 'desc' => 'Refueling and transit inspection completed.', 'time' => Carbon::now()->subDay()],
                    ['milestone' => 75, 'loc' => 'Frankfurt Air Hub (EDDF)', 'status' => 'IN_TRANSIT', 'desc' => 'En route to Hamburg airport freight depot.', 'time' => Carbon::now()->subHours(6)],
                ]
            ],

            // 3. IN_TRANSIT with WEATHER_DELAY (Jakarta -> Dubai via Air Cargo - Mode AIR)
            [
                'ref' => 'CT-2411-0003',
                'customer' => $custExporter,
                'handler' => $op2,
                'carrier' => 'SKB', // AIR
                'origin' => 'IDJKT',
                'dest' => 'AEDXB',
                'cargo' => 'Perak Bakaran & Silver Filigree Jewelry Bali',
                'weight' => 320.0,
                'volume' => 1.8,
                'dep' => Carbon::now()->subDays(2),
                'arr' => Carbon::now()->addHours(8),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 4,
                'token' => 'sh_tok_dubai_air_silver_119283',
                'item' => ['description' => 'Sterling Silver 925 Handcrafted Jewelry Collections', 'hs' => '7113.11.00', 'qty' => 1200, 'unit' => 'sets', 'val' => 85.0],
                'exception' => [
                    'type' => 'WEATHER_DELAY',
                    'severity' => 'LOW',
                    'delay' => 5,
                    'status' => 'OPEN',
                    'desc' => 'Heavy sandstorm & low visibility holding runway slots at Dubai International Airport.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Jakarta Cargo Freight Terminal', 'status' => 'CREATED', 'desc' => 'Pre-booked on SkyBridge express freight flight SK-901.', 'time' => Carbon::now()->subDays(2)],
                    ['milestone' => 50, 'loc' => 'Indian Subcontinent Airway', 'status' => 'IN_TRANSIT', 'desc' => 'Cruising at Flight Level 360 over Arabian Sea.', 'time' => Carbon::now()->subHours(10)],
                ]
            ],

            // 4. IN_TRANSIT with PORT_CONGESTION (Surabaya -> Los Angeles via Sea)
            [
                'ref' => 'CT-2411-0004',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'PMR',
                'origin' => 'IDSUB',
                'dest' => 'USLAX',
                'cargo' => 'Furnitur Kayu Jati Solid Jepara',
                'weight' => 24500.0,
                'volume' => 64.0,
                'dep' => Carbon::now()->subDays(18),
                'arr' => Carbon::now()->addDays(4),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 20,
                'token' => 'sh_tok_lax_jepara_teak_772819',
                'item' => ['description' => 'FSC Certified Solid Teak Dining Table & Chairs Sets', 'hs' => '9403.60.10', 'qty' => 65, 'unit' => 'sets', 'val' => 1200.0],
                'exception' => [
                    'type' => 'PORT_CONGESTION',
                    'severity' => 'HIGH',
                    'delay' => 28,
                    'status' => 'OPEN',
                    'desc' => 'Severe berth queue and gantry crane maintenance backlog at Port of Los Angeles Pier 400.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Tanjung Perak Container Terminal', 'status' => 'CREATED', 'desc' => '40ft High Cube container sealed.', 'time' => Carbon::now()->subDays(18)],
                    ['milestone' => 25, 'loc' => 'Makassar Strait', 'status' => 'PICKED_UP', 'desc' => 'Navigating eastern Indonesian deepwater corridor.', 'time' => Carbon::now()->subDays(15)],
                    ['milestone' => 50, 'loc' => 'Mid-Pacific Ocean Basin', 'status' => 'IN_TRANSIT', 'desc' => 'Passing Mariana Trench latitude en route to North America.', 'time' => Carbon::now()->subDays(10)],
                    ['milestone' => 75, 'loc' => 'Off the Coast of California', 'status' => 'IN_TRANSIT', 'desc' => 'Vessel slow steaming waiting for harbor pilot boarding.', 'time' => Carbon::now()->subDays(2)],
                ]
            ],

            // 5. IN_TRANSIT with DAMAGED (Lhokseumawe -> Felixstowe via Sea)
            [
                'ref' => 'CT-2411-0005',
                'customer' => $custEu,
                'handler' => $op1,
                'carrier' => 'OCA',
                'origin' => 'IDLSW',
                'dest' => 'GBFXT',
                'cargo' => 'Minyak Kelapa Murni (Virgin Coconut Oil - VCO)',
                'weight' => 21000.0,
                'volume' => 22.0,
                'dep' => Carbon::now()->subDays(12),
                'arr' => Carbon::now()->addDays(9),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 12,
                'token' => 'sh_tok_felixstowe_vco_228193',
                'item' => ['description' => 'Cold Pressed Organic Extra Virgin Coconut Oil in ISO Tank', 'hs' => '1513.11.00', 'qty' => 1, 'unit' => 'iso_tank', 'val' => 48000.0],
                'exception' => [
                    'type' => 'DAMAGED',
                    'severity' => 'HIGH',
                    'delay' => 24,
                    'status' => 'OPEN',
                    'desc' => 'Hydraulic valve pressure gauge anomaly detected on ISO tank during Colombo transshipment.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Krueng Geukueh Lhokseumawe', 'status' => 'CREATED', 'desc' => 'ISO tank loaded and pressure tested.', 'time' => Carbon::now()->subDays(12)],
                    ['milestone' => 25, 'loc' => 'Port of Colombo', 'status' => 'IN_TRANSIT', 'desc' => 'Inspection underway following minor container valve alarm.', 'time' => Carbon::now()->subDays(6)],
                ]
            ],

            // 6. IN_TRANSIT with MISROUTED (Makassar -> Tokyo via Air Cargo - Mode AIR)
            [
                'ref' => 'CT-2411-0006',
                'customer' => $custAsia,
                'handler' => $op2,
                'carrier' => 'SKB', // AIR
                'origin' => 'IDJKT', // Origin JKT for Air Cargo route to TYO
                'dest' => 'JPTYO',
                'cargo' => 'Biji Kakao Fermentasi Prima Sulawesi',
                'weight' => 3100.0,
                'volume' => 7.5,
                'dep' => Carbon::now()->subDays(4),
                'arr' => Carbon::now()->addHours(6),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 8,
                'token' => 'sh_tok_tokyo_air_kakao_338192',
                'item' => ['description' => 'Single Origin Fermented Raw Cocoa Beans Sample Stock', 'hs' => '1801.00.00', 'qty' => 52, 'unit' => 'bags', 'val' => 320.0],
                'exception' => [
                    'type' => 'MISROUTED',
                    'severity' => 'MEDIUM',
                    'delay' => 14,
                    'status' => 'INVESTIGATING',
                    'desc' => 'Pallet inadvertently sorted onto Taipei (TPE) feeder flight; rerouting to Tokyo Haneda within 12 hours.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Jakarta Air Freight Station', 'status' => 'CREATED', 'desc' => 'Air Waybill issued CT-AWB-9921.', 'time' => Carbon::now()->subDays(4)],
                    ['milestone' => 50, 'loc' => 'Taipei Taoyuan Air Freight Hub', 'status' => 'IN_TRANSIT', 'desc' => 'Sorting discrepancy logged. Expedited connecting flight scheduled.', 'time' => Carbon::now()->subHours(18)],
                ]
            ],

            // 7. IN_TRANSIT with DOCUMENTATION_ISSUE (Bitung -> Shanghai via Sea)
            [
                'ref' => 'CT-2411-0007',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'PMR',
                'origin' => 'IDBTG',
                'dest' => 'CNSHA',
                'cargo' => 'Rumput Laut Kering Eucheuma Cottonii',
                'weight' => 26000.0,
                'volume' => 55.0,
                'dep' => Carbon::now()->subDays(8),
                'arr' => Carbon::now()->addDays(3),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 4,
                'token' => 'sh_tok_shanghai_seaweed_449102',
                'item' => ['description' => 'Dried Carrageenan Grade Seaweed Bales', 'hs' => '1212.21.00', 'qty' => 420, 'unit' => 'bales', 'val' => 75.0],
                'exception' => [
                    'type' => 'DOCUMENTATION_ISSUE',
                    'severity' => 'LOW',
                    'delay' => 6,
                    'status' => 'RESOLVED', // One RESOLVED exception as required
                    'desc' => 'Discrepancy in ASEAN-China FTA Form E HS code classification corrected and digital certificate re-uploaded.',
                ],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Bitung Deep Sea Terminal', 'status' => 'CREATED', 'desc' => 'Container sealed and phytosanitary certificate verified.', 'time' => Carbon::now()->subDays(8)],
                    ['milestone' => 25, 'loc' => 'Celebes Sea Corridor', 'status' => 'PICKED_UP', 'desc' => 'Steaming north towards Philippine waters.', 'time' => Carbon::now()->subDays(6)],
                    ['milestone' => 50, 'loc' => 'Luzon Strait', 'status' => 'IN_TRANSIT', 'desc' => 'Revised Form E validated by Shanghai customs digital portal.', 'time' => Carbon::now()->subDays(2)],
                ]
            ],

            // 8. PICKED_UP - Pala & Cengkeh Maluku (Denpasar -> Singapore via Multimodal)
            [
                'ref' => 'CT-2411-0008',
                'customer' => $custExporter,
                'handler' => $op1,
                'carrier' => 'ATL',
                'origin' => 'IDDPS',
                'dest' => 'SGSIN',
                'cargo' => 'Biji Pala & Bunga Cengkeh Organik',
                'weight' => 14000.0,
                'volume' => 28.0,
                'dep' => Carbon::now()->subDays(2),
                'arr' => Carbon::now()->addDays(2),
                'actual_arr' => null,
                'status' => 'PICKED_UP',
                'shift' => 0,
                'token' => 'sh_tok_singapore_spices_551029',
                'item' => ['description' => 'Whole Indonesian Nutmeg with Mace & High-Eugenol Cloves', 'hs' => '0908.11.00', 'qty' => 280, 'unit' => 'sacks', 'val' => 165.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Benoa Port Warehouse', 'status' => 'CREATED', 'desc' => 'Consolidation complete with moisture barrier lining.', 'time' => Carbon::now()->subDays(2)],
                    ['milestone' => 15, 'loc' => 'Benoa Harbor Anchorage', 'status' => 'PICKED_UP', 'desc' => 'Lightering tug transfer to feeder vessel PMR Bali Trader.', 'time' => Carbon::now()->subDay()],
                ]
            ],

            // 9. BOOKED - Gula Aren Organik (Jakarta -> Sydney via Sea)
            [
                'ref' => 'CT-2411-0009',
                'customer' => $custExporter,
                'handler' => $op1,
                'carrier' => 'OCA',
                'origin' => 'IDJKT',
                'dest' => 'AUSYD',
                'cargo' => 'Gula Aren Kristal Alami Organik (Palm Sugar)',
                'weight' => 18500.0,
                'volume' => 32.0,
                'dep' => Carbon::now()->addDays(2),
                'arr' => Carbon::now()->addDays(16),
                'actual_arr' => null,
                'status' => 'BOOKED',
                'shift' => 0,
                'token' => 'sh_tok_sydney_palm_sugar_661928',
                'item' => ['description' => 'Granulated Organic Arenga Palm Sugar (Retail Packaging)', 'hs' => '1702.90.99', 'qty' => 1850, 'unit' => 'cartons', 'val' => 24.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Jakarta Priok Cargo Terminal', 'status' => 'CREATED', 'desc' => 'Export booking confirmed on Oceanic Star voy 4401.', 'time' => Carbon::now()->subDays(1)],
                    ['milestone' => 0, 'loc' => 'Jakarta Priok Staging Yard', 'status' => 'BOOKED', 'desc' => 'Booking accepted. Empty reefer container dispatched for factory stuffing.', 'time' => Carbon::now()->subHours(12)],
                ]
            ],

            // 10. CREATED - Kerajinan Perak Celuk Bali (Denpasar -> New York via Multimodal)
            [
                'ref' => 'CT-2411-0010',
                'customer' => $custExporter,
                'handler' => $op1,
                'carrier' => 'ATL',
                'origin' => 'IDDPS',
                'dest' => 'USNYC',
                'cargo' => 'Kerajinan Ukir Perak & Patung Etnik Bali',
                'weight' => 1200.0,
                'volume' => 6.0,
                'dep' => Carbon::now()->addDays(5),
                'arr' => Carbon::now()->addDays(32),
                'actual_arr' => null,
                'status' => 'CREATED',
                'shift' => 0,
                'token' => 'sh_tok_nyc_balisilver_771829',
                'item' => ['description' => 'Museum Grade Hand-carved Silver Bowls & Sculptures', 'hs' => '7114.11.00', 'qty' => 48, 'unit' => 'wooden_crates', 'val' => 1100.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Denpasar Logistics Hub', 'status' => 'CREATED', 'desc' => 'Initial booking submission and customs declaration drafted.', 'time' => Carbon::now()->subHours(8)],
                ]
            ],

            // 11. IN_TRANSIT - Kopi Robusta Lampung (Surabaya -> Port Klang via Sea)
            [
                'ref' => 'CT-2411-0011',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'NSL',
                'origin' => 'IDSUB',
                'dest' => 'MYPKG',
                'cargo' => 'Kopi Robusta Lampung Grade 2',
                'weight' => 22000.0,
                'volume' => 40.0,
                'dep' => Carbon::now()->subDays(3),
                'arr' => Carbon::now()->addDays(1),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 0,
                'token' => 'sh_tok_klang_coffee_881920',
                'item' => ['description' => 'Commercial Grade Indonesian Robusta Coffee Beans', 'hs' => '0901.11.20', 'qty' => 360, 'unit' => 'bags', 'val' => 175.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Tanjung Perak Port', 'status' => 'CREATED', 'desc' => 'Loaded onto feeder MV Nusantara Perkasa.', 'time' => Carbon::now()->subDays(3)],
                    ['milestone' => 35, 'loc' => 'Java Sea', 'status' => 'IN_TRANSIT', 'desc' => 'Heading toward Karimata Strait.', 'time' => Carbon::now()->subDays(2)],
                    ['milestone' => 70, 'loc' => 'South China Sea / Singapore approaches', 'status' => 'IN_TRANSIT', 'desc' => 'Cleared southern maritime traffic separation scheme.', 'time' => Carbon::now()->subHours(10)],
                ]
            ],

            // 12. DELIVERED - Batik Tradisional Pekalongan (Jakarta -> Mumbai via Sea)
            [
                'ref' => 'CT-2411-0012',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'PMR',
                'origin' => 'IDJKT',
                'dest' => 'INBOM',
                'cargo' => 'Kain Batik Cap Pewarna Alami Pekalongan',
                'weight' => 8400.0,
                'volume' => 24.0,
                'dep' => Carbon::now()->subDays(19),
                'arr' => Carbon::now()->subDays(1),
                'actual_arr' => Carbon::now()->subDays(1),
                'status' => 'DELIVERED',
                'shift' => 0,
                'token' => 'sh_tok_mumbai_batik_991823',
                'item' => ['description' => 'Cotton Printed Batik Sarongs and Traditional Garments', 'hs' => '5208.51.00', 'qty' => 12000, 'unit' => 'meters', 'val' => 4.5],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Tanjung Priok Pier 1', 'status' => 'CREATED', 'desc' => 'Loaded container.', 'time' => Carbon::now()->subDays(19)],
                    ['milestone' => 50, 'loc' => 'Andaman Sea', 'status' => 'IN_TRANSIT', 'desc' => 'Steady cruise at 16 knots.', 'time' => Carbon::now()->subDays(10)],
                    ['milestone' => 100, 'loc' => 'Nhava Sheva Port Mumbai', 'status' => 'DELIVERED', 'desc' => 'Customs import assessment paid; cargo cleared.', 'time' => Carbon::now()->subDays(1)],
                ]
            ],

            // 13. IN_TRANSIT - Biji Kakao Fermentasi (Makassar -> Jeddah via Sea)
            [
                'ref' => 'CT-2411-0013',
                'customer' => $custExporter,
                'handler' => $op1,
                'carrier' => 'NSL',
                'origin' => 'IDMAK',
                'dest' => 'SAJED',
                'cargo' => 'Biji Kakao Organik Sulawesi',
                'weight' => 25000.0,
                'volume' => 45.0,
                'dep' => Carbon::now()->subDays(10),
                'arr' => Carbon::now()->addDays(6),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 0,
                'token' => 'sh_tok_jeddah_kakao_001928',
                'item' => ['description' => 'Fermented Premium Cocoa Beans for Chocolate Manufacturer', 'hs' => '1801.00.00', 'qty' => 415, 'unit' => 'bags', 'val' => 280.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Makassar Port Terminal', 'status' => 'CREATED', 'desc' => 'Container sealed.', 'time' => Carbon::now()->subDays(10)],
                    ['milestone' => 40, 'loc' => 'Arabian Sea Western Basin', 'status' => 'IN_TRANSIT', 'desc' => 'Passing Socotra Island heading for Gulf of Aden.', 'time' => Carbon::now()->subDays(3)],
                ]
            ],

            // 14. IN_TRANSIT - Minyak Atsiri Pala & Nilam (Medan -> Hong Kong via Multimodal)
            [
                'ref' => 'CT-2411-0014',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'ATL',
                'origin' => 'IDBLW',
                'dest' => 'HKHKG',
                'cargo' => 'Minyak Nilam & Minyak Pala Murni Aceh',
                'weight' => 5200.0,
                'volume' => 10.0,
                'dep' => Carbon::now()->subDays(5),
                'arr' => Carbon::now()->addDays(2),
                'actual_arr' => null,
                'status' => 'IN_TRANSIT',
                'shift' => 0,
                'token' => 'sh_tok_hk_essential_oils_112039',
                'item' => ['description' => 'Pure Indonesian Patchouli Oil (Pogostemon Cablin)', 'hs' => '3301.29.90', 'qty' => 26, 'unit' => 'steel_drums', 'val' => 2400.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Belawan Export Gate', 'status' => 'CREATED', 'desc' => 'Dangerous Goods (DG) packing approval granted.', 'time' => Carbon::now()->subDays(5)],
                    ['milestone' => 60, 'loc' => 'Paracel Islands Sector', 'status' => 'IN_TRANSIT', 'desc' => 'En route to Hong Kong Kwai Tsing Container Terminal.', 'time' => Carbon::now()->subDays(1)],
                ]
            ],

            // 15. BOOKED - Kerajinan Rotan & Anyaman Bambu (Surabaya -> Laem Chabang via Sea)
            [
                'ref' => 'CT-2411-0015',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'PMR',
                'origin' => 'IDSUB',
                'dest' => 'THLCB',
                'cargo' => 'Furnitur Rotan Sintetis & Bambu Tradisional',
                'weight' => 9800.0,
                'volume' => 48.0,
                'dep' => Carbon::now()->addDay(),
                'arr' => Carbon::now()->addDays(7),
                'actual_arr' => null,
                'status' => 'BOOKED',
                'shift' => 0,
                'token' => 'sh_tok_laemchabang_rattan_229103',
                'item' => ['description' => 'Handcrafted Eco-Friendly Rattan Lounge Sets', 'hs' => '9401.52.00', 'qty' => 120, 'unit' => 'sets', 'val' => 310.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Tanjung Perak Container Yard', 'status' => 'BOOKED', 'desc' => 'Cargo received and pre-carriage clearance completed.', 'time' => Carbon::now()->subHours(16)],
                ]
            ],

            // 16. CREATED - Rempah & Cengkeh Rajang (Bitung -> Manila via Sea)
            [
                'ref' => 'CT-2411-0016',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'NSL',
                'origin' => 'IDBTG',
                'dest' => 'PHMNL',
                'cargo' => 'Cengkeh & Pala Rajang Kering Minahasa',
                'weight' => 11500.0,
                'volume' => 25.0,
                'dep' => Carbon::now()->addDays(3),
                'arr' => Carbon::now()->addDays(8),
                'actual_arr' => null,
                'status' => 'CREATED',
                'shift' => 0,
                'token' => 'sh_tok_manila_cloves_339102',
                'item' => ['description' => 'Dry Cloves (Syzygium Aromaticum) Sorted Grade A', 'hs' => '0907.10.00', 'qty' => 230, 'unit' => 'sacks', 'val' => 195.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Bitung International Port', 'status' => 'CREATED', 'desc' => 'Customs export notification PEB submitted.', 'time' => Carbon::now()->subHours(4)],
                ]
            ],

            // 17. DELIVERED - Kopi Luwak Asli Gayo (Lhokseumawe -> Tokyo via Sea)
            [
                'ref' => 'CT-2411-0017',
                'customer' => $custAsia,
                'handler' => $op1,
                'carrier' => 'OCA',
                'origin' => 'IDLSW',
                'dest' => 'JPTYO',
                'cargo' => 'Wild Civet Kopi Luwak Specialty Gayo',
                'weight' => 1500.0,
                'volume' => 5.0,
                'dep' => Carbon::now()->subDays(22),
                'arr' => Carbon::now()->subDays(4),
                'actual_arr' => Carbon::now()->subDays(4),
                'status' => 'DELIVERED',
                'shift' => 0,
                'token' => 'sh_tok_tokyo_luwak_448102',
                'item' => ['description' => 'Authenticated Wild Kopi Luwak Roasted Coffee in Vacuum Foil', 'hs' => '0901.21.00', 'qty' => 1500, 'unit' => 'packs', 'val' => 65.0],
                'waypoints' => [
                    ['milestone' => 0, 'loc' => 'Lhokseumawe Cold Storage', 'status' => 'CREATED', 'desc' => 'Certified organic origin sealed.', 'time' => Carbon::now()->subDays(22)],
                    ['milestone' => 50, 'loc' => 'East China Sea', 'status' => 'IN_TRANSIT', 'desc' => 'Approaching Tokyo Bay vessel entrance.', 'time' => Carbon::now()->subDays(10)],
                    ['milestone' => 100, 'loc' => 'Port of Tokyo Oi Container Terminal', 'status' => 'DELIVERED', 'desc' => 'Consignee received shipment.', 'time' => Carbon::now()->subDays(4)],
                ]
            ],
        ];

        foreach ($shipmentsDefinitions as $def) {
            $originLoc = $locationModels[$def['origin']];
            $destLoc = $locationModels[$def['dest']];
            $carrierModel = $carrierModels[$def['carrier']];

            $shipment = Shipment::updateOrCreate(
                ['reference' => $def['ref']],
                [
                    'customer_id' => $def['customer']->id,
                    'handler_id' => $def['handler']->id,
                    'carrier_id' => $carrierModel->id,
                    'origin_id' => $originLoc->id,
                    'destination_id' => $destLoc->id,
                    'cargo_type' => $def['cargo'],
                    'weight_kg' => $def['weight'],
                    'volume_m3' => $def['volume'],
                    'expected_departure' => $def['dep'],
                    'expected_arrival' => $def['arr'],
                    'actual_arrival' => $def['actual_arr'],
                    'manual_shift_hours' => $def['shift'],
                    'status' => $def['status'],
                    'share_token' => $def['token'],
                ]
            );

            // Seed Item
            if (isset($def['item'])) {
                ShipmentItem::updateOrCreate(
                    ['shipment_id' => $shipment->id, 'description' => $def['item']['description']],
                    [
                        'hs_code' => $def['item']['hs'],
                        'quantity' => $def['item']['qty'],
                        'unit' => $def['item']['unit'],
                        'unit_value' => $def['item']['val'],
                        'total_value' => $def['item']['qty'] * $def['item']['val'],
                    ]
                );
            }

            // Seed Exception if specified
            if (isset($def['exception'])) {
                ShipmentException::updateOrCreate(
                    ['shipment_id' => $shipment->id, 'type' => $def['exception']['type']],
                    [
                        'severity' => $def['exception']['severity'],
                        'delay_hours' => $def['exception']['delay'],
                        'status' => $def['exception']['status'],
                        'description' => $def['exception']['desc'],
                        'resolved_at' => $def['exception']['status'] === 'RESOLVED' ? now() : null,
                    ]
                );
            }

            // Seed Waypoint Events
            if (isset($def['waypoints'])) {
                foreach ($def['waypoints'] as $wp) {
                    TrackingEvent::firstOrCreate(
                        [
                            'shipment_id' => $shipment->id,
                            'recorded_at' => $wp['time'],
                            'location_name' => $wp['loc'],
                        ],
                        [
                            'kind' => 'NORMAL',
                            'status_at_time' => $wp['status'],
                            'milestone_percentage' => $wp['milestone'],
                            'description' => $wp['desc'],
                            'latitude' => $originLoc->latitude,
                            'longitude' => $originLoc->longitude,
                        ]
                    );
                }
            }
        }

        // 5. Seed Initial Curated News Items (Real Logistics & Indonesian Export updates)
        $curatedNews = [
            [
                'url' => 'https://cargotrace.test/news/drewry-wci-index-update-2024',
                'title' => 'Drewry World Container Index: Asia-to-Europe Freight Rates Stabilize Amid Suez Rerouting',
                'source' => 'FreightWaves',
                'region' => 'intl',
                'category' => 'Freight Rates',
                'summary' => 'Drewry reports container spot rates on major East-West shipping lanes holding steady as shipping lines manage Cape of Good Hope roundings with adjusted fleet capacity.',
                'image_url' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80',
                'published_at' => Carbon::now()->subHours(5),
            ],
            [
                'url' => 'https://cargotrace.test/news/indonesia-coffee-export-priok-belawan',
                'title' => 'Ekspor Kopi Specialty Gayo & Flores Naik 14% dari Pelabuhan Belawan dan Tanjung Priok',
                'source' => 'Antara Ekonomi',
                'region' => 'id',
                'category' => 'Export Growth',
                'summary' => 'Kementerian Perdagangan mencatat lonjakan permintaan kopi arabika single origin Indonesia ke pasar Uni Eropa dan Jepang menjelang penerapan regulasi EUDR.',
                'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
                'published_at' => Carbon::now()->subHours(12),
            ],
            [
                'url' => 'https://cargotrace.test/news/red-sea-maritime-advisory-chokepoint',
                'title' => 'Red Sea Transit & Malacca Strait Security Advisory: Carriers Maintain Dual Route Operations',
                'source' => 'Supply Chain Dive',
                'region' => 'intl',
                'category' => 'Maritime Security',
                'summary' => 'International Maritime Organization issues updated convoy security guidance for Bab-el-Mandeb while Malacca Strait traffic reports record high vessel density.',
                'image_url' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=600&q=80',
                'published_at' => Carbon::now()->subDay(),
            ],
            [
                'url' => 'https://cargotrace.test/news/inaportnet-digital-customs-indonesia',
                'title' => 'Integrasi INAPORTNET dan National Logistics Ecosystem Percepat Dwelling Time Pelabuhan',
                'source' => 'CNBC Indonesia',
                'region' => 'id',
                'category' => 'Port Innovation',
                'summary' => 'Implementasi sistem satu pintu digital kepelabuhanan di Tanjung Priok dan Tanjung Perak berhasil memangkas proses customs release menjadi di bawah 2 hari kerja.',
                'image_url' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=600&q=80',
                'published_at' => Carbon::now()->subDays(2),
            ],
        ];

        foreach ($curatedNews as $news) {
            NewsItem::updateOrCreate(['url' => $news['url']], $news);
        }
    }
}
