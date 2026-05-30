<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_view_orders(): void
    {
        $response = $this->get('/orders');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_orders(): void
    {
        $user = User::factory()->create();
        Order::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/orders');

        $response->assertStatus(200);
    }

    public function test_user_can_only_view_their_own_orders(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        
        $userOrder = Order::factory()->create(['user_id' => $user->id]);
        $otherOrder = Order::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get("/orders/{$userOrder->id}");
        $response->assertStatus(200);

        $this->actingAs($user)->get("/orders/{$otherOrder->id}")
            ->assertStatus(403);
    }

    public function test_user_can_cancel_pending_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'pending']);

        $response = $this->actingAs($user)->post("/orders/{$order->id}/cancel");

        $this->assertEquals('cancelled', $order->fresh()->status);
    }

    public function test_user_cannot_cancel_shipped_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'shipped']);

        $this->actingAs($user)->post("/orders/{$order->id}/cancel");

        $this->assertEquals('shipped', $order->fresh()->status);
    }
}
