<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController; // <-- Tambahkan controller image
use Illuminate\Support\Facades\Route;

Route::get('/categories', [CategoryController::class, 'index']);

// Route produk yang sudah ada dari main
Route::apiResource('products', ProductController::class)
    ->middleware('auth');

// Tambahan route untuk manajemen gambar produk (vmart15)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('products/{product}/images', [ProductImageController::class, 'store']);
    Route::patch('product-images/{productImage}/primary', [ProductImageController::class, 'setPrimary']);
    Route::delete('product-images/{productImage}', [ProductImageController::class, 'destroy']);
});