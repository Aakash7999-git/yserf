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
?>
<section class="pub-page-hero">
  <div class="container">
    <?php if ($sectionLabel !== ''): ?>
      <div class="pub-kicker-light mb-1"><?= View::e($sectionLabel) ?></div>
    <?php endif; ?>
    <h1 class="pub-h2 text-white mb-1" style="font-size: clamp(1.7rem, 2.7vw, 2.35rem);"><?= View::e($title) ?></h1>
    <?php if ($subtitle !== ''): ?>
      <p class="text-light opacity-75 mb-0" style="max-width: 720px; font-size: 0.96rem; line-height: 1.55;"><?= View::e($subtitle) ?></p>
    <?php endif; ?>
  </div>
</section>
