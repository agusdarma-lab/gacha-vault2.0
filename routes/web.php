<?php

use App\Http\Controllers\Admin\ClaimController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\GachaController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerDashboardController;
use Illuminate\Support\Facades\Route;

Route::pattern('item', '[0-9]+');
Route::pattern('order', '[0-9]+');
Route::pattern('wishlist', '[0-9]+');
Route::pattern('draw', '[0-9]+');

Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
Route::get('/sellers/{user:username}', [SellerController::class, 'show'])->name('sellers.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard/buyer', BuyerDashboardController::class)->name('dashboard.buyer');
    Route::get('/dashboard/seller', SellerDashboardController::class)->name('dashboard.seller');

    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::patch('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:checkout')->name('orders.store');
    Route::patch('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::patch('/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::post('/wishlists', [WishlistController::class, 'store'])->name('wishlists.store');
    Route::delete('/wishlists/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlists.destroy');

    Route::post('/gacha/draw', [GachaController::class, 'draw'])->middleware('throttle:gacha-draw')->name('gacha.draw');
    Route::get('/gacha/history', [GachaController::class, 'history'])->name('gacha.history');
    Route::patch('/gacha/draws/{draw}/claim', [GachaController::class, 'claim'])->name('gacha.claim');
    Route::get('/gacha/draws/{draw}/wallpaper', [GachaController::class, 'download'])->name('gacha.wallpaper');
});

Route::get('/gacha', [GachaController::class, 'index'])->name('gacha.index');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    Route::patch('/claims/{draw}/ship', [ClaimController::class, 'ship'])->name('claims.ship');
});
