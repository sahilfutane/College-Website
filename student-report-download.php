<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student-login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_prn = $_SESSION['student_prn'];

// Fetch student details from the database
$sql_student = "SELECT * FROM students WHERE id = ?";
$stmt_student = $conn->prepare($sql_student);
$stmt_student->bind_param("i", $student_id);
$stmt_student->execute();
$student_result = $stmt_student->get_result();
$student = $student_result->fetch_assoc();
$stmt_student->close();

if (!$student) {
    echo "Error: Student details not found.";
    exit();
}

// Fetch all event participation for the student
$sql_participation = "
    SELECT ep.status, ep.remarks, e.event_name, e.event_date
    FROM event_participation ep
    JOIN events e ON ep.event_id = e.event_id
    WHERE ep.student_id = ?
    ORDER BY e.event_date DESC";
$stmt_participation = $conn->prepare($sql_participation);
$stmt_participation->bind_param("i", $student_id);
$stmt_participation->execute();
$participation_result = $stmt_participation->get_result();
$events_participated = $participation_result->fetch_all(MYSQLI_ASSOC);
$stmt_participation->close();

// --- Generate the Report ---

// Set headers for download
header('Content-Type: application/vnd.ms-word');
header('Content-Disposition: attachment; filename="StudentReport-' . $student_prn . '.doc"');

// Generate the HTML content for the report
$report_content = "
<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        h1, h2 { color: #333; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        .section { margin-bottom: 25px; padding: 15px; border: 1px solid #ccc; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Student Report - " . htmlspecialchars($student['full_name']) . "</h1>
        <p><strong>Date Generated:</strong> " . date('F j, Y') . "</p>

        <div class='section'>
            <h2>Personal Information</h2>
            <table>
                <tr><th>PRN</th><td>" . htmlspecialchars($student_prn) . "</td></tr>
                <tr><th>Full Name</th><td>" . htmlspecialchars($student['full_name']) . "</td></tr>
                <tr><th>Course</th><td>" . htmlspecialchars($student['course']) . "</td></tr>
                <tr><th>Department</th><td>" . htmlspecialchars($student['department']) . "</td></tr>
                <tr><th>Admission Year</th><td>" . htmlspecialchars($student['year_of_admission']) . "</td></tr>
            </table>
        </div>

        <div class='section'>
            <h2>Academic Record</h2>
            <table>
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Marks / Grade</th>
                    </tr>
                </thead>
                <tbody>";
for ($i = 1; $i <= 6; $i++) {
    $marks = htmlspecialchars($student["sem{$i}_marks"] ?? '-');
    $report_content .= "
                    <tr>
                        <td>Semester $i</td>
                        <td>$marks</td>
                    </tr>";
}
$report_content .= "
                </tbody>
            </table>
        </div>

        <div class='section'>
            <h2>Event Participation</h2>";
if (!empty($events_participated)) {
    $report_content .= "
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>";
    foreach ($events_participated as $event) {
        $report_content .= "
                    <tr>
                        <td>" . htmlspecialchars($event['event_name']) . "</td>
                        <td>" . htmlspecialchars($event['event_date']) . "</td>
                        <td>" . htmlspecialchars($event['status']) . "</td>
                        <td>" . htmlspecialchars($event['remarks'] ?? '-') . "</td>
                    </tr>";
    }
    $report_content .= "
                </tbody>
            </table>";
} else {
    $report_content .= "<p>No events participated yet.</p>";
}
$report_content .= "
        </div>
    </div>
</body>
</html>";

echo $report_content;

$conn->close();
?>
