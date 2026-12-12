<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => '80 Trust Deed Wings &bull; 5 Core Pillars',
    'title' => $isHi ? 'संस्थान, मीडिया, अध्याय 54 एवं सांस्कृतिक विरासत' : 'Institutions, Chapter 54 Labs, Media & Cultural Heritage',
    'subtitle' => 'Authorised foundation establishments across Media, Research & Innovation, Rural Centres, Honours, and Indian Knowledge Systems.',
    'sectionLabel' => $isHi ? 'शैक्षणिक' : 'Academics',
]);
?>

<section class="py-5">
  <div class="container d-grid gap-5">
    <?php foreach ($institutions as $inst):
      $items = $institutionItems[$inst['pillar']] ?? [];
    ?>
      <div id="<?= View::e($inst['pillar']) ?>" class="pub-card p-4 p-md-5">
        <div class="row g-4 align-items-center mb-4">
          <div class="col-md-4">
            <img src="<?= View::e($app->url($inst['image_path'] ?: 'assets/images/institutions/chapter54-labs.webp')) ?>" alt="<?= View::e($inst['name_en']) ?>" class="img-fluid rounded shadow-sm" loading="lazy">
          </div>
          <div class="col-md-8">
            <div class="pub-kicker"><?= View::e($inst['pillar']) ?> &bull; <?= count($items) ?> Initiatives</div>
            <h2 class="pub-h2 mt-1 mb-2" style="font-size:1.6rem;"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'])) ?></h2>
            <p class="text-muted mb-2"><?= View::e($inst['description_en']) ?></p>
            <div class="small fw-semibold" style="color:var(--pub-green);"><i class="bi bi-geo-alt me-1"></i><?= View::e($inst['location']) ?></div>
          </div>
        </div>
        <div class="row g-2">
          <?php foreach ($items as $idx => $wingName): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="p-2 rounded bg-light border small fw-semibold text-dark d-flex align-items-center gap-2">
                <span class="badge text-warning" style="background:var(--pub-navy);"><?= $idx + 1 ?></span>
                <span><?= View::e($wingName) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
