<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$orgSettings = $orgSettings ?? [];
$pageRecord = $pageRecord ?? null;
$trustees = $trustees ?? [];

$aboutBody = $pageRecord
    ? Translator::bi((string) $pageRecord['body_en'], $pageRecord['body_hi'])
    : 'Yuva Shakti Education, Research & Social Welfare Foundation (ESTD. 2026) bridges accessible skill education, open research, and community welfare.';

$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC (Registrations To Be Documented)';
$mottoText = Translator::bi(
    $orgSettings['motto_en'] ?? 'Education • Research • Service • Innovation • Humanity • Nation Building',
    $orgSettings['motto_hi'] ?? 'विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण'
);
$langSuffix = $isHi ? '&lang=hi' : '';
$langHomeSuffix = $isHi ? '?lang=hi' : '';

// Strictly separate verified Founder, Board of Trustees (7), and Head of IT & Media without mixing roles
$founderRow = null;
$itMediaLead = null;
$boardTrustees = [];
foreach ($trustees as $tr) {
    $desig = strtolower((string) ($tr['designation_en'] ?? ''));
    if ($founderRow === null && str_contains($desig, 'founder')) {
        $founderRow = $tr;
    } elseif ($itMediaLead === null && (str_contains($desig, 'it') || str_contains($desig, 'media'))) {
        $itMediaLead = $tr;
    } else {
        $boardTrustees[] = $tr;
    }
}

$videoRelPath = 'assets/video/' . rawurlencode('WhatsApp Video 2026-12-10 at 8.27.14 PM.mp4');
$audioRelPath = 'assets/audio/' . rawurlencode('anthemsong.mpeg');
?>

<!-- 1. Redesigned About Us Landing Hero (Clean Light Ivory Split, Zero Breadcrumb Clutter) -->
<section class="pub-about-hero" id="sec-about-hero">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <span class="pub-role-badge mb-2">
          <i class="bi bi-award-fill me-1" style="color: #D98A35;" aria-hidden="true"></i>
          <?= $isHi ? 'स्थापना 2026 • उत्तर प्रदेश एवं भारत' : 'ESTD. 2026 • UTTAR PRADESH & INDIA' ?>
        </span>
        <div class="pub-accent-bar mb-2" aria-hidden="true"></div>
        <h1 class="pub-h1 mb-2" style="color: #252525;">
          <?php if ($isHi): ?>
            <span class="pub-highlight-blue">युवा शक्ति</span> के बारे में
          <?php else: ?>
            About <span class="pub-highlight-blue">Yuva Shakti</span>
          <?php endif; ?>
        </h1>
        <p class="pub-about-hero-sub mb-2">
          <?= $isHi ? 'शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन' : 'Education, Research & Social Welfare Foundation' ?>
        </p>
        <p class="pub-about-hero-lead mb-3">
          <?= $isHi
              ? 'शिक्षा, अनुसंधान और समाज कल्याण की पहलों के माध्यम से व्यक्तियों को सशक्त बनाने, समुदायों को सुदृढ़ करने और सार्थक सामाजिक परिवर्तन लाने के लिए समर्पित।'
              : 'Dedicated to empowering individuals, strengthening communities, and creating meaningful social change through education, research, and social welfare.' ?>
        </p>
        <div class="pub-anchor-strip" aria-label="About page sections">
          <a href="#sec-about-foundation" class="pub-anchor-pill"><?= $isHi ? 'हम कौन हैं' : 'Who We Are' ?></a>
          <a href="#sec-vision-mission" class="pub-anchor-pill"><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></a>
          <a href="#sec-objectives" class="pub-anchor-pill"><?= $isHi ? 'मूल्य एवं उद्देश्य' : 'Objectives & Values' ?></a>
          <?php if ($founderRow): ?>
            <a href="#sec-founder" class="pub-anchor-pill"><?= $isHi ? 'संस्थापक परिचय' : 'Founder Profile' ?></a>
          <?php endif; ?>
          <?php if (!empty($boardTrustees)): ?>
            <a href="#sec-trustees" class="pub-anchor-pill"><?= $isHi ? 'न्यासी मंडल' : 'Board of Trustees' ?></a>
          <?php endif; ?>
          <?php if ($itMediaLead): ?>
            <a href="#sec-media-head" class="pub-anchor-pill"><?= $isHi ? 'मीडिया प्रमुख' : 'Media Head' ?></a>
          <?php endif; ?>
          <a href="#sec-about-media" class="pub-anchor-pill"><?= $isHi ? 'वीडियो एवं ऑडियो' : 'Videos & Audio' ?></a>
          <a href="#sec-policies" class="pub-anchor-pill"><?= $isHi ? 'नीतियां एवं शासन' : 'Policies' ?></a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="pub-about-hero-frame">
          <img src="<?= View::e($app->asset('images/about/about-landing-community.webp')) ?>"
               alt="Indian educators, youth leaders, and rural citizens seated together in an Uttar Pradesh community courtyard dialogue"
               loading="eager">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Who We Are — Identity, Roots & Live Platform Scale -->
<section class="pub-section reveal" id="sec-about-foundation">
  <div class="container">
    <div class="row g-4 align-items-center mb-4">
      <div class="col-lg-6">
        <div class="pub-photo-frame shadow-sm border" style="aspect-ratio: 3/2;">
          <img src="<?= View::e($app->asset('images/about/who-we-are-learning.webp')) ?>" alt="Indian children participating in community classroom education guided by an educator" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'हमारा परिचय' : 'Who We Are' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'शिक्षा, अनुसंधान और जमीनी जनसेवा का संगम' : 'Integrating Education, Research & Grassroots Social Welfare' ?></h2>
        <p class="pub-lead mb-2"><?= nl2br(View::e($aboutBody)) ?></p>
        <p class="text-muted small mb-3" style="line-height: 1.65;">
          <?= $isHi
              ? 'कानपुर नगर (उत्तर प्रदेश) में स्थापित यह फाउंडेशन युवाओं, महिलाओं और ग्रामीण व आदिवासी समुदायों को सुलभ व्यावसायिक प्रशिक्षण, खुला अकादमिक शोध, डिजिटल साक्षरता और पारदर्शी सामुदायिक कल्याण पहलों से जोड़ता है।'
              : 'Anchored in Kanpur Nagar, Uttar Pradesh, the foundation connects youth, women, and rural households with accessible vocational training, Chapter 54 research initiatives, digital empowerment, and accountable trust stewardship.' ?>
        </p>
        <div class="pub-identity-box p-3 rounded mb-3 small">
          <div class="fw-semibold text-dark mb-1">
            <i class="bi bi-geo-alt-fill me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <?= $isHi ? 'पंजीकृत कार्यालय:' : 'Registered Office:' ?> <?= View::e($regOffice) ?>
          </div>
          <div class="text-muted mb-1">
            <i class="bi bi-patch-check me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <?= $isHi ? 'स्थापना वर्ष:' : 'Established:' ?> 2026 &bull; <?= $isHi ? 'वैधानिक स्थिति:' : 'Statutory Registry Status:' ?> <?= View::e($statutoryStatus) ?>
          </div>
          <div class="text-muted">
            <i class="bi bi-stars me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <strong><?= $isHi ? 'ध्येय वाक्य:' : 'Institutional Motto:' ?></strong> <?= View::e($mottoText) ?>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="#sec-founder" class="btn-pub-navy"><?= $isHi ? 'संस्थापक परिचय देखें' : 'Read Founder Profile' ?></a>
          <a href="#sec-about-media" class="btn-pub-outline"><?= $isHi ? 'परिचय फिल्म एवं संस्था गीत' : 'Foundation Film & Anthem' ?></a>
        </div>
      </div>
    </div>

    <div class="pub-stats-strip rounded mt-3">
      <div class="row g-4 px-3">
        <div class="col-6 col-md-3">
          <div class="pub-stat-item">
            <div class="pub-stat-num" data-countup="<?= (int) ($stats['departments'] ?? 13) ?>"><?= (int) ($stats['departments'] ?? 13) ?></div>
            <div class="pub-stat-label"><?= $isHi ? 'सक्रिय विभाग' : 'Core Departments' ?></div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pub-stat-item">
            <div class="pub-stat-num" data-countup="<?= (int) ($stats['courses'] ?? 73) ?>"><?= (int) ($stats['courses'] ?? 73) ?></div>
            <div class="pub-stat-label"><?= $isHi ? 'शैक्षणिक एवं कौशल पाठ्यक्रम' : 'Courses & Programs' ?></div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pub-stat-item">
            <div class="pub-stat-num" data-countup="<?= count($institutions ?? []) ?>"><?= count($institutions ?? []) ?></div>
            <div class="pub-stat-label"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pub-stat-item">
            <div class="pub-stat-num" data-countup="<?= (int) ($stats['projects'] ?? 3) ?>"><?= (int) ($stats['projects'] ?? 3) ?></div>
            <div class="pub-stat-label"><?= $isHi ? 'सक्रिय सामुदायिक परियोजनाएँ' : 'Active NGO Projects' ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Our Vision & Mission -->
<section class="pub-section pub-section-tinted reveal" id="sec-vision-mission">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width: 650px;">
      <span class="pub-kicker"><?= $isHi ? 'दृष्टि एवं दिशा' : 'Guiding Purpose' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारी दृष्टि और मिशन' : 'Our Vision & Mission' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi ? 'युवा सशक्तिकरण, समाज समृद्धि और एक सतत समावेशी भविष्य के निर्माण के प्रति हमारी साझा दिशा।' : 'Empowering Youth • Enriching Society • Building a Sustainable Future.' ?>
      </p>
    </div>

    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6">
        <article class="pub-vision-card h-100 p-4 d-flex flex-column justify-content-between">
          <div>
            <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'compass', 'tone' => 'blue']); ?></div>
            <span class="pub-kicker d-block mb-1"><?= $isHi ? 'हमारी दृष्टि' : 'Our Vision' ?></span>
            <h3 class="pub-h3 mb-2">
              <?= $isHi ? 'एक शिक्षित, नवोन्मेषी, आत्मनिर्भर एवं समावेशी समाज।' : 'An Educated, Innovative, Self-Reliant and Inclusive Society.' ?>
            </h3>
            <p class="small text-muted mb-0" style="line-height: 1.65;">
              <?= $isHi
                  ? 'ज्ञान को सभी के लिए सुलभ बनाना, वैज्ञानिक शोध को सामाजिक चुनौतियों के व्यावहारिक समाधान में बदलना, जनसेवा को मानवता का आधार बनाना और आने वाली पीढ़ियों के लिए एक सतत व न्यायपूर्ण भविष्य निर्मित करना हमारी दीर्घकालिक दृष्टि है।'
                  : 'We envision a society where quality learning is accessible to every citizen, research transforms into real-world social solutions, compassionate service strengthens community bonds, and innovation nurtures inclusive progress for future generations.' ?>
            </p>
          </div>
          <div class="mt-3 pt-3 border-top small fw-semibold" style="color: var(--pub-saffron-deep);">
            <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
            <?= $isHi ? 'युवा सशक्तिकरण • समाज कल्याण • सतत भविष्य निर्माण' : 'Empowering Youth • Enriching Society • Building a Sustainable Future' ?>
          </div>
        </article>
      </div>

      <div class="col-lg-6">
        <article class="pub-vision-card h-100 p-4 d-flex flex-column justify-content-between">
          <div>
            <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'target', 'tone' => 'indigo']); ?></div>
            <span class="pub-kicker d-block mb-1"><?= $isHi ? 'हमारा मिशन' : 'Our Mission' ?></span>
            <h3 class="pub-h3 mb-3"><?= $isHi ? 'छह रणनीतिक कार्य स्तंभ' : 'Six Strategic Pillars of Action' ?></h3>
            <div class="row g-2 small text-muted">
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'शिक्षा एवं आधारभूत साक्षरता' : 'Education & Foundational Literacy' ?></span>
              </div>
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'खुला अनुसंधान एवं साइंटोमेट्रिक्स' : 'Open Research & Scientometrics' ?></span>
              </div>
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'तकनीकी एवं डिजिटल नवाचार' : 'Technological Innovation' ?></span>
              </div>
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'व्यावसायिक कौशल विकास' : 'Vocational Skill Development' ?></span>
              </div>
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'जमीनी समाज कल्याण एवं स्वास्थ्य' : 'Grassroots Social Welfare' ?></span>
              </div>
              <div class="col-sm-6 d-flex align-items-start gap-2">
                <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <span><?= $isHi ? 'सतत ग्रामीण एवं पर्यावरण विकास' : 'Sustainable Rural Development' ?></span>
              </div>
            </div>
          </div>
          <div class="mt-3 pt-3 border-top small text-muted">
            <?= $isHi
                ? 'प्रत्येक स्तंभ पारदर्शी न्यास प्रशासन और मापनीय सामुदायिक परिणामों के साथ संचालित होता है।'
                : 'Each pillar is executed through published institutional programmes, transparent trust administration, and verifiable documentation.' ?>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 4. Our Objectives & Core Values -->
<section class="pub-section reveal" id="sec-objectives">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width: 670px;">
      <span class="pub-kicker"><?= $isHi ? 'उद्देश्य एवं मूल्य' : 'Identity & Strategic Mandate' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'संस्थागत उद्देश्य एवं मूल सिद्धांत' : 'Our Objectives & Core Values' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'चार मूल सिद्धांतों पर आधारित हमारे प्रमुख रणनीतिक उद्देश्य।'
            : 'Four foundational principles anchored by concrete institutional commitments across Uttar Pradesh and India.' ?>
      </p>
    </div>

    <!-- Core Institutional Values (Knowledge, Innovation, Compassion, Integrity) -->
    <div class="row g-3 g-lg-4 mb-4">
      <div class="col-md-6 col-lg-3">
        <div class="pub-value-tile p-4 h-100">
          <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'education', 'tone' => 'blue']); ?></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.12rem;"><?= $isHi ? 'ज्ञान (Knowledge)' : 'Knowledge' ?></h3>
          <p class="small text-muted mb-0">
            <?= $isHi ? (int) ($stats['departments'] ?? 13) . ' शैक्षणिक एवं कल्याणकारी विभागों के माध्यम से सुलभ शिक्षा एवं प्रशिक्षण।' : 'Accessible skill certification and literacy programmes across ' . (int) ($stats['departments'] ?? 13) . ' dedicated departments.' ?>
          </p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-value-tile p-4 h-100">
          <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'research', 'tone' => 'cyan']); ?></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.12rem;"><?= $isHi ? 'नवाचार (Innovation)' : 'Innovation' ?></h3>
          <p class="small text-muted mb-0">
            <?= $isHi ? 'अध्याय 54 अनुसंधान प्रभाग, डिजिटल कौशल एवं खुली शैक्षणिक पहल।' : 'Applied rural labs, Chapter 54 research units, and modern IT skills for Indian youth.' ?>
          </p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-value-tile p-4 h-100">
          <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'welfare', 'tone' => 'green']); ?></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.12rem;"><?= $isHi ? 'करुणा (Compassion)' : 'Compassion' ?></h3>
          <p class="small text-muted mb-0">
            <?= $isHi ? 'स्वास्थ्य शिविर, ग्रामीण साक्षरता, महिला सशक्तिकरण एवं पर्यावरण संरक्षण।' : 'Direct rural health camps, women welfare drives, literacy hubs, and environmental action.' ?>
          </p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-value-tile p-4 h-100">
          <div class="mb-3"><?php View::partial('public/_svg_icon', ['name' => 'shield', 'tone' => 'navy']); ?></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.12rem;"><?= $isHi ? 'सत्यनिष्ठा (Integrity)' : 'Integrity' ?></h3>
          <p class="small text-muted mb-0">
            <?= $isHi ? 'क्यूआर-सत्यापित प्रमाणपत्र, रसीद क्रमांक एवं न्यासी मंडल द्वारा पारदर्शी निरीक्षण।' : 'Server-verified QR documents, serialized receipts, and accountable Board oversight.' ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Strategic Objectives Grid -->
    <div class="pub-objectives-panel p-4">
      <div class="row g-4 align-items-center">
        <div class="col-lg-4">
          <span class="pub-kicker"><?= $isHi ? 'रणनीतिक लक्ष्य' : 'Key Objectives' ?></span>
          <h3 class="pub-h3 mb-2"><?= $isHi ? 'सार्थक एवं मापनीय कार्यदिशा' : 'Translating Purpose Into Measurable Outcomes' ?></h3>
          <p class="small text-muted mb-0">
            <?= $isHi
                ? 'युवा शक्ति के सभी शैक्षणिक, शोध एवं सामाजिक कार्यक्रम निम्नलिखित चार प्रमुख संस्थागत उद्देश्यों के अनुरूप संचालित होते हैं।'
                : 'Every course, research unit, health outreach camp, and certificate registry operates around four documented objectives.' ?>
          </p>
        </div>
        <div class="col-lg-8">
          <div class="row g-3 small">
            <div class="col-md-6">
              <div class="p-3 bg-white rounded border h-100 d-flex gap-3">
                <i class="bi bi-mortarboard-fill fs-5 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <div>
                  <strong class="d-block text-dark mb-1"><?= $isHi ? 'सुलभ डिजिटल एवं व्यावसायिक शिक्षा' : 'Accessible Certification Programmes' ?></strong>
                  <span class="text-muted"><?= $isHi ? 'युवाओं और महिलाओं के लिए किफायती डिजिटल, व्यावसायिक और शैक्षणिक प्रमाणपत्र कार्यक्रमों का विस्तार।' : 'Expand affordable digital, vocational, and academic certificate programs for youth and women.' ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 bg-white rounded border h-100 d-flex gap-3">
                <i class="bi bi-journal-code fs-5 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <div>
                  <strong class="d-block text-dark mb-1"><?= $isHi ? 'अध्याय 54 शोध एवं प्रकाशन' : 'Chapter 54 Research & Open Publications' ?></strong>
                  <span class="text-muted"><?= $isHi ? 'अध्याय 54 अनुसंधान केंद्रों, एआई/डेटा प्रयोगशालाओं और ओपन-एक्सेस प्रकाशनों की स्थापना।' : 'Establish Chapter 54 research centres, AI/data labs, and open-access academic publications.' ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 bg-white rounded border h-100 d-flex gap-3">
                <i class="bi bi-tree-fill fs-5 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <div>
                  <strong class="d-block text-dark mb-1"><?= $isHi ? 'स्वास्थ्य, पर्यावरण एवं ग्रामीण प्रशिक्षण' : 'Community Health & Rural Sustainability' ?></strong>
                  <span class="text-muted"><?= $isHi ? 'निवारक स्वास्थ्य, पोषण, पर्यावरण संरक्षण और ग्रामीण कृषि प्रशिक्षण प्रदान करना।' : 'Deliver preventive health, nutrition, environmental conservation, and rural agricultural training.' ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 bg-white rounded border h-100 d-flex gap-3">
                <i class="bi bi-shield-check fs-5 flex-shrink-0" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
                <div>
                  <strong class="d-block text-dark mb-1"><?= $isHi ? 'पारदर्शी प्रमाणन एवं लोक कल्याण' : 'Audited Stewardship & Verification' ?></strong>
                  <span class="text-muted"><?= $isHi ? '100% पारदर्शी, क्यूआर-सत्यापित शैक्षणिक प्रमाणपत्र एवं लेखांकित लोक कल्याण व्यवस्था।' : 'Maintain 100% transparent, QR-verified academic credentials and audited philanthropy records.' ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Founder's Profile — The Vision Behind Yuva Shakti -->
<?php if ($founderRow): ?>
<section class="pub-section pub-section-tinted reveal" id="sec-founder">
  <div class="container">
    <div class="mb-4">
      <span class="pub-kicker"><?= $isHi ? 'संस्थापक नेतृत्व' : 'The Vision Behind Yuva Shakti' ?></span>
      <h2 class="pub-h2 mb-0"><?= $isHi ? 'संस्थापक परिचय एवं संदेश' : 'Message from the Founder' ?></h2>
    </div>

    <div class="pub-founder-card p-4">
      <div class="row g-4 align-items-center">
        <div class="col-lg-5">
          <div class="pub-founder-portrait-wrap">
            <img src="<?= View::e($app->url($founderRow['photo_path'] ?: 'assets/images/leadership/shubham-sachan.webp')) ?>"
                 alt="<?= View::e($founderRow['name_en']) ?> — <?= View::e($founderRow['designation_en']) ?>"
                 loading="lazy">
          </div>
        </div>
        <div class="col-lg-7">
          <span class="pub-role-badge mb-2"><?= View::e(Translator::bi($founderRow['designation_en'], $founderRow['designation_hi'])) ?></span>
          <h3 class="pub-h2 mb-2"><?= View::e(Translator::bi($founderRow['name_en'], $founderRow['name_hi'])) ?></h3>
          <p class="text-muted mb-3">
            <?= View::e(Translator::bi($founderRow['bio_en'], $founderRow['bio_hi'])) ?>
          </p>

          <blockquote class="pub-founder-quote my-3 my-md-4">
            <?= $isHi
                ? 'युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन उत्तर प्रदेश और भारत भर के ग्रामीण तथा जनजातीय समुदायों को सशक्त बनाने के लिए समर्पित है। हमारा मुख्य मिशन समर्पित संस्थानों और नैतिक सामाजिक कार्य के माध्यम से निःशुल्क गुणवत्तापूर्ण शिक्षा व सुलभ स्वास्थ्य सेवा प्रदान करने के साथ-साथ कौशल विकास, महिला सशक्तिकरण, पर्यावरण संरक्षण और शैक्षणिक अनुसंधान को बढ़ावा देना है।'
                : 'Yuva Shakti Education, Research &amp; Social Welfare Foundation is dedicated to empowering rural and tribal communities across Uttar Pradesh and India. Our core mission focuses on providing free quality education and accessible healthcare, alongside driving skill development, women empowerment, environmental conservation, and academic research through dedicated institutions and ethical social work.' ?>
          </blockquote>
          <p class="small text-muted mb-4">
            <em><?= $isHi ? 'संस्थागत प्रारूप वक्तव्य — संस्थापक द्वारा अनुमोदन हेतु संपादनीय।' : 'Institutional founding statement drafted in accordance with the Foundation Charter; editable for formal Founder sign-off.' ?></em>
          </p>

          <div class="border-top pt-4">
            <div class="small fw-semibold text-uppercase text-muted mb-2" style="letter-spacing: 0.06em;">
              <?= $isHi ? 'संस्थापक कार्यालय संपर्क' : 'Direct Founder Contact' ?>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <a href="tel:+919369910755" class="pub-founder-contact-pill is-call" aria-label="Call Founder at +91 93699 10755">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                <span>+91 93699 10755</span>
              </a>
              <a href="https://wa.me/919369910755" target="_blank" rel="noopener noreferrer" class="pub-founder-contact-pill is-wa" aria-label="Contact Founder on WhatsApp +91 93699 10755">
                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                <span><?= $isHi ? 'व्हाट्सएप संपर्क' : 'WhatsApp Contact' ?></span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 6. Board of Trustees — All Trustees in One Consistent Frame -->
<?php if (!empty($boardTrustees)): ?>
<section class="pub-section reveal" id="sec-trustees">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width: 680px;">
      <span class="pub-kicker"><?= $isHi ? 'न्यास प्रशासन' : 'Board Governance' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारा न्यासी मंडल' : 'Our Board of Trustees' ?></h2>
      <p class="pub-lead mb-2">
        <?= $isHi ? 'सकारात्मक सामाजिक परिवर्तन के लिए साझा उत्तरदायित्व, प्रतिबद्धता और स्पष्ट दृष्टि द्वारा निर्देशित।' : 'Guided by shared responsibility, commitment, and a vision for positive social change.' ?>
      </p>
      <p class="small text-muted mb-0">
        <?= $isHi
            ? 'न्यासी मंडल के सभी सदस्यों के अनुमोदित चित्र एवं आधिकारिक भूमिकाएँ यहाँ पारदर्शी रूप से प्रकाशित हैं।'
            : 'Approved trustee photographs and verified institutional roles published under trust governance.' ?>
      </p>
    </div>

    <div class="row g-4 justify-content-center">
      <?php foreach ($boardTrustees as $tr): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
          <article class="pub-trustee-card w-100">
            <div class="pub-trustee-portrait">
              <?php if (!empty($tr['photo_path'])): ?>
                <img src="<?= View::e($app->url($tr['photo_path'])) ?>"
                     alt="<?= View::e($tr['name_en']) ?> — <?= View::e($tr['designation_en']) ?>"
                     loading="lazy">
              <?php else: ?>
                <div class="pub-trustee-placeholder" aria-hidden="true">
                  <i class="bi bi-person-badge"></i>
                </div>
              <?php endif; ?>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <h3 class="pub-h3 mb-1" style="font-size: 1.02rem;"><?= View::e(Translator::bi($tr['name_en'], $tr['name_hi'])) ?></h3>
              <div class="small fw-semibold mb-2" style="color: var(--pub-saffron-deep);">
                <?= View::e(Translator::bi($tr['designation_en'], $tr['designation_hi'])) ?>
              </div>
              <p class="small text-muted mb-0 flex-grow-1"><?= View::e(Translator::bi($tr['bio_en'], $tr['bio_hi'])) ?></p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 7. Media & Communications — Separate Profile for Media Head -->
<?php if ($itMediaLead): ?>
<section class="pub-section pub-section-tinted reveal" id="sec-media-head">
  <div class="container">
    <div class="mb-4">
      <span class="pub-kicker"><?= $isHi ? 'तकनीकी एवं संचार प्रभाग' : 'Media & Communications' ?></span>
      <h2 class="pub-h2 mb-0"><?= $isHi ? 'मीडिया प्रमुख' : 'Media Head' ?></h2>
    </div>

    <div class="pub-media-head-card p-4">
      <div class="row g-4 align-items-center">
        <div class="col-md-4 col-lg-3">
          <div class="pub-media-portrait-wrap">
            <img src="<?= View::e($app->url($itMediaLead['photo_path'] ?: 'assets/images/leadership/aakash-pandey.webp')) ?>"
                 alt="<?= View::e($itMediaLead['name_en']) ?> — <?= View::e($itMediaLead['designation_en']) ?>"
                 loading="lazy">
          </div>
        </div>
        <div class="col-md-8 col-lg-9">
          <span class="pub-role-badge mb-2"><?= View::e(Translator::bi($itMediaLead['designation_en'], $itMediaLead['designation_hi'])) ?></span>
          <h3 class="pub-h2 mb-2"><?= View::e(Translator::bi($itMediaLead['name_en'], $itMediaLead['name_hi'])) ?></h3>
          <p class="pub-lead mb-3">
            <?= View::e(Translator::bi($itMediaLead['bio_en'], $itMediaLead['bio_hi'])) ?>
          </p>
          <div class="d-flex flex-wrap align-items-center gap-3 pt-2 border-top">
            <span class="small text-muted">
              <i class="bi bi-broadcast me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
              <?= $isHi ? 'आधिकारिक डिजिटल अवसंरचना एवं मीडिया प्रभाग समन्वय' : 'Digital Infrastructure, Institutional ERP Governance & Official Media Wing' ?>
            </span>
            <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#media')) ?>" class="pub-link-arrow ms-md-auto">
              <span><?= $isHi ? 'आईटी एवं मीडिया प्रभाग देखें' : 'Explore IT & Media Wing' ?></span>
              <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 8. Organizational Structure & Foundation Visual-Audio Showcase -->
<section class="pub-section reveal" id="sec-org-structure">
  <div class="container">
    <div class="mb-4" style="max-width: 680px;">
      <span class="pub-kicker"><?= $isHi ? 'संगठनात्मक ढाँचा' : 'Governance Architecture' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारा संगठनात्मक नेतृत्व' : 'Our Organizational Leadership' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'संस्थापक नेतृत्व, न्यासी मंडल, डिजिटल-मीडिया समन्वय और कार्यक्रम प्रभागों की स्पष्ट प्रशासनिक संरचना।'
            : 'Clear alignment between founding stewardship, Board oversight, media systems, and operational departments.' ?>
      </p>
    </div>

    <!-- Visual Organizational Governance Hierarchy Diagram -->
    <div class="p-3 p-md-4 rounded border shadow-sm mb-3 d-none d-md-block" style="background: #FAFAF8; border-color: #EAE2D7 !important;">
      <svg viewBox="0 0 920 110" width="100%" height="auto" role="img" aria-label="Yuva Shakti Organizational Flow Diagram">
        <defs>
          <marker id="orgArrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
            <path d="M 0 1 L 10 5 L 0 9 z" fill="#D98A35"/>
          </marker>
        </defs>
        <line x1="215" y1="55" x2="258" y2="55" stroke="#D98A35" stroke-width="2" marker-end="url(#orgArrow)"/>
        <line x1="445" y1="55" x2="488" y2="55" stroke="#0D9488" stroke-width="2" marker-end="url(#orgArrow)"/>
        <line x1="675" y1="55" x2="718" y2="55" stroke="#6D4AE3" stroke-width="2" marker-end="url(#orgArrow)"/>
        <rect x="12" y="18" width="200" height="74" rx="10" fill="#FBF3E9" stroke="#D98A35" stroke-width="1.6"/>
        <text x="112" y="47" text-anchor="middle" font-size="12" font-weight="700" fill="#252525">01. Founder Stewardship</text>
        <text x="112" y="68" text-anchor="middle" font-size="11" fill="#686868">Mission &amp; Charter</text>
        <rect x="262" y="18" width="180" height="74" rx="10" fill="#E5F3F0" stroke="#0D9488" stroke-width="1.6"/>
        <text x="352" y="47" text-anchor="middle" font-size="12" font-weight="700" fill="#252525">02. Board of Trustees</text>
        <text x="352" y="68" text-anchor="middle" font-size="11" fill="#686868">Policy &amp; Oversight</text>
        <rect x="492" y="18" width="180" height="74" rx="10" fill="#F0ECFA" stroke="#6D4AE3" stroke-width="1.6"/>
        <text x="582" y="47" text-anchor="middle" font-size="12" font-weight="700" fill="#252525">03. IT &amp; Media Wing</text>
        <text x="582" y="68" text-anchor="middle" font-size="11" fill="#686868">ERP &amp; Digital Systems</text>
        <rect x="722" y="18" width="186" height="74" rx="10" fill="#EAF3FC" stroke="#2563EB" stroke-width="1.6"/>
        <text x="815" y="47" text-anchor="middle" font-size="12" font-weight="700" fill="#252525">04. Departments &amp; Wings</text>
        <text x="815" y="68" text-anchor="middle" font-size="11" fill="#686868">Field Execution</text>
      </svg>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-6 col-lg-3">
        <div class="pub-org-tier p-3 p-lg-4 h-100" style="border-top: 3px solid #245A91;">
          <div class="pub-org-step" style="color: #245A91;">01</div>
          <h3 class="pub-h3 mb-1" style="font-size: 1.02rem;"><?= $isHi ? 'संस्थापक नेतृत्व' : 'Founder Stewardship' ?></h3>
          <div class="small fw-semibold mb-2" style="color: var(--pub-blue);"><?= View::e($founderRow ? Translator::bi($founderRow['name_en'], $founderRow['name_hi']) : 'Mr. Shubham Sachan') ?></div>
          <p class="small text-muted mb-0"><?= $isHi ? 'संस्थागत मिशन, प्रशासनिक सत्यनिष्ठा एवं सामाजिक प्रभाव का मार्गदर्शन।' : 'Guides institutional mission, charter compliance, and strategic social direction.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-org-tier p-3 p-lg-4 h-100" style="border-top: 3px solid #0E7490;">
          <div class="pub-org-step" style="color: #0E7490;">02</div>
          <h3 class="pub-h3 mb-1" style="font-size: 1.02rem;"><?= $isHi ? 'न्यासी मंडल' : 'Board of Trustees' ?></h3>
          <div class="small fw-semibold mb-2" style="color: #0E7490;"><?= count($boardTrustees) ?> <?= $isHi ? 'न्यास सदस्य' : 'Verified Trustees' ?></div>
          <p class="small text-muted mb-0"><?= $isHi ? 'न्यास निरीक्षण, शैक्षणिक गुणवत्ता, सामुदायिक सेवा और वित्तीय पारदर्शिता।' : 'Exercises fiduciary governance, policy approval, programme integrity, and statutory oversight.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-org-tier p-3 p-lg-4 h-100" style="border-top: 3px solid #16794C;">
          <div class="pub-org-step" style="color: #16794C;">03</div>
          <h3 class="pub-h3 mb-1" style="font-size: 1.02rem;"><?= $isHi ? 'आईटी एवं मीडिया नेतृत्व' : 'IT & Media Wing' ?></h3>
          <div class="small fw-semibold mb-2" style="color: #16794C;"><?= View::e($itMediaLead ? Translator::bi($itMediaLead['name_en'], $itMediaLead['name_hi']) : 'Aakash Pandey') ?></div>
          <p class="small text-muted mb-0"><?= $isHi ? 'डिजिटल मंच, ईआरपी प्रणाली एवं आधिकारिक मीडिया संचार का संचालन।' : 'Manages institutional web infrastructure, ERP systems, and official public media communications.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-org-tier p-3 p-lg-4 h-100" style="border-top: 3px solid #5B4B9E;">
          <div class="pub-org-step" style="color: #5B4B9E;">04</div>
          <h3 class="pub-h3 mb-1" style="font-size: 1.02rem;"><?= $isHi ? 'विभाग एवं जमीनी प्रभाग' : 'Academic & Welfare Wings' ?></h3>
          <div class="small fw-semibold mb-2" style="color: #5B4B9E;"><?= (int) ($stats['departments'] ?? 13) ?> <?= $isHi ? 'विभाग' : 'Departments' ?> &bull; <?= count($institutions ?? []) ?> <?= $isHi ? 'प्रभाग' : 'Institutions' ?></div>
          <p class="small text-muted mb-0"><?= $isHi ? 'शैक्षणिक पाठ्यक्रम, अध्याय 54 अनुसंधान और ग्रामीण समाज कल्याण परियोजनाएँ।' : 'Delivers skill courses, Chapter 54 research, workshops, and community welfare drives.' ?></p>
        </div>
      </div>
    </div>

    <!-- Structured Institutional Media Hub: Featured Video + Audio & Messages -->
    <div id="sec-about-media" class="pt-4 mt-2 border-top">
      <div class="text-center mx-auto mb-4" style="max-width: 680px;">
        <span class="pub-kicker"><?= $isHi ? 'मीडिया के माध्यम से युवा शक्ति' : 'Explore Yuva Shakti Through Media' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'आधिकारिक वीडियो एवं संस्था गीत' : 'Videos, Activities & Foundation Audio' ?></h2>
        <p class="pub-lead mb-0">
          <?= $isHi
              ? 'शिक्षा, अनुसंधान और जनकल्याण की हमारी पहलों को दर्शाती आधिकारिक दृश्य एवं श्रव्य प्रस्तुतियाँ।'
              : 'Dedicated video highlights and audio messages reflecting our mission across education, research, and social welfare.' ?>
        </p>
      </div>

      <!-- Subsection A: Videos & Our Activities (Featured Video) -->
      <div class="mb-4" id="sec-media-video">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="pub-icon-badge" style="width: 38px; height: 38px; font-size: 1rem;"><i class="bi bi-camera-video-fill" aria-hidden="true"></i></span>
            <div>
              <h3 class="pub-h3 mb-0" style="font-size: 1.15rem;"><?= $isHi ? 'वीडियो एवं हमारी गतिविधियाँ' : 'Videos & Our Activities' ?></h3>
            </div>
          </div>
          <span class="pub-role-badge"><?= $isHi ? 'मुख्य वीडियो प्रस्तुति' : 'Featured Video' ?></span>
        </div>

        <article class="pub-video-showcase">
          <div class="row g-0 align-items-stretch">
            <div class="col-lg-7">
              <div class="pub-video-frame" data-video-showcase>
                <video controls preload="metadata" playsinline
                       poster="<?= View::e($app->asset('images/hero/education-banner.webp')) ?>"
                       aria-label="Yuva Shakti Introductory Foundation Video">
                  <source src="<?= View::e($app->url($videoRelPath)) ?>" type="video/mp4">
                  Your browser does not support HTML5 video playback.
                </video>
                <button type="button" class="pub-video-play-btn" data-video-overlay-play aria-label="<?= $isHi ? 'परिचय वीडियो चलाएं' : 'Play Foundation Introductory Video' ?>">
                  <i class="bi bi-play-fill" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="col-lg-5 d-flex flex-column justify-content-between p-4 pub-video-meta">
              <div>
                <span class="pub-kicker d-block mb-1"><?= $isHi ? 'आधिकारिक परिचय फिल्म (हिन्दी)' : 'Foundation Introductory Film • Hindi' ?></span>
                <h4 class="pub-h3 mb-2" style="color: var(--pub-text);">
                  <?= $isHi ? 'युवा शक्ति, भारत की प्रगति — शिक्षा, शोध एवं जनसेवा' : 'Yuva Shakti: Empowering Youth through Education, Innovation & Service' ?>
                </h4>
                <p class="small text-muted mb-3" style="line-height: 1.65;">
                  <?= $isHi
                      ? 'यह परिचय वीडियो शिक्षा, सामुदायिक सहयोग, विज्ञान-प्रौद्योगिकी और राष्ट्र सेवा के प्रति फाउंडेशन की प्रतिबद्धता को दर्शाता है।'
                      : 'A featured introductory presentation highlighting youth learning, grassroots volunteer outreach, scientific research, and community stewardship.' ?>
                </p>
              </div>
              <div class="border-top pt-3 d-flex flex-wrap gap-3 small text-muted">
                <span><i class="bi bi-film me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>MP4 Video</span>
                <span><i class="bi bi-arrows-fullscreen me-1" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i><?= $isHi ? 'फुल-स्क्रीन समर्थित' : 'Full-Screen Ready' ?></span>
              </div>
            </div>
          </div>
        </article>
      </div>

      <!-- Subsection B: Audio & Messages -->
      <div id="sec-media-audio">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="pub-icon-badge" style="width: 38px; height: 38px; font-size: 1rem;"><i class="bi bi-music-note-beamed" aria-hidden="true"></i></span>
            <div>
              <h3 class="pub-h3 mb-0" style="font-size: 1.15rem;"><?= $isHi ? 'ऑडियो एवं संदेश' : 'Audio & Messages' ?></h3>
            </div>
          </div>
          <span class="pub-role-badge"><?= $isHi ? 'आधिकारिक ऑडियो' : 'Official Audio' ?></span>
        </div>

        <article class="pub-audio-card-light p-3 p-md-4" data-audio-player>
          <div class="row g-3 align-items-center">
            <div class="col-lg-5">
              <div class="small fw-semibold mb-1" style="color: var(--pub-saffron-deep); letter-spacing: 0.04em;">
                <i class="bi bi-vinyl me-1" aria-hidden="true"></i><?= $isHi ? 'संस्था गीत • MP3 ऑडियो' : 'FOUNDATION ANTHEM • MP3' ?>
              </div>
              <h4 class="pub-h3 mb-1" style="font-size: 1.08rem; color: var(--pub-text);">
                <?= $isHi ? 'युवा शक्ति है पहचान हमारी — आधिकारिक संस्था गीत' : 'Yuva Shakti Hai Pehchan Hamari — Foundation Anthem' ?>
              </h4>
              <p class="small text-muted mb-0">
                <?= $isHi
                    ? 'शिक्षा, ज्ञान, जनसेवा और पर्यावरण संरक्षण के संकल्प को समर्पित फाउंडेशन का आधिकारिक गीत।'
                    : 'Official foundation anthem celebrating education, research, social service, and environmental stewardship.' ?>
              </p>
            </div>
            <div class="col-lg-7">
              <div class="pub-audio-dock p-3 rounded">
                <audio preload="metadata">
                  <source src="<?= View::e($app->url($audioRelPath)) ?>" type="audio/mpeg">
                </audio>
                <div class="pub-audio-controls">
                  <button type="button" class="pub-audio-play-btn-light" data-audio-toggle aria-label="Play anthem">
                    <i class="bi bi-play-fill" aria-hidden="true"></i>
                  </button>
                  <div class="pub-audio-timeline">
                    <input type="range" class="pub-audio-range" data-audio-seek min="0" max="100" value="0" aria-label="Seek anthem timeline">
                    <div class="d-flex justify-content-between small" style="color: var(--pub-muted); font-variant-numeric: tabular-nums;">
                      <span data-audio-current>00:00</span>
                      <span data-audio-duration>00:00</span>
                    </div>
                  </div>
                  <div class="pub-audio-volume-wrap">
                    <button type="button" class="pub-audio-mute-btn-light" data-audio-mute aria-label="Mute audio">
                      <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
                    </button>
                    <input type="range" class="pub-audio-volume-range" data-audio-volume min="0" max="1" step="0.05" value="1" aria-label="Audio volume">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 9. Governance, Statutory Disclosures & Legal Policies -->
<section class="pub-section pub-section-tinted reveal" id="sec-policies">
  <div class="container">
    <div class="mb-4" style="max-width: 720px;">
      <span class="pub-kicker"><?= $isHi ? 'शासन एवं वैधानिक अनुपालन' : 'Governance & Accountability' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'नीतियाँ, गोपनीयता एवं विधिक प्रकटीकरण' : 'Statutory Disclosures, Policies & Legal Notices' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'पारदर्शी ट्रस्ट संचालन, डेटा सुरक्षा, प्रमाणपत्र सत्यापन एवं दान नीति के आधिकारिक मानदंड।'
            : 'Public disclosures governing statutory registry transparency, academic credentials, beneficiary privacy, and audited philanthropy.' ?>
      </p>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <article class="pub-card p-4 h-100" id="statutory">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-file-earmark-check fs-5" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <h3 class="pub-h3 mb-0" style="font-size: 1.05rem;"><?= $isHi ? '1. वैधानिक पंजीकरण स्थिति (TBC)' : '1. Statutory Registration Status (TBC)' ?></h3>
          </div>
          <p class="small text-muted mb-0">
            <?php if ($isHi): ?>
              युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन (YSERF, स्थापना 2026) वैधानिक विवरणों में पूर्ण पारदर्शिता बनाए रखता है। न्यास विलेख, 12AB, 80G, CSR-1 और नीति आयोग दर्पण पंजीकरण संख्याएँ न्यासी मंडल द्वारा सत्यापित अभिलेख प्रकाशित होने तक <strong>पुष्टि की प्रतीक्षा (TBC)</strong> के रूप में प्रदर्शित हैं।
            <?php else: ?>
              Yuva Shakti Education, Research &amp; Social Welfare Foundation (YSERF, ESTD. 2026) maintains strict accuracy in statutory representations. Registration numbers (Trust Deed, 12AB, 80G, CSR-1, NITI Aayog Darpan) are marked <strong>TBC</strong> until verified documents are published by the Board of Trustees.
            <?php endif; ?>
          </p>
        </article>
      </div>

      <div class="col-md-6">
        <article class="pub-card p-4 h-100" id="terms">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-award fs-5" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <h3 class="pub-h3 mb-0" style="font-size: 1.05rem;"><?= $isHi ? '2. शैक्षणिक प्रमाणपत्र एवं नियम नीति' : '2. Academic Credential &amp; Terms Policy' ?></h3>
          </div>
          <p class="small text-muted mb-0">
            <?php if ($isHi): ?>
              फाउंडेशन प्रशिक्षण, कौशल विकास, अनुसंधान, संगोष्ठी, एफडीपी और पुरस्कार प्रमाणपत्र सर्वर-आवंटित क्रमांकों के साथ जारी करता है, जिन्हें हमारे क्यूआर पोर्टल पर सत्यापित किया जा सकता है। विधि द्वारा स्पष्ट रूप से अधिकृत हुए बिना विश्वविद्यालय डिग्री या वैधानिक डिप्लोमा जारी नहीं किए जाते।
            <?php else: ?>
              The foundation issues institutional training, skill, research, seminar, FDP, and award certificates carrying server-allocated serial numbers verifiable via our QR registry. University degrees or statutory government diplomas are strictly disabled unless explicitly authorised by law.
            <?php endif; ?>
          </p>
        </article>
      </div>

      <div class="col-md-6">
        <article class="pub-card p-4 h-100" id="privacy">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-shield-lock fs-5" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <h3 class="pub-h3 mb-0" style="font-size: 1.05rem;"><?= $isHi ? '3. गोपनीयता, बाल एवं लाभार्थी डेटा सुरक्षा' : '3. Privacy, Child &amp; Beneficiary Data Protection' ?></h3>
          </div>
          <p class="small text-muted mb-0">
            <?php if ($isHi): ?>
              विद्यार्थियों, बच्चों, दाताओं, शोधकर्ताओं और लाभार्थियों के अभिलेख सख्त भूमिका-आधारित सर्वर पहुँच नियंत्रण के साथ सुरक्षित रखे जाते हैं। किसी भी विद्यार्थी या लाभार्थी की पहचान योग्य तस्वीरें बिना लिखित सहमति के सार्वजनिक नहीं की जातीं।
            <?php else: ?>
              Student, child, donor, researcher, and beneficiary records are stored privately with strict role-based server access control. Identifiable photographs of students or beneficiaries are never published publicly without documented consent.
            <?php endif; ?>
          </p>
        </article>
      </div>

      <div class="col-md-6">
        <article class="pub-card p-4 h-100" id="disclaimer">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-receipt fs-5" style="color: var(--pub-saffron-deep);" aria-hidden="true"></i>
            <h3 class="pub-h3 mb-0" style="font-size: 1.05rem;"><?= $isHi ? '4. दान, धनवापसी एवं विधिक अस्वीकरण' : '4. Donation, Refund &amp; Legal Disclaimer' ?></h3>
          </div>
          <p class="small text-muted mb-0">
            <?php if ($isHi): ?>
              सभी योगदानों के लिए ऑनलाइन सत्यापन योग्य आधिकारिक रसीद क्रमांक जारी किया जाता है। धनवापसी या लेखा समाधान अनुरोध केवल अधिकृत लेखा और न्यासी अनुमोदकों द्वारा ऑडिट लॉग के साथ संसाधित किए जाते हैं। कर-छूट के दावे केवल सक्रिय एवं सत्यापित 80G पंजीकरण होने पर ही लागू होते हैं।
            <?php else: ?>
              All contributions receive an official foundation receipt serial verifiable online. Refund or reconciliation requests are processed exclusively by authorised Accounts and Trustee approvers with audit logging. Tax-exemption claims apply only where statutory 80G registration is active and verified.
            <?php endif; ?>
          </p>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 10. Our Commitment to a Better Tomorrow -->
<section class="pub-section reveal" id="sec-commitment">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'सामाजिक प्रतिबद्धता' : 'Enduring Responsibility' ?></span>
        <h2 class="pub-h2 mb-3"><?= $isHi ? 'बेहतर कल के प्रति हमारी प्रतिबद्धता' : 'Our Commitment to a Better Tomorrow' ?></h2>
        <p class="pub-lead mb-3">
          <?= $isHi
              ? 'ज्ञान को प्रत्येक वर्ग तक पहुँचाना, शोध को सामाजिक चुनौतियों के समाधान में रूपांतरित करना और निस्वार्थ सेवा को मानवता की आधारशिला बनाना हमारी स्थायी प्रतिबद्धता है।'
              : 'Our commitment is to make knowledge accessible to all, transform research into practical solutions for societal challenges, make service a foundation of humanity, and uphold transparent trust stewardship across every initiative.' ?>
        </p>
        <p class="text-muted mb-4">
          <?= $isHi
              ? 'शिक्षा, स्वास्थ्य जागरूकता, पर्यावरण संरक्षण और सामुदायिक विकास पहलों के माध्यम से हम ग्रामीण एवं शहरी समुदायों के साथ निरंतर सहभागिता बनाए रखते हैं।'
              : 'By bridging institutional learning centers, active volunteer networks, and responsible social governance, Yuva Shakti works steadily toward lasting upliftment for underserved students, families, and rural communities.' ?>
        </p>
        <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix)) ?>" class="pub-link-arrow">
          <span><?= $isHi ? 'सामुदायिक पहल देखें' : 'View Community & NGO Initiatives' ?></span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
      <div class="col-lg-6">
        <div class="pub-photo-frame shadow-sm" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->asset('images/ngo/community-development.webp')) ?>" alt="Grassroots community outreach and education initiative in India" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 11. Final Call to Action -->
<section class="pub-cta-band reveal" id="sec-about-cta">
  <div class="container">
    <div class="row g-4 align-items-center justify-content-between">
      <div class="col-lg-7">
        <span class="pub-kicker" style="color: #A85E18;"><?= $isHi ? 'सहभागिता का आह्वान' : 'Join Our Mission' ?></span>
        <h2 class="pub-h2 mb-2" style="color: #252525;">
          <?= $isHi ? 'मिलकर हम सार्थक बदलाव ला सकते हैं।' : 'Together, We Can Create Meaningful Change.' ?>
        </h2>
        <p class="mb-0" style="max-width: 620px; color: #414141;">
          <?= $isHi
              ? 'व्यक्तियों को सशक्त बनाने, समुदायों को सुदृढ़ करने और एक बेहतर समाज के निर्माण के हमारे साझा दृष्टिकोण का हिस्सा बनें।'
              : 'Be a part of a shared vision to empower individuals, strengthen communities, and contribute towards a better society.' ?>
        </p>
      </div>
      <div class="col-lg-auto d-flex flex-wrap gap-3">
        <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix)) ?>" class="btn-pub-navy">
          <span><?= $isHi ? 'हमारा कार्य देखें' : 'Explore Our Work' ?></span>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-ghost">
          <span><?= $isHi ? 'संपर्क करें' : 'Contact Us' ?></span>
        </a>
      </div>
    </div>
  </div>
</section>
