<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Comprehensive E-Commerce Workflow Test
 * Demonstrates a complete user journey through the application
 */
class FullApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test a complete e-commerce workflow from browsing to checkout
     */
    public function test_complete_ecommerce_workflow()
    {
        // Step 1: Create test user
        $user = User::factory()->create(['email' => 'customer@example.com']);
        $this->actingAs($user);

        // Step 2: Create products
        $product1 = Product::factory()->create(['name' => 'Laptop', 'price' => 1200, 'stock' => 10]);
        $product2 = Product::factory()->create(['name' => 'Mouse', 'price' => 25, 'stock' => 50]);
        
        // Step 3: User browses products
        $response = $this->get('/products');
        $response->assertStatus(200);
        
        // Step 4: User checks wishlist and adds product
        $this->postJson("/wishlist/{$product1->id}/toggle")
            ->assertStatus(200)
            ->assertJsonPath('in_wishlist', true);
        
        // Verify wishlist count
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $this->assertEquals(1, $wishlistCount);
        
        // Step 5: User adds products to cart
        $this->postJson("/cart/add/{$product1->id}", ['quantity' => 1])
            ->assertStatus(200)
            ->assertJsonPath('success', true);
        
        $this->postJson("/cart/add/{$product2->id}", ['quantity' => 2])
            ->assertStatus(200)
            ->assertJsonPath('success', true);
        
        // Verify cart has items
        $cartCount = Cart::where('user_id', $user->id)->count();
        $this->assertEquals(2, $cartCount);
        
        // Step 6: User views cart
        $response = $this->get('/cart');
        $response->assertStatus(200);
        
        // Step 7: User updates cart quantity
        $cart = Cart::where('user_id', $user->id)->first();
        $this->putJson("/cart/{$cart->id}", ['quantity' => 2])
            ->assertStatus(200);
        
        // Step 8: User creates order (checkout)
        $this->postJson('/cart/checkout')
            ->assertStatus(200);
        
        // Verify order was created
        $orderCount = Order::where('user_id', $user->id)->count();
        $this->assertGreaterThan(0, $orderCount);
        
        // Step 9: User adds review to purchased product
        $order = Order::where('user_id', $user->id)->first();
        $this->assertNotNull($order);
        
        $this->postJson("/products/{$product1->id}/reviews", [
            'rating' => 5,
            'comment' => 'Excellent product!'
        ])->assertStatus(201);
        
        // Verify review was saved
        $review = Review::where('user_id', $user->id)->first();
        $this->assertNotNull($review);
        $this->assertEquals(5, $review->rating);
    }

    /**
     * Test cart functionality with stock validation
     */
    public function test_cart_stock_validation()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        
        $this->actingAs($user);
        
        // Try to add more than available stock
        $response = $this->postJson("/cart/add/{$product->id}", ['quantity' => 10]);
        $response->assertStatus(400)
            ->assertJsonPath('success', false);
        
        // Verify nothing was added to cart
        $this->assertDatabaseMissing('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    /**
     * Test wishlist toggle functionality
     */
    public function test_wishlist_toggle()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        
        $this->actingAs($user);
        
        // Add to wishlist
        $response = $this->postJson("/wishlist/{$product->id}/toggle");
        $response->assertJsonPath('in_wishlist', true);
        
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        
        // Remove from wishlist
        $response = $this->postJson("/wishlist/{$product->id}/toggle");
        $response->assertJsonPath('in_wishlist', false);
        
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    /**
     * Test order creation and retrieval
     */
    public function test_order_workflow()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'stock' => 10]);
        
        $this->actingAs($user);
        
        // Add to cart
        $this->postJson("/cart/add/{$product->id}", ['quantity' => 2]);
        
        // Create order
        $response = $this->postJson('/cart/checkout');
        $response->assertStatus(200);
        
        // Verify order exists
        $order = Order::where('user_id', $user->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(200, $order->total_amount); // 2 * 100
        
        // View orders
        $response = $this->get('/orders');
        $response->assertStatus(200);
    }

    /**
     * Test authorization - users can only access their data
     */
    public function test_authorization_users_cannot_access_others_data()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $product = Product::factory()->create(['price' => 50, 'stock' => 10]);
        
        // User1 adds to cart
        $this->actingAs($user1);
        $this->postJson("/cart/add/{$product->id}", ['quantity' => 1]);
        $cart1 = Cart::where('user_id', $user1->id)->first();
        
        // User2 tries to update user1's cart item
        $this->actingAs($user2);
        $response = $this->putJson("/cart/{$cart1->id}", ['quantity' => 5]);
        
        // Should be unauthorized
        $response->assertStatus(403);
    }

    /**
     * Test user authentication requirements
     */
    public function test_authenticated_routes_require_login()
    {
        $product = Product::factory()->create();
        
        // Try to access authenticated routes without login
        $this->postJson("/cart/add/{$product->id}", ['quantity' => 1])
            ->assertStatus(401);
        
        $this->get('/cart')
            ->assertStatus(302); // Redirect to login
        
        $this->get('/wishlist')
            ->assertStatus(302);
        
        $this->get('/orders')
            ->assertStatus(302);
    }

    /**
     * Test admin features
     */
    public function test_admin_can_manage_products()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create();
        
        $this->actingAs($admin);
        
        // Admin can access admin dashboard
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
        
        // Admin can view products management
        $response = $this->get('/admin/products');
        $response->assertStatus(200);
    }
}
