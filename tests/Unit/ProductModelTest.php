<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created(): void
    {
        $category = Category::factory()->create();
        
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Test Product',
        ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'category_id' => $category->id,
        ]);
    }

    public function test_scope_active_returns_only_active_products(): void
    {
        Product::factory()->count(3)->create(['is_active' => false]);
        Product::factory()->count(2)->create(['is_active' => true]);

        $activeProducts = Product::active()->get();

        $this->assertCount(2, $activeProducts);
        $activeProducts->each(function (Product $product) {
            $this->assertTrue($product->is_active);
        });
    }

    public function test_scope_in_stock_returns_only_products_with_stock(): void
    {
        Product::factory()->count(2)->create(['stock' => 0]);
        Product::factory()->count(3)->create(['stock' => 10]);

        $inStockProducts = Product::inStock()->get();

        $this->assertCount(3, $inStockProducts);
        $inStockProducts->each(function (Product $product) {
            $this->assertGreaterThan(0, $product->stock);
        });
    }

    public function test_get_average_rating_returns_correct_value(): void
    {
        $product = Product::factory()->create();
        \App\Models\User::factory()->count(3)->create();
        $users = \App\Models\User::all();
        
        $product->reviews()->createMany([
            ['user_id' => $users[0]->id, 'rating' => 5, 'comment' => 'Great!'],
            ['user_id' => $users[1]->id, 'rating' => 4, 'comment' => 'Good'],
            ['user_id' => $users[2]->id, 'rating' => 3, 'comment' => 'OK'],
        ]);

        $average = $product->getAverageRating();

        $this->assertEquals(4, $average);
    }

    public function test_decrease_stock_reduces_inventory(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $product->decreaseStock(3);

        $this->assertEquals(7, $product->fresh()->stock);
    }

    public function test_is_in_stock_returns_true_when_stock_available(): void
    {
        $product = Product::factory()->create(['stock' => 5]);

        $this->assertTrue($product->isInStock());
    }

    public function test_is_in_stock_returns_false_when_out_of_stock(): void
    {
        $product = Product::factory()->create(['stock' => 0]);

        $this->assertFalse($product->isInStock());
    }
}
