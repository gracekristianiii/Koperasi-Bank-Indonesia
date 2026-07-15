<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function index(Request $request)
{
    $categories = Category::all();

    $products = Product::with('category')
        ->where('status', 1);

    // Search
    if ($request->filled('search')) {
        $products->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter kategori
    if ($request->filled('category')) {
        $products->where('category_id', $request->category);
    }

    $products = $products->latest()->paginate(10);

    return view('user.products.index', compact(
        'products',
        'categories'
    ));
}
    public function show(Product $product)
    {
        return view('user.products.show', compact('product'));
    }
}