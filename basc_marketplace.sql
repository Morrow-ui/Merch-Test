-- ============================================================
--  BASCMerch — Database Setup
--  Database: basc_marketplace
--  Run this in phpMyAdmin before launching the site
-- ============================================================

CREATE DATABASE IF NOT EXISTS basc_marketplace
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE basc_marketplace;

-- ── USERS (Student Accounts) ──────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  VARCHAR(50)  NOT NULL UNIQUE,
    fname       VARCHAR(100) NOT NULL,
    lname       VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    course      VARCHAR(150),
    year        VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── ORDERS ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_num   VARCHAR(20)  NOT NULL UNIQUE,
    student_id  VARCHAR(50)  NOT NULL,
    fname       VARCHAR(100) NOT NULL,
    lname       VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    course      VARCHAR(150),
    year        VARCHAR(20),
    payment     VARCHAR(50)  DEFAULT 'student_council',
    pickup      VARCHAR(200),
    notes       TEXT,
    total       INT          NOT NULL DEFAULT 0,
    status      ENUM('pending','preparing','ready','claimed') DEFAULT 'pending',
    order_date  VARCHAR(50),
    received_at DATETIME     DEFAULT CURRENT_TIMESTAMP
);

-- ── ORDER ITEMS ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_num    VARCHAR(20)  NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    emoji        VARCHAR(10),
    size         VARCHAR(20),
    qty          INT          NOT NULL DEFAULT 1,
    price        INT          NOT NULL DEFAULT 0,
    category     VARCHAR(100),
    FOREIGN KEY (order_num) REFERENCES orders(order_num) ON DELETE CASCADE
);

-- ── ADMINS ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin | Username: admin | Password: basc@admin2025
INSERT IGNORE INTO admins (username, password)
VALUES ('admin', 'basc@admin2025');

-- Sample student | Email: student@basc.edu.ph | Password: password123
INSERT IGNORE INTO users (student_id, fname, lname, email, course, year, password)
VALUES ('2025-00001', 'Student', 'BASC', 'student@basc.edu.ph', 'Institute of Computer Studies', '1st Year', 'password123');
