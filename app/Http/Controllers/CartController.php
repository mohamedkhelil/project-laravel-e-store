<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = auth()->user()->carts()
            ->with('product')
            ->get();

        $total = $cartItems->sum('subtotal');

        return view('cart_index', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add($productId, Request $request): JsonResponse
    {
        try {
            $product = Product::findOrFail($productId);
            $user = auth()->user();
            $quantity = $request->input('quantity', 1);

            if ($quantity < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid quantity'
                ], 400);
            }

            if ($quantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock. Available: ' . $product->stock
                ], 400);
            }

            $existingCart = Cart::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();

            if ($existingCart) {
                $existingCart->update([
                    'quantity' => $existingCart->quantity + $quantity
                ]);
            } else {
                Cart::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'count' => $user->carts()->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Cart $cart, Request $request): JsonResponse
    {
        // Verify user owns this cart
        if ($cart->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            $cart->delete();
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart'
            ]);
        }

        $cart->update(['quantity' => $quantity]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated',
            'subtotal' => $cart->subtotal
        ]);
    }

    public function remove(Cart $cart): JsonResponse
    {
        // Verify user owns this cart
        if ($cart->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart'
        ]);
    }

    public function clear(): RedirectResponse
    {
        auth()->user()->carts()->delete();
        return redirect()->back()->with('success', 'Cart cleared');
    }

    public function checkout(Request $request): JsonResponse|RedirectResponse
    {
        $user = auth()->user();
        $cartItems = $user->carts()->with('product')->get();

        if ($cartItems->isEmpty()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your cart is empty'
                ], 400);
            }
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        // For JSON requests, create the order directly
        if ($request->wantsJson()) {
            // Build items array from cart
            $items = [];
            $subtotal = 0;
            
            foreach ($cartItems as $cartItem) {
                $items[] = [
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity
                ];
                $subtotal += ($cartItem->product->price * $cartItem->quantity);
            }
            
            // Call the store logic to create order
            $orderRequest = new Request([
                'items' => $items,
                'shipping_address' => $request->input('shipping_address', 'Default Address'),
                'billing_address' => $request->input('billing_address', 'Default Address'),
                'notes' => $request->input('notes', '')
            ]);
            
            // Create order via store method (but we need to call it directly)
            try {
                // Calculate totals
                $itemsData = [];
                foreach ($items as $itemData) {
                    $product = \App\Models\Product::find($itemData['product_id']);
                    $itemTotal = $product->price * $itemData['quantity'];
                    $itemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $product->price,
                        'subtotal' => $itemTotal,
                    ];
                }
                
                // Get coupon data
                $couponData = session('applied_coupon');
                $discountPercentage = 0;
                $couponCode = null;
                
                if ($couponData) {
                    $discountPercentage = $couponData['percentage'];
                    $couponCode = $couponData['code'];
                }
                
                $subtotal = array_sum(array_column($itemsData, 'subtotal'));
                $discountAmount = ($subtotal * $discountPercentage) / 100;
                $subtotalAfterDiscount = $subtotal - $discountAmount;
                $tax = 0;
                $shipping = $subtotalAfterDiscount >= 50 ? 0 : 10;
                $total = $subtotalAfterDiscount + $tax + $shipping;
                
                // Create order
                $order = \App\Models\Order::create([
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
                    'shipping_address' => $orderRequest->input('shipping_address'),
                    'billing_address' => $orderRequest->input('billing_address'),
                    'notes' => $orderRequest->input('notes'),
                ]);
                
                // Create order items
                foreach ($itemsData as $itemData) {
                    \App\Models\OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['unit_price'],
                        'subtotal' => $itemData['subtotal'],
                    ]);
                }
                
                // Decrease stock
                foreach ($itemsData as $itemData) {
                    $product = \App\Models\Product::find($itemData['product_id']);
                    $product->update(['stock' => $product->stock - $itemData['quantity']]);
                }
                
                // Clear cart
                $user->carts()->delete();
                
                // Clear coupon from session
                session()->forget('applied_coupon');
                
                return response()->json([
                    'success' => true,
                    'message' => 'Order created successfully',
                    'order_id' => $order->id,
                    'total_amount' => $order->total_amount
                ]);
            } catch (\Exception $e) {
                Log::error('Checkout error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating order: ' . $e->getMessage()
                ], 500);
            }
        }

        // Otherwise handle as form submission - redirect to create order form
        session(['cart_items' => $cartItems]);
        return redirect()->route('orders.create');
    }

    public function count(): JsonResponse
    {
        $count = auth()->user()->carts()->count();
        return response()->json(['count' => $count]);
    }
}
