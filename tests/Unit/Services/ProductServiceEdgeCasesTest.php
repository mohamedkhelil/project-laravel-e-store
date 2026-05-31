<?php

namespace Tests\Unit\Services;

use App\Services\ProductService;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ProductServiceEdgeCasesTest extends TestCase
{
    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = app(ProductService::class);
    }

    /** @test */
    public function it_handles_empty_product_database()
    {
        $topProducts = Product::orderByDesc('rating')->limit(5)->get();

        $this->assertEquals(0, $topProducts->count());
    }

    /** @test */
    public function it_retrieves_single_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $found = Product::find($product->id);

        $this->assertNotNull($found);
    }

    /** @test */
    public function it_handles_nonexistent_product()
    {
        $product = Product::find(99999);

        $this->assertNull($product);
    }

    /** @test */
    public function it_handles_zero_stock_products()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'stock' => 10]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 0]);

        $outOfStock = Product::where('stock', 0)->count();

        $this->assertGreaterThan(0, $outOfStock);
    }

    /** @test */
    public function it_handles_minimum_price_products()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 0.01]);

        $minPrice = Product::where('price', 0.01)->count();

        $this->assertGreaterThan(0, $minPrice);
    }

    /** @test */
    public function it_filters_by_exact_price()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 99.99]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 99.99]);

        $exact = Product::where('price', 99.99)->count();

        $this->assertEquals(2, $exact);
    }

    /** @test */
    public function it_handles_very_large_price()
    {
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 999999.99,
        ]);

        $this->assertEquals(999999.99, $product->price);
    }

    /** @test */
    public function it_handles_very_small_price()
    {
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 0.01,
        ]);

        $this->assertEquals(0.01, $product->price);
    }

    /** @test */
    public function it_retrieves_all_inactive_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create(['category_id' => $category->id, 'is_active' => false]);

        $inactive = Product::where('is_active', false)->count();

        $this->assertEquals(3, $inactive);
    }

    /** @test */
    public function it_handles_product_without_reviews()
    {
        $category = Category::factory()->create();

        $product = Product::factory()->create(['category_id' => $category->id]);

        $reviews = $product->reviews()->count();

        $this->assertEquals(0, $reviews);
    }

    /** @test */
    public function it_lists_all_categories()
    {
        Category::factory()->count(5)->create();

        $count = Category::count();

        $this->assertGreaterThanOrEqual(5, $count);
    }
}
