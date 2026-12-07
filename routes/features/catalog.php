<?php

//memanggil Route
use Illuminate\Support\Facades\Route;

// Jalur halaman web katalog & detail produk
Route::get('/produk/{id}', function ($id) {
    return view('products.show', [
        'id' => $id,
        'productId' => $id,
    ]);
})->name('catalog.show');
