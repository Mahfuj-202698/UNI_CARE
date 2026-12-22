-- UniCare database (Complaint Officer + Admin part)
-- Import in phpMyAdmin: Import tab -> choose this file -> Go
CREATE DATABASE IF NOT EXISTS unicare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unicare_db;

-- System Administrator: created by initial system setup only (no public registration)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           -- password_hash()
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Complaint Officer: created/assigned by the Admin only (no public registration)
CREATE TABLE IF NOT EXISTS officers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           -- password_hash()
    created_by INT NULL,                      -- admins.id
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Complaints (students/faculty INSERT rows; the officer manages them)
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    category VARCHAR(30) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    details TEXT NOT NULL,
    status ENUM('New','In Progress','Resolved') NOT NULL DEFAULT 'New',
    response TEXT NULL,                       -- officer's reply
    handled_by INT NULL,                      -- officers.id
    responded_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo accounts:  admin@aiub.edu / Admin@123      officer@aiub.edu / Officer@123
INSERT INTO admins (full_name, email, password) VALUES
('System Administrator', 'admin@aiub.edu', '$2y$10$42GOnroCk0x82uX9Ge1X2uOmmpS7Q9R0H6r7v5vP8NOaVA6ezxCs.');

INSERT INTO officers (full_name, email, password, created_by) VALUES
('Demo Officer', 'officer@aiub.edu', '$2y$10$SPtQqKRMwalbLiSp8N.gr.tZq/iryIFyYoUzAoIbXlyKUTsx1a3gy', 1);

INSERT INTO complaints (student_id, category, subject, details, status) VALUES
('23-12345-1', 'Academic', 'Exam Schedule Issue', 'Two of my final exams are scheduled at the same time. Please check the routine.', 'New'),
('24-23456-2', 'Infrastructure', 'Classroom AC Problem', 'The AC in room 5B has not been working for a week.', 'New'),
('22-34567-3', 'IT Support', 'Wi-Fi Connection Issue', 'Wi-Fi is very slow in the library building.', 'In Progress'),
('23-45678-1', 'Administrative', 'ID Card Issue', 'My student ID card was printed with a wrong name.', 'Resolved');
