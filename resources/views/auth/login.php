<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
$state = $state ?? '';
?>
<div class="mb-4">
  <h1 class="h5 fw-semibold mb-1" style="color:var(--erp-navy);">
    <?= $isHi ? 'अपने खाते में साइन इन करें' : 'Sign in to your account' ?>
  </h1>
  <p class="small mb-0" style="color:var(--erp-muted);">
    <?= $isHi
        ? 'अपना संस्थागत ईमेल या यूज़रनेम और पासवर्ड दर्ज करें।'
        : 'Enter your institutional email or username and password.' ?>
  </p>
</div>

<?php if ($state === 'reset_ok'): ?>
  <div class="alert alert-success small py-2 mb-3">
    <?= $isHi ? 'आपका पासवर्ड सफलतापूर्वक बदल दिया गया है। अब साइन इन करें।' : 'Your password has been updated. Please sign in.' ?>
  </div>
<?php elseif ($state === 'verified_active'): ?>
  <div class="alert alert-success small py-2 mb-3">
    <?= $isHi ? 'ईमेल सत्यापित हो गया है और खाता सक्रिय है। अब लॉगिन करें।' : 'Email verified and account activated. You may sign in now.' ?>
  </div>
<?php endif; ?>

<div id="loginAlert" class="alert d-none small py-2 mb-3" role="alert"></div>

<form id="yserfLoginForm" class="d-grid gap-3" novalidate>
  <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">

  <div>
    <label for="loginIdentifier" class="form-label small fw-semibold mb-1">
      <?= $isHi ? 'ईमेल पता या यूज़रनेम' : 'Email address or username' ?>
    </label>
    <input type="text"
           id="loginIdentifier"
           name="email"
           class="form-control"
           required
           autocomplete="username"
           placeholder="name@yserf.org">
  </div>

  <div>
    <div class="d-flex justify-content-between align-items-center mb-1">
      <label for="loginPassword" class="form-label small fw-semibold mb-0">
        <?= $isHi ? 'पासवर्ड' : 'Password' ?>
      </label>
      <a href="<?= View::e($app->url('forgot-password.php')) ?>" class="small text-decoration-none" style="color:var(--erp-blue);font-size:0.8rem;">
        <?= $isHi ? 'पासवर्ड भूल गए?' : 'Forgot password?' ?>
      </a>
    </div>
    <div class="input-group">
      <input type="password"
             id="loginPassword"
             name="password"
             class="form-control"
             required
             autocomplete="current-password"
             placeholder="<?= $isHi ? 'पासवर्ड दर्ज करें' : 'Enter password' ?>">
      <button type="button"
              id="togglePasswordBtn"
              class="btn btn-outline-secondary"
              style="border-color:var(--erp-border);"
              aria-label="Toggle password visibility">
        <i class="bi bi-eye"></i>
      </button>
    </div>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="rememberCheck" name="remember" value="1">
    <label class="form-check-label small" style="color:var(--erp-muted);" for="rememberCheck">
      <?= $isHi ? 'इस डिवाइस पर याद रखें' : 'Keep me signed in on this device' ?>
    </label>
  </div>

  <button type="submit" id="loginSubmitBtn" class="btn btn-erp-primary w-100 mt-1">
    <?= $isHi ? 'साइन इन करें' : 'Sign In' ?>
  </button>
</form>

<div class="mt-4 pt-3 border-top text-center small" style="border-color:var(--erp-border) !important;color:var(--erp-muted);">
  <?= $isHi ? 'नया खाता चाहिए?' : 'Need an account?' ?>
  <a href="<?= View::e($app->url('register.php')) ?>" class="fw-semibold text-decoration-none" style="color:var(--erp-blue);">
    <?= $isHi ? 'पंजीकरण अनुरोध करें' : 'Request Registration' ?>
  </a>
</div>

<script>
  (function () {
    const form = document.getElementById('yserfLoginForm');
    const alertBox = document.getElementById('loginAlert');
    const btn = document.getElementById('loginSubmitBtn');
    const pwdInput = document.getElementById('loginPassword');
    const toggleBtn = document.getElementById('togglePasswordBtn');

    toggleBtn?.addEventListener('click', () => {
      const show = pwdInput.type === 'password';
      pwdInput.type = show ? 'text' : 'password';
      toggleBtn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });

    form?.addEventListener('submit', async function (e) {
      e.preventDefault();
      alertBox.className = 'alert d-none small py-2 mb-3';
      btn.disabled = true;
      const origText = btn.textContent;
      btn.textContent = <?= json_encode($isHi ? 'सत्यापन हो रहा है...' : 'Signing in...') ?>;

      try {
        const resp = await fetch(<?= json_encode($app->url('api.php?action=login')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({
            csrfToken: form.querySelector('[name="csrfToken"]').value,
            portalKey: 'general',
            email: document.getElementById('loginIdentifier').value.trim(),
            password: pwdInput.value,
            remember: document.getElementById('rememberCheck').checked
          })
        });
        const data = await resp.json();
        if (!resp.ok || !data.success) {
          if (data.redirectTo && data.accountState) {
            window.location.href = data.redirectTo;
            return;
          }
          throw new Error(data.message || 'Authentication failed.');
        }
        window.location.href = data.redirectTo || <?= json_encode($app->url('portal.php')) ?>;
      } catch (err) {
        alertBox.className = 'alert alert-danger small py-2 mb-3';
        alertBox.textContent = err.message;
        btn.disabled = false;
        btn.textContent = origText;
      }
    });
  }());
</script>
