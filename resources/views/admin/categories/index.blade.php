<x-admin.layout title="Kategori" subtitle="Kelola kategori marketplace kampus.">
    <x-slot:action>
        <button type="button" onclick="openCategoryModal()"
            class="rounded-xl bg-[#127A3E] hover:bg-[#0f6633] px-4 py-2.5 text-xs font-bold text-white transition-colors">
            Tambah Kategori
        </button>
    </x-slot:action>

    <x-admin.table :headers="['Nama Kategori', 'Jumlah Produk', 'Status', 'Aksi']" tbodyId="categories-tbody" caption="Data kategori marketplace">
        <x-slot:toolbar>
            <input id="category-search" type="text" placeholder="Cari nama kategori..."
                class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
            <span id="categories-count-info" class="text-xs text-gray-400">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar kategori...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span id="categories-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="categories-prev" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="categories-next" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
    </x-admin.table>

    <div id="category-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="category-modal-title" class="text-base font-extrabold text-gray-900">Tambah Kategori</h2>
            <p class="mt-1 text-xs text-gray-500">Slug kategori akan dibuat otomatis dari nama.</p>

            <form id="category-form" class="mt-4 space-y-4">
                <input type="hidden" id="category-id" value="" />
                <div>
                    <label for="category-name" class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
                    <input id="category-name" type="text" required placeholder="Contoh: Buku & alat tulis"
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-[#127A3E] focus:outline-none" />
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeCategoryModal()"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-xl bg-[#127A3E] px-4 py-2 text-xs font-bold text-white hover:bg-[#0f6633]">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        let categoryPage = 1;
        let categoryTimer = null;

        async function loadCategories(page = 1) {
            categoryPage = page;
            const search = document.getElementById('category-search').value.trim();
            const params = new URLSearchParams({ page, per_page: 10 });
            if (search) params.set('search', search);

            try {
                const res = await window.adminFetch(`{{ route('api.admin.categories.index') }}?${params.toString()}`);
                const items = res.data || [];
                const tbody = document.getElementById('categories-tbody');

                document.getElementById('categories-count-info').textContent = `Total ${res.total ?? items.length} kategori`;
                document.getElementById('categories-page-info').textContent = `Halaman ${res.current_page ?? 1} dari ${res.last_page ?? 1}`;
                document.getElementById('categories-prev').disabled = (res.current_page ?? 1) <= 1;
                document.getElementById('categories-next').disabled = (res.current_page ?? 1) >= (res.last_page ?? 1);

                tbody.replaceChildren();

                if (items.length === 0) {
                    const tr = document.createElement('tr');
                    const td = document.createElement('td');
                    td.colSpan = 4;
                    td.className = 'px-5 py-8 text-center text-gray-400';
                    td.textContent = 'Belum ada kategori.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }

                items.forEach(c => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50/60';

                    const tdName = document.createElement('td');
                    tdName.className = 'px-5 py-3.5 font-medium text-gray-800';
                    tdName.textContent = c.name;

                    const tdCount = document.createElement('td');
                    tdCount.className = 'px-5 py-3.5 text-gray-600';
                    tdCount.textContent = `${c.products_count ?? 0} produk`;

                    const tdStatus = document.createElement('td');
                    tdStatus.className = 'px-5 py-3.5 text-gray-600';
                    tdStatus.textContent = 'Aktif';

                    const tdAction = document.createElement('td');
                    tdAction.className = 'px-5 py-3.5';
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-center gap-3';

                    const btnEdit = document.createElement('button');
                    btnEdit.type = 'button';
                    btnEdit.className = 'font-bold text-[#127A3E] hover:underline';
                    btnEdit.textContent = 'Edit';
                    btnEdit.addEventListener('click', () => openCategoryModal(c.id, c.name));

                    const btnDelete = document.createElement('button');
                    btnDelete.type = 'button';
                    btnDelete.className = 'font-bold text-red-500 hover:underline';
                    btnDelete.textContent = 'Hapus';
                    btnDelete.addEventListener('click', () => deleteCategory(c.id));

                    wrap.append(btnEdit, btnDelete);
                    tdAction.appendChild(wrap);

                    tr.append(tdName, tdCount, tdStatus, tdAction);
                    tbody.appendChild(tr);
                });
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        function openCategoryModal(id = '', name = '') {
            document.getElementById('category-id').value = id;
            document.getElementById('category-name').value = name;
            document.getElementById('category-modal-title').textContent = id ? 'Edit Kategori' : 'Tambah Kategori';
            const modal = document.getElementById('category-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCategoryModal() {
            const modal = document.getElementById('category-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function deleteCategory(id) {
            if (!confirm('Hapus kategori ini? Kategori yang masih memiliki produk tidak dapat dihapus.')) return;
            try {
                const res = await window.adminFetch(`/api/admin/categories/${id}`, { method: 'DELETE' });
                window.showAdminToast(res.message || 'Kategori dihapus.');
                loadCategories(categoryPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadCategories(1);
            document.getElementById('category-search').addEventListener('input', () => {
                clearTimeout(categoryTimer);
                categoryTimer = setTimeout(() => loadCategories(1), 300);
            });
            document.getElementById('categories-prev').addEventListener('click', () => loadCategories(categoryPage - 1));
            document.getElementById('categories-next').addEventListener('click', () => loadCategories(categoryPage + 1));

            document.getElementById('category-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('category-id').value;
                const name = document.getElementById('category-name').value.trim();
                const url = id ? `/api/admin/categories/${id}` : '{{ route('api.admin.categories.store') }}';
                const method = id ? 'PATCH' : 'POST';

                try {
                    const res = await window.adminFetch(url, {
                        method,
                        body: JSON.stringify({ name }),
                    });
                    window.showAdminToast(res.message || 'Kategori disimpan.');
                    closeCategoryModal();
                    loadCategories(categoryPage);
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>