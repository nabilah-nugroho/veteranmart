<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function show(): CartResource
    {
        return new CartResource($this->currentCart());
    }

    public function store(StoreCartItemRequest $request): CartResource
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data): void {
            $product = Product::query()->lockForUpdate()->find($data['product_id']);

            if (! $product) {
                throw (new ModelNotFoundException)->setModel(Product::class, [$data['product_id']]);
            }

            $this->ensureProductCanBeAdded($product);
            $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
            $item = $cart->items()->where('product_id', $product->id)->first();
            $quantity = ($item?->quantity ?? 0) + $data['quantity'];

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah melebihi stok tersedia ({$product->stock}).",
                ]);
            }

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $quantity],
            );
        });

        return new CartResource($this->currentCart());
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): CartResource
    {
        $this->ensureOwnership($cartItem);
        $quantity = $request->validated('quantity');

        DB::transaction(function () use ($cartItem, $quantity): void {
            $product = Product::query()->lockForUpdate()->find($cartItem->product_id);

            if (! $product) {
                throw (new ModelNotFoundException)->setModel(Product::class, [$cartItem->product_id]);
            }

            $this->ensureProductCanBeAdded($product);

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah melebihi stok tersedia ({$product->stock}).",
                ]);
            }

            $cartItem->update(['quantity' => $quantity]);
        });

        return new CartResource($this->currentCart());
    }

    public function destroy(CartItem $cartItem): CartResource
    {
        $this->ensureOwnership($cartItem);
        $cart = $cartItem->cart;
        $cartItem->delete();

        return new CartResource($cart->load(['items.product.seller']));
    }

    public function clear(): JsonResponse
    {
        $this->currentCart()->items()->delete();

        return response()->json(null, 204);
    }

    private function currentCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()])
            ->load(['items.product.seller']);
    }

    private function ensureOwnership(CartItem $cartItem): void
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 404);
    }

    private function ensureProductCanBeAdded(Product $product): void
    {
        if ($product->status !== 'aktif') {
            throw ValidationException::withMessages([
                'product_id' => 'Produk sudah tidak aktif.',
            ]);
        }

        if ($product->stock < 1) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk sedang tidak memiliki stok.',
            ]);
        }
    }
}
