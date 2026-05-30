<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Review;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReviewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_review(): void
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
        ]);
    }

    public function test_user_can_update_their_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        Review::factory()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 3,
        ]);

        $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 5,
            'comment' => 'Changed my mind, it\'s great!',
        ]);

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);
    }

    public function test_unauthenticated_user_cannot_submit_review(): void
    {
        $product = Product::factory()->create();

        $response = $this->post("/products/{$product->id}/reviews", [
            'rating' => 5,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_review_validation_rejects_invalid_rating(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post("/products/{$product->id}/reviews", [
            'rating' => 10,
        ]);

        $response->assertSessionHasErrors('rating');
    }
}
