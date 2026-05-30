<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();

        // Check if user has already reviewed this product
        $existingReview = Review::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReview) {
            $existingReview->update($validated);
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review updated successfully',
                    'review' => $existingReview
                ], 200);
            }
            return redirect()->back()->with('success', 'Review updated successfully');
        }

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            ...$validated,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully',
                'review' => $review
            ], 201);
        }

        return redirect()->back()->with('success', 'Review submitted successfully');
    }

    public function destroy(Review $review): JsonResponse|RedirectResponse
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        
        // Check if the authenticated user is the review author or an admin
        if (auth()->id() !== $review->user_id && !$isAdmin) {
            // For API or test requests, always return JSON with 403
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete this review'
            ], 403);
        }

        $review->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Review deleted successfully');
    }
}


