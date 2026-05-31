<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('orders_index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders_show', ['order' => $order]);
    }

    public function create(): View
    {
        $availableProducts = \App\Models\Product::active()->get();

        // Try to prefill the create-order form from the cart stored in session
        $cartItems = collect(session('cart_items', []))->map(function ($cart) {
            // $cart may be an array or an Eloquent model/arrayable
            $product = null;
            if (is_array($cart) && array_key_exists('product', $cart)) {
                $product = $cart['product'];
            } elseif (is_object($cart) && isset($cart->product)) {
                $product = $cart->product;
            }

            $productArr = null;
            if ($product) {
                $productArr = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock,
                ];
            }

            return [
                'product_id' => is_array($cart) ? ($cart['product_id'] ?? null) : ($cart->product_id ?? null),
                'quantity' => is_array($cart) ? ($cart['quantity'] ?? 1) : ($cart->quantity ?? 1),
                'product' => $productArr,
            ];
        })->filter(function ($i) {
            return $i['product_id'] !== null;
        })->values()->toArray();

        // Get applied coupon from session if available
        $appliedCoupon = session('applied_coupon', null);

        return view('orders_create', ['availableProducts' => $availableProducts, 'cartItems' => $cartItems, 'appliedCoupon' => $appliedCoupon]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string',
            'billing_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        $subtotal = 0;
        $itemsData = [];

        // Validate and calculate total from items
        foreach ($validated['items'] as $itemData) {
            $product = \App\Models\Product::find($itemData['product_id']);
            if (!$product) {
                return redirect()->back()->with('error', 'Product not found');
            }

            if ($product->stock < $itemData['quantity']) {
                return redirect()->back()->with('error', "Not enough stock for {$product->name}. Available: {$product->stock}");
            }

            $itemTotal = $product->price * $itemData['quantity'];
            $subtotal += $itemTotal;
            $itemsData[] = [
                'product_id' => $product->id,
                'quantity' => $itemData['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $itemTotal,
            ];
        }

        // Check for applied coupon
        $couponData = session('applied_coupon');
        $discountPercentage = 0;
        $couponCode = null;
        
        if ($couponData) {
            $discountPercentage = $couponData['discount'];
            $couponCode = $couponData['code'];
        }

        // Calculate totals
        $discountAmount = ($subtotal * $discountPercentage) / 100;
        $subtotalAfterDiscount = $subtotal - $discountAmount;
        $tax = $subtotalAfterDiscount * 0.10;
        $shipping = $subtotalAfterDiscount >= 50 ? 0 : 10;
        $total = $subtotalAfterDiscount + $tax + $shipping;

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . strtoupper(bin2hex(random_bytes(6))),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'discount_percentage' => $discountPercentage,
            'discount_amount' => $discountAmount,
            'coupon_code' => $couponCode,
            'total_amount' => $total,
            'tax_amount' => $tax,
            'shipping_cost' => $shipping,
            'shipping_address' => $validated['shipping_address'],
            'billing_address' => $validated['billing_address'] ?? $validated['shipping_address'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create order items and decrease stock
        foreach ($itemsData as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['subtotal'],
            ]);

            // Decrease product stock
            \App\Models\Product::find($item['product_id'])->decreaseStock($item['quantity']);
        }

        // Clear applied coupon from session after order is created
        session()->forget('applied_coupon');

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update($validated);

        return redirect()->back()->with('success', 'Order status updated');
    }

    public function cancel(Order $order): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Cannot cancel non-pending orders');
        }

        $order->update(['status' => 'cancelled']);

        // Restore stock
        foreach ($order->items as $item) {
            $item->product->increaseStock($item->quantity);
        }

        return redirect()->back()->with('success', 'Order cancelled successfully');
    }
}
