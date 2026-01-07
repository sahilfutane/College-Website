<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}

// Accept GET parameter instead of POST
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage-students.php?message=Invalid request&type=error");
    exit();
}

$student_id = (int) $_GET['id'];

// Database Connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = false;
$error_message = "";

// Start transaction
$conn->begin_transaction();

try {
    // 1. Get linked user_id from students table
    $get_user_stmt = $conn->prepare("SELECT user_id FROM students WHERE id = ?");
    $get_user_stmt->bind_param("i", $student_id);
    $get_user_stmt->execute();
    $result = $get_user_stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Student not found!");
    }

    $user_data = $result->fetch_assoc();
    $user_id = $user_data['user_id'];
    $get_user_stmt->close();

    // 2. Delete from students table
    $delete_student_stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $delete_student_stmt->bind_param("i", $student_id);
    if (!$delete_student_stmt->execute()) {
        throw new Exception("Error deleting student record: " . $delete_student_stmt->error);
    }
    if ($delete_student_stmt->affected_rows === 0) {
        throw new Exception("No student record found to delete!");
    }
    $delete_student_stmt->close();

    // 3. Delete from users table
    $delete_user_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $delete_user_stmt->bind_param("i", $user_id);
    if (!$delete_user_stmt->execute()) {
        throw new Exception("Error deleting user record: " . $delete_user_stmt->error);
    }
    $delete_user_stmt->close();

    // 4. Commit transaction
    $conn->commit();
    $success = true;

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    $error_message = $e->getMessage();
}

$conn->close();

// Redirect with message
if ($success) {
    header("Location: manage-students.php?message=" . urlencode("Student deleted successfully") . "&type=success");
} else {
    header("Location: manage-students.php?message=" . urlencode($error_message) . "&type=error");
}
exit();
?>
