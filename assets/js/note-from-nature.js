/**
 * Gau Prakruthi Naturals — Section: A Note From Nature
 */
(function () {
  'use strict';

  function initNoteFromNature() {
    const form = document.getElementById('noteNatureForm');
    const input = document.getElementById('noteNatureEmail');
    const status = document.getElementById('noteNatureStatus');
    if (!form || !input || !status) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = input.value.trim();
      if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        status.textContent = 'Please enter a valid email address.';
        status.className = 'note-micro-note is-error';
        input.focus();
        return;
      }

      status.textContent = 'Thank you — you are on the list for seasonal notes from our farm.';
      status.className = 'note-micro-note is-success';
      form.reset();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNoteFromNature, { once: true });
  } else {
    initNoteFromNature();
  }
})();
