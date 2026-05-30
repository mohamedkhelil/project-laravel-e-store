<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();
        $totalOrders = \App\Models\Order::count();
        $totalRevenue = \App\Models\Order::sum('total_amount');

        return view('admin_dashboard', [
            'totalUsers' => $totalUsers,
            'adminUsers' => $adminUsers,
            'regularUsers' => $regularUsers,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    public function users(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $users = User::paginate(15);
        return view('admin_users', ['users' => $users]);
    }

    public function editUser(User $user): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        return view('admin_edit_user', ['user' => $user]);
    }

    public function updateUser(User $user, Request $request): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'User updated successfully');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Cannot delete your own account');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully');
    }

    public function makeAdmin(User $user): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $user->makeAdmin();
        return redirect()->back()->with('success', "{$user->name} is now an admin");
    }

    public function removeAdmin(User $user): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        // Prevent removing your own admin status
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Cannot remove your own admin status');
        }

        $user->makeUser();
        return redirect()->back()->with('success', "{$user->name} is no longer an admin");
    }

    public function products(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $products = Product::with('category')->paginate(15);
        return view('admin_products', ['products' => $products]);
    }

    public function createProduct(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $categories = Category::all();
        return view('admin_create_product', ['categories' => $categories]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Generate slug from name
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        $validated['is_active'] = true;

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Product created successfully');
    }

    public function editProduct(Product $product): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $categories = Category::all();
        return view('admin_edit_product', ['product' => $product, 'categories' => $categories]);
    }

    public function updateProduct(Product $product, Request $request): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Update slug if name changed
        if ($validated['name'] !== $product->name) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        }

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        // Delete image if exists
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully');
    }

    public function reviews(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $reviews = Review::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin_reviews', ['reviews' => $reviews]);
    }

    public function deleteReview(Review $review): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized - Admin access required');
        }

        $review->delete();
        return redirect()->route('admin.reviews')->with('success', 'Review deleted successfully');
    }
}
