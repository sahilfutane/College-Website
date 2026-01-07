<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student ID from session
$prn = $_SESSION['username'] ?? '';
if (empty($prn)) {
    echo json_encode(["error" => "Student not logged in"]);
    exit();
}

// Get student ID from PRN
$sql_student = "SELECT s.id, s.year_of_admission, s.course FROM students s JOIN users u ON s.user_id = u.id WHERE u.username = ?";
$stmt_student = $conn->prepare($sql_student);
$stmt_student->bind_param("s", $prn);
$stmt_student->execute();
$result_student = $stmt_student->get_result();
$student = $result_student->fetch_assoc();

if (!$student) {
    echo json_encode(["error" => "Student not found"]);
    exit();
}

$student_id = $student['id'];
$admission_year = $student['year_of_admission'];
$course = $student['course'];

// Calculate current semester based on admission year
$current_year = date('Y');
$year_diff = $current_year - $admission_year;

// Determine current semester based on year difference
if ($year_diff == 0) {
    $current_semester = "Sem1";
} elseif ($year_diff == 1) {
    $current_semester = "Sem2";
} elseif ($year_diff == 2) {
    $current_semester = "Sem3";
} elseif ($year_diff == 3) {
    $current_semester = "Sem4";
} elseif ($year_diff == 4) {
    $current_semester = "Sem5";
} else {
    $current_semester = "Sem6";
}

// Get all marks for this student
$sql_marks = "SELECT * FROM student_marks WHERE student_id = ? ORDER BY semester ASC";
$stmt_marks = $conn->prepare($sql_marks);
$stmt_marks->bind_param("i", $student_id);
$stmt_marks->execute();
$result_marks = $stmt_marks->get_result();

$marks = [];
while ($row = $result_marks->fetch_assoc()) {
    $marks[] = $row;
}

// Calculate overall progress
$total_semesters = 6;
$completed_semesters = count($marks);
$progress_percentage = ($completed_semesters / $total_semesters) * 100;

// Prepare response
$response = [
    "student_id" => $student_id,
    "admission_year" => $admission_year,
    "current_semester" => $current_semester,
    "course" => $course,
    "marks" => $marks,
    "progress" => [
        "completed_semesters" => $completed_semesters,
        "total_semesters" => $total_semesters,
        "progress_percentage" => round($progress_percentage, 2)
    ]
];

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);

// Close connections
$stmt_student->close();
$stmt_marks->close();
$conn->close();
?>
