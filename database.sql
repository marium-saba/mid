-- database.sql — Course Enrollment Management System

-- Create Database
CREATE DATABASE IF NOT EXISTS course_enrollment_db;
USE course_enrollment_db;

-- Table for Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0
);

-- Table for Courses
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    credits INT NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    image VARCHAR(200) DEFAULT 'default.jpg'
);

-- Table for Enrollments
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    date_enrolled DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO users (name, email, password, is_admin)
VALUES ('Admin', 'admin@example.com', 'admin123', 1);

-- Sample Courses
INSERT INTO courses (name, description, credits, fee, image) VALUES
('Web Development', 'Learn HTML, CSS, PHP and MySQL basics.', 3, 4500, 'webdev.jpg'),
('Database Systems', 'Study SQL and relational database design.', 4, 5000, 'dbms.jpg'),
('Software Engineering', 'Principles of software design and development.', 3, 4800, 'se.jpg');
