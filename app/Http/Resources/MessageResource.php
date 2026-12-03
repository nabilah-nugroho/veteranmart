<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'body' => $this->body,
            'read_at' => $this->read_at,
            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
            ],
            'created_at' => $this->created_at,
        ];
    }
}
