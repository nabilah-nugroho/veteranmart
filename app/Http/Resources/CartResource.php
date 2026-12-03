<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $items = $this->items;

        return [
            'id' => $this->id,
            'items' => CartItemResource::collection($items),
            'total_items' => $items->sum('quantity'),
            'subtotal' => $items->sum(fn ($item) => $item->quantity * $item->product->price),
        ];
    }
}
