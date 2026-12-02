/**
 * Gau Prakruthi Naturals — Section: Our Impact
 * Scroll-triggered entrance choreography & staggered requestAnimationFrame counters.
 */
(function () {
  'use strict';

  function initOurImpact() {
    if (typeof window.__gauImpactCleanup === 'function') {
      window.__gauImpactCleanup();
    }

    const section = document.getElementById('our-impact');
    if (!section) return;

    const counters = Array.from(section.querySelectorAll('.impact-counter'));
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const formatter = new Intl.NumberFormat('en-US');

    let hasAnimated = false;
    let observer = null;
    const activeRafs = new Set();
    const activeTimers = new Set();

    const formatValue = (value, suffix) => `${formatter.format(value)}${suffix}`;

    const setFinalValues = () => {
      section.classList.add('is-visible');
      counters.forEach((counter) => {
        const target = Number(counter.dataset.target || 0);
        const suffix = counter.dataset.suffix || '';
        counter.textContent = formatValue(target, suffix);
      });
    };

    const animateCounter = (counter, delayMs, durationMs) => {
      const target = Number(counter.dataset.target || 0);
      const suffix = counter.dataset.suffix || '';
      if (target <= 0) {
        counter.textContent = formatValue(0, suffix);
        return;
      }

      const timerId = window.setTimeout(() => {
        activeTimers.delete(timerId);
        const startTime = performance.now();

        const step = (now) => {
          const elapsed = now - startTime;
          const progress = Math.min(elapsed / durationMs, 1);
          // Smooth easeOutQuart for natural deceleration
          const eased = 1 - Math.pow(1 - progress, 4);
          const current = Math.round(target * eased);
          counter.textContent = formatValue(current, suffix);

          if (progress < 1) {
            const id = window.requestAnimationFrame(step);
            activeRafs.add(id);
          } else {
            counter.textContent = formatValue(target, suffix);
          }
        };

        const rafId = window.requestAnimationFrame(step);
        activeRafs.add(rafId);
      }, delayMs);

      activeTimers.add(timerId);
    };

    const triggerEntrance = () => {
      if (hasAnimated) return;
      hasAnimated = true;

      if (reducedMotionQuery.matches) {
        setFinalValues();
        return;
      }

      section.classList.add('is-visible');

      const isMobile = window.innerWidth <= 768;
      const baseDuration = isMobile ? 1850 : 2150;
      const staggerStep = isMobile ? 110 : 150;

      counters.forEach((counter, idx) => {
        animateCounter(counter, 360 + idx * staggerStep, baseDuration + idx * 120);
      });
    };

    if (reducedMotionQuery.matches) {
      setFinalValues();
      return;
    }

    if ('IntersectionObserver' in window) {
      observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              triggerEntrance();
              if (observer) {
                observer.disconnect();
                observer = null;
              }
            }
          });
        },
        {
          threshold: 0.22,
          rootMargin: '0px 0px -40px 0px',
        }
      );
      observer.observe(section);
    } else {
      triggerEntrance();
    }

    const cleanup = () => {
      if (observer) {
        observer.disconnect();
        observer = null;
      }
      activeTimers.forEach((id) => window.clearTimeout(id));
      activeTimers.clear();
      activeRafs.forEach((id) => window.cancelAnimationFrame(id));
      activeRafs.clear();
      window.removeEventListener('pagehide', cleanup);
    };

    window.addEventListener('pagehide', cleanup);
    window.__gauImpactCleanup = cleanup;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initOurImpact, { once: true });
  } else {
    initOurImpact();
  }
})();
