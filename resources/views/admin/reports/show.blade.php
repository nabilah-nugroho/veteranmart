<x-admin.layout title="Detail Laporan" subtitle="Periksa informasi lengkap laporan pengguna dan perbarui status penanganannya.">
    <x-slot:action>
        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 px-4 py-2 text-xs font-bold text-gray-700 transition-colors">
            ← Kembali ke Daftar Laporan
        </a>
    </x-slot:action>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:p-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200/90 p-3 sm:p-6 space-y-5">
            <div class="flex flex-wrap gap-2 items-center justify-between border-b border-gray-100 pb-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Kode Laporan</p>
                    <h2 id="detail-code" class="mt-0.5 text-lg font-extrabold text-gray-900">Memuat...</h2>
                </div>
                <span id="detail-status-badge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                    -
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Pelapor</p>
                    <p id="detail-reporter-name" class="mt-1 font-bold text-gray-800">-</p>
                    <p id="detail-reporter-email" class="mt-0.5 text-gray-500">-</p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Objek Dilaporkan</p>
                    <p id="detail-target-title" class="mt-1 font-bold text-gray-800">-</p>
                    <p id="detail-target-meta" class="mt-0.5 text-gray-500">-</p>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Alasan Laporan</p>
                    <p id="detail-reason" class="mt-1 font-semibold text-gray-800">-</p>
                </div>

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Keterangan Tambahan</p>
                    <p id="detail-description" class="mt-1 text-gray-600 whitespace-pre-line leading-relaxed">-</p>
                </div>

                <div class="pt-2 border-t border-gray-100 flex flex-wrap gap-x-6 gap-y-1 text-[11px] text-gray-400">
                    <span>Dibuat: <strong id="detail-created-at" class="font-semibold text-gray-600">-</strong></span>
                    <span>Ditangani oleh: <strong id="detail-handler" class="font-semibold text-gray-600">Belum ditangani</strong></span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200/90 p-3 sm:p-6 h-fit">
            <h3 class="text-sm font-extrabold text-gray-900">Tindak Lanjut</h3>
            <p class="mt-1 text-xs text-gray-500">Ubah status setelah meninjau bukti laporan.</p>

            <form id="detail-status-form" class="mt-4 space-y-4">
                <div>
                    <label for="detail-status-select" class="block text-xs font-semibold text-gray-700 mb-1.5">Status Laporan</label>
                    <select id="detail-status-select" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-[#127A3E] focus:outline-none">
                        <option value="pending">Perlu ditinjau (Pending)</option>
                        <option value="reviewed">Ditinjau (Reviewed)</option>
                        <option value="resolved">Ditangani (Resolved)</option>
                        <option value="rejected">Ditolak (Rejected)</option>
                    </select>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#127A3E] hover:bg-[#0f6633] px-4 py-2.5 text-xs font-bold text-white transition-colors">
                    Simpan Perubahan Status
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const reportId = {{ (int) $reportId }};
        const statusLabel = {
            pending: 'Perlu ditinjau',
            reviewed: 'Ditinjau',
            resolved: 'Ditangani',
            rejected: 'Ditolak',
        };

        async function loadReportDetail() {
            try {
                const res = await window.adminFetch(`/api/admin/reports/${reportId}`);
                const r = res.data;

                document.getElementById('detail-code').textContent = `LP-${String(r.id).padStart(3, '0')}`;
                document.getElementById('detail-status-badge').textContent = statusLabel[r.status] || r.status;
                document.getElementById('detail-reporter-name').textContent = r.reporter?.name || 'Anonim';
                document.getElementById('detail-reporter-email').textContent = r.reporter?.email || '-';

                if (r.product) {
                    document.getElementById('detail-target-title').textContent = `Produk: ${r.product.title}`;
                    document.getElementById('detail-target-meta').textContent = `Penjual: ${r.product.seller?.name || '-'} · Status: ${r.product.status}`;
                } else if (r.reported_user) {
                    document.getElementById('detail-target-title').textContent = `Pengguna: ${r.reported_user.name}`;
                    document.getElementById('detail-target-meta').textContent = r.reported_user.email || '-';
                } else {
                    document.getElementById('detail-target-title').textContent = 'Laporan Umum';
                    document.getElementById('detail-target-meta').textContent = '-';
                }

                document.getElementById('detail-reason').textContent = r.reason || '-';
                document.getElementById('detail-description').textContent = r.detail || 'Tidak ada catatan tambahan.';
                document.getElementById('detail-created-at').textContent = r.created_at ? new Date(r.created_at).toLocaleString('id-ID') : '-';
                document.getElementById('detail-handler').textContent = r.handler?.name || 'Belum ditangani';
                document.getElementById('detail-status-select').value = r.status;
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadReportDetail();

            document.getElementById('detail-status-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const status = document.getElementById('detail-status-select').value;

                try {
                    const res = await window.adminFetch(`/api/admin/reports/${reportId}/status`, {
                        method: 'PATCH',
                        body: JSON.stringify({ status }),
                    });
                    window.showAdminToast(res.message || 'Status laporan diperbarui.');
                    loadReportDetail();
                } catch (err) {
                    window.showAdminToast(err.message, 'error');
                }
            });
        });
    </script>
    @endpush
</x-admin.layout>