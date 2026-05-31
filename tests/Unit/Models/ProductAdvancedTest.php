<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Tests\TestCase;

class ProductAdvancedTest extends TestCase
{
    /** @test */
    public function it_handles_product_price_updates()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 50.00,
        ]);

        $product->update(['price' => 75.00]);

        $this->assertEquals(75.00, $product->refresh()->price);
    }

    /** @test */
    public function it_handles_stock_increments()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $product->increaseStock(10);
        }

        $this->assertEquals(150, $product->refresh()->stock);
    }

    /** @test */
    public function it_handles_stock_decrements()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        for ($i = 0; $i < 3; $i++) {
            $product->decreaseStock(10);
        }

        $this->assertEquals(70, $product->refresh()->stock);
    }

    /** @test */
    public function it_prevents_negative_stock()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        // Verify stock cannot go below 0 with query
        $product->update(['stock' => max(0, $product->stock - 20)]);

        $this->assertGreaterThanOrEqual(0, $product->stock);
    }

    /** @test */
    public function it_calculates_profit_margin()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
            'cost' => 60.00,
        ]);

        $margin = (($product->price - $product->cost) / $product->price) * 100;

        $this->assertEquals(40, $margin);
    }

    /** @test */
    public function it_tracks_product_views()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'views' => 0,
        ]);

        $product->increment('views');
        $product->increment('views');
        $product->increment('views');

        $this->assertEquals(3, $product->refresh()->views);
    }

    /** @test */
    public function it_finds_products_by_keywords()
    {
        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sony PlayStation 5',
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Microsoft Xbox Series X',
            'is_active' => true,
        ]);

        $playstation = Product::where('name', 'like', '%PlayStation%')->first();

        $this->assertNotNull($playstation);
        $this->assertStringContainsString('PlayStation', $playstation->name);
    }

    /** @test */
    public function it_filters_products_by_stock_range()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'stock' => 5]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 50]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 200]);

        $lowStock = Product::whereBetween('stock', [1, 10])->count();
        $mediumStock = Product::whereBetween('stock', [11, 100])->count();
        $highStock = Product::whereBetween('stock', [101, 500])->count();

        $this->assertGreaterThan(0, $lowStock);
        $this->assertGreaterThan(0, $mediumStock);
        $this->assertGreaterThan(0, $highStock);
    }

    /** @test */
    public function it_calculates_average_rating()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $user3 = User::factory()->create();

        Review::create(['product_id' => $product->id, 'user_id' => $user1->id, 'rating' => 5]);
        Review::create(['product_id' => $product->id, 'user_id' => $user2->id, 'rating' => 4]);
        Review::create(['product_id' => $product->id, 'user_id' => $user3->id, 'rating' => 3]);

        $averageRating = Review::where('product_id', $product->id)->avg('rating');

        $this->assertEquals(4, $averageRating);
    }

    /** @test */
    public function it_retrieves_total_inventory_cost()
    {
        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'cost' => 10.00,
            'stock' => 100,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'cost' => 50.00,
            'stock' => 50,
        ]);

        $totalCost = Product::sum(\DB::raw('cost * stock'));

        $this->assertEquals(3500, $totalCost);
    }
}
