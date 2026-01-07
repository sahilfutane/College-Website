-- Step 1: Add Full Name column to students table if it doesn't exist
ALTER TABLE students ADD COLUMN IF NOT EXISTS full_name VARCHAR(255);

-- Step 2: Populate Full Name column with the format: surname first_name father_name
UPDATE students 
SET full_name = CONCAT(surname, ' ', first_name, ' ', father_name)
WHERE surname IS NOT NULL 
  AND first_name IS NOT NULL 
  AND father_name IS NOT NULL;

-- Step 3: Verify the update by checking a few records
SELECT 
    id,
    first_name,
    surname,
    father_name,
    full_name
FROM students 
LIMIT 5;

-- Step 4: Check for any records that might have NULL values
SELECT 
    id,
    first_name,
    surname,
    father_name,
    full_name
FROM students 
WHERE full_name IS NULL;
