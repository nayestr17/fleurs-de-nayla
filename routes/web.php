<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;


// =======================
// HALAMAN USER
// ====================

Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');


// ================================
// DASHBOARD SEMENTARA BREEZE
// ===========================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// =============
// PROFIL USER
// ================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// =====================
// KERANJANG BELANJA
// =======================

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/cart/data', [CartController::class, 'data'])
    ->name('cart.data');

Route::patch('/cart/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');


// ==================
// CHECKOUT
// ==========================

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');


// ================
// HALAMAN ADMIN
// ================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Manajemen Produk
        Route::resource('products', ProductController::class);

        // Manajemen Kategori
        Route::resource('categories', CategoryController::class);

        // Manajemen Pesanan
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        // Detail Pesanan
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        // Mengubah Status Pesanan
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

    });


// ======================
// ROUTE AUTHENTICATION BREEZE
// ====================

require __DIR__.'/auth.php';