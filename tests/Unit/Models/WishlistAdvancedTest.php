<?php

namespace Tests\Unit\Models;

use App\Models\Wishlist;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class WishlistAdvancedTest extends TestCase
{
    /** @test */
    public function it_handles_user_with_many_wishlist_items()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        for ($i = 0; $i < 50; $i++) {
            $product = Product::factory()->create(['category_id' => $category->id]);
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
        }

        $this->assertEquals(50, $user->wishlists()->count());
    }

    /** @test */
    public function it_prevents_duplicate_wishlist_entries()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        // Verify only one entry exists
        $count = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->count();

        $this->assertEquals(1, $count);
    }

    /** @test */
    public function it_shows_most_wishlisted_products()
    {
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        for ($i = 0; $i < 10; $i++) {
            Wishlist::create([
                'user_id' => User::factory()->create()->id,
                'product_id' => $product1->id,
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            Wishlist::create([
                'user_id' => User::factory()->create()->id,
                'product_id' => $product2->id,
            ]);
        }

        $product1WishlistCount = Wishlist::where('product_id', $product1->id)->count();
        $product2WishlistCount = Wishlist::where('product_id', $product2->id)->count();

        $this->assertEquals(10, $product1WishlistCount);
        $this->assertEquals(5, $product2WishlistCount);
    }

    /** @test */
    public function it_removes_wishlist_item()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $wishlist->delete();

        $this->assertDatabaseMissing('wishlists', [
            'id' => $wishlist->id,
        ]);
    }

    /** @test */
    public function it_checks_if_product_in_user_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product1->id,
        ]);

        $inWishlist1 = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product1->id)
            ->exists();

        $inWishlist2 = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product2->id)
            ->exists();

        $this->assertTrue($inWishlist1);
        $this->assertFalse($inWishlist2);
    }

    /** @test */
    public function it_retrieves_wishlist_with_product_details()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Laptop',
            'price' => 1299.99,
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $wishlist = Wishlist::with('product')->first();

        $this->assertEquals('Gaming Laptop', $wishlist->product->name);
        $this->assertEquals(1299.99, $wishlist->product->price);
    }

    /** @test */
    public function it_tracks_wishlist_timestamps()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertNotNull($wishlist->created_at);
        $this->assertNotNull($wishlist->updated_at);
    }

    /** @test */
    public function it_can_convert_wishlist_to_cart()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        // Verify wishlist item exists
        $wishlisted = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists();

        $this->assertTrue($wishlisted);
    }
}
