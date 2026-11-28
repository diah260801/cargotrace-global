<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_via_web_session(): void
    {
        $user = User::factory()->create([
            'email' => 'operator.test@cargotrace.test',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        $response = $this->post('/login', [
            'email' => 'operator.test@cargotrace.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_via_api_and_receives_sanctum_token(): void
    {
        User::factory()->create([
            'email' => 'api.customer@cargotrace.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api.customer@cargotrace.test',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'user' => ['id', 'name', 'email', 'role'],
                'token',
            ]);
    }

    public function test_failed_login_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'wrongpass@cargotrace.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'wrongpass@cargotrace.test',
            'password' => 'wrong-pass',
        ]);

        $response->assertStatus(422);
    }
}
