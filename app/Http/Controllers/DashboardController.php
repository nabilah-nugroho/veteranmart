<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $summary = $this->buildSummary($user);

        return view('dashboard', [
            'title' => 'Dashboard · VeteranMart',
            'user' => $user,
            'stats' => $summary['stats'],
            'recentOrders' => $summary['recent_orders'],
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $summary = $this->buildSummary($user);

        return response()->json([
            'data' => [
                'user' => (new UserResource($user))->resolve($request),
                'stats' => $summary['stats'],
                'recent_orders' => $summary['recent_orders'],
            ],
        ]);
    }

    /**
     * @return array{
     *     stats: array{
     *         products_count: int,
     *         favorites_count: int,
     *         transactions_count: int,
     *         active_orders_count: int,
     *         sold_products_count: int,
     *         average_price: float,
     *         lowest_price: float,
     *         highest_price: float
     *     },
     *     recent_orders: array<int, array<string, mixed>>
     * }
     */
    private function buildSummary(User $user): array
    {
        $priceStats = $this->calculateProductPriceStats($user);

        return [
            'stats' => [
                'products_count' => $this->countActiveProducts($user),
                'favorites_count' => $this->countFavorites($user),
                'transactions_count' => $this->countTransactions($user),
                'active_orders_count' => $this->countActiveOrders($user),
                'sold_products_count' => $this->countSoldProducts($user),
                'average_price' => $priceStats['average_price'],
                'lowest_price' => $priceStats['lowest_price'],
                'highest_price' => $priceStats['highest_price'],
            ],
            'recent_orders' => $this->fetchRecentOrders($user),
        ];
    }

    /**
     * @return array{average_price: float, lowest_price: float, highest_price: float}
     */
    private function calculateProductPriceStats(User $user): array
    {
        if (! Schema::hasTable('products')) {
            return [
                'average_price' => 0.0,
                'lowest_price' => 0.0,
                'highest_price' => 0.0,
            ];
        }

        $stats = Product::query()
            ->where('seller_id', $user->id)
            ->where('status', 'aktif')
            ->selectRaw('AVG(price) as avg_price, MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        return [
            'average_price' => round((float) ($stats?->avg_price ?? 0), 2),
            'lowest_price' => (float) ($stats?->min_price ?? 0),
            'highest_price' => (float) ($stats?->max_price ?? 0),
        ];
    }

    private function countActiveProducts(User $user): int
    {
        if (! Schema::hasTable('products')) {
            return 0;
        }

        return Product::query()
            ->where('seller_id', $user->id)
            ->where('status', 'aktif')
            ->count();
    }

    private function countFavorites(User $user): int
    {
        if (! Schema::hasTable('favorites')) {
            return 0;
        }

        return (int) DB::table('favorites')
            ->where('user_id', $user->id)
            ->count();
    }

    private function countTransactions(User $user): int
    {
        if (! Schema::hasTable('orders')) {
            return 0;
        }

        return Order::query()
            ->where(function ($query) use ($user): void {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->count();
    }

    private function countActiveOrders(User $user): int
    {
        if (! Schema::hasTable('orders')) {
            return 0;
        }

        return Order::query()
            ->where(function ($query) use ($user): void {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->whereIn('status', ['pending', 'confirmed', 'processing'])
            ->count();
    }

    private function countSoldProducts(User $user): int
    {
        if (! Schema::hasTable('orders') || ! Schema::hasTable('order_items')) {
            return 0;
        }

        return (int) OrderItem::query()
            ->whereHas('order', function ($query) use ($user): void {
                $query->where('seller_id', $user->id)
                    ->where('status', 'completed');
            })
            ->sum('quantity');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchRecentOrders(User $user): array
    {
        if (! Schema::hasTable('orders') || ! Schema::hasTable('order_items')) {
            return [];
        }

        $orders = Order::query()
            ->with(['items' => function ($query): void {
                $query->select(['id', 'order_id', 'product_id', 'product_title', 'price', 'quantity']);
            }])
            ->where(function ($query) use ($user): void {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->latest('created_at')
            ->limit(5)
            ->get();

        return $orders->map(function (Order $order) use ($user): array {
            $firstItem = $order->items->first();
            $extraItemsCount = max(0, $order->items->count() - 1);
            $productTitle = $firstItem?->product_title ?? 'Pesanan #' . $order->id;

            if ($extraItemsCount > 0) {
                $productTitle .= " (+{$extraItemsCount} produk lainnya)";
            }

            $totalQuantity = (int) $order->items->sum('quantity');

            return [
                'id' => $order->id,
                'code' => $order->code ?? ('ORD-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)),
                'role' => (int) $order->seller_id === (int) $user->id ? 'seller' : 'buyer',
                'product_title' => $productTitle,
                'quantity' => $totalQuantity > 0 ? $totalQuantity : 1,
                'total_price' => (float) ($order->total_price ?? 0),
                'status' => $order->status ?? 'pending',
                'created_at' => optional($order->created_at)->toISOString(),
            ];
        })->all();
    }
}