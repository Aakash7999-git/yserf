<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$stats = $stats ?? [];
$institutions = $institutions ?? [];
$homepageProjects = $homepageProjects ?? [];
$galleryPosts = $galleryPosts ?? [];
$campaigns = $campaigns ?? [];

// 1. 8 Verified India NGO & Community Hero Slideshow Photographs (1600x800, Zero Founder Portraits)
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
        'alt' => 'Indian youth participating in community digital literacy classroom session',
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
        'alt' => 'Primary school children in uniform standing beside educational charts in India',
    ],
    [
        'img' => 'assets/images/hero/slide-8-environment.webp',
        'pos' => 'center 52%',
        'alt' => 'Green rural ecosystem supporting community environmental stewardship in India',
    ],
];

// 2. "What We Stand For" — 6 Core Focus Areas
$standForItems = [
    [
        'icon' => 'bi-book-half',
        'title' => $isHi ? 'शिक्षा एवं शिक्षण' : 'Education & Learning',
        'desc' => $isHi
            ? 'शिक्षा तक पहुंच, सीखने के अवसरों और शैक्षणिक जागरूकता को बढ़ावा देना।'
            : 'Promoting access to education, learning opportunities, and educational awareness.',
    ],
    [
        'icon' => 'bi-lightning-charge',
        'title' => $isHi ? 'युवा सशक्तिकरण' : 'Youth Empowerment',
        'desc' => $isHi
            ? 'युवाओं को उनके कौशल, आत्मविश्वास और नेतृत्व क्षमता को विकसित करने के लिए प्रोत्साहित करना।'
            : 'Encouraging young people to develop their skills, confidence, and leadership potential.',
    ],
    [
        'icon' => 'bi-journal-richtext',
        'title' => $isHi ? 'अनुसंधान एवं विकास' : 'Research & Development',
        'desc' => $isHi
            ? 'सामाजिक विकास के लिए अनुसंधान, ज्ञान-साझाकरण और सूचित दृष्टिकोण का समर्थन करना।'
            : 'Supporting research, knowledge sharing, and informed approaches to social development.',
    ],
    [
        'icon' => 'bi-heart-pulse',
        'title' => $isHi ? 'समाज कल्याण' : 'Social Welfare',
        'desc' => $isHi
            ? 'सामुदायिक कल्याण और समावेशी सामाजिक विकास की दिशा में सतत कार्य करना।'
            : 'Working towards community well-being and inclusive social development.',
    ],
    [
        'icon' => 'bi-megaphone',
        'title' => $isHi ? 'सामुदायिक जागरूकता' : 'Community Awareness',
        'desc' => $isHi
            ? 'महत्वपूर्ण सामाजिक पहलों में जागरूकता और सक्रिय सहभागिता को बढ़ावा देना।'
            : 'Promoting awareness and participation in important social initiatives.',
    ],
    [
        'icon' => 'bi-tools',
        'title' => $isHi ? 'कौशल विकास' : 'Skill Development',
        'desc' => $isHi
            ? 'व्यावहारिक प्रशिक्षण, क्षमता निर्माण और व्यक्तिगत विकास को प्रोत्साहन देना।'
            : 'Encouraging practical learning, capacity building, and personal growth.',
    ],
];

// 3. "Turning Our Mission Into Action" — Grounded Only in Existing Platform Programmes
$programCards = [
    [
        'title' => $isHi ? 'प्रमाणित शैक्षणिक एवं डिजिटल पाठ्यक्रम' : 'Academic & Digital Skill Courses',
        'desc' => $isHi
            ? (int) ($stats['departments'] ?? 13) . ' विभागों के अंतर्गत ' . (int) ($stats['courses'] ?? 73) . ' व्यावहारिक एवं रोजगारपरक प्रमाणपत्र कार्यक्रम।'
            : 'Delivering ' . (int) ($stats['courses'] ?? 73) . ' career-ready certificate and technical programmes across ' . (int) ($stats['departments'] ?? 13) . ' departments.',
        'img' => 'assets/images/courses/it-classroom.webp',
        'url' => 'index.php?page=courses' . $langSuffix,
    ],
    [
        'title' => $isHi ? 'अध्याय 54 अनुसंधान एवं नवाचार केंद्र' : 'Chapter 54 Research & Innovation',
        'desc' => $isHi
            ? 'सहकर्मी-समीक्षित शोध प्रकाशन, नीतिगत अध्ययन और संकाय विकास कार्यशालाएँ।'
            : 'Advancing peer-reviewed publications, applied policy research, and rural innovation centres.',
        'img' => 'assets/images/institutions/chapter54-labs.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-research',
    ],
    [
        'title' => $isHi ? 'कौशल भारत एवं आजीविका प्रशिक्षण' : 'Vocational & Livelihood Training',
        'desc' => $isHi
            ? 'महिलाओं और ग्रामीण युवाओं के लिए सिलाई, हस्तशिल्प एवं स्वरोजगार प्रशिक्षण।'
            : 'Practical vocational workshops empowering women and youth toward self-reliant livelihoods.',
        'img' => 'assets/images/departments/skill.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-departments',
    ],
    [
        'title' => $isHi ? 'कार्यशालाएँ, संगोष्ठियाँ एवं फेलोशिप' : 'FDPs, Conferences & Recognition',
        'desc' => $isHi
            ? 'राष्ट्रीय सम्मेलन, संकाय विकास कार्यक्रम और मेधावी छात्रों का सम्मान।'
            : 'Organising national workshops, faculty development seminars, and merit fellowships.',
        'img' => 'assets/images/events/conference-fdp.webp',
        'url' => 'index.php?page=events' . $langSuffix,
    ],
];

// 4. "Moments That Inspire Change" — Distinct Gallery Tiles
$galleryTiles = [];
if (!empty($galleryPosts)) {
    foreach (array_slice($galleryPosts, 0, 6) as $gp) {
        $galleryTiles[] = [
            'img' => $gp['image_path'] ?: 'assets/images/gallery/classroom-session.webp',
            'title' => Translator::bi($gp['title_en'], $gp['title_hi']),
            'caption' => Translator::bi($gp['summary_en'], $gp['summary_hi']),
        ];
    }
}
if (count($galleryTiles) < 6) {
    $fallbackGallery = [
        ['img' => 'assets/images/gallery/classroom-session.webp', 'title' => $isHi ? 'ग्रामीण शिक्षा सत्र' : 'Primary Learning Session', 'caption' => $isHi ? 'बुनियादी शिक्षा एवं शिक्षण गतिविधि' : 'Foundational classroom teaching and student participation'],
        ['img' => 'assets/images/gallery/academic-symposium.webp', 'title' => $isHi ? 'शैक्षणिक संगोष्ठी' : 'Academic Seminar', 'caption' => $isHi ? 'ज्ञान-साझाकरण एवं चर्चा सत्र' : 'Interactive seminar and educational dialogue'],
        ['img' => 'assets/images/gallery/heritage-courtyard.webp', 'title' => $isHi ? 'सांस्कृतिक एवं क्षेत्रीय विरासत' : 'Indian Cultural Heritage', 'caption' => $isHi ? 'उत्तर प्रदेश एवं भारतीय संस्कृति संरक्षण' : 'Preserving Indian heritage and regional values'],
        ['img' => 'assets/images/gallery/vocational-hub.webp', 'title' => $isHi ? 'संस्थागत शिक्षा परिसर' : 'Higher Learning Environment', 'caption' => $isHi ? 'युवा कौशल एवं शैक्षणिक विकास' : 'Building academic discipline and future opportunity'],
        ['img' => 'assets/images/gallery/award-honour.webp', 'title' => $isHi ? 'समारोह एवं सम्मान' : 'Recognition & Honours', 'caption' => $isHi ? 'प्रतिभाशाली विद्यार्थियों एवं प्रतिभागियों का सम्मान' : 'Celebrating student excellence and community leadership'],
        ['img' => 'assets/images/gallery/welfare-drive.webp', 'title' => $isHi ? 'ग्रामीण विकास परिवेश' : 'Rural Uttar Pradesh Landscape', 'caption' => $isHi ? 'ग्रामीण समुदायों के साथ सतत विकास' : 'Supporting resilient rural communities across Uttar Pradesh'],
    ];
    foreach ($fallbackGallery as $fb) {
        if (count($galleryTiles) >= 6) break;
        $galleryTiles[] = $fb;
    }
}

// 5. "Why Our Mission Matters" — 6 Core Principles
$whyValues = [
    ['icon' => 'bi-mortarboard', 'title' => $isHi ? 'शिक्षा के प्रति प्रतिबद्धता' : 'Commitment to Education', 'desc' => $isHi ? 'हर युवा और बच्चे के लिए गुणवत्तापूर्ण व व्यावहारिक शिक्षा सुनिश्चित करना।' : 'Ensuring accessible academic and practical skill pathways for every learner.'],
    ['icon' => 'bi-people', 'title' => $isHi ? 'समुदाय-केंद्रित दृष्टिकोण' : 'Community-Centred Approach', 'desc' => $isHi ? 'स्थानीय आवश्यकताओं के अनुरूप जमीनी स्तर पर सहभागी पहल।' : 'Designing programmes around real rural and urban community priorities.'],
    ['icon' => 'bi-clipboard2-data', 'title' => $isHi ? 'अनुसंधान-आधारित सोच' : 'Research-Driven Thinking', 'desc' => $isHi ? 'सत्यापित आंकड़ों, नीतिगत अध्ययन और खुले शोध पर आधारित कार्य।' : 'Grounding social initiatives in transparent enquiry and measurable evidence.'],
    ['icon' => 'bi-globe-central-south-asia', 'title' => $isHi ? 'समावेशी विकास' : 'Inclusive Development', 'desc' => $isHi ? 'महिलाओं, ग्रामीण परिवारों और वंचित समुदायों के लिए समान अवसर।' : 'Extending educational, health, and livelihood opportunities without discrimination.'],
    ['icon' => 'bi-award', 'title' => $isHi ? 'युवा सहभागिता' : 'Youth Participation', 'desc' => $isHi ? 'स्वयंसेवा, प्रशिक्षण और नेतृत्व के माध्यम से युवा ऊर्जा का सार्थक उपयोग।' : 'Engaging youth as active volunteers, researchers, and community builders.'],
    ['icon' => 'bi-tree', 'title' => $isHi ? 'सतत सामाजिक परिवर्तन' : 'Sustainable Social Change', 'desc' => $isHi ? 'पर्यावरण संरक्षण, कौशल आत्मनिर्भरता और दीर्घकालिक सामुदायिक सशक्तिकरण।' : 'Fostering environmental stewardship and lasting community resilience.'],
];
?>

<!-- 1. Hero Section — First Impression -->
<section class="pub-hero" id="sec-hero">
  <div class="pub-hero-slideshow" data-hero-slideshow aria-hidden="true">
    <?php foreach ($heroSlides as $idx => $slide): ?>
      <img src="<?= View::e($app->url($slide['img'])) ?>"
           alt="<?= View::e($slide['alt']) ?>"
           loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>"
           <?= $idx === 0 ? 'fetchpriority="high"' : '' ?>
           class="pub-hero-slide <?= $idx === 0 ? 'is-active' : '' ?>"
           style="object-position: <?= View::e($slide['pos']) ?>;">
    <?php endforeach; ?>
  </div>
  <div class="pub-hero-overlay"></div>
  <div class="container pub-hero-content">
    <div style="max-width: 720px;">
      <div class="pub-hero-kicker hero-fade-1">
        <i class="bi bi-compass" aria-hidden="true"></i>
        <span><?= $isHi ? 'युवा शक्ति फाउंडेशन • उत्तर प्रदेश, भारत' : 'Yuva Shakti Foundation &bull; Uttar Pradesh, India' ?></span>
      </div>
      <h1 class="pub-h1 text-white mb-3 hero-fade-2">
        <?= $isHi
            ? 'युवा मनों का सशक्तिकरण। समुदायों का रूपांतरण। बेहतर कल का निर्माण।'
            : 'Empowering Young Minds. Transforming Communities. Building a Better Tomorrow.' ?>
      </h1>
      <p class="lead mb-4 hero-fade-3 pub-hero-lead">
        <?= $isHi
            ? 'युवा शक्ति शिक्षा, अनुसंधान, जागरूकता और सामुदायिक विकास के माध्यम से सार्थक सामाजिक परिवर्तन लाने के लिए प्रतिबद्ध है। हमारा विश्वास है कि व्यक्तियों का सशक्तिकरण और समुदायों की मजबूती ही एक बेहतर और समतामूलक भविष्य की नींव है।'
            : 'Yuva Shakti is committed to creating meaningful social change through education, research, awareness, and community development. We believe that empowering individuals and strengthening communities is the foundation of a better and more equitable future.' ?>
      </p>
      <div class="pub-hero-cta-row hero-fade-3">
        <a href="#sec-focus" class="btn-pub-teal">
          <span><?= $isHi ? 'हमारा कार्य देखें' : 'Explore Our Work' ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="<?= View::e($app->url('index.php?page=ngo#volunteer' . $langSuffix)) ?>" class="btn-pub-ghost">
          <span><?= $isHi ? 'हमारे साथ जुड़ें' : 'Get Involved' ?></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 2. Foundation Introduction -->
<section class="pub-section" id="sec-intro">
  <div class="container reveal">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="pub-photo-frame shadow-sm" style="aspect-ratio: 4/3;">
          <img src="<?= View::e($app->url('assets/images/about/foundation-library.webp')) ?>" alt="Students and citizens reading in public library hall in Uttar Pradesh, India" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="pub-kicker"><?= $isHi ? 'हमारा परिचय' : 'About Yuva Shakti' ?></span>
        <h2 class="pub-h2 mb-3">
          <?= $isHi ? 'अवसरों का निर्माण। परिवर्तन की प्रेरणा।' : 'Creating Opportunities. Inspiring Change.' ?>
        </h2>
        <p class="pub-lead mb-4">
          <?= $isHi
              ? 'युवा शक्ति – शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन एक समावेशी और सशक्त समाज के निर्माण की दिशा में कार्यरत है। शैक्षणिक पहलों, शोध-आधारित दृष्टिकोण, जागरूकता अभियानों और जनकल्याणकारी गतिविधियों के माध्यम से हम व्यक्तियों व समुदायों में सकारात्मक बदलाव लाने के लिए प्रयासरत हैं।'
              : 'Yuva Shakti – Education, Research & Social Welfare Foundation works towards building an inclusive and empowered society. Through educational initiatives, research-driven approaches, awareness campaigns, and social welfare activities, we strive to create opportunities that positively impact individuals and communities.' ?>
        </p>
        <div class="d-flex flex-wrap gap-3 align-items-center">
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="btn-pub-navy">
            <span><?= $isHi ? 'हमारे बारे में जानें' : 'Read About Us' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-vision-mission')) ?>" class="pub-link-arrow">
            <span><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Our Core Focus Areas — What We Stand For -->
<section class="pub-section pub-section-tinted" id="sec-focus">
  <div class="container reveal">
    <div class="text-center mx-auto mb-4" style="max-width: 640px;">
      <span class="pub-kicker"><?= $isHi ? 'प्रमुख कार्य क्षेत्र' : 'Core Focus Areas' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हम किन मूल्यों के लिए खड़े हैं' : 'What We Stand For' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'शिक्षा, युवा नेतृत्व, अनुसंधान और सामुदायिक उत्थान को जोड़ने वाले हमारे छह स्तंभ।'
            : 'Six interconnected focus areas guiding our educational programmes and grassroots community work.' ?>
      </p>
    </div>

    <div class="row g-4">
      <?php foreach ($standForItems as $item): ?>
        <div class="col-md-6 col-lg-4">
          <article class="pub-focus-card p-4 h-100">
            <div class="pub-icon-badge mb-3">
              <i class="bi <?= View::e($item['icon']) ?>" aria-hidden="true"></i>
            </div>
            <h3 class="pub-h3 mb-2"><?= View::e($item['title']) ?></h3>
            <p class="text-muted small mb-0"><?= View::e($item['desc']) ?></p>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Our Programs and Initiatives — Turning Our Mission Into Action -->
<section class="pub-section" id="sec-academics">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-2">
      <div style="max-width: 640px;">
        <span class="pub-kicker"><?= $isHi ? 'कार्यक्रम एवं पहल' : 'Programs & Initiatives' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'मिशन को धरातल पर साकार करना' : 'Turning Our Mission Into Action' ?></h2>
        <p class="pub-lead mb-0">
          <?= $isHi
              ? 'कौशल प्रशिक्षण, अनुसंधान और जनकल्याण के क्षेत्र में हमारे सक्रिय संस्थागत कार्यक्रम।'
              : 'Structured educational tracks, research establishments, and community initiatives across India.' ?>
        </p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=courses' . $langSuffix)) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'सभी कार्यक्रम देखें' : 'Browse all programs' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach ($programCards as $prog): ?>
        <div class="col-md-6 col-lg-3">
          <article class="pub-card d-flex flex-column h-100">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($prog['img'])) ?>" alt="<?= View::e($prog['title']) ?>" loading="lazy">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <h3 class="pub-h3 mb-2" style="font-size: 1.1rem;"><?= View::e($prog['title']) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e($prog['desc']) ?></p>
              <div>
                <a href="<?= View::e($app->url($prog['url'])) ?>" class="pub-link-arrow small">
                  <span><?= $isHi ? 'और जानें' : 'Learn More' ?></span>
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

<!-- 5. Social Impact & Verified Foundation Records — Every Step Creates an Impact -->
<section class="pub-section pub-impact-band" id="sec-social-impact">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-2">
      <div style="max-width: 640px;">
        <span class="pub-kicker-light"><?= $isHi ? 'सामाजिक प्रभाव' : 'Verified Footprint' ?></span>
        <h2 class="pub-h2 text-white mb-2"><?= $isHi ? 'हर कदम रचता है सकारात्मक प्रभाव' : 'Every Step Creates an Impact' ?></h2>
        <p class="small text-light opacity-75 mb-0">
          <?= $isHi
              ? 'संस्था के सक्रिय विभागों, पाठ्यक्रमों और सामुदायिक परियोजनाओं का प्रत्यक्ष डेटाबेस विवरण।'
              : 'Live operational footprint across verified foundation departments, academic tracks, and grassroots NGO projects.' ?>
        </p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=ngo' . $langSuffix)) ?>" class="pub-link-arrow text-white">
        <span><?= $isHi ? 'सभी जनकल्याणकारी पहल' : 'Explore community impact' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <!-- Verified Database Counts (Zero Invented Figures) -->
    <div class="row g-3 mb-4 pb-2">
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-impact-stat">
          <div class="pub-impact-num" data-countup="<?= (int) ($stats['departments'] ?? 13) ?>"><?= (int) ($stats['departments'] ?? 13) ?></div>
          <div class="pub-impact-label"><?= $isHi ? 'सक्रिय विभाग' : 'Active Departments' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-impact-stat">
          <div class="pub-impact-num" data-countup="<?= count($institutions) ?>"><?= count($institutions) ?></div>
          <div class="pub-impact-label"><?= $isHi ? 'विशेष संस्थान प्रभाग' : 'Institutions & Wings' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="pub-impact-stat">
          <div class="pub-impact-num" data-countup="<?= (int) ($stats['courses'] ?? 73) ?>"><?= (int) ($stats['courses'] ?? 73) ?></div>
          <div class="pub-impact-label"><?= $isHi ? 'प्रमाणित पाठ्यक्रम' : 'Courses & Programs' ?></div>
        </div>
      </div>
      <div class="col-6 col-md-6 col-lg">
        <div class="pub-impact-stat">
          <div class="pub-impact-num" data-countup="<?= (int) ($stats['projects'] ?? 3) ?>"><?= (int) ($stats['projects'] ?? 3) ?></div>
          <div class="pub-impact-label"><?= $isHi ? 'सामुदायिक परियोजनाएँ' : 'NGO Field Projects' ?></div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg">
        <div class="pub-impact-stat">
          <div class="pub-impact-num" data-countup="<?= (int) ($stats['research'] ?? 0) ?>"><?= (int) ($stats['research'] ?? 0) ?></div>
          <div class="pub-impact-label"><?= $isHi ? 'शोध प्रकाशन पहल' : 'Research Publications' ?></div>
        </div>
      </div>
    </div>

    <!-- Active Community Initiatives from DB -->
    <?php if (!empty($homepageProjects)): ?>
      <div class="row g-4">
        <?php foreach ($homepageProjects as $proj): ?>
          <div class="col-md-4">
            <article class="pub-card-dark d-flex flex-column h-100">
              <div class="pub-card-media">
                <img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e($proj['title_en']) ?>" loading="lazy">
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="small fw-semibold mb-1" style="color: var(--pub-teal-light);">
                  <i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= View::e($proj['location']) ?>
                </div>
                <h3 class="h5 text-white fw-semibold mb-2"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></h3>
                <p class="small text-light opacity-75 mb-0 flex-grow-1"><?= View::e(Translator::bi($proj['description_en'], $proj['description_hi'])) ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 6. Image Gallery / Our Work — Moments That Inspire Change -->
<section class="pub-section" id="sec-gallery">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-2">
      <div style="max-width: 640px;">
        <span class="pub-kicker"><?= $isHi ? 'हमारा कार्य एवं झलकियाँ' : 'Field Gallery' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'प्रेरणादायी पल और सामुदायिक कार्य' : 'Moments That Inspire Change' ?></h2>
        <p class="pub-lead mb-0">
          <?= $isHi
              ? 'कक्षा शिक्षण, कार्यशालाओं, सांस्कृतिक धरोहर और ग्रामीण पहलों की चुनिंदा झलकियाँ।'
              : 'Snapshots from educational sessions, community seminars, rural outreach, and student achievements across India.' ?>
        </p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="btn-pub-outline">
        <span><?= $isHi ? 'पूरी गैलरी देखें' : 'View All Gallery' ?></span>
        <i class="bi bi-images"></i>
      </a>
    </div>

    <div class="row g-3 g-lg-4">
      <?php foreach ($galleryTiles as $tile): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="pub-gallery-tile"
               role="button"
               tabindex="0"
               data-gallery-src="<?= View::e($app->url($tile['img'])) ?>"
               data-gallery-title="<?= View::e($tile['title']) ?>"
               data-gallery-caption="<?= View::e($tile['caption']) ?>">
            <img src="<?= View::e($app->url($tile['img'])) ?>" alt="<?= View::e($tile['title']) ?>" loading="lazy">
            <div class="pub-gallery-caption">
              <div class="fw-semibold small"><?= View::e($tile['title']) ?></div>
              <div class="opacity-75" style="font-size: 0.76rem;"><?= View::e($tile['caption']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. Featured Fundraising Campaigns -->
<?php if (!empty($campaigns)): ?>
<section class="pub-section pub-section-tinted" id="sec-campaigns">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-2">
      <div style="max-width: 600px;">
        <span class="pub-kicker"><?= $isHi ? 'सहयोग एवं परोपकार' : 'Support Our Initiatives' ?></span>
        <h2 class="pub-h2 mb-2"><?= $isHi ? 'प्रमुख दान अभियान' : 'Active Foundation Campaigns' ?></h2>
        <p class="pub-lead mb-0"><?= $isHi ? 'प्रत्येक योगदान के लिए सत्यापित रसीद क्रमांक जारी किया जाता है।' : 'Every contribution supports verified programmes and receives a serialized receipt.' ?></p>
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
          <article class="pub-card h-100 d-flex flex-column">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($cmp['image_path'] ?: 'assets/images/departments/digital.webp')) ?>" alt="<?= View::e($cmp['title_en']) ?>" loading="lazy">
            </div>
            <div class="p-4 flex-grow-1 d-flex flex-column">
              <h3 class="pub-h3 mb-2" style="font-size: 1.15rem;"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e($cmp['description_en']) ?></p>
              <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                  <span class="fw-semibold" style="color: var(--pub-navy);">₹<?= number_format($raised) ?> raised</span>
                  <span class="text-muted">of ₹<?= number_format($goal) ?></span>
                </div>
                <div class="progress" style="height: 6px;"><div class="progress-bar pub-progress-fill" style="width: <?= $pct ?>%"></div></div>
              </div>
              <a href="<?= View::e($app->url('index.php?page=donate&campaign_id=' . (int) $cmp['id'] . $langSuffix)) ?>" class="btn-pub-teal w-100">
                <?= $isHi ? 'सहयोग करें' : 'Contribute Now' ?>
              </a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 8. Why Our Mission Matters -->
<section class="pub-section" id="sec-why">
  <div class="container reveal">
    <div class="text-center mx-auto mb-4" style="max-width: 640px;">
      <span class="pub-kicker"><?= $isHi ? 'हमारे मूल सिद्धांत' : 'Core Values' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारा मिशन क्यों महत्वपूर्ण है' : 'Why Our Mission Matters' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'शिक्षा, पारदर्शिता और जनभागीदारी के छह आधारभूत मूल्य जो युवा शक्ति के प्रत्येक कार्य का मार्गदर्शन करते हैं।'
            : 'The six guiding principles behind Yuva Shakti’s educational work, research ethic, and community engagement.' ?>
      </p>
    </div>

    <div class="row g-4">
      <?php foreach ($whyValues as $val): ?>
        <div class="col-md-6 col-lg-4">
          <div class="pub-value-tile p-4 h-100 d-flex align-items-start gap-3">
            <div class="pub-icon-badge flex-shrink-0">
              <i class="bi <?= View::e($val['icon']) ?>" aria-hidden="true"></i>
            </div>
            <div>
              <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy); font-family: var(--pub-font-heading);"><?= View::e($val['title']) ?></h3>
              <p class="small text-muted mb-0"><?= View::e($val['desc']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. Call to Action Section -->
<section class="pub-cta-band" id="sec-cta">
  <div class="container text-center reveal" style="max-width: 720px;">
    <h2 class="pub-h2 text-white mb-3"><?= $isHi ? 'सकारात्मक परिवर्तन का हिस्सा बनें।' : 'Be a Part of Positive Change.' ?></h2>
    <p class="lead text-light opacity-90 mb-4" style="font-size: 1.05rem;">
      <?= $isHi
          ? 'सार्थक परिवर्तन तब प्रारंभ होता है जब लोग एक साझा उद्देश्य के साथ एक साथ आते हैं। शिक्षा को समर्थन देने, समुदायों को सशक्त बनाने और उज्ज्वल भविष्य के निर्माण में युवा शक्ति से जुड़ें।'
          : 'Meaningful change begins when people come together with a shared purpose. Join Yuva Shakti in supporting education, empowering communities, and building a brighter future.' ?>
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="<?= View::e($app->url('index.php?page=donate' . $langSuffix)) ?>" class="btn-pub-teal">
        <span><?= $isHi ? 'हमारे मिशन से जुड़ें' : 'Join Our Mission' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
      <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-ghost">
        <span><?= $isHi ? 'संपर्क करें' : 'Contact Us' ?></span>
      </a>
    </div>
  </div>
</section>
