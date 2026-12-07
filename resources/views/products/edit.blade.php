@extends('layouts.dashboard', ['title' => 'Edit Produk | VeteranMart'])

@push('styles')
    @vite(['resources/css/features/transactions.css', 'resources/css/features/my-products.css'])
@endpush

@section('content')
    <div class="seller-container">
        <h1>Edit Produk</h1>
        <x-alert id="feedback-alert" class="hidden" />
        <x-product-form :product="$product" :categories="$categories ?? []" />
    </div>

    <x-confirmation-modal 
        id="delete-image-modal" 
        title="Hapus Gambar?" 
        message="Gambar ini akan dihapus dari penyimpanan." 
        confirm-text="Hapus Gambar" 
    />
@endsection

@push('scripts')
    @vite('resources/js/features/my-products.js')
@endpush
