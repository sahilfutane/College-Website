
-- Add semester marks columns to students table
-- This script adds sem1_marks through sem6_marks columns to the students table

-- Add sem1_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem1_marks INT DEFAULT NULL;

-- Add sem2_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem2_marks INT DEFAULT NULL;

-- Add sem3_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem3_marks INT DEFAULT NULL;

-- Add sem4_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem4_marks INT DEFAULT NULL;

-- Add sem5_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem5_marks INT DEFAULT NULL;

-- Add sem6_marks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS sem6_marks INT DEFAULT NULL;

-- Add remarks column if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS remarks TEXT DEFAULT NULL;

-- Show the updated table structure
DESCRIBE students;
