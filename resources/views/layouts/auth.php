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
<html lang="<?= View::e($lang) ?>" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($pageTitle ?? ($isHi ? 'युवा शक्ति एंटरप्राइज पोर्टल' : 'YSERF Enterprise Portal')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --erp-navy: #252525;
      --erp-blue: #B45D0E;
      --erp-teal: #0B7A70;
      --erp-gold: #D98A35;
      --erp-bg: #FAFAF8;
      --erp-surface: #FFFFFF;
      --erp-surface-alt: #FAFAF8;
      --erp-border: #EAE2D7;
      --erp-text: #414141;
      --erp-muted: #5C5C5C;
      color-scheme: light;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body.erp-auth-body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Inter', 'Noto Sans Devanagari', system-ui, -apple-system, sans-serif;
      background:
        radial-gradient(760px 440px at 14% 12%, rgba(245, 229, 210, 0.72), transparent 60%),
        radial-gradient(640px 420px at 88% 84%, rgba(234, 243, 252, 0.68), transparent 60%),
        #FFFFFF;
      color: var(--erp-text);
      display: flex;
      flex-direction: column;
      font-size: 14.5px;
      line-height: 1.65;
      overflow-x: clip;
    }
    html[lang="hi"] body.erp-auth-body {
      font-family: 'Noto Sans Devanagari', 'Inter', system-ui, sans-serif;
      line-height: 1.72;
    }
    .erp-auth-topbar {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--erp-border);
      padding: 0.75rem 1.25rem;
    }
    .erp-auth-center {
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: clamp(1.25rem, 3vw, 2rem) 1rem;
    }
    .erp-auth-card {
      width: 100%;
      background: var(--erp-surface);
      border: 1px solid var(--erp-border);
      border-top: 3.5px solid var(--erp-gold);
      border-radius: 13px;
      box-shadow: 0 14px 36px rgba(37, 37, 37, 0.08);
      padding: clamp(1.25rem, 3vw, 2rem);
    }
    .erp-auth-logo {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: contain;
      padding: 2px;
      background: #FFFFFF;
      border: 1.5px solid var(--erp-gold);
      flex-shrink: 0;
    }
    .btn-erp-primary {
      background-color: #B45D0E;
      background-image: linear-gradient(135deg, #BC6314 0%, #9E4E0A 100%);
      border-color: #9E4E0A;
      color: #FFFFFF;
      font-weight: 600;
      font-size: 0.92rem;
      border-radius: 8px;
      padding: 0.62rem 1.15rem;
      min-height: 42px;
    }
    .btn-erp-primary:hover, .btn-erp-primary:focus-visible {
      background-color: #9E4E0A;
      background-image: linear-gradient(135deg, #A8540D 0%, #8A4208 100%);
      border-color: #8A4208;
      color: #FFFFFF;
    }
    .form-control, .form-select {
      background-color: #FFFFFF;
      border-color: #D7CEC1;
      color: #252525;
      border-radius: 8px;
      font-size: 0.92rem;
      padding: 0.56rem 0.78rem;
    }
    .form-control:focus, .form-select:focus {
      background-color: #FFFFFF;
      border-color: var(--erp-gold);
      color: #252525;
      box-shadow: 0 0 0 3px rgba(217, 138, 53, 0.22);
    }
    .bg-light, .text-bg-light, .input-group-text.bg-light {
      background-color: #FBF3E9 !important;
      color: #252525 !important;
      border-color: #EBD1B0 !important;
    }
    .text-yserf-navy { color: #252525 !important; }
    .erp-auth-footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.8rem;
      color: var(--erp-muted);
      border-top: 1px solid var(--erp-border);
      background: #FAFAF8;
    }
  </style>
</head>
<body class="erp-auth-body">
  <header class="erp-auth-topbar d-flex align-items-center justify-content-between gap-2 flex-wrap">
    <a href="<?= View::e($app->url('index.php' . ($isHi ? '?lang=hi' : ''))) ?>" class="text-decoration-none small fw-semibold" style="color:var(--erp-blue);">
      <i class="bi bi-arrow-left me-1"></i><?= $isHi ? 'मुख्य वेबसाइट पर लौटें' : 'Return to Public Website' ?>
    </a>
    <a href="<?= View::e($langToggleUrl) ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:999px;font-size:0.78rem;border-color:#DCD4C8;color:#252525;">
      <?= $isHi ? 'English' : 'हिन्दी' ?>
    </a>
  </header>

  <main class="erp-auth-center">
    <div class="erp-auth-card" style="max-width: <?= View::e($cardMaxWidth) ?>;">
      <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color:var(--erp-border) !important;">
        <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF Crest" class="erp-auth-logo">
        <div class="min-w-0">
          <div class="fw-semibold" style="color:var(--erp-navy);font-size:0.95rem;line-height:1.3;">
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
    <?= $isHi ? '&copy; ' . date('Y') . ' युवा शक्ति फाउंडेशन (YSERF)। सर्वाधिकार सुरक्षित।' : '&copy; ' . date('Y') . ' Yuva Shakti Foundation (YSERF). All rights reserved.' ?>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
