<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    /** @test */
    public function it_can_create_category()
    {
        $category = Category::factory()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);
    }

    /** @test */
    public function it_has_many_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $this->assertEquals(3, $category->products()->count());
    }

    /** @test */
    public function it_can_get_active_products()
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
        Product::factory()->create(['category_id' => $category->id, 'is_active' => false]);

        $activeProducts = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->count();

        $this->assertEquals(1, $activeProducts);
    }

    /** @test */
    public function it_can_be_created_with_icon()
    {
        $category = Category::factory()->create([
            'icon' => 'fas fa-laptop',
        ]);

        $this->assertEquals('fas fa-laptop', $category->icon);
    }

    /** @test */
    public function it_has_description()
    {
        $category = Category::factory()->create([
            'description' => 'All electronics products',
        ]);

        $this->assertEquals('All electronics products', $category->description);
    }

    /** @test */
    public function it_stores_timestamps()
    {
        $category = Category::factory()->create();

        $this->assertNotNull($category->created_at);
        $this->assertNotNull($category->updated_at);
    }
}
