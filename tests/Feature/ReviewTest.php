<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Review;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 5,
            'comment' => 'Excellent product!',
        ]);

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Excellent product!',
        ]);
    }

    public function test_unauthenticated_user_cannot_create_review(): void
    {
        $product = Product::factory()->create();

        $response = $this->post("/products/{$product->id}/reviews", [
            'rating' => 5,
            'comment' => 'Test review',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_review_rating_must_be_1_to_5(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        // Test rating 0
        $response = $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 0,
            'comment' => 'Test',
        ]);
        $response->assertSessionHasErrors('rating');

        // Test rating 6
        $response = $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 6,
            'comment' => 'Test',
        ]);
        $response->assertSessionHasErrors('rating');

        // Test valid ratings
        $response = $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 1,
            'comment' => 'Test',
        ]);
        $this->assertDatabaseHas('reviews', [
            'rating' => 1,
        ]);
    }

    public function test_user_can_only_have_one_review_per_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        // Create first review
        $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 5,
            'comment' => 'First review',
        ]);

        // Attempt to create second review - should update instead
        $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 3,
            'comment' => 'Second review',
        ]);

        // Should have only one review from this user for this product
        $reviewCount = Review::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->count();

        $this->assertEquals(1, $reviewCount);

        // Check that the review was updated
        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 3,
            'comment' => 'Second review',
        ]);
    }

    public function test_review_author_can_delete_own_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $review = Review::factory()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete("/reviews/{$review->id}");

        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
    }

    public function test_non_author_cannot_delete_review(): void
    {
        $author = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();
        $review = Review::factory()->create([
            'product_id' => $product->id,
            'user_id' => $author->id,
        ]);

        $response = $this->actingAs($otherUser)->delete("/reviews/{$review->id}");

        $response->assertStatus(403);

        // Review should still exist
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
        ]);
    }
}
