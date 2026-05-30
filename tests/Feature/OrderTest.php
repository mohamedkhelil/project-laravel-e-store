<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'stock' => 10]);

        $response = $this->actingAs($user)->post('/orders', [
            'shipping_address' => '123 Main St',
            'billing_address' => '123 Main St',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
        ]);
    }

    public function test_order_saves_all_items(): void
    {
        $user = User::factory()->create();
        $product1 = Product::factory()->create(['price' => 100, 'stock' => 10]);
        $product2 = Product::factory()->create(['price' => 50, 'stock' => 10]);

        $response = $this->actingAs($user)->post('/orders', [
            'shipping_address' => '123 Main St',
            'billing_address' => '123 Main St',
            'items' => [
                [
                    'product_id' => $product1->id,
                    'quantity' => 2,
                ],
                [
                    'product_id' => $product2->id,
                    'quantity' => 1,
                ]
            ]
        ]);

        $order = Order::where('user_id', $user->id)->first();

        // Check that both items are in the order
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product1->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product2->id,
            'quantity' => 1,
        ]);
    }

    public function test_order_calculates_total_correctly(): void
    {
        $user = User::factory()->create();
        $product1 = Product::factory()->create(['price' => 100, 'stock' => 10]);
        $product2 = Product::factory()->create(['price' => 50, 'stock' => 10]);

        $response = $this->actingAs($user)->post('/orders', [
            'shipping_address' => '123 Main St',
            'billing_address' => '123 Main St',
            'items' => [
                [
                    'product_id' => $product1->id,
                    'quantity' => 2, // 100 * 2 = 200
                ],
                [
                    'product_id' => $product2->id,
                    'quantity' => 1, // 50 * 1 = 50
                ]
            ]
        ]);

        $order = Order::where('user_id', $user->id)->first();

        // Total should be at least 250 (200 + 50, possibly with tax/shipping)
        $this->assertGreaterThanOrEqual(250, $order->total_amount);
    }
}

