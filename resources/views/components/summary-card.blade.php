@props(['label', 'value' => 0, 'statKey' => ''])

<div class="flex min-w-0 flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-nowrap sm:gap-4 sm:p-5">
    <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-2xl bg-[#e9f5e9] text-[#126b36] sm:size-14">
        <svg class="size-6 sm:size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            @switch($statKey)
                @case('favorites_count')
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0l-1 1-1-1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                    @break
                @case('active_orders_count')
                    <path d="M2 3h3l3 13h12l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/>
                    @break
                @case('sold_products_count')
                    <path d="M3 10l2-7h14l2 7M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9 10l1-7m5 7-1-7M4 13v8h16v-8"/>
                    @break
                @default
                    <path d="m12 2 9 5v10l-9 5-9-5V7l9-5Zm0 10 9-5m-9 5L3 7m9 5v10"/>
            @endswitch
        </svg>
    </span>
    <div>
        <p class="text-3xl leading-none font-extrabold tracking-tight text-green-800 sm:text-4xl" data-stat="{{ $statKey }}">{{ number_format((int) $value, 0, ',', '.') }}</p>
        <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ $label }}</p>
    </div>
</div>
