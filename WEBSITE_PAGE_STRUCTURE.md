# YSERF Website Page Structure

All public pages are routed through [public/index.php](file:///C:/xampp/htdocs/YSERF/public/index.php) and [PublicController.php](file:///C:/xampp/htdocs/YSERF/app/Controllers/PublicController.php) using `?page=<slug>&lang=en|hi`.

| # | Section / Page | Route | View Template | Database / Live Features |
|---|---|---|---|---|
| 1 | Home | `?page=home` | [home.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/home.php) | 15-section landing page: Header, Hero + live DB counters, About, Vision/Mission/Objectives + Motto, Departments & Institutions, Courses, Research, Events/FDPs, NGO Welfare, Awards, Gallery, Donations, Latest News, On-Page Contact Form, Footer |
| 2 | About YSERF | `?page=about` | [about.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/about.php) | Registered office, institutional identity, live totals |
| 3 | Vision, Mission & Objectives | `?page=vision` | [vision.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/vision.php) | Motto, Vision, 6 Mission Pillars, Commitment, Objectives |
| 4 | Trustees & Leadership | `?page=leadership` | [leadership.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/leadership.php) | `trustees` table (designations, bios; approved photos only) |
| 5 | Departments | `?page=departments` | [departments.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/departments.php) | All 13 departments with cluster filter, search & mapping table |
| 6 | Institutions & Wings | `?page=institutions` | [institutions.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/institutions.php) | 5 Institutional Pillars covering 80 authorized Trust initiatives |
| 7 | Courses & Programs | `?page=courses` | [courses.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/courses.php) | All 73 courses across 8 categories with category filter, search & Apply CTA |
| 8 | Admissions | `?page=admissions` | [admissions.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/admissions.php) | Live MySQL `admission_applications` submission + 7-step tracker |
| 9 | Research & Publications | `?page=research` | [research.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/research.php) | `research_submissions` repository, DOI & QR cert links |
| 10 | FDPs, Workshops & Conferences | `?page=events` | [events.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/events.php) | `events` & seat-tracked `event_registrations` |
| 11 | Awards & Fellowships | `?page=awards` | [awards.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/awards.php) | 17 `award_categories`, `award_nominations` submission |
| 12 | NGO & Social Welfare | `?page=ngo` | [ngo.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/ngo.php) | `ngo_projects` impact bars & `volunteer_applications` form |
| 13 | Donations & Fundraising | `?page=donate` | [donate.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/donate.php) | `donation_campaigns`, transactional receipt serial (`YSERF-DON-YYYY-XXXX`) |
| 14 | News & Gallery | `?page=gallery` | [gallery.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/gallery.php) | `cms_posts` news & lightbox photo gallery |
| 15 | Certificate Verification | `?page=verify` | [verify.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/verify.php) | Live `documents` serial verification (issued & revoked states) |
| 16 | Contact Us | `?page=contact` | [contact.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/contact.php) | `contact_enquiries` persistence + office details |
| 17 | Policies & Legal | `?page=policies` | [policies.php](file:///C:/xampp/htdocs/YSERF/resources/views/public/policies.php) | Statutory TBC disclosure, credential policy, data protection |
