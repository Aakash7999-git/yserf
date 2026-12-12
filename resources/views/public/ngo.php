<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'सामुदायिक पहल एवं स्वयंसेवा' : 'Grassroots Outreach & Volunteering',
    'title' => $isHi ? 'एनजीओ, समाज कल्याण एवं स्वयंसेवक नेटवर्क' : 'NGO Initiatives & Volunteer Registration',
    'subtitle' => 'Community development projects, rural literacy hubs, health camps, and volunteer onboarding.',
    'sectionLabel' => $isHi ? 'सामाजिक प्रभाव' : 'Social Impact',
]);
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4 mb-5">
      <?php foreach ($ngoProjects as $proj):
        $pct = $proj['beneficiaries_target'] > 0 ? min(100, round(($proj['beneficiaries_reached'] / $proj['beneficiaries_target']) * 100)) : 0;
      ?>
        <div class="col-lg-4">
          <div class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e($proj['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="small fw-bold mb-1" style="color:var(--pub-green);"><i class="bi bi-geo-alt-fill me-1"></i><?= View::e($proj['location']) ?></div>
              <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></h5>
              <p class="small text-muted flex-grow-1"><?= View::e($proj['description_en']) ?></p>
              <div class="small fw-semibold mb-1 d-flex justify-content-between">
                <span>Beneficiaries Reached</span>
                <span><?= (int) $proj['beneficiaries_reached'] ?> / <?= (int) $proj['beneficiaries_target'] ?></span>
              </div>
              <div class="progress" style="height:7px;">
                <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="pub-card p-4 p-md-5">
          <h3 class="fw-bold mb-1" style="color:var(--pub-navy);">Volunteer Application</h3>
          <p class="small text-muted mb-4">Apply to join YSERF's field, mentoring, health, or rural literacy volunteer wings.</p>
          <form id="publicVolunteerForm" class="d-grid gap-3">
            <div>
              <label for="vol-name" class="form-label small fw-bold">Full Name *</label>
              <input type="text" id="vol-name" class="form-control" required placeholder="e.g. Rohan Mishra">
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="vol-email" class="form-label small fw-bold">Email *</label>
                <input type="email" id="vol-email" class="form-control" required placeholder="volunteer@example.org">
              </div>
              <div class="col-sm-6">
                <label for="vol-phone" class="form-label small fw-bold">Phone *</label>
                <input type="tel" id="vol-phone" class="form-control" required placeholder="+91 98765 43210">
              </div>
            </div>
            <div>
              <label for="vol-skills" class="form-label small fw-bold">Skills &amp; Focus Area *</label>
              <input type="text" id="vol-skills" class="form-control" required placeholder="Teaching, Health Screening, Digital Literacy">
            </div>
            <div>
              <label for="vol-avail" class="form-label small fw-bold">Availability</label>
              <select id="vol-avail" class="form-select">
                <option value="Weekends & Field Camps">Weekends &amp; Field Camps</option>
                <option value="Full-Time Fellow">Full-Time Fellow</option>
                <option value="Online Mentoring">Online Mentoring</option>
              </select>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="vol-consent" required>
              <label class="form-check-label small text-muted" for="vol-consent">I consent to YSERF reviewing my volunteer application and contacting me regarding field assignments.</label>
            </div>
            <div id="vol-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy">Submit Volunteer Application</button>
          </form>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="pub-card border-0 shadow-sm mb-3">
          <div class="pub-card-media" style="aspect-ratio:16/10;">
            <img src="<?= View::e($app->asset('images/volunteers/volunteer-hub.webp')) ?>" alt="YSERF Volunteer Hub" loading="lazy">
          </div>
        </div>
        <div class="pub-card p-4">
          <h5 class="fw-bold mb-2" style="color:var(--pub-navy);">Volunteer Portal Access</h5>
          <p class="small text-muted mb-3">Approved volunteers receive a verified Volunteer ID, field assignment tracking, and participation certificates inside the Volunteer Portal.</p>
          <a href="<?= View::e($app->url('login.php?portal=volunteer')) ?>" class="btn-pub-navy btn-sm">Volunteer Portal Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('publicVolunteerForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('vol-feedback');
    box.className = 'alert d-none';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=volunteer')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          fullName: document.getElementById('vol-name').value,
          email: document.getElementById('vol-email').value,
          phone: document.getElementById('vol-phone').value,
          skills: document.getElementById('vol-skills').value,
          availability: document.getElementById('vol-avail').value,
          consentVerified: document.getElementById('vol-consent').checked
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Submission failed.');
      box.className = 'alert alert-success';
      box.innerHTML = '<strong>Application Submitted!</strong> Reference: <code>' + data.reference + '</code>';
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
