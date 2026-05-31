<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    private CartService $cartService;
    private User $user;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cartService = new CartService();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create(['stock' => 100, 'price' => 50.00]);
    }

    /** @test */
    public function it_can_add_product_to_cart()
    {
        $cart = $this->cartService->addToCart($this->user, $this->product->id, 2);

        $this->assertDatabaseHas('carts', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
        $this->assertEquals(2, $cart->quantity);
    }

    /** @test */
    public function it_increments_quantity_when_adding_existing_product()
    {
        $this->cartService->addToCart($this->user, $this->product->id, 2);
        $cart = $this->cartService->addToCart($this->user, $this->product->id, 3);

        $this->assertEquals(5, $cart->quantity);
    }

    /** @test */
    public function it_throws_exception_for_nonexistent_product()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Product not found');

        $this->cartService->addToCart($this->user, 999, 1);
    }

    /** @test */
    public function it_throws_exception_when_insufficient_stock()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Insufficient stock');

        $this->cartService->addToCart($this->user, $this->product->id, 150);
    }

    /** @test */
    public function it_can_update_cart_quantity()
    {
        $cart = $this->cartService->addToCart($this->user, $this->product->id, 2);
        $updated = $this->cartService->updateCartQuantity($cart->id, 5, $this->user);

        $this->assertEquals(5, $updated->quantity);
    }

    /** @test */
    public function it_throws_exception_when_updating_with_zero_quantity()
    {
        $cart = $this->cartService->addToCart($this->user, $this->product->id, 2);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Item removed from cart');

        $this->cartService->updateCartQuantity($cart->id, 0, $this->user);
    }

    /** @test */
    public function it_can_remove_item_from_cart()
    {
        $cart = $this->cartService->addToCart($this->user, $this->product->id, 2);
        $removed = $this->cartService->removeFromCart($cart->id, $this->user);

        $this->assertTrue($removed);
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    /** @test */
    public function it_calculates_cart_total_correctly()
    {
        $this->cartService->addToCart($this->user, $this->product->id, 2);
        $product2 = Product::factory()->create(['stock' => 100, 'price' => 30.00]);
        $this->cartService->addToCart($this->user, $product2->id, 3);

        $total = $this->cartService->getCartTotal($this->user);
        $expected = (2 * 50.00) + (3 * 30.00);

        $this->assertEquals($expected, $total);
    }

    /** @test */
    public function it_returns_zero_total_for_empty_cart()
    {
        $total = $this->cartService->getCartTotal($this->user);
        $this->assertEquals(0, $total);
    }

    /** @test */
    public function it_can_get_cart_items_for_user()
    {
        $this->cartService->addToCart($this->user, $this->product->id, 2);
        $items = $this->cartService->getCartItems($this->user);

        $this->assertGreaterThan(0, count($items));
    }
}
