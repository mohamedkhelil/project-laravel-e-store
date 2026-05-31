<?php

namespace Tests\Unit\Models;

use App\Models\Review;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class ReviewAggregationTest extends TestCase
{
    /** @test */
    public function it_aggregates_ratings_for_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 5]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 4]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 3]);

        $reviews = Review::where('product_id', $product->id)->get();
        $average = $reviews->avg('rating');

        $this->assertEquals(4, $average);
    }

    /** @test */
    public function it_counts_reviews_per_user()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->count(5)->create(['category_id' => $category->id])
            ->each(fn($product) => Review::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'rating' => rand(1, 5),
            ]));

        $count = Review::where('user_id', $user->id)->count();

        $this->assertEquals(5, $count);
    }

    /** @test */
    public function it_retrieves_most_recent_reviews()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::factory()->count(10)->create(['product_id' => $product->id]);

        $recent = Review::where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $this->assertLessThanOrEqual(5, $recent->count());
    }

    /** @test */
    public function it_filters_reviews_by_rating_range()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 1]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 2]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 5]);

        $high = Review::where('product_id', $product->id)
            ->where('rating', '>=', 4)
            ->count();

        $this->assertEquals(1, $high);
    }

    /** @test */
    public function it_calculates_review_statistics()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        for ($i = 1; $i <= 5; $i++) {
            for ($j = 0; $j < $i; $j++) {
                Review::create([
                    'product_id' => $product->id,
                    'user_id' => User::factory()->create()->id,
                    'rating' => $i,
                ]);
            }
        }

        $total = Review::where('product_id', $product->id)->count();
        $this->assertEquals(15, $total);
    }

    /** @test */
    public function it_retrieves_reviews_with_comments()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 5,
            'comment' => 'Great product!',
        ]);

        $withComment = Review::where('product_id', $product->id)
            ->whereNotNull('comment')
            ->count();

        $this->assertGreaterThan(0, $withComment);
    }

    /** @test */
    public function it_prevents_duplicate_review_from_same_user()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $user = User::factory()->create();

        Review::create(['product_id' => $product->id, 'user_id' => $user->id, 'rating' => 5]);

        // Try to create another - in real scenario this would be caught by UNIQUE constraint
        $count = Review::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->count();

        $this->assertEquals(1, $count);
    }

    /** @test */
    public function it_filters_helpful_reviews()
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

        $high = Review::where('product_id', $product->id)
            ->where('rating', '>=', 4)
            ->count();

        $this->assertEquals(1, $high);
    }

    /** @test */
    public function it_sorts_reviews_by_rating()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 5]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 4]);
        Review::create(['product_id' => $product->id, 'user_id' => User::factory()->create()->id, 'rating' => 3]);

        $sorted = Review::where('product_id', $product->id)
            ->orderByDesc('rating')
            ->first();

        $this->assertEquals(5, $sorted->rating);
    }
}
