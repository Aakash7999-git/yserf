<?php

declare(strict_types=1);

namespace Yserf\Controllers;

use PDO;
use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Permissions;
use Yserf\Repositories\CmsRepository;
use Yserf\Security;
use Yserf\Services\PricingService;

final class PublicController
{
    public function handle(Request $request): never
    {
        $app = App::get();
        $pdo = $app->pdo();
        $page = strtolower(trim((string) $request->query('page', 'home')));
        $legacyAboutRedirects = [
            'vision' => '#sec-vision-mission',
            'leadership' => '#sec-trustees',
            'policies' => '#sec-policies',
        ];
        if (isset($legacyAboutRedirects[$page])) {
            $reqLang = strtolower(trim((string) $request->query('lang', '')));
            $langPart = ($reqLang === 'hi' || $reqLang === 'en') ? ('&lang=' . $reqLang) : '';
            Response::redirect($app->url('index.php?page=about' . $langPart . $legacyAboutRedirects[$page]), 301);
        }

        $legacyWorksRedirects = [
            'departments' => '#sec-departments',
            'institutions' => '#sec-institutions',
            'research' => '#sec-research',
        ];
        if (isset($legacyWorksRedirects[$page])) {
            $reqLang = strtolower(trim((string) $request->query('lang', '')));
            $langPart = ($reqLang === 'hi' || $reqLang === 'en') ? ('&lang=' . $reqLang) : '';
            Response::redirect($app->url('index.php?page=works' . $langPart . $legacyWorksRedirects[$page]), 301);
        }

        $legacyProgramsRedirects = [
            'courses' => '#sec-course-catalog',
            'admissions' => '#sec-admissions',
            'events' => '#sec-events',
            'awards' => '#sec-awards',
        ];
        if (isset($legacyProgramsRedirects[$page])) {
            $forwardParams = ['page' => 'programs'];
            foreach (['lang', 'course_id', 'program_id', 'option'] as $k) {
                $val = trim((string) $request->query($k, ''));
                if ($val !== '') {
                    $forwardParams[$k] = $val;
                }
            }
            Response::redirect($app->url('index.php?' . http_build_query($forwardParams) . $legacyProgramsRedirects[$page]), 301);
        }

        $legacyImpactRedirects = [
            'ngo' => '#sec-impact-areas',
            'donate' => '#sec-donate',
            'verify' => '#sec-verify',
        ];
        if (isset($legacyImpactRedirects[$page])) {
            $forwardParams = ['page' => 'impact'];
            foreach (['lang', 'campaign_id', 'serial'] as $k) {
                $val = trim((string) $request->query($k, ''));
                if ($val !== '') {
                    $forwardParams[$k] = $val;
                }
            }
            Response::redirect($app->url('index.php?' . http_build_query($forwardParams) . $legacyImpactRedirects[$page]), 301);
        }

        $allowedPages = [
            'home', 'about', 'works', 'programs', 'impact',
            'gallery', 'contact',
        ];
        if (!in_array($page, $allowedPages, true)) {
            $page = 'home';
        }

        $data = $this->loadPageData($pdo, $page, $request);
        $data['currentPage'] = $page;
        $data['csrfToken'] = Security::csrfToken();
        $data['isHi'] = Translator::isHindi();

        $html = View::render('public/' . $page, $data, 'public');
        Response::html($html);
    }

    private function loadPageData(PDO $pdo, string $page, Request $request): array
    {
        $orgSettings = CmsRepository::settingsMap($pdo);
        $publicSidebarGroups = CmsRepository::publicSidebarTree($pdo);

        $currentUser = Auth::user();
        $canPreview = $currentUser && Permissions::can($pdo, (int) $currentUser['role_id'], 'cms.manage');
        $previewMode = $canPreview && $request->query('preview') === '1';

        $homeSections = CmsRepository::pageSections($pdo, 'home', !$previewMode);
        $pageRecord = CmsRepository::pageBySlug($pdo, $page, !$previewMode);

        $stats = [
            'students' => (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),
            'courses' => (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(),
            'departments' => (int) $pdo->query('SELECT COUNT(*) FROM departments WHERE status="published"')->fetchColumn(),
            'documents' => (int) $pdo->query('SELECT COUNT(*) FROM documents WHERE status="issued"')->fetchColumn(),
            'research' => (int) $pdo->query('SELECT COUNT(*) FROM research_submissions WHERE status="published"')->fetchColumn(),
            'projects' => (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects WHERE status="active"')->fetchColumn(),
            'donations' => (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="completed"')->fetchColumn(),
        ];

        $departments = $pdo->query('SELECT * FROM departments WHERE status="published" ORDER BY sort_order ASC')->fetchAll();
        $institutions = $pdo->query('SELECT * FROM institutions WHERE status="active" ORDER BY id ASC')->fetchAll();
        $courses = PricingService::courseCatalog($pdo, true);
        $programs = PricingService::programCatalog($pdo, true);
        $activePromotions = PricingService::activePromotions($pdo);
        $ngoProjects = $pdo->query('SELECT * FROM ngo_projects ORDER BY id ASC')->fetchAll();
        $research = $pdo->query(
            'SELECT submission_ref, title, authors, category, abstract, publication_serial
             FROM research_submissions
             WHERE status = "published"
             ORDER BY COALESCE(published_at, submitted_at) DESC, id DESC'
        )->fetchAll();
        $events = $pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
        $homepageProjects = [];
        $upcomingEvents = [];
        if ($page === 'home') {
            $homepageProjects = $pdo->query(
                'SELECT id, title_en, title_hi, location, description_en, description_hi, image_path, status, start_date
                 FROM ngo_projects
                 WHERE status = "active"
                 ORDER BY start_date DESC, id DESC
                 LIMIT 3'
            )->fetchAll();
            $upcomingEvents = $pdo->query(
                'SELECT id, event_type, title_en, title_hi, schedule_text, event_date, venue, image_path
                 FROM events
                 WHERE status = "open" AND event_date >= CURDATE()
                 ORDER BY event_date ASC, id ASC
                 LIMIT 3'
            )->fetchAll();
        }
        $trustees = $pdo->query('SELECT * FROM trustees WHERE active=1 ORDER BY sort_order ASC')->fetchAll();
        $awardCategories = $pdo->query('SELECT * FROM award_categories WHERE active=1 ORDER BY id ASC')->fetchAll();
        $awardees = $pdo->query('SELECT an.*, ac.title_en AS category_en, ac.title_hi AS category_hi FROM award_nominations an INNER JOIN award_categories ac ON ac.id = an.category_id ORDER BY an.id DESC')->fetchAll();
        $campaigns = $pdo->query('SELECT * FROM donation_campaigns WHERE status="active" ORDER BY id ASC')->fetchAll();
        $recentDonations = $pdo->query('SELECT d.*, c.title_en AS campaign_title, c.title_hi AS campaign_title_hi FROM donations d LEFT JOIN donation_campaigns c ON c.id = d.campaign_id WHERE d.status="completed" ORDER BY d.id DESC LIMIT 6')->fetchAll();

        $newsPosts = CmsRepository::publicPosts($pdo, 'news', 12);
        $galleryPosts = CmsRepository::publicPosts($pdo, 'gallery', 48);
        $announcements = CmsRepository::publicPosts($pdo, 'announcement', 5);

        $institutionItems = self::institutionalPillarsData();

        $verifyResult = null;
        $verifySerial = strtoupper(Security::cleanText((string) $request->query('serial', ''), 80));
        if ($page === 'impact' && $verifySerial !== '') {
            $stmt = $pdo->prepare('SELECT document_type, serial_number, holder_name, status, approved_information, issued_at, revoked_at, revoked_reason FROM documents WHERE serial_number = ? LIMIT 1');
            $stmt->execute([$verifySerial]);
            $verifyResult = $stmt->fetch() ?: false;
        }
        $recentDocs = $pdo->query('SELECT document_type, serial_number, holder_name, status, issued_at FROM documents ORDER BY issued_at DESC LIMIT 6')->fetchAll();

        $defaultTitles = [
            'home' => Translator::isHindi()
                ? 'युवा शक्ति — शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन'
                : 'Yuva Shakti — Education, Research & Social Welfare Foundation',
            'about' => 'About Yuva Shakti — Education, Research & Social Welfare Foundation',
            'works' => 'Our Works — 13 Departments, 5 Institutions & Open Research | Yuva Shakti',
            'programs' => 'Programs, 73 Courses, Admissions, FDPs & Fellowships — Yuva Shakti',
            'impact' => Translator::isHindi()
                ? 'सामाजिक प्रभाव, सेवा प्रकल्प, दान एवं क्यूआर सत्यापन — युवा शक्ति'
                : 'Impact, NGO Initiatives, Donations & QR Verification — Yuva Shakti',
            'gallery' => Translator::isHindi()
                ? 'समाचार, घोषणाएँ एवं चित्र गैलरी — युवा शक्ति'
                : 'News, Announcements & Gallery — YSERF',
            'contact' => 'Contact Us — YSERF',
            'policies' => 'Policies, Legal & Statutory Registry — YSERF',
        ];

        $seoTitle = Translator::isHindi() && in_array($page, ['home', 'impact', 'gallery'], true)
            ? $defaultTitles[$page]
            : ($pageRecord['seo_title'] ?? ($defaultTitles[$page] ?? $defaultTitles['home']));
        $seoDesc = Translator::isHindi() && in_array($page, ['home', 'impact', 'gallery'], true)
            ? 'युवा शक्ति — शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन: गुणवत्तापूर्ण शिक्षा, कौशल विकास, मुक्त शोध एवं पारदर्शी समाज कल्याण मंच।'
            : ($pageRecord['seo_description'] ?? 'YSERF: Integrated Institutional Platform for Education, Research, Skill Development & Social Welfare.');

        return [
            'pageTitle' => $seoTitle,
            'metaDescription' => $seoDesc,
            'metaKeywords' => $pageRecord['meta_keywords'] ?? '',
            'ogImage' => $pageRecord['og_image'] ?? ($orgSettings['brand_logo_path'] ?? 'assets/images/logo/yserf-crest.webp'),
            'canonicalUrl' => $pageRecord['canonical_url'] ?? '',
            'robotsIndex' => $pageRecord['robots_index'] ?? 'index,follow',
            'orgSettings' => $orgSettings,
            'publicSidebarGroups' => $publicSidebarGroups,
            'homeSections' => $homeSections,
            'pageRecord' => $pageRecord,
            'previewMode' => $previewMode,
            'stats' => $stats,
            'departments' => $departments,
            'institutions' => $institutions,
            'institutionItems' => $institutionItems,
            'courses' => $courses,
            'programs' => $programs,
            'promotions' => $activePromotions,
            'ngoProjects' => $ngoProjects,
            'homepageProjects' => $homepageProjects,
            'research' => $research,
            'events' => $events,
            'upcomingEvents' => $upcomingEvents,
            'trustees' => $trustees,
            'awardCategories' => $awardCategories,
            'awardees' => $awardees,
            'campaigns' => $campaigns,
            'recentDonations' => $recentDonations,
            'newsPosts' => $newsPosts,
            'galleryPosts' => $galleryPosts,
            'announcements' => $announcements,
            'verifySerial' => $verifySerial,
            'verifyResult' => $verifyResult,
            'recentDocs' => $recentDocs,
            'preselectedCourseId' => (int) $request->query('course_id', 0),
            'preselectedProgramId' => (int) $request->query('program_id', 0),
            'preselectedOption' => Security::cleanText((string) $request->query('option', ''), 30),
        ];
    }

    public static function institutionalPillarsData(): array
    {
        return [
            'media' => [
                'YUVA SHAKTI Times (English Newspaper)', 'युवा शक्ति समाचार (Hindi Newspaper)', 'YUVA SHAKTI Digital',
                'YUVA SHAKTI Education', 'YUVA SHAKTI Research', 'YUVA SHAKTI TV', 'YUVA SHAKTI Podcast',
                'YUVA SHAKTI Magazine', 'YUVA SHAKTI Research Journal', 'Official Website', 'Mobile Applications',
                'Social Media Platforms', 'Educational Videos', 'Documentary Films', 'Digital Library',
                'Printing & Publishing Division', 'Educational Web TV', 'Online Radio', 'Podcasts', 'Digital Knowledge Portals',
            ],
            'chapter54' => [
                'Research Institutes', 'Research Laboratories', 'Research Chairs', 'Innovation Centres',
                'Incubation Centres', 'Startup Centres', 'Think Tanks', 'Centres of Excellence',
                'Patent Facilitation Centres', 'Technology Transfer Centres', 'Artificial Intelligence Laboratories',
                'Robotics Laboratories', 'Data Science Centres', 'Cyber Security Centres', 'Digital Innovation Labs',
                'Public Policy Research Centres', 'Social Research Institutes', 'Agricultural Research Centres',
                'Environmental Research Centres', 'Healthcare Research Centres',
            ],
            'agriculture' => [
                'Farmer Training Centres', 'Agriculture Extension Centres', 'Organic Farming Centres',
                'Dairy Development Centres', 'Goat Farming Training Centres', 'Poultry Development Centres',
                'Fisheries Development Centres', 'Seed Banks', 'Soil Testing Laboratories',
                'Water Conservation Centres', 'Rural Technology Centres', 'Rural Entrepreneurship Centres',
                'Village Resource Centres', 'Smart Village Development Centres',
            ],
            'honours' => [
                'National Awards', 'International Awards', 'Excellence Awards', 'Research Awards',
                'Innovation Awards', 'Teacher Awards', 'Student Awards', 'Youth Awards',
                'Women Leadership Awards', 'Social Service Awards', 'Environmental Awards', 'Fellowships',
                'Scholarships', 'Certificates of Participation', 'Certificates of Merit',
                'Certificates of Appreciation', 'Professional Development Certificates',
            ],
            'culture' => [
                'Indian Culture', 'Indian Knowledge Systems', 'Sanskrit', 'Moral Education',
                'Yoga', 'Meditation', 'Bhajan', 'Kirtan', 'Spiritual Discourses',
            ],
        ];
    }
}
