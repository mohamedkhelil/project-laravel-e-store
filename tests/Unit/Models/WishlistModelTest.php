<?php

namespace Tests\Unit\Models;

use App\Models\Wishlist;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class WishlistModelTest extends TestCase
{
    /** @test */
    public function it_can_create_wishlist_item()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    /** @test */
    public function it_belongs_to_user()
    {
        $user = User::factory()->create();
        $wishlist = Wishlist::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($wishlist->user->is($user));
    }

    /** @test */
    public function it_belongs_to_product()
    {
        $product = Product::factory()->create();
        $wishlist = Wishlist::factory()->create(['product_id' => $product->id]);

        $this->assertTrue($wishlist->product->is($product));
    }

    /** @test */
    public function user_can_have_multiple_wishlists()
    {
        $user = User::factory()->create();
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();

        Wishlist::create(['user_id' => $user->id, 'product_id' => $product1->id]);
        Wishlist::create(['user_id' => $user->id, 'product_id' => $product2->id]);

        $wishlists = $user->wishlists;

        $this->assertEquals(2, $wishlists->count());
    }

    /** @test */
    public function it_has_mass_assignable_attributes()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertNotNull($wishlist->user_id);
        $this->assertNotNull($wishlist->product_id);
    }
}
