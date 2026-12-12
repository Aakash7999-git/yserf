(function () {
  'use strict';

  // 1. Scroll-reveal observer
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && reveals.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  // 2. Stat counter animation
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length > 0 && !reducedMotion) {
    const animateCounter = (el) => {
      const target = Number(el.getAttribute('data-counter') || 0);
      const prefix = el.getAttribute('data-prefix') || '';
      const suffix = el.getAttribute('data-suffix') || '';
      if (!Number.isFinite(target) || target <= 0) {
        el.textContent = prefix + target.toLocaleString('en-IN') + suffix;
        return;
      }
      const duration = 900;
      const start = performance.now();
      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(target * eased);
        el.textContent = prefix + current.toLocaleString('en-IN') + suffix;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
      const cObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              cObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.3 }
      );
      counters.forEach((c) => cObserver.observe(c));
    } else {
      counters.forEach(animateCounter);
    }
  }

  // 3. Gallery Lightbox
  const lightbox = document.getElementById('yserf-lightbox');
  if (lightbox) {
    const lbImg = lightbox.querySelector('img');
    const lbTitle = lightbox.querySelector('[data-lb-title]');
    const lbCaption = lightbox.querySelector('[data-lb-caption]');
    const closeBtn = lightbox.querySelector('[data-lb-close]');

    const closeLightbox = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
    };

    document.querySelectorAll('[data-gallery-src]').forEach((tile) => {
      tile.addEventListener('click', () => {
        if (lbImg) lbImg.src = tile.getAttribute('data-gallery-src') || '';
        if (lbImg) lbImg.alt = tile.getAttribute('data-gallery-title') || 'YSERF Gallery';
        if (lbTitle) lbTitle.textContent = tile.getAttribute('data-gallery-title') || '';
        if (lbCaption) lbCaption.textContent = tile.getAttribute('data-gallery-caption') || '';
        lightbox.classList.add('open');
        lightbox.setAttribute('aria-hidden', 'false');
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox();
    });
  }

  // 4. Global Toast Helper
  window.yserfToast = function (message, type) {
    let stack = document.getElementById('yserf-toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'yserf-toast-stack';
      stack.className = 'yserf-toast-stack';
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    const toast = document.createElement('div');
    toast.className = 'yserf-toast ' + (type === 'success' ? 'toast-success' : type === 'error' ? 'toast-error' : '');
    toast.textContent = message;
    stack.appendChild(toast);
    setTimeout(() => toast.remove(), 4200);
  };
}());
