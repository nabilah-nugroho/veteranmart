<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Notifications\MarketplaceNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request, Conversation $conversation)
    {
        $this->ensureParticipant($request, $conversation);

        $reader = $request->user();
        $page = $conversation->messages()->with('sender')->latest('id')->paginate(50);
        $unread = $page->getCollection()->filter(fn (Message $message) =>
            (int) $message->sender_id !== (int) $reader->id && $message->read_at === null
        );
        $readAt = now();
        $conversation->markReceivedMessagesRead($reader, $unread->modelKeys(), $readAt);
        foreach ($unread as $message) {
            $message->read_at = $readAt;
        }

        return MessageResource::collection($page);
    }

    public function store(StoreMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $this->ensureParticipant($request, $conversation);
        $sender = $request->user();
        $message = DB::transaction(function () use ($conversation, $request, $sender) {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id,
                'body' => trim($request->validated('body')),
            ]);
            $conversation->update(['last_message_at' => $message->created_at]);

            DB::afterCommit(function () use ($message, $conversation, $sender) {
                // Chat polling can mark the message read as soon as the insert commits.
                DB::transaction(function () use ($message, $conversation, $sender) {
                    $stored = Message::lockForUpdate()->findOrFail($message->id);
                    $recipient = (int) $conversation->buyer_id === (int) $sender->id
                        ? $conversation->seller : $conversation->buyer;
                    $recipient->notify(new MarketplaceNotification(
                        'message_received',
                        "Pesan baru dari {$sender->name}.",
                        route('chat.index', ['conversation' => $conversation->id], false),
                        $stored->id,
                        $stored->read_at,
                    ));
                });
            });

            return $message;
        });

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
