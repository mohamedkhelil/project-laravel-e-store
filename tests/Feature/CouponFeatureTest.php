<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_apply_valid_coupon()
    {
        $response = $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'discount' => 10
        ]);
        $this->assertTrue(session()->has('applied_coupon'));
    }

    public function test_user_cannot_apply_invalid_coupon()
    {
        $response = $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'INVALID123'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false
        ]);
    }

    public function test_user_cannot_apply_same_coupon_twice()
    {
        // Apply coupon first time
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        // Try to apply same coupon again
        $response = $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
            'message' => 'This coupon is already applied'
        ]);
    }

    public function test_all_valid_coupons_work()
    {
        $validCoupons = ['SAVE10', 'SAVE20', 'WELCOME', 'SUMMER', 'FLASH', 'FRIEND'];

        foreach ($validCoupons as $coupon) {
            // Fresh session for each coupon
            session()->forget('applied_coupon');

            $response = $this->actingAs($this->user)->postJson('/api/coupon/apply', [
                'code' => $coupon
            ]);

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true
            ]);
            $this->assertTrue(session('applied_coupon')['code'] === $coupon);
        }
    }

    public function test_user_can_remove_coupon()
    {
        // Apply coupon first
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE10'
        ]);

        // Remove it
        $response = $this->actingAs($this->user)->postJson('/api/coupon/remove');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        $this->assertFalse(session()->has('applied_coupon'));
    }

    public function test_user_can_get_applied_coupon()
    {
        // Apply coupon
        $this->actingAs($this->user)->postJson('/api/coupon/apply', [
            'code' => 'SAVE20'
        ]);

        // Get applied coupon
        $response = $this->actingAs($this->user)->getJson('/api/coupon/applied');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'coupon' => [
                'code' => 'SAVE20',
                'discount' => 20
            ]
        ]);
    }
}
