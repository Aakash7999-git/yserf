<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'संपर्क एवं सहयोग' : 'Connect With Us',
    'title' => $isHi ? 'संपर्क करें' : 'Contact & Institutional Enquiries',
    'subtitle' => $isHi ? 'शैक्षणिक, अनुसंधान, समाज कल्याण, सीएसआर एवं प्रशासनिक कार्यालय से जुड़ें।' : 'Reach YSERF Academic, Research, NGO, CSR, or Administration offices.',
    'bgImage' => 'assets/images/banners/contact-banner.webp',
    'bgPos' => 'center 45%',
]);
?>

<section class="pub-section reveal">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="pub-card p-4" style="border-top: 3px solid #D98A35;">
          <h4 class="fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'संस्था को संदेश भेजें' : 'Send an Enquiry' ?></h4>
          <form id="publicContactForm" class="d-grid gap-3">
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="con-name" class="form-label small fw-bold"><?= $isHi ? 'आपका नाम *' : 'Your Name *' ?></label>
                <input type="text" id="con-name" class="form-control" required placeholder="<?= $isHi ? 'पूरा नाम' : 'Full Name' ?>">
              </div>
              <div class="col-sm-6">
                <label for="con-email" class="form-label small fw-bold"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                <input type="email" id="con-email" class="form-control" required placeholder="you@example.org">
              </div>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="con-phone" class="form-label small fw-bold"><?= $isHi ? 'फ़ोन नंबर' : 'Phone' ?></label>
                <input type="tel" id="con-phone" class="form-control" placeholder="+91 98390 00000">
              </div>
              <div class="col-sm-6">
                <label for="con-subject" class="form-label small fw-bold"><?= $isHi ? 'विषय *' : 'Subject *' ?></label>
                <input type="text" id="con-subject" class="form-control" required placeholder="<?= $isHi ? 'प्रवेश / सीएसआर / शोध' : 'Admissions / CSR / Research' ?>">
              </div>
            </div>
            <div>
              <label for="con-message" class="form-label small fw-bold"><?= $isHi ? 'संदेश *' : 'Message *' ?></label>
              <textarea id="con-message" rows="4" class="form-control" required placeholder="<?= $isHi ? 'हम आपकी किस प्रकार सहायता कर सकते हैं?' : 'How can YSERF assist you?' ?>"></textarea>
            </div>
            <div id="con-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy"><?= $isHi ? 'संदेश भेजें' : 'Submit Enquiry' ?></button>
          </form>
        </div>
      </div>

      <div class="col-lg-5 d-grid gap-3 align-content-start">
        <div class="pub-card p-4" style="border-top: 3px solid #0D9488;">
          <h5 class="fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'पंजीकृत कार्यालय' : 'Registered Office' ?></h5>
          <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill me-2" style="color:#A85E18;"></i><?= View::e($isHi ? 'ग्राम बावन, पोस्ट कोरियां, तहसील घाटमपुर, कानपुर नगर, उत्तर प्रदेश' : ($orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh')) ?></p>
          <p class="small text-muted mb-2"><i class="bi bi-envelope-fill me-2" style="color:#2563EB;"></i><?= View::e($orgSettings['contact_email'] ?? 'info@yserf.org') ?></p>
          <p class="small text-muted mb-0"><i class="bi bi-telephone-fill me-2" style="color:#0D9488;"></i><?= View::e($orgSettings['contact_phone'] ?? '+91 98390 00001') ?></p>
        </div>
        <div class="pub-card p-4" style="background: #FBF3E9; border-color: #EBD1B0;">
          <h6 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= $isHi ? 'ईआरपी पोर्टल लॉगिन' : 'ERP Portal Access' ?></h6>
          <p class="small text-muted mb-3"><?= $isHi ? 'विद्यार्थी, शिक्षक, स्वयंसेवक, शोधकर्ता, दानकर्ता एवं कार्यालय कर्मचारी अपने खाते से सीधे लॉगिन कर सकते हैं।' : 'Students, Faculty, Volunteers, Researchers, Donors, and Staff can sign in directly using their individual portal accounts.' ?></p>
          <a href="<?= View::e($app->url('login.php')) ?>" class="btn-pub-outline btn-sm"><?= $isHi ? 'पोर्टल लॉगिन खोलें' : 'Open Portal Login' ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    window.YserfPublic?.bindJsonForm(
      'publicContactForm',
      'con-feedback',
      <?= json_encode($app->url('api.php?action=enquiry')) ?>,
      () => ({
        csrfToken: <?= json_encode($csrfToken) ?>,
        name: document.getElementById('con-name').value,
        email: document.getElementById('con-email').value,
        phone: document.getElementById('con-phone').value,
        subject: document.getElementById('con-subject').value,
        message: document.getElementById('con-message').value
      }),
      { errorMessage: 'Unable to send enquiry.' }
    );
  });
</script>
