<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'user_message' => $this->faker->sentence(),
            'bot_response' => $this->faker->paragraph(),
            'question_type' => $this->faker->randomElement(['search', 'availability', 'recommendation', 'analysis']),
            'was_helpful' => $this->faker->optional(0.7)->boolean(),
        ];
    }
}
