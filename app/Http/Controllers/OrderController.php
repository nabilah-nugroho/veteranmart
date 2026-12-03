<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
        ]);

        $buyer = $request->user();
        $orders = DB::transaction(function () use ($validated, $buyer): array {
            $cart = Cart::query()->where('user_id', $buyer->id)->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang masih kosong.',
                ]);
            }

            $cartItems = CartItem::query()
                ->where('cart_id', $cart->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang masih kosong.',
                ]);
            }

            $products = Product::query()
                ->whereIn('id', $cartItems->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $itemsBySeller = [];

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if (! $product || $product->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk di keranjang yang sudah tidak aktif.',
                    ]);
                }

                if ((int) $product->seller_id === (int) $buyer->id) {
                    throw ValidationException::withMessages([
                        'cart' => 'Buyer tidak dapat membeli produk sendiri.',
                    ]);
                }

                if ((int) $product->stock < (int) $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->title} tidak mencukupi.",
                    ]);
                }

                $itemsBySeller[$product->seller_id][] = [
                    'cart_item' => $cartItem,
                    'product' => $product,
                    'quantity' => (int) $cartItem->quantity,
                ];
            }

            $orders = [];

            foreach ($itemsBySeller as $sellerId => $items) {
                $totalPrice = collect($items)->sum(
                    fn (array $item): int => (int) $item['product']->price * $item['quantity'],
                );
                $order = Order::create([
                    'code' => $this->generateUniqueCode(),
                    'buyer_id' => $buyer->id,
                    'seller_id' => $sellerId,
                    'meeting_point_id' => $validated['meeting_point_id'] ?? null,
                    'status' => 'pending',
                    'total_price' => $totalPrice,
                    'note' => $validated['note'] ?? null,
                    'meet_at' => $validated['meet_at'] ?? null,
                ]);

                foreach ($items as $item) {
                    $product = $item['product'];
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_title' => $product->title,
                        'price' => $product->price,
                        'quantity' => $item['quantity'],
                    ]);
                    $product->decrement('stock', $item['quantity']);
                }

                $orders[] = $order->load(['buyer', 'seller', 'meetingPoint', 'items']);
            }

            $cart->items()->delete();

            return $orders;
        });

        return response()->json([
            'message' => 'Checkout berhasil.',
            'data' => $orders,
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
