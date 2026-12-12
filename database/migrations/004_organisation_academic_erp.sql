-- Migration 004: Organisation, Academic Management, Admissions, Students, Attendance & Results
USE yserf;

ALTER TABLE departments
  ADD COLUMN IF NOT EXISTS website_section_en VARCHAR(190) NULL AFTER name_hi,
  ADD COLUMN IF NOT EXISTS website_section_hi VARCHAR(190) NULL AFTER website_section_en,
  ADD COLUMN IF NOT EXISTS cluster_group VARCHAR(80) NULL AFTER website_section_hi,
  ADD COLUMN IF NOT EXISTS summary_en TEXT NULL AFTER cluster_group,
  ADD COLUMN IF NOT EXISTS summary_hi TEXT NULL AFTER summary_en,
  ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) NULL AFTER summary_hi,
  ADD COLUMN IF NOT EXISTS head_user_id BIGINT UNSIGNED NULL AFTER image_path,
  ADD COLUMN IF NOT EXISTS sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 100 AFTER head_user_id;

ALTER TABLE courses
  ADD COLUMN IF NOT EXISTS category_en VARCHAR(150) NULL AFTER department_id,
  ADD COLUMN IF NOT EXISTS category_hi VARCHAR(150) NULL AFTER category_en,
  ADD COLUMN IF NOT EXISTS description_en TEXT NULL AFTER title_hi,
  ADD COLUMN IF NOT EXISTS description_hi TEXT NULL AFTER description_en,
  ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) NULL AFTER certificate_type,
  ADD COLUMN IF NOT EXISTS faculty_name VARCHAR(150) NULL AFTER image_path,
  ADD COLUMN IF NOT EXISTS syllabus_json JSON NULL AFTER faculty_name;

ALTER TABLE admission_applications
  ADD COLUMN IF NOT EXISTS user_id BIGINT UNSIGNED NULL AFTER reference,
  ADD COLUMN IF NOT EXISTS mother_name VARCHAR(150) NULL AFTER guardian_name,
  ADD COLUMN IF NOT EXISTS address VARCHAR(255) NULL AFTER phone,
  ADD COLUMN IF NOT EXISTS reviewed_by BIGINT UNSIGNED NULL AFTER consent_verified,
  ADD COLUMN IF NOT EXISTS review_notes VARCHAR(255) NULL AFTER reviewed_by,
  ADD COLUMN IF NOT EXISTS reviewed_at DATETIME NULL AFTER review_notes;

CREATE TABLE IF NOT EXISTS batches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED NULL,
  code VARCHAR(60) NOT NULL UNIQUE,
  title VARCHAR(190) NOT NULL,
  faculty_user_id BIGINT UNSIGNED NULL,
  session_label VARCHAR(40) NOT NULL DEFAULT '2026-27',
  start_date DATE NULL,
  end_date DATE NULL,
  schedule_text VARCHAR(150) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_batches_course FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS students (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  admission_id BIGINT UNSIGNED NULL,
  registration_no VARCHAR(80) NOT NULL UNIQUE,
  enrollment_no VARCHAR(80) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  father_name VARCHAR(150) NULL,
  mother_name VARCHAR(150) NULL,
  dob DATE NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  address VARCHAR(255) NULL,
  course_id BIGINT UNSIGNED NULL,
  batch_id BIGINT UNSIGNED NULL,
  department_id BIGINT UNSIGNED NULL,
  institution_id BIGINT UNSIGNED NULL,
  session_label VARCHAR(40) NOT NULL DEFAULT '2026-27',
  centre_name VARCHAR(190) NULL,
  photo_path VARCHAR(255) NULL,
  workflow_step TINYINT UNSIGNED NOT NULL DEFAULT 3,
  status VARCHAR(30) NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_students_dept (department_id, status),
  INDEX idx_students_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enrolments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  course_id BIGINT UNSIGNED NOT NULL,
  batch_id BIGINT UNSIGNED NULL,
  enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  UNIQUE KEY uq_enrolment (student_id, course_id),
  CONSTRAINT fk_enrol_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_enrol_course FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS attendance_records (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  batch_id BIGINT UNSIGNED NULL,
  attendance_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'present',
  marked_by BIGINT UNSIGNED NULL,
  remarks VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_att_student_date (student_id, attendance_date),
  CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS assessments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  batch_id BIGINT UNSIGNED NULL,
  course_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(190) NOT NULL,
  assessment_type VARCHAR(40) NOT NULL DEFAULT 'final',
  max_marks DECIMAL(6,2) NOT NULL DEFAULT 300.00,
  exam_date DATE NULL,
  created_by BIGINT UNSIGNED NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'published',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS results (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  assessment_id BIGINT UNSIGNED NULL,
  student_id BIGINT UNSIGNED NOT NULL,
  theory_marks DECIMAL(5,2) NOT NULL DEFAULT 0,
  lab_marks DECIMAL(5,2) NOT NULL DEFAULT 0,
  field_marks DECIMAL(5,2) NOT NULL DEFAULT 0,
  total_marks DECIMAL(6,2) NOT NULL DEFAULT 0,
  percentage DECIMAL(5,2) NOT NULL DEFAULT 0,
  grade VARCHAR(10) NOT NULL DEFAULT 'A',
  status VARCHAR(20) NOT NULL DEFAULT 'published',
  published_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_res_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
