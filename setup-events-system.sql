-- Create events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_type VARCHAR(100),
    event_date DATE,
    description TEXT,
    department VARCHAR(100),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Create student_event_participation table
CREATE TABLE IF NOT EXISTS student_event_participation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    event_id INT NOT NULL,
    participation_status ENUM('pending', 'participated', 'not_participated', 'verified', 'rejected') DEFAULT 'pending',
    verified_by INT,
    verified_at TIMESTAMP NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES faculty(id),
    UNIQUE KEY unique_student_event (student_id, event_id)
);

-- Insert sample events
INSERT INTO events (event_name, event_type, event_date, description, department) VALUES
('Annual Cultural Fest 2024', 'Cultural', '2024-03-15', 'Annual cultural festival with various competitions', 'All Departments'),
('Science Exhibition 2024', 'Academic', '2024-04-20', 'Inter-college science exhibition and competition', 'Science'),
('Sports Day 2024', 'Sports', '2024-02-10', 'Annual sports day with various athletic events', 'All Departments'),
('Technical Workshop', 'Technical', '2024-05-05', 'Workshop on latest technologies and trends', 'Computer Science'),
('Literary Fest', 'Cultural', '2024-03-30', 'Literary competitions including debates and quizzes', 'Arts'),
('NSS Camp', 'Social', '2024-01-25', 'National Service Scheme community service camp', 'All Departments'),
('NCC Training', 'Training', '2024-04-15', 'National Cadet Corps training program', 'All Departments'),
('Career Fair', 'Career', '2024-06-10', 'Annual career guidance and placement fair', 'All Departments');

-- Insert sample participation data for testing
INSERT INTO student_event_participation (student_id, event_id, participation_status) 
SELECT s.id, e.id, 'pending' 
FROM students s, events e 
WHERE s.id <= 10;
