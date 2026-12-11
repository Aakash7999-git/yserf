(function () {
  const sidebar = document.getElementById('admin-sidebar');
  const sidebarToggle = document.getElementById('sidebar-toggle');
  const mobileToggle = document.getElementById('mobile-sidebar-toggle');
  const backdrop = document.getElementById('sidebar-backdrop');

  function setMobileOpen(open) {
    if (!sidebar || !backdrop || !mobileToggle) return;
    sidebar.classList.toggle('open', open);
    backdrop.classList.toggle('visible', open);
    backdrop.hidden = !open;
    mobileToggle.setAttribute('aria-expanded', String(open));
  }

  if (sidebarToggle && sidebar) {
    const stored = window.localStorage.getItem('yserf_admin_sidebar');
    if (stored === 'collapsed' && window.matchMedia('(min-width: 761px)').matches) {
      sidebar.classList.add('collapsed');
      sidebarToggle.setAttribute('aria-expanded', 'false');
    }

    sidebarToggle.addEventListener('click', function () {
      const collapsed = sidebar.classList.toggle('collapsed');
      sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
      window.localStorage.setItem('yserf_admin_sidebar', collapsed ? 'collapsed' : 'expanded');
    });
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', function () {
      setMobileOpen(!sidebar.classList.contains('open'));
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setMobileOpen(false);
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setMobileOpen(false);
  });

  window.addEventListener('resize', function () {
    if (window.matchMedia('(min-width: 761px)').matches) setMobileOpen(false);
  });
}());
