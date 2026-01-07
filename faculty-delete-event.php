<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: faculty-login.php");
    exit();
}

$faculty_username = $_SESSION['username'];
$sql = "SELECT id FROM faculty WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $faculty_username);
$stmt->execute();
$faculty_result = $stmt->get_result();
$faculty = $faculty_result->fetch_assoc();
$stmt->close();

if (!$faculty) {
    header("Location: faculty-dashboard.php");
    exit();
}

$faculty_id = $faculty['id'];
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($event_id > 0) {
    // Delete event only if it belongs to the logged-in faculty
    $delete_sql = "DELETE FROM events WHERE event_id = ? AND faculty_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("ii", $event_id, $faculty_id);
    $delete_stmt->execute();
    $delete_stmt->close();
}

$conn->close();
header("Location: faculty-events.php");
exit();
?>
