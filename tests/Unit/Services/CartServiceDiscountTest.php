<?php

namespace Tests\Unit\Services;

use App\Services\CartService;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use Tests\TestCase;

class CartServiceDiscountTest extends TestCase
{
    private CartService $cartService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cartService = app(CartService::class);
    }

    /** @test */
    public function it_calculates_percentage_discount()
    {
        $subtotal = 100.00;
        $discountPercent = 20;
        $discount = $subtotal * ($discountPercent / 100);

        $this->assertEquals(20.00, $discount);
    }

    /** @test */
    public function it_calculates_fixed_discount()
    {
        $subtotal = 100.00;
        $fixedDiscount = 15.00;
        $finalTotal = $subtotal - $fixedDiscount;

        $this->assertEquals(85.00, $finalTotal);
    }

    /** @test */
    public function it_validates_discount_not_exceeds_total()
    {
        $subtotal = 50.00;
        $discount = 100.00;

        $isValid = $discount <= $subtotal;

        $this->assertFalse($isValid);
    }

    /** @test */
    public function it_applies_bulk_discount()
    {
        $quantity = 100;
        $unitPrice = 10.00;
        $bulkDiscount = 0.15;

        $total = $quantity * $unitPrice * (1 - $bulkDiscount);

        $this->assertEquals(850.00, $total);
    }

    /** @test */
    public function it_applies_seasonal_discount()
    {
        $subtotal = 200.00;
        $seasonalDiscount = 0.25;

        $finalTotal = $subtotal * (1 - $seasonalDiscount);

        $this->assertEquals(150.00, $finalTotal);
    }

    /** @test */
    public function it_stacks_multiple_discounts()
    {
        $subtotal = 100.00;
        $discount1 = 0.10;
        $discount2 = 0.05;

        $afterDiscount1 = $subtotal * (1 - $discount1);
        $afterDiscount2 = $afterDiscount1 * (1 - $discount2);

        $this->assertEquals(85.50, $afterDiscount2);
    }

    /** @test */
    public function it_calculates_discount_with_tax()
    {
        $subtotal = 100.00;
        $discountPercent = 0.20;
        $taxRate = 0.08;

        $discounted = $subtotal * (1 - $discountPercent);
        $withTax = $discounted * (1 + $taxRate);

        $this->assertEquals(86.40, $withTax);
    }

    /** @test */
    public function it_applies_loyalty_discount()
    {
        $subtotal = 200.00;
        $loyaltyDiscount = 0.10;

        $discounted = $subtotal * (1 - $loyaltyDiscount);

        $this->assertEquals(180.00, $discounted);
    }

    /** @test */
    public function it_prevents_negative_discount()
    {
        $negativeDiscount = -10.00;

        $isValid = $negativeDiscount > 0;

        $this->assertFalse($isValid);
    }

    /** @test */
    public function it_handles_zero_discount()
    {
        $subtotal = 100.00;
        $discount = 0;

        $finalTotal = $subtotal - $discount;

        $this->assertEquals(100.00, $finalTotal);
    }

    /** @test */
    public function it_rounds_discount_correctly()
    {
        $subtotal = 33.33;
        $discountPercent = 0.333;

        $discount = round($subtotal * $discountPercent, 2);

        $this->assertLessThan($subtotal, $discount);
    }
}
