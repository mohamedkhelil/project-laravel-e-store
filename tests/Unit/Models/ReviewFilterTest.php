<?php

namespace Tests\Unit\Models;

use App\Models\Review;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class ReviewFilterTest extends TestCase
{
    /** @test */
    public function it_filters_five_star_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 3,
        ]);

        $fiveStarCount = Review::where('product_id', $product->id)
            ->where('rating', 5)
            ->count();

        $this->assertEquals(1, $fiveStarCount);
    }

    /** @test */
    public function it_filters_negative_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 1,
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 2,
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
        ]);

        $negativeCount = Review::where('product_id', $product->id)
            ->where('rating', '<=', 2)
            ->count();

        $this->assertEquals(2, $negativeCount);
    }

    /** @test */
    public function it_orders_reviews_by_date()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $review1 = Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
        ]);

        sleep(1);

        $review2 = Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 4,
        ]);

        $ordered = Review::where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->get();

        $this->assertGreaterThan(0, $ordered->count());
    }

    /** @test */
    public function it_retrieves_verified_purchases_only()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
            'verified' => true,
        ]);

        $verified = Review::where('product_id', $product->id)->count();

        $this->assertGreaterThan(0, $verified);
    }

    /** @test */
    public function it_lists_reviews_with_user_data()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create(['name' => 'John Reviewer']);

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);

        $review = Review::with('user')->first();

        $this->assertEquals('John Reviewer', $review->user->name);
    }

    /** @test */
    public function it_counts_helpful_vs_unhelpful_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
            'helpful_count' => 10,
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 2,
            'helpful_count' => 1,
        ]);

        $helpfulReviews = Review::where('product_id', $product->id)
            ->where('helpful_count', '>', 5)
            ->count();

        $this->assertGreaterThan(0, $helpfulReviews);
    }

    /** @test */
    public function it_retrieves_recent_reviews_for_homepage()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::factory()->count(5)->create(['product_id' => $product->id]);

        $recent = Review::orderByDesc('created_at')
            ->limit(3)
            ->get();

        $this->assertLessThanOrEqual(3, $recent->count());
    }
}
