<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Order;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_multiple_orders(): void
    {
        $user = User::factory()->create();
        Order::factory()->count(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->orders);
    }

    public function test_total_orders_returns_correct_count(): void
    {
        $user = User::factory()->create();
        Order::factory()->count(2)->create(['user_id' => $user->id, 'status' => 'delivered']);
        Order::factory()->create(['user_id' => $user->id, 'status' => 'cancelled']);

        $totalOrders = $user->totalOrders();

        $this->assertEquals(2, $totalOrders);
    }

    public function test_total_order_value_sums_correctly(): void
    {
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 100, 'status' => 'delivered']);
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 50, 'status' => 'delivered']);
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 30, 'status' => 'cancelled']);

        $totalValue = $user->totalOrderValue();

        $this->assertEquals(150, $totalValue);
    }

    public function test_user_has_conversations(): void
    {
        $user = User::factory()->create();
        $user->conversations()->createMany([
            ['user_message' => 'Hello', 'bot_response' => 'Hi there'],
            ['user_message' => 'How are you?', 'bot_response' => 'I\'m good'],
        ]);

        $this->assertCount(2, $user->conversations);
    }
}
