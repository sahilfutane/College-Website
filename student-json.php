<?php
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a faculty member is logged in
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access or not logged in.']);
    exit();
}

// Include the database connection
include 'db.php';

$faculty_username = $_SESSION['username'];
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id === 0) {
    // Case 1: No student ID provided, fetch all students for the dashboard.
    // This query retrieves all students authorized to be seen by the logged-in faculty.
    $sql = "
        SELECT 
            s.*, u.username as prn
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN faculty f ON (
            REPLACE(REPLACE(LOWER(f.subject), ' ', ''), '.', '') = REPLACE(REPLACE(LOWER(s.course), ' ', ''), '.', '')
            AND LOWER(f.department) = LOWER(s.department)
        )
        WHERE f.username = ?
        ORDER BY s.roll_no ASC
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Database query preparation failed.']);
        exit();
    }
    
    $stmt->bind_param("s", $faculty_username);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);

    if ($students) {
        header('Content-Type: application/json');
        echo json_encode($students);
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'No students found or unauthorized access.']);
    }

} else {
    // Case 2: A specific student ID is provided, fetch a single student's details.
    $sql = "
        SELECT 
            s.*, u.username as prn
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN faculty f ON (
            REPLACE(REPLACE(LOWER(f.subject), ' ', ''), '.', '') = REPLACE(REPLACE(LOWER(s.course), ' ', ''), '.', '')
            AND LOWER(f.department) = LOWER(s.department)
        )
        WHERE s.id = ? AND f.username = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Database query preparation failed.']);
        exit();
    }

    $stmt->bind_param("is", $student_id, $faculty_username);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if ($student) {
        header('Content-Type: application/json');
        echo json_encode($student);
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized access or student not found.']);
    }
}

$stmt->close();
$conn->close();
?>
