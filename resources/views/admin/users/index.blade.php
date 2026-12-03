<x-admin.layout title="Pengguna" subtitle="Kelola pengguna marketplace kampus.">
    <x-admin.table :headers="['Nama', 'Email Kampus', 'Status', 'Aksi']" tbodyId="users-tbody" caption="Data pengguna marketplace">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="user-search" type="text" placeholder="Cari nama, email, atau NIM..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="user-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="suspended">Dibatasi</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>
            <span id="users-count-info" class="text-xs text-gray-400">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar pengguna...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span id="users-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="users-prev" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="users-next" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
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
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Tidak ada pengguna ditemukan.</td></tr>';
                    return;
                }

                const statusText = {
                    active: 'Aktif',
                    suspended: 'Dibatasi',
                    inactive: 'Nonaktif',
                };

                tbody.innerHTML = users.map(u => {
                    const isActive = u.status === 'active';
                    const nextStatus = isActive ? 'suspended' : 'active';
                    const actionLabel = isActive ? 'Batasi Akses' : 'Aktifkan';

                    return `
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5 font-medium text-gray-800">${u.name}</td>
                            <td class="px-5 py-3.5 text-gray-600">${u.email}</td>
                            <td class="px-5 py-3.5 text-gray-600">${statusText[u.status] || u.status}</td>
                            <td class="px-5 py-3.5">
                                <button type="button" onclick="toggleUserStatus(${u.id}, '${nextStatus}')"
                                    class="font-bold text-[#127A3E] hover:underline">
                                    ${actionLabel}
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        async function toggleUserStatus(userId, status) {
            try {
                const res = await window.adminFetch(`/api/admin/users/${userId}/status`, {
                    method: 'PATCH',
                    body: JSON.stringify({ status }),
                });
                window.showAdminToast(res.message || 'Status pengguna diperbarui.');
                loadUsers(userPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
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