<x-admin.layout title="Ringkasan Admin" subtitle="Kelola aktivitas marketplace kampus dengan mudah.">
    <x-slot:action>
        <span class="text-xs text-gray-400 font-medium">{{ now()->translatedFormat('d M Y') }}</span>
    </x-slot:action>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-admin.stat-card label="Pengguna" id="stat-users-total" hint="Mahasiswa terdaftar" />
        <x-admin.stat-card label="Produk" id="stat-products-total" hint="Produk aktif" />
        <x-admin.stat-card label="Pesanan" id="stat-orders-total" hint="Total transaksi" />
        <x-admin.stat-card label="Laporan" id="stat-reports-pending" hint="Perlu ditinjau" :danger="true" />
    </div>

    <div class="mt-6 bg-white rounded-xl border border-gray-200/90 overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">Laporan terbaru</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#127A3E] hover:underline">
                Lihat semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-xs">
                <thead class="bg-gray-50/90">
                    <tr>
                        <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-400">Kode / Produk</th>
                        <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-400">Alasan</th>
                        <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-400">Status</th>
                        <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody id="recent-reports-body" class="divide-y divide-gray-100 bg-white">
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat laporan terbaru...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const statusLabel = {
                pending: 'Perlu ditinjau',
                reviewed: 'Ditinjau',
                resolved: 'Ditangani',
                rejected: 'Ditolak',
            };

            try {
                const res = await window.adminFetch('{{ route('api.admin.dashboard') }}');
                const d = res.data;

                document.getElementById('stat-users-total').textContent = new Intl.NumberFormat('id-ID').format(d.users.total);
                document.getElementById('stat-products-total').textContent = new Intl.NumberFormat('id-ID').format(d.products.available ?? d.products.total);
                document.getElementById('stat-orders-total').textContent = new Intl.NumberFormat('id-ID').format(d.orders.total);
                document.getElementById('stat-reports-pending').textContent = String(d.reports.pending).padStart(2, '0');

                const tbody = document.getElementById('recent-reports-body');
                if (!d.recent_reports || d.recent_reports.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada laporan masuk.</td></tr>';
                    return;
                }

                tbody.innerHTML = d.recent_reports.map(r => {
                    const code = `LP-${String(r.id).padStart(3, '0')}`;
                    const subject = r.product?.title || r.reported_user?.name || 'Laporan Umum';
                    return `
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5 font-medium text-gray-800">${code} · ${subject}</td>
                            <td class="px-5 py-3.5 text-gray-600">${r.reason}</td>
                            <td class="px-5 py-3.5 text-gray-600">${statusLabel[r.status] || r.status}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.reports.index') }}" class="font-bold text-[#127A3E] hover:underline">
                                    Tinjau →
                                </a>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        });
    </script>
    @endpush
</x-admin.layout>