<?php

use Yserf\Core\Translator;
use Yserf\Core\View;

$isHi = Translator::isHindi();

View::partial('public/_page_hero', [
    'title' => $isHi ? 'दृष्टि, लक्ष्य, ध्येय वाक्य एवं उद्देश्य' : 'Vision, Mission & Core Objectives',
    'subtitle' => Translator::get('org_motto'),
    'sectionLabel' => $isHi ? 'हमारे बारे में' : 'About Us',
    'sectionUrl' => 'index.php?page=about' . ($isHi ? '&lang=hi' : ''),
]);
?>

<section class="pub-section">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-lg-4">
        <div class="pub-card p-4 h-100">
          <span class="pub-kicker">Vision</span>
          <h3 class="pub-h3 mb-2">An Educated, Innovative, Self-Reliant and Inclusive Society.</h3>
          <p class="small text-muted mb-0">Empowering Youth &bull; Enriching Society &bull; Building a Sustainable Future.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="pub-card p-4 h-100">
          <span class="pub-kicker">Mission</span>
          <h3 class="pub-h3 mb-2">Six Strategic Pillars</h3>
          <ul class="small text-muted mb-0 ps-3 d-grid gap-1">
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
        <div class="pub-card p-4 h-100 text-white" style="background:var(--pub-navy);border-color:var(--pub-navy);">
          <span class="pub-kicker text-warning">Commitment</span>
          <h3 class="pub-h3 text-white mb-2">Our Pledge</h3>
          <p class="small text-light opacity-90 mb-0">
            Our commitment is to make knowledge accessible to all, transform research into solutions for societal challenges, make service a foundation of humanity, and harness innovation to create a better, inclusive, and sustainable future for generations to come.
          </p>
        </div>
      </div>
    </div>

    <div class="border-top pt-5">
      <span class="pub-kicker"><?= $isHi ? 'रणनीतिक लक्ष्य' : 'Strategic Mandate' ?></span>
      <h2 class="pub-h2 mb-4" style="font-size:1.75rem;"><?= $isHi ? 'प्रमुख संस्थागत उद्देश्य' : 'Key Institutional Objectives' ?></h2>
      <div class="row g-3 small text-muted">
        <div class="col-md-6"><i class="bi bi-check2 text-success me-2"></i>Expand affordable digital, vocational, and academic certificate programs for youth and women.</div>
        <div class="col-md-6"><i class="bi bi-check2 text-success me-2"></i>Establish Chapter 54 research centres, AI/data labs, and open-access publications.</div>
        <div class="col-md-6"><i class="bi bi-check2 text-success me-2"></i>Deliver preventive health, nutrition, environmental conservation, and rural agricultural training.</div>
        <div class="col-md-6"><i class="bi bi-check2 text-success me-2"></i>Maintain 100% transparent, QR-verified academic credentials and audited 80G philanthropy.</div>
      </div>
    </div>
  </div>
</section>
