<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function getTopProducts(int $limit = 10): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->orderByDesc('sales')
            ->limit($limit)
            ->get();
    }

    public function getInStockProducts(int $limit = 50): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderByDesc('sales')
            ->limit($limit)
            ->get();
    }

    public function getProductsByCategory(int $categoryId, int $limit = 50): Collection
    {
        return Product::query()
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderByDesc('sales')
            ->limit($limit)
            ->get();
    }

    public function getTopRatedProducts(int $limit = 10): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->with('reviews')
            ->get()
            ->sortByDesc(function ($product) {
                return $product->getAverageRating();
            })
            ->take($limit);
    }

    public function getProductsInPriceRange(float $minPrice, float $maxPrice, int $limit = 50): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->orderByDesc('sales')
            ->limit($limit)
            ->get();
    }

    public function getLowStockProducts(): int
    {
        return Product::query()
            ->where('stock', '>', 0)
            ->where('stock', '<', 5)
            ->count();
    }

    public function getOutOfStockCount(): int
    {
        return Product::query()
            ->where('stock', 0)
            ->count();
    }

    public function getTotalActiveProducts(): int
    {
        return Product::query()
            ->where('is_active', true)
            ->count();
    }

    public function getProductWithDetails(int $productId): ?Product
    {
        return Product::with('reviews', 'category')->find($productId);
    }

    public function updateStock(int $productId, int $quantity, string $operation = 'decrease'): void
    {
        $product = Product::find($productId);

        if (!$product) {
            return;
        }

        if ($operation === 'decrease') {
            $product->decreaseStock($quantity);
        } else {
            $product->increaseStock($quantity);
        }
    }
}