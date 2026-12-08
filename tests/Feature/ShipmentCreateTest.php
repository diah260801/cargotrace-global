<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_can_create_shipment_assigned_to_customer_and_linked_to_order(): void
    {
        $this->seed(CargoTraceSeeder::class);

        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $origin = Location::where('is_origin', true)->firstOrFail();
        $destination = Location::where('is_origin', false)->firstOrFail();
        $carrier = Carrier::where('active', true)->firstOrFail();

        $order = Order::create([
            'order_number' => 'ORD-SHIP-TEST-01',
            'user_id' => $customer->id,
            'recipient_name' => $customer->name,
            'recipient_phone' => '08123456789',
            'destination_country' => $destination->country_name,
            'shipping_address' => 'Port of Destination',
            'subtotal_amount' => 1000000,
            'shipping_fee' => 250000,
            'total_amount' => 1250000,
            'status' => 'PAID',
            'payment_status' => 'VERIFIED',
        ]);

        $response = $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'order_id' => $order->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'carrier_id' => $carrier->id,
            'initial_status' => 'BOOKED',
            'cargo_type' => 'Biji Kopi Gayo Arabika',
            'weight_kg' => 1200,
            'volume_m3' => 4.5,
            'expected_departure' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(15)->format('Y-m-d\TH:i'),
            'item_description' => 'Karung Kopi Gayo 50kg',
            'quantity' => 24,
            'unit' => 'karung',
            'unit_value' => 500,
        ]);

        $shipment = Shipment::latest('id')->first();
        $this->assertNotNull($shipment);
        $response->assertRedirect(route('shipments.show', $shipment->id));

        $this->assertSame($customer->id, $shipment->customer_id);
        $this->assertSame($operator->id, $shipment->handler_id);
        $this->assertSame($order->id, $shipment->order_id);
        $this->assertSame('BOOKED', $shipment->status);
        $this->assertNotNull($shipment->share_token);

        // Order linked and status updated
        $this->assertSame($shipment->id, $order->fresh()->shipment_id);
        $this->assertSame('SIAP_DIKIRIM', $order->fresh()->status);

        // Visible in Operator list, Customer list, and Public Tracking
        $this->actingAs($operator)->get('/shipments')->assertStatus(200)->assertSee($shipment->reference);
        $this->actingAs($customer)->get('/shipments')->assertStatus(200)->assertSee($shipment->reference);
        $this->get("/track/{$shipment->share_token}")->assertStatus(200)->assertSee($shipment->reference);
    }

    public function test_invalid_shipment_payload_fails_validation_and_does_not_save(): void
    {
        $this->seed(CargoTraceSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $initialCount = Shipment::count();

        $this->actingAs($operator)
            ->from('/shipments/create')
            ->post('/shipments', [
                'cargo_type' => '',
                'weight_kg' => 0,
            ])
            ->assertRedirect('/shipments/create')
            ->assertSessionHasErrors(['origin_id', 'destination_id', 'carrier_id', 'cargo_type', 'weight_kg']);

        $this->assertSame($initialCount, Shipment::count());
    }

    public function test_truck_transport_mode_can_be_created_and_returned_by_map_api(): void
    {
        $this->seed(CargoTraceSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $origin = Location::where('is_origin', true)->firstOrFail();
        $destination = Location::where('is_origin', false)->firstOrFail();
        $truckCarrier = Carrier::where('mode', 'TRUCK')->firstOrFail();

        $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'carrier_id' => $truckCarrier->id,
            'initial_status' => 'CREATED',
            'cargo_type' => 'Batik Solo Ekspor Darat',
            'weight_kg' => 500,
            'volume_m3' => 2.5,
            'expected_departure' => now()->addDay()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(4)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $res = $this->actingAs($operator)->getJson('/api/map/shipments?mode=TRUCK')->assertStatus(200);
        $point = collect($res->json('features'))->first(fn ($f) => ($f['geometry']['type'] ?? '') === 'Point');
        $this->assertNotNull($point);
        $this->assertSame('TRUCK', $point['properties']['mode']);
        $this->assertSame('truck', $point['properties']['icon']);
    }

    public function test_operator_can_record_tracking_event_via_web_and_customer_is_forbidden(): void
    {
        $this->seed(CargoTraceSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $origin = Location::where('is_origin', true)->firstOrFail();
        $destination = Location::where('is_origin', false)->firstOrFail();
        $carrier = Carrier::where('mode', 'TRUCK')->firstOrFail();

        $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'carrier_id' => $carrier->id,
            'initial_status' => 'BOOKED',
            'cargo_type' => 'Kopi Gayo Darat',
            'weight_kg' => 800,
            'volume_m3' => 3.0,
            'expected_departure' => now()->addDay()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(5)->format('Y-m-d\TH:i'),
        ]);

        $shipment = Shipment::latest('id')->firstOrFail();

        // Customer cannot record tracking event
        $this->actingAs($customer)
            ->post("/shipments/{$shipment->id}/tracking", [
                'status_at_time' => 'PICKED_UP',
                'location_name' => 'Jakarta',
                'description' => 'Should fail',
            ])
            ->assertStatus(403);

        // Assigned Operator advances status BOOKED -> PICKED_UP
        $this->actingAs($operator)
            ->post("/shipments/{$shipment->id}/tracking", [
                'status_at_time' => 'PICKED_UP',
                'location_name' => 'Terminal Kargo Jakarta',
                'description' => 'Barang diambil oleh armada truk NTR.',
            ])
            ->assertRedirect();

        $this->assertSame('PICKED_UP', $shipment->fresh()->status);
    }
}
