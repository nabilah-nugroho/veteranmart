<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'condition' => ['nullable', 'in:baru,bekas'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $products = Product::query()
            ->withReviewRating()
            ->where('status', 'aktif')
            ->with(['category', 'seller', 'images'])
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['category_id'] ?? null, fn ($query, int $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['condition'] ?? null, fn ($query, string $condition) => $query->where('condition', $condition))
            ->when(
                ($filters['sort'] ?? 'latest') === 'price_asc',
                fn ($query) => $query->orderBy('price')->orderByDesc('id'),
                fn ($query) => ($filters['sort'] ?? 'latest') === 'price_desc'
                    ? $query->orderByDesc('price')->orderByDesc('id')
                    : $query->orderByDesc('created_at')->orderByDesc('id'),
            )
            ->paginate($filters['per_page'] ?? 12);

        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        abort_unless($product->status === 'aktif', 404);

        return new ProductResource(Product::withReviewRating()
            ->with(['category', 'seller', 'images'])->findOrFail($product->id));
    }

    public function myIndex()
    {
        return view('products.my-index');
    }

    public function create()
    {
        return view('products.create', ['categories' => Category::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(StoreProductRequest $request): JsonResponse|RedirectResponse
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

        if ($request->routeIs('seller.products.*') && ! $request->expectsJson()) {
            return redirect()->route('seller.products.index');
        }

        return (new ProductResource($product->load(['category', 'seller', 'images'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource|RedirectResponse
    {
        $data = $request->safe()->except(['image', 'images']);

        if (isset($data['title']) && $data['title'] !== $product->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $product->id);
        }

        DB::transaction(function () use ($request, $product, $data): void {
            $product->update($data);
            $this->handleImageUploads($request, $product);
        });

        if ($request->routeIs('seller.products.*') && ! $request->expectsJson()) {
            return redirect()->route('seller.products.index');
        }

        return new ProductResource($product->refresh()->load(['category', 'seller', 'images']));
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        abort_if(\App\Models\OrderItem::where('product_id', $product->id)->exists(), 409, 'Produk ini sudah ada dalam riwayat pesanan.');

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
