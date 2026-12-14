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
$estdYear = $orgSettings['estd_year'] ?? 'ESTD. 2026';
$logoPath = $orgSettings['brand_logo_path'] ?? 'assets/images/logo/yserf-crest.webp';
$orgFullName = Translator::bi($orgSettings['org_name_en'] ?? Translator::get('org_name'), $orgSettings['org_name_hi'] ?? null);
$mottoText = Translator::bi($orgSettings['motto_en'] ?? Translator::get('org_motto'), $orgSettings['motto_hi'] ?? null);
$regOffice = $orgSettings['reg_office'] ?? 'Ghatampur, Kanpur Nagar, Uttar Pradesh';
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';
$footerAbout = Translator::bi($orgSettings['footer_about_en'] ?? '', $orgSettings['footer_about_hi'] ?? null);

$otherLang = $isHi ? 'en' : 'hi';
$queryParams = $_GET;
$queryParams['lang'] = $otherLang;
$langToggleUrl = '?' . http_build_query($queryParams);
$langSuffix = $isHi ? '&lang=hi' : '';
$langHomeSuffix = $isHi ? '?lang=hi' : '';

$aboutPages = ['about', 'vision', 'leadership'];
$academicPages = ['departments', 'institutions', 'courses', 'admissions'];
$researchPages = ['research', 'events', 'awards'];
$impactPages = ['ngo', 'gallery'];
$governancePages = ['verify', 'policies'];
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
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= View::e($pageTitle ?? 'YSERF') ?>">
  <meta property="og:description" content="<?= View::e($metaDescription ?? '') ?>">
  <meta property="og:image" content="<?= View::e($app->url($ogImage ?? $logoPath)) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/public-website.css')) ?>" rel="stylesheet">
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

  <?php if (!empty($previewMode)): ?>
    <div class="bg-warning text-dark text-center py-2 px-3 small fw-semibold no-print">
      CMS Draft Preview Mode Active &mdash;
      <a href="<?= View::e($app->url('portal.php?module=cms&section=pages')) ?>" class="text-dark">Return to CMS Studio</a>
    </div>
  <?php endif; ?>

  <!-- Top Institutional Strip -->
  <div class="pub-top-strip no-print">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="fw-semibold text-white"><?= View::e($brandShort) ?></span>
        <span class="opacity-50">&bull;</span>
        <span><?= View::e($estdYear) ?></span>
        <span class="d-none d-md-inline opacity-50">&bull;</span>
        <span class="d-none d-md-inline"><?= View::e($mottoText) ?></span>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-3">
        <a href="tel:<?= View::e(preg_replace('/\s+/', '', $contactPhone)) ?>" class="d-none d-lg-inline-flex align-items-center gap-1">
          <i class="bi bi-telephone"></i><span><?= View::e($contactPhone) ?></span>
        </a>
        <a href="mailto:<?= View::e($contactEmail) ?>" class="d-none d-sm-inline-flex align-items-center gap-1">
          <i class="bi bi-envelope"></i><span><?= View::e($contactEmail) ?></span>
        </a>
        <a href="<?= View::e($langToggleUrl) ?>" class="pub-lang-btn" title="Switch Language">
          <span><?= $isHi ? 'English' : 'हिन्दी' ?></span>
        </a>
      </div>
    </div>
  </div>

  <!-- Main Sticky Institutional Navigation -->
  <header class="pub-navbar-wrap no-print">
    <div class="container py-2 d-flex align-items-center justify-content-between gap-3">
      <a class="pub-brand" href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>">
        <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?> Official Crest" class="pub-brand-crest">
        <div class="min-w-0">
          <div class="pub-brand-title"><?= View::e($brandShort) ?></div>
          <div class="pub-brand-sub d-none d-sm-block"><?= View::e($orgFullName) ?></div>
        </div>
      </a>

      <!-- Desktop Horizontal Menu -->
      <nav class="d-none d-xl-block" aria-label="Primary Navigation">
        <ul class="pub-nav-list">
          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>" class="pub-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>">
              <?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?>
            </a>
          </li>

          <li class="pub-nav-item" data-has-dropdown>
            <button type="button" class="pub-nav-link <?= in_array($currentPage, $aboutPages, true) ? 'active' : '' ?>" aria-expanded="false">
              <span><?= $isHi ? 'हमारे बारे में' : 'About Us' ?></span><i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
            </button>
            <ul class="pub-dropdown-menu">
              <li><a class="pub-dropdown-item <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>"><?= $isHi ? 'वाईएसईआरएफ परिचय' : 'About YSERF' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'vision' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=vision' . $langSuffix)) ?>"><?= $isHi ? 'दृष्टि, मिशन एवं ध्येय' : 'Vision, Mission & Motto' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'leadership' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=leadership' . $langSuffix)) ?>"><?= $isHi ? 'न्यासी एवं नेतृत्व' : 'Trustees & Leadership' ?></a></li>
            </ul>
          </li>

          <li class="pub-nav-item" data-has-dropdown>
            <button type="button" class="pub-nav-link <?= in_array($currentPage, $academicPages, true) ? 'active' : '' ?>" aria-expanded="false">
              <span><?= $isHi ? 'शैक्षणिक' : 'Academics' ?></span><i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
            </button>
            <ul class="pub-dropdown-menu">
              <li><a class="pub-dropdown-item <?= $currentPage === 'departments' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=departments' . $langSuffix)) ?>"><?= $isHi ? 'विभाग' : 'Departments' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'institutions' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=institutions' . $langSuffix)) ?>"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'courses' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=courses' . $langSuffix)) ?>"><?= $isHi ? 'पाठ्यक्रम एवं कार्यक्रम' : 'Courses & Programs' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'admissions' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=admissions' . $langSuffix)) ?>"><?= $isHi ? 'प्रवेश एवं आवेदन' : 'Student & Admissions' ?></a></li>
            </ul>
          </li>

          <li class="pub-nav-item" data-has-dropdown>
            <button type="button" class="pub-nav-link <?= in_array($currentPage, $researchPages, true) ? 'active' : '' ?>" aria-expanded="false">
              <span><?= $isHi ? 'अनुसंधान' : 'Research' ?></span><i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
            </button>
            <ul class="pub-dropdown-menu">
              <li><a class="pub-dropdown-item <?= $currentPage === 'research' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=research' . $langSuffix)) ?>"><?= $isHi ? 'शोध एवं प्रकाशन' : 'Research & Recognition' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'events' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=events' . $langSuffix)) ?>"><?= $isHi ? 'कार्यशाला एवं सम्मेलन' : 'FDPs, Workshops & Events' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'awards' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=awards' . $langSuffix)) ?>"><?= $isHi ? 'पुरस्कार एवं फेलोशिप' : 'Awards & Fellowships' ?></a></li>
            </ul>
          </li>

          <li class="pub-nav-item" data-has-dropdown>
            <button type="button" class="pub-nav-link <?= in_array($currentPage, $impactPages, true) ? 'active' : '' ?>" aria-expanded="false">
              <span><?= $isHi ? 'सामाजिक प्रभाव' : 'Social Impact' ?></span><i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
            </button>
            <ul class="pub-dropdown-menu">
              <li><a class="pub-dropdown-item <?= $currentPage === 'ngo' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=ngo' . $langSuffix)) ?>"><?= $isHi ? 'समाज कल्याण एवं स्वयंसेवक' : 'NGO & Volunteer Program' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'gallery' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>"><?= $isHi ? 'समाचार एवं मीडिया गैलरी' : 'News, Events & Media' ?></a></li>
            </ul>
          </li>

          <li class="pub-nav-item" data-has-dropdown>
            <button type="button" class="pub-nav-link <?= in_array($currentPage, $governancePages, true) ? 'active' : '' ?>" aria-expanded="false">
              <span><?= $isHi ? 'शासन' : 'Governance' ?></span><i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
            </button>
            <ul class="pub-dropdown-menu">
              <li><a class="pub-dropdown-item <?= $currentPage === 'verify' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=verify' . $langSuffix)) ?>"><?= $isHi ? 'प्रमाणपत्र सत्यापन' : 'QR Document Verification' ?></a></li>
              <li><a class="pub-dropdown-item <?= $currentPage === 'policies' ? 'active' : '' ?>" href="<?= View::e($app->url('index.php?page=policies' . $langSuffix)) ?>"><?= $isHi ? 'नीतियां एवं वैधानिक अभिलेख' : 'Policies & Statutory Registry' ?></a></li>
            </ul>
          </li>

          <li class="pub-nav-item">
            <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">
              <?= $isHi ? 'संपर्क' : 'Contact' ?>
            </a>
          </li>
        </ul>
      </nav>

      <!-- Header Primary Actions + Mobile Trigger -->
      <div class="pub-header-actions">
        <?php if ($currentUser): ?>
          <a href="<?= View::e($app->url('portal.php')) ?>" class="btn-pub-navy pub-header-cta">
            <i class="bi bi-speedometer2"></i><span class="d-none d-sm-inline"><?= $isHi ? 'ईआरपी पोर्टल' : 'ERP Portal' ?></span><span class="d-sm-none">Portal</span>
          </a>
        <?php else: ?>
          <a href="<?= View::e($app->url('login.php')) ?>" class="btn-pub-navy pub-header-cta">
            <i class="bi bi-box-arrow-in-right"></i><span class="d-none d-sm-inline"><?= $isHi ? 'पोर्टल लॉगिन' : 'Portal Login' ?></span><span class="d-sm-none">Login</span>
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
      <div class="d-flex align-items-center gap-2" id="pubMobileMenuLabel">
        <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?>" class="pub-brand-crest" style="width:36px;height:36px;">
        <div>
          <div class="fw-bold text-dark lh-1"><?= View::e($brandShort) ?></div>
          <small class="text-muted"><?= View::e($estdYear) ?></small>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-1">
      <a href="<?= View::e($app->url('index.php' . $langHomeSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'home' ? 'active' : '' ?>"><?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?></a>

      <div class="pub-mobile-nav-link fw-bold"><?= $isHi ? 'हमारे बारे में' : 'About Us' ?></div>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="<?= $currentPage === 'about' ? 'active' : '' ?>"><?= $isHi ? 'वाईएसईआरएफ परिचय' : 'About YSERF' ?></a>
        <a href="<?= View::e($app->url('index.php?page=vision' . $langSuffix)) ?>" class="<?= $currentPage === 'vision' ? 'active' : '' ?>"><?= $isHi ? 'दृष्टि, मिशन एवं ध्येय' : 'Vision, Mission & Motto' ?></a>
        <a href="<?= View::e($app->url('index.php?page=leadership' . $langSuffix)) ?>" class="<?= $currentPage === 'leadership' ? 'active' : '' ?>"><?= $isHi ? 'न्यासी एवं नेतृत्व' : 'Trustees & Leadership' ?></a>
      </div>

      <div class="pub-mobile-nav-link fw-bold"><?= $isHi ? 'शैक्षणिक' : 'Academics' ?></div>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=departments' . $langSuffix)) ?>" class="<?= $currentPage === 'departments' ? 'active' : '' ?>"><?= $isHi ? 'विभाग' : 'Departments' ?></a>
        <a href="<?= View::e($app->url('index.php?page=institutions' . $langSuffix)) ?>" class="<?= $currentPage === 'institutions' ? 'active' : '' ?>"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></a>
        <a href="<?= View::e($app->url('index.php?page=courses' . $langSuffix)) ?>" class="<?= $currentPage === 'courses' ? 'active' : '' ?>"><?= $isHi ? 'पाठ्यक्रम एवं कार्यक्रम' : 'Courses & Programs' ?></a>
        <a href="<?= View::e($app->url('index.php?page=admissions' . $langSuffix)) ?>" class="<?= $currentPage === 'admissions' ? 'active' : '' ?>"><?= $isHi ? 'प्रवेश एवं आवेदन' : 'Student & Admissions' ?></a>
      </div>

      <div class="pub-mobile-nav-link fw-bold"><?= $isHi ? 'अनुसंधान एवं कार्यक्रम' : 'Research & Events' ?></div>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=research' . $langSuffix)) ?>" class="<?= $currentPage === 'research' ? 'active' : '' ?>"><?= $isHi ? 'शोध एवं प्रकाशन' : 'Research & Recognition' ?></a>
        <a href="<?= View::e($app->url('index.php?page=events' . $langSuffix)) ?>" class="<?= $currentPage === 'events' ? 'active' : '' ?>"><?= $isHi ? 'कार्यशाला एवं सम्मेलन' : 'FDPs, Workshops & Events' ?></a>
        <a href="<?= View::e($app->url('index.php?page=awards' . $langSuffix)) ?>" class="<?= $currentPage === 'awards' ? 'active' : '' ?>"><?= $isHi ? 'पुरस्कार एवं फेलोशिप' : 'Awards & Fellowships' ?></a>
      </div>

      <div class="pub-mobile-nav-link fw-bold"><?= $isHi ? 'सामाजिक प्रभाव एवं शासन' : 'Social Impact & Governance' ?></div>
      <div class="pub-mobile-sub">
        <a href="<?= View::e($app->url('index.php?page=ngo' . $langSuffix)) ?>" class="<?= $currentPage === 'ngo' ? 'active' : '' ?>"><?= $isHi ? 'समाज कल्याण एवं स्वयंसेवक' : 'NGO & Volunteer Program' ?></a>
        <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="<?= $currentPage === 'gallery' ? 'active' : '' ?>"><?= $isHi ? 'समाचार एवं मीडिया गैलरी' : 'News, Events & Media' ?></a>
        <a href="<?= View::e($app->url('index.php?page=verify' . $langSuffix)) ?>" class="<?= $currentPage === 'verify' ? 'active' : '' ?>"><?= $isHi ? 'प्रमाणपत्र सत्यापन' : 'QR Document Verification' ?></a>
        <a href="<?= View::e($app->url('index.php?page=policies' . $langSuffix)) ?>" class="<?= $currentPage === 'policies' ? 'active' : '' ?>"><?= $isHi ? 'नीतियां एवं वैधानिक अभिलेख' : 'Policies & Statutory Registry' ?></a>
      </div>

      <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-mobile-nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>"><?= $isHi ? 'संपर्क करें' : 'Contact Us' ?></a>

      <div class="mt-3 pt-3 border-top d-grid gap-2">
        <a href="<?= View::e($app->url($currentUser ? 'portal.php' : 'login.php')) ?>" class="btn-pub-navy"><i class="bi bi-box-arrow-in-right"></i><span><?= $currentUser ? ($isHi ? 'ईआरपी पोर्टल' : 'ERP Portal') : ($isHi ? 'पोर्टल लॉगिन' : 'Portal Login') ?></span></a>
      </div>
    </div>
  </div>

  <!-- Main Content -->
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
        <h5 data-lb-title class="fw-semibold mb-1 text-white"></h5>
        <p data-lb-caption class="small text-light opacity-75 mb-0"></p>
      </div>
    </div>
  </div>

  <!-- Minimalist 4-Column Institutional Footer -->
  <footer class="pub-footer pt-5 pb-4 mt-auto no-print">
    <div class="container">
      <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
        <!-- Column 1: Foundation -->
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= View::e($app->url($logoPath)) ?>" alt="<?= View::e($brandShort) ?> Crest" class="pub-brand-crest">
            <div>
              <div class="fw-semibold text-white fs-5 lh-1"><?= View::e($brandShort) ?></div>
              <small class="text-light opacity-75"><?= View::e($orgFullName) ?></small>
            </div>
          </div>
          <p class="small text-light opacity-75 mb-3" style="max-width: 340px;">
            <?= View::e($footerAbout ?: 'Advancing accessible education, multidisciplinary research, and grassroots social welfare across communities.') ?>
          </p>
          <div class="d-flex gap-2">
            <a href="<?= View::e($app->url('index.php?page=institutions#media' . $langSuffix)) ?>" class="pub-social-btn" aria-label="YSERF Media"><i class="bi bi-globe2"></i></a>
            <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-social-btn" aria-label="Media Gallery"><i class="bi bi-images"></i></a>
            <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="pub-social-btn" aria-label="Contact YSERF"><i class="bi bi-envelope"></i></a>
          </div>
        </div>

        <!-- Column 2: About -->
        <div class="col-6 col-lg-2">
          <h6><?= $isHi ? 'संस्थान' : 'About' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>"><?= $isHi ? 'परिचय' : 'About YSERF' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=vision' . $langSuffix)) ?>"><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=leadership' . $langSuffix)) ?>"><?= $isHi ? 'न्यासी एवं नेतृत्व' : 'Trustees & Leadership' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>"><?= $isHi ? 'संपर्क' : 'Contact' ?></a></li>
          </ul>
        </div>

        <!-- Column 3: Explore -->
        <div class="col-6 col-lg-3">
          <h6><?= $isHi ? 'अन्वेषण' : 'Explore' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="<?= View::e($app->url('index.php?page=courses' . $langSuffix)) ?>"><?= $isHi ? 'शैक्षणिक पाठ्यक्रम' : 'Academics' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=departments' . $langSuffix)) ?>"><?= $isHi ? 'विभाग' : 'Departments' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=institutions' . $langSuffix)) ?>"><?= $isHi ? 'संस्थान' : 'Institutions' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=research' . $langSuffix)) ?>"><?= $isHi ? 'अनुसंधान' : 'Research' ?></a></li>
            <li><a href="<?= View::e($app->url('index.php?page=ngo' . $langSuffix)) ?>"><?= $isHi ? 'सामाजिक प्रभाव' : 'Social Impact' ?></a></li>
          </ul>
        </div>

        <!-- Column 4: Connect -->
        <div class="col-lg-3">
          <h6><?= $isHi ? 'जुड़ें' : 'Connect' ?></h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="mailto:<?= View::e($contactEmail) ?>"><?= View::e($contactEmail) ?></a></li>
            <li><a href="tel:<?= View::e(preg_replace('/\s+/', '', $contactPhone)) ?>"><?= View::e($contactPhone) ?></a></li>
            <li class="text-light opacity-75"><?= View::e($regOffice) ?></li>
            <li class="pt-1"><a href="<?= View::e($app->url('index.php?page=donate' . $langSuffix)) ?>" class="text-light fw-semibold"><?= $isHi ? 'दान करें' : 'Donate Now' ?></a></li>
            <li><a href="<?= View::e($app->url($currentUser ? 'portal.php' : 'login.php')) ?>"><?= $isHi ? 'पोर्टल लॉगिन' : 'Portal Login' ?></a></li>
          </ul>
        </div>
      </div>

      <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small opacity-75">
        <div>Copyright &copy; <?= date('Y') ?> <?= View::e($brandShort) ?>. All rights reserved.</div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=policies#privacy' . $langSuffix)) ?>">Privacy Policy</a>
          <span class="opacity-50">|</span>
          <a href="<?= View::e($app->url('index.php?page=policies#terms' . $langSuffix)) ?>">Terms &amp; Conditions</a>
          <span class="opacity-50">|</span>
          <a href="<?= View::e($app->url('index.php?page=policies#disclaimer' . $langSuffix)) ?>">Disclaimer</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Donate Button (Bottom-Right Corner) -->
  <?php if ($currentPage !== 'donate'): ?>
    <a href="<?= View::e($app->url('index.php?page=donate' . $langSuffix)) ?>" class="pub-floating-donate no-print" aria-label="<?= $isHi ? 'वाईएसईआरएफ को दान करें' : 'Donate to YSERF' ?>">
      <i class="bi bi-heart-fill" aria-hidden="true"></i>
      <span><?= $isHi ? 'दान करें' : 'Donate' ?></span>
    </a>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= View::e($app->asset('js/public-website.js')) ?>"></script>
</body>
</html>
