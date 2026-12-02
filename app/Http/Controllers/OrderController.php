<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::with(['items', 'buyer', 'seller', 'meetingPoint'])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return response()->json(
            $order->load(['items.product', 'buyer', 'seller', 'meetingPoint', 'reviews'])
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_point_id' => ['required', 'exists:meeting_points,id'],
            'note' => ['nullable', 'string', 'max:500'],
            'meet_at' => ['nullable', 'date', 'after:now'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $buyer = $request->user();

        $order = DB::transaction(function () use ($validated, $buyer) {
            $totalPrice = 0;
            $sellerId = null;
            $orderItemsData = [];

            foreach ($validated['items'] as $itemInput) {
                // Lock baris produk untuk mencegah stok negatif
                $product = Product::where('id', $itemInput['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Cegah membeli produk sendiri
                if ($product->user_id === $buyer->id) {
                    throw ValidationException::withMessages([
                        'items' => ['Anda tidak dapat membeli produk milik sendiri.'],
                    ]);
                }

                // Pastikan semua item dalam 1 checkout berasal dari seller yang sama
                if ($sellerId === null) {
                    $sellerId = $product->user_id;
                } elseif ($sellerId !== $product->user_id) {
                    throw ValidationException::withMessages([
                        'items' => ['Semua produk dalam satu order harus dari penjual yang sama.'],
                    ]);
                }

                // Validasi stok
                if ($product->stock < $itemInput['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok untuk produk {$product->title} tidak mencukupi."],
                    ]);
                }

                // Kurangi stok
                $product->decrement('stock', $itemInput['quantity']);

                $subtotal = $product->price * $itemInput['quantity'];
                $totalPrice += $subtotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_title' => $product->title, // Snapshot nama (sesuaikan jika kolomnya 'name')
                    'price' => $product->price,         // Snapshot harga
                    'quantity' => $itemInput['quantity'],
                ];
            }

            $order = Order::create([
                'buyer_id' => $buyer->id,
                'seller_id' => $sellerId,
                'meeting_point_id' => $validated['meeting_point_id'],
                'status' => 'pending',
                'total_price' => $totalPrice,
                'note' => $validated['note'] ?? null,
                'meet_at' => $validated['meet_at'] ?? null,
            ]);

            $order->items()->createMany($orderItemsData);

            return $order->load('items');
        });

        return response()->json([
            'message' => 'Checkout berhasil.',
            'data' => $order,
        ], 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,completed,cancelled,rejected'],
        ]);

        Gate::authorize('updateStatus', [$order, $validated['status']]);

        DB::transaction(function () use ($order, $validated) {
            // Kembalikan stok jika order dibatalkan/ditolak dari status aktif
            if (in_array($validated['status'], ['cancelled', 'rejected'])
                && !in_array($order->status, ['cancelled', 'rejected'])) {
                foreach ($order->items as $item) {
                    $item->product()->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $validated['status']]);
        });

        return response()->json([
            'message' => 'Status order diperbarui.',
            'data' => $order->fresh(),
        ]);
    }
}