@extends('layouts.dashboard', ['title' => 'Produk Saya | VeteranMart'])

@push('styles')
    @vite(['resources/css/features/transactions.css', 'resources/css/features/my-products.css'])
@endpush

@section('content')
    <div class="seller-container">
        <header class="page-header">
            <h1>Produk Saya</h1>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </header>

        <x-alert id="feedback-alert" class="hidden" />
        <x-loading id="products-loading" />
        <x-empty-state id="products-empty" class="hidden" title="Belum ada produk" message="Mulai tambahkan produk pertamamu sekarang." />

        <section id="my-products-grid" class="products-grid" aria-label="Daftar Produk"></section>
        <nav id="seller-pagination" aria-label="Halaman produk"></nav>
    </div>

    <x-confirmation-modal 
        id="delete-product-modal" 
        title="Hapus Produk?" 
        message="Produk dan semua gambarnya akan dihapus permanen." 
        confirm-text="Ya, Hapus" 
    />
@endsection

@push('scripts')
    @vite('resources/js/features/my-products.js')
@endpush
