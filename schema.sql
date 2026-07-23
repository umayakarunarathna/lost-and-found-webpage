CREATE DATABASE IF NOT EXISTS `lost_and_found_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lost_and_found_db`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Lost Items Table
CREATE TABLE IF NOT EXISTS `lost_items` (
  `item_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `item_name` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `location_lost` VARCHAR(200) NOT NULL,
  `date_lost` DATE NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active', 'returned') DEFAULT 'active',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Found Items Table
CREATE TABLE IF NOT EXISTS `found_items` (
  `found_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `item_name` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `location_found` VARCHAR(200) NOT NULL,
  `date_found` DATE NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active', 'claimed') DEFAULT 'active',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Admin Table
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(80) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `last_login` DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin Account
INSERT INTO `admin` (`username`, `password_hash`, `email`) 
VALUES ('admin', '$2y$10$w85l3Xh3YjL0pEJuNl49E.a1Rz6IeO7dY4h3C3W1H2S.4JgU6mK6a', 'admin@lostandfound.com')
ON DUPLICATE KEY UPDATE `admin_id`=`admin_id`;