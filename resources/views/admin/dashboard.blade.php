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
        <div class="px-4 py-4 flex flex-wrap gap-2 items-center justify-between border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">Laporan terbaru</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#127A3E] hover:underline">
                Lihat semua →
            </a>
        </div>

        <x-admin.table :headers="['Kode / Produk', 'Alasan', 'Status', 'Aksi']" tbodyId="recent-reports-body">
            <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-gray-400">Memuat laporan terbaru...</td>
                    </tr>
        </x-admin.table>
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
                document.getElementById('stat-products-total').textContent = new Intl.NumberFormat('id-ID').format(d.products.aktif ?? d.products.total);
                document.getElementById('stat-orders-total').textContent = new Intl.NumberFormat('id-ID').format(d.orders.total);
                document.getElementById('stat-reports-pending').textContent = String(d.reports.pending).padStart(2, '0');

                const tbody = document.getElementById('recent-reports-body');
                tbody.replaceChildren();
                
                if (!d.recent_reports || d.recent_reports.length === 0) {
                    const tr = document.createElement('tr');
                    const td = document.createElement('td'); 
                    td.colSpan = 4;
                    td.className = 'px-5 py-8 text-center text-gray-400';
                    td.textContent = 'Belum ada laporan masuk.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }

                        d.recent_reports.forEach(r => {
                         const code = `LP-${String(r.id).padStart(3, '0')}`;
                         const subject = r.product?.title || r.reported_user?.name || 'Laporan Umum';
                         const tr = document.createElement('tr');
                         tr.className = 'hover:bg-gray-50/60';
                         const tdCode = document.createElement('td');
                         tdCode.className = 'px-5 py-3.5 font-medium text-gray-800';
                         tdCode.textContent = `${code} · ${subject}`;
                         
                         const tdReason = document.createElement('td');
                         tdReason.className = 'px-5 py-3.5 text-gray-600';
                         tdReason.textContent = r.reason || '-';
                         const tdStatus = document.createElement('td');
                         tdStatus.className = 'px-5 py-3.5 text-gray-600';
                         tdStatus.textContent = statusLabel[r.status] || r.status;
                         
                         const tdAction = document.createElement('td');
                         tdAction.className = 'px-5 py-3.5';
                         const link = document.createElement('a');
                         link.href = `/admin/laporan/${encodeURIComponent(r.id)}`;
                         link.className = 'font-bold text-[#127A3E] hover:underline';
                         link.textContent = 'Tinjau →';
                         tdAction.appendChild(link);
                         
                         tr.append(tdCode, tdReason, tdStatus, tdAction);
                         tbody.appendChild(tr);
                         });
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        });
    </script>
    @endpush
</x-admin.layout>