<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$selectedCampaignId = (int) ($_GET['campaign_id'] ?? 0);
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'पारदर्शी परोपकार एवं सीएसआर' : 'Transparent Philanthropy & CSR',
    'title' => $isHi ? 'दान, धनसंग्रह एवं रसीद' : 'Donations, Campaigns & 80G Receipts',
    'subtitle' => $isHi
        ? 'सत्यापित संस्थागत अभियानों का समर्थन करें और तुरंत रसीद क्रमांक प्राप्त करें।'
        : 'Support verified education, research, and social welfare campaigns with server-issued receipt serials.',
    'sectionLabel' => $isHi ? 'सहयोग' : 'Support YSERF',
    'bgImage' => 'assets/images/banners/donate-banner.webp',
    'bgPos' => 'center 45%',
]);
?>

<section class="pub-section">
  <div class="container">
    <div id="donation-thanks-live" class="alert alert-success border-0 shadow-sm p-4 rounded mb-4 d-none" role="status"></div>

    <!-- Fundraising Introduction & Featured Campaigns -->
    <div class="mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <div class="pub-kicker"><?= $isHi ? 'सक्रिय अभियान' : 'Featured Campaigns' ?></div>
          <h2 class="pub-h2 mb-0"><?= $isHi ? 'जहाँ आपका योगदान परिवर्तन लाता है' : 'Where Your Contribution Makes an Impact' ?></h2>
        </div>
        <a href="#donation-form-card" class="btn-pub-navy btn-sm">
          <i class="bi bi-heart-fill"></i><span><?= $isHi ? 'योगदान फॉर्म पर जाएं' : 'Go to Donation Form' ?></span>
        </a>
      </div>

      <div class="row g-4">
        <?php foreach ($campaigns as $cmp):
          $goal = max(1, (float) $cmp['goal_amount']);
          $raised = (float) $cmp['raised_amount'];
          $pct = min(100, round(($raised / $goal) * 100));
        ?>
          <div class="col-md-4">
            <div class="pub-card h-100 d-flex flex-column">
              <div class="pub-card-media">
                <img src="<?= View::e($app->url($cmp['image_path'] ?: 'assets/images/ngo/community-health.webp')) ?>" alt="<?= View::e($cmp['title_en']) ?>" loading="lazy">
              </div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></h5>
                <p class="small text-muted flex-grow-1 mb-3"><?= View::e($cmp['description_en']) ?></p>
                <div class="mb-3">
                  <div class="d-flex justify-content-between small fw-bold mb-1">
                    <span style="color:var(--pub-green);">₹<?= number_format($raised) ?></span>
                    <span class="text-muted">Target: ₹<?= number_format($goal) ?></span>
                  </div>
                  <div class="progress" style="height:7px;"><div class="progress-bar pub-progress-fill" style="width:<?= $pct ?>%"></div></div>
                </div>
                <button type="button" class="btn-pub-outline btn-sm w-100 select-campaign-btn" data-campaign-id="<?= (int) $cmp['id'] ?>">
                  <?= $isHi ? 'इस अभियान को चुनें' : 'Select This Campaign' ?>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Donation Form + Transparency & Tax Info -->
    <div class="row g-4 mb-4" id="donation-form-card">
      <div class="col-lg-6">
        <div class="pub-card p-4 h-100">
          <div class="pub-kicker"><?= $isHi ? 'योगदान करें' : 'Make a Contribution' ?></div>
          <h3 class="fw-bold mb-1" style="color:var(--pub-navy);"><?= $isHi ? 'अभियान में योगदान करें' : 'Contribute to a Campaign' ?></h3>
          <p class="small text-muted mb-4">Records your contribution in the YSERF ledger and issues a verifiable receipt serial.</p>

          <form id="publicDonationForm" class="d-grid gap-3">
            <div>
              <label for="don-name" class="form-label small fw-bold">Donor / Organisation Name *</label>
              <input type="text" id="don-name" class="form-control" required placeholder="e.g. Siddharth Kulkarni">
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="don-email" class="form-label small fw-bold">Email Address *</label>
                <input type="email" id="don-email" class="form-control" required placeholder="donor@example.org">
              </div>
              <div class="col-sm-6">
                <label for="don-amount" class="form-label small fw-bold">Amount (INR ₹) *</label>
                <input type="number" id="don-amount" class="form-control fw-bold" min="100" step="50" value="2500" required>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ([500, 1000, 2500, 5000, 10000] as $preset): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary don-preset-btn" data-amount="<?= $preset ?>">₹<?= number_format($preset) ?></button>
              <?php endforeach; ?>
            </div>
            <div>
              <label for="don-campaign" class="form-label small fw-bold">Campaign / Project Head *</label>
              <select id="don-campaign" class="form-select" required>
                <?php foreach ($campaigns as $cmp): ?>
                  <option value="<?= (int) $cmp['id'] ?>" <?= (int) $cmp['id'] === $selectedCampaignId ? 'selected' : '' ?>>
                    <?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="don-pan" class="form-label small fw-bold">PAN (Optional for 80G)</label>
                <input type="text" id="don-pan" class="form-control text-uppercase" placeholder="ABCDE1234F" maxlength="10">
              </div>
              <div class="col-sm-6">
                <label for="don-mode" class="form-label small fw-bold">Payment Method</label>
                <select id="don-mode" class="form-select">
                  <option value="Online / UPI">Online / UPI</option>
                  <option value="NEFT / RTGS">NEFT / RTGS</option>
                  <option value="CSR Grant">CSR Grant</option>
                </select>
              </div>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="don-consent" required checked>
              <label class="form-check-label small text-muted" for="don-consent">
                I confirm this contribution is made voluntarily and agree to YSERF's <a href="<?= View::e($app->url('index.php?page=about#sec-policies')) ?>" class="text-decoration-underline">donation &amp; privacy policy</a>.
              </label>
            </div>
            <div id="don-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-gold py-2.5">
              <i class="bi bi-heart-fill"></i><span>Record Contribution &amp; Generate Receipt</span>
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-6 d-grid gap-4 align-content-start">
        <div class="pub-card p-4">
          <h5 class="fw-bold mb-2" style="color:var(--pub-navy);"><i class="bi bi-shield-check text-success me-2"></i>Transparency &amp; Fund Utilisation</h5>
          <p class="small text-muted mb-3">
            Every contribution is recorded in the YSERF central ledger under the selected campaign head and assigned a unique server-generated receipt serial verifiable through our public QR registry.
          </p>
          <div class="p-3 rounded bg-light border small">
            <div class="fw-bold text-dark mb-1">Tax Receipt &amp; Statutory Information</div>
            <div class="text-muted">
              Statutory Registry Status: <strong><?= View::e($statutoryStatus) ?></strong>. Official 80G tax-exemption claims apply strictly in accordance with verified Board filings and active registration status.
            </div>
          </div>
        </div>

        <div class="pub-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color:var(--pub-navy);">Verified Donation Ledger</h5>
            <a href="<?= View::e($app->url('login.php?portal=donor')) ?>" class="btn-pub-outline btn-sm">Donor Portal</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 small">
              <thead><tr><th>Receipt Serial</th><th>Donor</th><th>Campaign</th><th class="text-end">Amount</th><th class="text-end">Verify</th></tr></thead>
              <tbody>
                <?php foreach ($recentDonations as $don): ?>
                  <tr>
                    <td class="font-monospace fw-bold"><?= View::e($don['receipt_serial']) ?></td>
                    <td><?= View::e($don['donor_name']) ?></td>
                    <td><?= View::e($don['campaign_title'] ?: 'General Fund') ?></td>
                    <td class="text-end fw-bold">₹<?= number_format((float) $don['amount']) ?></td>
                    <td class="text-end"><a href="<?= View::e($app->url('index.php?page=verify&serial=' . urlencode($don['receipt_serial']))) ?>" class="btn btn-sm btn-outline-success py-0 px-2">QR</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="pub-card p-4">
          <h6 class="fw-bold mb-2" style="color:var(--pub-navy);">Donor Support &amp; CSR Desk</h6>
          <p class="small text-muted mb-2">For institutional CSR grants, NEFT/RTGS details, or receipt assistance:</p>
          <div class="small">
            <div><i class="bi bi-envelope me-2 text-warning"></i><?= View::e($contactEmail) ?></div>
            <div><i class="bi bi-telephone me-2 text-warning"></i><?= View::e($contactPhone) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Frequently Asked Questions -->
    <div class="pub-card p-4">
      <div class="pub-kicker">Donor FAQs</div>
      <h3 class="pub-h2 mb-4" style="font-size:1.5rem;">Frequently Asked Questions</h3>
      <div class="row g-4 small">
        <div class="col-md-4">
          <h6 class="fw-bold text-dark">How do I verify my donation receipt?</h6>
          <p class="text-muted mb-0">Every contribution receives a unique `YSERF-DON-*` serial number that can be verified anytime on our <a href="<?= View::e($app->url('index.php?page=verify')) ?>">QR Verification page</a>.</p>
        </div>
        <div class="col-md-4">
          <h6 class="fw-bold text-dark">Can organisations contribute under CSR?</h6>
          <p class="text-muted mb-0">Yes. Select "CSR Grant" under Payment Method or contact our registered office for formal MoU and project reporting.</p>
        </div>
        <div class="col-md-4">
          <h6 class="fw-bold text-dark">Where can I view my donation history?</h6>
          <p class="text-muted mb-0">Registered donors can sign in via the <a href="<?= View::e($app->url('login.php?portal=donor')) ?>">Donor Portal</a> to access receipts and campaign updates.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.querySelectorAll('.don-preset-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById('don-amount');
      if (input) input.value = btn.getAttribute('data-amount') || '2500';
    });
  });

  document.querySelectorAll('.select-campaign-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const sel = document.getElementById('don-campaign');
      const cid = btn.getAttribute('data-campaign-id');
      if (sel && cid) sel.value = cid;
      document.getElementById('donation-form-card')?.scrollIntoView({ behavior: 'smooth' });
    });
  });

  document.getElementById('publicDonationForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('don-feedback');
    const thanks = document.getElementById('donation-thanks-live');
    box.className = 'alert d-none';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=donate')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          donorName: document.getElementById('don-name').value,
          donorEmail: document.getElementById('don-email').value,
          amount: document.getElementById('don-amount').value,
          campaignId: document.getElementById('don-campaign').value,
          panNumber: document.getElementById('don-pan').value,
          paymentMode: document.getElementById('don-mode').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Contribution recording failed.');
      thanks.classList.remove('d-none');
      thanks.innerHTML = '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">' +
        '<div><h5 class="fw-bold mb-1">धन्यवाद / Thank You, ' + data.donorName + '!</h5>' +
        '<div class="small">Receipt Serial: <code>' + data.serial + '</code> • Amount: ₹' + Number(data.amount).toLocaleString('en-IN') + '</div></div>' +
        '<a class="btn btn-sm btn-dark" href="<?= View::e($app->url('index.php?page=verify&serial=')) ?>' + encodeURIComponent(data.serial) + '">Verify Receipt</a></div>';
      thanks.scrollIntoView({ behavior: 'smooth', block: 'center' });
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
