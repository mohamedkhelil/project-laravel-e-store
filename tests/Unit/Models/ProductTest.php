<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Tests\TestCase;

class ProductTest extends TestCase
{
    /** @test */
    public function it_can_create_product()
    {
        $category = Category::factory()->create();

        $product = Product::factory()->create(['category_id' => $category->id]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $category->id,
        ]);
    }

    /** @test */
    public function it_belongs_to_category()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertEquals($category->id, $product->category->id);
    }

    /** @test */
    public function it_has_many_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::factory()->count(3)->create(['product_id' => $product->id]);

        $this->assertEquals(3, $product->reviews()->count());
    }

    /** @test */
    public function it_can_filter_active_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
        Product::factory()->create(['category_id' => $category->id, 'is_active' => false]);

        $activeProducts = Product::where('is_active', true)->count();

        $this->assertEquals(1, $activeProducts);
    }

    /** @test */
    public function it_can_filter_in_stock_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'stock' => 10]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 0]);

        $inStock = Product::where('stock', '>', 0)->count();

        $this->assertGreaterThan(0, $inStock);
    }

    /** @test */
    public function it_can_decrease_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $product->decreaseStock(3);

        $this->assertEquals(7, $product->stock);
    }

    /** @test */
    public function it_can_increase_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $product->increaseStock(5);

        $this->assertEquals(15, $product->stock);
    }

    /** @test */
    public function it_can_check_if_in_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $this->assertTrue($product->stock > 0);
    }

    /** @test */
    public function it_stores_price_as_decimal()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 99.99,
        ]);

        $this->assertEquals(99.99, $product->price);
    }

    /** @test */
    public function it_can_generate_slug()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Test Product',
        ]);

        $this->assertIsString($product->slug);
    }
}
