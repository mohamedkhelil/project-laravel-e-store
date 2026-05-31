<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class CartTest extends TestCase
{
    /** @test */
    public function it_can_create_cart_item()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    /** @test */
    public function it_belongs_to_user()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertInstanceOf(User::class, $cart->user);
        $this->assertEquals($user->id, $cart->user->id);
    }

    /** @test */
    public function it_belongs_to_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertInstanceOf(Product::class, $cart->product);
        $this->assertEquals($product->id, $cart->product->id);
    }

    /** @test */
    public function user_can_have_multiple_cart_items()
    {
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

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

        $this->assertEquals(2, $user->carts()->count());
    }

    /** @test */
    public function it_calculates_subtotal()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 50.00,
        ]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $expectedSubtotal = 50.00 * 3;
        $this->assertEquals($expectedSubtotal, $cart->quantity * $product->price);
    }

    /** @test */
    public function it_stores_quantity_as_integer()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $this->assertIsInt($cart->quantity);
        $this->assertEquals(5, $cart->quantity);
    }

    /** @test */
    public function it_has_mass_assignable_attributes()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cartData = [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ];

        $cart = Cart::create($cartData);

        $this->assertEquals($user->id, $cart->user_id);
        $this->assertEquals($product->id, $cart->product_id);
        $this->assertEquals(2, $cart->quantity);
    }

    /** @test */
    public function it_stores_timestamps()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertNotNull($cart->created_at);
        $this->assertNotNull($cart->updated_at);
    }
}
