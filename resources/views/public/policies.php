<?php

use Yserf\Core\Translator;
use Yserf\Core\View;

$isHi = Translator::isHindi();
$pageRecord = $pageRecord ?? null;

View::partial('public/_page_hero', [
    'eyebrow' => $isHi ? 'शासन एवं अनुपालन' : 'Governance & Compliance',
    'title' => $pageRecord ? Translator::bi((string) $pageRecord['title_en'], $pageRecord['title_hi']) : ($isHi ? 'नीतियाँ, गोपनीयता एवं विधिक सूचना' : 'Policies, Privacy & Legal Governance'),
    'subtitle' => $pageRecord ? Translator::bi((string) $pageRecord['body_en'], $pageRecord['body_hi']) : 'Statutory disclosures, data protection commitments, and credential issuance rules.',
    'sectionLabel' => $isHi ? 'शासन' : 'Governance',
]);
?>

<section class="py-5">
  <div class="container d-grid gap-4">
    <div class="pub-card p-4" id="statutory">
      <h5 class="fw-bold mb-2" style="color:var(--pub-navy);">1. Statutory Registration Status (TBC)</h5>
      <p class="small text-muted mb-0">
        YSERF (Yuva Shakti Education, Research &amp; Social Welfare Foundation, ESTD. 2026) maintains strict accuracy in statutory representations. Registration numbers (Trust Deed, 12AB, 80G, CSR-1, NITI Aayog Darpan) are marked <strong>TBC</strong> until verified documents are published by the Board of Trustees.
      </p>
    </div>
    <div class="pub-card p-4" id="terms">
      <h5 class="fw-bold mb-2" style="color:var(--pub-navy);">2. Academic Credential &amp; Terms Policy</h5>
      <p class="small text-muted mb-0">
        YSERF issues institutional training, skill, research, seminar, FDP, and award certificates carrying server-allocated serial numbers. University degrees or statutory government diplomas are strictly disabled unless explicitly authorised by law.
      </p>
    </div>
    <div class="pub-card p-4" id="privacy">
      <h5 class="fw-bold mb-2" style="color:var(--pub-navy);">3. Privacy, Child &amp; Beneficiary Data Protection</h5>
      <p class="small text-muted mb-0">
        Student, child, donor, researcher, and beneficiary records are stored privately with role-based server access control. Identifiable photographs of students or beneficiaries are never published publicly without documented consent.
      </p>
    </div>
    <div class="pub-card p-4" id="disclaimer">
      <h5 class="fw-bold mb-2" style="color:var(--pub-navy);">4. Donation, Refund &amp; Legal Disclaimer</h5>
      <p class="small text-muted mb-0">
        All contributions receive an official YSERF receipt serial verifiable online. Refund or reconciliation requests are processed exclusively by authorised Accounts and Trustee approvers with audit logging. Tax-exemption claims apply only where statutory 80G registration is active and verified.
      </p>
    </div>
  </div>
</section>
