<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/collections', [StoreController::class, 'shop'])->name('shop');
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

// Admin Authentication & Dashboard
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/orders/{order}', [AdminController::class, 'updateOrderStatus'])->name('orders.update');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
