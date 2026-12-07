@extends('layouts.app')

@php
    $manifestPath = public_path('build/manifest.json');
    $viteManifest = file_exists($manifestPath)
        ? (json_decode((string) file_get_contents($manifestPath), true) ?? [])
        : [];
    $hasTxCssInManifest = array_key_exists('resources/css/features/transactions.css', $viteManifest);
    $hasTxJsInManifest = array_key_exists('resources/js/features/transactions.js', $viteManifest);
@endphp

@push('styles')
    @if ($hasTxCssInManifest)
        @vite('resources/css/features/transactions.css')
    @else
        <style>{!! file_get_contents(resource_path('css/features/transactions.css')) !!}</style>
    @endif
@endpush

@section('content')
<div class="tx-shell" data-tx-page="orders-index">
    <div class="tx-header">
        <h1 class="tx-title">Daftar Order</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('cart.index') }}" class="vm-btn vm-btn-secondary">Keranjang</a>
            <a href="{{ route('favorites.index') }}" class="vm-btn vm-btn-secondary">Favorit</a>
        </div>
    </div>

    <x-loading id="orders-loading" text="Memuat daftar order..." />
    <x-alert id="orders-alert" type="error" class="tx-hidden" />

    <div id="orders-list-wrap" class="tx-hidden">
        <div class="tx-orders-table-wrap vm-card">
            <table class="tx-orders-table">
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Buyer / Seller</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="orders-table-body"></tbody>
            </table>
        </div>

        <div id="orders-cards-list" class="tx-orders-cards"></div>
    </div>

    <x-empty-state
        id="orders-empty"
        class="tx-hidden"
        title="Belum ada order"
        description="Order yang Anda buat atau terima akan muncul di halaman ini."
    >
        <a href="{{ route('catalog.index') }}" class="vm-btn vm-btn-primary">Lihat Produk</a>
    </x-empty-state>
</div>
@endsection

@push('scripts')
    @if ($hasTxJsInManifest)
        @vite('resources/js/features/transactions.js')
    @else
        <script type="module">{!! file_get_contents(resource_path('js/features/transactions.js')) !!}</script>
    @endif
@endpush
