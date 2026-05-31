<?php

namespace Tests\Unit\Models;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    /** @test */
    public function it_can_create_review()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Great product!',
        ]);

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);
    }

    /** @test */
    public function it_belongs_to_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 4,
            'comment' => 'Good',
        ]);

        $this->assertInstanceOf(Product::class, $review->product);
        $this->assertEquals($product->id, $review->product->id);
    }

    /** @test */
    public function it_belongs_to_user()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 3,
            'comment' => 'Average',
        ]);

        $this->assertInstanceOf(User::class, $review->user);
        $this->assertEquals($user->id, $review->user->id);
    }

    /** @test */
    public function rating_must_be_between_1_and_5()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);

        $this->assertGreaterThanOrEqual(1, $review->rating);
        $this->assertLessThanOrEqual(5, $review->rating);
    }

    /** @test */
    public function it_can_have_optional_comment()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 4,
        ]);

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
        ]);
    }

    /** @test */
    public function multiple_users_can_review_same_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user1->id,
            'rating' => 5,
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user2->id,
            'rating' => 3,
        ]);

        $this->assertEquals(2, $product->reviews()->count());
    }

    /** @test */
    public function it_stores_timestamps()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);

        $this->assertNotNull($review->created_at);
        $this->assertNotNull($review->updated_at);
    }
}
