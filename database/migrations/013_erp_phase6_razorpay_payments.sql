-- Migration 013: Phase 6 — Razorpay Payment Orders, Transactions, Webhooks, Refunds & Notification Hooks
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS payment_orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  internal_ref VARCHAR(64) NOT NULL UNIQUE,
  razorpay_order_id VARCHAR(80) NULL UNIQUE,
  purpose ENUM('donation','course_fee','event_fee') NOT NULL,
  reference_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  amount_paise BIGINT UNSIGNED NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'INR',
  status ENUM('initiated','pending','authorized','captured','failed','refunded','partially_refunded') NOT NULL DEFAULT 'initiated',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_po_purpose_ref (purpose, reference_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  razorpay_payment_id VARCHAR(80) NOT NULL UNIQUE,
  razorpay_signature VARCHAR(255) NULL,
  signature_verified BOOLEAN NOT NULL DEFAULT FALSE,
  amount_paise BIGINT UNSIGNED NOT NULL,
  method VARCHAR(40) NULL,
  status ENUM('authorized','captured','failed','refunded') NOT NULL DEFAULT 'captured',
  raw_payload JSON NULL,
  captured_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pt_order FOREIGN KEY (order_id) REFERENCES payment_orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_webhooks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  webhook_event_id VARCHAR(100) NOT NULL UNIQUE,
  event_type VARCHAR(80) NOT NULL,
  signature_valid BOOLEAN NOT NULL DEFAULT FALSE,
  processed BOOLEAN NOT NULL DEFAULT FALSE,
  payload JSON NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_refunds (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  transaction_id BIGINT UNSIGNED NOT NULL,
  razorpay_refund_id VARCHAR(80) NULL UNIQUE,
  amount_paise BIGINT UNSIGNED NOT NULL,
  reason VARCHAR(255) NOT NULL,
  status ENUM('pending','processed','failed') NOT NULL DEFAULT 'pending',
  requested_by BIGINT UNSIGNED NOT NULL,
  approved_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pr_txn FOREIGN KEY (transaction_id) REFERENCES payment_transactions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Future Notification Module Extension Hook (SRS Section 8.14 — inactive until Phase 10)
CREATE TABLE IF NOT EXISTS notification_outbox (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_key VARCHAR(80) NOT NULL,
  channel ENUM('email','sms','whatsapp','in_app') NOT NULL DEFAULT 'in_app',
  recipient_user_id BIGINT UNSIGNED NULL,
  recipient_contact VARCHAR(190) NULL,
  payload JSON NOT NULL,
  status ENUM('queued','deferred','sent','failed') NOT NULL DEFAULT 'deferred',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_no_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
