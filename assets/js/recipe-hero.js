/**
 * Gau Prakruthi Naturals — Section: Animated Recipe Hero
 * Choreographed entrance, gravity-driven millet stream, subtle bowl rotation,
 * independent floating leaves, and scroll response.
 */
(function () {
  'use strict';

  function initRecipeHero() {
    if (typeof window.__gauRecipeHeroCleanup === 'function') {
      window.__gauRecipeHeroCleanup();
    }

    const section = document.getElementById('recipe-hero');
    if (!section) return;

    const stage = section.querySelector('[data-recipe-stage]');
    const canvas = section.querySelector('[data-recipe-canvas]');
    const bowl = section.querySelector('[data-recipe-bowl]');
    const bowlImg = bowl ? bowl.querySelector('.recipe-bowl-img') : null;
    const scoop = section.querySelector('[data-recipe-scoop]');
    const leaves = Array.from(section.querySelectorAll('[data-recipe-leaf]'));
    const reveals = Array.from(section.querySelectorAll('[data-recipe-reveal]'));

    if (!stage || !canvas) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobile = () => window.innerWidth <= 768;

    let rafId = null;
    let isStageVisible = false;
    let hasEntered = false;
    const tweens = [];

    // -----------------------------------------------------------------------
    // 1. Gravity-Driven Falling Millet Grain Particle Stream (Canvas)
    // -----------------------------------------------------------------------
    const ctx = canvas.getContext('2d');
    const grainImg = new Image();
    let grainSpriteReady = false;
    grainImg.onload = () => {
      grainSpriteReady = true;
    };
    grainImg.src = stage.dataset.grainSrc || '03_falling_grains.png';

    // Sample regions inside 03_falling_grains.png (219 x 450) containing single millet grains
    const spriteCrops = [
      { sx: 106, sy: 2, sw: 24, sh: 24 },
      { sx: 82, sy: 24, sw: 22, sh: 22 },
      { sx: 140, sy: 44, sw: 22, sh: 22 },
      { sx: 162, sy: 62, sw: 22, sh: 22 },
      { sx: 120, sy: 100, sw: 22, sh: 24 },
      { sx: 140, sy: 196, sw: 22, sh: 22 },
    ];

    const particles = [];
    const maxParticles = () => (isMobile() ? 11 : 22);

    const resizeCanvas = () => {
      const rect = stage.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.max(1, Math.round(rect.width * dpr));
      canvas.height = Math.max(1, Math.round(rect.height * dpr));
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    const spawnParticle = (staggerY = false) => {
      const w = stage.clientWidth || 500;
      const h = stage.clientHeight || 470;
      // Scoop pouring lip coordinates
      const originX = w * 0.56 + (Math.random() - 0.5) * (w * 0.055);
      const originY = h * 0.24 + (staggerY ? Math.random() * (h * 0.42) : Math.random() * 10);
      return {
        x: originX,
        y: originY,
        vx: (Math.random() - 0.52) * 18,
        vy: 35 + Math.random() * 45,
        gravity: 185 + Math.random() * 65,
        swayAmp: 3 + Math.random() * 6,
        swayFreq: 2 + Math.random() * 2.5,
        phase: Math.random() * Math.PI * 2,
        size: (isMobile() ? 7 : 10) * (0.76 + Math.random() * 0.42),
        rot: Math.random() * Math.PI * 2,
        vRot: (Math.random() - 0.5) * 2.2,
        crop: spriteCrops[Math.floor(Math.random() * spriteCrops.length)],
        landY: h * (0.64 + Math.random() * 0.05),
      };
    };

    const seedParticles = () => {
      particles.length = 0;
      const count = maxParticles();
      for (let i = 0; i < count; i++) {
        particles.push(spawnParticle(true));
      }
    };

    let lastTime = performance.now();
    const stepParticles = (now) => {
      if (!isStageVisible || reducedMotion) {
        rafId = null;
        return;
      }

      const dt = Math.min((now - lastTime) / 1000, 0.05);
      lastTime = now;

      const w = stage.clientWidth || 500;
      const h = stage.clientHeight || 470;
      ctx.clearRect(0, 0, w, h);

      const targetCount = maxParticles();
      while (particles.length < targetCount) {
        particles.push(spawnParticle(false));
      }
      if (particles.length > targetCount) {
        particles.length = targetCount;
      }

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.vy += p.gravity * dt;
        p.y += p.vy * dt;
        p.x += p.vx * dt + Math.sin(now * 0.001 * p.swayFreq + p.phase) * p.swayAmp * dt;
        p.rot += p.vRot * dt;

        // Fade in at scoop lip & fade out smoothly as grain enters the bowl
        const fadeIn = Math.min(1, Math.max(0, (p.y - h * 0.22) / (h * 0.06)));
        const fadeOut = Math.min(1, Math.max(0, (p.landY - p.y) / (h * 0.08)));
        const alpha = fadeIn * fadeOut;

        if (p.y >= p.landY || alpha <= 0.01) {
          particles[i] = spawnParticle(false);
          continue;
        }

        ctx.save();
        ctx.globalAlpha = alpha * 0.94;
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot);

        if (grainSpriteReady) {
          const { sx, sy, sw, sh } = p.crop;
          ctx.drawImage(grainImg, sx, sy, sw, sh, -p.size / 2, -p.size / 2, p.size, p.size);
        } else {
          ctx.fillStyle = '#E2B459';
          ctx.beginPath();
          ctx.ellipse(0, 0, p.size * 0.42, p.size * 0.34, 0, 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.restore();
      }

      rafId = window.requestAnimationFrame(stepParticles);
    };

    const startParticles = () => {
      if (reducedMotion || rafId !== null) return;
      lastTime = performance.now();
      rafId = window.requestAnimationFrame(stepParticles);
    };

    const stopParticles = () => {
      if (rafId !== null) {
        window.cancelAnimationFrame(rafId);
        rafId = null;
      }
    };

    // -----------------------------------------------------------------------
    // 2. GSAP Choreography: Entrance, Subtle Bowl Rotation & Floating Leaves
    // -----------------------------------------------------------------------
    const hasGsap = typeof window.gsap !== 'undefined';

    if (!reducedMotion && hasGsap) {
      const { gsap } = window;

      // Initial hidden states before entrance
      gsap.set(reveals, { opacity: 0, y: 20 });
      if (bowl) gsap.set(bowl, { opacity: 0, scale: 0.94, xPercent: -50 });
      if (scoop) gsap.set(scoop, { opacity: 0, y: -14, rotation: -3 });
      leaves.forEach((leaf) => gsap.set(leaf, { opacity: 0, y: 12 }));
    }

    const playEntrance = () => {
      if (hasEntered || reducedMotion || !hasGsap) return;
      hasEntered = true;

      const { gsap } = window;
      const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

      tl.to(reveals, {
        opacity: 1,
        y: 0,
        duration: 0.75,
        stagger: 0.11,
      }, 0.05);

      if (bowl) {
        tl.to(bowl, {
          opacity: 1,
          scale: 1,
          duration: 0.9,
          ease: 'power2.out',
        }, 0.18);

        if (bowlImg) {
          gsap.set(bowlImg, { rotation: -2.8, transformOrigin: '50% 55%' });
          const bowlRot = gsap.to(bowlImg, {
            rotation: 2.8,
            duration: 3.4,
            ease: 'sine.inOut',
            yoyo: true,
            repeat: -1,
            delay: 0.4,
          });
          tweens.push(bowlRot);
        }
      }

      if (scoop) {
        tl.to(scoop, {
          opacity: 1,
          y: 0,
          rotation: 0,
          duration: 0.85,
          ease: 'power2.out',
        }, 0.28);

        const scoopSway = gsap.to(scoop, {
          rotation: -1.6,
          y: 4,
          duration: 3.6,
          ease: 'sine.inOut',
          yoyo: true,
          repeat: -1,
          delay: 0.85,
        });
        tweens.push(scoopSway);
      }

      const leafConfigs = [
        { y: -9, rot: 4, dur: 4.2, delay: 0.42 },
        { y: 10, rot: -5, dur: 5.1, delay: 0.56 },
        { y: -8, rot: 3.5, dur: 4.6, delay: 0.70 },
      ];

      leaves.forEach((leaf, idx) => {
        const cfg = leafConfigs[idx] || leafConfigs[0];
        tl.to(leaf, {
          opacity: 1,
          y: 0,
          duration: 0.7,
        }, cfg.delay);

        const floatTween = gsap.to(leaf, {
          y: cfg.y,
          rotation: cfg.rot,
          duration: cfg.dur,
          ease: 'sine.inOut',
          yoyo: true,
          repeat: -1,
          delay: cfg.delay + 0.5,
        });
        tweens.push(floatTween);
      });

      tweens.push(tl);
    };

    // -----------------------------------------------------------------------
    // 3. Subtle Scroll Interaction (Desktop / Tablet only)
    // -----------------------------------------------------------------------
    const onScroll = () => {
      if (reducedMotion || isMobile() || !hasGsap || !hasEntered) return;
      const rect = section.getBoundingClientRect();
      const vh = window.innerHeight || 900;
      const progress = Math.min(Math.max((vh - rect.top) / (vh + rect.height), 0), 1);
      const offset = (progress - 0.5) * 24;

      if (scoop) {
        window.gsap.set(scoop, { y: -offset * 0.65 });
      }
      leaves.forEach((leaf, idx) => {
        const factor = idx === 1 ? -0.45 : 0.4;
        window.gsap.set(leaf, { x: offset * factor * 0.35 });
      });
    };

    // -----------------------------------------------------------------------
    // 4. Visibility Observer & Resize
    // -----------------------------------------------------------------------
    resizeCanvas();
    seedParticles();

    let observer = null;
    if ('IntersectionObserver' in window) {
      observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            isStageVisible = entry.isIntersecting;
            if (entry.isIntersecting) {
              playEntrance();
              startParticles();
            } else {
              stopParticles();
            }
          });
        },
        { threshold: 0.15 }
      );
      observer.observe(section);
    } else {
      isStageVisible = true;
      playEntrance();
      startParticles();
    }

    const onResize = () => {
      resizeCanvas();
    };

    window.addEventListener('resize', onResize, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });

    const cleanup = () => {
      stopParticles();
      if (observer) {
        observer.disconnect();
        observer = null;
      }
      tweens.forEach((t) => {
        if (t && typeof t.kill === 'function') t.kill();
      });
      tweens.length = 0;
      window.removeEventListener('resize', onResize);
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('pagehide', cleanup);
    };

    window.addEventListener('pagehide', cleanup);
    window.__gauRecipeHeroCleanup = cleanup;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRecipeHero, { once: true });
  } else {
    initRecipeHero();
  }
})();
