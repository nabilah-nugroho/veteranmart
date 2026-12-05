<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - VeteranMart</title>
    @vite(['resources/css/app.css','resources/css/features/catalog.css','resources/js/app.js', 'resources/js/features/product-detail.js'])
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">
    @auth
        <x-dashboard-navbar />
    @else
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg font-bold text-[#173029]">VeteranMart</a>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-medium text-[#173029] hover:underline">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#173029] px-4 py-2 text-sm font-medium text-white">Daftar</a>
                @endif
            </div>
        </header>
    @endauth

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
        {{-- Tombol kembali ke katalog --}}
        <div>
            <a href="/produk" class="inline-flex items-center gap-2 min-h-[44px] px-3 rounded-xl text-sm font-semibold text-gray-600 hover:text-[#127A3E] hover:bg-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Katalog
            </a>
        </div>

        {{-- Animasi loading saat mengambil detail produk --}}
        <div id="detail-loading">
            <x-catalog-loading />
        </div>

        {{-- Pesan jika produk tidak ditemukan (404) atau API error --}}
        <div id="detail-error" class="hidden bg-white rounded-xl border border-gray-200 p-10 text-center space-y-3">
            <p id="detail-error-title" class="text-lg font-bold text-gray-900">Produk tidak ditemukan</p>
            <p id="detail-error-message" class="text-sm text-gray-500">Produk yang kamu cari mungkin sudah dihapus atau alamat tidak valid.</p>
            <a href="/produk" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-[#127A3E] text-white text-sm font-semibold hover:opacity-95">
                Lihat Produk Lainnya
            </a>
        </div>

        {{-- Konten utama detail produk (1 kolom di mobile, 2 kolom di desktop) --}}
        <div id="detail-content" class="hidden grid grid-cols-1 lg:grid-cols-2 gap-6 bg-white p-4 sm:p-6 rounded-2xl border border-gray-200 shadow-sm">
            {{-- Kolom Kiri / Atas (Mobile): Galeri foto produk --}}
            <div class="space-y-3">
                <div class="aspect-square rounded-xl bg-gray-100 overflow-hidden border border-gray-200">
                    <img
                        id="detail-main-image"
                        src="https://placehold.co/600x600/e5e7eb/6b7280?text=Produk"
                        alt="Foto Utama Produk"
                        class="w-full h-full object-cover"
                    >
                </div>

                {{-- Daftar foto kecil (thumbnail) jika gambar lebih dari satu --}}
                <div id="detail-thumbnails" class="flex gap-2 overflow-x-auto pb-1"></div>
            </div>

            {{-- Kolom Kanan / Bawah (Mobile): Informasi detail produk --}}
            <div class="flex flex-col space-y-4">
                {{-- Kategori dan kondisi barang --}}
                <div class="flex items-center gap-2 text-xs font-semibold">
                    <span id="detail-category" class="px-2.5 py-1 rounded-md bg-green-50 text-[#127A3E]">
                        Kategori
                    </span>
                    <span id="detail-condition" class="px-2.5 py-1 rounded-md bg-gray-100 text-gray-700">
                        Baru
                    </span>
                </div>

                {{-- Judul produk --}}
                <h1 id="detail-title" class="text-xl sm:text-2xl font-bold text-gray-900">
                    Nama Produk
                </h1>

                {{-- Harga dan info stok --}}
                <div class="flex items-center justify-between border-y border-gray-100 py-3">
                    <div id="detail-price" class="text-2xl font-bold text-[#127A3E]">
                        Rp 0
                    </div>

                    <div id="detail-stock-badge" class="text-sm font-semibold text-gray-600">
                        Stok: <span id="detail-stock">0</span>
                    </div>
                </div>

                {{-- Deskripsi produk --}}
                <div>
                    <h2 class="text-sm font-semibold text-gray-800 mb-1">Deskripsi Produk</h2>
                    <p id="detail-description" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                        Deskripsi produk belum tersedia.
                    </p>
                </div>

                {{-- Kotak informasi penjual --}}
                <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500">Penjual</p>
                        <p id="detail-seller" class="text-sm font-bold text-gray-800">Nama Penjual</p>
                    </div>
                    <div class="flex items-center gap-1 text-sm font-semibold text-gray-700">
                        <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span id="detail-rating">0.0</span>
                    </div>
                </div>

                {{-- Tombol aksi utama & favorit --}}
                <div class="pt-2 flex items-center gap-3 mt-auto">
                  @auth
                        <button
                            type="button"
                            id="detail-action-btn"
                            disabled
                            aria-disabled="true"
                            title="Fitur chat belum tersedia"
                            class="flex-1 min-h-[44px] px-5 rounded-xl bg-[#127A3E] text-white text-sm font-semibold hover:opacity-95 disabled:bg-gray-300 disabled:text-gray-600 disabled:cursor-not-allowed transition"
                        >
                            Hubungi Penjual
                        </button>
                    @else
                        <a
                            href="{{ route('login') }}"
                            id="detail-action-btn"
                            class="flex-1 min-h-[44px] px-5 rounded-xl bg-[#127A3E] text-white text-sm font-semibold hover:opacity-95 inline-flex items-center justify-center transition"
                        >
                            Hubungi Penjual
                        </a>
                    @endauth

                    <button
                        type="button"
                        id="detail-favorite-btn"
                        disabled
                        title="Fitur favorit belum tersedia"
                        aria-label="Simpan ke favorit"
                        class="min-w-[44px] min-h-[44px] rounded-xl border border-gray-300 bg-gray text-gray-600 cursor-not-allowed opacity-70 flex items-center justify-center"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>