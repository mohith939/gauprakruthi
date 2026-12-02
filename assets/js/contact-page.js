/**
 * Gau Prakruthi Naturals — Contact Page Interactions
 */
(function () {
  'use strict';

  function initContactPage() {
    ['reach-us', 'farm-visit'].forEach((id) => {
      const el = document.getElementById(id);
      if (!el) return;
      if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                el.classList.add('is-visible');
                obs.disconnect();
              }
            });
          },
          { threshold: 0.18 }
        );
        obs.observe(el);
      } else {
        el.classList.add('is-visible');
      }
    });

    const topicSelect = document.getElementById('cfTopic');
    const form = document.getElementById('gpContactForm');
    const status = document.getElementById('gpContactStatus');
    const messageInput = document.getElementById('cfMessage');
    const charCount = document.getElementById('cfCharCount');

    if (messageInput && charCount) {
      messageInput.addEventListener('input', () => {
        charCount.textContent = `${messageInput.value.length} / 500`;
      });
    }

    document.querySelectorAll('[data-enquiry-type]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (topicSelect) {
          topicSelect.value = btn.getAttribute('data-enquiry-type') || 'General Message';
        }
      });
    });

    if (!form || !status) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = (document.getElementById('cfName')?.value || '').trim();
      const email = (document.getElementById('cfEmail')?.value || '').trim();
      const message = (document.getElementById('cfMessage')?.value || '').trim();

      if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !message) {
        status.textContent = 'Please fill in your name, a valid email address, and your message.';
        status.className = 'contact-form-status is-error';
        return;
      }

      status.textContent = 'Thank you for reaching out. Our team will reply shortly.';
      status.className = 'contact-form-status';
      form.reset();
      if (charCount) charCount.textContent = '0 / 500';
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initContactPage, { once: true });
  } else {
    initContactPage();
  }
})();
