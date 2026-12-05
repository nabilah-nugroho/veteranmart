<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - VeteranMart</title>
    @vite(['resources/css/app.css', 'resources/css/features/catalog.css', 'resources/js/app.js', 'resources/js/features/catalog.js'])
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
        {{-- Judul dan kotak pencarian --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Katalog Produk</h1>
                <p class="text-sm text-gray-500">Temukan berbagai kebutuhan kampus dari sesama mahasiswa.</p>
            </div>

            <div class="w-full md:w-96 relative">
                <input
                    type="search"
                    id="catalog-search"
                    data-search-input
                    placeholder="Cari nama produk..."
                    class="w-full min-h-[44px] pl-10 pr-4 rounded-xl border border-gray-300 bg-white text-sm focus:border-[#127A3E] focus:outline-none"
                >
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        {{-- Filter kategori, kondisi, dan urutan harga --}}
        <x-catalog-filter />

        {{-- Pesan error kalau gagal memuat data --}}
        <div id="catalog-error" data-error-alert class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            Gagal memuat daftar produk. Silakan muat ulang halaman beberapa saat lagi.
        </div>

        {{-- Animasi loading saat mengambil data --}}
        <div id="catalog-loading">
            <x-catalog-loading />
        </div>

        {{-- Tampilan Kalau produk kosong --}}
        <div id="catalog-empty" class="hidden bg-white rounded-xl border border-gray-200 p-10 text-center">
            <p class="text-base font-semibold text-gray-800 mb-1">Produk tidak ditemukan</p>
            <p class="text-sm text-gray-500">Coba ubah kata kunci pencarian atau pilih filter lainnya.</p>
        </div>

        {{-- Template kartu produk diisi otomatis oleh JS --}}
        <template id="catalog-card-template">
            <x-catalog-product-card />
        </template>

        {{-- Grid daftar produk (1 kolom mobile, 2 kolom tablet, 4 kolom desktop) --}}
        <section
            id="catalog-grid"
            data-product-grid
            class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"
        ></section>

        {{-- Tombol pindah halaman (Pagination) --}}
        <nav
            id="catalog-pagination"
            data-pagination
            aria-label="Navigasi halaman"
            class="hidden flex items-center justify-center gap-3 pt-4"
        >
            <button
                type="button"
                id="btn-prev-page"
                class="min-h-[44px] px-4 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Sebelumnya
            </button>

            <span id="pagination-info" class="text-sm text-gray-600 font-medium">
                Halaman 1 dari 1
            </span>

            <button
                type="button"
                id="btn-next-page"
                class="min-h-[44px] px-4 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Berikutnya
            </button>
        </nav>
    </main>
</body>
</html>