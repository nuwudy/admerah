<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/collections', [StoreController::class, 'shop'])->name('shop');
Route::get('/store', [StoreController::class, 'shop'])->name('store');
Route::get('/product/{slug}', [StoreController::class, 'product'])->name('product.show');
Route::get('/atelier', [StoreController::class, 'atelier'])->name('atelier');
Route::get('/about', [StoreController::class, 'atelier'])->name('about');

// Checkout
Route::get('/checkout', [StoreController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StoreController::class, 'placeOrder'])->name('checkout.store');

// Razorpay Mandatory Compliance & Policy Pages
Route::get('/contact', [StoreController::class, 'contact'])->name('contact');
Route::post('/contact', [StoreController::class, 'submitContact'])->name('contact.store');
Route::get('/privacy-policy', [StoreController::class, 'privacyPolicy'])->name('policy.privacy');
Route::get('/terms-and-conditions', [StoreController::class, 'terms'])->name('policy.terms');
Route::get('/refund-policy', [StoreController::class, 'refundPolicy'])->name('policy.refund');
Route::get('/shipping-policy', [StoreController::class, 'shippingPolicy'])->name('policy.shipping');

Route::post('/newsletter', [StoreController::class, 'newsletter'])->name('newsletter.store');

// Admin Authentication & Dedicated E-Commerce Dashboard
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management (Upload, Edit, Delete)
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Orders & Inquiries
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::patch('/orders/{order}', [AdminController::class, 'updateOrderStatus'])->name('orders.update');
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries.index');

    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
