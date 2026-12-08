function escapeHtml(value) {
    return String(value).replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
}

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
async function initProductList(page = 1) {
    const grid = document.getElementById('my-products-grid');
    if (!grid) return;

    const loading = document.getElementById('products-loading');
    const empty = document.getElementById('products-empty');
    let pendingDeleteId = null;

    try {
        loading?.classList.remove('hidden');
        const response = await apiFetch('/api/my-products?page=' + page);
        const products = response.data || response;
        loading?.classList.add('hidden');

        grid.replaceChildren();
        empty?.classList.toggle('hidden', products.length > 0);
        const pager = document.getElementById('seller-pagination');
        pager.replaceChildren();
        for (const [label, target] of [['Sebelumnya', page - 1], ['Berikutnya', page + 1]]) {
            if (target < 1 || target > response.meta.last_page) continue;
            const button = document.createElement('button');
            button.textContent = label;
            button.className = 'btn btn-secondary';
            button.onclick = () => initProductList(target);
            pager.append(button);
        }
        if (!products.length) {
            empty?.classList.remove('hidden');
            return;
        }

        grid.innerHTML = products.map(p => `
            <article class="product-card">
                <img src="${escapeHtml((p.images?.find(img => img.is_primary) || p.images?.[0])?.url || '/assets/no%20image.png')}" alt="${escapeHtml(p.title)}">
                <div class="product-card-body">
                    <h3>${escapeHtml(p.title)}</h3>
                    <p>Rp ${Number(p.price).toLocaleString('id-ID')} • Stok: ${p.stock}</p>
                    <div class="card-actions">
                        <a href="/seller/products/${p.id}/edit" class="btn btn-secondary">Edit</a>
                        <button type="button" class="btn btn-danger btn-delete-product" data-id="${p.id}">Hapus</button>
                    </div>
                </div>
            </article>
        `).join('');

        grid.onclick = (e) => {
            const btn = e.target.closest('.btn-delete-product');
            if (!btn) return;
            pendingDeleteId = btn.dataset.id;
            document.getElementById('delete-product-modal')?.classList.remove('tx-hidden');
        };

        document.querySelector('#delete-product-modal [data-confirm]').onclick = async (event) => {
            if (!pendingDeleteId) return;
            const confirm = event.currentTarget;
            confirm.disabled = true;
            try {
                await apiFetch(`/api/products/${pendingDeleteId}`, { method: 'DELETE' });
                document.getElementById('delete-product-modal')?.classList.add('tx-hidden');
                showAlert('Produk berhasil dihapus.');
                initProductList();
            } catch (err) {
                showAlert(err.data?.message || 'Gagal menghapus produk.', 'error');
            } finally {
                confirm.disabled = false;
            }
        };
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
        const res = await apiFetch(`/seller/products/${productId}/images`);
        renderPreviews(res.data || []);
    }

    function renderPreviews(images) {
        previewGrid.innerHTML = images.map(img => `
            <div class="preview-card">
                <img src="${escapeHtml(img.url)}" alt="Preview Gambar">
                <div class="preview-actions">
                    ${img.is_primary 
                        ? '<span class="badge-primary">Gambar Utama</span>' 
                        : `<button type="button" class="btn btn-sm btn-set-primary" data-id="${img.id}">Jadikan Utama</button>`
                    }
                    ${img.download_url 
                        ? `<a href="${escapeHtml(img.download_url)}" download class="btn btn-sm btn-secondary">Unduh Foto</a>` 
                        : ''
                    }
                    <button type="button" class="btn btn-sm btn-danger btn-delete-img" data-id="${img.id}">Hapus</button>
                </div>
            </div>
        `).join('');
    }

    if (productId) {
        try {
            await loadServerImages();
        } catch {
            showAlert('Gagal memuat gambar.', 'error');
        }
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
                await apiFetch(`/seller/products/${productId}/images`, { method: 'POST', body: fd });
                showAlert('Gambar berhasil diunggah.');
                await loadServerImages();
            } catch (err) {
                showAlert(err.data?.message || 'Gagal mengunggah gambar.', 'error');
            }
        } else {
            stagedFiles = [...stagedFiles, ...files];
            previewGrid.innerHTML = stagedFiles.map((file, idx) => `
                <div class="preview-card">
                    <img src="${URL.createObjectURL(file)}" alt="Preview gambar">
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
            primaryBtn.disabled = true;
            try {
                await apiFetch(`/seller/products/${productId}/images/${primaryBtn.dataset.id}/primary`, { method: 'PATCH' });
                showAlert('Gambar utama diperbarui.');
                await loadServerImages();
            } catch (err) {
                showAlert(err.data?.message || 'Gagal mengubah gambar utama.', 'error');
            } finally {
                primaryBtn.disabled = false;
            }
        }

        const deleteBtn = e.target.closest('.btn-delete-img');
        if (deleteBtn) {
            pendingDeleteImageId = deleteBtn.dataset.id;
            document.getElementById('delete-image-modal')?.classList.remove('tx-hidden');
        }
    });

    document.querySelector('#delete-image-modal [data-confirm]')?.addEventListener('click', async () => {
        if (!pendingDeleteImageId) return;
        const confirm = document.querySelector('#delete-image-modal [data-confirm]');
        confirm.disabled = true;
        try {
            await apiFetch(`/seller/products/${productId}/images/${pendingDeleteImageId}`, { method: 'DELETE' });
            document.getElementById('delete-image-modal')?.classList.add('tx-hidden');
            showAlert('Gambar berhasil dihapus.');
            await loadServerImages();
        } catch (err) {
            showAlert(err.data?.message || 'Gagal menghapus gambar.', 'error');
        } finally {
            confirm.disabled = false;
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const save = form.querySelector('[type="submit"]');
        if (save.disabled) return;
        save.disabled = true;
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
                const data = new FormData(form);
                data.delete('images[]');
                stagedFiles.forEach(file => data.append('images[]', file));
                await apiFetch('/api/products', { method: 'POST', body: data });
                window.location.href = '/seller/products';
            }
        } catch (err) {
            showAlert(err.data?.message || 'Periksa kembali isian form.', 'error');
        } finally {
            save.disabled = false;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.addEventListener('click', event => {
        const close = event.target.closest('[data-modal-close]');
        if (close) document.getElementById(close.dataset.modalClose)?.classList.add('tx-hidden');
    });
    initProductList();
    initProductForm().catch(() => showAlert('Gagal memuat gambar.', 'error'));
});