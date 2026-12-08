// resources/js/features/transactions.js

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function formatRupiah(amount) {
  const value = Number(amount || 0);
  return 'Rp' + value.toLocaleString('id-ID');
}

function escapeHtml(text) {
  return String(text ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

async function apiRequest(url, options = {}) {
  const headers = {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
    ...(getCsrfToken() ? { 'X-CSRF-TOKEN': getCsrfToken() } : {}),
    ...(options.headers || {}),
  };

  const response = await fetch(url, {
    credentials: 'same-origin',
    ...options,
    headers,
  });

  const isJson = (response.headers.get('content-type') || '').includes('application/json');
  const payload = isJson ? await response.json() : null;

  if (!response.ok) {
    const error = new Error(payload?.message || 'Terjadi kesalahan saat memproses permintaan.');
    error.status = response.status;
    error.errors = payload?.errors || {};
    throw error;
  }

  return payload;
}

function setVisible(el, visible) {
  if (!el) return;
  el.classList.toggle('tx-hidden', !visible);
}

function showAlert(el, message, type = 'error') {
  if (!el) return;
  el.textContent = message;
  el.classList.remove('vm-alert-success', 'vm-alert-error');
  el.classList.add(type === 'success' ? 'vm-alert-success' : 'vm-alert-error');
  setVisible(el, true);
}

function hideAlert(el) {
  setVisible(el, false);
}

/* Modal helpers */
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) setVisible(modal, true);
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) setVisible(modal, false);
}

document.addEventListener('click', (event) => {
  const closeBtn = event.target.closest('[data-modal-close]');
  if (closeBtn) {
    closeModal(closeBtn.getAttribute('data-modal-close'));
    return;
  }

  const backdrop = event.target.classList?.contains('tx-modal-backdrop') ? event.target : null;
  if (backdrop && backdrop.id) {
    closeModal(backdrop.id);
  }
});

/* Favorite button toggle on any product card/page */
document.addEventListener('click', async (event) => {
  const favBtn = event.target.closest('[data-favorite-btn]');
  if (!favBtn) return;

  const productId = Number(favBtn.getAttribute('data-product-id'));
  const isFavorited = favBtn.getAttribute('data-favorited') === '1';
  const labelEl = favBtn.querySelector('[data-favorite-label]');

  favBtn.disabled = true;
  try {
    if (isFavorited) {
      await apiRequest(`/api/favorites/${productId}`, { method: 'DELETE' });
      favBtn.setAttribute('data-favorited', '0');
      favBtn.setAttribute('aria-pressed', 'false');
      if (labelEl) labelEl.textContent = 'Tambah Favorit';
    } else {
      await apiRequest('/api/favorites', {
        method: 'POST',
        body: JSON.stringify({ product_id: productId }),
      });
      favBtn.setAttribute('data-favorited', '1');
      favBtn.setAttribute('aria-pressed', 'true');
      if (labelEl) labelEl.textContent = 'Hapus Favorit';
    }
  } catch (err) {
    window.alert(err.message);
  } finally {
    favBtn.disabled = false;
  }
});

/* Page: Favorites */
async function initFavoritesPage() {
  const loadingEl = document.getElementById('favorites-loading');
  const alertEl = document.getElementById('favorites-alert');
  const gridEl = document.getElementById('favorites-grid');
  const emptyEl = document.getElementById('favorites-empty');

  setVisible(loadingEl, true);
  hideAlert(alertEl);

  try {
    const res = await apiRequest('/api/favorites');
    const items = Array.isArray(res?.data) ? res.data : [];

    setVisible(loadingEl, false);

    if (items.length === 0) {
      setVisible(gridEl, false);
      setVisible(emptyEl, true);
      return;
    }

    setVisible(emptyEl, false);
    setVisible(gridEl, true);

    gridEl.innerHTML = items
      .map((fav) => {
        const product = fav.product || fav;
        const productId = fav.product_id ?? product.id;
        const title = escapeHtml(product.title || `Produk #${productId}`);
        const price = formatRupiah(product.price || 0);
        const imageUrl = escapeHtml(product.image_url || product.image || '');

        return `
          <article class="tx-product-card" data-favorite-card="${productId}">
            ${imageUrl ? `<img src="${imageUrl}" alt="${title}" class="tx-product-card__img" loading="lazy">` : ''}
            <div>
              <h2 class="font-bold text-[#123D29]">${title}</h2>
              <p class="vm-price mt-1">${price}</p>
            </div>
            <div class="flex flex-wrap gap-2">
              <button
                type="button"
                class="vm-btn vm-btn-primary flex-1"
                data-add-to-cart="${productId}"
              >
                + Keranjang
              </button>
              <button
                type="button"
                class="vm-btn vm-btn-danger"
                data-remove-favorite="${productId}"
              >
                Hapus
              </button>
            </div>
          </article>
        `;
      })
      .join('');

    gridEl.onclick = async (event) => {
      const removeBtn = event.target.closest('[data-remove-favorite]');
      if (removeBtn) {
        const productId = Number(removeBtn.getAttribute('data-remove-favorite'));
        removeBtn.disabled = true;
        try {
          await apiRequest(`/api/favorites/${productId}`, { method: 'DELETE' });
          await initFavoritesPage();
        } catch (err) {
          showAlert(alertEl, err.message, 'error');
          removeBtn.disabled = false;
        }
        return;
      }

      const addCartBtn = event.target.closest('[data-add-to-cart]');
      if (addCartBtn) {
        const productId = Number(addCartBtn.getAttribute('data-add-to-cart'));
        addCartBtn.disabled = true;
        try {
          await apiRequest('/api/cart/items', {
            method: 'POST',
            body: JSON.stringify({ product_id: productId, quantity: 1 }),
          });
          showAlert(alertEl, 'Produk ditambahkan ke keranjang.', 'success');
        } catch (err) {
          showAlert(alertEl, err.message, 'error');
        } finally {
          addCartBtn.disabled = false;
        }
      }
    };
  } catch (err) {
    setVisible(loadingEl, false);
    showAlert(alertEl, err.message, 'error');
  }
}

/* Page: Cart */
function renderCartSummary(cartData) {
  const items = Array.isArray(cartData?.items) ? cartData.items : [];
  const totalItems =
    cartData?.total_items ?? items.reduce((acc, row) => acc + Number(row.quantity || 0), 0);
  const subtotal =
    cartData?.subtotal ??
    items.reduce(
      (acc, row) => acc + Number(row.product?.price || row.price || 0) * Number(row.quantity || 0),
      0,
    );

  const countEl = document.getElementById('order-summary-count');
  const subtotalEl = document.getElementById('order-summary-subtotal');
  const totalEl = document.getElementById('order-summary-total');

  if (countEl) countEl.textContent = String(totalItems);
  if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
  if (totalEl) totalEl.textContent = formatRupiah(subtotal);
}

async function initCartPage() {
  const loadingEl = document.getElementById('cart-loading');
  const alertEl = document.getElementById('cart-alert');
  const layoutEl = document.getElementById('cart-layout');
  const listEl = document.getElementById('cart-items-container');
  const emptyEl = document.getElementById('cart-empty');
  const clearBtn = document.getElementById('clear-cart-btn');

  setVisible(loadingEl, true);
  hideAlert(alertEl);

  try {
    const res = await apiRequest('/api/cart');
    const cartData = res?.data || {};
    const items = Array.isArray(cartData.items) ? cartData.items : [];

    setVisible(loadingEl, false);

    if (items.length === 0) {
      setVisible(layoutEl, false);
      setVisible(emptyEl, true);
      renderCartSummary({ items: [], total_items: 0, subtotal: 0 });
      return;
    }

    setVisible(emptyEl, false);
    setVisible(layoutEl, true);
    renderCartSummary(cartData);

    listEl.innerHTML = items
      .map((item) => {
        const product = item.product || {};
        const itemId = Number(item.id);
        const qty = Number(item.quantity || 1);
        const stock = Math.max(1, Number(product.stock ?? 99));
        const price = Number(product.price ?? item.price ?? 0);
        const title = escapeHtml(product.title || item.product_title || `Produk #${item.product_id}`);
        const imageUrl = escapeHtml(product.image_url || product.image || '');

        return `
          <article class="tx-cart-item" data-cart-row data-item-id="${itemId}">
            ${imageUrl ? `<img src="${imageUrl}" alt="${title}" class="tx-cart-item__img" loading="lazy">` : ''}
            <div class="tx-cart-item__info">
              <h3 class="font-bold text-[#123D29] truncate">${title}</h3>
              <p class="vm-price mt-1">${formatRupiah(price)}</p>
              <p class="text-xs text-[#527064] mt-0.5">Stok tersedia: ${stock}</p>
            </div>
            <div class="tx-quantity-control" data-cart-item-id="${itemId}">
              <button type="button" class="vm-btn vm-btn-secondary !px-3 !py-1.5" data-qty-action="decrement">-</button>
              <input type="number" min="1" max="${stock}" value="${qty}" data-qty-input class="vm-input !w-20 !py-1.5 !px-2 text-center text-sm">
              <button type="button" class="vm-btn vm-btn-secondary !px-3 !py-1.5" data-qty-action="increment">+</button>
              <button type="button" class="vm-btn vm-btn-danger !px-3 !py-1.5 text-xs" data-remove-cart-item="${itemId}">Hapus</button>
            </div>
          </article>
        `;
      })
      .join('');
  } catch (err) {
    setVisible(loadingEl, false);
    showAlert(alertEl, err.message, 'error');
  }

  if (clearBtn && !clearBtn.dataset.bound) {
    clearBtn.dataset.bound = '1';
    clearBtn.addEventListener('click', async () => {
      clearBtn.disabled = true;
      try {
        await apiRequest('/api/cart', { method: 'DELETE' });
        showAlert(alertEl, 'Keranjang berhasil dikosongkan.', 'success');
        await initCartPage();
      } catch (err) {
        showAlert(alertEl, err.message, 'error');
      } finally {
        clearBtn.disabled = false;
      }
    });
  }

  if (listEl && !listEl.dataset.bound) {
    listEl.dataset.bound = '1';

    const updateQty = async (itemId, nextQty) => {
      try {
        const updated = await apiRequest(`/api/cart/items/${itemId}`, {
          method: 'PATCH',
          body: JSON.stringify({ quantity: Number(nextQty) }),
        });
        renderCartSummary(updated?.data || {});
        await initCartPage();
      } catch (err) {
        showAlert(alertEl, err.message, 'error');
      }
    };

    listEl.addEventListener('click', async (event) => {
      const actionBtn = event.target.closest('[data-qty-action]');
      if (actionBtn) {
        const container = actionBtn.closest('[data-cart-item-id]');
        const itemId = Number(container.getAttribute('data-cart-item-id'));
        const input = container.querySelector('[data-qty-input]');
        const current = Number(input.value || 1);
        const delta = actionBtn.getAttribute('data-qty-action') === 'increment' ? 1 : -1;
        const nextQty = Math.max(1, current + delta);
        await updateQty(itemId, nextQty);
        return;
      }

      const removeBtn = event.target.closest('[data-remove-cart-item]');
      if (removeBtn) {
        const itemId = Number(removeBtn.getAttribute('data-remove-cart-item'));
        removeBtn.disabled = true;
        try {
          await apiRequest(`/api/cart/items/${itemId}`, { method: 'DELETE' });
          await initCartPage();
        } catch (err) {
          showAlert(alertEl, err.message, 'error');
          removeBtn.disabled = false;
        }
      }
    });

    listEl.addEventListener('change', async (event) => {
      const input = event.target.closest('[data-qty-input]');
      if (!input) return;
      const container = input.closest('[data-cart-item-id]');
      const itemId = Number(container.getAttribute('data-cart-item-id'));
      await updateQty(itemId, Math.max(1, Number(input.value || 1)));
    });
  }
}

/* Page: Checkout */
async function initCheckoutPage() {
  const loadingEl = document.getElementById('checkout-loading');
  const alertEl = document.getElementById('checkout-alert');
  const contentEl = document.getElementById('checkout-content');
  const emptyEl = document.getElementById('checkout-empty');
  const selectEl = document.getElementById('meeting_point_id');
  const previewEl = document.getElementById('checkout-items-preview');
  const formEl = document.getElementById('checkout-form');
  const summaryBtn = document.getElementById('summary-checkout-btn');
  const confirmBtn = document.getElementById('confirm-checkout-submit-btn');
  const detailsEl = document.getElementById('checkout-confirmation-modal-details');

  setVisible(loadingEl, true);
  hideAlert(alertEl);

  try {
    const [cartRes, mpRes] = await Promise.all([
      apiRequest('/api/cart'),
      apiRequest('/api/meeting-points'),
    ]);

    const cartData = cartRes?.data || {};
    const items = Array.isArray(cartData.items) ? cartData.items : [];
    const meetingPoints = Array.isArray(mpRes?.data) ? mpRes.data : [];

    setVisible(loadingEl, false);

    if (items.length === 0) {
      setVisible(contentEl, false);
      setVisible(emptyEl, true);
      return;
    }

    setVisible(emptyEl, false);
    setVisible(contentEl, true);
    renderCartSummary(cartData);

    if (selectEl) {
      selectEl.innerHTML =
        '<option value="">-- Pilih Meeting Point --</option>' +
        meetingPoints
          .map(
            (mp) =>
              `<option value="${escapeHtml(mp.id)}">${escapeHtml(mp.name)}${mp.description ? ` (${escapeHtml(mp.description)})` : ''}</option>`,
          )
          .join('');
    }

    if (previewEl) {
      previewEl.innerHTML = items
        .map((item) => {
          const title = escapeHtml(item.product?.title || item.product_title || 'Produk');
          const qty = Number(item.quantity || 1);
          const price = Number(item.product?.price ?? item.price ?? 0);
          return `<div class="flex justify-between text-sm"><span>${title} x${qty}</span><span class="vm-price">${formatRupiah(price * qty)}</span></div>`;
        })
        .join('');
    }

    const openConfirmation = () => {
      const mpText =
        selectEl && selectEl.value
          ? selectEl.options[selectEl.selectedIndex]?.textContent || '-'
          : 'Tidak dipilih';
      const noteVal = document.getElementById('checkout-note')?.value?.trim() || '-';
      const totalText = document.getElementById('order-summary-total')?.textContent || 'Rp0';

      if (detailsEl) {
        detailsEl.innerHTML = `
          <div><strong>Meeting Point:</strong> ${escapeHtml(mpText)}</div>
          <div><strong>Catatan:</strong> ${escapeHtml(noteVal)}</div>
          <div><strong>Estimasi Total:</strong> ${escapeHtml(totalText)}</div>
        `;
      }
      openModal('checkout-confirmation-modal');
    };

    formEl?.addEventListener('submit', (event) => {
      event.preventDefault();
      openConfirmation();
    });

    summaryBtn?.addEventListener('click', (event) => {
      event.preventDefault();
      openConfirmation();
    });

    confirmBtn?.addEventListener('click', async () => {
      confirmBtn.disabled = true;
      hideAlert(alertEl);

      const payload = {
        meeting_point_id: selectEl?.value ? Number(selectEl.value) : null,
        meet_at: document.getElementById('checkout-meet-at')?.value || null,
        note: document.getElementById('checkout-note')?.value?.trim() || null,
      };

      try {
        await apiRequest('/api/orders/checkout', {
          method: 'POST',
          body: JSON.stringify(payload),
        });
        closeModal('checkout-confirmation-modal');
        window.location.href = '/orders';
      } catch (err) {
        closeModal('checkout-confirmation-modal');
        showAlert(alertEl, err.message, 'error');
        confirmBtn.disabled = false;
      }
    });
  } catch (err) {
    setVisible(loadingEl, false);
    showAlert(alertEl, err.message, 'error');
  }
}

/* Page: Orders Index */
async function initOrdersIndexPage() {
  const loadingEl = document.getElementById('orders-loading');
  const alertEl = document.getElementById('orders-alert');
  const wrapEl = document.getElementById('orders-list-wrap');
  const tbodyEl = document.getElementById('orders-table-body');
  const cardsEl = document.getElementById('orders-cards-list');
  const emptyEl = document.getElementById('orders-empty');

  setVisible(loadingEl, true);
  hideAlert(alertEl);

  try {
    const res = await apiRequest('/api/orders');
    const orders = Array.isArray(res?.data) ? res.data : [];

    setVisible(loadingEl, false);

    if (orders.length === 0) {
      setVisible(wrapEl, false);
      setVisible(emptyEl, true);
      return;
    }

    setVisible(emptyEl, false);
    setVisible(wrapEl, true);

    tbodyEl.innerHTML = orders
      .map((order) => {
        const code = escapeHtml(order.code || `#${order.id}`);
        const buyerName = escapeHtml(order.buyer?.name || '-');
        const sellerName = escapeHtml(order.seller?.name || '-');
        const status = escapeHtml(order.status || 'pending');
        const total = formatRupiah(order.total_price || 0);

        return `
          <tr>
            <td class="font-semibold text-[#123D29]">${code}</td>
            <td>Buyer: ${buyerName}<br><span class="text-xs text-[#527064]">Seller: ${sellerName}</span></td>
            <td class="vm-price">${total}</td>
            <td><span class="tx-status-badge">${status}</span></td>
            <td><a href="/orders/${order.id}" class="vm-btn vm-btn-secondary !px-3 !py-1.5 text-xs">Detail</a></td>
          </tr>
        `;
      })
      .join('');

    cardsEl.innerHTML = orders
      .map((order) => {
        const code = escapeHtml(order.code || `#${order.id}`);
        const buyerName = escapeHtml(order.buyer?.name || '-');
        const sellerName = escapeHtml(order.seller?.name || '-');
        const status = escapeHtml(order.status || 'pending');
        const total = formatRupiah(order.total_price || 0);

        return `
          <article class="tx-order-card">
            <div class="flex items-center justify-between gap-2">
              <strong class="text-[#123D29]">${code}</strong>
              <span class="tx-status-badge">${status}</span>
            </div>
            <div class="text-xs text-[#527064]">Buyer: ${buyerName} • Seller: ${sellerName}</div>
            <div class="flex items-center justify-between pt-1">
              <span class="vm-price">${total}</span>
              <a href="/orders/${order.id}" class="vm-btn vm-btn-secondary !px-3 !py-1.5 text-xs">Detail</a>
            </div>
          </article>
        `;
      })
      .join('');
  } catch (err) {
    setVisible(loadingEl, false);
    showAlert(alertEl, err.message, 'error');
  }
}

/* Page: Order Show + Review */
async function initOrderShowPage(rootEl) {
  const orderId = Number(rootEl.getAttribute('data-order-id'));
  const currentUserId = Number(rootEl.getAttribute('data-current-user-id'));
  const loadingEl = document.getElementById('order-detail-loading');
  const alertEl = document.getElementById('order-detail-alert');
  const contentEl = document.getElementById('order-detail-content');
  const actionsEl = document.getElementById('order-status-actions');
  const reviewListEl = document.getElementById('review-list-container');
  const reviewEmptyEl = document.getElementById('review-list-empty');
  const reviewFormWrapEl = document.getElementById('order-review-form-wrap');
  const reviewFormEl = document.getElementById('review-form');

  setVisible(loadingEl, true);
  hideAlert(alertEl);

  try {
    const [orderRes, reviewRes] = await Promise.all([
      apiRequest(`/api/orders/${orderId}`),
      apiRequest(`/api/reviews?order_id=${orderId}`),
    ]);

    const order = orderRes?.data || {};
    const reviews = Array.isArray(reviewRes?.data) ? reviewRes.data : [];

    setVisible(loadingEl, false);
    setVisible(contentEl, true);

    document.getElementById('order-code').textContent = order.code || `#${order.id}`;
    document.getElementById('order-buyer-name').textContent = order.buyer?.name || '-';
    document.getElementById('order-seller-name').textContent = order.seller?.name || '-';
    document.getElementById('order-meeting-point').textContent = order.meeting_point?.name || order.meetingPoint?.name || '-';
    document.getElementById('order-total-price').textContent = formatRupiah(order.total_price || 0);

    const statusBadge = document.querySelector('#order-status-slot [data-order-status]');
    if (statusBadge) {
      statusBadge.setAttribute('data-order-status', order.status || 'pending');
      statusBadge.textContent = order.status || 'pending';
    }

    const items = Array.isArray(order.items) ? order.items : [];
    const itemsListEl = document.getElementById('order-items-list');
    if (itemsListEl) {
      itemsListEl.innerHTML = items
        .map((it) => {
          const title = escapeHtml(it.product_title || it.product?.title || 'Produk');
          const qty = Number(it.quantity || 1);
          const price = Number(it.price || 0);
          return `<div class="flex justify-between text-sm border-b border-[#EEF6F0] pb-2"><span>${title} x${qty}</span><span class="vm-price">${formatRupiah(price * qty)}</span></div>`;
        })
        .join('');
    }

    /* Role-based status buttons */
    const isBuyer = Number(order.buyer_id) === currentUserId;
    const isSeller = Number(order.seller_id) === currentUserId;
    const buttons = [];

    if (isSeller && order.status === 'pending') {
      buttons.push(`<button type="button" class="vm-btn vm-btn-primary" data-next-status="confirmed">Konfirmasi Order</button>`);
      buttons.push(`<button type="button" class="vm-btn vm-btn-danger" data-next-status="rejected">Tolak Order</button>`);
    }
    if (isBuyer && order.status === 'pending') {
      buttons.push(`<button type="button" class="vm-btn vm-btn-danger" data-next-status="cancelled">Batalkan Order</button>`);
    }
    if (isBuyer && order.status === 'confirmed') {
      buttons.push(`<button type="button" class="vm-btn vm-btn-primary" data-next-status="completed">Selesaikan Order</button>`);
    }

    if (actionsEl) {
      actionsEl.innerHTML = buttons.join('');
      actionsEl.querySelectorAll('[data-next-status]').forEach((btn) => {
        btn.addEventListener('click', async () => {
          btn.disabled = true;
          try {
            await apiRequest(`/api/orders/${orderId}/status`, {
              method: 'PATCH',
              body: JSON.stringify({ status: btn.getAttribute('data-next-status') }),
            });
            showAlert(alertEl, 'Status order berhasil diperbarui.', 'success');
            await initOrderShowPage(rootEl);
          } catch (err) {
            showAlert(alertEl, err.message, 'error');
            btn.disabled = false;
          }
        });
      });
    }

    /* Render existing reviews */
    if (reviews.length === 0) {
      setVisible(reviewListEl, false);
      setVisible(reviewEmptyEl, true);
    } else {
      setVisible(reviewEmptyEl, false);
      setVisible(reviewListEl, true);
      reviewListEl.innerHTML = reviews
        .map((rev) => {
          const rating = Math.max(1, Math.min(5, Number(rev.rating || 0)));
          const stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
          return `
            <article class="vm-card p-3">
              <div class="flex items-center justify-between gap-2">
                <strong class="text-sm text-[#123D29]">${escapeHtml(rev.reviewer?.name || 'Buyer')}</strong>
                <span class="text-sm font-bold text-[#127A3E]">${stars} (${rating}/5)</span>
              </div>
              ${rev.comment ? `<p class="text-sm text-[#527064] mt-1.5">${escapeHtml(rev.comment)}</p>` : ''}
            </article>
          `;
        })
        .join('');
    }

    /* Show review form only when order is completed, user is buyer, and not yet reviewed */
    const hasReviewed = reviews.some((rev) => Number(rev.reviewer_id) === currentUserId);
    const canReview = isBuyer && order.status === 'completed' && !hasReviewed;
    setVisible(reviewFormWrapEl, canReview);

    if (reviewFormEl && !reviewFormEl.dataset.bound) {
      reviewFormEl.dataset.bound = '1';
      reviewFormEl.addEventListener('submit', async (event) => {
        event.preventDefault();
        const ratingVal = Number(document.getElementById('review-rating')?.value || 0);
        const commentVal = document.getElementById('review-comment')?.value?.trim() || null;

        if (ratingVal < 1 || ratingVal > 5) {
          showAlert(alertEl, 'Rating harus bernilai 1 sampai 5.', 'error');
          return;
        }

        const submitBtn = reviewFormEl.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        try {
          await apiRequest('/api/reviews', {
            method: 'POST',
            body: JSON.stringify({
              order_id: orderId,
              rating: ratingVal,
              comment: commentVal,
            }),
          });
          if ('BroadcastChannel' in window) {
            const channel = new BroadcastChannel('veteranmart-reviews');
            channel.postMessage('created');
            channel.close();
          }
          reviewFormEl.reset();
          showAlert(alertEl, 'Review berhasil dikirim.', 'success');
          await initOrderShowPage(rootEl);
        } catch (err) {
          showAlert(alertEl, err.message, 'error');
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    }
  } catch (err) {
    setVisible(loadingEl, false);
    showAlert(alertEl, err.message, 'error');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const pageRoot = document.querySelector('[data-tx-page]');
  if (!pageRoot) return;

  const pageName = pageRoot.getAttribute('data-tx-page');
  if (pageName === 'favorites') initFavoritesPage();
  if (pageName === 'cart') initCartPage();
  if (pageName === 'checkout') initCheckoutPage();
  if (pageName === 'orders-index') initOrdersIndexPage();
  if (pageName === 'orders-show') {
    initOrderShowPage(pageRoot).then(() => {
      if (window.location.hash === '#order-review-section') {
        document.getElementById('order-review-section')?.scrollIntoView();
      }
    });
  }
});
