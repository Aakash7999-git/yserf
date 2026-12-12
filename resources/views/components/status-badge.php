<?php

use Yserf\Core\View;

$status = strtolower(trim((string) ($status ?? 'pending')));
$map = [
    'active' => 'erp-badge-success',
    'published' => 'erp-badge-success',
    'approved' => 'erp-badge-success',
    'issued' => 'erp-badge-success',
    'paid' => 'erp-badge-success',
    'completed' => 'erp-badge-success',
    'awarded' => 'erp-badge-warning',
    'open' => 'erp-badge-info',
    'submitted' => 'erp-badge-info',
    'under_review' => 'erp-badge-info',
    'pending' => 'erp-badge-warning',
    'pending_approval' => 'erp-badge-warning',
    'pending_verification' => 'erp-badge-warning',
    'revoked' => 'erp-badge-danger',
    'rejected' => 'erp-badge-danger',
    'suspended' => 'erp-badge-danger',
    'locked' => 'erp-badge-danger',
];
$cls = $map[$status] ?? 'erp-badge-neutral';
?>
<span class="erp-badge text-capitalize <?= View::e($cls) ?>">
  <?= View::e(str_replace('_', ' ', $status)) ?>
</span>
