<?php
// Simple debug version to test if PHP is working
echo "PHP is working!";

// Test database connection
require_once 'db.php';

if ($conn) {
    echo "<br>Database connection: OK";
    
    // Test a simple query
    $result = $conn->query("SELECT COUNT(*) as count FROM notices");
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "<br>Notices count: " . $count;
    } else {
        echo "<br>Query error: " . $conn->error;
    }
} else {
    echo "<br>Database connection: FAILED";
}

// Test JSON output
$test_data = [
    'test' => 'Hello World',
    'timestamp' => date('Y-m-d H:i:s')
];

echo "<br><br>JSON Test:";
echo "<pre>" . json_encode($test_data, JSON_PRETTY_PRINT) . "</pre>";
?>
