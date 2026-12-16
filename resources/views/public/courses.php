<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';
$courses = $courses ?? [];

// Compute live category counts & distinct palettes strictly from DB courses
$catStyles = [
    'Computer & IT Courses'                  => ['color' => '#245A91', 'bg' => '#EAF3FC', 'icon' => 'bi-pc-display',      'summary' => 'Foundational computing, office suites, GST accounting, and digital productivity tracks.'],
    'Programming & Technology'               => ['color' => '#102744', 'bg' => '#E8EFF8', 'icon' => 'bi-code-slash',      'summary' => 'Structured software engineering, web technologies, data science, AI, and security labs.'],
    'Digital Skills & Graphic Design'        => ['color' => '#5B4B9E', 'bg' => '#F0EEFA', 'icon' => 'bi-palette2',        'summary' => 'Visual communication, DTP, multimedia editing, UI web design, and digital outreach tools.'],
    'Education & Teaching Courses'           => ['color' => '#0E7490', 'bg' => '#E6F6FA', 'icon' => 'bi-mortarboard',     'summary' => 'Classroom pedagogy, bilingual communication, foundational STEM, and ed-tech readiness.'],
    'Professional & Office Management'       => ['color' => '#17365D', 'bg' => '#EAF1F9', 'icon' => 'bi-briefcase',       'summary' => 'Institutional administration, computerized accounting, HR coordination, and office operations.'],
    'Research & Academic Programs'           => ['color' => '#0F766E', 'bg' => '#E6F7F5', 'icon' => 'bi-journal-richtext','summary' => 'Research methodology, academic writing, SPSS analytics, IPR, and publication ethics.'],
    'Skill Development & Vocational Courses' => ['color' => '#BA7F1E', 'bg' => '#FDF4E3', 'icon' => 'bi-tools',           'summary' => 'Hands-on vocational trades, tailoring, electronics servicing, handicrafts, and self-employment.'],
    'Social Welfare & Community Development' => ['color' => '#16794C', 'bg' => '#E9F7F0', 'icon' => 'bi-heart-pulse',     'summary' => 'Community leadership, SHG mobilization, financial literacy, public hygiene, and NGO administration.'],
];

$categories = [];
$catCounts = [];
foreach ($courses as $c) {
    $en = (string) $c['category_en'];
    $categories[$en] = (string) ($c['category_hi'] ?: $en);
    $catCounts[$en] = ($catCounts[$en] ?? 0) + 1;
}
$totalCourses = max(1, count($courses));
$maxCatCount = !empty($catCounts) ? max($catCounts) : 1;

View::partial('public/_page_hero', [
    'eyebrow' => count($courses) . ' Courses &bull; ' . count($categories) . ' Specialised Categories',
    'title' => $isHi ? 'पाठ्यक्रम एवं प्रमाणपत्र कार्यक्रम' : 'Courses & Certificate Programs',
    'subtitle' => $isHi
        ? 'सभी शैक्षणिक, तकनीकी एवं व्यावसायिक प्रशिक्षण कार्यक्रमों का अन्वेषण करें और ऑनलाइन आवेदन करें।'
        : 'Explore ' . count($courses) . ' structured certificate and skill programmes across ' . count($categories) . ' specialised learning categories, complete with verified eligibility, faculty guidance, and online admissions.',
    'sectionLabel' => $isHi ? 'शैक्षणिक कार्यक्रम' : 'Academic & Skill Programs',
    'bgImage' => 'assets/images/banners/courses-banner.webp',
    'bgPos' => 'center 50%',
]);
?>

<!-- 1. Compact Programs Overview + Interactive Category Chart -->
<section class="pub-section border-bottom" id="sec-courses-intro">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <span class="pub-kicker"><?= $isHi ? 'शैक्षणिक संरचना' : 'Program Overview' ?></span>
        <div class="pub-accent-bar mb-2" aria-hidden="true"></div>
        <h2 class="pub-h2 mb-3">
          <?php if ($isHi): ?>
            कौशल, <span class="pub-highlight-blue">तकनीक</span> और <span class="pub-highlight-blue">सामुदायिक नेतृत्व</span> के लिए व्यावहारिक शिक्षा
          <?php else: ?>
            Practical Education Built for <span class="pub-highlight-blue">Skills, Technology</span> &amp; <span class="pub-highlight-blue">Community Leadership</span>
          <?php endif; ?>
        </h2>
        <p class="pub-lead mb-3">
          <?= $isHi
              ? 'युवा शक्ति फाउंडेशन कंप्यूटर एवं आईटी, सॉफ्टवेयर विकास, डिजिटल डिज़ाइन, शिक्षण कौशल, अनुसंधान पद्धति, व्यावसायिक प्रशिक्षण और समाज कल्याण के क्षेत्र में सुलभ पाठ्यक्रम संचालित करता है।'
              : 'Yuva Shakti Foundation brings together digital computing, applied technology, pedagogy, research ethics, vocational crafts, and social welfare training into one accessible institutional directory.' ?>
        </p>

        <div class="row g-2 mb-3">
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center" style="background: #EAF3FC; border-color: #B9D4F1 !important;">
              <div class="fw-bolder fs-4 lh-1 mb-1" style="color: #102744;"><?= count($courses) ?></div>
              <div class="small fw-semibold" style="color: #17365D; font-size: 0.72rem;"><?= $isHi ? 'प्रमाणित कोर्स' : 'Total Programs' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center" style="background: #E6F6FA; border-color: #A7DCE9 !important;">
              <div class="fw-bolder fs-4 lh-1 mb-1" style="color: #0E7490;"><?= count($categories) ?></div>
              <div class="small fw-semibold" style="color: #102744; font-size: 0.72rem;"><?= $isHi ? 'विशेष श्रेणियाँ' : 'Categories' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center" style="background: #E9F7F0; border-color: #A9E0C4 !important;">
              <div class="fw-bolder fs-4 lh-1 mb-1" style="color: #16794C;"><i class="bi bi-qr-code-scan"></i></div>
              <div class="small fw-semibold" style="color: #102744; font-size: 0.72rem;"><?= $isHi ? 'क्यूआर सत्यापित' : 'QR Verified' ?></div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="#sec-course-catalog" class="btn-pub-navy">
            <span><?= $isHi ? 'सभी पाठ्यक्रम देखें' : 'Explore All ' . count($courses) . ' Programs' ?></span>
            <i class="bi bi-arrow-down" aria-hidden="true"></i>
          </a>
          <a href="<?= View::e($app->url('index.php?page=admissions' . $langSuffix)) ?>" class="btn-pub-outline">
            <span><?= $isHi ? 'ऑनलाइन प्रवेश आवेदन' : 'Online Admissions' ?></span>
          </a>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="pub-course-intro-card">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <div class="small fw-bold text-uppercase" style="color: #245A91; letter-spacing: 0.06em;">
                <?= $isHi ? 'श्रेणी-वार पाठ्यक्रम वितरण' : 'Interactive Category Breakdown' ?>
              </div>
              <h3 class="h6 fw-bold mb-0" style="color: #102744;">
                <?= $isHi ? 'फ़िल्टर करने के लिए किसी भी श्रेणी पर क्लिक करें' : 'Select any track below to jump straight to its courses' ?>
              </h3>
            </div>
            <span class="badge rounded-pill" style="background: #EAF3FC; color: #102744; border: 1px solid #B9D4F1;">
              <?= count($courses) ?> Published
            </span>
          </div>

          <div class="row g-2">
            <?php foreach ($categories as $en => $hi):
              $st = $catStyles[$en] ?? ['color' => '#245A91', 'bg' => '#EAF3FC', 'icon' => 'bi-book'];
              $cnt = $catCounts[$en] ?? 0;
              $barPct = round(($cnt / $maxCatCount) * 100);
            ?>
              <div class="col-sm-6">
                <button type="button" class="pub-course-cat-bar" data-jump-course-cat="<?= View::e($en) ?>">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <span class="small fw-bold text-truncate d-inline-flex align-items-center gap-1" style="color: #102744;">
                      <i class="bi <?= View::e($st['icon']) ?>" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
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

<!-- 2. Structured Learning Journey & Skill Framework Diagram -->
<section class="pub-section pub-section-tinted" id="sec-learning-framework">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'शिक्षण ढाँचा' : 'Structured Pedagogy' ?></span>
        <h2 class="pub-h3 mb-0"><?= $isHi ? 'प्रवेश से प्रमाणपत्र तक 4-चरणीय शिक्षण प्रक्रिया' : '4-Stage Course Learning & Verification Journey' ?></h2>
      </div>
      <span class="small fw-semibold" style="color: #17365D;"><?= $isHi ? 'प्रत्येक श्रेणी में सिद्धांत + अभ्यास' : 'Theory, Guided Practicals & Faculty Evaluation' ?></span>
    </div>

    <div class="d-none d-lg-block mb-1" aria-hidden="true">
      <svg viewBox="0 0 1000 30" width="100%" height="30">
        <defs>
          <marker id="crsFlowArrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto">
            <path d="M 0 1 L 10 5 L 0 9 z" fill="#17365D"/>
          </marker>
        </defs>
        <circle cx="125" cy="15" r="7" fill="#245A91"/>
        <line x1="138" y1="15" x2="358" y2="15" stroke="#245A91" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
        <circle cx="375" cy="15" r="7" fill="#5B4B9E"/>
        <line x1="388" y1="15" x2="608" y2="15" stroke="#5B4B9E" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
        <circle cx="625" cy="15" r="7" fill="#0E7490"/>
        <line x1="638" y1="15" x2="858" y2="15" stroke="#0E7490" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#crsFlowArrow)"/>
        <circle cx="875" cy="15" r="7" fill="#16794C"/>
      </svg>
    </div>

    <div class="row g-3 align-items-stretch">
      <?php
      $journeySteps = [
          ['num' => '01', 'color' => '#245A91', 'icon' => 'bi-book-half',     'title' => $isHi ? 'मूलभूत सिद्धांत' : 'Core Fundamentals',     'desc' => $isHi ? 'योग्यता के अनुरूप बुनियादी अवधारणाओं और विषय ज्ञान का अध्ययन।' : 'Structured conceptual study aligned with verified course eligibility.'],
          ['num' => '02', 'color' => '#5B4B9E', 'icon' => 'bi-laptop',        'title' => $isHi ? 'व्यावहारिक अभ्यास' : 'Guided Practicals',     'desc' => $isHi ? 'हाइब्रिड एवं कक्षा मोड में संकाय मार्गदर्शन के साथ कौशल अभ्यास।' : 'Applied lab, design, coding, or workshop exercises led by assigned faculty.'],
          ['num' => '03', 'color' => '#0E7490', 'icon' => 'bi-clipboard2-check','title' => $isHi ? 'मूल्यांकन एवं उपस्थिति' : 'Assessment & Review',  'desc' => $isHi ? 'असाइनमेंट, उपस्थिति और संकाय द्वारा प्रदर्शन मूल्यांकन।' : 'Faculty attendance tracking and formal academic assessment evaluation.'],
          ['num' => '04', 'color' => '#16794C', 'icon' => 'bi-patch-check',   'title' => $isHi ? 'क्यूआर प्रमाणपत्र' : 'YSERF QR Credential',   'desc' => $isHi ? 'सत्यापन योग्य आधिकारिक पूर्णता प्रमाणपत्र और अभिलेख प्रकाशन।' : 'Official YSERF QR Certificate recorded in the public verification registry.'],
      ];
      foreach ($journeySteps as $js): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="pub-process-card" style="border-top-color: <?= $js['color'] ?>;">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="pub-step-pill" style="background: <?= $js['color'] ?>;"><?= $js['num'] ?></span>
                <h3 class="h6 fw-bold mb-0" style="color: #102744; font-family: var(--pub-font-heading);"><?= View::e($js['title']) ?></h3>
              </div>
              <i class="bi <?= $js['icon'] ?>" style="color: <?= $js['color'] ?>;" aria-hidden="true"></i>
            </div>
            <p class="small text-muted mb-0"><?= View::e($js['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Full Interactive 73-Course Directory -->
<section class="pub-section" id="sec-course-catalog">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'पूर्ण पाठ्यक्रम सूची' : 'Complete Course Directory' ?></span>
        <h2 class="pub-h2 mb-0"><?= $isHi ? 'सभी ' . count($courses) . ' पाठ्यक्रम एवं प्रशिक्षण कार्यक्रम' : 'Browse All ' . count($courses) . ' Foundation Programs' ?></h2>
      </div>
      <div class="small fw-semibold" style="color: #17365D;">
        <?= $isHi ? 'दिखाए गए पाठ्यक्रम:' : 'Showing' ?> <span id="courseVisibleCount"><?= count($courses) ?></span> <?= $isHi ? 'कुल ' . count($courses) . ' में से' : 'of ' . count($courses) . ' programs' ?>
      </div>
    </div>

    <div class="row g-3 align-items-center mb-4">
      <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-2" id="courseCategoryTabs" role="tablist" aria-label="Course Categories">
          <button type="button" class="btn-pub-navy btn-sm course-cat-btn" data-cat="ALL">All (<?= count($courses) ?>)</button>
          <?php foreach ($categories as $en => $hi): ?>
            <button type="button" class="btn btn-sm btn-outline-secondary course-cat-btn" data-cat="<?= View::e($en) ?>">
              <?= View::e($isHi ? $hi : $en) ?> (<?= $catCounts[$en] ?? 0 ?>)
            </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0" style="border-color: var(--pub-border);"><i class="bi bi-search" style="color: #17365D;"></i></span>
          <input type="search" id="courseSearchInput" class="form-control border-start-0" style="border-color: var(--pub-border);" placeholder="<?= $isHi ? 'Python, Tally, SPSS, सिलाई खोजें...' : 'Search Python, Tally, SPSS, Tailoring...' ?>" aria-label="Search courses">
        </div>
      </div>
    </div>

    <div class="row g-4" id="coursesGrid">
      <?php foreach ($courses as $course):
        $cEn = (string) $course['category_en'];
        $cLabel = $isHi ? ($course['category_hi'] ?: $cEn) : $cEn;
        $st = $catStyles[$cEn] ?? ['color' => '#245A91', 'bg' => '#EAF3FC', 'icon' => 'bi-book', 'summary' => 'Structured YSERF certificate training programme.'];
        $imgRel = $course['image_path'] ?: 'assets/images/courses/it-classroom.webp';
        $imgUrl = $app->url($imgRel);
        $faculty = $course['faculty_name'] ?: 'YSERF Faculty';
        $mode = $course['mode'] ?: 'Hybrid / Classroom';
        $cert = $course['certificate_type'] ?: 'YSERF QR Certificate';
        $overviewText = !empty($course['description_en'])
            ? (string) $course['description_en']
            : ('Structured programme in ' . $course['title_en'] . ' under ' . $cEn . '. ' . $st['summary']);
      ?>
        <div class="col-md-6 col-lg-4 course-item"
             data-cat="<?= View::e($cEn) ?>"
             data-search="<?= View::e(strtolower($course['title_en'] . ' ' . $cEn . ' ' . $course['code'] . ' ' . $faculty . ' ' . $mode)) ?>">
          <article class="pub-course-card h-100 d-flex flex-column" style="border-top: 3px solid <?= View::e($st['color']) ?>;">
            <div class="pub-course-card-media">
              <img src="<?= View::e($imgUrl) ?>" alt="<?= View::e($course['title_en'] . ' — ' . $cEn) ?>" loading="lazy">
              <span class="pub-course-mode-badge"><?= View::e($mode) ?></span>
              <span class="pub-course-code-badge"><?= View::e($course['code']) ?></span>
            </div>

            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="mb-2">
                <span class="badge rounded-pill d-inline-flex align-items-center gap-1 fw-semibold text-truncate"
                      style="max-width: 100%; background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; border: 1px solid <?= View::e($st['color']) ?>33;">
                  <i class="bi <?= View::e($st['icon']) ?>" aria-hidden="true"></i>
                  <span><?= View::e($cLabel) ?></span>
                </span>
              </div>

              <h3 class="h5 fw-bold mb-2" style="color: #102744; font-family: var(--pub-font-heading);">
                <?= View::e($course['title_en']) ?>
              </h3>

              <p class="small mb-3" style="color: #3E4856; line-height: 1.5;">
                <?= View::e($overviewText) ?>
              </p>

              <div class="d-grid gap-1 mb-3">
                <div class="pub-course-meta-row">
                  <i class="bi bi-clock" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'अवधि:' : 'Duration:' ?></strong> <?= View::e($course['duration']) ?></span>
                </div>
                <div class="pub-course-meta-row">
                  <i class="bi bi-mortarboard" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'पात्रता:' : 'Eligibility:' ?></strong> <?= View::e($course['eligibility']) ?></span>
                </div>
                <div class="pub-course-meta-row">
                  <i class="bi bi-person-badge" style="color: <?= View::e($st['color']) ?>;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'संकाय:' : 'Faculty:' ?></strong> <?= View::e($faculty) ?></span>
                </div>
                <div class="pub-course-meta-row">
                  <i class="bi bi-patch-check" style="color: #16794C;" aria-hidden="true"></i>
                  <span><strong><?= $isHi ? 'प्रमाणपत्र:' : 'Credential:' ?></strong> <?= View::e($cert) ?></span>
                </div>
              </div>

              <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                  <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.05em;"><?= $isHi ? 'शुल्क' : 'Program Fee' ?></div>
                  <div class="fw-bolder fs-5 lh-1" style="color: #102744;">₹<?= number_format((float) $course['fees']) ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button type="button"
                          class="btn-pub-outline btn-sm course-detail-btn"
                          data-course-id="<?= (int) $course['id'] ?>"
                          data-course-code="<?= View::e($course['code']) ?>"
                          data-course-title="<?= View::e($course['title_en']) ?>"
                          data-course-cat="<?= View::e($cLabel) ?>"
                          data-course-cat-color="<?= View::e($st['color']) ?>"
                          data-course-cat-bg="<?= View::e($st['bg']) ?>"
                          data-course-img="<?= View::e($imgUrl) ?>"
                          data-course-overview="<?= View::e($overviewText) ?>"
                          data-course-duration="<?= View::e($course['duration']) ?>"
                          data-course-elig="<?= View::e($course['eligibility']) ?>"
                          data-course-mode="<?= View::e($mode) ?>"
                          data-course-faculty="<?= View::e($faculty) ?>"
                          data-course-cert="<?= View::e($cert) ?>"
                          data-course-fee="₹<?= number_format((float) $course['fees']) ?>"
                          data-apply-url="<?= View::e($app->url('index.php?page=admissions&course_id=' . (int) $course['id'] . $langSuffix)) ?>">
                    <span><?= $isHi ? 'विवरण' : 'Details' ?></span>
                  </button>
                  <a href="<?= View::e($app->url('index.php?page=admissions&course_id=' . (int) $course['id'] . $langSuffix)) ?>" class="btn-pub-navy btn-sm">
                    <span><?= View::e(Translator::get('cta_apply_now')) ?></span>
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
      <i class="bi bi-search fs-2 mb-2 d-block" style="color: #245A91;" aria-hidden="true"></i>
      <div class="fw-bold mb-1" style="color: #102744;"><?= $isHi ? 'कोई मेल खाता पाठ्यक्रम नहीं मिला' : 'No Matching Courses Found' ?></div>
      <div class="small text-muted"><?= $isHi ? 'कृपया अन्य खोज शब्द आज़माएँ या सभी श्रेणियाँ चुनें।' : 'Try clearing the search query or selecting "All" categories above.' ?></div>
    </div>
  </div>
</section>

<!-- Course Overview Detail Modal (Populated via safe textContent/src) -->
<div class="modal fade" id="courseDetailModal" tabindex="-1" aria-labelledby="cdModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 14px;">
      <div class="modal-header border-bottom" style="background: #F8FAFD;">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span id="cdModalCat" class="badge rounded-pill"></span>
          <span id="cdModalCode" class="badge bg-dark font-monospace"></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4 align-items-start">
          <div class="col-md-5">
            <div class="rounded overflow-hidden border" style="aspect-ratio: 16 / 10; background: #EAF3FC;">
              <img id="cdModalImg" src="" alt="Course Preview" class="w-100 h-100" style="object-fit: cover;">
            </div>
          </div>
          <div class="col-md-7">
            <h3 id="cdModalTitle" class="h4 fw-bold mb-2" style="color: #102744; font-family: var(--pub-font-heading);"></h3>
            <p id="cdModalOverview" class="small mb-3" style="color: #252D38; line-height: 1.65;"></p>
            <div class="row g-2 small">
              <div class="col-6"><div class="p-2 rounded border bg-light"><strong>Duration:</strong> <span id="cdModalDuration"></span></div></div>
              <div class="col-6"><div class="p-2 rounded border bg-light"><strong>Eligibility:</strong> <span id="cdModalElig"></span></div></div>
              <div class="col-6"><div class="p-2 rounded border bg-light"><strong>Mode:</strong> <span id="cdModalMode"></span></div></div>
              <div class="col-6"><div class="p-2 rounded border bg-light"><strong>Faculty:</strong> <span id="cdModalFaculty"></span></div></div>
              <div class="col-6"><div class="p-2 rounded border bg-light"><strong>Credential:</strong> <span id="cdModalCert"></span></div></div>
              <div class="col-6"><div class="p-2 rounded border" style="background: #EAF3FC;"><strong>Program Fee:</strong> <span id="cdModalFee" class="fw-bold" style="color: #102744;"></span></div></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top d-flex flex-wrap justify-content-between gap-2" style="background: #F8FAFD;">
        <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-outline btn-sm">
          <i class="bi bi-envelope" aria-hidden="true"></i><span><?= $isHi ? 'प्रवेश पूछताछ' : 'Contact Admissions Desk' ?></span>
        </a>
        <a id="cdModalApplyBtn" href="#" class="btn-pub-navy btn-sm">
          <span><?= View::e(Translator::get('cta_apply_now')) ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const applyCourseFilter = window.YserfPublic?.bindFilterGroup({
      btnSelector: '.course-cat-btn',
      btnClassSuffix: 'course-cat-btn',
      dataKey: 'cat',
      itemSelector: '.course-item',
      searchSelector: '#courseSearchInput',
    });

    const updateVisibleSummary = () => {
      const visible = document.querySelectorAll('.course-item:not(.d-none)').length;
      const cntEl = document.getElementById('courseVisibleCount');
      const emptyEl = document.getElementById('courseNoResults');
      if (cntEl) cntEl.textContent = String(visible);
      if (emptyEl) emptyEl.classList.toggle('d-none', visible > 0);
    };

    document.querySelectorAll('.course-cat-btn').forEach((b) => {
      b.addEventListener('click', updateVisibleSummary);
    });
    document.getElementById('courseSearchInput')?.addEventListener('input', updateVisibleSummary);

    document.querySelectorAll('[data-jump-course-cat]').forEach((bar) => {
      bar.addEventListener('click', () => {
        const cat = bar.getAttribute('data-jump-course-cat') || 'ALL';
        applyCourseFilter?.(cat);
        updateVisibleSummary();
        document.getElementById('sec-course-catalog')?.scrollIntoView({ behavior: 'smooth' });
      });
    });

    const modalEl = document.getElementById('courseDetailModal');
    const bsModal = (modalEl && window.bootstrap) ? new window.bootstrap.Modal(modalEl) : null;
    document.querySelectorAll('.course-detail-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!modalEl) return;
        const d = btn.dataset;
        const catEl = document.getElementById('cdModalCat');
        if (catEl) {
          catEl.textContent = d.courseCat || '';
          catEl.style.backgroundColor = d.courseCatBg || '#EAF3FC';
          catEl.style.color = d.courseCatColor || '#102744';
        }
        document.getElementById('cdModalCode').textContent = d.courseCode || '';
        document.getElementById('cdModalTitle').textContent = d.courseTitle || '';
        document.getElementById('cdModalOverview').textContent = d.courseOverview || '';
        document.getElementById('cdModalDuration').textContent = d.courseDuration || '';
        document.getElementById('cdModalElig').textContent = d.courseElig || '';
        document.getElementById('cdModalMode').textContent = d.courseMode || '';
        document.getElementById('cdModalFaculty').textContent = d.courseFaculty || '';
        document.getElementById('cdModalCert').textContent = d.courseCert || '';
        document.getElementById('cdModalFee').textContent = d.courseFee || '';
        const imgEl = document.getElementById('cdModalImg');
        if (imgEl) {
          imgEl.src = d.courseImg || '';
          imgEl.alt = d.courseTitle || 'Course Preview';
        }
        const applyBtn = document.getElementById('cdModalApplyBtn');
        if (applyBtn) applyBtn.href = d.applyUrl || '#';
        bsModal?.show();
      });
    });
  });
</script>
