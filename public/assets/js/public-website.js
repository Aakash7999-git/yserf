(function () {
  'use strict';

  // 1. Desktop click-toggle & outside-click close for nav dropdowns
  const navItems = document.querySelectorAll('.pub-nav-item[data-has-dropdown]');
  navItems.forEach((item) => {
    const trigger = item.querySelector('.pub-nav-link');
    if (!trigger) return;

    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const isOpen = item.classList.contains('open');
      navItems.forEach((other) => {
        other.classList.remove('open');
        other.querySelector('.pub-nav-link')?.setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        item.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.pub-nav-item[data-has-dropdown]')) {
      navItems.forEach((item) => {
        item.classList.remove('open');
        item.querySelector('.pub-nav-link')?.setAttribute('aria-expanded', 'false');
      });
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      navItems.forEach((item) => {
        item.classList.remove('open');
        item.querySelector('.pub-nav-link')?.setAttribute('aria-expanded', 'false');
      });
    }
  });

  // 2. Gentle scroll-reveal observer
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
      { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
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
        if (lbImg) {
          lbImg.src = tile.getAttribute('data-gallery-src') || '';
          lbImg.alt = tile.getAttribute('data-gallery-title') || 'YSERF Gallery';
        }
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
}());
