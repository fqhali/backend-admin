CREATE DATABASE IF NOT EXISTS toko_kopi_padma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_kopi_padma;


-- admins
CREATE TABLE IF NOT EXISTS admins (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- menu
CREATE TABLE IF NOT EXISTS menus (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(200) NOT NULL,
price INT NOT NULL,
category VARCHAR(100) DEFAULT '',
description TEXT,
image VARCHAR(255) DEFAULT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- orders
CREATE TABLE IF NOT EXISTS orders (
id INT AUTO_INCREMENT PRIMARY KEY,
queue_no VARCHAR(50) NOT NULL,
type ENUM('takeaway','dine-in') NOT NULL DEFAULT 'dine-in',
total_price INT NOT NULL DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- order_items
CREATE TABLE IF NOT EXISTS order_items (
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT NOT NULL,
menu_id INT NOT NULL,
quantity INT NOT NULL DEFAULT 1,
price INT NOT NULL,
FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
FOREIGN KEY (menu_id) REFERENCES menus(id)
) ENGINE=InnoDB;


-- Sampel admin: buat password via PHP (lihat README) atau gunakan perintah berikut
INSERT INTO admins (name, email, password) VALUES ('Administrator', 'admin@padma.local', '$2y$10$ReplaceWithHash');