<x-admin.layout title="Dashboard Admin" subtitle="Ringkasan statistik pengguna, produk, titik temu, dan laporan VeteranMart">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <x-admin.stat-card label="Total Pengguna" id="stat-users-total" hint="Memuat detail..." accent="green" />
        <x-admin.stat-card label="Total Produk" id="stat-products-total" hint="Memuat detail..." accent="blue" />
        <x-admin.stat-card label="Laporan Pending" id="stat-reports-pending" hint="Memuat detail..." accent="amber" />
        <x-admin.stat-card label="Kategori Produk" id="stat-categories-total" hint="Kategori aktif marketplace" accent="green" />
        <x-admin.stat-card label="Titik Temu (COD)" id="stat-mp-total" hint="Memuat detail..." accent="blue" />
        <x-admin.stat-card label="Total Transaksi" id="stat-orders-total" hint="Seluruh pesanan tercatat" accent="green" />
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-admin.table :headers="['Pelapor', 'Target Laporan', 'Alasan', 'Status']" tbodyId="recent-reports-body">
                <x-slot:toolbar>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Laporan Terbaru</h2>
                        <p class="text-xs text-gray-500">5 laporan terakhir yang masuk dari pengguna</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#127A3E] hover:underline">
                        Lihat Semua Laporan →
                    </a>
                </x-slot:toolbar>

                <tr>
                    <td colspan="4" class="px-5 py-8 text-center text-xs text-gray-400">Memuat laporan terbaru...</td>
                </tr>
            </x-admin.table>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-gray-900">Akses Cepat Manajemen</h2>
                <p class="text-xs text-gray-500 mt-0.5">Navigasi langsung ke modul moderasi data</p>

                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('admin.users.index') }}" class="block p-3 rounded-xl border border-gray-100 hover:border-[#127A3E]/40 hover:bg-emerald-50/40 transition-colors">
                        <p class="text-xs font-bold text-gray-800">Kelola Akun Pengguna</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Aktifkan atau suspend akun mahasiswa</p>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="block p-3 rounded-xl border border-gray-100 hover:border-[#127A3E]/40 hover:bg-emerald-50/40 transition-colors">
                        <p class="text-xs font-bold text-gray-800">Moderasi Produk</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Arsipkan atau hapus produk yang melanggar</p>
                    </a>
                    <a href="{{ route('admin.meeting-points.index') }}" class="block p-3 rounded-xl border border-gray-100 hover:border-[#127A3E]/40 hover:bg-emerald-50/40 transition-colors">
                        <p class="text-xs font-bold text-gray-800">Titik Temu Kampus</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Atur lokasi COD aman di lingkungan UPNVJ</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const setStat = (id, val, hintText) => {
                const el = document.getElementById(id);
                if (el) {
                    el.textContent = val;
                    if (hintText && el.nextElementSibling) el.nextElementSibling.textContent = hintText;
                }
            };

            try {
                const res = await window.adminFetch('{{ route('api.admin.dashboard') }}');
                const d = res.data;

                setStat('stat-users-total', d.users.total, `${d.users.active} aktif · ${d.users.suspended} suspended`);
                setStat('stat-products-total', d.products.total, `${d.products.available} tersedia · ${d.products.sold} terjual`);
                setStat('stat-reports-pending', d.reports.pending, `${d.reports.total} total laporan masuk`);
                setStat('stat-categories-total', d.categories.total);
                setStat('stat-mp-total', d.meeting_points.total, `${d.meeting_points.active} titik aktif`);
                setStat('stat-orders-total', d.orders.total);

                const tbody = document.getElementById('recent-reports-body');
                if (!d.recent_reports || d.recent_reports.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-xs text-gray-400">Belum ada laporan masuk.</td></tr>';
                    return;
                }

                const badgeMap = {
                    pending: 'bg-amber-50 text-amber-700',
                    reviewed: 'bg-blue-50 text-blue-700',
                    resolved: 'bg-emerald-50 text-[#127A3E]',
                    rejected: 'bg-gray-100 text-gray-600',
                };

                tbody.innerHTML = d.recent_reports.map(r => {
                    const target = r.product ? `Produk: ${r.product.title}` : (r.reported_user ? `User: ${r.reported_user.name}` : '-');
                    const badge = badgeMap[r.status] || 'bg-gray-100 text-gray-600';
                    return `
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5 font-semibold text-gray-800">${r.reporter?.name ?? 'Anonim'}</td>
                            <td class="px-5 py-3.5 text-gray-600">${target}</td>
                            <td class="px-5 py-3.5 text-gray-600">${r.reason}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize ${badge}">${r.status}</span>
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