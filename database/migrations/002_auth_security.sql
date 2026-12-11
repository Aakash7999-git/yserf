ALTER TABLE users
  ADD COLUMN failed_login_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER active,
  ADD COLUMN locked_until DATETIME NULL AFTER failed_login_attempts,
  ADD COLUMN password_changed_at DATETIME NULL AFTER locked_until;

CREATE INDEX idx_users_email_active ON users (email, active);
