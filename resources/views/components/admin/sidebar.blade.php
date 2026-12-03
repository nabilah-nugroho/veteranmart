@php
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
        ['label' => 'Manajemen User', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*'],
        ['label' => 'Manajemen Produk', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*'],
        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*'],
        ['label' => 'Titik Temu', 'route' => 'admin.meeting-points.index', 'pattern' => 'admin.meeting-points.*'],
        ['label' => 'Laporan', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*'],
    ];
@endphp

<aside id="admin-sidebar" class="hidden md:flex md:w-64 md:flex-col bg-white border-r border-gray-200 shrink-0">
    <div class="h-16 px-6 flex items-center gap-3 border-b border-gray-100">
        <img src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" alt="VeteranMart" class="w-8 h-8 object-contain" />
        <div>
            <span class="font-extrabold text-[#127A3E] text-base tracking-tight block leading-none">VeteranMart</span>
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Admin Panel</span>
        </div>
    </div>

    <nav class="flex-1 px-3 py-5 space-y-1">
        @foreach ($navItems as $item)
            @php $active = request()->routeIs($item['pattern']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ $active ? 'bg-[#127A3E] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-100">
        <a href="{{ url('/') }}" class="flex items-center justify-center w-full px-3 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
            ← Kembali ke Marketplace
        </a>
    </div>
</aside>