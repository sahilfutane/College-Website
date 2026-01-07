<?php
// File: c:\xampp\htdocs\college website\verify-event.php

session_start();
include 'db.php';

// Ensure faculty is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'faculty') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $participation_id = isset($_POST['participation_id']) ? intval($_POST['participation_id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';
    
    if ($participation_id <= 0 || !in_array($status, ['Verified', 'Rejected'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid input.']);
        exit();
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        $sql = "UPDATE event_participation SET status = ?, remarks = ?, verified_by = ?, verified_at = NOW() WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $verified_by = $_SESSION['username'];
        $stmt->bind_param("sssi", $status, $remarks, $verified_by, $participation_id);

        if (!$stmt->execute()) {
            throw new Exception('Error verifying event: ' . $stmt->error);
        }

        if ($stmt->affected_rows === 0) {
            throw new Exception('No records were updated. The participation record may not exist.');
        }

        $stmt->close();

        // If everything is successful, commit the transaction
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Event verification successful!']);
    } catch (Exception $e) {
        // An error occurred; rollback the transaction
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>