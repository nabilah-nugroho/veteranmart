@props(['value', 'label'])

<div class="vm-stat-card max-[320px]:flex-col max-[320px]:gap-2 max-[320px]:px-3 max-[320px]:text-center">
    <div class="vm-stat-icon" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
            <path d="M4 5.5C4 4.12 5.12 3 6.5 3H17.5C18.88 3 20 4.12 20 5.5V14.5C20 15.88 18.88 17 17.5 17H9.2L5.1 20.4C4.65 20.77 4 20.45 4 19.87V5.5Z" fill="white" fill-opacity="0.92" />
            <rect x="7.5" y="7.5" width="9" height="1.7" rx="0.85" fill="#63D170" />
            <rect x="7.5" y="10.8" width="6.5" height="1.7" rx="0.85" fill="#63D170" />
        </svg>
    </div>
    <div>
        <div class="text-[32px] font-bold leading-none whitespace-nowrap tabular-nums text-[#127A3E]">{{ $value }}</div>
        <div class="mt-1.5 text-xs font-medium text-[#6B7280]">{{ $label }}</div>
    </div>
</div>
