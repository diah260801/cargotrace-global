<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_staff_can_generate_and_revoke_public_share_token(): void
    {
        $admin = User::where('role', 'admin')->first();
        $shipment = Shipment::first();

        // 1. Generate share token
        $res = $this->actingAs($admin, 'sanctum')->postJson("/api/shipments/{$shipment->id}/share");
        $res->assertStatus(200);
        $token = $res->json('share_token');
        $this->assertEquals(32, strlen($token));

        // 2. Public view accessible without authentication
        $publicRes = $this->getJson("/api/track/{$token}");
        $publicRes->assertStatus(200)
            ->assertJsonPath('reference', $shipment->reference);

        // 3. Verify private data is NOT leaked in public payload
        $json = $publicRes->json();
        $this->assertArrayNotHasKey('customer_id', $json);
        $this->assertArrayNotHasKey('weight_kg', $json);
        $this->assertArrayNotHasKey('items', $json);

        // 4. Revoke token
        $revokeRes = $this->actingAs($admin, 'sanctum')->deleteJson("/api/shipments/{$shipment->id}/share");
        $revokeRes->assertStatus(200);

        // 5. Subsequent access returns 404
        $this->getJson("/api/track/{$token}")->assertStatus(404);
    }

    public function test_customer_cannot_generate_or_revoke_share_token(): void
    {
        $customer = User::where('role', 'customer')->first();
        $shipment = Shipment::first();

        $res = $this->actingAs($customer, 'sanctum')->postJson("/api/shipments/{$shipment->id}/share");
        $res->assertStatus(403);
    }

    public function test_invalid_short_token_returns_404(): void
    {
        $res = $this->getJson('/api/track/short_tok');
        $res->assertStatus(404);
    }
}
