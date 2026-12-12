<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'संपर्क एवं सहयोग' : 'Connect With Us',
    'title' => $isHi ? 'संपर्क करें' : 'Contact & Institutional Enquiries',
    'subtitle' => 'Reach YSERF Academic, Research, NGO, CSR, or Administration offices.',
]);
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="pub-card p-4 p-md-5">
          <h4 class="fw-bold mb-3" style="color:var(--pub-navy);">Send an Enquiry</h4>
          <form id="publicContactForm" class="d-grid gap-3">
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="con-name" class="form-label small fw-bold">Your Name *</label>
                <input type="text" id="con-name" class="form-control" required placeholder="Full Name">
              </div>
              <div class="col-sm-6">
                <label for="con-email" class="form-label small fw-bold">Email Address *</label>
                <input type="email" id="con-email" class="form-control" required placeholder="you@example.org">
              </div>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="con-phone" class="form-label small fw-bold">Phone</label>
                <input type="tel" id="con-phone" class="form-control" placeholder="+91 98390 00000">
              </div>
              <div class="col-sm-6">
                <label for="con-subject" class="form-label small fw-bold">Subject *</label>
                <input type="text" id="con-subject" class="form-control" required placeholder="Admissions / CSR / Research">
              </div>
            </div>
            <div>
              <label for="con-message" class="form-label small fw-bold">Message *</label>
              <textarea id="con-message" rows="4" class="form-control" required placeholder="How can YSERF assist you?"></textarea>
            </div>
            <div id="con-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy">Submit Enquiry</button>
          </form>
        </div>
      </div>

      <div class="col-lg-5 d-grid gap-3 align-content-start">
        <div class="pub-card p-4">
          <h5 class="fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'पंजीकृत कार्यालय' : 'Registered Office' ?></h5>
          <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i><?= View::e($orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh') ?></p>
          <p class="small text-muted mb-2"><i class="bi bi-envelope-fill text-warning me-2"></i><?= View::e($orgSettings['contact_email'] ?? 'info@yserf.org') ?></p>
          <p class="small text-muted mb-0"><i class="bi bi-telephone-fill text-success me-2"></i><?= View::e($orgSettings['contact_phone'] ?? '+91 98390 00001') ?></p>
        </div>
        <div class="pub-card p-4">
          <h6 class="fw-bold mb-2" style="color:var(--pub-navy);">ERP Portal Access</h6>
          <p class="small text-muted mb-3">Students, Faculty, Volunteers, Researchers, Donors, and Staff can sign in directly using their individual portal accounts.</p>
          <a href="<?= View::e($app->url('login.php')) ?>" class="btn-pub-outline btn-sm">Open Portal Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('publicContactForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('con-feedback');
    box.className = 'alert d-none';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=enquiry')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          name: document.getElementById('con-name').value,
          email: document.getElementById('con-email').value,
          phone: document.getElementById('con-phone').value,
          subject: document.getElementById('con-subject').value,
          message: document.getElementById('con-message').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Unable to send enquiry.');
      box.className = 'alert alert-success';
      box.textContent = data.message;
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
