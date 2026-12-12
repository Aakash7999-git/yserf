<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2">80 Trust Deed Wings &bull; 5 Core Pillars</span>
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'संस्थान, मीडिया, अध्याय 54 एवं सांस्कृतिक विरासत' : 'Institutions, Chapter 54 Labs, Media & Cultural Heritage' ?></h1>
    <p class="text-light opacity-75 mb-0">Authorized foundation establishments across Media, Research &amp; Innovation, Rural Centres, Honours, and Indian Knowledge Systems.</p>
  </div>
</section>

<section class="py-5">
  <div class="container d-grid gap-5">
    <?php foreach ($institutions as $inst):
      $items = $institutionItems[$inst['pillar']] ?? [];
    ?>
      <div id="<?= View::e($inst['pillar']) ?>" class="yserf-card p-4 p-md-5">
        <div class="row g-4 align-items-center mb-4">
          <div class="col-md-4">
            <img src="<?= View::e($app->url($inst['image_path'] ?: 'assets/images/institutions/chapter54-labs.webp')) ?>" alt="<?= View::e($inst['name_en']) ?>" class="img-fluid rounded-4 shadow-sm" loading="lazy">
          </div>
          <div class="col-md-8">
            <span class="section-eyebrow text-uppercase"><?= View::e($inst['pillar']) ?> &bull; <?= count($items) ?> Initiatives</span>
            <h2 class="fw-bold text-yserf-navy mt-1 mb-2"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'])) ?></h2>
            <p class="text-muted mb-2"><?= View::e($inst['description_en']) ?></p>
            <div class="small fw-semibold text-yserf-green"><i class="bi bi-geo-alt me-1"></i><?= View::e($inst['location']) ?></div>
          </div>
        </div>
        <div class="row g-2">
          <?php foreach ($items as $idx => $wingName): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="p-2.5 rounded-3 bg-light border small fw-semibold text-dark d-flex align-items-center gap-2">
                <span class="badge bg-yserf-navy text-yserf-gold"><?= $idx + 1 ?></span>
                <span><?= View::e($wingName) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
