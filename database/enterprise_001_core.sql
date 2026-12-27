-- ACN STORE 2.0 additive enterprise schema.
-- Safe to apply alongside the legacy schema; does not alter or drop legacy tables.
-- Requires MySQL 8+ / MariaDB with InnoDB and utf8mb4 support.
USE acn_store;

CREATE TABLE IF NOT EXISTS acn_games (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  game_key VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  description TEXT NULL,
  logo_path VARCHAR(500) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_acn_games_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_game_input_fields (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  game_id BIGINT UNSIGNED NOT NULL,
  field_key VARCHAR(80) NOT NULL,
  label VARCHAR(120) NOT NULL,
  input_type ENUM('text','number') NOT NULL DEFAULT 'text',
  is_required TINYINT(1) NOT NULL DEFAULT 1,
  help_text VARCHAR(500) NULL,
  validation_regex VARCHAR(500) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_acn_game_field (game_id, field_key),
  CONSTRAINT fk_acn_game_fields_game FOREIGN KEY (game_id) REFERENCES acn_games(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_catalog_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  game_id BIGINT UNSIGNED NOT NULL,
  item_key VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  item_type ENUM('topup','subscription','gift','account','other') NOT NULL DEFAULT 'topup',
  region VARCHAR(80) NOT NULL DEFAULT 'global',
  description TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_acn_catalog_game_active (game_id, is_active, sort_order),
  CONSTRAINT fk_acn_catalog_game FOREIGN KEY (game_id) REFERENCES acn_games(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_package_variants (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  catalog_item_id BIGINT UNSIGNED NOT NULL,
  package_key VARCHAR(120) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  amount_label VARCHAR(120) NOT NULL,
  price_paisa BIGINT UNSIGNED NOT NULL,
  compare_at_paisa BIGINT UNSIGNED NULL,
  supplier_cost_paisa BIGINT UNSIGNED NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_acn_packages_item_active (catalog_item_id, is_active, sort_order),
  CONSTRAINT fk_acn_package_item FOREIGN KEY (catalog_item_id) REFERENCES acn_catalog_items(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_order_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  event_key VARCHAR(80) NOT NULL,
  from_status VARCHAR(40) NULL,
  to_status VARCHAR(40) NULL,
  actor_type ENUM('system','customer','admin','supplier','gateway') NOT NULL DEFAULT 'system',
  actor_id BIGINT UNSIGNED NULL,
  note VARCHAR(1000) NULL,
  metadata JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_acn_order_events_order_time (order_id, created_at),
  CONSTRAINT fk_acn_order_events_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_payment_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  gateway VARCHAR(40) NOT NULL,
  payment_ref VARCHAR(100) NOT NULL UNIQUE,
  gateway_transaction_id VARCHAR(160) NULL,
  amount_paisa BIGINT UNSIGNED NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'NPR',
  status ENUM('created','pending','verified','failed','expired','reversed') NOT NULL DEFAULT 'created',
  request_metadata JSON NULL,
  verified_metadata JSON NULL,
  verified_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_acn_gateway_tx (gateway, gateway_transaction_id),
  INDEX idx_acn_payment_order_status (order_id, status),
  CONSTRAINT fk_acn_payment_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_payment_ledger (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  payment_attempt_id BIGINT UNSIGNED NULL,
  entry_type ENUM('payment','refund','chargeback','adjustment') NOT NULL,
  amount_paisa BIGINT NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'NPR',
  external_reference VARCHAR(180) NULL,
  note VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_acn_ledger_order_time (order_id, created_at),
  CONSTRAINT fk_acn_ledger_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT,
  CONSTRAINT fk_acn_ledger_attempt FOREIGN KEY (payment_attempt_id) REFERENCES acn_payment_attempts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_supplier_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  supplier_key VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(160) NOT NULL,
  base_url VARCHAR(1000) NOT NULL,
  credential_secret_ref VARCHAR(255) NULL COMMENT 'Reference to secret manager/environment variable; never store raw secret here',
  mode ENUM('test','live') NOT NULL DEFAULT 'test',
  is_enabled TINYINT(1) NOT NULL DEFAULT 0,
  priority INT NOT NULL DEFAULT 100,
  timeout_seconds SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_acn_supplier_routing (is_enabled, mode, priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_fulfillment_jobs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  supplier_id BIGINT UNSIGNED NULL,
  job_key VARCHAR(120) NOT NULL UNIQUE,
  status ENUM('queued','processing','retry_wait','succeeded','failed','manual_review','cancelled') NOT NULL DEFAULT 'queued',
  attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  next_attempt_at DATETIME NULL,
  locked_at DATETIME NULL,
  completed_at DATETIME NULL,
  last_error_code VARCHAR(100) NULL,
  last_error_message VARCHAR(1000) NULL,
  supplier_reference VARCHAR(180) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_acn_fulfillment_queue (status, next_attempt_at, created_at),
  INDEX idx_acn_fulfillment_order (order_id),
  CONSTRAINT fk_acn_fulfillment_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT,
  CONSTRAINT fk_acn_fulfillment_supplier FOREIGN KEY (supplier_id) REFERENCES acn_supplier_profiles(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_fulfillment_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_id BIGINT UNSIGNED NOT NULL,
  attempt_number SMALLINT UNSIGNED NOT NULL,
  request_id VARCHAR(160) NOT NULL UNIQUE,
  response_code VARCHAR(80) NULL,
  outcome ENUM('accepted','succeeded','retryable_error','permanent_error','unknown') NOT NULL DEFAULT 'unknown',
  request_redacted JSON NULL,
  response_redacted JSON NULL,
  error_message VARCHAR(1000) NULL,
  started_at DATETIME NOT NULL,
  finished_at DATETIME NULL,
  UNIQUE KEY uq_acn_job_attempt (job_id, attempt_number),
  CONSTRAINT fk_acn_attempt_job FOREIGN KEY (job_id) REFERENCES acn_fulfillment_jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_webhook_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider VARCHAR(60) NOT NULL,
  provider_event_id VARCHAR(180) NOT NULL,
  event_type VARCHAR(120) NOT NULL,
  signature_valid TINYINT(1) NOT NULL DEFAULT 0,
  processing_status ENUM('received','processed','ignored','failed') NOT NULL DEFAULT 'received',
  payload_redacted JSON NULL,
  received_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME NULL,
  UNIQUE KEY uq_acn_webhook_event (provider, provider_event_id),
  INDEX idx_acn_webhook_status_time (processing_status, received_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS acn_idempotency_records (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  scope_key VARCHAR(100) NOT NULL,
  idempotency_key VARCHAR(160) NOT NULL,
  request_hash CHAR(64) NOT NULL,
  resource_type VARCHAR(80) NULL,
  resource_id BIGINT UNSIGNED NULL,
  response_code SMALLINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NULL,
  UNIQUE KEY uq_acn_idempotency (scope_key, idempotency_key),
  INDEX idx_acn_idempotency_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed only game identities. Product/package prices are intentionally not copied here:
-- the owner must review the current live catalog and approve the migration/seed process.
INSERT INTO acn_games (game_key, name, slug, sort_order)
VALUES
 ('pubg-mobile','PUBG Mobile','pubg-mobile',10),
 ('free-fire','Free Fire','free-fire',20),
 ('mobile-legends-global','Mobile Legends Global','mobile-legends-global',30)
ON DUPLICATE KEY UPDATE name = VALUES(name), slug = VALUES(slug);
