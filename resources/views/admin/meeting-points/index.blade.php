<x-admin.layout title="Meeting point" subtitle="Kelola meeting point marketplace kampus.">
    <x-slot:action>
        <button type="button" onclick="openMpModal()"
            class="rounded-xl bg-[#127A3E] hover:bg-[#0f6633] px-4 py-2.5 text-xs font-bold text-white transition-colors">
            Tambah Lokasi
        </button>
    </x-slot:action>

    <x-admin.table :headers="['Lokasi', 'Kampus / Keterangan', 'Status', 'Aksi']" tbodyId="mp-tbody" caption="Data meeting point marketplace">
        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar meeting point...</td>
        </tr>
    </x-admin.table>

    <div id="mp-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="mp-modal-title" class="text-base font-extrabold text-gray-900">Tambah Lokasi</h2>
            <p class="mt-1 text-xs text-gray-500">Tentukan titik temu transaksi COD di area kampus.</p>

            <form id="mp-form" class="mt-4 space-y-4">
                <input type="hidden" id="mp-id" value="" />
                <div>
                    <label for="mp-name" class="block text-xs font-semibold text-gray-700 mb-1">Nama Lokasi</label>
                    <input id="mp-name" type="text" required placeholder="Contoh: Lobby Perpustakaan"
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-[#127A3E] focus:outline-none" />
                </div>

                <div>
                    <label for="mp-description" class="block text-xs font-semibold text-gray-700 mb-1">Kampus / Area</label>
                    <input id="mp-description" type="text" placeholder="Contoh: Pondok Labu atau Limo"
                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-[#127A3E] focus:outline-none" />
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                    <input id="mp-active" type="checkbox" checked class="rounded border-gray-300 text-[#127A3E] focus:ring-[#127A3E]" />
                    Status aktif
                </label>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeMpModal()"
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
        async function loadMeetingPoints() {
            try {
                const res = await window.adminFetch('{{ route('api.admin.meeting-points.index') }}');
                const items = res.data || [];
                const tbody = document.getElementById('mp-tbody');

                if (items.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada meeting point.</td></tr>';
                    return;
                }

                tbody.innerHTML = items.map(mp => `
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3.5 font-medium text-gray-800">${mp.name}</td>
                        <td class="px-5 py-3.5 text-gray-600">${mp.description || '-'}</td>
                        <td class="px-5 py-3.5 text-gray-600">${mp.is_active ? 'Aktif' : 'Nonaktif'}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <button type="button" onclick='openMpModal(${JSON.stringify(mp)})'
                                    class="font-bold text-[#127A3E] hover:underline">
                                    Edit
                                </button>
                                <button type="button" onclick="deleteMp(${mp.id})"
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

        function openMpModal(mp = null) {
            document.getElementById('mp-id').value = mp?.id || '';
            document.getElementById('mp-name').value = mp?.name || '';
            document.getElementById('mp-description').value = mp?.description || '';
            document.getElementById('mp-active').checked = mp ? Boolean(mp.is_active) : true;
            document.getElementById('mp-modal-title').textContent = mp ? 'Edit Lokasi' : 'Tambah Lokasi';
            const modal = document.getElementById('mp-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMpModal() {
            const modal = document.getElementById('mp-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function deleteMp(id) {
            if (!confirm('Yakin ingin menghapus meeting point ini?')) return;
            try {
                const res = await window.adminFetch(`/api/admin/meeting-points/${id}`, { method: 'DELETE' });
                window.showAdminToast(res.message || 'Meeting point dihapus.');
                loadMeetingPoints();
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadMeetingPoints();

            document.getElementById('mp-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('mp-id').value;
                const payload = {
                    name: document.getElementById('mp-name').value.trim(),
                    description: document.getElementById('mp-description').value.trim() || null,
                    is_active: document.getElementById('mp-active').checked,
                };
                const url = id ? `/api/admin/meeting-points/${id}` : '{{ route('api.admin.meeting-points.store') }}';
                const method = id ? 'PUT' : 'POST';

                try {
                    const res = await window.adminFetch(url, {
                        method,
                        body: JSON.stringify(payload),
                    });
                    window.showAdminToast(res.message || 'Meeting point disimpan.');
                    closeMpModal();
                    loadMeetingPoints();
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>