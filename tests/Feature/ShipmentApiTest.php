<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_customer_can_only_see_their_own_shipments(): void
    {
        $customer = User::where('email', 'exporter@nusantara.id')->first();
        $this->assertNotNull($customer);

        $response = $this->actingAs($customer, 'sanctum')->getJson('/api/shipments');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertNotEmpty($data);
        foreach ($data as $item) {
            $this->assertEquals($customer->id, $item['customer_id']);
        }
    }

    public function test_admin_has_full_visibility_of_all_shipments(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/shipments');

        $response->assertStatus(200);
        $this->assertGreaterThanOrEqual(10, count($response->json('data')));
    }

    public function test_operator_can_only_update_assigned_shipment(): void
    {
        $op1 = User::where('email', 'operator1@cargotrace.test')->first();
        $op2 = User::where('email', 'operator2@cargotrace.test')->first();

        // Shipment assigned to op1
        $shipmentOp1 = Shipment::where('handler_id', $op1->id)->where('status', '!=', 'DELIVERED')->first();
        $this->assertNotNull($shipmentOp1);

        // Op1 can update it
        $resAllowed = $this->actingAs($op1, 'sanctum')->putJson("/api/shipments/{$shipmentOp1->id}", [
            'cargo_type' => 'Updated Description by Assigned Op1',
        ]);
        $resAllowed->assertStatus(200);

        // Op2 (non-handler) is forbidden (403)
        $resDenied = $this->actingAs($op2, 'sanctum')->putJson("/api/shipments/{$shipmentOp1->id}", [
            'cargo_type' => 'Illegal Update Attempt by Op2',
        ]);
        $resDenied->assertStatus(403);
    }

    public function test_terminal_shipment_delivered_cannot_be_modified(): void
    {
        $admin = User::where('role', 'admin')->first();
        $deliveredShipment = Shipment::where('status', 'DELIVERED')->first();
        $this->assertNotNull($deliveredShipment);

        $this->expectException(\DomainException::class);

        $service = app(\App\Services\ShipmentService::class);
        $service->updateShipment($deliveredShipment, ['cargo_type' => 'Attempt to edit delivered'], $admin);
    }
}
