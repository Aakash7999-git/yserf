<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark fw-bold mb-2">Transparent Philanthropy &amp; CSR</span>
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'दान, धनसंग्रह एवं 80G रसीद' : 'Donations, Campaigns & 80G Receipts' ?></h1>
    <p class="text-light opacity-75 mb-0">Support verified foundation campaigns with server-issued receipt serials and instant thanks confirmation.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div id="donation-thanks-live" class="alert alert-success border-0 shadow-sm p-4 rounded-4 mb-4 d-none" role="status"></div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="yserf-card p-4 p-md-5">
          <h4 class="fw-bold text-yserf-navy mb-1">Contribute to a Campaign</h4>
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
            <div>
              <label for="don-campaign" class="form-label small fw-bold">Campaign / Project Head *</label>
              <select id="don-campaign" class="form-select" required>
                <?php foreach ($campaigns as $cmp): ?>
                  <option value="<?= (int) $cmp['id'] ?>"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="don-pan" class="form-label small fw-bold">PAN (Optional for 80G)</label>
                <input type="text" id="don-pan" class="form-control text-uppercase" placeholder="ABCDE1234F" maxlength="10">
              </div>
              <div class="col-sm-6">
                <label for="don-mode" class="form-label small fw-bold">Payment Mode</label>
                <select id="don-mode" class="form-select">
                  <option value="Online / UPI">Online / UPI</option>
                  <option value="NEFT / RTGS">NEFT / RTGS</option>
                  <option value="CSR Grant">CSR Grant</option>
                </select>
              </div>
            </div>
            <div id="don-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn btn-yserf-gold py-2.5">
              <i class="bi bi-heart-fill me-1"></i>Record Contribution &amp; Generate Receipt
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-7 d-grid gap-4 align-content-start">
        <div class="row g-3">
          <?php foreach ($campaigns as $cmp):
            $goal = max(1, (float) $cmp['goal_amount']);
            $pct = min(100, round(((float) $cmp['raised_amount'] / $goal) * 100));
          ?>
            <div class="col-md-4">
              <div class="yserf-card h-100 d-flex flex-column">
                <div class="yserf-card-img-wrap">
                  <img src="<?= View::e($app->url($cmp['image_path'] ?: 'assets/images/ngo/community-health.webp')) ?>" alt="<?= View::e($cmp['title_en']) ?>" loading="lazy">
                </div>
                <div class="p-3 flex-grow-1 d-flex flex-column">
                  <h6 class="fw-bold text-yserf-navy mb-1"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></h6>
                  <p class="small text-muted flex-grow-1 mb-2"><?= View::e($cmp['description_en']) ?></p>
                  <div class="small fw-bold text-yserf-green mb-1">₹<?= number_format((float) $cmp['raised_amount']) ?> / ₹<?= number_format($goal) ?></div>
                  <div class="progress" style="height:6px;"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="yserf-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-yserf-navy mb-0">Verified Donation Ledger</h5>
            <a href="<?= View::e($app->url('login.php?portal=donor')) ?>" class="btn btn-sm btn-outline-primary">Donor Portal</a>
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
      </div>
    </div>
  </div>
</section>

<script>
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
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger';
      box.textContent = err.message;
    }
  });
</script>
