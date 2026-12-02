<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['reviewer', 'reviewee', 'order'])
            ->when($request->reviewee_id, fn ($q, $id) => $q->where('reviewee_id', $id))
            ->when($request->order_id, fn ($q, $id) => $q->where('order_id', $id))
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }

    public function store(Request $request, Order $order)
    {
        $user = $request->user();

        // Hanya buyer atau seller pada order ini yang berhak memberi review
        if ($user->id !== $order->buyer_id && $user->id !== $order->seller_id) {
            abort(403, 'Anda tidak terlibat dalam order ini.');
        }

        // Batasi hanya setelah status completed
        if ($order->status !== 'completed') {
            throw ValidationException::withMessages([
                'order' => ['Review hanya dapat diberikan setelah order berstatus completed.'],
            ]);
        }

        // Cegah review ganda pada order yang sama
        $alreadyReviewed = Review::where('order_id', $order->id)
            ->where('reviewer_id', $user->id)
            ->exists();

        if ($alreadyReviewed) {
            throw ValidationException::withMessages([
                'order' => ['Anda sudah memberikan review untuk order ini.'],
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // Tentukan pihak yang di-review (reviewee)
        $revieweeId = ($user->id === $order->buyer_id) ? $order->seller_id : $order->buyer_id;

        $review = Review::create([
            'order_id' => $order->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $revieweeId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Review berhasil ditambahkan.',
            'data' => $review,
        ], 201);
    }
}