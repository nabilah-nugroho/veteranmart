<x-admin.layout title="Produk" subtitle="Kelola produk marketplace kampus.">
    <x-admin.table :headers="['Produk', 'Penjual', 'Status', 'Aksi']" tbodyId="products-tbody" caption="Data produk marketplace">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="product-search" type="text" placeholder="Cari produk atau penjual..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="product-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="available">Aktif</option>
                    <option value="sold">Stok habis</option>
                    <option value="archived">Disembunyikan</option>
                </select>
            </div>
            <span id="products-count-info" class="text-xs text-gray-400">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar produk...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span id="products-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="products-prev" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="products-next" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
    </x-admin.table>

    @push('scripts')
    <script>
        let productPage = 1;
        let productTimer = null;

        async function loadProducts(page = 1) {
            productPage = page;
            const search = document.getElementById('product-search').value.trim();
            const status = document.getElementById('product-status-filter').value;
            const params = new URLSearchParams({ page, per_page: 10 });
            if (search) params.set('search', search);
            if (status) params.set('status', status);

            try {
                const res = await window.adminFetch(`{{ route('api.admin.products.index') }}?${params.toString()}`);
                const products = res.data || [];
                const meta = res.meta || {};
                const tbody = document.getElementById('products-tbody');

                document.getElementById('products-count-info').textContent = `Total ${meta.total ?? products.length} produk`;
                document.getElementById('products-page-info').textContent = `Halaman ${meta.current_page ?? 1} dari ${meta.last_page ?? 1}`;
                document.getElementById('products-prev').disabled = (meta.current_page ?? 1) <= 1;
                document.getElementById('products-next').disabled = (meta.current_page ?? 1) >= (meta.last_page ?? 1);

                if (products.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Tidak ada produk ditemukan.</td></tr>';
                    return;
                }

                const statusText = {
                    available: 'Aktif',
                    sold: 'Stok habis',
                    archived: 'Disembunyikan',
                };

                tbody.innerHTML = products.map(p => {
                    const isHidden = p.status === 'archived';
                    const nextStatus = isHidden ? 'available' : 'archived';
                    const toggleLabel = isHidden ? 'Tampilkan' : 'Sembunyikan';

                    return `
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5 font-medium text-gray-800">${p.title}</td>
                            <td class="px-5 py-3.5 text-gray-600">${p.seller?.name ?? '-'}</td>
                            <td class="px-5 py-3.5 text-gray-600">${statusText[p.status] || p.status}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="updateProductStatus(${p.id}, '${nextStatus}')"
                                        class="font-bold text-[#127A3E] hover:underline">
                                        ${toggleLabel}
                                    </button>
                                    <button type="button" onclick="deleteProduct(${p.id})"
                                        class="font-bold text-red-500 hover:underline">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        async function updateProductStatus(id, status) {
            try {
                const res = await window.adminFetch(`/api/admin/products/${id}/status`, {
                    method: 'PATCH',
                    body: JSON.stringify({ status }),
                });
                window.showAdminToast(res.message || 'Status produk diperbarui.');
                loadProducts(productPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        async function deleteProduct(id) {
            if (!confirm('Yakin ingin menghapus produk ini secara permanen?')) return;
            try {
                const res = await window.adminFetch(`/api/admin/products/${id}`, { method: 'DELETE' });
                window.showAdminToast(res.message || 'Produk dihapus.');
                loadProducts(productPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadProducts(1);
            document.getElementById('product-search').addEventListener('input', () => {
                clearTimeout(productTimer);
                productTimer = setTimeout(() => loadProducts(1), 300);
            });
            document.getElementById('product-status-filter').addEventListener('change', () => loadProducts(1));
            document.getElementById('products-prev').addEventListener('click', () => loadProducts(productPage - 1));
            document.getElementById('products-next').addEventListener('click', () => loadProducts(productPage + 1));
        });
    </script>
    @endpush
</x-admin.layout>