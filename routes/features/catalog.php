<?php

//memanggil controler dan Route
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//link halaman katalog dan produk
Route::view('/produk', 'products.index')->name('products.index');
Route::get('/produk/{id}', fn (string $id) => view('products.show', ['productId' => $id]))->name('products.show');

// Jalur API publik agar katalog bisa diakses tanpa login
Route::prefix('api/catalog')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
});