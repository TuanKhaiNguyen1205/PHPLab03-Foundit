
CREATE DATABASE IF NOT EXISTS foundit
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE foundit;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    avatar VARCHAR(100) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(30) NOT NULL,
    location VARCHAR(100) NOT NULL,
    found_date DATE NOT NULL,
    status ENUM('open', 'returned') NOT NULL DEFAULT 'open',
    photo VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id),

    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_found_date (found_date)
) ENGINE=InnoDB;

-- Default administrator account
INSERT INTO users (
    username,
    email,
    full_name,
    password_hash,
    role
) VALUES (
    'admin',
    'admin@example.com',
    'Administrator',
    '$2y$10$kFccKBumJE.nwi6uUL3QvuVSowhFVKHYvNH.PcWFxyQxkjebbLUoC',
    'admin'
);