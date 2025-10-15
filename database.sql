-- Sanjay Computer Academy Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS sanjay_computer_academy;
USE sanjay_computer_academy;

-- Table: courses
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    total_fee DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: students
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    course_id INT,
    total_fee DECIMAL(10,2) DEFAULT 0,
    paid_fee DECIMAL(10,2) DEFAULT 0,
    balance_fee DECIMAL(10,2) DEFAULT 0,
    admission_date DATE NOT NULL,
    photo VARCHAR(255),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
);

-- Table: teachers
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    subject VARCHAR(100),
    assigned_course_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_course_id) REFERENCES courses(id) ON DELETE SET NULL
);

-- Table: tests
CREATE TABLE tests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    marks_obtained DECIMAL(5,2) NOT NULL,
    total_marks DECIMAL(5,2) NOT NULL,
    month VARCHAR(20) NOT NULL,
    remarks TEXT,
    test_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Table: fee_transactions
CREATE TABLE fee_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    date DATE NOT NULL,
    receipt_no VARCHAR(50) UNIQUE NOT NULL,
    mode ENUM('Cash', 'Online', 'Bank Transfer') NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Table: notices
CREATE TABLE notices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: admins (for admin users)
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admins (name, email, password) VALUES
('Administrator', 'admin@sca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi');

-- Insert sample courses
INSERT INTO courses (course_name, duration, total_fee) VALUES
('Basic Computer Course', '3 Months', 5000.00),
('Tally with GST', '2 Months', 3000.00),
('Advanced Excel', '1 Month', 2000.00),
('Web Development', '4 Months', 8000.00),
('Programming Fundamentals', '3 Months', 6000.00);

-- Insert sample teacher (password: teacher123)
INSERT INTO teachers (name, email, password, subject, assigned_course_id) VALUES
('Rajesh Kumar', 'teacher@sca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'Computer Basics', 1);

-- Insert sample student (password: student123)
INSERT INTO students (name, email, password, course_id, total_fee, paid_fee, balance_fee, admission_date, phone, address) VALUES
('Priya Sharma', 'student@sca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 1, 5000.00, 2000.00, 3000.00, '2025-01-15', '9876543210', 'Near Govt Hospital, Main Road, Korar, Kanker, Chhattisgarh');

-- Insert sample test results
INSERT INTO tests (student_id, subject, marks_obtained, total_marks, month, test_date, remarks) VALUES
(1, 'Computer Basics', 85.00, 100.00, 'January', '2025-01-25', 'Good performance'),
(1, 'MS Office', 78.00, 100.00, 'February', '2025-02-25', 'Needs improvement in Excel');

-- Insert sample fee transaction
INSERT INTO fee_transactions (student_id, amount, date, receipt_no, mode, remarks) VALUES
(1, 2000.00, '2025-01-15', 'SCA-2025-001', 'Cash', 'Admission fee payment');

-- Insert sample notices
INSERT INTO notices (title, description, date) VALUES
('Welcome to New Session', 'Welcome to all students for the new academic session 2025. Classes will start from January 15, 2025.', '2025-01-10'),
('Fee Payment Reminder', 'Students are requested to pay their fees on time to avoid late fees. Contact office for any queries.', '2025-01-20'),
('Holiday Notice', 'Institute will remain closed on January 26, 2025 on account of Republic Day.', '2025-01-25');

-- Create indexes for better performance
CREATE INDEX idx_students_course_id ON students(course_id);
CREATE INDEX idx_teachers_assigned_course_id ON teachers(assigned_course_id);
CREATE INDEX idx_tests_student_id ON tests(student_id);
CREATE INDEX idx_tests_month ON tests(month);
CREATE INDEX idx_fee_transactions_student_id ON fee_transactions(student_id);
CREATE INDEX idx_fee_transactions_receipt_no ON fee_transactions(receipt_no);

-- Update student balance fee (trigger alternative)
UPDATE students SET balance_fee = total_fee - paid_fee WHERE id = 1;
