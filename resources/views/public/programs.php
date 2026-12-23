<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Services\PricingService;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$courses = $courses ?? [];
$programs = $programs ?? [];
$promotions = $promotions ?? [];
$events = $events ?? [];
$awardCategories = $awardCategories ?? [];
$awardees = $awardees ?? [];
$ngoProjects = $ngoProjects ?? [];

$preselectedCourseId = $preselectedCourseId ?? 0;
$preselectedProgramId = $preselectedProgramId ?? 0;
$preselectedOption = $preselectedOption ?? '';

$initialMode = ($preselectedProgramId > 0 || $preselectedOption === 'program_bundle') ? 'program' : 'course';
$initialCourseId = $preselectedCourseId > 0 ? $preselectedCourseId : (!empty($courses) ? (int) $courses[0]['id'] : 0);
$initialProgramId = $preselectedProgramId > 0 ? $preselectedProgramId : (!empty($programs) ? (int) $programs[0]['id'] : 0);
$initialCourseOption = ($preselectedOption === 'course_with_cert') ? 'course_with_cert' : 'course_only';

$catStyles = [
    'Computer & IT Courses'                  => ['color' => '#1D4E89', 'bg' => '#EAF3FC', 'icon' => 'bi-pc-display',       'pillar' => $isHi ? 'शिक्षा एवं डिजिटल साक्षरता' : 'Education & Digital Literacy',    'summary' => $isHi ? 'बुनियादी कंप्यूटर, एमएस ऑफ़िस, जीएसटी लेखांकन और डिजिटल उत्पादकता प्रशिक्षण।' : 'Foundational computing, office suites, GST accounting, and digital productivity tracks.'],
    'Programming & Technology'               => ['color' => '#0F6A62', 'bg' => '#E5F3F0', 'icon' => 'bi-code-slash',       'pillar' => $isHi ? 'तकनीकी एवं सॉफ्टवेयर नवाचार' : 'Technology & Engineering Labs',    'summary' => $isHi ? 'संरचित सॉफ़्टवेयर इंजीनियरिंग, वेब तकनीक, डेटा साइंस, एआई एवं साइबर सुरक्षा लैब्स।' : 'Structured software engineering, web technologies, data science, AI, and security labs.'],
    'Digital Skills & Graphic Design'        => ['color' => '#53359B', 'bg' => '#F0ECFA', 'icon' => 'bi-palette2',         'pillar' => $isHi ? 'मीडिया एवं रचनात्मक कौशल' : 'Creative & Digital Outreach',      'summary' => $isHi ? 'ग्राफ़िक डिज़ाइन, डीटीपी, वीडियो संपादन, वेबसाइट डिज़ाइन और डिजिटल संचार उपकरण।' : 'Visual communication, DTP, multimedia editing, UI web design, and digital outreach tools.'],
    'Education & Teaching Courses'           => ['color' => '#1D4E89', 'bg' => '#EAF3FC', 'icon' => 'bi-mortarboard',      'pillar' => $isHi ? 'शैक्षणिक एवं संकाय विकास' : 'Education & Academic Development', 'summary' => $isHi ? 'कक्षा शिक्षण पद्धति, द्विभाषी संवाद, प्राथमिक गणित-विज्ञान और एड-टेक दक्षता।' : 'Classroom pedagogy, bilingual communication, foundational STEM, and ed-tech readiness.'],
    'Professional & Office Management'       => ['color' => '#53359B', 'bg' => '#F0ECFA', 'icon' => 'bi-briefcase',        'pillar' => $isHi ? 'व्यावसायिक एवं प्रशासनिक दक्षता' : 'Career & Institutional Governance', 'summary' => $isHi ? 'संस्थागत प्रशासन, कंप्यूटरीकृत लेखांकन, मानव संसाधन समन्वय और कार्यालय संचालन।' : 'Institutional administration, computerized accounting, HR coordination, and office operations.'],
    'Research & Academic Programs'           => ['color' => '#0F6A62', 'bg' => '#E5F3F0', 'icon' => 'bi-journal-richtext', 'pillar' => $isHi ? 'शोध, प्रकाशन एवं नवाचार' : 'Research & Innovation',            'summary' => $isHi ? 'अनुसंधान पद्धति, शैक्षणिक लेखन, SPSS सांख्यिकीय विश्लेषण, आईपीआर और प्रकाशन नैतिकता।' : 'Research methodology, academic writing, SPSS analytics, IPR, and publication ethics.'],
    'Skill Development & Vocational Courses' => ['color' => '#A85E18', 'bg' => '#FBF3E9', 'icon' => 'bi-tools',            'pillar' => $isHi ? 'कौशल विकास एवं आजीविका' : 'Skill Development & Women Empowerment', 'summary' => $isHi ? 'व्यावहारिक व्यवसायिक प्रशिक्षण — सिलाई, इलेक्ट्रॉनिक्स मरम्मत, हस्तशिल्प एवं स्वरोज़गार।' : 'Hands-on vocational trades, tailoring, electronics servicing, handicrafts, and self-employment.'],
    'Social Welfare & Community Development' => ['color' => '#1F5B27', 'bg' => '#EAF3E8', 'icon' => 'bi-heart-pulse',      'pillar' => $isHi ? 'समाज कल्याण एवं ग्रामीण स्वास्थ्य' : 'Community Welfare, Health & Environment', 'summary' => $isHi ? 'सामुदायिक नेतृत्व, एसएचजी संगठन, वित्तीय साक्षरता, जन-स्वास्थ्य और एनजीओ प्रबंधन।' : 'Community leadership, SHG mobilization, financial literacy, public hygiene, and NGO administration.'],
];

$categories = [];
$catCounts = [];
$catExamples = [];
$freeCourseCount = 0;
foreach ($courses as $c) {
    $en = (string) $c['category_en'];
    $categories[$en] = (string) ($c['category_hi'] ?: $en);
    $catCounts[$en] = ($catCounts[$en] ?? 0) + 1;
    if (!isset($catExamples[$en])) {
        $catExamples[$en] = [];
    }
    if (count($catExamples[$en]) < 3) {
        $catExamples[$en][] = Translator::bi((string) $c['title_en'], $c['title_hi'] ?? null);
    }
    if (!empty($c['pricing']['is_free'])) {
        $freeCourseCount++;
    }
}
$maxCatCount = !empty($catCounts) ? max($catCounts) : 1;

View::partial('public/_page_hero', [
    'eyebrow' => $isHi
        ? count($programs) . ' कार्यक्रम &bull; ' . count($courses) . ' पाठ्यक्रम &bull; एफडीपी, प्रवेश एवं फ़ेलोशिप'
        : count($programs) . ' Programs &bull; ' . count($courses) . ' Courses &bull; FDPs, Admissions &amp; Fellowships',
    'title' => $isHi ? 'एकीकृत कार्यक्रम, पाठ्यक्रम, प्रवेश एवं सम्मान' : 'Institutional Programs, Courses, Admissions & Fellowships',
    'subtitle' => $isHi
        ? 'युवा शक्ति फाउंडेशन के सभी करियर कार्यक्रम, 73 पाठ्यक्रम, ऑनलाइन शुल्क व प्रवेश प्रक्रिया, संकाय विकास आयोजन (FDP) और न्यास पुरस्कार एक ही सुव्यवस्थित पृष्ठ पर।'
        : 'Explore every YSERF multi-course pathway, ' . count($courses) . ' individually priced courses across 8 categories, live admission fee checkout, academic workshops & FDPs, and Trust Deed fellowships in one unified destination.',
    'sectionLabel' => $isHi ? 'कार्यक्रम केंद्र' : 'Programs Hub',
    'bgImage' => 'assets/images/banners/courses-banner.webp',
    'bgPos' => 'center 50%',
]);
?>

<!-- Sticky Single-Page Anchor Navigation (Offsets prevent header overlap) -->
<nav class="pub-programs-subnav py-2 no-print" id="pubProgramsSubnav" aria-label="Programs Sections Navigation">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between gap-2">
      <div class="pub-anchor-strip">
        <a href="#sec-programs-intro" class="pub-anchor-pill active" data-prog-nav="sec-programs-intro">
          <i class="bi bi-compass me-1" aria-hidden="true"></i><?= $isHi ? 'परिचय' : 'Overview' ?>
        </a>
        <a href="#sec-programs-bundles" class="pub-anchor-pill" data-prog-nav="sec-programs-bundles">
          <i class="bi bi-layers me-1" aria-hidden="true"></i><?= $isHi ? 'कार्यक्रम (' . count($programs) . ')' : 'Programs (' . count($programs) . ')' ?>
        </a>
        <a href="#sec-program-categories" class="pub-anchor-pill" data-prog-nav="sec-program-categories">
          <i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i><?= $isHi ? 'श्रेणियाँ (' . count($categories) . ')' : 'Categories (' . count($categories) . ')' ?>
        </a>
        <a href="#sec-course-catalog" class="pub-anchor-pill" data-prog-nav="sec-course-catalog">
          <i class="bi bi-book me-1" aria-hidden="true"></i><?= $isHi ? 'पाठ्यक्रम (' . count($courses) . ')' : 'Courses (' . count($courses) . ')' ?>
        </a>
        <a href="#sec-admissions" class="pub-anchor-pill" data-prog-nav="sec-admissions">
          <i class="bi bi-pencil-square me-1" aria-hidden="true"></i><?= $isHi ? 'प्रवेश एवं शुल्क' : 'Admissions' ?>
        </a>
        <a href="#sec-events" class="pub-anchor-pill" data-prog-nav="sec-events">
          <i class="bi bi-calendar-event me-1" aria-hidden="true"></i><?= $isHi ? 'एफडीपी व आयोजन' : 'FDPs & Events' ?>
        </a>
        <a href="#sec-awards" class="pub-anchor-pill" data-prog-nav="sec-awards">
          <i class="bi bi-award me-1" aria-hidden="true"></i><?= $isHi ? 'पुरस्कार एवं सम्मान' : 'Awards & Fellowships' ?>
        </a>
      </div>
      <a href="#sec-admissions" class="btn-pub-navy btn-sm d-none d-lg-inline-flex flex-shrink-0">
        <span><?= $isHi ? 'ऑनलाइन आवेदन' : 'Apply Now' ?></span>
        <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</nav>

<!-- SECTION 1: Programs Introduction + Category Visual Analytics -->
<section class="pub-section border-bottom" id="sec-programs-intro">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <span class="pub-kicker"><?= $isHi ? 'एकीकृत शैक्षणिक एवं सामाजिक कार्यक्रम' : 'Unified Programs & Dynamic Tuition' ?></span>
        <div class="pub-accent-bar mb-2" aria-hidden="true"></div>
        <h2 class="pub-h2 mb-3">
          <?php if ($isHi): ?>
            कौशल, <span class="pub-highlight-blue">अनुसंधान</span> और <span class="pub-highlight-blue">समाज सेवा</span> के लिए एक मंच
          <?php else: ?>
            One Integrated Gateway for <span class="pub-highlight-blue">Education</span>, <span class="pub-highlight-blue">Skills</span> &amp; Recognition
          <?php endif; ?>
        </h2>
        <p class="pub-lead mb-3">
          <?= $isHi
              ? 'हर पाठ्यक्रम और कार्यक्रम का शुल्क उसकी वास्तविक अवधि, अध्ययन घंटे, प्रयोगात्मक प्रशिक्षण स्तर और प्रमाणपत्र मूल्यांकन पर आधारित है — बिना किसी छिपे शुल्क के।'
              : 'Every course is priced individually by study hours, skill level, and hands-on lab requirements, alongside multi-course bundles, transparent admissions, academic FDPs, and Trust Deed fellowships.' ?>
        </p>

        <div class="row g-2 mb-3">
          <div class="col-6 col-sm-3 col-lg-6 col-xl-3">
            <div class="p-2 rounded border text-center h-100" style="background: #FBF3E9; border-color: #EBD1B0 !important;">
              <div class="fw-bolder fs-5 lh-1 mb-1" style="color: #252525;"><?= count($programs) ?></div>
              <div class="small fw-semibold" style="color: #A85E18; font-size: 0.7rem;"><?= $isHi ? 'प्रोग्राम बंडल' : 'Programs' ?></div>
            </div>
          </div>
          <div class="col-6 col-sm-3 col-lg-6 col-xl-3">
            <div class="p-2 rounded border text-center h-100" style="background: #E5F3F0; border-color: #B8E0D8 !important;">
              <div class="fw-bolder fs-5 lh-1 mb-1" style="color: #0F6A62;"><?= count($courses) ?></div>
              <div class="small fw-semibold" style="color: #414141; font-size: 0.7rem;"><?= $isHi ? 'विशिष्ट कोर्स' : 'Courses' ?></div>
            </div>
          </div>
          <div class="col-6 col-sm-3 col-lg-6 col-xl-3">
            <div class="p-2 rounded border text-center h-100" style="background: #EAF3E8; border-color: #C2DEC0 !important;">
              <div class="fw-bolder fs-5 lh-1 mb-1" style="color: #1F5B27;"><?= $freeCourseCount ?></div>
              <div class="small fw-semibold" style="color: #414141; font-size: 0.7rem;"><?= $isHi ? 'निःशुल्क कोर्स' : 'FREE Tracks' ?></div>
            </div>
          </div>
          <div class="col-6 col-sm-3 col-lg-6 col-xl-3">
            <div class="p-2 rounded border text-center h-100" style="background: #EAF3FC; border-color: #C5DCF5 !important;">
              <div class="fw-bolder fs-5 lh-1 mb-1" style="color: #1D4E89;"><?= count($awardCategories) ?></div>
              <div class="small fw-semibold" style="color: #414141; font-size: 0.7rem;"><?= $isHi ? 'पुरस्कार श्रेणियाँ' : 'Awards' ?></div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="#sec-programs-bundles" class="btn-pub-navy btn-sm">
            <span><?= $isHi ? 'कार्यक्रम बंडल देखें' : 'All Program Bundles' ?></span>
            <i class="bi bi-arrow-down" aria-hidden="true"></i>
          </a>
          <a href="#sec-course-catalog" class="btn-pub-outline btn-sm">
            <span><?= $isHi ? 'सभी ' . count($courses) . ' पाठ्यक्रम' : 'Browse ' . count($courses) . ' Courses' ?></span>
          </a>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="pub-analytics-card">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <div class="pub-kicker mb-1" style="font-size: 0.68rem;">
                <?= $isHi ? count($categories) . ' विषय श्रेणियों में ' . count($courses) . ' पाठ्यक्रम' : count($courses) . ' Courses Across ' . count($categories) . ' Domains' ?>
              </div>
              <h3 class="h6 fw-bold mb-0" style="color: #252525;">
                <?= $isHi ? 'फ़िल्टर करने के लिए किसी भी श्रेणी पर क्लिक करें' : 'Click any category bar below to filter the live directory' ?>
              </h3>
            </div>
            <span class="badge rounded-pill" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;">
              <?= count($promotions) ?> <?= $isHi ? 'सक्रिय छात्रवृत्ति / छूट' : 'Active Scholarships & Offers' ?>
            </span>
          </div>

          <div class="row g-2">
            <?php foreach ($categories as $en => $hi):
              $st = $catStyles[$en] ?? ['color' => '#A85E18', 'bg' => '#FBF3E9', 'icon' => 'bi-book'];
              $cnt = $catCounts[$en] ?? 0;
              $barPct = round(($cnt / $maxCatCount) * 100);
            ?>
              <div class="col-sm-6">
                <button type="button" class="pub-course-cat-bar" data-jump-course-cat="<?= View::e($en) ?>">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <span class="small fw-bold d-inline-flex align-items-start gap-1" style="color: #252525; line-height: 1.35;">
                      <i class="bi <?= View::e($st['icon']) ?> mt-1 flex-shrink-0" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                      <span><?= View::e($isHi ? $hi : $en) ?></span>
                    </span>
                    <span class="badge rounded-pill flex-shrink-0" style="background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; font-size: 0.72rem;">
                      <?= $cnt ?>
                    </span>
                  </div>
                  <div class="pub-bar-track" style="height: 5px;">
                    <div class="pub-bar-fill" style="width: <?= $barPct ?>%; background: <?= View::e($st['color']) ?>;"></div>
                  </div>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 2 & 3: All 8 Multi-Course Institutional Programs (Compact Cards + Full Details) -->
<?php if (!empty($programs)): ?>
<section class="pub-section pub-section-tinted border-bottom reveal" id="sec-programs-bundles">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'एकीकृत कार्यक्रम बंडल' : 'Multi-Course Programs & Bundles' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'सभी ' . count($programs) . ' संस्थागत करियर एवं कौशल कार्यक्रम' : 'Complete Institutional Programs & Fee Pathways' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'प्रत्येक कार्यक्रम में शामिल पाठ्यक्रमों के वास्तविक मूल्य के आधार पर बंडल बचत या रियायती शुल्क गणना की जाती है।'
              : 'Combine closely related courses into a structured career track with automatic bundle savings, transparent course breakdowns, and verified QR certification.' ?>
        </p>
      </div>
      <?php if (!empty($promotions)): ?>
        <div class="d-flex flex-wrap gap-1">
          <?php foreach (array_slice($promotions, 0, 3) as $pm): ?>
            <span class="pub-price-disc-pill">
              <i class="bi bi-tag-fill me-1" aria-hidden="true"></i><?= View::e($pm['code']) ?>: <?= View::e(Translator::bi((string) $pm['title_en'], $pm['title_hi'] ?? null)) ?>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="row g-3">
      <?php foreach ($programs as $prog):
        $pp = $prog['pricing'];
        $lvlSlug = strtolower($prog['skill_level'] ?: 'intermediate');
        $imgUrl = $app->url($prog['image_path'] ?: 'assets/images/courses/it-classroom.webp');
        $enrollProgUrl = $app->url('index.php?page=programs&program_id=' . (int) $prog['id'] . '&option=program_bundle' . $langSuffix . '#sec-admissions');
        $titleText = Translator::bi($prog['title_en'], $prog['title_hi']);
        $descText = Translator::bi($prog['description_en'], $prog['description_hi']);
        $deptDisplay = Translator::bi($prog['dept_name_en'] ?: 'YSERF Academic Wing', $prog['dept_name_hi'] ?? null);
        $lvlDisplay = Translator::labelBi($prog['skill_level'] ?: 'Intermediate');
        $durDisplay = Translator::labelBi((string) $prog['duration_label']);
        $eligList = [];
        $modeList = [];
        $primaryCategory = '';
        foreach ($prog['included_courses'] as $inc) {
            $incElig = $isHi ? ($inc['eligibility_hi'] ?? $inc['eligibility']) : ($inc['eligibility'] ?? '');
            $incMode = $isHi ? ($inc['mode_hi'] ?? $inc['mode']) : ($inc['mode'] ?? '');
            if ($incElig !== '' && !in_array($incElig, $eligList, true)) {
                $eligList[] = $incElig;
            }
            if ($incMode !== '' && !in_array($incMode, $modeList, true)) {
                $modeList[] = $incMode;
            }
            if ($primaryCategory === '' && !empty($inc['category_en'])) {
                $primaryCategory = $inc['category_en'];
            }
        }
        $progPayload = [
            'id' => (int) $prog['id'],
            'code' => $prog['code'],
            'title' => $titleText,
            'description' => $descText,
            'dept_name' => $deptDisplay,
            'skill_level' => $lvlDisplay,
            'skill_slug' => $lvlSlug,
            'duration_label' => $durDisplay,
            'img' => $imgUrl,
            'enroll_url' => $enrollProgUrl,
            'primary_category' => $primaryCategory,
            'eligibilities' => $eligList,
            'modes' => $modeList,
            'pricing' => $pp,
            'included_courses' => $prog['included_courses'],
        ];
      ?>
        <div class="col-md-6 col-xl-3 d-flex">
          <article class="pub-program-card w-100 d-flex flex-column"
                   id="program-<?= (int) $prog['id'] ?>"
                   data-program-card
                   data-program-json="<?= View::e((string) json_encode($progPayload, JSON_UNESCAPED_UNICODE)) ?>"
                   style="border-top: 3px solid var(--pub-blue);">
            <div class="pub-course-card-media">
              <img src="<?= View::e($imgUrl) ?>" alt="<?= View::e($titleText) ?>" loading="lazy">
              <span class="pub-course-mode-badge"><?= $pp['course_count'] ?> <?= $isHi ? 'कोर्स' : 'Courses' ?></span>
              <span class="pub-course-code-badge"><?= View::e($prog['code']) ?></span>
            </div>
            <div class="card-body-compact d-flex flex-column flex-grow-1">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="pub-level-pill is-<?= View::e($lvlSlug) ?>">
                  <i class="bi bi-bar-chart-fill" aria-hidden="true"></i><?= View::e($lvlDisplay) ?>
                </span>
                <span class="small fw-semibold text-muted" style="font-size: 0.72rem;"><i class="bi bi-clock me-1" aria-hidden="true"></i><?= View::e($durDisplay) ?></span>
              </div>

              <h3 class="pub-program-card-title mb-1">
                <?= View::e($titleText) ?>
              </h3>
              <p class="pub-program-card-desc mb-2 flex-grow-1">
                <?= View::e($descText) ?>
              </p>

              <!-- Compact Key Highlights Strip (Full module breakdown inside Modal) -->
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-2 py-1 rounded border mb-2" style="background: #FAFAF8; border-color: #EAE2D7 !important; font-size: 0.71rem;">
                <span style="color: #0F6A62; font-weight: 600;">
                  <i class="bi bi-journal-check me-1" aria-hidden="true"></i><?= $pp['course_count'] ?> <?= $isHi ? 'मॉड्यूल' : 'Modules' ?> &bull; <?= (int) $pp['total_hours'] ?><?= $isHi ? ' घंटे' : 'h' ?>
                </span>
                <span class="text-muted"><?= View::e($deptDisplay) ?></span>
              </div>

              <div class="pt-2 border-top">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                  <div>
                    <?php if ($pp['is_free']): ?>
                      <span class="pub-price-free"><i class="bi bi-gift-fill" aria-hidden="true"></i><?= $isHi ? 'निःशुल्क' : 'FREE' ?></span>
                    <?php else: ?>
                      <?php if ($pp['savings_amount'] > 0): ?>
                        <div class="pub-price-old"><?= View::e($pp['display_combined']) ?></div>
                      <?php endif; ?>
                      <div class="fw-bolder fs-6 lh-1" style="color: #252525;"><?= View::e($pp['display_price']) ?></div>
                    <?php endif; ?>
                  </div>
                  <div class="text-sm-end">
                    <?php if ($pp['savings_pct'] > 0 && !$pp['is_free']): ?>
                      <span class="pub-price-disc-pill"><?= $isHi ? (int) $pp['savings_pct'] . '% बचत' : 'Save ' . (int) $pp['savings_pct'] . '%' ?></span>
                    <?php endif; ?>
                    <div class="mt-1">
                      <span class="pub-cert-chip <?= $pp['cert_included'] ? 'is-included' : 'is-optional' ?>" style="font-size: 0.65rem; padding: 0.12rem 0.4rem;">
                        <i class="bi <?= $pp['cert_included'] ? 'bi-patch-check-fill' : 'bi-award' ?>" aria-hidden="true"></i>
                        <?= $pp['cert_included'] ? ($isHi ? 'प्रमाणपत्र शामिल' : 'Cert Included') : (($isHi ? 'प्रमाणपत्र +₹' : 'Cert +₹') . number_format((float) $pp['cert_fee'])) ?>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="d-flex gap-2">
                  <button type="button"
                          class="btn-pub-outline btn-sm flex-grow-1 justify-content-center program-detail-btn"
                          data-open-program-modal="<?= (int) $prog['id'] ?>"
                          aria-label="Explore details of <?= View::e($titleText) ?>">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span><?= $isHi ? 'विवरण देखें' : 'Explore Details' ?></span>
                  </button>
                  <a href="<?= View::e($enrollProgUrl) ?>"
                     class="btn-pub-navy btn-sm flex-shrink-0 justify-content-center"
                     data-select-enroll="program"
                     data-program-id="<?= (int) $prog['id'] ?>">
                    <span><?= $isHi ? 'नामांकन' : 'Enroll' ?></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Interactive Dark Glassmorphic Program Details Modal -->
<div class="modal fade pub-modal-glass" id="programDetailModal" tabindex="-1" aria-labelledby="pmModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span id="pmModalCode" class="badge font-monospace" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;"></span>
          <span id="pmModalDept" class="badge rounded-pill" style="background: #E5F3F0; color: #0F6A62; border: 1px solid #B8E0D8;"></span>
          <span id="pmModalLevel" class="pub-level-pill"></span>
          <span id="pmModalDurationBadge" class="badge rounded-pill" style="background: #EAF3FC; color: #1D4E89; border: 1px solid #BCD8F6;"></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close program details"></button>
      </div>
      <div class="modal-body p-3 p-md-4">
        <div class="row g-4 align-items-start">
          <div class="col-lg-5">
            <div class="rounded overflow-hidden border mb-3" style="aspect-ratio: 16 / 9; background: #FAFAF8; border-color: #EAE2D7 !important;">
              <img id="pmModalImg" src="" alt="Program Overview" class="w-100 h-100" style="object-fit: cover;">
            </div>

            <div class="pub-modal-tile p-3 mb-3">
              <div class="small fw-bold text-uppercase mb-2" style="color: #0F6A62; font-size: 0.7rem; letter-spacing: 0.05em;">
                <i class="bi bi-card-checklist me-1" aria-hidden="true"></i><?= $isHi ? 'प्रमुख विवरण एवं पात्रता' : 'Eligibility, Mode & Structure' ?>
              </div>
              <div class="d-grid gap-2 small" style="color: #414141;">
                <div><strong style="color: #252525;"><?= $isHi ? 'अवधि एवं अध्ययन घंटे:' : 'Duration &amp; Study Hours:' ?></strong> <span id="pmModalDuration"></span></div>
                <div><strong style="color: #252525;"><?= $isHi ? 'पात्रता / लक्षित शिक्षार्थी:' : 'Target Beneficiaries / Eligibility:' ?></strong> <span id="pmModalElig"></span></div>
                <div><strong style="color: #252525;"><?= $isHi ? 'प्रशिक्षण माध्यम:' : 'Training Mode:' ?></strong> <span id="pmModalModes"></span></div>
                <div><strong style="color: #252525;"><?= $isHi ? 'प्रमाणन विवरण:' : 'Certification Credential:' ?></strong> <span id="pmModalCertSummary"></span></div>
              </div>
            </div>

            <div class="pub-modal-tile p-3" style="border-color: #EBD1B0;">
              <div class="small fw-bold text-uppercase mb-2" style="color: #A85E18; font-size: 0.7rem; letter-spacing: 0.05em;">
                <i class="bi bi-receipt me-1" aria-hidden="true"></i><?= $isHi ? 'शुल्क एवं छात्रवृत्ति लाभ' : 'Fee, Bundle Savings & Benefits' ?>
              </div>
              <div id="pmBreakdownRows"></div>
              <div id="pmEligiblePromos" class="mt-2 pt-2 border-top small text-success d-none"></div>
            </div>
          </div>

          <div class="col-lg-7">
            <h3 id="pmModalTitle" class="h4 fw-bold mb-2" style="color: #252525; font-family: var(--pub-font-heading);"></h3>
            <p id="pmModalDesc" class="small mb-3" style="color: #414141; line-height: 1.65; font-size: 0.88rem;"></p>

            <div class="pub-modal-tile p-3 mb-3">
              <div class="small fw-bold text-uppercase mb-2" style="color: #A85E18; font-size: 0.7rem; letter-spacing: 0.05em;">
                <i class="bi bi-bullseye me-1" aria-hidden="true"></i><?= $isHi ? 'उद्देश्य एवं अपेक्षित परिणाम' : 'Objectives, Benefits & Outcomes' ?>
              </div>
              <ul id="pmOutcomesList" class="small mb-0 ps-3 d-grid gap-1" style="color: #414141;"></ul>
            </div>

            <div class="pub-modal-tile p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-uppercase" style="color: #0F6A62; font-size: 0.7rem; letter-spacing: 0.05em;">
                  <i class="bi bi-layers me-1" aria-hidden="true"></i><?= $isHi ? 'शामिल पाठ्यक्रम एवं गतिविधियाँ' : 'Curriculum Modules & Activities' ?>
                </span>
                <span id="pmModulesBadge" class="badge rounded-pill" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;"></span>
              </div>
              <div id="pmModulesList" class="d-grid gap-2"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top d-flex flex-wrap justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-outline btn-sm">
            <i class="bi bi-envelope" aria-hidden="true"></i><span><?= $isHi ? 'प्रवेश सहायता' : 'Admissions Help' ?></span>
          </a>
          <button type="button" id="pmFilterCoursesBtn" class="btn-pub-outline btn-sm">
            <i class="bi bi-book" aria-hidden="true"></i><span><?= $isHi ? 'संबंधित पाठ्यक्रम देखें' : 'Related Courses' ?></span>
          </button>
        </div>
        <a id="pmModalEnrollBtn" href="#sec-admissions" class="btn-pub-navy btn-sm" data-select-enroll="program">
          <span><?= $isHi ? 'इस कार्यक्रम में नामांकन करें' : 'Enroll in Program' ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- SECTION 4: Program Categories & Foundation Domain Mapping -->
<section class="pub-section border-bottom reveal" id="sec-program-categories">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'विषयवार कार्यक्रम श्रेणियाँ' : 'Program Categories & Pathways' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'सभी ' . count($categories) . ' प्रमुख शैक्षणिक एवं सामाजिक श्रेणियाँ' : 'Organized Into ' . count($categories) . ' Authentic Subject Categories' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'कंप्यूटर शिक्षा, कोडिंग, डिजिटल डिज़ाइन, शिक्षण, प्रबंधन, शोध, व्यावसायिक कौशल और सामुदायिक विकास का एकीकृत विवरण।'
              : 'Explore the exact thematic domains connecting YSERF courses, vocational skill labs, academic research, and grassroots welfare.' ?>
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-impact-areas')) ?>" class="pub-link-arrow small">
          <span><?= $isHi ? 'एनजीओ व स्वास्थ्य पहल' : 'NGO & Health Initiatives' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-research')) ?>" class="pub-link-arrow small">
          <span><?= $isHi ? 'अध्याय 54 शोध प्रयोगशालाएँ' : 'Chapter 54 Research Labs' ?></span>
        </a>
      </div>
    </div>

    <div class="row g-3">
      <?php foreach ($categories as $en => $hi):
        $st = $catStyles[$en] ?? ['color' => '#4C8DFF', 'bg' => 'rgba(76,141,255,0.16)', 'icon' => 'bi-book', 'pillar' => 'Education', 'summary' => ''];
        $cnt = $catCounts[$en] ?? 0;
        $examples = $catExamples[$en] ?? [];
      ?>
        <div class="col-md-6 col-xl-3 d-flex">
          <div class="pub-card w-100 p-3 d-flex flex-column" style="border-top: 3px solid <?= View::e($st['color']) ?>;">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <span class="pub-icon-tile" style="width: 38px; height: 38px; background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; border-color: <?= View::e($st['color']) ?>55;">
                <i class="bi <?= View::e($st['icon']) ?> fs-6" aria-hidden="true"></i>
              </span>
              <span class="badge rounded-pill" style="background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; border: 1px solid <?= View::e($st['color']) ?>55;">
                <?= $cnt ?> <?= $isHi ? 'कोर्स' : 'Courses' ?>
              </span>
            </div>
            <div class="small fw-semibold mb-1" style="color: <?= View::e($st['color']) ?>; font-size: 0.7rem; letter-spacing: 0.03em; text-transform: uppercase;">
              <?= View::e($st['pillar']) ?>
            </div>
            <h3 class="h6 fw-bold mb-1" style="color: #252525; font-family: var(--pub-font-heading);">
              <?= View::e($isHi ? $hi : $en) ?>
            </h3>
            <p class="small text-muted mb-2" style="font-size: 0.78rem; line-height: 1.45;">
              <?= View::e($st['summary']) ?>
            </p>
            <?php if (!empty($examples)): ?>
              <div class="small text-muted mb-2" style="font-size: 0.72rem;">
                <strong style="color: #414141;"><?= $isHi ? 'प्रमुख विषय:' : 'Key Tracks:' ?></strong>
                <?= View::e(implode(' • ', $examples)) ?>
              </div>
            <?php endif; ?>
            <div class="mt-auto pt-2 border-top">
              <button type="button" class="pub-link-arrow small bg-transparent border-0 p-0" data-jump-course-cat="<?= View::e($en) ?>">
                <span><?= $isHi ? 'इस श्रेणी के कोर्स देखें' : 'View ' . $cnt . ' Courses in Category' ?></span>
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 5: 4-Stage Learning Process & Complete 73-Course Directory -->
<section class="pub-section pub-section-tinted border-bottom reveal" id="sec-course-catalog">
  <div class="container">
    <!-- Compact 4-Stage Learning & Certification Process -->
    <div class="p-3 rounded border mb-4" style="background: #FFFFFF; border-color: #EAE2D7 !important;">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <span class="pub-kicker"><?= $isHi ? 'शिक्षण एवं प्रमाणन प्रक्रिया' : 'Training Methodology' ?></span>
          <h3 class="h5 fw-bold mb-0" style="color: #252525; font-family: var(--pub-font-heading);"><?= $isHi ? 'प्रवेश से प्रमाणपत्र तक 4-चरणीय शिक्षण प्रक्रिया' : '4-Stage Course Learning & Verification Journey' ?></h3>
        </div>
        <span class="small fw-semibold" style="color: #0F6A62;"><?= $isHi ? 'प्रत्येक श्रेणी में सिद्धांत + अभ्यास' : 'Theory, Guided Practicals & Faculty Evaluation' ?></span>
      </div>

      <div class="d-none d-lg-block mb-1" aria-hidden="true">
        <svg viewBox="0 0 1000 30" width="100%" height="30">
          <defs>
            <marker id="crsFlowArrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto">
              <path d="M 0 1 L 10 5 L 0 9 z" fill="#D98A35"/>
            </marker>
          </defs>
          <circle cx="125" cy="15" r="7" fill="#D98A35"/>
          <line x1="138" y1="15" x2="358" y2="15" stroke="#D98A35" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
          <circle cx="375" cy="15" r="7" fill="#6D4AE3"/>
          <line x1="388" y1="15" x2="608" y2="15" stroke="#6D4AE3" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
          <circle cx="625" cy="15" r="7" fill="#0D9488"/>
          <line x1="638" y1="15" x2="858" y2="15" stroke="#0D9488" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
          <circle cx="875" cy="15" r="7" fill="#2563EB"/>
        </svg>
      </div>

      <div class="row g-2 align-items-stretch">
        <?php
        $journeySteps = [
            ['num' => '01', 'color' => '#D98A35', 'icon' => 'bi-book-half',       'title' => $isHi ? 'मूलभूत सिद्धांत' : 'Core Fundamentals',     'desc' => $isHi ? 'योग्यता के अनुरूप बुनियादी अवधारणाओं और विषय ज्ञान का अध्ययन।' : 'Structured conceptual study aligned with verified course eligibility.'],
            ['num' => '02', 'color' => '#6D4AE3', 'icon' => 'bi-laptop',          'title' => $isHi ? 'व्यावहारिक अभ्यास' : 'Guided Practicals',     'desc' => $isHi ? 'हाइब्रिड एवं कक्षा मोड में संकाय मार्गदर्शन के साथ कौशल अभ्यास।' : 'Applied lab, design, coding, or workshop exercises led by assigned faculty.'],
            ['num' => '03', 'color' => '#0D9488', 'icon' => 'bi-clipboard2-check','title' => $isHi ? 'मूल्यांकन एवं उपस्थिति' : 'Assessment & Review',  'desc' => $isHi ? 'असाइनमेंट, उपस्थिति और संकाय द्वारा प्रदर्शन मूल्यांकन।' : 'Faculty attendance tracking and formal academic assessment evaluation.'],
            ['num' => '04', 'color' => '#2563EB', 'icon' => 'bi-patch-check',     'title' => $isHi ? 'क्यूआर प्रमाणपत्र' : 'YSERF QR Credential',   'desc' => $isHi ? 'सत्यापन योग्य आधिकारिक पूर्णता प्रमाणपत्र और अभिलेख प्रकाशन।' : 'Official YSERF QR Certificate recorded in the public verification registry.'],
        ];
        foreach ($journeySteps as $js): ?>
          <div class="col-sm-6 col-lg-3">
            <div class="pub-process-card" style="border-top-color: <?= $js['color'] ?>;">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <div class="d-flex align-items-center gap-2">
                  <span class="pub-step-pill" style="background: <?= $js['color'] ?>; color: #FFFFFF;"><?= $js['num'] ?></span>
                  <h4 class="h6 fw-bold mb-0" style="color: #252525; font-family: var(--pub-font-heading); font-size: 0.9rem;"><?= View::e($js['title']) ?></h4>
                </div>
                <i class="bi <?= $js['icon'] ?>" style="color: <?= $js['color'] ?>;" aria-hidden="true"></i>
              </div>
              <p class="small text-muted mb-0" style="font-size: 0.76rem;"><?= View::e($js['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Course Catalog Header, Tabs & Filters -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'पूर्ण पाठ्यक्रम सूची' : 'Related Courses & Certifications' ?></span>
        <h2 class="pub-h2 mb-0"><?= $isHi ? 'सभी ' . count($courses) . ' पाठ्यक्रम एवं प्रशिक्षण कार्यक्रम' : 'Browse All ' . count($courses) . ' Individually Priced Courses' ?></h2>
      </div>
      <div class="small fw-semibold" style="color: #A85E18;">
        <?= $isHi ? 'दिखाए गए पाठ्यक्रम:' : 'Showing' ?> <span id="courseVisibleCount"><?= count($courses) ?></span> <?= $isHi ? 'कुल ' . count($courses) . ' में से' : 'of ' . count($courses) . ' courses' ?>
      </div>
    </div>

    <div class="row g-3 align-items-center mb-3">
      <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-2" id="courseCategoryTabs" role="tablist" aria-label="<?= $isHi ? 'पाठ्यक्रम श्रेणियाँ' : 'Course Categories' ?>">
          <button type="button" class="btn-pub-navy btn-sm course-cat-btn" data-cat="ALL"><?= $isHi ? 'सभी' : 'All' ?> (<?= count($courses) ?>)</button>
          <?php foreach ($categories as $en => $hi): ?>
            <button type="button" class="btn btn-sm btn-outline-secondary course-cat-btn" data-cat="<?= View::e($en) ?>">
              <?= View::e($isHi ? $hi : $en) ?> (<?= $catCounts[$en] ?? 0 ?>)
            </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="input-group">
          <span class="input-group-text border-end-0" style="background: #FFFFFF; border-color: #DCD4C8;"><i class="bi bi-search" style="color: #A85E18;"></i></span>
          <input type="search" id="courseSearchInput" class="form-control border-start-0" style="border-color: #DCD4C8;" placeholder="<?= $isHi ? 'Python, Tally, SPSS, सिलाई खोजें...' : 'Search Python, Tally, SPSS, Tailoring...' ?>" aria-label="<?= $isHi ? 'पाठ्यक्रम खोजें' : 'Search courses' ?>">
        </div>
      </div>
    </div>

    <!-- Skill Level & Free Course Filter Bar -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4 pb-2 border-bottom">
      <span class="small fw-bold text-uppercase" style="color: #A85E18; font-size: 0.72rem; letter-spacing: 0.05em;">
        <?= $isHi ? 'स्तर / शुल्क:' : 'Filter by Level:' ?>
      </span>
      <button type="button" class="btn btn-sm btn-primary course-lvl-btn active" data-lvl="ALL"><?= $isHi ? 'सभी स्तर' : 'All Levels' ?></button>
      <button type="button" class="btn btn-sm btn-outline-secondary course-lvl-btn" data-lvl="Beginner"><?= $isHi ? 'प्रारंभिक' : 'Beginner' ?></button>
      <button type="button" class="btn btn-sm btn-outline-secondary course-lvl-btn" data-lvl="Intermediate"><?= $isHi ? 'मध्यम' : 'Intermediate' ?></button>
      <button type="button" class="btn btn-sm btn-outline-secondary course-lvl-btn" data-lvl="Advanced"><?= $isHi ? 'उन्नत' : 'Advanced' ?></button>
      <button type="button" class="btn btn-sm btn-outline-success course-lvl-btn" data-lvl="FREE">
        <i class="bi bi-gift-fill me-1" aria-hidden="true"></i><?= $isHi ? 'निःशुल्क पाठ्यक्रम' : 'FREE Courses' ?> (<?= $freeCourseCount ?>)
      </button>
    </div>

    <!-- Compact 73-Course Grid (Zero clipping, tight clean padding) -->
    <div class="row g-3" id="coursesGrid">
      <?php foreach ($courses as $course):
        $cEn = (string) $course['category_en'];
        $cLabel = $isHi ? ($course['category_hi'] ?: $cEn) : $cEn;
        $st = $catStyles[$cEn] ?? ['color' => '#4C8DFF', 'bg' => 'rgba(76, 141, 255, 0.16)', 'icon' => 'bi-book', 'summary' => ''];
        $imgRel = $course['image_path'] ?: 'assets/images/courses/it-classroom.webp';
        $imgUrl = $app->url($imgRel);
        $faculty = $isHi ? 'वाईएसईआरएफ संकाय (YSERF Faculty)' : ($course['faculty_name'] ?: 'YSERF Faculty');
        $modeEn = $course['mode'] ?: 'Hybrid / Classroom';
        $modeDisplay = Translator::labelBi($modeEn);
        $certEn = $course['certificate_type'] ?: 'YSERF QR Certificate';
        $certDisplay = Translator::labelBi($certEn);
        $pr = $course['pricing'];
        $lvlSlug = strtolower($pr['skill_level']);
        $lvlDisplay = Translator::labelBi($pr['skill_level']);
        $titleDisplay = Translator::bi((string) $course['title_en'], $course['title_hi'] ?? null);
        $durDisplay = Translator::labelBi((string) $course['duration']);
        $eligDisplay = Translator::labelBi((string) ($course['eligibility'] ?? ''));
        $rawDesc = Translator::bi((string) ($course['description_en'] ?? ''), $course['description_hi'] ?? null);
        $overviewText = trim($rawDesc) !== '' ? trim($rawDesc) : (string) $st['summary'];
        $searchBlob = strtolower($course['code'] . ' ' . $course['title_en'] . ' ' . ($course['title_hi'] ?? '') . ' ' . $cEn . ' ' . $cLabel . ' ' . ($course['faculty_name'] ?? '') . ' ' . $overviewText . ' ' . ($course['pricing_notes'] ?? ''));

        $defaultOption = ($pr['certification_mode'] === 'included') ? 'course_with_cert' : 'course_only';
        $applyCourseOnlyUrl = $app->url('index.php?page=programs&course_id=' . (int) $course['id'] . '&option=course_only' . $langSuffix . '#sec-admissions');
        $applyCourseCertUrl = $app->url('index.php?page=programs&course_id=' . (int) $course['id'] . '&option=course_with_cert' . $langSuffix . '#sec-admissions');

        if ($pr['certification_mode'] === 'included') {
            $certStatusText = $isHi ? 'प्रमाणपत्र शामिल' : 'Cert Included (₹0 extra)';
        } elseif ($pr['certification_mode'] === 'paid_optional') {
            $certStatusText = $isHi ? 'प्रमाणपत्र वैकल्पिक (+₹' . number_format($pr['cert_total_fee']) . ')' : 'Optional Cert +₹' . number_format($pr['cert_total_fee']);
        } elseif ($pr['certification_mode'] === 'premium_only') {
            $certStatusText = $isHi ? 'प्रीमियम मूल्यांकन (+₹' . number_format($pr['cert_total_fee']) . ')' : 'Premium Eval +₹' . number_format($pr['cert_total_fee']);
        } else {
            $certStatusText = $isHi ? 'सहभागिता अभिलेख' : 'Participation Record';
        }
      ?>
        <div class="col-md-6 col-lg-4 d-flex course-item"
             data-cat="<?= View::e($cEn) ?>"
             data-level="<?= View::e($pr['skill_level']) ?>"
             data-free="<?= $pr['is_free'] ? '1' : '0' ?>"
             data-search="<?= View::e($searchBlob) ?>">
          <article class="pub-course-card w-100 d-flex flex-column" style="border-top: 3px solid <?= View::e($st['color']) ?>;">
            <div class="pub-course-card-media">
              <img src="<?= View::e($imgUrl) ?>" alt="<?= View::e($titleDisplay) ?>" loading="lazy">
              <span class="pub-course-mode-badge"><?= View::e($modeDisplay) ?></span>
              <span class="pub-course-code-badge"><?= View::e($course['code']) ?></span>
            </div>

            <div class="card-body-compact d-flex flex-column flex-grow-1">
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; font-size: 0.7rem; font-weight: 700;">
                  <i class="bi <?= View::e($st['icon']) ?>" aria-hidden="true"></i>
                  <span><?= View::e($cLabel) ?></span>
                </span>
                <span class="pub-level-pill is-<?= View::e($lvlSlug) ?>"><?= View::e($lvlDisplay) ?></span>
              </div>

              <h3 class="h6 fw-bold mb-1" style="color: #252525; font-family: var(--pub-font-heading);">
                <?= View::e($titleDisplay) ?>
              </h3>

              <p class="small mb-2" style="color: #414141; font-size: 0.78rem; line-height: 1.48;">
                <?= View::e($overviewText) ?>
              </p>

              <div class="d-grid gap-1 mb-2" style="font-size: 0.78rem;">
                <div class="pub-course-meta-row">
                  <i class="bi bi-clock" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'अवधि:' : 'Duration:' ?></strong> <?= View::e($durDisplay) ?> (<?= (int) $pr['duration_hours'] ?> <?= $isHi ? 'घंटे' : 'hrs' ?>)</span>
                </div>
                <div class="pub-course-meta-row">
                  <i class="bi bi-mortarboard" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'पात्रता:' : 'Eligibility:' ?></strong> <?= View::e($eligDisplay) ?></span>
                </div>
                <div class="pub-course-meta-row">
                  <i class="bi bi-patch-check" style="color: #0F6A62;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'प्रमाणन:' : 'Certification:' ?></strong> <?= View::e($certDisplay) ?></span>
                </div>
              </div>

              <div class="mt-auto pt-2 border-top">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-2">
                  <div>
                    <div class="text-muted" style="font-size: 0.66rem; text-transform: uppercase; letter-spacing: 0.05em;">
                      <?= $isHi ? 'नामांकन शुल्क' : 'Course Enrollment' ?>
                    </div>
                    <?php if ($pr['is_free']): ?>
                      <div class="mt-1"><span class="pub-price-free"><i class="bi bi-gift-fill" aria-hidden="true"></i><?= $isHi ? 'निःशुल्क' : 'FREE' ?></span></div>
                    <?php else: ?>
                      <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <span class="fw-bolder fs-6 lh-1" style="color: #252525;"><?= View::e($pr['display_price']) ?></span>
                        <?php if ($pr['discount_pct'] > 0): ?>
                          <span class="pub-price-old"><?= View::e($pr['display_original']) ?></span>
                          <span class="pub-price-disc-pill"><?= (int) $pr['discount_pct'] ?>% <?= $isHi ? 'छूट' : 'OFF' ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="text-sm-end">
                    <span class="pub-cert-chip <?= $pr['certification_mode'] === 'included' ? 'is-included' : 'is-optional' ?>">
                      <i class="bi <?= $pr['certification_mode'] === 'included' ? 'bi-check-circle-fill' : 'bi-award' ?>" aria-hidden="true"></i>
                      <span><?= View::e($certStatusText) ?></span>
                    </span>
                    <?php if ($pr['certification_mode'] === 'paid_optional' && $pr['cert_total_fee'] > 0): ?>
                      <div class="small text-muted mt-1" style="font-size: 0.69rem;">
                        <?= $isHi ? 'पैकेज:' : 'With Cert Pkg:' ?> <strong style="color:#252525;"><?= View::e($pr['display_package']) ?></strong>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                  <button type="button"
                          class="btn-pub-outline btn-sm flex-grow-1 justify-content-center course-detail-btn"
                          data-course-id="<?= (int) $course['id'] ?>"
                          data-course-code="<?= View::e($course['code']) ?>"
                          data-course-title="<?= View::e($titleDisplay) ?>"
                          data-course-cat="<?= View::e($cLabel) ?>"
                          data-course-cat-color="<?= View::e($st['color']) ?>"
                          data-course-cat-bg="<?= View::e($st['bg']) ?>"
                          data-course-img="<?= View::e($imgUrl) ?>"
                          data-course-overview="<?= View::e($overviewText) ?>"
                          data-course-duration="<?= View::e($durDisplay . ' (' . $pr['duration_hours'] . ($isHi ? ' घंटे' : ' hrs') . ')') ?>"
                          data-course-level="<?= View::e($lvlDisplay) ?>"
                          data-course-elig="<?= View::e($eligDisplay) ?>"
                          data-course-mode="<?= View::e($modeDisplay) ?>"
                          data-course-faculty="<?= View::e($faculty) ?>"
                          data-course-cert="<?= View::e($certDisplay) ?>"
                          data-course-notes="<?= View::e($isHi ? '' : (string) ($course['pricing_notes'] ?? '')) ?>"
                          data-pricing-json="<?= View::e((string) json_encode($pr, JSON_UNESCAPED_UNICODE)) ?>"
                          data-apply-only-url="<?= View::e($applyCourseOnlyUrl) ?>"
                          data-apply-cert-url="<?= View::e($applyCourseCertUrl) ?>">
                    <span><?= $isHi ? 'शुल्क एवं विवरण' : 'Price Details' ?></span>
                  </button>
                  <a href="<?= View::e($defaultOption === 'course_with_cert' ? $applyCourseCertUrl : $applyCourseOnlyUrl) ?>"
                     class="btn-pub-navy btn-sm flex-grow-1 justify-content-center"
                     data-select-enroll="course"
                     data-course-id="<?= (int) $course['id'] ?>"
                     data-course-option="<?= View::e($defaultOption) ?>">
                    <span><?= $isHi ? 'नामांकन करें' : 'Enroll Now' ?></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="courseNoResults" class="text-center p-5 rounded border bg-light mt-3 d-none">
      <i class="bi bi-search fs-2 mb-2 d-block" style="color: #A85E18;" aria-hidden="true"></i>
      <div class="fw-bold mb-1" style="color: #252525;"><?= $isHi ? 'कोई मेल खाता पाठ्यक्रम नहीं मिला' : 'No Matching Courses Found' ?></div>
      <div class="small text-muted"><?= $isHi ? 'कृपया अन्य खोज शब्द आज़माएँ या सभी श्रेणियाँ चुनें।' : 'Try clearing the search query or selecting "All" categories above.' ?></div>
    </div>
  </div>
</section>

<!-- Transparent Course & Certification Pricing Details Modal -->
<div class="modal fade pub-modal-glass" id="courseDetailModal" tabindex="-1" aria-labelledby="cdModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span id="cdModalCat" class="badge rounded-pill"></span>
          <span id="cdModalCode" class="badge bg-secondary font-monospace"></span>
          <span id="cdModalLevel" class="pub-level-pill"></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4 align-items-start">
          <div class="col-md-5">
            <div class="rounded overflow-hidden border mb-3" style="aspect-ratio: 16 / 10; background: #FAFAF8;">
              <img id="cdModalImg" src="" alt="Course Preview" class="w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="d-grid gap-2 small">
              <div class="p-2 rounded border bg-light"><strong><?= $isHi ? 'अवधि:' : 'Duration:' ?></strong> <span id="cdModalDuration"></span></div>
              <div class="p-2 rounded border bg-light"><strong><?= $isHi ? 'पात्रता:' : 'Eligibility:' ?></strong> <span id="cdModalElig"></span></div>
              <div class="p-2 rounded border bg-light"><strong><?= $isHi ? 'माध्यम एवं संकाय:' : 'Mode &amp; Faculty:' ?></strong> <span id="cdModalMode"></span> &bull; <span id="cdModalFaculty"></span></div>
            </div>
          </div>

          <div class="col-md-7">
            <h3 id="cdModalTitle" class="h4 fw-bold mb-2" style="color: #252525; font-family: var(--pub-font-heading);"></h3>
            <p id="cdModalOverview" class="small mb-2" style="color: #414141; line-height: 1.6;"></p>
            <p id="cdModalNotes" class="small text-muted mb-3"></p>

            <div class="rounded border p-3 mb-3" style="background: #FAFAF8; border-color: #EBD1B0 !important;">
              <div class="small fw-bold text-uppercase mb-2" style="color: #A85E18; letter-spacing: 0.05em;">
                <i class="bi bi-receipt me-1" aria-hidden="true"></i><?= $isHi ? 'पारदर्शी शुल्क विवरण' : 'Course & Certification Price Breakdown' ?>
              </div>
              <div id="cdBreakdownRows"></div>
              <div id="cdEligiblePromos" class="mt-2 pt-2 border-top small text-success d-none"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top d-flex flex-wrap justify-content-between gap-2">
        <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-outline btn-sm">
          <i class="bi bi-envelope" aria-hidden="true"></i><span><?= $isHi ? 'प्रवेश पूछताछ' : 'Admissions Help' ?></span>
        </a>
        <div class="d-flex flex-wrap gap-2">
          <a id="cdModalApplyBtn" href="#" class="btn-pub-outline btn-sm" data-select-enroll="course" data-course-option="course_only">
            <span id="cdModalApplyLabel"><?= $isHi ? 'कोर्स में नामांकन' : 'Enroll (Course Only)' ?></span>
          </a>
          <a id="cdModalApplyCertBtn" href="#" class="btn-pub-navy btn-sm d-none" data-select-enroll="course" data-course-option="course_with_cert">
            <span id="cdModalApplyCertLabel"><?= $isHi ? 'प्रमाणपत्र पैकेज सहित' : 'Enroll + Certificate Package' ?></span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SECTION 6: Online Admissions & Server-Validated Fee Checkout -->
<section class="pub-section border-bottom reveal" id="sec-admissions">
  <div class="container">
    <div class="mb-3">
      <span class="pub-kicker"><?= $isHi ? 'सत्र 2026–27 ऑनलाइन प्रवेश एवं शुल्क गणना' : 'Session 2026–27 Admissions & Fee Checkout' ?></span>
      <h2 class="pub-h2 mb-1"><?= $isHi ? 'ऑनलाइन प्रवेश एवं शुल्क चयन' : 'Online Course & Program Admissions' ?></h2>
      <p class="small text-muted mb-0">
        <?= $isHi
            ? 'कोर्स या प्रोग्राम चुनें, वैकल्पिक प्रमाणपत्र पैकेज और छात्रवृत्ति कोड लागू करें और पारदर्शी शुल्क विवरण के साथ आवेदन करें।'
            : 'Select an individual course or multi-course program bundle, choose certification options, apply eligible scholarships, and lock your verified fee before payment.' ?>
      </p>
    </div>

    <div class="row g-4 align-items-start">
      <div class="col-lg-7">
        <div class="pub-card p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <h3 class="h5 fw-bold mb-1" style="color:var(--pub-navy); font-family: var(--pub-font-heading);">
                <?= $isHi ? 'प्रवेश आवेदन एवं पैकेज चयन' : 'Admission & Fee Selection Form' ?>
              </h3>
              <p class="small text-muted mb-0">
                <?= $isHi ? 'सभी शुल्क, प्रमाणन प्रभार और छूट YSERF सर्वर द्वारा लाइव सत्यापित किए जाते हैं।' : 'All pricing, certification charges, and discounts are validated live by the YSERF server.' ?>
              </p>
            </div>
          </div>

          <form id="publicAdmissionForm" class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-bold text-uppercase" style="color: #0B7A70; letter-spacing: 0.04em;">
                <?= $isHi ? '1. नामांकन विकल्प चुनें *' : '1. Enrollment Track Type *' ?>
              </label>
              <div class="btn-group w-100" role="group" aria-label="<?= $isHi ? 'नामांकन विकल्प' : 'Enrollment Track Type' ?>">
                <input type="radio" class="btn-check" name="enrollMode" id="modeCourseRadio" value="course" <?= $initialMode === 'course' ? 'checked' : '' ?>>
                <label class="btn btn-outline-primary fw-semibold" for="modeCourseRadio">
                  <i class="bi bi-book me-1" aria-hidden="true"></i><?= $isHi ? 'एकल पाठ्यक्रम' : 'Individual Course' ?> (<?= count($courses) ?>)
                </label>

                <input type="radio" class="btn-check" name="enrollMode" id="modeProgramRadio" value="program" <?= $initialMode === 'program' ? 'checked' : '' ?> <?= empty($programs) ? 'disabled' : '' ?>>
                <label class="btn btn-outline-primary fw-semibold" for="modeProgramRadio">
                  <i class="bi bi-layers me-1" aria-hidden="true"></i><?= $isHi ? 'कार्यक्रम बंडल' : 'Program Bundle' ?> (<?= count($programs) ?>)
                </label>
              </div>
            </div>

            <div class="col-12 <?= $initialMode === 'program' ? 'd-none' : '' ?>" id="admCourseGroup">
              <label for="adm-course" class="form-label small fw-bold"><?= $isHi ? 'पाठ्यक्रम चुनें *' : 'Select Course *' ?></label>
              <select id="adm-course" class="form-select">
                <?php foreach ($courses as $c):
                  $cp = $c['pricing'];
                  $priceTag = $cp['is_free'] ? ($isHi ? 'निःशुल्क' : 'FREE') : PricingService::formatInr((float) $cp['course_only_total']);
                  $cTitleOpt = Translator::bi((string) $c['title_en'], $c['title_hi'] ?? null);
                  $cLvlOpt = Translator::labelBi((string) $cp['skill_level']);
                  $cDurOpt = Translator::labelBi((string) $c['duration']);
                ?>
                  <option value="<?= (int) $c['id'] ?>" <?= (int) $c['id'] === $initialCourseId ? 'selected' : '' ?>>
                    <?= View::e($c['code'] . ' — ' . $cTitleOpt . ' (' . $cLvlOpt . ' • ' . $cDurOpt . ' • ' . $priceTag . ')') ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <div class="mt-3 p-3 rounded border bg-light" id="admCertOptionWrap">
                <div class="small fw-bold mb-2" style="color: #252525;"><?= $isHi ? 'प्रमाणन पैकेज विकल्प' : 'Certification Package Option' ?></div>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <div class="form-check p-2 border rounded bg-white h-100">
                      <input class="form-check-input ms-1 me-2" type="radio" name="admCourseOption" id="optCourseOnly" value="course_only" <?= $initialCourseOption === 'course_only' ? 'checked' : '' ?>>
                      <label class="form-check-label small fw-semibold" for="optCourseOnly">
                        <?= $isHi ? 'केवल पाठ्यक्रम नामांकन' : 'Course Enrollment Only' ?>
                        <div class="text-muted fw-normal" style="font-size: 0.74rem;"><?= $isHi ? 'केवल शिक्षण एवं पंजीकरण शुल्क' : 'Tuition + registration only' ?></div>
                      </label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-check p-2 border rounded bg-white h-100">
                      <input class="form-check-input ms-1 me-2" type="radio" name="admCourseOption" id="optCourseCert" value="course_with_cert" <?= $initialCourseOption === 'course_with_cert' ? 'checked' : '' ?>>
                      <label class="form-check-label small fw-semibold" for="optCourseCert">
                        <?= $isHi ? 'पाठ्यक्रम + YSERF प्रमाणपत्र' : 'Course + YSERF Certification' ?>
                        <div class="text-muted fw-normal" style="font-size: 0.74rem;" id="optCourseCertHint"><?= $isHi ? 'परीक्षा, प्रमाणपत्र जारी एवं प्रैक्टिकल शामिल' : 'Includes Exam, Issuance &amp; Practical' ?></div>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 <?= $initialMode === 'course' ? 'd-none' : '' ?>" id="admProgramGroup">
              <label for="adm-program" class="form-label small fw-bold"><?= $isHi ? 'बहु-पाठ्यक्रम संस्थागत कार्यक्रम चुनें *' : 'Select Multi-Course Institutional Program *' ?></label>
              <select id="adm-program" class="form-select">
                <?php foreach ($programs as $pg):
                  $pp = $pg['pricing'];
                  $pgTitleOpt = Translator::bi((string) $pg['title_en'], $pg['title_hi'] ?? null);
                  $pgDisp = $pp['is_free'] ? ($isHi ? 'निःशुल्क' : 'FREE') : $pp['display_price'];
                ?>
                  <option value="<?= (int) $pg['id'] ?>" <?= (int) $pg['id'] === $initialProgramId ? 'selected' : '' ?>>
                    <?= View::e($pg['code'] . ' — ' . $pgTitleOpt . ' (' . $pp['course_count'] . ($isHi ? ' कोर्स • ' : ' Courses • ') . $pgDisp . ')') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label for="adm-promo" class="form-label small fw-bold"><?= $isHi ? 'छात्रवृत्ति / प्रचार कोड (वैकल्पिक)' : 'Scholarship / Promotional Code (Optional)' ?></label>
              <div class="input-group">
                <input type="text" id="adm-promo" class="form-control text-uppercase" placeholder="<?= $isHi ? 'उदा. MERIT20, SHAKTI25, RESEARCH15' : 'e.g. MERIT20, SHAKTI25, RESEARCH15' ?>">
                <button type="button" id="admApplyPromoBtn" class="btn btn-outline-primary fw-semibold"><?= $isHi ? 'लागू करें' : 'Apply' ?></button>
              </div>
              <div id="adm-promo-status" class="small mt-1"></div>
              <?php if (!empty($promotions)): ?>
                <div class="d-flex flex-wrap gap-1 mt-2">
                  <?php foreach ($promotions as $pm): ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 adm-promo-chip" data-code="<?= View::e($pm['code']) ?>" style="font-size: 0.72rem;">
                      <?= $isHi ? 'लागू करें:' : 'Use' ?> <?= View::e($pm['code']) ?>
                    </button>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="col-12 pt-2 border-top">
              <div class="small fw-bold text-uppercase" style="color: #0B7A70; letter-spacing: 0.04em;"><?= $isHi ? '2. आवेदक का विवरण' : '2. Applicant Particulars' ?></div>
            </div>

            <div class="col-md-6">
              <label for="adm-name" class="form-label small fw-bold"><?= $isHi ? 'आवेदक का पूरा नाम *' : 'Applicant Full Name *' ?></label>
              <input type="text" id="adm-name" class="form-control" required placeholder="<?= $isHi ? 'उदा. अनन्या वर्मा' : 'e.g. Ananya Verma' ?>">
            </div>
            <div class="col-md-6">
              <label for="adm-dob" class="form-label small fw-bold"><?= $isHi ? 'जन्म तिथि *' : 'Date of Birth *' ?></label>
              <input type="date" id="adm-dob" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="adm-guardian" class="form-label small fw-bold"><?= $isHi ? 'पिता / अभिभावक का नाम *' : "Father's / Guardian's Name *" ?></label>
              <input type="text" id="adm-guardian" class="form-control" required placeholder="<?= $isHi ? 'उदा. राजेश्वर वर्मा' : 'e.g. Rajeshwar Verma' ?>">
            </div>
            <div class="col-md-6">
              <label for="adm-mother" class="form-label small fw-bold"><?= $isHi ? 'माता का नाम' : "Mother's Name" ?></label>
              <input type="text" id="adm-mother" class="form-control" placeholder="<?= $isHi ? 'उदा. सुनीता वर्मा' : 'e.g. Sunita Verma' ?>">
            </div>
            <div class="col-md-6">
              <label for="adm-email" class="form-label small fw-bold"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
              <input type="email" id="adm-email" class="form-control" required placeholder="applicant@example.org">
            </div>
            <div class="col-md-6">
              <label for="adm-phone" class="form-label small fw-bold"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
              <input type="tel" id="adm-phone" class="form-control" required placeholder="+91 98390 11223">
            </div>
            <div class="col-12">
              <label for="adm-address" class="form-label small fw-bold"><?= $isHi ? 'आवासीय पता' : 'Residential Address' ?></label>
              <input type="text" id="adm-address" class="form-control" placeholder="<?= $isHi ? 'मकान नं., मोहल्ला/ग्राम, जिला, राज्य, पिन कोड' : 'House No., Locality, District, State, PIN' ?>">
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="adm-consent" required>
                <label class="form-check-label small text-muted" for="adm-consent">
                  <?= $isHi
                      ? 'मैं पुष्टि करता/करती हूँ कि प्रस्तुत सभी विवरण सत्य हैं और संस्थागत गोपनीयता नीति के अंतर्गत प्रवेश एवं शुल्क प्रक्रिया की सहमति देता/देती हूँ।'
                      : 'I confirm that all submitted information is accurate and consent to YSERF processing this admission and fee summary under institutional privacy guidelines.' ?>
                </label>
              </div>
            </div>
            <div class="col-12">
              <div id="adm-feedback" class="alert d-none" role="alert"></div>
              <div id="adm-pay-actions" class="mt-2 d-none">
                <button type="button" id="admRazorpayBtn" class="btn-pub-gold">
                  <i class="bi bi-credit-card-2-front-fill" aria-hidden="true"></i>
                  <span id="admRazorpayBtnText"><?= $isHi ? 'सुरक्षित ऑनलाइन भुगतान पर जाएँ' : 'Proceed to Secure Online Payment' ?></span>
                </button>
              </div>
              <button type="submit" id="admSubmitBtn" class="btn-pub-navy mt-1">
                <i class="bi bi-send-check" aria-hidden="true"></i><span><?= $isHi ? 'प्रवेश आवेदन जमा करें एवं शुल्क लॉक करें' : 'Submit Admission Application &amp; Lock Fee' ?></span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5 d-grid gap-3">
        <div class="pub-card p-4" style="border-top: 4px solid #D98A35;" id="admQuoteCard">
          <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <span class="pub-kicker mb-0"><?= $isHi ? 'लाइव शुल्क विवरण' : 'Live Checkout Breakdown' ?></span>
            <span class="badge rounded-pill" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;" id="quoteOptionBadge"><?= $isHi ? 'कोर्स' : 'Course' ?></span>
          </div>
          <h3 class="h5 fw-bold mb-1" style="color: #252525; font-family: var(--pub-font-heading);" id="quoteItemTitle"><?= $isHi ? 'शुल्क विवरण लोड हो रहा है...' : 'Loading fee breakdown...' ?></h3>
          <div class="small text-muted mb-3" id="quoteItemMeta"></div>

          <div id="quoteRowsContainer" class="mb-3"></div>

          <div id="quoteIncludedCoursesWrap" class="mb-3 p-2 rounded bg-light border d-none">
            <div class="small fw-bold mb-1" style="color: #0F6A62;"><?= $isHi ? 'कार्यक्रम में शामिल पाठ्यक्रम:' : 'Courses Included in Program:' ?></div>
            <ul id="quoteIncludedCoursesList" class="list-unstyled small mb-0 d-grid gap-1"></ul>
          </div>

          <div class="p-3 rounded border d-flex justify-content-between align-items-center" style="background: #FBF3E9; border-color: #EBD1B0 !important;">
            <div>
              <div class="small fw-bold text-uppercase" style="color: #A85E18; font-size: 0.72rem; letter-spacing: 0.04em;"><?= $isHi ? 'कुल देय राशि' : 'Total Payable Amount' ?></div>
              <div class="small text-muted" style="font-size: 0.72rem;"><?= $isHi ? 'सर्वर-सत्यापित कुल शुल्क (INR)' : 'Server-verified INR total' ?></div>
            </div>
            <div class="fs-3 fw-bolder lh-1" style="color: #252525;" id="quoteFinalAmount">₹0</div>
          </div>
        </div>

        <div class="pub-card p-3 p-md-4">
          <h4 class="h6 fw-bold mb-2" style="color:var(--pub-navy);"><i class="bi bi-list-check me-2" style="color:#D98A35;"></i><?= $isHi ? 'प्रवेश से प्रमाणपत्र तक 7-चरणीय प्रक्रिया' : '7-Step Academic &amp; Credential Lifecycle' ?></h4>
          <ol class="small text-muted d-grid gap-1 ps-3 mb-0">
            <?php if ($isHi): ?>
              <li><strong>आवेदन एवं लॉक शुल्क:</strong> शुल्क व छात्रवृत्ति छूट स्थायी रूप से दर्ज होती है।</li>
              <li><strong>समन्वयक सत्यापन:</strong> प्रवेश समन्वयक पात्रता और अभिलेखों की जाँच करते हैं।</li>
              <li><strong>पंजीकरण एवं नामांकन:</strong> विशिष्ट पंजीकरण एवं नामांकन संख्या आवंटित होती है।</li>
              <li><strong>विद्यार्थी पहचान पत्र:</strong> डॉक्यूमेंट स्टूडियो से क्यूआर-सत्यापित आईडी कार्ड जारी होता है।</li>
              <li><strong>उपस्थिति एवं मूल्यांकन:</strong> संकाय द्वारा उपस्थिति और अंक दर्ज किए जाते हैं।</li>
              <li><strong>अंकपत्र प्रकाशन:</strong> सत्यापित अंकपत्र विद्यार्थी पोर्टल पर उपलब्ध होता है।</li>
              <li><strong>पाठ्यक्रम प्रमाणपत्र:</strong> अंतिम क्यूआर-सत्यापित पूर्णता प्रमाणपत्र जारी किया जाता है।</li>
            <?php else: ?>
              <li><strong>Application &amp; Locked Fee:</strong> Fee &amp; scholarship snapshot saved immutably.</li>
              <li><strong>Coordinator Verification:</strong> Admission Coordinator verifies eligibility and records.</li>
              <li><strong>Registration &amp; Enrolment:</strong> Unique Registration &amp; Enrolment numbers assigned.</li>
              <li><strong>Student ID Card:</strong> QR-verified ID card issued in the Document Studio.</li>
              <li><strong>Attendance &amp; Assessments:</strong> Faculty records attendance and marks.</li>
              <li><strong>Marksheet Generation:</strong> Verified marksheet published to Student Portal.</li>
              <li><strong>Course Certificate:</strong> Final QR-verifiable YSERF completion certificate issued.</li>
            <?php endif; ?>
          </ol>
        </div>

        <div class="pub-card p-3 p-md-4" style="background: #FBF3E9; border-color: #EBD1B0; border-top: 3px solid #D98A35;">
          <h4 class="h6 fw-bold mb-1" style="color:#A85E18;"><?= $isHi ? 'पहले से नामांकित हैं?' : 'Already Enrolled?' ?></h4>
          <p class="small text-muted mb-3">
            <?= $isHi
                ? 'अपने आवेदन की स्थिति, उपस्थिति, अंकपत्र और शुल्क रसीदें देखने के लिए विद्यार्थी पोर्टल में लॉगिन करें।'
                : 'Sign in to the Student Portal to check your application status, attendance, marksheets, and fee receipts.' ?>
          </p>
          <a href="<?= View::e($app->url('login.php?portal=student')) ?>" class="btn-pub-navy btn-sm"><?= $isHi ? 'विद्यार्थी पोर्टल लॉगिन' : 'Open Student Portal Login' ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 7: FDPs, Workshops, Seminars, Conferences & Program Activities -->
<section class="pub-section pub-section-tinted border-bottom reveal" id="sec-events">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'कार्यशालाएँ एवं संकाय विकास आयोजन' : 'Academic & Community Gatherings' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'एफडीपी, कार्यशालाएँ, संगोष्ठी एवं सम्मेलन' : 'FDPs, Workshops, Seminars & Conferences' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi ? 'आगामी संकाय विकास कार्यक्रमों (FDP), संगोष्ठियों और कौशल कार्यशालाओं के लिए ऑनलाइन पंजीकरण करें।' : 'Register online for upcoming faculty development programs, symposia, and skill workshops.' ?>
        </p>
      </div>
      <span class="small fw-semibold" style="color: #0F6A62;"><?= count($events) ?> <?= $isHi ? 'सक्रिय कार्यक्रम' : 'Scheduled Events' ?></span>
    </div>

    <div class="row g-4 align-items-start">
      <div class="col-lg-7 d-grid gap-3">
        <?php foreach ($events as $evt): ?>
          <div id="event-<?= (int) $evt['id'] ?>" class="pub-card overflow-hidden">
            <div class="row g-0">
              <div class="col-md-5">
                <img src="<?= View::e($app->url($evt['image_path'] ?: 'assets/images/events/conference-fdp.webp')) ?>" alt="<?= View::e(Translator::bi($evt['title_en'], $evt['title_hi'])) ?>" class="pub-event-card-img" loading="lazy">
              </div>
              <div class="col-md-7 p-3 p-md-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge text-uppercase" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;"><?= View::e(Translator::labelBi((string) $evt['event_type'])) ?></span>
                  <span class="badge bg-success-subtle text-success"><?= (int) $evt['seats_available'] ?> <?= $isHi ? 'सीटें शेष' : 'seats left' ?></span>
                </div>
                <h3 class="h6 fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e(Translator::bi($evt['title_en'], $evt['title_hi'])) ?></h3>
                <?php if (!empty($evt['description_en']) || !empty($evt['description_hi'])): ?>
                  <p class="small text-muted mb-2"><?= View::e(Translator::bi((string) ($evt['description_en'] ?? ''), $evt['description_hi'] ?? null)) ?></p>
                <?php endif; ?>
                <div class="small text-muted d-grid gap-1 mb-2">
                  <div><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= View::e($isHi ? str_replace('Hybrid Mode', 'हाइब्रिड मोड', str_replace('Call for Papers Open', 'शोध पत्र आमंत्रित', str_replace('Abstract Submission Open', 'सारांश प्रस्तुति खुली', (string) $evt['schedule_text']))) : $evt['schedule_text']) ?></div>
                  <div><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= View::e($evt['venue']) ?></div>
                  <div><i class="bi bi-person-badge me-1" aria-hidden="true"></i><?= $isHi ? 'समन्वयक:' : 'Coordinator:' ?> <?= View::e($evt['coordinator_name']) ?></div>
                </div>
                <div class="mt-auto pt-1">
                  <button type="button" class="pub-link-arrow small bg-transparent border-0 p-0" data-pick-event="<?= (int) $evt['id'] ?>">
                    <span><?= $isHi ? 'इस आयोजन के लिए पंजीकरण चुनें' : 'Select This Event to Register' ?></span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="col-lg-5">
        <div class="pub-card p-4">
          <h3 class="h5 fw-bold mb-1" style="color:var(--pub-navy);"><?= $isHi ? 'आयोजन / एफडीपी पंजीकरण' : 'Event / FDP Registration' ?></h3>
          <p class="small text-muted mb-3"><?= $isHi ? 'अपना स्थान सुरक्षित करें और सहभागिता अभिलेख जोड़ें।' : 'Reserve your seat and link your participation record.' ?></p>
          <form id="publicEventRegForm" class="d-grid gap-3">
            <div>
              <label for="evt-select" class="form-label small fw-bold"><?= $isHi ? 'कार्यक्रम चुनें *' : 'Select Program *' ?></label>
              <select id="evt-select" class="form-select" required>
                <?php foreach ($events as $evt): ?>
                  <option value="<?= (int) $evt['id'] ?>"><?= View::e(Translator::labelBi((string) $evt['event_type']) . ': ' . Translator::bi($evt['title_en'], $evt['title_hi'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="evt-name" class="form-label small fw-bold"><?= $isHi ? 'प्रतिभागी का नाम *' : 'Participant Name *' ?></label>
              <input type="text" id="evt-name" class="form-control" required placeholder="<?= $isHi ? 'उदा. डॉ. राघवेन्द्र मिश्रा' : 'e.g. Dr. Raghavendra Mishra' ?>">
            </div>
            <div>
              <label for="evt-email" class="form-label small fw-bold"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
              <input type="email" id="evt-email" class="form-control" required placeholder="participant@example.org">
            </div>
            <div>
              <label for="evt-phone" class="form-label small fw-bold"><?= $isHi ? 'फ़ोन नंबर' : 'Phone Number' ?></label>
              <input type="tel" id="evt-phone" class="form-control" placeholder="+91 98390 12345">
            </div>
            <div>
              <label for="evt-role" class="form-label small fw-bold"><?= $isHi ? 'सहभागिता भूमिका' : 'Participation Role' ?></label>
              <select id="evt-role" class="form-select">
                <option value="Delegate / Participant"><?= $isHi ? 'प्रतिनिधि / प्रतिभागी' : 'Delegate / Participant' ?></option>
                <option value="Paper Presenter"><?= $isHi ? 'शोध पत्र प्रस्तोता' : 'Paper Presenter' ?></option>
                <option value="Faculty Trainee"><?= $isHi ? 'संकाय प्रशिक्षु' : 'Faculty Trainee' ?></option>
              </select>
            </div>
            <div id="evt-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy"><?= $isHi ? 'अभी पंजीकरण करें' : 'Register Now' ?></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 8: Awards, Fellowships & Trust Deed Recognitions -->
<section class="pub-section border-bottom reveal" id="sec-awards">
  <div class="container">
    <div class="mb-3">
      <span class="pub-kicker"><?= count($awardCategories) ?> <?= $isHi ? 'अधिकृत सम्मान श्रेणियाँ' : 'Authorised Categories' ?></span>
      <h2 class="pub-h2 mb-1"><?= $isHi ? 'पुरस्कार, फ़ेलोशिप एवं सम्मान' : 'Awards, Fellowships & Recognitions' ?></h2>
      <p class="small text-muted mb-0">
        <?= $isHi ? 'शिक्षा, अनुसंधान, नवाचार, युवा नेतृत्व और समाज सेवा में उत्कृष्ट योगदान का सम्मान।' : 'Honouring excellence in education, research, innovation, youth leadership, and social service.' ?>
      </p>
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="pub-card p-4">
          <div class="rounded overflow-hidden mb-3 border" style="aspect-ratio: 16 / 9; max-height: 210px;">
            <img src="<?= View::e($app->asset('images/awards/awards-ceremony.webp')) ?>" alt="<?= $isHi ? 'युवा शक्ति सम्मान समारोह' : 'YSERF Awards Ceremony' ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
          </div>
          <h3 class="h5 fw-bold mb-1" style="color:var(--pub-navy);"><?= $isHi ? 'पुरस्कार / फ़ेलोशिप नामांकन जमा करें' : 'Submit Award / Fellowship Nomination' ?></h3>
          <p class="small text-muted mb-3">
            <?= $isHi ? 'प्राप्त नामांकनों का मूल्यांकन निर्णायक समिति द्वारा कर केंद्रीय अभिलेख में दर्ज किया जाता है।' : 'Nominations are evaluated by the Jury Committee and recorded in the central registry.' ?>
          </p>
          <form id="publicAwardForm" class="d-grid gap-3">
            <div>
              <label for="awd-nominee" class="form-label small fw-bold"><?= $isHi ? 'नामित व्यक्ति का नाम *' : 'Nominee Name *' ?></label>
              <input type="text" id="awd-nominee" class="form-control" required placeholder="<?= $isHi ? 'उदा. डॉ. अरविन्द चतुर्वेदी' : 'e.g. Dr. Arvind Chaturvedi' ?>">
            </div>
            <div>
              <label for="awd-email" class="form-label small fw-bold"><?= $isHi ? 'संपर्क ईमेल *' : 'Contact Email *' ?></label>
              <input type="email" id="awd-email" class="form-control" required placeholder="nominee@example.org">
            </div>
            <div>
              <label for="awd-cat" class="form-label small fw-bold"><?= $isHi ? 'पुरस्कार श्रेणी' : 'Award Category' ?> (<?= count($awardCategories) ?>) *</label>
              <select id="awd-cat" class="form-select" required>
                <?php foreach ($awardCategories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= View::e(Translator::labelBi((string) $cat['group_name']) . ' — ' . Translator::bi($cat['title_en'], $cat['title_hi'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="awd-citation" class="form-label small fw-bold"><?= $isHi ? 'प्रशस्ति एवं उपलब्धियाँ *' : 'Citation / Achievements *' ?></label>
              <textarea id="awd-citation" rows="3" class="form-control" required placeholder="<?= $isHi ? 'शिक्षा, अनुसंधान या समाज कल्याण में प्रमुख योगदान का विवरण...' : 'Key contributions in education, research, or social welfare...' ?>"></textarea>
            </div>
            <div id="awd-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy"><?= $isHi ? 'नामांकन जमा करें' : 'Submit Nomination' ?></button>
          </form>
        </div>
      </div>

      <div class="col-lg-7 d-grid gap-4 align-content-start">
        <div class="pub-card p-4">
          <h3 class="h5 fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'हाल के सम्मानित व्यक्तित्व एवं सत्यापित सम्मान' : 'Recent Awardees &amp; Verified Honours' ?></h3>
          <div class="d-grid gap-3">
            <?php foreach ($awardees as $awd): ?>
              <div class="p-3 rounded border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                  <span class="badge mb-1" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;"><?= View::e(Translator::bi($awd['category_en'], $awd['category_hi'])) ?></span>
                  <div class="fw-bold" style="color: #252525;"><?= View::e($awd['nominee_name']) ?></div>
                  <div class="small text-muted"><?= View::e($awd['citation']) ?></div>
                </div>
                <?php if (!empty($awd['certificate_serial'])): ?>
                  <a href="<?= View::e($app->url('index.php?page=impact&serial=' . urlencode($awd['certificate_serial']) . $langSuffix . '#sec-verify')) ?>" class="btn btn-sm btn-outline-success">
                    <?= View::e($awd['certificate_serial']) ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="pub-card p-4">
          <h3 class="h6 fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'सभी ' . count($awardCategories) . ' अधिकृत न्यास पुरस्कार एवं सम्मान श्रेणियाँ' : 'All ' . count($awardCategories) . ' Authorised Trust Deed Award &amp; Honour Categories' ?></h3>
          <div class="row g-2">
            <?php foreach ($awardCategories as $cat): ?>
              <div class="col-sm-6">
                <div class="p-2 rounded bg-light border small fw-semibold">
                  <i class="bi bi-award me-1" style="color: var(--pub-blue);" aria-hidden="true"></i><?= View::e(Translator::bi($cat['title_en'], $cat['title_hi'])) ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 9: Unified Action Callout -->
<section class="pub-section reveal" id="sec-programs-cta">
  <div class="container">
    <div class="pub-cta-band p-4 p-lg-5 text-center">
      <span class="pub-kicker d-inline-block mb-2"><?= $isHi ? 'अगला कदम उठाएँ' : 'Take the Next Step' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'अपना पाठ्यक्रम, कार्यक्रम या सामुदायिक पहल चुनें' : 'Ready to Join a Course, FDP Workshop, or Community Initiative?' ?></h2>
      <p class="text-muted mx-auto mb-4" style="max-width: 66ch;">
        <?= $isHi
            ? 'छात्रवृत्ति एवं सत्यापन योग्य क्यूआर प्रमाणन के साथ नामांकन करें, अथवा समाज कल्याण और शोध गतिविधियों में सहभागी बनें।'
            : 'Enroll directly in any career bundle or skill course with transparent fees, reach our Kanpur Nagar institutional desk, or participate in our social welfare programmes.' ?>
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="#sec-course-catalog" class="btn-pub-navy">
          <i class="bi bi-book" aria-hidden="true"></i><span><?= $isHi ? 'पाठ्यक्रम देखें' : 'Explore Courses' ?></span>
        </a>
        <a href="#sec-admissions" class="btn-pub-gold">
          <i class="bi bi-pencil-square" aria-hidden="true"></i><span><?= $isHi ? 'कार्यक्रम में नामांकन' : 'Enroll in a Program' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-people" aria-hidden="true"></i><span><?= $isHi ? 'पहल में भाग लें' : 'Participate in Initiatives' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-envelope" aria-hidden="true"></i><span><?= $isHi ? 'संपर्क करें' : 'Contact Foundation' ?></span>
        </a>
      </div>
    </div>
  </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Subnav ScrollSpy & Smooth Scrolling
    const navLinks = Array.from(document.querySelectorAll('[data-prog-nav]'));
    const secIds = navLinks.map((a) => a.getAttribute('data-prog-nav')).filter(Boolean);
    const setNavActive = (id) => {
      navLinks.forEach((a) => a.classList.toggle('active', a.getAttribute('data-prog-nav') === id));
    };
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) setNavActive(en.target.id);
      });
    }, { rootMargin: '-145px 0px -55% 0px', threshold: 0.05 });
    secIds.forEach((id) => {
      const el = document.getElementById(id);
      if (el) obs.observe(el);
    });

    // 2. Course Directory Filtering & Price Breakdown Modal
    const IS_HI = <?= json_encode($isHi) ?>;
    const T = (en, hi) => (IS_HI ? hi : en);
    let activeCat = 'ALL';
    let activeLvl = 'ALL';
    let modalCourseContext = { id: 0, onlyUrl: '#', certUrl: '#' };

    const formatInr = (val, freeLabel = false) => {
      const n = Math.max(0, Number(val) || 0);
      if (freeLabel && n <= 0) return T('FREE', 'निःशुल्क');
      return '₹' + Math.round(n).toLocaleString('en-IN');
    };

    const filterCourses = () => {
      const q = (document.getElementById('courseSearchInput')?.value || '').trim().toLowerCase();
      let visible = 0;
      document.querySelectorAll('.course-item').forEach((item) => {
        const catOk = activeCat === 'ALL' || item.getAttribute('data-cat') === activeCat;
        const lvlAttr = item.getAttribute('data-level') || '';
        const freeAttr = item.getAttribute('data-free') === '1';
        let lvlOk = true;
        if (activeLvl === 'FREE') lvlOk = freeAttr;
        else if (activeLvl !== 'ALL') lvlOk = (lvlAttr === activeLvl);
        const searchStr = item.getAttribute('data-search') || '';
        const searchOk = q === '' || searchStr.includes(q);
        const show = catOk && lvlOk && searchOk;
        item.classList.toggle('d-none', !show);
        if (show) visible++;
      });
      const cntEl = document.getElementById('courseVisibleCount');
      const emptyEl = document.getElementById('courseNoResults');
      if (cntEl) cntEl.textContent = String(visible);
      if (emptyEl) emptyEl.classList.toggle('d-none', visible > 0);
    };

    const catButtons = document.querySelectorAll('.course-cat-btn');
    const setActiveCategory = (cat) => {
      activeCat = cat;
      catButtons.forEach((b) => {
        const match = b.getAttribute('data-cat') === cat;
        b.classList.toggle('btn-pub-navy', match);
        b.classList.toggle('btn-outline-secondary', !match);
        b.classList.toggle('btn', !match);
      });
      filterCourses();
    };

    catButtons.forEach((b) => b.addEventListener('click', () => setActiveCategory(b.getAttribute('data-cat') || 'ALL')));

    const lvlButtons = document.querySelectorAll('.course-lvl-btn');
    lvlButtons.forEach((b) => {
      b.addEventListener('click', () => {
        activeLvl = b.getAttribute('data-lvl') || 'ALL';
        lvlButtons.forEach((o) => {
          const isMe = o === b;
          o.classList.toggle('active', isMe);
          if (o.getAttribute('data-lvl') === 'FREE') {
            o.classList.toggle('btn-success', isMe);
            o.classList.toggle('btn-outline-success', !isMe);
          } else {
            o.classList.toggle('btn-primary', isMe);
            o.classList.toggle('btn-outline-secondary', !isMe);
          }
        });
        filterCourses();
      });
    });

    document.getElementById('courseSearchInput')?.addEventListener('input', filterCourses);

    document.querySelectorAll('[data-jump-course-cat]').forEach((bar) => {
      bar.addEventListener('click', () => {
        const cat = bar.getAttribute('data-jump-course-cat') || 'ALL';
        setActiveCategory(cat);
        document.getElementById('sec-course-catalog')?.scrollIntoView({ behavior: 'smooth' });
      });
    });

    const addModalRow = (container, label, value, bold = false, cls = '') => {
      const row = document.createElement('div');
      row.className = 'pub-breakdown-row' + (bold ? ' fw-bold' : '');
      const l = document.createElement('span');
      l.textContent = label;
      const v = document.createElement('span');
      v.textContent = value;
      if (cls) v.className = cls;
      row.append(l, v);
      container.appendChild(row);
    };

    const modalEl = document.getElementById('courseDetailModal');
    const bsModal = (modalEl && window.bootstrap) ? new window.bootstrap.Modal(modalEl) : null;

    // 2B. Interactive Program Details Modal & Card Triggering
    const progModalEl = document.getElementById('programDetailModal');
    const bsProgModal = (progModalEl && window.bootstrap) ? new window.bootstrap.Modal(progModalEl) : null;
    let activeProgramPrimaryCat = '';

    const openProgramModal = (payload) => {
      if (!progModalEl || !payload) return;
      const pr = payload.pricing || {};
      activeProgramPrimaryCat = payload.primary_category || '';

      document.getElementById('pmModalCode').textContent = payload.code || '';
      document.getElementById('pmModalDept').textContent = payload.dept_name || 'YSERF';
      const lvlEl = document.getElementById('pmModalLevel');
      if (lvlEl) {
        lvlEl.textContent = payload.skill_level || T('Intermediate', 'मध्यम');
        lvlEl.className = 'pub-level-pill is-' + String(payload.skill_slug || payload.skill_level || 'intermediate').toLowerCase();
      }
      document.getElementById('pmModalDurationBadge').textContent = (payload.duration_label || '') + ' • ' + (pr.total_hours || 0) + (IS_HI ? ' घंटे' : ' hrs');
      document.getElementById('pmModalTitle').textContent = payload.title || '';
      document.getElementById('pmModalDesc').textContent = payload.description || '';

      const pmImg = document.getElementById('pmModalImg');
      if (pmImg) {
        pmImg.src = payload.img || '';
        pmImg.alt = payload.title || T('Program Overview', 'कार्यक्रम विवरण');
      }

      document.getElementById('pmModalDuration').textContent = IS_HI
        ? `${payload.duration_label || ''} (${pr.total_hours || 0} कुल अध्ययन घंटे, ${pr.course_count || 0} मॉड्यूल)`
        : `${payload.duration_label || ''} (${pr.total_hours || 0} Total Study Hours across ${pr.course_count || 0} modules)`;
      document.getElementById('pmModalElig').textContent = (payload.eligibilities && payload.eligibilities.length)
        ? payload.eligibilities.join(' / ')
        : T('Open to eligible learners under YSERF guidelines', 'YSERF मानदंडों के अंतर्गत पात्र शिक्षार्थियों हेतु खुला');
      document.getElementById('pmModalModes').textContent = (payload.modes && payload.modes.length)
        ? payload.modes.join(' • ')
        : T('Hybrid / Classroom & Practical Labs', 'हाइब्रिड / कक्षा शिक्षण एवं प्रयोगात्मक लैब');
      document.getElementById('pmModalCertSummary').textContent = pr.cert_included
        ? T('Official YSERF QR Verified Certificate Included in Program Fee', 'कार्यक्रम शुल्क में आधिकारिक YSERF क्यूआर सत्यापित प्रमाणपत्र शामिल है')
        : T(`Optional YSERF Verified Certification Package (+${formatInr(pr.cert_fee)})`, `वैकल्पिक YSERF सत्यापित प्रमाणन पैकेज (+${formatInr(pr.cert_fee)})`);

      // Outcomes derived strictly from real program metadata
      const outUl = document.getElementById('pmOutcomesList');
      if (outUl) {
        outUl.textContent = '';
        const outcomes = [
          IS_HI
            ? `${payload.dept_name || 'फाउंडेशन'} के अंतर्गत ${pr.course_count || 0} एकीकृत मॉड्यूल (${pr.total_hours || 0} घंटे सिद्धांत एवं व्यावहारिक अभ्यास) का सुव्यवस्थित अध्ययन।`
            : `Structured mastery across ${pr.course_count || 0} integrated modules (${pr.total_hours || 0} hours of theory & guided practice) in ${payload.dept_name || 'the Foundation'}.`,
          pr.savings_pct > 0 && !pr.is_free
            ? (IS_HI
                ? `एकल पाठ्यक्रम नामांकन की तुलना में ${pr.savings_pct}% बंडल शुल्क बचत (${formatInr(pr.savings_amount)} की सीधी बचत)।`
                : `Bundle tuition savings of ${pr.savings_pct}% (${formatInr(pr.savings_amount)} saved vs. individual enrollment).`)
            : (pr.is_free
                ? T('Zero-fee social impact pathway accessible to rural and community participants.', 'ग्रामीण एवं सामुदायिक प्रतिभागियों हेतु पूर्णतः निःशुल्क सामाजिक प्रभाव कार्यक्रम।')
                : T('Transparent institutional tuition with faculty evaluation.', 'संकाय मूल्यांकन के साथ पारदर्शी संस्थागत शुल्क व्यवस्था।')),
          pr.cert_included
            ? T('Includes verified YSERF QR Certificate & mark records on public registry upon completion.', 'पूर्णता पर सार्वजनिक रजिस्ट्री में सत्यापन योग्य YSERF क्यूआर प्रमाणपत्र एवं अंक अभिलेख शामिल।')
            : T('Includes option to upgrade to QR-verified certification assessment upon module completion.', 'मॉड्यूल पूर्ण होने पर क्यूआर-सत्यापित प्रमाणन मूल्यांकन जोड़ने का विकल्प उपलब्ध।')
        ];
        outcomes.forEach((line) => {
          const li = document.createElement('li');
          li.textContent = line;
          outUl.appendChild(li);
        });
      }

      // Fee breakdown rows
      const bd = document.getElementById('pmBreakdownRows');
      if (bd) {
        bd.textContent = '';
        addModalRow(bd, IS_HI ? `एकल पाठ्यक्रम कुल मूल्य (${pr.course_count || 0})` : `Individual Courses Value (${pr.course_count || 0})`, pr.is_free ? T('FREE', 'निःशुल्क') : formatInr(pr.combined_original));
        if (pr.savings_amount > 0 && !pr.is_free) {
          addModalRow(bd, IS_HI ? `कार्यक्रम बंडल छूट (${pr.savings_pct}%)` : `Program Bundle Discount (${pr.savings_pct}%)`, '-' + formatInr(pr.savings_amount), false, 'text-success fw-semibold');
        }
        addModalRow(bd, T('Program Tuition', 'कार्यक्रम शिक्षण शुल्क'), pr.is_free ? T('FREE', 'निःशुल्क') : formatInr(pr.program_tuition));
        addModalRow(bd, T('Certification Package', 'प्रमाणन पैकेज'), pr.cert_included ? T('Included (₹0 extra)', 'शामिल (₹0 अतिरिक्त)') : formatInr(pr.cert_fee), false, pr.cert_included ? 'text-success' : '');
        addModalRow(bd, T('Total Payable Program Fee', 'कुल देय कार्यक्रम शुल्क'), pr.is_free ? T('FREE', 'निःशुल्क') : formatInr(pr.final_price), true, 'text-dark');
      }

      const pmPromo = document.getElementById('pmEligiblePromos');
      if (pmPromo) {
        const promos = pr.eligible_promos || [];
        if (promos.length > 0 && !pr.is_free) {
          pmPromo.classList.remove('d-none');
          pmPromo.textContent = T('Eligible Scholarships: ', 'पात्र छात्रवृत्ति कोड: ') + promos.map((x) => x.code).join(', ');
        } else {
          pmPromo.classList.add('d-none');
          pmPromo.textContent = '';
        }
      }

      // Included Modules & Activities
      const modCountEl = document.getElementById('pmModulesBadge');
      if (modCountEl) modCountEl.textContent = IS_HI ? `${(payload.included_courses || []).length} शामिल मॉड्यूल` : `${(payload.included_courses || []).length} Included Modules`;
      const modBox = document.getElementById('pmModulesList');
      if (modBox) {
        modBox.textContent = '';
        (payload.included_courses || []).forEach((m, idx) => {
          const item = document.createElement('div');
          item.className = 'p-2 rounded border';
          item.style.background = '#FFFFFF';
          item.style.borderColor = '#EAE2D7';

          const top = document.createElement('div');
          top.className = 'd-flex justify-content-between align-items-start gap-2 mb-1';
          const titleWrap = document.createElement('div');
          titleWrap.className = 'fw-bold small';
          titleWrap.style.color = '#252525';
          const mTitle = IS_HI ? (m.title_hi || m.title_en) : m.title_en;
          titleWrap.textContent = `${idx + 1}. ${m.code} — ${mTitle}`;
          const feeTag = document.createElement('span');
          feeTag.className = 'badge rounded-pill flex-shrink-0';
          feeTag.style.background = m.is_free ? '#EAF3E8' : '#FBF3E9';
          feeTag.style.color = m.is_free ? '#1F5B27' : '#A85E18';
          feeTag.textContent = m.is_free ? T('FREE', 'निःशुल्क') : formatInr(m.course_fee);
          top.append(titleWrap, feeTag);

          const meta = document.createElement('div');
          meta.className = 'small text-muted';
          meta.style.fontSize = '0.73rem';
          const mDur = IS_HI ? (m.duration_hi || m.duration || '') : (m.duration || '');
          const mMode = IS_HI ? (m.mode_hi || m.mode || '') : (m.mode || '');
          const mElig = IS_HI ? (m.eligibility_hi || m.eligibility || '') : (m.eligibility || '');
          meta.textContent = IS_HI
            ? `${mDur} (${m.duration_hours || 0} घंटे) • ${mMode} • पात्रता: ${mElig}`
            : `${mDur} (${m.duration_hours || 0}h) • ${mMode} • Elig: ${mElig}`;

          item.append(top, meta);
          const mDesc = IS_HI ? (m.description_hi || m.description_en) : m.description_en;
          if (mDesc) {
            const desc = document.createElement('div');
            desc.className = 'small mt-1';
            desc.style.color = '#414141';
            desc.style.fontSize = '0.75rem';
            desc.textContent = mDesc;
            item.appendChild(desc);
          }
          modBox.appendChild(item);
        });
      }

      const enrollBtn = document.getElementById('pmModalEnrollBtn');
      if (enrollBtn) {
        enrollBtn.href = payload.enroll_url || '#sec-admissions';
        enrollBtn.setAttribute('data-program-id', String(payload.id || 0));
      }

      bsProgModal?.show();
    };

    document.querySelectorAll('[data-program-card]').forEach((card) => {
      let payload = null;
      try { payload = JSON.parse(card.getAttribute('data-program-json') || '{}'); } catch (_) {}
      const openBtn = card.querySelector('.program-detail-btn');
      if (openBtn) {
        openBtn.addEventListener('click', (ev) => {
          ev.stopPropagation();
          openProgramModal(payload);
        });
      }
      card.addEventListener('click', (ev) => {
        if (ev.target.closest('a, button')) return;
        openProgramModal(payload);
      });
    });

    document.getElementById('pmFilterCoursesBtn')?.addEventListener('click', () => {
      bsProgModal?.hide();
      if (activeProgramPrimaryCat) {
        setActiveCategory(activeProgramPrimaryCat);
      }
      document.getElementById('sec-course-catalog')?.scrollIntoView({ behavior: 'smooth' });
    });
    document.querySelectorAll('.course-detail-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!modalEl) return;
        const d = btn.dataset;
        let pr = {};
        try { pr = JSON.parse(d.pricingJson || '{}'); } catch (_) {}

        modalCourseContext = {
          id: Number(d.courseId || 0),
          onlyUrl: d.applyOnlyUrl || '#sec-admissions',
          certUrl: d.applyCertUrl || '#sec-admissions',
        };

        const catEl = document.getElementById('cdModalCat');
        if (catEl) {
          catEl.textContent = d.courseCat || '';
          catEl.style.backgroundColor = d.courseCatBg || 'rgba(76, 141, 255, 0.16)';
          catEl.style.color = d.courseCatColor || '#4C8DFF';
        }
        document.getElementById('cdModalCode').textContent = d.courseCode || '';
        document.getElementById('cdModalLevel').textContent = d.courseLevel || '';
        document.getElementById('cdModalTitle').textContent = d.courseTitle || '';
        document.getElementById('cdModalOverview').textContent = d.courseOverview || '';
        document.getElementById('cdModalNotes').textContent = d.courseNotes ? ('Focus: ' + d.courseNotes) : '';
        document.getElementById('cdModalDuration').textContent = d.courseDuration || '';
        document.getElementById('cdModalElig').textContent = d.courseElig || '';
        document.getElementById('cdModalMode').textContent = d.courseMode || '';
        document.getElementById('cdModalFaculty').textContent = d.courseFaculty || '';

        const imgEl = document.getElementById('cdModalImg');
        if (imgEl) {
          imgEl.src = d.courseImg || '';
          imgEl.alt = d.courseTitle || 'Course Preview';
        }

        const bdBox = document.getElementById('cdBreakdownRows');
        if (bdBox) {
          bdBox.textContent = '';
          addModalRow(bdBox, T('Course Tuition Fee', 'पाठ्यक्रम शिक्षण शुल्क'), pr.is_free ? T('FREE', 'निःशुल्क') : formatInr(pr.original_tuition), false, pr.is_free ? 'text-success fw-bold' : '');
          if (pr.enrollment_fee > 0) addModalRow(bdBox, T('One-Time Registration Fee', 'एकमुश्त पंजीकरण शुल्क'), formatInr(pr.enrollment_fee));
          if (pr.auto_discount > 0) addModalRow(bdBox, IS_HI ? `सक्रिय छूट (${pr.auto_promo_code})` : `Active Offer (${pr.auto_promo_code})`, '-' + formatInr(pr.auto_discount), false, 'text-success fw-semibold');
          addModalRow(bdBox, T('Course Enrollment Total', 'कुल पाठ्यक्रम नामांकन शुल्क'), pr.is_free ? T('FREE', 'निःशुल्क') : formatInr(pr.course_only_total), true, 'text-primary');

          if (pr.certification_mode === 'included') {
            addModalRow(bdBox, T('YSERF QR Certification', 'YSERF क्यूआर प्रमाणन'), T('Included in Course Fee (₹0 extra)', 'कोर्स शुल्क में शामिल (₹0 अतिरिक्त)'), true, 'text-success');
          } else if (pr.certification_mode === 'paid_optional' || pr.certification_mode === 'premium_only') {
            if (pr.cert_exam_fee > 0) addModalRow(bdBox, T('Certification Examination Fee', 'प्रमाणन परीक्षा शुल्क'), formatInr(pr.cert_exam_fee));
            if (pr.cert_issuance_fee > 0) addModalRow(bdBox, T('Certificate Issuance & Verification', 'प्रमाणपत्र निर्गमन एवं सत्यापन'), formatInr(pr.cert_issuance_fee));
            if (pr.practical_assessment_fee > 0) addModalRow(bdBox, T('Practical Assessment Fee', 'प्रयोगात्मक मूल्यांकन शुल्क'), formatInr(pr.practical_assessment_fee));
            if (pr.package_savings > 0) addModalRow(bdBox, IS_HI ? `पैकेज बंडल बचत (${pr.package_discount_pct}%)` : `Package Bundle Savings (${pr.package_discount_pct}%)`, '-' + formatInr(pr.package_savings), false, 'text-success fw-semibold');
            addModalRow(bdBox, T('Course + Certification Package', 'पाठ्यक्रम + प्रमाणपत्र पैकेज'), formatInr(pr.package_total_fee), true, 'text-dark');
          }
        }

        const promoEl = document.getElementById('cdEligiblePromos');
        if (promoEl) {
          const promos = pr.eligible_promos || [];
          if (promos.length > 0 && !pr.is_free) {
            promoEl.classList.remove('d-none');
            promoEl.textContent = T('Eligible Scholarship Codes at Checkout: ', 'प्रवेश पर पात्र छात्रवृत्ति कोड: ') + promos.map((p) => p.code).join(', ');
          } else {
            promoEl.classList.add('d-none');
            promoEl.textContent = '';
          }
        }

        const applyOnlyBtn = document.getElementById('cdModalApplyBtn');
        const applyOnlyLabel = document.getElementById('cdModalApplyLabel');
        const applyCertBtn = document.getElementById('cdModalApplyCertBtn');
        const applyCertLabel = document.getElementById('cdModalApplyCertLabel');

        if (pr.certification_mode === 'included') {
          if (applyOnlyBtn) {
            applyOnlyBtn.href = modalCourseContext.certUrl;
            applyOnlyBtn.classList.add('d-none');
          }
          if (applyCertBtn) {
            applyCertBtn.classList.remove('d-none');
            applyCertBtn.href = modalCourseContext.certUrl;
            applyCertBtn.setAttribute('data-course-id', String(modalCourseContext.id));
            if (applyCertLabel) applyCertLabel.textContent = pr.is_free ? T('Enroll FREE (Cert Included)', 'निःशुल्क नामांकन (प्रमाणपत्र सहित)') : (IS_HI ? `नामांकन करें (${formatInr(pr.course_only_total)} • प्रमाणपत्र सहित)` : `Enroll Now (${formatInr(pr.course_only_total)} • Cert Included)`);
          }
        } else {
          if (applyOnlyBtn) {
            applyOnlyBtn.classList.remove('d-none');
            applyOnlyBtn.href = modalCourseContext.onlyUrl;
            applyOnlyBtn.setAttribute('data-course-id', String(modalCourseContext.id));
            if (applyOnlyLabel) applyOnlyLabel.textContent = pr.is_free ? T('Enroll FREE (Course Only)', 'निःशुल्क नामांकन (केवल कोर्स)') : (IS_HI ? `केवल कोर्स में नामांकन (${formatInr(pr.course_only_total)})` : `Enroll Course Only (${formatInr(pr.course_only_total)})`);
          }
          if (applyCertBtn && pr.cert_total_fee > 0) {
            applyCertBtn.classList.remove('d-none');
            applyCertBtn.href = modalCourseContext.certUrl;
            applyCertBtn.setAttribute('data-course-id', String(modalCourseContext.id));
            if (applyCertLabel) applyCertLabel.textContent = IS_HI ? `प्रमाणपत्र पैकेज सहित (${formatInr(pr.package_total_fee)})` : `Enroll + Cert Package (${formatInr(pr.package_total_fee)})`;
          } else if (applyCertBtn) {
            applyCertBtn.classList.add('d-none');
          }
        }

        bsModal?.show();
      });
    });

    // 3. Admissions Live Quote Calculator & Checkout Submission
    const modeCourse = document.getElementById('modeCourseRadio');
    const modeProgram = document.getElementById('modeProgramRadio');
    const courseGroup = document.getElementById('admCourseGroup');
    const programGroup = document.getElementById('admProgramGroup');
    const courseSelect = document.getElementById('adm-course');
    const programSelect = document.getElementById('adm-program');
    const promoInput = document.getElementById('adm-promo');
    const promoStatus = document.getElementById('adm-promo-status');
    const quoteUrlBase = <?= json_encode($app->url('api.php?action=pricing_quote')) ?>;

    let activeSubmittedApp = null;
    let latestQuote = null;

    const addQuoteRow = (container, label, value, cls = '') => {
      const r = document.createElement('div');
      r.className = 'pub-breakdown-row';
      const l = document.createElement('span');
      l.textContent = label;
      const v = document.createElement('span');
      v.textContent = value;
      v.className = 'fw-semibold ' + cls;
      r.append(l, v);
      container.appendChild(r);
    };

    const currentPayloadParams = () => {
      const isProgram = modeProgram && modeProgram.checked;
      const opt = isProgram
        ? 'program_bundle'
        : (document.getElementById('optCourseCert')?.checked ? 'course_with_cert' : 'course_only');
      return {
        courseId: isProgram ? 0 : Number(courseSelect?.value || 0),
        programId: isProgram ? Number(programSelect?.value || 0) : 0,
        enrollmentOption: opt,
        promoCode: (promoInput?.value || '').trim().toUpperCase(),
      };
    };

    const renderQuote = (q) => {
      latestQuote = q;
      const qTitle = IS_HI ? (q.item_title_hi || q.item_title || '') : (q.item_title || '');
      const qLvl = IS_HI ? (q.skill_level_hi || q.skill_level || '') : (q.skill_level || '');
      const qDur = IS_HI ? (q.duration_hi || q.duration || '') : (q.duration || '');
      document.getElementById('quoteItemTitle').textContent = qTitle;
      document.getElementById('quoteItemMeta').textContent = `${q.item_code || ''} • ${qLvl} • ${qDur}`;
      document.getElementById('quoteOptionBadge').textContent =
        q.option === 'program_bundle' ? T('Program Bundle', 'कार्यक्रम बंडल') : (q.option === 'course_with_cert' ? T('Course + Cert', 'कोर्स + प्रमाणपत्र') : T('Course Only', 'केवल कोर्स'));

      const rowsBox = document.getElementById('quoteRowsContainer');
      rowsBox.textContent = '';

      if (q.option === 'program_bundle') {
        addQuoteRow(rowsBox, T('Combined Individual Course Value', 'एकल पाठ्यक्रमों का कुल मूल्य'), formatInr(q.base_tuition));
        if (q.bundle_savings > 0) addQuoteRow(rowsBox, T('Program Bundle Savings', 'कार्यक्रम बंडल बचत'), '-' + formatInr(q.bundle_savings), 'text-success');
        addQuoteRow(rowsBox, T('Program Tuition', 'कार्यक्रम शिक्षण शुल्क'), q.is_free ? T('FREE', 'निःशुल्क') : formatInr(q.course_tuition), q.is_free ? 'text-success' : '');
        addQuoteRow(rowsBox, T('Program Certification', 'कार्यक्रम प्रमाणन'), q.cert_mode === 'included' ? T('Included (₹0 extra)', 'शामिल (₹0 अतिरिक्त)') : formatInr(q.cert_fee), 'text-success');
      } else {
        addQuoteRow(rowsBox, T('Course Base Tuition', 'मूल पाठ्यक्रम शिक्षण शुल्क'), q.base_tuition <= 0 ? T('FREE', 'निःशुल्क') : formatInr(q.base_tuition), q.base_tuition <= 0 ? 'text-success' : '');
        if (q.enrollment_fee > 0) addQuoteRow(rowsBox, T('Registration / Enrollment Fee', 'पंजीकरण / नामांकन शुल्क'), formatInr(q.enrollment_fee));
        if (q.auto_promo_discount > 0) addQuoteRow(rowsBox, IS_HI ? `सक्रिय छूट (${q.auto_promo_code})` : `Active Offer (${q.auto_promo_code})`, '-' + formatInr(q.auto_promo_discount), 'text-success');

        const optCert = document.getElementById('optCourseCert');
        const optOnly = document.getElementById('optCourseOnly');
        const certHint = document.getElementById('optCourseCertHint');
        if (q.cert_mode === 'included') {
          if (optCert) optCert.checked = true;
          if (optOnly) optOnly.disabled = true;
          if (certHint) certHint.textContent = T('Already included in course fee (₹0 extra)', 'कोर्स शुल्क में पहले से शामिल (₹0 अतिरिक्त)');
          addQuoteRow(rowsBox, T('YSERF QR Certification', 'YSERF क्यूआर प्रमाणन'), T('Included (₹0 extra — No Double Charge)', 'शामिल (₹0 अतिरिक्त)'), 'text-success');
        } else {
          if (optOnly) optOnly.disabled = false;
          if (certHint) certHint.textContent = T('Exam + Issuance + Practical Certificate', 'परीक्षा + प्रमाणपत्र निर्गमन + प्रयोगात्मक मूल्यांकन');
          if (q.cert_selected) {
            if (q.cert_exam_fee > 0) addQuoteRow(rowsBox, T('Certification Exam Fee', 'प्रमाणन परीक्षा शुल्क'), formatInr(q.cert_exam_fee));
            if (q.cert_issuance_fee > 0) addQuoteRow(rowsBox, T('Certificate Issuance Fee', 'प्रमाणपत्र निर्गमन शुल्क'), formatInr(q.cert_issuance_fee));
            if (q.practical_fee > 0) addQuoteRow(rowsBox, T('Practical Assessment Fee', 'प्रयोगात्मक मूल्यांकन शुल्क'), formatInr(q.practical_fee));
            if (q.package_savings > 0) addQuoteRow(rowsBox, IS_HI ? `पैकेज छूट (${q.package_discount_pct}%)` : `Package Discount (${q.package_discount_pct}%)`, '-' + formatInr(q.package_savings), 'text-success');
          } else {
            addQuoteRow(rowsBox, T('Certification', 'प्रमाणन'), T('Not Selected (Optional)', 'चयनित नहीं (वैकल्पिक)'), 'text-muted');
          }
        }
      }

      if (q.promo_discount > 0) {
        addQuoteRow(rowsBox, IS_HI ? `छात्रवृत्ति / प्रोमो (${q.promo_code})` : `Scholarship / Promo (${q.promo_code})`, '-' + formatInr(q.promo_discount), 'text-success');
      }

      const incWrap = document.getElementById('quoteIncludedCoursesWrap');
      const incList = document.getElementById('quoteIncludedCoursesList');
      if (q.included_courses && q.included_courses.length > 0) {
        incWrap.classList.remove('d-none');
        incList.textContent = '';
        q.included_courses.forEach((ic) => {
          const li = document.createElement('li');
          li.className = 'd-flex justify-content-between gap-2';
          const n = document.createElement('span');
          n.textContent = `${ic.code} — ${IS_HI ? (ic.title_hi || ic.title_en) : ic.title_en}`;
          const f = document.createElement('strong');
          f.textContent = ic.is_free ? T('FREE', 'निःशुल्क') : formatInr(ic.course_fee);
          li.append(n, f);
          incList.appendChild(li);
        });
      } else {
        incWrap.classList.add('d-none');
      }

      const finEl = document.getElementById('quoteFinalAmount');
      finEl.textContent = q.is_free ? T('FREE', 'निःशुल्क') : formatInr(q.final_payable);
      finEl.classList.toggle('text-success', Boolean(q.is_free));
    };

    const refreshQuote = async () => {
      const p = currentPayloadParams();
      const qs = new URLSearchParams({
        courseId: String(p.courseId),
        programId: String(p.programId),
        option: p.enrollmentOption,
        promoCode: p.promoCode,
      });
      try {
        const res = await fetch(quoteUrlBase + '&' + qs.toString(), { headers: { Accept: 'application/json' } });
        const data = await res.json();
        if (!res.ok || !data.success) {
          promoStatus.className = 'small mt-1 text-danger';
          promoStatus.textContent = data.message || T('Invalid code.', 'अमान्य कोड।');
          return;
        }
        if (p.promoCode !== '' && data.quote.promo_code) {
          promoStatus.className = 'small mt-1 text-success';
          promoStatus.textContent = IS_HI
            ? `${data.quote.promo_code} लागू: ${formatInr(data.quote.promo_discount)} की बचत`
            : `Applied ${data.quote.promo_code}: saved ${formatInr(data.quote.promo_discount)}`;
        } else {
          promoStatus.textContent = '';
        }
        renderQuote(data.quote);
      } catch (_) {}
    };

    const syncModeVisibility = () => {
      const isProg = Boolean(modeProgram?.checked);
      courseGroup?.classList.toggle('d-none', isProg);
      programGroup?.classList.toggle('d-none', !isProg);
      refreshQuote();
    };

    modeCourse?.addEventListener('change', syncModeVisibility);
    modeProgram?.addEventListener('change', syncModeVisibility);
    courseSelect?.addEventListener('change', refreshQuote);
    programSelect?.addEventListener('change', refreshQuote);
    document.querySelectorAll('input[name="admCourseOption"]').forEach((r) => r.addEventListener('change', refreshQuote));
    document.getElementById('admApplyPromoBtn')?.addEventListener('click', refreshQuote);
    document.querySelectorAll('.adm-promo-chip').forEach((chip) => {
      chip.addEventListener('click', () => {
        if (promoInput) promoInput.value = chip.getAttribute('data-code') || '';
        refreshQuote();
      });
    });

    // Seamless in-page enrollment triggers from Program & Course cards + Modal
    document.querySelectorAll('[data-select-enroll]').forEach((trigger) => {
      trigger.addEventListener('click', (ev) => {
        ev.preventDefault();
        const kind = trigger.getAttribute('data-select-enroll');
        if (kind === 'program') {
          const pid = trigger.getAttribute('data-program-id');
          if (modeProgram) modeProgram.checked = true;
          if (programSelect && pid) programSelect.value = pid;
        } else {
          const cid = trigger.getAttribute('data-course-id');
          const opt = trigger.getAttribute('data-course-option') || 'course_only';
          if (modeCourse) modeCourse.checked = true;
          if (courseSelect && cid) courseSelect.value = cid;
          const optCert = document.getElementById('optCourseCert');
          const optOnly = document.getElementById('optCourseOnly');
          if (opt === 'course_with_cert' && optCert) optCert.checked = true;
          else if (optOnly) optOnly.checked = true;
        }
        bsModal?.hide();
        bsProgModal?.hide();
        syncModeVisibility();
        document.getElementById('sec-admissions')?.scrollIntoView({ behavior: 'smooth' });
      });
    });

    refreshQuote();

    document.getElementById('publicAdmissionForm')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const box = document.getElementById('adm-feedback');
      const payWrap = document.getElementById('adm-pay-actions');
      const submitBtn = document.getElementById('admSubmitBtn');
      const p = currentPayloadParams();

      box.className = 'alert d-none';
      payWrap.classList.add('d-none');
      if (submitBtn) submitBtn.disabled = true;

      try {
        const res = await fetch(<?= json_encode($app->url('api.php?action=admission')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({
            csrfToken: <?= json_encode($csrfToken) ?>,
            courseId: p.courseId,
            programId: p.programId,
            enrollmentOption: p.enrollmentOption,
            promoCode: p.promoCode,
            applicantName: document.getElementById('adm-name').value,
            dateOfBirth: document.getElementById('adm-dob').value,
            guardianName: document.getElementById('adm-guardian').value,
            motherName: document.getElementById('adm-mother').value,
            email: document.getElementById('adm-email').value,
            phone: document.getElementById('adm-phone').value,
            address: document.getElementById('adm-address').value,
            consentVerified: document.getElementById('adm-consent').checked,
          }),
        });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || T('Unable to submit application.', 'आवेदन जमा करने में समस्या हुई।'));

        activeSubmittedApp = data;
        renderQuote(data.quote);
        box.className = 'alert alert-success';
        box.textContent = '';
        const strong = document.createElement('strong');
        strong.textContent = T('Application Submitted & Fee Locked! ', 'आवेदन सफलतापूर्वक जमा हुआ और शुल्क लॉक हो गया! ');
        const code = document.createElement('code');
        code.textContent = data.reference || '';
        const feeDesc = data.quote.is_free
          ? T(' (FREE — Zero Fee Payable)', ' (निःशुल्क — शून्य शुल्क देय)')
          : (IS_HI ? ` (लॉक किया गया शुल्क: ${formatInr(data.quote.final_payable)})` : ` (Locked Fee: ${formatInr(data.quote.final_payable)})`);
        box.append(strong, document.createTextNode(T('Reference: ', 'संदर्भ संख्या: ')), code, document.createTextNode(feeDesc + '.'));

        if (!data.quote.is_free && data.razorpayConfigured && window.Razorpay) {
          payWrap.classList.remove('d-none');
          document.getElementById('admRazorpayBtnText').textContent = IS_HI
            ? `Razorpay से ${formatInr(data.quote.final_payable)} का सुरक्षित भुगतान करें`
            : `Pay ${formatInr(data.quote.final_payable)} Securely via Razorpay`;
        } else if (!data.quote.is_free) {
          box.append(document.createTextNode(T(' Please complete fee payment at the YSERF Admissions / Accounts Desk quoting this reference number.', ' कृपया यह संदर्भ संख्या बताकर YSERF प्रवेश / लेखा डेस्क पर शुल्क जमा करें।')));
        }
      } catch (err) {
        box.className = 'alert alert-danger';
        box.textContent = err.message;
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });

    document.getElementById('admRazorpayBtn')?.addEventListener('click', async () => {
      if (!activeSubmittedApp) return;
      const box = document.getElementById('adm-feedback');
      const purpose = activeSubmittedApp.quote.option === 'program_bundle' ? 'program_fee' : 'course_fee';
      try {
        const ordRes = await fetch(<?= json_encode($app->url('api.php?action=razorpay_create_order')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({
            csrfToken: <?= json_encode($csrfToken) ?>,
            purpose,
            referenceId: activeSubmittedApp.applicationId,
            admissionReference: activeSubmittedApp.reference,
          }),
        });
        const ordData = await ordRes.json();
        if (!ordRes.ok || !ordData.success) throw new Error(ordData.message || 'Unable to initiate payment order.');

        const rzp = new window.Razorpay({
          key: ordData.keyId,
          amount: ordData.amountPaise,
          currency: ordData.currency,
          name: 'Yuva Shakti Foundation (YSERF)',
          description: `${activeSubmittedApp.quote.item_title} (${activeSubmittedApp.reference})`,
          order_id: ordData.orderId,
          prefill: {
            name: document.getElementById('adm-name').value,
            email: document.getElementById('adm-email').value,
            contact: document.getElementById('adm-phone').value,
          },
          handler: async (resp) => {
            const verRes = await fetch(<?= json_encode($app->url('api.php?action=razorpay_verify')) ?>, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
              body: JSON.stringify({
                csrfToken: <?= json_encode($csrfToken) ?>,
                razorpay_order_id: resp.razorpay_order_id,
                razorpay_payment_id: resp.razorpay_payment_id,
                razorpay_signature: resp.razorpay_signature,
              }),
            });
            const verData = await verRes.json();
            if (verRes.ok && verData.success) {
              box.className = 'alert alert-success';
              box.textContent = IS_HI
                ? `${activeSubmittedApp.reference} के लिए भुगतान सफलतापूर्वक सत्यापित हो गया है! हमारे समन्वयक आपका पंजीकरण पूर्ण करेंगे।`
                : `Payment Verified & Captured for ${activeSubmittedApp.reference}! Our coordinator will complete your registration.`;
              document.getElementById('adm-pay-actions')?.classList.add('d-none');
            }
          },
        });
        rzp.open();
      } catch (err) {
        box.className = 'alert alert-danger';
        box.textContent = err.message;
      }
    });

    // 4. FDP / Event Registration + Quick Card Event Picker
    document.querySelectorAll('[data-pick-event]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = document.getElementById('evt-select');
        if (sel) sel.value = btn.getAttribute('data-pick-event') || '';
        document.getElementById('publicEventRegForm')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    });

    window.YserfPublic?.bindJsonForm(
      'publicEventRegForm',
      'evt-feedback',
      <?= json_encode($app->url('api.php?action=event_register')) ?>,
      () => ({
        csrfToken: <?= json_encode($csrfToken) ?>,
        eventId: document.getElementById('evt-select').value,
        participantName: document.getElementById('evt-name').value,
        email: document.getElementById('evt-email').value,
        phone: document.getElementById('evt-phone').value,
        roleType: document.getElementById('evt-role').value
      }),
      { errorMessage: T('Registration failed.', 'पंजीकरण सफल नहीं हो सका।') }
    );

    // 5. Award / Fellowship Nomination Form
    window.YserfPublic?.bindJsonForm(
      'publicAwardForm',
      'awd-feedback',
      <?= json_encode($app->url('api.php?action=award_nominate')) ?>,
      () => ({
        csrfToken: <?= json_encode($csrfToken) ?>,
        categoryId: document.getElementById('awd-cat').value,
        nomineeName: document.getElementById('awd-nominee').value,
        email: document.getElementById('awd-email').value,
        citation: document.getElementById('awd-citation').value
      }),
      { errorMessage: T('Nomination failed.', 'नामांकन जमा करने में त्रुटि हुई।') }
    );
  });
</script>
