-- Migration 003: 14 Roles, Multi-Role Workspace Assignments, Scopes, Security Logs & Tasks
USE yserf;

ALTER TABLE roles
  ADD COLUMN IF NOT EXISTS slug VARCHAR(60) NULL AFTER id,
  ADD COLUMN IF NOT EXISTS display_name_en VARCHAR(120) NULL AFTER name,
  ADD COLUMN IF NOT EXISTS display_name_hi VARCHAR(120) NULL AFTER display_name_en,
  ADD COLUMN IF NOT EXISTS portal_key VARCHAR(60) NULL AFTER description,
  ADD COLUMN IF NOT EXISTS dashboard_route VARCHAR(120) NULL AFTER portal_key,
  ADD COLUMN IF NOT EXISTS sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 100 AFTER dashboard_route;

UPDATE roles SET slug = name WHERE slug IS NULL;
ALTER TABLE roles MODIFY COLUMN slug VARCHAR(60) NOT NULL;
CREATE UNIQUE INDEX IF NOT EXISTS idx_roles_slug ON roles (slug);

CREATE TABLE IF NOT EXISTS institutions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(60) NOT NULL UNIQUE,
  pillar VARCHAR(60) NOT NULL,
  name_en VARCHAR(190) NOT NULL,
  name_hi VARCHAR(190) NULL,
  description_en TEXT NULL,
  description_hi TEXT NULL,
  head_user_id BIGINT UNSIGNED NULL,
  location VARCHAR(190) NULL,
  image_path VARCHAR(255) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS username VARCHAR(80) NULL AFTER role_id,
  ADD COLUMN IF NOT EXISTS phone VARCHAR(25) NULL AFTER email,
  ADD COLUMN IF NOT EXISTS avatar_path VARCHAR(255) NULL AFTER phone,
  ADD COLUMN IF NOT EXISTS department_id BIGINT UNSIGNED NULL AFTER avatar_path,
  ADD COLUMN IF NOT EXISTS institution_id BIGINT UNSIGNED NULL AFTER department_id,
  ADD COLUMN IF NOT EXISTS status VARCHAR(20) NOT NULL DEFAULT 'active' AFTER active,
  ADD COLUMN IF NOT EXISTS preferred_lang VARCHAR(5) NOT NULL DEFAULT 'en' AFTER status,
  ADD COLUMN IF NOT EXISTS last_login_ip VARCHAR(45) NULL AFTER last_login_at;

CREATE UNIQUE INDEX IF NOT EXISTS idx_users_username ON users (username);

CREATE TABLE IF NOT EXISTS user_roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED NULL,
  institution_id BIGINT UNSIGNED NULL,
  is_primary BOOLEAN NOT NULL DEFAULT FALSE,
  approved_by BIGINT UNSIGNED NULL,
  approved_at DATETIME NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_role_scope (user_id, role_id, department_id, institution_id),
  CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_ur_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  CONSTRAINT fk_ur_inst FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS security_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  event_type VARCHAR(60) NOT NULL,
  portal_key VARCHAR(60) NULL,
  email_attempted VARCHAR(190) NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'info',
  details VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_seclog_event (event_type, created_at),
  INDEX idx_seclog_user (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_tasks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  role_slug VARCHAR(60) NULL,
  title VARCHAR(190) NOT NULL,
  module VARCHAR(60) NOT NULL,
  priority VARCHAR(20) NOT NULL DEFAULT 'normal',
  due_date DATE NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  action_url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_tasks_user_status (user_id, status),
  INDEX idx_tasks_role_status (role_slug, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS approvals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  module VARCHAR(60) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(190) NOT NULL,
  requested_by BIGINT UNSIGNED NULL,
  assigned_role VARCHAR(60) NOT NULL,
  department_id BIGINT UNSIGNED NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  decision_by BIGINT UNSIGNED NULL,
  decision_notes TEXT NULL,
  decided_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_approvals_status (status, assigned_role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_sequences (
  prefix VARCHAR(30) NOT NULL,
  seq_year SMALLINT UNSIGNED NOT NULL,
  last_seq INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (prefix, seq_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
