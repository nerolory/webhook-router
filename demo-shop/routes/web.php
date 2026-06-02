<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index']);

Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::delete('/{productId}', [CartController::class, 'destroy']);
    Route::post('/{productId}', [CartController::class, 'destroy']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('checkout')->middleware('auth')->group(function () {
    Route::get('/', [CheckoutController::class, 'index']);
    Route::post('/', [CheckoutController::class, 'store']);
});

Route::get('/orders', [OrderController::class, 'index'])->middleware('auth');
Route::get('/orders/stream', [OrderController::class, 'streamOrders'])->middleware('auth');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware('auth');
Route::post('/orders/{order}', [OrderController::class, 'destroy'])->middleware('auth');
