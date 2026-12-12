<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
?>
<div class="mb-4">
  <span class="badge rounded-pill text-bg-light border text-yserf-navy px-3 py-2 fw-semibold mb-2">
    <i class="bi bi-envelope-check text-yserf-gold me-1"></i>
    <?= $isHi ? 'पासवर्ड पुनर्प्राप्ति' : 'Password Recovery' ?>
  </span>
  <h2 class="h3 fw-bold text-yserf-navy mb-1">
    <?= $isHi ? 'पासवर्ड भूल गए?' : 'Forgot Your Password?' ?>
  </h2>
  <p class="small text-muted mb-0">
    <?= $isHi
      ? 'अपना पंजीकृत ईमेल पता दर्ज करें। यदि खाता उपलब्ध है, तो 30 मिनट के लिए मान्य रीसेट लिंक भेजा जाएगा।'
      : 'Enter your registered institutional or personal email address. If an account matches, a single-use reset link will be dispatched.' ?>
  </p>
</div>

<div id="forgotAlert" class="alert d-none small" role="alert"></div>

<form id="forgotPasswordForm" class="d-grid gap-3" novalidate>
  <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
  <div>
    <label for="forgotEmail" class="form-label small fw-bold text-yserf-navy">
      <?= $isHi ? 'पंजीकृत ईमेल पता' : 'Registered Email Address' ?>
    </label>
    <div class="input-group">
      <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
      <input type="email" id="forgotEmail" name="email" class="form-control" required placeholder="name@yserf.org">
    </div>
  </div>
  <button type="submit" id="forgotSubmitBtn" class="btn btn-yserf-primary py-2 fw-bold">
    <i class="bi bi-send me-1"></i>
    <?= $isHi ? 'रीसेट लिंक भेजें' : 'Send Reset Instructions' ?>
  </button>
</form>

<div class="mt-4 pt-3 border-top d-flex justify-content-between small">
  <a href="<?= View::e($app->url('login.php')) ?>" class="text-decoration-none fw-semibold">
    <i class="bi bi-arrow-left me-1"></i><?= $isHi ? 'लॉगिन पर लौटें' : 'Back to Sign In' ?>
  </a>
  <a href="<?= View::e($app->url('register.php')) ?>" class="text-decoration-none text-muted">
    <?= $isHi ? 'नया पंजीकरण' : 'Create Account' ?>
  </a>
</div>

<script>
  document.getElementById('forgotPasswordForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const alertBox = document.getElementById('forgotAlert');
    const btn = document.getElementById('forgotSubmitBtn');
    const fd = new FormData(this);

    btn.disabled = true;
    alertBox.className = 'alert d-none small';
    try {
      const res = await fetch(<?= json_encode($app->url('api.php?action=forgot_password')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ csrfToken: fd.get('csrfToken'), email: fd.get('email') })
      });
      const json = await res.json();
      alertBox.className = res.ok && json.success ? 'alert alert-success small' : 'alert alert-danger small';
      alertBox.textContent = json.message || 'If an account matches that email, reset instructions were sent.';
    } catch (err) {
      alertBox.className = 'alert alert-danger small';
      alertBox.textContent = 'Request failed. Please try again.';
    } finally {
      btn.disabled = false;
    }
  });
</script>
