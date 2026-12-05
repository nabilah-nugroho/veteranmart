@props(['productId'])

@auth
    <a
        href="{{ route('chat.index', ['product_id' => $productId]) }}"
        class="vm-btn vm-btn-primary min-h-11"
    >
        Hubungi Penjual
    </a>
@else
    <a href="{{ route('login') }}" class="vm-btn vm-btn-primary min-h-11">
        Masuk untuk chat
    </a>
@endauth
