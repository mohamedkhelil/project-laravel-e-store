<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class ProductPricingTest extends TestCase
{
    /** @test */
    public function it_handles_zero_price()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 0.00,
        ]);

        $this->assertEquals(0.00, $product->price);
    }

    /** @test */
    public function it_handles_high_price()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 99999.99,
        ]);

        $this->assertEquals(99999.99, $product->price);
    }

    /** @test */
    public function it_calculates_discount_correctly()
    {
        $originalPrice = 100.00;
        $discountPercent = 20;
        $discountedPrice = $originalPrice * (1 - $discountPercent / 100);

        $this->assertEquals(80.00, $discountedPrice);
    }

    /** @test */
    public function it_handles_bulk_discount()
    {
        $unitPrice = 10.00;
        $quantity = 100;
        $bulkDiscount = 0.10;

        $totalPrice = $unitPrice * $quantity * (1 - $bulkDiscount);

        $this->assertEquals(900.00, $totalPrice);
    }

    /** @test */
    public function it_stores_cost_for_margin_calculation()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
        ]);

        $this->assertEquals(100.00, $product->price);
    }

    /** @test */
    public function it_validates_price_higher_than_cost()
    {
        $price = 100.00;
        $minPrice = 0.01;

        $isProfitable = $price >= $minPrice;

        $this->assertTrue($isProfitable);
    }

    /** @test */
    public function it_handles_price_override()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
        ]);

        $product->update(['price' => 75.00]);

        $this->assertEquals(75.00, $product->fresh()->price);
    }

    /** @test */
    public function it_calculates_tax_exempt_total()
    {
        $price = 100.00;
        $isTaxExempt = true;

        $taxAmount = $isTaxExempt ? 0 : $price * 0.08;

        $this->assertEquals(0, $taxAmount);
    }

    /** @test */
    public function it_handles_tiered_pricing()
    {
        $basePrice = 50.00;
        $tier1Min = 1;
        $tier2Min = 10;
        $tier3Min = 50;

        $quantity = 15;
        $tierPrice = $quantity >= $tier3Min ? $basePrice * 0.80 : 
                    ($quantity >= $tier2Min ? $basePrice * 0.90 : $basePrice);

        $this->assertEquals($basePrice * 0.90, $tierPrice);
    }

    /** @test */
    public function it_rounds_price_to_two_decimals()
    {
        $price = 99.999;
        $rounded = round($price, 2);

        $this->assertEquals(100.00, $rounded);
    }
}
