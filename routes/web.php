<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Models\Product;

//route dengan mode resources 
Route::resource('/category', CategoryController::class);
Route::resource('/products', ProductController::class);

// CART (tetap manual karena bukan CRUD penuh)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

// ORDERS
Route::resource('orders', OrderController::class);

Route::get('/', function () {
    $products = Product::latest()->take(8)->get(); 
    return view('user.home', compact('products'));
})->name('home');


Route::get('/admin', function () {
    return view('home');
})->name('home');
