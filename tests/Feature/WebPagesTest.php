<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_dashboard_page_loads_for_authenticated_user(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ekspor Indonesia Global Visibility');
    }

    public function test_shipments_index_and_detail_pages_load(): void
    {
        $admin = User::where('role', 'admin')->first();
        $shipment = Shipment::first();

        $this->actingAs($admin)->get('/shipments')->assertStatus(200);
        $this->actingAs($admin)->get("/shipments/{$shipment->id}")->assertStatus(200)->assertSee($shipment->reference);
    }

    public function test_printable_export_documents_load(): void
    {
        $admin = User::where('role', 'admin')->first();
        $shipment = Shipment::first();

        $this->actingAs($admin)->get("/shipments/{$shipment->id}/documents/invoice")->assertStatus(200)->assertSee('COMMERCIAL INVOICE');
        $this->actingAs($admin)->get("/shipments/{$shipment->id}/documents/packing-list")->assertStatus(200)->assertSee('PACKING LIST');
        $this->actingAs($admin)->get("/shipments/{$shipment->id}/documents/bill-of-lading")->assertStatus(200);
        $this->actingAs($admin)->get("/shipments/{$shipment->id}/documents/customs-checklist")->assertStatus(200);
    }

    public function test_public_track_web_page_loads_with_valid_token(): void
    {
        $shipment = Shipment::whereNotNull('share_token')->first();
        $this->assertNotNull($shipment);

        $response = $this->get("/track/{$shipment->share_token}");
        $response->assertStatus(200);
        $response->assertSee($shipment->reference);
    }

    public function test_locale_switcher_works(): void
    {
        $response = $this->get('/locale/id');
        $response->assertSessionHas('locale', 'id');
    }

    public function test_interactive_map_page_loads(): void
    {
        $response = $this->get('/map');
        $response->assertStatus(200);
        $response->assertSee('MapLibre 3D Globe');
    }

    public function test_news_index_page_loads(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/news');
        $response->assertStatus(200);
        $response->assertSee('Intelijen Maritim Global');
    }

    public function test_landing_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CargoTrace');
    }
}
