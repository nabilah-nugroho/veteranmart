import '../../css/features/chat.css';
import { apiFetch } from '../services/api';

document.addEventListener('DOMContentLoaded', () => {
    const app = document.querySelector('[data-chat-app]');
    if (!app) return;

    const shell = app.querySelector('.chat-shell');
    const conversationList = app.querySelector('[data-conversation-list]');
    const conversationLoading = app.querySelector('[data-conversation-loading]');
    const conversationEmpty = app.querySelector('[data-conversation-empty]');
    const itemTemplate = app.querySelector('[data-conversation-item-template]');
    const messageTemplate = app.querySelector('[data-message-template]');
    const chatPlaceholder = app.querySelector('[data-chat-placeholder]');
    const chatContent = app.querySelector('[data-chat-content]');
    const messageList = app.querySelector('[data-message-list]');
    const messageLoading = app.querySelector('[data-message-loading]');
    const messageEmpty = app.querySelector('[data-message-empty]');
    const chatError = app.querySelector('[data-chat-error]');
    const currentUserId = Number(app.dataset.currentUserId);
    const messageInput = app.querySelector('[data-chat-message-input]');
    const sendButton = app.querySelector('[data-chat-send]');

    let conversations = [];
    let selectedConversation = null;
    let conversationPollBusy = false;
    let messagePollBusy = false;
    let pollingTimers = [];

    function showError(message = '') {
        chatError.textContent = message;
        chatError.classList.toggle('hidden', !message);
    }

    function formatTime(value) {
        if (!value) return '';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        return new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(date);
    }

    function conversationPartner(conversation) {
        const isBuyer = Number(conversation.buyer?.id) === currentUserId;
        return isBuyer ? conversation.seller : conversation.buyer;
    }

    function renderConversations() {
        conversationList.replaceChildren();
        conversationEmpty.classList.toggle('hidden', conversations.length !== 0);

        conversations.forEach((conversation) => {
            const fragment = itemTemplate.content.cloneNode(true);
            const item = fragment.querySelector('[data-conversation-item]');
            const partner = conversationPartner(conversation);
            const name = partner?.name || 'Pengguna VeteranMart';
            const lastMessage = conversation.last_message;

            item.dataset.conversationId = conversation.id;
            item.setAttribute('aria-current', String(Number(conversation.id) === Number(selectedConversation?.id)));
            fragment.querySelector('[data-conversation-avatar]').textContent = name.trim().charAt(0).toUpperCase();
            fragment.querySelector('[data-conversation-name]').textContent = name;
            fragment.querySelector('[data-conversation-product]').textContent = conversation.product?.title || conversation.order?.code || 'Percakapan';
            fragment.querySelector('[data-conversation-preview]').textContent = lastMessage?.body || 'Belum ada pesan';
            fragment.querySelector('[data-conversation-time]').textContent = formatTime(conversation.last_message_at || conversation.created_at);

            const badge = fragment.querySelector('[data-unread-badge]');
            const unreadCount = Number(conversation.unread_count || 0);
            if (unreadCount > 0 && Number(conversation.id) !== Number(selectedConversation?.id)) {
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
                badge.classList.remove('hidden');
            }

            conversationList.appendChild(fragment);
        });
    }

    function renderMessages(messages) {
        messageList.replaceChildren();
        const ordered = [...messages].sort((left, right) => Number(left.id) - Number(right.id));
        messageEmpty.classList.toggle('hidden', ordered.length > 0);

        ordered.forEach((message) => {
            const fragment = messageTemplate.content.cloneNode(true);
            const article = fragment.querySelector('[data-message]');
            const bubble = fragment.querySelector('.chat-bubble');
            const isOwn = Number(message.sender?.id) === currentUserId;

            article.classList.toggle('justify-end', isOwn);
            bubble.classList.toggle('is-own', isOwn);
            fragment.querySelector('[data-message-body]').textContent = message.body || '';
            fragment.querySelector('[data-message-time]').textContent = formatTime(message.created_at);

            const readIndicator = fragment.querySelector('[data-message-read]');
            if (isOwn && message.read_at) readIndicator.classList.remove('hidden');
            messageList.appendChild(fragment);
        });

        messageList.scrollTop = messageList.scrollHeight;
    }

    function setMobileChatOpen(isOpen) {
        shell.classList.toggle('is-chat-open', isOpen);
    }

    async function loadConversations({ quiet = false } = {}) {
        if (conversationPollBusy) return;
        conversationPollBusy = true;
        if (!quiet && conversations.length === 0) conversationLoading.classList.remove('hidden');

        try {
            const response = await apiFetch('/api/conversations');
            conversations = response.data || [];
            renderConversations();

            if (selectedConversation) {
                const updated = conversations.find((item) => Number(item.id) === Number(selectedConversation.id));
                if (updated) selectedConversation = updated;
                renderConversations();
            }
            showError();
        } catch (error) {
            showError(error.message || 'Percakapan gagal dimuat. Coba lagi.');
        } finally {
            conversationLoading.classList.add('hidden');
            conversationPollBusy = false;
        }
    }

    async function loadMessages({ quiet = false } = {}) {
        if (!selectedConversation || messagePollBusy) return;
        messagePollBusy = true;
        if (!quiet) messageLoading.classList.remove('hidden');

        try {
            const response = await apiFetch(`/api/conversations/${selectedConversation.id}/messages`);
            renderMessages(response.data || []);
            showError();
            await loadConversations({ quiet: true });
        } catch (error) {
            showError(error.message || 'Pesan gagal dimuat. Coba lagi.');
        } finally {
            messageLoading.classList.add('hidden');
            messagePollBusy = false;
        }
    }

    async function selectConversation(conversation, { updateUrl = true } = {}) {
        selectedConversation = conversation;
        renderConversations();
        chatPlaceholder.classList.add('hidden');
        chatContent.classList.remove('hidden');
        chatContent.classList.add('flex');
        setMobileChatOpen(true);

        const partner = conversationPartner(conversation);
        app.querySelector('[data-chat-name]').textContent = partner?.name || 'Pengguna VeteranMart';
        app.querySelector('[data-chat-role]').textContent = Number(conversation.buyer?.id) === currentUserId ? 'Seller' : 'Buyer';
        const productContext = app.querySelector('[data-product-context]');
        const productTitle = conversation.product?.title || conversation.order?.code || '';
        productContext.classList.toggle('hidden', !productTitle);
        app.querySelector('[data-product-title]').textContent = productTitle;
        messageList.replaceChildren();

        if (updateUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('conversation', conversation.id);
            url.searchParams.delete('product_id');
            history.replaceState({}, '', url);
        }

        await loadMessages();
    }

    async function startConversation(productId) {
        try {
            const response = await apiFetch('/api/conversations', {
                method: 'POST',
                body: JSON.stringify({ product_id: Number(productId) }),
            });
            const conversation = response.data;
            await loadConversations({ quiet: true });
            await selectConversation(conversation);
        } catch (error) {
            showError(error.payload?.errors?.product_id?.[0] || error.message || 'Chat dengan seller gagal dimulai.');
        }
    }

    app.querySelector('[data-chat-back]').addEventListener('click', () => setMobileChatOpen(false));

    app.querySelector('[data-chat-form]').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!selectedConversation || sendButton.disabled) return;
        const body = messageInput.value.trim();
        if (!body) {
            messageInput.focus();
            return;
        }

        sendButton.disabled = true;
        try {
            await apiFetch(`/api/conversations/${selectedConversation.id}/messages`, {
                method: 'POST',
                body: JSON.stringify({ body }),
            });
            messageInput.value = '';
            await loadMessages();
        } catch (error) {
            showError(error.payload?.errors?.body?.[0] || error.message || 'Pesan gagal dikirim.');
        } finally {
            sendButton.disabled = false;
            messageInput.focus();
        }
    });

    app.querySelector('[data-conversation-list]').addEventListener('click', (event) => {
        const item = event.target.closest('[data-conversation-item]');
        if (!item) return;
        const conversation = conversations.find((entry) => Number(entry.id) === Number(item.dataset.conversationId));
        if (conversation) selectConversation(conversation);
    });

    async function initialize() {
        await loadConversations();
        const params = new URLSearchParams(window.location.search);
        const productId = params.get('product_id');
        const conversationId = params.get('conversation');

        if (productId) {
            await startConversation(productId);
            return;
        }

        if (conversationId) {
            try {
                const listed = conversations.find((item) => Number(item.id) === Number(conversationId));
                const conversation = listed ?? (await apiFetch(`/api/conversations/${encodeURIComponent(conversationId)}`)).data;
                await selectConversation(conversation, { updateUrl: false });
            } catch (error) {
                showError(error.message || 'Percakapan gagal dibuka.');
            }
        }
    }

    initialize();
    pollingTimers.push(window.setInterval(() => loadConversations({ quiet: true }), 6000));
    pollingTimers.push(window.setInterval(() => loadMessages({ quiet: true }), 4000));

    window.addEventListener('pagehide', () => pollingTimers.forEach(window.clearInterval), { once: true });
});
