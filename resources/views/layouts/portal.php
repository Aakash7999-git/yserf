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
<html lang="<?= View::e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? 'YSERF Institutional ERP Portal') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/yserf-design-system.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/animations.css')) ?>" rel="stylesheet">
</head>
<body class="portal-shell">

  <div id="sidebar-backdrop" class="sidebar-backdrop no-print" aria-hidden="true"></div>

  <!-- Collapsible Role-Aware Left Sidebar -->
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

    <nav class="sidebar-scroll">
      <?php foreach ($sidebarGroups as $gIdx => $group):
        $groupActive = false;
        foreach ($group['items'] as $it) {
            if ($it['module'] === $activeModule && $it['section'] === $activeSection) {
                $groupActive = true;
                break;
            }
            if ($it['module'] === $activeModule && $activeModule !== 'dashboard') {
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
                  data-bs-toggle="tooltip"
                  data-bs-placement="right"
                  title="<?= View::e($isHi ? $group['label_hi'] : $group['label_en']) ?>">
            <span class="d-flex align-items-center gap-2">
              <i class="bi <?= View::e($group['icon']) ?>"></i>
              <span class="sidebar-group-label"><?= View::e($isHi ? $group['label_hi'] : $group['label_en']) ?></span>
            </span>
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
        <div class="text-white fw-bold small text-truncate"><?= View::e($user['name']) ?></div>
        <div class="text-secondary text-truncate" style="font-size:0.72rem;"><?= View::e($user['email']) ?></div>
      </div>
      <button type="button" id="portal-logout-btn" class="btn btn-sm btn-outline-light border-0 sidebar-logout-btn" title="<?= View::e(Translator::get('logout')) ?>" aria-label="Sign out">
        <i class="bi bi-box-arrow-right"></i>
      </button>
    </div>
  </aside>

  <!-- Main Workspace Area -->
  <div class="portal-main">
    <header class="portal-header no-print">
      <div class="d-flex align-items-center gap-3 min-w-0">
        <button id="mobile-sidebar-btn" class="btn btn-light border d-lg-none" type="button" aria-label="Open menu" aria-expanded="false">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div class="min-w-0">
          <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '/';">
            <ol class="breadcrumb mb-0" style="font-size:0.75rem;">
              <li class="breadcrumb-item"><a href="<?= View::e($app->url('portal.php')) ?>" class="text-decoration-none">YSERF Portal</a></li>
              <li class="breadcrumb-item text-capitalize"><?= View::e($activeModule) ?></li>
              <?php if ($activeSection !== 'home'): ?>
                <li class="breadcrumb-item active text-capitalize" aria-current="page"><?= View::e(str_replace('-', ' ', $activeSection)) ?></li>
              <?php endif; ?>
            </ol>
          </nav>
          <h1 class="h5 fw-bold mb-0 text-truncate"><?= View::e($headerTitle ?? 'Dashboard') ?></h1>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <?php if (count($availableRoles) > 1): ?>
          <a href="<?= View::e($app->url('workspace.php')) ?>" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold" title="<?= View::e(Translator::get('switch_workspace')) ?>">
            <i class="bi bi-arrow-left-right"></i><span class="d-none d-md-inline"><?= View::e(Translator::get('switch_workspace')) ?></span>
          </a>
        <?php endif; ?>

        <a href="<?= View::e($app->url('index.php')) ?>" class="btn btn-sm btn-light border d-none d-sm-inline-flex align-items-center gap-1" title="Public Website">
          <i class="bi bi-globe"></i><span class="d-none d-xl-inline"><?= $isHi ? 'वेबसाइट' : 'Public Site' ?></span>
        </a>

        <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-light border fw-semibold">
          <i class="bi bi-translate"></i><span class="d-none d-sm-inline"><?= $isHi ? 'EN' : 'हिन्दी' ?></span>
        </a>

        <span class="badge rounded-pill px-3 py-2 bg-yserf-navy text-white d-none d-md-inline-flex align-items-center gap-1">
          <i class="bi bi-person-badge text-yserf-gold"></i>
          <?= View::e($isHi ? ($user['role_name_hi'] ?? $user['role_name']) : $user['role_name']) ?>
        </span>
      </div>
    </header>

    <main class="p-3 p-md-4 flex-grow-1">
      <?= $content ?>
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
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
        jQuery(this).DataTable({ pageLength: 10, ordering: true, autoWidth: false });
      });
    }
  </script>
</body>
</html>
