<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    private string $apiKey;
    private string $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';
    private ?User $user;
    private const MAX_RETRIES = 3;
    private const REQUEST_TIMEOUT = 10;

    public function __construct()
    {
        // Try env directly first, then config, then empty string
        $this->apiKey = env('GEMINI_API_KEY') ?? config('services.gemini.api_key') ?? '';
        // Don't throw exception here - let methods handle missing API key
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function processQuestion(string $question): array
    {
        try {
            $context = $this->buildContext();
            $prompt = $this->constructPrompt($context, $question);
            
            $response = $this->callGeminiAPI($prompt);
            
            if ($this->user) {
                $this->saveConversation($question, $response, $this->detectQuestionType($question));
            }
            
            return [
                'success' => true,
                'reply' => $response,
                'type' => 'text',
            ];
        } catch (Exception $e) {
            Log::error('Chatbot error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'reply' => 'Sorry, I encountered an error processing your question. Please try again.',
                'error' => $e->getMessage(),
            ];
        }
    }

    private function buildContext(): string
    {
        $context = "You are a helpful e-commerce assistant. ";
        $context .= "You have access to real-time product and order data. ";
        $context .= "Always provide accurate, helpful information based on the data provided. ";
        $context .= "Be professional but friendly. If you don't know something, say so honestly.\n\n";

        if ($this->user) {
            $context .= "**User Profile:**\n";
            $context .= "- Name: " . $this->user->name . "\n";
            $context .= "- Total Orders: " . $this->user->totalOrders() . "\n";
            $context .= "- Total Spent: $" . number_format($this->user->totalOrderValue(), 2) . "\n\n";
        }

        $context .= $this->getProductsContext();
        $context .= $this->getUserOrdersContext();
        $context .= $this->getInventoryContext();

        return $context;
    }

    private function getProductsContext(): string
    {
        $topProducts = Product::active()
            ->orderByDesc('sales')
            ->limit(5)
            ->get(['id', 'name', 'price', 'stock', 'sales']);

        $context = "**Top Selling Products:**\n";
        foreach ($topProducts as $product) {
            $context .= "- {$product->name}: ${$product->price}, {$product->stock} in stock (Sales: {$product->sales})\n";
        }
        $context .= "\n";

        return $context;
    }

    private function getUserOrdersContext(): string
    {
        if (!$this->user) {
            return "**Recent Orders (sample data):**\nNo user-specific data available.\n\n";
        }

        $orders = $this->user->orders()
            ->with('items.product')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $context = "**User's Recent Orders:**\n";
        if ($orders->isEmpty()) {
            $context .= "- No orders yet\n";
        } else {
            foreach ($orders as $order) {
                $context .= "- Order #{$order->order_number} ({$order->status}): ${$order->total_amount} on " . $order->created_at->format('M d, Y') . "\n";
            }
        }
        $context .= "\n";

        return $context;
    }

    private function getInventoryContext(): string
    {
        $lowStock = Product::where('stock', '<', 5)
            ->where('stock', '>', 0)
            ->count();

        $outOfStock = Product::where('stock', 0)->count();
        $totalProducts = Product::active()->count();

        $context = "**Inventory Status:**\n";
        $context .= "- Total Active Products: $totalProducts\n";
        $context .= "- Low Stock Items: $lowStock\n";
        $context .= "- Out of Stock: $outOfStock\n\n";

        return $context;
    }

    private function constructPrompt(string $context, string $question): string
    {
        return <<<PROMPT
$context

**User Question:** $question

Please answer this question based on the data provided above. Be specific and accurate.
If the question requires data lookup:
1. Search through the provided data
2. Answer with the most relevant information
3. Provide helpful suggestions if applicable

Format your response in a clear, conversational manner.
PROMPT;
    }

    private function callGeminiAPI(string $prompt): string
    {
        $attempt = 0;
        $lastError = null;

        while ($attempt < self::MAX_RETRIES) {
            try {
                $url = $this->apiUrl . '?key=' . urlencode($this->apiKey);
                $response = Http::timeout(self::REQUEST_TIMEOUT)
                  ->withHeaders([
    'Content-Type' => 'application/json',
])
->post($url, [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 1024,
                        ],
                    ]);

                if ($response->successful()) {
                    return $this->extractResponseText($response->json());
                }

                $lastError = "API returned status: " . $response->status();
                
                if ($response->status() === 429) {
                    sleep(min(2 ** $attempt, 8));
                }
            } catch (Exception $e) {
                $lastError = $e->getMessage();
            }

            $attempt++;
        }

        throw new Exception("Failed to get Gemini response after {$attempt} attempts: " . $lastError);
    }

    private function extractResponseText(array $response): string
    {
        if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
            return $response['candidates'][0]['content']['parts'][0]['text'];
        }

        throw new Exception('Invalid response format from Gemini API');
    }

    private function detectQuestionType(string $question): string
    {
        $question = strtolower($question);

        if (preg_match('/(show|display|list|get|find|search|show me|find me)/i', $question)) {
            return 'search';
        }
        
        if (preg_match('/(available|in stock|stock|quantity|how many|do you have)/i', $question)) {
            return 'availability';
        }
        
        if (preg_match('/(recommend|suggest|best|popular|most|top)/i', $question)) {
            return 'recommendation';
        }
        
        if (preg_match('/(statistics|stats|analysis|average|total|rate|percentage)/i', $question)) {
            return 'analysis';
        }

        return 'general';
    }

    private function saveConversation(string $userMessage, string $botResponse, string $questionType): void
    {
        Conversation::create([
            'user_id' => $this->user->id,
            'user_message' => $userMessage,
            'bot_response' => $botResponse,
            'question_type' => $questionType,
        ]);
    }

    public function getConversationHistory(int $limit = 10): array
    {
        if (!$this->user) {
            return [];
        }

        return $this->user->conversations()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['user_message', 'bot_response', 'created_at'])
            ->toArray();
    }

    // New methods for ChatbotController compatibility
    
    public function buildContextForUser(?User $user): string
    {
        $this->user = $user;
        return $this->buildContext();
    }

    public function buildPrompt(string $context, string $question): string
    {
        return $this->constructPrompt($context, $question);
    }
}
