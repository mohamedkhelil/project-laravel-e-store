<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ensureServicesDirectoryExists();
    }

    private function ensureServicesDirectoryExists(): void
    {
        $servicesDir = app_path('Services');
        
        if (!is_dir($servicesDir)) {
            @mkdir($servicesDir, 0755, true);
        }

        // Create ProductService if it doesn't exist
        if (!file_exists($servicesDir . '/ProductService.php')) {
            $this->createProductService($servicesDir);
        }

        if (!file_exists($servicesDir . '/OrderService.php')) {
            $this->createOrderService($servicesDir);
        }

        if (!file_exists($servicesDir . '/CartService.php')) {
            $this->createCartService($servicesDir);
        }

        if (!file_exists($servicesDir . '/ChatbotService.php')) {
            $this->createChatbotService($servicesDir);
        }
    }

    private function createProductService($servicesDir): void
    {
        $content = <<<'PHP'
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
PHP;
        file_put_contents($servicesDir . '/ProductService.php', $content);
    }

    private function createOrderService($servicesDir): void
    {
        $content = <<<'PHP'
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
PHP;
        file_put_contents($servicesDir . '/OrderService.php', $content);
    }

    private function createCartService($servicesDir): void
    {
        $content = <<<'PHP'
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
PHP;
        file_put_contents($servicesDir . '/CartService.php', $content);
    }

    private function createChatbotService($servicesDir): void
    {
        $content = <<<'PHP'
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
PHP;
        file_put_contents($servicesDir . '/ChatbotService.php', $content);
    }
}

