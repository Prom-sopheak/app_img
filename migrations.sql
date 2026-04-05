-- MySQL migrations for my-vue-store
-- Run this in your database (e.g., via phpMyAdmin or mysql CLI)

CREATE DATABASE IF NOT EXISTS my_vue_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_vue_store;

-- users table (admins and customers)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(191) NOT NULL,
  email VARCHAR(191) UNIQUE,
  password VARCHAR(255),
  phone VARCHAR(50),
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100),
  categoryName VARCHAR(191),
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  customer_name VARCHAR(191),
  phone VARCHAR(50),
  address VARCHAR(255),
  total DECIMAL(12,2) DEFAULT 0,
  date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- order_items table
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT,
  name VARCHAR(255),
  price DECIMAL(10,2),
  quantity INT DEFAULT 1,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed an admin user (password: admin123) — change in production
INSERT INTO users (name, email, password, phone, role, image)
VALUES ('Admin User', 'admin@example.com', '$2y$10$DUMMY_HASH_REPLACE', '+0000000000', 'admin', NULL)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Example products
INSERT INTO products (id, name, category, categoryName, price, image) VALUES
(1, 'អាវយឺតដៃខ្លី បុរស', 'clothes', 'សម្លៀកបំពាក់', 15.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'),
(2, 'ខោខូវប៊យ ពណ៌ខៀវ', 'clothes', 'សម្លៀកបំពាក់', 25.50, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500')
ON DUPLICATE KEY UPDATE name = VALUES(name);
