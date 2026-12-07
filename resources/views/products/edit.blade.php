<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/features/transactions.css', 'resources/css/features/my-products.css', 'resources/js/features/my-products.js'])
</head>
<body>
    <x-dashboard-navbar />
    <main class="seller-container">
        <h1>Edit Produk</h1>
        <x-alert id="feedback-alert" class="hidden" />
        <x-product-form :product="$product" :categories="$categories ?? []" />
    </main>

    <x-confirmation-modal 
        id="delete-image-modal" 
        title="Hapus Gambar?" 
        message="Gambar ini akan dihapus dari penyimpanan." 
        confirm-text="Hapus Gambar" 
    />
</body>
</html>