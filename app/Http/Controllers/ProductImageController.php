<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function index(Product $product)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $product);
        return response()->json(['data' => $product->images->map(fn ($image) => [
            'id' => $image->id, 'url' => Storage::disk('public')->url($image->path),
            'is_primary' => (bool) $image->is_primary,
        ])]);
    }

    public function primary(Product $product, ProductImage $image)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $product);
        abort_unless($image->product_id === $product->id, 404);
        \Illuminate\Support\Facades\DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });
        return response()->noContent();
    }

    public function store(Request $request, Product $product)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $product);
        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'primary_index' => 'nullable|integer',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                
                $isPrimary = $request->filled('primary_index') && $request->integer('primary_index') === $index;

                if ($isPrimary) {
                    $product->images()->update(['is_primary' => false]);
                }

                $product->images()->create([
                    'path' => $path,
                    'is_primary' => $isPrimary || $product->images()->count() === 0,
                ]);
            }
        }

        return response()->json(['message' => 'Images uploaded successfully.'], 200);
    }

    public function destroy(Product $product, ProductImage $image)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $product);
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();
        if ($image->is_primary) {
            $product->images()->oldest('id')->first()?->update(['is_primary' => true]);
        }

        return response()->json(['message' => 'Image deleted successfully.'], 200);
    }
}