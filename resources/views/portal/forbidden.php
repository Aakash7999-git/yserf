<?php

use Yserf\Core\App;
use Yserf\Core\View;

$app = App::get();
?>
<div class="yserf-card p-5 text-center mx-auto" style="max-width: 560px;">
  <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width:64px;height:64px;">
    <i class="bi bi-shield-lock-fill fs-2"></i>
  </div>
  <h2 class="h4 fw-bold text-yserf-navy">403 — Access Restricted</h2>
  <p class="small text-muted mb-3">
    Your active role (<strong><?= View::e($user['role_name']) ?></strong>) does not hold the required server permission
    <code><?= View::e($requiredPerm) ?></code> for this workspace section.
  </p>
  <a href="<?= View::e($app->url('portal.php')) ?>" class="btn btn-yserf-primary btn-sm">Return to My Dashboard</a>
</div>
