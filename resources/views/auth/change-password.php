<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
?>
<div class="mb-3">
  <h1 class="h5 fw-semibold mb-1" style="color:var(--erp-navy);">
    <?= $isHi ? 'अपना अस्थायी पासवर्ड बदलें' : 'Update Your Temporary Password' ?>
  </h1>
  <p class="small mb-0" style="color:var(--erp-muted);">
    <?= $isHi
        ? 'सुरक्षा के लिए, ईआरपी में प्रवेश करने से पहले आपको एक नया मजबूत पासवर्ड सेट करना होगा।'
        : 'For security, you must set a unique strong password before accessing the ERP workspace.' ?>
  </p>
</div>

<div id="cpAlert" class="alert d-none small py-2 mb-3" role="alert"></div>

<form id="changePasswordForm" class="d-grid gap-3" novalidate>
  <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">

  <div>
    <label for="cpCurrent" class="form-label small fw-semibold mb-1">Current Temporary Password</label>
    <input type="password" id="cpCurrent" class="form-control" required autocomplete="current-password" placeholder="Enter current password">
  </div>

  <div>
    <label for="cpNew" class="form-label small fw-semibold mb-1">New Strong Password (min 8 chars, letter + number)</label>
    <input type="password" id="cpNew" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Create a strong password">
  </div>

  <div>
    <label for="cpConfirm" class="form-label small fw-semibold mb-1">Confirm New Password</label>
    <input type="password" id="cpConfirm" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Re-enter new password">
  </div>

  <button type="submit" id="cpSubmitBtn" class="btn btn-erp-primary w-100">Update Password &amp; Continue</button>
</form>

<script>
  document.getElementById('changePasswordForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const alertBox = document.getElementById('cpAlert');
    const btn = document.getElementById('cpSubmitBtn');
    alertBox.className = 'alert d-none small py-2 mb-3';
    btn.disabled = true;

    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=change_password')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: this.querySelector('[name="csrfToken"]').value,
          currentPassword: document.getElementById('cpCurrent').value,
          newPassword: document.getElementById('cpNew').value,
          confirmPassword: document.getElementById('cpConfirm').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) {
        throw new Error(data.message || 'Unable to update password.');
      }
      window.location.href = data.redirectTo || <?= json_encode($app->url('portal.php')) ?>;
    } catch (err) {
      alertBox.className = 'alert alert-danger small py-2 mb-3';
      alertBox.textContent = err.message;
      btn.disabled = false;
    }
  });
</script>
