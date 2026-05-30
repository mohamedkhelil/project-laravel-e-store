<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_products_list(): void
    {
        Product::factory()->count(10)->create();

        $response = $this->get('/products');

        $response->assertStatus(200);
    }

    public function test_can_view_single_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->get("/products/{$product->slug}");

        $response->assertStatus(200);
    }

    public function test_product_view_count_increments(): void
    {
        $product = Product::factory()->create(['views' => 0]);

        $this->get("/products/{$product->slug}");

        $this->assertEquals(1, $product->fresh()->views);
    }

    public function test_can_filter_products_by_search(): void
    {
        Product::factory()->create(['name' => 'iPhone 15']);
        Product::factory()->create(['name' => 'Samsung Galaxy']);

        $response = $this->get('/products?search=iPhone');

        $response->assertStatus(200);
    }

    public function test_can_filter_products_by_category(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(5)->create(['category_id' => $category->id]);
        Product::factory()->count(3)->create();

        $response = $this->get("/products?category={$category->id}");

        $response->assertStatus(200);
    }
}
