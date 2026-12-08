<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Notifications\MarketplaceNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Review::with(['order', 'reviewer', 'reviewee']);

        if ($request->filled('reviewee_id')) {
            $query->where('reviewee_id', $request->integer('reviewee_id'));
        }

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->integer('order_id'));
        }

        if ($request->filled('product_id')) {
            $productId = $request->integer('product_id');
            $query->whereHas('order.items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            });
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $order = Order::findOrFail($validated['order_id']);

        if ((int) $order->buyer_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Hanya buyer pada order ini yang dapat memberikan review.',
            ], 403);
        }

        if ($order->status !== 'completed') {
            return response()->json([
                'message' => 'Review hanya dapat diberikan setelah order berstatus completed.',
            ], 422);
        }

        $alreadyReviewed = Review::where('order_id', $order->id)
            ->where('reviewer_id', $user->id)
            ->exists();

        if ($alreadyReviewed) {
            return response()->json([
                'message' => 'Anda sudah memberikan review untuk order ini.',
            ], 409);
        }

        $review = Review::create([
            'order_id' => $order->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $order->seller_id,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);
        DB::afterCommit(fn () => $order->seller->notify(new MarketplaceNotification(
            'review_received',
            "Anda mendapat ulasan baru untuk pesanan {$order->code}.",
            route('orders.show', $order, false).'#order-review-section',
        )));

        return response()->json([
            'message' => 'Review berhasil ditambahkan.',
            'data' => $review->load(['order', 'reviewer', 'reviewee']),
        ], 201);
    }
}
