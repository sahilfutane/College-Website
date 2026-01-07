<?php
/**
 * Faculty Dashboard AJAX Handler
 * Handles AJAX requests for faculty dashboard operations
 */

// Start session and check authentication
session_start();
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Include necessary files
require_once 'db.php';
require_once 'faculty-functions.php';

// Set content type
header('Content-Type: application/json');

// Get action parameter
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_students':
            $students = getFacultyStudents($conn, $_SESSION['username']);
            echo json_encode(['success' => true, 'data' => $students]);
            break;
            
        case 'get_student_details':
            $student_id = intval($_GET['id'] ?? 0);
            if ($student_id <= 0) {
                echo json_encode(['error' => 'Invalid student ID']);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();
            $stmt->close();
            
            if ($student) {
                echo json_encode(['success' => true, 'data' => $student]);
            } else {
                echo json_encode(['error' => 'Student not found']);
            }
            break;
            
        case 'save_marks':
            // Validate input
            $student_id = intval($_POST['student_id'] ?? 0);
            $semester = intval($_POST['semester'] ?? 0);
            $marks = sanitizeInput($_POST['marks'] ?? '');
            $failed = isset($_POST['failed']) ? 1 : 0;
            $remarks = sanitizeInput($_POST['remarks'] ?? '');
            
            if ($student_id <= 0 || $semester < 1 || $semester > 6) {
                echo json_encode(['error' => 'Invalid input parameters']);
                exit();
            }
            
            // Check if student belongs to this faculty
            $stmt = $conn->prepare("
                SELECT s.id FROM students s 
                JOIN faculty f ON (
                    REPLACE(REPLACE(LOWER(f.subject), ' ', ''), '.', '') = 
                    REPLACE(REPLACE(LOWER(s.course), ' ', ''), '.', '')
                    AND LOWER(f.department) = LOWER(s.department)
                )
                WHERE s.id = ? AND f.username = ?
            ");
            $stmt->bind_param("is", $student_id, $_SESSION['username']);
            $stmt->execute();
            $result = $stmt->get_result();
            $valid = $result->fetch_assoc();
            $stmt->close();
            
            if (!$valid) {
                echo json_encode(['error' => 'Unauthorized access']);
                exit();
            }
            
            // Update marks
            $marks_col = "sem{$semester}_marks";
            $failed_col = "sem{$semester}_failed";
            $remarks_col = "sem{$semester}_remarks";
            
            $stmt = $conn->prepare("UPDATE students SET 
                $marks_col = ?, 
                $failed_col = ?, 
                $remarks_col = ? 
                WHERE id = ?");
            $stmt->bind_param("sisi", $marks, $failed, $remarks, $student_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Marks saved successfully']);
            } else {
                echo json_encode(['error' => 'Failed to save marks']);
            }
            $stmt->close();
            break;
            
        default:
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("AJAX Error: " . $e->getMessage());
    echo json_encode(['error' => 'An error occurred while processing your request']);
}

// Close connection
$conn->close();
?>
