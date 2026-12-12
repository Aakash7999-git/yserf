<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'YSERF के 13 विभाग एवं वेबसाइट अनुभाग' : '13 Departments & Website Sections' ?></h1>
    <p class="text-light opacity-75 mb-0"><?= $isHi ? 'शिक्षा, अनुसंधान, कौशल विकास, स्वास्थ्य, पर्यावरण और समाज कल्याण के 13 प्रमुख प्रभाग।' : 'Complete directory mapping YSERF departments to institutional programmes and welfare action.' ?></p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3 align-items-center mb-4">
      <div class="col-md-7">
        <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter Departments">
          <button type="button" class="btn btn-sm btn-yserf-primary dept-cluster-btn" data-cluster="ALL">All (13)</button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Education & Tech">Education &amp; Tech</button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Social & Health">Social &amp; Health</button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Rural & Green">Rural &amp; Green</button>
          <button type="button" class="btn btn-sm btn-outline-secondary dept-cluster-btn" data-cluster="Youth & Awards">Youth &amp; Awards</button>
        </div>
      </div>
      <div class="col-md-5">
        <input type="search" id="deptSearchInput" class="form-control" placeholder="<?= $isHi ? 'विभाग खोजें...' : 'Search department name or section...' ?>">
      </div>
    </div>

    <div class="row g-4 mb-5" id="departmentsGrid">
      <?php foreach ($departments as $dept): ?>
        <div class="col-md-6 col-lg-4 dept-item"
             id="dept-<?= View::e($dept['code']) ?>"
             data-cluster="<?= View::e($dept['cluster_group']) ?>"
             data-search="<?= View::e(strtolower($dept['name_en'] . ' ' . $dept['name_hi'] . ' ' . $dept['website_section_en'] . ' ' . $dept['summary_en'])) ?>">
          <div class="yserf-card h-100 d-flex flex-column">
            <div class="yserf-card-img-wrap">
              <img src="<?= View::e($app->url($dept['image_path'] ?: 'assets/images/departments/education.webp')) ?>" alt="<?= View::e($dept['name_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary-subtle text-primary"><?= View::e($dept['cluster_group']) ?></span>
                <span class="small text-muted font-monospace"><?= View::e($dept['code']) ?></span>
              </div>
              <h5 class="fw-bold text-yserf-navy mb-1"><?= View::e(Translator::bi($dept['name_en'], $dept['name_hi'])) ?></h5>
              <div class="small fw-semibold text-yserf-saffron mb-2"><?= View::e(Translator::bi($dept['website_section_en'], $dept['website_section_hi'])) ?></div>
              <p class="small text-muted mb-0 flex-grow-1"><?= View::e($dept['summary_en']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
      <div class="p-3 bg-light border-bottom fw-bold text-yserf-navy">विभाग एवं वेबसाइट सेक्शन तालिका (Department–Section Mapping Table)</div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-dark">
            <tr><th>#</th><th>Code</th><th>Department (विभाग)</th><th>Website Section</th><th>Cluster</th></tr>
          </thead>
          <tbody>
            <?php foreach ($departments as $idx => $d): ?>
              <tr>
                <td><?= $idx + 1 ?></td>
                <td class="font-monospace"><?= View::e($d['code']) ?></td>
                <td class="fw-bold"><?= View::e($d['name_en']) ?> <span class="text-muted fw-normal">(<?= View::e($d['name_hi']) ?>)</span></td>
                <td><?= View::e($d['website_section_en']) ?></td>
                <td><span class="badge bg-light text-dark border"><?= View::e($d['cluster_group']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<script>
  (function () {
    let activeCluster = 'ALL';
    const searchInput = document.getElementById('deptSearchInput');
    const items = document.querySelectorAll('.dept-item');
    const btns = document.querySelectorAll('.dept-cluster-btn');

    function applyFilter() {
      const q = (searchInput.value || '').trim().toLowerCase();
      items.forEach((el) => {
        const matchCluster = activeCluster === 'ALL' || el.dataset.cluster === activeCluster;
        const matchSearch = !q || (el.dataset.search || '').includes(q);
        el.classList.toggle('d-none', !(matchCluster && matchSearch));
      });
    }

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCluster = btn.dataset.cluster;
        btns.forEach((b) => {
          b.className = b === btn ? 'btn btn-sm btn-yserf-primary dept-cluster-btn' : 'btn btn-sm btn-outline-secondary dept-cluster-btn';
        });
        applyFilter();
      });
    });
    searchInput?.addEventListener('input', applyFilter);
  }());
</script>
