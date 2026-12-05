@props([
    'formId' => 'review-form',
    'orderId' => '',
])

<form id="{{ $formId }}" class="tx-review-form vm-card" {{ $attributes }}>
    <h3 class="text-base font-bold text-[#123D29]">Beri Review (Rating 1 - 5)</h3>

    @if ($orderId)
        <input type="hidden" name="order_id" value="{{ $orderId }}">
    @endif

    <div class="tx-field">
        <label for="review-rating" class="vm-label !mb-0">Rating (1 sampai 5)</label>
        <select id="review-rating" name="rating" required class="vm-input">
            <option value="">-- Pilih Rating --</option>
            <option value="1">1 - Sangat Kurang</option>
            <option value="2">2 - Kurang</option>
            <option value="3">3 - Cukup</option>
            <option value="4">4 - Bagus</option>
            <option value="5">5 - Sangat Bagus</option>
        </select>
        <p id="review-rating-error" class="vm-form-error tx-hidden"></p>
    </div>

    <div class="tx-field">
        <label for="review-comment" class="vm-label !mb-0">Komentar (Opsional)</label>
        <textarea
            id="review-comment"
            name="comment"
            rows="3"
            maxlength="1000"
            placeholder="Ceritakan pengalaman transaksi Anda..."
            class="vm-input"
        ></textarea>
        <p id="review-comment-error" class="vm-form-error tx-hidden"></p>
    </div>

    <button type="submit" class="vm-btn vm-btn-primary">
        Kirim Review
    </button>
</form>