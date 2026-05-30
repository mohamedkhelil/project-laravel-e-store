<?php
// Quick test script to debug chatbot issues
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Product;
use App\Models\Conversation;

// Check if tables exist
echo "Checking database...\n";

try {
    $userCount = User::count();
    echo "✓ Users table: $userCount users\n";
} catch (\Exception $e) {
    echo "✗ Users table error: " . $e->getMessage() . "\n";
}

try {
    $productCount = Product::count();
    echo "✓ Products table: $productCount products\n";
} catch (\Exception $e) {
    echo "✗ Products table error: " . $e->getMessage() . "\n";
}

try {
    $conversationCount = Conversation::count();
    echo "✓ Conversations table: $conversationCount conversations\n";
} catch (\Exception $e) {
    echo "✗ Conversations table error: " . $e->getMessage() . "\n";
}

// Test creating a conversation
echo "\nTesting conversation creation...\n";
try {
    $user = User::first();
    if ($user) {
        echo "Using user: " . $user->email . "\n";
        
        $conversation = Conversation::create([
            'user_id' => $user->id,
            'user_message' => 'Test message',
            'bot_response' => 'Test response',
            'question_type' => 'general',
        ]);
        echo "✓ Conversation created with ID: " . $conversation->id . "\n";
    } else {
        echo "✗ No users found in database\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "Stack: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\nDone!\n";
