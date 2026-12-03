<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(['category', 'seller', 'images'])
            ->where('status', 'aktif')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('condition'), fn ($query) => $query->where('condition', $request->string('condition')->toString()))
            ->when($request->string('sort')->toString() === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($request->string('sort')->toString() === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when(! in_array($request->string('sort')->toString(), ['price_asc', 'price_desc'], true), fn ($query) => $query->latest())
            ->paginate($this->perPage($request));

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->safe()->except(['image', 'images']);
        $data['seller_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['condition'] ??= 'bekas';
        $data['status'] = 'aktif';

        $product = DB::transaction(function () use ($request, $data): Product {
            $product = Product::create($data);
            $this->handleImageUploads($request, $product);

            return $product;
        });

        return (new ProductResource($product->load(['category', 'seller', 'images'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(['category', 'seller', 'images']));
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $data = $request->safe()->except(['image', 'images']);

        if (isset($data['title']) && $data['title'] !== $product->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $product->id);
        }

        DB::transaction(function () use ($request, $product, $data): void {
            $product->update($data);
            $this->handleImageUploads($request, $product);
        });

        return new ProductResource($product->refresh()->load(['category', 'seller', 'images']));
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return response()->json(null, 204);
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(['category', 'seller', 'images'])
            ->where('seller_id', $request->user()->id)
            ->latest()
            ->paginate($this->perPage($request));

        return ProductResource::collection($products);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'product';
        $slug = $base;
        $counter = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function handleImageUploads(Request $request, Product $product): void
    {
        $files = $request->file('images', []);
        $files = is_array($files) ? $files : [$files];

        if ($request->hasFile('image')) {
            $files[] = $request->file('image');
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        foreach (array_filter($files) as $index => $file) {
            $product->images()->create([
                'path' => $file->store('products', 'public'),
                'is_primary' => ! $hasPrimary && $index === 0,
            ]);
        }
    }

    private function perPage(Request $request): int
    {
        return max(1, min($request->integer('per_page', 12), 50));
    }
}
