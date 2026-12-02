/**
 * Gau Prakruthi Naturals — Section: Our Promise
 * Scroll-driven 3-position sequential storytelling controller (Vanilla JS).
 */
(function () {
  'use strict';

  function initOurPromise() {
    if (typeof window.__gauPromiseCleanup === 'function') {
      window.__gauPromiseCleanup();
    }

    const section = document.getElementById('our-promise');
    if (!section) return;

    const track = section.querySelector('[data-promise-track]');
    const cols = Array.from(section.querySelectorAll('[data-promise-col]'));
    const curvePath = section.querySelector('[data-promise-curve]');
    const mobileNodes = Array.from(section.querySelectorAll('[data-promise-step]'));
    const mobileFill = section.querySelector('[data-promise-mobile-line]');

    if (!track || cols.length < 3) return;

    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reducedMotion = reducedMotionQuery.matches;
    const isMobile = () => window.innerWidth <= 768;

    let curveLength = 0;
    if (curvePath && typeof curvePath.getTotalLength === 'function') {
      curveLength = curvePath.getTotalLength();
      curvePath.style.strokeDasharray = String(curveLength);
      curvePath.style.strokeDashoffset = String(curveLength);
    }

    const clamp = (val, min, max) => Math.min(Math.max(val, min), max);
    const smoothstep = (edge0, edge1, x) => {
      const t = clamp((x - edge0) / (edge1 - edge0), 0, 1);
      return t * t * (3 - 2 * t);
    };

    let targetProgress = 0;
    let currentProgress = 0;
    let rafId = null;
    let activeMobileIdx = -1;

    const syncMobileState = (stageIdx) => {
      if (stageIdx === activeMobileIdx) return;
      activeMobileIdx = stageIdx;

      cols.forEach((col, idx) => {
        col.classList.toggle('is-active', idx === stageIdx);
      });

      mobileNodes.forEach((node, idx) => {
        const isActive = idx === stageIdx;
        const isPassed = idx < stageIdx;
        node.classList.toggle('is-active', isActive);
        node.classList.toggle('is-passed', isPassed);
        node.setAttribute('aria-selected', String(isActive));
      });
    };

    const render = (p) => {
      if (reducedMotion) {
        cols.forEach((col) => {
          col.style.setProperty('--reveal', '1');
          col.classList.add('is-active');
        });
        if (curvePath && curveLength > 0) {
          curvePath.style.strokeDashoffset = '0';
        }
        return;
      }

      if (isMobile()) {
        cols.forEach((col) => col.style.setProperty('--reveal', '1'));
        if (mobileFill) {
          mobileFill.style.transform = `scaleX(${clamp(p, 0, 1).toFixed(4)})`;
        }
        const stageIdx = p < 0.33 ? 0 : p < 0.72 ? 1 : 2;
        syncMobileState(stageIdx);
        return;
      }

      // Desktop / Tablet: 3 distinct positions revealing sequentially 01 -> 02 -> 03
      const r1 = 1; // Stage 01 is initially displayed
      const r2 = smoothstep(0.14, 0.48, p);
      const r3 = smoothstep(0.56, 0.90, p);

      cols[0].style.setProperty('--reveal', r1.toFixed(4));
      cols[1].style.setProperty('--reveal', r2.toFixed(4));
      cols[2].style.setProperty('--reveal', r3.toFixed(4));

      if (curvePath && curveLength > 0) {
        const lineProgress = smoothstep(0.10, 0.88, p);
        curvePath.style.strokeDashoffset = (curveLength * (1 - lineProgress)).toFixed(2);
      }
    };

    const tick = () => {
      const diff = targetProgress - currentProgress;
      if (Math.abs(diff) < 0.0005) {
        currentProgress = targetProgress;
        render(currentProgress);
        rafId = null;
        return;
      }
      currentProgress += diff * 0.14;
      render(currentProgress);
      rafId = window.requestAnimationFrame(tick);
    };

    const computeTarget = () => {
      const rect = track.getBoundingClientRect();
      const scrollable = track.offsetHeight - window.innerHeight;
      if (scrollable <= 0) return 0;
      return clamp(-rect.top / scrollable, 0, 1);
    };

    const onScroll = () => {
      if (reducedMotion) return;
      targetProgress = computeTarget();
      if (rafId === null) {
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const onMotionChange = (e) => {
      reducedMotion = e.matches;
      render(currentProgress);
    };

    const stageTargets = [0.04, 0.52, 0.96];
    const nodeHandlers = [];
    mobileNodes.forEach((node, idx) => {
      const handler = () => {
        const scrollable = track.offsetHeight - window.innerHeight;
        if (scrollable <= 0) return;
        const trackTop = window.scrollY + track.getBoundingClientRect().top;
        window.scrollTo({
          top: trackTop + scrollable * stageTargets[idx],
          behavior: reducedMotion ? 'auto' : 'smooth',
        });
      };
      node.addEventListener('click', handler);
      nodeHandlers.push({ node, handler });
    });

    // Initial render
    targetProgress = computeTarget();
    currentProgress = targetProgress;
    render(currentProgress);

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    if (typeof reducedMotionQuery.addEventListener === 'function') {
      reducedMotionQuery.addEventListener('change', onMotionChange);
    }

    const cleanup = () => {
      if (rafId !== null) {
        window.cancelAnimationFrame(rafId);
        rafId = null;
      }
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
      if (typeof reducedMotionQuery.removeEventListener === 'function') {
        reducedMotionQuery.removeEventListener('change', onMotionChange);
      }
      nodeHandlers.forEach(({ node, handler }) => {
        node.removeEventListener('click', handler);
      });
      window.removeEventListener('pagehide', cleanup);
    };

    window.addEventListener('pagehide', cleanup);
    window.__gauPromiseCleanup = cleanup;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initOurPromise, { once: true });
  } else {
    initOurPromise();
  }
})();
