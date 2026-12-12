<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__, 2));

use Yserf\Core\App;

$app = App::boot(dirname(__DIR__, 2));
$pdo = $app->pdo();

$pdo->beginTransaction();

try {
    // 1. Seed all 14 YSERF SRS Roles
    $roles = [
        ['super_admin', 'Super Admin / IT Administrator', 'सुपर एडमिन / आईटी प्रशासक', 'Full platform, RBAC, security and system configuration access', 'admin', 'portal.php?module=dashboard', 1],
        ['founder_trustee', 'Founder / Managing Trustee', 'संस्थापक / प्रबंध न्यासी', 'Executive foundation oversight, strategic performance and key approvals', 'trustee', 'portal.php?module=dashboard', 2],
        ['board_trustee', 'Board of Trustees', 'न्यासी मंडल', 'Governance dashboard, resolutions, approved reports and board decisions', 'trustee', 'portal.php?module=dashboard', 3],
        ['department_head', 'Department Head', 'विभागाध्यक्ष', 'Department courses, faculty, students, activities and departmental approvals', 'department', 'portal.php?module=dashboard', 4],
        ['institution_head', 'Institution Head', 'संस्थान प्रमुख', 'Institution wing staff, programmes, students and operational reports', 'institution', 'portal.php?module=dashboard', 5],
        ['faculty', 'Faculty / Trainer', 'संकाय / प्रशिक्षक', 'Assigned courses, batches, student attendance, assessments and results', 'faculty', 'portal.php?module=dashboard', 6],
        ['office_staff', 'Office / Operations Staff', 'कार्यालय / संचालन स्टाफ', 'Admissions processing, student records, documents, enquiries and events', 'staff', 'portal.php?module=dashboard', 7],
        ['accounts', 'Accounts / Finance Team', 'लेखा एवं वित्त टीम', 'Fee collection, payments, donations, expenses, refunds and reconciliation', 'accounts', 'portal.php?module=dashboard', 8],
        ['admission_coordinator', 'Admission Coordinator', 'प्रवेश समन्वयक', 'Admission applications, document verification and student registration', 'admission', 'portal.php?module=dashboard', 9],
        ['student', 'Student', 'विद्यार्थी', 'Personal profile, enrolments, attendance, results, fees and documents', 'student', 'portal.php?module=dashboard', 10],
        ['volunteer', 'Volunteer / NGO Coordinator', 'स्वयंसेवक / एनजीओ समन्वयक', 'Volunteer applications, project assignments, field activities and reports', 'volunteer', 'portal.php?module=dashboard', 11],
        ['researcher', 'Researcher / Author', 'शोधकर्ता / लेखक', 'Research submissions, peer review status, revisions and event registrations', 'researcher', 'portal.php?module=dashboard', 12],
        ['donor', 'Donor', 'दानदाता', 'Donation history, 80G tax receipts and approved campaign updates', 'donor', 'portal.php?module=dashboard', 13],
        ['public_user', 'Public User', 'सामान्य उपयोगकर्ता', 'Public catalogue, admissions, donations and QR document verification', 'public', 'index.php', 14],
    ];

    $roleStmt = $pdo->prepare(
        'INSERT INTO roles (slug, name, display_name_en, display_name_hi, description, portal_key, dashboard_route, sort_order, active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
         ON DUPLICATE KEY UPDATE
           slug = VALUES(slug),
           display_name_en = VALUES(display_name_en),
           display_name_hi = VALUES(display_name_hi),
           description = VALUES(description),
           portal_key = VALUES(portal_key),
           dashboard_route = VALUES(dashboard_route),
           sort_order = VALUES(sort_order)'
    );
    foreach ($roles as $r) {
        $roleStmt->execute([$r[0], $r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6]]);
    }

    // Load role ID map
    $roleIds = [];
    foreach ($pdo->query('SELECT id, slug FROM roles') as $row) {
        $roleIds[$row['slug']] = (int) $row['id'];
    }

    // 2. Seed comprehensive permissions
    $permissions = [
        'dashboard.view' => 'View role workspace dashboard',
        'org.view' => 'View organisation profile, departments and institutions',
        'org.manage' => 'Manage departments and institutions',
        'org.staff' => 'View staff directory',
        'academic.view' => 'View courses, categories and faculty',
        'academic.manage' => 'Create and manage courses and batches',
        'academic.batches' => 'View and manage assigned batches',
        'admission.view' => 'View admission applications',
        'admission.manage' => 'Review and approve admission applications',
        'student.view' => 'View student records within scope',
        'student.manage' => 'Manage student registrations and enrolments',
        'attendance.view' => 'View attendance records',
        'attendance.manage' => 'Mark and update attendance',
        'assessment.view' => 'View assessments',
        'assessment.manage' => 'Create assessments and enter marks',
        'results.view' => 'View marksheets and results',
        'fees.view' => 'View fee structures, ledgers and receipts',
        'fees.manage' => 'Collect fees, apply concessions and reconcile',
        'ngo.view' => 'View NGO projects and field activities',
        'ngo.manage' => 'Manage NGO projects, budgets and beneficiaries',
        'volunteer.view' => 'View volunteer directory, assignments and certificates',
        'volunteer.manage' => 'Screen volunteer applications and assign projects',
        'research.view' => 'View research submissions and repository',
        'research.submit' => 'Submit manuscripts and theses',
        'research.review' => 'Review research submissions',
        'events.view' => 'View FDPs, workshops, seminars and conferences',
        'events.manage' => 'Manage events and participant attendance',
        'awards.view' => 'View award categories, nominations and awardees',
        'awards.manage' => 'Evaluate nominations and confer awards',
        'document.view' => 'View issued documents within scope',
        'document.issue' => 'Generate and revoke official documents',
        'document.verify' => 'Verify documents by serial and QR',
        'donation.view' => 'View campaigns, donations and 80G receipts',
        'donation.manage' => 'Manage campaigns, donors and donation refunds',
        'finance.view' => 'View income, project expenses and financial reports',
        'finance.manage' => 'Record income and expenses',
        'finance.approve' => 'Approve financial expenditures',
        'cms.manage' => 'Manage website pages, news, gallery and policies',
        'reports.academic' => 'View academic and admission reports',
        'reports.finance' => 'View fee and financial reports',
        'reports.ngo' => 'View NGO and volunteer impact reports',
        'reports.research' => 'View research reports',
        'reports.export' => 'Export approved datasets',
        'approvals.manage' => 'Approve or reject governance requests',
        'admin.users' => 'Manage user accounts and role assignments',
        'admin.roles' => 'Manage roles and permissions matrix',
        'admin.logs' => 'Inspect audit and security logs',
        'admin.settings' => 'Manage organisation, language, payment and system config',
    ];

    $permStmt = $pdo->prepare(
        'INSERT INTO permissions (code, description) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE description = VALUES(description)'
    );
    foreach ($permissions as $code => $desc) {
        $permStmt->execute([$code, $desc]);
    }

    $permIds = [];
    foreach ($pdo->query('SELECT id, code FROM permissions') as $row) {
        $permIds[$row['code']] = (int) $row['id'];
    }

    // 3. Map role permissions accurately
    $rolePerms = [
        'super_admin' => array_keys($permissions),
        'founder_trustee' => ['dashboard.view', 'org.view', 'org.manage', 'org.staff', 'academic.view', 'admission.view', 'student.view', 'results.view', 'fees.view', 'ngo.view', 'ngo.manage', 'volunteer.view', 'research.view', 'events.view', 'awards.view', 'awards.manage', 'document.view', 'document.verify', 'donation.view', 'finance.view', 'finance.approve', 'cms.manage', 'reports.academic', 'reports.finance', 'reports.ngo', 'reports.research', 'reports.export', 'approvals.manage', 'admin.logs'],
        'board_trustee' => ['dashboard.view', 'org.view', 'org.staff', 'academic.view', 'ngo.view', 'research.view', 'events.view', 'awards.view', 'document.verify', 'donation.view', 'finance.view', 'finance.approve', 'reports.academic', 'reports.finance', 'reports.ngo', 'reports.research', 'approvals.manage'],
        'department_head' => ['dashboard.view', 'org.view', 'org.staff', 'academic.view', 'academic.manage', 'academic.batches', 'admission.view', 'admission.manage', 'student.view', 'attendance.view', 'assessment.view', 'results.view', 'ngo.view', 'research.view', 'research.review', 'events.view', 'events.manage', 'awards.view', 'document.view', 'document.issue', 'document.verify', 'reports.academic', 'reports.research', 'approvals.manage'],
        'institution_head' => ['dashboard.view', 'org.view', 'org.staff', 'academic.view', 'academic.manage', 'academic.batches', 'admission.view', 'student.view', 'attendance.view', 'assessment.view', 'results.view', 'ngo.view', 'events.view', 'events.manage', 'document.view', 'document.verify', 'reports.academic', 'approvals.manage'],
        'faculty' => ['dashboard.view', 'org.view', 'academic.view', 'academic.batches', 'student.view', 'attendance.view', 'attendance.manage', 'assessment.view', 'assessment.manage', 'results.view', 'research.view', 'research.submit', 'events.view', 'document.view', 'document.verify', 'reports.academic'],
        'office_staff' => ['dashboard.view', 'org.view', 'org.staff', 'academic.view', 'admission.view', 'admission.manage', 'student.view', 'student.manage', 'attendance.view', 'events.view', 'events.manage', 'document.view', 'document.issue', 'document.verify', 'cms.manage', 'reports.academic'],
        'accounts' => ['dashboard.view', 'org.view', 'fees.view', 'fees.manage', 'donation.view', 'donation.manage', 'finance.view', 'finance.manage', 'document.view', 'document.verify', 'reports.finance', 'reports.export'],
        'admission_coordinator' => ['dashboard.view', 'org.view', 'academic.view', 'admission.view', 'admission.manage', 'student.view', 'student.manage', 'fees.view', 'document.view', 'document.verify', 'reports.academic'],
        'student' => ['dashboard.view', 'academic.view', 'admission.view', 'student.view', 'attendance.view', 'results.view', 'fees.view', 'events.view', 'document.view', 'document.verify'],
        'volunteer' => ['dashboard.view', 'org.view', 'ngo.view', 'volunteer.view', 'events.view', 'document.view', 'document.verify', 'reports.ngo'],
        'researcher' => ['dashboard.view', 'org.view', 'research.view', 'research.submit', 'events.view', 'awards.view', 'document.view', 'document.verify'],
        'donor' => ['dashboard.view', 'ngo.view', 'donation.view', 'document.view', 'document.verify'],
        'public_user' => ['org.view', 'academic.view', 'events.view', 'document.verify'],
    ];

    $rpStmt = $pdo->prepare('INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)');
    foreach ($rolePerms as $slug => $codes) {
        $rid = $roleIds[$slug] ?? null;
        if (!$rid) {
            continue;
        }
        foreach ($codes as $code) {
            if (isset($permIds[$code])) {
                $rpStmt->execute([$rid, $permIds[$code]]);
            }
        }
    }

    // 4. Seed 13 Departments
    $departments = [
        ['DEPT-01', 'Education', 'शिक्षा विभाग', 'Education for All', 'सभी के लिए शिक्षा', 'Education & Tech', 'Accessible academic programs, teacher training, bridge schooling, and QR-verified student credentials.', 'assets/images/departments/education.webp', 1],
        ['DEPT-02', 'Research', 'अनुसंधान विभाग', 'Research & Innovation', 'अनुसंधान एवं नवाचार', 'Education & Tech', 'Open-access academic journal, thesis repository, Chapter 54 Labs, DOI indexing, FDP workshops, and conferences.', 'assets/images/departments/research.webp', 2],
        ['DEPT-03', 'Skill Development', 'कौशल विकास विभाग', 'Skill India', 'कौशल भारत', 'Youth & Awards', 'Job-ready vocational training including Tailoring, Beautician, Mobile Repairing, Electrical, Plumbing & Handicrafts.', 'assets/images/departments/skill.webp', 3],
        ['DEPT-04', 'Women & Child', 'महिला एवं बाल विकास', 'Women & Child Welfare', 'महिला एवं बाल कल्याण', 'Social & Health', 'Women empowerment training, child rights awareness, maternal & child nutrition, and Self Help Group (SHG) support.', 'assets/images/departments/women-child.webp', 4],
        ['DEPT-05', 'Health', 'स्वास्थ्य विभाग', 'Health for All', 'सभी के लिए स्वास्थ्य', 'Social & Health', 'Preventive healthcare camps, Yoga & Meditation wellness, health & hygiene awareness, and healthcare research.', 'assets/images/departments/health.webp', 5],
        ['DEPT-06', 'Food & Clothing', 'भोजन एवं वस्त्र सहायता', 'Hunger & Poverty Relief', 'भूख एवं गरीबी उन्मूलन', 'Social & Health', 'Community food distribution drives, winter clothing & blanket banks, and emergency ration support for vulnerable families.', 'assets/images/departments/welfare.webp', 6],
        ['DEPT-07', 'Environment', 'पर्यावरण विभाग', 'Green India', 'हरित भारत', 'Rural & Green', 'Tree plantation campaigns, water conservation centres, environmental awareness, and climate-resilient practices.', 'assets/images/departments/environment.webp', 7],
        ['DEPT-08', 'Rural Development', 'ग्रामीण विकास विभाग', 'Rural Transformation', 'ग्रामीण रूपांतरण', 'Rural & Green', 'Farmer Training, Organic Farming, Soil Testing Labs, Village Resource Centres, and Smart Village Development.', 'assets/images/departments/rural.webp', 8],
        ['DEPT-09', 'Tribal Welfare', 'जनजातीय कल्याण विभाग', 'Inclusive Development', 'समावेशी विकास', 'Rural & Green', 'Equitable access to education, cultural preservation, healthcare outreach, and livelihood linkages for tribal communities.', 'assets/images/departments/welfare.webp', 9],
        ['DEPT-10', 'Entrepreneurship', 'उद्यमिता विकास विभाग', 'Youth Empowerment', 'युवा सशक्तिकरण', 'Youth & Awards', 'Incubation & Startup Centres, micro-enterprise mentoring, financial literacy, and youth leadership development.', 'assets/images/departments/skill.webp', 10],
        ['DEPT-11', 'Social Welfare', 'समाज कल्याण विभाग', 'Social Impact', 'सामाजिक प्रभाव', 'Social & Health', 'Integrated CSR partnerships, civic awareness, volunteer mobilization, and transparent 80G/12AB impact reporting.', 'assets/images/departments/welfare.webp', 11],
        ['DEPT-12', 'Awards', 'पुरस्कार एवं सम्मान विभाग', 'Yuva Shakti Awards', 'युवा शक्ति पुरस्कार', 'Youth & Awards', 'Conferring National, International, Research, Teacher, Student & Social Service Awards with QR-verified certificates.', 'assets/images/departments/awards.webp', 12],
        ['DEPT-13', 'Digital Technology', 'डिजिटल प्रौद्योगिकी विभाग', 'Digital India', 'डिजिटल इंडिया', 'Education & Tech', 'Computer & IT, Programming (Python, Java, AI, Data Science, Cyber Security), Graphic Design & Digital Portals.', 'assets/images/departments/digital.webp', 13],
    ];

    $deptStmt = $pdo->prepare(
        'INSERT INTO departments (code, name_en, name_hi, website_section_en, website_section_hi, cluster_group, summary_en, image_path, sort_order, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "published")
         ON DUPLICATE KEY UPDATE
           name_en = VALUES(name_en), name_hi = VALUES(name_hi),
           website_section_en = VALUES(website_section_en), website_section_hi = VALUES(website_section_hi),
           cluster_group = VALUES(cluster_group), summary_en = VALUES(summary_en),
           image_path = VALUES(image_path), sort_order = VALUES(sort_order), status = "published"'
    );
    foreach ($departments as $d) {
        $deptStmt->execute($d);
    }

    $deptIds = [];
    foreach ($pdo->query('SELECT id, code FROM departments') as $row) {
        $deptIds[$row['code']] = (int) $row['id'];
    }

    // 5. Seed Institutions (5 Pillars + key centres)
    $institutions = [
        ['INST-MEDIA', 'media', 'YUVA SHAKTI Media & Digital Knowledge Network', 'युवा शक्ति मीडिया एवं डिजिटल ज्ञान नेटवर्क', 'Newspapers (English & Hindi), Web TV, Online Radio, Podcasts, Digital Library & Publishing Division (20 Wings).', 'Ghatampur / Lucknow & Digital', 'assets/images/institutions/media-network.webp'],
        ['INST-CH54', 'chapter54', 'Chapter 54 — Research & Innovation Establishments', 'अध्याय 54 — अनुसंधान एवं नवाचार संस्थान', 'Specialized Research Institutes, AI & Robotics Labs, Data Science, Cyber Security, Patent & Incubation Centres (20 Establishments).', 'Kanpur Nagar / Research Wing', 'assets/images/institutions/chapter54-labs.webp'],
        ['INST-AGRI', 'agriculture', 'Agriculture & Rural Development Centres', 'कृषि एवं ग्रामीण विकास केंद्र', 'Farmer Training, Organic Farming, Soil Testing Labs, Seed Banks, Water Conservation & Smart Village Centres (14 Centres).', '18 Gram Panchayats, UP', 'assets/images/institutions/agriculture-rural.webp'],
        ['INST-HON', 'honours', 'Awards, Honours & Certifications Academy', 'पुरस्कार, सम्मान एवं प्रमाणपत्र अकादमी', 'National/International Awards, Fellowships, Scholarships & Professional Development Certifications (17 Honours).', 'National & Online', 'assets/images/awards/awards-ceremony.webp'],
        ['INST-CUL', 'culture', 'Indian Culture & Heritage Preservation Centre', 'भारतीय संस्कृति एवं विरासत केंद्र', 'Indian Knowledge Systems, Sanskrit, Moral Education, Yoga, Meditation, Bhajan, Kirtan & Spiritual Discourses (9 Initiatives).', 'Community & Heritage Wing', 'assets/images/institutions/heritage-culture.webp'],
    ];

    $instStmt = $pdo->prepare(
        'INSERT INTO institutions (code, pillar, name_en, name_hi, description_en, location, image_path, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, "active")
         ON DUPLICATE KEY UPDATE name_en = VALUES(name_en), name_hi = VALUES(name_hi), description_en = VALUES(description_en), image_path = VALUES(image_path)'
    );
    foreach ($institutions as $inst) {
        $instStmt->execute($inst);
    }
    $firstInstId = (int) $pdo->query('SELECT id FROM institutions LIMIT 1')->fetchColumn();

    // 6. Seed all 73 Courses across 8 Categories
    $categories = [
        ['DEPT-13', 'Computer & IT Courses', 'कंप्यूटर एवं आईटी', '3–6 Months', 2200, '10th / 12th Pass', 'Rahul Kushwaha', 'assets/images/courses/it-classroom.webp', ['Basic Computer Certificate', 'Advanced Computer Applications', 'CCC Preparation', 'MS Office (Word, Excel, PowerPoint)', 'Advanced Excel & Data Analytics', 'Tally Prime with GST', 'Computer Typing (Hindi & English)', 'Desktop Publishing (DTP)']],
        ['DEPT-13', 'Programming & Technology', 'प्रोग्रामिंग एवं तकनीक', '4–6 Months', 3800, '12th / Graduate / Tech Learners', 'Er. Prateek Mishra', 'assets/images/courses/programming-lab.webp', ['Python Programming', 'C & C++ Programming', 'Java Programming', 'Web Development (HTML, CSS, JavaScript)', 'Full Stack Development', 'Artificial Intelligence (AI)', 'Machine Learning', 'Data Science', 'Cyber Security']],
        ['DEPT-13', 'Digital Skills & Graphic Design', 'डिजिटल स्किल्स व ग्राफिक डिज़ाइन', '3 Months', 2600, '10th Pass & Creative Learners', 'Neha Chaturvedi', 'assets/images/courses/design-studio.webp', ['Graphic Designing', 'Adobe Photoshop', 'CorelDRAW', 'Video Editing', 'Digital Marketing', 'Social Media Management', 'Canva Designing', 'AI Tools & Prompt Engineering', 'Website Designing']],
        ['DEPT-01', 'Education & Teaching Courses', 'शिक्षा एवं शिक्षण कौशल', '3–6 Months', 2500, '12th / Graduate / Aspiring Educators', 'Dr. Kavita Joshi', 'assets/images/departments/education.webp', ['English Speaking Certificate', 'Spoken English', 'Basic Mathematics', 'Primary Education Foundation', 'Child Development & Learning', 'Teaching Skills Development', 'Classroom Management', 'Educational Technology', 'Basic Science & General Knowledge']],
        ['DEPT-03', 'Skill Development & Vocational Courses', 'कौशल विकास एवं व्यावसायिक', '3–6 Months', 1800, '8th / 10th / 12th & Youth/Women', 'Sunita Prajapati', 'assets/images/courses/skill-workshop.webp', ['Tailoring & Fashion Designing', 'Beautician Training', 'Entrepreneurship Development', 'Mobile Repairing', 'Electrical Training', 'Plumbing Skills', 'Food Processing', 'Handicraft Training', 'Self Employment Training']],
        ['DEPT-02', 'Research & Academic Programs', 'अनुसंधान एवं अकादमिक', '3 Months', 3200, 'UG / PG / PhD Scholars & Faculty', 'Prof. S. K. Dubey', 'assets/images/research/research-lab.webp', ['Research Methodology', 'Academic Writing', 'Research Paper Writing', 'Literature Review', 'Statistical Analysis (SPSS)', 'Python for Research', 'Data Collection & Analysis', 'Reference Management (Mendeley, Zotero)', 'Intellectual Property Rights (IPR)', 'Research Ethics & Publication Ethics']],
        ['DEPT-11', 'Social Welfare & Community Development', 'समाज कल्याण एवं सामुदायिक विकास', '2–3 Months', 1500, 'Open to Students, SHGs & Volunteers', 'Rajeshwar Prasad', 'assets/images/ngo/community-development.webp', ['Women Empowerment Training', 'Child Rights Awareness', 'Rural Development Training', 'Health & Hygiene Awareness', 'Environmental Awareness', 'Disaster Management Awareness', 'Financial Literacy', 'Self Help Group (SHG) Training', 'NGO Management & Leadership', 'Social Entrepreneurship']],
        ['DEPT-10', 'Professional & Office Management', 'ऑफिस एवं प्रोफेशनल मैनेजमेंट', '3 Months', 2400, '12th / Graduate / Job Seekers', 'Priyanka Saxena', 'assets/images/courses/office-management.webp', ['Office Administration', 'Computerized Accounting', 'HR Management', 'Project Management', 'NGO Management', 'Advanced Excel for Office', 'Data Entry Operator', 'Communication & Personality Development', 'Leadership Development']],
    ];

    $courseStmt = $pdo->prepare(
        'INSERT INTO courses (department_id, category_en, category_hi, code, title_en, duration, mode, eligibility, fees, certificate_type, image_path, faculty_name, status, published_at)
         VALUES (?, ?, ?, ?, ?, ?, "Hybrid / Classroom", ?, ?, "YSERF QR Certificate", ?, ?, "published", NOW())
         ON DUPLICATE KEY UPDATE
           department_id = VALUES(department_id), category_en = VALUES(category_en), category_hi = VALUES(category_hi),
           title_en = VALUES(title_en), duration = VALUES(duration), eligibility = VALUES(eligibility),
           fees = VALUES(fees), image_path = VALUES(image_path), faculty_name = VALUES(faculty_name), status = "published"'
    );

    foreach ($categories as $cIdx => $cat) {
        $did = $deptIds[$cat[0]] ?? $deptIds['DEPT-01'];
        foreach ($cat[8] as $iIdx => $title) {
            $code = sprintf('CRS-%d-%02d', $cIdx + 1, $iIdx + 1);
            $courseStmt->execute([$did, $cat[1], $cat[2], $code, $title, $cat[3], $cat[5], $cat[4], $cat[7], $cat[6]]);
        }
    }

    // 7. Seed 14 Role-Specific Individual Accounts (for portal verification & testing)
    // Note: Dr. Kavita Joshi holds multiple roles (faculty + department_head + researcher) to test multi-role workspace selector!
    $defaultPasswordHash = password_hash('Yserf@2026!', PASSWORD_BCRYPT);
    $seedUsers = [
        ['super_admin', 'admin.it', 'Aakash Pandey', 'admin@yserf.org', '+91 98390 00001', 'DEPT-13', null],
        ['founder_trustee', 'founder.trustee', 'Managing Trustee Office', 'founder@yserf.org', '+91 98390 00002', null, null],
        ['board_trustee', 'board.trustee', 'Board Governance Member', 'trustee@yserf.org', '+91 98390 00003', null, null],
        ['department_head', 'kavita.joshi', 'Dr. Kavita Joshi', 'hod@yserf.org', '+91 98390 00004', 'DEPT-01', null],
        ['institution_head', 'inst.head', 'Prof. S. K. Dubey', 'institution@yserf.org', '+91 98390 00005', 'DEPT-02', $firstInstId],
        ['faculty', 'prateek.mishra', 'Er. Prateek Mishra', 'faculty@yserf.org', '+91 98390 00006', 'DEPT-13', null],
        ['office_staff', 'office.ops', 'Priyanka Saxena', 'office@yserf.org', '+91 98390 00007', 'DEPT-10', null],
        ['accounts', 'accounts.fin', 'Raghav Gupta', 'accounts@yserf.org', '+91 98390 00008', null, null],
        ['admission_coordinator', 'admissions.coord', 'Neha Chaturvedi', 'admissions@yserf.org', '+91 98390 00009', 'DEPT-01', null],
        ['student', 'aarav.student', 'Aarav Srivastava', 'aarav.s@yserf-scholar.org', '+91 98391 44510', 'DEPT-13', null],
        ['volunteer', 'rituja.vol', 'Rituja Tiwari', 'volunteer@yserf.org', '+91 98390 00011', 'DEPT-11', null],
        ['researcher', 'meera.research', 'Meera Nair', 'meera.nair@yserf-scholar.org', '+91 94150 77821', 'DEPT-02', null],
        ['donor', 'vikram.donor', 'Vikramaditya Rao', 'donor@yserf.org', '+91 98390 00013', null, null],
        ['public_user', 'public.member', 'Citizen Member', 'member@yserf.org', '+91 98390 00014', null, null],
    ];

    $userStmt = $pdo->prepare(
        'INSERT INTO users (role_id, username, name, email, phone, password_hash, department_id, institution_id, active, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, "active")
         ON DUPLICATE KEY UPDATE
           role_id = VALUES(role_id), name = VALUES(name), department_id = VALUES(department_id),
           institution_id = VALUES(institution_id), active = 1, status = "active"'
    );
    foreach ($seedUsers as $u) {
        $did = $u[5] ? ($deptIds[$u[5]] ?? null) : null;
        $userStmt->execute([$roleIds[$u[0]], $u[1], $u[2], $u[3], $u[4], $defaultPasswordHash, $did, $u[6]]);
    }

    $userIds = [];
    foreach ($pdo->query('SELECT id, email FROM users') as $row) {
        $userIds[$row['email']] = (int) $row['id'];
    }

    // Assign primary roles in user_roles + multi-role for Dr. Kavita Joshi (hod@yserf.org)
    $checkUr = $pdo->prepare('SELECT id FROM user_roles WHERE user_id = ? AND role_id = ? LIMIT 1');
    $insertUr = $pdo->prepare(
        'INSERT INTO user_roles (user_id, role_id, department_id, institution_id, is_primary, approved_at, active)
         VALUES (?, ?, ?, ?, ?, NOW(), 1)'
    );
    $assignUserRole = static function (int $uid, int $rid, ?int $did, ?int $iid, int $isPrimary) use ($checkUr, $insertUr): void {
        $checkUr->execute([$uid, $rid]);
        if (!$checkUr->fetchColumn()) {
            $insertUr->execute([$uid, $rid, $did, $iid, $isPrimary]);
        }
    };
    foreach ($seedUsers as $u) {
        $uid = $userIds[$u[3]];
        $did = $u[5] ? ($deptIds[$u[5]] ?? null) : null;
        $assignUserRole($uid, $roleIds[$u[0]], $did, $u[6], 1);
    }
    // Multi-role assignments for Dr. Kavita Joshi (department_head + faculty + researcher)
    $hodUid = $userIds['hod@yserf.org'];
    $assignUserRole($hodUid, $roleIds['faculty'], $deptIds['DEPT-01'], null, 0);
    $assignUserRole($hodUid, $roleIds['researcher'], $deptIds['DEPT-02'], null, 0);

    // 8. Seed Academic Batch, Students, Attendance, Results, Fee Structure & Payments
    $pythonCourseId = (int) $pdo->query('SELECT id FROM courses WHERE code="CRS-2-01"')->fetchColumn();
    $resCourseId = (int) $pdo->query('SELECT id FROM courses WHERE code="CRS-6-01"')->fetchColumn();

    $pdo->prepare(
        'INSERT IGNORE INTO batches (course_id, department_id, code, title, faculty_user_id, session_label, start_date, schedule_text, status)
         VALUES (?, ?, "BATCH-2026-PY01", "Python Programming Batch A (2026-27)", ?, "2026-27", "2026-08-01", "Mon–Fri • 10:00 AM – 12:00 PM", "active"),
                (?, ?, "BATCH-2026-RM01", "Research Methodology Cohort (2026-27)", ?, "2026-27", "2026-08-10", "Tue–Sat • 02:00 PM – 04:00 PM", "active")'
    )->execute([
        $pythonCourseId, $deptIds['DEPT-13'], $userIds['faculty@yserf.org'],
        $resCourseId, $deptIds['DEPT-02'], $userIds['hod@yserf.org'],
    ]);
    $batchPyId = (int) $pdo->query('SELECT id FROM batches WHERE code="BATCH-2026-PY01"')->fetchColumn();
    $batchRmId = (int) $pdo->query('SELECT id FROM batches WHERE code="BATCH-2026-RM01"')->fetchColumn();

    $pdo->prepare(
        'INSERT IGNORE INTO students (user_id, registration_no, enrollment_no, full_name, father_name, mother_name, dob, email, phone, address, course_id, batch_id, department_id, session_label, centre_name, workflow_step, status)
         VALUES (?, "YSERF/2026/PRG/0101", "YSF/26/ENR/0101", "Aarav Srivastava", "Harish Chandra Srivastava", "Pratibha Srivastava", "2004-03-18", "aarav.s@yserf-scholar.org", "+91 98391 44510", "B-42, Indira Nagar, Sector 12, Lucknow, UP", ?, ?, ?, "2026-27", "YSERF Main Centre, Ghatampur, Kanpur Nagar", 7, "active"),
                (?, "YSERF/2026/RES/0102", "YSF/26/ENR/0102", "Meera Nair", "Krishnan Kutty Nair", "Geetha Nair", "2002-11-04", "meera.nair@yserf-scholar.org", "+91 94150 77821", "18, Civil Lines, Lucknow, UP", ?, ?, ?, "2026-27", "YSERF Research & Skill Hub, Kanpur Nagar", 7, "active")'
    )->execute([
        $userIds['aarav.s@yserf-scholar.org'], $pythonCourseId, $batchPyId, $deptIds['DEPT-13'],
        $userIds['meera.nair@yserf-scholar.org'], $resCourseId, $batchRmId, $deptIds['DEPT-02'],
    ]);
    $stu1Id = (int) $pdo->query('SELECT id FROM students WHERE registration_no="YSERF/2026/PRG/0101"')->fetchColumn();
    $stu2Id = (int) $pdo->query('SELECT id FROM students WHERE registration_no="YSERF/2026/RES/0102"')->fetchColumn();

    $pdo->prepare('INSERT IGNORE INTO enrolments (student_id, course_id, batch_id, status) VALUES (?, ?, ?, "active"), (?, ?, ?, "active")')
        ->execute([$stu1Id, $pythonCourseId, $batchPyId, $stu2Id, $resCourseId, $batchRmId]);

    $pdo->prepare('INSERT IGNORE INTO attendance_records (student_id, batch_id, attendance_date, status, marked_by) VALUES (?, ?, "2026-12-10", "present", ?), (?, ?, "2026-12-11", "present", ?), (?, ?, "2026-12-11", "present", ?)')
        ->execute([$stu1Id, $batchPyId, $userIds['faculty@yserf.org'], $stu1Id, $batchPyId, $userIds['faculty@yserf.org'], $stu2Id, $batchRmId, $userIds['hod@yserf.org']]);

    $pdo->prepare('INSERT IGNORE INTO assessments (id, batch_id, course_id, title, assessment_type, max_marks, exam_date, created_by) VALUES (1, ?, ?, "Term End Examination - Python", "final", 300, "2026-11-20", ?), (2, ?, ?, "Research Methodology Evaluation", "final", 300, "2026-11-25", ?)')
        ->execute([$batchPyId, $pythonCourseId, $userIds['faculty@yserf.org'], $batchRmId, $resCourseId, $userIds['hod@yserf.org']]);

    $pdo->prepare('INSERT IGNORE INTO results (id, assessment_id, student_id, theory_marks, lab_marks, field_marks, total_marks, percentage, grade, published_at) VALUES (1, 1, ?, 89, 94, 91, 274, 91.33, "O", NOW()), (2, 2, ?, 95, 97, 93, 285, 95.00, "O", NOW())')
        ->execute([$stu1Id, $stu2Id]);

    $pdo->prepare('INSERT IGNORE INTO fee_structures (id, course_id, title, amount, installments_allowed) VALUES (1, ?, "Python Programming Tuition Fee", 3800, 2), (2, ?, "Research Methodology Program Fee", 3200, 1)')
        ->execute([$pythonCourseId, $resCourseId]);

    $pdo->prepare('INSERT IGNORE INTO fee_payments (receipt_no, student_id, fee_structure_id, amount, payment_mode, transaction_ref, status, collected_by) VALUES ("YSERF-FEE-2026-3001", ?, 1, 3800, "UPI", "UPI-63490122", "paid", ?), ("YSERF-FEE-2026-3002", ?, 2, 3200, "NEFT", "NEFT-882104", "paid", ?)')
        ->execute([$stu1Id, $userIds['accounts@yserf.org'], $stu2Id, $userIds['accounts@yserf.org']]);

    // 9. Seed NGO Projects, Volunteers, Research, Events, Awards
    $pdo->prepare(
        'INSERT IGNORE INTO ngo_projects (code, title_en, title_hi, department_id, location, description_en, budget, spent, beneficiaries_target, beneficiaries_reached, image_path, status, start_date)
         VALUES ("NGO-PRJ-01", "Rural Digital Literacy & Bridge Learning Hubs", "ग्रामीण डिजिटल साक्षरता एवं सेतु शिक्षण केंद्र", ?, "18 Gram Panchayats, Kanpur Nagar", "Equipping rural youth and school students with foundational computing, digital literacy, and academic mentorship.", 450000, 285000, 800, 640, "assets/images/ngo/rural-literacy.webp", "active", "2026-07-01"),
                ("NGO-PRJ-02", "Open Community Health & Nutrition Screening", "सामुदायिक स्वास्थ्य एवं पोषण जांच शिविर", ?, "District Welfare Cluster", "Preventive maternal-child health screening, hygiene education, and nutrition awareness across underserved clusters.", 350000, 210000, 1500, 1150, "assets/images/ngo/community-health.webp", "active", "2026-08-15"),
                ("NGO-PRJ-03", "Green India Sapling & Water Conservation Drive", "हरित भारत वृक्षारोपण एवं जल संरक्षण अभियान", ?, "Ghatampur & Koriyan Cluster", "Community sapling plantation, rainwater harvesting awareness, and village eco-clubs.", 220000, 145000, 1000, 720, "assets/images/ngo/green-india.webp", "active", "2026-09-01")'
    )->execute([$deptIds['DEPT-01'], $deptIds['DEPT-05'], $deptIds['DEPT-07']]);

    $proj1Id = (int) $pdo->query('SELECT id FROM ngo_projects WHERE code="NGO-PRJ-01"')->fetchColumn();

    $pdo->prepare('INSERT IGNORE INTO volunteers (user_id, volunteer_code, full_name, email, phone, district, skills, availability, id_card_serial, status, joined_at) VALUES (?, "VOL-2026-001", "Rituja Tiwari", "volunteer@yserf.org", "+91 98390 00011", "Lucknow", "Digital Literacy, Youth Mentoring & Tailoring Camp", "Weekends & Field Camps", "YSERF-VOL-2026-8001", "active", "2026-08-01")')
        ->execute([$userIds['volunteer@yserf.org']]);
    $vol1Id = (int) $pdo->query('SELECT id FROM volunteers WHERE volunteer_code="VOL-2026-001"')->fetchColumn();

    $pdo->prepare('INSERT IGNORE INTO volunteer_assignments (id, volunteer_id, project_id, role_title, assigned_date, hours_logged, status) VALUES (1, ?, ?, "Field Literacy Coordinator", "2026-08-15", 48.0, "active")')
        ->execute([$vol1Id, $proj1Id]);

    $pdo->prepare('INSERT IGNORE INTO ngo_activities (id, project_id, title, activity_date, location, participants_count, summary, reported_by) VALUES (1, ?, "Weekend Digital Skills & Spoken English Camp", "2026-11-28", "Bawan Gram Panchayat Hub", 65, "Conducted hands-on MS Office and internet safety orientation for rural youth.", ?)')
        ->execute([$proj1Id, $userIds['volunteer@yserf.org']]);

    $pdo->prepare(
        'INSERT IGNORE INTO research_submissions (user_id, department_id, submission_ref, title, authors, category, abstract, doi, publication_serial, status, published_at)
         VALUES (?, ?, "RES-2026-001", "Evaluating Attendance Transparency & Learning Continuity in Community Institutes", "Dr. Kavita Joshi, Aarav Srivastava", "Journal Article", "Empirical assessment of structured attendance tracking and digital credentials across community training centres.", "10.55291/yserf.jds.2026.014", "YSERF-PUB-2026-8301", "published", NOW()),
                (?, ?, "RES-2026-002", "QR-Verified Academic Credentials for Low-Bandwidth Regions", "Meera Nair, Prof. S. K. Dubey", "Research Project", "Architecture for offline-resilient, server-verified QR academic certificates.", "10.55291/yserf.jds.2026.019", "YSERF-PUB-2026-8302", "published", NOW()),
                (?, ?, "RES-2026-003", "CSR Fund Utilization & Measurable Social Return Frameworks", "Ananya Sen", "Thesis / Dissertation", "Governance and impact measurement study for 80G/CSR welfare disbursements.", "10.55291/yserf.ths.2026.008", "YSERF-PUB-2026-8303", "published", NOW())'
    )->execute([$userIds['hod@yserf.org'], $deptIds['DEPT-02'], $userIds['meera.nair@yserf-scholar.org'], $deptIds['DEPT-02'], $userIds['meera.nair@yserf-scholar.org'], $deptIds['DEPT-02']]);

    $pdo->prepare(
        'INSERT IGNORE INTO events (id, event_type, title_en, title_hi, department_id, schedule_text, event_date, venue, coordinator_name, seats_total, seats_available, image_path, status)
         VALUES (1, "fdp", "5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology", "परिणाम-आधारित शिक्षा, एआई टूल्स और शोध पद्धति पर 5-दिवसीय राष्ट्रीय एफडीपी", ?, "18–22 Jan 2027 • Hybrid Mode", "2027-01-18", "YSERF Central Academic Block & Online", "Prof. S. K. Dubey", 60, 24, "assets/images/events/conference-fdp.webp", "open"),
                (2, "seminar", "Annual Symposium on Education Data, Scientometrics & Welfare Policy", "शिक्षा डेटा, साइंटोमेट्रिक्स एवं कल्याण नीति पर वार्षिक संगोष्ठी", ?, "28 Feb 2027 • Call for Papers Open", "2027-02-28", "YSERF Convention Hall & Online", "Dr. Kavita Joshi", 120, 65, "assets/images/events/conference-fdp.webp", "open"),
                (3, "conference", "National Seminar on Skill India, Women Entrepreneurship & Rural Livelihoods", "कौशल भारत, महिला उद्यमिता एवं ग्रामीण आजीविका पर राष्ट्रीय सम्मेलन", ?, "15 Mar 2027 • Abstract Submission Open", "2027-03-15", "Regional Research Centre, Kanpur Nagar", "Rajeshwar Prasad", 100, 81, "assets/images/ngo/community-development.webp", "open")'
    )->execute([$deptIds['DEPT-02'], $deptIds['DEPT-02'], $deptIds['DEPT-03']]);

    $awardCats = [
        ['AWD-NAT', 'Awards & Honours', 'National Award', 'राष्ट्रीय पुरस्कार'],
        ['AWD-INT', 'Awards & Honours', 'International Award', 'अंतर्राष्ट्रीय पुरस्कार'],
        ['AWD-EXC', 'Awards & Honours', 'Excellence Award', 'उत्कृष्टता पुरस्कार'],
        ['AWD-RES', 'Awards & Honours', 'Research Award', 'अनुसंधान पुरस्कार'],
        ['AWD-INV', 'Awards & Honours', 'Innovation Award', 'नवाचार पुरस्कार'],
        ['AWD-TCH', 'Awards & Honours', 'Teacher Award', 'शिक्षक सम्मान'],
        ['AWD-STU', 'Awards & Honours', 'Student Award', 'विद्यार्थी पुरस्कार'],
        ['AWD-YTH', 'Awards & Honours', 'Youth Award', 'युवा पुरस्कार'],
        ['AWD-WOM', 'Awards & Honours', 'Women Leadership Award', 'महिला नेतृत्व पुरस्कार'],
        ['AWD-SOC', 'Awards & Honours', 'Social Service Award', 'समाज सेवा पुरस्कार'],
        ['AWD-ENV', 'Awards & Honours', 'Environmental Award', 'पर्यावरण पुरस्कार'],
        ['FLW-YSF', 'Fellowships & Scholarships', 'YSERF Fellowship', 'वाईएसईआरएफ फ़ेलोशिप'],
        ['SCH-YSF', 'Fellowships & Scholarships', 'YSERF Scholarship', 'वाईएसईआरएफ छात्रवृत्ति'],
        ['CRT-PAR', 'Certifications', 'Certificate of Participation', 'सहभागिता प्रमाणपत्र'],
        ['CRT-MRT', 'Certifications', 'Certificate of Merit', 'योग्यता प्रमाणपत्र'],
        ['CRT-APP', 'Certifications', 'Certificate of Appreciation', 'प्रशंसा प्रमाणपत्र'],
        ['CRT-PDC', 'Certifications', 'Professional Development Certificate', 'व्यावसायिक विकास प्रमाणपत्र'],
    ];
    $awdCatStmt = $pdo->prepare('INSERT IGNORE INTO award_categories (code, group_name, title_en, title_hi, active) VALUES (?, ?, ?, ?, 1)');
    foreach ($awardCats as $ac) {
        $awdCatStmt->execute($ac);
    }
    $excCatId = (int) $pdo->query('SELECT id FROM award_categories WHERE code="AWD-EXC"')->fetchColumn();
    $pdo->prepare('INSERT IGNORE INTO award_nominations (id, category_id, nominee_name, email, citation, jury_score, status, certificate_serial, awarded_at) VALUES (1, ?, "Dr. Kavita Joshi", "hod@yserf.org", "Outstanding leadership in teacher training, research mentorship, and community education.", 96.5, "awarded", "YSERF-AWD-2026-7001", "2026-11-25 10:00:00")')
        ->execute([$excCatId]);

    // 10. Seed Donation Campaigns, Donations, Finance Transactions, Verified Documents & Sequences
    $pdo->prepare(
        'INSERT IGNORE INTO donation_campaigns (code, title_en, title_hi, description_en, goal_amount, raised_amount, image_path, status)
         VALUES ("CMP-SCHOLAR", "Youth Digital & Skill Scholarships", "युवा डिजिटल एवं कौशल छात्रवृत्ति", "Sponsor tuition and digital toolkits for underserved youth enrolling in YSERF vocational and IT courses.", 500000, 25000, "assets/images/courses/it-classroom.webp", "active"),
                ("CMP-LABS", "Open Research & Rural Labs", "मुक्त अनुसंधान एवं ग्रामीण प्रयोगशाला", "Support Chapter 54 rural soil testing, computer literacy, and community innovation labs.", 750000, 75000, "assets/images/research/research-lab.webp", "active"),
                ("CMP-HEALTH", "Community Health & Nutrition", "सामुदायिक स्वास्थ्य एवं पोषण", "Fund preventive medical screening camps, maternal nutrition, and hygiene outreach.", 300000, 0, "assets/images/ngo/community-health.webp", "active")'
    )->execute();

    $cmp1Id = (int) $pdo->query('SELECT id FROM donation_campaigns WHERE code="CMP-SCHOLAR"')->fetchColumn();
    $cmp2Id = (int) $pdo->query('SELECT id FROM donation_campaigns WHERE code="CMP-LABS"')->fetchColumn();

    $pdo->prepare(
        'INSERT IGNORE INTO donations (receipt_serial, campaign_id, donor_user_id, donor_name, donor_email, pan_number, amount, payment_mode, thanks_message, status, donated_at)
         VALUES ("YSERF-DON-2026-9001", ?, ?, "Vikramaditya Rao", "donor@yserf.org", "ABCDE1234F", 25000, "Online", "धन्यवाद: आपके सहयोग से युवाओं को शिक्षा व कौशल का संबल मिला।", "completed", "2026-10-04 11:30:00"),
                ("YSERF-DON-2026-9002", ?, NULL, "Narmada Infrastructure CSR", "csr@narmada.example", "AAKCN4410R", 75000, "NEFT", "Thank you for advancing open research and rural labs at YSERF.", "completed", "2026-11-15 15:10:00")'
    )->execute([$cmp1Id, $userIds['donor@yserf.org'], $cmp2Id]);

    $pdo->prepare(
        'INSERT IGNORE INTO finance_transactions (voucher_no, txn_type, category, project_id, description, amount, txn_date, approval_status, created_by, approved_by, reconciled)
         VALUES ("VCH-2026-001", "income", "Donations", ?, "CSR Grant - Open Research & Rural Labs", 75000, "2026-11-15", "approved", ?, ?, 1),
                ("VCH-2026-002", "expense", "Project Activity", ?, "Rural Digital Literacy Hub Hardware & Printed Manuals", 32500, "2026-11-28", "approved", ?, ?, 1),
                ("VCH-2026-003", "expense", "Workshop Logistics", NULL, "National FDP Speaker Honorarium & Resource Kit", 14500, "2026-12-09", "pending", ?, NULL, 0)'
    )->execute([$proj1Id, $userIds['accounts@yserf.org'], $userIds['founder@yserf.org'], $proj1Id, $userIds['accounts@yserf.org'], $userIds['founder@yserf.org'], $userIds['accounts@yserf.org']]);

    // Seed verified documents so QR Verification works out of the box against real MySQL records
    $docs = [
        [$userIds['donor@yserf.org'], null, '80G Donation Receipt (दान रसीद)', 'YSERF-DON-2026-9001', 'Vikramaditya Rao', 'gold', ['amount' => '₹25,000', 'campaign' => 'Youth Digital & Skill Scholarships', 'pan' => 'ABCDE1234F'], '2026-10-04 11:30:00'],
        [$userIds['hod@yserf.org'], null, 'FDP Certificate (फैकल्टी डेवलपमेंट प्रोग्राम)', 'YSERF-FDP-2026-8101', 'Dr. Kavita Joshi', 'emerald', ['program' => '5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology', 'schedule' => '18–22 Jan 2027 • Hybrid Mode'], '2026-12-11 09:00:00'],
        [$userIds['meera.nair@yserf-scholar.org'], $stu2Id, 'Seminar Certificate (सेमिनार प्रमाणपत्र)', 'YSERF-SEM-2026-8201', 'Meera Nair', 'navy', ['event' => 'Annual Symposium on Education Data, Scientometrics & Welfare Policy', 'role' => 'Presenter / Delegate'], '2026-12-11 10:00:00'],
        [$userIds['hod@yserf.org'], null, 'Publication Certificate (शोध प्रकाशन प्रमाणपत्र)', 'YSERF-PUB-2026-8301', 'Dr. Kavita Joshi, Aarav Srivastava', 'gold', ['title' => 'Evaluating Attendance Transparency & Learning Continuity in Community Institutes', 'doi' => '10.55291/yserf.jds.2026.014'], '2026-12-11 11:00:00'],
        [$userIds['aarav.s@yserf-scholar.org'], $stu1Id, 'Student Registration Certificate', 'YSERF-REG-2026-1001', 'Aarav Srivastava', 'gold', ['reg_no' => 'YSERF/2026/PRG/0101', 'course' => 'Python Programming'], '2026-08-12 10:00:00'],
        [$userIds['aarav.s@yserf-scholar.org'], $stu1Id, 'Student ID Card', 'YSERF-IDC-2026-1001', 'Aarav Srivastava', 'navy', ['reg_no' => 'YSERF/2026/PRG/0101', 'course' => 'Python Programming'], '2026-08-12 10:05:00'],
        [$userIds['aarav.s@yserf-scholar.org'], $stu1Id, 'Examination Marksheet', 'YSERF-MKS-2026-2001', 'Aarav Srivastava', 'emerald', ['score' => '274/300 (91.33%)', 'grade' => 'O'], '2026-11-20 14:00:00'],
        [$userIds['volunteer@yserf.org'], null, 'Volunteer ID Card', 'YSERF-VOL-2026-8001', 'Rituja Tiwari', 'emerald', ['code' => 'VOL-2026-001', 'district' => 'Lucknow'], '2026-08-01 09:30:00'],
        [$userIds['hod@yserf.org'], null, 'Excellence Award Certificate', 'YSERF-AWD-2026-7001', 'Dr. Kavita Joshi', 'gold', ['category' => 'Excellence Award'], '2026-11-25 10:00:00'],
    ];

    $docStmt = $pdo->prepare(
        'INSERT IGNORE INTO documents (user_id, student_id, document_type, serial_number, verification_token, holder_name, template_theme, status, approved_information, issued_by, issued_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, "issued", ?, ?, ?)'
    );
    foreach ($docs as $doc) {
        $token = hash('sha256', $doc[3] . '|YSERF-2026');
        $docStmt->execute([$doc[0], $doc[1], $doc[2], $doc[3], $token, $doc[4], $doc[5], json_encode($doc[6], JSON_UNESCAPED_UNICODE), $userIds['admin@yserf.org'], $doc[7]]);
    }

    // Seed atomic sequence counters past initial records
    $seqs = [
        ['YSERF-REG', 2026, 1002],
        ['YSERF-IDC', 2026, 1002],
        ['YSERF-MKS', 2026, 2002],
        ['YSERF-FEE', 2026, 3002],
        ['YSERF-PRV', 2026, 5002],
        ['YSERF-INT', 2026, 6102],
        ['YSERF-CHR', 2026, 6202],
        ['YSERF-AWD', 2026, 7002],
        ['YSERF-VOL', 2026, 8001],
        ['YSERF-FDP', 2026, 8102],
        ['YSERF-SEM', 2026, 8202],
        ['YSERF-PUB', 2026, 8303],
        ['YSERF-DON', 2026, 9002],
        ['YSERF-WSH', 2026, 5501],
    ];
    $seqStmt = $pdo->prepare('INSERT IGNORE INTO document_sequences (prefix, seq_year, last_seq) VALUES (?, ?, ?)');
    foreach ($seqs as $s) {
        $seqStmt->execute($s);
    }

    // 11. Seed Trustees (official institutional placeholders—no fabricated portraits), Board Resolutions, CMS Posts & Settings
    $pdo->prepare(
        'INSERT IGNORE INTO trustees (id, name_en, name_hi, designation_en, designation_hi, bio_en, bio_hi, sort_order, active)
         VALUES (1, "Office of the Founder & Managing Trustee", "संस्थापक एवं प्रबंध न्यासी कार्यालय", "Founder & Managing Trustee", "संस्थापक एवं प्रबंध न्यासी", "Provides strategic direction, statutory governance oversight, and mission alignment across education, research, and social welfare.", "शिक्षा, अनुसंधान और समाज कल्याण में रणनीतिक दिशा और वैधानिक प्रशासन का नेतृत्व।", 1, 1),
                (2, "Board of Trustees — Academic & Research Wing", "न्यासी मंडल — शैक्षणिक एवं अनुसंधान प्रकोष्ठ", "Trustee — Education & Research", "न्यासी — शिक्षा एवं अनुसंधान", "Oversees curriculum standards, Chapter 54 research centres, faculty development programs, and publication ethics.", "पाठ्यक्रम मानक, अध्याय 54 अनुसंधान केंद्र, एफडीपी और प्रकाशन नीति का मार्गदर्शन।", 2, 1),
                (3, "Board of Trustees — Social Welfare & Finance Wing", "न्यासी मंडल — समाज कल्याण एवं वित्त प्रकोष्ठ", "Trustee — Social Welfare & Governance", "न्यासी — समाज कल्याण एवं प्रशासन", "Guides community welfare initiatives, CSR accountability, volunteer networks, and transparent fund stewardship.", "सामुदायिक कल्याण कार्यक्रम, सीएसआर पारदर्शिता और स्वयंसेवक नेटवर्क का संचालन।", 3, 1)'
    )->execute();

    $pdo->prepare(
        'INSERT IGNORE INTO board_resolutions (resolution_no, title, meeting_date, summary, status, approved_count)
         VALUES ("RES-BOD-2026-01", "Adoption of Unified ERP, RBAC & Document Verification Standards", "2026-11-10", "Approved central PostgreSQL/MySQL transactional serial allocation and strict Prohibition on unauthorised degree/diploma issuance until statutory approval.", "approved", 5),
                ("RES-BOD-2026-02", "Launch of Rural Digital Literacy Hubs in 18 Gram Panchayats", "2026-12-01", "Sanctioned initial community outreach budget and volunteer deployment guidelines.", "approved", 5)'
    )->execute();

    $pdo->prepare(
        'INSERT IGNORE INTO cms_posts (id, post_type, title_en, title_hi, summary_en, summary_hi, image_path, category, published_at, status)
         VALUES (1, "news", "Admissions Open for 73 Certificate & Vocational Programs (2026–27)", "सत्र 2026–27 के 73 प्रमाणपत्र एवं कौशल पाठ्यक्रमों में प्रवेश प्रारंभ", "Applications are now open across Computer & IT, Programming, Teaching, Vocational Trades, and Research Methodology.", "कंप्यूटर, प्रोग्रामिंग, शिक्षण, व्यावसायिक कौशल एवं शोध पाठ्यक्रमों में ऑनलाइन आवेदन प्रारंभ।", "assets/images/courses/it-classroom.webp", "Admissions", "2026-12-05", "published"),
                (2, "news", "Call for Papers: National FDP & Annual Education Data Symposium", "राष्ट्रीय एफडीपी एवं वार्षिक शिक्षा संगोष्ठी हेतु शोध पत्र आमंत्रण", "Faculty members, scholars, and practitioners invited to register for Jan–Feb 2027 hybrid academic events.", "शिक्षकों और शोधकर्ताओं को जनवरी–फरवरी 2027 की राष्ट्रीय संगोष्ठी में सहभागिता हेतु आमंत्रण।", "assets/images/events/conference-fdp.webp", "Research & FDP", "2026-12-08", "published"),
                (3, "news", "640+ Rural Youth Reached Through Digital Bridge Learning Hubs", "ग्रामीण डिजिटल शिक्षण केंद्रों से 640+ युवाओं को मिला प्रशिक्षण", "Volunteer coordinators completed weekend literacy and youth mentoring camps across 18 Gram Panchayats.", "18 ग्राम पंचायतों में स्वयंसेवकों द्वारा साप्ताहिक डिजिटल साक्षरता शिविर संपन्न।", "assets/images/ngo/rural-literacy.webp", "NGO Impact", "2026-12-10", "published"),
                (4, "gallery", "YSERF Skill Development & Digital Classroom Orientation", "वाईएसईआरएफ कौशल विकास एवं डिजिटल कक्षा उन्मुखीकरण", "Practical hands-on learning session at YSERF training hub.", "प्रशिक्षण केंद्र में व्यावहारिक शिक्षण सत्र।", "assets/images/gallery/classroom-session.webp", "Campus & Labs", "2026-12-01", "published"),
                (5, "gallery", "Community Welfare & Environmental Stewardship Camp", "सामुदायिक कल्याण एवं पर्यावरण संरक्षण शिविर", "Volunteers and community leaders collaborating on local welfare initiatives.", "स्वयंसेवकों एवं नागरिकों का सामुदायिक सेवा अभियान।", "assets/images/gallery/welfare-drive.webp", "Social Welfare", "2026-12-04", "published"),
                (6, "gallery", "Annual Academic & Leadership Recognition Ceremony", "वार्षिक शैक्षणिक एवं नेतृत्व सम्मान समारोह", "Honouring educators, researchers, and social contributors.", "शिक्षकों, शोधकर्ताओं और समाजसेवियों का सम्मान।", "assets/images/gallery/award-honour.webp", "Awards & Events", "2026-11-25", "published"),
                (7, "announcement", "2026–27 Academic Session & QR Certificate Verification Portal Live", "शैक्षणिक सत्र 2026–27 एवं क्यूआर प्रमाणपत्र सत्यापन पोर्टल सक्रिय", "All newly issued certificates and 80G donation receipts carry server-allocated serial numbers verifiable online.", "सभी प्रमाणपत्र एवं 80G दान रसीदें ऑनलाइन सत्यापन योग्य हैं।", NULL, "Notice", "2026-12-11", "published")'
    )->execute();

    $pdo->prepare(
        'INSERT IGNORE INTO approvals (id, module, entity_type, entity_id, title, requested_by, assigned_role, status)
         VALUES (1, "finance", "finance_transaction", 3, "Approve National FDP Speaker Honorarium Voucher (₹14,500)", ?, "founder_trustee", "pending"),
                (2, "academic", "admission", 1, "Review Pending Course Admission Applications", ?, "admission_coordinator", "pending")'
    )->execute([$userIds['accounts@yserf.org'], $userIds['office@yserf.org']]);

    $pdo->prepare(
        'INSERT IGNORE INTO user_tasks (id, user_id, role_slug, title, module, priority, due_date, status, action_url)
         VALUES (1, ?, "super_admin", "Verify production .env and upload approved trustee photographs", "admin", "high", "2026-12-20", "pending", "portal.php?module=admin&section=org-settings"),
                (2, ?, "founder_trustee", "Review pending FDP expense voucher (₹14,500)", "finance", "high", "2026-12-15", "pending", "portal.php?module=finance&section=approvals"),
                (3, ?, "faculty", "Update Batch A attendance register for current week", "academic", "normal", "2026-12-14", "pending", "portal.php?module=academic&section=attendance"),
                (4, ?, "accounts", "Reconcile December fee receipts and 80G ledger", "fees", "normal", "2026-12-18", "pending", "portal.php?module=fees&section=reconciliation")'
    )->execute([$userIds['admin@yserf.org'], $userIds['founder@yserf.org'], $userIds['faculty@yserf.org'], $userIds['accounts@yserf.org']]);

    $settings = [
        ['org_name_en', 'Yuva Shakti Education, Research & Social Welfare Foundation', 'organisation'],
        ['org_name_hi', 'युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन', 'organisation'],
        ['reg_office', 'Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh', 'organisation'],
        ['statutory_status', 'TBC (Registrations To Be Documented)', 'organisation'],
        ['contact_email', 'info@yserf.org', 'organisation'],
        ['contact_phone', '+91 98390 00001 (Office Desk)', 'organisation'],
        ['academic_session', '2026-27', 'academic'],
        ['default_lang', 'en', 'localization'],
        ['payment_gateway_mode', 'TBC / Offline & Receipt Recording Active', 'payment'],
    ];
    $setStmt = $pdo->prepare('INSERT IGNORE INTO org_settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)');
    foreach ($settings as $st) {
        $setStmt->execute($st);
    }

    $pdo->commit();
    echo "Seed completed successfully.\n";
} catch (\Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, 'Seed failed: ' . $e->getMessage() . "\n");
    exit(1);
}
