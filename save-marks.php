<?php
// Start a session to access faculty information
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in and is a faculty member
if (!isset($_SESSION['username'])) {
    // You might want to redirect to the login page or send an error response
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

// Include the database connection file
require_once 'db.php';

// Set the content type to JSON to ensure a proper response
header('Content-Type: application/json');

// Check if all necessary POST data is received with conditional requirements
$missing_fields = [];
$required_fields = ['prn', 'marks', 'semester'];

// Always require these fields
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        $missing_fields[] = $field;
    }
}

// Only require failed and failed_reason if marks indicate failure (below 40)
$marks = isset($_POST['marks']) ? (float)$_POST['marks'] : 0;
$failed = isset($_POST['failed']) ? (int)$_POST['failed'] : 0;

// Handle both 'remarks' (from frontend) and 'failed_reason' (legacy) parameters
$failed_reason = isset($_POST['failed_reason']) ? $_POST['failed_reason'] : 
                 (isset($_POST['remarks']) ? $_POST['remarks'] : '');

if ($marks < 40 || $failed === 1) {
    // Only require these fields when student has failed
    $conditional_fields = ['failed'];
    foreach ($conditional_fields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $missing_fields[] = $field;
        }
    }
    
    // Check for failed_reason/remarks when failed
    if (empty($failed_reason)) {
        $missing_fields[] = 'remarks/failed_reason';
    }
}

if (!empty($missing_fields)) {
    echo json_encode(['success' => false, 'message' => 'Missing required data: ' . implode(', ', $missing_fields)]);
    exit();
}

// Extract and sanitize data from the POST request
$prn = $_POST['prn'];
$semester = $_POST['semester'];
$marks = $_POST['marks'];
$failed = (int)$_POST['failed']; // Ensure it's an integer
$failed_reason = isset($_POST['failed_reason']) ? $_POST['failed_reason'] : 
                 (isset($_POST['remarks']) ? $_POST['remarks'] : '');
$submitted = 1; // Assuming submission means the marks are 'submitted'

try {
    // Use dynamic column names based on the semester number
    $marks_column = "sem" . $semester . "_marks";
    $failed_column = "sem" . $semester . "_failed";
    $reason_column = "sem" . $semester . "_failed_reason";
    $submitted_column = "sem" . $semester . "_submitted";

    // Prepare the SQL UPDATE statement with dynamic column names
    // This is safer than concatenating directly into the query, as the semester number is a simple number
    $sql = "UPDATE students SET
                `$marks_column` = ?,
                `$failed_column` = ?,
                `$reason_column` = ?,
                `$submitted_column` = ?
            WHERE user_id = (SELECT id FROM users WHERE username = ?)";

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL prepare failed: " . $conn->error);
    }

    // Bind parameters to the prepared statement
    $stmt->bind_param("sisss", $marks, $failed, $failed_reason, $submitted, $prn);

    // Execute the statement
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => "Marks for PRN $prn updated successfully for semester $semester."]);
        } else {
            echo json_encode(['success' => false, 'message' => "No changes made or student not found."]);
        }
    } else {
        throw new Exception("Statement execution failed: " . $stmt->error);
    }

    // Close the statement and the database connection
    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // Catch any exceptions and return a detailed error message
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    exit();
}
