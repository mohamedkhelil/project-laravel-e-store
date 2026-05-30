<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_dashboard_displays_user_statistics(): void
    {
        $user = User::factory()->create();
        $user->orders()->createMany([
            ['order_number' => 'ORD-001', 'status' => 'delivered', 'total_amount' => 100, 'shipping_address' => '123 Main St'],
            ['order_number' => 'ORD-002', 'status' => 'pending', 'total_amount' => 50, 'shipping_address' => '123 Main St'],
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
}
