<?php
session_start();
require_once 'db.php';

echo "<h1>Homepage Content Management System Test</h1>";

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<p style='color: red;'>❌ Admin not logged in. Please login to admin dashboard first.</p>";
    echo "<p><a href='admin-login.php'>Go to Admin Login</a></p>";
    exit();
}

echo "<p style='color: green;'>✅ Admin logged in successfully.</p>";

// Check database connection
if ($conn) {
    echo "<p style='color: green;'>✅ Database connection successful.</p>";
} else {
    echo "<p style='color: red;'>❌ Database connection failed.</p>";
    exit();
}

// Check if tables exist
$tables = ['notices', 'achievements', 'upcoming_events'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✅ Table '$table' exists.</p>";
        
        // Count records
        $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
        $count = $count_result->fetch_assoc()['count'];
        echo "<p>📊 Records in $table: $count</p>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' does not exist.</p>";
    }
}

// Test API endpoint
echo "<h2>Testing API Endpoint</h2>";
$api_url = 'get-homepage-content-simple.php';
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Content-Type: application/json'
    ]
]);

$response = file_get_contents($api_url, false, $context);
if ($response !== false) {
    $data = json_decode($response, true);
    if ($data) {
        echo "<p style='color: green;'>✅ API endpoint working.</p>";
        echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";
    } else {
        echo "<p style='color: red;'>❌ API endpoint returned invalid JSON.</p>";
        echo "<pre>$response</pre>";
    }
} else {
    echo "<p style='color: red;'>❌ API endpoint not accessible.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p><a href='manage-homepage-content.php'>Go to Homepage Content Management</a></p>";
echo "<p><a href='admin-dashboard.php'>Go to Admin Dashboard</a></p>";
?>
