<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConversationRequest;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $conversations = Conversation::query()
            ->with(['buyer', 'seller', 'product', 'order', 'lastMessage.sender'])
            ->withCount([
                'messages as unread_count' => fn ($query) => $query
                    ->where('sender_id', '!=', $userId)
                    ->whereNull('read_at'),
            ])
            ->where(fn ($query) => $query->where('buyer_id', $userId)->orWhere('seller_id', $userId))
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at')
            ->paginate(20);

        return ConversationResource::collection($conversations);
    }

    public function store(StoreConversationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $product = isset($data['product_id']) ? Product::find($data['product_id']) : null;
        $order = isset($data['order_id']) ? Order::find($data['order_id']) : null;

        if (! $product && ! $order) {
            throw ValidationException::withMessages([
                'product_id' => 'Percakapan harus terkait produk atau order.',
            ]);
        }

        $sellerId = $product?->seller_id ?? $order?->seller_id;

        if ((int) $sellerId === (int) $request->user()->id) {
            throw ValidationException::withMessages([
                'product_id' => 'User tidak dapat memulai chat dengan dirinya sendiri.',
            ]);
        }

        if ($order && (int) $order->buyer_id !== (int) $request->user()->id) {
            abort(404);
        }

        if ($product && $order && ! $order->items()->where('product_id', $product->id)->exists()) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk tidak terkait dengan order tersebut.',
            ]);
        }

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => $request->user()->id,
            'seller_id' => $sellerId,
            'product_id' => $product?->id,
            'order_id' => $order?->id,
        ]);

        return (new ConversationResource($conversation->load([
            'buyer', 'seller', 'product', 'order', 'lastMessage.sender',
        ])))->response()->setStatusCode(201);
    }

    public function show(Request $request, Conversation $conversation): ConversationResource
    {
        $this->ensureParticipant($request, $conversation);

        return new ConversationResource($conversation->load([
            'buyer', 'seller', 'product', 'order', 'lastMessage.sender',
        ]));
    }

    public function markMessageRead(Request $request, \App\Models\Message $message): JsonResponse
    {
        $conversation = $message->conversation;
        $this->ensureParticipant($request, $conversation);

        if ((int) $message->sender_id !== (int) $request->user()->id) {
            $conversation->markReceivedMessagesRead($request->user(), [$message->id], now());
        }

        return response()->json(['message' => 'Pesan ditandai sudah dibaca.']);
    }

    private function ensureParticipant(Request $request, Conversation $conversation): void
    {
        abort_unless(
            (int) $conversation->buyer_id === (int) $request->user()->id
                || (int) $conversation->seller_id === (int) $request->user()->id,
            404,
        );
    }
}
