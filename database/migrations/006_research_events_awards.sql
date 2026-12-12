-- Migration 006: Research & Publications, Events & Training, Awards & Fellowships
USE yserf;

CREATE TABLE IF NOT EXISTS research_submissions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  department_id BIGINT UNSIGNED NULL,
  submission_ref VARCHAR(60) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  authors VARCHAR(255) NOT NULL,
  category VARCHAR(80) NOT NULL DEFAULT 'Journal Article',
  abstract TEXT NOT NULL,
  doi VARCHAR(120) NULL,
  publication_serial VARCHAR(80) NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'submitted',
  reviewer_notes TEXT NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  published_at DATETIME NULL,
  INDEX idx_res_status (status, category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_type VARCHAR(30) NOT NULL DEFAULT 'fdp',
  title_en VARCHAR(255) NOT NULL,
  title_hi VARCHAR(255) NULL,
  department_id BIGINT UNSIGNED NULL,
  schedule_text VARCHAR(150) NOT NULL,
  event_date DATE NULL,
  venue VARCHAR(190) NOT NULL,
  coordinator_name VARCHAR(150) NULL,
  seats_total INT UNSIGNED NOT NULL DEFAULT 50,
  seats_available INT UNSIGNED NOT NULL DEFAULT 50,
  image_path VARCHAR(255) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'open',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_registrations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  participant_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(25) NULL,
  role_type VARCHAR(60) NOT NULL DEFAULT 'Participant',
  attendance_status VARCHAR(20) NOT NULL DEFAULT 'registered',
  certificate_serial VARCHAR(80) NULL,
  registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_evt_reg_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS award_categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(60) NOT NULL UNIQUE,
  group_name VARCHAR(80) NOT NULL,
  title_en VARCHAR(150) NOT NULL,
  title_hi VARCHAR(150) NULL,
  description TEXT NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS award_nominations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id BIGINT UNSIGNED NOT NULL,
  nominee_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NULL,
  citation TEXT NOT NULL,
  jury_score DECIMAL(5,2) NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'nominated',
  certificate_serial VARCHAR(80) NULL,
  awarded_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_awd_nom_cat FOREIGN KEY (category_id) REFERENCES award_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
