@props(['product' => null, 'categories' => []])

<form method="POST" enctype="multipart/form-data"
      action="{{ $product ? route('seller.products.update', $product) : route('seller.products.store') }}"
      id="product-form" class="product-form" data-product-id="{{ $product?->id }}">
    @csrf
    @if ($product)
        @method('PUT')
    @endif
    <div class="form-grid">
        <div class="form-group">
            <label for="title">Judul Produk</label>
            <x-input id="title" name="title" :value="$product?->title" required />
            <x-form-error name="title" />
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <x-select id="category_id" name="category_id" :options="$categories" :selected="$product?->category_id" required />
            <x-form-error name="category_id" />
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <x-input type="number" id="price" name="price" min="1" :value="$product?->price" required />
            <x-form-error name="price" />
        </div>

        <div class="form-group">
            <label for="stock">Stok</label>
            <x-input type="number" name="stock" min="0" step="1" :value="$product?->stock ?? 1" aria-describedby="stock-hint" required />
            <p id="stock-hint" class="text-sm text-gray-600">Isi jumlah yang tersedia. Stok 0 berarti produk habis.</p>
            <x-form-error name="stock" />
        </div>

        <div class="form-group">
            <label for="condition">Kondisi</label>
            <x-select
                id="condition"
                name="condition"
                :options="['baru' => 'Baru', 'bekas' => 'Bekas']"
                :selected="$product?->condition ?? 'bekas'"
                required
            />
            <x-form-error name="condition" />
        </div>

        <div class="form-group full-width">
            <label for="description">Deskripsi Produk</label>
            <textarea id="description" name="description" rows="4" class="form-control" required>{{ $product?->description }}</textarea>
            <x-form-error name="description" />
        </div>

        <div class="form-group full-width">
            <label>Foto Produk</label>
            <x-image-uploader :product-id="$product?->id" />
            <x-image-preview />
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">Batal</a>
        <x-button type="submit" id="btn-save-product" class="btn-primary">Simpan Produk</x-button>
    </div>
</form>
