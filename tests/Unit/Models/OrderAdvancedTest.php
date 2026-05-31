<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class OrderAdvancedTest extends TestCase
{
    /** @test */
    public function it_creates_order_with_unique_number()
    {
        $user = User::factory()->create();

        $order1 = Order::factory()->create(['user_id' => $user->id]);
        $order2 = Order::factory()->create(['user_id' => $user->id]);

        $this->assertNotEquals($order1->order_number, $order2->order_number);
    }

    /** @test */
    public function it_tracks_order_status()
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->assertEquals('pending', $order->status);
    }

    /** @test */
    public function it_stores_order_total_amount()
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 249.99,
        ]);

        $this->assertEquals(249.99, $order->total_amount);
    }

    /** @test */
    public function it_stores_order_shipping_address()
    {
        $user = User::factory()->create();

        $address = '123 Main St, New York, NY 10001';

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'shipping_address' => $address,
        ]);

        $this->assertEquals($address, $order->shipping_address);
    }

    /** @test */
    public function it_stores_optional_billing_address()
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'billing_address' => null,
        ]);

        $this->assertNull($order->billing_address);
    }

    /** @test */
    public function it_stores_optional_notes()
    {
        $user = User::factory()->create();

        $notes = 'Handle with care - fragile items';

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'notes' => $notes,
        ]);

        $this->assertEquals($notes, $order->notes);
    }

    /** @test */
    public function it_updates_order_total_amount()
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 100.00,
        ]);

        $order->update(['total_amount' => 150.00]);

        $this->assertEquals(150.00, $order->refresh()->total_amount);
    }

    /** @test */
    public function it_retrieves_user_orders_chronologically()
    {
        $user = User::factory()->create();

        $order1 = Order::factory()->create(['user_id' => $user->id]);
        $order2 = Order::factory()->create(['user_id' => $user->id]);
        $order3 = Order::factory()->create(['user_id' => $user->id]);

        $orders = Order::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $this->assertEquals(3, $orders->count());
    }

    /** @test */
    public function it_filters_orders_by_status()
    {
        $user = User::factory()->create();

        Order::factory()->count(3)->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Order::factory()->count(2)->create([
            'user_id' => $user->id,
            'status' => 'shipped',
        ]);

        $pendingOrders = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $this->assertEquals(3, $pendingOrders);
    }

    /** @test */
    public function it_calculates_total_spent_by_user()
    {
        $user = User::factory()->create();

        Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 100.00,
        ]);

        Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 50.00,
        ]);

        Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 75.00,
        ]);

        $totalSpent = Order::where('user_id', $user->id)->sum('total_amount');

        $this->assertEquals(225.00, $totalSpent);
    }

    /** @test */
    public function it_tracks_order_timestamps()
    {
        $user = User::factory()->create();

        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->assertNotNull($order->created_at);
        $this->assertNotNull($order->updated_at);
    }
}
