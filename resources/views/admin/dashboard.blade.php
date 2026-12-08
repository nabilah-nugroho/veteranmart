<x-admin.layout title="Ringkasan Admin" subtitle="Kelola aktivitas marketplace kampus dengan mudah.">
    <x-slot:action>
        <span class="text-xs text-gray-400 font-medium">{{ now()->translatedFormat('d M Y') }}</span>
    </x-slot:action>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <x-admin.stat-card label="Pengguna" id="stat-users-total" hint="Mahasiswa terdaftar" />
        <x-admin.stat-card label="Produk" id="stat-products-total" hint="Produk aktif" />
        <x-admin.stat-card label="Pesanan" id="stat-orders-total" hint="Total transaksi" />
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {

            try {
                const res = await window.adminFetch('{{ route('api.admin.dashboard') }}');
                const d = res.data;

                document.getElementById('stat-users-total').textContent = new Intl.NumberFormat('id-ID').format(d.users.total);
                document.getElementById('stat-products-total').textContent = new Intl.NumberFormat('id-ID').format(d.products.aktif ?? d.products.total);
                document.getElementById('stat-orders-total').textContent = new Intl.NumberFormat('id-ID').format(d.orders.total);
               
            } catch (err) {
                window.showAdminToast(err.message, 'error');
            }
        });
    </script>
    @endpush
</x-admin.layout>