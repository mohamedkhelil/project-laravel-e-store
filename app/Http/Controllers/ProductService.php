<?php

namespace App\Services;

use App\Models\Product;
use Auth;

class ProductService
{
    public function getInStockProducts(int $limit = 10)
    {
        return Product::where('stock', '>', 0)
            ->orderByDesc('stock')
            ->limit($limit)
            ->get();
    }

    public function getTopRatedProducts(int $limit = 5)
    {
        return Product::with('reviews')
            ->get()
            ->sortByDesc(fn($p) => $p->reviews->avg('rating'))
            ->take($limit);
    }

    public function getProductsByCategory(string $category)
    {
        return Product::where('category', $category)
            ->where('stock', '>', 0)
            ->get();
    }

    public function searchProducts(string $query)
    {
        return Product::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->where('stock', '>', 0)
            ->get();
    }

    public function getProductDetails(int $id): ?Product
    {
        return Product::with('reviews.user')->find($id);
    }

    public function getAverageRating(int $productId): float
    {
        return Product::find($productId)?->reviews()->avg('rating') ?? 0;
    }

    public function canAddToCart(int $productId, int $quantity): bool
    {
        $product = Product::find($productId);
        return $product && $product->stock >= $quantity;
    }

    public function validateProductExists(int $productId): bool
    {
        return Product::where('id', $productId)->exists();
    }

    public function getAllProducts(int $perPage = 15)
    {
        return Product::paginate($perPage);
    }

    public function updateStock(int $productId, int $quantitySold): bool
    {
        $product = Product::find($productId);
        if (!$product || $product->stock < $quantitySold) {
            return false;
        }
        $product->update(['stock' => $product->stock - $quantitySold]);
        return true;
    }
}
