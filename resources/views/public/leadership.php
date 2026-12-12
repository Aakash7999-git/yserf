<?php

use Yserf\Core\Translator;
use Yserf\Core\View;

$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'न्यासी मंडल एवं नेतृत्व' : 'Trustees & Institutional Leadership' ?></h1>
    <p class="text-light opacity-75 mb-0"><?= $isHi ? 'पारदर्शी प्रशासन एवं न्यास मार्गदर्शन' : 'Board governance, ethical oversight, and foundation stewardship' ?></p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="alert alert-info border-0 shadow-sm small mb-4">
      <i class="bi bi-info-circle-fill me-2"></i>
      Approved trustee photographs and individual statutory biographies are published here only after formal Board approval through the Administration CMS.
    </div>
    <div class="row g-4">
      <?php foreach ($trustees as $tr): ?>
        <div class="col-md-4">
          <div class="yserf-card p-4 h-100 text-center">
            <?php if (!empty($tr['photo_path'])): ?>
              <img src="<?= View::e($tr['photo_path']) ?>" alt="<?= View::e($tr['name_en']) ?>" class="rounded-circle mb-3 object-fit-cover" style="width:96px;height:96px;">
            <?php else: ?>
              <div class="mx-auto mb-3 rounded-circle bg-yserf-navy text-yserf-gold d-flex align-items-center justify-content-center border border-3 border-warning" style="width:88px;height:88px;">
                <i class="bi bi-bank2 fs-2"></i>
              </div>
            <?php endif; ?>
            <h5 class="fw-bold text-yserf-navy mb-1"><?= View::e(Translator::bi($tr['name_en'], $tr['name_hi'])) ?></h5>
            <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-3">
              <?= View::e(Translator::bi($tr['designation_en'], $tr['designation_hi'])) ?>
            </div>
            <p class="small text-muted mb-0"><?= View::e(Translator::bi($tr['bio_en'], $tr['bio_hi'])) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
