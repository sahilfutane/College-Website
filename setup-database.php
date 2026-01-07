<?php
require_once 'db.php';

echo "<h1>Database Setup for Homepage Content Management</h1>";

// Check database connection
if (!$conn) {
    echo "<p style='color: red;'>❌ Database connection failed!</p>";
    exit();
}

echo "<p style='color: green;'>✅ Database connection successful.</p>";

// SQL commands to create tables
$sql_commands = [
    "DROP TABLE IF EXISTS notices",
    "DROP TABLE IF EXISTS achievements", 
    "DROP TABLE IF EXISTS upcoming_events",
    
    "CREATE TABLE notices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        date_posted DATE NOT NULL,
        priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE achievements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        achievement_date DATE NOT NULL,
        category VARCHAR(100) DEFAULT 'General',
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE upcoming_events (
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
    )"
];

// Execute table creation
foreach ($sql_commands as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ " . substr($sql, 0, 50) . "...</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Insert sample data
$sample_data = [
    "INSERT INTO notices (title, content, date_posted, priority) VALUES
    ('UG Admission Eligibility Criteria released', '🗓️ 23rd May - UG Admission Eligibility Criteria released', '2025-05-23', 'high'),
    ('Important Admission Dates announced', '🗓️ 22nd May - Important Admission Dates announced', '2025-05-22', 'high'),
    ('Merit Calculation Formula published', '🗓️ 20th May - Merit Calculation Formula published', '2025-05-20', 'medium'),
    ('Fees Structure updated', '🗓️ 17th May - Fees Structure updated', '2025-05-17', 'medium')",
    
    "INSERT INTO achievements (title, description, achievement_date, category) VALUES
    ('College won AI Hackathon', '🗓️ 29th May - College won AI Hackathon', '2025-05-29', 'Competition'),
    ('Debate Team placed 1st in Nationals', '🗓️ 24th May - Debate Team placed 1st in Nationals', '2025-05-24', 'Debate'),
    ('Robotics Club won State Championship', '🗓️ 7th April - Robotics Club won State Championship', '2025-04-07', 'Robotics')",
    
    "INSERT INTO upcoming_events (title, description, event_date, event_time, venue, category) VALUES
    ('Great Indian Hackathon 2025', '🗓️ 1st June - Great Indian Hackathon 2025', '2025-06-01', '09:00:00', 'Main Auditorium', 'Hackathon'),
    ('Faculty Development Programme on AI', '🗓️ 2nd June - Faculty Development Programme on AI', '2025-06-02', '10:00:00', 'Conference Hall', 'Workshop'),
    ('National Conference on Electric Vehicles', '🗓️ 4th June - National Conference on Electric Vehicles', '2025-06-04', '09:30:00', 'Seminar Hall', 'Conference')"
];

echo "<h2>Inserting Sample Data</h2>";

foreach ($sample_data as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Sample data inserted successfully.</p>";
    } else {
        echo "<p style='color: red;'>❌ Error inserting data: " . $conn->error . "</p>";
    }
}

// Verify tables and data
echo "<h2>Verification</h2>";

$tables = ['notices', 'achievements', 'upcoming_events'];
foreach ($tables as $table) {
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "<p>📊 Records in $table: $count</p>";
    } else {
        echo "<p style='color: red;'>❌ Error checking $table: " . $conn->error . "</p>";
    }
}

echo "<h2>Setup Complete!</h2>";
echo "<p><a href='test-homepage-content.php'>Test the System</a></p>";
echo "<p><a href='manage-homepage-content.php'>Go to Content Management</a></p>";
?>
