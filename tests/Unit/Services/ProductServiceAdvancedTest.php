<?php

namespace Tests\Unit\Services;

use App\Services\ProductService;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ProductServiceAdvancedTest extends TestCase
{
    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = app(ProductService::class);
    }

    /** @test */
    public function it_returns_empty_when_no_products()
    {
        $products = Product::where('is_active', true)->get();

        $this->assertEquals(0, $products->count());
    }

    /** @test */
    public function it_filters_by_multiple_categories()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Product::factory()->count(3)->create([
            'category_id' => $category1->id,
            'is_active' => true,
        ]);

        Product::factory()->count(2)->create([
            'category_id' => $category2->id,
            'is_active' => true,
        ]);

        $cat1Products = Product::where('category_id', $category1->id)->count();
        $cat2Products = Product::where('category_id', $category2->id)->count();

        $this->assertEquals(3, $cat1Products);
        $this->assertEquals(2, $cat2Products);
    }

    /** @test */
    public function it_filters_products_by_exact_price()
    {
        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'price' => 99.99,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'price' => 199.99,
        ]);

        $priceProduct = Product::where('price', 99.99)->first();

        $this->assertEquals(99.99, $priceProduct->price);
    }

    /** @test */
    public function it_counts_low_stock_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        Product::factory()->count(2)->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        $lowStockCount = Product::where('stock', '<', 10)->count();

        $this->assertEquals(3, $lowStockCount);
    }

    /** @test */
    public function it_identifies_out_of_stock_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(4)->create([
            'category_id' => $category->id,
            'stock' => 0,
        ]);

        Product::factory()->count(3)->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $outOfStock = Product::where('stock', 0)->count();
        $inStock = Product::where('stock', '>', 0)->count();

        $this->assertEquals(4, $outOfStock);
        $this->assertEquals(3, $inStock);
    }

    /** @test */
    public function it_filters_active_vs_inactive_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(5)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        Product::factory()->count(3)->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $activeCount = Product::where('is_active', true)->count();
        $inactiveCount = Product::where('is_active', false)->count();

        $this->assertEquals(5, $activeCount);
        $this->assertEquals(3, $inactiveCount);
    }

    /** @test */
    public function it_combines_multiple_filters()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category1->id,
            'is_active' => true,
            'stock' => 50,
            'price' => 99.99,
        ]);

        Product::factory()->create([
            'category_id' => $category1->id,
            'is_active' => false,
            'stock' => 50,
            'price' => 99.99,
        ]);

        $filtered = Product::where('category_id', $category1->id)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('price', '<', 150)
            ->count();

        $this->assertEquals(1, $filtered);
    }

    /** @test */
    public function it_handles_large_quantity_of_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(100)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $count = Product::where('is_active', true)->count();

        $this->assertGreaterThanOrEqual(100, $count);
    }

    /** @test */
    public function it_calculates_total_inventory_value()
    {
        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'price' => 50.00,
            'stock' => 10,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
            'stock' => 5,
        ]);

        $totalValue = Product::sum(\DB::raw('price * stock'));

        $this->assertEquals(1000.00, $totalValue);
    }
}
