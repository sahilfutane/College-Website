-- SQL Script to set up student login system with PRN and Aadhar authentication

-- Check if students table has PRN column, if not add it
ALTER TABLE students ADD COLUMN IF NOT EXISTS prn VARCHAR(20) UNIQUE;

-- Update existing students to have PRN based on their current username
UPDATE students s 
INNER JOIN users u ON s.user_id = u.id 
SET s.prn = u.username 
WHERE s.prn IS NULL;

-- Ensure aadhaar column exists and has proper constraints
ALTER TABLE students MODIFY COLUMN aadhaar VARCHAR(12) NOT NULL;

-- Create index for faster lookup
CREATE INDEX IF NOT EXISTS idx_prn_aadhaar ON students(prn, aadhaar);

-- Sample data for testing (optional)
-- INSERT INTO users (username, password, role, created_at) VALUES ('2025SCI001', '$2y$10$samplehash', 'student', NOW());
-- INSERT INTO students (user_id, first_name, surname, prn, aadhaar, department, course, year_of_admission, status) 
-- VALUES (LAST_INSERT_ID(), 'Test', 'Student', '2025SCI001', '123456789012', 'Science', 'B.Sc. Computer Science', 2025, 'Active');
