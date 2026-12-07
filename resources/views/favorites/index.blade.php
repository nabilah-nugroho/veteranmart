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
<div class="tx-shell" data-tx-page="favorites">
    <div class="tx-header">
        <h1 class="tx-title">Produk Favorit</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('cart.index') }}" class="vm-btn vm-btn-secondary">Lihat Keranjang</a>
            <a href="{{ route('orders.index') }}" class="vm-btn vm-btn-secondary">Daftar Order</a>
        </div>
    </div>

    <x-loading id="favorites-loading" text="Memuat produk favorit..." />
    <x-alert id="favorites-alert" type="error" class="tx-hidden" />

    <div id="favorites-grid" class="tx-favorites-grid tx-hidden"></div>

    <x-empty-state
        id="favorites-empty"
        class="tx-hidden"
        title="Belum ada produk favorit"
        description="Tambahkan produk ke favorit agar mudah ditemukan kembali."
    >
        <a href="{{ route('catalog.index') }}" class="vm-btn vm-btn-primary">Jelajahi Produk</a>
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
