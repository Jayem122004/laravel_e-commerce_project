<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
});


// Single dashboard route
Route::get('/dashboard', [SellerController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Seller routes
    Route::get('/seller', [SellerController::class, 'products'])->name('seller');
    Route::post('/seller/add', [SellerController::class, 'store'])->name('seller.add');

    // Edit / Update / Delete products
    Route::get('/seller/{product}/edit', [SellerController::class, 'edit'])->name('seller.edit');
    Route::put('/seller/{product}', [SellerController::class, 'update'])->name('seller.update');
    Route::delete('/seller/{product}', [SellerController::class, 'destroy'])->name('seller.destroy');

    // Cart routes
    Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
});
});

require __DIR__.'/auth.php';
