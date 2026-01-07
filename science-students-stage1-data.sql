-- Stage 1: Science Faculty Student Data
-- Three students for each Science course with specified admission years

-- B.Sc. Computer Science Students
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2025SCSCI0001', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Rahul', 'Sharma', 'Rajesh Sharma', 'Priya Sharma', '2005-06-15', 'Male', 'Hindu', 'General (Open Category)', '123 Main Street, Shivaji Nagar', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789012', 'Science', 'B.Sc. Computer Science', 2025, 'Active');

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2024SCSCI0002', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Priya', 'Patel', 'Ramesh Patel', 'Anita Patel', '2004-06-15', 'Female', 'Hindu', 'OBC', '456 MG Road, Camp', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789013', 'Science', 'B.Sc. Computer Science', 2024, 'Active');

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2022SCSCI0003', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Amit', 'Kumar', 'Sunil Kumar', 'Sunita Kumar', '2002-06-15', 'Male', 'Hindu', 'Scheduled Caste (SC)', '789 FC Road, Deccan', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789014', 'Science', 'B.Sc. Computer Science', 2022, 'Graduated');

-- B.Sc. Physics Students
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2025SCPHY0004', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Neha', 'Desai', 'Prakash Desai', 'Meera Desai', '2005-08-20', 'Female', 'Hindu', 'Scheduled Tribe (ST)', '321 Shivaji Nagar', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789015', 'Science', 'B.Sc. Physics', 2025, 'Active');

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2024SCPHY0005', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Vikram', 'Joshi', 'Sanjay Joshi', 'Sunita Joshi', '2004-03-10', 'Male', 'Hindu', 'General (Open Category)', '654 Karve Road', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789016', 'Science', 'B.Sc. Physics', 2024, 'Active');

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2022SCPHY0006', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Anita', 'Reddy', 'Ramesh Reddy', 'Lakshmi Reddy', '2002-11-25', 'Female', 'Hindu', 'OBC', '987 JM Road', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789017', 'Science', 'B.Sc. Physics', 2022, 'Graduated');

-- B.Sc. Chemistry Students
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2025SCCHM0007', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Mohammed', 'Khan', 'Ahmed Khan', 'Fatima Khan', '2005-04-12', 'Male', 'Muslim', 'OBC', '147 Mangalwar Peth', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789018', 'Science', 'B.Sc. Chemistry', 2025, 'Active');

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2024SCCHM0008', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Sneha', 'Shinde', 'Dilip Shinde', 'Archana Shinde', '2004-09-30', 'Female', 'Hindu', 'Economically Weaker Section (EWS)', '258 Budhwar Peth', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789019', 'Science', 'B.Sc. Chemistry', 2024, 'Active');

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2022SCCHM0009', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'John', 'D''Souza', 'Francis D''Souza', 'Maria D''Souza', '2002-12-05', 'Male', 'Christian', 'General', '369 Camp Area', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789020', 'Science', 'B.Sc. Chemistry', 2022, 'Graduated');

-- B.Sc. Information Technology Students
-- Student 1: First Year (2025 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2025SCITI0010', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Pooja', 'Verma', 'Rakesh Verma', 'Sunita Verma', '2005-07-18', 'Female', 'Hindu', 'De-notified Tribes (DNT) / Nomadic Tribes (NT)', '741 Laxmi Road', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789021', 'Science', 'B.Sc. Information Technology', 2025, 'Active');

-- Student 2: Second Year (2024 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2024SCITI0011', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Arjun', 'Mehta', 'Suresh Mehta', 'Rekha Mehta', '2004-02-28', 'Male', 'Hindu', 'General (Open Category)', '852 Tilak Road', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789022', 'Science', 'B.Sc. Information Technology', 2024, 'Active');

-- Student 3: Graduated (2022 admission)
INSERT INTO users (username, password, role, created_at) VALUES ('2022SCITI0012', '$2y$10$hashedpassword', 'student', NOW());
INSERT INTO students (user_id, first_name, surname, father_name, mother_name, dob, gender, religion, caste_category, address_line, city, tehsil, district, state, pincode, aadhaar, department, course, year_of_admission, status) 
VALUES (LAST_INSERT_ID(), 'Divya', 'Nair', 'Krishnan Nair', 'Latha Nair', '2002-10-14', 'Female', 'Hindu', 'Scheduled Caste (SC)', '963 Deccan Gymkhana', 'Pune', 'Pune City', 'Pune', 'Maharashtra', '411001', '123456789023', 'Science', 'B.Sc. Information Technology', 2022, 'Graduated');
