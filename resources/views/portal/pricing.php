<?php

use Yserf\Core\App;
use Yserf\Core\View;
use Yserf\Permissions;
use Yserf\Services\PricingService;

$app = App::get();
$d = $moduleData;
$s = $activeSection ?: 'courses';
$courses = $d['courses'] ?? [];
$programs = $d['programs'] ?? [];
$promotions = $d['promotions'] ?? [];
$departments = $d['departments'] ?? [];
$categories = $d['categories'] ?? [];
$canManage = Permissions::can($pdo, (int) $user['role_id'], 'fees.manage')
    || Permissions::can($pdo, (int) $user['role_id'], 'academic.manage');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div class="btn-group" role="group" aria-label="Pricing Sections">
    <a href="<?= View::e($app->url('portal.php?module=pricing&section=courses')) ?>" class="btn btn-sm <?= $s === 'courses' ? 'btn-primary' : 'btn-outline-primary' ?>">
      <i class="bi bi-tag me-1"></i>Course &amp; Cert Pricing (<?= count($courses) ?>)
    </a>
    <a href="<?= View::e($app->url('portal.php?module=pricing&section=programs')) ?>" class="btn btn-sm <?= $s === 'programs' ? 'btn-primary' : 'btn-outline-primary' ?>">
      <i class="bi bi-layers me-1"></i>Programs &amp; Bundles (<?= count($programs) ?>)
    </a>
    <a href="<?= View::e($app->url('portal.php?module=pricing&section=promotions')) ?>" class="btn btn-sm <?= $s === 'promotions' ? 'btn-primary' : 'btn-outline-primary' ?>">
      <i class="bi bi-percent me-1"></i>Discounts &amp; Scholarships (<?= count($promotions) ?>)
    </a>
  </div>
  <a href="<?= View::e($app->url('index.php?page=programs#sec-course-catalog')) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-box-arrow-up-right me-1"></i>Preview Live Public Pricing
  </a>
</div>

<?php if ($s === 'courses'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="yserf-card p-4 sticky-top" style="top: 1rem;">
        <h5 class="fw-bold text-yserf-navy mb-1">Edit Course &amp; Certification Pricing</h5>
        <p class="small text-muted mb-3">Select any course from the right table or below. Historical student payments remain untouched.</p>

        <form method="post" class="d-grid gap-2.5" id="adminCoursePricingForm">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_course_pricing">
          <input type="hidden" name="course_id" id="cp-course-id" value="<?= !empty($courses) ? (int) $courses[0]['id'] : 0 ?>">

          <div>
            <label class="form-label small fw-bold">Selected Course</label>
            <input type="text" id="cp-course-label" class="form-control form-control-sm fw-bold bg-light" readonly value="<?= !empty($courses) ? View::e($courses[0]['code'] . ' — ' . $courses[0]['title_en']) : '' ?>">
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Skill Level</label>
              <select name="skill_level" id="cp-skill-level" class="form-select form-select-sm">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Study Hours</label>
              <input type="number" name="duration_hours" id="cp-hours" class="form-control form-control-sm" min="1" value="120" required>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Duration Label</label>
              <input type="text" name="duration" id="cp-duration" class="form-control form-control-sm" value="3 Months" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Catalog Status</label>
              <select name="status" id="cp-status" class="form-select form-select-sm">
                <option value="published">Published</option>
                <option value="draft">Draft (Hidden)</option>
              </select>
            </div>
          </div>

          <div class="form-check form-switch my-1">
            <input class="form-check-input" type="checkbox" name="is_free" value="1" id="cp-is-free">
            <label class="form-check-label small fw-bold text-success" for="cp-is-free">Mark Course Tuition FREE (displays FREE)</label>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Course Base Fee (₹)</label>
              <input type="number" name="base_fee" id="cp-base-fee" class="form-control form-control-sm" min="0" step="10" value="1250" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Enrollment Fee (₹)</label>
              <input type="number" name="enrollment_fee" id="cp-enroll-fee" class="form-control form-control-sm" min="0" step="10" value="100" required>
            </div>
          </div>

          <hr class="my-1">
          <div>
            <label class="form-label small fw-bold">Certification Pricing Model</label>
            <select name="certification_mode" id="cp-cert-mode" class="form-select form-select-sm">
              <option value="paid_optional">Paid Optional (Separate Cert Fees)</option>
              <option value="included">Included in Course Fee (No Double Charge)</option>
              <option value="premium_only">Premium Certification Package</option>
              <option value="not_applicable">No Certification</option>
            </select>
          </div>

          <div class="row g-2" id="cp-cert-fields">
            <div class="col-4">
              <label class="form-label small fw-bold" style="font-size:0.72rem;">Exam (₹)</label>
              <input type="number" name="cert_exam_fee" id="cp-cert-exam" class="form-control form-control-sm" min="0" step="10" value="250">
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold" style="font-size:0.72rem;">Issuance (₹)</label>
              <input type="number" name="cert_issuance_fee" id="cp-cert-iss" class="form-control form-control-sm" min="0" step="10" value="150">
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold" style="font-size:0.72rem;">Practical (₹)</label>
              <input type="number" name="practical_assessment_fee" id="cp-cert-prac" class="form-control form-control-sm" min="0" step="10" value="0">
            </div>
          </div>

          <div class="row g-2 align-items-center">
            <div class="col-6">
              <label class="form-label small fw-bold">Package Savings %</label>
              <input type="number" name="package_discount_pct" id="cp-pkg-disc" class="form-control form-control-sm" min="0" max="50" step="1" value="10">
            </div>
            <div class="col-6 pt-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="pricing_active" value="1" id="cp-pricing-active" checked>
                <label class="form-check-label small fw-bold" for="cp-pricing-active">Pricing Active</label>
              </div>
            </div>
          </div>

          <div>
            <label class="form-label small fw-bold">Value / Curriculum Notes</label>
            <input type="text" name="pricing_notes" id="cp-notes" class="form-control form-control-sm" maxlength="255">
          </div>

          <button type="submit" class="btn btn-yserf-primary btn-sm mt-1" <?= !$canManage ? 'disabled' : '' ?>>
            <i class="bi bi-save me-1"></i>Save Course Pricing
          </button>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">All Courses Dynamic Price Matrix (<?= count($courses) ?>)</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small yserf-datatable">
            <thead class="table-light">
              <tr>
                <th>Code</th>
                <th>Course &amp; Level</th>
                <th>Course Fee</th>
                <th>Cert Model</th>
                <th>Package</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($courses as $c):
                $p = $c['pricing'];
                $payload = [
                    'id' => (int) $c['id'],
                    'label' => $c['code'] . ' — ' . $c['title_en'],
                    'skill_level' => $c['skill_level'],
                    'duration' => $c['duration'],
                    'duration_hours' => (int) $c['duration_hours'],
                    'base_fee' => (float) $c['base_fee'],
                    'enrollment_fee' => (float) $c['enrollment_fee'],
                    'certification_mode' => $c['certification_mode'],
                    'cert_exam_fee' => (float) $c['cert_exam_fee'],
                    'cert_issuance_fee' => (float) $c['cert_issuance_fee'],
                    'practical_assessment_fee' => (float) $c['practical_assessment_fee'],
                    'package_discount_pct' => (float) $c['package_discount_pct'],
                    'is_free' => (int) $c['is_free'],
                    'pricing_active' => (int) $c['pricing_active'],
                    'status' => $c['status'],
                    'pricing_notes' => (string) ($c['pricing_notes'] ?? ''),
                ];
              ?>
                <tr>
                  <td class="font-monospace fw-bold"><?= View::e($c['code']) ?></td>
                  <td>
                    <div class="fw-semibold"><?= View::e($c['title_en']) ?></div>
                    <div class="text-muted"><?= View::e($c['skill_level']) ?> &bull; <?= View::e($c['duration']) ?> (<?= (int) $p['duration_hours'] ?>h)</div>
                  </td>
                  <td>
                    <?php if ($p['is_free']): ?>
                      <span class="badge bg-success">FREE</span>
                    <?php else: ?>
                      <div class="fw-bold"><?= PricingService::formatInr((float) $p['course_only_total']) ?></div>
                      <?php if ($p['discount_pct'] > 0): ?>
                        <div class="text-success" style="font-size:0.72rem;"><?= (int) $p['discount_pct'] ?>% off (<?= View::e($p['auto_promo_code']) ?>)</div>
                      <?php endif; ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border"><?= View::e($p['certification_mode']) ?></span>
                    <?php if ($p['cert_total_fee'] > 0): ?>
                      <div class="text-muted" style="font-size:0.72rem;">+<?= PricingService::formatInr((float) $p['cert_total_fee']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="fw-bold"><?= View::e($p['display_package']) ?></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 edit-course-pricing-btn" data-course="<?= View::e((string) json_encode($payload, JSON_UNESCAPED_UNICODE)) ?>">Edit</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($s === 'programs'): ?>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-2">Create / Edit Program Bundle</h5>
        <p class="small text-muted mb-3">Link specific courses and choose Auto-Calculated Bundle Savings, Fixed Override, or Free.</p>
        <form method="post" class="d-grid gap-2.5" id="adminProgramForm">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_program">
          <input type="hidden" name="program_id" id="pg-id" value="0">

          <div class="row g-2">
            <div class="col-5">
              <label class="form-label small fw-bold">Program Code *</label>
              <input type="text" name="code" id="pg-code" class="form-control form-control-sm text-uppercase font-monospace" required placeholder="PRG-NEW-01">
            </div>
            <div class="col-7">
              <label class="form-label small fw-bold">Department</label>
              <select name="department_id" id="pg-dept" class="form-select form-select-sm">
                <option value="">General / Cross-Dept</option>
                <?php foreach ($departments as $dp): ?>
                  <option value="<?= (int) $dp['id'] ?>"><?= View::e($dp['name_en']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div>
            <label class="form-label small fw-bold">Program Title (EN) *</label>
            <input type="text" name="title_en" id="pg-title-en" class="form-control form-control-sm" required>
          </div>
          <div>
            <label class="form-label small fw-bold">Description</label>
            <textarea name="description_en" id="pg-desc-en" class="form-control form-control-sm" rows="2"></textarea>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Skill Level</label>
              <select name="skill_level" id="pg-level" class="form-select form-select-sm">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate" selected>Intermediate</option>
                <option value="Advanced">Advanced</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Duration Label</label>
              <input type="text" name="duration_label" id="pg-duration" class="form-control form-control-sm" value="6 Months">
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Pricing Calculation Mode</label>
              <select name="pricing_mode" id="pg-mode" class="form-select form-select-sm">
                <option value="auto_calculated">Auto-Sum Linked Courses</option>
                <option value="fixed_override">Fixed Bundle Price (₹)</option>
                <option value="free">FREE Community Program</option>
              </select>
            </div>
            <div class="col-3">
              <label class="form-label small fw-bold">Bundle Off %</label>
              <input type="number" name="bundle_discount_pct" id="pg-bundle-disc" class="form-control form-control-sm" min="0" max="80" step="1" value="15">
            </div>
            <div class="col-3">
              <label class="form-label small fw-bold">Fixed (₹)</label>
              <input type="number" name="fixed_price" id="pg-fixed" class="form-control form-control-sm" min="0" step="50" value="0">
            </div>
          </div>

          <div class="row g-2 align-items-center">
            <div class="col-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="cert_included" value="1" id="pg-cert-inc" checked>
                <label class="form-check-label small fw-bold" for="pg-cert-inc">Cert Included</label>
              </div>
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold" style="font-size:0.72rem;">Or Cert Fee (₹)</label>
              <input type="number" name="cert_fee" id="pg-cert-fee" class="form-control form-control-sm" min="0" step="50" value="0">
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold" style="font-size:0.72rem;">Status</label>
              <select name="status" id="pg-status" class="form-select form-select-sm">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="scholarship_eligible" value="1" id="pg-schol" checked>
            <label class="form-check-label small fw-bold" for="pg-schol">Eligible for Scholarship Codes</label>
          </div>

          <div>
            <label class="form-label small fw-bold">Included Courses (select closely related tracks)</label>
            <div class="border rounded p-2 bg-light" style="max-height: 190px; overflow-y: auto;">
              <?php foreach ($courses as $c): ?>
                <div class="form-check small">
                  <input class="form-check-input pg-course-chk" type="checkbox" name="course_ids[]" value="<?= (int) $c['id'] ?>" id="pgchk-<?= (int) $c['id'] ?>">
                  <label class="form-check-label" for="pgchk-<?= (int) $c['id'] ?>">
                    <strong><?= View::e($c['code']) ?></strong> — <?= View::e($c['title_en']) ?> (<?= View::e($c['pricing']['display_price']) ?>)
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="d-flex gap-2 mt-1">
            <button type="submit" class="btn btn-yserf-primary btn-sm flex-grow-1" <?= !$canManage ? 'disabled' : '' ?>>Save Program</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="pg-reset-btn">Reset Form</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Configured Programs (<?= count($programs) ?>)</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small">
            <thead class="table-light">
              <tr><th>Program</th><th>Courses</th><th>Mode</th><th>Final Price</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($programs as $p):
                $pp = $p['pricing'];
                $pPayload = [
                    'id' => (int) $p['id'],
                    'code' => $p['code'],
                    'department_id' => $p['department_id'],
                    'title_en' => $p['title_en'],
                    'description_en' => $p['description_en'],
                    'skill_level' => $p['skill_level'],
                    'duration_label' => $p['duration_label'],
                    'pricing_mode' => $p['pricing_mode'],
                    'bundle_discount_pct' => (float) $p['bundle_discount_pct'],
                    'fixed_price' => (float) $p['fixed_price'],
                    'cert_included' => (int) $p['cert_included'],
                    'cert_fee' => (float) $p['cert_fee'],
                    'scholarship_eligible' => (int) $p['scholarship_eligible'],
                    'status' => $p['status'],
                    'course_ids' => array_map(fn($ic) => (int) $ic['id'], $p['included_courses']),
                ];
              ?>
                <tr>
                  <td>
                    <div class="fw-bold font-monospace"><?= View::e($p['code']) ?></div>
                    <div class="fw-semibold"><?= View::e($p['title_en']) ?></div>
                  </td>
                  <td><?= $pp['course_count'] ?> linked (Sum: <?= View::e($pp['display_combined']) ?>)</td>
                  <td><span class="badge bg-light text-dark border"><?= View::e($pp['pricing_mode']) ?></span></td>
                  <td class="fw-bold text-yserf-navy"><?= View::e($pp['display_price']) ?></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 edit-program-btn" data-program="<?= View::e((string) json_encode($pPayload, JSON_UNESCAPED_UNICODE)) ?>">Edit</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($s === 'promotions'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-2">Create / Schedule Discount or Scholarship</h5>
        <form method="post" class="d-grid gap-2.5" id="adminPromoForm">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_promotion">
          <input type="hidden" name="promo_id" id="pm-id" value="0">

          <div class="row g-2">
            <div class="col-5">
              <label class="form-label small fw-bold">Code *</label>
              <input type="text" name="code" id="pm-code" class="form-control form-control-sm text-uppercase font-monospace" required placeholder="FESTIVE15">
            </div>
            <div class="col-7">
              <label class="form-label small fw-bold">Type</label>
              <select name="promo_type" id="pm-type" class="form-select form-select-sm">
                <option value="scholarship">Scholarship (Code)</option>
                <option value="promotional">Auto Sale Promotion</option>
                <option value="coupon">Bundle / Special Coupon</option>
              </select>
            </div>
          </div>

          <div>
            <label class="form-label small fw-bold">Display Title (EN) *</label>
            <input type="text" name="title_en" id="pm-title" class="form-control form-control-sm" required>
          </div>

          <div class="row g-2">
            <div class="col-5">
              <label class="form-label small fw-bold">Scope</label>
              <select name="scope_type" id="pm-scope-type" class="form-select form-select-sm">
                <option value="global">Global</option>
                <option value="category">Course Category</option>
                <option value="course">Course ID</option>
                <option value="program">Program Bundle</option>
              </select>
            </div>
            <div class="col-7">
              <label class="form-label small fw-bold">Scope Value (optional)</label>
              <input type="text" name="scope_value" id="pm-scope-val" class="form-control form-control-sm" placeholder="Category name or ID">
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Discount Type</label>
              <select name="discount_type" id="pm-disc-type" class="form-select form-select-sm">
                <option value="percentage">Percentage (%)</option>
                <option value="fixed">Fixed INR (₹)</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Discount Value *</label>
              <input type="number" name="discount_value" id="pm-disc-val" class="form-control form-control-sm" min="0" step="1" value="15" required>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Start Date/Time</label>
              <input type="datetime-local" name="starts_at" id="pm-starts" class="form-control form-control-sm">
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">End Date/Time</label>
              <input type="datetime-local" name="ends_at" id="pm-ends" class="form-control form-control-sm">
            </div>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="applies_to_cert" value="1" id="pm-cert">
            <label class="form-check-label small fw-bold" for="pm-cert">Also Discount Certification Fee</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="active" value="1" id="pm-active" checked>
            <label class="form-check-label small fw-bold" for="pm-active">Active</label>
          </div>

          <div>
            <label class="form-label small fw-bold">Eligibility Note</label>
            <input type="text" name="eligibility_note" id="pm-note" class="form-control form-control-sm" maxlength="255">
          </div>

          <button type="submit" class="btn btn-yserf-primary btn-sm mt-1" <?= !$canManage ? 'disabled' : '' ?>>Save Discount / Scholarship</button>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Active &amp; Scheduled Promotions / Scholarships</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small">
            <thead class="table-light">
              <tr><th>Code</th><th>Title &amp; Scope</th><th>Discount</th><th>Schedule</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($promotions as $pm): ?>
                <tr>
                  <td class="font-monospace fw-bold"><?= View::e($pm['code']) ?></td>
                  <td>
                    <div class="fw-semibold"><?= View::e($pm['title_en']) ?></div>
                    <div class="text-muted"><?= View::e($pm['promo_type']) ?> &bull; <?= View::e($pm['scope_type']) ?><?= $pm['scope_value'] ? ': ' . View::e($pm['scope_value']) : '' ?></div>
                  </td>
                  <td class="fw-bold text-success">
                    <?= $pm['discount_type'] === 'percentage' ? ((int) $pm['discount_value'] . '%') : PricingService::formatInr((float) $pm['discount_value']) ?>
                  </td>
                  <td class="text-muted">
                    <?= $pm['starts_at'] ? View::e(substr((string) $pm['starts_at'], 0, 10)) : 'Always' ?>
                    &rarr;
                    <?= $pm['ends_at'] ? View::e(substr((string) $pm['ends_at'], 0, 10)) : 'Open' ?>
                  </td>
                  <td>
                    <span class="badge <?= !empty($pm['active']) ? 'bg-success' : 'bg-secondary' ?>">
                      <?= !empty($pm['active']) ? 'Active' : 'Inactive' ?>
                    </span>
                  </td>
                  <td class="text-end">
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                      <input type="hidden" name="op" value="toggle_promotion">
                      <input type="hidden" name="promo_id" value="<?= (int) $pm['id'] ?>">
                      <input type="hidden" name="active" value="<?= !empty($pm['active']) ? '0' : '1' ?>">
                      <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2"><?= !empty($pm['active']) ? 'Pause' : 'Activate' ?></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.edit-course-pricing-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const d = JSON.parse(btn.getAttribute('data-course') || '{}');
        document.getElementById('cp-course-id').value = d.id || 0;
        document.getElementById('cp-course-label').value = d.label || '';
        document.getElementById('cp-skill-level').value = d.skill_level || 'Beginner';
        document.getElementById('cp-duration').value = d.duration || '';
        document.getElementById('cp-hours').value = d.duration_hours || 120;
        document.getElementById('cp-base-fee').value = d.base_fee ?? 0;
        document.getElementById('cp-enroll-fee').value = d.enrollment_fee ?? 0;
        document.getElementById('cp-cert-mode').value = d.certification_mode || 'paid_optional';
        document.getElementById('cp-cert-exam').value = d.cert_exam_fee ?? 0;
        document.getElementById('cp-cert-iss').value = d.cert_issuance_fee ?? 0;
        document.getElementById('cp-cert-prac').value = d.practical_assessment_fee ?? 0;
        document.getElementById('cp-pkg-disc').value = d.package_discount_pct ?? 0;
        document.getElementById('cp-is-free').checked = Boolean(Number(d.is_free));
        document.getElementById('cp-pricing-active').checked = Boolean(Number(d.pricing_active));
        document.getElementById('cp-status').value = d.status || 'published';
        document.getElementById('cp-notes').value = d.pricing_notes || '';
        document.getElementById('adminCoursePricingForm')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    });

    document.querySelectorAll('.edit-program-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const p = JSON.parse(btn.getAttribute('data-program') || '{}');
        document.getElementById('pg-id').value = p.id || 0;
        document.getElementById('pg-code').value = p.code || '';
        document.getElementById('pg-dept').value = p.department_id || '';
        document.getElementById('pg-title-en').value = p.title_en || '';
        document.getElementById('pg-desc-en').value = p.description_en || '';
        document.getElementById('pg-level').value = p.skill_level || 'Intermediate';
        document.getElementById('pg-duration').value = p.duration_label || '';
        document.getElementById('pg-mode').value = p.pricing_mode || 'auto_calculated';
        document.getElementById('pg-bundle-disc').value = p.bundle_discount_pct ?? 0;
        document.getElementById('pg-fixed').value = p.fixed_price ?? 0;
        document.getElementById('pg-cert-inc').checked = Boolean(Number(p.cert_included));
        document.getElementById('pg-cert-fee').value = p.cert_fee ?? 0;
        document.getElementById('pg-schol').checked = Boolean(Number(p.scholarship_eligible));
        document.getElementById('pg-status').value = p.status || 'published';
        const selectedIds = new Set((p.course_ids || []).map(Number));
        document.querySelectorAll('.pg-course-chk').forEach((chk) => {
          chk.checked = selectedIds.has(Number(chk.value));
        });
        document.getElementById('adminProgramForm')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    });

    document.getElementById('pg-reset-btn')?.addEventListener('click', () => {
      document.getElementById('adminProgramForm')?.reset();
      document.getElementById('pg-id').value = '0';
      document.querySelectorAll('.pg-course-chk').forEach((chk) => { chk.checked = false; });
    });
  });
</script>
