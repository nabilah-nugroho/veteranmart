@props(['productId' => null])

<div class="image-uploader" id="image-uploader" data-product-id="{{ $productId }}">
    <label for="image-input" class="uploader-dropzone">
        <span class="uploader-title">Klik atau seret gambar ke sini</span>
        <span class="uploader-hint">Format: JPG, JPEG, PNG, WEBP (Maks. 2MB per file)</span>
        <input 
            type="file" 
            id="image-input" 
            name="images[]" 
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" 
            multiple 
            class="sr-only"
        >
    </label>
    <x-form-error name="images" id="image-upload-error" />
</div>