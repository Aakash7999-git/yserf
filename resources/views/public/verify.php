<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'सार्वजनिक अभिलेख सत्यापन' : 'Public Credential Registry',
    'title' => $isHi ? 'प्रमाणपत्र एवं रसीद क्यूआर सत्यापन' : 'Official Certificate & Receipt Verification',
    'subtitle' => 'Verify any YSERF Student ID, Certificate, Marksheet, FDP/Seminar/Publication Certificate, or 80G Donation Receipt directly against MySQL records.',
    'sectionLabel' => $isHi ? 'शासन' : 'Governance',
]);
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="pub-card p-4 p-md-5">
          <form method="get" action="<?= View::e($app->url('index.php')) ?>" class="row g-2 mb-4">
            <input type="hidden" name="page" value="verify">
            <div class="col-sm-8">
              <label for="verifySerialInput" class="visually-hidden">Serial Number</label>
              <input type="text" id="verifySerialInput" name="serial" value="<?= View::e($verifySerial) ?>" class="form-control form-control-lg text-uppercase font-monospace" placeholder="YSERF-DON-2026-9001" required>
            </div>
            <div class="col-sm-4">
              <button type="submit" class="btn-pub-navy btn-lg w-100">
                <i class="bi bi-search"></i><span>Verify</span>
              </button>
            </div>
          </form>

          <?php if ($verifyResult === false): ?>
            <div class="alert alert-danger border-0">
              <h6 class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i>No Matching Document Found</h6>
              <div class="small">Serial <code><?= View::e($verifySerial) ?></code> was not found in the active YSERF registry.</div>
            </div>
          <?php elseif (is_array($verifyResult)): ?>
            <?php $isValid = ($verifyResult['status'] === 'issued'); ?>
            <div class="p-4 rounded border <?= $isValid ? 'bg-success-subtle border-success' : 'bg-danger-subtle border-danger' ?>">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge <?= $isValid ? 'bg-success' : 'bg-danger' ?> fs-6">
                  <i class="bi <?= $isValid ? 'bi-patch-check-fill' : 'bi-slash-circle-fill' ?> me-1"></i>
                  <?= $isValid ? 'VERIFIED ACTIVE RECORD' : 'REVOKED DOCUMENT' ?>
                </span>
                <span class="font-monospace fw-bold"><?= View::e($verifyResult['serial_number']) ?></span>
              </div>
              <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted">Document Type</dt>
                <dd class="col-sm-8 fw-bold"><?= View::e($verifyResult['document_type']) ?></dd>
                <dt class="col-sm-4 text-muted">Holder Name</dt>
                <dd class="col-sm-8 fw-bold"><?= View::e($verifyResult['holder_name']) ?></dd>
                <dt class="col-sm-4 text-muted">Issued At</dt>
                <dd class="col-sm-8"><?= View::e($verifyResult['issued_at']) ?></dd>
                <?php if (!$isValid && !empty($verifyResult['revoked_reason'])): ?>
                  <dt class="col-sm-4 text-danger">Revocation Reason</dt>
                  <dd class="col-sm-8 text-danger fw-semibold"><?= View::e($verifyResult['revoked_reason']) ?></dd>
                <?php endif; ?>
              </dl>
            </div>
          <?php else: ?>
            <div class="p-4 rounded bg-light border text-muted small">
              Enter a document serial number above or select one of the recently issued registry records on the right to inspect its live verification status.
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="pub-card p-4">
          <h5 class="fw-bold mb-3" style="color:var(--pub-navy);">Recently Issued Registry Serials</h5>
          <div class="d-grid gap-2">
            <?php foreach ($recentDocs as $doc): ?>
              <a href="<?= View::e($app->url('index.php?page=verify&serial=' . urlencode($doc['serial_number']))) ?>" class="p-3 rounded border bg-light text-decoration-none text-dark d-flex justify-content-between align-items-center">
                <div>
                  <div class="font-monospace fw-bold small" style="color:var(--pub-navy);"><?= View::e($doc['serial_number']) ?></div>
                  <div class="small text-muted"><?= View::e($doc['holder_name']) ?> &bull; <?= View::e($doc['document_type']) ?></div>
                </div>
                <span class="badge bg-success-subtle text-success"><?= View::e($doc['status']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
