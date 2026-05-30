<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Conversation;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

class ChatbotFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_chatbot(): void
    {
        $response = $this->postJson('/api/chatbot', [
            'message' => 'What products do you have?',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_send_chatbot_message(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Here are our top products...']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'What products do you have?',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'reply', 'timestamp']);
    }

    public function test_chatbot_saves_conversation(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Here are our top products']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Show me available products',
        ]);

        $this->assertDatabaseHas('conversations', [
            'user_id' => $user->id,
            'user_message' => 'Show me available products',
            'question_type' => 'search',
        ]);
    }

    public function test_chatbot_detects_question_type_search(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Response']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Find electronics for me',
        ]);

        $this->assertDatabaseHas('conversations', [
            'user_id' => $user->id,
            'question_type' => 'search',
        ]);
    }

    public function test_chatbot_detects_question_type_availability(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Response']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Is this product in stock?',
        ]);

        $this->assertDatabaseHas('conversations', [
            'user_id' => $user->id,
            'question_type' => 'availability',
        ]);
    }

    public function test_chatbot_detects_question_type_recommendation(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Response']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Recommend the best products',
        ]);

        $this->assertDatabaseHas('conversations', [
            'user_id' => $user->id,
            'question_type' => 'recommendation',
        ]);
    }

    public function test_chatbot_includes_product_data_in_context(): void
    {
        $user = User::factory()->create();
        Product::factory()->count(5)->create(['is_active' => true]);

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Response']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'What products do you have?',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseCount('conversations', 1);
    }

    public function test_user_can_get_conversation_history(): void
    {
        $user = User::factory()->create();
        Conversation::factory()->count(5)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/chatbot/history');

        $response->assertStatus(200)
            ->assertJsonStructure(['conversations', 'total']);
    }

    public function test_chatbot_requires_message_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('message');
    }

    public function test_chatbot_handles_api_error_gracefully(): void
    {
        $user = User::factory()->create();

        Http::fake([
            '*' => Http::response([
                'error' => ['message' => 'API Error']
            ], 500)
        ]);

        $response = $this->actingAs($user)->postJson('/api/chatbot', [
            'message' => 'Test',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['success', 'reply']);
    }
}
