<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $truckCarrier = Carrier::where('mode', 'TRUCK')->first();
        $customer = User::where('role', 'customer')->first();
        $operator = User::where('role', 'operator')->first();
        $jakarta = Location::where('code', 'IDJKT')->first();
        $surabaya = Location::where('code', 'IDSUB')->first();
        $bandung = Location::where('code', 'IDBDG')->first();
        $semarang = Location::where('code', 'IDSRG')->first();

        if (! $truckCarrier || ! $customer || ! $jakarta || ! $bandung) {
            return;
        }

        $truckSamples = [
            [
                'reference' => 'EXP-TRK-001',
                'origin' => $jakarta,
                'destination' => $bandung,
                'cargo_type' => 'Kopi Gayo & Tekstil Pre-Carriage Darat',
                'weight_kg' => 2400,
                'volume_m3' => 6.5,
                'status' => 'IN_TRANSIT',
                'milestone' => 60,
                'note' => 'Armada truk NTR sedang dalam perjalanan darat menuju Gedebage Hub Bandung.',
            ],
            [
                'reference' => 'EXP-TRK-002',
                'origin' => $surabaya ?? $jakarta,
                'destination' => $semarang ?? $bandung,
                'cargo_type' => 'Baju Batik Solo & Kerajinan Ekspor (Jalur Darat)',
                'weight_kg' => 1650,
                'volume_m3' => 4.2,
                'status' => 'BOOKED',
                'milestone' => 15,
                'note' => 'Jadwal truk darat NTR dikonfirmasi untuk pengangkutan ke hub Semarang.',
            ],
        ];

        foreach ($truckSamples as $sample) {
            if (Shipment::where('reference', $sample['reference'])->exists()) {
                continue;
            }

            $shipment = new Shipment([
                'reference' => $sample['reference'],
                'customer_id' => $customer->id,
                'handler_id' => $operator?->id,
                'carrier_id' => $truckCarrier->id,
                'origin_id' => $sample['origin']->id,
                'destination_id' => $sample['destination']->id,
                'cargo_type' => $sample['cargo_type'],
                'weight_kg' => $sample['weight_kg'],
                'volume_m3' => $sample['volume_m3'],
                'expected_departure' => now()->subHours(4),
                'expected_arrival' => now()->addHours(12),
                'share_token' => Str::random(24),
            ]);
            $shipment->status = $sample['status'];
            $shipment->save();

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'kind' => 'NORMAL',
                'status_at_time' => $sample['status'],
                'location_name' => $sample['origin']->name,
                'latitude' => $sample['origin']->latitude,
                'longitude' => $sample['origin']->longitude,
                'milestone_percentage' => $sample['milestone'],
                'description' => $sample['note'],
                'recorded_at' => now()->subHours(2),
            ]);
        }
    }

    public function down(): void
    {
        // Preserve demo/shipment records on rollback
    }
};
