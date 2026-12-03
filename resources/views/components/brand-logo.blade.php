@props(['href' => null])

<a
    href="{{ $href ?? route('landing') }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 whitespace-nowrap']) }}
>
    <img
        src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}"
        alt="VeteranMart Logo"
        class="h-9 w-auto object-contain"
    />
    <span class="text-xl font-bold tracking-tight text-[#127A3E]">VeteranMart</span>
</a>
