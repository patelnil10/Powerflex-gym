CREATE DATABASE powerflex_gym;

USE powerflex_gym;

CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100),
    phone VARCHAR(15),
    gender ENUM('Male','Female','Other'),
    dob DATE,
    membership_plan VARCHAR(50),
    join_date DATE
);

CREATE TABLE workout_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    workout_details TEXT,
    FOREIGN KEY (member_id) REFERENCES members (id)
);

CREATE TABLE diet_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    diet_details TEXT,
    FOREIGN KEY (member_id) REFERENCES members (id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    amount DECIMAL(10, 2),
    payment_date DATE,
    status VARCHAR(50),
    FOREIGN KEY (member_id) REFERENCES members (id)
);