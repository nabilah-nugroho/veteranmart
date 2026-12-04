@props([
    'productId',
    'isFavorite' => false,
])

<button
    type="button"
    data-favorite-btn
    data-product-id="{{ $productId }}"
    data-favorited="{{ $isFavorite ? '1' : '0' }}"
    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
    {{ $attributes->merge(['class' => 'vm-btn vm-btn-secondary']) }}
>
    <span data-favorite-label>{{ $isFavorite ? 'Hapus Favorit' : 'Tambah Favorit' }}</span>
</button>