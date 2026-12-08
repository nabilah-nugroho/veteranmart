<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductImageController extends Controller
{
    public function index(Product $product)
    {
        Gate::authorize('update', $product);

        return response()->json([
            'data' => $product->images->map(fn ($image) => [
                'id' => $image->id,
                'url' => asset('storage/' . $image->path),
                'download_url' => route('seller.products.images.download', [$product->id, $image->id]),
                'is_primary' => (bool) $image->is_primary,
            ]),
        ]);
    }

    public function primary(Product $product, ProductImage $image)
    {
        Gate::authorize('update', $product);
        abort_unless($image->product_id === $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return response()->noContent();
    }

    public function store(Request $request, Product $product)
    {
        Gate::authorize('update', $product);

        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'primary_index' => 'nullable|integer',
        ]);

        $createdImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');

                $isPrimary = $request->filled('primary_index') && $request->integer('primary_index') === $index;

                if ($isPrimary) {
                    $product->images()->update(['is_primary' => false]);
                }

                $shouldBePrimary = $isPrimary || ! $product->images()->where('is_primary', true)->exists();

                $image = $product->images()->create([
                    'path' => $path,
                    'is_primary' => $shouldBePrimary,
                ]);

                $createdImages[] = [
                    'id' => $image->id,
                    'url' => asset('storage/' . $image->path),
                    'download_url' => route('seller.products.images.download', [$product->id, $image->id]),
                    'is_primary' => (bool) $image->is_primary,
                ];
            }
        }

        return response()->json([
            'message' => 'Images uploaded successfully.',
            'data' => $createdImages,
        ], 200);
    }

    public function download(Product $product, ProductImage $image): StreamedResponse
    {
        Gate::authorize('update', $product);
        abort_unless($image->product_id === $product->id, 404);
        abort_unless(Storage::disk('public')->exists($image->path), 404);

        return Storage::disk('public')->download($image->path, basename($image->path));
    }

    public function destroy(Product $product, ProductImage $image)
    {
        Gate::authorize('update', $product);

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