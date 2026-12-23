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

  // 1b. Hero Background Slideshow (3.6s seamless layered crossfade, preloaded)
  const heroContainer = document.querySelector('[data-hero-slideshow]');
  if (heroContainer) {
    const slides = Array.from(heroContainer.querySelectorAll('.pub-hero-slide'));
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (slides.length > 1 && !prefersReduced) {
      let current = 0;

      const ensureLoaded = (img) => {
        if (!img) return Promise.resolve(false);
        if (img.complete && img.naturalWidth > 0) return Promise.resolve(true);
        return new Promise((resolve) => {
          const pre = new Image();
          pre.onload = () => {
            if (typeof pre.decode === 'function') {
              pre.decode().then(() => resolve(true)).catch(() => resolve(true));
            } else {
              resolve(true);
            }
          };
          pre.onerror = () => resolve(false);
          pre.src = img.currentSrc || img.getAttribute('src') || '';
        });
      };

      const preloadAll = () => {
        slides.slice(1).forEach((img) => {
          ensureLoaded(img);
        });
      };
      if (document.readyState === 'complete') {
        preloadAll();
      } else {
        window.addEventListener('load', preloadAll, { once: true });
      }

      const advanceSlide = async () => {
        const next = (current + 1) % slides.length;
        const ok = await ensureLoaded(slides[next]);
        if (ok && next !== current) {
          slides.forEach((s) => s.classList.remove('is-prev'));
          slides[current].classList.add('is-prev');
          slides[current].classList.remove('is-active');
          slides[next].classList.add('is-active');
          current = next;
        }
        window.setTimeout(advanceSlide, 3600);
      };
      window.setTimeout(advanceSlide, 3600);
    }
  }

  // 1c. Sticky navbar scroll elevation + hide floating Donate when mobile menu opens
  const navbarWrap = document.querySelector('.pub-navbar-wrap');
  if (navbarWrap) {
    const syncNavScroll = () => {
      navbarWrap.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    syncNavScroll();
    window.addEventListener('scroll', syncNavScroll, { passive: true });
  }

  const donateButton = document.querySelector('.pub-floating-donate');
  const mobileDrawer = document.getElementById('pubMobileMenu');
  if (donateButton && mobileDrawer) {
    mobileDrawer.addEventListener('show.bs.offcanvas', () => {
      donateButton.classList.add('is-drawer-hidden');
    });
    mobileDrawer.addEventListener('hidden.bs.offcanvas', () => {
      donateButton.classList.remove('is-drawer-hidden');
    });
  }

  // 2. Gentle Staggered Scroll-Reveal Observer (never hides initially visible content)
  const reducedMotion = Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  const reveals = Array.from(document.querySelectorAll('.reveal, .pub-photo-frame, .pub-about-hero-frame, .pub-impact-timeline-item'));
  if ('IntersectionObserver' in window && reveals.length > 0 && !reducedMotion) {
    // Assign short, natural stagger delays inside grids
    document.querySelectorAll('.row').forEach((row) => {
      const items = row.querySelectorAll(':scope > [class*="col-"] > .reveal, :scope > .reveal, .pub-impact-timeline-item');
      items.forEach((el, idx) => {
        if (idx > 0 && idx < 8) {
          el.style.setProperty('--stagger-delay', `${Math.min(idx * 45, 240)}ms`);
        }
      });
    });

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.remove('is-reveal-pending');
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.02, rootMargin: '0px 0px 45px 0px' }
    );
    reveals.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.96) {
        el.classList.add('is-visible');
      } else {
        el.classList.add('is-reveal-pending');
        observer.observe(el);
      }
    });
    setTimeout(() => reveals.forEach((el) => {
      el.classList.remove('is-reveal-pending');
      el.classList.add('is-visible');
    }), 1100);
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  // 2b. Unified Verified Statistics Counter (supports prefix/suffix & avoids double-counting)
  const statNums = document.querySelectorAll('[data-countup]:not(.impact-counter)');
  if (statNums.length > 0 && !reducedMotion) {
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        if (el.dataset.counted === '1') {
          countObserver.unobserve(el);
          return;
        }
        el.dataset.counted = '1';
        const target = parseInt(el.getAttribute('data-countup') || '0', 10);
        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';
        if (target > 0) {
          const start = performance.now();
          const duration = 850;
          const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = Math.round(target * eased);
            el.textContent = prefix + val.toLocaleString('en-IN') + suffix;
            if (p < 1) requestAnimationFrame(tick);
          };
          requestAnimationFrame(tick);
        }
        countObserver.unobserve(el);
      });
    }, { threshold: 0.15 });
    statNums.forEach((el) => countObserver.observe(el));
  }

  // 2c. Scroll Progress Bar, Hero Subtle Parallax & Scroll Cue
  const scrollBar = document.getElementById('pubScrollProgress');
  const heroSlides = document.querySelectorAll('.pub-hero-slide');
  if (scrollBar || (heroSlides.length > 0 && !reducedMotion)) {
    let scrollTicking = false;
    const syncScrollMotion = () => {
      scrollTicking = false;
      const doc = document.documentElement;
      const maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
      const progress = Math.min(1, Math.max(0, window.scrollY / maxScroll));
      if (scrollBar) {
        scrollBar.style.transform = `scaleX(${progress.toFixed(4)})`;
      }
      if (!reducedMotion && heroSlides.length > 0 && window.scrollY < 760) {
        const offset = Math.round(window.scrollY * 0.12);
        document.documentElement.style.setProperty('--hero-parallax', `${offset}px`);
      }
    };
    syncScrollMotion();
    window.addEventListener('scroll', () => {
      if (!scrollTicking) {
        scrollTicking = true;
        requestAnimationFrame(syncScrollMotion);
      }
    }, { passive: true });
  }

  document.querySelectorAll('[data-hero-scroll]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetSel = btn.getAttribute('data-hero-scroll') || '#sec-intro';
      document.querySelector(targetSel)?.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
    });
  });

  // 2d. Tactile Click Ripple Feedback on Primary Interactive Controls
  if (!reducedMotion) {
    const rippleSel = '.btn-pub-navy, .btn-pub-teal, .btn-pub-gold, .btn-pub-outline, .pub-anchor-pill, .pub-gallery-filter-btn, .course-cat-btn, .dept-cluster-btn, .inst-tab-btn';
    document.addEventListener('pointerdown', (e) => {
      const target = e.target.closest(rippleSel);
      if (!target || target.disabled) return;
      const rect = target.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      const size = Math.max(rect.width, rect.height) * 1.9;
      const wave = document.createElement('span');
      wave.className = 'yserf-ripple';
      wave.style.width = `${size}px`;
      wave.style.height = `${size}px`;
      wave.style.left = `${e.clientX - rect.left}px`;
      wave.style.top = `${e.clientY - rect.top}px`;
      target.appendChild(wave);
      wave.addEventListener('animationend', () => wave.remove(), { once: true });
    }, { passive: true });
  }

  // 3. Gallery Lightbox (supports Prev/Next across visible items, Keyboard & Touch Swipe)
  const lightbox = document.getElementById('yserf-lightbox');
  if (lightbox) {
    const lbImg = lightbox.querySelector('img');
    const lbTitle = lightbox.querySelector('[data-lb-title]');
    const lbCaption = lightbox.querySelector('[data-lb-caption]');
    const lbCategory = lightbox.querySelector('[data-lb-category]');
    const lbCounter = lightbox.querySelector('[data-lb-counter]');
    const closeBtn = lightbox.querySelector('[data-lb-close]');
    const prevBtn = lightbox.querySelector('[data-lb-prev]');
    const nextBtn = lightbox.querySelector('[data-lb-next]');

    let activeGroup = [];
    let activeIdx = 0;
    let lastTriggerEl = null;

    const isTileVisible = (el) => {
      if (!el || !el.isConnected) return false;
      const itemWrap = el.closest('.pub-gallery-item');
      if (itemWrap && (itemWrap.classList.contains('d-none') || getComputedStyle(itemWrap).display === 'none')) {
        return false;
      }
      return getComputedStyle(el).display !== 'none';
    };

    const renderSlide = (idx) => {
      const tile = activeGroup[idx];
      if (!tile) return;
      activeIdx = idx;
      if (lbImg) {
        lbImg.style.opacity = '0.45';
        const src = tile.getAttribute('data-gallery-src') || '';
        const title = tile.getAttribute('data-gallery-title') || 'YSERF Gallery';
        lbImg.onload = () => { lbImg.style.opacity = '1'; };
        lbImg.src = src;
        lbImg.alt = title;
        if (lbImg.complete) lbImg.style.opacity = '1';
      }
      if (lbTitle) lbTitle.textContent = tile.getAttribute('data-gallery-title') || '';
      if (lbCaption) lbCaption.textContent = tile.getAttribute('data-gallery-caption') || '';

      const catLabel = tile.getAttribute('data-gallery-category') || '';
      if (lbCategory) {
        if (catLabel) {
          lbCategory.textContent = catLabel;
          lbCategory.classList.remove('d-none');
        } else {
          lbCategory.classList.add('d-none');
        }
      }

      const hasMulti = activeGroup.length > 1;
      if (lbCounter) {
        if (hasMulti) {
          lbCounter.textContent = `${activeIdx + 1} / ${activeGroup.length}`;
          lbCounter.classList.remove('d-none');
        } else {
          lbCounter.classList.add('d-none');
        }
      }
      if (prevBtn) prevBtn.classList.toggle('d-none', !hasMulti);
      if (nextBtn) nextBtn.classList.toggle('d-none', !hasMulti);
    };

    const stepSlide = (delta) => {
      if (activeGroup.length < 2) return;
      const nextIdx = (activeIdx + delta + activeGroup.length) % activeGroup.length;
      renderSlide(nextIdx);
    };

    const closeLightbox = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') {
        lastTriggerEl.focus({ preventScroll: true });
      }
      lastTriggerEl = null;
    };

    const openLightbox = (tile) => {
      lastTriggerEl = tile;
      const groupName = tile.getAttribute('data-gallery-group');
      const scopeRoot = groupName
        ? document.querySelectorAll(`[data-gallery-src][data-gallery-group="${groupName}"]`)
        : (tile.closest('section')?.querySelectorAll('[data-gallery-src]') || [tile]);
      activeGroup = Array.from(scopeRoot).filter(isTileVisible);
      if (!activeGroup.includes(tile)) activeGroup = [tile];
      const idx = Math.max(0, activeGroup.indexOf(tile));

      renderSlide(idx);
      lightbox.classList.add('open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      closeBtn?.focus({ preventScroll: true });
    };

    document.querySelectorAll('[data-gallery-src]').forEach((tile) => {
      tile.addEventListener('click', () => openLightbox(tile));
      tile.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openLightbox(tile);
        }
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); stepSlide(-1); });
    if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); stepSlide(1); });

    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox || e.target.closest('.pub-lightbox-dialog') === e.target) {
        closeLightbox();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('open')) return;
      if (e.key === 'Escape') closeLightbox();
      else if (e.key === 'ArrowLeft') { e.preventDefault(); stepSlide(-1); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); stepSlide(1); }
    });

    let touchStartX = 0;
    let touchStartY = 0;
    lightbox.addEventListener('touchstart', (e) => {
      if (e.changedTouches && e.changedTouches[0]) {
        touchStartX = e.changedTouches[0].clientX;
        touchStartY = e.changedTouches[0].clientY;
      }
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
      if (!lightbox.classList.contains('open') || !e.changedTouches || !e.changedTouches[0]) return;
      const dx = e.changedTouches[0].clientX - touchStartX;
      const dy = e.changedTouches[0].clientY - touchStartY;
      if (Math.abs(dx) >= 45 && Math.abs(dx) > Math.abs(dy) * 1.2) {
        stepSlide(dx < 0 ? 1 : -1);
      }
    }, { passive: true });
  }

  // 4. Custom Video Overlay Play Button & Foundation Anthem Audio Player (no autoplay, mutual pause)
  document.querySelectorAll('[data-video-showcase]').forEach((wrap) => {
    const video = wrap.querySelector('video');
    const playOverlay = wrap.querySelector('[data-video-overlay-play]');
    if (!video || !playOverlay) return;

    playOverlay.addEventListener('click', (e) => {
      e.preventDefault();
      const attempt = video.play();
      if (attempt && typeof attempt.then === 'function') {
        attempt.then(() => {
          wrap.classList.add('has-started');
        }).catch(() => {
          video.muted = true;
          video.play().then(() => {
            wrap.classList.add('has-started');
          }).catch(() => {
            wrap.classList.add('has-started');
          });
        });
      } else {
        wrap.classList.add('has-started');
      }
    });
    video.addEventListener('play', () => {
      wrap.classList.add('has-started');
    });
    video.addEventListener('ended', () => {
      wrap.classList.remove('has-started');
    });
  });

  const audioBoxes = document.querySelectorAll('[data-audio-player]');
  const pageVideos = Array.from(document.querySelectorAll('.pub-video-frame video'));

  const fmtTime = (sec) => {
    if (!Number.isFinite(sec) || sec < 0) return '00:00';
    const m = Math.floor(sec / 60);
    const s = Math.floor(sec % 60);
    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
  };

  audioBoxes.forEach((box) => {
    const audio = box.querySelector('audio');
    const playBtn = box.querySelector('[data-audio-toggle]');
    const playIcon = box.querySelector('[data-audio-toggle] i');
    const seek = box.querySelector('[data-audio-seek]');
    const curEl = box.querySelector('[data-audio-current]');
    const durEl = box.querySelector('[data-audio-duration]');
    const muteBtn = box.querySelector('[data-audio-mute]');
    const muteIcon = box.querySelector('[data-audio-mute] i');
    const volRange = box.querySelector('[data-audio-volume]');
    if (!audio || !playBtn) return;

    const isHi = document.documentElement.lang === 'hi';
    const syncPlayIcon = () => {
      const playing = !audio.paused && !audio.ended;
      if (playIcon) {
        playIcon.className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
      }
      playBtn.setAttribute('aria-label', playing ? (isHi ? 'राष्ट्रगान/गीत रोकें' : 'Pause anthem') : (isHi ? 'गीत चलाएँ' : 'Play anthem'));
    };

    const syncMuteIcon = () => {
      const muted = audio.muted || audio.volume === 0;
      if (muteIcon) {
        muteIcon.className = muted ? 'bi bi-volume-mute-fill' : 'bi bi-volume-up-fill';
      }
      if (muteBtn) muteBtn.setAttribute('aria-label', muted ? (isHi ? 'आवाज़ चालू करें' : 'Unmute audio') : (isHi ? 'आवाज़ बंद करें' : 'Mute audio'));
    };

    audio.addEventListener('loadedmetadata', () => {
      if (durEl) durEl.textContent = fmtTime(audio.duration);
      if (seek && Number.isFinite(audio.duration)) seek.max = String(Math.floor(audio.duration));
    });

    audio.addEventListener('timeupdate', () => {
      if (curEl) curEl.textContent = fmtTime(audio.currentTime);
      if (seek && Number.isFinite(audio.duration) && audio.duration > 0) {
        seek.value = String(Math.floor(audio.currentTime));
      }
    });

    audio.addEventListener('play', () => {
      pageVideos.forEach((v) => {
        if (!v.paused) v.pause();
      });
      syncPlayIcon();
    });
    audio.addEventListener('pause', syncPlayIcon);
    audio.addEventListener('ended', () => {
      audio.currentTime = 0;
      syncPlayIcon();
    });

    playBtn.addEventListener('click', () => {
      if (audio.paused) {
        audio.play().catch(() => {});
      } else {
        audio.pause();
      }
    });

    if (seek) {
      seek.addEventListener('input', () => {
        if (Number.isFinite(audio.duration) && audio.duration > 0) {
          audio.currentTime = Number(seek.value);
        }
      });
    }

    if (muteBtn) {
      muteBtn.addEventListener('click', () => {
        audio.muted = !audio.muted;
        syncMuteIcon();
      });
    }

    if (volRange) {
      volRange.addEventListener('input', () => {
        const val = Math.min(1, Math.max(0, Number(volRange.value)));
        audio.volume = val;
        audio.muted = val === 0;
        syncMuteIcon();
      });
    }

    pageVideos.forEach((v) => {
      v.addEventListener('play', () => {
        if (!audio.paused) audio.pause();
      });
    });

    syncPlayIcon();
    syncMuteIcon();
  });

  // 5. Back-to-top button visibility & smooth scroll
  const backToTop = document.getElementById('pubBackToTop');
  if (backToTop) {
    const syncTopBtn = () => backToTop.classList.toggle('is-visible', window.scrollY > 360);
    syncTopBtn();
    window.addEventListener('scroll', syncTopBtn, { passive: true });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // 6. Reusable Public Filter & JSON Form Helpers (eliminates inline page script duplication)
  window.YserfPublic = {
    bindFilterGroup(cfg) {
      let activeVal = cfg.initial || 'ALL';
      const searchEl = cfg.searchSelector ? document.querySelector(cfg.searchSelector) : null;
      const items = document.querySelectorAll(cfg.itemSelector);
      const btns = document.querySelectorAll(cfg.btnSelector);
      const activeCls = cfg.activeClass || 'btn-pub-navy btn-sm';
      const inactiveCls = cfg.inactiveClass || 'btn btn-sm btn-outline-secondary';

      const apply = (nextVal) => {
        if (nextVal !== undefined) {
          activeVal = nextVal;
          btns.forEach((b) => {
            b.className = (b.dataset[cfg.dataKey] === activeVal ? activeCls : inactiveCls) + (cfg.btnClassSuffix ? ' ' + cfg.btnClassSuffix : '');
          });
        }
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        items.forEach((el) => {
          const okKey = activeVal === 'ALL' || el.dataset[cfg.dataKey] === activeVal;
          const okSearch = !q || (el.dataset.search || '').includes(q);
          el.classList.toggle('d-none', !(okKey && okSearch));
        });
      };

      btns.forEach((btn) => btn.addEventListener('click', () => apply(btn.dataset[cfg.dataKey])));
      if (searchEl) searchEl.addEventListener('input', () => apply());
      return apply;
    },

    bindJsonForm(formId, feedbackId, endpoint, buildPayload, options = {}) {
      const form = document.getElementById(formId);
      const box = document.getElementById(feedbackId);
      if (!form || !box) return;
      const submitBtn = form.querySelector('button[type="submit"]');
      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (submitBtn) submitBtn.disabled = true;
        box.className = 'alert d-none';
        try {
          const resp = await fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify(buildPayload(form)),
          });
          const isHi = document.documentElement.lang === 'hi';
          const data = await resp.json();
          if (!resp.ok || !data.success) throw new Error(data.message || options.errorMessage || (isHi ? 'सबमिशन विफल रहा। कृपया पुनः प्रयास करें।' : 'Submission failed.'));
          box.className = 'alert alert-success';
          if (typeof options.onSuccess === 'function') {
            options.onSuccess(box, data, form);
          } else {
            box.textContent = data.message || (isHi ? 'सफलतापूर्वक जमा हो गया।' : 'Submitted successfully.');
          }
          form.reset();
        } catch (err) {
          const isHi = document.documentElement.lang === 'hi';
          box.className = 'alert alert-danger';
          box.textContent = err.message || options.errorMessage || (isHi ? 'सबमिशन विफल रहा। कृपया पुनः प्रयास करें।' : 'Submission failed.');
        } finally {
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    },
  };

  // 7. Desktop Fine-Pointer Interactive Engine (Custom Cursor, Magnetic CTAs, Hero Spotlight & 3D Card Tilt)
  const canHover3D = Boolean(window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches);
  if (canHover3D && !reducedMotion) {
    // 7a. Custom Subtle Bhagwa Cursor (dot + trailing rAF ring)
    const cDot = document.createElement('span');
    cDot.className = 'yserf-cursor-dot no-print';
    cDot.setAttribute('aria-hidden', 'true');
    const cRing = document.createElement('span');
    cRing.className = 'yserf-cursor-ring no-print';
    cRing.setAttribute('aria-hidden', 'true');
    document.body.append(cDot, cRing);

    let mx = -100, my = -100, rx = -100, ry = -100, cursorLoopActive = false;
    const hoverSel = 'a, button, [role="button"], .pub-program-card, .pub-gallery-tile, .pub-course-cat-bar, .accordion-button';
    const inputSel = 'input, textarea, select';

    const tickCursor = () => {
      rx += (mx - rx) * 0.22;
      ry += (my - ry) * 0.22;
      cDot.style.transform = `translate3d(${mx}px, ${my}px, 0)`;
      cRing.style.transform = `translate3d(${rx.toFixed(1)}px, ${ry.toFixed(1)}px, 0)`;
      if (Math.abs(mx - rx) > 0.2 || Math.abs(my - ry) > 0.2) {
        requestAnimationFrame(tickCursor);
      } else {
        cursorLoopActive = false;
      }
    };

    document.addEventListener('pointermove', (e) => {
      if (e.pointerType !== 'mouse') return;
      mx = e.clientX;
      my = e.clientY;
      const inInput = Boolean(e.target.closest(inputSel));
      document.body.classList.toggle('yserf-cursor-active', !inInput);
      document.body.classList.toggle('yserf-cursor-hover', !inInput && Boolean(e.target.closest(hoverSel)));
      if (!cursorLoopActive) {
        cursorLoopActive = true;
        requestAnimationFrame(tickCursor);
      }
    }, { passive: true });

    document.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'mouse') document.body.classList.add('yserf-cursor-pressed');
    }, { passive: true });
    document.addEventListener('pointerup', () => document.body.classList.remove('yserf-cursor-pressed'), { passive: true });
    document.addEventListener('mouseleave', () => document.body.classList.remove('yserf-cursor-active', 'yserf-cursor-hover', 'yserf-cursor-pressed'));

    // 7b. Selective Magnetic Micro-Pull on Primary CTAs
    document.querySelectorAll('.pub-hero-cta-row .btn-pub-navy, .pub-hero-cta-row .btn-pub-outline, .pub-header-cta, .pub-floating-donate').forEach((btn) => {
      btn.classList.add('pub-magnetic');
      btn.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        const r = btn.getBoundingClientRect();
        if (!r.width || !r.height) return;
        const ox = Math.max(-4.5, Math.min(4.5, ((e.clientX - r.left) / r.width - 0.5) * 9));
        const oy = Math.max(-4.5, Math.min(4.5, ((e.clientY - r.top) / r.height - 0.5) * 9));
        btn.style.setProperty('--mag-x', `${ox.toFixed(1)}px`);
        btn.style.setProperty('--mag-y', `${oy.toFixed(1)}px`);
      }, { passive: true });
      btn.addEventListener('pointerleave', () => {
        btn.style.setProperty('--mag-x', '0px');
        btn.style.setProperty('--mag-y', '0px');
      });
    });

    // 7c. Hero Ambient Light Tracking
    document.querySelectorAll('.pub-hero, .pub-about-hero').forEach((hero) => {
      hero.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        const r = hero.getBoundingClientRect();
        if (!r.width || !r.height) return;
        hero.style.setProperty('--hx', `${((e.clientX - r.left) / r.width * 100).toFixed(1)}%`);
        hero.style.setProperty('--hy', `${((e.clientY - r.top) / r.height * 100).toFixed(1)}%`);
        hero.style.setProperty('--h-glow', '1');
      }, { passive: true });
      hero.addEventListener('pointerleave', () => hero.style.setProperty('--h-glow', '0'));
    });

    // 7d. 3D Card Tilt & Cursor-Following Reflection Sheen
    document.querySelectorAll('.pub-focus-card, .pub-program-card, .pub-course-card, .pub-trustee-card, .pub-vision-card, .pub-card-dark').forEach((card) => {
      let cardRaf = 0;
      card.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        const cx = e.clientX;
        const cy = e.clientY;
        if (cardRaf) cancelAnimationFrame(cardRaf);
        cardRaf = requestAnimationFrame(() => {
          const rect = card.getBoundingClientRect();
          if (!rect.width || !rect.height) return;
          const nx = (cx - rect.left) / rect.width;
          const ny = (cy - rect.top) / rect.height;
          const dx = nx - 0.5;
          const dy = ny - 0.5;
          card.style.setProperty('--cx', `${(nx * 100).toFixed(1)}%`);
          card.style.setProperty('--cy', `${(ny * 100).toFixed(1)}%`);
          card.style.setProperty('--card-glow', '1');
          card.style.transform = `perspective(920px) rotateX(${(-dy * 4.0).toFixed(2)}deg) rotateY(${(dx * 4.0).toFixed(2)}deg) translateY(-4px)`;
        });
      }, { passive: true });
      card.addEventListener('pointerleave', () => {
        if (cardRaf) cancelAnimationFrame(cardRaf);
        card.style.setProperty('--card-glow', '0');
        card.style.transform = '';
      });
    });
  }
}());
