<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$stats = $stats ?? [];
$departments = $departments ?? [];
$courses = $courses ?? [];
$institutions = $institutions ?? [];
$institutionItems = $institutionItems ?? [];
$ngoProjects = $ngoProjects ?? [];
$homepageProjects = $homepageProjects ?? [];
$galleryPosts = $galleryPosts ?? [];
$campaigns = $campaigns ?? [];

// Compute verified live DB distributions for Homepage Charts (Zero invented numbers)
$homeClusterPalette = [
    'Education & Tech' => ['color' => '#17365D', 'bg' => '#EAF3FC'],
    'Social & Health'  => ['color' => '#16794C', 'bg' => '#E9F7F0'],
    'Rural & Green'    => ['color' => '#0E7490', 'bg' => '#E6F6FA'],
    'Youth & Awards'   => ['color' => '#5B4B9E', 'bg' => '#F0EEFA'],
];
$homeClusterCounts = [];
foreach ($departments as $dp) {
    $cg = (string) ($dp['cluster_group'] ?? 'Other');
    $homeClusterCounts[$cg] = ($homeClusterCounts[$cg] ?? 0) + 1;
}
$homeTotalDepts = max(1, count($departments));

$homeCourseCatCounts = [];
foreach ($courses as $cr) {
    $catName = $isHi ? ((string) ($cr['category_hi'] ?: $cr['category_en'])) : (string) $cr['category_en'];
    if ($catName !== '') {
        $homeCourseCatCounts[$catName] = ($homeCourseCatCounts[$catName] ?? 0) + 1;
    }
}
arsort($homeCourseCatCounts);
$homeCourseCatTop = array_slice($homeCourseCatCounts, 0, 6, true);
$homeTotalCourses = max(1, count($courses));
$homeCoursePalette = ['#102744', '#245A91', '#0E7490', '#16794C', '#5B4B9E', '#D4942A'];

$homePillarStyles = [
    'media'       => ['color' => '#245A91', 'bg' => '#EAF3FC', 'icon' => 'bi-broadcast'],
    'chapter54'   => ['color' => '#5B4B9E', 'bg' => '#F0EEFA', 'icon' => 'bi-diagram-3'],
    'agriculture' => ['color' => '#16794C', 'bg' => '#E9F7F0', 'icon' => 'bi-tree'],
    'honours'     => ['color' => '#BA7F1E', 'bg' => '#FDF4E3', 'icon' => 'bi-award'],
    'culture'     => ['color' => '#0E7490', 'bg' => '#E6F6FA', 'icon' => 'bi-compass'],
];
$homeTotalWings = 0;
foreach ($institutions as $instRow) {
    $homeTotalWings += count($institutionItems[$instRow['pillar']] ?? []);
}

// 1. 8 Verified India NGO & Community Hero Slideshow Photographs (1600x800, Zero Founder Portraits)
$heroSlides = [
    [
        'img' => 'assets/images/hero/education-banner.webp',
        'pos' => 'center 25%',
        'alt' => 'Indian educator guiding smiling school children in a sunlit Uttar Pradesh classroom',
    ],
    [
        'img' => 'assets/images/hero/slide-2-classroom.webp',
        'pos' => 'center 42%',
        'alt' => 'Rural Uttar Pradesh youth and mentors reading notebooks together in courtyard literacy circle',
    ],
    [
        'img' => 'assets/images/hero/slide-3-technology.webp',
        'pos' => 'center 25%',
        'alt' => 'Indian youth learning programming and digital skills at a computer training lab',
    ],
    [
        'img' => 'assets/images/hero/slide-4-research.webp',
        'pos' => 'center 28%',
        'alt' => 'Indian college scholars and researchers studying academic journals in library hub',
    ],
    [
        'img' => 'assets/images/hero/slide-5-welfare.webp',
        'pos' => 'center 30%',
        'alt' => 'Community school drive distributing backpacks and books to smiling children in rural India',
    ],
    [
        'img' => 'assets/images/hero/slide-6-healthcare.webp',
        'pos' => 'center 22%',
        'alt' => 'Indian physician checking villager blood pressure at a rural village medical health camp',
    ],
    [
        'img' => 'assets/images/hero/slide-7-vocational.webp',
        'pos' => 'center 24%',
        'alt' => 'Indian women empowerment sewing and livelihood skill workshop in Uttar Pradesh',
    ],
    [
        'img' => 'assets/images/hero/slide-8-environment.webp',
        'pos' => 'center 35%',
        'alt' => 'Indian youth volunteers planting saplings in fertile rural soil in Uttar Pradesh',
    ],
];

// 2. "What We Stand For" — 6 Core Focus Areas with Custom Multi-Tone SVG Badges
$standForItems = [
    [
        'svg' => 'education',
        'tone' => 'blue',
        'title' => $isHi ? 'शिक्षा एवं शिक्षण' : 'Education & Learning',
        'desc' => $isHi
            ? 'शिक्षा तक पहुंच, सीखने के अवसरों और शैक्षणिक जागरूकता को बढ़ावा देना।'
            : 'Promoting access to education, learning opportunities, and educational awareness.',
    ],
    [
        'svg' => 'youth',
        'tone' => 'indigo',
        'title' => $isHi ? 'युवा सशक्तिकरण' : 'Youth Empowerment',
        'desc' => $isHi
            ? 'युवाओं को उनके कौशल, आत्मविश्वास और नेतृत्व क्षमता को विकसित करने के लिए प्रोत्साहित करना।'
            : 'Encouraging young people to develop their skills, confidence, and leadership potential.',
    ],
    [
        'svg' => 'research',
        'tone' => 'cyan',
        'title' => $isHi ? 'अनुसंधान एवं विकास' : 'Research & Development',
        'desc' => $isHi
            ? 'सामाजिक विकास के लिए अनुसंधान, ज्ञान-साझाकरण और सूचित दृष्टिकोण का समर्थन करना।'
            : 'Supporting research, knowledge sharing, and informed approaches to social development.',
    ],
    [
        'svg' => 'welfare',
        'tone' => 'green',
        'title' => $isHi ? 'समाज कल्याण' : 'Social Welfare',
        'desc' => $isHi
            ? 'सामुदायिक कल्याण और समावेशी सामाजिक विकास की दिशा में सतत कार्य करना।'
            : 'Working towards community well-being and inclusive social development.',
    ],
    [
        'svg' => 'awareness',
        'tone' => 'amber',
        'title' => $isHi ? 'सामुदायिक जागरूकता' : 'Community Awareness',
        'desc' => $isHi
            ? 'महत्वपूर्ण सामाजिक पहलों में जागरूकता और सक्रिय सहभागिता को बढ़ावा देना।'
            : 'Promoting awareness and participation in important social initiatives.',
    ],
    [
        'svg' => 'skill',
        'tone' => 'navy',
        'title' => $isHi ? 'कौशल विकास' : 'Skill Development',
        'desc' => $isHi
            ? 'व्यावहारिक प्रशिक्षण, क्षमता निर्माण और व्यक्तिगत विकास को प्रोत्साहन देना।'
            : 'Encouraging practical learning, capacity building, and personal growth.',
    ],
];

// 3. "Turning Our Mission Into Action" — Grounded Only in Existing Platform Programmes
$programCards = [
    [
        'accent' => '#245A91',
        'tag' => $isHi ? 'कौशल एवं आईटी' : 'Education & IT',
        'title' => $isHi ? 'प्रमाणित शैक्षणिक एवं डिजिटल पाठ्यक्रम' : 'Academic & Digital Skill Courses',
        'desc' => $isHi
            ? (int) ($stats['departments'] ?? 13) . ' विभागों के अंतर्गत ' . (int) ($stats['courses'] ?? 73) . ' व्यावहारिक एवं रोजगारपरक प्रमाणपत्र कार्यक्रम।'
            : 'Delivering ' . (int) ($stats['courses'] ?? 73) . ' career-ready certificate and technical programmes across ' . (int) ($stats['departments'] ?? 13) . ' departments.',
        'img' => 'assets/images/courses/it-classroom.webp',
        'url' => 'index.php?page=courses' . $langSuffix,
    ],
    [
        'accent' => '#5B4B9E',
        'tag' => $isHi ? 'अनुसंधान' : 'Research Labs',
        'title' => $isHi ? 'अध्याय 54 अनुसंधान एवं नवाचार केंद्र' : 'Chapter 54 Research & Innovation',
        'desc' => $isHi
            ? 'सहकर्मी-समीक्षित शोध प्रकाशन, नीतिगत अध्ययन और संकाय विकास कार्यशालाएँ।'
            : 'Advancing peer-reviewed publications, applied policy research, and rural innovation centres.',
        'img' => 'assets/images/institutions/chapter54-labs.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-research',
    ],
    [
        'accent' => '#16794C',
        'tag' => $isHi ? 'समाज कल्याण' : 'Livelihoods',
        'title' => $isHi ? 'कौशल भारत एवं आजीविका प्रशिक्षण' : 'Vocational & Livelihood Training',
        'desc' => $isHi
            ? 'महिलाओं और ग्रामीण युवाओं के लिए सिलाई, हस्तशिल्प एवं स्वरोजगार प्रशिक्षण।'
            : 'Practical vocational workshops empowering women and youth toward self-reliant livelihoods.',
        'img' => 'assets/images/departments/skill.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-departments',
    ],
    [
        'accent' => '#0E7490',
        'tag' => $isHi ? 'संगोष्ठी व सम्मान' : 'FDPs & Awards',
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

// 5. "Why Our Mission Matters" — 6 Core Principles with Multi-Tone SVG Badges
$whyValues = [
    ['svg' => 'education', 'tone' => 'blue', 'title' => $isHi ? 'शिक्षा के प्रति प्रतिबद्धता' : 'Commitment to Education', 'desc' => $isHi ? 'हर युवा और बच्चे के लिए गुणवत्तापूर्ण व व्यावहारिक शिक्षा सुनिश्चित करना।' : 'Ensuring accessible academic and practical skill pathways for every learner.'],
    ['svg' => 'welfare', 'tone' => 'green', 'title' => $isHi ? 'समुदाय-केंद्रित दृष्टिकोण' : 'Community-Centred Approach', 'desc' => $isHi ? 'स्थानीय आवश्यकताओं के अनुरूप जमीनी स्तर पर सहभागी पहल।' : 'Designing programmes around real rural and urban community priorities.'],
    ['svg' => 'research', 'tone' => 'cyan', 'title' => $isHi ? 'अनुसंधान-आधारित सोच' : 'Research-Driven Thinking', 'desc' => $isHi ? 'सत्यापित आंकड़ों, नीतिगत अध्ययन और खुले शोध पर आधारित कार्य।' : 'Grounding social initiatives in transparent enquiry and measurable evidence.'],
    ['svg' => 'compass', 'tone' => 'indigo', 'title' => $isHi ? 'समावेशी विकास' : 'Inclusive Development', 'desc' => $isHi ? 'महिलाओं, ग्रामीण परिवारों और वंचित समुदायों के लिए समान अवसर।' : 'Extending educational, health, and livelihood opportunities without discrimination.'],
    ['svg' => 'youth', 'tone' => 'amber', 'title' => $isHi ? 'युवा सहभागिता' : 'Youth Participation', 'desc' => $isHi ? 'स्वयंसेवा, प्रशिक्षण और नेतृत्व के माध्यम से युवा ऊर्जा का सार्थक उपयोग।' : 'Engaging youth as active volunteers, researchers, and community builders.'],
    ['svg' => 'shield', 'tone' => 'navy', 'title' => $isHi ? 'सतत सामाजिक परिवर्तन' : 'Sustainable Social Change', 'desc' => $isHi ? 'पर्यावरण संरक्षण, कौशल आत्मनिर्भरता और दीर्घकालिक सामुदायिक सशक्तिकरण।' : 'Fostering environmental stewardship and lasting community resilience.'],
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
  <div class="pub-hero-overlay" aria-hidden="true"></div>
  <div class="container pub-hero-content">
    <div class="pub-hero-panel">
      <div class="pub-hero-kicker hero-fade-1">
        <i class="bi bi-compass-fill" style="color: var(--pub-blue);" aria-hidden="true"></i>
        <span><?= $isHi ? 'युवा शक्ति फाउंडेशन • उत्तर प्रदेश, भारत' : 'Yuva Shakti Foundation &bull; Uttar Pradesh, India' ?></span>
      </div>
      <div class="pub-accent-bar mb-3 hero-fade-1" aria-hidden="true"></div>
      <h1 class="pub-h1 mb-3 hero-fade-2">
        <?php if ($isHi): ?>
          <span class="pub-highlight-blue">युवा मनों</span> का सशक्तिकरण। समुदायों का रूपांतरण। <span class="pub-highlight-blue">बेहतर कल</span> का निर्माण।
        <?php else: ?>
          Empowering <span class="pub-highlight-blue">Young Minds.</span> Transforming <span class="pub-highlight-blue">Communities.</span> Building a Better Tomorrow.
        <?php endif; ?>
      </h1>
      <p class="mb-4 hero-fade-3 pub-hero-lead">
        <?= $isHi
            ? 'युवा शक्ति शिक्षा, अनुसंधान, जागरूकता और सामुदायिक विकास के माध्यम से सार्थक सामाजिक परिवर्तन लाने के लिए प्रतिबद्ध है। हमारा विश्वास है कि व्यक्तियों का सशक्तिकरण और समुदायों की मजबूती ही एक बेहतर और समतामूलक भविष्य की नींव है।'
            : 'Yuva Shakti is committed to creating meaningful social change through education, research, awareness, and community development. We believe that empowering individuals and strengthening communities is the foundation of a better and more equitable future.' ?>
      </p>
      <div class="pub-hero-cta-row hero-fade-3">
        <a href="#sec-focus" class="btn-pub-navy">
          <span><?= $isHi ? 'हमारा कार्य देखें' : 'Explore Our Work' ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="<?= View::e($app->url('index.php?page=ngo#volunteer' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-people-fill" aria-hidden="true"></i>
          <span><?= $isHi ? 'हमारे साथ जुड़ें' : 'Get Involved' ?></span>
        </a>
      </div>
      <div class="pub-hero-pillars-strip hero-fade-3">
        <span class="pub-hero-pillar-tag"><i class="bi bi-mortarboard-fill" style="color: var(--pub-blue);" aria-hidden="true"></i><?= $isHi ? 'शिक्षा' : 'Education' ?></span>
        <span class="pub-hero-pillar-tag"><i class="bi bi-journal-check" style="color: var(--pub-cyan);" aria-hidden="true"></i><?= $isHi ? 'अनुसंधान' : 'Research' ?></span>
        <span class="pub-hero-pillar-tag"><i class="bi bi-heart-pulse-fill" style="color: var(--pub-green);" aria-hidden="true"></i><?= $isHi ? 'समाज कल्याण' : 'Social Welfare' ?></span>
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
        <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix)) ?>" class="btn-pub-navy">
            <span><?= $isHi ? 'हमारे बारे में जानें' : 'Read About Us' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
          <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-vision-mission')) ?>" class="pub-link-arrow">
            <span><?= $isHi ? 'दृष्टि एवं मिशन' : 'Vision & Mission' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <!-- Visual Identity Triad Infographic -->
        <div class="row g-2">
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #EAF3FC; border-color: #B9D4F1 !important;">
              <div class="small fw-bold" style="color: #102744;"><?= $isHi ? 'दृष्टि' : 'Vision' ?></div>
              <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;"><?= $isHi ? 'शिक्षित एवं समावेशी समाज' : 'Inclusive Educated Society' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #E6F6FA; border-color: #A7DCE9 !important;">
              <div class="small fw-bold" style="color: #0E7490;"><?= $isHi ? 'मिशन' : 'Mission' ?></div>
              <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;"><?= count($departments) ?> <?= $isHi ? 'विभाग • खुला शोध' : 'Depts • Open Research' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #E9F7F0; border-color: #A9E0C4 !important;">
              <div class="small fw-bold" style="color: #16794C;"><?= $isHi ? 'सेवा' : 'Welfare' ?></div>
              <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;"><?= $isHi ? 'जमीनी सामाजिक प्रभाव' : 'Grassroots Impact' ?></div>
            </div>
          </div>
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
            <div class="mb-3">
              <?php View::partial('public/_svg_icon', ['name' => $item['svg'], 'tone' => $item['tone']]); ?>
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
          <article class="pub-card d-flex flex-column h-100" style="border-top: 3px solid <?= View::e($prog['accent']) ?>;">
            <div class="pub-card-media">
              <img src="<?= View::e($app->url($prog['img'])) ?>" alt="<?= View::e($prog['title']) ?>" loading="lazy">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="mb-2">
                <span class="badge rounded-pill fw-semibold" style="background: <?= View::e($prog['accent']) ?>15; color: <?= View::e($prog['accent']) ?>; border: 1px solid <?= View::e($prog['accent']) ?>33; font-size: 0.7rem;">
                  <?= View::e($prog['tag']) ?>
                </span>
              </div>
              <h3 class="pub-h3 mb-2" style="font-size: 1.08rem;"><?= View::e($prog['title']) ?></h3>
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

    <!-- Verified Database Data Visualizations (Departments Donut + Course Bar Chart + Field Reach) -->
    <?php if (!empty($homeClusterCounts) || !empty($homeCourseCatTop)): ?>
      <div class="pub-analytics-panel mb-4" id="sec-home-analytics">
        <div class="row g-4 align-items-stretch">
          <!-- Chart A: 13 Departments Cluster Donut Chart -->
          <div class="col-lg-5">
            <div class="pub-chart-box h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="small fw-bold text-uppercase mb-1" style="color: #245A91; letter-spacing: 0.06em;">
                  <?= $isHi ? 'विभागीय संरचना चार्ट' : 'Verified Department Distribution' ?>
                </div>
                <h3 class="h6 fw-bold mb-3" style="color: #102744; font-family: var(--pub-font-heading);">
                  <?= $isHi ? count($departments) . ' विभाग (विषय-आधारित विभाजन)' : count($departments) . ' Operational Departments by Focus Area' ?>
                </h3>
              </div>

              <div class="pub-donut-wrap">
                <?php
                $circ = 2 * pi() * 42;
                $offset = 0.0;
                ?>
                <svg width="142" height="142" viewBox="0 0 120 120" class="pub-donut-svg flex-shrink-0" role="img" aria-label="Department Distribution Donut Chart">
                  <circle cx="60" cy="60" r="42" fill="none" stroke="#EAF3FC" stroke-width="15"/>
                  <?php foreach ($homeClusterCounts as $cg => $cnt):
                    $meta = $homeClusterPalette[$cg] ?? ['color' => '#17365D', 'bg' => '#EAF3FC'];
                    $len = ($cnt / $homeTotalDepts) * $circ;
                  ?>
                    <circle cx="60" cy="60" r="42" fill="none"
                            stroke="<?= View::e($meta['color']) ?>"
                            stroke-width="15"
                            stroke-dasharray="<?= round($len, 2) ?> <?= round($circ, 2) ?>"
                            stroke-dashoffset="-<?= round($offset, 2) ?>"
                            transform="rotate(-90 60 60)"/>
                    <?php $offset += $len; ?>
                  <?php endforeach; ?>
                  <text x="60" y="57" text-anchor="middle" font-size="22" font-weight="800" fill="#102744"><?= count($departments) ?></text>
                  <text x="60" y="73" text-anchor="middle" font-size="9.5" font-weight="700" fill="#3E4856"><?= $isHi ? 'विभाग' : 'DEPTS' ?></text>
                </svg>

                <div class="flex-grow-1 min-w-0 d-grid gap-2 w-100">
                  <?php foreach ($homeClusterCounts as $cg => $cnt):
                    $meta = $homeClusterPalette[$cg] ?? ['color' => '#17365D', 'bg' => '#EAF3FC'];
                    $share = round(($cnt / $homeTotalDepts) * 100);
                  ?>
                    <div>
                      <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="d-inline-flex align-items-center gap-2 fw-semibold" style="color: #252D38;">
                          <span style="width: 10px; height: 10px; border-radius: 3px; background: <?= View::e($meta['color']) ?>; display: inline-block;"></span>
                          <?= View::e($cg) ?>
                        </span>
                        <span class="fw-bold" style="color: #102744;"><?= $cnt ?> (<?= $share ?>%)</span>
                      </div>
                      <div class="pub-bar-track" style="height: 6px;">
                        <div class="pub-bar-fill" style="width: <?= $share ?>%; background: <?= View::e($meta['color']) ?>;"></div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                <span class="text-muted"><?= $isHi ? 'स्रोत: सत्यापित MySQL विभाग डेटा' : 'Source: Published MySQL directory' ?></span>
                <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-departments')) ?>" class="fw-semibold text-decoration-none" style="color: #17365D;">
                  <?= $isHi ? 'सभी देखें' : 'Inspect All' ?> <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Chart B: 73 Courses Category Bar Chart -->
          <div class="col-lg-7">
            <div class="pub-chart-box h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                  <div class="small fw-bold text-uppercase" style="color: #0E7490; letter-spacing: 0.06em;">
                    <?= $isHi ? 'पाठ्यक्रम पोर्टफोलियो वितरण' : 'Academic & Skill Course Catalog' ?>
                  </div>
                  <span class="badge rounded-pill" style="background: #EAF3FC; color: #102744; border: 1px solid #B9D4F1;">
                    <?= count($courses) ?> <?= $isHi ? 'कुल पाठ्यक्रम' : 'Published Courses' ?>
                  </span>
                </div>
                <h3 class="h6 fw-bold mb-3" style="color: #102744; font-family: var(--pub-font-heading);">
                  <?= $isHi ? 'प्रमुख श्रेणियों में प्रमाणित पाठ्यक्रमों की संख्या' : 'Course Distribution Across Leading Specialisations' ?>
                </h3>

                <div class="d-grid gap-2 mb-3">
                  <?php
                  $cIdx = 0;
                  $maxCatCnt = !empty($homeCourseCatTop) ? max($homeCourseCatTop) : 1;
                  foreach ($homeCourseCatTop as $catLabel => $catCnt):
                    $barCol = $homeCoursePalette[$cIdx % count($homeCoursePalette)];
                    $cIdx++;
                    $relWidth = round(($catCnt / $maxCatCnt) * 100, 1);
                  ?>
                    <div>
                      <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="fw-semibold text-truncate pe-2" style="color: #252D38;"><?= View::e($catLabel) ?></span>
                        <span class="fw-bold flex-shrink-0" style="color: #102744;"><?= $catCnt ?> <?= $isHi ? 'कोर्स' : 'courses' ?></span>
                      </div>
                      <div class="pub-bar-track">
                        <div class="pub-bar-fill" style="width: <?= $relWidth ?>%; background: linear-gradient(90deg, <?= $barCol ?>, <?= $barCol ?>cc);"></div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <?php if (!empty($ngoProjects)): ?>
                <div class="pt-3 border-top">
                  <div class="small fw-bold mb-2" style="color: #16794C;">
                    <i class="bi bi-people-fill me-1" aria-hidden="true"></i><?= $isHi ? 'सक्रिय एनजीओ परियोजनाओं की लाभार्थी प्रगति' : 'Active Field Project Reach vs Target' ?>
                  </div>
                  <div class="row g-2">
                    <?php foreach (array_slice($ngoProjects, 0, 3) as $np):
                      $reach = (int) ($np['beneficiaries_reached'] ?? 0);
                      $tgt = max(1, (int) ($np['beneficiaries_target'] ?? 1));
                      $rpct = min(100, round(($reach / $tgt) * 100));
                    ?>
                      <div class="col-md-4">
                        <div class="p-2 rounded border" style="background: #F8FAFD; border-color: #D8E4F2 !important;">
                          <div class="small fw-semibold text-truncate mb-1" style="color: #102744; font-size: 0.75rem;" title="<?= View::e(Translator::bi($np['title_en'], $np['title_hi'])) ?>">
                            <?= View::e(Translator::bi($np['title_en'], $np['title_hi'])) ?>
                          </div>
                          <div class="d-flex justify-content-between mb-1" style="font-size: 0.72rem;">
                            <span class="fw-bold" style="color: #16794C;"><?= $reach ?> / <?= $tgt ?></span>
                            <span class="text-muted"><?= $rpct ?>%</span>
                          </div>
                          <div class="pub-bar-track" style="height: 5px;">
                            <div class="pub-bar-fill" style="width: <?= $rpct ?>%; background: #16794C;"></div>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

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
            <div class="flex-shrink-0">
              <?php View::partial('public/_svg_icon', ['name' => $val['svg'], 'tone' => $val['tone']]); ?>
            </div>
            <div>
              <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy); font-family: var(--pub-font-heading);"><?= View::e($val['title']) ?></h3>
              <p class="small text-muted mb-0"><?= View::e($val['desc']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Institutional Execution Workflow Diagram -->
    <div class="mt-4 pt-4 border-top">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <span class="pub-kicker mb-0"><?= $isHi ? 'कार्यप्रणाली मॉडल' : 'Operational Model' ?></span>
          <h3 class="pub-h3 mb-0"><?= $isHi ? 'योजना से सामुदायिक प्रभाव तक 4-चरणीय प्रक्रिया' : '4-Stage Community Delivery Framework' ?></h3>
        </div>
      </div>
      <!-- Desktop Horizontal Flow SVG Connector -->
      <div class="d-none d-lg-block mb-1" aria-hidden="true">
        <svg viewBox="0 0 1000 32" width="100%" height="32">
          <defs>
            <marker id="homeFlowArr" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto">
              <path d="M 0 1 L 10 5 L 0 9 z" fill="#245A91"/>
            </marker>
          </defs>
          <circle cx="125" cy="16" r="7" fill="#245A91"/>
          <line x1="138" y1="16" x2="358" y2="16" stroke="#245A91" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="375" cy="16" r="7" fill="#0E7490"/>
          <line x1="388" y1="16" x2="608" y2="16" stroke="#0E7490" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="625" cy="16" r="7" fill="#16794C"/>
          <line x1="638" y1="16" x2="858" y2="16" stroke="#16794C" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="875" cy="16" r="7" fill="#5B4B9E"/>
        </svg>
      </div>
      <div class="row g-3 align-items-stretch mb-4">
        <?php
        $workflowSteps = [
            ['step' => '01', 'color' => '#245A91', 'title' => $isHi ? 'सामुदायिक आकलन' : 'Needs Assessment', 'desc' => $isHi ? 'क्षेत्रीय शैक्षणिक एवं सामाजिक प्राथमिकताओं की पहचान।' : 'Identify district-level learning, skill, and community needs.'],
            ['step' => '02', 'color' => '#0E7490', 'title' => $isHi ? 'पाठ्यक्रम व शोध डिज़ाइन' : 'Program & Research Design', 'desc' => $isHi ? 'विभागीय पाठ्यक्रम व अध्याय 54 शोध रूपरेखा तैयार करना।' : 'Structure certified skill courses and Chapter 54 research studies.'],
            ['step' => '03', 'color' => '#16794C', 'title' => $isHi ? 'जमीनी क्रियान्वयन' : 'Grassroots Delivery', 'desc' => $isHi ? 'प्रशिक्षक, स्वयंसेवक एवं क्षेत्रीय केंद्रों के माध्यम से संचालन।' : 'Deploy faculty trainings, rural workshops, and NGO field drives.'],
            ['step' => '04', 'color' => '#5B4B9E', 'title' => $isHi ? 'सत्यापन व पारदर्शिता' : 'Verified Registry', 'desc' => $isHi ? 'सार्वजनिक क्यूआर प्रमाणपत्र और पारदर्शी न्यास अभिलेख।' : 'Publish QR-verifiable certificates, receipts, and governance records.'],
        ];
        foreach ($workflowSteps as $ws): ?>
          <div class="col-sm-6 col-lg-3">
            <div class="pub-process-card" style="border-top-color: <?= $ws['color'] ?>;">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="pub-step-pill" style="background: <?= $ws['color'] ?>;"><?= $ws['step'] ?></span>
                <h4 class="h6 fw-bold mb-0" style="color: var(--pub-navy); font-family: var(--pub-font-heading);"><?= View::e($ws['title']) ?></h4>
              </div>
              <p class="small text-muted mb-0"><?= View::e($ws['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 5-Pillar Institutional Architecture Diagram -->
      <?php if (!empty($institutions)): ?>
        <div class="p-3 p-md-4 rounded border" style="background: #F8FAFD; border-color: #D8E4F2 !important;">
          <div class="text-center mb-3">
            <div class="pub-ecosystem-hub mx-auto">
              <i class="bi bi-diagram-3-fill me-2" style="color: #5EA2E3;" aria-hidden="true"></i>
              <span><?= $isHi ? 'युवा शक्ति मुख्य न्यास • ' . count($institutions) . ' स्तंभ (' . $homeTotalWings . ' इकाइयाँ)' : 'Yuva Shakti Trust Architecture • ' . count($institutions) . ' Pillars (' . $homeTotalWings . ' Wings)' ?></span>
            </div>
          </div>
          <div class="row g-2 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($institutions as $inst):
              $pKey = (string) ($inst['pillar'] ?? '');
              $st = $homePillarStyles[$pKey] ?? ['color' => '#17365D', 'bg' => '#EAF3FC', 'icon' => 'bi-building'];
              $wCnt = count($institutionItems[$pKey] ?? []);
            ?>
              <div class="col">
                <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#' . $pKey)) ?>"
                   class="pub-ecosystem-pillar d-flex flex-column justify-content-between p-3 h-100 text-decoration-none"
                   style="border-top: 3px solid <?= View::e($st['color']) ?>;">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 30px; height: 30px; background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>;">
                      <i class="bi <?= View::e($st['icon']) ?>" aria-hidden="true"></i>
                    </span>
                    <span class="badge rounded-pill" style="background: <?= View::e($st['bg']) ?>; color: <?= View::e($st['color']) ?>; font-size: 0.7rem;">
                      <?= $wCnt ?> <?= $isHi ? 'इकाइयाँ' : 'wings' ?>
                    </span>
                  </div>
                  <div class="small fw-bold" style="color: #102744; line-height: 1.3;"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'] ?? null)) ?></div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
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
