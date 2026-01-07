<?php
// get-notification-count.php - Returns notification count for pending verification requests
session_start();

// Check if faculty is logged in
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

include 'db.php';
header('Content-Type: application/json');

// Check if student_id is provided
if (!isset($_GET['student_id'])) {
    echo json_encode(['count' => 0]);
    exit();
}

$student_id = filter_input(INPUT_GET, 'student_id', FILTER_SANITIZE_NUMBER_INT);
if (!$student_id) {
    echo json_encode(['count' => 0]);
    exit();
}

// Count pending verification requests for this student
$sql = "SELECT COUNT(*) as pending_count 
        FROM event_participation 
        WHERE student_id = ? AND status = 'Pending'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$count = $result->fetch_assoc()['pending_count'];

$stmt->close();
$conn->close();

echo json_encode(['count' => $count]);
?>
