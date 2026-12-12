<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$categories = [];
foreach ($courses as $c) {
    $categories[$c['category_en']] = $c['category_hi'] ?: $c['category_en'];
}
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2">73 Courses &bull; 8 Specialised Categories</span>
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'पाठ्यक्रम एवं प्रमाणपत्र कार्यक्रम' : 'Courses & Certificate Programs' ?></h1>
    <p class="text-light opacity-75 mb-0">Filter across all 8 tracks, inspect duration and eligibility, and apply directly online.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3 align-items-center mb-4">
      <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-1.5" id="courseCategoryTabs">
          <button type="button" class="btn btn-sm btn-yserf-primary course-cat-btn" data-cat="ALL">All (<?= count($courses) ?>)</button>
          <?php foreach ($categories as $en => $hi): ?>
            <button type="button" class="btn btn-sm btn-outline-secondary course-cat-btn" data-cat="<?= View::e($en) ?>">
              <?= View::e($isHi ? $hi : $en) ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-4">
        <input type="search" id="courseSearchInput" class="form-control" placeholder="Search Python, Tally, SPSS, Tailoring...">
      </div>
    </div>

    <div class="row g-4" id="coursesGrid">
      <?php foreach ($courses as $course): ?>
        <div class="col-md-6 col-lg-4 course-item"
             data-cat="<?= View::e($course['category_en']) ?>"
             data-search="<?= View::e(strtolower($course['title_en'] . ' ' . $course['category_en'] . ' ' . $course['code'] . ' ' . $course['faculty_name'])) ?>">
          <div class="yserf-card h-100 d-flex flex-column">
            <div class="yserf-card-img-wrap">
              <img src="<?= View::e($app->url($course['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($course['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle text-truncate" style="max-width:72%;">
                  <?= View::e($isHi ? ($course['category_hi'] ?: $course['category_en']) : $course['category_en']) ?>
                </span>
                <small class="font-monospace text-muted"><?= View::e($course['code']) ?></small>
              </div>
              <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e($course['title_en']) ?></h5>
              <div class="small text-muted d-grid gap-1 mb-3">
                <div><i class="bi bi-clock me-1 text-yserf-gold"></i><strong>Duration:</strong> <?= View::e($course['duration']) ?></div>
                <div><i class="bi bi-mortarboard me-1 text-yserf-gold"></i><strong>Eligibility:</strong> <?= View::e($course['eligibility']) ?></div>
                <div><i class="bi bi-person me-1 text-yserf-gold"></i><strong>Faculty:</strong> <?= View::e($course['faculty_name'] ?: 'YSERF Faculty') ?></div>
              </div>
              <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <div>
                  <span class="fw-bolder fs-5 text-yserf-navy">₹<?= number_format((float) $course['fees']) ?></span>
                </div>
                <a href="<?= View::e($app->url('index.php?page=admissions&course_id=' . (int) $course['id'])) ?>" class="btn btn-yserf-primary btn-sm">
                  <?= View::e(Translator::get('cta_apply_now')) ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
  (function () {
    let activeCat = 'ALL';
    const search = document.getElementById('courseSearchInput');
    const items = document.querySelectorAll('.course-item');
    const btns = document.querySelectorAll('.course-cat-btn');

    function filter() {
      const q = (search.value || '').trim().toLowerCase();
      items.forEach((el) => {
        const okCat = activeCat === 'ALL' || el.dataset.cat === activeCat;
        const okQ = !q || (el.dataset.search || '').includes(q);
        el.classList.toggle('d-none', !(okCat && okQ));
      });
    }

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCat = btn.dataset.cat;
        btns.forEach((b) => {
          b.className = b === btn ? 'btn btn-sm btn-yserf-primary course-cat-btn' : 'btn btn-sm btn-outline-secondary course-cat-btn';
        });
        filter();
      });
    });
    search?.addEventListener('input', filter);
  }());
</script>
