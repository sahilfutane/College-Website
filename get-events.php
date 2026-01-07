<?php
// get-events.php - API endpoint to fetch events list
session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

// Check authentication
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Fetch all active events
$stmt = $conn->prepare("SELECT id, event_name, event_type, event_date, description, department 
                      FROM events 
                      WHERE status = 'active' 
                      ORDER BY event_date ASC");
$stmt->execute();
$result = $stmt->get_result();

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'],
        'event_name' => $row['event_name'],
        'event_type' => $row['event_type'],
        'event_date' => $row['event_date'],
        'description' => $row['description'],
        'department' => $row['department']
    ];
}

echo json_encode(['success' => true, 'events' => $events]);

$stmt->close();
$conn->close();
?>
