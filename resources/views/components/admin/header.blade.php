<header class="bg-white border-b border-gray-200/90 h-16 px-6 lg:px-10 flex items-center justify-between sticky top-0 z-30">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
        <img src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" alt="VeteranMart" class="w-8 h-8 object-contain" />
        <span class="font-extrabold text-[#127A3E] text-xl tracking-tight">VeteranMart</span>
        <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5EE] text-[#127A3E]">
            Admin panel
        </span>
    </a>

    <div class="flex items-center gap-3">
        <span class="text-sm font-semibold">{{ auth()->user()?->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button type="submit" variant="secondary">Keluar</x-button>
        </form>
    </div>
</header>
