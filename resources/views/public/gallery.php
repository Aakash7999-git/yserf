<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'समाचार, घोषणाएँ एवं कार्यक्रम गैलरी' : 'News, Announcements & Photo Gallery' ?></h1>
    <p class="text-light opacity-75 mb-0">Official foundation updates, press highlights, and lightbox campus gallery.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h3 class="fw-bold text-yserf-navy mb-3"><?= $isHi ? 'ताज़ा समाचार' : 'Foundation News & Updates' ?></h3>
    <div class="row g-4 mb-5">
      <?php foreach ($newsPosts as $post): ?>
        <div class="col-md-4">
          <div class="yserf-card h-100">
            <div class="yserf-card-img-wrap">
              <img src="<?= View::e($app->url($post['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($post['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4">
              <div class="d-flex justify-content-between small text-muted mb-2">
                <span class="fw-bold text-yserf-green"><?= View::e($post['category']) ?></span>
                <span><?= View::e($post['published_at']) ?></span>
              </div>
              <h5 class="fw-bold text-yserf-navy"><?= View::e(Translator::bi($post['title_en'], $post['title_hi'])) ?></h5>
              <p class="small text-muted mb-0"><?= View::e(Translator::bi($post['summary_en'], $post['summary_hi'])) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <h3 class="fw-bold text-yserf-navy mb-3"><?= $isHi ? 'चित्र गैलरी (क्लिक करके बड़ा देखें)' : 'Institutional Photo Gallery (Click to Expand)' ?></h3>
    <div class="row g-3">
      <?php foreach ($galleryPosts as $g): ?>
        <div class="col-sm-6 col-md-4">
          <div class="gallery-tile"
               role="button"
               tabindex="0"
               data-gallery-src="<?= View::e($app->url($g['image_path'])) ?>"
               data-gallery-title="<?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?>"
               data-gallery-caption="<?= View::e(Translator::bi($g['summary_en'], $g['summary_hi'])) ?>">
            <img src="<?= View::e($app->url($g['image_path'])) ?>" alt="<?= View::e($g['title_en']) ?>" loading="lazy">
            <div class="gallery-tile-caption">
              <div class="small fw-bold"><?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?></div>
              <div style="font-size:0.75rem;" class="opacity-75"><?= View::e($g['category']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
