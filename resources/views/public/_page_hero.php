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
    <nav class="pub-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= View::e($app->url('index.php')) ?>"><?= $isHi ? 'मुख्य पृष्ठ' : 'Home' ?></a>
      <?php if ($sectionLabel !== ''): ?>
        <span aria-hidden="true">/</span>
        <?php if ($sectionUrl !== ''): ?>
          <a href="<?= View::e($app->url($sectionUrl)) ?>"><?= View::e($sectionLabel) ?></a>
        <?php else: ?>
          <span><?= View::e($sectionLabel) ?></span>
        <?php endif; ?>
      <?php endif; ?>
      <span aria-hidden="true">/</span>
      <span class="text-white" aria-current="page"><?= View::e($title) ?></span>
    </nav>
    <h1 class="pub-h2 text-white mb-2" style="font-size: clamp(1.9rem, 3.2vw, 2.7rem);"><?= View::e($title) ?></h1>
    <?php if ($subtitle !== ''): ?>
      <p class="text-light opacity-75 mb-0" style="max-width: 720px; font-size: 1.02rem; line-height: 1.65;"><?= View::e($subtitle) ?></p>
    <?php endif; ?>
  </div>
</section>
