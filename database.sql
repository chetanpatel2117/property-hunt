-- EstateHome Database
-- Created for user authentication and property management

-- Create Database
CREATE DATABASE IF NOT EXISTS `property hunt`;
USE `property hunt`;

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Sample Data
INSERT INTO `users` (`name`, `email`, `password`, `phone`) VALUES
    ('chetan patel', 'chetanpatel1705@gmail.com', '12345678', '9879525831');