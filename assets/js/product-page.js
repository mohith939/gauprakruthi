/**
 * Gau Prakruthi Naturals — Single Product Page Interactions
 */
(function () {
  'use strict';

  function initProductPage() {
    const mainImg = document.getElementById('pdpMainImg');
    const thumbBtns = Array.from(document.querySelectorAll('[data-pdp-thumb]'));
    const packPills = Array.from(document.querySelectorAll('.pdp-pack-pill'));
    const priceEl = document.getElementById('pdpPrice');
    const mrpEl = document.getElementById('pdpMrp');
    const discountEl = document.getElementById('pdpDiscount');
    const qtyDec = document.getElementById('pdpQtyDec');
    const qtyInc = document.getElementById('pdpQtyInc');
    const qtyVal = document.getElementById('pdpQtyVal');
    const addBtn = document.getElementById('pdpAddBtn');
    const wishBtn = document.getElementById('pdpWishBtn');
    const tabBtns = Array.from(document.querySelectorAll('[data-pdp-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-pdp-panel]'));
    const relAdds = Array.from(document.querySelectorAll('.pdp-rel-add'));
    const cartBadge = document.querySelector('.cart-badge');

    // Gallery thumbnail switcher
    thumbBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-pdp-thumb');
        if (mainImg && src) mainImg.src = src;
        thumbBtns.forEach((b) => {
          const isActive = b === btn;
          b.classList.toggle('is-active', isActive);
          b.setAttribute('aria-selected', String(isActive));
        });
      });
    });

    // Pack size price switcher
    packPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        packPills.forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        const price = Number(pill.dataset.pdpPrice || 0);
        const mrp = Number(pill.dataset.pdpMrp || 0);
        if (priceEl) priceEl.textContent = `₹${price}`;
        if (mrpEl) mrpEl.textContent = `₹${mrp}`;
        if (discountEl && mrp > price) {
          const pct = Math.round(((mrp - price) / mrp) * 100);
          discountEl.textContent = `${pct}% Off`;
        }
      });
    });

    // Quantity stepper
    let qty = 1;
    if (qtyDec && qtyInc && qtyVal) {
      qtyDec.addEventListener('click', () => {
        if (qty > 1) {
          qty -= 1;
          qtyVal.textContent = String(qty);
        }
      });
      qtyInc.addEventListener('click', () => {
        qty += 1;
        qtyVal.textContent = String(qty);
      });
    }

    // Add to Cart
    if (addBtn) {
      const labelEl = addBtn.querySelector('span');
      addBtn.addEventListener('click', () => {
        const nextCount = Number(cartBadge?.textContent || 0) + qty;
        if (cartBadge) cartBadge.textContent = String(nextCount);
        addBtn.classList.add('is-added');
        if (labelEl) labelEl.textContent = 'Added to Cart ✓';
        clearTimeout(addBtn._timer);
        addBtn._timer = setTimeout(() => {
          addBtn.classList.remove('is-added');
          if (labelEl) labelEl.textContent = 'Add to Cart';
        }, 1400);
      });
    }

    // Wishlist toggle
    if (wishBtn) {
      wishBtn.addEventListener('click', () => {
        const liked = wishBtn.classList.toggle('is-liked');
        wishBtn.setAttribute('aria-pressed', String(liked));
      });
    }

    // Product detail tabs
    tabBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-pdp-tab');
        tabBtns.forEach((b) => {
          const isActive = b === btn;
          b.classList.toggle('is-active', isActive);
          b.setAttribute('aria-selected', String(isActive));
        });
        tabPanels.forEach((panel) => {
          panel.classList.toggle('is-active', panel.getAttribute('data-pdp-panel') === target);
        });
      });
    });

    // Related product quick-add
    relAdds.forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextCount = Number(cartBadge?.textContent || 0) + 1;
        if (cartBadge) cartBadge.textContent = String(nextCount);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProductPage, { once: true });
  } else {
    initProductPage();
  }
})();
