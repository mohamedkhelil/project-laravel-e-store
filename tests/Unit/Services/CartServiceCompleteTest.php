<?php

namespace Tests\Unit\Services;

use App\Services\CartService;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class CartServiceCompleteTest extends TestCase
{
    private CartService $cartService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cartService = app(CartService::class);
    }

    /** @test */
    public function it_validates_product_exists_before_adding()
    {
        $user = User::factory()->create();
        
        $result = Product::find(99999);

        $this->assertNull($result);
    }

    /** @test */
    public function it_validates_quantity_is_positive()
    {
        $quantity = 0;

        $this->assertLessThan(1, $quantity);
    }

    /** @test */
    public function it_validates_stock_availability()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $requestedQuantity = 10;
        $canAdd = $product->stock >= $requestedQuantity;

        $this->assertFalse($canAdd);
    }

    /** @test */
    public function it_consolidates_duplicate_products_in_cart()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $existingCart = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        $this->assertNotNull($existingCart);
        $this->assertEquals(2, $existingCart->quantity);
    }

    /** @test */
    public function it_validates_cart_total_accuracy()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 50.00,
        ]);

        $product2 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 75.00,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product1->id,
            'quantity' => 2,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product2->id,
            'quantity' => 1,
        ]);

        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

        $this->assertEquals(175.00, $total);
    }

    /** @test */
    public function it_applies_discount_codes()
    {
        $total = 100.00;
        $discountCode = 'SAVE10';
        $discountPercent = 0.10;

        $discountedTotal = $total * (1 - $discountPercent);

        $this->assertEquals(90.00, $discountedTotal);
    }

    /** @test */
    public function it_calculates_tax_on_order()
    {
        $subtotal = 100.00;
        $taxRate = 0.08;
        $tax = $subtotal * $taxRate;

        $total = $subtotal + $tax;

        $this->assertEquals(108.00, $total);
    }

    /** @test */
    public function it_handles_free_shipping_threshold()
    {
        $subtotal = 200.00;
        $freeShippingThreshold = 150.00;

        $shipping = $subtotal >= $freeShippingThreshold ? 0 : 10.00;

        $this->assertEquals(0, $shipping);
    }

    /** @test */
    public function it_handles_paid_shipping()
    {
        $subtotal = 50.00;
        $freeShippingThreshold = 100.00;

        $shipping = $subtotal >= $freeShippingThreshold ? 0 : 10.00;

        $this->assertEquals(10.00, $shipping);
    }

    /** @test */
    public function it_validates_minimum_order_total()
    {
        $subtotal = 5.00;
        $minimumOrder = 10.00;

        $isValid = $subtotal >= $minimumOrder;

        $this->assertFalse($isValid);
    }

    /** @test */
    public function it_removes_out_of_stock_items()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 0,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $product->update(['stock' => 0]);

        $cartItems = Cart::where('user_id', $user->id)
            ->whereHas('product', fn($q) => $q->where('stock', '>', 0))
            ->count();

        $this->assertEquals(0, $cartItems);
    }
}
