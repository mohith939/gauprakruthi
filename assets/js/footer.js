/**
 * Gau Prakruthi Naturals — Site Footer Interactions
 */
(function () {
  'use strict';

  function initFooterNewsletter() {
    const form = document.getElementById('gpNewsletterForm');
    const input = document.getElementById('gpNewsletterEmail');
    const status = document.getElementById('gpNewsletterStatus');
    if (!form || !input || !status) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = input.value.trim();
      if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        status.textContent = 'Please enter a valid email address.';
        input.focus();
        return;
      }

      status.textContent = 'Thank you for joining the Gau Prakruthi community.';
      form.reset();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFooterNewsletter, { once: true });
  } else {
    initFooterNewsletter();
  }
})();
