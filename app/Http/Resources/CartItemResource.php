<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'subtotal' => $this->quantity * $this->product->price,
            'product' => [
                'id' => $this->product->id,
                'title' => $this->product->title,
                'slug' => $this->product->slug,
                'price' => $this->product->price,
                'stock' => $this->product->stock,
                'condition' => $this->product->condition,
                'status' => $this->product->status,
                'seller' => [
                    'id' => $this->product->seller->id,
                    'name' => $this->product->seller->name,
                ],
            ],
        ];
    }
}
