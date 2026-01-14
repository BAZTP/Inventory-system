CREATE DATABASE IF NOT EXISTS inventory_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_system;

-- ===== Categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  description VARCHAR(200) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== Products
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(60) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  category_id INT NULL,
  unit VARCHAR(30) NOT NULL DEFAULT 'unit',
  cost_cents INT NOT NULL DEFAULT 0,
  price_cents INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  min_stock INT NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  INDEX idx_products_cat (category_id),
  INDEX idx_products_name (name),
  CONSTRAINT fk_prod_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ===== Stock movements (Kardex)
CREATE TABLE IF NOT EXISTS stock_moves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  move_type ENUM('in','out','adjust') NOT NULL,
  qty INT NOT NULL,
  reason VARCHAR(120) NULL,
  note VARCHAR(200) NULL,
  created_by VARCHAR(120) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_moves_product_date (product_id, created_at),
  CONSTRAINT fk_moves_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed categories
INSERT IGNORE INTO categories(name, description) VALUES
('Bebidas', 'Productos líquidos y bebidas'),
('Snacks', 'Snacks y alimentos'),
('Limpieza', 'Aseo y limpieza');

-- Seed products
INSERT IGNORE INTO products(sku, name, category_id, unit, cost_cents, price_cents, stock, min_stock, status)
VALUES
('SKU-0001','Agua 500ml', (SELECT id FROM categories WHERE name='Bebidas' LIMIT 1), 'bottle', 25, 50, 40, 10, 'active'),
('SKU-0002','Barra de cereal', (SELECT id FROM categories WHERE name='Snacks' LIMIT 1), 'unit', 30, 70, 25, 8, 'active');
