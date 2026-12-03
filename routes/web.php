<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
    Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');
    Route::get('/restaurants/{restaurant}/products/{product}', [RestaurantController::class, 'product'])->name('restaurants.products.show');

    Route::get('/restaurants/{restaurant}/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/restaurants/{restaurant}/cart/products/{product}', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/restaurants/{restaurant}/cart/products/{product}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/restaurants/{restaurant}/cart/products/{product}', [CartController::class, 'destroy'])->name('cart.items.destroy');
    Route::post('/restaurants/{restaurant}/orders', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/my/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/my/orders/{order}/payment', [PaymentController::class, 'show'])->name('orders.payment');
    Route::post('/my/orders/{order}/payment', [PaymentController::class, 'store'])->name('orders.payment.store');
    Route::get('/my/orders/{order}/payment/success', [PaymentController::class, 'success'])->name('orders.payment.success');
    Route::get('/my/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');

    Route::prefix('admin')->group(function () {
        Route::get('/', AdminController::class)->name('admin');

        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

        Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        Route::get('/orders', [OrderManagementController::class, 'index'])->name('admin.orders.index');
        Route::patch('/orders/{order}', [OrderManagementController::class, 'update'])->name('admin.orders.update');
        Route::patch('/orders/{order}/payment', [OrderManagementController::class, 'confirmPayment'])->name('admin.orders.payment.confirm');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');
