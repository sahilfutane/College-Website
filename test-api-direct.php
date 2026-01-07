<?php
echo "<h1>Direct API Test</h1>";

// Test the API endpoint directly
$api_url = 'get-homepage-content-simple.php';

echo "<h2>Testing: $api_url</h2>";

// Method 1: Direct include
echo "<h3>Method 1: Direct Include</h3>";
ob_start();
include $api_url;
$output = ob_get_clean();

echo "<p>Raw output length: " . strlen($output) . " characters</p>";
echo "<p>First 200 characters:</p>";
echo "<pre>" . htmlspecialchars(substr($output, 0, 200)) . "</pre>";

// Method 2: File get contents
echo "<h3>Method 2: File Get Contents</h3>";
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Content-Type: application/json'
    ]
]);

$response = file_get_contents($api_url, false, $context);
if ($response !== false) {
    echo "<p>Response length: " . strlen($response) . " characters</p>";
    echo "<p>Response preview:</p>";
    echo "<pre>" . htmlspecialchars(substr($response, 0, 200)) . "</pre>";
    
    $data = json_decode($response, true);
    if ($data) {
        echo "<p style='color: green;'>✅ JSON parsed successfully!</p>";
        echo "<p>Data structure:</p>";
        echo "<ul>";
        echo "<li>Notices: " . count($data['notices']) . " items</li>";
        echo "<li>Achievements: " . count($data['achievements']) . " items</li>";
        echo "<li>Events: " . count($data['events']) . " items</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ JSON parsing failed</p>";
        echo "<p>JSON error: " . json_last_error_msg() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Could not fetch API</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<p><a href='manage-homepage-content.php'>📝 Go to Content Management Dashboard</a></p>";
echo "<p><a href='index.html'>🏠 Test Homepage</a></p>";
?>
