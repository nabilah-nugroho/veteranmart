<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Produk Saya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/features/transactions.css', 'resources/css/features/my-products.css', 'resources/js/features/my-products.js'])
</head>
<body>
    <x-dashboard-navbar />

    <main class="seller-container">
        <header class="page-header">
            <h1>Produk Saya</h1>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </header>

        <x-alert id="feedback-alert" class="hidden" />
        <x-loading id="products-loading" />
        <x-empty-state id="products-empty" class="hidden" title="Belum ada produk" message="Mulai tambahkan produk pertamamu sekarang." />

        <section id="my-products-grid" class="products-grid" aria-label="Daftar Produk"></section>
        <nav id="seller-pagination" aria-label="Halaman produk"></nav>
    </main>

    <x-confirmation-modal 
        id="delete-product-modal" 
        title="Hapus Produk?" 
        message="Produk dan semua gambarnya akan dihapus permanen." 
        confirm-text="Ya, Hapus" 
    />
</body>
</html>