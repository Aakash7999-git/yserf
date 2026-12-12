<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::get();
$isHi = Translator::isHindi();
$csrfToken = Security::csrfToken();
?>
<div class="mb-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
    <span class="badge rounded-pill text-bg-light border text-yserf-navy px-3 py-2 fw-semibold">
      <i class="bi bi-person-plus-fill text-yserf-gold me-1"></i>
      <?= $isHi ? 'व्यक्तिगत खाता पंजीकरण' : 'Role-Based Account Registration' ?>
    </span>
    <a href="<?= View::e($app->url('login.php')) ?>" class="small fw-semibold text-decoration-none">
      <?= $isHi ? 'पहले से खाता है? लॉगिन करें' : 'Already registered? Sign In' ?>
    </a>
  </div>
  <h2 class="h3 fw-bold text-yserf-navy mb-1">
    <?= $isHi ? 'नया YSERF खाता बनाएँ' : 'Create Your YSERF Account' ?>
  </h2>
  <p class="small text-muted mb-0">
    <?= $isHi
      ? 'ईमेल सत्यापन के बाद शैक्षणिक एवं स्वयंसेवी खातों की समीक्षा प्रशासन द्वारा की जाती है। उच्च-अधिकार भूमिकाएँ केवल सुपर एडमिन द्वारा दी जाती हैं।'
      : 'Email verification is required for all accounts. Student, Faculty, Researcher, and Volunteer registrations also undergo administrative verification.' ?>
  </p>
</div>

<div id="registerAlert" class="alert d-none small" role="alert"></div>

<form id="yserfRegisterForm" class="row g-3" novalidate>
  <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">

  <div class="col-12">
    <label for="regRoleSlug" class="form-label small fw-bold text-yserf-navy">
      <?= $isHi ? 'पंजीकरण श्रेणी (भूमिका चुनें)' : 'Registration Category *' ?>
    </label>
    <select id="regRoleSlug" name="roleSlug" class="form-select" required>
      <?php foreach ($roles as $rKey => $rMeta): ?>
        <option value="<?= View::e($rKey) ?>"
                data-desc="<?= View::e($isHi ? $rMeta['desc_hi'] : $rMeta['desc_en']) ?>"
                data-approval="<?= !empty($rMeta['requires_approval']) ? '1' : '0' ?>"
                <?= $rKey === $selectedRole ? 'selected' : '' ?>>
          <?= View::e($isHi ? $rMeta['label_hi'] : $rMeta['label_en']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <div id="roleCategoryHint" class="form-text small text-muted mt-1"></div>
  </div>

  <div class="col-md-6">
    <label for="regName" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
    <input type="text" id="regName" name="name" class="form-control" required placeholder="e.g. Aarav Sharma">
  </div>

  <div class="col-md-6">
    <label for="regPhone" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
    <input type="tel" id="regPhone" name="phone" class="form-control" required placeholder="+91 98XXXXXXXX">
  </div>

  <div class="col-md-8">
    <label for="regEmail" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
    <input type="email" id="regEmail" name="email" class="form-control" required placeholder="you@example.org">
  </div>

  <div class="col-md-4">
    <label for="regLang" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पसंदीदा भाषा' : 'Preferred Language' ?></label>
    <select id="regLang" name="preferredLang" class="form-select">
      <option value="en" <?= !$isHi ? 'selected' : '' ?>>English</option>
      <option value="hi" <?= $isHi ? 'selected' : '' ?>>हिन्दी (Hindi)</option>
    </select>
  </div>

  <!-- Conditional Role Fields: Student -->
  <div class="col-12 role-fields" data-for-role="student">
    <div class="p-3 rounded-3 bg-light border row g-3 mx-0">
      <div class="col-md-7">
        <label for="regCourse" class="form-label small fw-bold"><?= $isHi ? 'चयनित पाठ्यक्रम *' : 'Select Course / Programme *' ?></label>
        <select id="regCourse" name="courseId" class="form-select form-select-sm">
          <option value=""><?= $isHi ? '-- पाठ्यक्रम चुनें --' : '-- Choose a Course --' ?></option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['id'] ?>"><?= View::e(($isHi && !empty($c['title_hi']) ? $c['title_hi'] : $c['title_en']) . (!empty($c['category_en']) ? ' (' . $c['category_en'] . ')' : '')) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-5">
        <label for="regAdmRef" class="form-label small fw-bold"><?= $isHi ? 'प्रवेश संदर्भ संख्या (वैकल्पिक)' : 'Admission Reference (Optional)' ?></label>
        <input type="text" id="regAdmRef" name="admissionReference" class="form-control form-control-sm" placeholder="YSERF-ADM-...">
      </div>
    </div>
  </div>

  <!-- Conditional Role Fields: Faculty -->
  <div class="col-12 role-fields d-none" data-for-role="faculty">
    <div class="p-3 rounded-3 bg-light border row g-3 mx-0">
      <div class="col-md-6">
        <label for="regDept" class="form-label small fw-bold"><?= $isHi ? 'संबंधित विभाग *' : 'Department *' ?></label>
        <select id="regDept" name="departmentId" class="form-select form-select-sm">
          <option value=""><?= $isHi ? '-- विभाग चुनें --' : '-- Choose Department --' ?></option>
          <?php foreach ($departments as $dept): ?>
            <option value="<?= (int) $dept['id'] ?>"><?= View::e($isHi && !empty($dept['name_hi']) ? $dept['name_hi'] : $dept['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label for="regInst" class="form-label small fw-bold"><?= $isHi ? 'संस्थान / प्रकोष्ठ (वैकल्पिक)' : 'Institution / Wing (Optional)' ?></label>
        <select id="regInst" name="institutionId" class="form-select form-select-sm">
          <option value=""><?= $isHi ? '-- संस्थान चुनें --' : '-- Choose Institution --' ?></option>
          <?php foreach ($institutions as $inst): ?>
            <option value="<?= (int) $inst['id'] ?>"><?= View::e($isHi && !empty($inst['name_hi']) ? $inst['name_hi'] : $inst['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12">
        <label for="regQual" class="form-label small fw-bold"><?= $isHi ? 'शैक्षणिक योग्यता एवं विशेषज्ञता *' : 'Highest Qualification & Specialization *' ?></label>
        <input type="text" id="regQual" name="qualification" class="form-control form-control-sm" placeholder="e.g. M.Tech Computer Science, 6 Years Teaching">
      </div>
    </div>
  </div>

  <!-- Conditional Role Fields: Researcher -->
  <div class="col-12 role-fields d-none" data-for-role="researcher">
    <div class="p-3 rounded-3 bg-light border row g-3 mx-0">
      <div class="col-12">
        <label for="regAffiliation" class="form-label small fw-bold"><?= $isHi ? 'संस्थान / संबद्धता *' : 'Institutional Affiliation *' ?></label>
        <input type="text" id="regAffiliation" name="affiliation" class="form-control form-control-sm" placeholder="University / Research Institute / Independent Scholar">
      </div>
      <div class="col-12">
        <label for="regInterests" class="form-label small fw-bold"><?= $isHi ? 'शोध क्षेत्र एवं रुचियाँ' : 'Research Interests & Domains' ?></label>
        <textarea id="regInterests" name="researchInterests" rows="2" class="form-control form-control-sm" placeholder="e.g. Rural Education Policy, Environmental Sustainability, AI in Education"></textarea>
      </div>
    </div>
  </div>

  <!-- Conditional Role Fields: Volunteer -->
  <div class="col-12 role-fields d-none" data-for-role="volunteer">
    <div class="p-3 rounded-3 bg-light border row g-3 mx-0">
      <div class="col-md-7">
        <label for="regSkills" class="form-label small fw-bold"><?= $isHi ? 'रुचि के क्षेत्र एवं कौशल *' : 'Areas of Interest & Skills *' ?></label>
        <input type="text" id="regSkills" name="skills" class="form-control form-control-sm" placeholder="e.g. Rural Literacy, Community Health, Tree Plantation">
      </div>
      <div class="col-md-5">
        <label for="regAvailability" class="form-label small fw-bold"><?= $isHi ? 'उपलब्धता *' : 'Availability *' ?></label>
        <input type="text" id="regAvailability" name="availability" class="form-control form-control-sm" placeholder="Weekends / Full-Time / Hybrid">
      </div>
    </div>
  </div>

  <!-- Conditional Role Fields: Donor -->
  <div class="col-12 role-fields d-none" data-for-role="donor">
    <div class="p-3 rounded-3 bg-light border row g-3 mx-0">
      <div class="col-md-6">
        <label for="regDonorType" class="form-label small fw-bold"><?= $isHi ? 'दाता श्रेणी' : 'Donor Category' ?></label>
        <select id="regDonorType" name="donorType" class="form-select form-select-sm">
          <option value="Individual">Individual / Citizen Patron</option>
          <option value="CSR / Organisation">CSR / Institutional Partner</option>
          <option value="Alumni">Alumni / Well-Wisher</option>
        </select>
      </div>
      <div class="col-md-6">
        <label for="regPan" class="form-label small fw-bold"><?= $isHi ? 'पैन संख्या (80G रसीद हेतु वैकल्पिक)' : 'PAN (Optional for 80G Receipts)' ?></label>
        <input type="text" id="regPan" name="panOptional" class="form-control form-control-sm text-uppercase" maxlength="10" placeholder="ABCDE1234F">
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <label for="regPassword" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पासवर्ड *' : 'Password *' ?></label>
    <div class="input-group">
      <input type="password" id="regPassword" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Min. 8 chars with A-Z & 0-9">
      <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="regPassword"><i class="bi bi-eye"></i></button>
    </div>
  </div>

  <div class="col-md-6">
    <label for="regConfirmPassword" class="form-label small fw-bold text-yserf-navy"><?= $isHi ? 'पासवर्ड की पुष्टि करें *' : 'Confirm Password *' ?></label>
    <div class="input-group">
      <input type="password" id="regConfirmPassword" name="confirmPassword" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Re-enter password">
      <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="regConfirmPassword"><i class="bi bi-eye"></i></button>
    </div>
  </div>

  <div class="col-12">
    <div class="form-check mb-1">
      <input class="form-check-input" type="checkbox" id="consentTerms" name="consentTerms" value="1" required>
      <label class="form-check-label small" for="consentTerms">
        <?= $isHi ? 'मैं YSERF की उपयोग की शर्तों एवं आचार संहिता से सहमत हूँ।' : 'I accept the YSERF Terms of Use & Institutional Code of Conduct.' ?>
      </label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="consentPrivacy" name="consentPrivacy" value="1" required>
      <label class="form-check-label small" for="consentPrivacy">
        <?= $isHi ? 'मैं गोपनीयता नीति एवं खाता सत्यापन सहमति स्वीकार करता/करती हूँ।' : 'I consent to the Privacy Policy and account verification processing.' ?>
      </label>
    </div>
  </div>

  <div class="col-12 pt-1">
    <button type="submit" id="registerSubmitBtn" class="btn btn-yserf-primary w-100 py-2 fw-bold">
      <i class="bi bi-check2-circle me-1"></i>
      <?= $isHi ? 'पंजीकरण सबमिट करें' : 'Submit Registration' ?>
    </button>
  </div>
</form>

<script>
  const roleSelect = document.getElementById('regRoleSlug');
  const roleHint = document.getElementById('roleCategoryHint');
  const rolePanels = document.querySelectorAll('.role-fields');

  function syncRoleFields() {
    const selected = roleSelect.value;
    const opt = roleSelect.options[roleSelect.selectedIndex];
    const desc = opt?.getAttribute('data-desc') || '';
    const needsApproval = opt?.getAttribute('data-approval') === '1';
    roleHint.innerHTML = desc + (needsApproval
      ? ' <span class="badge text-bg-warning text-dark ms-1"><?= $isHi ? "समीक्षा आवश्यक" : "Admin Approval Required" ?></span>'
      : ' <span class="badge text-bg-success ms-1"><?= $isHi ? "ईमेल सत्यापन पर सक्रिय" : "Active After Email Verification" ?></span>');

    rolePanels.forEach((panel) => {
      panel.classList.toggle('d-none', panel.getAttribute('data-for-role') !== selected);
    });
  }
  roleSelect?.addEventListener('change', syncRoleFields);
  syncRoleFields();

  document.querySelectorAll('.toggle-pwd-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.getAttribute('data-target'));
      const icon = btn.querySelector('i');
      if (!target) return;
      target.type = target.type === 'password' ? 'text' : 'password';
      icon.className = target.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
  });

  document.getElementById('yserfRegisterForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const alertBox = document.getElementById('registerAlert');
    const btn = document.getElementById('registerSubmitBtn');
    const fd = new FormData(this);
    const payload = Object.fromEntries(fd.entries());
    payload.consentTerms = fd.get('consentTerms') === '1';
    payload.consentPrivacy = fd.get('consentPrivacy') === '1';

    alertBox.className = 'alert d-none small';
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span><?= $isHi ? "प्रक्रिया जारी है..." : "Creating Account..." ?>';

    try {
      const res = await fetch(<?= json_encode($app->url('api.php?action=register')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      if (res.ok && json.success) {
        window.location.href = json.redirectTo || <?= json_encode($app->url('account-status.php?state=pending_verification')) ?>;
        return;
      }
      alertBox.className = 'alert alert-danger small';
      alertBox.textContent = json.message || 'Unable to complete registration. Please check your entries.';
    } catch (err) {
      alertBox.className = 'alert alert-danger small';
      alertBox.textContent = 'Connection error while submitting registration.';
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i><?= $isHi ? "पंजीकरण सबमिट करें" : "Submit Registration" ?>';
    }
  });
</script>
