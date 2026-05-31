<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class CategoryModelTest extends TestCase
{
    /** @test */
    public function it_can_create_category()
    {
        $category = Category::factory()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Electronics',
        ]);
    }

    /** @test */
    public function it_has_many_products()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $this->assertTrue($category->products->contains($product));
    }

    /** @test */
    public function it_can_get_active_products()
    {
        $category = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $activeProducts = $category->activeProducts;

        foreach ($activeProducts as $product) {
            $this->assertTrue($product->is_active);
        }
    }

    /** @test */
    public function it_can_be_created_with_icon()
    {
        $category = Category::factory()->create([
            'name' => 'Books',
            'icon' => 'bi-book',
        ]);

        $this->assertEquals('bi-book', $category->icon);
    }

    /** @test */
    public function it_has_mass_assignable_attributes()
    {
        $data = [
            'name' => 'Fashion',
            'slug' => 'fashion',
            'description' => 'Fashion products',
            'icon' => 'bi-person',
        ];

        $category = Category::create($data);

        $this->assertEquals('Fashion', $category->name);
        $this->assertEquals('fashion', $category->slug);
    }
}
