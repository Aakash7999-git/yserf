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

  // 2. Gentle scroll-reveal observer (never hides initially visible content)
  const reveals = Array.from(document.querySelectorAll('.reveal'));
  if ('IntersectionObserver' in window && reveals.length > 0 && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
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
      { threshold: 0.02, rootMargin: '0px 0px 40px 0px' }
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
    }), 1200);
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  // 2b. Subtle verified statistics counter
  const statNums = document.querySelectorAll('[data-countup]');
  if (statNums.length > 0 && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseInt(el.getAttribute('data-countup') || '0', 10);
        if (target > 0) {
          let cur = 0;
          const step = Math.max(1, Math.ceil(target / 22));
          const timer = setInterval(() => {
            cur = Math.min(target, cur + step);
            el.textContent = String(cur);
            if (cur >= target) clearInterval(timer);
          }, 28);
        }
        countObserver.unobserve(el);
      });
    }, { threshold: 0.15 });
    statNums.forEach((el) => countObserver.observe(el));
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

    const openLightbox = (tile) => {
      if (lbImg) {
        lbImg.src = tile.getAttribute('data-gallery-src') || '';
        lbImg.alt = tile.getAttribute('data-gallery-title') || 'YSERF Gallery';
      }
      if (lbTitle) lbTitle.textContent = tile.getAttribute('data-gallery-title') || '';
      if (lbCaption) lbCaption.textContent = tile.getAttribute('data-gallery-caption') || '';
      lightbox.classList.add('open');
      lightbox.setAttribute('aria-hidden', 'false');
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
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox();
    });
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

    const syncPlayIcon = () => {
      const playing = !audio.paused && !audio.ended;
      if (playIcon) {
        playIcon.className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
      }
      playBtn.setAttribute('aria-label', playing ? 'Pause anthem' : 'Play anthem');
    };

    const syncMuteIcon = () => {
      const muted = audio.muted || audio.volume === 0;
      if (muteIcon) {
        muteIcon.className = muted ? 'bi bi-volume-mute-fill' : 'bi bi-volume-up-fill';
      }
      if (muteBtn) muteBtn.setAttribute('aria-label', muted ? 'Unmute audio' : 'Mute audio');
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
          const data = await resp.json();
          if (!resp.ok || !data.success) throw new Error(data.message || options.errorMessage || 'Submission failed.');
          box.className = 'alert alert-success';
          if (typeof options.onSuccess === 'function') {
            options.onSuccess(box, data, form);
          } else {
            box.textContent = data.message || 'Submitted successfully.';
          }
          form.reset();
        } catch (err) {
          box.className = 'alert alert-danger';
          box.textContent = err.message || options.errorMessage || 'Submission failed.';
        } finally {
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    },
  };

  // 7. Subtle 3D Interactive Pointer Perspective on Featured Cards (desktop fine pointer only)
  const canHover3D = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (canHover3D && !reducedMotion) {
    document.querySelectorAll('.pub-focus-card, .pub-program-card, .pub-course-card, .pub-trustee-card, .pub-vision-card').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const dx = (e.clientX - rect.left) / rect.width - 0.5;
        const dy = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.transform = `perspective(900px) rotateX(${(-dy * 4.2).toFixed(2)}deg) rotateY(${(dx * 4.2).toFixed(2)}deg) translateY(-4px)`;
      });
      card.addEventListener('pointerleave', () => {
        card.style.transform = '';
      });
    });
  }
}());
