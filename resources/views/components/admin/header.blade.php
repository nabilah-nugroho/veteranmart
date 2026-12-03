@props(['title' => 'Dashboard', 'subtitle' => ''])

<header class="bg-white border-b border-gray-200 px-6 lg:px-8 h-16 flex items-center justify-between sticky top-0 z-20">
    <div>
        <h1 class="text-lg font-bold text-gray-900 leading-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-xs text-gray-500 hidden sm:block">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
            <p class="text-xs font-bold text-gray-800">{{ auth()->user()?->name ?? 'Admin' }}</p>
            <p class="text-[11px] text-[#127A3E] font-semibold">Administrator</p>
        </div>
        <div class="w-9 h-9 rounded-full bg-[#127A3E]/10 text-[#127A3E] font-bold text-sm flex items-center justify-center">
            {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
        </div>
    </div>
</header>