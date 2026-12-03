{{-- Kotak kartu dan foto produk --}}
@props(['product' => null])

<article class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
    <div class="relative aspect-square bg-gray-100 overflow-hidden">
        <a href="/produk/{{ $product['id'] ?? '' }}" data-card-link class="block w-full h-full">
            <img
                src="{{ $product['image_url'] ?? 'https://placehold.co/400x400/e5e7eb/6b7280?text=Produk' }}"
                alt="{{ $product['name'] ?? 'Foto Produk' }}"
                data-card-image
                class="w-full h-full object-cover hover:scale-105 transition duration-300"
            >
        </a>

        <span data-card-condition class="absolute top-2 left-2 px-2.5 py-1 text-xs font-semibold rounded-md bg-white/90 text-gray-800 shadow-sm">
            {{ $product['condition'] ?? 'Baru' }}
        </span>

        {{-- Tombol simpan favorit --}}
        <button
            type="button"
            data-favorite-btn
            data-product-id="{{ $product['id'] ?? '' }}"
            aria-label="Simpan ke favorit"
            class="absolute top-2 right-2 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-gray-500 hover:text-red-500 flex items-center justify-center shadow-sm transition"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>
    </div>
    {{-- Informasi judul dan harga produk --}}
    <div class="p-3.5 flex flex-col flex-1">
        <a href="/produk/{{ $product['id'] ?? '' }}" data-card-title class="text-sm font-semibold text-gray-800 hover:text-[#127A3E] line-clamp-2 mb-1.5">
            {{ $product['name'] ?? 'Nama Produk' }}
        </a>

        <div data-card-price>
            <x-catalog-price :amount="$product['price'] ?? 0" size="md" />
        </div>
    </div>
</article>

