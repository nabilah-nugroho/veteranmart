@extends('layouts.dashboard', ['title' => 'Dashboard · VeteranMart'])

@section('content')
@php
    $user = $user ?? auth()->user();
    if (! isset($stats) || ! isset($recentOrders)) {
        $summaryData = app(\App\Http\Controllers\DashboardController::class)->buildSummary($user);
        $stats = $stats ?? $summaryData['stats'];
        $recentOrders = $recentOrders ?? $summaryData['recent_orders'];
    }

    $isAdmin = ($user->role ?? 'user') === 'admin';
    $catalogUrl = \Illuminate\Support\Facades\Route::has('products.index')
        ? route('products.index')
        : url('/produk');
    $createProductUrl = \Illuminate\Support\Facades\Route::has('products.create')
        ? route('products.create')
        : (\Illuminate\Support\Facades\Route::has('seller.products.create')
            ? route('seller.products.create')
            : null);
    $ordersUrl = \Illuminate\Support\Facades\Route::has('orders.index')
        ? route('orders.index')
        : null;
@endphp

<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
    {{-- Header Sambutan --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#198754]">
                Dashboard Mahasiswa UPNVJ
            </p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#212529] sm:text-3xl">
                Halo, {{ $user->name }}
            </h1>
            <p class="mt-1 text-sm text-[#6C757D]">
                {{ $isAdmin
                    ? 'Pantau ringkasan akun dan kelola profil administrator VeteranMart.'
                    : 'Kelola produk jualanmu, pantau aktivitas transaksi, dan perbarui data profil kampus.' }}
            </p>
        </div>

        @if(! $isAdmin && $createProductUrl)
            <div class="flex items-center gap-2.5">
                <a
                    href="{{ $createProductUrl }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#198754] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#146C43]"
                >
                    + Jual Produk
                </a>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-[#198754]/30 bg-[#EAF7EF] px-4 py-3 text-sm font-medium text-[#146C43]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Grid Kartu Statistik (4 Kolom Desktop, 2 Kolom Mobile) --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-summary-card
            label="Produk Aktif"
            :value="$stats['products_count'] ?? 0"
            stat-key="products_count"
        />
        <x-summary-card
            label="Produk Favorit"
            :value="$stats['favorites_count'] ?? 0"
            stat-key="favorites_count"
        />
        <x-summary-card
            label="Pesanan Berjalan"
            :value="$stats['active_orders_count'] ?? 0"
            stat-key="active_orders_count"
        />
        <x-summary-card
            label="Produk Terjual"
            :value="$stats['sold_products_count'] ?? 0"
            stat-key="sold_products_count"
        />
    </div>

    {{-- Bagian Bawah: Kartu Profil & Aktivitas Pesanan Terbaru --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri (5 Kolom): Kartu Profil Kamu --}}
        <div class="lg:col-span-5">
            <x-profile-card :user="$user" />
        </div>

        {{-- Kolom Kanan (7 Kolom): Pesanan / Aktivitas Terbaru --}}
        <section class="rounded-2xl border border-[#DEE2E6] bg-white p-5 sm:p-6 shadow-xs lg:col-span-7">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-[#212529]">Aktivitas Transaksi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[#6C757D]">
                        Ringkasan 5 transaksi terakhir kamu di VeteranMart
                    </p>
                </div>
                @if($ordersUrl)
                    <a
                        href="{{ $ordersUrl }}"
                        class="text-sm font-semibold text-[#198754] hover:text-[#146C43] hover:underline"
                    >
                        Lihat semua
                    </a>
                @endif
            </div>

            <div class="mt-4" data-recent-orders>
                @if(empty($recentOrders))
                    <div class="rounded-xl border border-dashed border-[#DEE2E6] bg-[#F8FAF9] px-4 py-8 text-center">
                        <p class="text-sm font-semibold text-[#212529]">Belum ada transaksi terbaru</p>
                        <p class="mt-1 text-xs text-[#6C757D]">
                            Mulai jelajahi katalog barang mahasiswa UPNVJ atau pasang produk pertamamu.
                        </p>
                        <a
                            href="{{ $catalogUrl }}"
                            class="mt-4 inline-flex min-h-[40px] items-center justify-center rounded-xl border border-[#198754] bg-white px-4 py-2 text-xs font-semibold text-[#198754] transition hover:bg-[#EAF7EF]"
                        >
                            Jelajahi Katalog
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-[#DEE2E6]">
                        @foreach($recentOrders as $order)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700'],
                                    'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'bg-sky-50 text-sky-700'],
                                    'processing' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700'],
                                    'completed' => ['label' => 'Selesai', 'class' => 'bg-[#EAF7EF] text-[#146C43]'],
                                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-50 text-red-700'],
                                    'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-700'],
                                ];
                                $badge = $statusMap[$order['status']] ?? ['label' => ucfirst((string) $order['status']), 'class' => 'bg-gray-100 text-gray-700'];
                            @endphp
                            <div class="flex flex-col gap-2 py-3.5 first:pt-1 last:pb-1 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs font-semibold text-[#6C757D]">{{ $order['code'] }}</p>
                                        <span class="rounded bg-[#F1F3F5] px-1.5 py-0.5 text-[10px] font-semibold uppercase text-[#495057]">
                                            {{ ($order['role'] ?? 'buyer') === 'seller' ? 'Penjualan' : 'Pembelian' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate text-sm font-bold text-[#212529]">{{ $order['product_title'] }}</p>
                                    <p class="text-xs text-[#6C757D]">
                                        {{ $order['quantity'] }} item · Rp {{ number_format($order['total_price'], 0, ',', '.') }}
                                    </p>
                                </div>
                                <span class="inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
    <script type="module">
        {!! file_get_contents(resource_path('js/features/dashboard.js')) !!}
    </script>
@endpush