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
    <i class="bi bi-shield-check text-yserf-gold me-1"></i>
    <?= $isHi ? 'पासवर्ड अपडेट' : 'Set New Password' ?>
  </span>
  <h2 class="h3 fw-bold text-yserf-navy mb-1">
    <?= $isHi ? 'नया सुरक्षित पासवर्ड दर्ज करें' : 'Create a New Password' ?>
  </h2>
  <?php if ($tokenValid): ?>
    <p class="small text-muted mb-0">
      <?= $isHi ? 'खाता:' : 'Account:' ?> <strong><?= View::e($accountEmail) ?></strong>
    </p>
  <?php endif; ?>
</div>

<?php if (!$tokenValid): ?>
  <div class="alert alert-danger small">
    <div class="fw-bold mb-1">
      <i class="bi bi-exclamation-octagon-fill me-1"></i>
      <?= $isHi ? 'अमान्य या समाप्त हो चुका रीसेट लिंक' : 'Invalid or Expired Reset Link' ?>
    </div>
    <?= $isHi
      ? 'यह पासवर्ड रीसेट लिंक या तो पहले ही उपयोग हो चुका है या इसकी 30 मिनट की अवधि समाप्त हो गई है।'
      : 'This password reset link has expired, was already used, or is invalid.' ?>
  </div>
  <div class="d-flex gap-2 mt-3">
    <a href="<?= View::e($app->url('forgot-password.php')) ?>" class="btn btn-yserf-primary btn-sm">
      <?= $isHi ? 'नया लिंक प्राप्त करें' : 'Request New Reset Link' ?>
    </a>
    <a href="<?= View::e($app->url('login.php')) ?>" class="btn btn-outline-secondary btn-sm">
      <?= $isHi ? 'लॉगिन पृष्ठ' : 'Return to Login' ?>
    </a>
  </div>
<?php else: ?>
  <div id="resetAlert" class="alert d-none small" role="alert"></div>

  <form id="resetPasswordForm" class="d-grid gap-3" novalidate>
    <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
    <input type="hidden" name="token" value="<?= View::e($token) ?>">

    <div>
      <label for="newPwd" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'नया पासवर्ड *' : 'New Password *' ?></label>
      <div class="input-group">
        <input type="password" id="newPwd" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Min. 8 chars with A-Z & 0-9">
        <button type="button" class="btn btn-outline-secondary toggle-reset-pwd" data-target="newPwd"><i class="bi bi-eye"></i></button>
      </div>
    </div>

    <div>
      <label for="confirmPwd" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पासवर्ड की पुष्टि करें *' : 'Confirm New Password *' ?></label>
      <div class="input-group">
        <input type="password" id="confirmPwd" name="confirmPassword" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Repeat new password">
        <button type="button" class="btn btn-outline-secondary toggle-reset-pwd" data-target="confirmPwd"><i class="bi bi-eye"></i></button>
      </div>
    </div>

    <button type="submit" id="resetSubmitBtn" class="btn btn-yserf-primary py-2 fw-bold">
      <i class="bi bi-check-lg me-1"></i>
      <?= $isHi ? 'पासवर्ड अपडेट करें' : 'Update Password' ?>
    </button>
  </form>

  <script>
    document.querySelectorAll('.toggle-reset-pwd').forEach((btn) => {
      btn.addEventListener('click', () => {
        const el = document.getElementById(btn.getAttribute('data-target'));
        if (!el) return;
        el.type = el.type === 'password' ? 'text' : 'password';
        btn.querySelector('i').className = el.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
      });
    });

    document.getElementById('resetPasswordForm')?.addEventListener('submit', async function (e) {
      e.preventDefault();
      const alertBox = document.getElementById('resetAlert');
      const btn = document.getElementById('resetSubmitBtn');
      const fd = new FormData(this);
      btn.disabled = true;
      alertBox.className = 'alert d-none small';
      try {
        const res = await fetch(<?= json_encode($app->url('api.php?action=reset_password')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({
            csrfToken: fd.get('csrfToken'),
            token: fd.get('token'),
            password: fd.get('password'),
            confirmPassword: fd.get('confirmPassword')
          })
        });
        const json = await res.json();
        if (res.ok && json.success) {
          window.location.href = json.redirectTo || <?= json_encode($app->url('login.php?state=reset_ok')) ?>;
          return;
        }
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = json.message || 'Could not update password.';
      } catch (err) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = 'Connection error while updating password.';
      } finally {
        btn.disabled = false;
      }
    });
  </script>
<?php endif; ?>
