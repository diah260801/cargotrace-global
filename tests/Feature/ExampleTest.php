<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test to verify landing page loads for public guest.
     */
    public function test_the_application_loads_landing_page_for_guest(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('CargoTrace');
    }

    /**
     * Verify protected dashboard requires authentication.
     */
    public function test_dashboard_redirects_unauthenticated_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }
}
