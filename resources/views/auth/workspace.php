<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<!doctype html>
<html lang="<?= View::e(Translator::lang()) ?>" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select Workspace — YSERF Enterprise Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', 'Noto Sans Devanagari', system-ui, sans-serif;
      background:
        radial-gradient(760px 440px at 14% 12%, rgba(76, 141, 255, 0.16), transparent 60%),
        radial-gradient(640px 420px at 88% 84%, rgba(22, 199, 189, 0.12), transparent 60%),
        #080D19;
      color: #D0D7E4;
      font-size: 14px;
      min-height: 100vh;
    }
    .ws-shell {
      max-width: 760px;
      margin: 3rem auto;
      background: #101522;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-top: 3px solid #4C8DFF;
      border-radius: 10px;
      box-shadow: 0 22px 54px rgba(0, 0, 0, 0.55);
      padding: 2rem;
    }
    .ws-item {
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 8px;
      background: #1B2435;
      color: #D0D7E4;
      padding: 1.15rem;
      text-align: left;
      width: 100%;
      height: 100%;
      transition: border-color 0.18s ease, background-color 0.18s ease, transform 0.18s ease;
    }
    .ws-item:hover {
      border-color: rgba(76, 141, 255, 0.6);
      background: #202B40;
      transform: translateY(-2px);
    }
    .ws-item.active {
      border-color: #16C7BD;
      background: rgba(22, 199, 189, 0.12);
    }
  </style>
</head>
<body>
  <div class="container px-3">
    <div class="ws-shell">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color:rgba(255,255,255,0.14) !important;">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:1.5px solid #F0AD54;">
          <div>
            <h1 class="h5 fw-semibold mb-0" style="color:#FFFFFF;"><?= $isHi ? 'अपना कार्यक्षेत्र चुनें' : 'Select Authorised Workspace' ?></h1>
            <small style="color:#AAB5C7;">Signed in as <strong><?= View::e($user['name']) ?></strong> (<?= View::e($user['email']) ?>)</small>
          </div>
        </div>
        <button type="button" id="wsLogoutBtn" class="btn btn-sm btn-outline-danger" style="border-radius:4px;">Sign Out</button>
      </div>

      <p class="small mb-4" style="color:#AAB5C7;">
        Your account holds multiple approved institutional roles. Select the workspace to enter; server-side permissions and unit scopes are applied automatically.
      </p>

      <div class="row g-3">
        <?php foreach ($roles as $r): ?>
          <div class="col-md-6">
            <form method="post" action="<?= View::e($app->url('workspace.php')) ?>" class="h-100">
              <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
              <input type="hidden" name="role_id" value="<?= (int) $r['role_id'] ?>">
              <?php if ($r['department_id'] !== null): ?>
                <input type="hidden" name="department_id" value="<?= (int) $r['department_id'] ?>">
              <?php endif; ?>
              <?php if ($r['institution_id'] !== null): ?>
                <input type="hidden" name="institution_id" value="<?= (int) $r['institution_id'] ?>">
              <?php endif; ?>
              <button type="submit" class="ws-item <?= ((int) $r['role_id'] === (int) $user['role_id'] && empty($user['needs_role_selection'])) ? 'active' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge border" style="background: rgba(76,141,255,0.16); color:#A9C8FF; border-color: rgba(76,141,255,0.35) !important;"><?= View::e($r['portal_key']) ?></span>
                  <?php if ((int) $r['is_primary'] === 1): ?>
                    <span class="small fw-semibold text-success">Primary</span>
                  <?php endif; ?>
                </div>
                <div class="fw-semibold" style="color:#FFFFFF;font-size:0.95rem;"><?= View::e($isHi ? $r['display_name_hi'] : $r['display_name_en']) ?></div>
                <div class="small mt-1" style="color:#AAB5C7;">
                  <?= !empty($r['department_name']) ? 'Scope: ' . View::e($r['department_name']) : (!empty($r['institution_name']) ? 'Scope: ' . View::e($r['institution_name']) : 'Institutional Scope') ?>
                </div>
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('wsLogoutBtn')?.addEventListener('click', async function () {
      await fetch(<?= json_encode($app->url('api.php?action=logout')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ csrfToken: <?= json_encode($csrfToken) ?> })
      });
      window.location.href = <?= json_encode($app->url('login.php')) ?>;
    });
  </script>
</body>
</html>
