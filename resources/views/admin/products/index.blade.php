<x-admin.layout title="Produk" subtitle="Kelola produk marketplace kampus.">
    <x-admin.table :headers="['Produk', 'Penjual', 'Status', 'Aksi']" tbodyId="products-tbody" caption="Data produk marketplace">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="product-search" type="text" placeholder="Cari produk atau penjual..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="product-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="terjual">Terjual</option>
                    <option value="disembunyikan">Disembunyikan</option>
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

                const statusText = {
                    aktif: 'Aktif',
                    terjual: 'Terjual',
                    disembunyikan: 'Disembunyikan',
                };
                
                tbody.replaceChildren();
                
                if (products.length === 0) {
                    const tr = document.createElement('tr');
                    const td = document.createElement('td');
                    td.colSpan = 4;
                    td.className = 'px-5 py-8 text-center text-gray-400';
                    td.textContent = 'Tidak ada produk ditemukan.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }
                
                products.forEach(p => {
                    const isHidden = p.status === 'disembunyikan';
                    const nextStatus = isHidden ? 'aktif' : 'disembunyikan';
                    const toggleLabel = isHidden ? 'Tampilkan' : 'Sembunyikan';
                    
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50/60';
                    
                    const tdTitle = document.createElement('td');
                    tdTitle.className = 'px-5 py-3.5 font-medium text-gray-800';
                    tdTitle.textContent = p.title;
                    
                    const tdSeller = document.createElement('td');
                    tdSeller.className = 'px-5 py-3.5 text-gray-600';
                    tdSeller.textContent = p.seller?.name ?? '-';
                    
                    const tdStatus = document.createElement('td');
                    tdStatus.className = 'px-5 py-3.5 text-gray-600';
                    tdStatus.textContent = statusText[p.status] || p.status;
                    
                    const tdAction = document.createElement('td');
                    tdAction.className = 'px-5 py-3.5';
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-center gap-3';
                    
                    const btnToggle = document.createElement('button');
                    btnToggle.type = 'button';
                    btnToggle.className = 'font-bold text-[#127A3E] hover:underline';
                    btnToggle.textContent = toggleLabel;
                    btnToggle.addEventListener('click', () => updateProductStatus(p.id, nextStatus));
                    
                    const btnDelete = document.createElement('button');
                    btnDelete.type = 'button';
                    btnDelete.className = 'font-bold text-red-500 hover:underline';
                    btnDelete.textContent = 'Hapus';
                    btnDelete.addEventListener('click', () => deleteProduct(p.id));
                    
                    wrap.append(btnToggle, btnDelete);
                    tdAction.appendChild(wrap);
                    
                    tr.append(tdTitle, tdSeller, tdStatus, tdAction);
                    tbody.appendChild(tr);
                });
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