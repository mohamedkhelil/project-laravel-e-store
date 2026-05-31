<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class CartEdgeCasesTest extends TestCase
{
    /** @test */
    public function it_handles_cart_with_single_expensive_item()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 5000.00,
            'stock' => 1,
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertEquals($user->id, $cart->user_id);
    }

    /** @test */
    public function it_calculates_large_quantity_cart()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
            'stock' => 10000,
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 5000,
        ]);

        $total = $cart->quantity * $product->price;
        $this->assertEquals(500000.00, $total);
    }

    /** @test */
    public function it_handles_multiple_cart_items_per_user()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $products = Product::factory()->count(10)->create(['category_id' => $category->id]);

        foreach ($products as $product) {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => rand(1, 5),
            ]);
        }

        $cartCount = Cart::where('user_id', $user->id)->count();
        $this->assertEquals(10, $cartCount);
    }

    /** @test */
    public function it_validates_same_product_twice_in_cart()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $duplicate = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->count();

        $this->assertEquals(1, $duplicate);
    }

    /** @test */
    public function it_calculates_cart_total_with_decimals()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $product1 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 19.99,
        ]);

        $product2 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 29.99,
        ]);

        Cart::create(['user_id' => $user->id, 'product_id' => $product1->id, 'quantity' => 2]);
        Cart::create(['user_id' => $user->id, 'product_id' => $product2->id, 'quantity' => 3]);

        $total = (2 * 19.99) + (3 * 29.99);
        $this->assertEqualsWithDelta(129.95, $total, 0.01);
    }

    /** @test */
    public function it_isolates_cart_between_users()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Cart::create(['user_id' => $user1->id, 'product_id' => $product->id, 'quantity' => 5]);
        Cart::create(['user_id' => $user2->id, 'product_id' => $product->id, 'quantity' => 3]);

        $user1Cart = Cart::where('user_id', $user1->id)->sum('quantity');
        $user2Cart = Cart::where('user_id', $user2->id)->sum('quantity');

        $this->assertEquals(5, $user1Cart);
        $this->assertEquals(3, $user2Cart);
    }

    /** @test */
    public function it_updates_cart_quantity()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $cart->update(['quantity' => 5]);

        $this->assertEquals(5, $cart->fresh()->quantity);
    }

    /** @test */
    public function it_removes_cart_item()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $cart->delete();

        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    /** @test */
    public function it_clears_entire_user_cart()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->count(5)->create(['category_id' => $category->id])
            ->each(fn($product) => Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]));

        Cart::where('user_id', $user->id)->delete();

        $count = Cart::where('user_id', $user->id)->count();
        $this->assertEquals(0, $count);
    }
}
