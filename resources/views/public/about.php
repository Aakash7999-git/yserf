<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$orgSettings = $orgSettings ?? [];
$pageRecord = $pageRecord ?? null;
$aboutTitle = $pageRecord ? Translator::bi((string) $pageRecord['title_en'], $pageRecord['title_hi']) : ($isHi ? 'YSERF संस्था का परिचय' : 'About YSERF');
$aboutBody = $pageRecord ? Translator::bi((string) $pageRecord['body_en'], $pageRecord['body_hi']) : 'Yuva Shakti Education, Research & Social Welfare Foundation (YSERF) was founded in 2026 to deliver accessible vocational and technical education, foster open academic research, support rural and tribal development, and uphold accountable trust governance.';
$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
$langSuffix = $isHi ? '&lang=hi' : '';

View::partial('public/_page_hero', [
    'title' => $aboutTitle,
    'subtitle' => Translator::bi($orgSettings['org_name_en'] ?? 'Yuva Shakti Education, Research & Social Welfare Foundation', $orgSettings['org_name_hi'] ?? null),
    'sectionLabel' => $isHi ? 'हमारे बारे में' : 'About Us',
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="row g-5 align-items-center mb-5 pb-lg-4">
      <div class="col-lg-6">
        <div class="pub-photo-frame" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->asset('images/about/foundation-library.webp')) ?>" alt="YSERF Foundation Library" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'हमारा उद्देश्य' : 'Institutional Identity' ?></span>
        <h2 class="pub-h2 mb-3"><?= $isHi ? 'शिक्षा, अनुसंधान और जनसेवा का संगम' : 'Integrating education, research, and grassroots welfare' ?></h2>
        <p class="pub-lead mb-4"><?= nl2br(View::e($aboutBody)) ?></p>
        <div class="border-top border-bottom py-3 mb-4 small">
          <div class="fw-semibold text-dark mb-1"><?= $isHi ? 'पंजीकृत कार्यालय:' : 'Registered Office:' ?> <?= View::e($regOffice) ?></div>
          <div class="text-muted">Statutory Registry Status: <?= View::e($statutoryStatus) ?></div>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=vision' . $langSuffix)) ?>" class="btn-pub-navy"><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></a>
          <a href="<?= View::e($app->url('index.php?page=leadership' . $langSuffix)) ?>" class="btn-pub-outline"><?= $isHi ? 'न्यासी मंडल' : 'Trustees & Leadership' ?></a>
        </div>
      </div>
    </div>

    <div class="pub-stats-strip rounded">
      <div class="row g-4 px-3">
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) $stats['departments'] ?></div><div class="pub-stat-label"><?= $isHi ? 'सक्रिय विभाग' : 'Core Departments' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) $stats['courses'] ?></div><div class="pub-stat-label"><?= $isHi ? 'पाठ्यक्रम' : 'Courses & Programs' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= count($institutions ?? []) ?></div><div class="pub-stat-label"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) $stats['projects'] ?></div><div class="pub-stat-label"><?= $isHi ? 'सामुदायिक परियोजनाएँ' : 'Community Projects' ?></div></div></div>
      </div>
    </div>
  </div>
</section>
