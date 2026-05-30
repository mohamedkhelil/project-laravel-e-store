<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Category ' . $this->faker->unique()->randomNumber(4),
            'slug' => 'category-' . $this->faker->unique()->randomNumber(4),
            'description' => 'High-quality products in this category offering excellent value.',
            'icon' => $this->faker->optional()->word(),
        ];
    }
}
