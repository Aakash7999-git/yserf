<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Auth;

$app = App::get();
$lang = Translator::lang();
$isHi = Translator::isHindi();
$currentPage = $currentPage ?? 'home';
$currentUser = Auth::user();
$orgSettings = $orgSettings ?? [];
$publicSidebarGroups = $publicSidebarGroups ?? [];

$brandShort = $orgSettings['brand_short'] ?? 'YSERF';
$estdYear = $orgSettings['estd_year'] ?? 'ESTD. 2026';
$logoPath = $orgSettings['brand_logo_path'] ?? 'assets/images/logo/yserf-crest.webp';
$orgFullName = Translator::bi($orgSettings['org_name_en'] ?? Translator::get('org_name'), $orgSettings['org_name_hi'] ?? null);
$mottoText = Translator::bi($orgSettings['motto_en'] ?? Translator::get('org_motto'), $orgSettings['motto_hi'] ?? null);
$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
$footerAbout = Translator::bi($orgSettings['footer_about_en'] ?? '', $orgSettings['footer_about_hi'] ?? null);
$copyrightText = $orgSettings['copyright_text'] ?? 'Yuva Shakti Education, Research & Social Welfare Foundation (YSERF). All rights reserved.';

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
  <title><?= View::e($pageTitle ?? 'YSERF — Yuva Shakti Education, Research & Social Welfare Foundation') ?></title>
  <meta name="description" content="<?= View::e($metaDescription ?? '') ?>">
  <?php if (!empty($metaKeywords)): ?>
    <meta name="keywords" content="<?= View::e($metaKeywords) ?>">
  <?php endif; ?>
  <meta name="robots" content="<?= View::e($robotsIndex ?? 'index,follow') ?>">
  <?php if (!empty($canonicalUrl)): ?>
    <link rel="canonical" href="<?= View::e($canonicalUrl) ?>">
  <?php endif; ?>
  <meta property="og:title" content="<?= View::e($pageTitle ?? 'YSERF') ?>">
  <meta property="og:description" content="<?= View::e($metaDescription ?? '') ?>">
  <meta property="og:image" content="<?= View::e($app->url($ogImage ?? $logoPath)) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/yserf-design-system.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/animations.css')) ?>" rel="stylesheet">
</head>
<body class="portal-shell">

  <div id="sidebar-backdrop" class="sidebar-backdrop no-print" aria-hidden="true"></div>

  <!-- Database-Driven Left Vertical Public Navigation Sidebar (Donate & Login remain in Header) -->
  <aside id="portal-sidebar" class="portal-sidebar no-print" data-storage-key="yserf_public_sidebar" aria-label="Public Website Sidebar Navigation">
    <a href="<?= View::e($app->url('index.php')) ?>" class="sidebar-brand">
      <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?> Official Crest" class="sidebar-brand-img">
      <div class="sidebar-brand-text">
        <strong><?= View::e($brandShort) ?></strong>
        <small><?= View::e($estdYear) ?> &bull; <?= $isHi ? 'मुख्य मेनू' : 'Navigation' ?></small>
      </div>
    </a>

    <button id="sidebar-collapse-btn" class="sidebar-collapse-btn" type="button" aria-label="Collapse or expand sidebar" aria-expanded="true" title="Collapse / Expand Sidebar">
      <i class="bi bi-chevron-left"></i>
    </button>

    <nav class="sidebar-scroll" aria-label="Website Sections">
      <?php foreach ($publicSidebarGroups as $gIdx => $group):
        $groupActive = false;
        foreach ($group['items'] as $it) {
            if (($it['item_key'] ?? '') === $currentPage || str_contains((string) ($it['url'] ?? ''), 'page=' . $currentPage)) {
                $groupActive = true;
                break;
            }
        }
        $expanded = $groupActive || $gIdx <= 1;
        $submenuId = 'pub-sidebar-group-' . $group['item_key'];
      ?>
        <div>
          <button type="button"
                  class="sidebar-group-btn"
                  data-target="<?= View::e($submenuId) ?>"
                  aria-expanded="<?= $expanded ? 'true' : 'false' ?>"
                  data-bs-toggle="tooltip"
                  data-bs-placement="right"
                  title="<?= View::e(Translator::bi($group['label_en'], $group['label_hi'])) ?>">
            <span class="d-flex align-items-center gap-2">
              <i class="bi <?= View::e($group['icon']) ?>"></i>
              <span class="sidebar-group-label"><?= View::e(Translator::bi($group['label_en'], $group['label_hi'])) ?></span>
            </span>
            <i class="bi bi-chevron-right sidebar-group-chevron"></i>
          </button>

          <div id="<?= View::e($submenuId) ?>" class="sidebar-submenu <?= $expanded ? '' : 'collapsed-group' ?>">
            <?php foreach ($group['items'] as $item):
              $rawUrl = (string) ($item['url'] ?? 'index.php');
              $isExternal = !empty($item['is_external']) || str_starts_with($rawUrl, 'http');
              $href = $isExternal ? $rawUrl : $app->url($rawUrl . ($isHi && !str_contains($rawUrl, 'lang=') ? (str_contains($rawUrl, '?') ? '&lang=hi' : '?lang=hi') : ''));
              $isCurrent = ($item['item_key'] === $currentPage) || str_contains($rawUrl, 'page=' . $currentPage);
              $itemLabel = Translator::bi($item['label_en'], $item['label_hi']);
            ?>
              <a href="<?= View::e($href) ?>"
                 class="sidebar-link <?= $isCurrent ? 'active' : '' ?>"
                 <?= $isCurrent ? 'aria-current="page"' : '' ?>
                 <?= $isExternal ? 'target="_blank" rel="noopener"' : '' ?>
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
      <div class="sidebar-avatar" aria-hidden="true"><i class="bi bi-award-fill"></i></div>
      <div class="sidebar-user-meta flex-grow-1 min-w-0">
        <div class="text-white fw-bold text-truncate" style="font-size:0.78rem;"><?= View::e($brandShort) ?> &bull; <?= View::e($estdYear) ?></div>
        <div class="text-yserf-gold text-truncate" style="font-size:0.68rem;">विद्या &bull; अनुसंधान &bull; सेवा</div>
      </div>
    </div>
  </aside>

  <!-- Right Workspace Container -->
  <div class="portal-main d-flex flex-column min-vh-100">
    <?php if (!empty($previewMode)): ?>
      <div class="bg-warning text-dark text-center py-1.5 px-3 small fw-bold no-print">
        <i class="bi bi-eye-fill me-1"></i>CMS Draft Preview Mode Active &mdash;
        <a href="<?= View::e($app->url('portal.php?module=cms&section=pages')) ?>" class="text-dark">Return to CMS Studio</a>
      </div>
    <?php endif; ?>

    <!-- Top Utility Strip -->
    <div class="yserf-utility-strip py-2 px-3 no-print">
      <div class="container-fluid px-lg-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="fw-bold text-yserf-gold"><i class="bi bi-shield-check me-1"></i><?= View::e($brandShort) ?></span>
          <span class="badge rounded-pill bg-dark border border-secondary text-light"><?= View::e($estdYear) ?></span>
          <span class="d-none d-md-inline text-secondary">|</span>
          <span class="d-none d-md-inline"><?= View::e($mottoText) ?></span>
        </div>
        <div class="d-flex align-items-center gap-2 small">
          <span class="d-none d-sm-inline text-secondary">Kanpur Nagar, U.P.</span>
        </div>
      </div>
    </div>

    <!-- Top Header: Brand + Mobile Sidebar Toggle + Persistent Donate & Login Buttons -->
    <header class="yserf-public-header px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-2 no-print">
      <div class="d-flex align-items-center gap-2 yserf-header-brand">
        <button id="mobile-sidebar-btn" class="btn btn-light border d-lg-none flex-shrink-0 px-2.5 py-1.5" type="button" aria-label="Open navigation menu" aria-expanded="false">
          <i class="bi bi-list fs-5"></i>
        </button>

        <a class="d-flex align-items-center gap-2 text-decoration-none min-w-0" href="<?= View::e($app->url('index.php')) ?>">
          <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?> Official Crest" class="yserf-brand-crest d-lg-none">
          <div class="min-w-0">
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bolder fs-5 text-yserf-navy lh-1"><?= View::e($brandShort) ?></span>
              <span class="badge rounded-pill text-bg-warning bg-opacity-25 text-dark border border-warning-subtle d-none d-md-inline" style="font-size:0.65rem;"><?= View::e($estdYear) ?></span>
            </div>
            <small class="d-none d-sm-block text-muted text-truncate" style="max-width: 280px; font-size: 0.72rem;">
              <?= View::e($orgFullName) ?>
            </small>
          </div>
        </a>
      </div>

      <!-- Existing Header Action Position: Language Switcher + Donate + Login (NOT inside sidebar) -->
      <div class="yserf-header-actions">
        <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-light border fw-semibold yserf-header-cta" title="Switch Language">
          <i class="bi bi-translate"></i><span class="d-none d-md-inline"><?= $isHi ? 'English' : 'हिन्दी' ?></span><span class="d-md-none"><?= $isHi ? 'EN' : 'हिं' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=donate')) ?>" class="btn btn-yserf-gold btn-sm yserf-header-cta">
          <i class="bi bi-heart-fill"></i><span><?= View::e(Translator::get('cta_donate_now')) ?></span>
        </a>
        <?php if ($currentUser): ?>
          <a href="<?= View::e($app->url('portal.php')) ?>" class="btn btn-yserf-primary btn-sm yserf-header-cta">
            <i class="bi bi-speedometer2"></i><span><?= View::e(Translator::get('nav_portal')) ?></span>
          </a>
        <?php else: ?>
          <a href="<?= View::e($app->url('login.php')) ?>" class="btn btn-yserf-primary btn-sm yserf-header-cta">
            <i class="bi bi-box-arrow-in-right"></i><span><?= View::e(Translator::get('nav_login')) ?></span>
          </a>
        <?php endif; ?>
      </div>
    </header>

    <!-- Main Public Content -->
    <main class="flex-grow-1">
      <?= $content ?>
    </main>

    <!-- Gallery Lightbox -->
    <div id="yserf-lightbox" class="lightbox-backdrop no-print" aria-hidden="true" role="dialog" aria-label="Image Preview">
      <div class="text-center position-relative">
        <button type="button" data-lb-close class="btn btn-light btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow" aria-label="Close Preview">
          <i class="bi bi-x-lg"></i>
        </button>
        <img src="" alt="Gallery Preview">
        <div class="mt-3 text-white">
          <h5 data-lb-title class="fw-bold mb-1"></h5>
          <p data-lb-caption class="small text-light opacity-75 mb-0"></p>
        </div>
      </div>
    </div>

    <!-- Database-Driven Institutional Footer -->
    <footer class="yserf-footer pt-5 pb-4 mt-5 no-print">
      <div class="container px-lg-4">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
          <div class="col-lg-4">
            <div class="d-flex align-items-center gap-3 mb-3">
              <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?> Crest" class="yserf-brand-crest">
              <div>
                <h5 class="fw-bold text-white mb-0"><?= View::e($brandShort) ?> (<?= View::e($estdYear) ?>)</h5>
                <small class="text-yserf-gold fw-semibold"><?= View::e($mottoText) ?></small>
              </div>
            </div>
            <p class="small text-secondary mb-2"><?= View::e($footerAbout) ?></p>
            <p class="small text-secondary mb-0">
              <i class="bi bi-geo-alt text-yserf-gold me-1"></i><?= View::e($regOffice) ?>
            </p>
          </div>

          <div class="col-6 col-lg-2">
            <h6 class="text-white fw-bold mb-3"><?= $isHi ? 'त्वरित लिंक' : 'Quick Links' ?></h6>
            <ul class="list-unstyled small d-grid gap-2">
              <li><a href="<?= View::e($app->url('index.php?page=about')) ?>"><?= $isHi ? 'परिचय' : 'About YSERF' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=departments')) ?>"><?= $isHi ? '13 विभाग' : 'Departments' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=courses')) ?>"><?= $isHi ? '73 पाठ्यक्रम' : 'Courses & Programs' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=admissions')) ?>"><?= $isHi ? 'प्रवेश' : 'Admissions' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=research')) ?>"><?= $isHi ? 'अनुसंधान' : 'Research & FDP' ?></a></li>
            </ul>
          </div>

          <div class="col-6 col-lg-3">
            <h6 class="text-white fw-bold mb-3"><?= $isHi ? 'पोर्टल एवं सेवाएँ' : 'Portals & Governance' ?></h6>
            <ul class="list-unstyled small d-grid gap-2">
              <li><a href="<?= View::e($app->url('login.php')) ?>"><?= $isHi ? 'भूमिका-आधारित लॉगिन' : 'Role-Based Portal Login' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=verify')) ?>"><?= $isHi ? 'क्यूआर प्रमाणपत्र सत्यापन' : 'QR Certificate Verification' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=donate')) ?>"><?= $isHi ? 'दान एवं 80G रसीद' : 'Donations & 80G Receipts' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=policies')) ?>"><?= $isHi ? 'गोपनीयता एवं नियम' : 'Policies, Privacy & Legal' ?></a></li>
              <li><a href="<?= View::e($app->url('index.php?page=contact')) ?>"><?= $isHi ? 'संपर्क करें' : 'Contact & Enquiries' ?></a></li>
            </ul>
          </div>

          <div class="col-lg-3">
            <h6 class="text-white fw-bold mb-3"><?= $isHi ? 'वैधानिक स्थिति एवं संपर्क' : 'Registry & Support' ?></h6>
            <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 small mb-3">
              <div class="text-yserf-gold fw-bold mb-1">Statutory Registry: <?= View::e($statutoryStatus) ?></div>
              <div class="text-light opacity-75">Official registrations published as verified Board filings are approved.</div>
            </div>
            <div class="small text-secondary">
              <div><i class="bi bi-envelope me-2 text-yserf-gold"></i><?= View::e($contactEmail) ?></div>
              <div><i class="bi bi-telephone me-2 text-yserf-gold"></i><?= View::e($contactPhone) ?></div>
            </div>
          </div>
        </div>

        <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary">
          <div>&copy; <?= date('Y') ?> <?= View::e($copyrightText) ?></div>
          <div>13 Departments &bull; 73 Courses &bull; 80 Institutional Wings &bull; 14-Role ERP</div>
        </div>
      </div>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= View::e($app->asset('js/yserf-app.js')) ?>"></script>
  <script src="<?= View::e($app->asset('js/sidebar.js')) ?>"></script>
</body>
</html>
