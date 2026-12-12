<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<div class="text-center">
  <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width:72px;height:72px;">
    <i class="bi bi-shield-exclamation fs-1"></i>
  </div>
  <div>
    <span class="badge rounded-pill text-bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 mb-2 fw-semibold">
      HTTP 403 &bull; <?= $isHi ? 'अनधिकृत पहुंच' : 'Access Restricted' ?>
    </span>
  </div>
  <h2 class="h3 fw-bold text-yserf-navy mb-2">
    <?= $isHi ? 'आपको इस पृष्ठ को देखने की अनुमति नहीं है' : 'Unauthorized Access Blocked' ?>
  </h2>
  <p class="small text-muted mb-3">
    <?php if ($user): ?>
      <?= $isHi
        ? 'आपकी सक्रिय भूमिका (' . View::e($user['role_name']) . ') को इस संसाधन तक पहुँचने की अनुमति नहीं है।'
        : 'Your active role (' . View::e($user['role_name']) . ') does not carry server permission to view this resource.' ?>
    <?php else: ?>
      <?= $isHi
        ? 'इस संसाधन तक पहुँचने के लिए आपके पास अधिकृत संस्थागत भूमिका होनी आवश्यक है।'
        : 'You do not have permission to view the requested workspace or protected resource.' ?>
    <?php endif; ?>
  </p>
  <?php if (!empty($reason)): ?>
    <div class="alert alert-light border small mb-4"><code><?= View::e($reason) ?></code></div>
  <?php endif; ?>
  <div class="d-flex flex-wrap justify-content-center gap-2">
    <?php if ($user): ?>
      <a href="<?= View::e($app->url('portal.php')) ?>" class="btn btn-yserf-primary px-4 fw-semibold">
        <?= $isHi ? 'मेरे डैशबोर्ड पर लौटें' : 'Return to My Dashboard' ?>
      </a>
    <?php else: ?>
      <a href="<?= View::e($app->url('login.php')) ?>" class="btn btn-yserf-primary px-4 fw-semibold">
        <?= $isHi ? 'साइन इन करें' : 'Sign In' ?>
      </a>
    <?php endif; ?>
    <a href="<?= View::e($app->url('index.php')) ?>" class="btn btn-outline-secondary px-4">
      <?= $isHi ? 'मुख्य वेबसाइट' : 'Public Website' ?>
    </a>
  </div>
</div>
