<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'buyer' => ['id' => $this->buyer->id, 'name' => $this->buyer->name],
            'seller' => ['id' => $this->seller->id, 'name' => $this->seller->name],
            'product' => $this->when($this->product, fn () => [
                'id' => $this->product->id,
                'title' => $this->product->title,
                'slug' => $this->product->slug,
            ]),
            'order' => $this->when($this->order, fn () => [
                'id' => $this->order->id,
                'code' => $this->order->code,
                'status' => $this->order->status,
            ]),
            'last_message' => $this->whenLoaded('lastMessage', fn () => $this->lastMessage
                ? new MessageResource($this->lastMessage)
                : null),
            'last_message_at' => $this->last_message_at,
            'unread_count' => (int) ($this->unread_count ?? 0),
            'created_at' => $this->created_at,
        ];
    }
}
