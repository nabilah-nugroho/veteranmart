@props([
    'itemId' => null,
    'quantity' => 1,
    'min' => 1,
    'max' => 99,
])

<div
    class="tx-quantity-control"
    @if ($itemId) data-cart-item-id="{{ $itemId }}" @endif
    {{ $attributes }}
>
    <button
        type="button"
        class="vm-btn vm-btn-secondary !px-3 !py-1.5"
        data-qty-action="decrement"
        aria-label="Kurangi jumlah"
    >
        -
    </button>

    <input
        type="number"
        min="{{ $min }}"
        max="{{ $max }}"
        value="{{ $quantity }}"
        data-qty-input
        aria-label="Jumlah produk"
        class="vm-input !w-20 !py-1.5 !px-2 text-center text-sm"
    >

    <button
        type="button"
        class="vm-btn vm-btn-secondary !px-3 !py-1.5"
        data-qty-action="increment"
        aria-label="Tambah jumlah"
    >
        +
    </button>
</div>