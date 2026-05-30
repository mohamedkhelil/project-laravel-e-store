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
        $this->geminiApiKey = env('GEMINI_API_KEY', '');
    }

    public function chat(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $message = $validated['message'];
            $user = auth()->user();

            // Get response from chatbot (uses real API if key is set, otherwise fallback)
            $context = $this->buildContext($user);
            $response = $this->callGeminiAPI($context, $message);

            // Save conversation
            if ($user) {
                try {
                    Conversation::create([
                        'user_id' => $user->id,
                        'user_message' => $message,
                        'bot_response' => $response,
                        'question_type' => $this->detectQuestionType($message),
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Save conversation failed: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'reply' => $response,
                'timestamp' => now()->toIso8601String(),
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Chatbot error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'reply' => 'An error occurred. Please try again.',
            ], 500);
        }
    }

    private function buildContext($user): string
    {
        $context = "You are a helpful e-commerce assistant.\n\n";
        
        try {
            $inStock = Product::where('stock', '>', 0)->count();
            $total = Product::count();
            $context .= "Store: $inStock of $total items available\n";
        } catch (\Exception $e) {
            // Silently continue
        }

        return $context;
    }

    private function callGeminiAPI(string $context, string $question): string
    {
        // If API key is available, use Gemini API
        if (!empty($this->geminiApiKey)) {
            return $this->callRealGeminiAPI($context, $question);
        }

        // Otherwise use intelligent fallback responses
        Log::warning('Gemini API key not configured, using fallback responses');
        return $this->generateFallbackResponse($question, $context);
    }

    private function callRealGeminiAPI(string $context, string $question): string
    {
        $prompt = "$context\nQuestion: $question\n\nAnswer briefly.";

        try {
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
                        'maxOutputTokens' => 512,
                    ],
                ]);

            if (!$response->successful()) {
                $status = $response->status();
                $body = $response->body();
                Log::error('Gemini API error', ['status' => $status, 'body' => substr($body, 0, 200)]);
                
                // If API returned 500, throw exception to propagate error to client
                if ($status >= 500) {
                    throw new \Exception('API server error: ' . $status);
                }
                
                // Otherwise fall back to mock response
                return $this->generateFallbackResponse($question, $context);
            }

            $data = $response->json();
            
            // Handle various response formats
            if (is_array($data)) {
                // Try standard format
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return $data['candidates'][0]['content']['parts'][0]['text'];
                }
                
                // Try alternative format
                if (isset($data['content']['parts'][0]['text'])) {
                    return $data['content']['parts'][0]['text'];
                }
            }

            Log::error('Invalid Gemini response format', ['data' => substr(json_encode($data), 0, 300)]);
            return $this->generateFallbackResponse($question, $context);
        } catch (\Exception $e) {
            Log::error('Gemini API exception: ' . $e->getMessage());
            throw $e;
        }
    }

    private function generateFallbackResponse(string $question, string $context): string
    {
        $q = strtolower($question);
        
        // Product-related questions
        if (preg_match('/product|item|what.*sell|catalog|available|stock/i', $q)) {
            $products = Product::where('stock', '>', 0)->limit(3)->pluck('name')->toArray();
            if (!empty($products)) {
                return "We have several great products available: " . implode(", ", $products) . ". Would you like to know more about any of them?";
            }
            return "We have various products available! Browse our catalog to see what we offer.";
        }
        
        // Price/cost questions
        if (preg_match('/price|cost|how much|expensive|cheap|discount/i', $q)) {
            return "Our prices vary by product. Check our product pages for detailed pricing. We also offer competitive rates and regular promotions!";
        }
        
        // Cart/checkout questions
        if (preg_match('/cart|checkout|buy|purchase|order/i', $q)) {
            return "You can add items to your cart from any product page, then proceed to checkout. It's easy and secure!";
        }
        
        // Account/login questions
        if (preg_match('/account|login|register|sign|password|profile/i', $q)) {
            return "You can create an account or log in from the top navigation. We secure your information with industry-standard encryption.";
        }
        
        // Wishlist questions
        if (preg_match('/wish|favorite|save|later/i', $q)) {
            return "You can add items to your wishlist by clicking the heart icon on any product. Your wishlist is saved to your account for easy access later!";
        }
        
        // Shipping/delivery questions
        if (preg_match('/ship|deliver|shipping|fast|free|tracking/i', $q)) {
            return "We offer fast and reliable shipping options. Check your order page for tracking information once your item ships.";
        }
        
        // Return/refund questions
        if (preg_match('/return|refund|exchange|warranty|guarantee/i', $q)) {
            return "We stand behind our products with a satisfaction guarantee. Contact our support team for returns and exchanges.";
        }
        
        // Customer service questions
        if (preg_match('/help|support|contact|customer service|issue|problem/i', $q)) {
            return "I'm here to help! I can answer questions about products, ordering, and more. For complex issues, our support team is available 24/7.";
        }
        
        // Greeting
        if (preg_match('/^(hi|hello|hey|greetings)$/i', $q)) {
            return "Hello! Welcome to our e-commerce store. 👋 How can I help you today? I can tell you about products, help with orders, or answer any questions!";
        }
        
        // Generic helpful response
        return "That's a great question! I can help you with information about our products, orders, shipping, accounts, and more. What would you like to know?";
    }

    private function detectQuestionType(string $question): string
    {
        $q = strtolower($question);
        
        // Search questions (check first - highest priority)
        if (preg_match('/(show|find|list|display|see|search|browse|what)/i', $q)) {
            return 'search';
        }
        
        // Availability questions
        if (preg_match('/(is|are).*stock|in stock|out of stock|do you have|can i get/i', $q)) {
            return 'availability';
        }
        
        // Recommendation questions
        if (preg_match('/recommend|suggest|best|which.*should|what.*good|top products/i', $q)) {
            return 'recommendation';
        }
        
        return 'general';
    }

    public function history(): JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'conversations' => [],
                'total' => 0,
            ]);
        }

        $conversations = $user->conversations()
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return response()->json([
            'conversations' => $conversations,
            'total' => $conversations->count(),
        ]);
    }

    public function feedback(Request $request): JsonResponse
    {
        $conversation = Conversation::find($request->input('conversation_id'));
        if ($conversation && $conversation->user_id === auth()->id()) {
            $conversation->update(['was_helpful' => $request->input('helpful')]);
        }
        return response()->json(['success' => true]);
    }
}