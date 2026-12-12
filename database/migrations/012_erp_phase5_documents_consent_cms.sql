-- Migration 012: Phase 5 — Document Verification Logs, Revisions & Consent Tracking
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS document_verification_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  serial_number VARCHAR(80) NOT NULL,
  verification_status ENUM('valid','revoked','cancelled','not_found') NOT NULL,
  requester_ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  verified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_dvl_serial (serial_number),
  INDEX idx_dvl_time (verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  document_id BIGINT UNSIGNED NOT NULL,
  action_type ENUM('issued','reissued','revoked','cancelled') NOT NULL,
  reason VARCHAR(255) NULL,
  acted_by BIGINT UNSIGNED NULL,
  acted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_drev_doc FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE documents
  ADD COLUMN IF NOT EXISTS pdf_path VARCHAR(255) NULL AFTER template_theme,
  ADD COLUMN IF NOT EXISTS pdf_sha256 CHAR(64) NULL AFTER pdf_path;

ALTER TABLE admission_applications
  ADD COLUMN IF NOT EXISTS consent_version VARCHAR(30) NOT NULL DEFAULT 'v1.0' AFTER consent_verified,
  ADD COLUMN IF NOT EXISTS consent_recorded_at DATETIME NULL AFTER consent_version;

ALTER TABLE volunteer_applications
  ADD COLUMN IF NOT EXISTS consent_version VARCHAR(30) NOT NULL DEFAULT 'v1.0' AFTER consent_verified,
  ADD COLUMN IF NOT EXISTS consent_recorded_at DATETIME NULL AFTER consent_version;
