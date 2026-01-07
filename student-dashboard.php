<?php
session_start();
include 'db.php';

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
    session_unset();
    session_destroy();
    header("Location: student-login.php");
    exit();
}

// Calculations for Profile Overview
$current_year = date("Y");
$current_month = date("n");
$admission_year = $student['year_of_admission'];
$years_since_admission = $current_year - $admission_year;

$course_duration_status = "Graduated";
$expected_graduation_year = $admission_year + 3;

if ($years_since_admission === 0) {
    $course_duration_status = ($current_month >= 7) ? "1st Year, Semester 2" : "1st Year, Semester 1";
} elseif ($years_since_admission === 1) {
    $course_duration_status = ($current_month >= 7) ? "2nd Year, Semester 4" : "2nd Year, Semester 3";
} elseif ($years_since_admission === 2) {
    $course_duration_status = ($current_month >= 7) ? "3rd Year, Semester 6" : "3rd Year, Semester 5";
} elseif ($years_since_admission > 2) {
    if ($current_year > $expected_graduation_year || ($current_year == $expected_graduation_year && $current_month > 6)) {
        $course_duration_status = "Graduated";
    }
}

// Fetch all active events
$sql_events = "SELECT * FROM events WHERE status = 'Active' ORDER BY event_date DESC";
$stmt_events = $conn->prepare($sql_events);
$stmt_events->execute();
$events_result = $stmt_events->get_result();
$events = $events_result->fetch_all(MYSQLI_ASSOC);
$stmt_events->close();

// Fetch student's current participation status for all events
$sql_participation = "SELECT event_id, status FROM event_participation WHERE student_id = ?";
$stmt_participation = $conn->prepare($sql_participation);
$stmt_participation->bind_param("i", $student_id);
$stmt_participation->execute();
$participation_result = $stmt_participation->get_result();
$participation_status = [];
while ($row = $participation_result->fetch_assoc()) {
    $participation_status[$row['event_id']] = $row['status'];
}
$stmt_participation->close();

// Fetch active notices
$sql_notices = "SELECT * FROM notices WHERE is_active = 1 ORDER BY date_posted DESC";
$notices_result = $conn->query($sql_notices);
$notices = $notices_result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
    :root {
        --primary: #007bff;
        --secondary: #6c757d;
        --card: #fff;
        --bg: #f8f9fa;
        --muted: #6b7280;
    }
    body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; padding: 0; line-height: 1.5; font-size: 14px; color: #1f2937; }
    .topbar { background: #fff; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eef2f7; gap: 10px; }
    .topbar .brand { display: flex; gap: 12px; align-items: center; }
    .topbar h2 { font-size: 20px; font-weight: 600; margin: 0; }
    .topbar .actions { text-align: right; display: flex; gap: 15px; align-items: center; }
    .logout a { color: #dc3545; text-decoration: none; font-weight: 500; }
    .logout a:hover { text-decoration: underline; }
    .dashboard-container { display: flex; gap: 20px; padding: 25px; flex-wrap: wrap; }
    .sidebar { flex: 1; max-width: 350px; min-width: 300px; display: flex; flex-direction: column; gap: 20px; }
    .main-content { flex: 2; min-width: 400px; display: flex; flex-direction: column; gap: 20px; }
    .card { background: var(--card); border-radius: 10px; box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04); padding: 20px; border: 1px solid #eef2f7; }
    .card h3 { font-size: 18px; margin: 0 0 15px 0; color: #1f2937; }
    .profile-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px 10px; }
    .profile-details-grid div strong { display: block; font-size: 12px; color: var(--muted); }
    .profile-details-grid div span { display: block; font-weight: 500; }
    .academic-record-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px; text-align: center; }
    .academic-record-grid .sem-card { background: #f9fafb; border: 1px solid #eef2f7; border-radius: 6px; padding: 10px; }
    .academic-record-grid .sem-card h4 { font-size: 13px; margin: 0 0 5px 0; color: var(--muted); }
    .academic-record-grid .sem-card .marks { font-size: 16px; font-weight: bold; color: #1f2937; }
    .events-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .event-card { background: #f9fafb; border: 1px solid #eef2f7; border-radius: 8px; padding: 20px; position: relative; }
    .event-card h3 { font-size: 18px; margin: 0 0 10px 0; color: #1f2937; }
    .event-card .date { font-size: 13px; color: var(--muted); display: block; margin-bottom: 10px; }
    .event-card p { font-size: 14px; color: #4b5563; margin-bottom: 15px; }
    .event-card .btn-participate { background: #28a745; color: #fff; border: 0; padding: 10px 15px; border-radius: 6px; cursor: pointer; transition: background 0.2s ease; }
    .event-card .btn-participate:disabled { background: #e5e7eb; color: #e010cbff; cursor: not-allowed; }
    .notice-list { display: flex; flex-direction: column; gap: 10px; }
    .notice-card { background: #f9fafb; border: 1px solid #eef2f7; border-radius: 6px; padding: 15px; }
    .notice-card h4 { margin: 0 0 5px 0; font-size: 16px; color: #1f2937; }
    .notice-card p { margin: 0; font-size: 14px; color: #4b5563; }
    .notice-date { font-size: 11px; color: var(--muted); margin-top: 5px; }
    .btn-download-report {
        background: var(--secondary);
        color: #fff;
        border: 0;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        transition: background-color 0.2s ease;
    }
    .btn-download-report:hover { background: #5c636a; }
    @media (max-width: 768px) {
        .dashboard-container { flex-direction: column; padding: 15px; }
        .sidebar, .main-content { max-width: 100%; min-width: auto; }
        .profile-details-grid { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <i class="fa-solid fa-graduation-cap" style="font-size:28px;color:var(--primary)"></i>
        <div>
            <h2>Student Dashboard</h2>
            <div class="small-muted">Welcome, <strong><?= htmlspecialchars($student['full_name']) ?></strong> | PRN: <strong><?= htmlspecialchars($student_prn) ?></strong></div>
        </div>
    </div>
    <div class="actions">
        <a href="student-report-download.php" class="btn-download-report">
            <i class="fa-solid fa-download"></i> Download Report
        </a>
        <div class="logout"><a href="student-logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
    </div>
</header>

<div class="dashboard-container">
    <div class="sidebar">
        <!-- Profile Overview Section -->
        <div class="card profile-section">
            <h3>Profile Overview</h3>
            <div class="profile-details-grid">
                <div><strong>PRN</strong><span><?= htmlspecialchars($student_prn) ?></span></div>
                <div><strong>Course</strong><span><?= htmlspecialchars($student['course']) ?></span></div>
                <div><strong>Department</strong><span><?= htmlspecialchars($student['department']) ?></span></div>
                <div><strong>Admission Year</strong><span><?= htmlspecialchars($student['year_of_admission']) ?></span></div>
                <div><strong>Expected Graduation</strong><span><?= htmlspecialchars($expected_graduation_year) ?></span></div>
                <div><strong>Course Status</strong><span><?= htmlspecialchars($course_duration_status) ?></span></div>
            </div>
        </div>

        <!-- Notices Section -->
        <div class="card notices-section">
            <h3>Latest Notices</h3>
            <div class="notice-list">
                <?php if (count($notices) > 0): ?>
                    <?php foreach ($notices as $notice): ?>
                        <div class="notice-card">
                            <h4><?= htmlspecialchars($notice['title']) ?></h4>
                            <?php if (isset($notice['description']) && !empty($notice['description'])): ?>
                                <p><?= nl2br(htmlspecialchars($notice['description'])) ?></p>
                            <?php endif; ?>
                            <div class="notice-date"><i class="fa-solid fa-calendar-alt"></i> <?= date('F j, Y', strtotime($notice['date_posted'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; color: var(--muted);">No active notices at the moment.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- Academic Record Section -->
        <div class="card academic-section">
            <h3>Academic Record</h3>
            <div class="academic-record-grid">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                <div class="sem-card">
                    <h4>Semester <?= $i ?></h4>
                    <span class="marks"><?= htmlspecialchars($student["sem{$i}_marks"] ?? '-') ?></span>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Event Participation Section -->
        <div class="card event-participation-section">
            <h3>Available Events</h3>
            <div class="events-container">
                <?php foreach ($events as $event):
                    $event_id = $event['event_id'];
                    $status = isset($participation_status[$event_id]) ? $participation_status[$event_id] : null;
                ?>
                <div class="event-card">
                    <h3><?= htmlspecialchars($event['event_name']) ?></h3>
                    <span class="date"><i class="fa-solid fa-calendar-alt"></i> <?= htmlspecialchars($event['event_date']) ?></span>
                    <p><?= nl2br(htmlspecialchars($event['event_desc'])) ?></p>

                    <?php if ($status == 'Pending'): ?>
                        <button class="btn-participate" disabled style="background:#0d6efd;"><i class="fa-solid fa-hourglass-half"></i> Request Sent</button>
                    <?php elseif ($status == 'Verified'): ?>
                        <button class="btn-participate" style="background:#10b981" disabled><i class="fa-solid fa-check-circle"></i> Participation Verified</button>
                    <?php elseif ($status == 'Rejected'): ?>
                        <button class="btn-participate" style="background:#dc3545" disabled><i class="fa-solid fa-times-circle"></i> Participation Rejected</button>
                    <?php else: ?>
                        <button class="btn-participate participate-btn" data-event-id="<?= $event_id ?>"><i class="fa-solid fa-plus-circle"></i> Participate</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $(".participate-btn").on("click", function() {
        const eventId = $(this).data("event-id");
        const button = $(this);
        const originalText = button.html();

        // Using a custom modal instead of alert/confirm
        // This is a simple example, you would need to create a modal HTML structure
        const confirmParticipation = window.confirm("Are you sure you want to request participation for this event?");

        if (confirmParticipation) {
            $.ajax({
                url: "student-participate-event.php",
                type: "POST",
                dataType: "json", // Expect JSON response
                data: { event_id: eventId },
                beforeSend: function() {
                    button.prop("disabled", true).text("Sending...");
                },
                success: function(response) {
                    if (response.success) {
                        button.css("background", "#0d6efd").html('<i class="fa-solid fa-hourglass-half"></i> Request Sent');
                    } else {
                        // Use a custom message box or alert for errors
                        window.alert("Error: " + response.message);
                        button.prop("disabled", false).html(originalText);
                    }
                },
                error: function(xhr, status, error) {
                    // Use a custom message box or alert for errors
                    window.alert("An error occurred. Please try again.");
                    button.prop("disabled", false).html(originalText);
                }
            });
        }
    });
});
</script>

</body>
</html>
<?php
$conn->close();
?>
