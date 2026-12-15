<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => 'Chapter 54 Labs & Open Repository',
    'title' => $isHi ? 'अनुसंधान, प्रकाशन एवं शोध प्रबंध संग्रह' : 'Research & Open Publications',
    'subtitle' => 'Peer-reviewed articles, theses, scientometric studies, and QR-verified Publication Certificates.',
    'sectionLabel' => $isHi ? 'अनुसंधान' : 'Research',
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="row g-4 mb-4 align-items-center">
      <div class="col-md-5">
        <div class="pub-card border-0 shadow-sm">
          <div class="pub-card-media" style="aspect-ratio:4/3;">
            <img src="<?= View::e($app->asset('images/research/research-lab.webp')) ?>" alt="YSERF Research Laboratory" loading="lazy">
          </div>
        </div>
      </div>
      <div class="col-md-7">
        <div class="pub-kicker">Author &amp; Researcher Portal</div>
        <h2 class="pub-h2 mb-3" style="font-size:1.65rem;">Submit Manuscripts &amp; Track Peer Reviews</h2>
        <p class="text-muted mb-4">
          Researchers, faculty, and scholars can log in to the dedicated Researcher Portal to submit journal papers, theses, or project reports, track reviewer feedback, and access issued Publication Certificates.
        </p>
        <a href="<?= View::e($app->url('login.php?portal=researcher')) ?>" class="btn-pub-navy btn-sm">
          <i class="bi bi-journal-arrow-up"></i><span>Researcher Portal Login</span>
        </a>
      </div>
    </div>

    <div class="pub-kicker">Verified Archive</div>
    <h3 class="pub-h2 mb-4" style="font-size:1.55rem;">Published Repository (<?= count($research) ?>)</h3>
    <div class="row g-4">
      <?php foreach ($research as $paper): ?>
        <div class="col-md-6">
          <div class="pub-card p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-primary-subtle text-primary"><?= View::e($paper['category']) ?></span>
              <span class="small font-monospace text-muted"><?= View::e($paper['publication_serial'] ?: $paper['submission_ref']) ?></span>
            </div>
            <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e($paper['title']) ?></h5>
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
