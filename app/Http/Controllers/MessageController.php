<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request, Conversation $conversation)
    {
        $this->ensureParticipant($request, $conversation);

        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return MessageResource::collection(
            $conversation->messages()->with('sender')->latest('id')->paginate(50),
        );
    }

    public function store(StoreMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $this->ensureParticipant($request, $conversation);
        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => trim($request->validated('body')),
        ]);
        $conversation->update(['last_message_at' => $message->created_at]);

        return (new MessageResource($message->load('sender')))
            ->response()
            ->setStatusCode(201);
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
