<?php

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
