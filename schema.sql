-- ============================================================
-- AutoParts — Full Base Schema
-- Run this ONCE to create all tables from scratch.
-- ============================================================

CREATE DATABASE IF NOT EXISTS internetstore
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE internetstore;

-- Users
CREATE TABLE IF NOT EXISTS User (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    login     VARCHAR(100) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    firstname VARCHAR(100) NOT NULL DEFAULT '',
    lastname  VARCHAR(100) NOT NULL DEFAULT '',
    role      TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    brand       VARCHAR(100) NOT NULL DEFAULT '',
    description TEXT,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    features    TEXT,
    image       VARCHAR(500) NOT NULL DEFAULT '',
    category_id INT DEFAULT NULL,
    stock       INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    product_id  INT NOT NULL,
    user_id     INT NOT NULL,
    quantity    INT NOT NULL DEFAULT 1,
    order_date  DATETIME DEFAULT CURRENT_TIMESTAMP,
    status      ENUM('new','processing','shipped','delivered','cancelled')
                NOT NULL DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    subject    VARCHAR(255) NOT NULL DEFAULT '',
    message    TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default categories seed
INSERT IGNORE INTO categories (name) VALUES
    ('Двигун'), ('Гальма та гальмівні колодки'), ('Підвіска'), ('Електрика'),
    ('Кузовні деталі'), ('Фільтри'), ('Трансмісія'), ('Мастила та рідини');
