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
<div
    class="tx-shell"
    data-tx-page="orders-show"
    data-order-id="{{ request()->route('order') }}"
    data-current-user-id="{{ auth()->id() }}"
>
    <div class="tx-header">
        <h1 class="tx-title">Detail Order</h1>
        <a href="{{ route('orders.index') }}" class="vm-btn vm-btn-secondary">Kembali ke Daftar Order</a>
    </div>

    <x-loading id="order-detail-loading" text="Memuat detail order..." />
    <x-alert id="order-detail-alert" type="error" class="tx-hidden" />

    <div id="order-detail-content" class="space-y-5 tx-hidden">
        <div class="vm-card p-4 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs text-[#527064]">Kode Order</p>
                    <h2 id="order-code" class="text-lg font-bold text-[#123D29]">-</h2>
                </div>
                <div id="order-status-slot">
                    <x-order-status-badge status="pending" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm">
                <div>
                    <span class="text-[#527064]">Buyer:</span>
                    <span id="order-buyer-name" class="font-semibold text-[#123D29]">-</span>
                </div>
                <div>
                    <span class="text-[#527064]">Seller:</span>
                    <span id="order-seller-name" class="font-semibold text-[#123D29]">-</span>
                </div>
                <div>
                    <span class="text-[#527064]">Meeting Point:</span>
                    <span id="order-meeting-point" class="font-semibold text-[#123D29]">-</span>
                </div>
                <div>
                    <span class="text-[#527064]">Total Harga:</span>
                    <span id="order-total-price" class="vm-price">Rp0</span>
                </div>
            </div>

            <div id="order-status-actions" class="pt-3 border-t border-[#CFE2D6] flex flex-wrap gap-2"></div>
        </div>

        <div class="vm-card p-4">
            <h3 class="text-base font-bold text-[#123D29] mb-3">Item Pesanan</h3>
            <div id="order-items-list" class="space-y-2"></div>
        </div>

        <div id="order-review-section" class="scroll-mt-20 grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
            <x-review-list />
            <div id="order-review-form-wrap" class="tx-hidden">
                <x-review-form />
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if ($hasTxJsInManifest)
        @vite('resources/js/features/transactions.js')
    @else
        <script type="module">{!! file_get_contents(resource_path('js/features/transactions.js')) !!}</script>
    @endif
@endpush
