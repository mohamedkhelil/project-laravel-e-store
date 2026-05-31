<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Tests\TestCase;

class ProductCategoryRelationshipTest extends TestCase
{
    /** @test */
    public function it_retrieves_all_products_in_category()
    {
        $category = Category::factory()->create();
        Product::factory()->count(5)->create(['category_id' => $category->id]);

        $products = Product::where('category_id', $category->id)->get();

        $this->assertEquals(5, $products->count());
    }

    /** @test */
    public function it_filters_active_products_in_category()
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create(['category_id' => $category->id, 'is_active' => true]);
        Product::factory()->count(2)->create(['category_id' => $category->id, 'is_active' => false]);

        $active = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->count();

        $this->assertEquals(3, $active);
    }

    /** @test */
    public function it_counts_total_products_in_category()
    {
        $category = Category::factory()->create();
        Product::factory()->count(7)->create(['category_id' => $category->id]);

        $count = Product::where('category_id', $category->id)->count();

        $this->assertEquals(7, $count);
    }

    /** @test */
    public function it_calculates_average_price_per_category()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 100.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 200.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 300.00]);

        $average = Product::where('category_id', $category->id)
            ->average('price');

        $this->assertEquals(200.00, $average);
    }

    /** @test */
    public function it_finds_cheapest_product_in_category()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 100.00]);
        $cheapest = Product::factory()->create(['category_id' => $category->id, 'price' => 50.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 75.00]);

        $found = Product::where('category_id', $category->id)
            ->orderBy('price')
            ->first();

        $this->assertEquals($cheapest->id, $found->id);
    }

    /** @test */
    public function it_finds_most_expensive_product_in_category()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 100.00]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 75.00]);
        $expensive = Product::factory()->create(['category_id' => $category->id, 'price' => 500.00]);

        $found = Product::where('category_id', $category->id)
            ->orderByDesc('price')
            ->first();

        $this->assertEquals($expensive->id, $found->id);
    }

    /** @test */
    public function it_calculates_total_inventory_value()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'price' => 100.00, 'stock' => 10]);
        Product::factory()->create(['category_id' => $category->id, 'price' => 50.00, 'stock' => 20]);

        $inventory = Product::where('category_id', $category->id)->get();
        $value = $inventory->sum(fn($p) => $p->price * $p->stock);

        $this->assertEquals(2000.00, $value);
    }

    /** @test */
    public function it_retrieves_products_by_category_slug()
    {
        $category = Category::factory()->create(['slug' => 'electronics']);
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $cat = Category::where('slug', 'electronics')->first();
        $products = Product::where('category_id', $cat->id)->count();

        $this->assertEquals(3, $products);
    }

    /** @test */
    public function it_groups_products_by_category()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Product::factory()->count(4)->create(['category_id' => $category1->id]);
        Product::factory()->count(6)->create(['category_id' => $category2->id]);

        $cat1Count = Product::where('category_id', $category1->id)->count();
        $cat2Count = Product::where('category_id', $category2->id)->count();

        $this->assertEquals(4, $cat1Count);
        $this->assertEquals(6, $cat2Count);
    }

    /** @test */
    public function it_handles_empty_category()
    {
        $category = Category::factory()->create();

        $count = Product::where('category_id', $category->id)->count();

        $this->assertEquals(0, $count);
    }
}
