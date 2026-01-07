# Event Loading Debug Guide

## Step 1: Run the Debug Script
1. Open your browser and navigate to: `http://localhost/college website/debug-events.php`
2. This will show you detailed information about your database setup and potential issues

## Step 2: Check Browser Console
1. Open the faculty dashboard in your browser
2. Press F12 to open developer tools
3. Go to the Console tab
4. Click on a verify button and watch for any error messages

## Step 3: Test the API Directly
1. Find a student ID from your dashboard (look at the data-id attribute)
2. Test the API directly by visiting: `http://localhost/college website/get-pending-events-debug.php?student_id=1`
3. Replace `1` with an actual student ID from your system

## Common Issues and Solutions

### Issue 1: Missing Database Tables
If debug-events.php shows missing tables, run:
```sql
-- Run this SQL to set up the event verification system
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_type VARCHAR(100) DEFAULT 'General',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_participation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('Pending','Verified','Rejected') DEFAULT 'Pending',
    remarks TEXT,
    verified_by VARCHAR(255),
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Insert test events
INSERT INTO events (event_name, event_date, event_type, description) VALUES
('Annual Sports Meet 2024', '2024-12-15', 'Sports', 'College annual sports competition'),
('Cultural Fest 2024', '2024-12-20', 'Cultural', 'Inter-college cultural festival'),
('Tech Symposium', '2024-12-25', 'Technical', 'Technical symposium and workshops');

-- Insert test participation for existing students
-- Note: Adjust student_id values based on your actual student records
```

## Common Issues and Solutions

### Issue 1: Missing Database Tables
If debug-events.php shows missing tables, run:
```sql
-- Run this SQL to set up the event verification system
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_type VARCHAR(100) DEFAULT 'General',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_participation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('Pending','Verified','Rejected') DEFAULT 'Pending',
    remarks TEXT,
    verified_by VARCHAR(255),
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Insert test events
INSERT INTO events (event_name, event_date, event_type, description) VALUES
('Annual Sports Meet 2024', '2024-12-15', 'Sports', 'College annual sports competition'),
('Cultural Fest 2024', '2024-12-20', 'Cultural', 'Inter-college cultural festival'),
('Tech Symposium', '2024-12-25', 'Technical', 'Technical symposium and workshops');

-- Insert test participation for existing students
-- Note: Adjust student_id values based on your actual student records
```

## Debugging Checklist
- [ ] Run debug-events.php and check output
- [ ] Check browser console for errors
- [ ] Verify database tables exist
- [ ] Check if events table has data
- [ ] Check if event_participation has pending records
- [ ] Test API endpoints directly
- [ ] Verify student IDs match between tables

## Enhanced Error Messages
The updated code now provides:
- Detailed error messages in the browser console
- Loading states for better UX
- Specific error handling for different failure scenarios
- Debug information in API responses

## Quick Fix Script
Run the following to set up test data:
```sql
-- Quick setup script to create test data for debugging
-- Run this if you're having issues with events not loading

-- Ensure tables exist
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_type VARCHAR(100) DEFAULT 'General',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_participation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('Pending','Verified','Rejected') DEFAULT 'Pending',
    remarks TEXT,
    verified_by VARCHAR(255),
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Insert test events
INSERT INTO events (event_name, event_date, event_type, description) VALUES
('Annual Sports Meet 2024', '2024-12-15', 'Sports', 'College annual sports competition'),
('Cultural Fest 2024', '2024-12-20', 'Cultural', 'Inter-college cultural festival'),
('Tech Symposium', '2024-12-25', 'Technical', 'Technical symposium and workshops');

-- Insert test participation for existing students
-- Note: Adjust student_id values based on your actual student records
```

## Debugging Checklist
- [ ] Run debug-events.php and check output
- [ ] Check browser console for errors
- [ ] Verify database tables exist
- [ ] Check if events table has data
- [ ] Check if event_participation has pending records
- [ ] Test API endpoints directly
- [ ] Verify student IDs match between tables

## Enhanced Error Messages
The updated code now provides:
- Detailed error messages in the browser console
- Loading states for better UX
- Specific error handling for different failure scenarios
- Debug information in API responses
