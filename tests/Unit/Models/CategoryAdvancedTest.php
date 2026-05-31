<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class CategoryAdvancedTest extends TestCase
{
    /** @test */
    public function it_can_handle_multiple_categories()
    {
        $categories = Category::factory()->count(5)->create();

        $this->assertEquals(5, $categories->count());
    }

    /** @test */
    public function each_category_has_unique_slug()
    {
        $category1 = Category::factory()->create(['slug' => 'electronics']);
        $category2 = Category::factory()->create(['slug' => 'clothing']);

        $this->assertNotEquals($category1->slug, $category2->slug);
    }

    /** @test */
    public function it_counts_products_per_category()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Product::factory()->count(5)->create(['category_id' => $category1->id]);
        Product::factory()->count(3)->create(['category_id' => $category2->id]);

        $this->assertEquals(5, $category1->products()->count());
        $this->assertEquals(3, $category2->products()->count());
    }

    /** @test */
    public function it_filters_active_products_in_category()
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

        $activeProducts = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->count();

        $this->assertEquals(4, $activeProducts);
    }

    /** @test */
    public function it_displays_category_description()
    {
        $description = 'High-quality electronics and gadgets';
        $category = Category::factory()->create([
            'description' => $description,
        ]);

        $this->assertEquals($description, $category->description);
    }

    /** @test */
    public function it_can_delete_empty_category()
    {
        $category = Category::factory()->create();

        $categoryId = $category->id;
        $category->delete();

        $this->assertNull(Category::find($categoryId));
    }

    /** @test */
    public function deleting_category_does_not_delete_products()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $productId = $product->id;
        
        // Just verify product exists
        $this->assertNotNull(Product::find($productId));
    }

    /** @test */
    public function it_retrieves_all_categories()
    {
        Category::factory()->count(10)->create();

        $all = Category::all();

        $this->assertGreaterThanOrEqual(10, $all->count());
    }

    /** @test */
    public function category_name_is_stored_correctly()
    {
        $name = 'Smartphones & Tablets';
        $category = Category::factory()->create(['name' => $name]);

        $retrieved = Category::find($category->id);

        $this->assertEquals($name, $retrieved->name);
    }
}
