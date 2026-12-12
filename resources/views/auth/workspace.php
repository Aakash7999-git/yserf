<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<!doctype html>
<html lang="<?= View::e(Translator::lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select Workspace — YSERF</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= View::e($app->asset('css/yserf-design-system.css')) ?>" rel="stylesheet">
</head>
<body class="bg-yserf-navy-deep min-vh-100 d-flex align-items-center py-5">
  <div class="container" style="max-width: 780px;">
    <div class="bg-white rounded-4 shadow-lg p-4 p-md-5">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF" class="yserf-brand-crest">
          <div>
            <h1 class="h4 fw-extrabold text-yserf-navy mb-0"><?= $isHi ? 'अपना कार्यक्षेत्र चुनें' : 'Select Authorised Workspace' ?></h1>
            <small class="text-muted">Signed in as <strong><?= View::e($user['name']) ?></strong> (<?= View::e($user['email']) ?>)</small>
          </div>
        </div>
        <button type="button" id="wsLogoutBtn" class="btn btn-sm btn-outline-danger">Sign Out</button>
      </div>

      <p class="small text-muted mb-3">
        Your account holds multiple approved institutional roles. Choose the role workspace you want to enter now; server-side permissions and department/institution scopes will update accordingly.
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
              <button type="submit" class="yserf-card w-100 text-start p-4 h-100 border-2 <?= ((int) $r['role_id'] === (int) $user['role_id'] && empty($user['needs_role_selection'])) ? 'border-primary' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-yserf-navy text-yserf-gold"><?= View::e($r['portal_key']) ?></span>
                  <?php if ((int) $r['is_primary'] === 1): ?>
                    <span class="badge bg-success-subtle text-success">Primary Role</span>
                  <?php endif; ?>
                </div>
                <div class="fw-bold text-yserf-navy fs-6"><?= View::e($isHi ? $r['display_name_hi'] : $r['display_name_en']) ?></div>
                <div class="small text-muted mt-1">
                  <?= !empty($r['department_name']) ? 'Scope: ' . View::e($r['department_name']) : (!empty($r['institution_name']) ? 'Scope: ' . View::e($r['institution_name']) : 'Institutional Scope') ?>
                </div>
                <div class="small fw-semibold text-primary mt-2">Enter Workspace <i class="bi bi-arrow-right"></i></div>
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
