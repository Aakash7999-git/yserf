<?php

use Yserf\Core\Translator;
use Yserf\Core\View;

$isHi = Translator::isHindi();
?>
<section class="bg-yserf-navy text-white py-5">
  <div class="container py-3">
    <h1 class="fw-extrabold mb-2"><?= $isHi ? 'दृष्टि, लक्ष्य, ध्येय वाक्य एवं उद्देश्य' : 'Vision, Mission & Core Objectives' ?></h1>
    <p class="text-yserf-gold fw-semibold mb-0"><?= View::e(Translator::get('org_motto')) ?></p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-white border shadow-sm h-100">
          <span class="badge bg-primary-subtle text-primary mb-2">VISION</span>
          <h4 class="fw-bold text-yserf-navy">An Educated, Innovative, Self-Reliant and Inclusive Society.</h4>
          <p class="small text-muted mb-0">Empowering Youth &bull; Enriching Society &bull; Building a Sustainable Future.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-white border shadow-sm h-100">
          <span class="badge bg-success-subtle text-success mb-2">MISSION</span>
          <h4 class="fw-bold text-yserf-green">Six Strategic Pillars</h4>
          <ul class="small text-muted mb-0 ps-3">
            <li>Education &amp; Foundational Literacy</li>
            <li>Open Research &amp; Scientometrics</li>
            <li>Technological Innovation</li>
            <li>Vocational Skill Development</li>
            <li>Grassroots Social Welfare</li>
            <li>Sustainable Rural Development</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-yserf-navy text-white shadow-sm h-100">
          <span class="badge bg-warning text-dark mb-2">COMMITMENT</span>
          <p class="small text-light opacity-90 mb-0">
            Our commitment is to make knowledge accessible to all, transform research into solutions for societal challenges, make service a foundation of humanity, and harness innovation to create a better, inclusive, and sustainable future for generations to come.
          </p>
        </div>
      </div>
    </div>

    <div class="p-4 p-md-5 bg-white rounded-4 border shadow-sm">
      <h3 class="fw-bold text-yserf-navy mb-3"><?= $isHi ? 'प्रमुख संस्थागत उद्देश्य' : 'Key Institutional Objectives' ?></h3>
      <div class="row g-3 small text-muted">
        <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Expand affordable digital, vocational, and academic certificate programs for youth and women.</div>
        <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Establish Chapter 54 research centres, AI/data labs, and open-access publications.</div>
        <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Deliver preventive health, nutrition, environmental conservation, and rural agricultural training.</div>
        <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Maintain 100% transparent, QR-verified academic credentials and audited 80G philanthropy.</div>
      </div>
    </div>
  </div>
</section>
