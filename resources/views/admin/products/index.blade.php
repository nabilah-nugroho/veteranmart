<x-admin.layout title="Manajemen Produk" subtitle="Moderasi listing produk, status ketersediaan, dan pelanggaran">
    <x-admin.table :headers="['Produk', 'Kategori', 'Harga & Stok', 'Penjual', 'Status', 'Aksi']" tbodyId="products-tbody">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="product-search" type="text" placeholder="Cari judul produk atau penjual..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="product-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
            <span id="products-count-info" class="text-xs text-gray-500">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="6" class="px-5 py-8 text-center text-xs text-gray-400">Memuat daftar produk...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-600">
                <span id="products-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="products-prev" type="button" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="products-next" type="button" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
    </x-admin.table>

    @push('scripts')
    <script>
        let productPage = 1;
        let productTimer = null;

        const formatRupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n || 0);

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
                    tbody.innerHTML = '<tr><td colspan="6" class="px-5 py-8 text-center text-xs text-gray-400">Tidak ada produk ditemukan.</td></tr>';
                    return;
                }

                const badge = {
                    available: 'bg-emerald-50 text-[#127A3E]',
                    sold: 'bg-blue-50 text-blue-700',
                    archived: 'bg-amber-50 text-amber-700',
                };

                tbody.innerHTML = products.map(p => `
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-gray-900">${p.title}</p>
                            <p class="text-[11px] text-gray-500 capitalize">Kondisi: ${p.condition ?? '-'}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-600">${p.category?.name ?? '-'}</td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-bold text-gray-800">${formatRupiah(p.price)}</p>
                            <p class="text-gray-500">Stok: ${p.stock}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-semibold text-gray-800">${p.seller?.name ?? '-'}</p>
                            <p class="text-gray-500">${p.seller?.email ?? ''}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize ${badge[p.status] || 'bg-gray-100 text-gray-600'}">${p.status}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <select onchange="updateProductStatus(${p.id}, this.value)" class="rounded-lg border border-gray-200 px-2 py-1.5 text-xs focus:border-[#127A3E] focus:outline-none">
                                    <option value="available" ${p.status === 'available' ? 'selected' : ''}>Available</option>
                                    <option value="sold" ${p.status === 'sold' ? 'selected' : ''}>Sold</option>
                                    <option value="archived" ${p.status === 'archived' ? 'selected' : ''}>Archived</option>
                                </select>
                                <button type="button" onclick="deleteProduct(${p.id})" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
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