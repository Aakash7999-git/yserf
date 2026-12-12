-- Migration 008: Dynamic CMS (Media Library, Navigation, Page Sections, Revisions & SEO)
USE yserf;

CREATE TABLE IF NOT EXISTS media_library (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title_en VARCHAR(190) NOT NULL,
  title_hi VARCHAR(190) NULL,
  alt_text_en VARCHAR(255) NOT NULL,
  alt_text_hi VARCHAR(255) NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'general',
  file_path VARCHAR(255) NOT NULL UNIQUE,
  mime_type VARCHAR(80) NOT NULL DEFAULT 'image/webp',
  file_size INT UNSIGNED NOT NULL DEFAULT 0,
  uploaded_by BIGINT UNSIGNED NULL,
  is_system BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_media_cat (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS navigation_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  menu_location VARCHAR(40) NOT NULL DEFAULT 'public_sidebar',
  parent_id BIGINT UNSIGNED NULL,
  item_key VARCHAR(80) NOT NULL,
  label_en VARCHAR(150) NOT NULL,
  label_hi VARCHAR(150) NULL,
  url VARCHAR(255) NULL,
  icon VARCHAR(80) NOT NULL DEFAULT 'bi-link-45deg',
  permission_code VARCHAR(100) NULL,
  is_external BOOLEAN NOT NULL DEFAULT FALSE,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_nav_loc_key (menu_location, item_key),
  INDEX idx_nav_order (menu_location, is_active, sort_order),
  CONSTRAINT fk_nav_parent FOREIGN KEY (parent_id) REFERENCES navigation_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS page_sections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_slug VARCHAR(60) NOT NULL DEFAULT 'home',
  section_key VARCHAR(60) NOT NULL,
  layout_variant VARCHAR(40) NOT NULL DEFAULT 'standard',
  badge_en VARCHAR(190) NULL,
  badge_hi VARCHAR(190) NULL,
  title_en VARCHAR(255) NOT NULL,
  title_hi VARCHAR(255) NULL,
  subtitle_en VARCHAR(255) NULL,
  subtitle_hi VARCHAR(255) NULL,
  body_en TEXT NULL,
  body_hi TEXT NULL,
  cta_primary_text_en VARCHAR(120) NULL,
  cta_primary_text_hi VARCHAR(120) NULL,
  cta_primary_url VARCHAR(255) NULL,
  cta_secondary_text_en VARCHAR(120) NULL,
  cta_secondary_text_hi VARCHAR(120) NULL,
  cta_secondary_url VARCHAR(255) NULL,
  image_path VARCHAR(255) NULL,
  secondary_image_path VARCHAR(255) NULL,
  is_visible BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  status VARCHAR(30) NOT NULL DEFAULT 'published',
  updated_by BIGINT UNSIGNED NULL,
  approved_by BIGINT UNSIGNED NULL,
  published_at DATETIME NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_page_section (page_slug, section_key),
  INDEX idx_ps_page_order (page_slug, is_visible, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS page_section_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  section_id BIGINT UNSIGNED NOT NULL,
  title_en VARCHAR(190) NOT NULL,
  title_hi VARCHAR(190) NULL,
  subtitle_en VARCHAR(190) NULL,
  subtitle_hi VARCHAR(190) NULL,
  body_en TEXT NULL,
  body_hi TEXT NULL,
  icon VARCHAR(80) NULL,
  image_path VARCHAR(255) NULL,
  link_url VARCHAR(255) NULL,
  tone VARCHAR(30) NOT NULL DEFAULT 'navy',
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  CONSTRAINT fk_psi_section FOREIGN KEY (section_id) REFERENCES page_sections(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE cms_pages
  ADD COLUMN IF NOT EXISTS meta_keywords VARCHAR(255) NULL AFTER seo_description,
  ADD COLUMN IF NOT EXISTS og_image VARCHAR(255) NULL AFTER meta_keywords,
  ADD COLUMN IF NOT EXISTS canonical_url VARCHAR(255) NULL AFTER og_image,
  ADD COLUMN IF NOT EXISTS robots_index VARCHAR(40) NOT NULL DEFAULT 'index,follow' AFTER canonical_url,
  ADD COLUMN IF NOT EXISTS submitted_by BIGINT UNSIGNED NULL AFTER status,
  ADD COLUMN IF NOT EXISTS approved_by BIGINT UNSIGNED NULL AFTER submitted_by,
  ADD COLUMN IF NOT EXISTS published_at DATETIME NULL AFTER approved_by,
  ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER updated_at;

ALTER TABLE cms_posts
  ADD COLUMN IF NOT EXISTS slug VARCHAR(190) NULL AFTER post_type,
  ADD COLUMN IF NOT EXISTS author_name VARCHAR(150) NULL AFTER category,
  ADD COLUMN IF NOT EXISTS priority SMALLINT UNSIGNED NOT NULL DEFAULT 10 AFTER author_name,
  ADD COLUMN IF NOT EXISTS starts_at DATE NULL AFTER published_at,
  ADD COLUMN IF NOT EXISTS ends_at DATE NULL AFTER starts_at,
  ADD COLUMN IF NOT EXISTS seo_title VARCHAR(190) NULL AFTER ends_at,
  ADD COLUMN IF NOT EXISTS seo_description VARCHAR(255) NULL AFTER seo_title,
  ADD COLUMN IF NOT EXISTS seo_keywords VARCHAR(255) NULL AFTER seo_description,
  ADD COLUMN IF NOT EXISTS og_image VARCHAR(255) NULL AFTER seo_keywords,
  ADD COLUMN IF NOT EXISTS submitted_by BIGINT UNSIGNED NULL AFTER status,
  ADD COLUMN IF NOT EXISTS approved_by BIGINT UNSIGNED NULL AFTER submitted_by,
  ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER created_at,
  ADD COLUMN IF NOT EXISTS updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

ALTER TABLE events
  ADD COLUMN IF NOT EXISTS description_en TEXT NULL AFTER title_hi,
  ADD COLUMN IF NOT EXISTS description_hi TEXT NULL AFTER description_en,
  ADD COLUMN IF NOT EXISTS end_date DATE NULL AFTER event_date,
  ADD COLUMN IF NOT EXISTS registration_url VARCHAR(255) NULL AFTER venue,
  ADD COLUMN IF NOT EXISTS seo_title VARCHAR(190) NULL AFTER image_path,
  ADD COLUMN IF NOT EXISTS seo_description VARCHAR(255) NULL AFTER seo_title;

CREATE TABLE IF NOT EXISTS content_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type VARCHAR(60) NOT NULL,
  entity_id BIGINT UNSIGNED NOT NULL,
  version_no INT UNSIGNED NOT NULL DEFAULT 1,
  snapshot_json JSON NOT NULL,
  workflow_status VARCHAR(30) NOT NULL DEFAULT 'draft',
  changed_by BIGINT UNSIGNED NULL,
  change_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_rev_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
