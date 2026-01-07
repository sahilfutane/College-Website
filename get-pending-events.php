<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set the content type to application/json
header('Content-Type: application/json');

// Check if user is logged in and is faculty
if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Not authorized']);
    exit();
}

// Include database connection
include 'db.php';

// Check if student_id is provided in the request and sanitize it
if (!isset($_GET['student_id'])) {
    echo json_encode(['error' => 'No student ID provided']);
    exit();
}

$student_id = intval($_GET['student_id']);

// Query the database for pending events for this specific student
$sql = "
    SELECT
        ep.id as participation_id,
        e.event_id as event_id,
        e.event_name,
        e.event_date,
        e.event_desc as event_type
    FROM event_participation ep
    JOIN events e ON ep.event_id = e.event_id
    WHERE ep.student_id = ? AND ep.status = 'Pending'
    ORDER BY e.event_date ASC
";

$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $student_id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        $events = [];
        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }

        echo json_encode($events);
    } else {
        echo json_encode(['error' => 'Query execution failed: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Database query preparation failed: ' . $conn->error]);
}

$conn->close();
?>