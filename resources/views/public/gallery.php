<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'समाचार एवं मीडिया' : 'News & Media',
    'title' => $isHi ? 'समाचार, घोषणाएँ एवं कार्यक्रम गैलरी' : 'News, Announcements & Photo Gallery',
    'subtitle' => $isHi
        ? 'फाउंडेशन की आधिकारिक गतिविधियाँ, सामुदायिक सेवा झलकियाँ और संवादात्मक चित्र संग्रह।'
        : 'Official foundation updates, press highlights, and curated field & institutional photo archive.',
    'sectionLabel' => $isHi ? 'दृश्य अभिलेख' : 'Visual Archive',
    'bgImage' => 'assets/images/banners/gallery-banner.webp',
    'bgPos' => 'center 40%',
]);

$hiCategoryMap = [
    'Admissions' => 'प्रवेश सूचना',
    'Research & FDP' => 'अनुसंधान एवं एफडीपी',
    'NGO Impact' => 'सामाजिक प्रभाव',
    'Notice' => 'सूचना',
    'Education & Literacy' => 'शिक्षा एवं साक्षरता',
    'Healthcare & Camps' => 'स्वास्थ्य एवं चिकित्सा शिविर',
    'Skill & Women Empowerment' => 'महिला एवं कौशल विकास',
    'Campus & Labs' => 'परिसर एवं प्रयोगशालाएँ',
    'Social Welfare' => 'समाज कल्याण एवं स्वयंसेवा',
    'Environment & Rural' => 'पर्यावरण एवं ग्राम विकास',
    'Research & Events' => 'शोध एवं शैक्षणिक आयोजन',
    'Awards & Events' => 'सम्मान एवं सांस्कृतिक आयोजन',
];

$translateCat = static function (string $cat) use ($isHi, $hiCategoryMap): string {
    return $isHi ? ($hiCategoryMap[$cat] ?? $cat) : $cat;
};

// Build dynamic category list with counts from live DB records
$catCounts = [];
foreach ($galleryPosts as $gp) {
    $rawCat = trim((string) ($gp['category'] ?? 'General')) ?: 'General';
    $catCounts[$rawCat] = ($catCounts[$rawCat] ?? 0) + 1;
}

$fallbackImgRel = 'assets/images/gallery/classroom-session.webp';
$fallbackImgUrl = $app->url($fallbackImgRel);
$publicDiskBase = rtrim($app->baseDir(), '/\\') . '/public/';
$totalPhotos = count($galleryPosts);
?>

<section class="pub-section border-bottom" id="sec-press-news">
  <div class="container">
    <?php if (!empty($announcements)): ?>
      <div class="mb-4 pb-2">
        <?php foreach ($announcements as $ann): ?>
          <div class="p-3 p-md-4 rounded border d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: #FBF3E9; border-color: #EBD1B0 !important;">
            <div style="max-width: 780px;">
              <span class="badge rounded-pill mb-1" style="background: #E5F3F0; color: #0F6A62; border: 1px solid #B8E0D8; font-size: 0.72rem;">
                <?= View::e($translateCat((string) ($ann['category'] ?? 'Notice'))) ?>
              </span>
              <h2 class="h6 fw-bold mb-1" style="color: #252525;"><?= View::e(Translator::bi($ann['title_en'], $ann['title_hi'])) ?></h2>
              <p class="small text-muted mb-0"><?= View::e(Translator::bi($ann['summary_en'], $ann['summary_hi'])) ?></p>
            </div>
            <?php if (!empty($ann['published_at'])): ?>
              <span class="small font-monospace text-muted"><?= View::e($ann['published_at']) ?></span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
      <div>
        <div class="pub-kicker"><?= $isHi ? 'प्रेस एवं घोषणाएँ' : 'Press & Announcements' ?></div>
        <h2 class="pub-h2 mb-0" style="font-size:1.65rem;"><?= $isHi ? 'ताज़ा समाचार एवं मुख्य झलकियाँ' : 'Foundation News & Updates' ?></h2>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach ($newsPosts as $post):
        $nTitle = Translator::bi($post['title_en'], $post['title_hi']);
        $nSummary = Translator::bi($post['summary_en'], $post['summary_hi']);
        $nRel = (string) ($post['image_path'] ?: 'assets/images/courses/it-classroom.webp');
        $nUrl = $app->url($nRel);
      ?>
        <div class="col-md-4 reveal">
          <div class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($nUrl) ?>"
                   alt="<?= View::e($nTitle) ?>"
                   loading="lazy"
                   decoding="async"
                   onerror="this.onerror=null;this.src='<?= View::e($fallbackImgUrl) ?>';">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between small text-muted mb-2">
                <span class="fw-bold" style="color:#A85E18;"><?= View::e($translateCat((string) $post['category'])) ?></span>
                <span><?= View::e($post['published_at']) ?></span>
              </div>
              <h3 class="h5 fw-bold mb-2" style="font-size:1.05rem; color: #252525;"><?= View::e($nTitle) ?></h3>
              <p class="small text-muted mb-0 flex-grow-1"><?= View::e($nSummary) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="pub-section pub-section-tinted" id="sec-photo-gallery">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
      <div style="max-width: 700px;">
        <div class="pub-kicker"><?= $isHi ? 'दृश्य संग्रह' : 'Visual Archive' ?></div>
        <h2 class="pub-h2 mb-2" style="font-size:1.65rem;"><?= $isHi ? 'संस्थागत एवं सामुदायिक कार्य गैलरी' : 'Institutional & Field Activity Photo Gallery' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'बड़ा दृश्य, श्रेणी विवरण और कीबोर्ड/स्वाइप नेविगेशन (पिछला-अगला) देखने के लिए किसी भी चित्र पर क्लिक करें।'
              : 'Explore educational initiatives, health camps, women empowerment workshops, plantation drives, and academic milestones. Click any photograph for full-screen preview with next/previous navigation.' ?>
        </p>
      </div>
      <div class="small fw-semibold px-3 py-2 rounded-pill border" style="background: #FFFFFF; border-color: #E5D6C3 !important; color: #252525;" id="galleryCountStatus" aria-live="polite">
        <?= $isHi ? "प्रदर्शित चित्र: {$totalPhotos} / {$totalPhotos}" : "Showing {$totalPhotos} of {$totalPhotos} photographs" ?>
      </div>
    </div>

    <!-- Category Filter Bar -->
    <div class="pub-gallery-filters mb-4" role="tablist" aria-label="<?= $isHi ? 'गैलरी श्रेणी फ़िल्टर' : 'Gallery Category Filter' ?>">
      <button type="button"
              class="pub-gallery-filter-btn is-active"
              data-gallery-filter="all"
              aria-pressed="true">
        <span><?= $isHi ? 'सभी श्रेणियाँ' : 'All Photos' ?></span>
        <span class="pub-gallery-filter-count"><?= $totalPhotos ?></span>
      </button>
      <?php foreach ($catCounts as $rawCat => $cnt): ?>
        <button type="button"
                class="pub-gallery-filter-btn"
                data-gallery-filter="<?= View::e($rawCat) ?>"
                aria-pressed="false">
          <span><?= View::e($translateCat($rawCat)) ?></span>
          <span class="pub-gallery-filter-count"><?= (int) $cnt ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Responsive Gallery Grid -->
    <div class="row g-3 g-lg-4" id="pubGalleryGrid">
      <?php foreach ($galleryPosts as $idx => $g):
        $rawCat = trim((string) ($g['category'] ?? 'General')) ?: 'General';
        $catText = $translateCat($rawCat);
        $gTitle = Translator::bi($g['title_en'], $g['title_hi']);
        $gSummary = Translator::bi($g['summary_en'], $g['summary_hi']);
        $relPath = ltrim((string) ($g['image_path'] ?: $fallbackImgRel), '/');
        $encodedRelPath = implode('/', array_map('rawurlencode', explode('/', $relPath)));
        $fullUrl = $app->url($encodedRelPath);

        $fsOrig = $publicDiskBase . $relPath;
        $natInfo = is_file($fsOrig) ? @getimagesize($fsOrig) : false;
        $natW = ($natInfo && !empty($natInfo[0])) ? (int) $natInfo[0] : 1200;
        $natH = ($natInfo && !empty($natInfo[1])) ? (int) $natInfo[1] : 900;
        $isPortrait = $natH > $natW;
        $isPosterAsset = $isPortrait || str_ends_with(strtolower($relPath), '.jpeg');

        // Check for responsive 640w WebP variant on disk
        $dotPos = strrpos($relPath, '.');
        $thumbRel = $dotPos !== false ? substr($relPath, 0, $dotPos) . '-640w.webp' : '';
        $hasThumb = $thumbRel !== '' && is_file($publicDiskBase . $thumbRel);
        $encodedThumbRel = $hasThumb ? implode('/', array_map('rawurlencode', explode('/', $thumbRel))) : '';
        $srcSetAttr = $hasThumb ? ($app->url($encodedThumbRel) . ' 640w, ' . $fullUrl . ' 1200w') : '';
        $loadingMode = $idx < 3 ? 'eager' : 'lazy';
      ?>
        <div class="col-sm-6 col-lg-4 pub-gallery-item reveal" data-item-category="<?= View::e($rawCat) ?>">
          <div class="pub-gallery-tile <?= $isPosterAsset ? 'is-poster-fit' : '' ?>"
               role="button"
               tabindex="0"
               aria-label="<?= View::e(($isHi ? 'चित्र बड़ा देखें: ' : 'Expand photograph: ') . $gTitle) ?>"
               data-gallery-group="main-gallery"
               data-gallery-src="<?= View::e($fullUrl) ?>"
               data-gallery-title="<?= View::e($gTitle) ?>"
               data-gallery-caption="<?= View::e($gSummary) ?>"
               data-gallery-category="<?= View::e($catText) ?>">
            <span class="pub-gallery-chip"><?= View::e($catText) ?></span>
            <span class="pub-gallery-zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
            <img src="<?= View::e($hasThumb ? $app->url($encodedThumbRel) : $fullUrl) ?>"
                 <?php if ($srcSetAttr !== ''): ?>
                   srcset="<?= View::e($srcSetAttr) ?>"
                   sizes="(max-width: 575px) 94vw, (max-width: 991px) 46vw, 31vw"
                 <?php endif; ?>
                 width="<?= $natW ?>"
                 height="<?= $natH ?>"
                 alt="<?= View::e($gTitle . ' — ' . $catText) ?>"
                 loading="<?= $loadingMode ?>"
                 decoding="async"
                 onerror="this.onerror=null;this.removeAttribute('srcset');this.src='<?= View::e($fallbackImgUrl) ?>';">
            <div class="pub-gallery-caption">
              <div class="small fw-bold text-white mb-1"><?= View::e($gTitle) ?></div>
              <?php if ($gSummary !== ''): ?>
                <div class="pub-gallery-summary"><?= View::e($gSummary) ?></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="pubGalleryEmpty" class="alert alert-secondary mt-4 d-none text-center">
      <?= $isHi ? 'इस श्रेणी में वर्तमान में कोई चित्र उपलब्ध नहीं है।' : 'No photographs found for the selected category.' ?>
    </div>

    <p class="small text-muted mt-4 mb-0 text-center opacity-75">
      <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
      <?= $isHi
          ? 'नोट: इस संग्रह में संस्था की वास्तविक गतिविधियों के साथ शिक्षा, स्वास्थ्य, महिला कौशल विकास एवं पर्यावरण संरक्षण से जुड़े प्रामाणिक प्रतिनिधि दृश्य शामिल हैं।'
          : 'Note: This curated media archive combines institutional visuals with representative community outreach photography reflecting Yuva Shakti’s core mission pillars.' ?>
    </p>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = Array.from(document.querySelectorAll('[data-gallery-filter]'));
    const items = Array.from(document.querySelectorAll('.pub-gallery-item'));
    const countStatus = document.getElementById('galleryCountStatus');
    const emptyBox = document.getElementById('pubGalleryEmpty');
    const totalCount = items.length;
    const isHiMode = <?= $isHi ? 'true' : 'false' ?>;

    if (!filterButtons.length || !items.length) return;

    const applyFilter = (selectedCat) => {
      let visibleCount = 0;
      items.forEach((item, idx) => {
        const itemCat = item.getAttribute('data-item-category') || '';
        const match = selectedCat === 'all' || itemCat === selectedCat;
        if (match) {
          item.classList.remove('d-none', 'is-reveal-pending', 'is-filtering-in');
          item.classList.add('is-visible');
          void item.offsetWidth;
          item.style.animationDelay = `${Math.min(visibleCount * 35, 240)}ms`;
          item.classList.add('is-filtering-in');
          visibleCount++;
        } else {
          item.classList.add('d-none');
          item.classList.remove('is-filtering-in');
        }
      });

      filterButtons.forEach((btn) => {
        const isCurrent = btn.getAttribute('data-gallery-filter') === selectedCat;
        btn.classList.toggle('is-active', isCurrent);
        btn.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
      });

      if (countStatus) {
        countStatus.textContent = isHiMode
          ? `प्रदर्शित चित्र: ${visibleCount} / ${totalCount}`
          : `Showing ${visibleCount} of ${totalCount} photographs`;
      }
      if (emptyBox) {
        emptyBox.classList.toggle('d-none', visibleCount > 0);
      }
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        applyFilter(btn.getAttribute('data-gallery-filter') || 'all');
      });
    });
  });
</script>
