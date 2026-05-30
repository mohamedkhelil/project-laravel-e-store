<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    private $englishComments = [
        'Excellent product, highly recommended!',
        'Great quality and fast shipping. Very satisfied.',
        'Amazing value for money. Will buy again.',
        'Perfect for what I needed. Works as described.',
        'Best purchase ever. Exceeded my expectations.',
        'High quality item. Worth every penny.',
        'Fantastic product with great customer service.',
        'Impressive quality and excellent design.',
        'Outstanding performance and reliability.',
        'Wonderful item. Exactly as advertised.',
        'Very happy with this purchase.',
        'Great product at a great price.',
        'Would definitely recommend to others.',
        'Superb quality and fast delivery.',
        'Best in its category, hands down.',
    ];

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->optional(0.8)->randomElement($this->englishComments),
        ];
    }

    public function highRating(): Factory
    {
        return $this->state(function (array $attributes) {
            return ['rating' => $this->faker->numberBetween(4, 5)];
        });
    }

    public function lowRating(): Factory
    {
        return $this->state(function (array $attributes) {
            return ['rating' => $this->faker->numberBetween(1, 2)];
        });
    }
}
