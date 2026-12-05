<x-admin.layout title="Meeting point" subtitle="Kelola meeting point marketplace kampus.">
    <x-slot:action>
        <button type="button" onclick="openMpModal()"
            class="rounded-xl bg-[#127A3E] hover:bg-[#0f6633] px-4 py-2.5 text-xs font-bold text-white transition-colors">
            Tambah Lokasi
        </button>
    </x-slot:action>

    <x-admin.table :headers="['Lokasi', 'Kampus / Keterangan', 'Status', 'Aksi']" tbodyId="mp-tbody" caption="Data meeting point marketplace">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="mp-search" type="text" placeholder="Cari lokasi atau kampus..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="mp-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="true">Aktif</option>
                    <option value="false">Nonaktif</option>
                </select>
            </div>
            <span id="mp-count-info" class="text-xs text-gray-400">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar meeting point...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span id="mp-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="mp-prev" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="mp-next" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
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
        let mpPage = 1;
        let mpTimer = null;

        async function loadMeetingPoints(page = 1) {
            mpPage = page;
            const search = document.getElementById('mp-search').value.trim();
            const isActive = document.getElementById('mp-status-filter').value;
            const params = new URLSearchParams({ page, per_page: 10 });
            if (search) params.set('search', search);
            if (isActive !== '') params.set('is_active', isActive);

            try {
                const res = await window.adminFetch(`{{ route('api.admin.meeting-points.index') }}?${params.toString()}`);
                const items = res.data || [];
                const tbody = document.getElementById('mp-tbody');

                document.getElementById('mp-count-info').textContent = `Total ${res.total ?? items.length} lokasi`;
                document.getElementById('mp-page-info').textContent = `Halaman ${res.current_page ?? 1} dari ${res.last_page ?? 1}`;
                document.getElementById('mp-prev').disabled = (res.current_page ?? 1) <= 1;
                document.getElementById('mp-next').disabled = (res.current_page ?? 1) >= (res.last_page ?? 1);

                tbody.replaceChildren();

                if (items.length === 0) {
                    const tr = document.createElement('tr');
                    const td = document.createElement('td');
                    td.colSpan = 4;
                    td.className = 'px-5 py-8 text-center text-gray-400';
                    td.textContent = 'Belum ada meeting point.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }

                items.forEach(mp => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50/60';

                    const tdName = document.createElement('td');
                    tdName.className = 'px-5 py-3.5 font-medium text-gray-800';
                    tdName.textContent = mp.name;

                    const tdDesc = document.createElement('td');
                    tdDesc.className = 'px-5 py-3.5 text-gray-600';
                    tdDesc.textContent = mp.description || '-';

                    const tdStatus = document.createElement('td');
                    tdStatus.className = 'px-5 py-3.5 text-gray-600';
                    tdStatus.textContent = mp.is_active ? 'Aktif' : 'Nonaktif';

                    const tdAction = document.createElement('td');
                    tdAction.className = 'px-5 py-3.5';
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-center gap-3';

                    const btnEdit = document.createElement('button');
                    btnEdit.type = 'button';
                    btnEdit.className = 'font-bold text-[#127A3E] hover:underline';
                    btnEdit.textContent = 'Edit';
                    btnEdit.addEventListener('click', () => openMpModal(mp));

                    const btnDelete = document.createElement('button');
                    btnDelete.type = 'button';
                    btnDelete.className = 'font-bold text-red-500 hover:underline';
                    btnDelete.textContent = 'Hapus';
                    btnDelete.addEventListener('click', () => deleteMp(mp.id));

                    wrap.append(btnEdit, btnDelete);
                    tdAction.appendChild(wrap);

                    tr.append(tdName, tdDesc, tdStatus, tdAction);
                    tbody.appendChild(tr);
                });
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
                loadMeetingPoints(mpPage);
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadMeetingPoints(1);
            document.getElementById('mp-search').addEventListener('input', () => {
                clearTimeout(mpTimer);
                mpTimer = setTimeout(() => loadMeetingPoints(1), 300);
            });
            document.getElementById('mp-status-filter').addEventListener('change', () => loadMeetingPoints(1));
            document.getElementById('mp-prev').addEventListener('click', () => loadMeetingPoints(mpPage - 1));
            document.getElementById('mp-next').addEventListener('click', () => loadMeetingPoints(mpPage + 1));

            document.getElementById('mp-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('mp-id').value;
                const payload = {
                    name: document.getElementById('mp-name').value.trim(),
                    description: document.getElementById('mp-description').value.trim() || null,
                    is_active: document.getElementById('mp-active').checked,
                };
                const url = id ? `/api/admin/meeting-points/${id}` : '{{ route('api.admin.meeting-points.store') }}';
                const method = id ? 'PATCH' : 'POST';

                try {
                    const res = await window.adminFetch(url, {
                        method,
                        body: JSON.stringify(payload),
                    });
                    window.showAdminToast(res.message || 'Meeting point disimpan.');
                    closeMpModal();
                    loadMeetingPoints(mpPage);
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>