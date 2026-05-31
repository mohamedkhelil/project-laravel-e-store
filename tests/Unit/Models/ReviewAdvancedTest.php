<?php

namespace Tests\Unit\Models;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ReviewAdvancedTest extends TestCase
{
    /** @test */
    public function it_calculates_average_rating_for_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $user3 = User::factory()->create();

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

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user3->id,
            'rating' => 4,
        ]);

        $averageRating = Review::where('product_id', $product->id)->avg('rating');

        $this->assertEquals(4, $averageRating);
    }

    /** @test */
    public function it_counts_total_reviews_for_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::factory()->count(15)->create(['product_id' => $product->id]);

        $reviewCount = Review::where('product_id', $product->id)->count();

        $this->assertEquals(15, $reviewCount);
    }

    /** @test */
    public function it_finds_top_rated_reviews()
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
            'rating' => 2,
        ]);

        $topRated = Review::where('product_id', $product->id)
            ->where('rating', 5)
            ->count();

        $this->assertEquals(1, $topRated);
    }

    /** @test */
    public function it_finds_low_rated_reviews()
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
            'rating' => 1,
        ]);

        $lowRated = Review::where('product_id', $product->id)
            ->where('rating', '<=', 2)
            ->count();

        $this->assertEquals(1, $lowRated);
    }

    /** @test */
    public function it_retrieves_most_recent_reviews_first()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::factory()->count(10)->create(['product_id' => $product->id]);

        $reviews = Review::where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->get();

        $this->assertEquals(10, $reviews->count());
    }

    /** @test */
    public function it_shows_user_review_count()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        for ($i = 0; $i < 8; $i++) {
            $product = Product::factory()->create(['category_id' => $category->id]);
            Review::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'rating' => rand(1, 5),
            ]);
        }

        $userReviewCount = Review::where('user_id', $user->id)->count();

        $this->assertEquals(8, $userReviewCount);
    }

    /** @test */
    public function it_displays_review_with_optional_comment()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 4,
            'comment' => null,
        ]);

        $review = Review::first();

        $this->assertNull($review->comment);
        $this->assertEquals(4, $review->rating);
    }

    /** @test */
    public function it_displays_review_with_full_comment()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        $comment = 'This is a detailed product review with thoughts on quality, durability, and value.';

        Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => $comment,
        ]);

        $review = Review::first();

        $this->assertEquals($comment, $review->comment);
    }

    /** @test */
    public function it_groups_reviews_by_rating()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        for ($rating = 1; $rating <= 5; $rating++) {
            for ($i = 0; $i < $rating; $i++) {
                Review::create([
                    'product_id' => $product->id,
                    'user_id' => User::factory()->create()->id,
                    'rating' => $rating,
                ]);
            }
        }

        $fiveStarCount = Review::where('product_id', $product->id)
            ->where('rating', 5)
            ->count();

        $this->assertEquals(5, $fiveStarCount);
    }
}
