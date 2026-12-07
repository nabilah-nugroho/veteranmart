// resources/js/features/notifications.js

const POLL_INTERVAL_MS = 30000;

// Samakan dengan contoh JSON vmart19; tidak aktif jika data-use-fixture="false".
const VMART19_FIXTURE = {
  unread_count: 4,
  data: [
    {
      id: '1',
      type: 'order',
      message: 'Pesanan baru masuk pada toko Anda.',
      url: '/orders/1',
      read_at: null,
      created_at: '2026-12-08T02:00:00Z',
    },
    {
      id: '2',
      type: 'review',
      message: 'Pembeli memberikan ulasan baru pada produk.',
      url: '/products/1#reviews',
      read_at: null,
      created_at: '2026-12-08T01:30:00Z',
    },
    {
      id: '3',
      type: 'chat',
      message: 'Anda menerima pesan baru di percakapan.',
      url: '/chats/1',
      read_at: '2026-12-08T01:00:00Z',
      created_at: '2026-12-08T01:00:00Z',
    },
  ],
};

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  if (meta && meta.content) return meta.content;

  const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
  return match ? decodeURIComponent(match[1]) : '';
}

function createNotificationController(root) {
  const trigger = root.querySelector('[data-notif-trigger]');
  const panel = root.querySelector('[data-notif-panel]');
  const badge = root.querySelector('[data-notif-badge]');
  const listEl = root.querySelector('[data-notif-list]');
  const loadingEl = root.querySelector('[data-notif-loading]');
  const errorEl = root.querySelector('[data-notif-error]');
  const retryBtn = root.querySelector('[data-notif-retry]');
  const emptyEl = root.querySelector('[data-notif-empty]');

  if (!trigger || !panel || !badge || !listEl) return;

  const endpoint = root.dataset.notificationsEndpoint || '/api/notifications';
  const readTemplate =
    root.dataset.readEndpointTemplate || '/api/notifications/__ID__/read';
  const allowFixture = root.dataset.useFixture === 'true';

  let isOpen = false;
  let isFetching = false;
  let hasLoadedOnce = false;
  let hasSuccessfulData = false;
  let currentItems = [];
  let currentUnreadCount = 0;
  const inflightReadIds = new Set();
  let pollTimer = null;

  function updateBadge(count) {
    const safeCount = Number.isFinite(Number(count)) ? Math.max(0, Number(count)) : 0;
    currentUnreadCount = safeCount;

    if (safeCount > 0) {
      badge.textContent = String(safeCount);
      badge.classList.remove('hidden');
    } else {
      badge.textContent = '0';
      badge.classList.add('hidden');
    }
  }

  function setPanelState({ loading = false, error = false, empty = false }) {
    if (loadingEl) loadingEl.classList.toggle('hidden', !loading);
    if (errorEl) errorEl.classList.toggle('hidden', !error);
    if (emptyEl) emptyEl.classList.toggle('hidden', !empty);
    listEl.classList.toggle('hidden', loading || error || empty);
  }

  function renderItems(items) {
    listEl.innerHTML = '';

    items.forEach((item) => {
      const isUnread = !item.read_at;
      const li = document.createElement('li');

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.dataset.notifId = String(item.id);
      btn.dataset.notifType = String(item.type || '');
      btn.className = [
        'flex w-full items-start gap-3 px-4 py-3 text-left transition focus:outline-none focus:bg-blue-50',
        isUnread
          ? 'bg-blue-50/70 font-semibold text-gray-900 hover:bg-blue-100/70'
          : 'bg-white font-normal text-gray-600 hover:bg-gray-50',
      ].join(' ');

      const dot = document.createElement('span');
      dot.className = [
        'mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full',
        isUnread ? 'bg-blue-600' : 'bg-transparent border border-gray-300',
      ].join(' ');
      dot.setAttribute('aria-hidden', 'true');

      const content = document.createElement('div');
      content.className = 'min-w-0 flex-1';

      const msg = document.createElement('p');
      msg.className = 'text-sm break-words';
      msg.textContent = item.message || 'Notifikasi baru';

      content.appendChild(msg);
      btn.appendChild(dot);
      btn.appendChild(content);

      btn.addEventListener('click', () => handleItemClick(item));

      li.appendChild(btn);
      listEl.appendChild(li);
    });
  }

  async function fetchNotificationsFromApi() {
    const res = await fetch(endpoint, {
      method: 'GET',
      credentials: 'same-origin',
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }

    return res.json();
  }

  async function loadNotifications({ showLoadingIfFirst = false } = {}) {
    if (isFetching) return;
    isFetching = true;

    const isInitialAttempt = !hasLoadedOnce;
    if (isInitialAttempt && showLoadingIfFirst) {
      setPanelState({ loading: true });
    }

    try {
      let payload;
      try {
        payload = await fetchNotificationsFromApi();
      } catch (apiError) {
        if (allowFixture) {
          payload = VMART19_FIXTURE;
        } else {
          throw apiError;
        }
      }

      const items = Array.isArray(payload?.data) ? payload.data : [];
      const unreadCount =
        typeof payload?.unread_count === 'number'
          ? payload.unread_count
          : items.filter((i) => !i.read_at).length;

      currentItems = items;
      hasLoadedOnce = true;
      hasSuccessfulData = true;

      updateBadge(unreadCount);

      if (items.length === 0) {
        setPanelState({ empty: true });
      } else {
        renderItems(items);
        setPanelState({ empty: false });
      }
    } catch (_) {
      hasLoadedOnce = true;

      if (!hasSuccessfulData) {
        setPanelState({ error: true });
      } else if (currentItems.length > 0) {
        renderItems(currentItems);
        setPanelState({ empty: false });
      }
    } finally {
      isFetching = false;
    }
  }

  async function handleItemClick(item) {
    const targetUrl = item.url;
    const isUnread = !item.read_at;

    if (!isUnread) {
      if (targetUrl) {
        window.location.assign(targetUrl);
      }
      return;
    }

    const itemId = String(item.id);
    if (inflightReadIds.has(itemId)) {
      return;
    }

    inflightReadIds.add(itemId);

    try {
      const readUrl = readTemplate.replace('__ID__', encodeURIComponent(itemId));
      const csrfToken = getCsrfToken();

      const res = await fetch(readUrl, {
        method: 'PATCH',
        credentials: 'same-origin',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
      });

      if (!res.ok) {
        throw new Error(`PATCH failed: ${res.status}`);
      }

      const data = await res.json().catch(() => ({}));

      item.read_at = data?.read_at || new Date().toISOString();
      const nextUnread =
        typeof data?.unread_count === 'number'
          ? data.unread_count
          : Math.max(0, currentUnreadCount - 1);

      updateBadge(nextUnread);
      renderItems(currentItems);

      if (targetUrl) {
        window.location.assign(targetUrl);
      }
    } catch (_) {
      updateBadge(currentUnreadCount);
      renderItems(currentItems);
    } finally {
      inflightReadIds.delete(itemId);
    }
  }

  function openPanel() {
    isOpen = true;
    panel.classList.remove('hidden');
    trigger.setAttribute('aria-expanded', 'true');
    loadNotifications({ showLoadingIfFirst: !hasSuccessfulData });
  }

  function closePanel() {
    if (!isOpen) return;
    isOpen = false;
    panel.classList.add('hidden');
    trigger.setAttribute('aria-expanded', 'false');
  }

  function togglePanel() {
    if (isOpen) {
      closePanel();
    } else {
      openPanel();
    }
  }

  function startPolling() {
    stopPolling();
    pollTimer = window.setInterval(() => {
      if (!document.hidden) {
        loadNotifications();
      }
    }, POLL_INTERVAL_MS);
  }

  function stopPolling() {
    if (pollTimer) {
      window.clearInterval(pollTimer);
      pollTimer = null;
    }
  }

  trigger.addEventListener('click', (e) => {
    e.stopPropagation();
    togglePanel();
  });

  if (retryBtn) {
    retryBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      loadNotifications({ showLoadingIfFirst: true });
    });
  }

  document.addEventListener('click', (e) => {
    if (isOpen && !root.contains(e.target)) {
      closePanel();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isOpen) {
      closePanel();
      trigger.focus();
    }
  });

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      loadNotifications();
    }
  });

  loadNotifications({ showLoadingIfFirst: true });
  startPolling();
}

document.addEventListener('DOMContentLoaded', () => {
  const bellRoots = document.querySelectorAll('#vmart-notification-bell');
  bellRoots.forEach((root) => createNotificationController(root));
});