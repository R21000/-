CREATE DATABASE IF NOT EXISTS smart_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_store;


-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) NOT NULL UNIQUE,
email VARCHAR(150) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- جدول المنتجات (نضع بعض الايفون كمثال)
CREATE TABLE IF NOT EXISTS products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(200) NOT NULL,
description TEXT,
price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
image VARCHAR(255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- جدول لحفظ اختيارات المستخدم (سجل بسيط للـcart)
CREATE TABLE IF NOT EXISTS carts (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
product_id INT NOT NULL,
qty INT NOT NULL DEFAULT 1,
added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ادخال منتجات تجريبية (ايفون مثال)
INSERT INTO products (name, description, price, image) VALUES
('iPhone 15 Pro', 'iPhone 15 Pro 256GB', 1199.00, 'iphone15pro.jpg'),
('iPhone 15', 'iPhone 15 128GB', 899.00, 'iphone15.jpg'),
('iPhone 14', 'iPhone 14 128GB', 699.00, 'iphone14.jpg');