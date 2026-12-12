<?php

use Yserf\Core\View;

?>
<div class="text-center p-5 bg-white rounded-4 border border-dashed">
  <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3" style="width:56px;height:56px;">
    <i class="bi <?= View::e($icon ?? 'bi-inbox') ?> fs-4"></i>
  </div>
  <h5 class="fw-bold text-dark mb-1"><?= View::e($title ?? 'No records available') ?></h5>
  <p class="text-muted small mb-0"><?= View::e($message ?? 'Records added in this module will appear here.') ?></p>
</div>
