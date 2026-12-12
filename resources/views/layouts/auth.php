<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$lang = Translator::lang();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
$otherLang = $isHi ? 'en' : 'hi';
$queryParams = $_GET;
$queryParams['lang'] = $otherLang;
$langToggleUrl = '?' . http_build_query($queryParams);
$cardMaxWidth = $cardMaxWidth ?? '520px';
?>
<!doctype html>
<html lang="<?= View::e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? 'YSERF Authentication Portal') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/yserf-design-system.css')) ?>" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/animations.css')) ?>" rel="stylesheet">
  <style>
    .yserf-auth-shell { min-height: 100vh; display: flex; flex-wrap: wrap; background: #f4f7fb; }
    .yserf-auth-brand {
      position: relative;
      overflow: hidden;
      background: linear-gradient(160deg, #071329 0%, #0f2551 55%, #14366e 100%);
      color: #ffffff;
    }
    .yserf-auth-brand-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.16;
      pointer-events: none;
    }
    .yserf-auth-brand-inner {
      position: relative;
      z-index: 2;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 2.75rem 2.5rem;
    }
    .yserf-auth-main {
      flex: 1 1 56%;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    .yserf-auth-card {
      width: 100%;
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 20px 50px rgba(10, 29, 66, 0.08);
    }
    .yserf-role-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #f8fafc;
      font-size: 0.78rem;
      font-weight: 600;
    }
    @media (max-width: 991.98px) {
      .yserf-auth-brand-inner { padding: 1.5rem 1.25rem; }
    }
  </style>
</head>
<body>
  <div class="yserf-auth-shell">
    <!-- Left Institutional Showcase Column -->
    <aside class="yserf-auth-brand col-lg-5 d-none d-lg-block">
      <img src="<?= View::e($app->asset('images/hero/foundation-campus.jpg')) ?>"
           alt="YSERF Institutional Campus"
           class="yserf-auth-brand-bg">
      <div class="yserf-auth-brand-inner">
        <div>
          <a href="<?= View::e($app->url('index.php')) ?>" class="d-inline-flex align-items-center gap-3 text-decoration-none text-white mb-4">
            <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>"
                 alt="YSERF Emblem"
                 style="width:54px;height:54px;border-radius:14px;border:2px solid rgba(212,167,62,0.75);object-fit:cover;">
            <div>
              <div class="font-display fw-bold fs-4 lh-sm text-white">YSERF</div>
              <small class="text-white-50 d-block" style="font-size:0.78rem;">
                <?= $isHi ? 'युवा शक्ति शिक्षा, शोध एवं समाज कल्याण फाउंडेशन' : 'Yuva Shakti Education, Research & Social Welfare Foundation' ?>
              </small>
            </div>
          </a>

          <div class="mt-4">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(212,167,62,0.2);color:#ffd97d;border:1px solid rgba(212,167,62,0.4);">
              <i class="bi bi-shield-lock-fill me-1"></i>
              <?= $isHi ? 'भूमिका-आधारित सुरक्षित प्रवेश प्रणाली' : '14-Role Institutional Authentication Gateway' ?>
            </span>
            <h1 class="font-display fw-bold display-6 text-white mb-3">
              <?= View::e($brandHeadline ?? ($isHi ? 'ज्ञान, सेवा और संस्थागत उत्कर्ष' : 'Knowledge, Service & Institutional Governance')) ?>
            </h1>
            <p class="text-white-50 mb-4" style="line-height:1.7;">
              <?= View::e($brandCopy ?? ($isHi
                ? 'विद्यार्थियों, संकाय, शोधकर्ताओं, स्वयंसेवकों, दाताओं और न्यासियों के लिए समर्पित सुरक्षित डिजिटल पोर्टल।'
                : 'Dedicated role-aware digital workspaces connecting students, faculty, researchers, volunteers, donors, departments, and trustees under unified server-enforced security.')) ?>
            </p>
          </div>

          <div class="d-flex flex-wrap gap-2 mt-3">
            <span class="yserf-role-pill"><i class="bi bi-patch-check text-yserf-gold"></i> <?= $isHi ? 'व्यक्तिगत खाते' : 'Individual Accounts Only' ?></span>
            <span class="yserf-role-pill"><i class="bi bi-translate text-yserf-gold"></i> English / हिन्दी</span>
            <span class="yserf-role-pill"><i class="bi bi-lock text-yserf-gold"></i> <?= $isHi ? 'सर्वर-सत्यापित सुरक्षा' : 'Server-Enforced RBAC' ?></span>
          </div>
        </div>

        <div class="pt-4 border-top border-white border-opacity-10 small text-white-50">
          <div class="fw-semibold text-white mb-1">
            <i class="bi bi-headset me-1 text-yserf-gold"></i>
            <?= $isHi ? 'पंजीकरण एवं लॉगिन सहायता' : 'Admissions & IT Support Desk' ?>
          </div>
          <div>support@yserf.org &bull; <?= $isHi ? 'कल्याणपुर, कानपुर नगर, उ.प्र.' : 'Kanpur Nagar, Uttar Pradesh, India' ?></div>
        </div>
      </div>
    </aside>

    <!-- Right Interactive Auth Column -->
    <main class="yserf-auth-main col-12 col-lg-7">
      <div class="d-flex align-items-center justify-content-between px-3 px-md-5 py-3 border-bottom bg-white">
        <a href="<?= View::e($app->url('index.php')) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none text-yserf-navy fw-semibold small">
          <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>"
               alt="YSERF"
               class="d-lg-none rounded-3"
               style="width:34px;height:34px;object-fit:cover;">
          <i class="bi bi-arrow-left d-none d-lg-inline"></i>
          <span><?= $isHi ? 'मुख्य वेबसाइट पर जाएँ' : 'Back to YSERF Website' ?></span>
        </a>
        <div class="d-flex align-items-center gap-2">
          <a href="<?= View::e($app->url('index.php?page=donate')) ?>" class="btn btn-sm btn-yserf-saffron d-none d-sm-inline-flex align-items-center gap-1 fw-semibold">
            <i class="bi bi-heart-fill"></i><span><?= $isHi ? 'दान करें' : 'Donate' ?></span>
          </a>
          <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-light border fw-semibold">
            <i class="bi bi-translate me-1"></i><?= $isHi ? 'English' : 'हिन्दी' ?>
          </a>
        </div>
      </div>

      <div class="flex-grow-1 d-flex align-items-center justify-content-center p-3 p-md-5">
        <div class="yserf-auth-card p-4 p-md-5" style="max-width: <?= View::e($cardMaxWidth) ?>;">
          <?= $content ?>
        </div>
      </div>

      <footer class="px-3 px-md-5 py-3 border-top bg-white small text-muted d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>&copy; <?= date('Y') ?> YSERF — <?= $isHi ? 'सर्वाधिकार सुरक्षित' : 'All Rights Reserved' ?></div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=policies')) ?>" class="text-decoration-none text-muted"><?= $isHi ? 'गोपनीयता नीति' : 'Privacy Policy' ?></a>
          <a href="<?= View::e($app->url('index.php?page=policies#terms')) ?>" class="text-decoration-none text-muted"><?= $isHi ? 'उपयोग की शर्तें' : 'Terms of Use' ?></a>
          <a href="<?= View::e($app->url('index.php?page=contact')) ?>" class="text-decoration-none text-muted"><?= $isHi ? 'सहायता एवं संपर्क' : 'Contact Support' ?></a>
        </div>
      </footer>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>window.YSERF_CSRF = <?= json_encode($csrfToken) ?>;</script>
</body>
</html>
