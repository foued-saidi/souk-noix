-- Souk Noix : schéma de la base de données (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS souk_noix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE souk_noix;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(20)  NOT NULL DEFAULT '',
  address       VARCHAR(255) NOT NULL DEFAULT '',
  role          ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(10) NOT NULL UNIQUE,
  name        VARCHAR(80) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE products (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  reference     VARCHAR(20)  NOT NULL UNIQUE,
  designation   VARCHAR(150) NOT NULL,
  description   TEXT,
  category_id   INT NOT NULL,
  price         DECIMAL(10,3) NOT NULL,
  stock         INT NOT NULL DEFAULT 0,
  format        VARCHAR(30) NOT NULL DEFAULT '',
  photo         VARCHAR(255) NULL,
  is_available  TINYINT(1) NOT NULL DEFAULT 1,
  is_promo      TINYINT(1) NOT NULL DEFAULT 0,
  promo_percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  CONSTRAINT chk_price CHECK (price > 0),
  CONSTRAINT chk_stock CHECK (stock >= 0),
  INDEX idx_products_category (category_id),
  INDEX idx_products_promo (is_promo)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  total         DECIMAL(10,3) NOT NULL,
  status        ENUM('en_attente','validee','livree','annulee') NOT NULL DEFAULT 'en_attente',
  delivery_date DATE NULL,
  address       VARCHAR(255) NOT NULL,
  phone         VARCHAR(20)  NOT NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX idx_orders_status (status)
) ENGINE=InnoDB;

-- designation et prix sont copiés : l'historique reste correct si le produit change ou disparaît
CREATE TABLE order_items (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  order_id    INT NOT NULL,
  product_id  INT NULL,
  designation VARCHAR(150) NOT NULL,
  unit_price  DECIMAL(10,3) NOT NULL,
  quantity    INT NOT NULL,
  CONSTRAINT fk_item_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
  CONSTRAINT chk_qty CHECK (quantity > 0)
) ENGINE=InnoDB;
