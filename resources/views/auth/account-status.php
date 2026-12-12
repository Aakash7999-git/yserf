<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();

$config = [
    'pending_verification' => [
        'icon' => 'bi-envelope-paper-fill',
        'tone' => 'bg-primary-subtle text-primary',
        'badge' => $isHi ? 'ईमेल सत्यापन शेष' : 'Email Verification Pending',
        'title' => $isHi ? 'कृपया अपना ईमेल सत्यापित करें' : 'Verify Your Email Address',
        'desc' => $isHi
            ? 'हमने आपके पंजीकृत ईमेल पर एक सत्यापन लिंक भेजा है। कृपया लिंक पर क्लिक करके अपने ईमेल की पुष्टि करें।'
            : 'A verification link has been sent to your registered email address. Click the link within 24 hours to continue.',
    ],
    'pending_approval' => [
        'icon' => 'bi-hourglass-split',
        'tone' => 'bg-warning-subtle text-warning',
        'badge' => $isHi ? 'प्रशासनिक समीक्षा लंबित' : 'Pending Administrative Approval',
        'title' => $isHi ? 'आपका पंजीकरण समीक्षा के अधीन है' : 'Account Pending Approval',
        'desc' => $isHi
            ? 'आपका खाता सत्यापित हो चुका है और अधिकृत प्रशासन द्वारा अनुमोदन की प्रतीक्षा कर रहा है। स्वीकृति के बाद आप पोर्टल में प्रवेश कर सकेंगे।'
            : 'Your registration is currently under administrative review. Once approved by an authorized YSERF administrator, your dashboard access will be enabled.',
    ],
    'suspended' => [
        'icon' => 'bi-pause-circle-fill',
        'tone' => 'bg-danger-subtle text-danger',
        'badge' => $isHi ? 'खाता निलंबित' : 'Account Suspended',
        'title' => $isHi ? 'आपका खाता अस्थायी रूप से निलंबित है' : 'Your Account Is Suspended',
        'desc' => $isHi
            ? 'सुरक्षा या प्रशासनिक कारणों से यह खाता अभी निष्क्रिय/निलंबित है। अधिक जानकारी के लिए IT प्रशासन से संपर्क करें।'
            : 'This institutional account has been suspended or deactivated. Protected dashboards cannot be accessed while suspended.',
    ],
    'rejected' => [
        'icon' => 'bi-x-octagon-fill',
        'tone' => 'bg-danger-subtle text-danger',
        'badge' => $isHi ? 'आवेदन अस्वीकृत' : 'Registration Not Approved',
        'title' => $isHi ? 'पंजीकरण आवेदन अस्वीकार कर दिया गया' : 'Account Application Rejected',
        'desc' => $isHi
            ? 'आपका पंजीकरण आवेदन संस्थागत सत्यापन मानदंडों पर स्वीकृत नहीं हो सका। सहायता के लिए प्रवेश एवं सहायता डेस्क से संपर्क करें।'
            : 'Your registration request was declined during institutional verification. Please contact YSERF Support if you believe this was an error.',
    ],
    'locked' => [
        'icon' => 'bi-shield-lock-fill',
        'tone' => 'bg-danger-subtle text-danger',
        'badge' => $isHi ? 'सुरक्षा लॉक सक्रिय' : 'Security Lock Active',
        'title' => $isHi ? 'खाता अस्थायी रूप से लॉक है' : 'Account Temporarily Locked',
        'desc' => $isHi
            ? 'कई असफल लॉगिन प्रयासों के कारण आपका खाता सुरक्षित रूप से लॉक किया गया है। कृपया 15 मिनट प्रतीक्षा करें या पासवर्ड रीसेट करें।'
            : 'Your account is temporarily locked for security reasons after repeated failed login attempts. Wait 15 minutes or reset your password.',
    ],
    'logged_out' => [
        'icon' => 'bi-check-circle-fill',
        'tone' => 'bg-success-subtle text-success',
        'badge' => $isHi ? 'सत्र समाप्त' : 'Signed Out',
        'title' => $isHi ? 'आप सुरक्षित रूप से लॉग आउट हो गए हैं' : 'You Have Been Signed Out',
        'desc' => $isHi
            ? 'आपका YSERF ERP सत्र सुरक्षित रूप से बंद कर दिया गया है। दोबारा कार्य करने के लिए पुनः साइन इन करें।'
            : 'Your institutional portal session was terminated cleanly and all session tokens were cleared.',
    ],
    'expired' => [
        'icon' => 'bi-clock-history',
        'tone' => 'bg-warning-subtle text-warning',
        'badge' => $isHi ? 'सत्र समय समाप्त' : 'Session Expired',
        'title' => $isHi ? 'सुरक्षा के लिए आपका सत्र समाप्त हो गया' : 'Your Session Has Expired',
        'desc' => $isHi
            ? 'निष्क्रियता समय सीमा पूर्ण होने के कारण आपका सुरक्षित सत्र स्वतः समाप्त हो गया है। कृपया दोबारा लॉगिन करें।'
            : 'For your account security, your session timed out due to inactivity. Please sign in again to continue.',
    ],
];
$meta = $config[$state] ?? $config['pending_approval'];
?>
<div class="text-center">
  <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 <?= View::e($meta['tone']) ?>" style="width:72px;height:72px;">
    <i class="bi <?= View::e($meta['icon']) ?> fs-1"></i>
  </div>
  <div>
    <span class="badge rounded-pill text-bg-light border text-yserf-navy px-3 py-1 mb-2 fw-semibold">
      <?= View::e($meta['badge']) ?>
    </span>
  </div>
  <h2 class="h3 fw-bold text-yserf-navy mb-2"><?= View::e($meta['title']) ?></h2>
  <p class="small text-muted mb-3"><?= View::e($meta['desc']) ?></p>

  <?php if (!empty($notice['reason']) && in_array($state, ['pending_verification', 'suspended', 'rejected', 'locked'], true)): ?>
    <div class="alert alert-light border text-start small mb-4">
      <div class="fw-bold text-yserf-navy mb-1"><?= $isHi ? 'विवरण / संदर्भ:' : 'Details / Reference:' ?></div>
      <div><?= View::e($notice['reason']) ?></div>
    </div>
  <?php endif; ?>

  <?php if ($state === 'pending_verification'): ?>
    <div id="statusResendAlert" class="alert d-none small text-start"></div>
    <form id="statusResendForm" class="d-flex gap-2 justify-content-center flex-wrap mb-4">
      <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
      <input type="email" name="email" class="form-control form-control-sm" style="max-width:260px;" required
             value="<?= View::e((string) ($notice['email'] ?? '')) ?>" placeholder="Enter email to resend link">
      <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold">
        <?= $isHi ? 'लिंक पुनः भेजें' : 'Resend Link' ?>
      </button>
    </form>
    <script>
      document.getElementById('statusResendForm')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const fd = new FormData(this);
        const res = await fetch(<?= json_encode($app->url('api.php?action=resend_verification')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ csrfToken: fd.get('csrfToken'), email: fd.get('email') })
        });
        const json = await res.json();
        const box = document.getElementById('statusResendAlert');
        box.className = 'alert alert-success small text-start';
        box.textContent = json.message || 'Verification email dispatched if eligible.';
      });
    </script>
  <?php endif; ?>

  <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
    <a href="<?= View::e($app->url('login.php')) ?>" class="btn btn-yserf-primary px-4 fw-semibold">
      <i class="bi bi-box-arrow-in-right me-1"></i>
      <?= $isHi ? 'साइन इन पृष्ठ पर जाएँ' : 'Go to Sign In' ?>
    </a>
    <?php if ($state === 'locked'): ?>
      <a href="<?= View::e($app->url('forgot-password.php')) ?>" class="btn btn-outline-primary px-4 fw-semibold">
        <?= $isHi ? 'पासवर्ड रीसेट करें' : 'Reset Password' ?>
      </a>
    <?php endif; ?>
    <a href="<?= View::e($app->url('index.php')) ?>" class="btn btn-outline-secondary px-4">
      <?= $isHi ? 'मुख्य वेबसाइट' : 'Public Website' ?>
    </a>
  </div>
</div>
