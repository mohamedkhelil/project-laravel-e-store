<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class CategoryRelationshipTest extends TestCase
{
    /** @test */
    public function it_loads_all_products_for_category()
    {
        $category = Category::factory()->create();
        
        $products = Product::factory()->count(7)->create(['category_id' => $category->id]);

        $loaded = $category->load('products');
        $this->assertEquals(7, $loaded->products->count());
    }

    /** @test */
    public function it_gets_active_products_only()
    {
        $category = Category::factory()->create();
        
        Product::factory()->count(4)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        Product::factory()->count(2)->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $active = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->count();
        
        $this->assertEquals(4, $active);
    }

    /** @test */
    public function it_retrieves_category_by_slug()
    {
        $category = Category::factory()->create(['slug' => 'test-category']);

        $found = Category::where('slug', 'test-category')->first();
        
        $this->assertNotNull($found);
        $this->assertEquals('test-category', $found->slug);
    }

    /** @test */
    public function it_counts_total_inventory_in_category()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'stock' => 50]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 30]);
        Product::factory()->create(['category_id' => $category->id, 'stock' => 20]);

        $total = Product::where('category_id', $category->id)->sum('stock');
        
        $this->assertEquals(100, $total);
    }

    /** @test */
    public function it_calculates_average_price_in_category()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'price' => 100.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 200.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 300.00]);

        $avg = Product::where('category_id', $category->id)->avg('price');
        
        $this->assertEquals(200, $avg);
    }

    /** @test */
    public function it_finds_highest_priced_product()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create(['category_id' => $category->id, 'price' => 99.99]);
        $expensive = Product::factory()->create(['category_id' => $category->id, 'price' => 999.99]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 199.99]);

        $highest = Product::where('category_id', $category->id)
            ->orderByDesc('price')
            ->first();
        
        $this->assertEquals(999.99, $highest->price);
    }

    /** @test */
    public function it_finds_lowest_priced_product()
    {
        $category = Category::factory()->create();
        
        $cheapest = Product::factory()->create(['category_id' => $category->id, 'price' => 9.99]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 99.99]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 199.99]);

        $lowest = Product::where('category_id', $category->id)
            ->orderBy('price')
            ->first();
        
        $this->assertEquals(9.99, $lowest->price);
    }

    /** @test */
    public function it_handles_empty_category()
    {
        $category = Category::factory()->create();

        $productCount = Product::where('category_id', $category->id)->count();
        
        $this->assertEquals(0, $productCount);
    }
}
