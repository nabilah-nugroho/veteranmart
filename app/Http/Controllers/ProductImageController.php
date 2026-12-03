<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductImageResource;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    // GET /api/products/{product}/images
    public function index(Request $request, Product $product)
    {
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $images = $product->images()->orderByDesc('is_primary')->latest()->get();
        return ProductImageResource::collection($images);
    }

    // POST /api/products/{product}/images
    public function store(Request $request, Product $product)
    {
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // Maks 2MB
        ]);

        $uploaded = [];
        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        DB::transaction(function () use ($request, $product, &$uploaded, &$hasPrimary) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products/' . $product->id, 'public');
                $isPrimary = !$hasPrimary;

                $image = $product->images()->create([
                    'path' => $path,
                    'is_primary' => $isPrimary,
                ]);

                if ($isPrimary) {
                    $hasPrimary = true;
                }

                $uploaded[] = $image;
            }
        });

        return ProductImageResource::collection(collect($uploaded))
            ->response()
            ->setStatusCode(201);
    }

    // PATCH /api/product-images/{id}/primary
    public function setPrimary(Request $request, $id)
    {
        $image = ProductImage::with('product')->findOrFail($id);

        if ($image->product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        DB::transaction(function () use ($image) {
            ProductImage::where('product_id', $image->product_id)
                ->update(['is_primary' => false]);

            $image->update(['is_primary' => true]);
        });

        return new ProductImageResource($image->fresh());
    }

    // DELETE /api/product-images/{id}
    public function destroy(Request $request, $id)
    {
        $image = ProductImage::with('product')->findOrFail($id);

        if ($image->product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        DB::transaction(function () use ($image) {
            $wasPrimary = $image->is_primary;
            $productId = $image->product_id;

            // Hapus file fisik dari storage
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();

            // Jika gambar utama dihapus, jadikan gambar lain sebagai gambar utama
            if ($wasPrimary) {
                $nextImage = ProductImage::where('product_id', $productId)->first();
                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }
        });

        return response()->json(['message' => 'Gambar berhasil dihapus']);
    }
}