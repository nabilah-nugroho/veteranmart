<header class="bg-white border-b border-gray-200/90 h-16 px-6 lg:px-10 flex items-center justify-between sticky top-0 z-30">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
        <img src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" alt="VeteranMart" class="w-8 h-8 object-contain" />
        <span class="font-extrabold text-[#127A3E] text-xl tracking-tight">VeteranMart</span>
        <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5EE] text-[#127A3E]">
            Admin panel
        </span>
    </a>

    <div class="relative">
        <a href="{{ url('/') }}" title="Kembali ke Marketplace"
           class="inline-flex items-center gap-2 rounded-full bg-gray-100 hover:bg-gray-200/80 px-3.5 py-1.5 text-xs font-bold text-gray-800 transition-colors">
            <span>{{ auth()->user()?->name ?? 'Admin' }}</span>
            <svg class="w-3.5 h-3.5 text-[#127A3E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </a>
    </div>
</header>