<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
     public function index()
{
    $products = Product::with('category')
        ->where('status', 1)
        ->latest()
        ->take(10)
        ->get();

    $categories = Category::all();

    return view('user.home', compact(
        'products',
        'categories'
    ));
}
}
