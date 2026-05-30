<?php

namespace App\Services;

use App\Models\User;
use App\Models\Cart;
use App\Models\Product;

class CartService
{
    public function addToCart(User $user, int $productId, int $quantity): Cart
    {
        $product = Product::find($productId);

        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($quantity > $product->stock) {
            throw new \Exception('Insufficient stock');
        }

        $cartItem = Cart::firstOrNew([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);

        $cartItem->quantity += $quantity;
        $cartItem->save();

        return $cartItem;
    }

    public function updateCartQuantity(int $cartId, int $quantity, User $user): Cart
    {
        $cartItem = Cart::find($cartId);

        if (!$cartItem || $cartItem->user_id !== $user->id) {
            throw new \Exception('Cart item not found');
        }

        if ($quantity > $cartItem->product->stock) {
            throw new \Exception('Insufficient stock');
        }

        if ($quantity <= 0) {
            $cartItem->delete();
            throw new \Exception('Item removed from cart');
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem;
    }

    public function removeFromCart(int $cartId, User $user): bool
    {
        $cartItem = Cart::find($cartId);

        if (!$cartItem || $cartItem->user_id !== $user->id) {
            throw new \Exception('Cart item not found');
        }

        return $cartItem->delete();
    }

    public function getCartTotal(User $user): float
    {
        return Cart::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
    }

    public function getCartItems(User $user)
    {
        return Cart::where('user_id', $user->id)
            ->with('product')
            ->get();
    }

    public function clearCart(User $user): void
    {
        Cart::where('user_id', $user->id)->delete();
    }

    public function getCartItemCount(User $user): int
    {
        return Cart::where('user_id', $user->id)->sum('quantity');
    }
}