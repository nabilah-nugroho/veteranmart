document.addEventListener('DOMContentLoaded', () => {
    const contentEl = document.getElementById('detail-content');
    if (!contentEl) return;

    // status halaman
    const loadingEl = document.getElementById('detail-loading');
    const errorEl = document.getElementById('detail-error');
    const errorTitleEl = document.getElementById('detail-error-title');
    const errorMsgEl = document.getElementById('detail-error-message');

    // galeri & informasi produk
    const mainImageEl = document.getElementById('detail-main-image');
    const thumbnailsEl = document.getElementById('detail-thumbnails');
    const categoryEl = document.getElementById('detail-category');
    const conditionEl = document.getElementById('detail-condition');
    const titleEl = document.getElementById('detail-title');
    const priceEl = document.getElementById('detail-price');
    const stockBadgeEl = document.getElementById('detail-stock-badge');
    const descEl = document.getElementById('detail-description');
    const sellerEl = document.getElementById('detail-seller');
    const ratingEl = document.getElementById('detail-rating');
    const cartButton = document.getElementById('detail-cart');

    // Ambil ID produk dari bagian akhir URL (misal: /produk/12)
    const pathParts = window.location.pathname.split('/').filter(Boolean);
    const productId = pathParts[pathParts.length - 1];

    // Gambar cadangan berdasarkan kata kunci produk
    const KEYWORD_IMAGES = [
        { keywords: ['laptop', 'notebook', 'macbook'], image: '/images/products/produk-1.jpg' },
        { keywords: ['kemeja', 'baju', 'kaos', 'jaket', 'almamater'], image: '/images/products/produk-2.jpg' },
        { keywords: ['kalkulator'], image: '/images/products/produk-3.jpg' },
        { keywords: ['buku', 'modul', 'novel', 'komik'], image: '/images/products/produk-4.jpg' },
    ];

    const DEFAULT_PLACEHOLDER = 'https://placehold.co/600x600/e5e7eb/6b7280?text=Produk';

    function getFallbackImage(product) {
        const nama = (product.name || product.title || '').toLowerCase();
        const matched = KEYWORD_IMAGES.find((entry) =>
            entry.keywords.some((kw) => nama.includes(kw))
        );
        return matched ? matched.image : DEFAULT_PLACEHOLDER;
    }

    // Format angka ke Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    // Atur tampilan aktif (loading / error / content)
    function showState(mode) {
        loadingEl?.classList.toggle('hidden', mode !== 'loading');
        errorEl?.classList.toggle('hidden', mode !== 'error');
        contentEl?.classList.toggle('hidden', mode !== 'content');
    }

    // Tampilkan pesan error (404 atau API gagal)
    function showError(title, message) {
        if (errorTitleEl) errorTitleEl.textContent = title;
        if (errorMsgEl) errorMsgEl.textContent = message;
        showState('error');
    }

    // Ambil detail produk dari API
    async function loadProductDetail() {
        if (!productId) {
            showError('Produk tidak ditemukan', 'Alamat produk tidak valid.');
            return;
        }

        showState('loading');

        try {
            const res = await fetch(`/api/products/${productId}`);

            if (res.status === 404) {
                showError('Produk tidak ditemukan', 'Produk yang kamu cari mungkin sudah dihapus atau tidak tersedia.');
                return;
            }

            if (!res.ok) {
                throw new Error('Gagal memuat detail produk');
            }

            const json = await res.json();
            const product = json.data || json;

            renderProduct(product);
            showState('content');
        } catch (err) {
            console.error(err);
            showError('Terjadi kesalahan', 'Gagal terhubung ke server. Silakan coba beberapa saat lagi.');
        }
    }

    // Isi data produk ke elemen HTML
    function renderProduct(product) {
        const namaProduk = product.name || product.title || 'Nama Produk';
        const stok = Number(product.stock ?? 0);
        const kondisi = String(product.condition || '').toLowerCase();

        document.title = `${namaProduk} - VeteranMart`;
        if (titleEl) titleEl.textContent = namaProduk;
        if (categoryEl) categoryEl.textContent = product.category?.name || product.category_name || 'Umum';
        if (conditionEl) {
            if (kondisi === 'bekas' || kondisi === 'used') {
                conditionEl.textContent = 'Bekas';
            } else {
                conditionEl.textContent = 'Baru';
            }
        }
        if (priceEl) priceEl.textContent = formatRupiah(product.price);
        if (descEl) descEl.textContent = product.description || 'Deskripsi produk belum tersedia.';
        if (sellerEl) sellerEl.textContent = product.seller?.name || product.user?.name || 'Penjual VeteranMart';
        if (ratingEl) ratingEl.textContent = Number(product.rating || 0).toFixed(1);

        // Cek status stok (jika 0 tampilkan "Tidak Tersedia")
        if (stok <= 0) {
            if (stockBadgeEl) {
                stockBadgeEl.innerHTML = '<span class="px-2.5 py-1 rounded-md bg-red-50 text-red-600 font-semibold">Tidak Tersedia</span>';
            }
        } else {
            if (stockBadgeEl) {
                stockBadgeEl.innerHTML = `Stok: <span class="font-bold text-gray-800">${stok}</span>`;
            }
        }
        if (cartButton) {
            const ownProduct = Number(cartButton.dataset.user) === Number(product.seller_id);
            cartButton.hidden = ownProduct;
            document.getElementById('detail-chat').hidden = ownProduct;
            cartButton.disabled = stok <= 0 || ownProduct;
            cartButton.onclick = async () => {
                const feedback = document.getElementById('detail-feedback');
                cartButton.disabled = true;
                try {
                    const response = await fetch('/api/cart/items', {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json', 'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ product_id: product.id, quantity: 1 }),
                    });
                    if (!response.ok) throw new Error((await response.json()).message);
                    feedback.textContent = 'Produk ditambahkan ke keranjang.';
                } catch (error) {
                    feedback.textContent = error.message || 'Gagal menambahkan produk.';
                } finally {
                    cartButton.disabled = false;
                }
            };
        }
        // Atur galeri foto utama & thumbnail
        const fallbackImg = getFallbackImage(product);
        const defaultUrl = product.image_url || product.thumbnail || fallbackImg;

        const images = (Array.isArray(product.images) ? product.images : [])
            .map((img) => (typeof img === 'string'
                ? { url: img, is_primary: false }
                : { url: img?.url || img?.image_url || '', is_primary: img?.is_primary === true }))
            .filter((img) => Boolean(img.url));

        if (images.length === 0) {
            images.push({ url: defaultUrl, is_primary: true });
        }

        // Prioritaskan gambar dengan is_primary === true, lalu fallback ke gambar pertama
        const primaryIndex = images.findIndex((img) => img.is_primary === true);
        const activeIndex = primaryIndex !== -1 ? primaryIndex : 0;

        if (mainImageEl) {
            mainImageEl.onerror = () => {
                mainImageEl.onerror = null;
                mainImageEl.src = DEFAULT_PLACEHOLDER;
            };
            mainImageEl.src = images[activeIndex].url;
            mainImageEl.alt = namaProduk;
        }

        if (thumbnailsEl) {
            if (images.length <= 1) {
                thumbnailsEl.innerHTML = '';
            } else {
                thumbnailsEl.innerHTML = images.map((item, idx) => `
                    <button type="button" data-thumb-url="${item.url}"
                        class="w-16 h-16 min-w-[44px] min-h-[44px] rounded-lg overflow-hidden border-2 ${idx === activeIndex ? 'border-[#127A3E]' : 'border-transparent'} hover:border-[#127A3E] transition shrink-0">
                        <img src="${item.url}" alt="Thumbnail ${idx + 1}" class="w-full h-full object-cover">
                    </button>
                `).join('');

                thumbnailsEl.querySelectorAll('button[data-thumb-url]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        if (mainImageEl) mainImageEl.src = btn.dataset.thumbUrl;
                        thumbnailsEl.querySelectorAll('button').forEach((b) => b.classList.replace('border-[#127A3E]', 'border-transparent'));
                        btn.classList.replace('border-transparent', 'border-[#127A3E]');
                    });
                });
            }
        }
    }

    loadProductDetail();
});