<?php

use App\Models\Product;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('seller/products')->name('seller.products.')->group(function () {
    // Halaman Index & Form
    Route::get('/', [ProductController::class, 'myIndex'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    
    // CRUD Backend Routes
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product}/edit', function (Request $request, Product $product) {
        // Sesuaikan dengan seller_id sesuai kriteria selesai
        abort_if($product->seller_id !== $request->user()->id, 403);
        return view('products.edit', ['product' => $product, 'categories' => \App\Models\Category::orderBy('name')->pluck('name', 'id')]);
    })->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');

    // Manajemen Gambar Produk (Upload, Hapus, Primary, Download)
    Route::get('/{product}/images', [ProductImageController::class, 'index'])->name('images.index');
    Route::patch('/{product}/images/{image}/primary', [ProductImageController::class, 'primary'])->name('images.primary');
    Route::post('/{product}/images', [ProductImageController::class, 'store'])->name('images.store');
    Route::get('/{product}/images/{image}/download', [ProductImageController::class, 'download'])->name('images.download');
    Route::delete('/{product}/images/{image}', [ProductImageController::class, 'destroy'])->name('images.destroy');
});