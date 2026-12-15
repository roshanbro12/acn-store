-- ACN STORE content manager upgrade
-- Run once on an existing installation. Back up your database first.
USE acn_store;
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
('store_tagline','Gaming top-ups and digital subscriptions'),
('whatsapp_number',''),
('support_email',''),
('payment_instructions','Contact ACN STORE support for current payment instructions.'),
('announcement','')
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
