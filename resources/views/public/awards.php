<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => count($awardCategories) . ' Authorised Categories',
    'title' => $isHi ? 'पुरस्कार, फ़ेलोशिप एवं सम्मान' : 'Awards, Fellowships & Recognitions',
    'subtitle' => 'Honouring excellence in education, research, innovation, youth leadership, and social service.',
    'sectionLabel' => $isHi ? 'अनुसंधान' : 'Research',
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="pub-card p-4">
          <img src="<?= View::e($app->asset('images/awards/awards-ceremony.webp')) ?>" alt="YSERF Awards Ceremony" class="img-fluid rounded mb-3" loading="lazy">
          <h4 class="fw-bold mb-1" style="color:var(--pub-navy);">Submit Award / Fellowship Nomination</h4>
          <p class="small text-muted mb-3">Nominations are evaluated by the Jury Committee and recorded in the central registry.</p>
          <form id="publicAwardForm" class="d-grid gap-3">
            <div>
              <label for="awd-nominee" class="form-label small fw-bold">Nominee Name *</label>
              <input type="text" id="awd-nominee" class="form-control" required placeholder="e.g. Dr. Arvind Chaturvedi">
            </div>
            <div>
              <label for="awd-email" class="form-label small fw-bold">Contact Email *</label>
              <input type="email" id="awd-email" class="form-control" required placeholder="nominee@example.org">
            </div>
            <div>
              <label for="awd-cat" class="form-label small fw-bold">Award Category (<?= count($awardCategories) ?>) *</label>
              <select id="awd-cat" class="form-select" required>
                <?php foreach ($awardCategories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= View::e($cat['group_name'] . ' — ' . Translator::bi($cat['title_en'], $cat['title_hi'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="awd-citation" class="form-label small fw-bold">Citation / Achievements *</label>
              <textarea id="awd-citation" rows="3" class="form-control" required placeholder="Key contributions in education, research, or social welfare..."></textarea>
            </div>
            <div id="awd-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-gold">Submit Nomination</button>
          </form>
        </div>
      </div>

      <div class="col-lg-7 d-grid gap-4 align-content-start">
        <div class="pub-card p-4">
          <h4 class="fw-bold mb-3" style="color:var(--pub-navy);">Recent Awardees &amp; Verified Honours</h4>
          <div class="d-grid gap-3">
            <?php foreach ($awardees as $awd): ?>
              <div class="p-3 rounded border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1"><?= View::e(Translator::bi($awd['category_en'], $awd['category_hi'])) ?></span>
                  <div class="fw-bold text-dark"><?= View::e($awd['nominee_name']) ?></div>
                  <div class="small text-muted"><?= View::e($awd['citation']) ?></div>
                </div>
                <?php if (!empty($awd['certificate_serial'])): ?>
                  <a href="<?= View::e($app->url('index.php?page=verify&serial=' . urlencode($awd['certificate_serial']))) ?>" class="btn btn-sm btn-outline-success">
                    <?= View::e($awd['certificate_serial']) ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="pub-card p-4">
          <h5 class="fw-bold mb-3" style="color:var(--pub-navy);">All <?= count($awardCategories) ?> Authorised Trust Deed Award &amp; Honour Categories</h5>
          <div class="row g-2">
            <?php foreach ($awardCategories as $cat): ?>
              <div class="col-sm-6">
                <div class="p-2 rounded bg-light border small fw-semibold">
                  <i class="bi bi-award text-warning me-1"></i><?= View::e(Translator::bi($cat['title_en'], $cat['title_hi'])) ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('publicAwardForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('awd-feedback');
    box.className = 'alert d-none';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=award_nominate')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          categoryId: document.getElementById('awd-cat').value,
          nomineeName: document.getElementById('awd-nominee').value,
          email: document.getElementById('awd-email').value,
          citation: document.getElementById('awd-citation').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Nomination failed.');
      box.className = 'alert alert-success';
      box.textContent = data.message;
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
