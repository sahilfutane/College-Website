-- Complete Marks Management System Setup
-- This script sets up the entire marks management system

-- Create student_marks table
CREATE TABLE IF NOT EXISTS student_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    semester VARCHAR(10) NOT NULL,
    marks_obtained VARCHAR(10),
    max_marks VARCHAR(10) DEFAULT '100',
    grade VARCHAR(5),
    result_status ENUM('PASS', 'FAIL', 'ABSENT') DEFAULT 'PASS',
    exam_type ENUM('REGULAR', 'REAPPEAR', 'IMPROVEMENT') DEFAULT 'REGULAR',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_semester_type (student_id, semester, exam_type)
);

-- Add admission year column to students if not exists
ALTER TABLE students ADD COLUMN IF NOT EXISTS admission_year YEAR;

-- Update existing students with admission year
UPDATE students SET admission_year = year_of_admission WHERE admission_year IS NULL;

-- Create faculty_marks_access table for permission management
CREATE TABLE IF NOT EXISTS faculty_marks_access (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    department VARCHAR(100),
    course VARCHAR(100),
    semester VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE CASCADE
);

-- Create marks_history table for tracking changes
CREATE TABLE IF NOT EXISTS marks_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marks_id INT NOT NULL,
    old_marks VARCHAR(10),
    new_marks VARCHAR(10),
    changed_by VARCHAR(100),
    change_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (marks_id) REFERENCES student_marks(id) ON DELETE CASCADE
);

-- Insert sample data for testing
INSERT INTO faculty_marks_access (faculty_id, department, course, semester) 
SELECT f.id, f.department, f.subject, 'Sem1' 
FROM faculty f 
WHERE f.username IN (SELECT username FROM faculty LIMIT 1);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_student_marks_student ON student_marks(student_id);
CREATE INDEX IF NOT EXISTS idx_student_marks_semester ON student_marks(semester);
CREATE INDEX IF NOT EXISTS idx_student_marks_result ON student_marks(result_status);

-- Insert sample marks data for testing
-- This will be populated by faculty through the dashboard
