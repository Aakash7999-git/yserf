-- ============================================================================
-- Migration 011: Dynamic Program, Course & Certification Pricing System
-- Preserves all historical fee_payments, students, and enrolments amounts.
-- ============================================================================

-- 1. Extend courses with structured value, certification, and pricing metadata
ALTER TABLE courses
  ADD COLUMN IF NOT EXISTS skill_level ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner' AFTER mode,
  ADD COLUMN IF NOT EXISTS duration_hours INT UNSIGNED NOT NULL DEFAULT 120 AFTER duration,
  ADD COLUMN IF NOT EXISTS enrollment_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER eligibility,
  ADD COLUMN IF NOT EXISTS base_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER fees,
  ADD COLUMN IF NOT EXISTS certification_mode ENUM('included','paid_optional','premium_only','not_applicable') NOT NULL DEFAULT 'paid_optional' AFTER certificate_type,
  ADD COLUMN IF NOT EXISTS cert_exam_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER certification_mode,
  ADD COLUMN IF NOT EXISTS cert_issuance_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cert_exam_fee,
  ADD COLUMN IF NOT EXISTS practical_assessment_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cert_issuance_fee,
  ADD COLUMN IF NOT EXISTS package_discount_pct DECIMAL(5,2) NOT NULL DEFAULT 0.00 AFTER practical_assessment_fee,
  ADD COLUMN IF NOT EXISTS is_free TINYINT(1) NOT NULL DEFAULT 0 AFTER package_discount_pct,
  ADD COLUMN IF NOT EXISTS pricing_active TINYINT(1) NOT NULL DEFAULT 1 AFTER is_free,
  ADD COLUMN IF NOT EXISTS pricing_notes VARCHAR(255) NULL AFTER pricing_active;

-- 2. Programs & Multi-Course Bundles
CREATE TABLE IF NOT EXISTS programs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  department_id BIGINT UNSIGNED NULL,
  title_en VARCHAR(190) NOT NULL,
  title_hi VARCHAR(190) NULL,
  description_en TEXT NULL,
  description_hi TEXT NULL,
  skill_level ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Intermediate',
  duration_label VARCHAR(100) NOT NULL DEFAULT '6 Months',
  pricing_mode ENUM('auto_calculated','fixed_override','free') NOT NULL DEFAULT 'auto_calculated',
  bundle_discount_pct DECIMAL(5,2) NOT NULL DEFAULT 12.00,
  fixed_price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  cert_included TINYINT(1) NOT NULL DEFAULT 1,
  cert_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  scholarship_eligible TINYINT(1) NOT NULL DEFAULT 1,
  is_featured TINYINT(1) NOT NULL DEFAULT 1,
  image_path VARCHAR(255) NULL,
  status ENUM('draft','published','inactive') NOT NULL DEFAULT 'published',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_programs_status (status),
  CONSTRAINT fk_programs_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Explicit Program <-> Course Relationship (ensures accurate program pricing)
CREATE TABLE IF NOT EXISTS program_courses (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  program_id BIGINT UNSIGNED NOT NULL,
  course_id BIGINT UNSIGNED NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 1,
  is_mandatory TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_program_course (program_id, course_id),
  KEY idx_pc_course (course_id),
  CONSTRAINT fk_pc_program FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
  CONSTRAINT fk_pc_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Promotional Discounts & Scholarships (scheduled date window + scope rules)
CREATE TABLE IF NOT EXISTS pricing_promotions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  title_en VARCHAR(160) NOT NULL,
  title_hi VARCHAR(160) NULL,
  promo_type ENUM('promotional','scholarship','coupon') NOT NULL DEFAULT 'promotional',
  scope_type ENUM('global','category','course','program') NOT NULL DEFAULT 'global',
  scope_value VARCHAR(150) NULL,
  discount_type ENUM('percentage','fixed') NOT NULL DEFAULT 'percentage',
  discount_value DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  applies_to_cert TINYINT(1) NOT NULL DEFAULT 0,
  starts_at DATETIME NULL,
  ends_at DATETIME NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  eligibility_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_promo_active (active, starts_at, ends_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Snapshot pricing & selected certification/program options on Admissions & Enrolments
ALTER TABLE admission_applications
  MODIFY COLUMN course_id BIGINT UNSIGNED NULL,
  ADD COLUMN IF NOT EXISTS program_id BIGINT UNSIGNED NULL AFTER course_id,
  ADD COLUMN IF NOT EXISTS enrollment_option ENUM('course_only','course_with_cert','program_bundle') NOT NULL DEFAULT 'course_only' AFTER program_id,
  ADD COLUMN IF NOT EXISTS promo_id BIGINT UNSIGNED NULL AFTER enrollment_option,
  ADD COLUMN IF NOT EXISTS promo_code VARCHAR(50) NULL AFTER promo_id,
  ADD COLUMN IF NOT EXISTS course_fee_snapshot DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER promo_code,
  ADD COLUMN IF NOT EXISTS enrollment_fee_snapshot DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER course_fee_snapshot,
  ADD COLUMN IF NOT EXISTS cert_fee_snapshot DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER enrollment_fee_snapshot,
  ADD COLUMN IF NOT EXISTS discount_snapshot DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cert_fee_snapshot,
  ADD COLUMN IF NOT EXISTS final_payable_snapshot DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER discount_snapshot,
  ADD COLUMN IF NOT EXISTS pricing_breakdown_json LONGTEXT NULL AFTER final_payable_snapshot,
  ADD COLUMN IF NOT EXISTS payment_status ENUM('unpaid','pending','paid','free','waived') NOT NULL DEFAULT 'unpaid' AFTER status,
  ADD COLUMN IF NOT EXISTS payment_order_id BIGINT UNSIGNED NULL AFTER payment_status;

ALTER TABLE enrolments
  ADD COLUMN IF NOT EXISTS program_id BIGINT UNSIGNED NULL AFTER course_id,
  ADD COLUMN IF NOT EXISTS enrollment_option ENUM('course_only','course_with_cert','program_bundle') NOT NULL DEFAULT 'course_only' AFTER program_id,
  ADD COLUMN IF NOT EXISTS agreed_fee DECIMAL(12,2) NULL AFTER enrollment_option,
  ADD COLUMN IF NOT EXISTS paid_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER agreed_fee,
  ADD COLUMN IF NOT EXISTS pricing_snapshot_json LONGTEXT NULL AFTER paid_amount;

ALTER TABLE payment_orders
  MODIFY COLUMN purpose ENUM('donation','course_fee','program_fee','event_fee') NOT NULL;

-- Preserve historical agreed/paid amounts on existing enrolments before course prices change
UPDATE enrolments e
SET agreed_fee = COALESCE((SELECT fp.amount FROM fee_payments fp WHERE fp.student_id = e.student_id ORDER BY fp.id ASC LIMIT 1), 3800.00),
    paid_amount = COALESCE((SELECT SUM(fp.amount) FROM fee_payments fp WHERE fp.student_id = e.student_id AND fp.status = 'paid'), 0.00)
WHERE e.agreed_fee IS NULL;

-- ============================================================================
-- 6. Value-Based Individual Pricing Across All 73 Published Courses
-- Criteria: duration, study hours, skill level, lab/practical depth, and
-- separate exam + issuance + practical certification structure.
-- ============================================================================

-- Category 1: Computer & IT Courses (IDs 1-8)
UPDATE courses SET duration='8 Weeks',  duration_hours=80,  skill_level='Beginner',     enrollment_fee=100, base_fee=1250, fees=1250, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=0,   package_discount_pct=10.00, is_free=0, pricing_notes='Foundational digital literacy & OS basics' WHERE id=1;
UPDATE courses SET duration='4 Months', duration_hours=160, skill_level='Intermediate', enrollment_fee=150, base_fee=2850, fees=2850, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=250, package_discount_pct=10.00, is_free=0, pricing_notes='Multi-suite application labs & office automation' WHERE id=2;
UPDATE courses SET duration='3 Months', duration_hours=110, skill_level='Beginner',     enrollment_fee=150, base_fee=1650, fees=1650, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=8.00,  is_free=0, pricing_notes='CCC mock tests, LibreOffice & e-Governance modules' WHERE id=3;
UPDATE courses SET duration='2 Months', duration_hours=90,  skill_level='Beginner',     enrollment_fee=100, base_fee=1450, fees=1450, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=8.00,  is_free=0, pricing_notes='Word formatting, Excel formulas & presentation decks' WHERE id=4;
UPDATE courses SET duration='4 Months', duration_hours=180, skill_level='Advanced',     enrollment_fee=200, base_fee=3650, fees=3650, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='Power Query, Pivot dashboards, VBA & statistical functions' WHERE id=5;
UPDATE courses SET duration='3 Months', duration_hours=140, skill_level='Intermediate', enrollment_fee=200, base_fee=3150, fees=3150, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=300, package_discount_pct=10.00, is_free=0, pricing_notes='Voucher accounting, GST returns & TDS compliance labs' WHERE id=6;
UPDATE courses SET duration='6 Weeks',  duration_hours=60,  skill_level='Beginner',     enrollment_fee=100, base_fee=950,  fees=950,  certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Mangal & Kruti Dev Hindi + English speed drill' WHERE id=7;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Intermediate', enrollment_fee=150, base_fee=2350, fees=2350, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=250, package_discount_pct=10.00, is_free=0, pricing_notes='Print layout, PageMaker/InDesign & Corel typesetting' WHERE id=8;

-- Category 2: Programming & Technology (IDs 9-17)
UPDATE courses SET duration='4 Months', duration_hours=180, skill_level='Intermediate', enrollment_fee=200, base_fee=3900, fees=3900, certification_mode='paid_optional', cert_exam_fee=450, cert_issuance_fee=200, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='Core Python, OOP, file handling & capstone scripting' WHERE id=9;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Beginner',     enrollment_fee=150, base_fee=2750, fees=2750, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=10.00, is_free=0, pricing_notes='Memory pointers, data structures & OOP fundamentals' WHERE id=10;
UPDATE courses SET duration='5 Months', duration_hours=210, skill_level='Intermediate', enrollment_fee=200, base_fee=4500, fees=4500, certification_mode='paid_optional', cert_exam_fee=450, cert_issuance_fee=200, practical_assessment_fee=400, package_discount_pct=12.00, is_free=0, pricing_notes='Core Java, Collections, JDBC & enterprise patterns' WHERE id=11;
UPDATE courses SET duration='4 Months', duration_hours=160, skill_level='Beginner',     enrollment_fee=150, base_fee=3350, fees=3350, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=300, package_discount_pct=10.00, is_free=0, pricing_notes='Semantic HTML5, responsive CSS3 & interactive ES6+' WHERE id=12;
UPDATE courses SET duration='8 Months', duration_hours=340, skill_level='Advanced',     enrollment_fee=250, base_fee=7200, fees=7200, certification_mode='included',      cert_exam_fee=0,   cert_issuance_fee=0,   practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=0, pricing_notes='End-to-end frontend, PHP/Node APIs, SQL & deployment (Cert Included)' WHERE id=13;
UPDATE courses SET duration='6 Months', duration_hours=280, skill_level='Advanced',     enrollment_fee=250, base_fee=6600, fees=6600, certification_mode='paid_optional', cert_exam_fee=600, cert_issuance_fee=250, practical_assessment_fee=550, package_discount_pct=15.00, is_free=0, pricing_notes='Applied AI search, NLP workflows & ethics evaluation' WHERE id=14;
UPDATE courses SET duration='6 Months', duration_hours=240, skill_level='Advanced',     enrollment_fee=250, base_fee=5850, fees=5850, certification_mode='paid_optional', cert_exam_fee=550, cert_issuance_fee=250, practical_assessment_fee=500, package_discount_pct=15.00, is_free=0, pricing_notes='Supervised/unsupervised models, scikit-learn & evaluation' WHERE id=15;
UPDATE courses SET duration='6 Months', duration_hours=260, skill_level='Advanced',     enrollment_fee=250, base_fee=6200, fees=6200, certification_mode='paid_optional', cert_exam_fee=550, cert_issuance_fee=250, practical_assessment_fee=500, package_discount_pct=15.00, is_free=0, pricing_notes='Pandas, visualization, predictive modelling & case studies' WHERE id=16;
UPDATE courses SET duration='5 Months', duration_hours=220, skill_level='Advanced',     enrollment_fee=250, base_fee=5400, fees=5400, certification_mode='paid_optional', cert_exam_fee=500, cert_issuance_fee=250, practical_assessment_fee=450, package_discount_pct=12.00, is_free=0, pricing_notes='Network defense, OWASP auditing & cyber hygiene labs' WHERE id=17;

-- Category 3: Digital Skills & Graphic Design (IDs 18-26)
UPDATE courses SET duration='4 Months', duration_hours=150, skill_level='Intermediate', enrollment_fee=150, base_fee=3450, fees=3450, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=300, package_discount_pct=10.00, is_free=0, pricing_notes='Brand identity, typography, vector & raster portfolio' WHERE id=18;
UPDATE courses SET duration='2 Months', duration_hours=95,  skill_level='Beginner',     enrollment_fee=150, base_fee=2250, fees=2250, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Retouching, masking, compositing & print-ready assets' WHERE id=19;
UPDATE courses SET duration='2 Months', duration_hours=85,  skill_level='Beginner',     enrollment_fee=100, base_fee=1950, fees=1950, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Vector packaging, bilingual posters & signage design' WHERE id=20;
UPDATE courses SET duration='3 Months', duration_hours=135, skill_level='Intermediate', enrollment_fee=150, base_fee=3150, fees=3150, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=300, package_discount_pct=10.00, is_free=0, pricing_notes='Timeline editing, audio sync, color grading & reels' WHERE id=21;
UPDATE courses SET duration='4 Months', duration_hours=165, skill_level='Intermediate', enrollment_fee=200, base_fee=3850, fees=3850, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=300, package_discount_pct=12.00, is_free=0, pricing_notes='SEO, analytics, content strategy & campaign budgeting' WHERE id=22;
UPDATE courses SET duration='2 Months', duration_hours=80,  skill_level='Beginner',     enrollment_fee=100, base_fee=1850, fees=1850, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Community calendars, creator tools & engagement metrics' WHERE id=23;
UPDATE courses SET duration='6 Weeks',  duration_hours=55,  skill_level='Beginner',     enrollment_fee=100, base_fee=1350, fees=1350, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=10.00, is_free=0, pricing_notes='Templates, social graphics, NGO flyers & deck design' WHERE id=24;
UPDATE courses SET duration='3 Months', duration_hours=125, skill_level='Advanced',     enrollment_fee=200, base_fee=4350, fees=4350, certification_mode='paid_optional', cert_exam_fee=450, cert_issuance_fee=200, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='Structured prompting, workflow automation & AI review' WHERE id=25;
UPDATE courses SET duration='4 Months', duration_hours=170, skill_level='Advanced',     enrollment_fee=200, base_fee=4100, fees=4100, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='UI wireframing, Bootstrap systems & responsive layouts' WHERE id=26;

-- Category 4: Education & Teaching Courses (IDs 27-35)
UPDATE courses SET duration='3 Months', duration_hours=110, skill_level='Beginner',     enrollment_fee=100, base_fee=1750, fees=1750, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Grammar fluency, phonetics & public speaking practice' WHERE id=27;
UPDATE courses SET duration='2 Months', duration_hours=80,  skill_level='Beginner',     enrollment_fee=100, base_fee=1450, fees=1450, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=10.00, is_free=0, pricing_notes='Everyday spoken conversation & workplace communication' WHERE id=28;
UPDATE courses SET duration='3 Months', duration_hours=105, skill_level='Beginner',     enrollment_fee=100, base_fee=1550, fees=1550, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=0,   package_discount_pct=8.00,  is_free=0, pricing_notes='Quantitative aptitude, Vedic/mental calculation & geometry' WHERE id=29;
UPDATE courses SET duration='4 Months', duration_hours=140, skill_level='Intermediate', enrollment_fee=150, base_fee=2450, fees=2450, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Foundational Literacy & Numeracy (FLN) & NEP alignment' WHERE id=30;
UPDATE courses SET duration='4 Months', duration_hours=150, skill_level='Intermediate', enrollment_fee=150, base_fee=2650, fees=2650, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Early childhood psychology, pedagogy & inclusive care' WHERE id=31;
UPDATE courses SET duration='5 Months', duration_hours=175, skill_level='Advanced',     enrollment_fee=150, base_fee=3150, fees=3150, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=12.00, is_free=0, pricing_notes='Micro-teaching, lesson plans & formative evaluation' WHERE id=32;
UPDATE courses SET duration='3 Months', duration_hours=120, skill_level='Intermediate', enrollment_fee=150, base_fee=2200, fees=2200, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Student engagement, discipline & multi-grade handling' WHERE id=33;
UPDATE courses SET duration='4 Months', duration_hours=160, skill_level='Advanced',     enrollment_fee=200, base_fee=3350, fees=3350, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=300, package_discount_pct=12.00, is_free=0, pricing_notes='Smart classrooms, LMS management & digital assessments' WHERE id=34;
UPDATE courses SET duration='2 Months', duration_hours=75,  skill_level='Beginner',     enrollment_fee=100, base_fee=1350, fees=1350, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=0,   package_discount_pct=8.00,  is_free=0, pricing_notes='Everyday science concepts & competitive awareness' WHERE id=35;

-- Category 5: Skill Development & Vocational Courses (IDs 36-44)
UPDATE courses SET duration='4 Months', duration_hours=160, skill_level='Beginner',     enrollment_fee=100, base_fee=1650, fees=1650, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Pattern drafting, garment cutting & finishing workshop' WHERE id=36;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Beginner',     enrollment_fee=100, base_fee=1950, fees=1950, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=250, package_discount_pct=10.00, is_free=0, pricing_notes='Skincare hygiene, salon management & kit practicals' WHERE id=37;
UPDATE courses SET duration='3 Months', duration_hours=115, skill_level='Intermediate', enrollment_fee=150, base_fee=2450, fees=2450, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=12.00, is_free=0, pricing_notes='MSME planning, micro-credit & unit economics pitching' WHERE id=38;
UPDATE courses SET duration='4 Months', duration_hours=175, skill_level='Intermediate', enrollment_fee=150, base_fee=2950, fees=2950, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='Hardware diagnostics, SMD soldering & firmware flashing' WHERE id=39;
UPDATE courses SET duration='5 Months', duration_hours=200, skill_level='Intermediate', enrollment_fee=150, base_fee=3250, fees=3250, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=350, package_discount_pct=12.00, is_free=0, pricing_notes='Domestic wiring, safety earthing & motor servicing' WHERE id=40;
UPDATE courses SET duration='3 Months', duration_hours=125, skill_level='Beginner',     enrollment_fee=100, base_fee=1750, fees=1750, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Pipe fitting, sanitary installation & water conservation' WHERE id=41;
UPDATE courses SET duration='2 Months', duration_hours=95,  skill_level='Beginner',     enrollment_fee=100, base_fee=1450, fees=1450, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='Preservation, FSSAI hygiene standards & rural packaging' WHERE id=42;
UPDATE courses SET duration='2 Months', duration_hours=90,  skill_level='Beginner',     enrollment_fee=0,   base_fee=1150, fees=1150, certification_mode='paid_optional', cert_exam_fee=150, cert_issuance_fee=100, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Artisan design, natural crafts & cooperative marketing' WHERE id=43;
UPDATE courses SET duration='6 Weeks',  duration_hours=65,  skill_level='Beginner',     enrollment_fee=0,   base_fee=850,  fees=850,  certification_mode='included',      cert_exam_fee=0,   cert_issuance_fee=0,   practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=0, pricing_notes='Subsidized youth livelihood orientation (Cert Included)' WHERE id=44;

-- Category 6: Research & Academic Programs (IDs 45-54)
UPDATE courses SET duration='4 Months', duration_hours=160, skill_level='Intermediate', enrollment_fee=200, base_fee=3400, fees=3400, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=12.00, is_free=0, pricing_notes='Research design, sampling & hypothesis validation' WHERE id=45;
UPDATE courses SET duration='2 Months', duration_hours=85,  skill_level='Beginner',     enrollment_fee=150, base_fee=2150, fees=2150, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=10.00, is_free=0, pricing_notes='Academic style, clarity & scholarly argumentation' WHERE id=46;
UPDATE courses SET duration='3 Months', duration_hours=120, skill_level='Intermediate', enrollment_fee=150, base_fee=2850, fees=2850, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='IMRaD drafting, peer review readiness & submission' WHERE id=47;
UPDATE courses SET duration='6 Weeks',  duration_hours=70,  skill_level='Beginner',     enrollment_fee=100, base_fee=1850, fees=1850, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=100, package_discount_pct=10.00, is_free=0, pricing_notes='Systematic synthesis, PRISMA flow & gap mapping' WHERE id=48;
UPDATE courses SET duration='4 Months', duration_hours=175, skill_level='Advanced',     enrollment_fee=200, base_fee=4450, fees=4450, certification_mode='paid_optional', cert_exam_fee=500, cert_issuance_fee=200, practical_assessment_fee=400, package_discount_pct=15.00, is_free=0, pricing_notes='ANOVA, regression, reliability & multivariate SPSS labs' WHERE id=49;
UPDATE courses SET duration='4 Months', duration_hours=190, skill_level='Advanced',     enrollment_fee=200, base_fee=4750, fees=4750, certification_mode='paid_optional', cert_exam_fee=500, cert_issuance_fee=200, practical_assessment_fee=450, package_discount_pct=15.00, is_free=0, pricing_notes='Reproducible notebooks, SciPy, visualization & stats' WHERE id=50;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Intermediate', enrollment_fee=150, base_fee=3150, fees=3150, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=10.00, is_free=0, pricing_notes='Survey instruments, field sampling & data cleaning' WHERE id=51;
UPDATE courses SET duration='6 Weeks',  duration_hours=55,  skill_level='Beginner',     enrollment_fee=100, base_fee=1650, fees=1650, certification_mode='included',      cert_exam_fee=0,   cert_issuance_fee=0,   practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=0, pricing_notes='APA/IEEE citations with Mendeley & Zotero (Cert Included)' WHERE id=52;
UPDATE courses SET duration='3 Months', duration_hours=125, skill_level='Advanced',     enrollment_fee=200, base_fee=3950, fees=3950, certification_mode='paid_optional', cert_exam_fee=450, cert_issuance_fee=200, practical_assessment_fee=200, package_discount_pct=12.00, is_free=0, pricing_notes='Patents, copyrights, trademarks & technology transfer' WHERE id=53;
UPDATE courses SET duration='2 Months', duration_hours=90,  skill_level='Intermediate', enrollment_fee=100, base_fee=2450, fees=2450, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=0,   package_discount_pct=10.00, is_free=0, pricing_notes='Plagiarism governance, COPE guidelines & IRB ethics' WHERE id=54;

-- Category 7: Social Welfare & Community Development (IDs 55-64) — includes FREE community access courses
UPDATE courses SET duration='2 Months', duration_hours=80,  skill_level='Beginner',     enrollment_fee=0,   base_fee=950,  fees=950,  certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=100, practical_assessment_fee=0,   package_discount_pct=10.00, is_free=0, pricing_notes='Gender equity, livelihood collectives & legal awareness' WHERE id=55;
UPDATE courses SET duration='6 Weeks',  duration_hours=50,  skill_level='Beginner',     enrollment_fee=0,   base_fee=0,    fees=0,    certification_mode='paid_optional', cert_exam_fee=150, cert_issuance_fee=100, practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=1, pricing_notes='Tuition FREE community access; optional QR certificate assessment' WHERE id=56;
UPDATE courses SET duration='3 Months', duration_hours=115, skill_level='Intermediate', enrollment_fee=100, base_fee=1650, fees=1650, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Panchayati Raj planning, participatory rural appraisal' WHERE id=57;
UPDATE courses SET duration='4 Weeks',  duration_hours=45,  skill_level='Beginner',     enrollment_fee=0,   base_fee=0,    fees=0,    certification_mode='included',      cert_exam_fee=0,   cert_issuance_fee=0,   practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=1, pricing_notes='100% Free Public Welfare Course & QR Completion Certificate' WHERE id=58;
UPDATE courses SET duration='6 Weeks',  duration_hours=55,  skill_level='Beginner',     enrollment_fee=0,   base_fee=0,    fees=0,    certification_mode='paid_optional', cert_exam_fee=150, cert_issuance_fee=100, practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=1, pricing_notes='Tuition FREE green citizenship; optional QR credential' WHERE id=59;
UPDATE courses SET duration='2 Months', duration_hours=90,  skill_level='Intermediate', enrollment_fee=100, base_fee=1450, fees=1450, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Community first-response & disaster preparedness drills' WHERE id=60;
UPDATE courses SET duration='6 Weeks',  duration_hours=60,  skill_level='Beginner',     enrollment_fee=0,   base_fee=750,  fees=750,  certification_mode='included',      cert_exam_fee=0,   cert_issuance_fee=0,   practical_assessment_fee=0,   package_discount_pct=0.00,  is_free=0, pricing_notes='Household budgeting, UPI safety & banking (Cert Included)' WHERE id=61;
UPDATE courses SET duration='2 Months', duration_hours=85,  skill_level='Intermediate', enrollment_fee=0,   base_fee=1150, fees=1150, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=100, practical_assessment_fee=100, package_discount_pct=10.00, is_free=0, pricing_notes='SHG bookkeeping, micro-savings & federation linkage' WHERE id=62;
UPDATE courses SET duration='4 Months', duration_hours=150, skill_level='Advanced',     enrollment_fee=150, base_fee=2650, fees=2650, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=12.00, is_free=0, pricing_notes='Trust compliance, grant writing, 12A/80G & CSR reporting' WHERE id=63;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Advanced',     enrollment_fee=150, base_fee=2250, fees=2250, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=12.00, is_free=0, pricing_notes='Social business models, impact metrics & sustainability' WHERE id=64;

-- Category 8: Professional & Office Management (IDs 65-73)
UPDATE courses SET duration='3 Months', duration_hours=115, skill_level='Beginner',     enrollment_fee=100, base_fee=1850, fees=1850, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Record-keeping, scheduling & institutional correspondence' WHERE id=65;
UPDATE courses SET duration='4 Months', duration_hours=165, skill_level='Intermediate', enrollment_fee=200, base_fee=3250, fees=3250, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=300, package_discount_pct=12.00, is_free=0, pricing_notes='Double-entry ledgers, payroll, GST & reconciliation' WHERE id=66;
UPDATE courses SET duration='4 Months', duration_hours=155, skill_level='Intermediate', enrollment_fee=200, base_fee=3100, fees=3100, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=12.00, is_free=0, pricing_notes='Recruitment workflows, onboarding, attendance & statutory HR' WHERE id=67;
UPDATE courses SET duration='5 Months', duration_hours=195, skill_level='Advanced',     enrollment_fee=200, base_fee=3950, fees=3950, certification_mode='paid_optional', cert_exam_fee=450, cert_issuance_fee=200, practical_assessment_fee=350, package_discount_pct=15.00, is_free=0, pricing_notes='WBS scheduling, Agile sprints, risk logs & stakeholder QA' WHERE id=68;
UPDATE courses SET duration='3 Months', duration_hours=130, skill_level='Intermediate', enrollment_fee=150, base_fee=2450, fees=2450, certification_mode='paid_optional', cert_exam_fee=300, cert_issuance_fee=150, practical_assessment_fee=200, package_discount_pct=10.00, is_free=0, pricing_notes='NGO operations, beneficiary MIS & audit documentation' WHERE id=69;
UPDATE courses SET duration='3 Months', duration_hours=135, skill_level='Intermediate', enrollment_fee=150, base_fee=2750, fees=2750, certification_mode='paid_optional', cert_exam_fee=350, cert_issuance_fee=150, practical_assessment_fee=250, package_discount_pct=12.00, is_free=0, pricing_notes='MIS reporting, dynamic lookups, charts & office automation' WHERE id=70;
UPDATE courses SET duration='2 Months', duration_hours=85,  skill_level='Beginner',     enrollment_fee=100, base_fee=1450, fees=1450, certification_mode='paid_optional', cert_exam_fee=200, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='High-accuracy form digitization, spreadsheets & QA' WHERE id=71;
UPDATE courses SET duration='2 Months', duration_hours=90,  skill_level='Beginner',     enrollment_fee=100, base_fee=1650, fees=1650, certification_mode='paid_optional', cert_exam_fee=250, cert_issuance_fee=150, practical_assessment_fee=150, package_discount_pct=10.00, is_free=0, pricing_notes='Interview readiness, body language & workplace etiquette' WHERE id=72;
UPDATE courses SET duration='4 Months', duration_hours=150, skill_level='Advanced',     enrollment_fee=200, base_fee=3550, fees=3550, certification_mode='paid_optional', cert_exam_fee=400, cert_issuance_fee=200, practical_assessment_fee=250, package_discount_pct=12.00, is_free=0, pricing_notes='Team facilitation, conflict resolution & public governance' WHERE id=73;

-- ============================================================================
-- 7. Seed 8 Multi-Course Institutional Programs & Course Mappings
-- ============================================================================
INSERT INTO programs (code, department_id, title_en, title_hi, description_en, description_hi, skill_level, duration_label, pricing_mode, bundle_discount_pct, fixed_price, cert_included, cert_fee, scholarship_eligible, is_featured, image_path, status)
VALUES
  ('PRG-IT-PRO', 1, 'Digital Productivity & Office Accounting Program', 'डिजिटल उत्पादकता एवं कार्यालय लेखा कार्यक्रम', 'Combines essential computing, MS Office, Advanced Excel analytics, and Tally Prime with GST into one career-ready track.', 'कंप्यूटर आधारभूत ज्ञान, एमएस ऑफिस, एडवांस एक्सेल और टैली प्राइम जीएसटी का समेकित प्रशिक्षण कार्यक्रम।', 'Intermediate', '6 Months', 'auto_calculated', 15.00, 0.00, 1, 0.00, 1, 1, 'assets/images/courses/it-classroom.webp', 'published'),
  ('PRG-DEV-FS', 2, 'Full Stack Software, AI & Cyber Security Program', 'फुल स्टैक सॉफ्टवेयर, एआई एवं साइबर सुरक्षा कार्यक्रम', 'Deep software engineering pathway pairing Python, Web Development, Full Stack Architecture, Artificial Intelligence, and Cyber Security.', 'पायथन, वेब डेवलपमेंट, फुल स्टैक, आर्टिफिशियल इंटेलिजेंस और साइबर सुरक्षा का उन्नत प्रोग्राम।', 'Advanced', '10 Months', 'auto_calculated', 18.00, 0.00, 1, 0.00, 1, 1, 'assets/images/courses/programming-lab.webp', 'published'),
  ('PRG-DES-PRO', 3, 'Creative Design, Multimedia & Digital Growth Program', 'क्रिएटिव डिज़ाइन, मल्टीमीडिया एवं डिजिटल ग्रोथ कार्यक्रम', 'Hands-on visual communications track covering Graphic Designing, Photoshop, CorelDRAW, Video Editing, and Digital Marketing.', 'ग्राफिक डिज़ाइनिंग, फोटोशॉप, कोरलड्रॉ, वीडियो एडिटिंग और डिजिटल मार्केटिंग का व्यावहारिक बंडल।', 'Intermediate', '6 Months', 'auto_calculated', 14.00, 0.00, 1, 0.00, 1, 1, 'assets/images/courses/design-studio.webp', 'published'),
  ('PRG-EDU-PED', 4, 'Bilingual Teaching & Classroom EdTech Program', 'द्विभाषी शिक्षण एवं क्लासरूम एडटेक कार्यक्रम', 'Prepares educators across Spoken English, Primary Education, Child Development, Teaching Skills, and Educational Technology.', 'अंग्रेजी संवाद, प्राथमिक शिक्षा, बाल विकास और शैक्षिक तकनीक का समग्र शिक्षक प्रशिक्षण।', 'Intermediate', '6 Months', 'auto_calculated', 15.00, 0.00, 1, 0.00, 1, 1, 'assets/images/departments/education.webp', 'published'),
  ('PRG-RES-SCH', 5, 'Academic Research, Statistical Analysis & IPR Program', 'शैक्षणिक अनुसंधान, सांख्यिकी एवं आईपीआर कार्यक्रम', 'End-to-end research fellowship preparation covering Research Methodology, Academic Writing, SPSS, Python for Research, and Research Ethics.', 'शोध पद्धति, अकादमिक लेखन, एसपीएसएस विश्लेषण, पायथन और शोध नैतिकता का एकीकृत कार्यक्रम।', 'Advanced', '6 Months', 'auto_calculated', 16.00, 0.00, 1, 0.00, 1, 1, 'assets/images/research/research-lab.webp', 'published'),
  ('PRG-VOC-EMP', 6, 'Self-Reliant Skill & Micro-Enterprise Program', 'स्वावलंबी कौशल एवं सूक्ष्म उद्यम कार्यक्रम', 'Livelihood track uniting Tailoring, Entrepreneurship, Mobile Repairing, and Self-Employment Training at a subsidized fixed fee.', 'सिलाई, उद्यमिता विकास, मोबाइल रिपेयरिंग और स्वरोजगार प्रशिक्षण का रियायती व्यावसायिक कार्यक्रम।', 'Beginner', '5 Months', 'fixed_override', 0.00, 5200.00, 1, 0.00, 1, 1, 'assets/images/courses/skill-workshop.webp', 'published'),
  ('PRG-NGO-COM', 7, 'Zero-Fee Community Health & Citizen Welfare Program', 'निःशुल्क सामुदायिक स्वास्थ्य एवं जनकल्याण कार्यक्रम', 'Public-benefit citizen literacy bundle covering Child Rights Awareness, Health & Hygiene Awareness, and Environmental Awareness at zero tuition cost.', 'बाल अधिकार, स्वास्थ्य एवं स्वच्छता तथा पर्यावरण जागरूकता का पूर्णतः निःशुल्क सामुदायिक कार्यक्रम।', 'Beginner', '2 Months', 'free', 0.00, 0.00, 1, 0.00, 0, 1, 'assets/images/ngo/community-development.webp', 'published'),
  ('PRG-OFC-MGT', 8, 'Institutional Operations & Office Leadership Program', 'संस्थागत संचालन एवं कार्यालय नेतृत्व कार्यक्रम', 'Trains coordinators in Office Administration, Computerized Accounting, HR Management, Project Management, and Advanced Excel.', 'कार्यालय प्रशासन, कंप्यूटरीकृत लेखा, एचआर और परियोजना प्रबंधन का व्यावसायिक प्रशिक्षण बंडल।', 'Intermediate', '6 Months', 'auto_calculated', 15.00, 0.00, 1, 0.00, 1, 1, 'assets/images/courses/office-management.webp', 'published')
ON DUPLICATE KEY UPDATE title_en=VALUES(title_en), pricing_mode=VALUES(pricing_mode), bundle_discount_pct=VALUES(bundle_discount_pct), fixed_price=VALUES(fixed_price), status=VALUES(status);

-- Program <-> Course links (strictly curated, related courses only)
INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-IT-PRO' AND c.id IN (1, 4, 5, 6);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-DEV-FS' AND c.id IN (9, 12, 13, 14, 17);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-DES-PRO' AND c.id IN (18, 19, 20, 21, 22);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-EDU-PED' AND c.id IN (27, 30, 31, 32, 34);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-RES-SCH' AND c.id IN (45, 46, 49, 50, 54);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-VOC-EMP' AND c.id IN (36, 38, 39, 44);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-NGO-COM' AND c.id IN (56, 58, 59);

INSERT IGNORE INTO program_courses (program_id, course_id, sort_order, is_mandatory)
SELECT p.id, c.id, c.id, 1 FROM programs p JOIN courses c ON p.code='PRG-OFC-MGT' AND c.id IN (65, 66, 67, 68, 70);

-- ============================================================================
-- 8. Seed Promotional Discounts, Scheduled Offers & Scholarships
-- ============================================================================
INSERT INTO pricing_promotions (code, title_en, title_hi, promo_type, scope_type, scope_value, discount_type, discount_value, applies_to_cert, starts_at, ends_at, active, eligibility_note)
VALUES
  ('MERIT20', 'Merit Academic Scholarship (20% Off)', 'मेधावी शैक्षणिक छात्रवृत्ति (20% छूट)', 'scholarship', 'global', NULL, 'percentage', 20.00, 0, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1, 'For candidates securing 75%+ marks in qualifying examination.'),
  ('SHAKTI25', 'Women Empowerment Concession (25% Off)', 'महिला सशक्तिकरण रियायत (25% छूट)', 'scholarship', 'category', 'Skill Development & Vocational Courses', 'percentage', 25.00, 1, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1, 'Applicable to female learners enrolling in vocational tracks (tuition & certification).'),
  ('UPRURAL15', 'Uttar Pradesh Rural & Tribal Support (15% Off)', 'उ.प्र. ग्रामीण एवं जनजातीय सहायता (15% छूट)', 'scholarship', 'global', NULL, 'percentage', 15.00, 0, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1, 'For rural and tribal district applicants across Uttar Pradesh.'),
  ('EARLYTECH10', 'Session 2026-27 Tech Early-Bird (10% Off)', 'सत्र 2026-27 टेक अर्ली-बर्ड (10% छूट)', 'promotional', 'category', 'Programming & Technology', 'percentage', 10.00, 0, '2026-01-01 00:00:00', '2027-06-30 23:59:59', 1, 'Scheduled early admission offer across Programming & Technology courses.'),
  ('RESEARCH300', 'Research Scholar Grant (₹300 Flat Off)', 'शोधार्थी अनुदान (₹300 की सीधी छूट)', 'scholarship', 'category', 'Research & Academic Programs', 'fixed', 300.00, 0, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1, 'Direct fee waiver for enrolled university students & educators in Research programs.'),
  ('BUNDLEEXTRA5', 'Program Bundle Loyalty Waiver (5% Extra Off)', 'प्रोग्राम बंडल अतिरिक्त छूट (5%)', 'coupon', 'program', NULL, 'percentage', 5.00, 0, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1, 'Additional institutional fee discount on multi-course Program bundles.')
ON DUPLICATE KEY UPDATE title_en=VALUES(title_en), discount_value=VALUES(discount_value), active=VALUES(active);
