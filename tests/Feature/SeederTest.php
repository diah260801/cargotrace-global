<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_exact_specification_requirements_and_is_idempotent(): void
    {
        // First run
        $this->seed(CargoTraceSeeder::class);

        // Verify Users: 1 Admin, 2 Operators, 3 Customers
        $this->assertEquals(1, User::where('role', 'admin')->count());
        $this->assertEquals(2, User::where('role', 'operator')->count());
        $this->assertEquals(3, User::where('role', 'customer')->count());

        // Verify Locations: 7 Indonesian Origins, at least 16 Destinations
        $this->assertEquals(7, Location::where('is_origin', true)->count());
        $this->assertGreaterThanOrEqual(16, Location::where('is_origin', false)->count());

        // Verify exactly 17 export shipments
        $this->assertEquals(17, Shipment::count());

        // Verify all shipments originate from Indonesia
        $originPortIds = Location::where('is_origin', true)->pluck('id')->toArray();
        $nonIndoOrigins = Shipment::whereNotIn('origin_id', $originPortIds)->count();
        $this->assertEquals(0, $nonIndoOrigins, 'All shipments must originate from Indonesian ports.');

        // Verify all destinations are foreign
        $destPortIds = Location::where('is_origin', false)->pluck('id')->toArray();
        $nonForeignDests = Shipment::whereNotIn('destination_id', $destPortIds)->count();
        $this->assertEquals(0, $nonForeignDests, 'All shipment destinations must be foreign.');

        // Verify exactly 6 exceptions matching each required type
        $requiredExceptionTypes = [
            'CUSTOMS_HOLD',
            'WEATHER_DELAY',
            'PORT_CONGESTION',
            'DAMAGED',
            'MISROUTED',
            'DOCUMENTATION_ISSUE',
        ];

        $this->assertEquals(6, ShipmentException::count());
        foreach ($requiredExceptionTypes as $type) {
            $this->assertEquals(1, ShipmentException::where('type', $type)->count(), "Exception type [{$type}] must exist exactly once.");
        }

        // Run seeder second time to verify idempotency (no duplication)
        $this->seed(CargoTraceSeeder::class);

        $this->assertEquals(17, Shipment::count());
        $this->assertEquals(6, ShipmentException::count());
        $this->assertEquals(6, User::count());
        $this->assertEquals(26, Location::count());
    }
}
