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
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2"><?= View::e($orgSettings['estd_year'] ?? 'ESTD. 2026') ?></span>
    <h1 class="fw-extrabold mb-2"><?= View::e($aboutTitle) ?></h1>
    <p class="lead text-light opacity-75 mb-0"><?= View::e(Translator::bi($orgSettings['org_name_en'] ?? 'Yuva Shakti Education, Research & Social Welfare Foundation', $orgSettings['org_name_hi'] ?? null)) ?></p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 align-items-center mb-5">
      <div class="col-lg-5">
        <img src="<?= View::e($app->asset('images/about/foundation-library.webp')) ?>" alt="YSERF Foundation Library" class="img-fluid rounded-4 shadow">
      </div>
      <div class="col-lg-7">
        <span class="section-eyebrow mb-2"><?= $isHi ? 'हमारा उद्देश्य' : 'Institutional Identity' ?></span>
        <h2 class="fw-bold text-yserf-navy mb-3"><?= $isHi ? 'शिक्षा, अनुसंधान और जनसेवा का संगम' : 'Integrating Education, Research & Grassroots Welfare' ?></h2>
        <p class="text-muted"><?= nl2br(View::e($aboutBody)) ?></p>
        <div class="p-4 rounded-4 bg-white border shadow-sm">
          <h6 class="fw-bold text-yserf-navy mb-2"><i class="bi bi-geo-alt-fill text-yserf-saffron me-1"></i><?= $isHi ? 'पंजीकृत कार्यालय एवं केंद्र' : 'Registered Office & Operations' ?></h6>
          <p class="small text-muted mb-2"><?= View::e($regOffice) ?></p>
          <div class="small"><strong>Statutory Registry Status:</strong> <span class="badge bg-secondary-subtle text-dark"><?= View::e($statutoryStatus) ?></span></div>
        </div>
      </div>
    </div>

    <div class="row g-4 text-center">
      <div class="col-md-3"><div class="p-4 bg-white rounded-4 border shadow-sm"><div class="fs-2 fw-extrabold text-yserf-navy"><?= (int) $stats['departments'] ?></div><div class="small text-muted"><?= $isHi ? 'विभाग' : 'Core Departments' ?></div></div></div>
      <div class="col-md-3"><div class="p-4 bg-white rounded-4 border shadow-sm"><div class="fs-2 fw-extrabold text-yserf-green"><?= (int) $stats['courses'] ?></div><div class="small text-muted"><?= $isHi ? 'पाठ्यक्रम' : 'Courses & Programs' ?></div></div></div>
      <div class="col-md-3"><div class="p-4 bg-white rounded-4 border shadow-sm"><div class="fs-2 fw-extrabold text-yserf-saffron">80</div><div class="small text-muted"><?= $isHi ? 'संस्थागत प्रकोष्ठ' : 'Institutional Wings' ?></div></div></div>
      <div class="col-md-3"><div class="p-4 bg-white rounded-4 border shadow-sm"><div class="fs-2 fw-extrabold text-yserf-gold">14</div><div class="small text-muted"><?= $isHi ? 'भूमिका-आधारित पोर्टल' : 'Role-Based Portals' ?></div></div></div>
    </div>
  </div>
</section>
