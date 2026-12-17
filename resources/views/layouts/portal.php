<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Auth;
use Yserf\Security;

$app = App::get();
$lang = Translator::lang();
$isHi = Translator::isHindi();
$user = Auth::user();
$availableRoles = Auth::availableRoles();
$csrfToken = Security::csrfToken();
$activeModule = $activeModule ?? 'dashboard';
$activeSection = $activeSection ?? 'home';
$sidebarGroups = $sidebarGroups ?? [];

$otherLang = $isHi ? 'en' : 'hi';
$queryParams = $_GET;
$queryParams['lang'] = $otherLang;
$langToggleUrl = '?' . http_build_query($queryParams);
?>
<!doctype html>
<html lang="<?= View::e($lang) ?>" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? 'YSERF Enterprise ERP') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/erp-portal.css')) ?>" rel="stylesheet">
</head>
<body class="erp-shell">

  <div id="sidebar-backdrop" class="sidebar-backdrop no-print" aria-hidden="true"></div>

  <!-- Role-Aware Collapsible Enterprise Sidebar -->
  <aside id="portal-sidebar" class="portal-sidebar no-print" aria-label="ERP Navigation Sidebar">
    <a href="<?= View::e($app->url('portal.php')) ?>" class="sidebar-brand">
      <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF" class="sidebar-brand-img">
      <div class="sidebar-brand-text">
        <strong>YSERF ERP</strong>
        <small><?= View::e($isHi ? ($user['role_name_hi'] ?? $user['role_name']) : $user['role_name']) ?></small>
      </div>
    </a>

    <button id="sidebar-collapse-btn" class="sidebar-collapse-btn" type="button" aria-label="Collapse or expand sidebar" aria-expanded="true" title="Collapse / Expand Sidebar">
      <i class="bi bi-chevron-left"></i>
    </button>

    <nav class="sidebar-scroll" aria-label="Enterprise Modules">
      <?php foreach ($sidebarGroups as $group):
        $groupActive = false;
        foreach ($group['items'] as $it) {
            if (($it['module'] === $activeModule && $it['section'] === $activeSection)
                || ($it['module'] === $activeModule && $activeModule !== 'dashboard')) {
                $groupActive = true;
                break;
            }
        }
        $expanded = $groupActive || $group['key'] === 'overview';
        $submenuId = 'sidebar-group-' . $group['key'];
      ?>
        <div>
          <button type="button"
                  class="sidebar-group-btn"
                  data-target="<?= View::e($submenuId) ?>"
                  aria-expanded="<?= $expanded ? 'true' : 'false' ?>"
                  title="<?= View::e($isHi ? $group['label_hi'] : $group['label_en']) ?>">
            <span class="sidebar-group-label"><?= View::e($isHi ? $group['label_hi'] : $group['label_en']) ?></span>
            <i class="bi bi-chevron-right sidebar-group-chevron"></i>
          </button>

          <div id="<?= View::e($submenuId) ?>" class="sidebar-submenu <?= $expanded ? '' : 'collapsed-group' ?>">
            <?php foreach ($group['items'] as $item):
              $isCurrent = ($item['module'] === $activeModule && $item['section'] === $activeSection)
                  || ($activeModule === 'dashboard' && $item['module'] === 'dashboard');
              $itemLabel = $isHi ? $item['label_hi'] : $item['label_en'];
              $href = $app->url('portal.php?module=' . urlencode($item['module']) . '&section=' . urlencode($item['section']));
            ?>
              <a href="<?= View::e($href) ?>"
                 class="sidebar-link <?= $isCurrent ? 'active' : '' ?>"
                 data-bs-toggle="tooltip"
                 data-bs-placement="right"
                 title="<?= View::e($itemLabel) ?>">
                <i class="bi <?= View::e($item['icon']) ?>"></i>
                <span class="sidebar-link-label"><?= View::e($itemLabel) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer-user">
      <div class="sidebar-avatar" aria-hidden="true"><?= View::e(strtoupper(substr((string) $user['name'], 0, 1))) ?></div>
      <div class="sidebar-user-meta flex-grow-1 min-w-0">
        <div class="text-white fw-semibold small text-truncate"><?= View::e($user['name']) ?></div>
        <div class="text-secondary text-truncate" style="font-size:0.72rem;"><?= View::e($user['email']) ?></div>
      </div>
    </div>
  </aside>

  <!-- Main Workspace Area -->
  <div class="portal-main">
    <header class="portal-header no-print">
      <div class="d-flex align-items-center gap-3 min-w-0">
        <button id="mobile-sidebar-btn" class="btn btn-sm btn-light border d-lg-none" type="button" aria-label="Open menu" aria-expanded="false">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div class="min-w-0">
          <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '/';">
            <ol class="breadcrumb mb-0" style="font-size:0.72rem;">
              <li class="breadcrumb-item"><a href="<?= View::e($app->url('portal.php')) ?>" class="text-decoration-none text-muted">YSERF ERP</a></li>
              <li class="breadcrumb-item text-capitalize text-muted"><?= View::e($activeModule) ?></li>
              <?php if ($activeSection !== 'home'): ?>
                <li class="breadcrumb-item active text-capitalize" aria-current="page"><?= View::e(str_replace('-', ' ', $activeSection)) ?></li>
              <?php endif; ?>
            </ol>
          </nav>
          <h1 class="erp-page-title text-truncate"><?= View::e($headerTitle ?? 'Dashboard') ?></h1>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <a href="<?= View::e($app->url('index.php')) ?>" class="btn btn-sm btn-light border d-none d-sm-inline-flex align-items-center gap-1" title="Public Website">
          <i class="bi bi-globe"></i><span class="d-none d-xl-inline"><?= $isHi ? 'वेबसाइट' : 'Public Site' ?></span>
        </a>

        <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-light border">
          <span><?= $isHi ? 'EN' : 'हिन्दी' ?></span>
        </a>

        <div class="dropdown">
          <button class="btn btn-sm btn-light border dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="d-none d-md-inline fw-semibold"><?= View::e($user['name']) ?></span>
            <span class="erp-badge erp-badge-info d-none d-lg-inline"><?= View::e($isHi ? ($user['role_name_hi'] ?? $user['role_name']) : $user['role_name']) ?></span>
            <i class="bi bi-person-circle d-md-none"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:220px;font-size:13.5px;">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-semibold text-white"><?= View::e($user['name']) ?></div>
              <div class="small text-muted"><?= View::e($user['email']) ?></div>
            </li>
            <?php if (count($availableRoles) > 1): ?>
              <li><a class="dropdown-item py-2" href="<?= View::e($app->url('workspace.php')) ?>"><i class="bi bi-arrow-left-right me-2"></i><?= View::e(Translator::get('switch_workspace')) ?></a></li>
            <?php endif; ?>
            <li><a class="dropdown-item py-2" href="<?= View::e($app->url('change-password.php')) ?>"><i class="bi bi-key me-2"></i>Change Password</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><button type="button" id="portal-logout-btn" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i><?= View::e(Translator::get('logout')) ?></button></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="p-3 p-md-4 flex-grow-1">
      <?= $content ?>
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="<?= View::e($app->asset('js/yserf-app.js')) ?>"></script>
  <script src="<?= View::e($app->asset('js/sidebar.js')) ?>"></script>
  <script>
    window.YSERF_CSRF = <?= json_encode($csrfToken) ?>;
    document.getElementById('portal-logout-btn')?.addEventListener('click', async function () {
      try {
        await fetch(<?= json_encode($app->url('api.php?action=logout')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ csrfToken: window.YSERF_CSRF })
        });
      } finally {
        window.location.href = <?= json_encode($app->url('account-status.php?state=logged_out')) ?>;
      }
    });
    if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
      jQuery('.yserf-datatable').each(function () {
        const $el = jQuery(this);
        const noSearch = $el.attr('data-dt-no-search') === '1';
        $el.DataTable({
          pageLength: 15,
          ordering: true,
          searching: !noSearch,
          autoWidth: false
        });
      });
    }
  </script>
</body>
</html>
