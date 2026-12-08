@extends('layouts.dashboard', ['title' => 'Dashboard · VeteranMart'])

@section('content')
@php
    $metrics = [
        'products_count' => 'Produk Aktif',
        'favorites_count' => 'Produk Favorit',
        'active_orders_count' => 'Pesanan Berjalan',
        'sold_products_count' => 'Produk Terjual',
    ];
    $priceMetrics = [
        'average_price' => 'Harga Rata-rata',
        'lowest_price' => 'Harga Terendah',
        'highest_price' => 'Harga Tertinggi',
    ];
    $statuses = [
        'pending' => ['Menunggu', 'bg-amber-50 text-amber-800'],
        'confirmed' => ['Dikonfirmasi', 'bg-sky-50 text-sky-800'],
        'processing' => ['Diproses', 'bg-blue-50 text-blue-800'],
        'completed' => ['Selesai', 'bg-green-50 text-green-800'],
        'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-800'],
        'rejected' => ['Ditolak', 'bg-red-50 text-red-800'],
    ];
@endphp

<div class="min-h-[calc(100vh-72px)] bg-white text-[#102b20]">
    <div class="mx-auto max-w-screen-2xl space-y-6 px-2 min-[320px]:px-4 py-6 sm:px-8 lg:py-8">
        <section class="flex flex-col items-stretch min-[420px]:flex-row min-[420px]:items-center justify-between gap-3 rounded-3xl bg-[#e9f6ec] px-3 min-[320px]:px-5 py-6 sm:px-10">
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-[#096637] sm:text-sm">Dashboard Mahasiswa UPNVJ</p>
                <h1 class="mt-2 text-2xl min-[320px]:text-3xl leading-tight font-extrabold tracking-tight break-words sm:text-4xl">Halo, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-slate-600 sm:text-lg">Kelola produk dan transaksi kampusmu.</p>
                <div class="mt-5 grid gap-2 min-[320px]:flex min-[320px]:flex-wrap">
                    <a href="{{ route('seller.products.create') }}" class="vm-btn vm-btn-primary">+ Jual Produk</a>
                    <a href="{{ route('seller.products.index') }}" class="vm-btn vm-btn-secondary">Lihat Produk</a>
                </div>
            </div>
            <img src="{{ asset('assets/image_1_c02429d4.png') }}" alt="" class="self-center h-20 w-20 min-[420px]:h-24 shrink-0 object-contain sm:h-44 sm:w-44 lg:mr-6 lg:h-48 lg:w-52">
        </section>

        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div class="grid grid-cols-1 min-[320px]:grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            @foreach ($metrics as $key => $label)
                <x-summary-card :label="$label" :value="$stats[$key]" :stat-key="$key" />
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
            @foreach ($priceMetrics as $key => $label)
                <x-summary-card
                    :label="$label"
                    :value="'Rp' . number_format((float) ($stats[$key] ?? 0), 0, ',', '.')"
                    :stat-key="$key"
                />
            @endforeach
        </div>

        <div class="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-[minmax(0,2.15fr)_minmax(0,1fr)]">
            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Transaksi Terbaru</h2>
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-green-800 hover:underline">Lihat semua <span aria-hidden="true">›</span></a>
                </div>
                <p class="mt-1 text-sm text-slate-600">Ringkasan 5 transaksi terakhir kamu di VeteranMart.</p>
                @if ($recentOrders)
                    <div class="mt-5 overflow-x-auto">
                        <table class="dashboard-orders w-full text-left text-sm" aria-label="Transaksi terbaru">
                            <thead class="bg-[#e9f5eb]">
                                <tr>
                                    @foreach (['Produk', 'Jenis', 'Total', 'Status'] as $heading)
                                        <th scope="col" class="px-3 py-3 font-bold first:rounded-l-xl last:rounded-r-xl">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 border-b border-slate-200">
                                @foreach ($recentOrders as $order)
                                    @php([$label, $color] = $statuses[$order['status']] ?? [ucfirst($order['status']), 'bg-slate-100 text-slate-700'])
                                    <tr>
                                        <th scope="row" class="px-3 py-4 font-bold"><a class="hover:underline" href="{{ route('orders.show', $order['id']) }}">{{ $order['product_title'] }}</a></th>
                                        <td class="px-3 py-4"><span aria-hidden="true" class="sm:hidden text-slate-600">Jenis</span><span class="rounded-full bg-slate-100 px-2.5 py-1">{{ $order['role'] === 'seller' ? 'Penjualan' : 'Pembelian' }}</span></td>
                                        <td class="px-3 py-4 sm:whitespace-nowrap"><span aria-hidden="true" class="sm:hidden text-slate-600">Total</span><span>Rp{{ number_format($order['total_price'], 0, ',', '.') }}</span></td>
                                        <td class="px-3 py-4"><span aria-hidden="true" class="sm:hidden text-slate-600">Status</span><span class="rounded-full px-2.5 py-1 {{ $color }}">{{ $label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="mt-5 rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center">
                        <p class="text-sm font-semibold">Belum ada transaksi terbaru</p>
                        <a class="mt-2 inline-block text-sm font-bold text-green-800 hover:underline" href="{{ route('catalog.index') }}">Jelajahi Katalog</a>
                    </div>
                @endif
            </section>

            <section class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Profil Kamu</h2>
                <div class="my-3 flex flex-wrap items-center gap-4">
                    <span aria-hidden="true" class="grid size-14 shrink-0 place-items-center rounded-full bg-[#e9f5eb] text-2xl font-bold text-green-800">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <p class="min-w-0 font-bold break-words sm:text-lg">{{ $user->name }}</p>
                </div>
                <dl class="mb-4 divide-y divide-slate-200 border-y border-slate-200 text-sm">
                    @foreach (['Fakultas' => $user->faculty, 'Program Studi' => $user->study_program] as $field => $value)
                        <div class="grid grid-cols-1 gap-1 min-[320px]:grid-cols-[2fr_3fr] min-[320px]:gap-3 py-2">
                            <dt class="text-slate-600">{{ $field }}</dt>
                            <dd class="font-medium break-words">{{ $value ?: 'Belum diisi' }}</dd>
                        </div>
                    @endforeach
                </dl>
                <a href="{{ route('profile.show') }}" class="vm-btn vm-btn-primary mt-auto w-full">Kelola Profil</a>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script type="module">
        {!! file_get_contents(resource_path('js/features/dashboard.js')) !!}
    </script>
@endpush