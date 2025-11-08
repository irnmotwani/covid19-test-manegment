-- COVID-19 Test Management System Database Setup

CREATE DATABASE IF NOT EXISTS covid_test_management;
USE covid_test_management;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hospitals table
CREATE TABLE hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Test requests table
CREATE TABLE test_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    test_id VARCHAR(20) UNIQUE NOT NULL,
    test_type ENUM('RT-PCR', 'Rapid Antigen', 'Antibody') NOT NULL,
    symptoms TEXT,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    status ENUM('Pending', 'Approved', 'Sample Collected', 'Testing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    hospital_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE SET NULL
);

-- Test results table
CREATE TABLE test_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_request_id INT NOT NULL,
    result ENUM('Positive', 'Negative', 'Inconclusive') NOT NULL,
    tested_date DATE NOT NULL,
    report_file VARCHAR(255),
    lab_technician VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (test_request_id) REFERENCES test_requests(id) ON DELETE CASCADE
);

-- Insert default admin
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@covidtest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Insert sample hospitals
INSERT INTO hospitals (name, address, phone, email, city, state, pincode) VALUES 
('City General Hospital', '123 Main Street, Downtown', '+1234567890', 'info@citygeneral.com', 'Mumbai', 'Maharashtra', '400001'),
('Metro Medical Center', '456 Health Avenue, Central District', '+1234567891', 'contact@metromedical.com', 'Mumbai', 'Maharashtra', '400002'),
('Community Health Clinic', '789 Wellness Road, Suburb Area', '+1234567892', 'help@communityclinic.com', 'Mumbai', 'Maharashtra', '400003'),
('Advanced Diagnostics Lab', '321 Science Park, Tech Hub', '+1234567893', 'lab@advanceddiag.com', 'Mumbai', 'Maharashtra', '400004'),
('Emergency Care Hospital', '654 Emergency Lane, Medical District', '+1234567894', 'emergency@carehosp.com', 'Mumbai', 'Maharashtra', '400005');