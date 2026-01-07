-- Stage 1: Add Science Faculty Students with PRN generated using student ID for last four digits
-- This script adds 3 students for each Science course with admission years 2025, 2024, and 2022

-- Science Courses: B.Sc. Computer Science, B.Sc. Physics, B.Sc. Chemistry, B.sc. Information Technology
-- Student 1: Admission year 2025 → First Year
-- Student 2: Admission year 2024 → Second Year
-- Student 3: Admission year 2022 → Graduated

-- ============================================
-- B.Sc. Computer Science Students
-- ============================================

-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2025SCCS0001', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Aarav', 'Sharma', 'Rajesh Sharma', 'Priya Sharma', 
    '2004-05-15', 'Male', 'Hindu', 'General (Open Category)', 
    '123 MG Road, Kankavli', 'Kankavli', 'Kankavli', 'Sindhudurg', 
    'Maharashtra', '416602', '987654321012', 'Science', 
    'B.Sc. Computer Science', 2025, 'Active', '2025SCCS0001'
);

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2024SCCS0002', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Priya', 'Patel', 'Suresh Patel', 'Anita Patel', 
    '2003-08-22', 'Female', 'Hindu', 'Other Backward Classes (OBC)', 
    '456 College Street, Ratnagiri', 'Ratnagiri', 'Ratnagiri', 'Ratnagiri', 
    'Maharashtra', '415612', '876543210987', 'Science', 
    'B.Sc. Computer Science', 2024, 'Active', '2024SCCS0002'
);

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2022SCCS0003', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Rohan', 'Desai', 'Mahesh Desai', 'Sunita Desai', 
    '2001-12-10', 'Male', 'Hindu', 'Scheduled Caste (SC)', 
    '789 University Road, Pune', 'Pune', 'Haveli', 'Pune', 
    'Maharashtra', '411023', '765432109876', 'Science', 
    'B.Sc. Computer Science', 2022, 'Graduated', '2022SCCS0003'
);

-- ============================================
-- B.Sc. Physics Students
-- ============================================

-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2025SCPH0004', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Ananya', 'Reddy', 'Ramesh Reddy', 'Lakshmi Reddy', 
    '2004-03-18', 'Female', 'Hindu', 'Scheduled Tribe (ST)', 
    '321 Science Nagar, Kolhapur', 'Kolhapur', 'Karvir', 'Kolhapur', 
    'Maharashtra', '416010', '654321098765', 'Science', 
    'B.Sc. Physics', 2025, 'Active', '2025SCPH0004'
);

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2024SCPH0005', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Vikram', 'Joshi', 'Sanjay Joshi', 'Meera Joshi', 
    '2003-11-05', 'Male', 'Hindu', 'Economically Weaker Section (EWS)', 
    '654 Physics Lane, Solapur', 'Solapur', 'Solapur North', 'Solapur', 
    'Maharashtra', '413004', '543210987654', 'Science', 
    'B.Sc. Physics', 2024, 'Active', '2025SCPH0005'
);

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2022SCPH0006', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Neha', 'Kulkarni', 'Arvind Kulkarni', 'Sneha Kulkarni', 
    '2001-07-25', 'Female', 'Hindu', 'General (Open Category)', 
    '987 Research Street, Mumbai', 'Mumbai', 'Mumbai City', 'Mumbai', 
    'Maharashtra', '400001', '432109876543', 'Science', 
    'B.Sc. Physics', 2022, 'Graduated', '2022SCPH0006'
);

-- ============================================
-- B.Sc. Chemistry Students
-- ============================================

-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2025SCCH0007', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Karthik', 'Iyer', 'Venkatesh Iyer', 'Padma Iyer', 
    '2004-09-12', 'Male', 'Hindu', 'Other Backward Classes (OBC)', 
    '147 Chemical Compound, Raigad', 'Raigad', 'Alibag', 'Raigad', 
    'Maharashtra', '402201', '321098765432', 'Science', 
    'B.Sc. Chemistry', 2025, 'Active', '2025SCCH0007'
);

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2024SCCH0008', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Sneha', 'Nair', 'Krishnan Nair', 'Revathi Nair', 
    '2003-06-30', 'Female', 'Hindu', 'Scheduled Caste (SC)', 
    '258 Element Street, Pune', 'Pune', 'Haveli', 'Pune', 
    'Maharashtra', '411001', '210987654321', 'Science', 
    'B.Sc. Chemistry', 2024, 'Active', '2024SCCH0008'
);

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2022SCCH0009', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Arjun', 'Mehta', 'Dinesh Mehta', 'Pooja Mehta', 
    '2001-04-08', 'Male', 'Hindu', 'Scheduled Tribe (ST)', 
    '369 Lab Avenue, Nashik', 'Nashik', 'Nashik', 'Nashik', 
    'Maharashtra', '422001', '109876543210', 'Science', 
    'B.Sc. Chemistry', 2022, 'Graduated', '2022SCCH0009'
);

-- ============================================
-- B.Sc. Chemistry Students
-- ============================================
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2025SCCH0007', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Karthik', 'Iyer', 'Venkatesh Iyer', 'Padma Iyer', 
    '2004-09-12', 'Male', 'Hindu', 'Other Backward Classes (OBC)', 
    '147 Chemical Compound, Raigad', 'Raigad', 'Alibag', 'Raigad', 
    'Maharashtra', '402201', '321098765432', 'Science', 
    'B.Sc. Chemistry', 2025, 'Active', '2025SCCH0007'
);

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2024SCCH0008', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Sneha', 'Nair', 'Krishnan Nair', 'Revathi Nair', 
    '2003-06-30', 'Female', 'Hindu', 'Scheduled Caste (SC)', 
    '258 Element Street, Pune', 'Pune', 'Haveli', 'Pune', 
    'Maharashtra', '411001', '210987654321', 'Science', 
    'B.Sc. Chemistry', 2024, 'Active', '2024SCCH0008'
);

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2022SCCH0009', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
    pincode, aadhaar, department, course, year_of_admission, status, prn
) VALUES (
    LAST_INSERT_ID(), 'Arjun', 'Mehta', 'Dinesh Mehta', 'Pooja Mehta', 
    '2001-04-08', 'Male', 'Hindu', 'Scheduled Tribe (ST)', 
    '369 Lab Avenue, Nashik', 'Nashik', 'Nashik', 'Nashik', 
    'Maharashtra', '422001', '109876543210', 'Science', 
    'B.Sc. Chemistry', 2022, 'Graduated', '2022SCCH0009'
);

-- ============================================
-- B.Sc. Chemistry Students
-- ============================================
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) 
VALUES ('2025SCCH0007', '$2y$10$hashed_password_here', 'student', NOW());

INSERT INTO students (
    user_id, first_name, surname, father_name, mother_name, dob, gender, 
    religion, caste_category, address_line, city, tehsil, district, state, 
