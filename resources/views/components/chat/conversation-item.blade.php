<button type="button" data-conversation-item class="chat-conversation-item w-full border-b border-[#EEF4F0] px-4 py-3 text-left transition hover:bg-[#F8FCF9] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#127A3E] sm:px-5">
    <span class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EFFAF3] text-sm font-extrabold text-[#127A3E]" data-conversation-avatar></span>
        <span class="min-w-0 flex-1">
            <span class="flex items-center justify-between gap-2">
                <span data-conversation-name class="truncate text-sm font-bold text-[#173D29]"></span>
                <span data-conversation-time class="shrink-0 text-[10px] text-[#8AA398]"></span>
            </span>
            <span data-conversation-product class="mt-0.5 block truncate text-xs text-[#527064]"></span>
            <span class="mt-1 flex items-center justify-between gap-2">
                <span data-conversation-preview class="truncate text-xs text-[#6B8B7B]"></span>
                <x-chat.unread-badge />
            </span>
        </span>
    </span>
</button>
