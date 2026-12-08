@php
    $navItems = [
        ['label' => 'Ringkasan', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'cube'],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'cube'],
        ['label' => 'Produk', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'icon' => 'cube'],
        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'cube'],
        ['label' => 'Meeting point', 'route' => 'admin.meeting-points.index', 'pattern' => 'admin.meeting-points.*', 'icon' => 'pin'],
        ['label' => 'Laporan', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'cube'],
    ];
@endphp

<aside id="admin-sidebar" class="w-full md:w-56 shrink-0 pt-6 md:pt-8 px-4 md:pl-8 md:pr-2">
    <details class="rounded-xl border border-gray-200 md:hidden">
        <summary class="cursor-pointer p-3 text-sm font-bold text-green-800">Menu admin</summary>
        <nav aria-label="Menu admin" class="grid gap-1 p-2">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" @if(request()->routeIs($item['pattern'])) aria-current="page" @endif
                   class="rounded-lg px-3 py-3 text-sm aria-[current=page]:bg-green-50">{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </details>
    <p class="hidden md:block px-3 mb-3 text-[10px] font-bold uppercase tracking-wider text-gray-400">
        Admin Workspace
    </p>

    <nav class="hidden md:flex md:flex-col gap-1 overflow-x-auto pb-2 md:pb-0">
        @foreach ($navItems as $item)
            @php $active = request()->routeIs($item['pattern']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition-colors {{ $active ? 'bg-[#E8F5EE] text-[#127A3E]' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                @if ($item['icon'] === 'pin')
                    <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-[#127A3E]' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
                        <circle cx="12" cy="11" r="2.2" />
                    </svg>
                @else
                    <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-[#127A3E]' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12" />
                    </svg>
                @endif
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>