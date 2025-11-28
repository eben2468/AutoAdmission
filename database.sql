-- Create database
CREATE DATABASE IF NOT EXISTS autoadmission_db;
USE autoadmission_db;

-- Create admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(32) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    program VARCHAR(100) NOT NULL,
    admission_year VARCHAR(10) NOT NULL,
    level VARCHAR(50) NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (username: admin, password: 12345)
INSERT INTO admins (username, password) VALUES ('admin', MD5('12345'));

-- Insert sample students
INSERT INTO students (fullname, email, program, admission_year, level) VALUES
('John Doe', 'john.doe@example.com', 'Computer Science', '2024', 'Level 100'),
('Jane Smith', 'jane.smith@example.com', 'Business Administration', '2024', 'Level 100'),
('Michael Johnson', 'michael.j@example.com', 'Engineering', '2024', 'Level 200'),
('Sarah Williams', 'sarah.w@example.com', 'Medicine', '2023', 'Level 300');
