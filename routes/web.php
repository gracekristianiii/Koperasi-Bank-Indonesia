<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\Admin\OrderController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categories', CategoryController::class);

    Route::resource('products', ProductController::class);

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');

    Route::get('/orders',
    [OrderController::class,'index'])
    ->name('orders.index');

    Route::get('/orders/{order}',
    [OrderController::class,'show'])
    ->name('orders.show');

    Route::patch('/orders/{order}/status',
    [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

Route::middleware(['auth', 'user'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');
    
    Route::get('/user/profile', function () {
        return view('user.profile');
    })->name('user.profile');

    Route::get('/products', [UserProductController::class, 'index'])
    ->name('user.products');

    Route::get('/products/{product}', [UserProductController::class, 'show'])
    ->name('user.products.show');

    Route::post('/cart', [CartController::class, 'store'])
    ->name('cart.store');

    Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

    Route::patch('/cart/{id}', [CartController::class, 'update'])
    ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

    Route::get('/checkout', [CartController::class, 'checkout'])
    ->name('checkout');

    Route::post('/checkout', [CartController::class, 'placeOrder'])
    ->name('checkout.place');

    Route::get('/my-orders', [CartController::class, 'orders'])
    ->name('orders.index');

    Route::get('/my-orders/{order}', [CartController::class, 'orderDetail'])
    ->name('orders.show');

});


require __DIR__.'/auth.php';
