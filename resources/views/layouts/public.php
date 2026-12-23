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

$brandShort = $orgSettings['brand_short'] ?? 'YSERF';
$brandName = $isHi ? 'युवा शक्ति' : 'Yuva Shakti';
$brandSubtitle = $isHi
    ? 'शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन'
    : 'Education, Research & Social Welfare Foundation';
$estdYear = $orgSettings['estd_year'] ?? 'ESTD. 2026';
$logoPath = $orgSettings['brand_logo_path'] ?? 'assets/images/logo/yserf-crest.webp';
$orgFullName = Translator::bi(
    $orgSettings['org_name_en'] ?? 'Yuva Shakti — Education, Research & Social Welfare Foundation',
    $orgSettings['org_name_hi'] ?? 'युवा शक्ति — शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन'
);
$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
if ($isHi && stripos($regOffice, 'Village Bawan') !== false) {
    $regOffice = 'ग्राम बावन, पोस्ट कोरियां, तहसील घाटमपुर, कानपुर नगर, उत्तर प्रदेश';
}
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';
if ($isHi) {
    $contactPhone = str_ireplace('(Office Desk)', '(कार्यालय डेस्क)', (string) $contactPhone);
}
$footerAbout = Translator::bi(
    $orgSettings['footer_about_en'] ?? 'Yuva Shakti is committed to creating meaningful social change through education, research, awareness, and grassroots community development.',
    $orgSettings['footer_about_hi'] ?? null
);

$otherLang = $isHi ? 'en' : 'hi';
$queryParams = $_GET;
$queryParams['lang'] = $otherLang;
$langToggleUrl = '?' . http_build_query($queryParams);
$langSuffix = $isHi ? '&lang=hi' : '';
$langHomeSuffix = $isHi ? '?lang=hi' : '';

$aboutPages = ['about'];
$workPages = ['works'];
$programPages = ['programs'];
$impactPages = ['impact'];
?>
<!doctype html>
<html lang="<?= View::e($lang) ?>" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? 'Yuva Shakti — Education, Research & Social Welfare Foundation') ?></title>
  <meta name="description" content="<?= View::e($metaDescription ?? '') ?>">
  <?php if (!empty($metaKeywords)): ?>
    <meta name="keywords" content="<?= View::e($metaKeywords) ?>">
  <?php endif; ?>
  <meta name="robots" content="<?= View::e($robotsIndex ?? 'index,follow') ?>">
  <?php if (!empty($canonicalUrl)): ?>
    <link rel="canonical" href="<?= View::e($canonicalUrl) ?>">
  <?php endif; ?>
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= View::e($pageTitle ?? 'Yuva Shakti — Education, Research & Social Welfare Foundation') ?>">
  <meta property="og:description" content="<?= View::e($metaDescription ?? '') ?>">
  <meta property="og:image" content="<?= View::e($app->url($ogImage ?? $logoPath)) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/public/tokens-base.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/public/components.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/public/pages.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/animations.css')) ?>" rel="stylesheet">
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'NGO',
      'name' => $orgFullName,
      'alternateName' => $brandShort,
      'email' => $contactEmail,
      'telephone' => $contactPhone,
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => $regOffice,
          'addressRegion' => 'Uttar Pradesh',
          'addressCountry' => 'IN',
      ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
  </script>
</head>
<body class="public-site d-flex flex-column min-vh-100">
  <div id="pubScrollProgress" class="yserf-scroll-progress no-print" aria-hidden="true"></div>

  <?php if (!empty($previewMode)): ?>
    <div class="bg-warning text-dark text-center py-2 px-3 small fw-semibold no-print">
      CMS Draft Preview Mode Active &mdash;
      <a href="<?= View::e($app->url('portal.php?module=cms&section=pages')) ?>" class="text-dark">Return to CMS Studio</a>
    </div>
  <?php endif; ?>

  <!-- Slim Institutional Navigation -->
  <header class="pub-navbar-wrap no-print">
    <div class="container py-2 d-flex align-items-center justify-content-between gap-2 gap-lg-3">
      <a class="pub-brand" href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>">
        <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandName) ?> Official Logo" class="pub-brand-crest">
        <div class="min-w-0">
          <div class="pub-brand-title"><?= View::e($brandName) ?></div>
          <div class="pub-brand-sub"><?= View::e($brandSubtitle) ?></div>
        </div>
      </a>

      <!-- Desktop Horizontal Menu (7 Concise Items) -->
      <nav class="d-none d-xl-block" aria-label="Primary Navigation">
        <ul class="pub-nav-list">
          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>" class="pub-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>">
              <?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="pub-nav-link <?= in_array($currentPage, $aboutPages, true) ? 'active' : '' ?>">
              <?= $isHi ? 'हमारे बारे में' : 'About Us' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix)) ?>" class="pub-nav-link <?= in_array($currentPage, $workPages, true) ? 'active' : '' ?>">
              <?= $isHi ? 'हमारे कार्य एवं शोध' : 'Works & Research' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>" class="pub-nav-link <?= in_array($currentPage, $programPages, true) ? 'active' : '' ?>">
              <?= $isHi ? 'कार्यक्रम' : 'Programs' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix)) ?>" class="pub-nav-link <?= in_array($currentPage, $impactPages, true) ? 'active' : '' ?>">
              <?= $isHi ? 'सामाजिक प्रभाव' : 'Impact' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-nav-link <?= $currentPage === 'gallery' ? 'active' : '' ?>">
              <?= $isHi ? 'गैलरी' : 'Gallery' ?>
            </a>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">
              <?= $isHi ? 'संपर्क' : 'Contact' ?>
            </a>
          </li>
        </ul>
      </nav>

      <!-- Header Actions + Mobile Toggle -->
      <div class="pub-header-actions">
        <a href="<?= View::e($langToggleUrl) ?>" class="pub-lang-pill" title="Switch Language">
          <span><?= $isHi ? 'EN' : 'हिन्दी' ?></span>
        </a>
        <?php if ($currentUser): ?>
          <a href="<?= View::e($app->url('portal.php')) ?>" class="btn-pub-navy pub-header-cta">
            <i class="bi bi-speedometer2"></i><span class="d-none d-sm-inline"><?= $isHi ? 'ईआरपी पोर्टल' : 'ERP Portal' ?></span><span class="d-sm-none"><?= $isHi ? 'पोर्टल' : 'Portal' ?></span>
          </a>
        <?php else: ?>
          <a href="<?= View::e($app->url('login.php')) ?>" class="btn-pub-navy pub-header-cta">
            <i class="bi bi-box-arrow-in-right"></i><span class="d-none d-sm-inline"><?= $isHi ? 'पोर्टल लॉगिन' : 'Portal Login' ?></span><span class="d-sm-none"><?= $isHi ? 'लॉगिन' : 'Login' ?></span>
          </a>
        <?php endif; ?>
        <button class="btn pub-mobile-toggle d-xl-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#pubMobileMenu" aria-controls="pubMobileMenu" aria-label="Open navigation menu">
          <i class="bi bi-list fs-4"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Offcanvas Navigation -->
  <div class="offcanvas offcanvas-end pub-mobile-drawer no-print" tabindex="-1" id="pubMobileMenu" aria-labelledby="pubMobileMenuLabel">
    <div class="offcanvas-header border-bottom">
      <div class="d-flex align-items-center gap-2 min-w-0" id="pubMobileMenuLabel">
        <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandName) ?>" class="pub-brand-crest" style="width:38px;height:38px;">
        <div class="min-w-0">
          <div class="fw-bold text-dark lh-1"><?= View::e($brandName) ?></div>
          <small class="text-muted d-block text-truncate"><?= View::e($brandSubtitle) ?></small>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-1">
      <a href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>"><?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?></a>

      <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'about' ? 'active' : '' ?>"><?= $isHi ? 'हमारे बारे में' : 'About Us' ?></a>

      <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'works' ? 'active' : '' ?>"><?= $isHi ? 'हमारे कार्य' : 'Our Works' ?></a>

      <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>" class="pub-mobile-nav-link fw-bold <?= $currentPage === 'programs' ? 'active' : '' ?>"><?= $isHi ? 'कार्यक्रम' : 'Programs' ?></a>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-programs-bundles')) ?>"><?= $isHi ? 'संस्थागत कार्यक्रम' : 'Program Bundles' ?></a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-course-catalog')) ?>"><?= $isHi ? 'पाठ्यक्रम एवं प्रशिक्षण' : 'Courses & Certification' ?></a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-admissions')) ?>"><?= $isHi ? 'प्रवेश एवं आवेदन' : 'Online Admissions' ?></a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-events')) ?>"><?= $isHi ? 'एफडीपी एवं कार्यशालाएँ' : 'FDPs, Workshops & Events' ?></a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-awards')) ?>"><?= $isHi ? 'पुरस्कार एवं फेलोशिप' : 'Awards & Fellowships' ?></a>
      </div>

      <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix)) ?>" class="pub-mobile-nav-link fw-bold <?= $currentPage === 'impact' ? 'active' : '' ?>"><?= $isHi ? 'सामाजिक प्रभाव' : 'Impact' ?></a>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-impact-areas')) ?>"><?= $isHi ? 'समाज कल्याण प्रकल्प' : 'NGO & Projects' ?></a>
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-volunteer')) ?>"><?= $isHi ? 'स्वयंसेवा आवेदन' : 'Volunteer Wing' ?></a>
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-donate')) ?>"><?= $isHi ? 'दान एवं अभियान' : 'Campaigns & Donate' ?></a>
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-verify')) ?>"><?= $isHi ? 'प्रमाणपत्र सत्यापन' : 'QR Verification' ?></a>
      </div>

      <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'gallery' ? 'active' : '' ?>"><?= $isHi ? 'गैलरी एवं समाचार' : 'Gallery' ?></a>
      <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>"><?= $isHi ? 'संपर्क करें' : 'Contact' ?></a>

      <div class="mt-3 pt-3 border-top d-grid gap-2">
        <a href="<?= View::e($langToggleUrl) ?>" class="btn-pub-outline"><?= $isHi ? 'Switch to English' : 'हिन्दी में देखें' ?></a>
        <a href="<?= View::e($app->url($currentUser ? 'portal.php' : 'login.php')) ?>" class="btn-pub-navy"><i class="bi bi-box-arrow-in-right"></i><span><?= $currentUser ? ($isHi ? 'ईआरपी पोर्टल' : 'ERP Portal') : ($isHi ? 'पोर्टल लॉगिन' : 'Portal Login') ?></span></a>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <main class="flex-grow-1">
    <?= $content ?>
  </main>

  <!-- Gallery Lightbox -->
  <div id="yserf-lightbox" class="lightbox-backdrop no-print" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?= $isHi ? 'चित्र बड़ा दृश्य' : 'Image Preview' ?>">
    <div class="pub-lightbox-dialog text-center position-relative">
      <button type="button" data-lb-close class="pub-lightbox-close" aria-label="<?= $isHi ? 'प्रीव्यू बंद करें' : 'Close Preview' ?>">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
      <div class="pub-lightbox-stage">
        <button type="button" data-lb-prev class="pub-lightbox-nav pub-lightbox-prev d-none" aria-label="<?= $isHi ? 'पिछला चित्र' : 'Previous Image' ?>">
          <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <img src="" alt="<?= $isHi ? 'गैलरी चित्र' : 'Gallery Preview' ?>" decoding="async">
        <button type="button" data-lb-next class="pub-lightbox-nav pub-lightbox-next d-none" aria-label="<?= $isHi ? 'अगला चित्र' : 'Next Image' ?>">
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>
      </div>
      <div class="pub-lightbox-meta mt-3 text-white mx-auto">
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-1">
          <span data-lb-category class="badge rounded-pill d-none" style="background: rgba(76,141,255,0.22); border: 1px solid rgba(76,141,255,0.45); color: #BFD8FF;"></span>
          <span data-lb-counter class="small font-monospace text-light opacity-75 d-none"></span>
        </div>
        <h5 data-lb-title class="fw-semibold mb-1 text-white"></h5>
        <p data-lb-caption class="small text-light opacity-75 mb-0"></p>
      </div>
    </div>
  </div>

  <!-- Structured 4-Column Institutional Footer -->
  <footer class="pub-footer pt-4 pb-3 mt-auto no-print">
    <div class="container">
      <div class="row g-4 pb-3 border-bottom">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandName) ?> Logo" class="pub-brand-crest">
            <div>
              <div class="fw-bold fs-5 lh-1 mb-1" style="color: #252525;"><?= View::e($brandName) ?></div>
              <small class="text-muted d-block" style="font-size: 0.78rem; line-height: 1.3;"><?= View::e($brandSubtitle) ?></small>
            </div>
          </div>
          <p class="small text-muted mb-3" style="max-width: 340px;">
            <?= View::e($footerAbout) ?>
          </p>
          <div class="d-flex gap-2">
            <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#media')) ?>" class="pub-social-btn" aria-label="Yuva Shakti Media"><i class="bi bi-globe2"></i></a>
            <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-social-btn" aria-label="Media Gallery"><i class="bi bi-images"></i></a>
            <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-social-btn" aria-label="Contact Yuva Shakti"><i class="bi bi-envelope"></i></a>
          </div>
        </div>

        <div class="col-6 col-lg-2">
          <h6><?= $isHi ? 'संस्थान' : 'Foundation' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>"><?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>"><?= $isHi ? 'हमारे बारे में' : 'About Us' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-vision-mission')) ?>"><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-trustees')) ?>"><?= $isHi ? 'न्यासी मंडल' : 'Leadership & Trustees' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>"><?= $isHi ? 'गैलरी' : 'Gallery' ?></a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h6><?= $isHi ? 'हमारा कार्य' : 'Programs & Impact' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="<?= View::e($app->url('index.php?page=works' . $langSuffix)) ?>"><?= $isHi ? 'हमारे कार्य एवं विभाग' : 'Our Works & Departments' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>"><?= $isHi ? 'कार्यक्रम एवं पाठ्यक्रम' : 'Programs & Courses' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-research')) ?>"><?= $isHi ? 'अनुसंधान एवं प्रकाशन' : 'Research & Publications' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-impact-areas')) ?>"><?= $isHi ? 'सामाजिक प्रभाव एवं स्वयंसेवा' : 'Impact & NGO Projects' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-verify')) ?>"><?= $isHi ? 'प्रमाणपत्र सत्यापन' : 'QR Verification' ?></a></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h6><?= $isHi ? 'संपर्क करें' : 'Connect' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="mailto:<?= View::e($contactEmail) ?>"><i class="bi bi-envelope me-1"></i><?= View::e($contactEmail) ?></a></li>
            <li><a href="tel:<?= View::e(preg_replace('/\s+/', '', $contactPhone)) ?>"><i class="bi bi-telephone me-1"></i><?= View::e($contactPhone) ?></a></li>
            <li class="text-muted"><i class="bi bi-geo-alt me-1" style="color: #A85E18;"></i><?= View::e($regOffice) ?></li>
            <li class="pt-1"><a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-donate')) ?>" class="pub-footer-accent fw-semibold"><?= $isHi ? 'सहयोग / दान करें' : 'Support / Donate Now' ?></a></li>
            <li><a href="<?= View::e($app->url($currentUser ? 'portal.php' : 'login.php')) ?>"><?= $isHi ? 'पोर्टल लॉगिन' : 'Portal Login' ?></a></li>
          </ul>
        </div>
      </div>

      <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small opacity-75">
        <div>
          <?php if ($isHi): ?>
            &copy; <?= date('Y') ?> युवा शक्ति — शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन। सर्वाधिकार सुरक्षित।
          <?php else: ?>
            Copyright &copy; <?= date('Y') ?> Yuva Shakti &mdash; Education, Research &amp; Social Welfare Foundation. All rights reserved.
          <?php endif; ?>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#privacy')) ?>"><?= $isHi ? 'गोपनीयता नीति' : 'Privacy Policy' ?></a>
          <span class="opacity-50">|</span>
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#terms')) ?>"><?= $isHi ? 'नियम एवं शर्तें' : 'Terms &amp; Conditions' ?></a>
          <span class="opacity-50">|</span>
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#disclaimer')) ?>"><?= $isHi ? 'अस्वीकरण' : 'Disclaimer' ?></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to Top & Floating Support / Donate CTA -->
  <button type="button" id="pubBackToTop" class="pub-back-to-top no-print" aria-label="<?= $isHi ? 'ऊपर जाएँ' : 'Back to top' ?>">
    <i class="bi bi-arrow-up" aria-hidden="true"></i>
  </button>

  <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-donate')) ?>" class="pub-floating-donate no-print" aria-label="<?= $isHi ? 'युवा शक्ति को सहयोग करें' : 'Support Yuva Shakti' ?>">
    <i class="bi bi-heart-fill" aria-hidden="true"></i>
    <span><?= $isHi ? 'दान करें' : 'Donate Now' ?></span>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= View::e($app->asset('js/public-website.js')) ?>"></script>
</body>
</html>
