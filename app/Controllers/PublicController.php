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
        $researchHi = [
            'RES-2026-001' => [
                'title_hi' => 'सामुदायिक संस्थानों में उपस्थिति पारदर्शिता एवं शिक्षण निरंतरता का मूल्यांकन',
                'abstract_hi' => 'सामुदायिक प्रशिक्षण केंद्रों में संरचित उपस्थिति ट्रैकिंग और डिजिटल प्रमाणपत्रों का अनुभवजन्य मूल्यांकन।',
            ],
            'RES-2026-002' => [
                'title_hi' => 'कम-बैंडविड्थ क्षेत्रों के लिए क्यूआर-सत्यापित अकादमिक प्रमाणपत्र प्रणाली',
                'abstract_hi' => 'ऑफ़लाइन-सक्षम, सर्वर-सत्यापित क्यूआर शैक्षणिक प्रमाणपत्रों के लिए विश्वसनीय तकनीकी ढांचा।',
            ],
            'RES-2026-003' => [
                'title_hi' => 'सीएसआर निधि उपयोग एवं मापनीय सामाजिक प्रतिफल ढांचा',
                'abstract_hi' => '80G और सीएसआर जनकल्याण व्यय के लिए पारदर्शी शासन एवं सामाजिक प्रभाव मापन अध्ययन।',
            ],
        ];
        foreach ($research as &$rp) {
            $ref = (string) ($rp['submission_ref'] ?? '');
            $rp['title_hi'] = $researchHi[$ref]['title_hi'] ?? $rp['title'];
            $rp['abstract_hi'] = $researchHi[$ref]['abstract_hi'] ?? $rp['abstract'];
            $rp['category_hi'] = Translator::labelBi((string) ($rp['category'] ?? ''));
        }
        unset($rp);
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
        $institutionItemsHi = self::institutionalPillarsDataHi();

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
            'about' => Translator::isHindi()
                ? 'हमारे बारे में — युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन'
                : 'About Yuva Shakti — Education, Research & Social Welfare Foundation',
            'works' => Translator::isHindi()
                ? 'हमारे कार्य — 13 विभाग, 5 संस्थान एवं मुक्त अनुसंधान | युवा शक्ति'
                : 'Our Works — 13 Departments, 5 Institutions & Open Research | Yuva Shakti',
            'programs' => Translator::isHindi()
                ? 'कार्यक्रम, 73 पाठ्यक्रम, प्रवेश, एफडीपी एवं फ़ेलोशिप — युवा शक्ति'
                : 'Programs, 73 Courses, Admissions, FDPs & Fellowships — Yuva Shakti',
            'impact' => Translator::isHindi()
                ? 'सामाजिक प्रभाव, सेवा प्रकल्प, दान एवं क्यूआर सत्यापन — युवा शक्ति'
                : 'Impact, NGO Initiatives, Donations & QR Verification — Yuva Shakti',
            'gallery' => Translator::isHindi()
                ? 'समाचार, घोषणाएँ एवं चित्र गैलरी — युवा शक्ति'
                : 'News, Announcements & Gallery — YSERF',
            'contact' => Translator::isHindi()
                ? 'संपर्क करें — युवा शक्ति फाउंडेशन'
                : 'Contact Us — YSERF',
            'policies' => Translator::isHindi()
                ? 'नीतियाँ, विधिक एवं वैधानिक अभिलेख — युवा शक्ति'
                : 'Policies, Legal & Statutory Registry — YSERF',
        ];

        $seoTitle = Translator::isHindi()
            ? ($defaultTitles[$page] ?? $defaultTitles['home'])
            : ($pageRecord['seo_title'] ?? ($defaultTitles[$page] ?? $defaultTitles['home']));
        $seoDesc = Translator::isHindi()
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
            'institutionItemsHi' => $institutionItemsHi,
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

    public static function institutionalPillarsDataHi(): array
    {
        return [
            'media' => [
                'युवा शक्ति टाइम्स (अंग्रेज़ी समाचार पत्र)', 'युवा शक्ति समाचार (हिन्दी समाचार पत्र)', 'युवा शक्ति डिजिटल',
                'युवा शक्ति शिक्षा नेटवर्क', 'युवा शक्ति अनुसंधान प्रभाग', 'युवा शक्ति वेब टीवी', 'युवा शक्ति पॉडकास्ट',
                'युवा शक्ति मासिक पत्रिका', 'युवा शक्ति शोध जर्नल', 'आधिकारिक वेबसाइट पोर्टल', 'मोबाइल अनुप्रयोग (Apps)',
                'सोशल मीडिया मंच', 'शैक्षणिक वीडियो श्रृंखला', 'वृत्तचित्र (Documentary) निर्माण', 'डिजिटल ज्ञान पुस्तकालय',
                'मुद्रण एवं प्रकाशन प्रभाग', 'शैक्षणिक वेब टीवी', 'ऑनलाइन रेडियो प्रसारण', 'शैक्षिक पॉडकास्ट नेटवर्क', 'डिजिटल ज्ञान पोर्टल',
            ],
            'chapter54' => [
                'अनुसंधान संस्थान', 'शोध प्रयोगशालाएँ', 'अनुसंधान पीठ (Research Chairs)', 'नवाचार केंद्र',
                'इन्क्यूबेशन केंद्र', 'स्टार्टअप प्रोत्साहन केंद्र', 'नीति विचार मंच (Think Tanks)', 'उत्कृष्टता केंद्र (CoE)',
                'पेटेंट सुविधा केंद्र', 'तकनीकी हस्तांतरण केंद्र', 'कृत्रिम बुद्धिमत्ता (AI) प्रयोगशालाएँ',
                'रोबोटिक्स प्रयोगशालाएँ', 'डेटा साइंस केंद्र', 'साइबर सुरक्षा केंद्र', 'डिजिटल नवाचार प्रयोगशालाएँ',
                'लोक नीति अनुसंधान केंद्र', 'सामाजिक अनुसंधान संस्थान', 'कृषि अनुसंधान केंद्र',
                'पर्यावरण अनुसंधान केंद्र', 'स्वास्थ्य अनुसंधान केंद्र',
            ],
            'agriculture' => [
                'किसान प्रशिक्षण केंद्र', 'कृषि विस्तार केंद्र', 'जैविक खेती प्रशिक्षण केंद्र',
                'डेयरी विकास केंद्र', 'बकरी पालन प्रशिक्षण केंद्र', 'मुर्गी पालन विकास केंद्र',
                'मत्स्य पालन विकास केंद्र', 'सामुदायिक बीज बैंक', 'मृदा परीक्षण प्रयोगशालाएँ',
                'जल संरक्षण केंद्र', 'ग्रामीण प्रौद्योगिकी केंद्र', 'ग्रामीण उद्यमिता केंद्र',
                'ग्राम संसाधन केंद्र', 'स्मार्ट ग्राम विकास केंद्र',
            ],
            'honours' => [
                'राष्ट्रीय पुरस्कार', 'अंतर्राष्ट्रीय पुरस्कार', 'उत्कृष्टता पुरस्कार', 'अनुसंधान पुरस्कार',
                'नवाचार पुरस्कार', 'शिक्षक सम्मान', 'विद्यार्थी पुरस्कार', 'युवा पुरस्कार',
                'महिला नेतृत्व पुरस्कार', 'समाज सेवा पुरस्कार', 'पर्यावरण पुरस्कार', 'अनुसंधान फ़ेलोशिप',
                'मेधा छात्रवृत्तियाँ', 'सहभागिता प्रमाणपत्र', 'योग्यता प्रमाणपत्र',
                'प्रशंसा प्रमाणपत्र', 'व्यावसायिक विकास प्रमाणपत्र',
            ],
            'culture' => [
                'भारतीय संस्कृति संरक्षण', 'भारतीय ज्ञान प्रणाली (IKS)', 'संस्कृत भाषा एवं साहित्य', 'नैतिक एवं मूल्य शिक्षा',
                'योग प्रशिक्षण', 'ध्यान एवं मानसिक शांति केंद्र', 'भजन संध्या', 'कीर्तन मंडल', 'आध्यात्मिक एवं सांस्कृतिक प्रवचन',
            ],
        ];
    }
}
