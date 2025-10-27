<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        // Statistics for dashboard
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'products_in_stock' => Product::inStock()->count(),
            'products_out_of_stock' => Product::where('quantity', 0)->count(),
            'total_value' => Product::sum('price'),
        ];

        // Recent products
        $recentProducts = Product::with('category')
            ->latest()
            ->limit(5)
            ->get();

        // Products by category
        $productsByCategory = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->limit(5)
            ->get();

        // Low stock products
        $lowStockProducts = Product::where('quantity', '<=', 10)
            ->where('quantity', '>', 0)
            ->with('category')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentProducts',
            'productsByCategory',
            'lowStockProducts'
        ));
    }

    /**
     * Admin dashboard
     */
    public function admin()
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $stats = [
            'total_users' => User::count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'moderator_users' => User::where('role', 'moderator')->count(),
            'regular_users' => User::where('role', 'user')->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
        ];

        // Recent users
        $recentUsers = User::latest()->limit(10)->get();

        // Products by category chart data
        $categoryData = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        return view('dashboard.admin', compact('stats', 'recentUsers', 'categoryData'));
    }
}
