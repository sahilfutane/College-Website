<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the new centralized database connection file
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: faculty-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data and sanitize
    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_NUMBER_INT);
    $participation_id = filter_input(INPUT_POST, 'event_to_verify', FILTER_SANITIZE_NUMBER_INT);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
    $remarks = filter_input(INPUT_POST, 'remarks', FILTER_SANITIZE_STRING);

    if ($student_id && $participation_id && $status) {
        // Prepare SQL statement to update the event participation
        $sql = "UPDATE event_participation SET status = ?, remarks = ? WHERE id = ? AND student_id = ?";
        
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            // Bind parameters to the statement
            $stmt->bind_param("ssii", $status, $remarks, $participation_id, $student_id);

            // Execute the statement
            if ($stmt->execute()) {
                // Redirect back to the dashboard with a success message
                $_SESSION['success_message'] = "Event participation updated successfully!";
            } else {
                $_SESSION['error_message'] = "Error updating event participation: " . $stmt->error;
            }

            // Close statement
            $stmt->close();
        } else {
            $_SESSION['error_message'] = "Database query preparation failed.";
        }
    } else {
        $_SESSION['error_message'] = "Invalid data received. Please try again.";
    }

    // Redirect back to the faculty dashboard
    header("Location: faculty-dashboard.php");
    exit();
}
?>
