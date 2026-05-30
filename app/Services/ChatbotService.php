<?php

namespace App\Services;

use App\Models\User;
use App\Models\Product;

class ChatbotService
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function buildContextForUser(?User $user): string
    {
        $context = "You are a professional and helpful e-commerce assistant. ";
        $context .= "Answer questions based on the real data provided below. ";
        $context .= "Be accurate, concise, and professional.\n\n";

        if ($user) {
            $context .= "**Current User:**\n";
            $context .= "- Name: " . $user->name . "\n";
            $context .= "- Total Orders: " . $user->orders()->count() . "\n";
            $context .= "- Total Spent: \$" . number_format($user->orders()->sum('total_amount'), 2) . "\n\n";
        }

        $topProducts = $this->productService->getTopProducts(10);

        $context .= "**Top Products:**\n";
        foreach ($topProducts as $product) {
            $avg_rating = $product->getAverageRating();
            $status = $product->stock > 0 ? 'In Stock' : 'Out of Stock';
            $context .= "- {$product->name}: \${$product->price} ({$status}, {$product->sales} sold, {$avg_rating} stars)\n";
        }
        $context .= "\n";

        $lowStockCount = $this->productService->getLowStockProducts();
        $outOfStockCount = $this->productService->getOutOfStockCount();

        $context .= "**Inventory Summary:**\n";
        $context .= "- Low Stock Items: $lowStockCount\n";
        $context .= "- Out of Stock: $outOfStockCount\n";
        $context .= "- Active Products: " . $this->productService->getTotalActiveProducts() . "\n\n";

        if ($user) {
            $recentOrders = $user->orders()->orderByDesc('created_at')->limit(3)->get();
            if ($recentOrders->isNotEmpty()) {
                $context .= "**User Recent Orders:**\n";
                foreach ($recentOrders as $order) {
                    $context .= "- Order {$order->order_number}: \${$order->total_amount} ({$order->status})\n";
                }
                $context .= "\n";
            }
        }

        return $context;
    }

    public function getProductsInStock(int $limit = 10)
    {
        return $this->productService->getInStockProducts($limit);
    }

    public function getTopRatedProducts(int $limit = 10)
    {
        return $this->productService->getTopRatedProducts($limit);
    }

    public function getUserRecentOrders(?User $user, int $limit = 5)
    {
        if (!$user) {
            return collect([]);
        }

        return $user->orders()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function searchProducts(string $query, int $limit = 10)
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%')
                    ->orWhere('description', 'LIKE', '%' . $query . '%');
            })
            ->limit($limit)
            ->get();
    }

    public function formatProductsForResponse($products): string
    {
        if ($products->isEmpty()) {
            return "No products found matching your criteria.";
        }

        $response = "Here are the available products:\n";
        foreach ($products as $product) {
            $avg_rating = $product->getAverageRating();
            $response .= "- {$product->name}: \${$product->price} ({$avg_rating}/5 stars, {$product->stock} in stock)\n";
        }

        return $response;
    }
}