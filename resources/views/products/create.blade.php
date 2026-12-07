@extends('layouts.dashboard', ['title' => 'Tambah Produk | VeteranMart'])

@push('styles')
    @vite(['resources/css/features/transactions.css', 'resources/css/features/my-products.css'])
@endpush

@section('content')
    <div class="seller-container">
        <h1>Tambah Produk Baru</h1>
        <x-alert id="feedback-alert" class="hidden" />
        <x-product-form :categories="$categories ?? []" />
    </div>
@endsection

@push('scripts')
    @vite('resources/js/features/my-products.js')
@endpush
