@props([
    'itemId' => '',
    'productId' => '',
    'title' => '',
    'sellerName' => '',
    'imageUrl' => '',
    'price' => 0,
    'quantity' => 1,
    'stock' => 1,
])

<article
    class="tx-cart-item"
    data-cart-row
    data-item-id="{{ $itemId }}"
    data-product-id="{{ $productId }}"
    {{ $attributes }}
>
    <img
        src="{{ $imageUrl }}"
        alt="{{ $title }}"
        class="tx-cart-item__img"
        loading="lazy"
    >

    <div class="tx-cart-item__info">
        <h3 class="font-bold text-[#123D29] truncate">{{ $title }}</h3>
        @if ($sellerName)
            <p class="text-xs text-[#527064] mt-0.5">Penjual: {{ $sellerName }}</p>
        @endif
        <div class="mt-1">
            <x-price :amount="$price" />
        </div>
        <p class="text-xs text-[#527064] mt-0.5">Stok tersedia: <span data-item-stock>{{ $stock }}</span></p>
    </div>

    <div class="flex flex-col items-end gap-2">
        <x-quantity-control :item-id="$itemId" :quantity="$quantity" :max="max(1, (int) $stock)" />
        <button
            type="button"
            class="vm-btn vm-btn-danger !px-3 !py-1.5 text-xs"
            data-remove-cart-item="{{ $itemId }}"
        >
            Hapus
        </button>
    </div>
</article>