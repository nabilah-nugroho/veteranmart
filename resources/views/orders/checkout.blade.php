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
<div class="tx-shell" data-tx-page="checkout">
    <div class="tx-header">
        <h1 class="tx-title">Checkout Pesanan</h1>
        <a href="{{ route('cart.index') }}" class="vm-btn vm-btn-secondary">Kembali ke Keranjang</a>
    </div>

    <x-loading id="checkout-loading" text="Menyiapkan data checkout..." />
    <x-alert id="checkout-alert" type="error" class="tx-hidden" />

    <div id="checkout-content" class="tx-checkout-grid tx-hidden">
        <form id="checkout-form" class="tx-checkout-form">
            <x-meeting-point-select />

            <div class="tx-field">
                <label for="checkout-meet-at" class="vm-label !mb-0">Waktu Pertemuan (Opsional)</label>
                <input type="datetime-local" id="checkout-meet-at" name="meet_at" class="vm-input">
            </div>

            <div class="tx-field">
                <label for="checkout-note" class="vm-label !mb-0">Catatan Tambahan (Opsional)</label>
                <textarea
                    id="checkout-note"
                    name="note"
                    rows="3"
                    maxlength="1000"
                    placeholder="Contoh: Ketemu di depan perpustakaan jam 13.00"
                    class="vm-input"
                ></textarea>
            </div>

            <div id="checkout-items-preview" class="space-y-2 border-t border-[#CFE2D6] pt-3"></div>

            <button type="submit" id="open-checkout-confirm-btn" class="vm-btn vm-btn-primary w-full">
                Konfirmasi &amp; Buat Order
            </button>
        </form>

        <x-order-summary cta-label="Proses Checkout" cta-id="summary-checkout-btn" />
    </div>

    <x-empty-state
        id="checkout-empty"
        class="tx-hidden"
        title="Tidak ada item untuk di-checkout"
        description="Keranjang Anda kosong. Tambahkan item sebelum melanjutkan."
    >
        <a href="{{ route('cart.index') }}" class="vm-btn vm-btn-primary">Ke Keranjang</a>
    </x-empty-state>

    <x-confirmation-modal
        id="checkout-confirmation-modal"
        title="Konfirmasi Checkout"
        message="Periksa kembali meeting point dan total pesanan sebelum membuat order."
        confirm-text="Ya, Buat Order"
        cancel-text="Periksa Lagi"
        confirm-id="confirm-checkout-submit-btn"
    />
</div>
@endsection

@push('scripts')
    @if ($hasTxJsInManifest)
        @vite('resources/js/features/transactions.js')
    @else
        <script type="module">{!! file_get_contents(resource_path('js/features/transactions.js')) !!}</script>
    @endif
@endpush