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
('PUBG Mobile UC','Player ID top-up packages. Manage package variants and prices in admin.',170,1),
('Free Fire Diamonds','Free Fire diamond top-up packages.',120,2),
('Mobile Legends Global','Global diamonds and passes.',150,3),
('PUBG Prime Plus','Digital subscription packages.',1550,4)
ON DUPLICATE KEY UPDATE name=VALUES(name);
