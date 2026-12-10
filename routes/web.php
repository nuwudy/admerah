<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/collections', [StoreController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [StoreController::class, 'product'])->name('product.show');
Route::get('/atelier', [StoreController::class, 'atelier'])->name('atelier');
Route::post('/newsletter', [StoreController::class, 'newsletter'])->name('newsletter.store');
