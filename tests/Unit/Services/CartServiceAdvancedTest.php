<?php

namespace Tests\Unit\Services;

use App\Services\CartService;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class CartServiceAdvancedTest extends TestCase
{
    private CartService $cartService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cartService = app(CartService::class);
    }

    /** @test */
    public function it_calculates_cart_subtotal_with_decimal_prices()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 19.99,
            'stock' => 100,
        ]);
        
        $product2 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 29.99,
            'stock' => 100,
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

        $items = Cart::where('user_id', $user->id)->with('product')->get();
        $total = $items->sum(fn($item) => $item->quantity * $item->product->price);

        $this->assertEquals(69.97, $total);
    }

    /** @test */
    public function it_handles_cart_with_high_quantity()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 10.00,
            'stock' => 1000,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 500,
        ]);

        $cart = Cart::where('user_id', $user->id)->first();

        $this->assertEquals(500, $cart->quantity);
        $this->assertEquals(5000.00, $cart->quantity * $product->price);
    }

    /** @test */
    public function it_handles_empty_cart()
    {
        $user = User::factory()->create();

        $items = Cart::where('user_id', $user->id)->get();

        $this->assertEquals(0, $items->count());
    }

    /** @test */
    public function it_handles_cart_with_different_product_types()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        for ($i = 0; $i < 5; $i++) {
            $product = Product::factory()->create([
                'category_id' => $category->id,
                'price' => 10 + ($i * 5),
                'stock' => 100,
            ]);
            
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => 1 + $i,
            ]);
        }

        $cartItems = Cart::where('user_id', $user->id)->get();

        $this->assertEquals(5, $cartItems->count());
    }

    /** @test */
    public function it_removes_all_cart_items_for_user()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        Cart::create(['user_id' => $user->id, 'product_id' => $product1->id, 'quantity' => 1]);
        Cart::create(['user_id' => $user->id, 'product_id' => $product2->id, 'quantity' => 1]);

        Cart::where('user_id', $user->id)->delete();

        $this->assertEquals(0, Cart::where('user_id', $user->id)->count());
    }

    /** @test */
    public function it_handles_cart_for_multiple_users()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Cart::create(['user_id' => $user1->id, 'product_id' => $product->id, 'quantity' => 2]);
        Cart::create(['user_id' => $user2->id, 'product_id' => $product->id, 'quantity' => 3]);

        $user1Carts = Cart::where('user_id', $user1->id)->count();
        $user2Carts = Cart::where('user_id', $user2->id)->count();

        $this->assertEquals(1, $user1Carts);
        $this->assertEquals(1, $user2Carts);
    }
}
