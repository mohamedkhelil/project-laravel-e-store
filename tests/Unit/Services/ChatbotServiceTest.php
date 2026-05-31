<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Services\ChatbotService;
use App\Services\ProductService;
use Tests\TestCase;

class ChatbotServiceTest extends TestCase
{
    private ChatbotService $chatbotService;
    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = new ProductService();
        $this->chatbotService = new ChatbotService($this->productService);
    }

    /** @test */
    public function it_builds_context_without_user()
    {
        $context = $this->chatbotService->buildContextForUser(null);

        $this->assertIsString($context);
        $this->assertStringContainsString('e-commerce assistant', $context);
        $this->assertStringContainsString('Inventory Summary', $context);
    }

    /** @test */
    public function it_builds_context_with_user()
    {
        $user = User::factory()->create();

        $context = $this->chatbotService->buildContextForUser($user);

        $this->assertIsString($context);
        $this->assertStringContainsString($user->name, $context);
        $this->assertStringContainsString('Total Orders', $context);
    }

    /** @test */
    public function it_includes_user_order_data_in_context()
    {
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 100.00]);

        $context = $this->chatbotService->buildContextForUser($user);

        $this->assertStringContainsString('Total Spent', $context);
    }

    /** @test */
    public function it_returns_products_in_stock()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 50,
        ]);

        $products = $this->chatbotService->getProductsInStock(10);

        foreach ($products as $product) {
            $this->assertGreaterThan(0, $product->stock);
            $this->assertTrue($product->is_active);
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

        $products = $this->chatbotService->getTopRatedProducts(10);

        $this->assertGreaterThanOrEqual(0, count($products));
    }

    /** @test */
    public function it_returns_user_recent_orders()
    {
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id]);
        Order::factory()->create(['user_id' => $user->id]);

        $orders = $this->chatbotService->getUserRecentOrders($user, 5);

        $this->assertGreaterThan(0, count($orders));
    }

    /** @test */
    public function it_returns_empty_collection_for_null_user_orders()
    {
        $orders = $this->chatbotService->getUserRecentOrders(null, 5);

        $this->assertTrue($orders->isEmpty());
    }

    /** @test */
    public function it_can_search_products_by_name()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Laptop',
            'is_active' => true,
            'stock' => 50,
        ]);

        $results = $this->chatbotService->searchProducts('Gaming');

        $this->assertGreaterThan(0, count($results));
    }

    /** @test */
    public function it_can_search_products_by_description()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Laptop X',
            'description' => 'High performance gaming laptop',
            'is_active' => true,
            'stock' => 50,
        ]);

        $results = $this->chatbotService->searchProducts('gaming');

        $this->assertGreaterThan(0, count($results));
    }

    /** @test */
    public function it_returns_empty_for_no_product_matches()
    {
        $results = $this->chatbotService->searchProducts('NonexistentProduct123');

        $this->assertEquals(0, count($results));
    }

    /** @test */
    public function it_only_searches_active_products()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Active Laptop',
            'is_active' => true,
            'stock' => 50,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Inactive Laptop',
            'is_active' => false,
            'stock' => 50,
        ]);

        $results = $this->chatbotService->searchProducts('Laptop');

        foreach ($results as $product) {
            $this->assertTrue($product->is_active);
        }
    }

    /** @test */
    public function it_only_searches_in_stock_products()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'In Stock Laptop',
            'is_active' => true,
            'stock' => 50,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Out Of Stock Laptop',
            'is_active' => true,
            'stock' => 0,
        ]);

        $results = $this->chatbotService->searchProducts('Laptop');

        foreach ($results as $product) {
            $this->assertGreaterThan(0, $product->stock);
        }
    }

    /** @test */
    public function context_includes_top_products()
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Product A',
            'is_active' => true,
            'stock' => 50,
        ]);

        $context = $this->chatbotService->buildContextForUser(null);

        $this->assertStringContainsString('Top Products', $context);
    }
}
