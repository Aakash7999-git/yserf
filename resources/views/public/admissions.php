<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$preselectedCourseId = $preselectedCourseId ?? 0;
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2">Session 2026–27 Admissions Open</span>
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'ऑनलाइन प्रवेश आवेदन' : 'Online Course Admissions' ?></h1>
    <p class="text-light opacity-75 mb-0">Submit your admission application directly to the YSERF ERP registry for coordinator review.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="yserf-card p-4 p-md-5">
          <h3 class="fw-bold text-yserf-navy mb-1"><?= $isHi ? 'प्रवेश आवेदन पत्र' : 'Admission Application Form' ?></h3>
          <p class="small text-muted mb-4">Fields marked with * are required. Your application receives an official YSERF reference number.</p>

          <form id="publicAdmissionForm" class="row g-3">
            <div class="col-md-6">
              <label for="adm-name" class="form-label small fw-bold">Applicant Full Name *</label>
              <input type="text" id="adm-name" class="form-control" required placeholder="e.g. Ananya Verma">
            </div>
            <div class="col-md-6">
              <label for="adm-dob" class="form-label small fw-bold">Date of Birth *</label>
              <input type="date" id="adm-dob" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="adm-guardian" class="form-label small fw-bold">Father's / Guardian's Name *</label>
              <input type="text" id="adm-guardian" class="form-control" required placeholder="e.g. Rajeshwar Verma">
            </div>
            <div class="col-md-6">
              <label for="adm-mother" class="form-label small fw-bold">Mother's Name</label>
              <input type="text" id="adm-mother" class="form-control" placeholder="e.g. Sunita Verma">
            </div>
            <div class="col-md-6">
              <label for="adm-email" class="form-label small fw-bold">Email Address *</label>
              <input type="email" id="adm-email" class="form-control" required placeholder="applicant@example.org">
            </div>
            <div class="col-md-6">
              <label for="adm-phone" class="form-label small fw-bold">Mobile Number *</label>
              <input type="tel" id="adm-phone" class="form-control" required placeholder="+91 98390 11223">
            </div>
            <div class="col-12">
              <label for="adm-address" class="form-label small fw-bold">Residential Address</label>
              <input type="text" id="adm-address" class="form-control" placeholder="House No., Locality, District, State, PIN">
            </div>
            <div class="col-12">
              <label for="adm-course" class="form-label small fw-bold">Select Course / Program *</label>
              <select id="adm-course" class="form-select" required>
                <?php foreach ($courses as $c): ?>
                  <option value="<?= (int) $c['id'] ?>" <?= (int) $c['id'] === (int) $preselectedCourseId ? 'selected' : '' ?>>
                    <?= View::e($c['code'] . ' — ' . $c['title_en'] . ' (' . $c['duration'] . ' • ₹' . number_format((float) $c['fees']) . ')') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="adm-consent" required>
                <label class="form-check-label small text-muted" for="adm-consent">
                  I confirm that all submitted information is accurate and consent to YSERF processing this admission record under institutional privacy guidelines.
                </label>
              </div>
            </div>
            <div class="col-12">
              <div id="adm-feedback" class="alert d-none" role="alert"></div>
              <button type="submit" class="btn btn-yserf-primary px-4 py-2.5">
                <i class="bi bi-send-check me-1"></i>Submit Admission Application
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="yserf-card p-4 mb-4">
          <h5 class="fw-bold text-yserf-navy mb-3"><i class="bi bi-list-check text-yserf-gold me-2"></i>7-Step Academic &amp; Credential Lifecycle</h5>
          <ol class="small text-muted d-grid gap-2 ps-3 mb-0">
            <li><strong>Online Application:</strong> Submit form and receive an admission reference ID.</li>
            <li><strong>Coordinator Verification:</strong> Admission Coordinator verifies eligibility and records.</li>
            <li><strong>Registration &amp; Enrolment:</strong> Unique Registration &amp; Enrolment numbers assigned.</li>
            <li><strong>Student ID Card:</strong> QR-verified ID card issued in the Document Studio.</li>
            <li><strong>Attendance &amp; Assessments:</strong> Faculty records attendance and marks.</li>
            <li><strong>Marksheet Generation:</strong> Verified marksheet published to Student Portal.</li>
            <li><strong>Course Certificate:</strong> Final QR-verifiable YSERF completion certificate issued.</li>
          </ol>
        </div>

        <div class="yserf-card p-4 bg-yserf-navy text-white">
          <h6 class="fw-bold text-yserf-gold mb-2">Already Enrolled?</h6>
          <p class="small text-light opacity-75 mb-3">Sign in to the Student Portal to check your application status, attendance, marksheets, and fee receipts.</p>
          <a href="<?= View::e($app->url('login.php?portal=student')) ?>" class="btn btn-yserf-gold btn-sm">Open Student Portal Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('publicAdmissionForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('adm-feedback');
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    box.className = 'alert d-none';

    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=admission')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          courseId: document.getElementById('adm-course').value,
          applicantName: document.getElementById('adm-name').value,
          dateOfBirth: document.getElementById('adm-dob').value,
          guardianName: document.getElementById('adm-guardian').value,
          motherName: document.getElementById('adm-mother').value,
          email: document.getElementById('adm-email').value,
          phone: document.getElementById('adm-phone').value,
          address: document.getElementById('adm-address').value,
          consentVerified: document.getElementById('adm-consent').checked
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Submission failed.');
      box.className = 'alert alert-success';
      box.innerHTML = '<strong>Application Submitted!</strong> Reference: <code>' + data.reference + '</code>. Our Admission Coordinator will review your application.';
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message || 'Unable to submit application.';
    } finally {
      btn.disabled = false;
    }
  });
</script>
