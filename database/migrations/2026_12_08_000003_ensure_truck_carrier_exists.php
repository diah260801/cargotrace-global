<?php

use App\Models\Carrier;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Carrier::firstOrCreate(
            ['code' => 'NTR'],
            [
                'name' => 'Nusantara Overland Trucking',
                'mode' => 'TRUCK',
                'contact' => 'dispatch@nusantaratrucking.id',
                'active' => true,
            ]
        );
    }

    public function down(): void
    {
        // Keep existing carrier data safe on rollback if shipments reference it
    }
};
