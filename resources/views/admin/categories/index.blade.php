<x-admin.layout title="Kategori" subtitle="Kelola kategori marketplace kampus.">
    <x-slot:action>
        <button type="button" onclick="openCategoryModal()"
            class="rounded-xl bg-[#127A3E] hover:bg-[#0f6633] px-4 py-2.5 text-xs font-bold text-white transition-colors">
            Tambah Kategori
        </button>
    </x-slot:action>

    <x-admin.table :headers="['Nama Kategori', 'Jumlah Produk', 'Status', 'Aksi']" tbodyId="categories-tbody" caption="Data kategori marketplace">
        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar kategori...</td>
        </tr>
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
        async function loadCategories() {
            try {
                const res = await window.adminFetch('{{ route('api.admin.categories.index') }}');
                const items = res.data || [];
                const tbody = document.getElementById('categories-tbody');

                if (items.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada kategori.</td></tr>';
                    return;
                }

                tbody.innerHTML = items.map(c => `
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3.5 font-medium text-gray-800">${c.name}</td>
                        <td class="px-5 py-3.5 text-gray-600">${c.products_count ?? 0} produk</td>
                        <td class="px-5 py-3.5 text-gray-600">Aktif</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <button type="button" onclick='openCategoryModal(${c.id}, ${JSON.stringify(c.name)})'
                                    class="font-bold text-[#127A3E] hover:underline">
                                    Edit
                                </button>
                                <button type="button" onclick="deleteCategory(${c.id})"
                                    class="font-bold text-red-500 hover:underline">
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
                loadCategories();
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();

            document.getElementById('category-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('category-id').value;
                const name = document.getElementById('category-name').value.trim();
                const url = id ? `/api/admin/categories/${id}` : '{{ route('api.admin.categories.store') }}';
                const method = id ? 'PUT' : 'POST';

                try {
                    const res = await window.adminFetch(url, {
                        method,
                        body: JSON.stringify({ name }),
                    });
                    window.showAdminToast(res.message || 'Kategori disimpan.');
                    closeCategoryModal();
                    loadCategories();
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>