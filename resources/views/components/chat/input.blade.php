<form data-chat-form class="flex items-end gap-2 border-t border-[#E7F0EA] bg-white p-3 sm:gap-3 sm:px-5 sm:py-4">
    <label for="chat-message-input" class="sr-only">Tulis pesan</label>
    <textarea id="chat-message-input" data-chat-message-input rows="1" maxlength="2000" required placeholder="Tulis pesan…" class="vm-input min-w-0 flex-1 chat-message-input min-h-11 max-h-32 resize-y py-2.5 text-sm"></textarea>
    <button type="submit" data-chat-send class="vm-btn vm-btn-primary min-h-11 min-w-11 shrink-0 px-3" aria-label="Kirim pesan">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 14-7-4 14-3-6-7-1Zm7 1 7-8" /></svg>
    </button>
</form>
