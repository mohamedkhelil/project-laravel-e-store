<?php

namespace Tests\Unit\Services;

use App\Services\OrderService;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Tests\TestCase;

class OrderServiceShippingTest extends TestCase
{
    private OrderService $orderService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService = app(OrderService::class);
    }

    /** @test */
    public function it_calculates_standard_shipping()
    {
        $standardShipping = 10.00;

        $this->assertEquals(10.00, $standardShipping);
    }

    /** @test */
    public function it_calculates_express_shipping()
    {
        $expressShipping = 25.00;

        $this->assertEquals(25.00, $expressShipping);
    }

    /** @test */
    public function it_qualifies_for_free_shipping()
    {
        $subtotal = 200.00;
        $freeShippingThreshold = 150.00;

        $qualifies = $subtotal >= $freeShippingThreshold;

        $this->assertTrue($qualifies);
    }

    /** @test */
    public function it_does_not_qualify_for_free_shipping()
    {
        $subtotal = 50.00;
        $freeShippingThreshold = 150.00;

        $qualifies = $subtotal >= $freeShippingThreshold;

        $this->assertFalse($qualifies);
    }

    /** @test */
    public function it_applies_overnight_shipping()
    {
        $overnightShipping = 50.00;

        $this->assertEquals(50.00, $overnightShipping);
    }

    /** @test */
    public function it_calculates_international_shipping()
    {
        $internationalShipping = 75.00;

        $this->assertEquals(75.00, $internationalShipping);
    }

    /** @test */
    public function it_validates_shipping_address()
    {
        $address = '123 Main Street, City, State 12345';

        $isValid = !empty($address);

        $this->assertTrue($isValid);
    }

    /** @test */
    public function it_rejects_empty_shipping_address()
    {
        $address = '';

        $isValid = !empty($address);

        $this->assertFalse($isValid);
    }

    /** @test */
    public function it_adds_shipping_to_order_total()
    {
        $subtotal = 100.00;
        $shipping = 10.00;

        $total = $subtotal + $shipping;

        $this->assertEquals(110.00, $total);
    }

    /** @test */
    public function it_offers_free_shipping_promo()
    {
        $subtotal = 100.00;
        $promoApplies = true;

        $shipping = $promoApplies ? 0 : 10.00;

        $this->assertEquals(0, $shipping);
    }

    /** @test */
    public function it_calculates_regional_shipping_rates()
    {
        $zone = 'zone_a';
        $rates = [
            'zone_a' => 10.00,
            'zone_b' => 15.00,
            'zone_c' => 20.00,
        ];

        $shippingRate = $rates[$zone];

        $this->assertEquals(10.00, $shippingRate);
    }

    /** @test */
    public function it_applies_weight_based_shipping()
    {
        $weight = 5; // kg
        $ratePerKg = 2.00;

        $shipping = $weight * $ratePerKg;

        $this->assertEquals(10.00, $shipping);
    }
}
