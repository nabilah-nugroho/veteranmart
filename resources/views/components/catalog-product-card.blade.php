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
            disabled
            aria-disabled="true"
            data-favorite-btn
            data-product-id="{{ $product['id'] ?? '' }}"
            aria-label="Simpan ke favorit"
            class="absolute top-2 right-2 w-11 h-11 rounded-full bg-white/80 text-gray-400 opacity-60 cursor-not-allowed flex items-center justify-center shadow-sm"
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
        
        {{-- Bintang rating dan nama penjual --}}
        <div class="mt-auto pt-2.5 flex items-center justify-between text-xs text-gray-500 border-t border-gray-100">
            <div class="flex items-center gap-1">
                <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span data-card-rating class="font-semibold text-gray-700">{{ $product['rating'] ?? '0.0' }}</span>
            </div>

            <span data-card-seller class="truncate max-w-[110px]">
                {{ $product['seller_name'] ?? 'Penjual' }}
            </span>
        </div>
    </div>
</article>

