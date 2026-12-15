CREATE DATABASE IF NOT EXISTS acn_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE acn_store;
CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('owner','admin','staff') NOT NULL DEFAULT 'admin',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180) NOT NULL,
 description TEXT NULL,
 price DECIMAL(12,2) NOT NULL DEFAULT 0,
 image_path VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_ref VARCHAR(32) NOT NULL UNIQUE,
 product_id INT UNSIGNED NULL,
 product_name VARCHAR(180) NOT NULL,
 unit_price DECIMAL(12,2) NOT NULL,
 player_id VARCHAR(100) NOT NULL,
 zone_id VARCHAR(100) NULL,
 customer_contact VARCHAR(40) NOT NULL,
 status ENUM('pending','paid','processing','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
 supplier_reference VARCHAR(120) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_order_lookup(order_ref,customer_contact),
 INDEX idx_order_status(status),
 CONSTRAINT fk_order_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS banners (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 subtitle VARCHAR(255) NULL,
 image_url VARCHAR(1000) NOT NULL,
 link_url VARCHAR(1000) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_banner_active_sort(is_active,sort_order)
) ENGINE=InnoDB;
INSERT INTO settings(setting_key,setting_value) VALUES
('store_tagline','Gaming top-ups and digital subscriptions in Nepal.'),
('whatsapp_number',''),
('support_email',''),
('payment_instructions','Contact ACN STORE support for current payment instructions.'),
('announcement','');
CREATE TABLE IF NOT EXISTS api_suppliers (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 base_url VARCHAR(500) NOT NULL,
 credential_reference VARCHAR(255) NULL COMMENT 'Reference to secret stored outside database/repository',
 is_active TINYINT(1) NOT NULL DEFAULT 0,
 priority INT NOT NULL DEFAULT 100,
 mode ENUM('test','live') NOT NULL DEFAULT 'test',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 admin_id INT UNSIGNED NULL,
 action VARCHAR(100) NOT NULL,
 details TEXT NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_audit_created(created_at),
 CONSTRAINT fk_audit_admin FOREIGN KEY(admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT INTO products(name,description,price,sort_order) VALUES
('PUBG UC - 60 UC','PUBG Mobile UC top-up',170,1),
('PUBG UC - 120 UC','PUBG Mobile UC top-up',320,2),
('PUBG UC - 180 UC','PUBG Mobile UC top-up',480,3),
('PUBG UC - 240 UC','PUBG Mobile UC top-up',640,4),
('PUBG UC - 325 UC','PUBG Mobile UC top-up',800,5),
('PUBG UC - 385 UC','PUBG Mobile UC top-up',960,6),
('PUBG UC - 500 UC','PUBG Mobile UC top-up',1260,7),
('PUBG UC - 660 UC','PUBG Mobile UC top-up',1580,8),
('PUBG UC - 720 UC','PUBG Mobile UC top-up',1730,9),
('PUBG UC - 985 UC','PUBG Mobile UC top-up',2350,10),
('PUBG UC - 1320 UC','PUBG Mobile UC top-up',3130,11),
('PUBG UC - 1800 UC','PUBG Mobile UC top-up',3880,12),
('PUBG UC - 1920 UC','PUBG Mobile UC top-up',4190,13),
('PUBG UC - 2785 UC','PUBG Mobile UC top-up',6200,14),
('PUBG UC - 3850 UC','PUBG Mobile UC top-up',7900,15),
('PUBG UC - 5650 UC','PUBG Mobile UC top-up',11700,16),
('PUBG UC - 8100 UC','PUBG Mobile UC top-up',15800,17),
('Free Fire - 115 Diamonds','Free Fire diamond top-up',120,30),
('Free Fire - 240 Diamonds','Free Fire diamond top-up',230,31),
('Free Fire - 480 Diamonds','Free Fire diamond top-up',430,32),
('Free Fire - 610 Diamonds','Free Fire diamond top-up',530,33),
('Free Fire - 850 Diamonds','Free Fire diamond top-up',740,34),
('Free Fire - 965 Diamonds','Free Fire diamond top-up',840,35),
('Free Fire - 1090 Diamonds','Free Fire diamond top-up',950,36),
('Free Fire - 1240 Diamonds','Free Fire diamond top-up',1050,37),
('Free Fire - 1850 Diamonds','Free Fire diamond top-up',1540,38),
('Free Fire - 2530 Diamonds','Free Fire diamond top-up',2070,39),
('Free Fire - 3770 Diamonds','Free Fire diamond top-up',3080,40),
('Free Fire - 5060 Diamonds','Free Fire diamond top-up',4100,41),
('Free Fire - 6300 Diamonds','Free Fire diamond top-up',5200,42),
('Free Fire - 7590 Diamonds','Free Fire diamond top-up',6300,43),
('Free Fire - 10120 Diamonds','Free Fire diamond top-up',8200,44),
('Free Fire - 12650 Diamonds','Free Fire diamond top-up',10500,45),
('MLBB Global - 50+5 Diamonds','Mobile Legends Global',150,60),
('MLBB Global - 78+8 Diamonds','Mobile Legends Global',230,61),
('MLBB Global - 150+15 Diamonds','Mobile Legends Global',430,62),
('MLBB Global - 250+25 Diamonds','Mobile Legends Global',730,63),
('MLBB Global - 300+30 Diamonds','Mobile Legends Global',830,64),
('MLBB Global - 500+65 Diamonds','Mobile Legends Global',1370,65),
('MLBB Global - 625+81 Diamonds','Mobile Legends Global',1730,66),
('MLBB Global - 1860+335 Diamonds','Mobile Legends Global',5000,67),
('MLBB Global - 3099+589 Diamonds','Mobile Legends Global',8300,68),
('MLBB Global - 4649+883 Diamonds','Mobile Legends Global',13000,69),
('MLBB Global - 7740+1548 Diamonds','Mobile Legends Global',21500,70),
('MLBB Weekly Diamond Pass','Mobile Legends Global',320,71),
('MLBB Twinkle Pass','Mobile Legends Global',1400,72),
('PUBG Prime Plus - 1 Month','PUBG subscription',1550,80),
('PUBG Prime Plus - 3 Months','PUBG subscription',4600,81),
('PUBG Prime Plus - 6 Months','PUBG subscription',9200,82),
('PUBG Prime Plus - 12 Months','PUBG subscription',18300,83),
('PUBG Growth Pack - Mythic Emblem','PUBG Growth Pack via UID',800,90),
('PUBG Growth Pack - First Purchase','PUBG Growth Pack via UID',170,91),
('PUBG Growth Pack - Firearm Material','PUBG Growth Pack via UID',500,92),
('PUBG Growth Pack - Weekly Mythic Emblem','PUBG Growth Pack via UID',650,93);

-- Payment ledger and post-payment fulfillment queue
CREATE TABLE IF NOT EXISTS payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 payment_ref VARCHAR(64) NOT NULL UNIQUE,
 order_id BIGINT UNSIGNED NOT NULL,
 gateway ENUM('esewa','khalti') NOT NULL,
 amount_npr DECIMAL(12,2) NOT NULL,
 status ENUM('initiated','pending','completed','failed') NOT NULL DEFAULT 'initiated',
 provider_reference VARCHAR(120) NULL,
 verified_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_payment_order(order_id), INDEX idx_payment_provider(gateway,provider_reference),
 CONSTRAINT fk_payment_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS fulfillment_jobs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL UNIQUE,
 status ENUM('queued','processing','completed','failed') NOT NULL DEFAULT 'queued',
 attempts INT UNSIGNED NOT NULL DEFAULT 0,
 last_error VARCHAR(500) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_fulfillment_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
