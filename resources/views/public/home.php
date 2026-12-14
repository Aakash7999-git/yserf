<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$focusAreas = [
    [
        'title' => $isHi ? 'शिक्षा एवं कौशल विकास' : 'Education & Skill Development',
        'desc' => $isHi ? 'व्यावसायिक प्रशिक्षण और प्रमाणित पाठ्यक्रमों के माध्यम से युवाओं को रोजगारोन्मुखी बनाना।' : 'Certified vocational, digital, and academic programmes preparing learners for meaningful careers.',
        'img' => 'assets/images/departments/skill.webp',
        'url' => 'index.php?page=courses' . $langSuffix,
    ],
    [
        'title' => $isHi ? 'अनुसंधान एवं नवाचार' : 'Research & Innovation',
        'desc' => $isHi ? 'बहु-विषयक शोध प्रकाशन, संकाय विकास और शैक्षणिक सहयोग।' : 'Peer-reviewed publications, faculty development, and applied policy research.',
        'img' => 'assets/images/research/research-lab.webp',
        'url' => 'index.php?page=research' . $langSuffix,
    ],
    [
        'title' => $isHi ? 'समाज कल्याण एवं स्वास्थ्य' : 'Social Welfare & Health',
        'desc' => $isHi ? 'वंचित समुदायों के लिए स्वास्थ्य शिविर, पोषण और कल्याणकारी पहल।' : 'Grassroots healthcare camps, nutrition awareness, and direct family welfare support.',
        'img' => 'assets/images/departments/health.webp',
        'url' => 'index.php?page=ngo' . $langSuffix,
    ],
    [
        'title' => $isHi ? 'ग्रामीण एवं युवा सशक्तिकरण' : 'Rural & Youth Empowerment',
        'desc' => $isHi ? 'सामुदायिक साक्षरता, स्वयंसेवा और स्थानीय नेतृत्व का विकास।' : 'Rural literacy hubs, environmental stewardship, and structured youth fellowships.',
        'img' => 'assets/images/volunteers/volunteer-hub.webp',
        'url' => 'index.php?page=events' . $langSuffix,
    ],
];
$heroSlides = [
    [
        'img' => 'assets/images/hero/education-banner.webp',
        'pos' => 'center 45%',
        'alt' => 'Indian school children in northern India receiving nutritious mid-day school meals',
    ],
    [
        'img' => 'assets/images/hero/slide-2-classroom.webp',
        'pos' => 'center 55%',
        'alt' => 'Rural Indian children studying together with textbooks and notebooks in open school courtyard',
    ],
    [
        'img' => 'assets/images/hero/slide-3-technology.webp',
        'pos' => '68% 45%',
        'alt' => 'Indian youth participating in an NSS community digital literacy classroom session',
    ],
    [
        'img' => 'assets/images/hero/slide-5-welfare.webp',
        'pos' => '45% 32%',
        'alt' => 'Rural Indian women self-help group participating in grassroots social welfare dialogue',
    ],
    [
        'img' => 'assets/images/hero/slide-6-healthcare.webp',
        'pos' => '65% 22%',
        'alt' => 'Community healthcare workers conducting free medical screening in rural India',
    ],
    [
        'img' => 'assets/images/hero/slide-4-research.webp',
        'pos' => '52% 28%',
        'alt' => 'Indian learners collaborating on laptops during a digital skill development session',
    ],
    [
        'img' => 'assets/images/hero/slide-7-vocational.webp',
        'pos' => '55% 25%',
        'alt' => 'Primary school children in uniform standing beside educational mathematics charts in India',
    ],
    [
        'img' => 'assets/images/hero/slide-8-environment.webp',
        'pos' => 'center 52%',
        'alt' => 'Green palm and rural community ecology landscape supporting environmental stewardship in India',
    ],
];
?>

<!-- 1. Editorial Hero with 8-Slide Automatic India/UP Crossfade -->
<section class="pub-hero" id="sec-hero">
  <div class="pub-hero-slideshow" data-hero-slideshow aria-hidden="true">
    <?php foreach ($heroSlides as $idx => $slide): ?>
      <?php
        $slideUrl = View::e($app->url($slide['img']));
        $slidePos = View::e($slide['pos']);
        $slideAlt = View::e($slide['alt']);
      ?>
      <img src="<?= $slideUrl ?>"
           alt="<?= $slideAlt ?>"
           loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>"
           <?= $idx === 0 ? 'fetchpriority="high"' : '' ?>
           class="pub-hero-slide <?= $idx === 0 ? 'is-active' : '' ?>"
           style="object-position: <?= $slidePos ?>;">
    <?php endforeach; ?>
  </div>
  <div class="pub-hero-overlay"></div>
  <div class="container pub-hero-content">
    <div style="max-width: 740px;">
      <div class="pub-hero-kicker hero-fade-1">
        <i class="bi bi-shield-check" aria-hidden="true"></i>
        <span><?= $isHi ? 'स्थापित 2026 &bull; कानपुर नगर, उत्तर प्रदेश' : 'ESTD. 2026 &bull; KANPUR NAGAR, UTTAR PRADESH' ?></span>
      </div>
      <h1 class="pub-h1 text-white mb-3 hero-fade-2">
        <?= $isHi ? 'युवाओं का सशक्तिकरण। ज्ञान का विस्तार। समुदायों का रूपांतरण।' : 'Empowering Youth. Advancing Knowledge. Transforming Communities.' ?>
      </h1>
      <p class="lead text-light opacity-90 mb-4 hero-fade-3 pub-hero-description">
        <?= $isHi
            ? 'एक सशक्त और समावेशी समाज के लिए शिक्षा, अनुसंधान, नवाचार और सार्थक सामाजिक प्रभाव के माध्यम से अवसरों का निर्माण।'
            : 'Building opportunities through skill-driven education, multidisciplinary research, and grassroots social welfare across Uttar Pradesh and India.' ?>
      </p>
      <div class="pub-hero-cta-row hero-fade-3">
        <a href="#sec-focus" class="btn-pub-gold">
          <span><?= $isHi ? 'हमारी पहल देखें' : 'Explore Initiatives' ?></span>
          <i class="bi bi-arrow-down-short" aria-hidden="true"></i>
        </a>
        <a href="<?= View::e($app->url('index.php?page=admissions' . $langSuffix)) ?>" class="btn-pub-ghost">
          <span><?= $isHi ? 'प्रवेश आवेदन करें' : 'Apply for Admission' ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 2. Introduction (Two-Column Editorial Layout) -->
<section class="pub-section" id="sec-intro">
  <div class="container reveal">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'संस्थान परिचय' : 'About YSERF' ?></span>
        <h2 class="pub-h2 mb-3">
          <?= $isHi ? 'शिक्षा, अनुसंधान और जनसेवा का एकीकृत दृष्टिकोण' : 'Integrating education, research, and community responsibility' ?>
        </h2>
        <p class="pub-lead mb-4">
          <?= $isHi
              ? 'युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन (YSERF) युवाओं को गुणवत्तापूर्ण शिक्षा, कौशल प्रशिक्षण और जमीनी सामाजिक पहलों से जोड़ने के लिए समर्पित एक संस्था है।'
              : 'Yuva Shakti Education, Research & Social Welfare Foundation (YSERF) unites vocational and academic education, multidisciplinary research, and grassroots welfare under one accountable institutional framework.' ?>
        </p>
        <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="pub-link-arrow">
          <span><?= $isHi ? 'संस्थान के बारे में और जानें' : 'Learn more about YSERF' ?></span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
      <div class="col-lg-6">
        <div class="pub-photo-frame" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->url('assets/images/about/foundation-library.webp')) ?>" alt="YSERF Institutional Library" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Verified Institutional Statistics Strip -->
<section class="pub-stats-strip" id="sec-impact">
  <div class="container">
    <div class="row g-3 g-lg-4">
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-stat-item">
          <div class="pub-stat-num" data-countup="<?= (int) $stats['departments'] ?>"><?= (int) $stats['departments'] ?></div>
          <div class="pub-stat-label"><?= $isHi ? 'सक्रिय विभाग' : 'Departments' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-stat-item">
          <div class="pub-stat-num" data-countup="<?= count($institutions) ?>"><?= count($institutions) ?></div>
          <div class="pub-stat-label"><?= $isHi ? 'संस्थान एवं प्रभाग' : 'Institutions & Wings' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-stat-item">
          <div class="pub-stat-num" data-countup="<?= (int) $stats['courses'] ?>"><?= (int) $stats['courses'] ?></div>
          <div class="pub-stat-label"><?= $isHi ? 'पाठ्यक्रम एवं कार्यक्रम' : 'Courses & Programmes' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-6 col-lg">
        <div class="pub-stat-item">
          <div class="pub-stat-num" data-countup="<?= (int) $stats['research'] ?>"><?= (int) $stats['research'] ?></div>
          <div class="pub-stat-label"><?= $isHi ? 'अनुसंधान पहल' : 'Research Initiatives' ?></div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg">
        <div class="pub-stat-item">
          <div class="pub-stat-num" data-countup="<?= (int) $stats['projects'] ?>"><?= (int) $stats['projects'] ?></div>
          <div class="pub-stat-label"><?= $isHi ? 'सामुदायिक परियोजनाएँ' : 'Community Projects' ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Focus Areas (4 Prominent Image-Led Initiatives) -->
<section class="pub-section" id="sec-focus">
  <div class="container reveal">
    <div class="mb-5" style="max-width: 640px;">
      <span class="pub-kicker"><?= $isHi ? 'प्रमुख कार्य क्षेत्र' : 'Our Mandate' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारे चार प्रमुख कार्य क्षेत्र' : 'Core areas of institutional focus' ?></h2>
      <p class="pub-lead mb-0"><?= $isHi ? 'शिक्षा, शोध, स्वास्थ्य और सामुदायिक उत्थान के माध्यम से सतत विकास।' : 'Focused programmes addressing education, applied research, public health, and rural opportunity.' ?></p>
    </div>

    <div class="row g-4">
      <?php foreach ($focusAreas as $area): ?>
        <div class="col-md-6">
          <article class="pub-card d-flex flex-column h-100">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($area['img'])) ?>" alt="<?= View::e($area['title']) ?>" loading="lazy">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <h3 class="pub-h3 mb-2"><?= View::e($area['title']) ?></h3>
              <p class="text-muted mb-3 flex-grow-1" style="font-size:0.95rem;"><?= View::e($area['desc']) ?></p>
              <div>
                <a href="<?= View::e($app->url($area['url'])) ?>" class="pub-link-arrow">
                  <span><?= $isHi ? 'विस्तार से देखें' : 'Explore' ?></span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Academics & Research (Editorial Alternating Splits) -->
<section class="pub-section pub-section-tinted" id="sec-academics">
  <div class="container reveal">
    <div class="row g-5 align-items-center mb-5 pb-lg-4">
      <div class="col-lg-6">
        <div class="pub-photo-frame" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->url('assets/images/courses/it-classroom.webp')) ?>" alt="YSERF Academic Classroom" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'शैक्षणिक एवं संस्थान' : 'Academics & Institutions' ?></span>
        <h2 class="pub-h2 mb-3"><?= $isHi ? 'संरचित विभाग और प्रमाणित पाठ्यक्रम' : 'Structured departments and career-ready programmes' ?></h2>
        <p class="pub-lead mb-4">
          <?= $isHi
              ? 'YSERF अपने विभागों और विशेष संस्थानों के माध्यम से तकनीकी, व्यावसायिक और शैक्षणिक प्रमाणपत्र पाठ्यक्रम संचालित करता है।'
              : 'Across ' . (int) $stats['departments'] . ' academic departments and ' . count($institutions) . ' specialised wings, YSERF delivers ' . (int) $stats['courses'] . ' structured certificate and skill development programmes with transparent online admissions.' ?>
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=courses' . $langSuffix)) ?>" class="btn-pub-navy"><?= $isHi ? 'पाठ्यक्रम देखें' : 'Browse Courses' ?></a>
          <a href="<?= View::e($app->url('index.php?page=admissions' . $langSuffix)) ?>" class="btn-pub-outline"><?= $isHi ? 'प्रवेश आवेदन' : 'Apply for Admission' ?></a>
        </div>
      </div>
    </div>

    <div class="row g-5 align-items-center flex-lg-row-reverse pt-lg-2" id="sec-research">
      <div class="col-lg-6">
        <div class="pub-photo-frame" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->url('assets/images/institutions/chapter54-labs.webp')) ?>" alt="Chapter 54 Research and Laboratory Establishments in India" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'अनुसंधान एवं नवाचार' : 'Research & Innovation' ?></span>
        <h2 class="pub-h2 mb-3"><?= $isHi ? 'खुला शोध, संगोष्ठियाँ और संकाय विकास' : 'Advancing scholarly enquiry and open publications' ?></h2>
        <p class="pub-lead mb-4">
          <?= $isHi
              ? 'हमारे शोध प्रभाग सहकर्मी-समीक्षित प्रकाशनों, नीतिगत अध्ययनों और संकाय विकास कार्यक्रमों को प्रोत्साहित करते हैं।'
              : 'Our research division supports peer-reviewed publications, faculty development workshops, and national fellowships grounded in verifiable academic rigour.' ?>
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= View::e($app->url('index.php?page=research' . $langSuffix)) ?>" class="pub-link-arrow">
            <span><?= $isHi ? 'शोध प्रकाशन देखें' : 'Explore research & publications' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Social Impact (Visual Storytelling) -->
<section class="pub-section" id="sec-social-impact">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
      <div style="max-width: 600px;">
        <span class="pub-kicker"><?= $isHi ? 'सामाजिक प्रभाव' : 'Social Impact' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'जमीनी सामुदायिक पहल' : 'Community initiatives in action' ?></h2>
        <p class="pub-lead mb-0"><?= $isHi ? 'ग्रामीण साक्षरता, स्वास्थ्य सेवा और पर्यावरण संरक्षण की प्रत्यक्ष परियोजनाएँ।' : 'Direct outreach programmes supporting rural literacy, preventive health, and community resilience.' ?></p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=ngo' . $langSuffix)) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'सभी परियोजनाएँ एवं स्वयंसेवा' : 'View all initiatives & volunteer' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach (array_slice($ngoProjects, 0, 3) as $proj): ?>
        <div class="col-md-4">
          <article class="pub-card d-flex flex-column h-100">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e($proj['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="small fw-semibold mb-1" style="color:var(--pub-blue);"><?= View::e($proj['location']) ?></div>
              <h3 class="pub-h3 mb-2" style="font-size:1.18rem;"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></h3>
              <p class="text-muted small mb-0 flex-grow-1"><?= View::e($proj['description_en']) ?></p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. Latest News & Events (3 Recent Items) -->
<section class="pub-section pub-section-tinted" id="sec-news-events">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'समाचार एवं कार्यक्रम' : 'News & Events' ?></span>
        <h2 class="pub-h2 mb-0"><?= $isHi ? 'नवीनतम अद्यतन और आगामी कार्यक्रम' : 'Recent updates and upcoming programmes' ?></h2>
      </div>
      <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'सभी समाचार देखें' : 'View all news' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach (array_slice($newsPosts, 0, 2) as $post): ?>
        <div class="col-md-4">
          <article class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($post['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($post['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="small text-muted mb-2"><?= View::e($post['category']) ?> &bull; <?= View::e($post['published_at']) ?></div>
              <h3 class="pub-h3 mb-2" style="font-size:1.18rem;"><?= View::e(Translator::bi($post['title_en'], $post['title_hi'])) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e(Translator::bi($post['summary_en'], $post['summary_hi'])) ?></p>
              <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-link-arrow small">
                <span><?= $isHi ? 'विस्तार से पढ़ें' : 'Read more' ?></span><i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>

      <?php if (!empty($events)): $evt = $events[0]; ?>
        <div class="col-md-4">
          <article class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($evt['image_path'] ?: 'assets/images/events/conference-fdp.webp')) ?>" alt="<?= View::e($evt['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <div class="small text-muted mb-2"><?= View::e(strtoupper($evt['event_type'])) ?> &bull; <?= View::e($evt['schedule_text']) ?></div>
              <h3 class="pub-h3 mb-2" style="font-size:1.18rem;"><?= View::e(Translator::bi($evt['title_en'], $evt['title_hi'])) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e($evt['venue']) ?></p>
              <a href="<?= View::e($app->url('index.php?page=events#event-' . (int) $evt['id'])) ?>" class="pub-link-arrow small">
                <span><?= $isHi ? 'कार्यक्रम विवरण' : 'Event details' ?></span><i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </article>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 8. Donation Campaigns (Max 3 Featured) -->
<section class="pub-section" id="sec-campaigns">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
      <div style="max-width: 600px;">
        <span class="pub-kicker"><?= $isHi ? 'परोपकार एवं सहयोग' : 'Support Our Work' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'प्रमुख दान अभियान' : 'Featured fundraising campaigns' ?></h2>
        <p class="pub-lead mb-0"><?= $isHi ? 'प्रत्येक योगदान के लिए सत्यापित रसीद क्रमांक जारी किया जाता है।' : 'Every contribution supports verified programmes and receives a server-issued receipt serial.' ?></p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=donate' . $langSuffix)) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'सभी अभियान देखें' : 'View all campaigns' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach (array_slice($campaigns, 0, 3) as $cmp):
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
              <h3 class="pub-h3 mb-2" style="font-size:1.18rem;"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e($cmp['description_en']) ?></p>
              <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                  <span class="fw-semibold" style="color:var(--pub-navy);">₹<?= number_format($raised) ?> raised</span>
                  <span class="text-muted">of ₹<?= number_format($goal) ?></span>
                </div>
                <div class="progress" style="height:5px;"><div class="progress-bar pub-progress-fill" style="width:<?= $pct ?>%"></div></div>
              </div>
              <a href="<?= View::e($app->url('index.php?page=donate&campaign_id=' . (int) $cmp['id'] . $langSuffix)) ?>" class="btn-pub-gold w-100">
                <?= $isHi ? 'सहयोग करें' : 'Contribute Now' ?>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. Final Call to Action -->
<section class="pub-cta-band" id="sec-cta">
  <div class="container text-center reveal" style="max-width: 700px;">
    <h2 class="pub-h2 text-white mb-3"><?= $isHi ? 'सार्थक परिवर्तन का हिस्सा बनें।' : 'Be a part of meaningful change.' ?></h2>
    <p class="lead text-light opacity-90 mb-4" style="font-size: 1.05rem;">
      <?= $isHi
          ? 'मिलकर हम शिक्षा, अनुसंधान और सामाजिक उत्तरदायित्व के माध्यम से सशक्त समुदायों का निर्माण कर सकते हैं।'
          : 'Together, we can build stronger communities through education, research and social responsibility.' ?>
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="<?= View::e($app->url('index.php?page=donate' . $langSuffix)) ?>" class="btn-pub-gold">
        <?= $isHi ? 'हमारे मिशन का समर्थन करें' : 'Support Our Mission' ?>
      </a>
      <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn btn-outline-light px-4 py-2" style="border-radius:4px;font-weight:600;font-size:0.9rem;">
        <?= $isHi ? 'वाईएसईआरएफ से जुड़ें' : 'Partner With YSERF' ?>
      </a>
    </div>
  </div>
</section>
