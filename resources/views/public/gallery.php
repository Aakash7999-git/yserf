<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'समाचार एवं मीडिया' : 'News & Media',
    'title' => $isHi ? 'समाचार, घोषणाएँ एवं कार्यक्रम गैलरी' : 'News, Announcements & Photo Gallery',
    'subtitle' => 'Official foundation updates, press highlights, and lightbox campus gallery.',
    'sectionLabel' => $isHi ? 'सामाजिक प्रभाव' : 'Social Impact',
    'bgImage' => 'assets/images/banners/gallery-banner.webp',
    'bgPos' => 'center 40%',
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="pub-kicker"><?= $isHi ? 'प्रेस एवं घोषणाएँ' : 'Press & Announcements' ?></div>
    <h2 class="pub-h2 mb-4" style="font-size:1.6rem;"><?= $isHi ? 'ताज़ा समाचार' : 'Foundation News & Updates' ?></h2>
    <div class="row g-4 mb-4">
      <?php foreach ($newsPosts as $post): ?>
        <div class="col-md-4">
          <div class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($post['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($post['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between small text-muted mb-2">
                <span class="fw-bold" style="color:var(--pub-green);"><?= View::e($post['category']) ?></span>
                <span><?= View::e($post['published_at']) ?></span>
              </div>
              <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e(Translator::bi($post['title_en'], $post['title_hi'])) ?></h5>
              <p class="small text-muted mb-0"><?= View::e(Translator::bi($post['summary_en'], $post['summary_hi'])) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="pub-kicker"><?= $isHi ? 'दृश्य संग्रह' : 'Visual Archive' ?></div>
    <h2 class="pub-h2 mb-4" style="font-size:1.6rem;"><?= $isHi ? 'चित्र गैलरी (क्लिक करके बड़ा देखें)' : 'Institutional Photo Gallery (Click to Expand)' ?></h2>
    <div class="row g-3">
      <?php foreach ($galleryPosts as $g): ?>
        <div class="col-sm-6 col-md-4">
          <div class="pub-gallery-tile"
               role="button"
               tabindex="0"
               data-gallery-src="<?= View::e($app->url($g['image_path'])) ?>"
               data-gallery-title="<?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?>"
               data-gallery-caption="<?= View::e(Translator::bi($g['summary_en'], $g['summary_hi'])) ?>">
            <img src="<?= View::e($app->url($g['image_path'])) ?>" alt="<?= View::e($g['title_en']) ?>" loading="lazy">
            <div class="pub-gallery-caption">
              <div class="small fw-bold"><?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?></div>
              <div style="font-size:0.75rem;" class="opacity-75"><?= View::e($g['category']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
