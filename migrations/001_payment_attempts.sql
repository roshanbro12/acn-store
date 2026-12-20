-- Run once. Also add to `orders` if missing (adjust names to your schema):
--   ALTER TABLE orders ADD COLUMN payment_status VARCHAR(16) NOT NULL DEFAULT 'unpaid',
--                      ADD COLUMN paid_at DATETIME NULL,
--                      ADD COLUMN payment_txn VARCHAR(64) NULL;
CREATE TABLE IF NOT EXISTS payment_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  prn VARCHAR(25) NOT NULL,
  amount INT UNSIGNED NOT NULL,
  status ENUM('initiated','paid','failed','expired') NOT NULL DEFAULT 'initiated',
  txn_id VARCHAR(64) NULL,
  note VARCHAR(250) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NULL,
  UNIQUE KEY uq_prn (prn),
  KEY idx_order (order_id),
  KEY idx_status_created (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
