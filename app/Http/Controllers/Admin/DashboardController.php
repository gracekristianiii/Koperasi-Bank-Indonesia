<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalUsers = User::count();

        $activeProducts = Product::where('status', 'active')->count();

        $inactiveProducts = Product::where('status', 'inactive')->count();

        $totalStock = Product::sum('stock');

        $latestProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        $latestCategories = Category::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalUsers',
            'activeProducts',
            'inactiveProducts',
            'totalStock',
            'latestProducts',
            'latestCategories'
        ));
    }
}