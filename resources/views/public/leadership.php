<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'title' => $isHi ? 'न्यासी मंडल एवं नेतृत्व' : 'Trustees & Institutional Leadership',
    'subtitle' => $isHi ? 'पारदर्शी प्रशासन एवं न्यास मार्गदर्शन' : 'Board governance, ethical oversight, and foundation stewardship',
    'sectionLabel' => $isHi ? 'हमारे बारे में' : 'About Us',
    'sectionUrl' => 'index.php?page=about' . ($isHi ? '&lang=hi' : ''),
]);
?>

<section class="pub-section">
  <div class="container">
    <p class="text-muted small mb-5" style="max-width: 680px;">
      Approved trustee photographs and individual statutory biographies are published here following formal Board approval.
    </p>
    <div class="row g-4">
      <?php foreach ($trustees as $tr): ?>
        <div class="col-md-4">
          <div class="pub-card p-4 h-100">
            <?php if (!empty($tr['photo_path'])): ?>
              <img src="<?= View::e($app->url($tr['photo_path'])) ?>" alt="<?= View::e($tr['name_en']) ?>" class="rounded mb-3 object-fit-cover" style="width:84px;height:84px;">
            <?php endif; ?>
            <h3 class="pub-h3 mb-1" style="font-size:1.22rem;"><?= View::e(Translator::bi($tr['name_en'], $tr['name_hi'])) ?></h3>
            <div class="small fw-semibold mb-3" style="color:var(--pub-blue);">
              <?= View::e(Translator::bi($tr['designation_en'], $tr['designation_hi'])) ?>
            </div>
            <p class="small text-muted mb-0"><?= View::e(Translator::bi($tr['bio_en'], $tr['bio_hi'])) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
