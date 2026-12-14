<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$orgSettings = $orgSettings ?? [];
$pageRecord = $pageRecord ?? null;
$trustees = $trustees ?? [];

$aboutTitle = $pageRecord ? Translator::bi((string) $pageRecord['title_en'], $pageRecord['title_hi']) : ($isHi ? 'YSERF संस्था का परिचय' : 'About YSERF');
$aboutBody = $pageRecord ? Translator::bi((string) $pageRecord['body_en'], $pageRecord['body_hi']) : 'Yuva Shakti Education, Research & Social Welfare Foundation (YSERF) was founded in 2026 to deliver accessible vocational and technical education, foster open academic research, support rural and tribal development, and uphold accountable trust governance.';
$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
$langSuffix = $isHi ? '&lang=hi' : '';

// Separate verified Founder, Board of Trustees (7), and IT & Media lead without mixing roles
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

View::partial('public/_page_hero', [
    'title' => $aboutTitle,
    'subtitle' => Translator::bi($orgSettings['org_name_en'] ?? 'Yuva Shakti Education, Research & Social Welfare Foundation', $orgSettings['org_name_hi'] ?? null),
    'sectionLabel' => $isHi ? 'हमारे बारे में' : 'About Us',
]);
?>

<!-- 1. About the Foundation -->
<section class="pub-section" id="sec-about-foundation">
  <div class="container">
    <div class="row g-5 align-items-center mb-5 pb-lg-3">
      <div class="col-lg-6">
        <div class="pub-photo-frame" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->asset('images/about/foundation-library.webp')) ?>" alt="Reading room at Public Library in Prayagraj, Uttar Pradesh representing YSERF educational outreach" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'संस्थागत परिचय' : 'About the Foundation' ?></span>
        <h2 class="pub-h2 mb-3"><?= $isHi ? 'शिक्षा, अनुसंधान और जनसेवा का संगम' : 'Integrating education, research, and grassroots welfare' ?></h2>
        <p class="pub-lead mb-4"><?= nl2br(View::e($aboutBody)) ?></p>
        <div class="border-top border-bottom py-3 mb-4 small">
          <div class="fw-semibold text-dark mb-1"><?= $isHi ? 'पंजीकृत कार्यालय:' : 'Registered Office:' ?> <?= View::e($regOffice) ?></div>
          <div class="text-muted"><?= $isHi ? 'स्थापना वर्ष:' : 'Established:' ?> 2026 &bull; <?= $isHi ? 'वैधानिक स्थिति:' : 'Statutory Registry Status:' ?> <?= View::e($statutoryStatus) ?></div>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="#sec-founder" class="btn-pub-navy"><?= $isHi ? 'संस्थापक संदेश' : 'Founder Profile' ?></a>
          <a href="#sec-about-media" class="btn-pub-outline"><?= $isHi ? 'गीत एवं वीडियो' : 'Anthem & Introductory Film' ?></a>
        </div>
      </div>
    </div>

    <div class="pub-stats-strip rounded">
      <div class="row g-4 px-3">
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) ($stats['departments'] ?? 13) ?></div><div class="pub-stat-label"><?= $isHi ? 'सक्रिय विभाग' : 'Core Departments' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) ($stats['courses'] ?? 73) ?></div><div class="pub-stat-label"><?= $isHi ? 'पाठ्यक्रम' : 'Courses & Programs' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= count($institutions ?? []) ?></div><div class="pub-stat-label"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></div></div></div>
        <div class="col-6 col-md-3"><div class="pub-stat-item"><div class="pub-stat-num"><?= (int) ($stats['projects'] ?? 3) ?></div><div class="pub-stat-label"><?= $isHi ? 'सामुदायिक परियोजनाएँ' : 'Community Projects' ?></div></div></div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Vision and Mission -->
<section class="pub-section pub-section-tinted" id="sec-about-vision">
  <div class="container">
    <div class="mb-4" style="max-width: 680px;">
      <span class="pub-kicker"><?= $isHi ? 'दृष्टि एवं लक्ष्य' : 'Guiding Purpose' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'दृष्टि, मिशन एवं प्रतिबद्धता' : 'Vision & Mission' ?></h2>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="pub-card p-4 h-100">
          <span class="pub-kicker"><?= $isHi ? 'दृष्टि' : 'Vision' ?></span>
          <h3 class="pub-h3 mb-2"><?= $isHi ? 'एक शिक्षित, नवोन्मेषी, आत्मनिर्भर एवं समावेशी समाज।' : 'An Educated, Innovative, Self-Reliant and Inclusive Society.' ?></h3>
          <p class="small text-muted mb-0"><?= $isHi ? 'युवा सशक्तिकरण • समाज समृद्धि • सतत भविष्य निर्माण।' : 'Empowering Youth • Enriching Society • Building a Sustainable Future.' ?></p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="pub-card p-4 h-100">
          <span class="pub-kicker"><?= $isHi ? 'मिशन' : 'Mission' ?></span>
          <h3 class="pub-h3 mb-2"><?= $isHi ? 'छह रणनीतिक स्तंभ' : 'Six Strategic Pillars' ?></h3>
          <ul class="small text-muted mb-0 ps-3 d-grid gap-1">
            <li><?= $isHi ? 'शिक्षा एवं आधारभूत साक्षरता' : 'Education & Foundational Literacy' ?></li>
            <li><?= $isHi ? 'खुला अनुसंधान एवं नीति अध्ययन' : 'Open Research & Scientometrics' ?></li>
            <li><?= $isHi ? 'तकनीकी एवं डिजिटल नवाचार' : 'Technological Innovation' ?></li>
            <li><?= $isHi ? 'व्यावसायिक कौशल विकास' : 'Vocational Skill Development' ?></li>
            <li><?= $isHi ? 'जमीनी समाज कल्याण एवं स्वास्थ्य' : 'Grassroots Social Welfare' ?></li>
            <li><?= $isHi ? 'सतत ग्रामीण एवं पर्यावरण विकास' : 'Sustainable Rural Development' ?></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="pub-card p-4 h-100 text-white" style="background: var(--pub-navy); border-color: var(--pub-navy);">
          <span class="pub-kicker text-warning"><?= $isHi ? 'हमारा संकल्प' : 'Institutional Pledge' ?></span>
          <h3 class="pub-h3 text-white mb-2"><?= $isHi ? 'जनसेवा और ज्ञान' : 'Accessibility & Accountability' ?></h3>
          <p class="small text-light opacity-90 mb-0">
            <?= $isHi
                ? 'ज्ञान को सभी के लिए सुलभ बनाना, शोध को सामाजिक समाधान में बदलना, और पारदर्शी प्रशासन के साथ युवा शक्ति को सशक्त करना हमारा संकल्प है।'
                : 'Our commitment is to make knowledge accessible to all, transform research into solutions for societal challenges, make service a foundation of humanity, and uphold transparent trust stewardship.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Founder — Prominent Executive Profile & Direct Contact -->
<?php if ($founderRow): ?>
<section class="pub-section" id="sec-founder">
  <div class="container">
    <div class="mb-4">
      <span class="pub-kicker"><?= $isHi ? 'संस्थापक एवं नेतृत्व' : 'Founding Stewardship' ?></span>
      <h2 class="pub-h2 mb-0"><?= $isHi ? 'संस्थापक परिचय एवं संदेश' : 'Founder Profile & Message' ?></h2>
    </div>

    <div class="pub-founder-card p-4 p-lg-5">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-5">
          <div class="pub-founder-portrait-wrap">
            <img src="<?= View::e($app->url($founderRow['photo_path'] ?: 'assets/images/leadership/shubham-sachan.webp')) ?>"
                 alt="<?= View::e($founderRow['name_en']) ?> — <?= View::e($founderRow['designation_en']) ?>"
                 loading="lazy">
          </div>
        </div>
        <div class="col-lg-7">
          <span class="pub-kicker mb-2"><?= View::e(Translator::bi($founderRow['designation_en'], $founderRow['designation_hi'])) ?></span>
          <h3 class="pub-h2 mb-2"><?= View::e(Translator::bi($founderRow['name_en'], $founderRow['name_hi'])) ?></h3>
          <p class="text-muted mb-3">
            <?= View::e(Translator::bi($founderRow['bio_en'], $founderRow['bio_hi'])) ?>
          </p>

          <blockquote class="pub-founder-quote my-4">
            <?= $isHi
                ? '“हमारा उद्देश्य उत्तर प्रदेश और देश भर के युवाओं को व्यावहारिक कौशल, प्रमाणित शिक्षा, सार्थक शोध और जमीनी सामाजिक सेवा के साथ जोड़कर एक आत्मनिर्भर एवं संवेदनशील समाज का निर्माण करना है।”'
                : '“Yuva Shakti Education, Research & Social Welfare Foundation exists to connect grassroots opportunity in Uttar Pradesh and across India with structured skill education, open academic enquiry, and ethical social responsibility.”' ?>
          </blockquote>
          <p class="small text-muted mb-4">
            <em><?= $isHi ? 'संस्थागत प्रारूप वक्तव्य — संस्थापक द्वारा अनुमोदन हेतु संपादनीय।' : 'Institutional founding statement drafted in accordance with the YSERF Charter and Mission; editable for formal Founder sign-off.' ?></em>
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

<!-- 4. Our Trustees — Uniform Subordinate Profile Grid -->
<?php if (!empty($boardTrustees)): ?>
<section class="pub-section pub-section-tinted" id="sec-trustees">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
      <div style="max-width: 660px;">
        <span class="pub-kicker"><?= $isHi ? 'न्यास प्रशासन' : 'Board Governance' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारे न्यासी' : 'Our Trustees' ?></h2>
        <p class="pub-lead mb-0"><?= $isHi ? 'YSERF के शैक्षणिक, सामाजिक और पारदर्शी प्रशासन का मार्गदर्शन करने वाला न्यासी मंडल।' : 'Members of the Board of Trustees upholding statutory oversight, programme integrity, and community accountability.' ?></p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=leadership' . $langSuffix)) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'पूर्ण नेतृत्व पृष्ठ' : 'Full Leadership Directory' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach ($boardTrustees as $tr): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <article class="pub-trustee-card">
            <?php if (!empty($tr['photo_path'])): ?>
              <div class="pub-trustee-portrait">
                <img src="<?= View::e($app->url($tr['photo_path'])) ?>"
                     alt="<?= View::e($tr['name_en']) ?> — <?= View::e($tr['designation_en']) ?>"
                     loading="lazy">
              </div>
            <?php endif; ?>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <h3 class="pub-h3 mb-1" style="font-size: 1.08rem;"><?= View::e(Translator::bi($tr['name_en'], $tr['name_hi'])) ?></h3>
              <div class="small fw-semibold mb-2" style="color: var(--pub-blue);">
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

<!-- 5. Our Journey and Organizational Values -->
<section class="pub-section" id="sec-journey">
  <div class="container">
    <div class="mb-5" style="max-width: 680px;">
      <span class="pub-kicker"><?= $isHi ? 'यात्रा एवं मूल्य' : 'Identity & Ethics' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारी यात्रा और संगठनात्मक मूल्य' : 'Our Journey and Organizational Values' ?></h2>
      <p class="pub-lead mb-0"><?= $isHi ? 'कानपुर नगर, उत्तर प्रदेश में स्थापित, YSERF चार मूल सिद्धांतों पर आधारित है।' : 'Established in 2026 at Ghatampur, Kanpur Nagar (Uttar Pradesh), YSERF is anchored on four core institutional principles.' ?></p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="pub-card p-4 h-100">
          <div class="mb-2 text-dark"><i class="bi bi-book fs-4" aria-hidden="true"></i></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.15rem;"><?= $isHi ? 'ज्ञान (Knowledge)' : 'Knowledge' ?></h3>
          <p class="small text-muted mb-0"><?= $isHi ? '13 शैक्षणिक एवं कल्याणकारी विभागों के माध्यम से सुलभ शिक्षा एवं प्रशिक्षण।' : 'Accessible skill certification and literacy programmes across ' . (int) ($stats['departments'] ?? 13) . ' dedicated departments.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-card p-4 h-100">
          <div class="mb-2 text-dark"><i class="bi bi-cpu fs-4" aria-hidden="true"></i></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.15rem;"><?= $isHi ? 'नवाचार (Innovation)' : 'Innovation' ?></h3>
          <p class="small text-muted mb-0"><?= $isHi ? 'अध्याय 54 अनुसंधान प्रभाग, डिजिटल कौशल एवं खुली शैक्षणिक पहल।' : 'Applied rural labs, Chapter 54 research units, and modern IT skills for Indian youth.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-card p-4 h-100">
          <div class="mb-2 text-dark"><i class="bi bi-heart fs-4" aria-hidden="true"></i></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.15rem;"><?= $isHi ? 'करुणा (Compassion)' : 'Compassion' ?></h3>
          <p class="small text-muted mb-0"><?= $isHi ? 'स्वास्थ्य शिविर, ग्रामीण साक्षरता, महिला सशक्तिकरण एवं पर्यावरण संरक्षण।' : 'Direct rural health camps, women welfare drives, literacy hubs, and environmental action.' ?></p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="pub-card p-4 h-100">
          <div class="mb-2 text-dark"><i class="bi bi-qr-code fs-4" aria-hidden="true"></i></div>
          <h3 class="pub-h3 mb-2" style="font-size: 1.15rem;"><?= $isHi ? 'सत्यनिष्ठा (Integrity)' : 'Integrity' ?></h3>
          <p class="small text-muted mb-0"><?= $isHi ? 'क्यूआर-सत्यापित प्रमाणपत्र, रसीद क्रमांक एवं न्यासी मंडल द्वारा पारदर्शी निरीक्षण।' : 'Server-verified QR documents, serialized receipts, and accountable Board oversight.' ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Foundation Activities & Media (Official Film & Anthem Player) -->
<section class="pub-section pub-section-tinted" id="sec-about-media">
  <div class="container">
    <div class="mb-5" style="max-width: 720px;">
      <span class="pub-kicker"><?= $isHi ? 'संस्थागत मीडिया' : 'Foundation Activities & Media' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'YSERF परिचय फिल्म और संस्था गीत' : 'Introductory Foundation Film & Official Anthem' ?></h2>
      <p class="pub-lead mb-0"><?= $isHi ? 'युवा शक्ति फाउंडेशन के उद्देश्य, शिक्षा, अनुसंधान और जनसेवा मिशन को समर्पित आधिकारिक दृश्य-श्रव्य प्रस्तुति।' : 'Explore YSERF’s mission across education, research innovation, and community service through our official introductory video and foundation anthem.' ?></p>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Official Foundation Introductory Video -->
      <div class="col-lg-7">
        <div class="pub-video-shell h-100 d-flex flex-column">
          <div class="pub-video-frame">
            <video controls preload="metadata" playsinline
                   poster="<?= View::e($app->asset('images/hero/education-banner.webp')) ?>"
                   aria-label="YSERF Introductory Foundation Video">
              <source src="<?= View::e($app->url($videoRelPath)) ?>" type="video/mp4">
              Your browser does not support HTML5 video playback.
            </video>
          </div>
          <div class="p-4 text-white flex-grow-1 d-flex flex-column justify-content-between" style="background: #0B0D12;">
            <div>
              <div class="small text-uppercase fw-semibold mb-1" style="color: var(--pub-gold); letter-spacing: 0.08em;">
                <?= $isHi ? 'परिचय वीडियो (हिन्दी)' : 'Foundation Introductory Film' ?>
              </div>
              <h3 class="pub-h3 text-white mb-2" style="font-size: 1.2rem;">
                <?= $isHi ? 'युवा शक्ति, भारत की प्रगति — शिक्षा, शोध एवं जनसेवा' : 'Yuva Shakti: Empowering Youth through Education, Innovation & Service' ?>
              </h3>
              <p class="small text-light opacity-75 mb-0">
                <?= $isHi ? 'यह परिचय वीडियो शिक्षा, सामुदायिक सहयोग, विज्ञान-प्रौद्योगिकी और राष्ट्र सेवा के प्रति फाउंडेशन की प्रतिबद्धता को दर्शाता है।' : 'A brief showcase highlighting youth learning, grassroots volunteer outreach, scientific research, and community stewardship.' ?>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Custom YSERF Foundation Anthem Audio Player + Media Stewardship -->
      <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="pub-audio-card p-4 flex-grow-1 d-flex flex-column justify-content-between" data-audio-player>
          <div>
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
              <span class="badge bg-white text-dark fw-semibold px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                <i class="bi bi-music-note-beamed me-1" aria-hidden="true"></i><?= $isHi ? 'संस्था गीत (MP3)' : 'FOUNDATION ANTHEM' ?>
              </span>
              <span class="small text-light opacity-75">MPEG Audio</span>
            </div>
            <h3 class="pub-h3 text-white mb-2" style="font-size: 1.28rem;">
              <?= $isHi ? 'युवा शक्ति है पहचान हमारी — आधिकारिक संस्था गीत' : 'Yuva Shakti Hai Pehchan Hamari — Foundation Anthem' ?>
            </h3>
            <p class="small text-light opacity-75 mb-4">
              <?= $isHi ? 'शिक्षा, ज्ञान, सेवा, वृक्षारोपण और जनकल्याण के संदेश को समर्पित YSERF का आधिकारिक गीत। सुनने के लिए प्ले बटन दबाएँ।' : 'Listen to the official YSERF anthem celebrating education, research innovation, social service, and green earth stewardship.' ?>
            </p>
          </div>

          <div class="p-3 rounded" style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.12);">
            <audio preload="metadata">
              <source src="<?= View::e($app->url($audioRelPath)) ?>" type="audio/mpeg">
            </audio>
            <div class="pub-audio-controls">
              <button type="button" class="pub-audio-play-btn" data-audio-toggle aria-label="Play anthem">
                <i class="bi bi-play-fill" aria-hidden="true"></i>
              </button>
              <div class="pub-audio-timeline">
                <input type="range" class="pub-audio-range" data-audio-seek min="0" max="100" value="0" aria-label="Seek anthem timeline">
                <div class="d-flex justify-content-between small text-light opacity-75" style="font-variant-numeric: tabular-nums;">
                  <span data-audio-current>00:00</span>
                  <span data-audio-duration>00:00</span>
                </div>
              </div>
              <div class="pub-audio-volume-wrap">
                <button type="button" class="pub-audio-mute-btn" data-audio-mute aria-label="Mute audio">
                  <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
                </button>
                <input type="range" class="pub-audio-volume-range" data-audio-volume min="0" max="1" step="0.05" value="1" aria-label="Audio volume">
              </div>
            </div>
          </div>
        </div>

        <?php if ($itMediaLead): ?>
          <div class="pub-card p-3 d-flex align-items-center gap-3">
            <img src="<?= View::e($app->url($itMediaLead['photo_path'] ?: 'assets/images/leadership/aakash-pandey.webp')) ?>"
                 alt="<?= View::e($itMediaLead['name_en']) ?>"
                 class="rounded object-fit-cover flex-shrink-0"
                 style="width: 64px; height: 64px; object-position: top center;">
            <div class="min-w-0 flex-grow-1">
              <div class="small fw-semibold text-muted"><?= View::e(Translator::bi($itMediaLead['designation_en'], $itMediaLead['designation_hi'])) ?></div>
              <div class="fw-bold text-dark"><?= View::e(Translator::bi($itMediaLead['name_en'], $itMediaLead['name_hi'])) ?></div>
              <a href="<?= View::e($app->url('index.php?page=institutions#media' . $langSuffix)) ?>" class="pub-link-arrow small">
                <span><?= $isHi ? 'आईटी एवं मीडिया प्रभाग देखें' : 'IT & Digital Media Wing' ?></span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
