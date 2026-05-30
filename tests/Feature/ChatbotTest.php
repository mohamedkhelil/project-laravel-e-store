<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_send_message_to_chatbot()
    {
        $user = User::factory()->create();

        // Create some products for context
        Product::factory()->count(5)->create(['stock' => 10]);

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'What products do you have?',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'reply',
        ]);
    }

    public function test_unauthenticated_user_cannot_send_message()
    {
        // Without actingAs, user is not authenticated
        $response = $this->postJson('/api/chatbot', [
            'message' => 'Hello',
        ]);

        // Should redirect or return 401
        $this->assertTrue($response->status() === 401 || $response->status() === 302);
    }

    public function test_message_validation()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => '', // Empty message
        ]);

        $response->assertStatus(422); // Validation error
    }

    public function test_chatbot_saves_conversation()
    {
        $user = User::factory()->create();
        Product::factory()->count(3)->create();

        $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Test message',
        ]);

        // Check if conversation was saved
        $this->assertDatabaseHas('conversations', [
            'user_id' => $user->id,
            'user_message' => 'Test message',
        ]);
    }
}
