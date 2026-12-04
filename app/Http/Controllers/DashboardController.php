<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * API: GET /api/dashboard/summary
     */
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $summary = $this->buildSummaryData($user);

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'stats' => $summary['stats'],
                'recent_orders' => $summary['recent_orders'],
            ],
        ]);
    }

    /**
     * Web View: Halaman Dashboard (/dashboard)
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $summary = $this->buildSummaryData($user);

        return view('dashboard', [
            'title' => 'Dashboard · VeteranMart',
            'user' => $user,
            'stats' => $summary['stats'],
            'recentOrders' => $summary['recent_orders'],
        ]);
    }

    /**
     * Mengumpulkan statistik user secara aman lintas tabel existing.
     *
     * @return array{stats: array<string, int>, recent_orders: array<int, array<string, mixed>>}
     */
    private function buildSummaryData($user): array
    {
        $productsCount = 0;
        $favoritesCount = 0;
        $transactionsCount = 0;
        $activeOrdersCount = 0;
        $soldProductsCount = 0;
        $recentOrders = [];

        if (Schema::hasTable('products')) {
            $productQuery = DB::table('products')->where('seller_id', $user->id);

            if (Schema::hasColumn('products', 'deleted_at')) {
                $productQuery->whereNull('deleted_at');
            }

            if (Schema::hasColumn('products', 'status')) {
                $productsCount = (clone $productQuery)->where('status', 'active')->count();
            } else {
                $productsCount = $productQuery->count();
            }
        }

        if (Schema::hasTable('favorites')) {
            $favoritesCount = DB::table('favorites')
                ->where('user_id', $user->id)
                ->count();
        }

        if (Schema::hasTable('orders')) {
            $buyerCol = Schema::hasColumn('orders', 'buyer_id') ? 'buyer_id' : 'user_id';
            $hasSellerCol = Schema::hasColumn('orders', 'seller_id');

            $orderQuery = DB::table('orders')->where(function ($query) use ($user, $buyerCol, $hasSellerCol) {
                $query->where($buyerCol, $user->id);
                if ($hasSellerCol) {
                    $query->orWhere('seller_id', $user->id);
                }
            });

            $transactionsCount = (clone $orderQuery)->count();

            if (Schema::hasColumn('orders', 'status')) {
                $activeOrdersCount = (clone $orderQuery)
                    ->whereIn('status', ['pending', 'menunggu_konfirmasi', 'processing', 'diproses'])
                    ->count();

                if ($hasSellerCol) {
                    $soldQuery = DB::table('orders')
                        ->where('seller_id', $user->id)
                        ->whereIn('status', ['completed', 'selesai']);

                    $soldProductsCount = Schema::hasColumn('orders', 'quantity')
                        ? (int) $soldQuery->sum('quantity')
                        : $soldQuery->count();
                }
            }

            $rows = (clone $orderQuery)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            foreach ($rows as $row) {
                $productTitle = 'Produk VeteranMart';
                if (isset($row->product_id) && Schema::hasTable('products')) {
                    $product = DB::table('products')->where('id', $row->product_id)->first();
                    if ($product && isset($product->title)) {
                        $productTitle = $product->title;
                    } elseif ($product && isset($product->name)) {
                        $productTitle = $product->name;
                    }
                }

                $recentOrders[] = [
                    'id' => $row->id,
                    'code' => $row->order_code ?? $row->code ?? ('VM-' . date('Y') . '-' . str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                    'product_title' => $productTitle,
                    'quantity' => (int) ($row->quantity ?? 1),
                    'total_price' => (int) ($row->total_price ?? $row->total_amount ?? 0),
                    'status' => $row->status ?? 'pending',
                    'created_at' => $row->created_at ?? null,
                ];
            }
        }

        return [
            'stats' => [
                'products_count' => $productsCount,
                'favorites_count' => $favoritesCount,
                'transactions_count' => $transactionsCount,
                'active_orders_count' => $activeOrdersCount,
                'sold_products_count' => $soldProductsCount,
            ],
            'recent_orders' => $recentOrders,
        ];
    }
}