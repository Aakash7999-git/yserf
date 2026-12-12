<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= View::e($flash['type']) ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
    <?= View::e($flash['text']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<!-- Role Welcome Banner -->
<div class="p-4 rounded-4 bg-yserf-navy text-white shadow-sm mb-4 position-relative overflow-hidden">
  <div class="row align-items-center g-3 position-relative z-1">
    <div class="col-md-8">
      <div class="small text-yserf-gold fw-bold text-uppercase mb-1" style="letter-spacing:0.08em;">
        <?= View::e($isHi ? ($user['role_name_hi'] ?? $user['role_name']) : $user['role_name']) ?> &bull; <?= date('D, d M Y') ?>
      </div>
      <h2 class="h3 fw-extrabold mb-1"><?= View::e(Translator::get('welcome_back')) ?>, <?= View::e($user['name']) ?></h2>
      <p class="small text-light opacity-75 mb-0"><?= View::e($dashboard['role_context']) ?></p>
    </div>
    <div class="col-md-4 text-md-end">
      <div class="d-flex flex-wrap justify-content-md-end gap-2">
        <?php foreach ($dashboard['quick_actions'] as $qa): ?>
          <a href="<?= View::e($app->url($qa['href'])) ?>" class="btn btn-sm btn-yserf-gold">
            <i class="bi <?= View::e($qa['icon']) ?> me-1"></i><?= View::e($qa['label']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Live Database KPI Grid -->
<div class="row g-3 mb-4">
  <?php foreach ($dashboard['stats'] as $kpi): ?>
    <div class="col-sm-6 col-xl-3">
      <a href="<?= View::e($app->url($kpi['href'])) ?>" class="kpi-card h-100">
        <div>
          <div class="small text-muted fw-semibold"><?= View::e($kpi['label']) ?></div>
          <div class="kpi-value fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e((string) $kpi['value']) ?></div>
        </div>
        <div class="kpi-icon tone-<?= View::e($kpi['tone']) ?>">
          <i class="bi <?= View::e($kpi['icon']) ?>"></i>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <!-- Interactive Chart.js Overview -->
  <div class="col-lg-7">
    <div class="yserf-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-yserf-navy mb-0"><?= View::e($dashboard['chart']['title'] ?? 'Institutional Overview') ?></h5>
        <span class="badge bg-success-subtle text-success">Live MySQL Data</span>
      </div>
      <div style="height: 270px;">
        <canvas id="roleDashboardChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Pending Tasks & Recent Activity -->
  <div class="col-lg-5 d-grid gap-4">
    <div class="yserf-card p-4">
      <h6 class="fw-bold text-yserf-navy mb-3"><i class="bi bi-check2-square text-yserf-saffron me-2"></i>Pending Tasks</h6>
      <?php if (empty($dashboard['tasks'])): ?>
        <p class="small text-muted mb-0">No pending tasks assigned to your current workspace.</p>
      <?php else: ?>
        <div class="d-grid gap-2">
          <?php foreach ($dashboard['tasks'] as $task): ?>
            <a href="<?= View::e($app->url($task['action_url'] ?: 'portal.php')) ?>" class="p-2.5 rounded-3 border bg-light text-decoration-none text-dark d-flex justify-content-between align-items-center gap-2">
              <div class="small fw-semibold"><?= View::e($task['title']) ?></div>
              <?php $status = $task['status']; View::partial('components/status-badge', ['status' => $status]); ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="yserf-card p-4">
      <h6 class="fw-bold text-yserf-navy mb-3"><i class="bi bi-clock-history text-yserf-gold me-2"></i>Recent Audit Activity</h6>
      <?php if (empty($dashboard['recent_activity'])): ?>
        <p class="small text-muted mb-0">No recent audit events recorded yet.</p>
      <?php else: ?>
        <div class="d-grid gap-2">
          <?php foreach (array_slice($dashboard['recent_activity'], 0, 5) as $act): ?>
            <div class="small border-bottom pb-2">
              <div class="fw-semibold text-dark"><?= View::e($act['action']) ?> <span class="text-muted fw-normal">on <?= View::e($act['entity_type']) ?></span></div>
              <div class="text-muted" style="font-size:0.74rem;"><?= View::e($act['actor_name'] ?: 'System') ?> &bull; <?= View::e($act['created_at']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('roleDashboardChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($dashboard['chart']['labels'] ?? []) ?>,
        datasets: [{
          label: 'Count / Value',
          data: <?= json_encode($dashboard['chart']['values'] ?? []) ?>,
          backgroundColor: ['#0f1e36', '#c9a227', '#15803d', '#e07a16', '#27416f', '#16a34a'],
          borderRadius: 8,
          maxBarThickness: 44
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });
  });
</script>
