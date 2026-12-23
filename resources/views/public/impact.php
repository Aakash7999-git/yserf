<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$langSuffix = $isHi ? '&lang=hi' : '';

$ngoProjects = $ngoProjects ?? [];
$campaigns = $campaigns ?? [];
$recentDonations = $recentDonations ?? [];
$recentDocs = $recentDocs ?? [];
$galleryPosts = $galleryPosts ?? [];
$newsPosts = $newsPosts ?? [];
$stats = $stats ?? [];
$orgSettings = $orgSettings ?? [];
$verifySerial = $verifySerial ?? '';
$verifyResult = $verifyResult ?? null;

$selectedCampaignId = (int) ($_GET['campaign_id'] ?? 0);
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';

// Strictly compute real verified metrics from DB records
$totalReached = 0;
$totalTarget = 0;
$totalProjectBudget = 0.0;
$totalProjectSpent = 0.0;
foreach ($ngoProjects as $np) {
    $totalReached += (int) ($np['beneficiaries_reached'] ?? 0);
    $totalTarget += (int) ($np['beneficiaries_target'] ?? 0);
    $totalProjectBudget += (float) ($np['budget'] ?? 0);
    $totalProjectSpent += (float) ($np['spent'] ?? 0);
}
$overallReachPct = $totalTarget > 0 ? min(100, round(($totalReached / $totalTarget) * 100, 1)) : 0;

$totalCampaignGoal = 0.0;
$totalCampaignRaised = 0.0;
foreach ($campaigns as $cp) {
    $totalCampaignGoal += (float) ($cp['goal_amount'] ?? 0);
    $totalCampaignRaised += (float) ($cp['raised_amount'] ?? 0);
}

// Curated unique impact gallery items combining NGO field projects and gallery posts
$hiLocMap = [
    '18 Gram Panchayats, Kanpur Nagar' => '18 ग्राम पंचायतें, कानपुर नगर',
    'District Welfare Cluster'         => 'जिला जनकल्याण क्षेत्र',
    'Ghatampur & Koriyan Cluster'      => 'घाटमपुर एवं कोरियन क्षेत्र',
];
$impactGalleryItems = [];
$seenImgPaths = [];
foreach ($ngoProjects as $proj) {
    $pImg = (string) ($proj['image_path'] ?: 'assets/images/ngo/community-development.webp');
    if (!in_array($pImg, $seenImgPaths, true)) {
        $seenImgPaths[] = $pImg;
        $locTag = $proj['location'] ?: ($isHi ? 'क्षेत्रीय पहल' : 'Field Initiative');
        if ($isHi && isset($hiLocMap[$locTag])) {
            $locTag = $hiLocMap[$locTag];
        }
        $impactGalleryItems[] = [
            'img' => $pImg,
            'tag' => $locTag,
            'title' => Translator::bi($proj['title_en'], $proj['title_hi']),
            'caption' => Translator::bi((string) ($proj['description_en'] ?? ''), $proj['description_hi'] ?? null),
        ];
    }
}
if (!in_array('assets/images/volunteers/volunteer-hub.webp', $seenImgPaths, true)) {
    $seenImgPaths[] = 'assets/images/volunteers/volunteer-hub.webp';
    $impactGalleryItems[] = [
        'img' => 'assets/images/volunteers/volunteer-hub.webp',
        'tag' => $isHi ? 'स्वयंसेवक प्रभाग' : 'Volunteer Wing',
        'title' => $isHi ? 'स्वयंसेवक एवं सामुदायिक प्रशिक्षण केंद्र' : 'Volunteer Field Mobilization Hub',
        'caption' => $isHi
            ? 'डिजिटल साक्षरता केंद्रों, स्वास्थ्य जांच शिविरों और पर्यावरण संरक्षण पहलों में सक्रिय रूप से सहयोग करते हमारे स्वयंसेवक।'
            : 'Approved volunteers collaborating on literacy hubs, health screening drives, and environmental initiatives.',
    ];
}
foreach ($galleryPosts as $gp) {
    $gImg = (string) ($gp['image_path'] ?? '');
    if ($gImg !== '' && !in_array($gImg, $seenImgPaths, true) && count($impactGalleryItems) < 6) {
        $seenImgPaths[] = $gImg;
        $impactGalleryItems[] = [
            'img' => $gImg,
            'tag' => $isHi ? 'गतिविधि झलक' : 'Impact Archive',
            'title' => Translator::bi($gp['title_en'], $gp['title_hi']),
            'caption' => (string) Translator::bi($gp['summary_en'], $gp['summary_hi']),
        ];
    }
}
?>

<!-- 1. Cinematic Dark Parallax Impact Hero Section -->
<section class="pub-impact-hero" id="sec-impact-hero">
  <div class="pub-impact-parallax-bg" id="impactParallaxBg" style="background-image: url('<?= View::e($app->asset('images/banners/ngo-banner.webp')) ?>');" aria-hidden="true"></div>
  <div class="pub-impact-hero-scrim" aria-hidden="true"></div>
  <div class="pub-aurora-stage" aria-hidden="true">
    <span class="pub-aurora-orb is-blue"></span>
    <span class="pub-aurora-orb is-teal"></span>
  </div>

  <div class="container position-relative" style="z-index: 3;">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="pub-role-badge hero-fade-1 mb-2">
          <i class="bi bi-heart-pulse-fill me-1" style="color: #16C7BD;" aria-hidden="true"></i>
          <?= $isHi ? 'सामाजिक प्रभाव • परोपकार • क्यूआर सत्यापन' : 'GRASSROOTS IMPACT • PHILANTHROPY • VERIFIED CREDENTIALS' ?>
        </span>
        <div class="pub-accent-bar hero-fade-1 mb-3" aria-hidden="true"></div>
        <h1 class="pub-hero-title hero-fade-2 mb-3">
          <?php if ($isHi): ?>
            जमीनी सेवा, <span style="color: #16C7BD;">पारदर्शी परोपकार</span> एवं प्रमाणित सामाजिक परिवर्तन।
          <?php else: ?>
            Measurable Grassroots Impact, <span style="color: #16C7BD;">Transparent Giving</span> &amp; Verified Trust.
          <?php endif; ?>
        </h1>
        <p class="pub-hero-sub hero-fade-2 mb-4" style="max-width: 64ch;">
          <?= $isHi
              ? 'युवा शक्ति फाउंडेशन के सभी एनजीओ प्रकल्प, सामुदायिक स्वास्थ्य व डिजिटल साक्षरता अभियान, स्वयंसेवक नेटवर्क, 80G दान-संग्रह तथा सार्वजनिक क्यूआर प्रमाणपत्र सत्यापन एक ही एकीकृत मंच पर।'
              : 'Explore our live community development programmes across Uttar Pradesh, register to volunteer, support verified fundraising campaigns with server-issued 80G receipt serials, and verify every credential publicly.' ?>
        </p>

        <div class="d-flex flex-wrap gap-2 hero-fade-3">
          <a href="#sec-impact-glance" class="btn-pub-navy">
            <span><?= $isHi ? 'प्रभाव आंकड़े देखें' : 'Impact at a Glance' ?></span>
            <i class="bi bi-arrow-down" aria-hidden="true"></i>
          </a>
          <a href="#sec-volunteer" class="btn-pub-outline">
            <i class="bi bi-person-hearts" style="color: #16C7BD;" aria-hidden="true"></i>
            <span><?= $isHi ? 'स्वयंसेवक बनें' : 'Volunteer Wing' ?></span>
          </a>
          <a href="#sec-donate" class="btn-pub-gold">
            <i class="bi bi-heart-fill" aria-hidden="true"></i>
            <span><?= $isHi ? 'अभियान में योगदान' : 'Contribute Now' ?></span>
          </a>
        </div>
      </div>

      <div class="col-lg-4 hero-fade-3">
        <div class="pub-card p-3 p-md-4" style="background: rgba(255, 255, 255, 0.96); border: 1px solid #EBD1B0;">
          <div class="small fw-bold text-uppercase mb-2" style="color: #A85E18; font-size: 0.7rem; letter-spacing: 0.05em;">
            <?= $isHi ? 'सत्यापित प्रभाव सारांश' : 'Verified Platform Snapshot' ?>
          </div>
          <div class="d-grid gap-2 small">
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><?= $isHi ? 'कुल लाभान्वित नागरिक' : 'NGO Beneficiaries Reached' ?></span>
              <strong class="fs-6" style="color: #252525;"><?= number_format($totalReached) ?>+</strong>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><?= $isHi ? 'सक्रिय सामाजिक प्रकल्प' : 'Active Grassroots Projects' ?></span>
              <strong style="color: #252525;"><?= count($ngoProjects) ?> <?= $isHi ? 'सक्रिय' : 'Active' ?></strong>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><?= $isHi ? 'सत्यापित योगदान राशि' : 'Verified Contributions' ?></span>
              <strong style="color: #0F6A62;">₹<?= number_format((float) ($stats['donations'] ?? $totalCampaignRaised)) ?></strong>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1">
              <span class="text-muted"><?= $isHi ? 'जारी क्यूआर प्रमाणपत्र/रसीद' : 'Public QR Registry Records' ?></span>
              <strong style="color: #252525;"><?= (int) ($stats['documents'] ?? count($recentDocs)) ?> <?= $isHi ? 'अभिलेख' : 'Issued' ?></strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Sticky Impact Anchor Navigation -->
<nav class="pub-programs-subnav py-2 no-print" id="pubImpactSubnav" aria-label="Impact Sections Navigation">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between gap-2">
      <div class="pub-anchor-strip">
        <a href="#sec-impact-glance" class="pub-anchor-pill active" data-imp-nav="sec-impact-glance">
          <i class="bi bi-graph-up-arrow me-1" aria-hidden="true"></i><?= $isHi ? 'प्रभाव एक नज़र में' : 'At a Glance' ?>
        </a>
        <a href="#sec-impact-areas" class="pub-anchor-pill" data-imp-nav="sec-impact-areas">
          <i class="bi bi-diagram-3 me-1" aria-hidden="true"></i><?= $isHi ? 'प्रकल्प एवं क्षेत्र (' . count($ngoProjects) . ')' : 'Projects & Outcomes (' . count($ngoProjects) . ')' ?>
        </a>
        <a href="#sec-volunteer" class="pub-anchor-pill" data-imp-nav="sec-volunteer">
          <i class="bi bi-person-hearts me-1" aria-hidden="true"></i><?= $isHi ? 'स्वयंसेवक' : 'Volunteer Wing' ?>
        </a>
        <a href="#sec-donate" class="pub-anchor-pill" data-imp-nav="sec-donate">
          <i class="bi bi-heart me-1" aria-hidden="true"></i><?= $isHi ? 'दान एवं अभियान (' . count($campaigns) . ')' : 'Campaigns & Donate' ?>
        </a>
        <a href="#sec-transparency" class="pub-anchor-pill" data-imp-nav="sec-transparency">
          <i class="bi bi-shield-check me-1" aria-hidden="true"></i><?= $isHi ? 'पारदर्शिता खाता' : 'Ledger & CSR' ?>
        </a>
        <a href="#sec-verify" class="pub-anchor-pill" data-imp-nav="sec-verify">
          <i class="bi bi-qr-code-scan me-1" aria-hidden="true"></i><?= $isHi ? 'क्यूआर सत्यापन' : 'QR Verify' ?>
        </a>
        <a href="#sec-impact-gallery" class="pub-anchor-pill" data-imp-nav="sec-impact-gallery">
          <i class="bi bi-images me-1" aria-hidden="true"></i><?= $isHi ? 'गैलरी' : 'Gallery' ?>
        </a>
        <a href="#sec-impact-docs" class="pub-anchor-pill" data-imp-nav="sec-impact-docs">
          <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i><?= $isHi ? 'दस्तावेज़ व प्रश्न' : 'Reports & FAQs' ?>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- 2. Our Impact at a Glance (Once-Only Animated Count-Up Verified Metrics) -->
<section class="pub-section border-bottom" id="sec-impact-glance">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'हमारा प्रभाव — एक नज़र में' : 'Our Impact at a Glance' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'जमीनी पहुँच एवं सत्यापित उपलब्धियाँ' : 'Verified Community Reach & Institutional Outcomes' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'युवा शक्ति के सक्रिय समाज कल्याण प्रकल्पों, शिक्षा प्रभागों, दान अभियानों और प्रमाणन अभिलेखों के प्रत्यक्ष आँकड़े।'
              : 'Live metrics queried directly from YSERF operational NGO projects, education wings, donation campaigns, and credential registries.' ?>
        </p>
      </div>
    </div>

    <div class="row g-3">
      <?php
      $glanceCards = [
          ['val' => $totalReached, 'prefix' => '', 'suffix' => '+', 'accent' => 'linear-gradient(90deg, #D98A35, #B96A1B)', 'icon' => 'bi-people-fill', 'icolor' => '#A85E18', 'ibg' => '#FBF3E9', 'label' => $isHi ? 'कुल लाभान्वित नागरिक' : 'Community Beneficiaries Reached', 'desc' => $isHi ? 'सक्रिय अभियानों का लक्ष्य: ' . number_format($totalTarget) . " ({$overallReachPct}% पूर्ण)" : 'Target across active drives: ' . number_format($totalTarget) . " ({$overallReachPct}% achieved)"],
          ['val' => count($ngoProjects), 'prefix' => '', 'suffix' => '', 'accent' => 'linear-gradient(90deg, #0D9488, #0F766E)', 'icon' => 'bi-globe-central-south-asia', 'icolor' => '#0F6A62', 'ibg' => '#E5F3F0', 'label' => $isHi ? 'सक्रिय समाज कल्याण प्रकल्प' : 'Active Grassroots NGO Projects', 'desc' => $isHi ? 'कानपुर नगर की ग्राम पंचायतों व क्षेत्रों में संचालित' : 'Operating across Kanpur Nagar Panchayats & clusters'],
          ['val' => (int) ($stats['courses'] ?? 73), 'prefix' => '', 'suffix' => '', 'accent' => 'linear-gradient(90deg, #2563EB, #1D4ED8)', 'icon' => 'bi-mortarboard-fill', 'icolor' => '#1D4E89', 'ibg' => '#EAF3FC', 'label' => $isHi ? 'शैक्षणिक एवं कौशल पाठ्यक्रम' : 'Education & Skill Courses', 'desc' => $isHi ? (int) ($stats['departments'] ?? 13) . ' शैक्षणिक विभागों के अंतर्गत संचालित' : 'Delivered across ' . (int) ($stats['departments'] ?? 13) . ' academic departments'],
          ['val' => (int) ($stats['documents'] ?? count($recentDocs)), 'prefix' => '', 'suffix' => '', 'accent' => 'linear-gradient(90deg, #6D4AE3, #D98A35)', 'icon' => 'bi-patch-check-fill', 'icolor' => '#53359B', 'ibg' => '#F0ECFA', 'label' => $isHi ? 'सत्यापित क्यूआर अभिलेख' : 'Issued QR Verifiable Records', 'desc' => $isHi ? 'प्रमाणपत्र, पहचान पत्र एवं 80G दान रसीदें' : 'Certificates, IDs & 80G donation receipts'],
      ];
      foreach ($glanceCards as $gc): ?>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="pub-impact-stat-card h-100" style="--stat-accent: <?= View::e($gc['accent']) ?>;">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="pub-icon-tile" style="width: 38px; height: 38px; background: <?= View::e($gc['ibg']) ?>; border-color: <?= View::e($gc['icolor']) ?>33; color: <?= View::e($gc['icolor']) ?>;">
                <i class="bi <?= View::e($gc['icon']) ?>" aria-hidden="true"></i>
              </span>
              <span class="badge rounded-pill" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0; font-size: 0.66rem;"><?= $isHi ? 'सत्यापित' : 'LIVE DB' ?></span>
            </div>
            <div class="fs-3 fw-bolder lh-1 mb-1" style="color: #252525;">
              <span class="impact-counter" data-countup="<?= (int) $gc['val'] ?>" data-prefix="<?= View::e($gc['prefix']) ?>" data-suffix="<?= View::e($gc['suffix']) ?>">
                <?= View::e($gc['prefix'] . number_format($gc['val']) . $gc['suffix']) ?>
              </span>
            </div>
            <div class="small fw-bold mb-1" style="color: #252525;"><?= View::e($gc['label']) ?></div>
            <div class="text-muted" style="font-size: 0.74rem; line-height: 1.4;"><?= View::e($gc['desc']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Grassroots Projects, Focus Areas, Measurable Analytics & Milestones -->
<section class="pub-section pub-section-tinted border-bottom" id="sec-impact-areas">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'सामुदायिक पहल एवं परिणाम' : 'Grassroots Outreach, Areas & Outcomes' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'प्रमुख प्रकल्प, प्रभाव क्षेत्र एवं उपलब्धियाँ' : 'NGO Initiatives, Beneficiaries & Measurable Outcomes' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi
              ? 'डिजिटल साक्षरता, मातृ-शिशु स्वास्थ्य एवं पोषण और पर्यावरण संरक्षण के क्षेत्र में हमारी सक्रिय जमीनी पहल।'
              : 'Every active field initiative across digital literacy, preventive maternal-child health, and environmental conservation.' ?>
        </p>
      </div>
      <a href="#sec-volunteer" class="pub-link-arrow small">
        <span><?= $isHi ? 'स्वयंसेवक आवेदन पर जाएँ' : 'Apply to Volunteer' ?></span>
      </a>
    </div>

    <!-- Compact Project Cards (Zero content loss from ngo.php + Project Details trigger) -->
    <div class="row g-4 mb-4">
      <?php
      $projColors = ['#D98A35', '#0D9488', '#2563EB'];
      foreach ($ngoProjects as $idx => $proj):
        $pct = $proj['beneficiaries_target'] > 0 ? min(100, round(($proj['beneficiaries_reached'] / $proj['beneficiaries_target']) * 100)) : 0;
        $pCol = $projColors[$idx % count($projColors)];
        $spentPct = ((float) $proj['budget'] > 0) ? min(100, round(((float) $proj['spent'] / (float) $proj['budget']) * 100)) : 0;
        $projTitle = Translator::bi($proj['title_en'], $proj['title_hi']);
        $projDesc = Translator::bi((string) $proj['description_en'], $proj['description_hi'] ?? null);
        $projLoc = ($isHi && isset($hiLocMap[(string) $proj['location']])) ? $hiLocMap[(string) $proj['location']] : (string) $proj['location'];
        $projPayload = [
            'title' => $projTitle,
            'code' => $proj['code'],
            'location' => $projLoc,
            'description' => $projDesc,
            'img' => $app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp'),
            'reached' => (int) $proj['beneficiaries_reached'],
            'target' => (int) $proj['beneficiaries_target'],
            'pct' => $pct,
            'budget' => (float) ($proj['budget'] ?? 0),
            'spent' => (float) ($proj['spent'] ?? 0),
            'spentPct' => $spentPct,
            'startDate' => $proj['start_date'] ?? '',
            'status' => $isHi ? (($proj['status'] ?? 'active') === 'active' ? 'सक्रिय' : (string) $proj['status']) : ($proj['status'] ?? 'active'),
        ];
      ?>
        <div class="col-lg-4 d-flex reveal">
          <article class="pub-card w-100 d-flex flex-column" style="border-top: 3px solid <?= View::e($pCol) ?>;" data-project-card data-project-json="<?= View::e((string) json_encode($projPayload, JSON_UNESCAPED_UNICODE)) ?>">
            <div class="pub-card-media" style="aspect-ratio: 16 / 9; max-height: 178px;">
              <img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e($projTitle) ?>" loading="lazy">
            </div>
            <div class="p-3 p-md-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                <span class="small fw-bold" style="color: <?= View::e($pCol) ?>;"><i class="bi bi-geo-alt-fill me-1" aria-hidden="true"></i><?= View::e($projLoc) ?></span>
                <span class="badge font-monospace" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0; font-size: 0.68rem;"><?= View::e($proj['code']) ?></span>
              </div>
              <h3 class="h5 fw-bold mb-2" style="color: #252525; font-family: var(--pub-font-heading);"><?= View::e($projTitle) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3" style="line-height: 1.55;"><?= View::e($projDesc) ?></p>

              <div class="mb-3">
                <div class="small fw-semibold mb-1 d-flex justify-content-between" style="color: #414141;">
                  <span><?= $isHi ? 'लाभान्वित नागरिक' : 'Beneficiaries Reached' ?></span>
                  <span><?= (int) $proj['beneficiaries_reached'] ?> / <?= (int) $proj['beneficiaries_target'] ?> (<?= $pct ?>%)</span>
                </div>
                <div class="progress" style="height: 8px; background: #ECE6DC;">
                  <div class="progress-bar pub-impact-progress-bar" data-animate-progress="<?= $pct ?>%" style="width: 0%; background: <?= View::e($pCol) ?>;" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                <span class="small text-muted" style="font-size: 0.74rem;">
                  <i class="bi bi-currency-rupee" aria-hidden="true"></i><?= number_format((float) $proj['spent']) ?> / ₹<?= number_format((float) $proj['budget']) ?> <?= $isHi ? 'व्यय' : 'utilised' ?>
                </span>
                <button type="button" class="pub-link-arrow small bg-transparent border-0 p-0 project-detail-trigger">
                  <span><?= $isHi ? 'प्रकल्प विवरण' : 'Outcomes & Details' ?></span>
                </button>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Measurable Outcomes Analytics + Community Transformation Milestones Row -->
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6 reveal">
        <div class="pub-analytics-card h-100">
          <div class="pub-kicker mb-1" style="font-size: 0.7rem;"><?= $isHi ? 'डेटा विश्लेषण एवं बजट पारदर्शिता' : 'Measurable Beneficiary & Utilization Outcomes' ?></div>
          <h3 class="h6 fw-bold mb-3" style="color: #252525;"><?= $isHi ? 'प्रकल्प-वार लाभार्थी एवं बजट उपयोग' : 'Verified Reach vs. Target & Budget Utilisation' ?></h3>

          <div class="d-grid gap-3">
            <?php foreach ($ngoProjects as $idx => $proj):
              $pct = $proj['beneficiaries_target'] > 0 ? min(100, round(($proj['beneficiaries_reached'] / $proj['beneficiaries_target']) * 100)) : 0;
              $budPct = (float) $proj['budget'] > 0 ? min(100, round(((float) $proj['spent'] / (float) $proj['budget']) * 100)) : 0;
              $col = $projColors[$idx % count($projColors)];
              $pTitle = Translator::bi($proj['title_en'], $proj['title_hi']);
              $pLoc = ($isHi && isset($hiLocMap[(string) $proj['location']])) ? $hiLocMap[(string) $proj['location']] : (string) $proj['location'];
            ?>
              <div class="p-3 rounded border" style="background: #FFFFFF; border-color: #EAE2D7 !important;">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-1 small">
                  <strong style="color: #252525;"><?= View::e($pTitle) ?></strong>
                  <span style="color: <?= View::e($col) ?>;" class="fw-bold flex-shrink-0"><?= $pct ?>% <?= $isHi ? 'पहुँच' : 'Reach' ?></span>
                </div>
                <div class="progress mb-2" style="height: 6px; background: #ECE6DC;">
                  <div class="progress-bar pub-impact-progress-bar" data-animate-progress="<?= $pct ?>%" style="width: 0%; background: <?= View::e($col) ?>;"></div>
                </div>
                <div class="d-flex flex-wrap justify-content-between gap-2 text-muted" style="font-size: 0.72rem;">
                  <span><?= $isHi ? 'व्यय राशि:' : 'Budget Spent:' ?> ₹<?= number_format((float) $proj['spent']) ?> / ₹<?= number_format((float) $proj['budget']) ?> (<?= $budPct ?>%)</span>
                  <span><?= $isHi ? 'क्षेत्र:' : 'Location:' ?> <?= View::e($pLoc) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-6 reveal">
        <div class="pub-analytics-card h-100">
          <div class="pub-kicker mb-1" style="font-size: 0.7rem;"><?= $isHi ? 'सामुदायिक परिवर्तन एवं उपलब्धियाँ' : 'Community Transformation & Milestones' ?></div>
          <h3 class="h6 fw-bold mb-3" style="color: #252525;"><?= $isHi ? 'जमीनी उपलब्धियाँ एवं क्षेत्रीय रिपोर्ट' : 'Active Field Milestones & Verified Field Reports' ?></h3>

          <div class="pub-impact-timeline">
            <?php foreach ($ngoProjects as $proj): ?>
              <div class="pub-impact-timeline-item">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                  <span class="badge rounded-pill" style="background: #E5F3F0; color: #0F6A62; border: 1px solid #B8E0D8; font-size: 0.68rem;">
                    <?= View::e($proj['start_date'] ?: '2026') ?> &bull; <?= View::e($proj['code']) ?>
                  </span>
                  <span class="small fw-semibold" style="color: #252525;"><?= (int) $proj['beneficiaries_reached'] ?> <?= $isHi ? 'लाभार्थी' : 'Reached' ?></span>
                </div>
                <div class="fw-bold small mb-1" style="color: #252525;"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></div>
                <div class="small text-muted" style="font-size: 0.76rem;"><?= View::e(Translator::bi((string) $proj['description_en'], $proj['description_hi'] ?? null)) ?></div>
              </div>
            <?php endforeach; ?>
            <?php foreach (array_slice($newsPosts, 0, 1) as $np): ?>
              <div class="pub-impact-timeline-item">
                <span class="badge rounded-pill mb-1" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0; font-size: 0.68rem;"><?= $isHi ? 'प्रकाशित रिपोर्ट' : 'Published Report' ?></span>
                <div class="fw-bold small mb-1" style="color: #252525;"><?= View::e(Translator::bi($np['title_en'], $np['title_hi'])) ?></div>
                <div class="small text-muted" style="font-size: 0.76rem;"><?= View::e(Translator::bi($np['summary_en'], $np['summary_hi'])) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Interactive Project Detail Modal -->
<div class="modal fade pub-modal-glass" id="impactProjectModal" tabindex="-1" aria-labelledby="ipModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span id="ipModalCode" class="badge font-monospace" style="background: #FBF3E9; color: #A85E18; border: 1px solid #EBD1B0;"></span>
          <span id="ipModalLocation" class="badge rounded-pill" style="background: #E5F3F0; color: #0F6A62; border: 1px solid #B8E0D8;"></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= $isHi ? 'बंद करें' : 'Close' ?>"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4 align-items-start">
          <div class="col-md-5">
            <div class="rounded overflow-hidden border mb-3" style="aspect-ratio: 16 / 10;">
              <img id="ipModalImg" src="" alt="<?= $isHi ? 'प्रकल्प चित्र' : 'Project Photo' ?>" class="w-100 h-100 object-fit-cover">
            </div>
            <div class="pub-modal-tile p-3 small d-grid gap-2" style="color: #414141;">
              <div><strong style="color: #252525;"><?= $isHi ? 'प्रारंभ तिथि:' : 'Start Date:' ?></strong> <span id="ipModalStart"></span></div>
              <div><strong style="color: #252525;"><?= $isHi ? 'स्थिति:' : 'Status:' ?></strong> <span id="ipModalStatus" class="text-uppercase"></span></div>
              <div><strong style="color: #252525;"><?= $isHi ? 'स्वीकृत बजट:' : 'Budget Allocated:' ?></strong> <span id="ipModalBudget"></span></div>
              <div><strong style="color: #252525;"><?= $isHi ? 'व्यय राशि:' : 'Amount Spent:' ?></strong> <span id="ipModalSpent"></span></div>
            </div>
          </div>
          <div class="col-md-7">
            <h3 id="ipModalTitle" class="h4 fw-bold mb-2" style="color: #252525; font-family: var(--pub-font-heading);"></h3>
            <p id="ipModalDesc" class="small mb-3" style="color: #414141; line-height: 1.65;"></p>
            <div class="pub-modal-tile p-3">
              <div class="small fw-bold text-uppercase mb-2" style="color: #0F6A62;"><?= $isHi ? 'लाभार्थी पहुँच एवं प्रगति' : 'Measurable Beneficiary Progress' ?></div>
              <div class="d-flex justify-content-between small fw-semibold mb-1" style="color: #252525;">
                <span><?= $isHi ? 'लक्ष्य बनाम उपलब्धि' : 'Reached vs Target' ?></span>
                <span id="ipModalReachText"></span>
              </div>
              <div class="progress" style="height: 9px; background: #ECE6DC;">
                <div id="ipModalReachBar" class="progress-bar" style="width: 0%; background: linear-gradient(90deg, #D98A35, #0D9488);"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top d-flex justify-content-between">
        <a href="#sec-donate" class="btn-pub-gold btn-sm" data-bs-dismiss="modal"><span><?= $isHi ? 'अभियान में सहयोग करें' : 'Support Campaigns' ?></span></a>
        <a href="#sec-volunteer" class="btn-pub-navy btn-sm" data-bs-dismiss="modal"><span><?= $isHi ? 'स्वयंसेवक बनें' : 'Join Volunteer Wing' ?></span></a>
      </div>
    </div>
  </div>
</div>

<!-- 4. Volunteer Application & Field Portal Access (Preserving ngo.php 100%) -->
<section class="pub-section border-bottom" id="sec-volunteer">
  <div id="volunteer-apply"></div>
  <div class="container">
    <div class="mb-3">
      <span class="pub-kicker"><?= $isHi ? 'सामुदायिक स्वयंसेवा' : 'Join Grassroots Action' ?></span>
      <h2 class="pub-h2 mb-1"><?= $isHi ? 'स्वयंसेवक आवेदन एवं पोर्टल प्रवेश' : 'Volunteer Wing Registration & Portal Access' ?></h2>
    </div>

    <div class="row g-4 align-items-center">
      <div class="col-lg-6 reveal">
        <div class="pub-card p-4">
          <h3 class="h5 fw-bold mb-1" style="color:var(--pub-navy);"><?= $isHi ? 'स्वयंसेवक आवेदन पत्र' : 'Volunteer Application' ?></h3>
          <p class="small text-muted mb-4">
            <?= $isHi
                ? 'युवा शक्ति के क्षेत्रीय प्रशिक्षण, स्वास्थ्य सेवा, पर्यावरण और ग्रामीण साक्षरता प्रभागों से जुड़ने के लिए आवेदन करें।'
                : "Apply to join YSERF's field, mentoring, health, or rural literacy volunteer wings." ?>
          </p>
          <form id="publicVolunteerForm" class="d-grid gap-3">
            <div>
              <label for="vol-name" class="form-label small fw-bold"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
              <input type="text" id="vol-name" class="form-control" required placeholder="<?= $isHi ? 'जैसे — रोहन मिश्रा' : 'e.g. Rohan Mishra' ?>">
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="vol-email" class="form-label small fw-bold"><?= $isHi ? 'ईमेल पता *' : 'Email *' ?></label>
                <input type="email" id="vol-email" class="form-control" required placeholder="volunteer@example.org">
              </div>
              <div class="col-sm-6">
                <label for="vol-phone" class="form-label small fw-bold"><?= $isHi ? 'मोबाइल नंबर *' : 'Phone *' ?></label>
                <input type="tel" id="vol-phone" class="form-control" required placeholder="+91 98765 43210">
              </div>
            </div>
            <div>
              <label for="vol-skills" class="form-label small fw-bold"><?= $isHi ? 'कौशल एवं रुचि का क्षेत्र *' : 'Skills &amp; Focus Area *' ?></label>
              <input type="text" id="vol-skills" class="form-control" required placeholder="<?= $isHi ? 'शिक्षण, स्वास्थ्य शिविर, डिजिटल साक्षरता' : 'Teaching, Health Screening, Digital Literacy' ?>">
            </div>
            <div>
              <label for="vol-avail" class="form-label small fw-bold"><?= $isHi ? 'उपलब्धता (समय)' : 'Availability' ?></label>
              <select id="vol-avail" class="form-select">
                <option value="Weekends & Field Camps"><?= $isHi ? 'सप्ताहांत एवं क्षेत्रीय शिविर' : 'Weekends &amp; Field Camps' ?></option>
                <option value="Full-Time Fellow"><?= $isHi ? 'पूर्णकालिक फेलो' : 'Full-Time Fellow' ?></option>
                <option value="Online Mentoring"><?= $isHi ? 'ऑनलाइन मार्गदर्शन' : 'Online Mentoring' ?></option>
              </select>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="vol-consent" required>
              <label class="form-check-label small text-muted" for="vol-consent">
                <?= $isHi
                    ? 'मैं युवा शक्ति फाउंडेशन को मेरे स्वयंसेवक आवेदन की समीक्षा करने एवं क्षेत्रीय सेवा कार्यों के लिए संपर्क करने की सहमति देता/देती हूँ।'
                    : 'I consent to YSERF reviewing my volunteer application and contacting me regarding field assignments.' ?>
              </label>
            </div>
            <div id="vol-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-navy"><?= $isHi ? 'स्वयंसेवक आवेदन जमा करें' : 'Submit Volunteer Application' ?></button>
          </form>
        </div>
      </div>

      <div class="col-lg-6 reveal">
        <div class="pub-card border-0 shadow-sm mb-3 overflow-hidden">
          <div class="pub-card-media" style="aspect-ratio:16/10;">
            <img src="<?= View::e($app->asset('images/volunteers/volunteer-hub.webp')) ?>"
                 alt="<?= $isHi ? 'उत्तर प्रदेश में विद्यार्थियों को शिक्षण सामग्री वितरित करती युवा शक्ति स्वयंसेवक टीम' : 'Yuva Shakti NGO volunteer team organizing and distributing school learning kits in Uttar Pradesh' ?>"
                 style="object-fit: cover; object-position: center 22%;"
                 loading="lazy">
          </div>
        </div>
        <div class="pub-card p-4">
          <h4 class="h5 fw-bold mb-2" style="color:var(--pub-navy);"><?= $isHi ? 'स्वयंसेवक पोर्टल लॉगिन' : 'Volunteer Portal Access' ?></h4>
          <p class="small text-muted mb-3">
            <?= $isHi
                ? 'चयनित स्वयंसेवकों को सत्यापित स्वयंसेवक पहचान पत्र (ID), क्षेत्रीय कार्य विवरण और सहभागिता प्रमाणपत्र पोर्टल के माध्यम से प्राप्त होते हैं।'
                : 'Approved volunteers receive a verified Volunteer ID, field assignment tracking, and participation certificates inside the Volunteer Portal.' ?>
          </p>
          <a href="<?= View::e($app->url('login.php?portal=volunteer')) ?>" class="btn-pub-navy btn-sm"><?= $isHi ? 'स्वयंसेवक पोर्टल खोलें' : 'Volunteer Portal Login' ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Transparent Philanthropy, Featured Campaigns & Donation Contribution (Preserving donate.php 100%) -->
<section class="pub-section pub-section-tinted border-bottom" id="sec-donate">
  <div class="container">
    <div id="donation-thanks-live" class="alert alert-success border-0 shadow-sm p-4 rounded mb-4 d-none" role="status"></div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <div class="pub-kicker"><?= $isHi ? 'पारदर्शी परोपकार एवं सीएसआर अभियान' : 'Transparent Philanthropy & CSR Campaigns' ?></div>
        <h2 class="pub-h2 mb-0"><?= $isHi ? 'जहाँ आपका योगदान परिवर्तन लाता है' : 'Where Your Contribution Makes an Impact' ?></h2>
      </div>
      <a href="#donation-form-card" class="btn-pub-gold btn-sm">
        <i class="bi bi-heart-fill" aria-hidden="true"></i><span><?= $isHi ? 'योगदान फॉर्म पर जाएं' : 'Go to Donation Form' ?></span>
      </a>
    </div>

    <div class="row g-4 mb-4">
      <?php foreach ($campaigns as $cmp):
        $goal = max(1, (float) $cmp['goal_amount']);
        $raised = (float) $cmp['raised_amount'];
        $pct = min(100, round(($raised / $goal) * 100));
        $cmpTitle = Translator::bi($cmp['title_en'], $cmp['title_hi']);
        $cmpDesc = Translator::bi((string) $cmp['description_en'], $cmp['description_hi'] ?? null);
      ?>
        <div class="col-md-4 d-flex reveal">
          <div class="pub-card w-100 d-flex flex-column">
            <div class="pub-card-media" style="aspect-ratio: 16 / 9; max-height: 175px;">
              <img src="<?= View::e($app->url($cmp['image_path'] ?: 'assets/images/ngo/community-health.webp')) ?>" alt="<?= View::e($cmpTitle) ?>" loading="lazy">
            </div>
            <div class="p-3 p-md-4 flex-grow-1 d-flex flex-column">
              <h3 class="h6 fw-bold mb-2" style="color:var(--pub-navy); font-family: var(--pub-font-heading);"><?= View::e($cmpTitle) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= View::e($cmpDesc) ?></p>
              <div class="mb-3">
                <div class="d-flex justify-content-between small fw-bold mb-1">
                  <span style="color: #0F6A62;">₹<?= number_format($raised) ?> <?= $isHi ? 'एकत्रित' : 'raised' ?></span>
                  <span class="text-muted"><?= $isHi ? 'लक्ष्य: ₹' : 'Target: ₹' ?><?= number_format($goal) ?></span>
                </div>
                <div class="progress" style="height:7px; background: #ECE6DC;">
                  <div class="progress-bar pub-progress-fill pub-impact-progress-bar" data-animate-progress="<?= $pct ?>%" style="width: 0%;"></div>
                </div>
              </div>
              <button type="button" class="btn-pub-outline btn-sm w-100 select-campaign-btn" data-campaign-id="<?= (int) $cmp['id'] ?>">
                <?= $isHi ? 'इस अभियान को चुनें' : 'Select This Campaign' ?>
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Contribution Form + Transparency & Verified Donation Ledger -->
    <div class="row g-4" id="sec-transparency">
      <div class="col-lg-6 reveal" id="donation-form-card">
        <div class="pub-card p-4 h-100">
          <div class="pub-kicker"><?= $isHi ? 'योगदान करें' : 'Make a Contribution' ?></div>
          <h3 class="h5 fw-bold mb-1" style="color:var(--pub-navy);"><?= $isHi ? 'अभियान में योगदान करें' : 'Contribute to a Campaign' ?></h3>
          <p class="small text-muted mb-4">
            <?= $isHi
                ? 'आपका योगदान युवा शक्ति के आधिकारिक खाते में दर्ज होता है और तुरंत एक सत्यापन योग्य रसीद क्रमांक जारी किया जाता है।'
                : 'Records your contribution in the YSERF ledger and issues a verifiable receipt serial.' ?>
          </p>

          <form id="publicDonationForm" class="d-grid gap-3">
            <div>
              <label for="don-name" class="form-label small fw-bold"><?= $isHi ? 'दानकर्ता / संस्था का नाम *' : 'Donor / Organisation Name *' ?></label>
              <input type="text" id="don-name" class="form-control" required placeholder="<?= $isHi ? 'जैसे — सिद्धार्थ कुलकर्णी' : 'e.g. Siddharth Kulkarni' ?>">
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="don-email" class="form-label small fw-bold"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                <input type="email" id="don-email" class="form-control" required placeholder="donor@example.org">
              </div>
              <div class="col-sm-6">
                <label for="don-amount" class="form-label small fw-bold"><?= $isHi ? 'राशि (₹ रुपये) *' : 'Amount (INR ₹) *' ?></label>
                <input type="number" id="don-amount" class="form-control fw-bold" min="100" step="50" value="2500" required>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ([500, 1000, 2500, 5000, 10000] as $preset): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary don-preset-btn" data-amount="<?= $preset ?>">₹<?= number_format($preset) ?></button>
              <?php endforeach; ?>
            </div>
            <div>
              <label for="don-campaign" class="form-label small fw-bold"><?= $isHi ? 'अभियान / प्रकल्प मद *' : 'Campaign / Project Head *' ?></label>
              <select id="don-campaign" class="form-select" required>
                <?php foreach ($campaigns as $cmp): ?>
                  <option value="<?= (int) $cmp['id'] ?>" <?= (int) $cmp['id'] === $selectedCampaignId ? 'selected' : '' ?>>
                    <?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="don-pan" class="form-label small fw-bold"><?= $isHi ? 'पैन संख्या (80G रसीद हेतु, वैकल्पिक)' : 'PAN (Optional for 80G)' ?></label>
                <input type="text" id="don-pan" class="form-control text-uppercase" placeholder="ABCDE1234F" maxlength="10">
              </div>
              <div class="col-sm-6">
                <label for="don-mode" class="form-label small fw-bold"><?= $isHi ? 'भुगतान माध्यम' : 'Payment Method' ?></label>
                <select id="don-mode" class="form-select">
                  <option value="Online / UPI"><?= $isHi ? 'ऑनलाइन / यूपीआई (UPI)' : 'Online / UPI' ?></option>
                  <option value="NEFT / RTGS"><?= $isHi ? 'एनईएफटी / आरटीजीएस (NEFT/RTGS)' : 'NEFT / RTGS' ?></option>
                  <option value="CSR Grant"><?= $isHi ? 'सीएसआर अनुदान (CSR Grant)' : 'CSR Grant' ?></option>
                </select>
              </div>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="don-consent" required checked>
              <label class="form-check-label small text-muted" for="don-consent">
                <?php if ($isHi): ?>
                  मैं पुष्टि करता/करती हूँ कि यह योगदान स्वेच्छा से दिया जा रहा है और मैं फाउंडेशन की <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-policies')) ?>" class="text-decoration-underline">दान एवं गोपनीयता नीति</a> से सहमत हूँ।
                <?php else: ?>
                  I confirm this contribution is made voluntarily and agree to YSERF's <a href="<?= View::e($app->url('index.php?page=about#sec-policies')) ?>" class="text-decoration-underline">donation &amp; privacy policy</a>.
                <?php endif; ?>
              </label>
            </div>
            <div id="don-feedback" class="alert d-none mb-0" role="alert"></div>
            <button type="submit" class="btn-pub-gold py-2.5">
              <i class="bi bi-heart-fill" aria-hidden="true"></i><span><?= $isHi ? 'योगदान दर्ज करें एवं रसीद प्राप्त करें' : 'Record Contribution &amp; Generate Receipt' ?></span>
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-6 d-grid gap-3 align-content-start reveal">
        <div class="pub-card p-4">
          <h4 class="h5 fw-bold mb-2" style="color:var(--pub-navy);"><i class="bi bi-shield-check text-success me-2" aria-hidden="true"></i><?= $isHi ? 'पारदर्शिता एवं निधि उपयोग' : 'Transparency &amp; Fund Utilisation' ?></h4>
          <p class="small text-muted mb-3">
            <?= $isHi
                ? 'प्रत्येक दान युवा शक्ति के केंद्रीय खाते में चयनित अभियान मद के अंतर्गत दर्ज होता है और एक विशिष्ट रसीद क्रमांक के साथ सार्वजनिक क्यूआर सत्यापन के लिए उपलब्ध रहता है।'
                : 'Every contribution is recorded in the YSERF central ledger under the selected campaign head and assigned a unique server-generated receipt serial verifiable through our public QR registry.' ?>
          </p>
          <div class="p-3 rounded bg-light border small">
            <div class="fw-bold mb-1" style="color: #252525;"><?= $isHi ? 'कर रसीद एवं वैधानिक विवरण' : 'Tax Receipt &amp; Statutory Information' ?></div>
            <div class="text-muted">
              <?php if ($isHi):
                $statHi = stripos((string) $statutoryStatus, 'TBC') !== false
                    ? 'विवरण अद्यतन प्रक्रियाधीन (पंजीकरण सत्यापन जारी)'
                    : (string) $statutoryStatus;
              ?>
                वैधानिक पंजीकरण स्थिति: <strong><?= View::e($statHi) ?></strong>। आधिकारिक 80G कर-छूट के लाभ सक्रिय पंजीकरण एवं बोर्ड विवरण के अनुसार ही लागू होते हैं।
              <?php else: ?>
                Statutory Registry Status: <strong><?= View::e($statutoryStatus) ?></strong>. Official 80G tax-exemption claims apply strictly in accordance with verified Board filings and active registration status.
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="pub-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="h5 fw-bold mb-0" style="color:var(--pub-navy);"><?= $isHi ? 'सत्यापित दान खाता विवरण' : 'Verified Donation Ledger' ?></h4>
            <a href="<?= View::e($app->url('login.php?portal=donor')) ?>" class="btn-pub-outline btn-sm"><?= $isHi ? 'दानकर्ता पोर्टल' : 'Donor Portal' ?></a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 small">
              <thead>
                <tr>
                  <th><?= $isHi ? 'रसीद क्रमांक' : 'Receipt Serial' ?></th>
                  <th><?= $isHi ? 'दानकर्ता' : 'Donor' ?></th>
                  <th><?= $isHi ? 'अभियान' : 'Campaign' ?></th>
                  <th class="text-end"><?= $isHi ? 'राशि' : 'Amount' ?></th>
                  <th class="text-end"><?= $isHi ? 'सत्यापन' : 'Verify' ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentDonations as $don): ?>
                  <tr>
                    <td class="font-monospace fw-bold"><?= View::e($don['receipt_serial']) ?></td>
                    <td><?= View::e($don['donor_name']) ?></td>
                    <td><?= View::e(Translator::bi($don['campaign_title'] ?? '', $don['campaign_title_hi'] ?? '') ?: ($isHi ? 'सामान्य कल्याण निधि' : 'General Fund')) ?></td>
                    <td class="text-end fw-bold">₹<?= number_format((float) $don['amount']) ?></td>
                    <td class="text-end"><a href="<?= View::e($app->url('index.php?page=impact&serial=' . urlencode($don['receipt_serial']) . $langSuffix . '#sec-verify')) ?>" class="btn btn-sm btn-outline-success py-0 px-2"><?= $isHi ? 'जाँचें' : 'QR' ?></a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="pub-card p-4">
          <h4 class="h6 fw-bold mb-2" style="color:var(--pub-navy);"><?= $isHi ? 'दानकर्ता सहायता एवं सीएसआर डेस्क' : 'Donor Support &amp; CSR Desk' ?></h4>
          <p class="small text-muted mb-2"><?= $isHi ? 'संस्थागत सीएसआर अनुदान, बैंक विवरण अथवा रसीद सहायता के लिए संपर्क करें:' : 'For institutional CSR grants, NEFT/RTGS details, or receipt assistance:' ?></p>
          <div class="small d-grid gap-1">
            <div><i class="bi bi-envelope me-2 text-warning" aria-hidden="true"></i><?= View::e($contactEmail) ?></div>
            <div><i class="bi bi-telephone me-2 text-warning" aria-hidden="true"></i><?= View::e($isHi ? str_ireplace('(Office Desk)', '(कार्यालय डेस्क)', (string) $contactPhone) : $contactPhone) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Public Credential & Receipt QR Verification (Preserving verify.php 100%) -->
<section class="pub-section border-bottom" id="sec-verify">
  <div class="container">
    <div class="mb-3">
      <span class="pub-kicker"><?= $isHi ? 'सार्वजनिक अभिलेख सत्यापन' : 'Public Credential Registry' ?></span>
      <h2 class="pub-h2 mb-1"><?= $isHi ? 'प्रमाणपत्र एवं रसीद क्यूआर सत्यापन' : 'Official Certificate & Receipt Verification' ?></h2>
      <p class="small text-muted mb-0">
        <?= $isHi
            ? 'युवा शक्ति द्वारा जारी किसी भी विद्यार्थी पहचान पत्र, प्रमाणपत्र, अंकपत्र, संगोष्ठी/एफडीपी प्रमाणपत्र अथवा 80G दान रसीद की प्रामाणिकता ऑनलाइन जाँचें।'
            : 'Verify any YSERF Student ID, Certificate, Marksheet, FDP/Seminar/Publication Certificate, or 80G Donation Receipt directly against MySQL records.' ?>
      </p>
    </div>

    <!-- 3-Step Verification Process Guide -->
    <div class="row g-3 mb-4">
      <?php
      $verifySteps = [
          ['num' => '1', 'color' => '#D98A35', 'title' => $isHi ? 'क्रमांक दर्ज करें या स्कैन करें' : 'Enter or Scan Serial', 'desc' => $isHi ? 'अपने प्रमाणपत्र या रसीद पर मुद्रित क्रमांक लिखें अथवा क्यूआर कोड स्कैन करें।' : 'Type the printed YSERF ID/Certificate/Receipt code or scan its QR link.'],
          ['num' => '2', 'color' => '#0D9488', 'title' => $isHi ? 'तत्काल अभिलेख मिलान' : 'Live Registry Lookup', 'desc' => $isHi ? 'आधिकारिक डेटाबेस में दर्ज सक्रिय अभिलेखों से तुरंत मिलान किया जाता है।' : 'Query matches directly against official issued records in MySQL.'],
          ['num' => '3', 'color' => '#2E7D32', 'title' => $isHi ? 'प्रामाणिकता की पुष्टि' : 'Instant Authenticity Proof', 'desc' => $isHi ? 'धारक का नाम, दस्तावेज़ प्रकार, जारी होने की तिथि और वैधता स्थिति देखें।' : 'Displays holder name, document type, issue timestamp, and active status.'],
      ];
      foreach ($verifySteps as $vs): ?>
        <div class="col-md-4 reveal">
          <div class="pub-process-card d-flex align-items-start gap-3" style="border-top-color: <?= $vs['color'] ?>;">
            <span class="pub-step-pill" style="background: <?= $vs['color'] ?>; color: #FFFFFF;"><?= $vs['num'] ?></span>
            <div>
              <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);"><?= View::e($vs['title']) ?></h3>
              <p class="small text-muted mb-0"><?= View::e($vs['desc']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="row g-4">
      <div class="col-lg-7 reveal">
        <div class="pub-card p-4">
          <form method="get" action="<?= View::e($app->url('index.php')) ?>#sec-verify" class="row g-2 mb-4">
            <input type="hidden" name="page" value="impact">
            <?php if ($isHi): ?><input type="hidden" name="lang" value="hi"><?php endif; ?>
            <div class="col-sm-8">
              <label for="verifySerialInput" class="visually-hidden"><?= $isHi ? 'प्रमाणपत्र / रसीद क्रमांक' : 'Serial Number' ?></label>
              <input type="text" id="verifySerialInput" name="serial" value="<?= View::e($verifySerial) ?>" class="form-control form-control-lg text-uppercase font-monospace" placeholder="YSERF-DON-2026-9001" required>
            </div>
            <div class="col-sm-4">
              <button type="submit" class="btn-pub-navy btn-lg w-100">
                <i class="bi bi-search" aria-hidden="true"></i><span><?= $isHi ? 'सत्यापित करें' : 'Verify' ?></span>
              </button>
            </div>
          </form>

          <?php if ($verifyResult === false): ?>
            <div class="alert alert-danger border-0">
              <h4 class="h6 fw-bold mb-1"><i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i><?= $isHi ? 'कोई मेल खाता अभिलेख नहीं मिला' : 'No Matching Document Found' ?></h4>
              <div class="small">
                <?= $isHi ? 'क्रमांक ' : 'Serial ' ?><code><?= View::e($verifySerial) ?></code><?= $isHi ? ' सक्रिय संस्थागत पंजी में उपलब्ध नहीं है।' : ' was not found in the active YSERF registry.' ?>
              </div>
            </div>
          <?php elseif (is_array($verifyResult)): ?>
            <?php $isValid = ($verifyResult['status'] === 'issued'); ?>
            <div class="p-4 rounded border <?= $isValid ? 'bg-success-subtle border-success' : 'bg-danger-subtle border-danger' ?>">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge <?= $isValid ? 'bg-success' : 'bg-danger' ?> fs-6">
                  <i class="bi <?= $isValid ? 'bi-patch-check-fill' : 'bi-slash-circle-fill' ?> me-1" aria-hidden="true"></i>
                  <?= $isValid ? ($isHi ? 'सत्यापित एवं वैध अभिलेख' : 'VERIFIED ACTIVE RECORD') : ($isHi ? 'निरस्त दस्तावेज़' : 'REVOKED DOCUMENT') ?>
                </span>
                <span class="font-monospace fw-bold"><?= View::e($verifyResult['serial_number']) ?></span>
              </div>
              <?php
              $hiDocTypeMap = [
                  'Publication Certificate (शोध प्रकाशन प्रमाणपत्र)' => 'शोध प्रकाशन प्रमाणपत्र',
                  'Seminar Certificate (सेमिनार प्रमाणपत्र)' => 'संगोष्ठी प्रमाणपत्र',
                  'FDP Certificate (फैकल्टी डेवलपमेंट प्रोग्राम)' => 'संकाय विकास कार्यक्रम (FDP) प्रमाणपत्र',
                  'Excellence Award Certificate' => 'उत्कृष्टता सम्मान प्रमाणपत्र',
                  'Examination Marksheet' => 'परीक्षा अंकपत्र',
                  '80G Donation Receipt (दान रसीद)' => '80G दान रसीद',
                  'Student ID Card' => 'विद्यार्थी पहचान पत्र',
                  'Course Completion Certificate' => 'पाठ्यक्रम पूर्णता प्रमाणपत्र',
              ];
              $resDocType = ($isHi && isset($hiDocTypeMap[(string) $verifyResult['document_type']]))
                  ? $hiDocTypeMap[(string) $verifyResult['document_type']]
                  : (string) $verifyResult['document_type'];
              ?>
              <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted"><?= $isHi ? 'दस्तावेज़ प्रकार' : 'Document Type' ?></dt>
                <dd class="col-sm-8 fw-bold" style="color: #252525;"><?= View::e($resDocType) ?></dd>
                <dt class="col-sm-4 text-muted"><?= $isHi ? 'धारक का नाम' : 'Holder Name' ?></dt>
                <dd class="col-sm-8 fw-bold" style="color: #252525;"><?= View::e($verifyResult['holder_name']) ?></dd>
                <dt class="col-sm-4 text-muted"><?= $isHi ? 'जारी तिथि' : 'Issued At' ?></dt>
                <dd class="col-sm-8"><?= View::e($verifyResult['issued_at']) ?></dd>
                <?php if (!$isValid && !empty($verifyResult['revoked_reason'])): ?>
                  <dt class="col-sm-4 text-danger"><?= $isHi ? 'निरस्तीकरण कारण' : 'Revocation Reason' ?></dt>
                  <dd class="col-sm-8 text-danger fw-semibold"><?= View::e($verifyResult['revoked_reason']) ?></dd>
                <?php endif; ?>
              </dl>
            </div>
          <?php else: ?>
            <div class="p-4 rounded bg-light border text-muted small">
              <?= $isHi
                  ? 'सत्यापन स्थिति देखने के लिए ऊपर दस्तावेज़ क्रमांक दर्ज करें या दाईं ओर दिए गए हाल ही में जारी क्रमांकों में से किसी एक का चयन करें।'
                  : 'Enter a document serial number above or select one of the recently issued registry records on the right to inspect its live verification status.' ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5 reveal">
        <div class="pub-card p-4">
          <h3 class="h5 fw-bold mb-3" style="color:var(--pub-navy);"><?= $isHi ? 'हाल ही में जारी पंजीकृत क्रमांक' : 'Recently Issued Registry Serials' ?></h3>
          <div class="d-grid gap-2">
            <?php
            $hiDocTypeListMap = [
                'Publication Certificate (शोध प्रकाशन प्रमाणपत्र)' => 'शोध प्रकाशन प्रमाणपत्र',
                'Seminar Certificate (सेमिनार प्रमाणपत्र)' => 'संगोष्ठी प्रमाणपत्र',
                'FDP Certificate (फैकल्टी डेवलपमेंट प्रोग्राम)' => 'संकाय विकास कार्यक्रम (FDP) प्रमाणपत्र',
                'Excellence Award Certificate' => 'उत्कृष्टता सम्मान प्रमाणपत्र',
                'Examination Marksheet' => 'परीक्षा अंकपत्र',
                '80G Donation Receipt (दान रसीद)' => '80G दान रसीद',
                'Student ID Card' => 'विद्यार्थी पहचान पत्र',
                'Course Completion Certificate' => 'पाठ्यक्रम पूर्णता प्रमाणपत्र',
            ];
            foreach ($recentDocs as $doc):
              $listDocType = ($isHi && isset($hiDocTypeListMap[(string) $doc['document_type']]))
                  ? $hiDocTypeListMap[(string) $doc['document_type']]
                  : (string) $doc['document_type'];
            ?>
              <a href="<?= View::e($app->url('index.php?page=impact&serial=' . urlencode($doc['serial_number']) . $langSuffix . '#sec-verify')) ?>" class="p-3 rounded border bg-light text-decoration-none d-flex justify-content-between align-items-center" style="color: #252525;">
                <div>
                  <div class="font-monospace fw-bold small" style="color: #A85E18;"><?= View::e($doc['serial_number']) ?></div>
                  <div class="small text-muted"><?= View::e($doc['holder_name']) ?> &bull; <?= View::e($listDocType) ?></div>
                </div>
                <span class="badge bg-success-subtle text-success"><?= $isHi && $doc['status'] === 'issued' ? 'जारी' : View::e($doc['status']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 7. Impact Photo Gallery & Interactive Lightbox -->
<section class="pub-section pub-section-tinted border-bottom" id="sec-impact-gallery">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="pub-kicker"><?= $isHi ? 'प्रभाव प्रदर्शनी एवं फ़ोटो' : 'Impact Gallery & Field Highlights' ?></span>
        <h2 class="pub-h2 mb-1"><?= $isHi ? 'समुदाय में परिवर्तन के जीवंत क्षण' : 'Visual Stories From Field Campaigns' ?></h2>
        <p class="small text-muted mb-0">
          <?= $isHi ? 'विस्तृत विवरण और बड़ा दृश्य देखने के लिए किसी भी चित्र पर क्लिक करें।' : 'Click any photograph to inspect full field details in the interactive preview lightbox.' ?>
        </p>
      </div>
      <a href="<?= View::e($app->url('index.php?page=gallery' . $langSuffix)) ?>" class="pub-link-arrow small">
        <span><?= $isHi ? 'पूर्ण न्यूज़ एवं गैलरी देखें' : 'Open Full Media Gallery' ?></span>
      </a>
    </div>

    <div class="row g-3">
      <?php foreach ($impactGalleryItems as $item):
        $fullImg = $app->url($item['img']);
      ?>
        <div class="col-sm-6 col-lg-4 reveal">
          <div class="pub-impact-gallery-tile"
               tabindex="0"
               role="button"
               aria-label="Open gallery preview for <?= View::e($item['title']) ?>"
               data-gallery-src="<?= View::e($fullImg) ?>"
               data-gallery-title="<?= View::e($item['title']) ?>"
               data-gallery-caption="<?= View::e($item['caption']) ?>">
            <img src="<?= View::e($fullImg) ?>" alt="<?= View::e($item['title']) ?>" loading="lazy">
            <div class="pub-impact-gallery-caption">
              <span class="badge rounded-pill mb-1" style="background: rgba(22,199,189,0.22); color: #16C7BD; font-size: 0.65rem;">
                <?= View::e($item['tag']) ?>
              </span>
              <div class="fw-bold small lh-sm"><?= View::e($item['title']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. Reports, Legal Documentation & Donor FAQs (Preserving All FAQs & Statutory Links) -->
<section class="pub-section border-bottom" id="sec-impact-docs">
  <div class="container">
    <div class="pub-card p-4 mb-4 reveal">
      <div class="pub-kicker"><?= $isHi ? 'सामान्य प्रश्न एवं वैधानिक दस्तावेज़' : 'Donor FAQs &amp; Statutory Documentation' ?></div>
      <h2 class="pub-h2 mb-4" style="font-size:1.5rem;"><?= $isHi ? 'अक्सर पूछे जाने वाले प्रश्न एवं सत्यापन संसाधन' : 'Frequently Asked Questions &amp; Verification Resources' ?></h2>
      <div class="row g-4 small">
        <div class="col-md-4">
          <h3 class="h6 fw-bold" style="color: #252525;"><?= $isHi ? 'मैं अपनी दान रसीद का सत्यापन कैसे करूँ?' : 'How do I verify my donation receipt?' ?></h3>
          <p class="text-muted mb-0">
            <?php if ($isHi): ?>
              प्रत्येक योगदान के लिए एक विशिष्ट <code>YSERF-DON-*</code> क्रमांक जारी होता है, जिसे ऊपर दिए गए <a href="#sec-verify">क्यूआर सत्यापन अनुभाग</a> में कभी भी जाँचा जा सकता है।
            <?php else: ?>
              Every contribution receives a unique <code>YSERF-DON-*</code> serial number that can be verified anytime in our <a href="#sec-verify">QR Verification section above</a>.
            <?php endif; ?>
          </p>
        </div>
        <div class="col-md-4">
          <h3 class="h6 fw-bold" style="color: #252525;"><?= $isHi ? 'क्या संस्थाएँ सीएसआर (CSR) के अंतर्गत सहयोग कर सकती हैं?' : 'Can organisations contribute under CSR?' ?></h3>
          <p class="text-muted mb-0">
            <?= $isHi
                ? 'जी हाँ। भुगतान माध्यम में "सीएसआर अनुदान" चुनें अथवा औपचारिक समझौता-पत्र (MoU) व परियोजना रिपोर्ट हेतु हमारे पंजीकृत कार्यालय से संपर्क करें।'
                : 'Yes. Select "CSR Grant" under Payment Method or contact our registered office for formal MoU and project reporting.' ?>
          </p>
        </div>
        <div class="col-md-4">
          <h3 class="h6 fw-bold" style="color: #252525;"><?= $isHi ? 'मैं अपने पिछले दान का विवरण कहाँ देख सकता हूँ?' : 'Where can I view my donation history?' ?></h3>
          <p class="text-muted mb-0">
            <?php if ($isHi): ?>
              पंजीकृत दानकर्ता <a href="<?= View::e($app->url('login.php?portal=donor')) ?>">दानकर्ता पोर्टल</a> में लॉगिन कर अपनी रसीदें और अभियान अद्यतन देख सकते हैं।
            <?php else: ?>
              Registered donors can sign in via the <a href="<?= View::e($app->url('login.php?portal=donor')) ?>">Donor Portal</a> to access receipts and campaign updates.
            <?php endif; ?>
          </p>
        </div>
      </div>

      <div class="pt-3 mt-4 border-top d-flex flex-wrap gap-3 small">
        <a href="<?= View::e($app->url('index.php?page=about' . $langSuffix . '#sec-policies')) ?>" class="pub-link-arrow">
          <i class="bi bi-file-earmark-check me-1" aria-hidden="true"></i><span><?= $isHi ? 'न्यास नीतियाँ एवं वैधानिक जानकारी' : 'Trust Deed Policies &amp; Legal Disclosure' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=works' . $langSuffix . '#sec-research')) ?>" class="pub-link-arrow">
          <i class="bi bi-journal-text me-1" aria-hidden="true"></i><span><?= $isHi ? 'अध्याय 54 शोध एवं मुक्त प्रकाशन' : 'Chapter 54 Research &amp; Open Publications' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix . '#sec-awards')) ?>" class="pub-link-arrow">
          <i class="bi bi-award me-1" aria-hidden="true"></i><span><?= $isHi ? 'पुरस्कार एवं फेलोशिप' : 'Awards &amp; Fellowships' ?></span>
        </a>
      </div>
    </div>

    <!-- 9. Closing Impact Call to Action -->
    <div class="pub-cta-band p-4 p-lg-5 text-center reveal" id="sec-impact-cta">
      <span class="pub-kicker d-inline-block mb-2"><?= $isHi ? 'साझा भागीदारी' : 'Partner With Yuva Shakti' ?></span>
      <h2 class="pub-h2 mb-2"><?= $isHi ? 'शिक्षा, स्वास्थ्य और ग्रामीण विकास में सहभागी बनें' : 'Every Hour of Volunteering & Contribution Strengthens Communities' ?></h2>
      <p class="text-muted mx-auto mb-4" style="max-width: 64ch;">
        <?= $isHi
            ? 'उत्तर प्रदेश और भारत भर में हमारे स्वयंसेवक नेटवर्क से जुड़ें, युवा कौशल छात्रवृत्ति में सहयोग दें अथवा हमारे 73 प्रमाणित पाठ्यक्रम देखें।'
            : 'Join our volunteer network across Uttar Pradesh, sponsor youth digital &amp; skill scholarships, or explore our 73 accredited educational courses.' ?>
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="#sec-volunteer" class="btn-pub-navy">
          <i class="bi bi-person-hearts" aria-hidden="true"></i><span><?= $isHi ? 'स्वयंसेवक पंजीकरण' : 'Volunteer Registration' ?></span>
        </a>
        <a href="#sec-donate" class="btn-pub-gold">
          <i class="bi bi-heart-fill" aria-hidden="true"></i><span><?= $isHi ? 'अभियान में सहयोग करें' : 'Support a Campaign' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=programs' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-mortarboard" aria-hidden="true"></i><span><?= $isHi ? 'पाठ्यक्रम एवं कार्यक्रम देखें' : 'Explore Programs' ?></span>
        </a>
        <a href="<?= View::e($app->url('index.php?page=contact' . $langSuffix)) ?>" class="btn-pub-outline">
          <i class="bi bi-envelope" aria-hidden="true"></i><span><?= $isHi ? 'संपर्क करें' : 'Contact Foundation' ?></span>
        </a>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Subtle Parallax Hero Backdrop on Fine Pointer Desktops
    const pBg = document.getElementById('impactParallaxBg');
    if (pBg && !prefersReduced && window.innerWidth >= 992) {
      let ticking = false;
      window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(() => {
          const y = Math.min(80, Math.max(-20, window.scrollY * 0.16));
          pBg.style.setProperty('--impact-parallax', `${y}px`);
          ticking = false;
        });
      }, { passive: true });
    }

    // 2. Sticky Impact Subnav ScrollSpy
    const impLinks = Array.from(document.querySelectorAll('[data-imp-nav]'));
    const impSecIds = impLinks.map((a) => a.getAttribute('data-imp-nav')).filter(Boolean);
    const setImpActive = (id) => {
      impLinks.forEach((a) => a.classList.toggle('active', a.getAttribute('data-imp-nav') === id));
    };
    const secObs = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) setImpActive(en.target.id);
      });
    }, { rootMargin: '-145px 0px -55% 0px', threshold: 0.05 });
    impSecIds.forEach((id) => {
      const el = document.getElementById(id);
      if (el) secObs.observe(el);
    });

    // 3. Once-Only Animated Counters & Progress Bars on Scroll
    const animateCounter = (el) => {
      if (el.dataset.counted === '1') return;
      el.dataset.counted = '1';
      const target = Number(el.getAttribute('data-countup') || 0);
      const prefix = el.getAttribute('data-prefix') || '';
      const suffix = el.getAttribute('data-suffix') || '';
      if (prefersReduced || target <= 0) {
        el.textContent = prefix + target.toLocaleString('en-IN') + suffix;
        return;
      }
      const duration = 900;
      const start = performance.now();
      const tick = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(target * eased);
        el.textContent = prefix + current.toLocaleString('en-IN') + suffix;
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const metricObs = new IntersectionObserver((entries, observer) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        if (en.target.classList.contains('impact-counter')) {
          animateCounter(en.target);
        } else {
          const bar = en.target.querySelector('[data-animate-progress]');
          if (bar) {
            bar.style.width = bar.getAttribute('data-animate-progress') || '0%';
          }
        }
        observer.unobserve(en.target);
      });
    }, { threshold: 0.05 });

    document.querySelectorAll('.impact-counter').forEach((el) => metricObs.observe(el));
    document.querySelectorAll('[data-animate-progress]').forEach((bar) => {
      const box = bar.closest('.progress') || bar;
      metricObs.observe(box);
    });

    // 4. Interactive Project Outcomes Modal
    const ipModalEl = document.getElementById('impactProjectModal');
    const bsIpModal = (ipModalEl && window.bootstrap) ? new window.bootstrap.Modal(ipModalEl) : null;
    document.querySelectorAll('[data-project-card]').forEach((card) => {
      const openProj = () => {
        let p = null;
        try { p = JSON.parse(card.getAttribute('data-project-json') || '{}'); } catch (_) {}
        if (!p || !ipModalEl) return;
        document.getElementById('ipModalCode').textContent = p.code || '';
        document.getElementById('ipModalLocation').textContent = p.location || '';
        document.getElementById('ipModalTitle').textContent = p.title || '';
        document.getElementById('ipModalDesc').textContent = p.description || '';
        document.getElementById('ipModalStart').textContent = p.startDate || '';
        document.getElementById('ipModalStatus').textContent = p.status || 'active';
        document.getElementById('ipModalBudget').textContent = '₹' + Number(p.budget || 0).toLocaleString('en-IN');
        document.getElementById('ipModalSpent').textContent = '₹' + Number(p.spent || 0).toLocaleString('en-IN') + ` (${p.spentPct || 0}%)`;
        document.getElementById('ipModalReachText').textContent = `${Number(p.reached || 0).toLocaleString('en-IN')} / ${Number(p.target || 0).toLocaleString('en-IN')} (${p.pct || 0}%)`;
        const bar = document.getElementById('ipModalReachBar');
        if (bar) bar.style.width = `${p.pct || 0}%`;
        const img = document.getElementById('ipModalImg');
        if (img) {
          img.src = p.img || '';
          img.alt = p.title || 'Project';
        }
        bsIpModal?.show();
      };
      card.querySelector('.project-detail-trigger')?.addEventListener('click', (e) => {
        e.stopPropagation();
        openProj();
      });
    });

    // 5. Volunteer Form Handler (ngo.php preserved 100%)
    const isHiMode = <?= $isHi ? 'true' : 'false' ?>;
    window.YserfPublic?.bindJsonForm(
      'publicVolunteerForm',
      'vol-feedback',
      <?= json_encode($app->url('api.php?action=volunteer')) ?>,
      () => ({
        csrfToken: <?= json_encode($csrfToken) ?>,
        fullName: document.getElementById('vol-name').value,
        email: document.getElementById('vol-email').value,
        phone: document.getElementById('vol-phone').value,
        skills: document.getElementById('vol-skills').value,
        availability: document.getElementById('vol-avail').value,
        consentVerified: document.getElementById('vol-consent').checked
      }),
      {
        errorMessage: isHiMode ? 'आवेदन जमा करने में त्रुटि हुई। कृपया पुनः प्रयास करें।' : 'Submission failed.',
        onSuccess(box, data) {
          box.textContent = '';
          const strong = document.createElement('strong');
          strong.textContent = isHiMode ? 'आवेदन सफलतापूर्वक जमा हो गया! ' : 'Application Submitted! ';
          const code = document.createElement('code');
          code.textContent = data.reference || '';
          box.append(strong, document.createTextNode(isHiMode ? 'संदर्भ क्रमांक: ' : 'Reference: '), code);
        }
      }
    );

    // 6. Donation Form & Campaign Picker Handlers (donate.php preserved 100%)
    document.querySelectorAll('.don-preset-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const input = document.getElementById('don-amount');
        if (input) input.value = btn.getAttribute('data-amount') || '2500';
      });
    });

    document.querySelectorAll('.select-campaign-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = document.getElementById('don-campaign');
        const cid = btn.getAttribute('data-campaign-id');
        if (sel && cid) sel.value = cid;
        document.getElementById('donation-form-card')?.scrollIntoView({ behavior: 'smooth' });
      });
    });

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
        if (!resp.ok || !data.success) throw new Error(data.message || (isHiMode ? 'योगदान दर्ज करने में त्रुटि हुई।' : 'Contribution recording failed.'));
        thanks.classList.remove('d-none');
        thanks.textContent = '';
        const row = document.createElement('div');
        row.className = 'd-flex flex-wrap justify-content-between align-items-center gap-2';
        const infoDiv = document.createElement('div');
        const h5 = document.createElement('h5');
        h5.className = 'fw-bold mb-1';
        h5.textContent = (isHiMode ? 'हार्दिक धन्यवाद, ' : 'धन्यवाद / Thank You, ') + (data.donorName || '') + '!';
        const sub = document.createElement('div');
        sub.className = 'small';
        const codeEl = document.createElement('code');
        codeEl.textContent = data.serial || '';
        sub.append(
          document.createTextNode(isHiMode ? 'रसीद क्रमांक: ' : 'Receipt Serial: '),
          codeEl,
          document.createTextNode((isHiMode ? ' • राशि: ₹' : ' • Amount: ₹') + Number(data.amount || 0).toLocaleString('en-IN'))
        );
        infoDiv.append(h5, sub);
        const link = document.createElement('a');
        link.className = 'btn btn-sm btn-primary';
        link.href = <?= json_encode($app->url('index.php?page=impact' . $langSuffix . '&serial=')) ?> + encodeURIComponent(data.serial || '') + '#sec-verify';
        link.textContent = isHiMode ? 'रसीद सत्यापित करें' : 'Verify Receipt';
        row.append(infoDiv, link);
        thanks.appendChild(row);
        thanks.scrollIntoView({ behavior: 'smooth', block: 'center' });
        this.reset();
      } catch (err) {
        box.className = 'alert alert-danger';
        box.textContent = err.message;
      }
    });
  });
</script>
