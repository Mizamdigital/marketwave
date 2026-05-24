\/* step one: create database and tables*/

CREATE DATABASE IF NOT EXISTS marketwave_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE marketwave_db;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS app_settings;
DROP TABLE IF EXISTS users;

-- USERS
CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(120) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
phone VARCHAR(15),
password VARCHAR(255) NOT NULL,
role ENUM('customer', 'vendor', 'admin') NOT NULL DEFAULT 'customer',
status ENUM('pending', 'active', 'rejected') NOT NULL DEFAULT 'active',
address TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PRODUCTS
CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
vendor_id INT NOT NULL,
name VARCHAR(120) NOT NULL,
description TEXT NOT NULL,
price DECIMAL(12,2) NOT NULL,
stock INT NOT NULL DEFAULT 0,
image_path VARCHAR(255) NOT NULL,
status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_products_vendor
FOREIGN KEY(vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- CART
CREATE TABLE cart_items(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
product_id INT NOT NULL,
quantity INT NOT NULL DEFAULT 1,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
UNIQUE KEY unique_cart_product (user_id, product_id),

CONSTRAINT fk_cart_user
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,

CONSTRAINT fk_cart_product
FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ORDERS
CREATE TABLE orders(
id INT AUTO_INCREMENT PRIMARY KEY,
customer_id INT NOT NULL,
reference VARCHAR(80) NOT NULL UNIQUE,
total_amount DECIMAL(12,2) NOT NULL,
payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
paid_at DATETIME NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT fk_order_customer
FOREIGN KEY(customer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ORDER ITEMS
CREATE TABLE order_items(
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT NOT NULL,
product_id INT NOT NULL,
vendor_id INT NOT NULL,
quantity INT NOT NULL,
price DECIMAL(12,2) NOT NULL,

CONSTRAINT fk_order_items_order
FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,

CONSTRAINT fk_order_items_product
FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,

CONSTRAINT fk_order_items_vendor
FOREIGN KEY(vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SETTINGS
CREATE TABLE app_settings(
id INT AUTO_INCREMENT PRIMARY KEY,
setting_key VARCHAR(50) NOT NULL UNIQUE,
setting_value TEXT NOT NULL
);

INSERT INTO app_settings (setting_key, setting_value)
VALUES ('developer_access_enable', '0');

-- ADMIN USER
INSERT INTO users(name, email, password, role, status, address)
VALUES ('Admin Platform', 'admin@marketwave.com', 'hashed_password_here', 'admin', 'active', 'Marketwave office');