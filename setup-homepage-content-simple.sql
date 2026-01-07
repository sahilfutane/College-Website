-- Simple database setup for homepage content management
USE college_website;

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS notices;
DROP TABLE IF EXISTS achievements;
DROP TABLE IF EXISTS upcoming_events;

-- Table for notices
CREATE TABLE notices (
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
CREATE TABLE achievements (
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
CREATE TABLE upcoming_events (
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
('Fees Structure updated', '🗓️ 17th May - Fees Structure updated', '2025-05-17', 'medium');

-- Insert sample data for achievements
INSERT INTO achievements (title, description, achievement_date, category) VALUES
('College won AI Hackathon', '🗓️ 29th May - College won AI Hackathon', '2025-05-29', 'Competition'),
('Debate Team placed 1st in Nationals', '🗓️ 24th May - Debate Team placed 1st in Nationals', '2025-05-24', 'Debate'),
('Robotics Club won State Championship', '🗓️ 7th April - Robotics Club won State Championship', '2025-04-07', 'Robotics');

-- Insert sample data for upcoming events
INSERT INTO upcoming_events (title, description, event_date, event_time, venue, category) VALUES
('Great Indian Hackathon 2025', '🗓️ 1st June - Great Indian Hackathon 2025', '2025-06-01', '09:00:00', 'Main Auditorium', 'Hackathon'),
('Faculty Development Programme on AI', '🗓️ 2nd June - Faculty Development Programme on AI', '2025-06-02', '10:00:00', 'Conference Hall', 'Workshop'),
('National Conference on Electric Vehicles', '🗓️ 4th June - National Conference on Electric Vehicles', '2025-06-04', '09:30:00', 'Seminar Hall', 'Conference');

-- Show results
SELECT 'Setup completed successfully!' as status;
SELECT COUNT(*) as notices_count FROM notices;
SELECT COUNT(*) as achievements_count FROM achievements;
SELECT COUNT(*) as events_count FROM upcoming_events;
