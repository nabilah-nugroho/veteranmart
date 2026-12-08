@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard'],
        ['label' => 'Katalog', 'route' => 'catalog.index', 'pattern' => 'produk*'],
        ['label' => 'Produk Saya', 'route' => 'seller.products.index', 'pattern' => 'seller/products*'],
        ['label' => 'Favorit', 'route' => 'favorites.index', 'pattern' => 'favorites*'],
        ['label' => 'Keranjang', 'route' => 'cart.index', 'pattern' => 'cart*'],
        ['label' => 'Pesanan', 'route' => 'orders.index', 'pattern' => 'orders*'],
        ['label' => 'Chat', 'route' => 'chat.index', 'pattern' => 'chat*'],
        ['label' => 'Profil', 'route' => 'profile.show', 'pattern' => 'profile*'],
    ];
    $currentUser = auth()->user();
@endphp

<header class="sticky top-0 z-40 border-b border-[#D4E8DB] bg-white">
    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-2 px-3 sm:gap-4 sm:px-6 xl:px-10">
        <x-brand-logo href="{{ route('dashboard') }}" class="shrink-0 max-[319px]:[&>span]:sr-only" />

        <nav aria-label="Navigasi dashboard" class="hidden items-center gap-1 xl:flex">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-[#EFFAF3] text-[#08733F]' => request()->is($link['pattern']),
                        'text-[#527064] hover:bg-[#F5FAF6] hover:text-[#08733F]' => ! request()->is($link['pattern']),
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            @if ($currentUser?->role === 'admin')
                <a
                    href="{{ url('/admin') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-[#EFFAF3] text-[#08733F]' => request()->is('admin*'),
                        'text-[#527064] hover:bg-[#F5FAF6] hover:text-[#08733F]' => ! request()->is('admin*'),
                    ])
                >
                    Admin
                </a>
            @endif
        </nav>

        @if ($currentUser && $currentUser->role !== 'admin' && $currentUser->hasVerifiedEmail())
            <div class="ml-auto shrink-0">
                <x-notification-bell />
            </div>
        @endif

        <div class="hidden items-center gap-3 xl:flex">
            <div class="text-right">
                <p class="max-w-40 truncate text-sm font-bold text-[#173D29]">{{ $currentUser?->name ?? 'Pengguna' }}</p>
                <p class="text-xs capitalize text-[#6B8B7B]">{{ $currentUser?->role ?? 'user' }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button type="submit" variant="secondary" class="px-3 py-2 text-xs">Keluar</x-button>
            </form>
        </div>

        <button
            type="button"
            data-mobile-menu-toggle
            aria-expanded="false"
            aria-controls="dashboard-mobile-menu"
            aria-label="Buka menu dashboard"
            class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-[#173D29] hover:bg-[#F5FAF6] xl:hidden"
        >
            <svg data-mobile-menu-icon="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg data-mobile-menu-icon="close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div id="dashboard-mobile-menu" data-mobile-menu-panel class="hidden max-h-[calc(100dvh-72px)] overflow-y-auto border-t border-[#D4E8DB] bg-white px-6 py-4 xl:hidden">
        <nav aria-label="Navigasi mobile dashboard" class="grid gap-1">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    data-mobile-menu-link
                    @class([
                        'rounded-lg px-3 py-2.5 text-sm font-semibold',
                        'bg-[#EFFAF3] text-[#08733F]' => request()->is($link['pattern']),
                        'text-[#527064] hover:bg-[#F5FAF6] hover:text-[#08733F]' => ! request()->is($link['pattern']),
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            @if ($currentUser?->role === 'admin')
                <a
                    href="{{ url('/admin') }}"
                    data-mobile-menu-link
                    @class([
                        'rounded-lg px-3 py-2.5 text-sm font-semibold',
                        'bg-[#EFFAF3] text-[#08733F]' => request()->is('admin*'),
                        'text-[#527064] hover:bg-[#F5FAF6] hover:text-[#08733F]' => ! request()->is('admin*'),
                    ])
                >
                    Admin
                </a>
            @endif
        </nav>

        <div class="mt-4 flex items-center justify-between border-t border-[#D4E8DB] pt-4">
            <div>
                <p class="text-sm font-bold text-[#173D29]">{{ $currentUser?->name ?? 'Pengguna' }}</p>
                <p class="text-xs capitalize text-[#6B8B7B]">{{ $currentUser?->role ?? 'user' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button type="submit" variant="secondary" class="px-3 py-2 text-xs">Keluar</x-button>
            </form>
        </div>
    </div>
</header>
