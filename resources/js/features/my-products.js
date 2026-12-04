const ALLOWED_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
const MAX_SIZE_BYTES = 2 * 1024 * 1024; // 2MB

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

async function apiFetch(url, options = {}) {
    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        ...(options.headers || {}),
    };

    if (!(options.body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
    }

    const res = await fetch(url, { credentials: 'same-origin', ...options, headers });
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
        throw { status: res.status, data };
    }
    return data;
}

function showAlert(message, type = 'success') {
    const alertEl = document.getElementById('feedback-alert');
    if (!alertEl) return;
    alertEl.textContent = message;
    alertEl.className = `alert alert-${type}`;
}

function validateImageFiles(files) {
    for (const file of files) {
        if (!ALLOWED_TYPES.includes(file.type)) {
            return `Format "${file.name}" tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.`;
        }
        if (file.size > MAX_SIZE_BYTES) {
            return `Ukuran "${file.name}" melebihi batas 2 MB.`;
        }
    }
    return null;
}

// 1. Halaman Daftar Produk (my-index)
async function initProductList() {
    const grid = document.getElementById('my-products-grid');
    if (!grid) return;

    const loading = document.getElementById('products-loading');
    const empty = document.getElementById('products-empty');
    let pendingDeleteId = null;

    try {
        loading?.classList.remove('hidden');
        const response = await apiFetch('/api/my-products');
        const products = response.data || response;
        loading?.classList.add('hidden');

        if (!products.length) {
            empty?.classList.remove('hidden');
            return;
        }

        grid.innerHTML = products.map(p => `
            <article class="product-card">
                <img src="${p.primary_image_url || '/images/placeholder.png'}" alt="${p.title}">
                <div class="product-card-body">
                    <h3>${p.title}</h3>
                    <p>Rp ${Number(p.price).toLocaleString('id-ID')} • Stok: ${p.stock}</p>
                    <div class="card-actions">
                        <a href="/seller/products/${p.id}/edit" class="btn btn-secondary">Edit</a>
                        <button type="button" class="btn btn-danger btn-delete-product" data-id="${p.id}">Hapus</button>
                    </div>
                </div>
            </article>
        `).join('');

        grid.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-delete-product');
            if (!btn) return;
            pendingDeleteId = btn.dataset.id;
            document.getElementById('delete-product-modal')?.classList.remove('hidden');
        });

        document.querySelector('#delete-product-modal [data-confirm]')?.addEventListener('click', async () => {
            if (!pendingDeleteId) return;
            try {
                await apiFetch(`/api/products/${pendingDeleteId}`, { method: 'DELETE' });
                document.getElementById('delete-product-modal')?.classList.add('hidden');
                showAlert('Produk berhasil dihapus.');
                initProductList();
            } catch (err) {
                showAlert(err.data?.message || 'Gagal menghapus produk.', 'error');
            }
        });
    } catch (err) {
        loading?.classList.add('hidden');
        showAlert('Gagal memuat daftar produk.', 'error');
    }
}

// 2. Form Create & Edit Produk + Pengelolaan Gambar
async function initProductForm() {
    const form = document.getElementById('product-form');
    if (!form) return;

    const productId = form.dataset.productId;
    const imageInput = document.getElementById('image-input');
    const previewGrid = document.getElementById('image-preview-grid');
    const errorEl = document.getElementById('image-upload-error');
    let stagedFiles = [];
    let pendingDeleteImageId = null;

    async function loadServerImages() {
        if (!productId) return;
        const res = await apiFetch(`/api/products/${productId}/images`);
        renderPreviews(res.data || []);
    }

    function renderPreviews(images) {
        previewGrid.innerHTML = images.map(img => `
            <div class="preview-card">
                <img src="${img.url}" alt="Preview Gambar">
                <div class="preview-actions">
                    ${img.is_primary 
                        ? '<span class="badge-primary">Gambar Utama</span>' 
                        : `<button type="button" class="btn btn-sm btn-set-primary" data-id="${img.id}">Jadikan Utama</button>`
                    }
                    <button type="button" class="btn btn-sm btn-danger btn-delete-img" data-id="${img.id}">Hapus</button>
                </div>
            </div>
        `).join('');
    }

    if (productId) {
        await loadServerImages();
    }

    imageInput?.addEventListener('change', async (e) => {
        const files = Array.from(e.target.files);
        const validationMsg = validateImageFiles(files);
        if (validationMsg) {
            if (errorEl) errorEl.textContent = validationMsg;
            imageInput.value = '';
            return;
        }
        if (errorEl) errorEl.textContent = '';

        if (productId) {
            const fd = new FormData();
            files.forEach(f => fd.append('images[]', f));
            try {
                await apiFetch(`/api/products/${productId}/images`, { method: 'POST', body: fd });
                showAlert('Gambar berhasil diunggah.');
                await loadServerImages();
            } catch (err) {
                showAlert(err.data?.message || 'Gagal mengunggah gambar.', 'error');
            }
        } else {
            stagedFiles = [...stagedFiles, ...files];
            previewGrid.innerHTML = stagedFiles.map((file, idx) => `
                <div class="preview-card">
                    <img src="${URL.createObjectURL(file)}" alt="${file.name}">
                    <div class="preview-actions">
                        ${idx === 0 ? '<span class="badge-primary">Gambar Utama</span>' : ''}
                    </div>
                </div>
            `).join('');
        }
    });

    previewGrid?.addEventListener('click', async (e) => {
        const primaryBtn = e.target.closest('.btn-set-primary');
        if (primaryBtn) {
            await apiFetch(`/api/product-images/${primaryBtn.dataset.id}/primary`, { method: 'PATCH' });
            showAlert('Gambar utama diperbarui.');
            await loadServerImages();
        }

        const deleteBtn = e.target.closest('.btn-delete-img');
        if (deleteBtn) {
            pendingDeleteImageId = deleteBtn.dataset.id;
            document.getElementById('delete-image-modal')?.classList.remove('hidden');
        }
    });

    document.querySelector('#delete-image-modal [data-confirm]')?.addEventListener('click', async () => {
        if (!pendingDeleteImageId) return;
        await apiFetch(`/api/product-images/${pendingDeleteImageId}`, { method: 'DELETE' });
        document.getElementById('delete-image-modal')?.classList.add('hidden');
        showAlert('Gambar berhasil dihapus.');
        await loadServerImages();
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = Object.fromEntries(new FormData(form).entries());
        delete payload['images[]'];

        try {
            if (productId) {
                await apiFetch(`/api/products/${productId}`, {
                    method: 'PATCH',
                    body: JSON.stringify(payload),
                });
                showAlert('Perubahan produk berhasil disimpan.');
            } else {
                const created = await apiFetch('/api/products', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
                const newId = created.data?.id || created.id;

                if (stagedFiles.length && newId) {
                    const fd = new FormData();
                    stagedFiles.forEach(f => fd.append('images[]', f));
                    await apiFetch(`/api/products/${newId}/images`, { method: 'POST', body: fd });
                }
                window.location.href = '/seller/products';
            }
        } catch (err) {
            showAlert(err.data?.message || 'Periksa kembali isian form.', 'error');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initProductList();
    initProductForm();
});