<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create test users
        $users = User::factory(10)->create();
        
        $testUser = User::factory()->create([
            'email' => 'demo@example.com',
            'name' => 'Demo User',
        ]);

        // Create categories with English names
        $englishCategories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Latest electronic devices and gadgets featuring cutting-edge technology.'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashionable apparel and accessories for all seasons and occasions.'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Wide selection of books covering various genres and topics.'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Quality items to enhance your home and garden space.'],
            ['name' => 'Sports', 'slug' => 'sports', 'description' => 'Professional sports equipment and gear for fitness enthusiasts.'],
        ];

        $categories = [];
        foreach ($englishCategories as $cat) {
            $categories[] = Category::create($cat);
        }

        // Create products with relationships
        $products = [];
        foreach ($categories as $category) {
            $categoryProducts = Product::factory(8)
                ->state(['category_id' => $category->id])
                ->create();
            $products = array_merge($products, $categoryProducts->toArray());
        }

        // Create orders and order items for users
        foreach ($users->take(5) as $user) {
            $orders = Order::factory(3)
                ->state(['user_id' => $user->id])
                ->create();

            foreach ($orders as $order) {
                OrderItem::factory(2)
                    ->create(['order_id' => $order->id]);
            }
        }

        // Create reviews
        foreach ($users as $user) {
            Review::factory(2)
                ->state(['user_id' => $user->id])
                ->create();
        }

        // Create wishlists
        foreach ($users->take(5) as $user) {
            Wishlist::factory(3)
                ->state(['user_id' => $user->id])
                ->create();
        }

        // Create conversations
        foreach ($users->take(3) as $user) {
            Conversation::factory(5)
                ->state(['user_id' => $user->id])
                ->create();
        }
    }
}
