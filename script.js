/**
 * Gau Prakruthi Naturals - Master Interaction Script
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileDrawer();
  initSmoothScroll();
  initScrollReveals();
  initShopInteractions();
  initRootsFilm();
  initJourneyAccordion();
});

/**
 * Scroll Reveal Animations (Framer-style viewport triggers)
 */
function initScrollReveals() {
  const reveals = document.querySelectorAll('.reveal-on-scroll, .constellation-reveal');
  if (!reveals.length) return;

  if (!('IntersectionObserver' in window)) {
    reveals.forEach(el => el.classList.add('revealed'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  reveals.forEach(el => observer.observe(el));
}

/**
 * Mobile Drawer Navigation
 */
function initMobileDrawer() {
  const navToggle = document.getElementById('navToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const mobileLinks = document.querySelectorAll('.mobile-nav-link, .btn-mobile-cta');

  if (!navToggle || !mobileDrawer) return;

  const toggleMenu = () => {
    const isActive = mobileDrawer.classList.toggle('active');
    navToggle.classList.toggle('active', isActive);
    navToggle.setAttribute('aria-expanded', isActive);
    document.body.style.overflow = isActive ? 'hidden' : '';
  };

  navToggle.addEventListener('click', toggleMenu);

  mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
      mobileDrawer.classList.remove('active');
      navToggle.classList.remove('active');
      navToggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileDrawer.classList.contains('active')) {
      toggleMenu();
    }
  });
}

/**
 * Smooth Anchor Scrolling
 */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        e.preventDefault();
        targetElement.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  });
}

/**
 * Section 05: Cinematic Scroll-Driven Film (ROOTED -> TRADITION -> LIVING)
 */
function initRootsFilm() {
  const section = document.getElementById('roots-practices');
  if (!section) return;

  const imageStage = section.querySelector('.roots-image-stage');
  const slides = Array.from(section.querySelectorAll('.roots-slide'));
  const steps = Array.from(section.querySelectorAll('.roots-step'));
  if (slides.length < 3 || steps.length < 3) return;

  const [rootedEl, traditionEl, livingEl] = slides;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobileCompact = () => window.innerWidth <= 640;

  const clamp = (val, min, max) => Math.min(Math.max(val, min), max);
  const smoothstep = (edge0, edge1, x) => {
    const t = clamp((x - edge0) / (edge1 - edge0), 0, 1);
    return t * t * (3 - 2 * t);
  };

  let targetProgress = 0;
  let currentProgress = 0;
  let rafId = null;
  let lastActiveStep = -1;
  let mobileIndex = 0;

  const updateIndicators = (activeIdx) => {
    if (activeIdx === lastActiveStep) return;
    lastActiveStep = activeIdx;
    steps.forEach((step, idx) => {
      const isActive = idx === activeIdx;
      step.classList.toggle('is-active', isActive);
      step.setAttribute('aria-selected', String(isActive));
    });
  };

  const render = (p) => {
    const t1 = smoothstep(0.18, 0.48, p);
    const t2 = smoothstep(0.62, 0.92, p);

    if (reducedMotion) {
      const idx = p < 0.33 ? 0 : p < 0.77 ? 1 : 2;
      rootedEl.style.opacity = idx === 0 ? '1' : '0';
      traditionEl.style.opacity = idx === 1 ? '1' : '0';
      livingEl.style.opacity = idx === 2 ? '1' : '0';
      updateIndicators(idx);
      return;
    }

    // Slide 0: ROOTED
    const rootedOpacity = 1 - t1 * 0.96;
    const rootedScale = 1 - t1 * 0.018;
    rootedEl.style.opacity = rootedOpacity.toFixed(4);
    rootedEl.style.transform = `scale(${rootedScale.toFixed(4)})`;

    // Slide 1: TRADITION
    const traditionReveal = t1;
    const traditionOut = t2;
    const traditionOpacity = traditionReveal * (1 - traditionOut * 0.96);
    const traditionScale = 1.032 - traditionReveal * 0.032 - traditionOut * 0.018;
    const traditionClip = (1 - traditionReveal) * 100;
    traditionEl.style.opacity = traditionOpacity.toFixed(4);
    traditionEl.style.transform = `scale(${traditionScale.toFixed(4)})`;
    traditionEl.style.clipPath = `inset(0 0 0 ${traditionClip.toFixed(2)}%)`;

    // Slide 2: LIVING
    const livingOpacity = t2;
    const livingScale = 1.032 - t2 * 0.032;
    const livingClip = (1 - t2) * 100;
    livingEl.style.opacity = livingOpacity.toFixed(4);
    livingEl.style.transform = `scale(${livingScale.toFixed(4)})`;
    livingEl.style.clipPath = `inset(0 0 0 ${livingClip.toFixed(2)}%)`;

    // Sync bottom progress indicators at transition midpoints
    const activeIdx = p < 0.33 ? 0 : p < 0.77 ? 1 : 2;
    updateIndicators(activeIdx);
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
    rafId = requestAnimationFrame(tick);
  };

  const computeTarget = () => {
    const rect = section.getBoundingClientRect();
    if (isMobileCompact()) {
      const vh = window.innerHeight || 1;
      const startY = vh * 0.70;
      const endY = vh * 0.05;
      return clamp((startY - rect.top) / (startY - endY), 0, 1);
    }
    const scrollable = section.offsetHeight - window.innerHeight;
    if (scrollable <= 0) return 0;
    return clamp(-rect.top / scrollable, 0, 1);
  };

  const onScroll = () => {
    targetProgress = computeTarget();
    if (rafId === null) {
      rafId = requestAnimationFrame(tick);
    }
  };

  // Allow clicking progress indicators to jump smoothly to each chapter
  const chapterTargets = [0.05, 0.55, 0.97];
  const goToMobileStep = (idx) => {
    mobileIndex = ((idx % 3) + 3) % 3;
    targetProgress = chapterTargets[mobileIndex];
    if (reducedMotion) {
      currentProgress = targetProgress;
      render(currentProgress);
    } else if (rafId === null) {
      rafId = requestAnimationFrame(tick);
    }
  };

  steps.forEach((step, idx) => {
    step.addEventListener('click', () => {
      if (isMobileCompact()) {
        goToMobileStep(idx);
        return;
      }
      const scrollable = section.offsetHeight - window.innerHeight;
      if (scrollable <= 0) return;
      const sectionTop = window.scrollY + section.getBoundingClientRect().top;
      window.scrollTo({
        top: sectionTop + scrollable * chapterTargets[idx],
        behavior: reducedMotion ? 'auto' : 'smooth'
      });
    });
  });

  // Mobile touch swipe / tap on the image stage
  if (imageStage) {
    let touchStartX = 0;
    let touchStartY = 0;
    imageStage.addEventListener('touchstart', (e) => {
      if (!isMobileCompact() || !e.touches.length) return;
      touchStartX = e.touches[0].clientX;
      touchStartY = e.touches[0].clientY;
    }, { passive: true });

    imageStage.addEventListener('touchend', (e) => {
      if (!isMobileCompact() || !e.changedTouches.length) return;
      const dx = e.changedTouches[0].clientX - touchStartX;
      const dy = e.changedTouches[0].clientY - touchStartY;
      if (Math.abs(dx) > 35 && Math.abs(dx) > Math.abs(dy)) {
        goToMobileStep(dx < 0 ? mobileIndex + 1 : mobileIndex - 1);
      } else if (Math.abs(dx) < 10 && Math.abs(dy) < 10) {
        goToMobileStep(mobileIndex + 1);
      }
    }, { passive: true });
  }

  // Initialize state on load
  targetProgress = computeTarget();
  currentProgress = targetProgress;
  render(currentProgress);

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
}

/**
 * Section 06: The Farmer's Journey — Interactive Photographic Accordion
 */
function initJourneyAccordion() {
  const accordion = document.getElementById('journeyAccordion');
  if (!accordion) return;

  const section = accordion.closest('.journey-section');
  const panels = Array.from(accordion.querySelectorAll('.journey-panel'));
  const steps = Array.from(section.querySelectorAll('.journey-step'));
  if (!panels.length || panels.length !== steps.length) return;

  let activeIndex = 0;

  const setActive = (index, { scrollCard = false } = {}) => {
    const nextIndex = ((index % panels.length) + panels.length) % panels.length;
    activeIndex = nextIndex;

    panels.forEach((panel, i) => {
      const isActive = i === nextIndex;
      panel.classList.toggle('is-active', isActive);
      panel.setAttribute('aria-expanded', String(isActive));
    });

    steps.forEach((step, i) => {
      const isActive = i === nextIndex;
      step.classList.toggle('is-active', isActive);
      step.setAttribute('aria-selected', String(isActive));
    });

    if (scrollCard && window.innerWidth <= 640) {
      panels[nextIndex].scrollIntoView({
        behavior: 'smooth',
        block: 'nearest',
        inline: 'center'
      });
    }
  };

  panels.forEach((panel, idx) => {
    // Desktop hover expansion
    panel.addEventListener('pointerenter', (e) => {
      if (e.pointerType === 'mouse' && window.innerWidth > 640) {
        setActive(idx);
      }
    });

    // Click / tap expansion
    panel.addEventListener('click', (e) => {
      const arrow = e.target.closest('.journey-panel-arrow');
      if (arrow && idx === activeIndex) {
        setActive(idx + 1, { scrollCard: true });
        return;
      }
      setActive(idx, { scrollCard: true });
    });

    // Keyboard navigation
    panel.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        setActive(idx, { scrollCard: true });
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        const next = (idx + 1) % panels.length;
        setActive(next, { scrollCard: true });
        panels[next].focus();
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        const prev = (idx - 1 + panels.length) % panels.length;
        setActive(prev, { scrollCard: true });
        panels[prev].focus();
      }
    });
  });

  // Bottom progress indicator clicks
  steps.forEach((step, idx) => {
    step.addEventListener('click', () => {
      setActive(idx, { scrollCard: true });
    });
  });

  // Sync progress indicator when swiping horizontally on mobile
  if ('IntersectionObserver' in window) {
    const mobileObserver = new IntersectionObserver(
      (entries) => {
        if (window.innerWidth > 640) return;
        entries.forEach((entry) => {
          if (entry.isIntersecting && entry.intersectionRatio >= 0.6) {
            const idx = Number(entry.target.dataset.index);
            if (!Number.isNaN(idx) && idx !== activeIndex) {
              setActive(idx);
            }
          }
        });
      },
      { root: accordion, threshold: 0.6 }
    );

    panels.forEach((panel) => mobileObserver.observe(panel));
  }
}

/**
 * Section 04: Bestsellers Wishlist, Cart & Carousel Controls
 */
function initShopInteractions() {
  const track = document.getElementById('bestsellersTrack');
  const prevBtn = document.getElementById('bestsellerPrev');
  const nextBtn = document.getElementById('bestsellerNext');
  const cartBadge = document.querySelector('.cart-badge');

  if (track && prevBtn && nextBtn) {
    const scrollStep = () => Math.max(280, Math.round(track.clientWidth * 0.78));
    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -scrollStep(), behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: scrollStep(), behavior: 'smooth' });
    });
  }

  document.querySelectorAll('.wishlist-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const liked = btn.classList.toggle('is-liked');
      btn.setAttribute('aria-pressed', String(liked));
    });
  });

  let cartCount = Number(cartBadge?.textContent || 0);
  document.querySelectorAll('.btn-add-cart').forEach((btn) => {
    btn.addEventListener('click', () => {
      cartCount += 1;
      if (cartBadge) cartBadge.textContent = String(cartCount);
      btn.classList.add('is-added');
      btn.textContent = 'ADDED ✓';
      clearTimeout(btn._resetTimer);
      btn._resetTimer = setTimeout(() => {
        btn.classList.remove('is-added');
        btn.textContent = 'ADD TO CART';
      }, 1400);
    });
  });
}
