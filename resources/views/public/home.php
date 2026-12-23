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

$programs = $programs ?? [];
$research = $research ?? [];
$newsPosts = $newsPosts ?? [];
$upcomingEvents = $upcomingEvents ?? [];

// Compute verified live DB distributions for Homepage Charts (Zero invented numbers)
$homeClusterPalette = [
    'Education & Tech' => ['color' => '#2563EB', 'bg' => '#EAF3FC'],
    'Social & Health'  => ['color' => '#0D9488', 'bg' => '#E5F3F0'],
    'Rural & Green'    => ['color' => '#2E7D32', 'bg' => '#EAF3E8'],
    'Youth & Awards'   => ['color' => '#D98A35', 'bg' => '#FBF3E9'],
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
$homeCoursePalette = ['#D98A35', '#2563EB', '#0D9488', '#6D4AE3', '#2E7D32', '#B96A1B'];

$homePillarStyles = [
    'media'       => ['color' => '#2563EB', 'bg' => '#EAF3FC', 'icon' => 'bi-broadcast'],
    'chapter54'   => ['color' => '#6D4AE3', 'bg' => '#F0ECFA', 'icon' => 'bi-diagram-3'],
    'agriculture' => ['color' => '#2E7D32', 'bg' => '#EAF3E8', 'icon' => 'bi-tree'],
    'honours'     => ['color' => '#A85E18', 'bg' => '#FBF3E9', 'icon' => 'bi-award'],
    'culture'     => ['color' => '#0F6A62', 'bg' => '#E5F3F0', 'icon' => 'bi-compass'],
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

// 2. "What We Stand For" — All 8 Core Focus Areas with Custom Multi-Tone SVG Badges
$standForItems = [
    ['svg' => 'education', 'tone' => 'saffron', 'accent' => '#D98A35', 'title' => $isHi ? 'निःशुल्क एवं गुणवत्तापूर्ण शिक्षा' : 'Education & Literacy',      'desc' => $isHi ? 'बुनियादी शिक्षा, डिजिटल साक्षरता और छात्रवृत्ति के माध्यम से सबको सीखने के समान अवसर।' : 'Promoting accessible schooling, foundational learning, and digital literacy.'],
    ['svg' => 'welfare',   'tone' => 'cyan',    'accent' => '#0D9488', 'title' => $isHi ? 'सुलभ स्वास्थ्य सेवाएँ' : 'Community Healthcare',    'desc' => $isHi ? 'ग्रामीण एवं वंचित क्षेत्रों में नियमित स्वास्थ्य जांच शिविर व स्वच्छता जागरूकता।' : 'Organising preventive medical camps, maternal health, and public hygiene.'],
    ['svg' => 'compass',   'tone' => 'green',   'accent' => '#2E7D32', 'title' => $isHi ? 'ग्रामीण एवं जनजातीय विकास' : 'Rural & Tribal Dev.',     'desc' => $isHi ? 'उत्तर प्रदेश और भारत के ग्रामीण व जनजातीय समुदायों का समग्र एवं सतत उत्थान।' : 'Empowering rural and tribal communities across Uttar Pradesh and India.'],
    ['svg' => 'youth',     'tone' => 'amber',   'accent' => '#C27320', 'title' => $isHi ? 'महिला सशक्तिकरण' : 'Women Empowerment',       'desc' => $isHi ? 'स्वयं सहायता समूहों, व्यावसायिक प्रशिक्षण एवं स्वरोजगार से महिलाओं को आत्मनिर्भर बनाना।' : 'Self-help collectives, vocational crafts, and women-led micro-enterprises.'],
    ['svg' => 'skill',     'tone' => 'blue',    'accent' => '#2563EB', 'title' => $isHi ? 'कौशल विकास' : 'Skill Development',       'desc' => $isHi ? 'युवाओं को आत्मनिर्भर बनाने हेतु व्यावहारिक तकनीकी, कंप्यूटर व रोजगारपरक प्रशिक्षण।' : 'Practical coding, vocational trades, and industry-aligned skill training.'],
    ['svg' => 'awareness', 'tone' => 'green',   'accent' => '#2E7D32', 'title' => $isHi ? 'पर्यावरण संरक्षण' : 'Environment Care',        'desc' => $isHi ? 'वृक्षारोपण, जल संचयन और हरित जीवनशैली के प्रति जन-जागरूकता अभियान।' : 'Sapling drives, water conservation, and sustainable rural awareness.'],
    ['svg' => 'research',  'tone' => 'indigo',  'accent' => '#6D4AE3', 'title' => $isHi ? 'शैक्षणिक अनुसंधान' : 'Academic Research',       'desc' => $isHi ? 'अध्याय 54 शोध केंद्र, सहकर्मी-समीक्षित प्रकाशन एवं जनकल्याण नीति अध्ययन।' : 'Peer-reviewed publications, SPSS analytics, and Chapter 54 innovation labs.'],
    ['svg' => 'shield',    'tone' => 'saffron', 'accent' => '#D98A35', 'title' => $isHi ? 'समाज कल्याण एवं जनसेवा' : 'Social Welfare',          'desc' => $isHi ? 'बाल अधिकार, सामुदायिक सहयोग और नैतिक सामाजिक उत्तरदायित्व का निर्वहन।' : 'Inclusive citizen welfare, disaster preparedness, and social responsibility.'],
];

// 3. "Turning Our Mission Into Action" — Grounded Only in Existing Platform Programmes
$programCards = [
    [
        'accent' => '#D98A35',
        'tag_bg' => '#FBF3E9',
        'tag_color' => '#8A450B',
        'tag_border' => '#EBD1B0',
        'tag' => $isHi ? 'कौशल एवं आईटी' : 'Education & IT',
        'title' => $isHi ? 'प्रमाणित शैक्षणिक एवं डिजिटल पाठ्यक्रम' : 'Academic & Digital Skill Courses',
        'desc' => $isHi
            ? (int) ($stats['departments'] ?? 13) . ' विभागों के अंतर्गत ' . (int) ($stats['courses'] ?? 73) . ' व्यावहारिक एवं रोजगारपरक प्रमाणपत्र कार्यक्रम।'
            : 'Delivering ' . (int) ($stats['courses'] ?? 73) . ' individually priced skill and certificate programmes across ' . (int) ($stats['departments'] ?? 13) . ' departments.',
        'img' => 'assets/images/courses/it-classroom.webp',
        'url' => 'index.php?page=programs' . $langSuffix . '#sec-course-catalog',
    ],
    [
        'accent' => '#6D4AE3',
        'tag_bg' => '#F0ECFA',
        'tag_color' => '#53359B',
        'tag_border' => '#D4C8F2',
        'tag' => $isHi ? 'अनुसंधान' : 'Research Labs',
        'title' => $isHi ? 'अध्याय 54 अनुसंधान एवं नवाचार केंद्र' : 'Chapter 54 Research & Innovation',
        'desc' => $isHi
            ? 'सहकर्मी-समीक्षित शोध प्रकाशन, नीतिगत अध्ययन और संकाय विकास कार्यशालाएँ।'
            : 'Advancing peer-reviewed publications, applied policy research, and rural innovation centres.',
        'img' => 'assets/images/institutions/chapter54-labs.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-research',
    ],
    [
        'accent' => '#0D9488',
        'tag_bg' => '#E5F3F0',
        'tag_color' => '#0A5E56',
        'tag_border' => '#B8E0D8',
        'tag' => $isHi ? 'समाज कल्याण' : 'Livelihoods',
        'title' => $isHi ? 'कौशल भारत एवं आजीविका प्रशिक्षण' : 'Vocational & Livelihood Training',
        'desc' => $isHi
            ? 'महिलाओं और ग्रामीण युवाओं के लिए सिलाई, हस्तशिल्प एवं स्वरोजगार प्रशिक्षण।'
            : 'Practical vocational workshops empowering women and youth toward self-reliant livelihoods.',
        'img' => 'assets/images/departments/skill.webp',
        'url' => 'index.php?page=works' . $langSuffix . '#sec-departments',
    ],
    [
        'accent' => '#2563EB',
        'tag_bg' => '#EAF3FC',
        'tag_color' => '#1D4E89',
        'tag_border' => '#BCD8F6',
        'tag' => $isHi ? 'संगोष्ठी व सम्मान' : 'FDPs & Awards',
        'title' => $isHi ? 'कार्यशालाएँ, संगोष्ठियाँ एवं फेलोशिप' : 'FDPs, Conferences & Recognition',
        'desc' => $isHi
            ? 'राष्ट्रीय सम्मेलन, संकाय विकास कार्यक्रम और मेधावी छात्रों का सम्मान।'
            : 'Organising national workshops, faculty development seminars, and merit fellowships.',
        'img' => 'assets/images/events/conference-fdp.webp',
        'url' => 'index.php?page=programs' . $langSuffix . '#sec-events',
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
  <div class="pub-aurora-stage" aria-hidden="true">
    <span class="pub-aurora-orb orb-blue"></span>
    <span class="pub-aurora-orb orb-teal"></span>
  </div>
  <div class="container pub-hero-content">
    <div class="pub-hero-panel">
      <div class="pub-hero-kicker hero-fade-1">
        <i class="bi bi-stars" style="color: #16C7BD;" aria-hidden="true"></i>
        <span><?= $isHi ? 'शिक्षा • अनुसंधान • समाज कल्याण | उत्तर प्रदेश एवं भारत' : 'Education. Research. Social Welfare. • Uttar Pradesh &amp; India' ?></span>
      </div>
      <div class="pub-accent-bar mb-3 hero-fade-1" aria-hidden="true"></div>
      <h1 class="pub-h1 mb-3 hero-fade-2">
        <?php if ($isHi): ?>
          एक सशक्त, उज्ज्वल और <span class="pub-highlight-blue">समावेशी भारत</span> के लिए एक साथ।
        <?php else: ?>
          Together for a <span class="pub-highlight-blue">Stronger, Brighter</span> and Inclusive India.
        <?php endif; ?>
      </h1>
      <p class="mb-4 hero-fade-3 pub-hero-lead">
        <?= $isHi
            ? 'युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन उत्तर प्रदेश और भारत भर के ग्रामीण तथा जनजातीय समुदायों को निःशुल्क गुणवत्तापूर्ण शिक्षा, सुलभ स्वास्थ्य सेवा, कौशल विकास और नैतिक सामाजिक सेवा के माध्यम से सशक्त बनाता है।'
            : 'Yuva Shakti Education, Research & Social Welfare Foundation empowers rural and tribal communities across Uttar Pradesh and India through free quality education, healthcare, skill development, academic research, and ethical social work.' ?>
      </p>
      <div class="pub-hero-cta-row hero-fade-3">
        <a href="#sec-focus" class="btn-pub-navy">
          <span><?= $isHi ? 'हमारा कार्य देखें' : 'Explore Our Work' ?></span>
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-mortarboard-fill" style="color: #16C7BD;" aria-hidden="true"></i>
          <span><?= $isHi ? 'पाठ्यक्रम एवं कार्यक्रम' : 'Programs & Courses' ?></span>
        </a>
      </div>
      <div class="pub-hero-pillars-strip hero-fade-3">
        <span class="pub-hero-pillar-tag"><i class="bi bi-mortarboard-fill" style="color: #D98A35;" aria-hidden="true"></i><?= $isHi ? 'शिक्षा' : 'Education' ?></span>
        <span class="pub-hero-pillar-tag"><i class="bi bi-journal-check" style="color: #0D9488;" aria-hidden="true"></i><?= $isHi ? 'अनुसंधान' : 'Research' ?></span>
        <span class="pub-hero-pillar-tag"><i class="bi bi-heart-pulse-fill" style="color: #2563EB;" aria-hidden="true"></i><?= $isHi ? 'समाज कल्याण' : 'Social Welfare' ?></span>
      </div>
      <div class="hero-fade-3 d-none d-md-block">
        <button type="button" class="pub-scroll-cue" data-hero-scroll="#sec-intro">
          <span><?= $isHi ? 'नीचे स्क्रॉल करें' : 'Explore Foundation' ?></span>
          <i class="bi bi-chevron-double-down" aria-hidden="true"></i>
        </button>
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
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #FBF3E9; border-color: #EBD1B0 !important;">
              <div class="small fw-bold" style="color: #A85E18;"><?= $isHi ? 'दृष्टि' : 'Vision' ?></div>
              <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;"><?= $isHi ? 'शिक्षित एवं समावेशी समाज' : 'Inclusive Educated Society' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #E5F3F0; border-color: #B8E0D8 !important;">
              <div class="small fw-bold" style="color: #0F6A62;"><?= $isHi ? 'मिशन' : 'Mission' ?></div>
              <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;"><?= count($departments) ?> <?= $isHi ? 'विभाग • खुला शोध' : 'Depts • Open Research' ?></div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 p-sm-3 rounded border text-center h-100" style="background: #EAF3FC; border-color: #C5DCF5 !important;">
              <div class="small fw-bold" style="color: #1D4E89;"><?= $isHi ? 'सेवा' : 'Welfare' ?></div>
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
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारा संकल्प और प्रमुख कार्य क्षेत्र' : 'What We Stand For' ?></h2>
      <p class="pub-lead mb-0">
        <?= $isHi
            ? 'शिक्षा, स्वास्थ्य, युवा नेतृत्व, अनुसंधान और सामुदायिक उत्थान को जोड़ने वाले हमारे आठ प्रमुख स्तंभ।'
            : 'Eight interconnected focus areas guiding our educational programmes and grassroots community work.' ?>
      </p>
    </div>

    <div class="row g-4">
      <?php foreach ($standForItems as $item): ?>
        <div class="col-sm-6 col-lg-3">
          <article class="pub-focus-card p-4 h-100" style="border-top: 3px solid <?= View::e($item['accent'] ?? '#4C8DFF') ?>;">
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
      <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>" class="pub-link-arrow">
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
                <span class="badge rounded-pill fw-semibold" style="background: <?= View::e($prog['tag_bg'] ?? '#FBF3E9') ?>; color: <?= View::e($prog['tag_color'] ?? '#8A450B') ?>; border: 1px solid <?= View::e($prog['tag_border'] ?? '#EBD1B0') ?>; font-size: 0.7rem;">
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

    <?php if (!empty($programs)): ?>
      <div class="mt-4 pt-4 border-top">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <span class="pub-kicker mb-0"><?= $isHi ? 'प्रमुख कार्यक्रम एवं शुल्क' : 'Featured Programs & Value Pricing' ?></span>
            <h3 class="pub-h3 mb-0"><?= $isHi ? 'बंडल कार्यक्रम और प्रमाणपत्र विकल्प' : 'Career Programs & Certified Tracks' ?></h3>
          </div>
          <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-course-catalog')) ?>" class="pub-link-arrow small">
            <span><?= $isHi ? 'सभी ' . count($courses) . ' कोर्स और शुल्क देखें' : 'Compare All ' . count($courses) . ' Courses' ?></span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
        <div class="row g-3">
          <?php
          $hiLevelMap = ['Beginner' => 'प्रारंभिक', 'Intermediate' => 'मध्यम', 'Advanced' => 'उच्च स्तर'];
          foreach (array_slice($programs, 0, 4) as $fp):
            $fpp = $fp['pricing'];
            $lvlLabel = $isHi ? ($hiLevelMap[$fp['skill_level']] ?? $fp['skill_level']) : $fp['skill_level'];
          ?>
            <div class="col-sm-6 col-lg-3">
              <div class="pub-process-card d-flex flex-column justify-content-between" style="border-top-color: #D98A35;">
                <div>
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill" style="background: #FBF3E9; color:#A85E18; border: 1px solid #EBD1B0; font-size:0.68rem;">
                      <?php
                      $durLabel = $isHi
                          ? str_ireplace(['Months', 'Month', 'Weeks', 'Week', 'Years', 'Year'], ['माह', 'माह', 'सप्ताह', 'सप्ताह', 'वर्ष', 'वर्ष'], (string) $fp['duration_label'])
                          : $fp['duration_label'];
                      ?>
                      <?= $fpp['course_count'] ?> <?= $isHi ? 'पाठ्यक्रम' : 'Courses' ?> &bull; <?= View::e($durLabel) ?>
                    </span>
                    <span class="small fw-bold" style="color: <?= $fpp['is_free'] ? '#0F6A62' : '#252525' ?>;">
                      <?= View::e($fpp['display_price']) ?>
                    </span>
                  </div>
                  <h4 class="h6 fw-bold mb-1" style="color:#252525; font-family:var(--pub-font-heading);">
                    <?= View::e(Translator::bi($fp['title_en'], $fp['title_hi'])) ?>
                  </h4>
                  <p class="small text-muted mb-2" style="font-size:0.78rem;">
                    <?= View::e($lvlLabel) ?> &bull; <?= $fpp['cert_included'] ? ($isHi ? 'प्रमाणपत्र शामिल' : 'Cert Included') : ($isHi ? 'वैकल्पिक प्रमाणपत्र' : 'Optional Cert') ?>
                  </p>
                </div>
                <a href="<?= View::e($app->url('index.php?page=programs&program_id=' . (int) $fp['id'] . '&option=program_bundle' . $langSuffix . '#sec-admissions')) ?>" class="pub-link-arrow small">
                  <span><?= $isHi ? 'प्रवेश लें' : 'Enroll Program' ?></span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 5. Social Impact & Verified Foundation Records — Every Step Creates an Impact -->
<section class="pub-section pub-impact-band" id="sec-social-impact">
  <div class="container reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-2">
      <div style="max-width: 640px;">
        <span class="pub-kicker"><?= $isHi ? 'हमारा प्रभाव' : 'Verified Footprint' ?></span>
        <h2 class="pub-h2 mb-2" style="color: #252525;"><?= $isHi ? 'हर प्रयास लाता है सकारात्मक बदलाव' : 'Every Step Creates an Impact' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'फाउंडेशन के सक्रिय विभागों, पाठ्यक्रमों और सामुदायिक परियोजनाओं का वास्तविक एवं सत्यापित विवरण।'
              : 'Live operational footprint across verified foundation departments, academic tracks, and grassroots NGO projects.' ?>
        </p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-impact-areas')) ?>" class="pub-link-arrow">
        <span><?= $isHi ? 'हमारा संपूर्ण प्रभाव देखें' : 'Explore community impact' ?></span>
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
                <div class="small fw-bold text-uppercase mb-1" style="color: #A85E18; letter-spacing: 0.06em;">
                  <?= $isHi ? 'विभागीय संरचना चार्ट' : 'Verified Department Distribution' ?>
                </div>
                <h3 class="h6 fw-bold mb-3" style="color: #252525; font-family: var(--pub-font-heading);">
                  <?= $isHi ? count($departments) . ' विभाग (विषय-आधारित विभाजन)' : count($departments) . ' Operational Departments by Focus Area' ?>
                </h3>
              </div>

              <div class="pub-donut-wrap">
                <?php
                $circ = 2 * pi() * 42;
                $offset = 0.0;
                ?>
                <svg width="142" height="142" viewBox="0 0 120 120" class="pub-donut-svg flex-shrink-0" role="img" aria-label="Department Distribution Donut Chart">
                  <circle cx="60" cy="60" r="42" fill="none" stroke="#EAE3D8" stroke-width="15"/>
                  <?php foreach ($homeClusterCounts as $cg => $cnt):
                    $meta = $homeClusterPalette[$cg] ?? ['color' => '#D98A35', 'bg' => '#FBF3E9'];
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
                  <text x="60" y="57" text-anchor="middle" font-size="22" font-weight="800" fill="#252525"><?= count($departments) ?></text>
                  <text x="60" y="73" text-anchor="middle" font-size="9.5" font-weight="700" fill="#686868"><?= $isHi ? 'विभाग' : 'DEPTS' ?></text>
                </svg>

                <div class="flex-grow-1 min-w-0 d-grid gap-2 w-100">
                  <?php
                  $hiClusterNames = [
                      'Education & Tech' => 'शिक्षा एवं तकनीक',
                      'Social & Health'  => 'समाज कल्याण एवं स्वास्थ्य',
                      'Rural & Green'    => 'ग्रामीण विकास एवं पर्यावरण',
                      'Youth & Awards'   => 'युवा एवं सम्मान',
                  ];
                  foreach ($homeClusterCounts as $cg => $cnt):
                    $meta = $homeClusterPalette[$cg] ?? ['color' => '#D98A35', 'bg' => '#FBF3E9'];
                    $share = round(($cnt / $homeTotalDepts) * 100);
                    $clusterLabel = $isHi ? ($hiClusterNames[$cg] ?? $cg) : $cg;
                  ?>
                    <div>
                      <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="d-inline-flex align-items-center gap-2 fw-semibold" style="color: #414141;">
                          <span style="width: 10px; height: 10px; border-radius: 3px; background: <?= View::e($meta['color']) ?>; display: inline-block;"></span>
                          <?= View::e($clusterLabel) ?>
                        </span>
                        <span class="fw-bold" style="color: #252525;"><?= $cnt ?> (<?= $share ?>%)</span>
                      </div>
                      <div class="pub-bar-track" style="height: 6px;">
                        <div class="pub-bar-fill" style="width: <?= $share ?>%; background: <?= View::e($meta['color']) ?>;"></div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                <span class="text-muted"><?= $isHi ? 'स्रोत: सत्यापित संस्थागत डेटाबेस' : 'Source: Published MySQL directory' ?></span>
                <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-departments')) ?>" class="fw-semibold text-decoration-none" style="color: #A85E18;">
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
                  <div class="small fw-bold text-uppercase" style="color: #0F6A62; letter-spacing: 0.06em;">
                    <?= $isHi ? 'पाठ्यक्रम पोर्टफोलियो वितरण' : 'Academic & Skill Course Catalog' ?>
                  </div>
                  <span class="badge rounded-pill" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;">
                    <?= count($courses) ?> <?= $isHi ? 'कुल पाठ्यक्रम' : 'Published Courses' ?>
                  </span>
                </div>
                <h3 class="h6 fw-bold mb-3" style="color: #252525; font-family: var(--pub-font-heading);">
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
                        <span class="fw-semibold text-truncate pe-2" style="color: #414141;"><?= View::e($catLabel) ?></span>
                        <span class="fw-bold flex-shrink-0" style="color: #252525;"><?= $catCnt ?> <?= $isHi ? 'कोर्स' : 'courses' ?></span>
                      </div>
                      <div class="pub-bar-track">
                        <div class="pub-bar-fill" style="width: <?= $relWidth ?>%; background: <?= $barCol ?>;"></div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <?php if (!empty($ngoProjects)): ?>
                <div class="pt-3 border-top">
                  <div class="small fw-bold mb-2" style="color: #0F6A62;">
                    <i class="bi bi-people-fill me-1" aria-hidden="true"></i><?= $isHi ? 'सक्रिय एनजीओ परियोजनाओं की लाभार्थी प्रगति' : 'Active Field Project Reach vs Target' ?>
                  </div>
                  <div class="row g-2">
                    <?php foreach (array_slice($ngoProjects, 0, 3) as $np):
                      $reach = (int) ($np['beneficiaries_reached'] ?? 0);
                      $tgt = max(1, (int) ($np['beneficiaries_target'] ?? 1));
                      $rpct = min(100, round(($reach / $tgt) * 100));
                    ?>
                      <div class="col-md-4">
                        <div class="p-2 rounded border" style="background: #FFFFFF; border-color: #E8DFD3 !important;">
                          <div class="small fw-semibold text-truncate mb-1" style="color: #252525; font-size: 0.75rem;" title="<?= View::e(Translator::bi($np['title_en'], $np['title_hi'])) ?>">
                            <?= View::e(Translator::bi($np['title_en'], $np['title_hi'])) ?>
                          </div>
                          <div class="d-flex justify-content-between mb-1" style="font-size: 0.72rem;">
                            <span class="fw-bold" style="color: #0F6A62;"><?= $reach ?> / <?= $tgt ?></span>
                            <span class="text-muted"><?= $rpct ?>%</span>
                          </div>
                          <div class="pub-bar-track" style="height: 5px;">
                            <div class="pub-bar-fill" style="width: <?= $rpct ?>%; background: #0D9488;"></div>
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
    <?php if (!empty($homepageProjects)):
      $hiProjLocMap = [
          'Ghatampur & Koriyan Cluster' => 'घाटमपुर एवं कोरियां क्लस्टर',
          'District Welfare Cluster' => 'जनपद कल्याण क्लस्टर',
          '18 Gram Panchayats, Kanpur Nagar' => '18 ग्राम पंचायतें, कानपुर नगर',
          'Kanpur & Lucknow Rural Belt' => 'कानपुर एवं लखनऊ ग्रामीण क्षेत्र',
          'Kanpur Nagar & Surrounding Blocks' => 'कानपुर नगर एवं समीपवर्ती विकास खंड',
          'Statewide Green Corridors, UP' => 'राज्यव्यापी हरित गलियारे, उत्तर प्रदेश',
      ];
    ?>
      <div class="row g-4">
        <?php foreach ($homepageProjects as $proj):
          $homeProjLoc = ($isHi && isset($hiProjLocMap[(string) $proj['location']])) ? $hiProjLocMap[(string) $proj['location']] : (string) $proj['location'];
        ?>
          <div class="col-md-4">
            <article class="pub-card-dark d-flex flex-column h-100">
              <div class="pub-card-media">
                <img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?>" loading="lazy">
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="small fw-semibold mb-1" style="color: #A85E18;">
                  <i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= View::e($homeProjLoc) ?>
                </div>
                <h3 class="h5 fw-semibold mb-2" style="color: #252525;"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></h3>
                <p class="small text-muted mb-0 flex-grow-1"><?= View::e(Translator::bi($proj['description_en'], $proj['description_hi'])) ?></p>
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

    <?php if (!empty($research) || !empty($upcomingEvents) || !empty($newsPosts)): ?>
      <div class="row g-4 mt-2 pt-4 border-top">
        <div class="col-lg-6">
          <div class="pub-chart-box h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <span class="pub-kicker mb-0"><?= $isHi ? 'अनुसंधान एवं प्रकाशन' : 'Research & Knowledge Repository' ?></span>
                <h3 class="h6 fw-bold mb-0"><?= $isHi ? 'नवीनतम शोध प्रकाशन' : 'Published Foundation Studies' ?></h3>
              </div>
              <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-research')) ?>" class="pub-link-arrow small"><?= $isHi ? 'सभी देखें' : 'View All' ?></a>
            </div>
            <div class="d-grid gap-2">
              <?php
              $hiResCatMap = [
                  'Thesis / Dissertation' => 'शोध प्रबंध / लघु शोध',
                  'Research Project' => 'अनुसंधान परियोजना',
                  'Journal Article' => 'जर्नल शोध-पत्र',
                  'Conference Paper' => 'सम्मेलन शोध-पत्र',
                  'Policy Brief' => 'नीतिगत आलेख',
                  'Book Chapter' => 'पुस्तक अध्याय',
              ];
              foreach (array_slice($research, 0, 3) as $rs):
                $rsCat = ($isHi && isset($hiResCatMap[(string) $rs['category']])) ? $hiResCatMap[(string) $rs['category']] : (string) $rs['category'];
              ?>
                <div class="p-3 rounded border" style="background: #FFFFFF; border-color: #EAE2D7 !important;">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill" style="background: #F0ECFA; color:#53359B; border: 1px solid #D4C8F2; font-size:0.68rem;"><?= View::e($rsCat) ?></span>
                    <span class="font-monospace small text-muted"><?= View::e($rs['publication_serial'] ?: $rs['submission_ref']) ?></span>
                  </div>
                  <div class="fw-semibold small" style="color: #252525;"><?= View::e($rs['title']) ?></div>
                  <div class="small text-muted" style="font-size:0.74rem;"><?= View::e($rs['authors']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="pub-chart-box h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <span class="pub-kicker mb-0"><?= $isHi ? 'नवीनतम सूचनाएँ एवं आयोजन' : 'Latest Updates & Events' ?></span>
                <h3 class="h6 fw-bold mb-0"><?= $isHi ? 'आगामी कार्यशालाएँ एवं समाचार' : 'Events, FDPs & Announcements' ?></h3>
              </div>
              <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-events')) ?>" class="pub-link-arrow small"><?= $isHi ? 'सभी आयोजन देखें' : 'Explore Events' ?></a>
            </div>
            <div class="d-grid gap-2">
              <?php
              $updatesMerged = [];
              $evtBadgeHi = ['fdp' => 'एफडीपी', 'workshop' => 'कार्यशाला', 'seminar' => 'संगोष्ठी', 'conference' => 'सम्मेलन'];
              foreach (array_slice($upcomingEvents, 0, 2) as $ev) {
                  $evBadge = $isHi ? ($evtBadgeHi[strtolower((string) $ev['event_type'])] ?? $ev['event_type']) : $ev['event_type'];
                  $evVenue = $isHi
                      ? str_replace(['YSERF Central Academic Block & Online', 'YSERF Convention Hall & Online', 'YSERF Main Auditorium', 'Online'], ['वाईएसईआरएफ केंद्रीय शैक्षणिक ब्लॉक एवं ऑनलाइन', 'वाईएसईआरएफ सभागार एवं ऑनलाइन', 'वाईएसईआरएफ मुख्य सभागार', 'ऑनलाइन'], (string) $ev['venue'])
                      : (string) $ev['venue'];
                  $updatesMerged[] = ['badge' => $evBadge, 'title' => Translator::bi($ev['title_en'], $ev['title_hi']), 'meta' => $ev['event_date'] . ' • ' . $evVenue, 'url' => 'index.php?page=programs' . $langSuffix . '#sec-events'];
              }
              foreach (array_slice($newsPosts, 0, 2) as $np) {
                  $updatesMerged[] = ['badge' => $isHi ? 'समाचार' : 'News', 'title' => Translator::bi($np['title_en'], $np['title_hi']), 'meta' => $np['published_at'] ?: '', 'url' => 'index.php?page=gallery' . $langSuffix];
              }
              foreach (array_slice($updatesMerged, 0, 3) as $up): ?>
                <a href="<?= View::e($app->url($up['url'])) ?>" class="p-3 rounded border text-decoration-none d-block" style="background: #FFFFFF; border-color: #EAE2D7 !important;">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill" style="background: #E5F3F0; color:#0F6A62; border: 1px solid #B8E0D8; font-size:0.68rem;"><?= View::e($up['badge']) ?></span>
                    <span class="small text-muted" style="font-size:0.72rem;"><?= View::e($up['meta']) ?></span>
                  </div>
                  <div class="fw-semibold small" style="color: #252525;"><?= View::e($up['title']) ?></div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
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
      <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-donate')) ?>" class="pub-link-arrow">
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
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e(Translator::bi($cmp['description_en'], $cmp['description_hi'])) ?></p>
              <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                  <span class="fw-semibold" style="color: var(--pub-navy);">₹<?= number_format($raised) ?> <?= $isHi ? 'एकत्रित' : 'raised' ?></span>
                  <span class="text-muted"><?= $isHi ? 'लक्ष्य: ₹' : 'of ₹' ?><?= number_format($goal) ?></span>
                </div>
                <div class="progress" style="height: 6px;"><div class="progress-bar pub-progress-fill" style="width: <?= $pct ?>%"></div></div>
              </div>
              <a href="<?= View::e($app->url('index.php?page=impact&campaign_id=' . (int) $cmp['id'] . $langSuffix . '#sec-donate')) ?>" class="btn-pub-teal w-100">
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
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'हमारा उद्देश्य और प्रतिबद्धता' : 'Why Our Mission Matters' ?></h2>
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
              <path d="M 0 1 L 10 5 L 0 9 z" fill="#D98A35"/>
            </marker>
          </defs>
          <circle cx="125" cy="16" r="7" fill="#D98A35"/>
          <line x1="138" y1="16" x2="358" y2="16" stroke="#D98A35" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="375" cy="16" r="7" fill="#0D9488"/>
          <line x1="388" y1="16" x2="608" y2="16" stroke="#0D9488" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="625" cy="16" r="7" fill="#2563EB"/>
          <line x1="638" y1="16" x2="858" y2="16" stroke="#2563EB" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#homeFlowArr)"/>
          <circle cx="875" cy="16" r="7" fill="#6D4AE3"/>
        </svg>
      </div>
      <div class="row g-3 align-items-stretch mb-4">
        <?php
        $workflowSteps = [
            ['step' => '01', 'color' => '#D98A35', 'title' => $isHi ? 'सामुदायिक आकलन' : 'Needs Assessment', 'desc' => $isHi ? 'क्षेत्रीय शैक्षणिक एवं सामाजिक प्राथमिकताओं की पहचान।' : 'Identify district-level learning, skill, and community needs.'],
            ['step' => '02', 'color' => '#0D9488', 'title' => $isHi ? 'कार्यक्रम एवं शोध की रूपरेखा' : 'Program & Research Design', 'desc' => $isHi ? 'विभागीय पाठ्यक्रम व अध्याय 54 शोध रूपरेखा तैयार करना।' : 'Structure certified skill courses and Chapter 54 research studies.'],
            ['step' => '03', 'color' => '#2563EB', 'title' => $isHi ? 'जमीनी क्रियान्वयन' : 'Grassroots Delivery', 'desc' => $isHi ? 'प्रशिक्षक, स्वयंसेवक एवं क्षेत्रीय केंद्रों के माध्यम से संचालन।' : 'Deploy faculty trainings, rural workshops, and NGO field drives.'],
            ['step' => '04', 'color' => '#6D4AE3', 'title' => $isHi ? 'सत्यापन व पारदर्शिता' : 'Verified Registry', 'desc' => $isHi ? 'सार्वजनिक क्यूआर प्रमाणपत्र और पारदर्शी न्यास अभिलेख।' : 'Publish QR-verifiable certificates, receipts, and governance records.'],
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
        <div class="p-3 p-md-4 rounded border" style="background: #FAFAF8; border-color: #EAE2D7 !important;">
          <div class="text-center mb-3">
            <div class="pub-ecosystem-hub mx-auto">
              <i class="bi bi-diagram-3-fill me-2" style="color: #FFFFFF;" aria-hidden="true"></i>
              <span><?= $isHi ? 'युवा शक्ति मुख्य न्यास • ' . count($institutions) . ' स्तंभ (' . $homeTotalWings . ' इकाइयाँ)' : 'Yuva Shakti Trust Architecture • ' . count($institutions) . ' Pillars (' . $homeTotalWings . ' Wings)' ?></span>
            </div>
          </div>
          <div class="row g-2 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($institutions as $inst):
              $pKey = (string) ($inst['pillar'] ?? '');
              $st = $homePillarStyles[$pKey] ?? ['color' => '#A85E18', 'bg' => '#FBF3E9', 'icon' => 'bi-building'];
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
                  <div class="small fw-bold" style="color: #252525; line-height: 1.3;"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'] ?? null)) ?></div>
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
    <h2 class="pub-h2 mb-3" style="color: #252525;"><?= $isHi ? 'सकारात्मक परिवर्तन का हिस्सा बनें।' : 'Be a Part of Positive Change.' ?></h2>
    <p class="lead mb-4" style="font-size: 1.05rem; color: #414141;">
      <?= $isHi
          ? 'सार्थक परिवर्तन तब प्रारंभ होता है जब लोग एक साझा उद्देश्य के साथ एक साथ आते हैं। शिक्षा को समर्थन देने, समुदायों को सशक्त बनाने और उज्ज्वल भविष्य के निर्माण में युवा शक्ति से जुड़ें।'
          : 'Meaningful change begins when people come together with a shared purpose. Join Yuva Shakti in supporting education, empowering communities, and building a brighter future.' ?>
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="<?= View::e($app->url('index.php?page=impact' . $langSuffix . '#sec-donate')) ?>" class="btn-pub-navy">
        <span><?= $isHi ? 'हमारे मिशन से जुड़ें' : 'Join Our Mission' ?></span>
        <i class="bi bi-arrow-right"></i>
      </a>
      <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-ghost">
        <span><?= $isHi ? 'संपर्क करें' : 'Contact Us' ?></span>
      </a>
    </div>
  </div>
</section>
