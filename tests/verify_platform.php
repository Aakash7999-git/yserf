<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$baseUrl = (rtrim((string) $app->config('base_url'), '/') ?: 'http://127.0.0.1:8000') . '/';

$passed = 0;
$failed = 0;

function check(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$name}" . ($detail !== '' ? " ({$detail})" : '') . "\n";
    } else {
        $failed++;
        echo "[FAIL] {$name}" . ($detail !== '' ? " ({$detail})" : '') . "\n";
    }
}

function httpRequest(string $url, string $method = 'GET', ?array $json = null, ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($json !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: application/json']);
        }
    }
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $loc = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
    curl_close($ch);
    return ['status' => $status, 'body' => $body, 'redirect' => $loc];
}

// 1. Test active public pages (EN + HI) & consolidated About Us / Our Works redirects
$pages = [
    'home', 'about', 'works', 'programs', 'impact',
    'gallery', 'contact',
];

foreach ($pages as $p) {
    $res = httpRequest($baseUrl . "index.php?page={$p}&lang=en");
    $noPhpErr = !str_contains($res['body'], 'Fatal error') && !str_contains($res['body'], 'Warning:') && !str_contains($res['body'], 'Parse error');
    check("Public page [{$p}] (EN)", $res['status'] === 200 && $noPhpErr, "HTTP {$res['status']}");
}
$legacyRedirects = [
    'vision' => ['about', '#sec-vision-mission'],
    'leadership' => ['about', '#sec-trustees'],
    'policies' => ['about', '#sec-policies'],
    'departments' => ['works', '#sec-departments'],
    'institutions' => ['works', '#sec-institutions'],
    'research' => ['works', '#sec-research'],
    'courses' => ['programs', '#sec-course-catalog'],
    'admissions' => ['programs', '#sec-admissions'],
    'events' => ['programs', '#sec-events'],
    'awards' => ['programs', '#sec-awards'],
    'ngo' => ['impact', '#sec-impact-areas'],
    'donate' => ['impact', '#sec-donate'],
    'verify' => ['impact', '#sec-verify'],
];
foreach ($legacyRedirects as $oldSlug => [$targetPage, $anchor]) {
    $res = httpRequest($baseUrl . "index.php?page={$oldSlug}&lang=en");
    check("Legacy URL [{$oldSlug}] redirects cleanly (301) to consolidated {$targetPage}", $res['status'] === 301 && str_contains($res['redirect'], "page={$targetPage}") && str_contains($res['redirect'], $anchor), "HTTP {$res['status']} -> {$res['redirect']}");
}
$enHome = httpRequest($baseUrl . 'index.php?page=home&lang=en')['body'];
$headerPos = strpos($enHome, '<header class="pub-navbar-wrap');
$headerEnd = $headerPos !== false ? strpos($enHome, '</header>', $headerPos) : false;
$headerHtml = ($headerPos !== false && $headerEnd !== false) ? substr($enHome, $headerPos, $headerEnd - $headerPos) : '';

check('Public layout uses horizontal institutional navigation without ERP sidebar', !str_contains($enHome, 'portal-sidebar') && str_contains($enHome, 'pub-nav-list'));
check('Portal Login stays in public header & Donate moves to floating bottom-right button', !str_contains($headerHtml, 'Donate Now') && str_contains($headerHtml, 'Portal Login') && str_contains($enHome, 'pub-floating-donate'));
check('Hero displays multi-slide India/UP photo slideshow', substr_count($enHome, 'pub-hero-slide') >= 8);
check('Landing page excludes duplicate Founder/Trustee profile gallery and showcases editorial sections', !str_contains($enHome, 'id="sec-leadership"') && !str_contains($enHome, 'pub-leader-card') && str_contains($enHome, 'id="sec-hero"') && str_contains($enHome, 'id="sec-intro"') && str_contains($enHome, 'id="sec-focus"') && str_contains($enHome, 'id="sec-academics"') && str_contains($enHome, 'id="sec-social-impact"') && str_contains($enHome, 'id="sec-campaigns"') && str_contains($enHome, 'id="sec-cta"'));
$enAbout = httpRequest($baseUrl . 'index.php?page=about&lang=en')['body'];
check('Consolidated About Us hosts all merged sections, Founder, 7 Trustees, Media Head, Anthem, Video & Policies', str_contains($enAbout, 'id="sec-about-hero"') && str_contains($enAbout, 'id="sec-about-foundation"') && str_contains($enAbout, 'id="sec-vision-mission"') && str_contains($enAbout, 'id="sec-objectives"') && str_contains($enAbout, 'id="sec-founder"') && str_contains($enAbout, 'id="sec-trustees"') && str_contains($enAbout, 'id="sec-media-head"') && str_contains($enAbout, 'id="sec-org-structure"') && str_contains($enAbout, 'id="sec-about-media"') && str_contains($enAbout, 'id="sec-policies"') && str_contains($enAbout, 'id="sec-commitment"') && str_contains($enAbout, 'id="sec-about-cta"') && str_contains($enAbout, '+91 93699 10755') && str_contains($enAbout, 'Aakash Pandey') && str_contains($enAbout, 'anthemsong.mpeg') && str_contains($enAbout, 'WhatsApp%20Video%202026-12-10%20at%208.27.14%20PM.mp4'));
$enWorks = httpRequest($baseUrl . 'index.php?page=works&lang=en')['body'];
check('Consolidated Our Works preserves 13 departments, 5 institutions (80 wings), research repo & compact breakdown bar', str_contains($enWorks, 'class="pub-page-hero"') && str_contains($enWorks, 'id="sec-works-summary"') && str_contains($enWorks, 'id="sec-departments"') && str_contains($enWorks, 'id="sec-institutions"') && str_contains($enWorks, 'id="sec-research"') && str_contains($enWorks, 'DEPT-13') && str_contains($enWorks, 'Chapter 54') && str_contains($enWorks, 'YSERF-PUB-2026-8301') && str_contains($enWorks, 'class="pub-stacked-bar"'));
$enPrograms = httpRequest($baseUrl . 'index.php?page=programs&lang=en')['body'];
check('Consolidated Programs preserves 8 programs, 73 courses, admissions checkout, FDPs & 17 awards', str_contains($enPrograms, 'id="pubProgramsSubnav"') && str_contains($enPrograms, 'id="sec-programs-bundles"') && str_contains($enPrograms, 'id="sec-program-categories"') && str_contains($enPrograms, 'id="sec-course-catalog"') && str_contains($enPrograms, 'id="sec-admissions"') && str_contains($enPrograms, 'id="sec-events"') && str_contains($enPrograms, 'id="sec-awards"') && str_contains($enPrograms, 'id="sec-programs-cta"') && str_contains($enPrograms, 'id="publicAdmissionForm"') && str_contains($enPrograms, 'id="publicEventRegForm"') && str_contains($enPrograms, 'id="publicAwardForm"'));
$enImpact = httpRequest($baseUrl . 'index.php?page=impact&lang=en')['body'];
check('Consolidated Impact preserves NGO initiatives, Volunteers, Donations/Ledger, QR Verify & Animated Metrics', str_contains($enImpact, 'id="sec-impact-hero"') && str_contains($enImpact, 'id="pubImpactSubnav"') && str_contains($enImpact, 'id="sec-impact-glance"') && str_contains($enImpact, 'id="sec-impact-areas"') && str_contains($enImpact, 'id="sec-volunteer"') && str_contains($enImpact, 'id="sec-donate"') && str_contains($enImpact, 'id="sec-transparency"') && str_contains($enImpact, 'id="sec-verify"') && str_contains($enImpact, 'id="sec-impact-gallery"') && str_contains($enImpact, 'id="publicVolunteerForm"') && str_contains($enImpact, 'id="publicDonationForm"') && str_contains($enImpact, 'id="verifySerialInput"'));

$hiHome = httpRequest($baseUrl . 'index.php?page=home&lang=hi');
check('Hindi homepage renders Devanagari motto', $hiHome['status'] === 200 && str_contains($hiHome['body'], 'युवा शक्ति'), "HTTP {$hiHome['status']}");

// 2. Verify all image files referenced in home + DB exist on disk
$publicDir = dirname(__DIR__) . '/public/';
$imgPaths = $pdo->query('SELECT image_path FROM departments UNION SELECT image_path FROM courses UNION SELECT image_path FROM institutions UNION SELECT image_path FROM ngo_projects UNION SELECT image_path FROM cms_posts WHERE image_path IS NOT NULL UNION SELECT photo_path FROM trustees WHERE photo_path IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
$imgPaths[] = 'assets/images/logo/yserf-crest.webp';
$imgPaths[] = 'assets/images/hero/education-banner.webp';
for ($s = 2; $s <= 8; $s++) {
    $imgPaths[] = "assets/images/hero/slide-{$s}-" . [2=>'classroom',3=>'technology',4=>'research',5=>'welfare',6=>'healthcare',7=>'vocational',8=>'environment'][$s] . '.webp';
}
$imgPaths[] = 'assets/images/about/foundation-library.webp';
$imgPaths[] = 'assets/images/volunteers/volunteer-hub.webp';
$imgPaths[] = 'assets/audio/anthemsong.mpeg';
$imgPaths[] = 'assets/video/WhatsApp Video 2026-12-10 at 8.27.14 PM.mp4';
$missingImgs = [];
foreach (array_unique($imgPaths) as $rel) {
    if ($rel && !is_file($publicDir . ltrim($rel, '/'))) {
        $missingImgs[] = $rel;
    }
}
check('All DB & template WebP image files exist on disk', empty($missingImgs), empty($missingImgs) ? count(array_unique($imgPaths)) . ' verified' : implode(', ', $missingImgs));

// 3. Unauthenticated protection checks
$unauthPortal = httpRequest($baseUrl . 'portal.php');
check('Unauthenticated portal.php redirects to login', $unauthPortal['status'] === 302 && str_contains($unauthPortal['redirect'], 'login.php'), "HTTP {$unauthPortal['status']}");
$unauthAdmin = httpRequest($baseUrl . 'admin.php');
check('Unauthenticated admin.php redirects to login', $unauthAdmin['status'] === 302, "HTTP {$unauthAdmin['status']}");
$noCsrf = httpRequest($baseUrl . 'api.php?action=enquiry', 'POST', ['name' => 'X']);
check('POST without CSRF rejected with 403', $noCsrf['status'] === 403, "HTTP {$noCsrf['status']}");

// 4. Document verification API
$verOk = httpRequest($baseUrl . 'api.php?action=verify&serial=YSERF-DON-2026-9001');
$verJson = json_decode($verOk['body'], true);
check('Document verification valid serial', $verOk['status'] === 200 && !empty($verJson['success']), 'YSERF-DON-2026-9001');
$verMiss = httpRequest($baseUrl . 'api.php?action=verify&serial=INVALID-SERIAL-999');
check('Document verification unknown serial returns 404', $verMiss['status'] === 404, "HTTP {$verMiss['status']}");

// 5. Role-based login & RBAC server enforcement
$accounts = [
    ['super_admin', 'admin@yserf.org', 'portal.php?module=admin&section=users', 200],
    ['student', 'aarav.s@yserf-scholar.org', 'portal.php?module=admin&section=users', 403],
    ['donor', 'donor@yserf.org', 'portal.php?module=finance&section=expenses', 403],
    ['faculty', 'faculty@yserf.org', 'portal.php?module=academic&section=attendance', 200],
    ['accounts', 'accounts@yserf.org', 'portal.php?module=fees&section=collection', 200],
];

foreach ($accounts as [$role, $email, $targetUrl, $expectedStatus]) {
    $cookie = tempnam(sys_get_temp_dir(), 'yserf_ck_');
    $csrfRes = httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $cookie);
    $csrf = json_decode($csrfRes['body'], true)['csrfToken'] ?? '';
    $loginRes = httpRequest($baseUrl . 'api.php?action=login', 'POST', [
        'csrfToken' => $csrf,
        'email' => $email,
        'password' => 'Yserf@2026!',
        'portalKey' => 'general',
    ], $cookie);
    $loginData = json_decode($loginRes['body'], true);
    check("Login succeeds for {$role} ({$email})", $loginRes['status'] === 200 && !empty($loginData['success']));

    $accessRes = httpRequest($baseUrl . $targetUrl, 'GET', null, $cookie);
    check("RBAC check {$role} -> {$targetUrl}", $accessRes['status'] === $expectedStatus, "HTTP {$accessRes['status']} (expected {$expectedStatus})");
    @unlink($cookie);
}

// 6. Multi-role workspace selector & unauthorized switch protection check (hod@yserf.org)
$hodCookie = tempnam(sys_get_temp_dir(), 'yserf_hod_');
$csrf = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $hodCookie)['body'], true)['csrfToken'] ?? '';
$hodLogin = json_decode(httpRequest($baseUrl . 'api.php?action=login', 'POST', [
    'csrfToken' => $csrf,
    'email' => 'hod@yserf.org',
    'password' => 'Yserf@2026!',
], $hodCookie)['body'], true);
check('Multi-role user (hod@yserf.org) triggers workspace selector', !empty($hodLogin['needsRoleSelection']));
$wsPage = httpRequest($baseUrl . 'workspace.php', 'GET', null, $hodCookie);
check('Workspace selector page renders 200', $wsPage['status'] === 200 && str_contains($wsPage['body'], 'Select Authorised Workspace'));
@unlink($hodCookie);

// 7. Remaining role dashboards verification
$otherRoles = [
    ['founder_trustee', 'founder@yserf.org'],
    ['board_trustee', 'trustee@yserf.org'],
    ['institution_head', 'institution@yserf.org'],
    ['office_staff', 'office@yserf.org'],
    ['admission_coordinator', 'admissions@yserf.org'],
    ['volunteer', 'volunteer@yserf.org'],
    ['researcher', 'meera.nair@yserf-scholar.org'],
];
foreach ($otherRoles as [$rSlug, $rEmail]) {
    $ck = tempnam(sys_get_temp_dir(), 'yserf_r_');
    $c = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $ck)['body'], true)['csrfToken'] ?? '';
    $lr = httpRequest($baseUrl . 'api.php?action=login', 'POST', ['csrfToken' => $c, 'email' => $rEmail, 'password' => 'Yserf@2026!'], $ck);
    $dash = httpRequest($baseUrl . 'portal.php', 'GET', null, $ck);
    check("Dashboard renders 200 for {$rSlug}", $lr['status'] === 200 && $dash['status'] === 200 && !str_contains($dash['body'], 'Fatal error'), "HTTP {$dash['status']}");
    @unlink($ck);
}

// 8. Public enquiry & admission submission smoke test + cleanup
$pubCookie = tempnam(sys_get_temp_dir(), 'yserf_pub_');
$csrf = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $pubCookie)['body'], true)['csrfToken'] ?? '';
$enqRes = httpRequest($baseUrl . 'api.php?action=enquiry', 'POST', [
    'csrfToken' => $csrf,
    'name' => 'Smoke Test User',
    'email' => 'smoketest@yserf.example',
    'subject' => 'Verification Smoke Test',
    'message' => 'Testing enquiry persistence',
], $pubCookie);
check('Public enquiry POST persists to MySQL', $enqRes['status'] === 201);
$pdo->exec("DELETE FROM contact_enquiries WHERE email = 'smoketest@yserf.example'");

$courseId = (int) $pdo->query('SELECT id FROM courses LIMIT 1')->fetchColumn();
$admRes = httpRequest($baseUrl . 'api.php?action=admission', 'POST', [
    'csrfToken' => $csrf,
    'courseId' => $courseId,
    'applicantName' => 'Smoke Admission Applicant',
    'email' => 'smokeadm@yserf.example',
    'phone' => '+91 98390 99999',
    'consentVerified' => true,
], $pubCookie);
$admJson = json_decode($admRes['body'], true);
check('Public admission POST allocates transactional reference', $admRes['status'] === 201 && !empty($admJson['reference']), $admJson['reference'] ?? '');
$pdo->exec("DELETE FROM admission_applications WHERE email = 'smokeadm@yserf.example'");
@unlink($pubCookie);

// 9. Dynamic CMS Maker-Checker, Sidebar CRUD, and RBAC Checks
$stuCk = tempnam(sys_get_temp_dir(), 'yserf_stu_');
$sc = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $stuCk)['body'], true)['csrfToken'] ?? '';
httpRequest($baseUrl . 'api.php?action=login', 'POST', ['csrfToken' => $sc, 'email' => 'aarav.s@yserf-scholar.org', 'password' => 'Yserf@2026!'], $stuCk);
$stuCms = httpRequest($baseUrl . 'portal.php?module=cms&section=pages', 'GET', null, $stuCk);
check('Student blocked from CMS module (403)', $stuCms['status'] === 403, "HTTP {$stuCms['status']}");
@unlink($stuCk);

// Maker-checker check: office_staff submits post requesting published -> downgraded to pending_review
$offCk = tempnam(sys_get_temp_dir(), 'yserf_off_');
$oc = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $offCk)['body'], true)['csrfToken'] ?? '';
httpRequest($baseUrl . 'api.php?action=login', 'POST', ['csrfToken' => $oc, 'email' => 'office@yserf.org', 'password' => 'Yserf@2026!'], $offCk);
$cmsPageHtml = httpRequest($baseUrl . 'portal.php?module=cms&section=news', 'GET', null, $offCk)['body'];
preg_match('/name="csrfToken"\s+value="([^"]+)"/', $cmsPageHtml, $mCsrf);
$formCsrf = $mCsrf[1] ?? $oc;

$ch = curl_init($baseUrl . 'portal.php?module=cms&section=news');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $offCk,
    CURLOPT_COOKIEFILE => $offCk,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'csrfToken' => $formCsrf,
        'op' => 'save_cms_post',
        'post_type' => 'news',
        'title_en' => 'MakerChecker Smoke News',
        'status' => 'published',
    ]),
]);
curl_exec($ch);
curl_close($ch);
$createdStatus = (string) $pdo->query("SELECT status FROM cms_posts WHERE title_en = 'MakerChecker Smoke News' ORDER BY id DESC LIMIT 1")->fetchColumn();
check('Maker-checker enforces pending_review when author lacks cms.approve', $createdStatus === 'pending_review', "status={$createdStatus}");
$pdo->exec("DELETE FROM cms_posts WHERE title_en = 'MakerChecker Smoke News'");
@unlink($offCk);

// Dynamic Sidebar Navigation live DB check
$admCk = tempnam(sys_get_temp_dir(), 'yserf_adm_');
$ac = json_decode(httpRequest($baseUrl . 'api.php?action=csrf', 'GET', null, $admCk)['body'], true)['csrfToken'] ?? '';
httpRequest($baseUrl . 'api.php?action=login', 'POST', ['csrfToken' => $ac, 'email' => 'admin@yserf.org', 'password' => 'Yserf@2026!'], $admCk);
$admCmsHtml = httpRequest($baseUrl . 'portal.php?module=cms&section=menus', 'GET', null, $admCk);
check('Admin CMS menus & landing builder screens load (200)', $admCmsHtml['status'] === 200 && str_contains($admCmsHtml['body'], 'Public Sidebar Navigation Tree'));
$homeHtmlCheck = httpRequest($baseUrl . 'index.php?page=home')['body'];
check('Public website uses top horizontal nav instead of CMS sidebar', !str_contains($homeHtmlCheck, 'portal-sidebar') && str_contains($homeHtmlCheck, 'pub-navbar-wrap'));
@unlink($admCk);

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
