<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2">Chapter 54 Labs &amp; Open Repository</span>
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'अनुसंधान, प्रकाशन एवं शोध प्रबंध संग्रह' : 'Research & Open Publications' ?></h1>
    <p class="text-light opacity-75 mb-0">Peer-reviewed articles, theses, scientometric studies, and QR-verified Publication Certificates.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 mb-5 align-items-center">
      <div class="col-md-5">
        <img src="<?= View::e($app->asset('images/research/research-lab.webp')) ?>" alt="YSERF Research Laboratory" class="img-fluid rounded-4 shadow">
      </div>
      <div class="col-md-7">
        <span class="section-eyebrow mb-2">Author &amp; Researcher Portal</span>
        <h3 class="fw-bold text-yserf-navy mb-2">Submit Manuscripts &amp; Track Peer Reviews</h3>
        <p class="text-muted small mb-3">
          Researchers, faculty, and scholars can log in to the dedicated Researcher Portal to submit journal papers, theses, or project reports, track reviewer feedback, and access issued Publication Certificates.
        </p>
        <a href="<?= View::e($app->url('login.php?portal=researcher')) ?>" class="btn btn-yserf-primary btn-sm">
          <i class="bi bi-journal-arrow-up me-1"></i>Researcher Portal Login
        </a>
      </div>
    </div>

    <h4 class="fw-bold text-yserf-navy mb-3">Published Repository (<?= count($research) ?>)</h4>
    <div class="row g-4">
      <?php foreach ($research as $paper): ?>
        <div class="col-md-6">
          <div class="yserf-card p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-primary-subtle text-primary"><?= View::e($paper['category']) ?></span>
              <span class="small font-monospace text-muted"><?= View::e($paper['publication_serial'] ?: $paper['submission_ref']) ?></span>
            </div>
            <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e($paper['title']) ?></h5>
            <p class="small text-muted flex-grow-1"><?= View::e($paper['abstract']) ?></p>
            <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
              <span class="fw-semibold text-dark"><?= View::e($paper['authors']) ?></span>
              <?php if (!empty($paper['publication_serial'])): ?>
                <a href="<?= View::e($app->url('index.php?page=verify&serial=' . urlencode($paper['publication_serial']))) ?>" class="btn btn-sm btn-outline-success">
                  <i class="bi bi-qr-code me-1"></i>Verify Cert
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
