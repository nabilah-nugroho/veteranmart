<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('seller/products')->name('seller.products.')->group(function () {
    Route::get('/', fn () => view('products.my-index'))->name('index');
    Route::get('/create', fn () => view('products.create'))->name('create');
    Route::get('/{product}/edit', function (Request $request, Product $product) {
        abort_if($product->user_id !== $request->user()->id, 403);
        return view('products.edit', compact('product'));
    })->name('edit');
});