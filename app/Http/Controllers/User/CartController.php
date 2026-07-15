<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])){

            $cart[$product->id]['quantity'] += $request->quantity;

        }else{

            $cart[$product->id]=[

                'id'=>$product->id,

                'name'=>$product->name,

                'price'=>$product->price,

                'image'=>$product->image,

                'quantity'=>$request->quantity

            ];

        }

        session()->put('cart',$cart);

        return redirect()
                ->route('cart.index')
                ->with('success','Product added to cart!');
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('user.cart.index', compact('cart'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])){

            $cart[$id]['quantity'] = $request->quantity;

        }

        session()->put('cart', $cart);

        return back();
    }

    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back();
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('user.checkout.index', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'notes' => 'nullable|string',
        'payment_method' => 'required|string',
    ]);

    $cart = session()->get('cart', []);

    if (count($cart) == 0) {
        return redirect()->route('cart.index')
            ->with('error', 'Keranjang masih kosong.');
    }

    DB::beginTransaction();

    try {

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([

            'user_id' => Auth::id(),

            'customer_name' => $request->customer_name,

            'phone' => $request->phone,

            'address' => $request->address,

            'notes' => $request->notes,

            'payment_method' => $request->payment_method,

            'total' => $total,

            'status' => 'pending'

        ]);

        foreach ($cart as $item) {

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $item['id'],

                'quantity' => $item['quantity'],

                'price' => $item['price']

            ]);

            $product = Product::find($item['id']);

            $product->decrement('stock', $item['quantity']);

        }

        session()->forget('cart');

        DB::commit();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', $e->getMessage());

    }
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.orders.index', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        if ($order->user_id != Auth::id()) {
            abort(403);
        }

        $order->load('orderItems.product');

        return view('user.orders.show', compact('order'));
    }
}
