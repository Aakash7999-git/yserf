<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$departments = $departments ?? [];
$institutions = $institutions ?? [];
$institutionItems = $institutionItems ?? [];
$institutionItemsHi = $institutionItemsHi ?? [];
$research = $research ?? [];

$pillarLabelsHi = [
    'media'       => 'मीडिया एवं ज्ञान नेटवर्क',
    'chapter54'   => 'अध्याय 54 शोध प्रयोगशालाएँ',
    'agriculture' => 'कृषि एवं ग्रामीण विकास',
    'honours'     => 'पुरस्कार एवं सम्मान',
    'culture'     => 'भारतीय संस्कृति एवं योग',
];

// Compute exact cluster breakdown from DB departments
$clusterPalette = [
    'Education & Tech' => ['color' => '#1D4E89', 'bg' => '#EAF3FC', 'icon' => 'bi-laptop'],
    'Social & Health'  => ['color' => '#0A5E56', 'bg' => '#E5F3F0', 'icon' => 'bi-heart-pulse'],
    'Rural & Green'    => ['color' => '#1F5B27', 'bg' => '#EAF3E8', 'icon' => 'bi-tree'],
    'Youth & Awards'   => ['color' => '#8A450B', 'bg' => '#FBF3E9', 'icon' => 'bi-award'],
];
$clusterCounts = [];
foreach ($departments as $d) {
    $cg = (string) ($d['cluster_group'] ?? 'Other');
    $clusterCounts[$cg] = ($clusterCounts[$cg] ?? 0) + 1;
}
$totalDepts = max(1, count($departments));

$pillarColors = [
    'media'       => '#2563EB',
    'chapter54'   => '#6D4AE3',
    'agriculture' => '#2E7D32',
    'honours'     => '#A85E18',
    'culture'     => '#0B7A70',
];
$totalWings = 0;
foreach ($institutions as $inst) {
    $totalWings += count($institutionItems[$inst['pillar']] ?? []);
}

// Preserve original inner-page header pattern (no oversized landing hero)
View::partial('public/_page_hero', [
    'title' => $isHi ? 'हमारे कार्य — विभाग, संस्थान एवं अनुसंधान' : 'Our Works — Departments, Institutions & Research',
    'subtitle' => $isHi
        ? 'शिक्षा, अनुसंधान, कौशल विकास, मीडिया, ग्रामीण केंद्र, स्वास्थ्य, पर्यावरण और जनकल्याण की एकीकृत संस्थागत संरचना।'
        : 'Unified overview of our ' . count($departments) . ' operational departments, ' . count($institutions) . ' institutional pillars (' . $totalWings . ' Trust Deed initiatives), and open research publications.',
    'sectionLabel' => $isHi ? 'हमारा कार्य' : 'Our Works',
    'bgImage' => 'assets/images/banners/works-banner.webp',
    'bgPos' => 'center 45%',
]);
?>

<!-- Compact Quick Section Navigation & Focus Summary Strip -->
<section class="pub-works-subnav py-3" id="sec-works-summary">
  <div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">
      <div class="pub-anchor-strip" aria-label="Our Works sections">
        <a href="#sec-departments" class="pub-anchor-pill">
          <i class="bi bi-grid-3x3-gap me-1" aria-hidden="true"></i>
          <?= $isHi ? count($departments) . ' विभाग' : count($departments) . ' Departments' ?>
        </a>
        <a href="#sec-institutions" class="pub-anchor-pill">
          <i class="bi bi-buildings me-1" aria-hidden="true"></i>
          <?= $isHi ? count($institutions) . ' संस्थान (' . $totalWings . ' पहलें)' : count($institutions) . ' Institutions (' . $totalWings . ' Wings)' ?>
        </a>
        <a href="#sec-research" class="pub-anchor-pill">
          <i class="bi bi-journal-text me-1" aria-hidden="true"></i>
          <?= $isHi ? 'अनुसंधान एवं प्रकाशन (' . count($research) . ')' : 'Research Repository (' . count($research) . ')' ?>
        </a>
      </div>
      <div class="small text-muted">
        <span class="fw-semibold" style="color: var(--pub-text);"><?= count($departments) ?></span> <?= $isHi ? 'विभाग' : 'Departments' ?> &bull;
        <span class="fw-semibold" style="color: var(--pub-text);"><?= $totalWings ?></span> <?= $isHi ? 'न्यास इकाइयाँ' : 'Trust Wings' ?> &bull;
        <span class="fw-semibold" style="color: var(--pub-text);"><?= count($research) ?></span> <?= $isHi ? 'शोध पत्र' : 'Publications' ?>
      </div>
    </div>

    <!-- Compact Multi-Colour Cluster SVG Donut & Stacked Bar Visualization -->
    <div class="row g-3 align-items-center pt-1">
      <div class="col-lg-5 d-flex align-items-center gap-3">
        <?php
        $circumference = 2 * pi() * 40;
        $dashOffset = 0.0;
        ?>
        <svg width="72" height="72" viewBox="0 0 100 100" class="flex-shrink-0" role="img" aria-label="Department Distribution Donut Chart">
          <circle cx="50" cy="50" r="40" fill="none" stroke="#ECE6DC" stroke-width="14"/>
          <?php foreach ($clusterCounts as $cg => $cnt):
            $meta = $clusterPalette[$cg] ?? ['color' => '#D98A35'];
            $segLen = ($cnt / $totalDepts) * $circumference;
          ?>
            <circle cx="50" cy="50" r="40" fill="none"
                    stroke="<?= View::e($meta['color']) ?>"
                    stroke-width="14"
                    stroke-dasharray="<?= round($segLen, 2) ?> <?= round($circumference, 2) ?>"
                    stroke-dashoffset="-<?= round($dashOffset, 2) ?>"
                    transform="rotate(-90 50 50)"/>
            <?php $dashOffset += $segLen; ?>
          <?php endforeach; ?>
          <text x="50" y="54" text-anchor="middle" font-size="22" font-weight="800" fill="#252525"><?= count($departments) ?></text>
        </svg>
        <div class="flex-grow-1 min-w-0">
          <div class="small fw-semibold mb-1" style="color: var(--pub-navy);"><?= $isHi ? 'विभागीय क्लस्टर वितरण' : 'Department Cluster Breakdown' ?></div>
          <div class="pub-stacked-bar" role="img" aria-label="Department Focus Cluster Distribution">
            <?php foreach ($clusterCounts as $cg => $cnt):
              $meta = $clusterPalette[$cg] ?? ['color' => '#4C8DFF', 'bg' => 'rgba(76, 141, 255, 0.16)', 'icon' => 'bi-grid'];
              $pct = round(($cnt / $totalDepts) * 100, 1);
            ?>
              <span class="pub-stacked-seg" style="width: <?= $pct ?>%; background: <?= View::e($meta['color']) ?>;" title="<?= View::e($cg) ?>: <?= $cnt ?>"></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
          <?php foreach ($clusterCounts as $cg => $cnt):
            $meta = $clusterPalette[$cg] ?? ['color' => '#4C8DFF', 'bg' => 'rgba(76, 141, 255, 0.16)', 'icon' => 'bi-grid'];
          ?>
            <a href="#sec-departments"
               class="pub-cluster-chip"
               data-jump-cluster="<?= View::e($cg) ?>"
               style="background: <?= View::e($meta['bg']) ?>; border-color: <?= View::e($meta['color']) ?>44; color: var(--pub-text);">
              <span class="pub-cluster-dot" style="background: <?= View::e($meta['color']) ?>;"></span>
              <span><?= View::e(Translator::labelBi($cg)) ?> (<?= $cnt ?>)</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 1. 13 Departments & Website Sections (Preserving Full Grid + Filters + Mapping Table) -->
<section class="pub-section reveal" id="sec-departments">
  <div class="container">
    <div class="mb-4" style="max-width: 720px;">
      <div class="pub-kicker"><?= $isHi ? 'शैक्षणिक एवं परिचालन प्रभाग' : 'Academic & Operational Divisions' ?></div>
      <h2 class="pub-h2 mb-1"><?= $isHi ? 'YSERF के 13 विभाग एवं वेबसाइट अनुभाग' : '13 Departments & Website Sections' ?></h2>
      <p class="small text-muted mb-0">
        <?= $isHi ? 'शिक्षा, अनुसंधान, कौशल विकास, स्वास्थ्य, पर्यावरण और समाज कल्याण के 13 प्रमुख प्रभाग।' : 'Complete directory mapping YSERF departments to institutional programmes and welfare action.' ?>
      </p>
    </div>

    <div class="row g-3 align-items-center mb-4">
      <div class="col-md-8">
        <div class="d-flex flex-wrap gap-2" role="group" aria-label="<?= $isHi ? 'विभाग फ़िल्टर करें' : 'Filter Departments' ?>">
          <button type="button" class="btn-pub-navy btn-sm dept-cluster-btn" data-cluster="ALL"><?= $isHi ? 'सभी' : 'All' ?> (<?= count($departments) ?>)</button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Education & Tech"><?= $isHi ? 'शिक्षा एवं तकनीक' : 'Education &amp; Tech' ?></button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Social & Health"><?= $isHi ? 'समाज एवं स्वास्थ्य' : 'Social &amp; Health' ?></button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Rural & Green"><?= $isHi ? 'ग्रामीण एवं पर्यावरण' : 'Rural &amp; Green' ?></button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Youth & Awards"><?= $isHi ? 'युवा एवं सम्मान' : 'Youth &amp; Awards' ?></button>
        </div>
      </div>
      <div class="col-md-4">
        <input type="search" id="deptSearchInput" class="form-control form-control-sm" placeholder="<?= $isHi ? 'विभाग या अनुभाग खोजें...' : 'Search department name or section...' ?>">
      </div>
    </div>

    <div class="row g-4 mb-4" id="departmentsGrid">
      <?php foreach ($departments as $dept):
        $cl = (string) ($dept['cluster_group'] ?? '');
        $clMeta = $clusterPalette[$cl] ?? ['color' => '#4C8DFF', 'bg' => 'rgba(76, 141, 255, 0.16)'];
      ?>
        <div class="col-md-6 col-lg-4 dept-item"
             id="dept-<?= View::e($dept['code']) ?>"
             data-cluster="<?= View::e($cl) ?>"
             data-search="<?= View::e(strtolower($dept['name_en'] . ' ' . $dept['name_hi'] . ' ' . $dept['website_section_en'] . ' ' . $dept['summary_en'] . ' ' . ($dept['summary_hi'] ?? ''))) ?>">
          <div class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($dept['image_path'] ?: 'assets/images/departments/education.webp')) ?>" alt="<?= View::e(Translator::bi($dept['name_en'], $dept['name_hi'])) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge fw-semibold" style="background: <?= View::e($clMeta['bg']) ?>; color: <?= View::e($clMeta['color']) ?>; border: 1px solid <?= View::e($clMeta['color']) ?>33;">
                  <?= View::e(Translator::labelBi($cl)) ?>
                </span>
                <span class="small text-muted font-monospace"><?= View::e($dept['code']) ?></span>
              </div>
              <h3 class="h5 fw-bold mb-1" style="color: var(--pub-text);"><?= View::e(Translator::bi($dept['name_en'], $dept['name_hi'])) ?></h3>
              <div class="small fw-semibold mb-2" style="color: var(--pub-saffron-deep);"><?= View::e(Translator::bi($dept['website_section_en'], $dept['website_section_hi'])) ?></div>
              <p class="small text-muted mb-0 flex-grow-1"><?= View::e(Translator::bi($dept['summary_en'], $dept['summary_hi'] ?? null)) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="pub-card overflow-hidden">
      <div class="p-3 border-bottom fw-bold small" style="background: var(--pub-bg); color: var(--pub-text);">
        <?= $isHi ? 'विभाग एवं वेबसाइट अनुभाग मानचित्रण तालिका' : 'Department–Section Mapping Table' ?>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead style="background: #FBF3E9; color: #252525; border-bottom: 2px solid #EBD1B0;">
            <tr>
              <th>#</th>
              <th><?= $isHi ? 'कोड' : 'Code' ?></th>
              <th><?= $isHi ? 'विभाग' : 'Department' ?></th>
              <th><?= $isHi ? 'वेबसाइट अनुभाग' : 'Website Section' ?></th>
              <th><?= $isHi ? 'समूह' : 'Cluster' ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($departments as $idx => $d): ?>
              <tr>
                <td><?= $idx + 1 ?></td>
                <td class="font-monospace"><?= View::e($d['code']) ?></td>
                <td class="fw-bold">
                  <?php if ($isHi): ?>
                    <?= View::e($d['name_hi']) ?> <span class="text-muted fw-normal">(<?= View::e($d['name_en']) ?>)</span>
                  <?php else: ?>
                    <?= View::e($d['name_en']) ?> <span class="text-muted fw-normal">(<?= View::e($d['name_hi']) ?>)</span>
                  <?php endif; ?>
                </td>
                <td><?= View::e(Translator::bi($d['website_section_en'], $d['website_section_hi'])) ?></td>
                <td><span class="badge bg-light text-dark border"><?= View::e(Translator::labelBi((string) $d['cluster_group'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- 2. Institutions, Chapter 54 Labs, Media & Cultural Heritage (All 5 Pillars & 80 Wings) -->
<section class="pub-section pub-section-tinted reveal" id="sec-institutions">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div style="max-width: 720px;">
        <div class="pub-kicker"><?= $isHi ? $totalWings . ' न्यास इकाइयाँ &bull; ' . count($institutions) . ' प्रमुख स्तंभ' : $totalWings . ' Trust Deed Wings &bull; ' . count($institutions) . ' Core Pillars' ?></div>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'संस्थान, मीडिया, अध्याय 54 एवं सांस्कृतिक विरासत' : 'Institutions, Chapter 54 Labs, Media & Cultural Heritage' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'मीडिया नेटवर्क, शोध एवं नवाचार, ग्रामीण विकास केंद्र, सम्मान अकादमी और भारतीय ज्ञान प्रणाली से संबंधित अधिकृत संस्थागत प्रकल्प।'
              : 'Authorised foundation establishments across Media, Research &amp; Innovation, Rural Centres, Honours, and Indian Knowledge Systems.' ?>
        </p>
      </div>
    </div>

    <!-- Pillar Filter Tabs -->
    <div class="d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="<?= $isHi ? 'संस्थागत स्तंभ फ़िल्टर करें' : 'Filter Institutional Pillars' ?>">
      <button type="button" class="btn-pub-navy btn-sm inst-tab-btn" data-pillar="ALL"><?= $isHi ? 'सभी स्तंभ' : 'All Pillars' ?> (<?= count($institutions) ?>)</button>
      <?php foreach ($institutions as $inst):
        $pk = (string) $inst['pillar'];
        $wCount = count($institutionItems[$pk] ?? []);
        $tabLbl = $isHi ? ($pillarLabelsHi[$pk] ?? ucfirst($pk)) : ucfirst($pk);
      ?>
        <button type="button" class="btn btn-sm btn-outline-secondary inst-tab-btn" data-pillar="<?= View::e($pk) ?>">
          <?= View::e($tabLbl) ?> (<?= $wCount ?>)
        </button>
      <?php endforeach; ?>
    </div>

    <div class="d-grid gap-4" id="institutionsList">
      <?php foreach ($institutions as $inst):
        $pk = (string) ($inst['pillar'] ?? '');
        $itemsEn = $institutionItems[$pk] ?? [];
        $items = $isHi ? ($institutionItemsHi[$pk] ?? $itemsEn) : $itemsEn;
        $pCol = $pillarColors[$pk] ?? '#245A91';
        $pkLabel = $isHi ? ($pillarLabelsHi[$pk] ?? $pk) : $pk;
      ?>
        <div id="<?= View::e($pk) ?>" class="pub-card p-4 inst-pillar-card" data-pillar="<?= View::e($pk) ?>">
          <div class="row g-4 align-items-center mb-3">
            <div class="col-md-4">
              <div class="pub-photo-frame border" style="aspect-ratio: 16/10;">
                <img src="<?= View::e($app->url($inst['image_path'] ?: 'assets/images/institutions/chapter54-labs.webp')) ?>" alt="<?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'])) ?>" loading="lazy">
              </div>
            </div>
            <div class="col-md-8">
              <div class="pub-kicker" style="color: <?= View::e($pCol) ?>;"><?= View::e($pkLabel) ?> &bull; <?= count($items) ?> <?= $isHi ? 'पहलें' : 'Initiatives' ?></div>
              <h3 class="pub-h2 mt-1 mb-2" style="font-size: 1.5rem;"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'])) ?></h3>
              <p class="text-muted mb-2 small" style="line-height: 1.65;"><?= View::e(Translator::bi($inst['description_en'], $inst['description_hi'] ?? null)) ?></p>
              <div class="small fw-semibold" style="color: var(--pub-green);"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= View::e($isHi ? 'कानपुर नगर, उत्तर प्रदेश (मुख्यालय एवं क्षेत्रीय केंद्र)' : $inst['location']) ?></div>
            </div>
          </div>
          <div class="row g-2">
            <?php foreach ($items as $idx => $wingName): ?>
              <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="p-2 rounded bg-light border small fw-semibold d-flex align-items-center gap-2 h-100" style="color: #252525;">
                  <span class="badge flex-shrink-0" style="background: <?= View::e($pCol) ?>; color: #FFFFFF; font-weight: 800;"><?= $idx + 1 ?></span>
                  <span><?= View::e($wingName) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Research & Open Publications (Preserving Original Image-Text Row + Verified Repository) -->
<section class="pub-section reveal" id="sec-research">
  <div class="container">
    <div class="row g-4 mb-4 align-items-center">
      <div class="col-md-5">
        <div class="pub-photo-frame shadow-sm border" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->asset('images/research/research-lab.webp')) ?>" alt="YSERF Research Laboratory" loading="lazy">
        </div>
      </div>
      <div class="col-md-7">
        <div class="pub-kicker"><?= $isHi ? 'अध्याय 54 प्रयोगशालाएँ एवं लेखक पोर्टल' : 'Chapter 54 Labs &amp; Author Portal' ?></div>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'अनुसंधान, प्रकाशन एवं शोध प्रबंध संग्रह' : 'Research &amp; Open Publications' ?></h2>
        <p class="text-muted mb-3">
          <?= $isHi
              ? 'शोधकर्ता, संकाय सदस्य और विद्यार्थी समर्पित शोधकर्ता पोर्टल में लॉगिन करके जर्नल शोध पत्र, थीसिस या परियोजना रिपोर्ट जमा कर सकते हैं, समीक्षक टिप्पणी देख सकते हैं और क्यूआर-सत्यापित प्रकाशन प्रमाणपत्र प्राप्त कर सकते हैं।'
              : 'Researchers, faculty, and scholars can log in to the dedicated Researcher Portal to submit journal papers, theses, or project reports, track reviewer feedback, and access issued QR-verified Publication Certificates.' ?>
        </p>
        <a href="<?= View::e($app->url('login.php?portal=researcher')) ?>" class="btn-pub-navy btn-sm">
          <i class="bi bi-journal-arrow-up" aria-hidden="true"></i><span><?= $isHi ? 'शोधकर्ता पोर्टल लॉगिन' : 'Researcher Portal Login' ?></span>
        </a>
      </div>
    </div>

    <div class="border-top pt-4">
      <div class="pub-kicker"><?= $isHi ? 'सत्यापित अभिलेखागार' : 'Verified Archive' ?></div>
      <h3 class="pub-h2 mb-3" style="font-size: 1.45rem;"><?= $isHi ? 'प्रकाशित शोध संग्रह (' . count($research) . ')' : 'Published Repository (' . count($research) . ')' ?></h3>
      <div class="row g-4">
        <?php foreach ($research as $paper): ?>
          <div class="col-md-6">
            <div class="pub-card p-4 h-100 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="pub-role-badge"><?= View::e(Translator::bi((string) $paper['category'], (string) ($paper['category_hi'] ?? ''))) ?></span>
                <span class="small font-monospace text-muted"><?= View::e($paper['publication_serial'] ?: $paper['submission_ref']) ?></span>
              </div>
              <h4 class="h5 fw-bold mb-2" style="color: var(--pub-text);"><?= View::e(Translator::bi((string) $paper['title'], (string) ($paper['title_hi'] ?? ''))) ?></h4>
              <p class="small text-muted flex-grow-1"><?= View::e(Translator::bi((string) $paper['abstract'], (string) ($paper['abstract_hi'] ?? ''))) ?></p>
              <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <span class="fw-semibold text-dark"><?= View::e($paper['authors']) ?></span>
                <?php if (!empty($paper['publication_serial'])): ?>
                  <a href="<?= View::e($app->url('index.php?page=impact&serial=' . urlencode($paper['publication_serial']) . $langSuffix . '#sec-verify')) ?>" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-qr-code me-1" aria-hidden="true"></i><?= $isHi ? 'प्रमाणपत्र सत्यापित करें' : 'Verify Cert' ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const applyDeptFilter = window.YserfPublic?.bindFilterGroup({
      btnSelector: '.dept-cluster-btn',
      btnClassSuffix: 'dept-cluster-btn',
      dataKey: 'cluster',
      itemSelector: '.dept-item',
      searchSelector: '#deptSearchInput',
    });

    document.querySelectorAll('[data-jump-cluster]').forEach((link) => {
      link.addEventListener('click', () => {
        applyDeptFilter?.(link.getAttribute('data-jump-cluster') || 'ALL');
      });
    });

    window.YserfPublic?.bindFilterGroup({
      btnSelector: '.inst-tab-btn',
      btnClassSuffix: 'inst-tab-btn',
      dataKey: 'pillar',
      itemSelector: '.inst-pillar-card',
    });
  });
</script>
