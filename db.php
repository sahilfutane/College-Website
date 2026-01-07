<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'college_portal';
$port = 3308; // Updated to use port 3308

// Create connection
$conn = new mysqli($host, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to handle special characters
$conn->set_charset("utf8mb4");
?>
