<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->search;

    $products = Product::with('category')

        ->when($search, function ($query) use ($search) {

            $query->where('name', 'like', "%{$search}%")

                  ->orWhereHas('category', function ($q) use ($search) {

                      $q->where('name', 'like', "%{$search}%");

                  });

        })

        ->latest()

        ->paginate(10);

    return view('admin.products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|max:255',
        'description' => 'nullable',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:active,inactive',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {

        $imagePath = $request->file('image')
            ->store('products', 'public');

    }

    Product::create([

        'category_id' => $request->category_id,

        'name' => $request->name,

        'description' => $request->description,

        'price' => $request->price,

        'stock' => $request->stock,

        'image' => $imagePath,

        'status' => $request->status,

    ]);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
{
    $categories = Category::orderBy('name')->get();

    return view(
        'admin.products.edit',
        compact('product', 'categories')
    );
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|max:255',
        'description' => 'nullable',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'status' => 'required|in:active,inactive',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('image')) {

        if ($product->image) {

            Storage::disk('public')->delete($product->image);

        }

        $product->image = $request->file('image')
            ->store('products', 'public');
    }

    $product->category_id = $request->category_id;
    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->stock = $request->stock;
    $product->status = $request->status;

    $product->save();

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
{
    if ($product->image) {

        Storage::disk('public')->delete($product->image);

    }

    $product->delete();

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil dihapus.');
}
}
