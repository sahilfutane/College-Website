<?php
// faculty-dashboard-events.php - Updated faculty dashboard with event verification
session_start();

// Check if faculty is logged in
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'faculty') {
    header("Location: faculty-login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get faculty details
$username = $_SESSION['username'];
$sql = "SELECT id, department, subject FROM faculty WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$faculty = $res->fetch_assoc();
$stmt->close();

if (!$faculty) {
    echo "Faculty record not found.";
    exit();
}

// Modify the SQL query to get students with pending verification requests
$sql_students = "
    SELECT
        s.id,
        u.username as prn,
        s.first_name,
        s.surname,
        s.full_name,
        s.father_name,
        s.mother_name,
        s.dob,
        s.gender,
        s.religion,
        s.caste_category,
        s.address_line,
        s.city,
        s.tehsil,
        s.district,
        s.state,
        s.pincode,
        s.aadhaar,
        s.department,
        s.course,
        s.year_of_admission,
        s.status,
        (SELECT COUNT(*) FROM event_participation ep WHERE ep.student_id = s.id AND ep.status = 'Pending') as pending_count
    FROM students s
    JOIN users u ON s.user_id = u.id
    JOIN faculty f ON (
            REPLACE(REPLACE(LOWER(f.subject),' ',''),'.','') = REPLACE(REPLACE(LOWER(s.course),' ',''),'.','')
            AND LOWER(f.department) = LOWER(s.department)
        )
    WHERE f.username = ?
    ORDER BY s.full_name ASC
";
$stmt_students = $conn->prepare($sql_students);
$stmt_students->bind_param("s", $username);
$stmt_students->execute();
$students_result = $stmt_students->get_result();

// Get active events for dropdown
$sql_events = "SELECT id, event_name, event_type, event_date FROM events WHERE status = 'active' ORDER BY event_date ASC";
$events_result = $conn->query($sql_events);
$events = [];
while ($row = $events_result->fetch_assoc()) {
    $events[] = $row;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Faculty Dashboard - Event Verification</title>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    :root{
        --primary:#0a58ca;
        --accent:#00a86b;
        --muted:#6b7280;
        --bg:#f4f6f9;
        --card:#ffffff;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:"Segoe UI", Roboto, Arial, sans-serif;background:var(--bg);color:#222;padding:18px;}
    header.topbar{display:flex;gap:12px;align-items:center;justify-content:space-between;margin-bottom:18px;}
    .brand{display:flex;gap:12px;align-items:center;}
    .brand h2{margin:0;color:var(--primary);font-size:20px}
    .small-muted{color:var(--muted);font-size:13px;}
    .logout a{display:inline-block;background:#dc3545;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;font-weight:600;}
    .card{background:var(--card);padding:14px;border-radius:10px;box-shadow:0 6px 18px rgba(15,23,42,0.06);margin-bottom:18px;}
    .toolbar{display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap;}
    .search-wrap{display:flex;gap:8px;align-items:center;}
    .search-wrap input{padding:10px 12px;border-radius:8px;border:1px solid #d1d5db;min-width:260px;}
    .search-wrap button{padding:9px 12px;border-radius:6px;border:1px solid #ccc;background:#f1f1f1;cursor:pointer;}
    .filters{display:flex;gap:8px;align-items:center;}
    table.students{width:100%;border-collapse:collapse;margin-top:12px;overflow:hidden;border-radius:8px;}
    table.students thead th{padding:12px;background:linear-gradient(90deg,var(--primary),#0062ff);color:#fff;font-weight:600;position:sticky;top:0;z-index:2;font-size:13px;text-align:left;}
    table.students tbody tr{background:var(--card);transition:transform .18s ease, box-shadow .18s ease;border-bottom:1px solid #eef2f7;}
    table.students tbody tr:hover{transform:translateY(-3px);box-shadow:0 8px 18px rgba(15,23,42,0.06);}
    table.students td{padding:10px 12px;font-size:14px;color:#111827;}
    .badge{display:inline-block;padding:6px 8px;border-radius:999px;font-size:12px;color:#fff;}
    .badge.active{background:var(--accent);}
    .badge.graduated{background:#6f42c1;}
    .actions-td button{margin-right:6px;padding:8px 10px;border-radius:7px;border:0;cursor:pointer;position:relative;}
    .btn-verify{background:#f59e0b;color:#fff;}
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #dc3545;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    /* Modal */
    .modal-backdrop{display:none;position:fixed;inset:0;background:rgba(2,6,23,0.6);z-index:999;align-items:center;justify-content:center;padding:20px;}
    .modal{background:#fff;width:100%;max-width:720px;border-radius:10px;padding:18px;box-shadow:0 12px 32px rgba(2,6,23,0.3);}
    .modal .modal-header{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px;}
    .modal .modal-body{max-height:60vh;overflow:auto;}
    .modal .modal-footer{text-align:right;margin-top:12px;}
    .close-btn{background:#e5e7eb;border:0;padding:8px 10px;border-radius:6px;cursor:pointer;}
    .event-select{width:100%;padding:10px;border-radius:8px;border:1px solid #d1d5db;margin-bottom:10px;}
    .no-events-message {
        text-align: center;
        padding: 20px;
        color: var(--muted);
        font-style: italic;
    }
</style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <i class="fa-solid fa-chalkboard-user" style="font-size:28px;color:var(--primary)"></i>
        <div>
            <h2>Faculty Dashboard - Event Verification</h2>
            <div class="small-muted">Logged in as: <strong><?= htmlspecialchars($username) ?></strong> — Subject: <strong><?= htmlspecialchars($faculty['subject']) ?></strong></div>
        </div>
    </div>
    <div class="actions">
        <div class="logout"><a href="faculty-logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
    </div>
</header>

<div class="card">
    <div class="toolbar">
        <div class="search-wrap">
            <input id="searchInput" placeholder="Search by name / PRN / Aadhaar..." />
            <button id="clearSearch" title="Clear"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </div>

    <table class="students">
        <thead>
            <tr>
                <th>PRN</th>
                <th>Name</th>
                <th>Course</th>
                <th>Department</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="studentsTable">
        <?php while ($stu = $students_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($stu['prn']) ?></td>
                <td><?= htmlspecialchars($stu['full_name']) ?></td>
                <td><?= htmlspecialchars($stu['course']) ?></td>
                <td><?= htmlspecialchars($stu['department']) ?></td>
                <td><span class="badge <?= strtolower($stu['status']) ?>"><?= ucfirst($stu['status']) ?></span></td>
                <td class="actions-td">
                    <button class="btn-verify" data-id="<?= $stu['id'] ?>" data-name="<?= htmlspecialchars($stu['full_name']) ?>">
                        Verify
                        <?= ($stu['pending_count'] > 0 ? "<span class='notification-badge'>{$stu['pending_count']}</span>" : "") ?>
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Verify Modal -->
<div class="modal-backdrop" id="verifyModalBackdrop">
    <div class="modal">
        <div class="modal-header">
            <h3>Verify Student for Event</h3>
            <button class="close-btn" id="closeModal"><i class="fa-solid fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id="verifyForm" method="POST" action="verify-event.php">
                <input type="hidden" name="student_id" id="studentIdField">
                <p id="studentNameLabel"></p>

                <select id="eventSelect" name="event_id" class="event-select" required>
                    <option value="">-- Select Event --</option>
                </select>

                <div class="modal-footer">
                    <button type="submit" style="background:var(--accent);color:#fff;padding:8px 12px;border:0;border-radius:6px;">Verify</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(function(){
    // Search filter
    $("#searchInput").on("input", function(){
        let val = $(this).val().toLowerCase();
        $("#studentsTable tr").each(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
        });
    });
    $("#clearSearch").on("click", function(){
        $("#searchInput").val("").trigger("input");
    });

    // Open modal and load pending events only
    $(".btn-verify").on("click", function(){
        let sid = $(this).data("id");
        let name = $(this).data("name");
        $("#studentIdField").val(sid);
        $("#studentNameLabel").text("Verifying: " + name);

        // Load only pending events for this student
        $.getJSON('get-pending-events.php', {student_id: sid}, function(data){
            let options = '<option value="">-- Select Pending Event --</option>';
            
            if (data.error) {
                options = '<option value="">Error loading events</option>';
            } else if (data.length === 0) {
                options = '<option value="">No pending verification requests</option>';
            } else {
                data.forEach(function(event){
                    options += `<option value="${event.participation_id}" data-event-id="${event.event_id}">${event.event_name} (${event.event_date}) - ${event.event_type}</option>`;
                });
            }
            
            $("#eventSelect").html(options);
            
            // Show message if no pending events
            if (data.length === 0) {
                if (!$('.no-events-message').length) {
                    $("#eventSelect").after('<div class="no-events-message">This student has no pending event verification requests.</div>');
                }
            } else {
                $('.no-events-message').remove();
            }
        });

        $("#verifyModalBackdrop").fadeIn();
    });

    // Close modal
    $("#closeModal").on("click", function(){
        $("#verifyModalBackdrop").fadeOut();
        $('.no-events-message').remove();
    });

    // Handle form submission for verification
    $("#verifyForm").on("submit", function(e) {
        e.preventDefault();
        
        const participationId = $("#eventSelect").val();
        const studentId = $("#studentIdField").val();
        
        if (!participationId || participationId === "") {
            alert("Please select an event to verify");
            return;
        }

        $.ajax({
            url: 'verify-event.php',
            type: 'POST',
            data: {
                participation_id: participationId,
                status: 'Verified',
                remarks: 'Verified by faculty'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert("Event verified successfully!");
                    $("#verifyModalBackdrop").fadeOut();
                    
                    // Update the notification badge
                    const verifyButton = $(`.btn-verify[data-id="${studentId}"]`);
                    const badge = verifyButton.find('.notification-badge');
                    
                    if (badge.length) {
                        const count = parseInt(badge.text()) - 1;
                        if (count > 0) {
                            badge.text(count);
                        } else {
                            badge.remove();
                        }
                    }
                    
                    // Clear form
                    $("#eventSelect").html('<option value="">-- Select Pending Event --</option>');
                    $('.no-events-message').remove();
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function() {
                alert("Error processing verification request");
            }
        });
    });

    // Close modal when clicking backdrop
    $("#verifyModalBackdrop").on("click", function(e) {
        if (e.target === this) {
            $("#verifyModalBackdrop").fadeOut();
            $('.no-events-message').remove();
        }
    });
});
</script>
</body>
</html>