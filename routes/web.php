<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome_clean');
});

// Authentication routes
Route::get('/login', function () {
    return view('auth_login');
})->middleware('guest')->name('login');

Route::post('/login', [LoginController::class, 'store'])->middleware('guest');

Route::get('/register', function () {
    return view('auth_register');
})->middleware('guest')->name('register');

Route::post('/register', [RegisterController::class, 'store'])->middleware('guest');

Route::post('/logout', [LogoutController::class, 'destroy'])->middleware('auth')->name('logout');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Authenticated user routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Review routes
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Wishlist routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlists.index');
    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlists.toggle');
    Route::get('/wishlist/{product}/check', [WishlistController::class, 'isInWishlist'])->name('wishlists.check');

    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add')->where('productId', '[0-9]+');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Coupon routes
    Route::post('/api/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
    Route::post('/api/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');
    Route::get('/api/coupon/applied', [CouponController::class, 'getApplied'])->name('coupon.applied');

    // Chatbot routes
    Route::post('/api/chatbot', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::get('/api/chatbot/history', [ChatbotController::class, 'history'])->name('chatbot.history');
    Route::post('/api/chatbot/feedback', [ChatbotController::class, 'feedback'])->name('chatbot.feedback');

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('delete');
        Route::post('/users/{user}/make-admin', [AdminController::class, 'makeAdmin'])->name('make-admin');
        Route::post('/users/{user}/remove-admin', [AdminController::class, 'removeAdmin'])->name('remove-admin');

        // Product management routes
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('create-product');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('store-product');
        Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('edit-product');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('update-product');
        Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('delete-product');

        // Review management routes
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
        Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('delete-review');
    });
});

