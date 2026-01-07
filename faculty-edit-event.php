<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: faculty-login.php");
    exit();
}

$faculty_username = $_SESSION['username'];
$sql = "SELECT id, subject FROM faculty WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $faculty_username);
$stmt->execute();
$faculty_result = $stmt->get_result();
$faculty = $faculty_result->fetch_assoc();
$stmt->close();

if (!$faculty) {
    session_unset();
    session_destroy();
    header("Location: faculty-login.php");
    exit();
}
$faculty_id = $faculty['id'];
$username = $faculty_username;

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($event_id <= 0) {
    header("Location: faculty-events.php");
    exit();
}

// Fetch event details
$event_sql = "SELECT * FROM events WHERE event_id = ? AND faculty_id = ?";
$event_stmt = $conn->prepare($event_sql);
$event_stmt->bind_param("ii", $event_id, $faculty_id);
$event_stmt->execute();
$event_result = $event_stmt->get_result();
$event = $event_result->fetch_assoc();
$event_stmt->close();

if (!$event) {
    header("Location: faculty-events.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $event_desc = $_POST['event_desc'];
    $status = $_POST['status'];
    $update_sql = "UPDATE events SET event_name = ?, event_date = ?, event_desc = ?, status = ? WHERE event_id = ? AND faculty_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssii", $event_name, $event_date, $event_desc, $status, $event_id, $faculty_id);
    $update_stmt->execute();
    $update_stmt->close();

    header("Location: faculty-events.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root{
      --primary:#007bff;
      --secondary:#6c757d;
      --card:#fff;
      --bg:#f8f9fa;
      --muted:#6b7280;
    }
    body{ font-family:'Inter',sans-serif; background:var(--bg); margin:0; padding:0; line-height:1.5; font-size:14px; color:#1f2937; }
    .small-muted{ font-size:12px; color:var(--muted); }
    .topbar{ background:#fff; padding:15px 25px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eef2f7; gap:10px; }
    .topbar .brand{ display:flex; gap:12px; align-items:center; }
    .topbar h2{ font-size:20px; font-weight:600; margin:0; }
    .topbar .actions{ text-align:right; display:flex; gap:15px; align-items:center; }
    .logout a{ color:#dc3545; text-decoration:none; font-weight:500; }
    .logout a:hover{ text-decoration:underline; }
    .topbar .actions .nav-link{ text-decoration:none; color:var(--primary); font-weight:600; }
    .topbar .actions .nav-link:hover{ text-decoration:underline; }

    .card{
      background:var(--card);
      border-radius:10px;
      box-shadow:0 6px 16px rgba(15,23,42,0.04);
      margin:25px;
      padding:20px;
      border:1px solid #eef2f7;
      max-width:600px;
      margin-left:auto;
      margin-right:auto;
    }
    .form-group{ margin-bottom:15px; }
    .form-group label{ display:block; font-weight:600; margin-bottom:5px; }
    .form-group input[type="text"], .form-group input[type="date"], .form-group textarea, .form-group select{
      width:100%;
      padding:10px;
      border-radius:6px;
      border:1px solid #d1d5db;
      font-size:14px;
    }
    .btn-submit{ background:var(--primary); color:#fff; padding:10px 15px; border-radius:6px; border:0; cursor:pointer; }
    </style>
</head>
<body>
    <header class="topbar">
      <div class="brand">
        <i class="fa-solid fa-chalkboard-user" style="font-size:28px;color:var(--primary)"></i>
        <div>
          <h2>Faculty Dashboard</h2>
          <div class="small-muted">Logged in as: <strong><?= htmlspecialchars($username) ?></strong></div>
        </div>
      </div>
      <div class="actions">
        <a href="faculty-dashboard.php" class="nav-link"><i class="fa-solid fa-home"></i> Home</a>
        <a href="faculty-events.php" class="nav-link"><i class="fa-solid fa-calendar-alt"></i> Events</a>
        <div class="logout"><a href="faculty-logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
      </div>
    </header>

    <div class="card">
        <h3>Edit Event</h3>
        <form method="POST" action="faculty-edit-event.php?id=<?= $event['event_id'] ?>">
            <div class="form-group">
                <label for="event_name">Event Name:</label>
                <input type="text" name="event_name" value="<?= htmlspecialchars($event['event_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="event_date">Event Date:</label>
                <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="event_desc">Event Description:</label>
                <textarea name="event_desc" rows="4" required><?= htmlspecialchars($event['event_desc']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" required>
                    <option value="Active" <?= $event['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= $event['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
<?php
$conn->close();
?>
