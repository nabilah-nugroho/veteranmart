<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'primary_index' => 'nullable|integer',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                
                $isPrimary = $request->input('primary_index') == $index;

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
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        return response()->json(['message' => 'Image deleted successfully.'], 200);
    }
}