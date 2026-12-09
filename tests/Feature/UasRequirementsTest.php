<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Models\UserNotification;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UasRequirementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_shipment_tracking_and_exception_list_and_patch_api_endpoints(): void
    {
        $shipment = Shipment::firstOrFail();
        $operator = User::where('role', 'admin')->firstOrFail();
        $exc = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'MEDIUM',
            'delay_hours' => 8,
            'status' => 'OPEN',
            'description' => 'Initial inspection pending',
        ]);

        Sanctum::actingAs($operator);

        $this->getJson("/api/shipments/{$shipment->id}/tracking")
            ->assertStatus(200)
            ->assertJsonStructure(['shipment_id', 'reference', 'events']);

        $this->getJson("/api/shipments/{$shipment->id}/exceptions")
            ->assertStatus(200)
            ->assertJsonFragment(['type' => 'CUSTOMS_HOLD']);

        $this->patchJson("/api/exceptions/{$exc->id}", [
            'status' => 'RESOLVED',
            'severity' => 'LOW',
            'description' => 'Cleared by customs',
        ])->assertStatus(200)
          ->assertJsonPath('exception.status', 'RESOLVED');
    }

    public function test_admin_can_create_carrier_and_location_via_api_and_customer_is_forbidden(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        Sanctum::actingAs($customer);
        $this->postJson('/api/carriers', ['code' => 'TST', 'name' => 'Test', 'mode' => 'SEA'])->assertStatus(403);
        $this->postJson('/api/locations', [
            'code' => 'IDTST', 'name' => 'Test Port', 'city' => 'Semarang',
            'country_code' => 'ID', 'country_name' => 'Indonesia',
            'latitude' => -6.97, 'longitude' => 110.42,
        ])->assertStatus(403);

        Sanctum::actingAs($admin);
        $this->postJson('/api/carriers', ['code' => 'NSL2', 'name' => 'Nst Line', 'mode' => 'TRUCK'])
            ->assertStatus(201)
            ->assertJsonPath('carrier.code', 'NSL2');

        $this->postJson('/api/locations', [
            'code' => 'IDSMG', 'name' => 'Tanjung Emas', 'city' => 'Semarang',
            'country_code' => 'ID', 'country_name' => 'Indonesia',
            'latitude' => -6.95, 'longitude' => 110.42, 'is_origin' => true,
        ])->assertStatus(201)
          ->assertJsonPath('location.code', 'IDSMG');
    }

    public function test_notifications_and_admin_audit_and_master_data_web_pages(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $shipment = Shipment::where('customer_id', $customer->id)->firstOrFail();

        $notif = UserNotification::create([
            'user_id' => $customer->id,
            'shipment_id' => $shipment->id,
            'title' => 'Status Update',
            'message' => 'Shipment departed port',
            'type' => 'INFO',
            'is_read' => false,
        ]);

        // Customer can access /notifications and mark own notification read, but blocked from /admin/*
        $this->actingAs($customer)->get('/notifications')->assertStatus(200)->assertSee('Status Update');
        $this->actingAs($customer)->post("/notifications/{$notif->id}/read")->assertRedirect();
        $this->assertTrue($notif->fresh()->is_read);

        $this->actingAs($customer)->get('/admin/audit-logs')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/master-data')->assertStatus(403);

        // Admin can access audit-logs & master-data and create carrier/location
        $this->actingAs($admin)->get('/admin/audit-logs')->assertStatus(200)->assertSee('Audit Log Sistem');
        $this->actingAs($admin)->get('/admin/master-data')->assertStatus(200)->assertSee('Kelola Carrier');

        $this->actingAs($admin)->post('/admin/carriers', [
            'code' => 'NST3',
            'name' => 'Nst Express Air',
            'mode' => 'AIR',
        ])->assertRedirect();

        $this->assertDatabaseHas('carriers', ['code' => 'NST3']);
        $this->assertTrue(AuditLog::where('entity_type', 'Carrier')->exists());
    }
}
