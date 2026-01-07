-- Ensure event_participation table has proper status tracking
ALTER TABLE event_participation 
ADD COLUMN IF NOT EXISTS status ENUM('Pending','Verified','Rejected') DEFAULT 'Pending',
ADD COLUMN IF NOT EXISTS remarks TEXT,
ADD COLUMN IF NOT EXISTS verified_by VARCHAR(255),
ADD COLUMN IF NOT EXISTS verified_at TIMESTAMP NULL;

-- Create index for performance
CREATE INDEX IF NOT EXISTS idx_event_participation_status ON event_participation(status, student_id);

-- Ensure events table has proper structure
ALTER TABLE events 
ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT TRUE,
ADD COLUMN IF NOT EXISTS created_by VARCHAR(255);

-- Create view for pending verifications
CREATE OR REPLACE VIEW pending_verifications AS
SELECT 
    ep.id as participation_id,
    ep.event_id,
    e.event_name,
    e.event_date,
    s.id as student_id,
    s.full_name,
    s.prn,
    ep.status,
    ep.remarks,
    ep.created_at as participation_date
FROM event_participation ep
JOIN events e ON ep.event_id = e.event_id
JOIN students s ON ep.student_id = s.id
WHERE ep.status = 'Pending'
ORDER BY e.event_date DESC;

-- Insert sample data for testing
INSERT INTO events (event_name, event_date, description, is_active) VALUES
('Annual Sports Day', '2024-12-15', 'College annual sports competition', TRUE),
('Cultural Fest', '2024-12-20', 'Inter-college cultural festival', TRUE),
('Tech Symposium', '2024-12-25', 'Technical symposium and workshops', TRUE);

-- Insert sample participation requests
INSERT INTO event_participation (event_id, student_id, status, remarks) VALUES
(1, 1, 'Pending', 'Request to participate in sports day'),
(2, 2, 'Pending', 'Request to participate in cultural fest'),
(3, 3, 'Verified', 'Already verified participation');
