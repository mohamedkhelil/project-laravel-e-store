<?php

namespace Tests\Unit\Models;

use App\Models\Wishlist;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    /** @test */
    public function it_can_create_wishlist_item()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    /** @test */
    public function it_belongs_to_user()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertInstanceOf(User::class, $wishlist->user);
        $this->assertEquals($user->id, $wishlist->user->id);
    }

    /** @test */
    public function it_belongs_to_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertInstanceOf(Product::class, $wishlist->product);
        $this->assertEquals($product->id, $wishlist->product->id);
    }

    /** @test */
    public function user_can_have_multiple_wishlists()
    {
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product1->id,
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product2->id,
        ]);

        $this->assertEquals(2, $user->wishlists()->count());
    }

    /** @test */
    public function it_has_mass_assignable_attributes()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $wishlistData = [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ];

        $wishlist = Wishlist::create($wishlistData);

        $this->assertEquals($user->id, $wishlist->user_id);
        $this->assertEquals($product->id, $wishlist->product_id);
    }

    /** @test */
    public function it_stores_timestamps()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertNotNull($wishlist->created_at);
        $this->assertNotNull($wishlist->updated_at);
    }

    /** @test */
    public function multiple_users_can_wishlist_same_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Wishlist::create([
            'user_id' => $user1->id,
            'product_id' => $product->id,
        ]);

        Wishlist::create([
            'user_id' => $user2->id,
            'product_id' => $product->id,
        ]);

        $this->assertEquals(2, $product->wishlists()->count());
    }
}
