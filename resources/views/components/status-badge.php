<?php

use Yserf\Core\View;

$status = strtolower(trim((string) ($status ?? 'pending')));
$map = [
    'active' => 'bg-success-subtle text-success border-success-subtle',
    'published' => 'bg-success-subtle text-success border-success-subtle',
    'approved' => 'bg-success-subtle text-success border-success-subtle',
    'issued' => 'bg-success-subtle text-success border-success-subtle',
    'paid' => 'bg-success-subtle text-success border-success-subtle',
    'completed' => 'bg-success-subtle text-success border-success-subtle',
    'awarded' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
    'open' => 'bg-primary-subtle text-primary border-primary-subtle',
    'submitted' => 'bg-info-subtle text-info-emphasis border-info-subtle',
    'pending' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
    'under_review' => 'bg-info-subtle text-info-emphasis border-info-subtle',
    'revoked' => 'bg-danger-subtle text-danger border-danger-subtle',
    'rejected' => 'bg-danger-subtle text-danger border-danger-subtle',
    'suspended' => 'bg-danger-subtle text-danger border-danger-subtle',
];
$cls = $map[$status] ?? 'bg-secondary-subtle text-secondary border-secondary-subtle';
?>
<span class="badge rounded-pill border px-2.5 py-1 text-capitalize <?= View::e($cls) ?>">
  <?= View::e(str_replace('_', ' ', $status)) ?>
</span>
