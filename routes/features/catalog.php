<?php

//memanggil controler dan Route
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Jalur API publik agar katalog bisa diakses tanpa login
Route::prefix('api/catalog')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
});
// Jalur halaman web katalog & detail produk
Route::get('/produk', function () {
    return view('products.index');
})->name('products.index');

Route::get('/produk/{id}', function ($id) {
    return view('products.show', [
        'id' => $id,
        'productId' => $id,
    ]);
})->name('products.show');