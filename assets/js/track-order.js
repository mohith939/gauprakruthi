/**
 * Gau Prakruthi Naturals — Track Your Order Interactions
 */
(function () {
  'use strict';

  const SAMPLE_ORDERS = {
    'GP-2026-1048': {
      id: 'GP-2026-1048',
      status: 'In Transit',
      stepIndex: 2,
      eta: 'Thursday, 4 Dec 2026',
      destination: 'Hyderabad, Telangana',
      items: [
        { name: 'Traditional Raw Rice', meta: '1 kg × 2', price: '₹ 240', img: 'images/prod-raw-rice.jpg' },
        { name: 'Cold Pressed Groundnut Oil', meta: '1 L × 1', price: '₹ 420', img: 'images/prod-groundnut-oil.jpg' },
      ],
    },
    'GP-2026-0982': {
      id: 'GP-2026-0982',
      status: 'Delivered',
      stepIndex: 3,
      eta: 'Delivered on 28 Nov 2026',
      destination: 'Bengaluru, Karnataka',
      items: [
        { name: 'Little Millet', meta: '500 g × 2', price: '₹ 180', img: 'images/prod-little-millet.jpg' },
        { name: 'Turmeric Powder', meta: '250 g × 1', price: '₹ 150', img: 'images/prod-turmeric.jpg' },
      ],
    },
    'GP-2026-1105': {
      id: 'GP-2026-1105',
      status: 'Thoughtfully Packed',
      stepIndex: 1,
      eta: 'Saturday, 6 Dec 2026',
      destination: 'Chennai, Tamil Nadu',
      items: [
        { name: 'Traditional Raw Rice', meta: '1 kg × 1', price: '₹ 120', img: 'images/prod-raw-rice.jpg' },
      ],
    },
  };

  function initTrackOrder() {
    const form = document.getElementById('trackOrderForm');
    const idInput = document.getElementById('trackOrderId');
    const contactInput = document.getElementById('trackContact');
    const errorEl = document.getElementById('trackFormError');
    const chips = Array.from(document.querySelectorAll('[data-sample-id]'));
    const steps = Array.from(document.querySelectorAll('[data-track-step]'));
    const railFill = document.getElementById('trackRailFill');
    const resOrderId = document.getElementById('resOrderId');
    const resBadge = document.getElementById('resStatusBadge');
    const resEta = document.getElementById('resEta');
    const resDest = document.getElementById('resDestination');
    const itemsList = document.getElementById('trackItemsList');

    if (!form || !idInput || !steps.length) return;

    const renderOrder = (order) => {
      if (resOrderId) resOrderId.textContent = order.id;
      if (resBadge) {
        resBadge.textContent = order.status;
        resBadge.classList.toggle('is-delivered', order.stepIndex === 3);
      }
      if (resEta) resEta.textContent = order.eta;
      if (resDest) resDest.textContent = order.destination;

      steps.forEach((step, idx) => {
        step.classList.toggle('is-done', idx <= order.stepIndex);
        step.classList.toggle('is-current', idx === order.stepIndex);
      });

      if (railFill) {
        const progress = order.stepIndex / (steps.length - 1);
        railFill.style.transform = `scaleX(${progress.toFixed(3)})`;
      }

      if (itemsList) {
        itemsList.innerHTML = order.items
          .map(
            (item) => `
            <div class="track-item-row">
              <img src="${item.img}" alt="${item.name}" class="track-item-img" />
              <div class="track-item-info">
                <span class="track-item-name">${item.name}</span>
                <span class="track-item-meta">${item.meta}</span>
              </div>
              <span class="track-item-price">${item.price}</span>
            </div>`
          )
          .join('');
      }

      chips.forEach((chip) => {
        chip.classList.toggle('is-active', chip.dataset.sampleId === order.id);
      });
    };

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        const key = chip.dataset.sampleId;
        if (!key || !SAMPLE_ORDERS[key]) return;
        idInput.value = key;
        if (errorEl) errorEl.textContent = '';
        renderOrder(SAMPLE_ORDERS[key]);
      });
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const rawId = idInput.value.trim().toUpperCase();
      const contact = (contactInput?.value || '').trim();

      if (!rawId || !contact) {
        if (errorEl) errorEl.textContent = 'Please enter both your Order ID and email or phone number.';
        return;
      }

      if (errorEl) errorEl.textContent = '';

      if (SAMPLE_ORDERS[rawId]) {
        renderOrder(SAMPLE_ORDERS[rawId]);
      } else {
        renderOrder({
          id: rawId,
          status: 'Order Confirmed',
          stepIndex: 0,
          eta: 'Within 3–5 business days',
          destination: 'India',
          items: [
            { name: 'Gau Prakruthi Harvest Selection', meta: 'Qty × 1', price: 'Verified', img: 'images/prod-little-millet.jpg' },
          ],
        });
      }
    });

    renderOrder(SAMPLE_ORDERS['GP-2026-1048']);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTrackOrder, { once: true });
  } else {
    initTrackOrder();
  }
})();
