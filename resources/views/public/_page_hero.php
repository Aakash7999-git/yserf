<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$eyebrow = $eyebrow ?? '';
$title = $title ?? '';
$subtitle = $subtitle ?? '';
$sectionLabel = $sectionLabel ?? '';
$sectionUrl = $sectionUrl ?? '';
$bgImage = $bgImage ?? '';
$bgPos = $bgPos ?? 'center 40%';
?>
<section class="pub-page-hero">
  <?php if ($bgImage !== ''): ?>
    <img src="<?= View::e($app->url($bgImage)) ?>"
         alt="<?= View::e($title) ?>"
         class="pub-page-hero-bg"
         style="object-position: <?= View::e($bgPos) ?>;"
         loading="eager"
         fetchpriority="high">
  <?php endif; ?>
  <div class="pub-page-hero-scrim" aria-hidden="true"></div>
  <div class="container">
    <div class="pub-page-hero-inner">
      <?php if ($sectionLabel !== '' || $eyebrow !== ''): ?>
        <div class="pub-page-hero-pill mb-2">
          <i class="bi bi-layers-half" style="color: #D98A35;" aria-hidden="true"></i>
          <span><?= View::e($sectionLabel !== '' ? $sectionLabel : $eyebrow) ?></span>
        </div>
      <?php endif; ?>
      <div class="pub-accent-bar mb-2" aria-hidden="true"></div>
      <h1 class="pub-h2 mb-2" style="font-size: clamp(1.7rem, 2.7vw, 2.38rem); color: #252525;"><?= View::e($title) ?></h1>
      <?php if ($subtitle !== ''): ?>
        <p class="pub-page-hero-sub mb-0"><?= View::e($subtitle) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
