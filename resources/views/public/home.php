<?php

use Yserf\Core\App;
use Yserf\Core\Translator;
use Yserf\Core\View;

$app = App::get();
$isHi = Translator::isHindi();
$homeSections = $homeSections ?? [];
$orgSettings = $orgSettings ?? [];
$regOffice = $orgSettings['reg_office'] ?? 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh';
$contactEmail = $orgSettings['contact_email'] ?? 'info@yserf.org';
$contactPhone = $orgSettings['contact_phone'] ?? '+91 98390 00001';
$statutoryStatus = $orgSettings['statutory_status'] ?? 'TBC';
?>
<?php foreach ($homeSections as $sec):
  $key = (string) $sec['section_key'];
  $badge = Translator::bi((string) ($sec['badge_en'] ?? ''), $sec['badge_hi'] ?? null);
  $title = Translator::bi((string) ($sec['title_en'] ?? ''), $sec['title_hi'] ?? null);
  $subtitle = Translator::bi((string) ($sec['subtitle_en'] ?? ''), $sec['subtitle_hi'] ?? null);
  $body = Translator::bi((string) ($sec['body_en'] ?? ''), $sec['body_hi'] ?? null);
  $cta1Text = Translator::bi((string) ($sec['cta_primary_text_en'] ?? ''), $sec['cta_primary_text_hi'] ?? null);
  $cta1Url = (string) ($sec['cta_primary_url'] ?? 'index.php');
  $cta2Text = Translator::bi((string) ($sec['cta_secondary_text_en'] ?? ''), $sec['cta_secondary_text_hi'] ?? null);
  $cta2Url = (string) ($sec['cta_secondary_url'] ?? 'index.php');
  $imgPath = (string) ($sec['image_path'] ?? '');
?>

<?php if ($key === 'hero'): ?>
  <section class="yserf-hero py-4 py-lg-5" id="sec-hero">
    <img src="<?= View::e($app->url($imgPath ?: 'assets/images/hero/education-banner.webp')) ?>" alt="<?= View::e($title) ?>" class="yserf-hero-bg hero-animate-bg">
    <div class="yserf-hero-overlay"></div>
    <div class="container-fluid px-3 px-lg-4 yserf-hero-content py-3 py-lg-4">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <?php if ($badge !== ''): ?>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-25 text-warning small fw-semibold mb-3 hero-fade-1">
              <span class="rounded-circle bg-success d-inline-block flex-shrink-0" style="width:8px;height:8px;"></span>
              <span><?= View::e($badge) ?></span>
            </div>
          <?php endif; ?>
          <h1 class="fw-bolder mb-3 hero-fade-2"><?= View::e($title) ?></h1>
          <p class="lead text-light opacity-90 mb-4 hero-fade-3" style="font-size: clamp(0.95rem, 1.3vw, 1.15rem);"><?= View::e($body) ?></p>
          <div class="d-flex flex-wrap gap-2 hero-fade-3">
            <?php if ($cta1Text !== ''): ?>
              <a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-gold">
                <i class="bi bi-compass"></i><span><?= View::e($cta1Text) ?> (<?= (int) $stats['courses'] ?>)</span>
              </a>
            <?php endif; ?>
            <?php if ($cta2Text !== ''): ?>
              <a href="<?= View::e($app->url($cta2Url)) ?>" class="btn btn-light fw-bold">
                <i class="bi bi-pencil-square"></i><span><?= View::e($cta2Text) ?></span>
              </a>
            <?php endif; ?>
            <a href="<?= View::e($app->url('index.php?page=about')) ?>" class="btn btn-outline-light fw-semibold">
              <span><?= View::e(Translator::get('cta_learn_more')) ?></span>
            </a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="row g-3">
            <div class="col-6"><div class="hero-stat-card h-100"><div class="small text-light opacity-75"><?= $isHi ? 'पंजीकृत विद्यार्थी' : 'Enrolled Students' ?></div><div class="fs-2 fw-bolder text-white mt-1" data-counter="<?= (int) $stats['students'] ?>"><?= (int) $stats['students'] ?></div><div class="small text-warning mt-1"><i class="bi bi-person-vcard me-1"></i>QR Verified ERP</div></div></div>
            <div class="col-6"><div class="hero-stat-card h-100"><div class="small text-light opacity-75"><?= $isHi ? 'सक्रिय पाठ्यक्रम' : 'Courses & Programs' ?></div><div class="fs-2 fw-bolder text-white mt-1" data-counter="<?= (int) $stats['courses'] ?>"><?= (int) $stats['courses'] ?></div><div class="small text-info mt-1"><i class="bi bi-book me-1"></i>8 Specialised Tracks</div></div></div>
            <div class="col-6"><div class="hero-stat-card h-100"><div class="small text-light opacity-75"><?= $isHi ? 'जारी दस्तावेज़' : 'Issued Certificates' ?></div><div class="fs-2 fw-bolder text-white mt-1" data-counter="<?= (int) $stats['documents'] ?>"><?= (int) $stats['documents'] ?></div><div class="small text-success mt-1"><i class="bi bi-patch-check me-1"></i>Registry Verified</div></div></div>
            <div class="col-6"><div class="hero-stat-card h-100"><div class="small text-light opacity-75"><?= $isHi ? 'सत्यापित दान राशि' : 'Verified Donations' ?></div><div class="fs-2 fw-bolder text-white mt-1" data-counter="<?= (int) round($stats['donations']) ?>" data-prefix="₹">₹<?= number_format((float) $stats['donations']) ?></div><div class="small text-warning mt-1"><i class="bi bi-receipt me-1"></i>80G Receipt Ledger</div></div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php if (!empty($announcements)): ?>
    <section class="bg-white border-bottom py-2.5 px-3 px-lg-4">
      <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 small min-w-0">
          <span class="badge bg-yserf-navy text-yserf-gold flex-shrink-0"><i class="bi bi-megaphone-fill me-1"></i><?= $isHi ? 'सूचना' : 'Notice' ?></span>
          <span class="fw-semibold text-dark"><?= View::e(Translator::bi($announcements[0]['title_en'], $announcements[0]['title_hi'])) ?></span>
        </div>
        <a href="<?= View::e($app->url('index.php?page=verify')) ?>" class="small fw-bold text-decoration-none text-yserf-navy flex-shrink-0">
          <?= $isHi ? 'दस्तावेज़ सत्यापित करें' : 'Verify Serial / QR' ?> <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </section>
  <?php endif; ?>

<?php elseif ($key === 'about'): ?>
  <section class="py-5 bg-white border-bottom" id="sec-about">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="row g-4 align-items-center">
        <div class="col-lg-5">
          <div class="yserf-card border-0 shadow">
            <div class="yserf-card-img-wrap" style="aspect-ratio: 4/3;">
              <img src="<?= View::e($app->url($imgPath ?: 'assets/images/about/foundation-library.webp')) ?>" alt="<?= View::e($title) ?>" loading="lazy">
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <span class="section-eyebrow mb-2"><i class="bi bi-bank2"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-3"><?= View::e($title) ?></h2>
          <p class="text-muted mb-2"><?= View::e($body) ?></p>
          <?php if ($subtitle !== ''): ?><p class="small text-muted mb-3"><?= View::e($subtitle) ?></p><?php endif; ?>
          <div class="p-3 rounded-3 bg-light border small mb-4">
            <strong class="text-yserf-navy"><i class="bi bi-shield-check text-yserf-gold me-1"></i><?= $isHi ? 'वैधानिक स्थिति:' : 'Statutory Registry:' ?></strong>
            <span class="text-muted"><?= View::e($statutoryStatus) ?></span>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($cta1Text !== ''): ?>
              <a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-primary btn-sm"><span><?= View::e($cta1Text) ?></span> <i class="bi bi-arrow-right"></i></a>
            <?php endif; ?>
            <?php if ($cta2Text !== ''): ?>
              <a href="<?= View::e($app->url($cta2Url)) ?>" class="btn btn-outline-secondary btn-sm"><?= View::e($cta2Text) ?></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($key === 'vision_mission'): ?>
  <section class="py-5" id="sec-vision">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="motto-banner p-3 p-md-4 text-center mb-4">
        <div class="small fw-bold text-uppercase text-yserf-saffron mb-1"><?= View::e($badge) ?></div>
        <div class="h5 fw-bold text-yserf-navy mb-1"><?= View::e($title) ?></div>
        <div class="small fw-semibold text-muted"><?= View::e($subtitle) ?></div>
      </div>
      <div class="row g-4">
        <?php foreach ($sec['items'] ?? [] as $card): ?>
          <div class="col-md-4">
            <div class="yserf-card p-4 h-100 d-flex flex-column">
              <div class="kpi-icon tone-<?= View::e($card['tone'] ?: 'navy') ?> mb-3"><i class="bi <?= View::e($card['icon'] ?: 'bi-stars') ?>"></i></div>
              <span class="section-eyebrow mb-1"><?= View::e(Translator::bi((string) $card['subtitle_en'], $card['subtitle_hi'])) ?></span>
              <h4 class="fw-bold text-yserf-navy mb-2"><?= View::e(Translator::bi($card['title_en'], $card['title_hi'])) ?></h4>
              <p class="small text-muted mb-0 mt-auto"><?= View::e(Translator::bi((string) $card['body_en'], $card['body_hi'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'departments'): ?>
  <section class="py-5 bg-white border-top border-bottom" id="sec-departments">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-diagram-3-fill"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-outline-primary btn-sm fw-semibold"><?= View::e($cta1Text) ?></a><?php endif; ?>
          <?php if ($cta2Text !== ''): ?><a href="<?= View::e($app->url($cta2Url)) ?>" class="btn btn-yserf-primary btn-sm"><?= View::e($cta2Text) ?></a><?php endif; ?>
        </div>
      </div>
      <div class="row g-4 mb-4">
        <?php foreach (array_slice($departments, 0, 6) as $dept): ?>
          <div class="col-md-6 col-xl-4">
            <div class="yserf-card h-100 d-flex flex-column">
              <div class="yserf-card-img-wrap">
                <img src="<?= View::e($app->url($dept['image_path'] ?: 'assets/images/departments/education.webp')) ?>" alt="<?= View::e($dept['name_en']) ?>" loading="lazy">
              </div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= View::e($dept['cluster_group']) ?></span>
                  <small class="text-muted font-monospace"><?= View::e($dept['code']) ?></small>
                </div>
                <h5 class="fw-bold text-yserf-navy mb-1"><?= View::e(Translator::bi($dept['name_en'], $dept['name_hi'])) ?></h5>
                <p class="small text-muted flex-grow-1 mb-3"><?= View::e($dept['summary_en']) ?></p>
                <a href="<?= View::e($app->url('index.php?page=departments#dept-' . $dept['code'])) ?>" class="small fw-bold text-decoration-none text-yserf-navy">
                  <?= $isHi ? 'विभाग देखें' : 'Explore Department' ?> <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="row g-3">
        <?php foreach ($institutions as $inst): ?>
          <div class="col-sm-6 col-xl">
            <a href="<?= View::e($app->url('index.php?page=institutions#' . $inst['pillar'])) ?>" class="yserf-card d-block p-3 text-decoration-none h-100">
              <div class="small fw-bold text-yserf-saffron text-uppercase mb-1"><?= View::e($inst['pillar']) ?></div>
              <div class="fw-bold text-yserf-navy small mb-1"><?= View::e(Translator::bi($inst['name_en'], $inst['name_hi'])) ?></div>
              <div class="text-muted" style="font-size:0.78rem;"><?= View::e($inst['location']) ?></div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'courses'): ?>
  <section class="py-5" id="sec-courses">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-mortarboard-fill"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <?php if ($cta1Text !== ''): ?>
          <a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-primary btn-sm"><span><?= View::e($cta1Text) ?></span> <i class="bi bi-arrow-right"></i></a>
        <?php endif; ?>
      </div>
      <div class="row g-4">
        <?php
        $featuredCourses = [];
        $seenCats = [];
        foreach ($courses as $c) {
            if (!isset($seenCats[$c['category_en']])) {
                $seenCats[$c['category_en']] = true;
                $featuredCourses[] = $c;
                if (count($featuredCourses) >= 6) break;
            }
        }
        foreach ($featuredCourses as $course): ?>
          <div class="col-md-6 col-xl-4">
            <div class="yserf-card h-100 d-flex flex-column">
              <div class="yserf-card-img-wrap">
                <img src="<?= View::e($app->url($course['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($course['title_en']) ?>" loading="lazy">
              </div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <span class="badge bg-success-subtle text-success border border-success-subtle align-self-start mb-2"><?= View::e(Translator::bi($course['category_en'], $course['category_hi'])) ?></span>
                <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e($course['title_en']) ?></h5>
                <div class="small text-muted mb-3 d-grid gap-1">
                  <div><i class="bi bi-clock me-1 text-yserf-gold"></i><strong><?= $isHi ? 'अवधि:' : 'Duration:' ?></strong> <?= View::e($course['duration']) ?></div>
                  <div><i class="bi bi-person-check me-1 text-yserf-gold"></i><strong><?= $isHi ? 'पात्रता:' : 'Eligibility:' ?></strong> <?= View::e($course['eligibility']) ?></div>
                </div>
                <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                  <span class="fw-bolder text-yserf-navy">₹<?= number_format((float) $course['fees']) ?></span>
                  <a href="<?= View::e($app->url('index.php?page=admissions&course_id=' . (int) $course['id'])) ?>" class="btn btn-yserf-primary btn-sm"><?= View::e(Translator::get('cta_apply_now')) ?></a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'research'): ?>
  <section class="py-5 bg-white border-top border-bottom" id="sec-research">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="row g-4 align-items-center mb-4">
        <div class="col-lg-5">
          <div class="yserf-card border-0 shadow-sm"><div class="yserf-card-img-wrap"><img src="<?= View::e($app->url($imgPath ?: 'assets/images/research/research-lab.webp')) ?>" alt="<?= View::e($title) ?>" loading="lazy"></div></div>
        </div>
        <div class="col-lg-7">
          <span class="section-eyebrow mb-1"><i class="bi bi-journal-richtext"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-2"><?= View::e($title) ?></h2>
          <p class="small text-muted mb-3"><?= View::e($body) ?></p>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-primary btn-sm"><?= View::e($cta1Text) ?></a><?php endif; ?>
            <?php if ($cta2Text !== ''): ?><a href="<?= View::e($app->url($cta2Url)) ?>" class="btn btn-outline-secondary btn-sm"><?= View::e($cta2Text) ?></a><?php endif; ?>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <?php foreach (array_slice($research, 0, 3) as $paper): ?>
          <div class="col-md-4">
            <div class="yserf-card p-4 h-100 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <span class="badge bg-yserf-navy text-white"><?= View::e($paper['category']) ?></span>
                <small class="font-monospace text-muted"><?= View::e($paper['publication_serial'] ?: $paper['submission_ref']) ?></small>
              </div>
              <h6 class="fw-bold text-yserf-navy mb-2"><?= View::e($paper['title']) ?></h6>
              <p class="small text-muted flex-grow-1 mb-2"><?= View::e($paper['abstract']) ?></p>
              <div class="small text-dark fw-semibold pt-2 border-top"><?= View::e($paper['authors']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'events'): ?>
  <section class="py-5" id="sec-events">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-calendar-event-fill"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-primary btn-sm"><span><?= View::e($cta1Text) ?></span> <i class="bi bi-arrow-right"></i></a><?php endif; ?>
      </div>
      <div class="row g-4">
        <?php foreach (array_slice($events, 0, 3) as $evt): ?>
          <div class="col-md-6 col-xl-4">
            <div class="yserf-card h-100 d-flex flex-column">
              <div class="yserf-card-img-wrap"><img src="<?= View::e($app->url($evt['image_path'] ?: 'assets/images/events/conference-fdp.webp')) ?>" alt="<?= View::e($evt['title_en']) ?>" loading="lazy"></div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle text-uppercase"><?= View::e($evt['event_type']) ?></span>
                  <span class="badge bg-success-subtle text-success"><?= (int) $evt['seats_available'] ?> <?= $isHi ? 'सीटें' : 'Seats Left' ?></span>
                </div>
                <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e(Translator::bi($evt['title_en'], $evt['title_hi'])) ?></h5>
                <div class="small text-muted d-grid gap-1 mb-3">
                  <div><i class="bi bi-calendar3 me-1"></i><?= View::e($evt['schedule_text']) ?></div>
                  <div><i class="bi bi-geo-alt me-1"></i><?= View::e($evt['venue']) ?></div>
                </div>
                <a href="<?= View::e($app->url('index.php?page=events#event-' . (int) $evt['id'])) ?>" class="btn btn-outline-primary btn-sm mt-auto align-self-start"><?= $isHi ? 'सीट आरक्षित करें' : 'Register Now' ?></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'ngo'): ?>
  <section class="py-5 bg-white border-top border-bottom" id="sec-ngo">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-heart-pulse-fill"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-green btn-sm"><i class="bi bi-person-hearts"></i><span><?= View::e($cta1Text) ?></span></a><?php endif; ?>
      </div>
      <div class="row g-4">
        <?php foreach ($ngoProjects as $proj):
          $pct = $proj['beneficiaries_target'] > 0 ? min(100, round(($proj['beneficiaries_reached'] / $proj['beneficiaries_target']) * 100)) : 0;
        ?>
          <div class="col-md-6 col-xl-4">
            <div class="yserf-card h-100 d-flex flex-column">
              <div class="yserf-card-img-wrap"><img src="<?= View::e($app->url($proj['image_path'] ?: 'assets/images/ngo/community-development.webp')) ?>" alt="<?= View::e($proj['title_en']) ?>" loading="lazy"></div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <div class="small text-yserf-green fw-bold mb-1"><i class="bi bi-geo-alt-fill me-1"></i><?= View::e($proj['location']) ?></div>
                <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e(Translator::bi($proj['title_en'], $proj['title_hi'])) ?></h5>
                <p class="small text-muted flex-grow-1"><?= View::e($proj['description_en']) ?></p>
                <div class="mt-3">
                  <div class="d-flex justify-content-between small fw-semibold mb-1"><span><?= $isHi ? 'लाभार्थी पहुंच' : 'Beneficiaries Reached' ?></span><span><?= (int) $proj['beneficiaries_reached'] ?> / <?= (int) $proj['beneficiaries_target'] ?></span></div>
                  <div class="progress" style="height:7px;"><div class="progress-bar bg-success" style="width: <?= $pct ?>%"></div></div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'awards'): ?>
  <section class="py-5" id="sec-awards">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="row g-4 align-items-center">
        <div class="col-lg-5">
          <div class="yserf-card border-0 shadow-sm"><div class="yserf-card-img-wrap" style="aspect-ratio: 4/3;"><img src="<?= View::e($app->url($imgPath ?: 'assets/images/awards/awards-ceremony.webp')) ?>" alt="<?= View::e($title) ?>" loading="lazy"></div></div>
        </div>
        <div class="col-lg-7">
          <span class="section-eyebrow mb-1"><i class="bi bi-trophy-fill"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-2"><?= View::e($title) ?></h2>
          <p class="small text-muted mb-3"><?= View::e($body) ?></p>
          <div class="row g-2 mb-4">
            <?php foreach (array_slice($awardees, 0, 2) as $awd): ?>
              <div class="col-sm-6">
                <div class="p-3 rounded-3 bg-white border shadow-sm h-100">
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1"><?= View::e(Translator::bi($awd['category_en'], $awd['category_hi'])) ?></span>
                  <div class="fw-bold text-yserf-navy small"><?= View::e($awd['nominee_name']) ?></div>
                  <div class="text-muted" style="font-size:0.78rem;"><?= View::e($awd['citation']) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-gold btn-sm"><i class="bi bi-award"></i><span><?= View::e($cta1Text) ?></span></a><?php endif; ?>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($key === 'gallery'): ?>
  <section class="py-5 bg-white border-top border-bottom" id="sec-gallery">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-images"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-outline-primary btn-sm"><?= View::e($cta1Text) ?></a><?php endif; ?>
      </div>
      <div class="row g-3">
        <?php foreach (array_slice($galleryPosts, 0, 6) as $g): ?>
          <div class="col-sm-6 col-lg-4">
            <div class="gallery-tile" role="button" tabindex="0" data-gallery-src="<?= View::e($app->url($g['image_path'])) ?>" data-gallery-title="<?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?>" data-gallery-caption="<?= View::e(Translator::bi($g['summary_en'], $g['summary_hi'])) ?>">
              <img src="<?= View::e($app->url($g['image_path'])) ?>" alt="<?= View::e($g['title_en']) ?>" loading="lazy">
              <div class="gallery-tile-caption"><div class="small fw-bold"><?= View::e(Translator::bi($g['title_en'], $g['title_hi'])) ?></div><div style="font-size:0.74rem;" class="opacity-75"><?= View::e($g['category']) ?></div></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'donations'): ?>
  <section class="py-5 bg-yserf-navy text-white" id="sec-donations">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-gift-fill me-1"></i><?= View::e($badge) ?></span>
          <h2 class="fw-extrabold mb-3"><?= View::e($title) ?></h2>
          <p class="text-light opacity-75 mb-4"><?= View::e($body) ?></p>
          <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-yserf-gold"><i class="bi bi-heart-fill"></i><span><?= View::e($cta1Text) ?></span></a><?php endif; ?>
        </div>
        <div class="col-lg-6">
          <div class="row g-3">
            <?php foreach ($campaigns as $cmp):
              $goal = max(1, (float) $cmp['goal_amount']);
              $pct = min(100, round(((float) $cmp['raised_amount'] / $goal) * 100));
            ?>
              <div class="col-12">
                <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-15">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <strong class="text-white"><?= View::e(Translator::bi($cmp['title_en'], $cmp['title_hi'])) ?></strong>
                    <span class="small text-yserf-gold fw-bold">₹<?= number_format((float) $cmp['raised_amount']) ?> / ₹<?= number_format($goal) ?></span>
                  </div>
                  <div class="progress bg-dark" style="height:7px;"><div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($key === 'news'): ?>
  <section class="py-5 bg-white border-bottom" id="sec-news">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow"><i class="bi bi-newspaper"></i> <?= View::e($badge) ?></span>
          <h2 class="fw-extrabold text-yserf-navy mb-0 mt-1"><?= View::e($title) ?></h2>
        </div>
        <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-outline-primary btn-sm"><?= View::e($cta1Text) ?></a><?php endif; ?>
      </div>
      <div class="row g-4">
        <?php foreach (array_slice($newsPosts, 0, 3) as $post): ?>
          <div class="col-md-4">
            <div class="yserf-card h-100 d-flex flex-column">
              <div class="yserf-card-img-wrap"><img src="<?= View::e($app->url($post['image_path'] ?: 'assets/images/courses/it-classroom.webp')) ?>" alt="<?= View::e($post['title_en']) ?>" loading="lazy"></div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <div class="d-flex justify-content-between small text-muted mb-2"><span class="fw-bold text-yserf-green"><?= View::e($post['category']) ?></span><span><i class="bi bi-calendar3 me-1"></i><?= View::e($post['published_at']) ?></span></div>
                <h5 class="fw-bold text-yserf-navy mb-2"><?= View::e(Translator::bi($post['title_en'], $post['title_hi'])) ?></h5>
                <p class="small text-muted flex-grow-1 mb-3"><?= View::e(Translator::bi($post['summary_en'], $post['summary_hi'])) ?></p>
                <a href="<?= View::e($app->url('index.php?page=gallery')) ?>" class="small fw-bold text-decoration-none text-yserf-navy mt-auto"><?= $isHi ? 'विस्तार से पढ़ें' : 'Read More' ?> <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($key === 'contact'): ?>
  <section class="py-5" id="sec-contact">
    <div class="container-fluid px-3 px-lg-4 reveal">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-5">
          <div class="yserf-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
              <span class="section-eyebrow mb-2"><i class="bi bi-geo-alt-fill"></i> <?= View::e($badge) ?></span>
              <h2 class="fw-extrabold text-yserf-navy mb-3"><?= View::e($title) ?></h2>
              <p class="small text-muted mb-4"><?= View::e($body) ?></p>
              <div class="d-grid gap-3 small">
                <div class="d-flex gap-2.5"><i class="bi bi-geo-alt-fill text-yserf-saffron fs-5"></i><div><strong>Registered Office:</strong><br><?= View::e($regOffice) ?></div></div>
                <div class="d-flex gap-2.5"><i class="bi bi-envelope-fill text-yserf-gold fs-5"></i><div><strong>Email:</strong><br><?= View::e($contactEmail) ?></div></div>
                <div class="d-flex gap-2.5"><i class="bi bi-telephone-fill text-yserf-green fs-5"></i><div><strong>Phone:</strong><br><?= View::e($contactPhone) ?></div></div>
              </div>
            </div>
            <div class="pt-4 mt-4 border-top d-flex flex-wrap gap-2">
              <?php if ($cta1Text !== ''): ?><a href="<?= View::e($app->url($cta1Url)) ?>" class="btn btn-outline-primary btn-sm"><?= View::e($cta1Text) ?></a><?php endif; ?>
              <?php if ($cta2Text !== ''): ?><a href="<?= View::e($app->url($cta2Url)) ?>" class="btn btn-outline-secondary btn-sm"><?= View::e($cta2Text) ?></a><?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="yserf-card p-4 h-100">
            <h4 class="fw-bold text-yserf-navy mb-3"><?= $isHi ? 'ऑनलाइन पूछताछ भेजें' : 'Send an Institutional Enquiry' ?></h4>
            <form id="homeContactForm" class="row g-3">
              <div class="col-sm-6"><label for="hc-name" class="form-label small fw-bold">Your Name *</label><input type="text" id="hc-name" class="form-control" required placeholder="Full Name"></div>
              <div class="col-sm-6"><label for="hc-email" class="form-label small fw-bold">Email Address *</label><input type="email" id="hc-email" class="form-control" required placeholder="you@example.org"></div>
              <div class="col-sm-6"><label for="hc-phone" class="form-label small fw-bold">Phone</label><input type="tel" id="hc-phone" class="form-control" placeholder="+91 98390 00000"></div>
              <div class="col-sm-6"><label for="hc-subject" class="form-label small fw-bold">Subject *</label><input type="text" id="hc-subject" class="form-control" required placeholder="Admissions / Research / CSR"></div>
              <div class="col-12"><label for="hc-message" class="form-label small fw-bold">Message *</label><textarea id="hc-message" rows="3" class="form-control" required placeholder="How can YSERF assist you?"></textarea></div>
              <div class="col-12"><div id="hc-feedback" class="alert d-none mb-2" role="alert"></div><button type="submit" class="btn btn-yserf-primary"><i class="bi bi-send"></i><span>Submit Enquiry</span></button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>
<?php endforeach; ?>

<script>
  document.getElementById('homeContactForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('hc-feedback');
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    box.className = 'alert d-none mb-2';
    try {
      const resp = await fetch(<?= json_encode($app->url('api.php?action=enquiry')) ?>, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          csrfToken: <?= json_encode($csrfToken) ?>,
          name: document.getElementById('hc-name').value,
          email: document.getElementById('hc-email').value,
          phone: document.getElementById('hc-phone').value,
          subject: document.getElementById('hc-subject').value,
          message: document.getElementById('hc-message').value
        })
      });
      const data = await resp.json();
      if (!resp.ok || !data.success) throw new Error(data.message || 'Unable to send enquiry.');
      box.className = 'alert alert-success mb-2';
      box.textContent = data.message;
      this.reset();
    } catch (err) {
      box.className = 'alert alert-danger mb-2';
      box.textContent = err.message;
    } finally {
      btn.disabled = false;
    }
  });
</script>
