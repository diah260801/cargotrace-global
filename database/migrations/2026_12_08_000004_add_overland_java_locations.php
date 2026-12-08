<?php

use App\Models\Location;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $hubs = [
            [
                'code' => 'IDBDG',
                'name' => 'Bandung Inland Logistics Hub (Gedebage)',
                'city' => 'Bandung',
                'country_code' => 'ID',
                'country_name' => 'Indonesia',
                'latitude' => -6.9445,
                'longitude' => 107.6931,
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
                'customs_duty_rate' => 0.0,
                'is_origin' => false,
            ],
            [
                'code' => 'IDSRG',
                'name' => 'Semarang Overland Hub (Tanjung Emas)',
                'city' => 'Semarang',
                'country_code' => 'ID',
                'country_name' => 'Indonesia',
                'latitude' => -6.9488,
                'longitude' => 110.4272,
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
                'customs_duty_rate' => 0.0,
                'is_origin' => false,
            ],
            [
                'code' => 'IDCRB',
                'name' => 'Cirebon Craft & Logistics Hub',
                'city' => 'Cirebon',
                'country_code' => 'ID',
                'country_name' => 'Indonesia',
                'latitude' => -6.7063,
                'longitude' => 108.5570,
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
                'customs_duty_rate' => 0.0,
                'is_origin' => false,
            ],
        ];

        foreach ($hubs as $hub) {
            Location::firstOrCreate(['code' => $hub['code']], $hub);
        }
    }

    public function down(): void
    {
        // Keep location records safe if shipments reference them
    }
};
