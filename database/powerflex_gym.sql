/* Database: powerflex_gym */
CREATE DATABASE IF NOT EXISTS `powerflex_gym`;
USE `powerflex_gym`;
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `membership_plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `plan_name` VARCHAR(100) NOT NULL,
  `duration_months` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `trainers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20),
  `specialization` VARCHAR(100),
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `members` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20),
  `gender` ENUM('Male', 'Female', 'Other'),
  `dob` DATE,
  `plan_id` INT,
  `join_date` DATE NOT NULL,
  `end_date` DATE,
  `password` VARCHAR(255) NOT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`plan_id`) REFERENCES `membership_plans`(`id`) ON DELETE SET NULL
);

CREATE TABLE `trainer_member_assignments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `trainer_id` INT NOT NULL,
  `member_id` INT NOT NULL UNIQUE,
  `assigned_date` DATE NOT NULL,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
);

CREATE TABLE `workout_plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `member_id` INT NOT NULL,
  `trainer_id` INT,
  `plan_name` VARCHAR(100),
  `workout_details` TEXT NOT NULL,
  `created_by` ENUM('Trainer', 'Member') NOT NULL DEFAULT 'Trainer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL
);

CREATE TABLE `diet_plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `member_id` INT NOT NULL,
  `trainer_id` INT,
  `plan_name` VARCHAR(100),
  `diet_details` TEXT NOT NULL,
  `created_by` ENUM('Trainer', 'Member') NOT NULL DEFAULT 'Trainer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL
);

CREATE TABLE `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `member_id` INT NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `payment_method` ENUM('Cash', 'Card', 'UPI', 'Bank Transfer') NOT NULL,
  `status` ENUM('Completed', 'Pending', 'Failed') DEFAULT 'Completed',
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
);

/* Insert default admin */
INSERT INTO `admins` (`username`, `email`, `password`) VALUES ('admin', 'admin@powerflex.com', MD5('admin123'));
