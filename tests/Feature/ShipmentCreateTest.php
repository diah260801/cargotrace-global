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

    public function test_truck_transport_mode_uses_osrm_road_routing_and_handles_disconnected_routes(): void
    {
        $this->seed(CargoTraceSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $bandung = Location::where('code', 'IDBDG')->firstOrFail();
        $rotterdam = Location::where('code', 'NLRTM')->firstOrFail();
        $truckCarrier = Carrier::where('mode', 'TRUCK')->firstOrFail();

        // 1. Connected Java overland route via mocked OSRM road geometry
        \Illuminate\Support\Facades\Http::fake([
            'router.project-osrm.org/*' => \Illuminate\Support\Facades\Http::response([
                'code' => 'Ok',
                'routes' => [[
                    'distance' => 152400,
                    'geometry' => [
                        'type' => 'LineString',
                        'coordinates' => [
                            [106.8833, -6.1044],
                            [107.1500, -6.4000],
                            [107.4500, -6.7000],
                            [107.6931, -6.9445],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'origin_id' => $origin->id,
            'destination_id' => $bandung->id,
            'carrier_id' => $truckCarrier->id,
            'initial_status' => 'IN_TRANSIT' === 'CREATED' ? 'CREATED' : 'BOOKED',
            'cargo_type' => 'Batik Solo Ekspor Darat',
            'weight_kg' => 500,
            'volume_m3' => 2.5,
            'expected_departure' => now()->addDay()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $res = $this->actingAs($operator)->getJson('/api/map/shipments?mode=TRUCK')->assertStatus(200);
        $features = collect($res->json('features'));
        $point = $features->first(fn ($f) => ($f['geometry']['type'] ?? '') === 'Point');
        $line = $features->first(fn ($f) => ($f['geometry']['type'] ?? '') === 'LineString');

        $this->assertNotNull($point);
        $this->assertNotNull($line);
        $this->assertSame('TRUCK', $point['properties']['mode']);
        $this->assertSame('truck', $point['properties']['icon']);
        $this->assertTrue($point['properties']['route_available']);
        $this->assertSame(152.4, $point['properties']['route_distance_km']);

        // 2. Disconnected across-ocean location for TRUCK must NOT draw straight line
        $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'origin_id' => $origin->id,
            'destination_id' => $rotterdam->id,
            'carrier_id' => $truckCarrier->id,
            'initial_status' => 'CREATED',
            'cargo_type' => 'Test Disconnected Truck',
            'weight_kg' => 300,
            'volume_m3' => 1.5,
            'expected_departure' => now()->addDay()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(5)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $resAll = $this->actingAs($operator)->getJson('/api/map/shipments?mode=TRUCK')->assertStatus(200);
        $disconnPoint = collect($resAll->json('features'))->first(
            fn ($f) => ($f['geometry']['type'] ?? '') === 'Point' && ($f['properties']['cargo'] ?? '') === 'Test Disconnected Truck'
        );
        $this->assertNotNull($disconnPoint);
        $this->assertFalse($disconnPoint['properties']['route_available']);
        $this->assertStringContainsString('Rute darat belum tersedia', $disconnPoint['properties']['route_note']);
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

    public function test_dashboard_single_store_reflects_truck_status_and_eta_updates_and_hides_module_guide_panel(): void
    {
        $this->seed(CargoTraceSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $bandung = Location::where('code', 'IDBDG')->firstOrFail();
        $truckCarrier = Carrier::where('mode', 'TRUCK')->firstOrFail();

        \Illuminate\Support\Facades\Http::fake([
            'router.project-osrm.org/*' => \Illuminate\Support\Facades\Http::response([
                'code' => 'Ok',
                'routes' => [[
                    'distance' => 150000,
                    'geometry' => [
                        'type' => 'LineString',
                        'coordinates' => [
                            [106.8833, -6.1044],
                            [107.6931, -6.9445],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        // 1. Dashboard removes "Perbedaan Fungsi Modul" panel
        $this->actingAs($operator)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertDontSee('Perbedaan Fungsi Modul')
            ->assertDontSee('Buka Direktori Shipments Lengkap')
            ->assertSee('CARGOTRACE_SHIPMENTS');

        // 2. Create TRUCK shipment
        $this->actingAs($operator)->post('/shipments', [
            'customer_id' => $customer->id,
            'origin_id' => $origin->id,
            'destination_id' => $bandung->id,
            'carrier_id' => $truckCarrier->id,
            'initial_status' => 'BOOKED',
            'cargo_type' => 'Kopi Gayo Pre-Carriage',
            'weight_kg' => 2000,
            'volume_m3' => 5.0,
            'expected_departure' => now()->addHour()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addHours(10)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $shipment = Shipment::latest('id')->firstOrFail();

        // 3. Advance status & shift ETA (+10h => MEDIUM delay)
        $this->actingAs($operator)->post("/shipments/{$shipment->id}/tracking", [
            'status_at_time' => 'PICKED_UP',
            'location_name' => 'Jakarta Hub',
            'description' => 'Picked up by NTR truck',
        ]);
        $shipment->update(['manual_shift_hours' => 10]);

        // 4. Verify single store endpoint, map API, and Shipments directory all reflect updated state
        $storeRes = $this->actingAs($operator)->getJson('/dashboard/shipments-data')->assertStatus(200);
        $entry = collect($storeRes->json('shipments'))->firstWhere('id', $shipment->id);
        $this->assertNotNull($entry);
        $this->assertSame('TRUCK', $entry['mode']);
        $this->assertSame('PICKED_UP', $entry['st']);
        $this->assertSame(30, $entry['progress_pct']);
        $this->assertSame('MEDIUM', $entry['severity']);
        $this->assertGreaterThan(0, $entry['co2_kg']);
        $this->assertTrue($entry['route_available']);

        $this->actingAs($operator)->get('/shipments')->assertStatus(200)->assertSee($shipment->reference)->assertSee('PICKED_UP');
        $this->actingAs($operator)->getJson('/api/map/shipments?mode=TRUCK')->assertStatus(200)->assertSee($shipment->reference);
    }
}
