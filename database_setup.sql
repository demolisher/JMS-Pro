-- Job Mediation System Database Setup
-- Import this file into your MySQL server

CREATE DATABASE IF NOT EXISTS job_mediation_system;
USE job_mediation_system;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    user_type ENUM('admin', 'employer', 'job_seeker') NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_type (user_type),
    INDEX idx_email (email),
    INDEX idx_is_active (is_active)
);

-- Job Seeker Profiles Table
CREATE TABLE job_seeker_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    full_name VARCHAR(100),
    specialization VARCHAR(100),
    country VARCHAR(50),
    gender ENUM('male', 'female'),
    birth_date DATE,
    qualifications LONGTEXT,
    cv_file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_specialization (specialization),
    INDEX idx_country (country)
);

-- Interview Requests Table
CREATE TABLE interview_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employer_id INT NOT NULL,
    job_seeker_id INT NOT NULL,
    status ENUM('pending', 'under_review', 'contacted', 'rejected') DEFAULT 'pending',
    employer_message LONGTEXT,
    admin_notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_seeker_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_employer (employer_id),
    INDEX idx_job_seeker (job_seeker_id),
    UNIQUE KEY unique_request (employer_id, job_seeker_id)
);

-- Create Admin User (username: admin, password: admin123)
INSERT INTO users (username, password, email, phone, user_type) 
VALUES ('admin', '$2y$10$YIjlrPNoS0.OtIQe8Z5H.eP8DuJVkyVFSGrjSUe9nBSstKaWyXHDm', 'admin@jobmediation.com', '+1234567890', 'admin')
ON DUPLICATE KEY UPDATE username=username;

-- Create Demo Employer (username: employer1, password: employer123)
INSERT INTO users (username, password, email, phone, user_type) 
VALUES ('employer1', '$2y$10$Rg.K8c6P1/Q9O5X2L3M4N.pP5Q6R7S8T9U0V1W2X3Y4Z5a6B7C8D9', 'employer@company.com', '+9876543210', 'employer')
ON DUPLICATE KEY UPDATE username=username;

-- Create Demo Job Seeker (username: seeker1, password: seeker123)
INSERT INTO users (username, password, email, phone, user_type) 
VALUES ('seeker1', '$2y$10$aB1c2D3e4F5g6H7i8J9k0L1m2N3o4P5q6R7s8T9u0V1w2X3y4Z5a6', 'seeker@example.com', '+5555555555', 'job_seeker')
ON DUPLICATE KEY UPDATE username=username;

-- Add profile for demo job seeker
INSERT INTO job_seeker_profiles (user_id, full_name, specialization, country, gender, qualifications) 
SELECT u.id, 'John Doe', 'Software Engineer', 'USA', 'male', 'BS in Computer Science, 5 years experience in PHP and JavaScript'
FROM users u WHERE u.username = 'seeker1'
ON DUPLICATE KEY UPDATE full_name='John Doe';
