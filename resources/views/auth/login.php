<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
$activePortal = $portals[$selectedPortal] ?? $portals['general'];
?>
<div class="mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
    <span class="badge rounded-pill text-bg-light border text-yserf-navy px-3 py-2 fw-semibold">
      <i class="bi <?= View::e($activePortal['icon']) ?> text-yserf-gold me-1"></i>
      <?= View::e($isHi ? $activePortal['hi'] : $activePortal['en']) ?>
    </span>
    <span class="small text-muted">
      <i class="bi bi-lock-fill text-success me-1"></i><?= $isHi ? 'सुरक्षित सत्र' : 'Encrypted Session' ?>
    </span>
  </div>
  <h2 class="h3 fw-bold text-yserf-navy mb-1">
    <?= $isHi ? 'YSERF पोर्टल में साइन इन करें' : 'Welcome Back to YSERF' ?>
  </h2>
  <p class="small text-muted mb-0">
    <?= $isHi
      ? 'अपने व्यक्तिगत संस्थागत ईमेल या यूज़रनेम से लॉगिन करें। भूमिकाएँ सर्वर द्वारा सत्यापित की जाती हैं।'
      : 'Sign in with your individual institutional email or username. Access is strictly verified on the server.' ?>
  </p>
</div>

<?php if ($state === 'reset_ok'): ?>
  <div class="alert alert-success small d-flex align-items-center gap-2">
    <i class="bi bi-check-circle-fill fs-5"></i>
    <div><?= $isHi ? 'आपका पासवर्ड सफलतापूर्वक बदल दिया गया है। अब नए पासवर्ड से साइन इन करें।' : 'Your password has been updated successfully. Please sign in with your new password.' ?></div>
  </div>
<?php elseif ($state === 'verified_active'): ?>
  <div class="alert alert-success small d-flex align-items-center gap-2">
    <i class="bi bi-patch-check-fill fs-5"></i>
    <div><?= $isHi ? 'ईमेल सत्यापित हो गया है और आपका खाता सक्रिय है। अब लॉगिन करें।' : 'Email verified and account activated. You may sign in now.' ?></div>
  </div>
<?php endif; ?>

<div id="loginAlert" class="alert d-none small" role="alert"></div>

<!-- Portal Entry Selector Pills -->
<div class="mb-3">
  <label for="portalEntrySelect" class="form-label small fw-bold text-secondary mb-1">
    <?= $isHi ? 'पोर्टल प्रवेश श्रेणी' : 'Portal Entry Point' ?>
  </label>
  <select id="portalEntrySelect" class="form-select form-select-sm" onchange="if(this.value){window.location.search='?portal='+encodeURIComponent(this.value);}">
    <?php foreach ($portals as $pKey => $pMeta): ?>
      <option value="<?= View::e($pKey) ?>" <?= $pKey === $selectedPortal ? 'selected' : '' ?>>
        <?= View::e($isHi ? $pMeta['hi'] : $pMeta['en']) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

<form id="yserfLoginForm" class="d-grid gap-3" novalidate>
  <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
  <input type="hidden" name="portalKey" value="<?= View::e($selectedPortal) ?>">

  <div>
    <label for="loginIdentifier" class="form-label small fw-bold text-yserf-navy">
      <?= $isHi ? 'ईमेल पता या यूज़रनेम' : 'Email Address or Username' ?>
    </label>
    <div class="input-group">
      <span class="input-group-text bg-light text-secondary"><i class="bi bi-person-badge"></i></span>
      <input type="text"
             id="loginIdentifier"
             name="email"
             class="form-control"
             required
             autocomplete="username"
             placeholder="name@yserf.org">
    </div>
  </div>

  <div>
    <div class="d-flex justify-content-between align-items-center mb-1">
      <label for="loginPassword" class="form-label small fw-bold text-yserf-navy mb-0">
        <?= $isHi ? 'पासवर्ड' : 'Password' ?>
      </label>
      <a href="<?= View::e($app->url('forgot-password.php')) ?>" class="small fw-semibold text-decoration-none">
        <?= $isHi ? 'पासवर्ड भूल गए?' : 'Forgot Password?' ?>
      </a>
    </div>
    <div class="input-group">
      <span class="input-group-text bg-light text-secondary"><i class="bi bi-key"></i></span>
      <input type="password"
             id="loginPassword"
             name="password"
             class="form-control"
             required
             autocomplete="current-password"
             placeholder="••••••••">
      <button type="button"
              id="togglePasswordBtn"
              class="btn btn-outline-secondary"
              aria-label="Toggle password visibility">
        <i class="bi bi-eye"></i>
      </button>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="rememberCheck" name="remember" value="1">
      <label class="form-check-label small text-muted" for="rememberCheck">
        <?= $isHi ? 'इस डिवाइस पर याद रखें (7 दिन)' : 'Keep me signed in (7 days)' ?>
      </label>
    </div>
  </div>

  <button type="submit" id="loginSubmitBtn" class="btn btn-yserf-primary py-2 fw-bold">
    <i class="bi bi-box-arrow-in-right me-1"></i>
    <?= $isHi ? 'सुरक्षित लॉगिन करें' : 'Sign In Securely' ?>
  </button>
</form>

<hr class="my-4">

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 small">
  <span class="text-muted">
    <?= $isHi ? 'नए विद्यार्थी, संकाय, शोधकर्ता, स्वयंसेवक या दाता हैं?' : 'New student, faculty, researcher, volunteer, or donor?' ?>
  </span>
  <a href="<?= View::e($app->url('register.php')) ?>" class="btn btn-outline-primary btn-sm fw-semibold flex-shrink-0">
    <i class="bi bi-person-plus me-1"></i><?= $isHi ? 'नया खाता बनाएँ' : 'Create Account' ?>
  </a>
</div>

<script>
  document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
    const pwd = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    if (pwd.type === 'password') {
      pwd.type = 'text';
      icon.className = 'bi bi-eye-slash';
    } else {
      pwd.type = 'password';
      icon.className = 'bi bi-eye';
    }
  });

  document.getElementById('yserfLoginForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const alertBox = document.getElementById('loginAlert');
    const btn = document.getElementById('loginSubmitBtn');
    const formData = new FormData(this);

    alertBox.className = 'alert d-none small';
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span><?= $isHi ? 'सत्यापन हो रहा है...' : 'Verifying Credentials...' ?>';

    try {
      const res = await fetch(<?= json_encode($app->url('api.php?action=login')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: formData.get('csrfToken'),
          portalKey: formData.get('portalKey'),
          email: formData.get('email'),
          password: formData.get('password'),
          remember: formData.get('remember') === '1'
        })
      });
      const json = await res.json();
      if (res.ok && json.success) {
        window.location.href = json.redirectTo || <?= json_encode($app->url('portal.php')) ?>;
        return;
      }
      if (json.accountState && json.redirectTo) {
        window.location.href = json.redirectTo;
        return;
      }
      alertBox.className = 'alert alert-danger small';
      alertBox.textContent = json.message || 'Authentication failed. Please check your credentials.';
    } catch (err) {
      alertBox.className = 'alert alert-danger small';
      alertBox.textContent = 'Unable to reach authentication server. Please try again.';
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-1"></i><?= $isHi ? 'सुरक्षित लॉगिन करें' : 'Sign In Securely' ?>';
    }
  });
</script>
