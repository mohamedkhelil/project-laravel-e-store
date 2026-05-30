<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $totalAmount = $this->faker->randomFloat(2, 50, 500);
        $taxAmount = $totalAmount * 0.1;
        $shippingCost = $this->faker->randomElement([0, 5, 10, 15]);
        
        return [
            'user_id' => User::factory(),
            'order_number' => 'ORD-' . strtoupper($this->faker->unique()->bothify('??##????')),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'shipped', 'delivered']),
            'total_amount' => $totalAmount,
            'tax_amount' => round($taxAmount, 2),
            'shipping_cost' => $shippingCost,
            'shipping_address' => $this->faker->address(),
            'billing_address' => $this->faker->optional()->address(),
            'notes' => $this->faker->optional()->sentence(),
            'shipped_at' => $this->faker->optional()->dateTimeThisMonth(),
            'delivered_at' => $this->faker->optional()->dateTimeThisMonth(),
        ];
    }

    public function pending(): Factory
    {
        return $this->state(function (array $attributes) {
            return ['status' => 'pending'];
        });
    }

    public function delivered(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'delivered',
                'delivered_at' => now(),
            ];
        });
    }
}
