<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'कार्यक्रम एवं संगोष्ठी' : 'Academic & Community Gatherings',
    'title' => $isHi ? 'एफडीपी, कार्यशालाएँ, संगोष्ठी एवं सम्मेलन' : 'FDPs, Workshops, Seminars & Conferences',
    'subtitle' => 'Register online for upcoming faculty development programs, symposia, and skill workshops.',
    'sectionLabel' => $isHi ? 'अनुसंधान' : 'Research',
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7 d-grid gap-4 align-content-start">
        <?php foreach ($events as $evt): ?>
          <div id="event-<?= (int) $evt['id'] ?>" class="pub-card">
            <div class="row g-0">
              <div class="col-md-5">
                <img src="<?= View::e($app->url($evt['image_path'] ?: 'assets/images/events/conference-fdp.webp')) ?>" alt="<?= View::e($evt['title_en']) ?>" class="w-100 h-100 object-fit-cover" style="min-height:190px;" loading="lazy">
              </div>
              <div class="col-md-7 p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle text-uppercase"><?= View::e($evt['event_type']) ?></span>
                  <span class="badge bg-success-subtle text-success"><?= (int) $evt['seats_available'] ?> seats left</span>
                </div>
                <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e(Translator::bi($evt['title_en'], $evt['title_hi'])) ?></h5>
                <div class="small text-muted d-grid gap-1">
                  <div><i class="bi bi-calendar3 me-1"></i><?= View::e($evt['schedule_text']) ?></div>
                  <div><i class="bi bi-geo-alt me-1"></i><?= View::e($evt['venue']) ?></div>
                  <div><i class="bi bi-person-badge me-1"></i>Coordinator: <?= View::e($evt['coordinator_name']) ?></div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="col-lg-5">
        <div class="pub-card p-4 position-sticky" style="top: 90px;">
          <h4 class="fw-bold mb-1" style="color:var(--pub-navy);">Event / FDP Registration</h4>
          <p class="small text-muted mb-3">Reserve your seat and link your participation record.</p>
          <form id="publicEventRegForm" class="d-grid gap-3">
            <div>
              <label for="evt-select" class="form-label small fw-bold">Select Program *</label>
              <select id="evt-select" class="form-select" required>
                <?php foreach ($events as $evt): ?>
                  <option value="<?= (int) $evt['id'] ?>"><?= View::e(strtoupper($evt['event_type']) . ': ' . $evt['title_en']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="evt-name" class="form-label small fw-bold">Participant Name *</label>
              <input type="text" id="evt-name" class="form-control" required placeholder="e.g. Dr. Raghavendra Mishra">
            </div>
            <div>
              <label for="evt-email" class="form-label small fw-bold">Email Address *</label>
              <input type="email" id="evt-email" class="form-control" required placeholder="participant@example.org">
            </div>
            <div>
              <label for="evt-phone" class="form-label small fw-bold">Phone Number</label>
              <input type="tel" id="evt-phone" class="form-control" placeholder="+91 98390 12345">
            </div>
            <div>
              <label for="evt-role" class="form-label small fw-bold">Participation Role</label>
              <select id="evt-role" class="form-select">
                <option value="Delegate / Participant">Delegate / Participant</option>
                <option value="Paper Presenter">Paper Presenter</option>
                <option value="Faculty Trainee">Faculty Trainee</option>
              </select>
            </div>
            <div id="evt-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy">Register Now</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('publicEventRegForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('evt-feedback');
    box.className = 'alert d-none';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=event_register')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          eventId: document.getElementById('evt-select').value,
          participantName: document.getElementById('evt-name').value,
          email: document.getElementById('evt-email').value,
          phone: document.getElementById('evt-phone').value,
          roleType: document.getElementById('evt-role').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Registration failed.');
      box.className = 'alert alert-success';
      box.textContent = data.message;
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
