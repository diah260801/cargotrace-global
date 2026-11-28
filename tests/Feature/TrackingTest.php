<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_tracking_rejects_invalid_state_transition(): void
    {
        $admin = User::where('role', 'admin')->first();
        $trackingService = app(\App\Services\TrackingService::class);

        // Pick a shipment in CREATED
        $shipment = Shipment::where('status', 'CREATED')->first();
        $this->assertNotNull($shipment);

        // CREATED -> DELIVERED directly is not allowed (must go BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED)
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid status transition');

        $trackingService->recordEvent($shipment, [
            'status_at_time' => 'DELIVERED',
            'location_name' => 'Direct Jump Attempt',
            'description' => 'Should fail',
            'recorded_at' => now(),
        ], $admin);
    }

    public function test_tracking_rejects_timestamp_earlier_than_previous_event(): void
    {
        $admin = User::where('role', 'admin')->first();
        $trackingService = app(\App\Services\TrackingService::class);

        $shipment = Shipment::where('status', 'IN_TRANSIT')->first();
        $latestEvent = $shipment->trackingEvents()->orderBy('recorded_at', 'desc')->first();
        $this->assertNotNull($latestEvent);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('cannot be earlier than previous event');

        // Backward timestamp
        $earlierTime = \Carbon\Carbon::parse($latestEvent->recorded_at)->subDay();

        $trackingService->recordEvent($shipment, [
            'status_at_time' => 'IN_TRANSIT',
            'location_name' => 'Time Machine Port',
            'description' => 'Should fail backward timestamp',
            'recorded_at' => $earlierTime,
        ], $admin);
    }

    public function test_tracking_event_is_strictly_append_only(): void
    {
        $admin = User::where('role', 'admin')->first();
        $trackingService = app(\App\Services\TrackingService::class);

        $shipment = Shipment::where('status', 'CREATED')->first();
        $initialCount = $shipment->trackingEvents()->count();

        $trackingService->recordEvent($shipment, [
            'status_at_time' => 'BOOKED',
            'location_name' => 'Tanjung Priok Container Yard',
            'description' => 'Container booking secured',
            'recorded_at' => now()->addHour(),
        ], $admin);

        $this->assertEquals($initialCount + 1, $shipment->trackingEvents()->count());
    }
}
