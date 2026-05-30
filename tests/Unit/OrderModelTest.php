<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_can_belong_to_user(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($user->id, $order->user->id);
    }

    public function test_order_can_have_many_items(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->count(3)->create(['order_id' => $order->id]);

        $this->assertCount(3, $order->items);
    }

    public function test_scope_by_status_filters_correctly(): void
    {
        Order::factory()->count(2)->create(['status' => 'pending']);
        Order::factory()->count(3)->create(['status' => 'delivered']);

        $pending = Order::byStatus('pending')->get();

        $this->assertCount(2, $pending);
    }

    public function test_scope_recent_returns_orders_from_last_days(): void
    {
        Order::factory()->create(['created_at' => now()->subDays(45)]);
        Order::factory()->count(2)->create(['created_at' => now()->subDays(15)]);

        $recent = Order::recent(30)->get();

        $this->assertCount(2, $recent);
    }

    public function test_get_item_count_sums_quantities(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->create(['order_id' => $order->id, 'quantity' => 2]);
        OrderItem::factory()->create(['order_id' => $order->id, 'quantity' => 3]);

        $itemCount = $order->getItemCount();

        $this->assertEquals(5, $itemCount);
    }
}
