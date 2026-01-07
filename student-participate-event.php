<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['student_id'])) {
    $response['message'] = 'You are not logged in.';
    echo json_encode($response);
    exit();
}

$student_id = $_SESSION['student_id'];
$event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

if ($event_id > 0) {
    // Check if the student has already participated
    $check_sql = "SELECT COUNT(*) FROM event_participation WHERE student_id = ? AND event_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $student_id, $event_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $count = $check_result->fetch_row()[0];
    $check_stmt->close();

    if ($count > 0) {
        $response['message'] = 'You have already requested to participate in this event.';
    } else {
        // Insert new participation record
        $insert_sql = "INSERT INTO event_participation (student_id, event_id, status) VALUES (?, ?, 'Pending')";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ii", $student_id, $event_id);
        if ($insert_stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['message'] = 'Failed to record participation: ' . $insert_stmt->error;
        }
        $insert_stmt->close();
    }
} else {
    $response['message'] = 'Invalid event ID.';
}

$conn->close();
echo json_encode($response);
?>
