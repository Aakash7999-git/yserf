<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$lang = Translator::lang();
$isHi = Translator::isHindi();
$otherLang = $isHi ? 'en' : 'hi';
$queryParams = $_GET;
$queryParams['lang'] = $otherLang;
$langToggleUrl = '?' . http_build_query($queryParams);
$cardMaxWidth = $cardMaxWidth ?? '440px';
?>
<!doctype html>
<html lang="<?= View::e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? 'YSERF Enterprise Portal') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --erp-navy: #172A45;
      --erp-blue: #27466A;
      --erp-gold: #D6A928;
      --erp-bg: #F5F7FA;
      --erp-surface: #FFFFFF;
      --erp-border: #DCE2EA;
      --erp-text: #202B3C;
      --erp-muted: #667085;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body.erp-auth-body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Inter', 'Noto Sans Devanagari', system-ui, -apple-system, sans-serif;
      background-color: var(--erp-bg);
      color: var(--erp-text);
      display: flex;
      flex-direction: column;
      font-size: 14px;
      line-height: 1.5;
    }
    .erp-auth-topbar {
      background: var(--erp-surface);
      border-bottom: 1px solid var(--erp-border);
      padding: 0.75rem 1.5rem;
    }
    .erp-auth-center {
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }
    .erp-auth-card {
      width: 100%;
      background: var(--erp-surface);
      border: 1px solid var(--erp-border);
      border-top: 3px solid var(--erp-navy);
      border-radius: 6px;
      box-shadow: 0 4px 18px rgba(23, 42, 69, 0.06);
      padding: 2rem;
    }
    .erp-auth-logo {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid var(--erp-gold);
    }
    .btn-erp-primary {
      background-color: var(--erp-navy);
      border-color: var(--erp-navy);
      color: #FFFFFF;
      font-weight: 600;
      font-size: 0.9rem;
      border-radius: 4px;
      padding: 0.6rem 1.1rem;
    }
    .btn-erp-primary:hover, .btn-erp-primary:focus-visible {
      background-color: var(--erp-blue);
      border-color: var(--erp-blue);
      color: #FFFFFF;
    }
    .form-control {
      border-color: var(--erp-border);
      border-radius: 4px;
      font-size: 0.9rem;
      padding: 0.55rem 0.75rem;
    }
    .form-control:focus {
      border-color: var(--erp-blue);
      box-shadow: 0 0 0 2px rgba(39, 70, 106, 0.14);
    }
    .erp-auth-footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.78rem;
      color: var(--erp-muted);
    }
  </style>
</head>
<body class="erp-auth-body">
  <header class="erp-auth-topbar d-flex align-items-center justify-content-between gap-3">
    <a href="<?= View::e($app->url('index.php')) ?>" class="text-decoration-none small fw-semibold" style="color:var(--erp-blue);">
      <i class="bi bi-arrow-left me-1"></i><?= $isHi ? 'मुख्य वेबसाइट पर लौटें' : 'Return to Public Website' ?>
    </a>
    <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:4px;font-size:0.78rem;">
      <?= $isHi ? 'English' : 'हिन्दी' ?>
    </a>
  </header>

  <main class="erp-auth-center">
    <div class="erp-auth-card" style="max-width: <?= View::e($cardMaxWidth) ?>;">
      <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color:var(--erp-border) !important;">
        <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF Crest" class="erp-auth-logo">
        <div>
          <div class="fw-semibold" style="color:var(--erp-navy);font-size:0.95rem;line-height:1.2;">
            <?= $isHi ? 'युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन' : 'Yuva Shakti Education, Research & Social Welfare Foundation' ?>
          </div>
          <div class="small" style="color:var(--erp-muted);font-size:0.78rem;">
            <?= $isHi ? 'YSERF एंटरप्राइज ईआरपी पोर्टल' : 'YSERF Enterprise Portal' ?>
          </div>
        </div>
      </div>

      <?= $content ?>
    </div>
  </main>

  <footer class="erp-auth-footer">
    &copy; <?= date('Y') ?> YSERF. All rights reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
