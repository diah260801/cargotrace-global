<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CountryProfileService;
use Database\Seeders\CargoTraceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CountryProfileAndMapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CargoTraceSeeder::class);
    }

    public function test_country_profile_api_returns_complete_metadata_and_symbols(): void
    {
        $response = $this->getJson('/api/map/country/NL');
        $response->assertStatus(200);

        $data = $response->json();
        $this->assertEquals('NL', $data['country_code']);
        $this->assertNotEmpty($data['flag_svg']);
        $this->assertStringContainsStringIgnoringCase('nl.svg', $data['flag_svg']);
        $this->assertArrayHasKey('coat_of_arms', $data);
        $this->assertNotEmpty($data['coat_of_arms']); // Netherlands has official coat of arms
        $this->assertNotEmpty($data['exchange_rate_text']);
        $this->assertNotEmpty($data['customs_checklist'] ?? $data['export_documents']);
        $this->assertNotEmpty($data['holidays']);
        $this->assertArrayHasKey('attribution', $data);
        $this->assertStringContainsString('REST Countries', $data['attribution']);
    }

    public function test_country_profile_handles_http_failure_with_robust_fallback(): void
    {
        // Fake REST Countries API failing (HTTP 500 or timeout)
        Http::fake([
            'https://restcountries.com/*' => Http::response(null, 500),
            'https://api.open-meteo.com/*' => Http::response(['current' => ['temperature_2m' => 15, 'wind_speed_10m' => 10, 'weather_code' => 0]], 200),
        ]);

        $service = app(CountryProfileService::class);
        $profile = $service->getProfile('JP');

        $this->assertEquals('JP', $profile['country_code']);
        $this->assertEquals('Jepang', $profile['name_id']);
        $this->assertEquals('Tokyo', $profile['capital']);
        $this->assertNotEmpty($profile['flag_svg']);
        $this->assertNotEmpty($profile['coat_of_arms']);
        $this->assertNotEmpty($profile['export_documents']);
        $this->assertGreaterThan(0, $profile['exchange_rate_idr']);
    }

    public function test_route_comparison_api_returns_sea_air_multimodal(): void
    {
        $response = $this->getJson('/api/map/compare-routes?origin=IDJKT&destination=NLRTM');
        $response->assertStatus(200);

        $data = $response->json();
        $this->assertArrayHasKey('modes', $data);
        $this->assertArrayHasKey('SEA', $data['modes']);
        $this->assertArrayHasKey('AIR', $data['modes']);
        $this->assertArrayHasKey('MULTIMODAL', $data['modes']);

        $this->assertEquals('Ocean Freight (Maritime)', $data['modes']['SEA']['label']);
        $this->assertNotEmpty($data['modes']['SEA']['coordinates']);
        $this->assertNotEmpty($data['modes']['AIR']['coordinates']);
        $this->assertNotEmpty($data['modes']['MULTIMODAL']['coordinates']);
        $this->assertLessThan(5, $data['modes']['AIR']['transit_days']); // Air is ~1-2 days
        $this->assertGreaterThan(15, $data['modes']['SEA']['transit_days']); // Sea is ~18-30 days
    }

    public function test_chokepoints_api_returns_strategic_straits(): void
    {
        $response = $this->getJson('/api/map/chokepoints');
        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(5, $data);

        $ids = array_column($data, 'id');
        $this->assertContains('malacca', $ids);
        $this->assertContains('suez', $ids);
        $this->assertContains('hormuz', $ids);
        $this->assertContains('panama', $ids);
        $this->assertContains('gibraltar', $ids);
    }

    public function test_map_page_renders_full_interactive_features(): void
    {
        $response = $this->get('/map');
        $response->assertStatus(200);
        $response->assertSee('MapLibre 3D Globe');
        $response->assertSee('Radar 5 Selat Strategis Dunia');
        $response->assertSee('Bandingkan 3 Moda');
        $response->assertSee('Tur Demo Otomatis (UAS)');
        $response->assertSee('Voyage Replay');
    }
}
