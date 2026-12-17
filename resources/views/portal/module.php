<?php

use Yserf\Core\App;
use Yserf\Core\View;
use Yserf\Permissions;

$app = App::get();
$pdo = $app->pdo();
$roleId = (int) $user['role_id'];
$m = $activeModule;
$s = $activeSection;
$d = $moduleData;
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= View::e($flash['type']) ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
    <?= View::e($flash['text']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if ($m === 'overview'): ?>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Tasks Queue</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle small mb-0">
            <thead><tr><th>Task</th><th>Module</th><th>Due</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($d['tasks'] ?? [] as $t): ?>
                <tr>
                  <td class="fw-semibold"><?= View::e($t['title']) ?></td>
                  <td><?= View::e($t['module']) ?></td>
                  <td><?= View::e($t['due_date'] ?: '-') ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $t['status']]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Recent Contact Enquiries</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle small mb-0">
            <thead><tr><th>Name</th><th>Subject</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($d['enquiries'] ?? [] as $enq): ?>
                <tr>
                  <td><div class="fw-bold"><?= View::e($enq['name']) ?></div><div class="text-muted"><?= View::e($enq['email']) ?></div></td>
                  <td><?= View::e($enq['subject']) ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $enq['status']]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($m === 'organisation'): ?>
  <div class="yserf-card p-4 mb-4">
    <h5 class="fw-bold text-yserf-navy mb-3">Departments (<?= count($d['departments']) ?>)</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle small yserf-datatable">
        <thead class="table-light"><tr><th>Code</th><th>Department (EN)</th><th>Department (HI)</th><th>Cluster</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['departments'] as $row): ?>
            <tr>
              <td class="font-monospace fw-bold"><?= View::e($row['code']) ?></td>
              <td class="fw-semibold"><?= View::e($row['name_en']) ?></td>
              <td><?= View::e($row['name_hi']) ?></td>
              <td><?= View::e($row['cluster_group']) ?></td>
              <td><?php View::partial('components/status-badge', ['status' => $row['status']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="yserf-card p-4">
    <h5 class="fw-bold text-yserf-navy mb-3">Institutional Wings &amp; Staff Directory</h5>
    <div class="row g-3">
      <?php foreach ($d['institutions'] as $inst): ?>
        <div class="col-md-4"><div class="p-3 rounded-3 border bg-light small"><div class="fw-bold text-yserf-navy"><?= View::e($inst['name_en']) ?></div><div class="text-muted"><?= View::e($inst['location']) ?></div></div></div>
      <?php endforeach; ?>
    </div>
  </div>

<?php elseif ($m === 'academic'): ?>
  <?php if (in_array($s, ['applications', 'admissions'], true)): ?>
    <div class="yserf-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-yserf-navy mb-0">Admission Applications</h5>
        <span class="badge bg-primary-subtle text-primary"><?= count($d['applications']) ?> Records</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle small yserf-datatable">
          <thead class="table-light"><tr><th>Ref</th><th>Applicant</th><th>Course / Program &amp; Locked Fee</th><th>Contact</th><th>Status</th><th class="text-end">Action</th></tr></thead>
          <tbody>
            <?php foreach ($d['applications'] as $appRow):
              $lockedAmt = (float) ($appRow['final_payable_snapshot'] ?? 0);
              $feeBadge = $lockedAmt <= 0.0 && ($appRow['payment_status'] ?? '') === 'free'
                  ? 'FREE' : ('₹' . number_format($lockedAmt));
            ?>
              <tr>
                <td class="font-monospace fw-bold"><?= View::e($appRow['reference']) ?></td>
                <td><div class="fw-bold"><?= View::e($appRow['applicant_name']) ?></div><div class="text-muted"><?= View::e($appRow['guardian_name']) ?></div></td>
                <td>
                  <div><?= View::e($appRow['course_title']) ?></div>
                  <div class="text-muted" style="font-size:0.75rem;">
                    <?= View::e((string) ($appRow['enrollment_option'] ?? 'course_only')) ?> &bull;
                    <strong><?= View::e($feeBadge) ?></strong>
                    (<?= View::e((string) ($appRow['payment_status'] ?? 'unpaid')) ?>)
                  </div>
                </td>
                <td><div><?= View::e($appRow['email']) ?></div><div class="text-muted"><?= View::e($appRow['phone']) ?></div></td>
                <td><?php View::partial('components/status-badge', ['status' => $appRow['status']]); ?></td>
                <td class="text-end">
                  <?php if ($appRow['status'] === 'submitted' && Permissions::can($pdo, $roleId, 'admission.manage')): ?>
                    <button type="button" class="btn btn-sm btn-success" onclick="portalApproveAdmission(<?= (int) $appRow['id'] ?>)">Approve &amp; Register</button>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <?php if (in_array($s, ['students', 'enrolments', 'admissions'], true)): ?>
    <div class="yserf-card p-4 mb-4">
      <h5 class="fw-bold text-yserf-navy mb-3">Registered Students (<?= count($d['students']) ?>)</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle small yserf-datatable">
          <thead class="table-light"><tr><th>Reg No.</th><th>Student</th><th>Course</th><th>Department</th><th>Step</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($d['students'] as $st): ?>
              <tr>
                <td class="font-monospace fw-bold"><?= View::e($st['registration_no']) ?></td>
                <td><div class="fw-bold"><?= View::e($st['full_name']) ?></div><div class="text-muted"><?= View::e($st['email']) ?></div></td>
                <td><?= View::e($st['course_title']) ?></td>
                <td><?= View::e($st['dept_name']) ?></td>
                <td><span class="badge bg-light text-dark border">Step <?= (int) $st['workflow_step'] ?>/7</span></td>
                <td><?php View::partial('components/status-badge', ['status' => $st['status']]); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($s === 'attendance'): ?>
    <div class="row g-4">
      <?php if (Permissions::can($pdo, $roleId, 'attendance.manage')): ?>
        <div class="col-lg-4">
          <div class="yserf-card p-4">
            <h6 class="fw-bold text-yserf-navy mb-3">Mark Daily Attendance</h6>
            <form method="post" class="d-grid gap-3">
              <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
              <input type="hidden" name="op" value="mark_attendance">
              <div>
                <label class="form-label small fw-bold">Student</label>
                <select name="student_id" class="form-select" required>
                  <?php foreach ($d['students'] as $st): ?>
                    <option value="<?= (int) $st['id'] ?>"><?= View::e($st['registration_no'] . ' — ' . $st['full_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="form-label small fw-bold">Date</label>
                <input type="date" name="attendance_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
              </div>
              <div>
                <label class="form-label small fw-bold">Status</label>
                <select name="status" class="form-select">
                  <option value="present">Present</option>
                  <option value="absent">Absent</option>
                  <option value="late">Late</option>
                </select>
              </div>
              <button type="submit" class="btn btn-yserf-primary btn-sm">Save Attendance</button>
            </form>
          </div>
        </div>
      <?php endif; ?>
      <div class="<?= Permissions::can($pdo, $roleId, 'attendance.manage') ? 'col-lg-8' : 'col-12' ?>">
        <div class="yserf-card p-4">
          <h6 class="fw-bold text-yserf-navy mb-3">Attendance Register</h6>
          <div class="table-responsive">
            <table class="table table-sm align-middle small yserf-datatable">
              <thead><tr><th>Date</th><th>Reg No.</th><th>Student</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach ($d['attendance'] as $att): ?>
                  <tr>
                    <td><?= View::e($att['attendance_date']) ?></td>
                    <td class="font-monospace"><?= View::e($att['registration_no']) ?></td>
                    <td class="fw-semibold"><?= View::e($att['full_name']) ?></td>
                    <td><?php View::partial('components/status-badge', ['status' => $att['status']]); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (in_array($s, ['assessments', 'results'], true)): ?>
    <div class="row g-4">
      <?php if (Permissions::can($pdo, $roleId, 'assessment.manage')): ?>
        <div class="col-lg-4">
          <div class="yserf-card p-4">
            <h6 class="fw-bold text-yserf-navy mb-3">Enter Examination Marks</h6>
            <form method="post" class="d-grid gap-2.5">
              <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
              <input type="hidden" name="op" value="save_result">
              <div>
                <label class="form-label small fw-bold">Student</label>
                <select name="student_id" class="form-select" required>
                  <?php foreach ($d['students'] as $st): ?>
                    <option value="<?= (int) $st['id'] ?>"><?= View::e($st['full_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div><label class="form-label small fw-bold">Theory (100)</label><input type="number" name="theory_marks" min="0" max="100" value="88" class="form-control" required></div>
              <div><label class="form-label small fw-bold">Practical Lab (100)</label><input type="number" name="lab_marks" min="0" max="100" value="92" class="form-control" required></div>
              <div><label class="form-label small fw-bold">Field Project (100)</label><input type="number" name="field_marks" min="0" max="100" value="89" class="form-control" required></div>
              <button type="submit" class="btn btn-yserf-primary btn-sm mt-1">Publish Result</button>
            </form>
          </div>
        </div>
      <?php endif; ?>
      <div class="<?= Permissions::can($pdo, $roleId, 'assessment.manage') ? 'col-lg-8' : 'col-12' ?>">
        <div class="yserf-card p-4">
          <h6 class="fw-bold text-yserf-navy mb-3">Published Examination Results</h6>
          <div class="table-responsive">
            <table class="table table-sm align-middle small yserf-datatable">
              <thead><tr><th>Reg No.</th><th>Student</th><th>Course</th><th>Total</th><th>%</th><th>Grade</th></tr></thead>
              <tbody>
                <?php foreach ($d['results'] as $res): ?>
                  <tr>
                    <td class="font-monospace"><?= View::e($res['registration_no']) ?></td>
                    <td class="fw-semibold"><?= View::e($res['full_name']) ?></td>
                    <td><?= View::e($res['course_title']) ?></td>
                    <td><?= View::e($res['total_marks']) ?>/300</td>
                    <td><?= View::e($res['percentage']) ?>%</td>
                    <td><span class="badge bg-success"><?= View::e($res['grade']) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (in_array($s, ['courses', 'categories', 'batches', 'faculty'], true)): ?>
    <div class="yserf-card p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="fw-bold text-yserf-navy mb-0">Courses Catalogue (<?= count($d['courses']) ?>)</h5>
        <?php if (Permissions::can($pdo, $roleId, 'fees.manage') || Permissions::can($pdo, $roleId, 'academic.manage')): ?>
          <a href="<?= View::e($app->url('portal.php?module=pricing&section=courses')) ?>" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-tags me-1"></i>Dynamic Pricing Manager
          </a>
        <?php endif; ?>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle small yserf-datatable">
          <thead class="table-light"><tr><th>Code</th><th>Course Title</th><th>Level</th><th>Duration</th><th>Faculty</th><th>Base Fee</th></tr></thead>
          <tbody>
            <?php foreach ($d['courses'] as $c): ?>
              <tr>
                <td class="font-monospace fw-bold"><?= View::e($c['code']) ?></td>
                <td class="fw-semibold"><?= View::e($c['title_en']) ?></td>
                <td><?= View::e($c['skill_level'] ?? 'Beginner') ?></td>
                <td><?= View::e($c['duration']) ?> (<?= (int) ($c['duration_hours'] ?? 120) ?>h)</td>
                <td><?= View::e($c['faculty_name']) ?></td>
                <td class="fw-bold"><?= !empty($c['is_free']) ? '<span class="badge bg-success">FREE</span>' : ('₹' . number_format((float) $c['fees'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

<?php elseif ($m === 'fees'): ?>
  <div class="row g-4">
    <?php if (Permissions::can($pdo, $roleId, 'fees.manage')): ?>
      <div class="col-lg-4">
        <div class="yserf-card p-4">
          <h6 class="fw-bold text-yserf-navy mb-3">Collect Student Fee &amp; Issue Receipt</h6>
          <form method="post" class="d-grid gap-3">
            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
            <input type="hidden" name="op" value="collect_fee">
            <div>
              <label class="form-label small fw-bold">Student</label>
              <select name="student_id" class="form-select" required>
                <?php foreach ($d['students'] as $st): ?>
                  <option value="<?= (int) $st['id'] ?>"><?= View::e($st['registration_no'] . ' — ' . $st['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div><label class="form-label small fw-bold">Amount (INR)</label><input type="number" name="amount" min="100" value="2500" class="form-control" required></div>
            <div>
              <label class="form-label small fw-bold">Payment Mode</label>
              <select name="payment_mode" class="form-select">
                <option value="UPI">UPI</option><option value="NEFT">NEFT</option><option value="Cash">Cash</option>
              </select>
            </div>
            <button type="submit" class="btn btn-yserf-green btn-sm">Collect &amp; Issue Serial Receipt</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
    <div class="<?= Permissions::can($pdo, $roleId, 'fees.manage') ? 'col-lg-8' : 'col-12' ?>">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Fee Ledger &amp; Receipts</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small yserf-datatable">
            <thead class="table-light"><tr><th>Receipt No</th><th>Student</th><th>Mode</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
              <?php foreach ($d['payments'] as $fp): ?>
                <tr>
                  <td class="font-monospace fw-bold"><?= View::e($fp['receipt_no']) ?></td>
                  <td><?= View::e($fp['full_name']) ?></td>
                  <td><?= View::e($fp['payment_mode']) ?></td>
                  <td class="fw-bold">₹<?= number_format((float) $fp['amount']) ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $fp['status']]); ?></td>
                  <td><?= View::e($fp['paid_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($m === 'ngo'): ?>
  <div class="yserf-card p-4 mb-4">
    <h5 class="fw-bold text-yserf-navy mb-3">Active NGO Welfare Projects</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle small yserf-datatable">
        <thead class="table-light"><tr><th>Code</th><th>Project</th><th>Location</th><th>Budget</th><th>Spent</th><th>Beneficiaries</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['projects'] as $p): ?>
            <tr>
              <td class="font-monospace fw-bold"><?= View::e($p['code']) ?></td>
              <td class="fw-semibold"><?= View::e($p['title_en']) ?></td>
              <td><?= View::e($p['location']) ?></td>
              <td>₹<?= number_format((float) $p['budget']) ?></td>
              <td>₹<?= number_format((float) $p['spent']) ?></td>
              <td><?= (int) $p['beneficiaries_reached'] ?> / <?= (int) $p['beneficiaries_target'] ?></td>
              <td><?php View::partial('components/status-badge', ['status' => $p['status']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="yserf-card p-4">
    <h6 class="fw-bold text-yserf-navy mb-3">Field Activities Log</h6>
    <div class="table-responsive">
      <table class="table table-sm align-middle small">
        <thead><tr><th>Date</th><th>Project</th><th>Activity</th><th>Location</th><th>Participants</th></tr></thead>
        <tbody>
          <?php foreach ($d['activities'] as $a): ?>
            <tr><td><?= View::e($a['activity_date']) ?></td><td><?= View::e($a['project_title']) ?></td><td class="fw-semibold"><?= View::e($a['title']) ?></td><td><?= View::e($a['location']) ?></td><td><?= (int) $a['participants_count'] ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($m === 'volunteers'): ?>
  <?php if (Permissions::can($pdo, $roleId, 'volunteer.manage')): ?>
    <div class="yserf-card p-4 mb-4">
      <h5 class="fw-bold text-yserf-navy mb-3">Volunteer Applications Screening</h5>
      <div class="table-responsive">
        <table class="table table-sm align-middle small yserf-datatable">
          <thead><tr><th>Ref</th><th>Applicant</th><th>Skills</th><th>Status</th><th class="text-end">Action</th></tr></thead>
          <tbody>
            <?php foreach ($d['applications'] as $va): ?>
              <tr>
                <td class="font-monospace"><?= View::e($va['application_ref']) ?></td>
                <td><div class="fw-bold"><?= View::e($va['full_name']) ?></div><div class="text-muted"><?= View::e($va['email']) ?></div></td>
                <td><?= View::e($va['skills']) ?></td>
                <td><?php View::partial('components/status-badge', ['status' => $va['status']]); ?></td>
                <td class="text-end">
                  <?php if ($va['status'] === 'submitted'): ?>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                      <input type="hidden" name="op" value="approve_volunteer">
                      <input type="hidden" name="application_id" value="<?= (int) $va['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-success">Approve &amp; Issue ID</button>
                    </form>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
  <div class="yserf-card p-4">
    <h5 class="fw-bold text-yserf-navy mb-3">Active Volunteer Directory</h5>
    <div class="table-responsive">
      <table class="table table-sm align-middle small yserf-datatable">
        <thead><tr><th>Code</th><th>Name</th><th>District</th><th>ID Serial</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['volunteers'] as $v): ?>
            <tr><td class="font-monospace fw-bold"><?= View::e($v['volunteer_code']) ?></td><td class="fw-semibold"><?= View::e($v['full_name']) ?></td><td><?= View::e($v['district']) ?></td><td class="font-monospace"><?= View::e($v['id_card_serial']) ?></td><td><?php View::partial('components/status-badge', ['status' => $v['status']]); ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($m === 'research'): ?>
  <div class="row g-4">
    <?php if (Permissions::can($pdo, $roleId, 'research.submit')): ?>
      <div class="col-lg-4">
        <div class="yserf-card p-4">
          <h6 class="fw-bold text-yserf-navy mb-3">Submit Research Manuscript</h6>
          <form method="post" class="d-grid gap-2.5">
            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
            <input type="hidden" name="op" value="submit_research">
            <div><label class="form-label small fw-bold">Title *</label><input type="text" name="title" class="form-control" required></div>
            <div><label class="form-label small fw-bold">Authors *</label><input type="text" name="authors" class="form-control" value="<?= View::e($user['name']) ?>" required></div>
            <div><label class="form-label small fw-bold">Category</label><select name="category" class="form-select"><option>Journal Article</option><option>Research Project</option><option>Thesis / Dissertation</option><option>Conference Paper</option></select></div>
            <div><label class="form-label small fw-bold">Abstract *</label><textarea name="abstract" rows="3" class="form-control" required></textarea></div>
            <button type="submit" class="btn btn-yserf-primary btn-sm">Submit for Peer Review</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
    <div class="<?= Permissions::can($pdo, $roleId, 'research.submit') ? 'col-lg-8' : 'col-12' ?>">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Research Submissions &amp; Repository</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle small yserf-datatable">
            <thead><tr><th>Ref</th><th>Title</th><th>Authors</th><th>DOI / Cert</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($d['submissions'] as $rs): ?>
                <tr>
                  <td class="font-monospace"><?= View::e($rs['submission_ref']) ?></td>
                  <td class="fw-semibold"><?= View::e($rs['title']) ?></td>
                  <td><?= View::e($rs['authors']) ?></td>
                  <td class="font-monospace"><?= View::e($rs['publication_serial'] ?: 'Pending') ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $rs['status']]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($m === 'events'): ?>
  <div class="yserf-card p-4 mb-4">
    <h5 class="fw-bold text-yserf-navy mb-3">FDPs, Workshops, Seminars &amp; Conferences</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle small yserf-datatable">
        <thead class="table-light"><tr><th>Type</th><th>Title</th><th>Schedule</th><th>Venue</th><th>Seats Left</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['events'] as $ev): ?>
            <tr>
              <td class="text-uppercase fw-bold"><?= View::e($ev['event_type']) ?></td>
              <td class="fw-semibold"><?= View::e($ev['title_en']) ?></td>
              <td><?= View::e($ev['schedule_text']) ?></td>
              <td><?= View::e($ev['venue']) ?></td>
              <td><?= (int) $ev['seats_available'] ?> / <?= (int) $ev['seats_total'] ?></td>
              <td><?php View::partial('components/status-badge', ['status' => $ev['status']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="yserf-card p-4">
    <h6 class="fw-bold text-yserf-navy mb-3">Event Participant Registrations</h6>
    <div class="table-responsive">
      <table class="table table-sm align-middle small yserf-datatable">
        <thead><tr><th>Event</th><th>Participant</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['registrations'] as $er): ?>
            <tr><td><?= View::e($er['event_title']) ?></td><td class="fw-semibold"><?= View::e($er['participant_name']) ?></td><td><?= View::e($er['email']) ?></td><td><?= View::e($er['role_type']) ?></td><td><?php View::partial('components/status-badge', ['status' => $er['attendance_status']]); ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($m === 'awards'): ?>
  <div class="yserf-card p-4 mb-4">
    <h5 class="fw-bold text-yserf-navy mb-3">Award Nominations &amp; Awardees</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle small yserf-datatable">
        <thead class="table-light"><tr><th>Nominee</th><th>Category</th><th>Citation</th><th>Serial</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($d['nominations'] as $aw): ?>
            <tr>
              <td class="fw-bold"><?= View::e($aw['nominee_name']) ?></td>
              <td><?= View::e($aw['category_title']) ?></td>
              <td><?= View::e($aw['citation']) ?></td>
              <td class="font-monospace"><?= View::e($aw['certificate_serial'] ?: 'Pending') ?></td>
              <td><?php View::partial('components/status-badge', ['status' => $aw['status']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($m === 'documents'): ?>
  <div class="row g-4">
    <?php if (Permissions::can($pdo, $roleId, 'document.issue')): ?>
      <div class="col-lg-5 no-print">
        <div class="yserf-card p-4">
          <h5 class="fw-bold text-yserf-navy mb-3"><i class="bi bi-printer me-2 text-yserf-gold"></i>Document Studio Generator</h5>
          <div class="d-grid gap-3">
            <div>
              <label class="form-label small fw-bold">Document Type</label>
              <select id="studioDocType" class="form-select">
                <option value="Course Completion Certificate">Course Completion Certificate</option>
                <option value="Student ID Card">Student ID Card</option>
                <option value="Student Registration Certificate">Student Registration Certificate</option>
                <option value="Examination Marksheet">Examination Marksheet</option>
                <option value="FDP Certificate">FDP Certificate</option>
                <option value="Seminar Certificate">Seminar Certificate</option>
                <option value="Publication Certificate">Publication Certificate</option>
                <option value="Internship Certificate">Internship Certificate</option>
                <option value="Character Certificate">Character Certificate</option>
              </select>
            </div>
            <div>
              <label class="form-label small fw-bold">Select Registered Student (Optional)</label>
              <select id="studioStudentId" class="form-select">
                <option value="">-- Custom / Non-Student Holder --</option>
                <?php foreach ($d['students'] as $st): ?>
                  <option value="<?= (int) $st['id'] ?>" data-name="<?= View::e($st['full_name']) ?>"><?= View::e($st['registration_no'] . ' — ' . $st['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label small fw-bold">Recipient / Holder Name *</label>
              <input type="text" id="studioHolderName" class="form-control" value="Aarav Srivastava">
            </div>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label small fw-bold">Theme</label>
                <select id="studioTheme" class="form-select">
                  <option value="gold">Royal Crest &amp; Gold</option>
                  <option value="emerald">Academic Emerald</option>
                  <option value="navy">Executive Navy</option>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label small fw-bold">Notes / Program</label>
                <input type="text" id="studioNotes" class="form-control" value="Session 2026-27">
              </div>
            </div>
            <div class="d-flex gap-2">
              <button type="button" id="studioIssueBtn" class="btn btn-yserf-primary flex-grow-1">Issue &amp; Allocate Serial</button>
              <button type="button" onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i></button>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="<?= Permissions::can($pdo, $roleId, 'document.issue') ? 'col-lg-7' : 'col-12' ?>">
      <div id="studioLivePreview" class="doc-sheet cert-frame-gold rounded-4 p-4 p-md-5 text-center mb-4 print-area">
        <div class="d-flex justify-content-center align-items-center gap-3 mb-2">
          <img src="<?= View::e($app->asset('images/logo/yserf-crest.webp')) ?>" alt="YSERF Crest" style="width:54px;height:54px;border-radius:50%;border:2px solid #c9a227;">
          <div class="text-start">
            <div class="font-crest fw-bold text-yserf-navy">YUVA SHAKTI EDUCATION, RESEARCH &amp; SOCIAL WELFARE FOUNDATION</div>
            <div class="small text-muted">युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन</div>
          </div>
        </div>
        <hr class="my-3">
        <div class="small text-uppercase fw-bold text-yserf-saffron" id="prevDocType">Course Completion Certificate</div>
        <div class="font-serif-doc fw-bold text-yserf-navy my-2" style="font-size: clamp(1.4rem, 3vw, 2.25rem); overflow-wrap: anywhere;" id="prevHolder">Aarav Srivastava</div>
        <p class="small text-muted mb-3" id="prevNotes">Has successfully fulfilled the institutional requirements for Session 2026-27.</p>
        <div class="d-flex justify-content-between align-items-end pt-3 border-top small">
          <div class="text-start"><span class="text-muted">Serial:</span> <strong class="font-monospace" id="prevSerial">PREVIEW-ONLY</strong></div>
          <div class="text-end"><span class="text-muted">Authorized Signatory</span><br><strong>YSERF Registry</strong></div>
        </div>
      </div>
    </div>
  </div>

  <div class="yserf-card p-4 no-print">
    <h5 class="fw-bold text-yserf-navy mb-3">Issued Documents Registry</h5>
    <div class="table-responsive">
      <table class="table table-hover align-middle small yserf-datatable">
        <thead class="table-light"><tr><th>Serial</th><th>Document Type</th><th>Holder</th><th>Issued</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          <?php foreach ($d['documents'] as $doc): ?>
            <tr>
              <td class="font-monospace fw-bold"><?= View::e($doc['serial_number']) ?></td>
              <td><?= View::e($doc['document_type']) ?></td>
              <td class="fw-semibold"><?= View::e($doc['holder_name']) ?></td>
              <td><?= View::e($doc['issued_at']) ?></td>
              <td><?php View::partial('components/status-badge', ['status' => $doc['status']]); ?></td>
              <td class="text-end">
                <a href="<?= View::e($app->url('index.php?page=impact&serial=' . urlencode($doc['serial_number']) . '#sec-verify')) ?>" target="_blank" class="btn btn-sm btn-outline-success py-0">Verify</a>
                <?php if ($doc['status'] === 'issued' && Permissions::can($pdo, $roleId, 'document.issue')): ?>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="portalRevokeDoc('<?= View::e($doc['serial_number']) ?>')">Revoke</button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($m === 'donations' || $m === 'finance'): ?>
  <?php if ($m === 'finance'): ?>
    <div class="row g-4">
      <?php if (Permissions::can($pdo, $roleId, 'finance.manage')): ?>
        <div class="col-lg-4">
          <div class="yserf-card p-4">
            <h6 class="fw-bold text-yserf-navy mb-3">Record Income / Expense Voucher</h6>
            <form method="post" class="d-grid gap-2.5">
              <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
              <input type="hidden" name="op" value="record_finance">
              <div><label class="form-label small fw-bold">Type</label><select name="txn_type" class="form-select"><option value="expense">Expense</option><option value="income">Income</option></select></div>
              <div><label class="form-label small fw-bold">Category</label><input type="text" name="category" class="form-control" required placeholder="Project Activity / Operations"></div>
              <div><label class="form-label small fw-bold">Description</label><input type="text" name="description" class="form-control" required></div>
              <div><label class="form-label small fw-bold">Amount (INR)</label><input type="number" name="amount" min="1" class="form-control" required></div>
              <div><label class="form-label small fw-bold">Date</label><input type="date" name="txn_date" value="<?= date('Y-m-d') ?>" class="form-control" required></div>
              <button type="submit" class="btn btn-yserf-primary btn-sm">Submit Voucher</button>
            </form>
          </div>
        </div>
      <?php endif; ?>
      <div class="<?= Permissions::can($pdo, $roleId, 'finance.manage') ? 'col-lg-8' : 'col-12' ?>">
        <div class="yserf-card p-4">
          <h5 class="fw-bold text-yserf-navy mb-3">Finance &amp; Accounts Register</h5>
          <div class="table-responsive">
            <table class="table table-hover align-middle small yserf-datatable">
              <thead class="table-light"><tr><th>Voucher</th><th>Type</th><th>Category</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach ($d['transactions'] as $tx): ?>
                  <tr>
                    <td class="font-monospace fw-bold"><?= View::e($tx['voucher_no']) ?></td>
                    <td class="text-uppercase"><?= View::e($tx['txn_type']) ?></td>
                    <td><?= View::e($tx['category']) ?></td>
                    <td><?= View::e($tx['description']) ?></td>
                    <td class="fw-bold">₹<?= number_format((float) $tx['amount']) ?></td>
                    <td><?php View::partial('components/status-badge', ['status' => $tx['approval_status']]); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="yserf-card p-4">
      <h5 class="fw-bold text-yserf-navy mb-3">Donations &amp; 80G Receipts</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle small yserf-datatable">
          <thead class="table-light"><tr><th>Serial</th><th>Donor</th><th>Campaign</th><th>Amount</th><th>Mode</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($d['donations'] as $don): ?>
              <tr>
                <td class="font-monospace fw-bold"><?= View::e($don['receipt_serial']) ?></td>
                <td class="fw-semibold"><?= View::e($don['donor_name']) ?></td>
                <td><?= View::e($don['campaign_title'] ?: 'General') ?></td>
                <td class="fw-bold">₹<?= number_format((float) $don['amount']) ?></td>
                <td><?= View::e($don['payment_mode']) ?></td>
                <td><?= View::e($don['donated_at']) ?></td>
                <td><?php View::partial('components/status-badge', ['status' => $don['status']]); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

<?php elseif ($m === 'cms'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="yserf-card p-4">
        <h6 class="fw-bold text-yserf-navy mb-3">Publish News / Announcement</h6>
        <form method="post" class="d-grid gap-2.5">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_cms_post">
          <div><label class="form-label small fw-bold">Type</label><select name="post_type" class="form-select"><option value="news">News</option><option value="announcement">Announcement</option></select></div>
          <div><label class="form-label small fw-bold">Title (English) *</label><input type="text" name="title_en" class="form-control" required></div>
          <div><label class="form-label small fw-bold">Title (Hindi)</label><input type="text" name="title_hi" class="form-control"></div>
          <div><label class="form-label small fw-bold">Summary</label><textarea name="summary_en" rows="3" class="form-control"></textarea></div>
          <div><label class="form-label small fw-bold">Category</label><input type="text" name="category" class="form-control" value="Notice"></div>
          <button type="submit" class="btn btn-yserf-primary btn-sm">Publish Post</button>
        </form>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Website CMS Posts</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle small yserf-datatable">
            <thead><tr><th>Type</th><th>English Title</th><th>Hindi Title</th><th>Published</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($d['posts'] as $p): ?>
                <tr><td class="text-uppercase"><?= View::e($p['post_type']) ?></td><td class="fw-semibold"><?= View::e($p['title_en']) ?></td><td><?= View::e($p['title_hi']) ?></td><td><?= View::e($p['published_at']) ?></td><td><?php View::partial('components/status-badge', ['status' => $p['status']]); ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($m === 'reports'): ?>
  <div class="yserf-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold text-yserf-navy mb-0">Institutional Analytics Summary (Live MySQL)</h5>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print Report</button>
    </div>
    <div class="row g-3">
      <?php foreach ($d['summary'] as $label => $val): ?>
        <div class="col-sm-6 col-md-4"><div class="p-3 rounded-3 border bg-light"><div class="small text-muted"><?= View::e($label) ?></div><div class="fs-4 fw-extrabold text-yserf-navy"><?= View::e((string) $val) ?></div></div></div>
      <?php endforeach; ?>
    </div>
  </div>

<?php elseif ($m === 'admin'): ?>
  <?php if ($s === 'approvals'): ?>
    <?php if (!empty($d['reg_applications'])): ?>
      <div class="yserf-card p-4 mb-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Registration Applications Queue (<?= count($d['reg_applications']) ?>)</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small yserf-datatable">
            <thead class="table-light">
              <tr><th>Ref</th><th>Applicant</th><th>Requested Role</th><th>Details / Scope</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($d['reg_applications'] as $ra): ?>
                <tr>
                  <td class="font-monospace fw-bold"><?= View::e($ra['application_ref']) ?></td>
                  <td>
                    <div class="fw-semibold"><?= View::e($ra['applicant_name']) ?></div>
                    <small class="text-muted"><?= View::e($ra['applicant_email']) ?></small>
                  </td>
                  <td><span class="badge bg-light text-yserf-navy border"><?= View::e(strtoupper($ra['requested_role_slug'])) ?></span></td>
                  <td class="small">
                    <?php if (!empty($ra['course_title'])): ?><div>Course: <?= View::e($ra['course_title']) ?></div><?php endif; ?>
                    <?php if (!empty($ra['dept_name'])): ?><div>Dept: <?= View::e($ra['dept_name']) ?></div><?php endif; ?>
                    <?php if (!empty($ra['qualification'])): ?><div>Qual: <?= View::e($ra['qualification']) ?></div><?php endif; ?>
                    <?php if (!empty($ra['affiliation'])): ?><div>Affiliation: <?= View::e($ra['affiliation']) ?></div><?php endif; ?>
                    <?php if (!empty($ra['skills'])): ?><div>Skills: <?= View::e($ra['skills']) ?></div><?php endif; ?>
                  </td>
                  <td><?php View::partial('components/status-badge', ['status' => $ra['status']]); ?></td>
                  <td class="text-end">
                    <?php if (in_array($ra['status'], ['pending_approval', 'pending_verification'], true) && (Permissions::can($pdo, $roleId, 'admin.users') || Permissions::can($pdo, $roleId, 'approvals.manage'))): ?>
                      <form method="post" class="d-inline">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="approve_registration">
                        <input type="hidden" name="application_id" value="<?= (int) $ra['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success py-0">Approve</button>
                      </form>
                      <form method="post" class="d-inline" onsubmit="return confirm('Reject this registration application?');">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="reject_registration">
                        <input type="hidden" name="application_id" value="<?= (int) $ra['id'] ?>">
                        <input type="hidden" name="reason" value="Declined by administrator during verification review.">
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0">Reject</button>
                      </form>
                    <?php else: ?>
                      <span class="text-muted"><?= View::e($ra['review_notes'] ?: '-') ?></span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <div class="yserf-card p-4">
      <h5 class="fw-bold text-yserf-navy mb-3">Governance &amp; Operational Approvals</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle small yserf-datatable">
          <thead><tr><th>ID</th><th>Module</th><th>Request</th><th>Assigned Role</th><th>Status</th><th class="text-end">Action</th></tr></thead>
          <tbody>
            <?php foreach ($d['approvals'] as $ap): ?>
              <tr>
                <td>#<?= (int) $ap['id'] ?></td>
                <td class="text-uppercase"><?= View::e($ap['module']) ?></td>
                <td class="fw-semibold"><?= View::e($ap['title']) ?></td>
                <td><?= View::e($ap['assigned_role']) ?></td>
                <td><?php View::partial('components/status-badge', ['status' => $ap['status']]); ?></td>
                <td class="text-end">
                  <?php if ($ap['status'] === 'pending'): ?>
                    <button type="button" class="btn btn-sm btn-success py-0" onclick="portalDecision(<?= (int) $ap['id'] ?>, 'approved')">Approve</button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="portalDecision(<?= (int) $ap['id'] ?>, 'rejected')">Reject</button>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php elseif ($s === 'security-logs' || $s === 'audit-logs'): ?>
    <div class="yserf-card p-4">
      <h5 class="fw-bold text-yserf-navy mb-3"><?= $s === 'security-logs' ? 'Security & Login Activity Logs' : 'Audit Logs' ?></h5>
      <div class="table-responsive">
        <table class="table table-sm align-middle small yserf-datatable">
          <?php if ($s === 'security-logs'): ?>
            <thead><tr><th>Time</th><th>Event</th><th>Portal</th><th>Email</th><th>IP</th><th>Status</th><th>Details</th></tr></thead>
            <tbody>
              <?php foreach ($d['security_logs'] as $sl): ?>
                <tr><td><?= View::e($sl['created_at']) ?></td><td class="font-monospace"><?= View::e($sl['event_type']) ?></td><td><?= View::e($sl['portal_key']) ?></td><td><?= View::e($sl['email_attempted']) ?></td><td><?= View::e($sl['ip_address']) ?></td><td><?php View::partial('components/status-badge', ['status' => $sl['status']]); ?></td><td><?= View::e($sl['details']) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          <?php else: ?>
            <thead><tr><th>Time</th><th>Actor</th><th>Action</th><th>Entity</th><th>Reason</th><th>IP</th></tr></thead>
            <tbody>
              <?php foreach ($d['audit_logs'] as $al): ?>
                <tr><td><?= View::e($al['created_at']) ?></td><td><?= View::e($al['actor_name'] ?: 'System') ?></td><td class="font-monospace"><?= View::e($al['action']) ?></td><td><?= View::e($al['entity_type']) ?></td><td><?= View::e($al['reason']) ?></td><td><?= View::e($al['ip_address']) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          <?php endif; ?>
        </table>
      </div>
    </div>
  <?php elseif ($s === 'roles' || $s === 'permissions'): ?>
    <div class="yserf-card p-4">
      <h5 class="fw-bold text-yserf-navy mb-3">14 Institutional Roles &amp; Permissions</h5>
      <div class="table-responsive">
        <table class="table table-sm align-middle small yserf-datatable">
          <thead><tr><th>#</th><th>Role</th><th>Hindi Name</th><th>Portal</th><th>Description</th></tr></thead>
          <tbody>
            <?php foreach ($d['roles'] as $r): ?>
              <tr><td><?= (int) $r['sort_order'] ?></td><td class="fw-bold"><?= View::e($r['display_name_en']) ?></td><td><?= View::e($r['display_name_hi']) ?></td><td><span class="badge bg-light text-dark border"><?= View::e($r['portal_key']) ?></span></td><td><?= View::e($r['description']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <?php if (!empty($d['reg_applications'])):
      $pendingApps = array_filter($d['reg_applications'], static fn (array $r): bool => in_array($r['status'], ['pending_approval', 'pending_verification'], true));
      if (!empty($pendingApps)): ?>
        <div class="yserf-card p-4 mb-4 border-warning">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold text-yserf-navy mb-0">
              <i class="bi bi-person-check-fill text-warning me-1"></i>
              Pending Registration Applications (<?= count($pendingApps) ?>)
            </h5>
            <a href="<?= View::e($app->url('portal.php?module=admin&section=approvals')) ?>" class="btn btn-sm btn-outline-primary">Full Approval Queue</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm align-middle small mb-0">
              <thead class="table-light"><tr><th>Ref</th><th>Applicant</th><th>Role</th><th>Email Verified</th><th>Status</th><th class="text-end">Decision</th></tr></thead>
              <tbody>
                <?php foreach ($pendingApps as $pa): ?>
                  <tr>
                    <td class="font-monospace fw-bold"><?= View::e($pa['application_ref']) ?></td>
                    <td><strong><?= View::e($pa['applicant_name']) ?></strong><div class="text-muted"><?= View::e($pa['applicant_email']) ?></div></td>
                    <td><span class="badge bg-light text-dark border"><?= View::e(strtoupper($pa['requested_role_slug'])) ?></span></td>
                    <td><?= !empty($pa['email_verified_at']) ? '<span class="text-success fw-semibold">Verified</span>' : '<span class="text-muted">Pending</span>' ?></td>
                    <td><?php View::partial('components/status-badge', ['status' => $pa['status']]); ?></td>
                    <td class="text-end">
                      <form method="post" class="d-inline">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="approve_registration">
                        <input type="hidden" name="application_id" value="<?= (int) $pa['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success py-0">Approve</button>
                      </form>
                      <form method="post" class="d-inline">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="reject_registration">
                        <input type="hidden" name="application_id" value="<?= (int) $pa['id'] ?>">
                        <input type="hidden" name="reason" value="Rejected from Admin User Queue">
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0">Reject</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif;
    endif; ?>

    <?php
      $totalUsersCnt = count($d['users']);
      $activeUsersCnt = 0;
      $inactiveUsersCnt = 0;
      $pendingUsersCnt = 0;
      foreach ($d['users'] as $uStatRow) {
          $st = strtolower((string) ($uStatRow['status'] ?? ''));
          if ($st === 'active') {
              $activeUsersCnt++;
          } elseif (in_array($st, ['pending_approval', 'pending_verification'], true)) {
              $pendingUsersCnt++;
          } else {
              $inactiveUsersCnt++;
          }
      }
    ?>

    <div class="erp-page-header">
      <div>
        <h2>Users &amp; Roles</h2>
        <p>Manage individual institutional accounts, role assignments, and department/institution scopes.</p>
      </div>
      <?php if (Permissions::can($pdo, $roleId, 'admin.users')): ?>
        <button type="button" class="btn btn-erp-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
          <i class="bi bi-plus-lg me-1"></i>Create User
        </button>
      <?php endif; ?>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="erp-kpi-card">
          <div class="erp-kpi-label">Total Users</div>
          <div class="erp-kpi-value"><?= $totalUsersCnt ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="erp-kpi-card">
          <div class="erp-kpi-label">Active Users</div>
          <div class="erp-kpi-value" style="color:var(--erp-success);"><?= $activeUsersCnt ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="erp-kpi-card">
          <div class="erp-kpi-label">Inactive / Suspended</div>
          <div class="erp-kpi-value" style="color:var(--erp-danger);"><?= $inactiveUsersCnt ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="erp-kpi-card">
          <div class="erp-kpi-label">Pending Approval</div>
          <div class="erp-kpi-value" style="color:var(--erp-warning);"><?= $pendingUsersCnt ?></div>
        </div>
      </div>
    </div>

    <div class="erp-panel">
      <div class="erp-toolbar">
        <div class="fw-semibold" style="color:var(--erp-primary);">Individual User Accounts (<?= $totalUsersCnt ?>)</div>
        <form method="get" class="d-flex flex-wrap align-items-center gap-2">
          <input type="hidden" name="module" value="admin">
          <input type="hidden" name="section" value="users">
          <input type="search" name="uq" class="form-control form-control-sm" style="width:200px;" value="<?= View::e($d['searchUser'] ?? '') ?>" placeholder="Search name, email, username">
          <select name="urole" class="form-select form-select-sm" style="width:170px;">
            <option value="ALL">All Roles</option>
            <?php foreach ($d['roles'] as $rOpt): ?>
              <option value="<?= (int) $rOpt['id'] ?>" <?= (string) ($d['filterUserRole'] ?? '') === (string) $rOpt['id'] ? 'selected' : '' ?>><?= View::e($rOpt['display_name_en']) ?></option>
            <?php endforeach; ?>
          </select>
          <select name="ustatus" class="form-select form-select-sm" style="width:155px;">
            <option value="ALL">All Statuses</option>
            <?php foreach (['active', 'pending_approval', 'pending_verification', 'suspended', 'locked', 'rejected'] as $stOpt): ?>
              <option value="<?= $stOpt ?>" <?= ($d['filterUserStatus'] ?? '') === $stOpt ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $stOpt)) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-sm btn-erp-primary">Filter</button>
          <?php if (($d['searchUser'] ?? '') !== '' || ($d['filterUserStatus'] ?? 'ALL') !== 'ALL' || ($d['filterUserRole'] ?? 'ALL') !== 'ALL'): ?>
            <a href="<?= View::e($app->url('portal.php?module=admin&section=users')) ?>" class="btn btn-sm btn-light border">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle yserf-datatable" data-dt-no-search="1">
          <thead>
            <tr>
              <th>User</th>
              <th>Email / Username</th>
              <th>Assigned Role</th>
              <th>Department / Scope</th>
              <th>Account Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($d['users'] as $uRow):
              $scopeText = trim(($uRow['dept_name'] ?? '') . (!empty($uRow['dept_name']) && !empty($uRow['inst_name']) ? ' / ' : '') . ($uRow['inst_name'] ?? ''));
              $rolesLabel = $uRow['assigned_role_names'] ?: $uRow['role_name'];
            ?>
              <tr>
                <td class="fw-semibold text-nowrap" style="color:var(--erp-primary);"><?= View::e($uRow['name']) ?></td>
                <td>
                  <div><?= View::e($uRow['email']) ?></div>
                  <div class="small" style="color:var(--erp-muted);"><?= View::e($uRow['username'] ?: '—') ?></div>
                </td>
                <td><?= View::e($rolesLabel) ?></td>
                <td style="color:var(--erp-muted);"><?= View::e($scopeText !== '' ? $scopeText : 'Institutional / Global') ?></td>
                <td><?php View::partial('components/status-badge', ['status' => $uRow['status']]); ?></td>
                <td class="text-end">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:13px;">
                      <li>
                        <button type="button" class="dropdown-item"
                                onclick='openViewUserModal(<?= json_encode([
                                    'name' => (string) $uRow['name'],
                                    'email' => (string) $uRow['email'],
                                    'username' => (string) ($uRow['username'] ?: '—'),
                                    'roles' => (string) $rolesLabel,
                                    'scope' => $scopeText !== '' ? $scopeText : 'Institutional / Global',
                                    'status' => (string) $uRow['status'],
                                    'lastLogin' => (string) ($uRow['last_login_at'] ?: 'Never'),
                                ]) ?>)'>
                          <i class="bi bi-eye me-2"></i>View User
                        </button>
                      </li>
                      <?php if (Permissions::can($pdo, $roleId, 'admin.roles')): ?>
                        <li>
                          <button type="button" class="dropdown-item"
                                  onclick='openRoleScopeModal(<?= (int) $uRow["id"] ?>, <?= json_encode((string) $uRow["name"]) ?>, <?= (int) $uRow["role_id"] ?>, <?= json_encode((string) ($uRow["assigned_role_ids"] ?? (string) $uRow["role_id"])) ?>, <?= json_encode($uRow["department_id"] ? (int) $uRow["department_id"] : "") ?>, <?= json_encode($uRow["institution_id"] ? (int) $uRow["institution_id"] : "") ?>)'>
                            <i class="bi bi-shield-check me-2"></i>Manage Roles &amp; Scope
                          </button>
                        </li>
                      <?php endif; ?>
                      <?php if ((int) $uRow['id'] !== (int) $user['id'] && Permissions::can($pdo, $roleId, 'admin.users')): ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                          <form method="post" onsubmit="return confirm(<?= json_encode($uRow['status'] === 'active' ? 'Suspend this user account? They will be blocked from signing in.' : 'Activate this user account?') ?>);">
                            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                            <input type="hidden" name="op" value="update_user_status">
                            <input type="hidden" name="target_user_id" value="<?= (int) $uRow['id'] ?>">
                            <input type="hidden" name="new_status" value="<?= $uRow['status'] === 'active' ? 'suspended' : 'active' ?>">
                            <button type="submit" class="dropdown-item <?= $uRow['status'] === 'active' ? 'text-danger' : 'text-success' ?>">
                              <i class="bi <?= $uRow['status'] === 'active' ? 'bi-slash-circle' : 'bi-check-circle' ?> me-2"></i>
                              <?= $uRow['status'] === 'active' ? 'Suspend User' : 'Activate User' ?>
                            </button>
                          </form>
                        </li>
                      <?php endif; ?>
                    </ul>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if (Permissions::can($pdo, $roleId, 'admin.users')): ?>
      <!-- Create User Modal -->
      <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <form method="post" class="modal-content" id="createUserForm">
            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
            <input type="hidden" name="op" value="create_user">
            <div class="modal-header">
              <h5 class="modal-title fw-semibold" style="color:var(--erp-primary);">Create Individual User Account</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" required placeholder="e.g. Dr. Arvind Sharma">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Institutional Email <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" required placeholder="name@yserf.org">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Username (Optional)</label>
                  <input type="text" name="username" class="form-control" placeholder="e.g. arvind.sharma">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Primary Role <span class="text-danger">*</span></label>
                  <select name="role_id" class="form-select" required>
                    <?php foreach ($d['roles'] as $r): ?>
                      <option value="<?= (int) $r['id'] ?>"><?= View::e($r['display_name_en']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Department Scope (Optional)</label>
                  <select name="department_id" class="form-select">
                    <option value="">-- Institutional / Global --</option>
                    <?php foreach ($d['departments'] ?? [] as $dep): ?>
                      <option value="<?= (int) $dep['id'] ?>"><?= View::e($dep['name_en']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Initial Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input type="password" name="password" id="cuPassword" minlength="8" class="form-control" required placeholder="Minimum 8 characters">
                    <button type="button" class="btn btn-outline-secondary" onclick="const i=document.getElementById('cuPassword');i.type=i.type==='password'?'text':'password';" aria-label="Toggle password visibility"><i class="bi bi-eye"></i></button>
                  </div>
                  <div class="form-text" style="font-size:12px;">Minimum 8 characters, including at least one letter and one number.</div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-erp-primary">Create User Account</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>

    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-semibold" style="color:var(--erp-primary);">User Account Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <dl class="row small mb-0">
              <dt class="col-sm-4 text-muted">Full Name</dt><dd class="col-sm-8 fw-semibold" id="vuName"></dd>
              <dt class="col-sm-4 text-muted">Email</dt><dd class="col-sm-8" id="vuEmail"></dd>
              <dt class="col-sm-4 text-muted">Username</dt><dd class="col-sm-8" id="vuUsername"></dd>
              <dt class="col-sm-4 text-muted">Assigned Roles</dt><dd class="col-sm-8" id="vuRoles"></dd>
              <dt class="col-sm-4 text-muted">Scope</dt><dd class="col-sm-8" id="vuScope"></dd>
              <dt class="col-sm-4 text-muted">Status</dt><dd class="col-sm-8 text-capitalize" id="vuStatus"></dd>
              <dt class="col-sm-4 text-muted">Last Login</dt><dd class="col-sm-8" id="vuLastLogin"></dd>
            </dl>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <script>
      function openViewUserModal(u) {
        document.getElementById('vuName').textContent = u.name || '';
        document.getElementById('vuEmail').textContent = u.email || '';
        document.getElementById('vuUsername').textContent = u.username || '—';
        document.getElementById('vuRoles').textContent = u.roles || '';
        document.getElementById('vuScope').textContent = u.scope || '';
        document.getElementById('vuStatus').textContent = (u.status || '').replace(/_/g, ' ');
        document.getElementById('vuLastLogin').textContent = u.lastLogin || 'Never';
        new bootstrap.Modal(document.getElementById('viewUserModal')).show();
      }
    </script>

    <?php if (Permissions::can($pdo, $roleId, 'admin.roles')): ?>
      <!-- Role & Department/Institution Scope Assignment Modal -->
      <div class="modal fade" id="roleScopeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form method="post" class="modal-content">
            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
            <input type="hidden" name="op" value="sync_user_roles">
            <input type="hidden" name="target_user_id" id="rsUserId">
            <div class="modal-header">
              <h5 class="modal-title fw-bold text-yserf-navy">Manage Roles &amp; Scope: <span id="rsUserName"></span></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-grid gap-3">
              <div>
                <label class="form-label small fw-bold">Primary Role</label>
                <select name="primary_role_id" id="rsPrimaryRole" class="form-select form-select-sm" required>
                  <?php foreach ($d['roles'] as $r): ?>
                    <option value="<?= (int) $r['id'] ?>"><?= View::e($r['display_name_en']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="form-label small fw-bold">Approved Assigned Roles (Multi-Role Workspace)</label>
                <div class="border rounded p-2" style="max-height:170px;overflow-y:auto;">
                  <?php foreach ($d['roles'] as $r): ?>
                    <div class="form-check">
                      <input class="form-check-input rs-role-chk" type="checkbox" name="role_ids[]" value="<?= (int) $r['id'] ?>" id="rsRole<?= (int) $r['id'] ?>">
                      <label class="form-check-label small" for="rsRole<?= (int) $r['id'] ?>"><?= View::e($r['display_name_en']) ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="row g-2">
                <div class="col-6">
                  <label class="form-label small fw-bold">Department Scope</label>
                  <select name="department_id" id="rsDept" class="form-select form-select-sm">
                    <option value="">-- Global --</option>
                    <?php foreach ($d['departments'] ?? [] as $dep): ?>
                      <option value="<?= (int) $dep['id'] ?>"><?= View::e($dep['name_en']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-6">
                  <label class="form-label small fw-bold">Institution Scope</label>
                  <select name="institution_id" id="rsInst" class="form-select form-select-sm">
                    <option value="">-- Global --</option>
                    <?php foreach ($d['institutions'] ?? [] as $inst): ?>
                      <option value="<?= (int) $inst['id'] ?>"><?= View::e($inst['name_en']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-sm btn-yserf-primary">Save Roles &amp; Scope</button>
            </div>
          </form>
        </div>
      </div>
      <script>
        function openRoleScopeModal(uid, uname, primaryRoleId, assignedCsv, deptId, instId) {
          document.getElementById('rsUserId').value = uid;
          document.getElementById('rsUserName').textContent = uname;
          document.getElementById('rsPrimaryRole').value = primaryRoleId;
          document.getElementById('rsDept').value = deptId || '';
          document.getElementById('rsInst').value = instId || '';
          const set = new Set((assignedCsv || '').split(',').map((s) => s.trim()).filter(Boolean));
          set.add(String(primaryRoleId));
          document.querySelectorAll('.rs-role-chk').forEach((chk) => {
            chk.checked = set.has(chk.value);
          });
          new bootstrap.Modal(document.getElementById('roleScopeModal')).show();
        }
      </script>
    <?php endif; ?>
  <?php endif; ?>

<?php else: ?>
  <div class="yserf-card p-4">
    <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e($d['title']) ?></h5>
    <p class="small text-muted mb-0">Module data loaded for your authorised workspace.</p>
  </div>
<?php endif; ?>

<script>
  async function portalApproveAdmission(applicationId) {
    const resp = await fetch(<?= json_encode($app->url('api.php?action=approve_admission')) ?>, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ csrfToken: window.YSERF_CSRF, applicationId })
    });
    const data = await resp.json();
    if (data.success) {
      window.yserfToast(data.message, 'success');
      setTimeout(() => location.reload(), 800);
    } else {
      window.yserfToast(data.message || 'Error', 'error');
    }
  }

  async function portalDecision(approvalId, decision) {
    const resp = await fetch(<?= json_encode($app->url('api.php?action=approve_item')) ?>, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ csrfToken: window.YSERF_CSRF, approvalId, decision })
    });
    const data = await resp.json();
    if (data.success) {
      window.yserfToast(data.message, 'success');
      setTimeout(() => location.reload(), 700);
    } else {
      window.yserfToast(data.message || 'Denied', 'error');
    }
  }

  async function portalRevokeDoc(serialNumber) {
    const reason = prompt('Enter revocation reason for ' + serialNumber + ':');
    if (!reason) return;
    const resp = await fetch(<?= json_encode($app->url('api.php?action=revoke_document')) ?>, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ csrfToken: window.YSERF_CSRF, serialNumber, reason })
    });
    const data = await resp.json();
    if (data.success) {
      window.yserfToast(data.message, 'success');
      setTimeout(() => location.reload(), 700);
    } else {
      window.yserfToast(data.message || 'Failed', 'error');
    }
  }

  (function () {
    const docTypeEl = document.getElementById('studioDocType');
    const stuEl = document.getElementById('studioStudentId');
    const holderEl = document.getElementById('studioHolderName');
    const themeEl = document.getElementById('studioTheme');
    const notesEl = document.getElementById('studioNotes');
    const preview = document.getElementById('studioLivePreview');
    const issueBtn = document.getElementById('studioIssueBtn');

    if (!preview) return;

    function syncPreview() {
      document.getElementById('prevDocType').textContent = docTypeEl.value;
      document.getElementById('prevHolder').textContent = holderEl.value || 'Recipient Name';
      document.getElementById('prevNotes').textContent = 'Issued for: ' + (notesEl.value || 'Session 2026-27');
      preview.classList.remove('cert-frame-gold', 'cert-frame-emerald', 'cert-frame-navy');
      preview.classList.add('cert-frame-' + (themeEl.value || 'gold'));
    }

    stuEl?.addEventListener('change', () => {
      const opt = stuEl.options[stuEl.selectedIndex];
      if (opt && opt.dataset.name) {
        holderEl.value = opt.dataset.name;
        syncPreview();
      }
    });
    [docTypeEl, holderEl, themeEl, notesEl].forEach((el) => el?.addEventListener('input', syncPreview));

    issueBtn?.addEventListener('click', async () => {
      issueBtn.disabled = true;
      try {
        const resp = await fetch(<?= json_encode($app->url('api.php?action=issue_document')) ?>, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({
            csrfToken: window.YSERF_CSRF,
            documentType: docTypeEl.value,
            studentId: stuEl?.value || null,
            holderName: holderEl.value,
            theme: themeEl.value,
            notes: notesEl.value
          })
        });
        const data = await resp.json();
        if (!resp.ok || !data.success) throw new Error(data.message || 'Issue failed.');
        document.getElementById('prevSerial').textContent = data.serial;
        window.yserfToast(data.message, 'success');
      } catch (err) {
        window.yserfToast(err.message, 'error');
      } finally {
        issueBtn.disabled = false;
      }
    });
  }());
</script>
