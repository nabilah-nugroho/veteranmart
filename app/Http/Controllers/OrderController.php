<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $orders = Order::with(['buyer', 'seller', 'meetingPoint', 'items.product', 'review'])
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)
                    ->orWhere('seller_id', $userId);
            })
            ->latest()
            ->get();

        return response()->json([
            'data' => $orders,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'meeting_point_id' => ['nullable', 'exists:meeting_points,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'meet_at' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $buyer = $request->user();
        $errorMessage = null;
        $errorStatus = 422;

        $order = DB::transaction(function () use ($validated, $buyer, &$errorMessage, &$errorStatus) {
            $totalPrice = 0;
            $itemsData = [];
            $sellerId = null;

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $productSellerId = (int) ($product->seller_id ?? $product->user_id);

                if ($productSellerId === (int) $buyer->id) {
                    $errorMessage = 'Buyer tidak dapat membeli produk sendiri.';
                    $errorStatus = 422;
                    return null;
                }

                if ($sellerId !== null && $sellerId !== $productSellerId) {
                    $errorMessage = 'Semua item dalam satu order harus berasal dari seller yang sama.';
                    $errorStatus = 422;
                    return null;
                }
                $sellerId = $productSellerId;

                $qty = (int) $item['quantity'];
                if ((int) $product->stock < $qty) {
                    $title = $product->title ?? $product->name ?? 'produk';
                    $errorMessage = "Stok {$title} tidak mencukupi.";
                    $errorStatus = 422;
                    return null;
                }

                $unitPrice = (float) $product->price;
                $totalPrice += $unitPrice * $qty;

                $itemsData[] = [
                    'product' => $product,
                    'product_title' => $product->title ?? $product->name ?? 'Produk',
                    'price' => $unitPrice,
                    'quantity' => $qty,
                ];
            }

            $createdOrder = Order::create([
                'code' => $this->generateUniqueCode(),
                'buyer_id' => $buyer->id,
                'seller_id' => $sellerId,
                'meeting_point_id' => $validated['meeting_point_id'] ?? null,
                'status' => 'pending',
                'total_price' => $totalPrice,
                'note' => $validated['note'] ?? null,
                'meet_at' => $validated['meet_at'] ?? null,
            ]);

            foreach ($itemsData as $data) {
                $createdOrder->items()->create([
                    'product_id' => $data['product']->id,
                    'product_title' => $data['product_title'],
                    'price' => $data['price'],
                    'quantity' => $data['quantity'],
                ]);

                $newStock = max(0, (int) $data['product']->stock - $data['quantity']);
                $data['product']->update(['stock' => $newStock]);
            }

            return $createdOrder->load(['buyer', 'seller', 'meetingPoint', 'items']);
        });

        if ($errorMessage !== null) {
            return response()->json([
                'message' => $errorMessage,
            ], $errorStatus);
        }

        return response()->json([
            'message' => 'Checkout berhasil.',
            'data' => $order,
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $userId = (int) $request->user()->id;

        if ($userId !== (int) $order->buyer_id && $userId !== (int) $order->seller_id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke order ini.',
            ], 403);
        }

        $order->load(['buyer', 'seller', 'meetingPoint', 'items.product', 'review']);

        return response()->json([
            'data' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $userId = (int) $request->user()->id;
        $isBuyer = $userId === (int) $order->buyer_id;
        $isSeller = $userId === (int) $order->seller_id;

        if (! $isBuyer && ! $isSeller) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah status order ini.',
            ], 403);
        }

        $nextStatus = $validated['status'];

        if ($isBuyer && ! in_array($nextStatus, ['cancelled', 'completed'], true)) {
            return response()->json([
                'message' => 'Buyer hanya dapat mengubah status menjadi cancelled atau completed.',
            ], 403);
        }

        if ($isSeller && $nextStatus === 'cancelled') {
            return response()->json([
                'message' => 'Seller tidak dapat membatalkan order.',
            ], 403);
        }

        DB::transaction(function () use ($order, $nextStatus) {
            $previousStatus = $order->status;

            if (
                in_array($nextStatus, ['cancelled', 'rejected'], true) &&
                ! in_array($previousStatus, ['cancelled', 'rejected', 'completed'], true)
            ) {
                foreach ($order->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', (int) $item->quantity);
                    }
                }
            }

            $order->update(['status' => $nextStatus]);
        });

        return response()->json([
            'message' => 'Status order diperbarui.',
            'data' => $order->fresh(['buyer', 'seller', 'meetingPoint', 'items']),
        ]);
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}