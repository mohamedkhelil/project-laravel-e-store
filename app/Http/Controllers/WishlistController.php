<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlistItems = auth()->user()->wishlists()
            ->with('product')
            ->paginate(12);

        return view('wishlists_index', ['wishlistItems' => $wishlistItems]);
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
                'in_wishlist' => false
            ]);
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist',
            'in_wishlist' => true
        ]);
    }

    public function isInWishlist(Product $product): array
    {
        $user = auth()->user();
        
        if (!$user) {
            return ['in_wishlist' => false];
        }

        $inWishlist = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists();

        return ['in_wishlist' => $inWishlist];
    }
}
