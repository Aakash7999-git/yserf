<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__, 2));

use Yserf\Core\App;

$app = App::boot(dirname(__DIR__, 2));
$pdo = $app->pdo();
$publicDir = dirname(__DIR__, 2) . '/public/';

$pdo->beginTransaction();

try {
    // 0. Ensure cms.approve permission exists and is assigned to governance roles
    $pdo->prepare('INSERT INTO permissions (code, description) VALUES ("cms.approve", "Approve and publish pending CMS content") ON DUPLICATE KEY UPDATE description = VALUES(description)')->execute();
    $cmsApproveId = (int) $pdo->query('SELECT id FROM permissions WHERE code = "cms.approve"')->fetchColumn();
    $govRoles = $pdo->query('SELECT id FROM roles WHERE slug IN ("super_admin","founder_trustee","board_trustee","department_head")')->fetchAll(PDO::FETCH_COLUMN);
    $rpStmt = $pdo->prepare('INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)');
    foreach ($govRoles as $rid) {
        $rpStmt->execute([(int) $rid, $cmsApproveId]);
    }

    // 1. Seed Media Library from existing managed WebP files
    $mediaSeed = [
        ['YSERF Official Crest', 'YSERF आधिकारिक प्रतीक चिह्न', 'YSERF Official Crest', 'YSERF आधिकारिक प्रतीक चिह्न', 'branding', 'assets/images/logo/yserf-crest.webp'],
        ['YSERF Campus Hero Banner', 'YSERF परिसर मुख्य बैनर', 'YSERF Educational and Research Campus', 'YSERF शैक्षणिक एवं अनुसंधान परिसर', 'hero', 'assets/images/hero/education-banner.webp'],
        ['Foundation Library Atrium', 'फाउंडेशन पुस्तकालय कक्ष', 'YSERF Foundation Library Atrium', 'YSERF पुस्तकालय कक्ष', 'about', 'assets/images/about/foundation-library.webp'],
        ['Education Classroom', 'शिक्षा कक्ष', 'Modern Smart Classroom at YSERF', 'YSERF आधुनिक कक्षा', 'departments', 'assets/images/departments/education.webp'],
        ['Research Laboratory', 'अनुसंधान प्रयोगशाला', 'YSERF Scientific and Data Research Lab', 'YSERF अनुसंधान प्रयोगशाला', 'research', 'assets/images/research/research-lab.webp'],
        ['Skill Development Workshop', 'कौशल विकास कार्यशाला', 'Vocational and Skill Training Workshop', 'व्यावसायिक कौशल प्रशिक्षण कार्यशाला', 'departments', 'assets/images/departments/skill.webp'],
        ['Community Health Station', 'सामुदायिक स्वास्थ्य केंद्र', 'Preventive Community Health Screening', 'सामुदायिक स्वास्थ्य जांच शिविर', 'ngo', 'assets/images/ngo/community-health.webp'],
        ['Green India Nursery', 'हरित भारत पौधशाला', 'Environmental Conservation Sapling Nursery', 'पर्यावरण संरक्षण पौधशाला', 'ngo', 'assets/images/ngo/green-india.webp'],
        ['Rural Literacy Hub', 'ग्रामीण डिजिटल साक्षरता केंद्र', 'Rural Digital Literacy Learning Hub', 'ग्रामीण डिजिटल शिक्षण केंद्र', 'ngo', 'assets/images/ngo/rural-literacy.webp'],
        ['Community Welfare Drive', 'सामुदायिक कल्याण अभियान', 'Social Welfare Relief Distribution', 'सामुदायिक कल्याण सहायता वितरण', 'ngo', 'assets/images/ngo/community-development.webp'],
        ['Programming & AI Lab', 'प्रोग्रामिंग एवं एआई लैब', 'Computer Programming and AI Studio', 'कंप्यूटर प्रोग्रामिंग एवं एआई प्रयोगशाला', 'courses', 'assets/images/courses/programming-lab.webp'],
        ['IT Classroom', 'कंप्यूटर कक्षा', 'IT and Office Productivity Classroom', 'आईटी एवं ऑफिस कंप्यूटर कक्ष', 'courses', 'assets/images/courses/it-classroom.webp'],
        ['FDP & Conference Auditorium', 'एफडीपी एवं सम्मेलन सभागार', 'Academic Conference and FDP Hall', 'शैक्षणिक सम्मेलन एवं एफडीपी सभागार', 'events', 'assets/images/events/conference-fdp.webp'],
        ['Awards & Recognition Trophy', 'पुरस्कार एवं सम्मान ट्रॉफी', 'YSERF Awards Trophy and Medallion', 'YSERF पुरस्कार एवं सम्मान', 'awards', 'assets/images/awards/awards-ceremony.webp'],
        ['Indian Culture & Heritage Courtyard', 'भारतीय संस्कृति एवं विरासत प्रांगण', 'Heritage, Yoga and Indian Knowledge Systems Courtyard', 'भारतीय संस्कृति एवं योग प्रांगण', 'institutions', 'assets/images/institutions/heritage-culture.webp'],
    ];

    $mediaStmt = $pdo->prepare(
        'INSERT INTO media_library (title_en, title_hi, alt_text_en, alt_text_hi, category, file_path, mime_type, file_size, is_system)
         VALUES (?, ?, ?, ?, ?, ?, "image/webp", ?, 1)
         ON DUPLICATE KEY UPDATE title_en = VALUES(title_en), title_hi = VALUES(title_hi), category = VALUES(category)'
    );
    foreach ($mediaSeed as $m) {
        $full = $publicDir . $m[5];
        $size = is_file($full) ? (int) filesize($full) : 0;
        $mediaStmt->execute([$m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $size]);
    }

    // 2. Seed Dynamic Public Sidebar Navigation (Groups + Submenu Links; Donate & Login stay in Header)
    $groups = [
        ['foundation', 'Foundation', 'फाउंडेशन', 'bi-bank2', 1, [
            ['home', 'Home', 'मुख्य पृष्ठ', 'index.php?page=home', 'bi-house-door-fill', 1],
            ['about', 'About YSERF', 'YSERF परिचय', 'index.php?page=about', 'bi-info-circle-fill', 2],
            ['vision', 'Vision, Mission & Motto', 'दृष्टि, लक्ष्य एवं उद्देश्य', 'index.php?page=vision', 'bi-bullseye', 3],
            ['leadership', 'Trustees & Leadership', 'न्यासी एवं नेतृत्व', 'index.php?page=leadership', 'bi-person-badge-fill', 4],
        ]],
        ['academics', 'Academics & Institutions', 'शिक्षा एवं संस्थान', 'bi-mortarboard-fill', 2, [
            ['departments', 'Departments (13)', '13 विभाग', 'index.php?page=departments', 'bi-diagram-3-fill', 1],
            ['institutions', 'Institutions & Wings', 'संस्थान एवं प्रकोष्ठ', 'index.php?page=institutions', 'bi-buildings-fill', 2],
            ['courses', 'Courses & Programs (73)', '73 पाठ्यक्रम', 'index.php?page=courses', 'bi-book-half', 3],
            ['admissions', 'Student & Admission', 'प्रवेश आवेदन', 'index.php?page=admissions', 'bi-door-open-fill', 4],
        ]],
        ['research', 'Research & Recognition', 'अनुसंधान एवं सम्मान', 'bi-journal-richtext', 3, [
            ['research', 'Research & Publications', 'अनुसंधान एवं प्रकाशन', 'index.php?page=research', 'bi-journals', 1],
            ['events', 'FDPs, Events & Conferences', 'एफडीपी एवं सम्मेलन', 'index.php?page=events', 'bi-calendar-event-fill', 2],
            ['awards', 'Awards & Fellowships', 'पुरस्कार एवं फ़ेलोशिप', 'index.php?page=awards', 'bi-trophy-fill', 3],
        ]],
        ['welfare', 'Social Impact & Media', 'समाज कल्याण एवं मीडिया', 'bi-heart-pulse-fill', 4, [
            ['ngo', 'NGO & Social Welfare', 'एनजीओ एवं समाज कल्याण', 'index.php?page=ngo', 'bi-people-fill', 1],
            ['gallery', 'News & Gallery', 'समाचार एवं गैलरी', 'index.php?page=gallery', 'bi-images', 2],
        ]],
        ['services', 'Verification & Governance', 'सत्यापन एवं नीतियाँ', 'bi-shield-check', 5, [
            ['verify', 'Certificate Verification', 'प्रमाणपत्र सत्यापन', 'index.php?page=verify', 'bi-qr-code-scan', 1],
            ['contact', 'Contact Us', 'संपर्क करें', 'index.php?page=contact', 'bi-envelope-fill', 2],
            ['policies', 'Policies & Legal', 'नीतियाँ एवं विधिक', 'index.php?page=policies', 'bi-file-lock2-fill', 3],
        ]],
    ];

    $navGroupStmt = $pdo->prepare(
        'INSERT INTO navigation_items (menu_location, parent_id, item_key, label_en, label_hi, url, icon, is_active, sort_order)
         VALUES ("public_sidebar", NULL, ?, ?, ?, NULL, ?, 1, ?)
         ON DUPLICATE KEY UPDATE label_en = VALUES(label_en), label_hi = VALUES(label_hi), icon = VALUES(icon), sort_order = VALUES(sort_order)'
    );
    $navFindId = $pdo->prepare('SELECT id FROM navigation_items WHERE menu_location = "public_sidebar" AND item_key = ? LIMIT 1');
    $navChildStmt = $pdo->prepare(
        'INSERT INTO navigation_items (menu_location, parent_id, item_key, label_en, label_hi, url, icon, is_active, sort_order)
         VALUES ("public_sidebar", ?, ?, ?, ?, ?, ?, 1, ?)
         ON DUPLICATE KEY UPDATE parent_id = VALUES(parent_id), label_en = VALUES(label_en), label_hi = VALUES(label_hi), url = VALUES(url), icon = VALUES(icon), sort_order = VALUES(sort_order)'
    );

    foreach ($groups as $g) {
        $navGroupStmt->execute(['grp_' . $g[0], $g[1], $g[2], $g[3], $g[4]]);
        $navFindId->execute(['grp_' . $g[0]]);
        $parentId = (int) $navFindId->fetchColumn();
        foreach ($g[5] as $item) {
            $navChildStmt->execute([$parentId, $item[0], $item[1], $item[2], $item[3], $item[4], $item[5]]);
        }
    }

    // 3. Seed Dynamic Homepage Page Sections (14 body/hero sections + order + visibility)
    $sections = [
        [
            'hero', 'hero_banner',
            'ESTD. 2026 • Knowledge • Innovation • Compassion • Integrity',
            'स्थापना 2026 • ज्ञान • नवाचार • करुणा • सत्यनिष्ठा',
            'Advancing Education, Research & Grassroots Social Welfare',
            'शिक्षा, अनुसंधान एवं जन-कल्याण का एकीकृत राष्ट्रीय मंच',
            null,
            null,
            'An integrated institutional ecosystem uniting skill-based learning, open academic research, community welfare initiatives, and transparent governance across India.',
            'कौशल-आधारित शिक्षा, मुक्त अकादमिक शोध, सामुदायिक सेवा और पारदर्शी प्रशासन को जोड़ने वाला एक समर्पित संस्थान।',
            'Explore Programs', 'पाठ्यक्रम देखें', 'index.php?page=courses',
            'Apply Now', 'अभी आवेदन करें', 'index.php?page=admissions',
            'assets/images/hero/education-banner.webp', 'assets/images/about/foundation-library.webp',
            1, 1,
        ],
        [
            'about', 'split_media',
            'About YSERF', 'संस्थागत परिचय',
            'Yuva Shakti Education, Research & Social Welfare Foundation',
            'युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन',
            'Registered Office: Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh',
            'पंजीकृत कार्यालय: ग्राम बावन, पोस्ट कोरियां, तहसील घाटमपुर, कानपुर नगर, उत्तर प्रदेश',
            'Established in 2026, YSERF unites skill-oriented education, open academic research, rural empowerment, and accountable social welfare under one transparent institutional platform.',
            'YSERF (स्थापना 2026) ज्ञान, नवाचार, करुणा और सत्यनिष्ठा के स्तंभों पर स्थापित एक एकीकृत शैक्षणिक, अनुसंधान और समाज कल्याण संस्थान है।',
            'Read More About YSERF', 'और पढ़ें', 'index.php?page=about',
            'Trustees & Leadership', 'न्यासी एवं नेतृत्व', 'index.php?page=leadership',
            'assets/images/about/foundation-library.webp', null,
            1, 2,
        ],
        [
            'vision_mission', 'three_cards',
            'YSERF Official Motto • ध्येय वाक्य', 'YSERF ध्येय वाक्य',
            'विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण',
            'विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण',
            'Education • Research • Service • Innovation • Humanity • Nation Building',
            'शिक्षा • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण',
            null, null,
            null, null, null, null, null, null, null, null,
            1, 3,
        ],
        [
            'departments', 'grid_with_pillars',
            '13 Departments & 5 Institutional Pillars', '13 प्रमुख विभाग एवं 5 संस्थान स्तंभ',
            'Departments & Institutional Wings', 'विभाग एवं संस्थागत प्रकोष्ठ',
            'Explore all 13 foundation departments and 80 Trust Deed institutional initiatives.',
            'सभी 13 विभागों और 80 संस्थागत प्रकोष्ठों का अन्वेषण करें।',
            null, null,
            'All 13 Departments', 'सभी 13 विभाग', 'index.php?page=departments',
            '80 Institutional Wings', '80 संस्थागत पहल', 'index.php?page=institutions',
            null, null,
            1, 4,
        ],
        [
            'courses', 'cards_grid',
            '73 Certificate & Skill Programs', '73 कौशल एवं प्रमाणपत्र पाठ्यक्रम',
            'Courses & Certificate Programs', 'प्रमुख पाठ्यक्रम एवं प्रशिक्षण',
            'Industry-aligned vocational, IT, teaching, and research methodology programs across 8 categories.',
            '8 प्रमुख श्रेणियों में रोजगारोन्मुखी, तकनीकी एवं शोध पाठ्यक्रम।',
            null, null,
            'Browse All 73 Courses', 'सभी 73 पाठ्यक्रम देखें', 'index.php?page=courses',
            null, null, null, null, null,
            1, 5,
        ],
        [
            'research', 'feature_with_cards',
            'Research & Publications', 'अध्याय 54 एवं मुक्त शोध भंडार',
            'Open Research Repository & Academic Publications', 'अनुसंधान, प्रकाशन एवं शोध प्रबंध',
            null, null,
            'Peer-reviewed articles, theses, scientometric research projects, and DOI-indexed publications with QR-verified certificates.',
            'समीक्षित शोध पत्र, शोध प्रबंध एवं क्यूआर-सत्यापित प्रकाशन प्रमाणपत्र।',
            'Explore Repository', 'शोध संग्रह देखें', 'index.php?page=research',
            'Researcher Portal', 'शोधकर्ता पोर्टल', 'login.php?portal=researcher',
            'assets/images/research/research-lab.webp', null,
            1, 6,
        ],
        [
            'events', 'cards_grid',
            'Events & Academic Training', 'एफडीपी, कार्यशालाएँ एवं सम्मेलन',
            'FDPs, Workshops & Conferences', 'आगामी एफडीपी, संगोष्ठी एवं कार्यशालाएँ',
            'Join upcoming faculty development programs, national symposia, and training workshops.',
            'आगामी संकाय विकास कार्यक्रमों एवं राष्ट्रीय संगोष्ठियों में सहभागिता करें।',
            null, null,
            'View & Register', 'कार्यक्रम पंजीकरण', 'index.php?page=events',
            null, null, null, null, null,
            1, 7,
        ],
        [
            'ngo', 'cards_progress',
            'NGO & Social Welfare', 'सामुदायिक सेवा एवं समाज कल्याण',
            'Social Welfare Projects & Volunteer Outreach', 'सक्रिय जन-कल्याण परियोजनाएँ एवं स्वयंसेवक',
            'Community-first projects across rural literacy, preventive health, women empowerment, and green stewardship.',
            'ग्रामीण साक्षरता, स्वास्थ्य जांच, महिला सशक्तिकरण और पर्यावरण संरक्षण पहल।',
            null, null,
            'Join as Volunteer', 'स्वयंसेवक बनें', 'index.php?page=ngo',
            null, null, null, null, null,
            1, 8,
        ],
        [
            'awards', 'split_highlight',
            'Awards & Achievements', '17 अधिकृत सम्मान एवं फ़ेलोशिप',
            'Yuva Shakti Awards, Fellowships & Recognitions', 'पुरस्कार, फ़ेलोशिप एवं सम्मान',
            null, null,
            'Conferring National, International, Excellence, Research, Innovation, Teacher, Student, Youth, Women Leadership, Social Service, and Environmental Awards alongside YSERF Fellowships and Scholarships.',
            'शिक्षा, अनुसंधान, नवाचार एवं समाज सेवा में उत्कृष्ट योगदान के लिए 17 श्रेणियों में सम्मान और फ़ेलोशिप।',
            'Nominate & View 17 Categories', 'नामांकन व पुरस्कार देखें', 'index.php?page=awards',
            null, null, null,
            'assets/images/awards/awards-ceremony.webp', null,
            1, 9,
        ],
        [
            'gallery', 'gallery_grid',
            'Institutional Gallery', 'दृश्य झलकियाँ',
            'Campus, Labs & Outreach Gallery', 'कार्यक्रम एवं परिसर गैलरी',
            'Explore highlights from classrooms, vocational workshops, community camps, and award ceremonies.',
            'कक्षाओं, कार्यशालाओं, सामुदायिक शिविरों और सम्मान समारोहों की झलकियाँ।',
            null, null,
            'Open Full Gallery', 'संपूर्ण गैलरी', 'index.php?page=gallery',
            null, null, null, null, null,
            1, 10,
        ],
        [
            'donations', 'navy_cta',
            'Transparent Philanthropy & CSR', 'पारदर्शी समाज कल्याण एवं सीएसआर',
            'Support Youth Scholarships, Rural Labs & Community Health', 'शिक्षा, शोध और ग्रामीण उत्थान में सहयोग करें',
            null, null,
            'Every contribution is logged in the YSERF ledger and generates an instant server-serialized receipt verifiable online via QR & Serial Verification.',
            'प्रत्येक दान पर ऑनलाइन क्यूआर-सत्यापित रसीद एवं पारदर्शी उपयोग विवरण उपलब्ध है।',
            'Donate Now', 'दान करें', 'index.php?page=donate',
            null, null, null, null, null,
            1, 11,
        ],
        [
            'news', 'cards_grid',
            'Latest News & Updates', 'ताज़ा समाचार एवं अद्यतन',
            'Foundation News & Announcements', 'संस्था समाचार एवं सूचनाएँ',
            'Official updates, admissions notices, and recent foundation milestones.',
            'आधिकारिक सूचनाएँ, प्रवेश अद्यतन और प्रमुख उपलब्धियाँ।',
            null, null,
            'All News', 'सभी समाचार', 'index.php?page=gallery',
            null, null, null, null, null,
            1, 12,
        ],
        [
            'contact', 'contact_split',
            'Contact YSERF', 'संपर्क सूत्र',
            'Get in Touch With Us', 'कार्यालय एवं सहायता केंद्र',
            null, null,
            'Reach out for course admissions, Chapter 54 research collaborations, CSR partnerships, or volunteer onboarding.',
            'पाठ्यक्रम प्रवेश, शोध सहयोग, सीएसआर भागीदारी या स्वयंसेवक पंजीकरण के लिए संपर्क करें।',
            'Verify Certificate', 'प्रमाणपत्र सत्यापित करें', 'index.php?page=verify',
            'Policies & Legal', 'नीतियाँ एवं विधिक', 'index.php?page=policies',
            null, null,
            1, 13,
        ],
    ];

    $psStmt = $pdo->prepare(
        'INSERT INTO page_sections
         (page_slug, section_key, layout_variant, badge_en, badge_hi, title_en, title_hi, subtitle_en, subtitle_hi,
          body_en, body_hi, cta_primary_text_en, cta_primary_text_hi, cta_primary_url,
          cta_secondary_text_en, cta_secondary_text_hi, cta_secondary_url, image_path, secondary_image_path,
          is_visible, sort_order, status, published_at)
         VALUES ("home", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "published", NOW())
         ON DUPLICATE KEY UPDATE
          badge_en = VALUES(badge_en), badge_hi = VALUES(badge_hi), title_en = VALUES(title_en), title_hi = VALUES(title_hi),
          subtitle_en = VALUES(subtitle_en), subtitle_hi = VALUES(subtitle_hi), body_en = VALUES(body_en), body_hi = VALUES(body_hi),
          cta_primary_text_en = VALUES(cta_primary_text_en), cta_primary_text_hi = VALUES(cta_primary_text_hi), cta_primary_url = VALUES(cta_primary_url),
          cta_secondary_text_en = VALUES(cta_secondary_text_en), cta_secondary_text_hi = VALUES(cta_secondary_text_hi), cta_secondary_url = VALUES(cta_secondary_url),
          image_path = VALUES(image_path), secondary_image_path = VALUES(secondary_image_path), sort_order = VALUES(sort_order), status = "published"'
    );
    foreach ($sections as $sec) {
        $psStmt->execute($sec);
    }

    // Seed cards inside vision_mission section
    $vmId = (int) $pdo->query('SELECT id FROM page_sections WHERE page_slug = "home" AND section_key = "vision_mission"')->fetchColumn();
    if ($vmId > 0 && (int) $pdo->query("SELECT COUNT(*) FROM page_section_items WHERE section_id = {$vmId}")->fetchColumn() === 0) {
        $psiStmt = $pdo->prepare(
            'INSERT INTO page_section_items (section_id, title_en, title_hi, subtitle_en, subtitle_hi, body_en, body_hi, icon, tone, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $psiStmt->execute([$vmId, 'An Educated, Innovative, Self-Reliant & Inclusive Society', 'एक शिक्षित, नवाचारी, आत्मनिर्भर एवं समावेशी समाज', 'Vision', 'दृष्टि', 'Empowering Youth • Enriching Society • Building a Sustainable Future.', 'युवा सशक्तिकरण • समाज कल्याण • सतत भविष्य निर्माण।', 'bi-eye-fill', 'navy', 1]);
        $psiStmt->execute([$vmId, 'Six Strategic Action Pillars', 'छह रणनीतिक कार्य स्तंभ', 'Mission', 'मिशन', 'Education, Research, Innovation, Skill Development, Social Welfare, and Sustainable Development working together across urban and rural clusters.', 'शिक्षा, अनुसंधान, नवाचार, कौशल विकास, समाज कल्याण और सतत विकास।', 'bi-bullseye', 'green', 2]);
        $psiStmt->execute([$vmId, 'Accessible Knowledge & Accountability', 'सुलभ ज्ञान एवं पारदर्शी प्रशासन', 'Key Objectives', 'मुख्य उद्देश्य', 'Deliver practical skill certification, open academic journals, grassroots health/rural drives, and QR-verified institutional governance.', 'व्यावहारिक कौशल प्रमाणन, मुक्त शोध प्रकाशन, स्वास्थ्य/ग्रामीण अभियान एवं क्यूआर-सत्यापित प्रशासन।', 'bi-check2-circle', 'gold', 3]);
    }

    // 4. Seed CMS Pages with SEO metadata
    $pagesSeed = [
        ['home', 'YSERF — Yuva Shakti Education, Research & Social Welfare Foundation', 'YSERF — युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन', 'An integrated institutional platform for education, research, vocational skills, and social welfare.', 'शिक्षा, अनुसंधान और समाज कल्याण का एकीकृत मंच।', 'YSERF — Yuva Shakti Education, Research & Social Welfare Foundation', 'Official institutional portal of YSERF covering 13 departments, 73 courses, Chapter 54 research labs, NGO initiatives, and QR credential verification.', 'YSERF, Yuva Shakti Foundation, Education, Research, Skill Development, NGO, Kanpur Nagar'],
        ['about', 'About YSERF — Institutional Profile', 'YSERF संस्थान परिचय', 'Yuva Shakti Education, Research & Social Welfare Foundation (ESTD. 2026) bridges accessible skill education, open research, and community welfare.', 'युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन (स्थापना 2026) सुलभ शिक्षा, मुक्त शोध और समाज कल्याण के लिए समर्पित है।', 'About YSERF — Institutional Profile', 'Learn about YSERF mission, registered office in Kanpur Nagar, departments, and statutory governance.', 'About YSERF, Foundation Profile, Kanpur Nagar'],
        ['vision', 'Vision, Mission & Objectives', 'दृष्टि, लक्ष्य एवं उद्देश्य', 'Empowering Youth, Enriching Society, Building a Sustainable Future through Education, Research, Innovation, Skill Development, and Social Welfare.', 'शिक्षा, अनुसंधान, नवाचार, कौशल विकास और समाज कल्याण के माध्यम से युवा सशक्तिकरण एवं सतत विकास।', 'Vision, Mission & Objectives — YSERF', 'Official motto, vision, mission pillars, and institutional objectives of YSERF.', 'YSERF Vision, Mission, Motto'],
        ['policies', 'Policies, Privacy & Legal Governance', 'नीतियाँ, गोपनीयता एवं विधिक सूचना', 'Statutory Registry Status: TBC. Student, child, donor, and beneficiary records are protected under strict server-side RBAC.', 'वैधानिक स्थिति: TBC. विद्यार्थी, लाभार्थी एवं दानदाता डेटा पूर्णतः सुरक्षित और भूमिका-नियंत्रित है।', 'Policies & Legal — YSERF', 'Statutory disclosures, credential policies, privacy protections, and donation terms of YSERF.', 'YSERF Policies, Privacy, 80G, Statutory Registry'],
    ];
    $pgStmt = $pdo->prepare(
        'INSERT INTO cms_pages (slug, title_en, title_hi, body_en, body_hi, seo_title, seo_description, meta_keywords, status, published_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, "published", NOW())
         ON DUPLICATE KEY UPDATE title_en = VALUES(title_en), title_hi = VALUES(title_hi), body_en = VALUES(body_en), body_hi = VALUES(body_hi), seo_title = VALUES(seo_title), seo_description = VALUES(seo_description), meta_keywords = VALUES(meta_keywords), status = "published"'
    );
    foreach ($pagesSeed as $pg) {
        $pgStmt->execute($pg);
    }

    // 5. Enrich org_settings for dynamic header, branding, contact, and footer
    $extraSettings = [
        ['brand_logo_path', 'assets/images/logo/yserf-crest.webp', 'branding'],
        ['brand_short', 'YSERF', 'branding'],
        ['estd_year', 'ESTD. 2026', 'branding'],
        ['motto_en', 'Education • Research • Service • Innovation • Humanity • Nation Building', 'branding'],
        ['motto_hi', 'विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण', 'branding'],
        ['footer_about_en', 'Yuva Shakti Education, Research & Social Welfare Foundation — Empowering youth through education, open research, vocational skill development, and transparent community welfare.', 'footer'],
        ['footer_about_hi', 'युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन — शिक्षा, मुक्त शोध, कौशल विकास और पारदर्शी समाज कल्याण के लिए समर्पित।', 'footer'],
        ['copyright_text', 'Yuva Shakti Education, Research & Social Welfare Foundation (YSERF). All rights reserved.', 'footer'],
        ['social_youtube', '', 'social'],
        ['social_linkedin', '', 'social'],
    ];
    $setStmt = $pdo->prepare('INSERT INTO org_settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    foreach ($extraSettings as $st) {
        $setStmt->execute($st);
    }

    // Backfill slugs on cms_posts
    $pdo->exec('UPDATE cms_posts SET slug = CONCAT(post_type, "-", id) WHERE slug IS NULL');

    $pdo->commit();
    echo "Dynamic CMS seeded successfully.\n";
} catch (\Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, 'CMS Seed failed: ' . $e->getMessage() . "\n");
    exit(1);
}
