<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= View::e($flash['type']) ?> alert-dismissible fade show py-2 small" style="border-radius:4px;" role="alert">
    <?= View::e($flash['text']) ?>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<!-- Compact Workspace Header & Quick Actions -->
<div class="erp-panel p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div>
    <div class="fw-semibold" style="color:var(--erp-primary);font-size:0.95rem;">
      <?= View::e($isHi ? ($user['role_name_hi'] ?? $user['role_name']) : $user['role_name']) ?>
    </div>
    <div class="small" style="color:var(--erp-muted);"><?= View::e($dashboard['role_context']) ?></div>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <?php foreach ($dashboard['quick_actions'] as $qa): ?>
      <a href="<?= View::e($app->url($qa['href'])) ?>" class="btn btn-sm btn-erp-primary">
        <i class="bi <?= View::e($qa['icon']) ?> me-1"></i><?= View::e($qa['label']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- Live Scoped Database KPIs -->
<div class="row g-3 mb-4">
  <?php foreach ($dashboard['stats'] as $kpi): ?>
    <div class="col-6 col-md-4 col-xl-2">
      <a href="<?= View::e($app->url($kpi['href'])) ?>" class="erp-kpi-card text-decoration-none">
        <div class="erp-kpi-label text-truncate"><?= View::e($kpi['label']) ?></div>
        <div class="erp-kpi-value"><?= View::e((string) $kpi['value']) ?></div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<!-- Operational Queues -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="erp-panel">
      <div class="px-3 py-2.5 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--erp-border) !important;">
        <h2 class="h6 fw-semibold mb-0" style="color:var(--erp-primary);">Assigned Tasks</h2>
        <span class="small" style="color:var(--erp-muted);"><?= count($dashboard['tasks']) ?> items</span>
      </div>
      <?php if (empty($dashboard['tasks'])): ?>
        <div class="p-4 small" style="color:var(--erp-muted);">No pending tasks assigned to your current workspace.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Task</th>
                <th>Priority</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dashboard['tasks'] as $task): ?>
                <tr>
                  <td class="fw-medium"><?= View::e($task['title']) ?></td>
                  <td><span class="erp-badge erp-badge-neutral"><?= View::e($task['priority'] ?? 'normal') ?></span></td>
                  <td><?php $status = $task['status']; View::partial('components/status-badge', ['status' => $status]); ?></td>
                  <td class="text-end">
                    <a href="<?= View::e($app->url($task['action_url'] ?: 'portal.php')) ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" style="border-radius:4px;">Open</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="erp-panel">
      <div class="px-3 py-2.5 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--erp-border) !important;">
        <h2 class="h6 fw-semibold mb-0" style="color:var(--erp-primary);">Recent Activity</h2>
        <span class="small" style="color:var(--erp-muted);">Audit Log</span>
      </div>
      <?php if (empty($dashboard['recent_activity'])): ?>
        <div class="p-4 small" style="color:var(--erp-muted);">No recent audit events recorded for your scope.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Action</th>
                <th>Entity</th>
                <th>Actor</th>
                <th>Timestamp</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_slice($dashboard['recent_activity'], 0, 8) as $act): ?>
                <tr>
                  <td class="fw-medium"><?= View::e($act['action']) ?></td>
                  <td style="color:var(--erp-muted);"><?= View::e($act['entity_type']) ?></td>
                  <td><?= View::e($act['actor_name'] ?: 'System') ?></td>
                  <td class="small" style="color:var(--erp-muted);"><?= View::e($act['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
