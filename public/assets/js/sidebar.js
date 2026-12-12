(function () {
  'use strict';

  const sidebar = document.getElementById('portal-sidebar');
  const collapseBtn = document.getElementById('sidebar-collapse-btn');
  const mobileBtn = document.getElementById('mobile-sidebar-btn');
  const backdrop = document.getElementById('sidebar-backdrop');

  function setMobileOpen(open) {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('mobile-open', open);
    backdrop.classList.toggle('visible', open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', String(open));
  }

  function syncTooltips() {
    if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip || !sidebar) return;
    const isCollapsedDesktop = sidebar.classList.contains('collapsed') && window.matchMedia('(min-width: 992px)').matches;
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
      const existing = bootstrap.Tooltip.getInstance(el);
      if (isCollapsedDesktop) {
        if (!existing) new bootstrap.Tooltip(el, { trigger: 'hover focus', boundary: 'window' });
      } else if (existing) {
        existing.dispose();
      }
    });
  }

  if (sidebar && collapseBtn) {
    const storageKey = sidebar.getAttribute('data-storage-key') || 'yserf_portal_sidebar';
    const saved = window.localStorage.getItem(storageKey);
    if (saved === 'collapsed' && window.matchMedia('(min-width: 992px)').matches) {
      sidebar.classList.add('collapsed');
      collapseBtn.setAttribute('aria-expanded', 'false');
    }

    collapseBtn.addEventListener('click', () => {
      const isCollapsed = sidebar.classList.toggle('collapsed');
      collapseBtn.setAttribute('aria-expanded', String(!isCollapsed));
      window.localStorage.setItem(storageKey, isCollapsed ? 'collapsed' : 'expanded');
      syncTooltips();
    });
  }

  if (mobileBtn) {
    mobileBtn.addEventListener('click', () => {
      setMobileOpen(!sidebar.classList.contains('mobile-open'));
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', () => setMobileOpen(false));
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setMobileOpen(false);
  });

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 992px)').matches) setMobileOpen(false);
    syncTooltips();
  });

  // Expandable / collapsible submenu groups
  document.querySelectorAll('.sidebar-group-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-target');
      const submenu = targetId ? document.getElementById(targetId) : null;
      if (!submenu) return;
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!expanded));
      submenu.classList.toggle('collapsed-group', expanded);
    });
  });

  // Close mobile drawer after selecting a menu link
  document.querySelectorAll('.sidebar-link').forEach((link) => {
    link.addEventListener('click', () => {
      if (window.matchMedia('(max-width: 991.98px)').matches) {
        setMobileOpen(false);
      }
    });
  });

  syncTooltips();
}());
