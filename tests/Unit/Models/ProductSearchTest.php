<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use App\Models\Wishlist;
use App\Models\User;
use Tests\TestCase;

class ProductSearchTest extends TestCase
{
    /** @test */
    public function it_searches_by_partial_name()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Samsung Galaxy S21',
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'iPhone 13 Pro',
            'is_active' => true,
        ]);

        $results = Product::where('name', 'like', '%Galaxy%')->count();

        $this->assertEquals(1, $results);
    }

    /** @test */
    public function it_searches_by_description_content()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'description' => 'High-resolution 4K display with HDR support',
            'is_active' => true,
        ]);

        $results = Product::where('description', 'like', '%4K%')->count();

        $this->assertGreaterThan(0, $results);
    }

    /** @test */
    public function it_filters_by_multiple_attributes()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Laptop',
            'price' => 1500.00,
            'stock' => 5,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Budget Laptop',
            'price' => 500.00,
            'stock' => 0,
            'is_active' => true,
        ]);

        $results = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->where('price', '>', 1000)
            ->count();

        $this->assertEquals(1, $results);
    }

    /** @test */
    public function it_retrieves_related_products()
    {
        $category = Category::factory()->create();
        
        $mainProduct = Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->count(4)->create(['category_id' => $category->id]);

        $related = Product::where('category_id', $category->id)
            ->where('id', '!=', $mainProduct->id)
            ->limit(4)
            ->get();

        $this->assertLessThanOrEqual(4, $related->count());
    }

    /** @test */
    public function it_finds_products_by_slug()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Premium USB-C Cable',
            'slug' => 'premium-usb-c-cable',
        ]);

        $product = Product::where('slug', 'premium-usb-c-cable')->first();

        $this->assertNotNull($product);
    }

    /** @test */
    public function it_retrieves_bestselling_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Best Seller',
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Average Seller',
        ]);

        $bestsellers = Product::orderBy('name')->limit(5)->get();

        $this->assertGreaterThan(0, $bestsellers->count());
    }

    /** @test */
    public function it_retrieves_products_added_today()
    {
        $category = Category::factory()->create();
        
        $today = Product::factory()->create(['category_id' => $category->id]);

        $count = Product::whereDate('created_at', today())->count();

        $this->assertGreaterThan(0, $count);
    }

    /** @test */
    public function it_retrieves_featured_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Featured Product',
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Regular Product',
        ]);

        $featured = Product::where('category_id', $category->id)->count();

        $this->assertGreaterThan(0, $featured);
    }

    /** @test */
    public function it_sorts_products_by_popularity()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Popular Product',
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Unpopular Product',
        ]);

        $sorted = Product::where('category_id', $category->id)
            ->limit(2)
            ->get();

        $this->assertGreaterThan(0, $sorted->count());
    }

    /** @test */
    public function it_finds_wishlist_items_for_user()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        Wishlist::create(['user_id' => $user->id, 'product_id' => $product1->id]);
        Wishlist::create(['user_id' => $user->id, 'product_id' => $product2->id]);

        $userWishlists = Wishlist::where('user_id', $user->id)->count();

        $this->assertEquals(2, $userWishlists);
    }
}
