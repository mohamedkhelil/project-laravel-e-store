<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Review;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_average_rating_with_no_reviews_returns_zero(): void
    {
        $product = Product::factory()->create();

        $average = $product->getAverageRating();

        $this->assertEquals(0, $average);
    }

    public function test_get_average_rating_calculates_correctly(): void
    {
        $product = Product::factory()->create();

        // Create reviews with ratings 1, 3, 5
        Review::factory()->create(['product_id' => $product->id, 'rating' => 1]);
        Review::factory()->create(['product_id' => $product->id, 'rating' => 3]);
        Review::factory()->create(['product_id' => $product->id, 'rating' => 5]);

        $average = $product->getAverageRating();

        // Average should be (1 + 3 + 5) / 3 = 3
        $this->assertEquals(3, $average);
    }

    public function test_product_has_many_reviews(): void
    {
        $product = Product::factory()->create();

        // Create 3 reviews for this product
        Review::factory()->count(3)->create(['product_id' => $product->id]);

        // Create reviews for another product (should not be counted)
        $otherProduct = Product::factory()->create();
        Review::factory()->count(2)->create(['product_id' => $otherProduct->id]);

        $reviewCount = $product->reviews()->count();

        $this->assertEquals(3, $reviewCount);
    }
}
