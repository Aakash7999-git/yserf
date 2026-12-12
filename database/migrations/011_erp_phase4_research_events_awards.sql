-- Migration 011: Phase 4 — Research Peer Review, Events Agenda/Feedback & Awards Jury
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS research_reviewers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  reviewer_user_id BIGINT UNSIGNED NOT NULL,
  assigned_by BIGINT UNSIGNED NULL,
  conflict_declared BOOLEAN NOT NULL DEFAULT FALSE,
  status ENUM('assigned','completed','declined') NOT NULL DEFAULT 'assigned',
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rr_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rr_user FOREIGN KEY (reviewer_user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_rr_sub_user (submission_id, reviewer_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS research_reviews (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  reviewer_user_id BIGINT UNSIGNED NOT NULL,
  round_no TINYINT UNSIGNED NOT NULL DEFAULT 1,
  recommendation ENUM('accept','minor_revision','major_revision','reject') NOT NULL,
  comments TEXT NULL,
  reviewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rrev_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rrev_user FOREIGN KEY (reviewer_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS research_versions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  version_no TINYINT UNSIGNED NOT NULL DEFAULT 1,
  file_path VARCHAR(255) NOT NULL,
  notes VARCHAR(255) NULL,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rver_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  session_title VARCHAR(200) NOT NULL,
  speaker_name VARCHAR(150) NULL,
  start_time DATETIME NULL,
  end_time DATETIME NULL,
  CONSTRAINT fk_es_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_feedback (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  participant_email VARCHAR(190) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  comments TEXT NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ef_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS award_jury_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomination_id BIGINT UNSIGNED NOT NULL,
  jury_user_id BIGINT UNSIGNED NOT NULL,
  score TINYINT UNSIGNED NULL,
  remarks TEXT NULL,
  decision ENUM('pending','shortlist','approve','reject') NOT NULL DEFAULT 'pending',
  decided_at DATETIME NULL,
  CONSTRAINT fk_aja_nom FOREIGN KEY (nomination_id) REFERENCES award_nominations(id) ON DELETE CASCADE,
  CONSTRAINT fk_aja_user FOREIGN KEY (jury_user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_aja_nom_user (nomination_id, jury_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
