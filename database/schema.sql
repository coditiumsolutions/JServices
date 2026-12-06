-- J Services local database schema
-- Run against MariaDB/MySQL (XAMPP): mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS jservices
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jservices;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(40) NOT NULL DEFAULT 'admin',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default password: admin123 (change after first login)
INSERT INTO users (name, email, password, role, is_active)
VALUES (
  'POS Admin',
  'admin@pos.com',
  '$2y$10$9MJStxA/jETX1PA2HzjMAepdrnfp6uzy6PxzIEmbcxVlwaIZ7fwgG',
  'admin',
  1
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password = VALUES(password),
  role = VALUES(role),
  is_active = VALUES(is_active);
