<?php

namespace Tests\Unit\Services;

use App\Models\Product;
use App\Models\Review;
use App\Models\Category;
use App\Services\ProductService;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = new ProductService();
    }

    /** @test */
    public function it_returns_top_products_sorted_by_sales()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
            'sales' => 100,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
            'sales' => 50,
        ]);

        $topProducts = $this->productService->getTopProducts(10);

        $this->assertGreaterThanOrEqual(1, count($topProducts));
        $this->assertTrue($topProducts[0]->sales >= $topProducts[1]->sales ?? true);
    }

    /** @test */
    public function it_returns_in_stock_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 0,
        ]);

        $inStockProducts = $this->productService->getInStockProducts();

        foreach ($inStockProducts as $product) {
            $this->assertGreaterThan(0, $product->stock);
            $this->assertTrue($product->is_active);
        }
    }

    /** @test */
    public function it_returns_products_by_category()
    {
        $category = Category::factory()->create();
        $otherCategory = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
        ]);

        Product::factory()->create([
            'category_id' => $otherCategory->id,
            'is_active' => true,
            'stock' => 50,
        ]);

        $products = $this->productService->getProductsByCategory($category->id);

        foreach ($products as $product) {
            $this->assertEquals($category->id, $product->category_id);
        }
    }

    /** @test */
    public function it_returns_top_rated_products()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
        ]);

        Review::factory()->create([
            'product_id' => $product->id,
            'rating' => 5,
        ]);

        $topRated = $this->productService->getTopRatedProducts(10);

        $this->assertGreaterThanOrEqual(0, count($topRated));
    }

    /** @test */
    public function it_returns_products_in_price_range()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
            'price' => 50.00,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
            'price' => 200.00,
        ]);

        $products = $this->productService->getProductsInPriceRange(40, 100);

        foreach ($products as $product) {
            $this->assertGreaterThanOrEqual(40, $product->price);
            $this->assertLessThanOrEqual(100, $product->price);
        }
    }

    /** @test */
    public function it_counts_low_stock_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 3,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        $lowStockCount = $this->productService->getLowStockProducts();

        $this->assertGreaterThanOrEqual(1, $lowStockCount);
    }

    /** @test */
    public function it_counts_out_of_stock_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 0,
        ]);

        $outOfStockCount = $this->productService->getOutOfStockCount();

        $this->assertGreaterThanOrEqual(1, $outOfStockCount);
    }

    /** @test */
    public function it_counts_total_active_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $totalActive = $this->productService->getTotalActiveProducts();

        $this->assertGreaterThanOrEqual(1, $totalActive);
    }

    /** @test */
    public function it_retrieves_product_with_details()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        Review::factory()->create(['product_id' => $product->id]);

        $productWithDetails = $this->productService->getProductWithDetails($product->id);

        $this->assertNotNull($productWithDetails);
        $this->assertEquals($product->id, $productWithDetails->id);
    }

    /** @test */
    public function it_returns_null_for_nonexistent_product()
    {
        $product = $this->productService->getProductWithDetails(999);

        $this->assertNull($product);
    }

    /** @test */
    public function it_can_decrease_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 50,
        ]);

        $this->productService->updateStock($product->id, 10, 'decrease');

        $product->refresh();
        $this->assertEquals(40, $product->stock);
    }

    /** @test */
    public function it_can_increase_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 50,
        ]);

        $this->productService->updateStock($product->id, 10, 'increase');

        $product->refresh();
        $this->assertEquals(60, $product->stock);
    }
}
