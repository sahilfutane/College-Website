<?php
// Debug script to test event loading functionality
// Run this directly to see detailed error information

echo "<h1>Event Loading Debug Report</h1>\n";
echo "<h2>1. Database Connection Test</h2>\n";

// Test database connection
include 'db.php';

if ($conn) {
    echo "<p style='color:green'>✓ Database connection successful</p>\n";
    
    // Test basic query
    $result = $conn->query("SELECT 1 as test");
    if ($result) {
        echo "<p style='color:green'>✓ Basic query execution successful</p>\n";
    } else {
        echo "<p style='color:red'>✗ Basic query failed: " . $conn->error . "</p>\n";
    }
} else {
    echo "<p style='color:red'>✗ Database connection failed</p>\n";
    exit();
}

echo "<h2>2. Event Participation Table Check</h2>\n";

// Check if event_participation table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'event_participation'");
if ($tableCheck->num_rows > 0) {
    echo "<p style='color:green'>✓ event_participation table exists</p>\n";
    
    // Check table structure
    $structure = $conn->query("DESCRIBE event_participation");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "<td>{$row['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check for data
    $count = $conn->query("SELECT COUNT(*) as total FROM event_participation")->fetch_assoc()['total'];
    echo "<p>Total participation records: {$count}</p>\n";
    
    $pending = $conn->query("SELECT COUNT(*) as pending FROM event_participation WHERE status = 'Pending'")->fetch_assoc()['pending'];
    echo "<p>Pending verifications: {$pending}</p>\n";
    
} else {
    echo "<p style='color:red'>✗ event_participation table does not exist</p>\n";
}

echo "<h2>3. Sample Data Check</h2>\n";

// Check for sample data
$sample = $conn->query("SELECT * FROM event_participation LIMIT 5");
if ($sample->num_rows > 0) {
    echo "<p style='color:green'>✓ Sample data found</p>\n";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Event ID</th><th>Student ID</th><th>Status</th><th>Remarks</th></tr>";
    while ($row = $sample->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['event_id']}</td>";
        echo "<td>{$row['student_id']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "<td>{$row['remarks']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:orange'>⚠ No sample data found in event_participation table</p>\n";
}

echo "<h2>4. Events Table Check</h2>\n";

// Check if events table exists
$eventsTableCheck = $conn->query("SHOW TABLES LIKE 'events'");
if ($eventsTableCheck->num_rows > 0) {
    echo "<p style='color:green'>✓ events table exists</p>\n";
    
    // Check events table structure
    $eventsStructure = $conn->query("DESCRIBE events");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $eventsStructure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "<td>{$row['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check for data in events table
    $eventsCount = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'];
    echo "<p>Total events: {$eventsCount}</p>\n";
    
} else {
    echo "<p style='color:red'>✗ events table does not exist</p>\n";
}

echo "<h2>5. API Endpoint Test</h2>\n";

// Test the API endpoint
$testStudentId = 1; // Change this to a valid student ID
$testUrl = "get-pending-events.php?student_id=" . $testStudentId;

// Simulate the API call
$testResult = $conn->query("
    SELECT 
        ep.id as participation_id,
        e.event_id as event_id,
        e.event_name,
        e.event_date,
        e.event_desc as event_type
    FROM event_participation ep
    JOIN events e ON ep.event_id = e.event_id
    WHERE ep.student_id = $testStudentId AND ep.status = 'Pending'
    ORDER BY e.event_date ASC
");

if ($testResult->num_rows > 0) {
    echo "<p style='color:green'>✓ API would return " . $testResult->num_rows . " pending events</p>\n";
    while ($row = $testResult->fetch_assoc()) {
        echo "<p>Event: {$row['event_name']} ({$row['event_date']})</p>\n";
    }
} else {
    echo "<p style='color:orange'>⚠ No pending events found for student ID {$testStudentId}</p>\n";
}

echo "<h2>6. Common Issues Checklist</h2>\n";
echo "<ul>";
echo "<li>✓ Check if events table exists and has data</li>";
echo "<li>✓ Check if event_participation table has proper structure</li>";
echo "<li>✓ Check if there are pending events with status='Pending'</li>";
echo "<li>✓ Check if student IDs match between tables</li>";
echo "<li>✓ Check browser console for JavaScript errors</li>";
echo "</ul>";

$conn->close();
?>
