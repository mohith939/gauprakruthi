/**
 * Gau Prakruthi Naturals — Cart Page Interactions
 */
(function () {
  'use strict';

  const DEFAULT_CART = [
    {
      id: 'raw-rice',
      title: 'Traditional Raw Rice',
      pack: '1 kg',
      price: 120,
      qty: 1,
      img: 'images/prod-raw-rice.jpg',
    },
    {
      id: 'little-millet',
      title: 'Little Millet',
      pack: '500 g',
      price: 90,
      qty: 2,
      img: 'images/prod-little-millet.jpg',
    },
    {
      id: 'groundnut-oil',
      title: 'Cold Pressed Groundnut Oil',
      pack: '1 L',
      price: 420,
      qty: 1,
      img: 'images/prod-groundnut-oil.jpg',
    },
  ];

  function initCartPage() {
    const rowsEl = document.getElementById('cartRowsContainer');
    const tableCard = document.getElementById('cartTableCard');
    const emptyCard = document.getElementById('cartEmptyCard');
    const actionsBar = document.getElementById('cartActionsBar');
    const clearBtn = document.getElementById('cartClearBtn');
    const subtotalLabel = document.getElementById('cartSubtotalLabel');
    const subtotalVal = document.getElementById('cartSubtotalVal');
    const deliveryVal = document.getElementById('cartDeliveryVal');
    const totalVal = document.getElementById('cartTotalVal');
    const checkoutBtn = document.getElementById('cartCheckoutBtn');
    const checkoutStatus = document.getElementById('cartCheckoutStatus');
    const cartBadge = document.querySelector('.cart-badge');

    if (!rowsEl) return;

    let cartItems = DEFAULT_CART.map((item) => ({ ...item }));

    const renderCart = () => {
      const totalCount = cartItems.reduce((sum, item) => sum + item.qty, 0);
      const subtotal = cartItems.reduce((sum, item) => sum + item.price * item.qty, 0);
      const delivery = subtotal === 0 || subtotal >= 1499 ? 0 : 40;
      const total = subtotal + delivery;

      if (cartBadge) cartBadge.textContent = String(totalCount);

      const isEmpty = cartItems.length === 0;
      if (tableCard) tableCard.classList.toggle('is-hidden', isEmpty);
      if (actionsBar) actionsBar.classList.toggle('is-hidden', isEmpty);
      if (emptyCard) emptyCard.classList.toggle('is-hidden', !isEmpty);

      if (subtotalLabel) {
        subtotalLabel.textContent = `Subtotal (${totalCount} ${totalCount === 1 ? 'item' : 'items'})`;
      }
      if (subtotalVal) subtotalVal.textContent = `₹${subtotal.toLocaleString('en-IN')}`;
      if (deliveryVal) deliveryVal.textContent = delivery === 0 ? 'FREE' : `₹${delivery}`;
      if (totalVal) totalVal.textContent = `₹${total.toLocaleString('en-IN')}`;

      rowsEl.innerHTML = cartItems
        .map(
          (item, idx) => `
          <div class="cart-row" data-row-index="${idx}">
            <div class="cart-product-cell">
              <img src="${item.img}" alt="${item.title}" class="cart-item-thumb" />
              <div>
                <h2 class="cart-item-title">${item.title}</h2>
                <p class="cart-item-pack">Pack Size: ${item.pack}</p>
              </div>
            </div>
            <span class="cart-unit-price">₹${item.price}</span>
            <div class="cart-qty-stepper">
              <button type="button" class="cart-qty-btn" data-qty-action="dec" aria-label="Decrease quantity">−</button>
              <span class="cart-qty-val">${item.qty}</span>
              <button type="button" class="cart-qty-btn" data-qty-action="inc" aria-label="Increase quantity">+</button>
            </div>
            <span class="cart-line-total">₹${item.price * item.qty}</span>
            <button type="button" class="cart-remove-btn" data-qty-action="remove" aria-label="Remove ${item.title}">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
              </svg>
            </button>
          </div>`
        )
        .join('');
    };

    rowsEl.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-qty-action]');
      if (!btn) return;
      const row = btn.closest('[data-row-index]');
      if (!row) return;
      const idx = Number(row.dataset.rowIndex);
      if (Number.isNaN(idx) || !cartItems[idx]) return;

      const action = btn.dataset.qtyAction;
      if (action === 'inc') {
        cartItems[idx].qty += 1;
      } else if (action === 'dec') {
        if (cartItems[idx].qty > 1) {
          cartItems[idx].qty -= 1;
        } else {
          cartItems.splice(idx, 1);
        }
      } else if (action === 'remove') {
        cartItems.splice(idx, 1);
      }

      if (checkoutStatus) checkoutStatus.textContent = '';
      renderCart();
    });

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        cartItems = [];
        if (checkoutStatus) checkoutStatus.textContent = '';
        renderCart();
      });
    }

    if (checkoutBtn) {
      checkoutBtn.addEventListener('click', () => {
        if (cartItems.length === 0) return;
        if (checkoutStatus) {
          checkoutStatus.textContent = 'Proceeding to secure checkout…';
        }
      });
    }

    renderCart();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCartPage, { once: true });
  } else {
    initCartPage();
  }
})();
