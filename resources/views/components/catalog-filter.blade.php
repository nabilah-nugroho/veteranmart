{{-- Kotak filter kategori, kondisi, dan urutan produk --}}
<div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        {{-- Filter Kategori --}}
        <div>
            <label for="filter-category" class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
            <select id="filter-category" data-filter-category class="w-full min-h-[44px] px-3 rounded-lg border border-gray-300 text-sm text-gray-700 bg-white focus:border-[#127A3E] focus:outline-none">
                <option value="">Semua Kategori</option>
            </select>
        </div>

        {{-- Filter Kondisi Barang --}}
        <div>
            <label for="filter-condition" class="block text-xs font-semibold text-gray-600 mb-1">Kondisi</label>
            <select id="filter-condition" data-filter-condition class="w-full min-h-[44px] px-3 rounded-lg border border-gray-300 text-sm text-gray-700 bg-white focus:border-[#127A3E] focus:outline-none">
                <option value="">Semua Kondisi</option>
                <option value="baru">Baru</option>
                <option value="bekas">Bekas</option>
            </select>
        </div>

        {{-- Urutan / Sorting Harga --}}
        <div>
            <label for="filter-sort" class="block text-xs font-semibold text-gray-600 mb-1">Urutkan</label>
            <select id="filter-sort" data-filter-sort class="w-full min-h-[44px] px-3 rounded-lg border border-gray-300 text-sm text-gray-700 bg-white focus:border-[#127A3E] focus:outline-none">
                <option value="latest">Terbaru</option>
                <option value="price_asc">Harga Termurah</option>
                <option value="price_desc">Harga Termahal</option>
            </select>
        </div>
    </div>
</div>