<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;

class OrderService
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function createOrderFromCart(User $user, array $data): Order
    {
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

        if ($cartItems->isEmpty()) {
            throw new \Exception('Cart is empty');
        }

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => $this->generateOrderNumber(),
            'status' => 'pending',
            'shipping_address' => $data['shipping_address'] ?? '',
            'billing_address' => $data['billing_address'] ?? '',
            'notes' => $data['notes'] ?? '',
            'total_amount' => 0,
            'tax_amount' => 0,
            'shipping_cost' => 0,
        ]);

        $subtotal = 0;

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->product->price,
                'subtotal' => $cartItem->quantity * $cartItem->product->price,
            ]);

            $subtotal += $cartItem->quantity * $cartItem->product->price;

            $this->productService->updateStock($cartItem->product_id, $cartItem->quantity, 'decrease');
        }

        $tax = $subtotal * 0.10;
        $shipping = $subtotal > 100 ? 0 : 5;
        $total = $subtotal + $tax + $shipping;

        $order->update([
            'total_amount' => $total,
            'tax_amount' => $tax,
            'shipping_cost' => $shipping,
        ]);

        Cart::where('user_id', $user->id)->delete();

        return $order;
    }

    public function getUserOrders(User $user, int $limit = 50)
    {
        return Order::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->with('items')
            ->get();
    }

    public function getRecentOrders(int $days = 30, int $limit = 50)
    {
        return Order::where('created_at', '>=', now()->subDays($days))
            ->orderByDesc('created_at')
            ->limit($limit)
            ->with('user', 'items')
            ->get();
    }

    public function getTotalOrderValue(User $user): float
    {
        return (float)Order::where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
    }

    public function generateOrderNumber(): string
    {
        return 'ORD-' . date('YmdHis') . '-' . random_int(1000, 9999);
    }

    public function updateOrderStatus(int $orderId, string $status): Order
    {
        $order = Order::find($orderId);

        if (!$order) {
            throw new \Exception('Order not found');
        }

        $order->update(['status' => $status]);

        return $order;
    }
}