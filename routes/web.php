<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Shop & Cart Routes
    Route::get('/shop', [ProductController::class, 'index'])->name('shop');
    Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
    Route::get('/cart', [CartController::class, 'cart'])->name('cart.page');
    
    // ✅ YEH ROUTE MISSING THA JO AB ADD KAR DIYA HAI
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

require __DIR__.'/auth.php';