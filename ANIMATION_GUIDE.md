# YSERF Animation Guide

Implemented in [animations.css](file:///C:/xampp/htdocs/YSERF/public/assets/css/animations.css) and [yserf-app.js](file:///C:/xampp/htdocs/YSERF/public/assets/js/yserf-app.js).

## Techniques Used

1. **Hero Section**: Subtle GPU-accelerated background drift (`heroBgDrift`) and staggered text entrance (`heroFadeUp`).
2. **Scroll Reveal**: Lightweight `IntersectionObserver` adds `.is-visible` to `.reveal` sections cleanly once without re-triggering jank.
3. **Card & Image Hover**: CSS `transform: translateY(-4px)` elevation and `scale(1.05)` image zoom inside `.yserf-card-img-wrap`.
4. **Stat Counters**: Eased `requestAnimationFrame` count-up on `[data-counter]` elements displaying live MySQL totals.
5. **Gallery Lightbox**: Smooth opacity fade modal with keyboard `Escape` and backdrop dismissal.
6. **Sidebar & Drawer**: Smooth CSS width (`276px` ↔ `78px`) and mobile `translateX` transitions in [yserf-design-system.css](file:///C:/xampp/htdocs/YSERF/public/assets/css/yserf-design-system.css).

## Accessibility

`@media (prefers-reduced-motion: reduce)` disables animations and transitions and forces immediate `.reveal` visibility.
