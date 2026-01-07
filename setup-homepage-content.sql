-- Database setup for homepage content management
-- This file creates tables for notices, achievements, and upcoming events

USE college_portal;

-- Table for notices
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    date_posted DATE NOT NULL,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for achievements
CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    achievement_date DATE NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for upcoming events
CREATE TABLE IF NOT EXISTS upcoming_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME,
    venue VARCHAR(255),
    category VARCHAR(100) DEFAULT 'General',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data for notices
INSERT INTO notices (title, content, date_posted, priority) VALUES
('UG Admission Eligibility Criteria released', '🗓️ 23rd May - UG Admission Eligibility Criteria released', '2025-05-23', 'high'),
('Important Admission Dates announced', '🗓️ 22nd May - Important Admission Dates announced', '2025-05-22', 'high'),
('Merit Calculation Formula published', '🗓️ 20th May - Merit Calculation Formula published', '2025-05-20', 'medium'),
('Fees Structure updated', '🗓️ 17th May - Fees Structure updated', '2025-05-17', 'medium'),
('College Orientation Program', '🗓️ 12th April - College Orientation Program', '2025-04-12', 'low'),
('New Library Resources Added', '🗓️ 5th April - New Library Resources Added', '2025-04-05', 'low');

-- Insert sample data for achievements
INSERT INTO achievements (title, description, achievement_date, category) VALUES
('College won AI Hackathon', '🗓️ 29th May - College won AI Hackathon', '2025-05-29', 'Competition'),
('Debate Team placed 1st in Nationals', '🗓️ 24th May - Debate Team placed 1st in Nationals', '2025-05-24', 'Debate'),
('Maharaja\'s College completed 150 years', '🗓️ 31st May - Maharaja\'s College completed 150 years', '2025-05-31', 'Milestone'),
('Robotics Club won State Championship', '🗓️ 7th April - Robotics Club won State Championship', '2025-04-07', 'Robotics'),
('Students published research in AI Journal', '🗓️ 22nd April - Students published research in AI Journal', '2025-04-22', 'Research');

-- Insert sample data for upcoming events
INSERT INTO upcoming_events (title, description, event_date, event_time, venue, category) VALUES
('Great Indian Hackathon 2025', '🗓️ 1st June - Great Indian Hackathon 2025', '2025-06-01', '09:00:00', 'Main Auditorium', 'Hackathon'),
('Faculty Development Programme on AI', '🗓️ 2nd June - Faculty Development Programme on AI', '2025-06-02', '10:00:00', 'Conference Hall', 'Workshop'),
('National Conference on Electric Vehicles', '🗓️ 4th June - National Conference on Electric Vehicles', '2025-06-04', '09:30:00', 'Seminar Hall', 'Conference'),
('AI-driven Automation Workshop', '🗓️ 12th June - AI-driven Automation Workshop', '2025-06-12', '14:00:00', 'Computer Lab', 'Workshop'),
('National Robotics Championship', '🗓️ 5th June - National Robotics Championship', '2025-06-05', '10:00:00', 'Sports Complex', 'Competition'),
('Cybersecurity Awareness Workshop', '🗓️ 7th June - Cybersecurity Awareness Workshop', '2025-06-07', '15:00:00', 'IT Lab', 'Workshop'),
('AI & Machine Learning Hackathon', '🗓️ 10th June - AI & Machine Learning Hackathon', '2025-06-10', '09:00:00', 'Main Auditorium', 'Hackathon'),
('Inter-College Debate Competition', '🗓️ 15th June - Inter-College Debate Competition', '2025-06-15', '11:00:00', 'Conference Hall', 'Debate'),
('Startup Pitch Fest', '🗓️ 20th June - Startup Pitch Fest', '2025-06-20', '14:30:00', 'Auditorium', 'Competition'),
('Annual Cultural Fest', '🗓️ 25th June - Annual Cultural Fest', '2025-06-25', '18:00:00', 'Open Air Theater', 'Cultural'),
('Entrepreneurship Workshop', '🗓️ 9th May - Entrepreneurship Workshop', '2025-05-09', '10:00:00', 'Conference Hall', 'Workshop'),
('Inter-College Science Quiz', '🗓️ 21st May - Inter-College Science Quiz', '2025-05-21', '14:00:00', 'Seminar Hall', 'Quiz');
