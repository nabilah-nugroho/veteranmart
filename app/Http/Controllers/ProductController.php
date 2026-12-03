<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // GET /api/my-products (Menampilkan produk milik seller yang sedang login)
    public function myProducts(Request $request)
    {
        $products = $request->user()->products()->with('images')->latest()->get();

        // Transform data untuk menyertakan URL gambar utama
        $mapped = $products->map(function ($product) {
            $primaryImage = $product->images->where('is_primary', true)->first() 
                         ?? $product->images->first();

            return [
                'id' => $product->id,
                'title' => $product->title,
                'category_id' => $product->category_id,
                'price' => $product->price,
                'stock' => $product->stock,
                'condition' => $product->condition,
                'description' => $product->description,
                'primary_image_url' => $primaryImage ? Storage::disk('public')->url($primaryImage->path) : null,
                'created_at' => $product->created_at?->toISOString(),
            ];
        });

        return response()->json(['data' => $mapped]);
    }

    // POST /api/products (Menambahkan produk baru)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'in:new,used'],
            'description' => ['required', 'string'],
        ]);

        $product = $request->user()->products()->create($validated);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    // PATCH /api/products/{id} (Mengedit produk)
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Pengecekan otorisasi: Seller hanya dapat mengubah produknya sendiri
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'in:new,used'],
            'description' => ['required', 'string'],
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'data' => $product
        ]);
    }

    // DELETE /api/products/{id} (Menghapus produk & file gambar terkait di storage)
    public function destroy(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        // Pengecekan otorisasi: Seller hanya dapat menghapus produknya sendiri
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Hapus semua file gambar produk dari storage
        foreach ($product->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        }

        // Hapus data produk (relasi gambar akan terhapus otomatis jika ada cascade, atau hapus manual)
        $product->images()->delete();
        $product->delete();

        return response()->json([
            'message' => 'Produk beserta gambar berhasil dihapus'
        ]);
    }
}