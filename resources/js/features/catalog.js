document.addEventListener('DOMContentLoaded', () => {
    const gridEl = document.getElementById('catalog-grid');
    if (!gridEl) return;

    // Elemen tampilan halaman
    const loadingEl = document.getElementById('catalog-loading');
    const emptyEl = document.getElementById('catalog-empty');
    const errorEl = document.getElementById('catalog-error');
    const paginationEl = document.getElementById('catalog-pagination');

    // Elemen input pencarian & filter
    const searchInput = document.querySelector('[data-search-input]');
    const categorySelect = document.querySelector('[data-filter-category]');
    const conditionSelect = document.querySelector('[data-filter-condition]');
    const sortSelect = document.querySelector('[data-filter-sort]');
    const resetBtn = document.querySelector('[data-reset-filter]');

    // Gambar contoh berdasarkan kata kunci produk
    const KEYWORD_IMAGES = [
        { keywords: ['laptop', 'notebook', 'macbook'], image: '/images/products/produk-1.jpg' },
        { keywords: ['kemeja', 'baju', 'kaos', 'jaket', 'almamater'], image: '/images/products/produk-2.jpg' },
        { keywords: ['kalkulator'], image: '/images/products/produk-3.jpg' },
        { keywords: ['buku', 'modul', 'novel', 'komik'], image: '/images/products/produk-4.jpg' },
    ];

    const DEFAULT_PLACEHOLDER = 'https://placehold.co/400x400/e5e7eb/6b7280?text=Produk';

   // Amankan teks biar ga terbaca sebagai kode/tag HTML
    function escapeHtml(value) {
        const amp = '&' + 'amp;';
        const lt = '&' + 'lt;';
        const gt = '&' + 'gt;';
        const quot = '&' + 'quot;';
        const apos = '&' + '#39;';

        return String(value ?? '')
            .replace(/&/g, amp)
            .replace(/</g, lt)
            .replace(/>/g, gt)
            .replace(/"/g, quot)
            .replace(/'/g, apos);
    }

    // Pastikan URL gambar aman (hanya izinkan http, https, atau path relatif '/')
    function sanitizeImageUrl(url) {
        const raw = String(url ?? '').trim();
        if (!raw) return DEFAULT_PLACEHOLDER;

        if (raw.startsWith('/')) {
            return raw;
        }

        try {
            const parsed = new URL(raw, window.location.origin);
            if (parsed.protocol === 'https:' || parsed.protocol === 'http:') {
                return parsed.href;
            }
        } catch (_) {
            // Jika format URL tidak valid, pakai gambar cadangan
        }

        return DEFAULT_PLACEHOLDER;
    }

    function getProductImage(item) {
        // 1. Foto dari database
        if (Array.isArray(item.images) && item.images.length > 0) {
            const selectedImg = item.images.find((img) => img && img.is_primary === true) || item.images[0];
            return sanitizeImageUrl(selectedImg?.url || selectedImg?.image_url || selectedImg);
        }
        if (item.image_url) return sanitizeImageUrl(item.image_url);
        if (item.thumbnail) return sanitizeImageUrl(item.thumbnail);

        // 2. Cocokkan kata kunci
        const nama = (item.name || item.title || '').toLowerCase();
        const matched = KEYWORD_IMAGES.find((entry) =>
            entry.keywords.some((kw) => nama.includes(kw))
        );

        // 3. Gambar abu-abu default
        return matched ? sanitizeImageUrl(matched.image) : DEFAULT_PLACEHOLDER;
    }

    // Status filter aktif
    const state = {
        search: '',
        category_id: '',
        condition: '',
        sort: 'latest',
        page: 1,
        per_page: 12,
    };

    let searchTimer = null;

    // Format angka ke Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    // Ambil daftar kategori untuk dropdown
    async function loadCategories() {
        if (!categorySelect) return;
        try {
            const res = await fetch('/api/categories');
            if (!res.ok) return;

            const json = await res.json();
            const categories = json.data || json || [];

            categories.forEach((cat) => {
                const option = document.createElement('option');
                option.value = cat.id;
                option.textContent = cat.name;
                categorySelect.appendChild(option);
            });
        } catch (err) {
            console.error('Gagal memuat kategori:', err);
        }
    }

    // Ambil daftar produk dari API sesuai filter
    async function loadProducts() {
        showState('loading');

        const params = new URLSearchParams();
        if (state.search) params.append('search', state.search);
        if (state.category_id) params.append('category_id', state.category_id);
        if (state.condition) params.append('condition', state.condition);
        if (state.sort) params.append('sort', state.sort);
        params.append('page', state.page);
        params.append('per_page', state.per_page);

        try {
            const res = await fetch(`/api/products?${params.toString()}`);
            if (!res.ok) throw new Error('Gagal mengambil data produk');

            const json = await res.json();
            const products = json.data || [];
            const meta = json.meta || json;

            if (products.length === 0) {
                showState('empty');
                return;
            }
            renderProducts(products);
            renderPagination(meta);
            showState('grid');
        } catch (err) {
            console.error(err);
            showState('error');
        }
    }
    // Atur tampilan aktif (loading / empty / error / grid)
    function showState(mode) {
        loadingEl?.classList.toggle('hidden', mode !== 'loading');
        emptyEl?.classList.toggle('hidden', mode !== 'empty');
        errorEl?.classList.toggle('hidden', mode !== 'error');
        gridEl?.classList.toggle('hidden', mode !== 'grid');
        paginationEl?.classList.toggle('hidden', mode !== 'grid');
    }

   // Cetak kartu produk ke dalam grid
    function renderProducts(products) {
        gridEl.innerHTML = products.map((item) => {
            const image = sanitizeImageUrl(getProductImage(item));
            const productName = item.name || item.title || 'Nama Produk';
            const seller = item.seller?.name || item.user?.name || 'Penjual VeteranMart';
            const rating = Number(item.rating || 0).toFixed(1);
            const isOutOfStock = Number(item.stock ?? 1) === 0;
            const safeId = encodeURIComponent(String(item.id ?? ''));

            return `
                <a href="/produk/${safeId}" class="group bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative aspect-square bg-gray-100 overflow-hidden">
                        <img src="${escapeHtml(image)}" alt="${escapeHtml(productName)}" data-fallback-img class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        ${isOutOfStock ? '<span class="absolute top-2 left-2 px-2 py-1 rounded-md bg-gray-900/80 text-white text-xs font-semibold">Tidak Tersedia</span>' : ''}
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between space-y-2">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800 line-clamp-2 group-hover:text-[#127A3E] transition">
                                ${escapeHtml(productName)}
                            </h3>
                            <p class="mt-1 text-base font-bold text-[#127A3E]">
                                ${escapeHtml(formatRupiah(item.price))}
                            </p>
                        </div>
                        <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                            <span class="truncate max-w-[70%]">${escapeHtml(seller)}</span>
                            <span class="flex items-center gap-1 font-semibold text-gray-700">★ ${escapeHtml(rating)}</span>
                        </div>
                    </div>
                </a>
            `;
        }).join('');

        gridEl.querySelectorAll('img[data-fallback-img]').forEach((img) => {
            img.addEventListener('error', () => {
                if (img.src !== DEFAULT_PLACEHOLDER) {
                    img.src = DEFAULT_PLACEHOLDER;
                }
            }, { once: true });
        });
    }

    // Buat tombol pindah halaman (pagination)
    function renderPagination(meta) {
        if (!paginationEl) return;
        const currentPage = Number(meta.current_page || state.page);
        const lastPage = Number(meta.last_page || 1);

        if (lastPage <= 1) {
            paginationEl.innerHTML = '';
            return;
        }

        paginationEl.innerHTML = `
            <button type="button" data-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''}
                class="min-h-[44px] px-4 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed">
                Sebelumnya
            </button>
            <span class="text-sm font-medium text-gray-600">
                Halaman ${currentPage} dari ${lastPage}
            </span>
            <button type="button" data-page="${currentPage + 1}" ${currentPage >= lastPage ? 'disabled' : ''}
                class="min-h-[44px] px-4 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed">
                Berikutnya
            </button>
        `;

        paginationEl.querySelectorAll('button[data-page]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetPage = Number(btn.dataset.page);
                if (targetPage >= 1 && targetPage <= lastPage) {
                    state.page = targetPage;
                    loadProducts();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });
    }

    // Event input pencarian (jeda 400ms agar tidak spam API)
    searchInput?.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.search = e.target.value.trim();
            state.page = 1;
            loadProducts();
        }, 400);
    });

    // Event perubahan filter & urutan
    categorySelect?.addEventListener('change', (e) => {
        state.category_id = e.target.value;
        state.page = 1;
        loadProducts();
    });

    conditionSelect?.addEventListener('change', (e) => {
        state.condition = e.target.value;
        state.page = 1;
        loadProducts();
    });

    sortSelect?.addEventListener('change', (e) => {
        state.sort = e.target.value;
        state.page = 1;
        loadProducts();
    });

    // Reset semua filter
    resetBtn?.addEventListener('click', () => {
        state.search = '';
        state.category_id = '';
        state.condition = '';
        state.sort = 'latest';
        state.page = 1;

        if (searchInput) searchInput.value = '';
        if (categorySelect) categorySelect.value = '';
        if (conditionSelect) conditionSelect.value = '';
        if (sortSelect) sortSelect.value = 'latest';

        loadProducts();
    });

    // Jalankan pertama kali saat halaman dibuka
    loadCategories();
    loadProducts();
});