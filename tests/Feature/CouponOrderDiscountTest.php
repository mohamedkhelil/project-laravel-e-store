<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponOrderDiscountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create(['price' => 100, 'stock' => 10]);
    }

    public function test_order_without_coupon_calculates_correct_total()
    {
        $response = $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 1]
            ]
        ]);

        $order = Order::first();
        
        $this->assertEquals(100, $order->subtotal);
        $this->assertEquals(0, $order->discount_percentage);
        $this->assertEquals(0, $order->discount_amount);
        $this->assertEquals(null, $order->coupon_code);
        
        // Subtotal = 100, Tax = 10, Shipping = 0 (>= 50)
        $expectedTotal = 100 + 10 + 0;
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    public function test_order_with_coupon_applies_discount()
    {
        // Apply coupon to session
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        $response = $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 1]
            ]
        ]);

        $order = Order::first();
        
        // Verify order has coupon data
        $this->assertEquals(100, $order->subtotal);
        $this->assertEquals(10, $order->discount_percentage);
        $this->assertEquals(10, $order->discount_amount); // 10% of 100
        $this->assertEquals('SAVE10', $order->coupon_code);
        
        // Subtotal after discount = 90, Tax = 9, Shipping = 0 (>= 50)
        $expectedTotal = 90 + 9 + 0;
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    public function test_order_with_20_percent_discount()
    {
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE20'
        ]);

        $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 2]
            ]
        ]);

        $order = Order::first();
        
        // Subtotal = 200 (2 * 100)
        $this->assertEquals(200, $order->subtotal);
        $this->assertEquals(20, $order->discount_percentage);
        $this->assertEquals(40, $order->discount_amount); // 20% of 200
        $this->assertEquals('SAVE20', $order->coupon_code);
        
        // Subtotal after discount = 160, Tax = 16, Shipping = 0
        $expectedTotal = 160 + 16 + 0;
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    public function test_order_clears_coupon_after_creation()
    {
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        // Verify coupon is in session
        $this->assertNotNull(session('applied_coupon'));

        // Create order
        $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 1]
            ]
        ]);

        // Verify coupon is removed from session after order
        $this->assertNull(session('applied_coupon'));
    }

    public function test_order_with_small_subtotal_includes_shipping()
    {
        $cheapProduct = Product::factory()->create(['price' => 10, 'stock' => 10]);

        // Apply 30% discount
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'FLASH'
        ]);

        $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $cheapProduct->id, 'quantity' => 2]
            ]
        ]);

        $order = Order::first();
        
        // Subtotal = 20
        $this->assertEquals(20, $order->subtotal);
        // Discount = 6 (30% of 20)
        $this->assertEquals(6, $order->discount_amount);
        // After discount = 14, Tax = 1.4, Shipping = 10 (< 50)
        $expectedTotal = 14 + 1.4 + 10;
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    public function test_order_display_shows_discount()
    {
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'WELCOME'
        ]);

        $this->actingAs($this->user)->post(route('orders.store'), [
            'shipping_address' => '123 Main St',
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 1]
            ]
        ]);

        $order = Order::first();

        // Verify order page shows discount
        $response = $this->actingAs($this->user)->get(route('orders.show', $order));
        $response->assertSee($order->coupon_code);
        $response->assertSee($order->discount_percentage);
        $response->assertSee(number_format($order->discount_amount, 2));
    }
}
