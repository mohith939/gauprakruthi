/**
 * Gau Prakruthi Naturals — Section: The Gau Prakruthi Difference
 * Sticky 3-chapter scroll storytelling powered by GSAP timeline scrubbing.
 */
(function () {
  'use strict';

  function initOurDifference() {
    if (typeof window.__gauDifferenceCleanup === 'function') {
      window.__gauDifferenceCleanup();
    }

    const section = document.getElementById('gau-difference');
    if (!section) return;

    const track = section.querySelector('[data-diff-track]');
    const chapters = Array.from(section.querySelectorAll('[data-diff-chapter]'));
    const dots = Array.from(section.querySelectorAll('[data-diff-pill]'));
    const pillars = Array.from(section.querySelectorAll('[data-diff-pillar]'));
    const sublineEl = section.querySelector('[data-diff-subline]');

    if (!track || chapters.length < 3) return;

    const sublines = [
      'IN NATURE AND TRADITION',
      'THOUGHTFULLY SOURCING',
      'QUALITY AT SOURCE',
    ];
    sublines[1] = 'THOUGHTFULLY SOURCED';

    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reducedMotionQuery.matches) {
      chapters.forEach((ch) => {
        ch.style.opacity = '1';
      });
      return;
    }

    let activeChapter = 0;
    const setActiveChapter = (idx) => {
      if (idx === activeChapter) return;
      activeChapter = idx;

      if (sublineEl) {
        sublineEl.textContent = sublines[idx] || sublines[0];
      }

      chapters.forEach((ch, i) => {
        ch.classList.toggle('is-active', i === idx);
      });

      dots.forEach((dot, i) => {
        const isCurrent = i === idx;
        dot.classList.toggle('is-active', isCurrent);
        dot.setAttribute('aria-current', isCurrent ? 'step' : 'false');
      });

      pillars.forEach((pillar, i) => {
        pillar.classList.toggle('is-active', i === idx);
      });

      if (window.innerWidth <= 768 && pillars[idx]) {
        pillars[idx].scrollIntoView({
          behavior: 'smooth',
          block: 'nearest',
          inline: 'center',
        });
      }
    };

    const ch1 = chapters[0];
    const ch2 = chapters[1];
    const ch3 = chapters[2];
    const ch1Img = ch1.querySelector('.diff-img-rooted');
    const ch2Img = ch2.querySelector('.diff-img-sourcing');
    const ch3Img = ch3.querySelector('.diff-img-quality');

    let tl = null;
    if (typeof window.gsap !== 'undefined') {
      const { gsap } = window;
      gsap.set(ch1, { opacity: 1, y: 0 });
      gsap.set(ch1Img, { scale: 1.03, clipPath: 'inset(0% 0% 0% 0%)' });
      gsap.set(ch2, { opacity: 0, y: 20 });
      gsap.set(ch2Img, { scale: 1.04, clipPath: 'inset(18% 0% 0% 0%)' });
      gsap.set(ch3, { opacity: 0, y: 20 });
      gsap.set(ch3Img, { scale: 1.04, clipPath: 'inset(18% 0% 0% 0%)' });

      tl = gsap.timeline({ paused: true });

      tl.to(ch1Img, { scale: 1, y: -4, duration: 0.25, ease: 'none' }, 0)
        .to(ch1, { opacity: 0, y: -18, duration: 0.18, ease: 'power2.inOut' }, 0.26)
        .to(ch2, { opacity: 1, y: 0, duration: 0.20, ease: 'power2.out' }, 0.30)
        .to(
          ch2Img,
          { scale: 1, clipPath: 'inset(0% 0% 0% 0%)', duration: 0.24, ease: 'power2.out' },
          0.30
        )
        .to(ch2Img, { y: -4, duration: 0.12, ease: 'none' }, 0.50)
        .to(ch2, { opacity: 0, y: -18, duration: 0.18, ease: 'power2.inOut' }, 0.62)
        .to(ch3, { opacity: 1, y: 0, duration: 0.20, ease: 'power2.out' }, 0.66)
        .to(
          ch3Img,
          { scale: 1, clipPath: 'inset(0% 0% 0% 0%)', duration: 0.24, ease: 'power2.out' },
          0.66
        )
        .to(ch3Img, { y: -4, duration: 0.14, ease: 'none' }, 0.86);
    }

    const clamp = (val, min, max) => Math.min(Math.max(val, min), max);
    let targetProgress = 0;
    let currentProgress = 0;
    let rafId = null;

    const render = (p) => {
      if (tl) {
        tl.progress(p);
      } else {
        const idx = p < 0.34 ? 0 : p < 0.68 ? 1 : 2;
        chapters.forEach((ch, i) => {
          ch.style.opacity = i === idx ? '1' : '0';
        });
      }
      const next = p < 0.34 ? 0 : p < 0.68 ? 1 : 2;
      setActiveChapter(next);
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
      targetProgress = computeTarget();
      if (rafId === null) {
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const chapterTargets = [0.04, 0.50, 0.94];
    const scrollToChapter = (idx) => {
      const scrollable = track.offsetHeight - window.innerHeight;
      if (scrollable <= 0) return;
      const trackTop = window.scrollY + track.getBoundingClientRect().top;
      window.scrollTo({
        top: trackTop + scrollable * chapterTargets[idx],
        behavior: 'smooth',
      });
    };

    const clickHandlers = [];
    dots.forEach((dot, idx) => {
      const handler = () => scrollToChapter(idx);
      dot.addEventListener('click', handler);
      clickHandlers.push({ el: dot, event: 'click', handler });
    });

    pillars.forEach((pillar, idx) => {
      const handler = () => scrollToChapter(idx);
      const keyHandler = (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          scrollToChapter(idx);
        }
      };
      pillar.addEventListener('click', handler);
      pillar.addEventListener('keydown', keyHandler);
      clickHandlers.push({ el: pillar, event: 'click', handler });
      clickHandlers.push({ el: pillar, event: 'keydown', handler: keyHandler });
    });

    // Initial render
    targetProgress = computeTarget();
    currentProgress = targetProgress;
    render(currentProgress);

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });

    const cleanup = () => {
      if (rafId !== null) {
        window.cancelAnimationFrame(rafId);
        rafId = null;
      }
      if (tl) {
        tl.kill();
      }
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
      clickHandlers.forEach(({ el, event, handler }) => {
        el.removeEventListener(event, handler);
      });
      window.removeEventListener('pagehide', cleanup);
    };

    window.addEventListener('pagehide', cleanup);
    window.__gauDifferenceCleanup = cleanup;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initOurDifference, { once: true });
  } else {
    initOurDifference();
  }
})();
