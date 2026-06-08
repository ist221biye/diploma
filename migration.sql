-- ============================================================
-- AutoParts — Database Migration
-- Run this script in phpMyAdmin or MySQL CLI once.
-- ============================================================

-- 1. Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Add category_id and stock to products




-- 3. Add status to orders
ALTER TABLE orders
    ADD COLUMN IF NOT EXISTS status ENUM('new','processing','shipped','delivered','cancelled')
    NOT NULL DEFAULT 'new';

-- 4. Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL DEFAULT '',
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Seed some default categories
INSERT IGNORE INTO categories (name) VALUES
    ('Двигун'),
    ('Гальма та гальмівні колодки'),
    ('Підвіска'),
    ('Електрика'),
    ('Кузовні деталі'),
    ('Фільтри'),
    ('Трансмісія'),
    ('Мастила та рідини');
