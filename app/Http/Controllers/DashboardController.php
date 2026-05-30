<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'total_orders' => $user->orders()->count(),
            'total_spent' => $user->orders()->sum('total_amount') ?? 0,
            'recent_orders' => $user->orders()
                ->with('items')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
            'wishlist_count' => $user->wishlists()->count(),
            'review_count' => $user->reviews()->count(),
        ];

        return view('dashboard', ['stats' => $stats]);
    }
}
