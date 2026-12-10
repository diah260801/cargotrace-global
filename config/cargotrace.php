<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CargoTrace Global Enterprise Configuration
    |--------------------------------------------------------------------------
    |
    | Global visibility, maritime chokepoints, verified RSS feeds,
    | foreign exchange rates, and ESG decarbonization factors.
    |
    */

    'delays' => [
        'low_max_hours' => (int) env('CARGO_DELAY_LOW_MAX_HOURS', 6),
        'threshold_hours' => (int) env('CARGO_DELAY_THRESHOLD_HOURS', 18),
        'scenario' => env('CARGO_GROUP_SCENARIO', 'B'), // A = 12h, B = 18h, C = 24h
    ],

    'news' => [
        'feeds' => [
            // === DALAM NEGERI (INDONESIA) - TERKINI & VIRAL ===
            [
                'name' => 'Google News Top Indonesia',
                'url' => 'https://news.google.com/rss?hl=id&gl=ID&ceid=ID:id',
                'region' => 'id',
                'category' => 'Viral Indonesia',
                'is_top_feed' => true,
                'use_item_source' => true,
            ],
            [
                'name' => 'Antara Top News',
                'url' => 'https://www.antaranews.com/rss/top-news.xml',
                'region' => 'id',
                'category' => 'Populer Indonesia',
                'is_top_feed' => true,
            ],
            [
                'name' => 'Antara Terkini',
                'url' => 'https://www.antaranews.com/rss/terkini.xml',
                'region' => 'id',
                'category' => 'Berita Terkini',
                'is_top_feed' => true,
            ],
            [
                'name' => 'CNN Indonesia Nasional',
                'url' => 'https://www.cnnindonesia.com/nasional/rss',
                'region' => 'id',
                'category' => 'Nasional',
                'is_top_feed' => true,
            ],
            [
                'name' => 'CNN Indonesia Ekonomi',
                'url' => 'https://www.cnnindonesia.com/ekonomi/rss',
                'region' => 'id',
                'category' => 'Ekonomi dan Bisnis',
                'is_top_feed' => true,
            ],
            [
                'name' => 'CNN Indonesia Teknologi',
                'url' => 'https://www.cnnindonesia.com/teknologi/rss',
                'region' => 'id',
                'category' => 'Teknologi dan AI',
            ],
            [
                'name' => 'CNN Indonesia Hiburan',
                'url' => 'https://www.cnnindonesia.com/hiburan/rss',
                'region' => 'id',
                'category' => 'Artis dan Selebriti',
            ],
            [
                'name' => 'CNBC Indonesia Terkini',
                'url' => 'https://www.cnbcindonesia.com/news/rss',
                'region' => 'id',
                'category' => 'Ekonomi dan Bisnis',
                'is_top_feed' => true,
            ],
            [
                'name' => 'Antara Ekonomi',
                'url' => 'https://www.antaranews.com/rss/ekonomi.xml',
                'region' => 'id',
                'category' => 'Ekonomi dan Bisnis',
            ],
            [
                'name' => 'Antara Politik',
                'url' => 'https://www.antaranews.com/rss/politik.xml',
                'region' => 'id',
                'category' => 'Politik Indonesia',
            ],
            [
                'name' => 'Antara Teknologi',
                'url' => 'https://www.antaranews.com/rss/tekno.xml',
                'region' => 'id',
                'category' => 'Teknologi dan AI',
            ],
            [
                'name' => 'Antara Hiburan',
                'url' => 'https://www.antaranews.com/rss/hiburan.xml',
                'region' => 'id',
                'category' => 'Artis dan Selebriti',
            ],
            [
                'name' => 'Antara Olahraga',
                'url' => 'https://www.antaranews.com/rss/olahraga.xml',
                'region' => 'id',
                'category' => 'Olahraga',
            ],

            // === LUAR NEGERI (INTERNASIONAL) - BREAKING, VIRAL & LOGISTIK ===
            [
                'name' => 'Google News Global Viral',
                'url' => 'https://news.google.com/rss/headlines/section/topic/WORLD?hl=en-US&gl=US&ceid=US:en',
                'region' => 'intl',
                'category' => 'Global Top Stories',
                'is_top_feed' => true,
                'use_item_source' => true,
            ],
            [
                'name' => 'BBC Top Stories',
                'url' => 'https://feeds.bbci.co.uk/news/rss.xml',
                'region' => 'intl',
                'category' => 'Global Top Stories',
                'is_top_feed' => true,
            ],
            [
                'name' => 'BBC World',
                'url' => 'https://feeds.bbci.co.uk/news/world/rss.xml',
                'region' => 'intl',
                'category' => 'Berita Dunia',
                'is_top_feed' => true,
            ],
            [
                'name' => 'CNN Internasional (ID)',
                'url' => 'https://www.cnnindonesia.com/internasional/rss',
                'region' => 'intl',
                'category' => 'Berita Dunia',
                'is_top_feed' => true,
            ],
            [
                'name' => 'NYTimes World',
                'url' => 'https://rss.nytimes.com/services/xml/rss/nyt/World.xml',
                'region' => 'intl',
                'category' => 'Berita Dunia',
                'is_top_feed' => true,
            ],
            [
                'name' => 'Al Jazeera Global',
                'url' => 'https://www.aljazeera.com/xml/rss/all.xml',
                'region' => 'intl',
                'category' => 'Politik Dunia',
                'is_top_feed' => true,
            ],
            [
                'name' => 'The Guardian World',
                'url' => 'https://www.theguardian.com/world/rss',
                'region' => 'intl',
                'category' => 'Berita Dunia',
            ],
            [
                'name' => 'BBC Business',
                'url' => 'https://feeds.bbci.co.uk/news/business/rss.xml',
                'region' => 'intl',
                'category' => 'Ekonomi dan Bisnis',
            ],
            [
                'name' => 'BBC Technology',
                'url' => 'https://feeds.bbci.co.uk/news/technology/rss.xml',
                'region' => 'intl',
                'category' => 'Teknologi dan AI',
            ],
            [
                'name' => 'BBC Entertainment',
                'url' => 'https://feeds.bbci.co.uk/news/entertainment_and_arts/rss.xml',
                'region' => 'intl',
                'category' => 'Entertainment',
            ],
            [
                'name' => 'FreightWaves',
                'url' => 'https://www.freightwaves.com/feed',
                'region' => 'intl',
                'category' => 'Transportasi dan Logistik',
            ],
            [
                'name' => 'Supply Chain Dive',
                'url' => 'https://www.supplychaindive.com/feeds/news/',
                'region' => 'intl',
                'category' => 'Transportasi dan Logistik',
            ],
            [
                'name' => 'gCaptain',
                'url' => 'https://gcaptain.com/feed/',
                'region' => 'intl',
                'category' => 'Transportasi dan Logistik',
            ],
            [
                'name' => 'The Loadstar',
                'url' => 'https://theloadstar.com/feed/',
                'region' => 'intl',
                'category' => 'Transportasi dan Logistik',
            ],
        ],
        'keywords' => [
            'ship', 'cargo', 'container', 'port', 'freight', 'export', 'import',
            'logistics', 'vessel', 'suez', 'panama', 'red sea', 'air cargo',
            'pelabuhan', 'ekspor', 'impor', 'kontainer', 'kapal', 'logistik', 'bea cukai',
            'malacca', 'hormuz', 'eudr', 'carrier', 'tariff', 'terminal'
        ],
        'auto_refresh_minutes' => 10,
        'max_items' => 360,
        'http_timeout_seconds' => 4,
    ],

    // Verified Maritime Strategic Chokepoints
    'chokepoints' => [
        [
            'code' => 'MALACCA',
            'name' => 'Strait of Malacca',
            'region' => 'Indonesia / Malaysia / Singapore',
            'lat' => 2.5000,
            'lon' => 101.5000,
            'status' => 'NORMAL',
            'traffic' => 'High Vessel Density (~84,000 ships/year)',
            'advisory' => 'Clear passage with standard TSS (Traffic Separation Scheme) radar watch.',
            'keywords' => ['malacca', 'selat malaka', 'singapore strait', 'tanjung priok', 'belawan'],
        ],
        [
            'code' => 'SUEZ',
            'name' => 'Suez Canal',
            'region' => 'Egypt / Red Sea Entrance',
            'lat' => 29.9700,
            'lon' => 32.5500,
            'status' => 'CONGESTED',
            'traffic' => 'Selective Convoys / Cape Rerouting',
            'advisory' => 'Major container lines rerouting via Cape of Good Hope (+10-14 days transit).',
            'keywords' => ['suez', 'red sea', 'laut merah', 'egypt', 'houthi', 'bab-el-mandeb'],
        ],
        [
            'code' => 'BAB_EL_MANDEB',
            'name' => 'Bab-el-Mandeb Strait',
            'region' => 'Yemen / Djibouti / Red Sea',
            'lat' => 12.5800,
            'lon' => 43.3300,
            'status' => 'ALERT',
            'traffic' => 'Armed Escort Convoys Active',
            'advisory' => 'High security alert zone. Mandatory AIS security reporting for commercial fleets.',
            'keywords' => ['bab-el-mandeb', 'yemen', 'aden', 'red sea', 'houthi'],
        ],
        [
            'code' => 'PANAMA',
            'name' => 'Panama Canal',
            'region' => 'Central America',
            'lat' => 9.0800,
            'lon' => -79.6800,
            'status' => 'NORMAL',
            'traffic' => 'Draft Depth 50 ft Restored',
            'advisory' => 'Gatun Lake reservoir levels normalized; daily transit slots at 36 vessels.',
            'keywords' => ['panama', 'gatun lake', 'canal'],
        ],
        [
            'code' => 'HORMUZ',
            'name' => 'Strait of Hormuz',
            'region' => 'Persian Gulf / UAE / Oman',
            'lat' => 26.5600,
            'lon' => 56.2500,
            'status' => 'MONITORED',
            'traffic' => 'Heavy Tanker & Feeder Traffic',
            'advisory' => 'Heightened surveillance near UAE territorial waters. Radio clearance mandatory.',
            'keywords' => ['hormuz', 'persian gulf', 'dubai', 'uae', 'oman', 'saudi'],
        ],
    ],

    // Verified Benchmark Container Indices & Market Rates (Quotes verified from Drewry & World Bank)
    'market_benchmarks' => [
        'drewry_wci_composite' => [
            'value' => 3216,
            'currency' => 'USD',
            'unit' => 'per 40ft container',
            'change' => '+1.2%',
            'source' => 'Drewry World Container Index',
            'date' => '20 Nov 2026',
        ],
        'bunker_vlsfo_singapore' => [
            'value' => 618.50,
            'currency' => 'USD',
            'unit' => 'per metric ton',
            'change' => '-0.8%',
            'source' => 'Singapore Marine Fuel Exchange',
            'date' => '21 Nov 2026',
        ],
    ],

    'co2_emission_factors' => [
        // grams of CO2 per ton-km (Clean Cargo Working Group & IMO standards)
        'SEA' => 16.0,
        'AIR' => 500.0,
        'TRUCK' => 95.0,
        'MULTIMODAL' => 62.0,
    ],

    'map' => [
        'dark_base_url' => env('CARGOTRACE_DARK_TILE_URL', 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}'),
        'dark_ref_url' => env('CARGOTRACE_DARK_REF_URL', 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}'),
        'satellite_url' => 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        'osm_url' => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    ],

    'carriers' => [
        'NSL' => ['name' => 'Nusantara Lines', 'mode' => 'SEA', 'fleet' => 'Container Vessels'],
        'PMR' => ['name' => 'Pacific Meridian', 'mode' => 'SEA', 'fleet' => 'Bulk & Box Carriers'],
        'OCA' => ['name' => 'Oceanic Arrow', 'mode' => 'SEA', 'fleet' => 'Ultra Large Container Ships'],
        'SKB' => ['name' => 'SkyBridge Cargo', 'mode' => 'AIR', 'fleet' => 'Boeing 777F & 747-8F'],
        'NTR' => ['name' => 'Nusantara Overland Trucking', 'mode' => 'TRUCK', 'fleet' => 'Overland Box & Reefer Trucks'],
        'ATL' => ['name' => 'Atlas Freight', 'mode' => 'MULTIMODAL', 'fleet' => 'Feeder Sea + Air Rail'],
    ],

    'incoterms' => [
        'FOB' => 'Free On Board (Penjual menanggung biaya muat hingga kapal di pelabuhan asal Indonesia)',
        'CIF' => 'Cost, Insurance and Freight (Penjual menanggung ongkos kirim dan asuransi maritim hingga pelabuhan tujuan)',
        'EXW' => 'Ex Works (Pembeli mengambil barang langsung di gudang pabrik penjual)',
        'DDP' => 'Delivered Duty Paid (Penjual menanggung seluruh biaya termasuk bea cukai dan pajak impor di negara tujuan)',
    ],
];
