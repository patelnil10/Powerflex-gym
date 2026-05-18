CREATE DATABASE powerflex_gym;
USE powerflex_gym;

CREATE TABLE admin (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 password VARCHAR(255)
);
INSERT INTO admin VALUES (1,'admin',MD5('admin123'));

CREATE TABLE members (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100),
 phone VARCHAR(20),
 gender ENUM('Male','Female','Other'),
 dob DATE,
 password VARCHAR(255)
);

CREATE TABLE trainers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100),
 phone VARCHAR(20),
 password VARCHAR(255)
);

CREATE TABLE workout_plans (
 id INT AUTO_INCREMENT PRIMARY KEY,
 member_id INT,
 workout TEXT
);

CREATE TABLE diet_plans (
 id INT AUTO_INCREMENT PRIMARY KEY,
 member_id INT,
 diet TEXT
);