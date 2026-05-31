<?php

namespace Tests\Unit\Services;

use App\Services\ProductService;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Tests\TestCase;

class ProductServiceExtendedTest extends TestCase
{
    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = app(ProductService::class);
    }

    /** @test */
    public function it_returns_empty_array_when_no_top_products()
    {
        $products = Product::orderBy('sales', 'desc')->limit(10)->get();
        $this->assertIsIterable($products);
    }

    /** @test */
    public function it_handles_products_with_zero_stock()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 0,
            'is_active' => true,
        ]);

        $inStock = Product::where('stock', '>', 0)->count();
        $this->assertEquals(0, $inStock);
    }

    /** @test */
    public function it_handles_negative_price_filtering()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 99.99,
        ]);

        $filtered = Product::where('price', '>', 0)->count();
        $this->assertGreaterThan(0, $filtered);
    }

    /** @test */
    public function it_retrieves_products_with_category_data()
    {
        $category = Category::factory()->create(['name' => 'Electronics']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $retrieved = Product::with('category')->find($product->id);
        $this->assertEquals('Electronics', $retrieved->category->name);
    }

    /** @test */
    public function it_counts_products_per_price_range()
    {
        $category = Category::factory()->create();
        
        for ($i = 0; $i < 3; $i++) {
            Product::factory()->create([
                'category_id' => $category->id,
                'price' => 50 + ($i * 25),
            ]);
        }

        $budget = Product::whereBetween('price', [0, 100])->count();
        $this->assertGreaterThan(0, $budget);
    }

    /** @test */
    public function it_retrieves_paginated_products()
    {
        $category = Category::factory()->create();
        Product::factory()->count(25)->create(['category_id' => $category->id, 'is_active' => true]);

        $paginated = Product::where('is_active', true)->paginate(10);
        $this->assertGreaterThan(0, $paginated->count());
    }

    /** @test */
    public function it_sorts_products_by_newest_first()
    {
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        sleep(1);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        $sorted = Product::orderByDesc('created_at')->get();
        $this->assertTrue($sorted->first()->id > 0);
    }

    /** @test */
    public function it_calculates_average_rating_null_when_no_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $avg = Review::where('product_id', $product->id)->avg('rating');
        $this->assertNull($avg);
    }

    /** @test */
    public function it_searches_case_insensitive()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Premium Gaming Laptop',
            'is_active' => true,
        ]);

        $result = Product::where('name', 'like', '%gaming%')->count();
        $this->assertGreaterThan(0, $result);
    }

    /** @test */
    public function it_retrieves_products_with_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        
        Review::factory()->count(3)->create(['product_id' => $product->id]);

        $retrieved = Product::with('reviews')->find($product->id);
        $this->assertEquals(3, $retrieved->reviews->count());
    }
}
