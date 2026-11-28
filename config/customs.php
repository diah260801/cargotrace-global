<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Customs & Compliance Checklists per Region / Destination Country
    |--------------------------------------------------------------------------
    |
    | Note: For educational and simulation purposes only (simulasi edukasi,
    | bukan dokumen hukum resmi).
    |
    */

    'regions' => [
        'EU' => [
            'name' => 'European Union (Rotterdam, Hamburg, Felixstowe)',
            'currency' => 'EUR',
            'average_duty' => '4.5%',
            'vat' => '21.0%',
            'checklist' => [
                'EORI Registration Number verified for consignee',
                'EUR.1 Certificate of Origin (Form AK/EU GSP)',
                'EU Deforestation Regulation (EUDR) Traceability Due Diligence',
                'CE Conformity Declaration (if industrial/machinery cargo)',
                'Phytosanitary Certificate (Plant Quarantine Agency Indonesia)',
                'Import Control System 2 (ICS2) Safety and Security Declaration',
            ],
            'special_notes' => 'Requires CBAM compliance for high carbon metals/fertilizers.',
        ],
        'US' => [
            'name' => 'United States of America (Los Angeles, New York)',
            'currency' => 'USD',
            'average_duty' => '3.8%',
            'vat' => '0% (State Sales Tax applies)',
            'checklist' => [
                'Importer Security Filing (ISF 10+2) transmitted 24h prior to vessel loading',
                'Automated Manifest System (AMS) Sea Filing completed',
                'FDA Prior Notice & Bioterrorism Act facility registration (food/agricultural items)',
                'Customs Form CBP 3461 & 7501 Entry Summary',
                'Lacey Act Plant Declaration (for Jepara Teak Furniture)',
                'Continuous Customs Bond verification',
            ],
            'special_notes' => 'Severe penalties if ISF 10+2 is submitted late after vessel departure.',
        ],
        'AU' => [
            'name' => 'Australia (Sydney)',
            'currency' => 'AUD',
            'average_duty' => '5.0%',
            'vat' => '10.0% GST',
            'checklist' => [
                'BICON Import Permit check with Department of Agriculture, Fisheries and Forestry',
                'BMSB (Brown Marmorated Stink Bug) seasonal treatment & declaration',
                'ISPM 15 Heat-Treated Wood Packaging Certification',
                'Quarantine Packing Declaration',
                'IA-CEPA (Indonesia-Australia Comprehensive Economic Partnership) Certificate of Origin',
            ],
            'special_notes' => 'Zero tariffs for 99% of Indonesian originating products under IA-CEPA.',
        ],
        'GULF' => [
            'name' => 'Gulf Cooperation Council (Dubai, Jeddah)',
            'currency' => 'AED / SAR',
            'average_duty' => '5.0%',
            'vat' => '5.0% - 15.0%',
            'checklist' => [
                'SABER Platform Product & Shipment Certificate of Conformity (Saudi)',
                'Halal Certification recognized by SFDA / ESMA (food & consumables)',
                'Legalized Commercial Invoice & Chamber of Commerce Certificate of Origin',
                'Bilingual Arabic/English product labeling compliance',
                'Radiation inspection certificate (for food crops/spices)',
            ],
            'special_notes' => 'Strict port inspection on food expiry dates (minimum 6 months remaining).',
        ],
        'ASIA' => [
            'name' => 'East & Southeast Asia (Singapore, Port Klang, Shanghai, Tokyo, Bangkok, Manila)',
            'currency' => 'SGD / MYR / CNY / JPY / THB / PHP',
            'average_duty' => '0% - 6.0%',
            'vat' => '7% - 13%',
            'checklist' => [
                'ASEAN Free Trade Agreement Form D (for ASEAN partners) or Form E (for China)',
                'Certificate of Analysis (COA) from certified testing laboratory',
                'Non-wooden pallet declaration or fumigation stamp',
                'Bilingual shipping marks & dangerous goods DG declaration (if applicable)',
                'Customs advance cargo declaration (e.g., Japan Nippon Automated Cargo Clearance NACCS)',
            ],
            'special_notes' => 'Enjoy 0% import preferential tariffs within ASEAN under ATIGA.',
        ],
    ],
];
