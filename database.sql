-- ESTI College Grading Management System Database
-- Run this SQL to set up the database

CREATE DATABASE IF NOT EXISTS esti_grading;
USE esti_grading;

-- Departments Table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dept_code VARCHAR(20) NOT NULL UNIQUE,
    dept_name VARCHAR(150) NOT NULL,
    chairperson VARCHAR(100),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Faculty Table
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(20),
    position VARCHAR(80),
    email VARCHAR(100),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department) REFERENCES departments(dept_code) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Subjects Table
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    subject_desc VARCHAR(150) NOT NULL,
    units INT DEFAULT 3,
    type ENUM('Major','GE','PE','Minor') DEFAULT 'Major',
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Classes Table
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(20) NOT NULL,
    section VARCHAR(10) NOT NULL,
    course VARCHAR(20),
    year_level VARCHAR(20),
    adviser VARCHAR(100),
    student_count INT DEFAULT 0,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_number VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    course VARCHAR(20),
    year_level VARCHAR(20),
    email VARCHAR(100),
    contact VARCHAR(20),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) DEFAULT 'Administrator',
    role VARCHAR(30) DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT IGNORE INTO admin_users (username, password, full_name, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'Admin');

-- Sample Department Data
INSERT IGNORE INTO departments (dept_code, dept_name, chairperson, status) VALUES
('BSIT', 'Bachelor of Science in Information Technology', 'Prof. Alvin Santos', 'Active'),
('BSA', 'Bachelor of Science in Accountancy', 'Prof. Rochelle Tan', 'Active'),
('BEED', 'Bachelor of Elementary Education', 'Prof. Liza Hernandez', 'Active'),
('BSHM', 'Bachelor of Science in Hospitality Management', 'Prof. Mark Dionisio', 'Active'),
('BSCRIM', 'Bachelor of Science in Criminology', 'Prof. Michael Ramos', 'Active'),
('BSBA', 'Bachelor of Science in Business Administration', 'Prof. Carlo Reyes', 'Active');

-- Sample Faculty Data
INSERT IGNORE INTO faculty (faculty_id, name, department, position, status) VALUES
('F0001', 'John Michael Cruz', 'BSIT', 'Instructor', 'Active'),
('F0002', 'Mary Ann Dela Torre', 'BSIT', 'Instructor', 'Active'),
('F0003', 'Alvin Santos', 'BSIT', 'Assistant Professor', 'Active'),
('F0004', 'Rochelle Tan', 'BSA', 'Assistant Professor', 'Active'),
('F0005', 'Liza Hernandez', 'BEED', 'Assistant Professor', 'Active'),
('F0006', 'Carlo Reyes', 'BSA', 'Instructor', 'Active'),
('F0007', 'Grace Padilla', 'BEED', 'Instructor', 'Active');

-- Sample Subjects
INSERT IGNORE INTO subjects (subject_code, subject_desc, units, type, status) VALUES
('IT201', 'Data Structures and Algorithms', 3, 'Major', 'Active'),
('IT202', 'Database Management Systems', 3, 'Major', 'Active'),
('IT203', 'Web Systems and Technologies', 3, 'Major', 'Active'),
('IT204', 'Information Assurance and Security', 3, 'Major', 'Active'),
('GE202', 'Purposive Communication', 3, 'GE', 'Active'),
('PE204', 'Physical Fitness and Health', 2, 'PE', 'Active'),
('MATH201', 'Discrete Mathematics', 3, 'Major', 'Active'),
('IT205', 'Object-Oriented Programming', 3, 'Major', 'Active');

-- Sample Classes
INSERT IGNORE INTO classes (class_name, section, course, year_level, adviser, student_count) VALUES
('BSIT', '2A', 'BSIT', '2nd Year', 'Prof. John M. Cruz', 40),
('BSIT', '2B', 'BSIT', '2nd Year', 'Prof. Mary Ann Dela Torre', 39),
('BSA', '1A', 'BSA', '1st Year', 'Prof. Carlo Reyes', 42),
('BEED', '3A', 'BEED', '3rd Year', 'Prof. Liza Hernandez', 38),
('BSIT', '3A', 'BSIT', '3rd Year', 'Prof. Alvin Santos', 41),
('BSA', '2A', 'BSA', '2nd Year', 'Prof. Rochelle Tan', 37),
('BEED', '1A', 'BEED', '1st Year', 'Prof. Grace Padilla', 36);

-- Sample Students
INSERT IGNORE INTO students (id_number, name, course, year_level, status) VALUES
('20241001', 'Dela Cruz, Juan', 'BSIT', '2nd Year', 'Active'),
('20241002', 'Reyes, Maria', 'BSA', '1st Year', 'Active'),
('20241003', 'Santos, Ana', 'BEED', '3rd Year', 'Active'),
('20241004', 'Garcia, Paolo', 'BSIT', '2nd Year', 'Inactive'),
('20241005', 'Lopez, Kyle', 'BSA', '1st Year', 'Active'),
('20241006', 'Cruz, Danielle', 'BSIT', '2nd Year', 'Active'),
('20241007', 'Villanueva, James', 'BSA', '3rd Year', 'Active'),
('20241008', 'Torres, Andrea', 'BEED', '1st Year', 'Active');
