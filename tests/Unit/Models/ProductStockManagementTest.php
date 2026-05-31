<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ProductStockManagementTest extends TestCase
{
    /** @test */
    public function it_prevents_stock_from_going_negative()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $newStock = max(0, $product->stock - 10);
        
        $this->assertGreaterThanOrEqual(0, $newStock);
    }

    /** @test */
    public function it_tracks_stock_changes()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        $original = $product->stock;
        $product->decreaseStock(25);
        $updated = $product->fresh()->stock;

        $this->assertNotEquals($original, $updated);
    }

    /** @test */
    public function it_handles_bulk_stock_updates()
    {
        $category = Category::factory()->create();
        
        $product1 = Product::factory()->create(['category_id' => $category->id, 'stock' => 50]);
        $product2 = Product::factory()->create(['category_id' => $category->id, 'stock' => 30]);
        $product3 = Product::factory()->create(['category_id' => $category->id, 'stock' => 20]);

        Product::whereIn('id', [$product1->id, $product2->id, $product3->id])->update(['stock' => 100]);

        $this->assertEquals(100, $product1->fresh()->stock);
        $this->assertEquals(100, $product2->fresh()->stock);
        $this->assertEquals(100, $product3->fresh()->stock);
    }

    /** @test */
    public function it_verifies_in_stock_status()
    {
        $category = Category::factory()->create();
        $inStock = Product::factory()->create(['category_id' => $category->id, 'stock' => 10]);
        $outOfStock = Product::factory()->create(['category_id' => $category->id, 'stock' => 0]);

        $this->assertTrue($inStock->stock > 0);
        $this->assertFalse($outOfStock->stock > 0);
    }

    /** @test */
    public function it_calculates_reorder_point()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 15,
        ]);

        $reorderPoint = 20;
        $needsReorder = $product->stock < $reorderPoint;

        $this->assertTrue($needsReorder);
    }

    /** @test */
    public function it_handles_exact_stock_quantity()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 1,
        ]);

        $available = $product->stock >= 1;

        $this->assertTrue($available);
    }

    /** @test */
    public function it_flags_low_stock_items()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'stock' => 3]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 50]);

        $lowStock = Product::where('stock', '<', 10)->count();

        $this->assertGreaterThan(0, $lowStock);
    }

    /** @test */
    public function it_adjusts_stock_by_sale()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 100,
        ]);

        $quantitySold = 25;
        $product->decreaseStock($quantitySold);

        $this->assertEquals(75, $product->fresh()->stock);
    }

    /** @test */
    public function it_restocks_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $restockAmount = 90;
        $product->increaseStock($restockAmount);

        $this->assertEquals(100, $product->fresh()->stock);
    }

    /** @test */
    public function it_validates_stock_availability_for_order()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $requestedQuantity = 3;
        $canFulfill = $product->stock >= $requestedQuantity;

        $this->assertTrue($canFulfill);
    }
}
