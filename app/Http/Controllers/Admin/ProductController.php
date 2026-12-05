<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query()->with(['seller', 'category', 'primaryImage']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('seller', fn ($seller) => $seller->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);

        return AdminProductResource::collection(
            $query->latest()->paginate($perPage)
        );
    }

    public function updateStatus(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['aktif', 'terjual', 'disembunyikan'])],
        ]);

        $product->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status produk berhasil diperbarui.',
            'data' => new AdminProductResource($product->load(['seller', 'category', 'primaryImage'])),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        if (\Illuminate\Support\Facades\DB::table('order_items')->where('product_id', $product->id)->exists()) {
            return response()->json([
                'message' => 'Produk yang sudah pernah masuk transaksi tidak dapat dihapus.',
            ], 422);
        }

        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus.',
        ]);
    }
}