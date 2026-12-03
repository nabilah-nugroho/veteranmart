<x-admin.layout title="Manajemen Pengguna" subtitle="Kelola akun mahasiswa, status aktif, dan moderasi pengguna">
    <x-admin.table :headers="['Pengguna', 'NIM / Prodi', 'Role', 'Produk', 'Status', 'Aksi']" tbodyId="users-tbody">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="user-search" type="text" placeholder="Cari nama, email, atau NIM..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="user-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <span id="users-count-info" class="text-xs text-gray-500">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="6" class="px-5 py-8 text-center text-xs text-gray-400">Memuat daftar pengguna...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-600">
                <span id="users-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="users-prev" type="button" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="users-next" type="button" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
    </x-admin.table>

    @push('scripts')
    <script>
        let userPage = 1;
        let userTimer = null;

        async function loadUsers(page = 1) {
            userPage = page;
            const search = document.getElementById('user-search').value.trim();
            const status = document.getElementById('user-status-filter').value;
            const params = new URLSearchParams({ page, per_page: 10 });
            if (search) params.set('search', search);
            if (status) params.set('status', status);

            try {
                const res = await window.adminFetch(`{{ route('api.admin.users.index') }}?${params.toString()}`);
                const users = res.data || [];
                const meta = res.meta || {};
                const tbody = document.getElementById('users-tbody');

                document.getElementById('users-count-info').textContent = `Total ${meta.total ?? users.length} pengguna`;
                document.getElementById('users-page-info').textContent = `Halaman ${meta.current_page ?? 1} dari ${meta.last_page ?? 1}`;
                document.getElementById('users-prev').disabled = (meta.current_page ?? 1) <= 1;
                document.getElementById('users-next').disabled = (meta.current_page ?? 1) >= (meta.last_page ?? 1);

                if (users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="px-5 py-8 text-center text-xs text-gray-400">Tidak ada pengguna ditemukan.</td></tr>';
                    return;
                }

                const statusBadge = {
                    active: 'bg-emerald-50 text-[#127A3E]',
                    inactive: 'bg-gray-100 text-gray-600',
                    suspended: 'bg-red-50 text-red-700',
                };

                tbody.innerHTML = users.map(u => `
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-gray-900">${u.name}</p>
                            <p class="text-xs text-gray-500">${u.email}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-600">
                            <p class="font-semibold text-gray-800">${u.nim ?? '-'}</p>
                            <p>${u.study_program ?? u.faculty ?? '-'}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize ${u.role === 'admin' ? 'bg-purple-50 text-purple-700' : 'bg-gray-100 text-gray-700'}">${u.role}</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-gray-700">${u.products_count ?? 0} item</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize ${statusBadge[u.status] || 'bg-gray-100 text-gray-600'}">${u.status}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <select onchange="updateUserStatus(${u.id}, this.value)" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-medium focus:border-[#127A3E] focus:outline-none">
                                <option value="active" ${u.status === 'active' ? 'selected' : ''}>Active</option>
                                <option value="inactive" ${u.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                                <option value="suspended" ${u.status === 'suspended' ? 'selected' : ''}>Suspended</option>
                            </select>
                        </td>
                    </tr>
                `).join('');
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        async function updateUserStatus(userId, status) {
            try {
                const res = await window.adminFetch(`/api/admin/users/${userId}/status`, {
                    method: 'PATCH',
                    body: JSON.stringify({ status }),
                });
                window.showAdminToast(res.message || 'Status diperbarui.');
                loadUsers(userPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
                loadUsers(userPage);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadUsers(1);
            document.getElementById('user-search').addEventListener('input', () => {
                clearTimeout(userTimer);
                userTimer = setTimeout(() => loadUsers(1), 300);
            });
            document.getElementById('user-status-filter').addEventListener('change', () => loadUsers(1));
            document.getElementById('users-prev').addEventListener('click', () => loadUsers(userPage - 1));
            document.getElementById('users-next').addEventListener('click', () => loadUsers(userPage + 1));
        });
    </script>
    @endpush
</x-admin.layout>