<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified'])->group(function (): void {
    Route::view('/favorites', 'favorites.index')->name('favorites.index');
    Route::view('/cart', 'cart.index')->name('cart.index');
    Route::view('/checkout', 'orders.checkout')->name('orders.checkout');
    Route::view('/orders', 'orders.index')->name('orders.index');
    Route::view('/orders/{order}', 'orders.show')->name('orders.show');
});