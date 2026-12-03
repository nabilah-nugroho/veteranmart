<x-admin.layout title="Laporan" subtitle="Kelola laporan marketplace kampus.">
    <x-admin.table :headers="['Kode / Produk', 'Alasan', 'Status', 'Aksi']" tbodyId="reports-tbody" caption="Data laporan marketplace">
        <x-slot:toolbar>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <input id="report-search" type="text" placeholder="Cari alasan atau pelapor..."
                    class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#127A3E] focus:outline-none" />
                <select id="report-status-filter" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#127A3E] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending">Perlu ditinjau</option>
                    <option value="reviewed">Ditinjau</option>
                    <option value="resolved">Ditangani</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <span id="reports-count-info" class="text-xs text-gray-400">Memuat data...</span>
        </x-slot:toolbar>

        <tr>
            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat daftar laporan...</td>
        </tr>

        <x-slot:footer>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span id="reports-page-info">Halaman 1</span>
                <div class="flex gap-2">
                    <button id="reports-prev" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Sebelumnya</button>
                    <button id="reports-next" type="button" class="px-3 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </x-slot:footer>
    </x-admin.table>

    <div id="report-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="report-modal-title" class="text-base font-extrabold text-gray-900">Tinjau Laporan</h2>
            <div id="report-modal-info" class="mt-3 space-y-1.5 rounded-xl bg-gray-50 p-3.5 text-xs text-gray-600"></div>

            <form id="report-form" class="mt-4 space-y-4">
                <input type="hidden" id="report-id" value="" />
                <div>
                    <label for="report-status-select" class="block text-xs font-semibold text-gray-700 mb-1">Perbarui Status Laporan</label>
                    <select id="report-status-select" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-[#127A3E] focus:outline-none">
                        <option value="pending">Perlu ditinjau (Pending)</option>
                        <option value="reviewed">Ditinjau (Reviewed)</option>
                        <option value="resolved">Ditangani (Resolved)</option>
                        <option value="rejected">Ditolak (Rejected)</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeReportModal()"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-xl bg-[#127A3E] px-4 py-2 text-xs font-bold text-white hover:bg-[#0f6633]">
                        Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        let reportPage = 1;
        let reportTimer = null;

        const statusLabel = {
            pending: 'Perlu ditinjau',
            reviewed: 'Ditinjau',
            resolved: 'Ditangani',
            rejected: 'Ditolak',
        };

        async function loadReports(page = 1) {
            reportPage = page;
            const search = document.getElementById('report-search').value.trim();
            const status = document.getElementById('report-status-filter').value;
            const params = new URLSearchParams({ page, per_page: 10 });
            if (search) params.set('search', search);
            if (status) params.set('status', status);

            try {
                const res = await window.adminFetch(`{{ route('api.admin.reports.index') }}?${params.toString()}`);
                const reports = res.data || [];
                const tbody = document.getElementById('reports-tbody');

                document.getElementById('reports-count-info').textContent = `Total ${res.total ?? reports.length} laporan`;
                document.getElementById('reports-page-info').textContent = `Halaman ${res.current_page ?? 1} dari ${res.last_page ?? 1}`;
                document.getElementById('reports-prev').disabled = (res.current_page ?? 1) <= 1;
                document.getElementById('reports-next').disabled = (res.current_page ?? 1) >= (res.last_page ?? 1);

                if (reports.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Tidak ada laporan ditemukan.</td></tr>';
                    return;
                }

                tbody.innerHTML = reports.map(r => {
                    const code = `LP-${String(r.id).padStart(3, '0')}`;
                    const subject = r.product?.title || r.reported_user?.name || 'Laporan Umum';

                    return `
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5 font-medium text-gray-800">${code} · ${subject}</td>
                            <td class="px-5 py-3.5 text-gray-600">${r.reason}</td>
                            <td class="px-5 py-3.5 text-gray-600">${statusLabel[r.status] || r.status}</td>
                            <td class="px-5 py-3.5">
                                <button type="button" onclick='openReportModal(${JSON.stringify(r)})'
                                    class="font-bold text-[#127A3E] hover:underline">
                                    Tinjau laporan
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        function openReportModal(r) {
            const code = `LP-${String(r.id).padStart(3, '0')}`;
            const subject = r.product?.title || r.reported_user?.name || '-';
            document.getElementById('report-id').value = r.id;
            document.getElementById('report-modal-title').textContent = `Tinjau Laporan (${code})`;
            document.getElementById('report-status-select').value = r.status;
            document.getElementById('report-modal-info').innerHTML = `
                <p><span class="font-bold text-gray-800">Pelapor:</span> ${r.reporter?.name ?? 'Anonim'}</p>
                <p><span class="font-bold text-gray-800">Target:</span> ${subject}</p>
                <p><span class="font-bold text-gray-800">Alasan:</span> ${r.reason}</p>
                <p><span class="font-bold text-gray-800">Detail:</span> ${r.detail || 'Tidak ada catatan tambahan.'}</p>
            `;
            const modal = document.getElementById('report-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReportModal() {
            const modal = document.getElementById('report-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadReports(1);
            document.getElementById('report-search').addEventListener('input', () => {
                clearTimeout(reportTimer);
                reportTimer = setTimeout(() => loadReports(1), 300);
            });
            document.getElementById('report-status-filter').addEventListener('change', () => loadReports(1));
            document.getElementById('reports-prev').addEventListener('click', () => loadReports(reportPage - 1));
            document.getElementById('reports-next').addEventListener('click', () => loadReports(reportPage + 1));

            document.getElementById('report-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('report-id').value;
                const status = document.getElementById('report-status-select').value;

                try {
                    const res = await window.adminFetch(`/api/admin/reports/${id}/status`, {
                        method: 'PATCH',
                        body: JSON.stringify({ status }),
                    });
                    window.showAdminToast(res.message || 'Status laporan diperbarui.');
                    closeReportModal();
                    loadReports(reportPage);
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>