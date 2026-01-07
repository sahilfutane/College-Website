<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    http_response_code(500);
    exit();
}

$term = isset($_GET['term']) ? trim($_GET['term']) : '';
$suggestions = [];

if ($term) {
    $stmt = $conn->prepare("SELECT name FROM faculty WHERE name LIKE CONCAT('%', ?, '%') ORDER BY name LIMIT 10");
    $stmt->bind_param("s", $term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = htmlspecialchars($row['name']);
    }
    
    $stmt->close();
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($suggestions);
?>