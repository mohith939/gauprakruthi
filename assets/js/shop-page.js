/**
 * Gau Prakruthi Naturals — Shop Page Interactions
 */
(function () {
  'use strict';

  function initShopPage() {
    const grid = document.getElementById('shopProductGrid');
    const countEl = document.getElementById('shopProductCount');
    const sortSelect = document.getElementById('shopSortSelect');
    const catPills = Array.from(document.querySelectorAll('[data-shop-cat]'));
    const cards = grid ? Array.from(grid.querySelectorAll('.shop-card')) : [];
    const cartBadge = document.querySelector('.cart-badge');

    if (!grid || !cards.length) return;

    let activeCat = 'all';

    const updateCount = () => {
      const visibleCount = cards.filter((c) => !c.classList.contains('is-hidden')).length;
      if (countEl) {
        countEl.textContent = `${visibleCount} ${visibleCount === 1 ? 'product' : 'products'}`;
      }
    };

    const filterAndSort = () => {
      cards.forEach((card) => {
        const match = activeCat === 'all' || card.dataset.category === activeCat;
        card.classList.toggle('is-hidden', !match);
      });

      const sortVal = sortSelect ? sortSelect.value : 'featured';
      const sorted = [...cards].sort((a, b) => {
        if (sortVal === 'price-asc') {
          return Number(a.dataset.price || 0) - Number(b.dataset.price || 0);
        }
        if (sortVal === 'price-desc') {
          return Number(b.dataset.price || 0) - Number(a.dataset.price || 0);
        }
        if (sortVal === 'name-asc') {
          return (a.dataset.title || '').localeCompare(b.dataset.title || '');
        }
        return Number(a.dataset.rank || 0) - Number(b.dataset.rank || 0);
      });

      sorted.forEach((card) => grid.appendChild(card));
      updateCount();
    };

    catPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        activeCat = pill.dataset.shopCat || 'all';
        catPills.forEach((p) => {
          const isCurrent = p === pill;
          p.classList.toggle('is-active', isCurrent);
          p.setAttribute('aria-selected', String(isCurrent));
        });
        filterAndSort();
      });
    });

    if (sortSelect) {
      sortSelect.addEventListener('change', filterAndSort);
    }

    // Pack size price switching
    cards.forEach((card) => {
      const packPills = Array.from(card.querySelectorAll('.shop-pack-pill'));
      const priceEl = card.querySelector('.shop-price');
      const mrpEl = card.querySelector('.shop-mrp');

      packPills.forEach((btn) => {
        btn.addEventListener('click', () => {
          packPills.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');
          const nextPrice = Number(btn.dataset.packPrice || 0);
          const nextMrp = Number(btn.dataset.packMrp || 0);
          card.dataset.price = String(nextPrice);
          if (priceEl) priceEl.textContent = `₹${nextPrice}`;
          if (mrpEl) mrpEl.textContent = `₹${nextMrp}`;
        });
      });

      const wishBtn = card.querySelector('.shop-wish-btn');
      if (wishBtn) {
        wishBtn.addEventListener('click', () => {
          const liked = wishBtn.classList.toggle('is-liked');
          wishBtn.setAttribute('aria-pressed', String(liked));
        });
      }

      const addBtn = card.querySelector('.shop-add-btn');
      if (addBtn) {
        const labelEl = addBtn.querySelector('span');
        addBtn.addEventListener('click', () => {
          const currentCount = Number(cartBadge?.textContent || 0) + 1;
          if (cartBadge) cartBadge.textContent = String(currentCount);
          addBtn.classList.add('is-added');
          if (labelEl) labelEl.textContent = 'Added ✓';
          clearTimeout(addBtn._timer);
          addBtn._timer = setTimeout(() => {
            addBtn.classList.remove('is-added');
            if (labelEl) labelEl.textContent = 'Add to Cart';
          }, 1300);
        });
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initShopPage, { once: true });
  } else {
    initShopPage();
  }
})();
