<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Conversation;
use App\Models\Product;

class ChatbotController extends Controller
{
    private string $geminiApiKey;
    private string $geminiApiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        // Load API key from environment - no service injection
        $this->geminiApiKey = env('GEMINI_API_KEY', '');
        
        Log::debug('ChatbotController constructed', [
            'api_key_present' => !empty($this->geminiApiKey),
            'api_key_length' => strlen($this->geminiApiKey),
        ]);
    }

    public function chat(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $message = $request->input('message');
            $user = auth()->user();

            Log::debug('Chatbot chat() called', ['message' => substr($message, 0, 50), 'user' => $user?->id]);

            // Validate API key exists
            if (empty($this->geminiApiKey)) {
                Log::error('Chatbot: API key not configured');
                return response()->json([
                    'success' => false,
                    'reply' => 'Chatbot service is not available.',
                ], 503);
            }

            // Build context from database
            $context = $this->buildContext($user);
            
            // Construct the full prompt
            $prompt = <<<PROMPT
$context

**User Question:** $message

Please answer this question accurately based on the data provided.
If information is not available, say so clearly.
Keep response concise and helpful.
PROMPT;

            // Call Gemini API
            $response = $this->callGeminiAPI($prompt);

            // Save conversation if user is authenticated
            if ($user) {
                Conversation::create([
                    'user_id' => $user->id,
                    'user_message' => $message,
                    'bot_response' => $response,
                    'question_type' => $this->detectQuestionType($message),
                ]);
            }

            return response()->json([
                'success' => true,
                'reply' => $response,
                'timestamp' => now(),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Chatbot error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Provide helpful fallback message
            $fallback = $this->getFallbackResponse($request->input('message', ''));
            
            return response()->json([
                'success' => false,
                'reply' => $fallback,
            ], 500);
        }
    }

    private function buildContext($user): string
    {
        $context = "You are a helpful e-commerce assistant.\n\n";
        
        // Store info
        $totalProducts = Product::count();
        $inStock = Product::where('stock', '>', 0)->count();
        
        $context .= "**Store Status:**\n";
        $context .= "- Total Products: $totalProducts\n";
        $context .= "- In Stock: $inStock\n\n";

        // Top products
        try {
            $topProducts = Product::with('reviews')
                ->get()
                ->sortByDesc(fn($p) => $p->reviews->avg('rating') ?? 0)
                ->take(5);

            if ($topProducts->count() > 0) {
                $context .= "**Top Rated Products:**\n";
                foreach ($topProducts as $product) {
                    $rating = $product->reviews->avg('rating') ?? 0;
                    $context .= "- {$product->name}: \${$product->price} (Rating: " . number_format($rating, 1) . "/5)\n";
                }
                $context .= "\n";
            }
        } catch (\Exception $e) {
            Log::warning('Error building product context: ' . $e->getMessage());
        }

        // User info if logged in
        if ($user) {
            try {
                $orderCount = $user->orders()->count();
                $totalSpent = $user->orders()->sum('total') ?? 0;
                
                $context .= "**Your Account:**\n";
                $context .= "- Orders: $orderCount\n";
                $context .= "- Total Spent: \$" . number_format($totalSpent, 2) . "\n\n";
            } catch (\Exception $e) {
                Log::warning('Error building user context: ' . $e->getMessage());
            }
        }

        return $context;
    }

    private function callGeminiAPI(string $prompt): string
    {
        if (empty($this->geminiApiKey)) {
            throw new \Exception('API key not configured');
        }

        $maxRetries = 3;
        $attempt = 0;

        while ($attempt < $maxRetries) {
            try {
                Log::debug('Gemini API call', ['attempt' => $attempt + 1]);

                $url = $this->geminiApiUrl . '?key=' . urlencode($this->geminiApiKey);
                $response = Http::timeout(20)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->post($url, [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 1024,
                        ],
                    ]);

                Log::debug('Gemini response received', ['status' => $response->status()]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                        return $data['candidates'][0]['content']['parts'][0]['text'];
                    }
                    
                    Log::warning('Invalid response structure', ['data' => $data]);
                    throw new \Exception('Invalid API response');
                }

                $statusCode = $response->status();
                $errorMsg = $response->json('error.message') ?? $response->body() ?? 'Unknown error';
                
                Log::warning("Gemini error attempt " . ($attempt + 1), [
                    'status' => $statusCode,
                    'error' => $errorMsg,
                ]);

                // Retry on rate limit
                if ($statusCode === 429 && $attempt < $maxRetries - 1) {
                    $attempt++;
                    sleep(min(2 ** $attempt, 8));
                    continue;
                }

                throw new \Exception("API error: $errorMsg");
                
            } catch (\Exception $e) {
                $attempt++;
                
                if ($attempt >= $maxRetries) {
                    throw $e;
                }
                
                Log::debug('Retrying...', ['attempt' => $attempt]);
                sleep(1);
            }
        }

        throw new \Exception('API call failed');
    }

    private function getFallbackResponse(string $question): string
    {
        if (preg_match('/(hello|hi|hey)/i', $question)) {
            return 'Hello! How can I help you today?';
        }
        if (preg_match('/(product|search|find)/i', $question)) {
            return 'You can browse our products on the store page.';
        }
        if (preg_match('/(order|track)/i', $question)) {
            return 'Check your dashboard to view your orders.';
        }
        return 'I\'m having trouble connecting right now. Please try again.';
    }

    private function detectQuestionType(string $question): string
    {
        if (preg_match('/(show|list|find)/i', $question)) return 'search';
        if (preg_match('/(stock|available)/i', $question)) return 'availability';
        if (preg_match('/(best|top|popular)/i', $question)) return 'recommendation';
        return 'general';
    }

    public function history(): JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['conversations' => []]);
        }

        $conversations = $user->conversations()
            ->orderByDesc('created_at')
            ->limit(20)
            ->get(['user_message', 'bot_response', 'created_at']);

        return response()->json([
            'conversations' => $conversations,
            'total' => $user->conversations()->count(),
        ]);
    }

    public function feedback(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'helpful' => 'required|boolean',
        ]);

        $conversation = Conversation::find($request->input('conversation_id'));

        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $conversation->update(['was_helpful' => $request->input('helpful')]);

        return response()->json(['success' => true]);
    }
}
