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
<div class="tx-shell" data-tx-page="cart">
    <div class="tx-header">
        <h1 class="tx-title">Keranjang Belanja</h1>
        <div class="flex flex-wrap gap-2">
            <button type="button" id="clear-cart-btn" class="vm-btn vm-btn-danger">Kosongkan Keranjang</button>
            <a href="{{ route('orders.index') }}" class="vm-btn vm-btn-secondary">Daftar Order</a>
        </div>
    </div>

    <x-loading id="cart-loading" text="Memuat isi keranjang..." />
    <x-alert id="cart-alert" type="error" class="tx-hidden" />

    <div id="cart-layout" class="tx-cart-layout tx-hidden">
        <div id="cart-items-container" class="tx-cart-list"></div>
        <x-order-summary
            cta-label="Lanjut ke Checkout"
            :cta-href="route('orders.checkout')"
        />
    </div>

    <x-empty-state
        id="cart-empty"
        class="tx-hidden"
        title="Keranjang masih kosong"
        description="Pilih produk terlebih dahulu sebelum melakukan checkout."
    >
        <a href="{{ route('products.index') }}" class="vm-btn vm-btn-primary">Mulai Belanja</a>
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