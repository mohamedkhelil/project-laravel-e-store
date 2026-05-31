<?php

namespace Tests\Unit\Models;

use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class WishlistManagementTest extends TestCase
{
    /** @test */
    public function it_adds_product_to_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertDatabaseHas('wishlists', ['id' => $wishlist->id]);
    }

    /** @test */
    public function it_removes_product_from_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $wishlist->delete();

        $this->assertDatabaseMissing('wishlists', ['id' => $wishlist->id]);
    }

    /** @test */
    public function it_checks_if_product_in_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        Wishlist::create(['user_id' => $user->id, 'product_id' => $product1->id]);

        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product1->id)
            ->exists();

        $notExists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product2->id)
            ->exists();

        $this->assertTrue($exists);
        $this->assertFalse($notExists);
    }

    /** @test */
    public function it_retrieves_user_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->count(5)->create(['category_id' => $category->id])
            ->each(fn($product) => Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]));

        $wishlistCount = Wishlist::where('user_id', $user->id)->count();

        $this->assertEquals(5, $wishlistCount);
    }

    /** @test */
    public function it_counts_users_wishlist_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        foreach (range(1, 10) as $i) {
            Wishlist::create([
                'user_id' => User::factory()->create()->id,
                'product_id' => $product->id,
            ]);
        }

        $count = Wishlist::where('product_id', $product->id)->count();

        $this->assertEquals(10, $count);
    }

    /** @test */
    public function it_finds_most_wishlisted_products()
    {
        $category = Category::factory()->create();

        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        foreach (range(1, 5) as $i) {
            Wishlist::create([
                'user_id' => User::factory()->create()->id,
                'product_id' => $product1->id,
            ]);
        }

        foreach (range(1, 3) as $i) {
            Wishlist::create([
                'user_id' => User::factory()->create()->id,
                'product_id' => $product2->id,
            ]);
        }

        $product1Count = Wishlist::where('product_id', $product1->id)->count();

        $this->assertEquals(5, $product1Count);
    }

    /** @test */
    public function it_retrieves_wishlist_with_product_details()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Test Product']);

        Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);

        $wishlist = Wishlist::where('user_id', $user->id)->with('product')->first();

        $this->assertEquals('Test Product', $wishlist->product->name);
    }

    /** @test */
    public function it_clears_user_wishlist()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->count(5)->create(['category_id' => $category->id])
            ->each(fn($product) => Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]));

        Wishlist::where('user_id', $user->id)->delete();

        $count = Wishlist::where('user_id', $user->id)->count();

        $this->assertEquals(0, $count);
    }

    /** @test */
    public function it_isolates_wishlist_between_users()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->count(3)->create(['category_id' => $category->id])
            ->each(fn($product) => Wishlist::create([
                'user_id' => $user1->id,
                'product_id' => $product->id,
            ]));

        Product::factory()->count(2)->create(['category_id' => $category->id])
            ->each(fn($product) => Wishlist::create([
                'user_id' => $user2->id,
                'product_id' => $product->id,
            ]));

        $user1Count = Wishlist::where('user_id', $user1->id)->count();
        $user2Count = Wishlist::where('user_id', $user2->id)->count();

        $this->assertEquals(3, $user1Count);
        $this->assertEquals(2, $user2Count);
    }
}
