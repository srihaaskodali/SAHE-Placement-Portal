-- Placement Portal Database Schema
-- Syllabus Compliant: MySQL

CREATE DATABASE IF NOT EXISTS placement_portal;
USE placement_portal;

-- USERS Table: Stores common login information for both Students and HR
CREATE TABLE IF NOT EXISTS USERS (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    userType ENUM('student', 'hr') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- STUDENTS Table: Stores student-specific academic details
CREATE TABLE IF NOT EXISTS STUDENTS (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    CGPA DECIMAL(3, 2) NOT NULL,
    backlogs INT DEFAULT 0,
    skills TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES USERS(user_id) ON DELETE CASCADE
);

-- COMPANY Table: Stores company information
CREATE TABLE IF NOT EXISTS COMPANY (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(150) NOT NULL,
    company_mail VARCHAR(100) NOT NULL,
    company_address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- HRS Table: Links HR users to their respective companies
CREATE TABLE IF NOT EXISTS HRS (
    hr_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    company_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES USERS(user_id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES COMPANY(company_id) ON DELETE CASCADE
);

-- JOBS Table: Stores job postings created by HR
CREATE TABLE IF NOT EXISTS JOBS (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    job_description TEXT NOT NULL,
    salary_information VARCHAR(100),
    CGPA_requirement DECIMAL(3, 2) NOT NULL,
    backlog_requirement INT DEFAULT 0,
    posting_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    closing_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES COMPANY(company_id) ON DELETE CASCADE
);

-- RESUME Table: Stores student resumes (stored as BLOB for simplicity in academic projects)
CREATE TABLE IF NOT EXISTS RESUME (
    resume_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    document LONGBLOB NOT NULL,
    document_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES USERS(user_id) ON DELETE CASCADE
);

-- APPLICATIONS Table: Tracks job applications by students
CREATE TABLE IF NOT EXISTS APPLICATIONS (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    job_id INT NOT NULL,
    resume_id INT NOT NULL,
    submission_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (student_id) REFERENCES STUDENTS(student_id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES JOBS(job_id) ON DELETE CASCADE,
    FOREIGN KEY (resume_id) REFERENCES RESUME(resume_id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (student_id, job_id)
);

-- Create indexes for better query performance
CREATE INDEX idx_user_email ON USERS(email);
CREATE INDEX idx_student_user ON STUDENTS(user_id);
CREATE INDEX idx_hr_company ON HRS(company_id);
CREATE INDEX idx_jobs_company ON JOBS(company_id);
CREATE INDEX idx_jobs_closing ON JOBS(closing_date);
CREATE INDEX idx_resume_user ON RESUME(user_id);
CREATE INDEX idx_applications_student ON APPLICATIONS(student_id);
CREATE INDEX idx_applications_job ON APPLICATIONS(job_id);
