<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$trustees = $trustees ?? [];
$langSuffix = $isHi ? '&lang=hi' : '';

$founderRow = null;
$itMediaLead = null;
$boardTrustees = [];
foreach ($trustees as $tr) {
    $desig = strtolower((string) ($tr['designation_en'] ?? ''));
    if ($founderRow === null && str_contains($desig, 'founder')) {
        $founderRow = $tr;
    } elseif ($itMediaLead === null && (str_contains($desig, 'it') || str_contains($desig, 'media'))) {
        $itMediaLead = $tr;
    } else {
        $boardTrustees[] = $tr;
    }
}

View::partial('public/_page_hero', [
    'title' => $isHi ? 'न्यासी मंडल एवं नेतृत्व' : 'Founder, Trustees & Leadership',
    'subtitle' => $isHi ? 'पारदर्शी प्रशासन एवं न्यास मार्गदर्शन' : 'Board governance, ethical oversight, and foundation stewardship',
    'sectionLabel' => $isHi ? 'हमारे बारे में' : 'About Us',
    'sectionUrl' => 'index.php?page=about' . $langSuffix,
]);
?>

<section class="pub-section">
  <div class="container">
    <?php if ($founderRow): ?>
      <div class="mb-5">
        <span class="pub-kicker"><?= $isHi ? 'संस्थापक नेतृत्व' : 'Founder' ?></span>
        <div class="pub-founder-card p-4 p-lg-5 mt-2">
          <div class="row g-4 align-items-center">
            <div class="col-md-5 col-lg-4">
              <div class="pub-founder-portrait-wrap">
                <img src="<?= View::e($app->url($founderRow['photo_path'] ?: 'assets/images/leadership/shubham-sachan.webp')) ?>"
                     alt="<?= View::e($founderRow['name_en']) ?> — <?= View::e($founderRow['designation_en']) ?>"
                     loading="lazy">
              </div>
            </div>
            <div class="col-md-7 col-lg-8">
              <div class="small fw-semibold text-uppercase mb-1" style="color: var(--pub-blue);">
                <?= View::e(Translator::bi($founderRow['designation_en'], $founderRow['designation_hi'])) ?>
              </div>
              <h2 class="pub-h2 mb-3"><?= View::e(Translator::bi($founderRow['name_en'], $founderRow['name_hi'])) ?></h2>
              <p class="pub-lead mb-4"><?= View::e(Translator::bi($founderRow['bio_en'], $founderRow['bio_hi'])) ?></p>
              <a href="<?= View::e($app->url('index.php?page=about#sec-founder' . $langSuffix)) ?>" class="btn-pub-navy">
                <span><?= $isHi ? 'संस्थापक संदेश एवं संपर्क देखें' : 'Read Founder Message & Contact' ?></span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="mb-4 pt-2">
      <span class="pub-kicker"><?= $isHi ? 'न्यासी मंडल' : 'Board of Trustees' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारे न्यासी' : 'Our Trustees' ?></h2>
      <p class="text-muted small mb-0" style="max-width: 680px;">
        Approved trustee photographs and verified institutional roles are published here under YSERF trust governance.
      </p>
    </div>

    <div class="row g-4 mb-5">
      <?php foreach ($boardTrustees as $tr): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <article class="pub-trustee-card">
            <?php if (!empty($tr['photo_path'])): ?>
              <div class="pub-trustee-portrait">
                <img src="<?= View::e($app->url($tr['photo_path'])) ?>"
                     alt="<?= View::e($tr['name_en']) ?> — <?= View::e($tr['designation_en']) ?>"
                     loading="lazy">
              </div>
            <?php endif; ?>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <h3 class="pub-h3 mb-1" style="font-size: 1.08rem;"><?= View::e(Translator::bi($tr['name_en'], $tr['name_hi'])) ?></h3>
              <div class="small fw-semibold mb-2" style="color: var(--pub-blue);">
                <?= View::e(Translator::bi($tr['designation_en'], $tr['designation_hi'])) ?>
              </div>
              <p class="small text-muted mb-0 flex-grow-1"><?= View::e(Translator::bi($tr['bio_en'], $tr['bio_hi'])) ?></p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($itMediaLead): ?>
      <div class="border-top pt-5">
        <span class="pub-kicker"><?= $isHi ? 'तकनीकी एवं मीडिया नेतृत्व' : 'Technology & Media Wing' ?></span>
        <div class="pub-card p-4 mt-2" style="max-width: 640px;">
          <div class="row g-4 align-items-center">
            <div class="col-sm-4">
              <div class="pub-trustee-portrait rounded">
                <img src="<?= View::e($app->url($itMediaLead['photo_path'] ?: 'assets/images/leadership/aakash-pandey.webp')) ?>"
                     alt="<?= View::e($itMediaLead['name_en']) ?> — <?= View::e($itMediaLead['designation_en']) ?>"
                     loading="lazy">
              </div>
            </div>
            <div class="col-sm-8">
              <div class="small fw-semibold mb-1" style="color: var(--pub-blue);">
                <?= View::e(Translator::bi($itMediaLead['designation_en'], $itMediaLead['designation_hi'])) ?>
              </div>
              <h3 class="pub-h3 mb-2" style="font-size: 1.2rem;"><?= View::e(Translator::bi($itMediaLead['name_en'], $itMediaLead['name_hi'])) ?></h3>
              <p class="small text-muted mb-0"><?= View::e(Translator::bi($itMediaLead['bio_en'], $itMediaLead['bio_hi'])) ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
