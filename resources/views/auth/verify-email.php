<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
?>
<?php if ($result !== null): ?>
  <div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 <?= $result['state'] === 'active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>" style="width:68px;height:68px;">
      <i class="bi <?= $result['state'] === 'active' ? 'bi-patch-check-fill' : 'bi-hourglass-split' ?> fs-1"></i>
    </div>
    <h2 class="h3 fw-bold text-yserf-navy mb-2">
      <?php if ($result['state'] === 'active'): ?>
        <?= $isHi ? 'ईमेल सत्यापित एवं खाता सक्रिय!' : 'Email Verified & Account Active' ?>
      <?php else: ?>
        <?= $isHi ? 'ईमेल सत्यापित — प्रशासनिक अनुमोदन लंबित' : 'Email Verified — Pending Approval' ?>
      <?php endif; ?>
    </h2>
    <p class="small text-muted mb-3">
      <?php if ($result['state'] === 'active'): ?>
        <?= $isHi
          ? 'बधाई हो! आपका ईमेल सत्यापित हो गया है और आपका खाता अब सक्रिय है। आप तुरंत लॉगिन कर सकते हैं।'
          : 'Your email address has been verified and your YSERF account is now active. You may sign in immediately.' ?>
      <?php else: ?>
        <?= $isHi
          ? 'आपका ईमेल सफलतापूर्वक सत्यापित हो गया है। चयनित भूमिका (' . strtoupper($result['role_slug']) . ') के लिए प्रशासनिक समीक्षा एवं अनुमोदन आवश्यक है।'
          : 'Thank you, ' . View::e($result['name']) . '. Your email is verified. Because this role (' . strtoupper(View::e($result['role_slug'])) . ') requires institutional verification, an administrator will review your application (' . View::e($result['application_ref']) . ').' ?>
      <?php endif; ?>
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
      <?php if ($result['state'] === 'active'): ?>
        <a href="<?= View::e($app->url('login.php?state=verified_active')) ?>" class="btn btn-yserf-primary px-4 fw-bold">
          <i class="bi bi-box-arrow-in-right me-1"></i><?= $isHi ? 'पोर्टल में लॉगिन करें' : 'Sign In to Portal' ?>
        </a>
      <?php else: ?>
        <a href="<?= View::e($app->url('index.php')) ?>" class="btn btn-yserf-primary px-4 fw-bold">
          <?= $isHi ? 'मुख्य वेबसाइट पर जाएँ' : 'Return to YSERF Website' ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <div class="mb-4">
    <span class="badge rounded-pill text-bg-light border text-yserf-navy px-3 py-2 fw-semibold mb-2">
      <i class="bi bi-envelope-exclamation text-yserf-gold me-1"></i>
      <?= $isHi ? 'ईमेल सत्यापन' : 'Email Verification' ?>
    </span>
    <h2 class="h3 fw-bold text-yserf-navy mb-1">
      <?= $hasToken ? ($isHi ? 'सत्यापन असफल' : 'Verification Link Issue') : ($isHi ? 'सत्यापन लिंक पुनः भेजें' : 'Verify Your Email Address') ?>
    </h2>
    <?php if ($errorMsg): ?>
      <div class="alert alert-danger small mt-3 mb-0"><?= View::e($errorMsg) ?></div>
    <?php else: ?>
      <p class="small text-muted mb-0">
        <?= $isHi ? 'यदि आपका सत्यापन लिंक प्राप्त नहीं हुआ या समाप्त हो गया है, तो नीचे ईमेल दर्ज कर नया लिंक मँगाएँ।' : 'Didn’t receive your verification link or did it expire? Enter your registered email below.' ?>
      </p>
    <?php endif; ?>
  </div>

  <div id="resendAlert" class="alert d-none small"></div>

  <form id="resendVerifyForm" class="d-grid gap-3">
    <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
    <div>
      <label for="resendEmail" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पंजीकृत ईमेल पता' : 'Registered Email Address' ?></label>
      <input type="email" id="resendEmail" name="email" class="form-control" required placeholder="you@example.org">
    </div>
    <button type="submit" class="btn btn-yserf-primary fw-bold py-2">
      <i class="bi bi-send me-1"></i><?= $isHi ? 'सत्यापन लिंक पुनः भेजें' : 'Resend Verification Email' ?>
    </button>
  </form>

  <div class="mt-4 pt-3 border-top d-flex justify-content-between small">
    <a href="<?= View::e($app->url('login.php')) ?>" class="text-decoration-none fw-semibold"><?= $isHi ? 'लॉगिन पर जाएँ' : 'Sign In' ?></a>
    <a href="<?= View::e($app->url('register.php')) ?>" class="text-decoration-none text-muted"><?= $isHi ? 'नया खाता बनाएँ' : 'Create Account' ?></a>
  </div>

  <script>
    document.getElementById('resendVerifyForm')?.addEventListener('submit', async function (e) {
      e.preventDefault();
      const alertBox = document.getElementById('resendAlert');
      const fd = new FormData(this);
      const res = await fetch(<?= json_encode($app->url('api.php?action=resend_verification')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ csrfToken: fd.get('csrfToken'), email: fd.get('email') })
      });
      const json = await res.json();
      alertBox.className = 'alert alert-success small';
      alertBox.textContent = json.message || 'Verification instructions dispatched if eligible.';
    });
  </script>
<?php endif; ?>
