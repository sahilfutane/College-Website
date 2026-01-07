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

$events_sql = "SELECT * FROM events WHERE faculty_id = ?";
$events_stmt = $conn->prepare($events_sql);
$events_stmt->bind_param("i", $faculty_id);
$events_stmt->execute();
$events_result = $events_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events</title>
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
    }
    .card .header{ display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
    .btn{ padding:8px 12px; border-radius:6px; font-weight:500; text-decoration:none; display:inline-block; transition:background .2s ease; border:0; cursor:pointer; }
    .btn-primary{ background:var(--primary); color:#fff; }
    .btn-primary:hover{ background:#0056b3; }
    .btn-edit{ background:#0d6efd; color:#fff; }
    .btn-delete{ background:#dc3545; color:#fff; }
    .btn-edit:hover{ opacity:0.85; }
    .btn-delete:hover{ opacity:0.85; }

    table.events{
      width:100%;
      border-collapse:collapse;
      overflow:hidden;
      border-radius:8px;
      border:1px solid #eef2f7;
    }
    table.events thead th{
      text-align:left;
      padding:12px;
      background:linear-gradient(90deg,var(--primary),#0062ff);
      color:#fff;
      font-weight:600;
      position:sticky;
      top:0;
      z-index:2;
      font-size:13px;
    }
    table.events tbody tr{
      background:var(--card);
      transition:transform .18s ease, box-shadow .18s ease;
      border-bottom:1px solid #eef2f7;
    }
    table.events tbody tr:last-child{ border-bottom:0; }
    table.events tbody tr:hover{
      transform:translateY(-3px);
      box-shadow:0 8px 18px rgba(15,23,42,0.06);
    }
    table.events td{ padding:12px; font-size:13px; }
    .status-badge{ display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; color:#fff; }
    .status-badge.Active{ background:#10b981; }
    .status-badge.Inactive{ background:#dc3545; }
    .actions-td a, .actions-td button{ padding:6px 9px; margin:2px; font-size:11px; }

    /* responsive */
    @media (max-width:700px){
      table.events thead{ display:none; }
      table.events tbody tr{ display:block; margin-bottom:12px; }
      table.events tbody td{ display:flex; justify-content:space-between; padding:10px; }
      table.events tbody td::before{ font-weight:600; color:var(--muted); margin-right:8px; }
    }
    </style>
</head>
<body>
    <header class="topbar">
      <div class="brand">
        <i class="fa-solid fa-chalkboard-user" style="font-size:28px;color:var(--primary)"></i>
        <div>
          <h2>Faculty Dashboard</h2>
          <div class="small-muted">Logged in as: <strong><?= htmlspecialchars($username) ?></strong> — Subject: <strong><?= htmlspecialchars($faculty['subject']) ?></strong></div>
        </div>
      </div>
      <div class="actions">
        <a href="faculty-dashboard.php" class="nav-link"><i class="fa-solid fa-home"></i> Home</a>
        <div class="logout"><a href="faculty-logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
      </div>
    </header>

    <div class="card">
        <div class="header">
            <h3>My Events</h3>
            <a href="faculty-add-event.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Event</a>
        </div>
        <table class="events">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($event = $events_result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($event['event_name']) ?></td>
                    <td><?= htmlspecialchars($event['event_date']) ?></td>
                    <td><?= htmlspecialchars(substr($event['event_desc'], 0, 100)) . (strlen($event['event_desc']) > 100 ? '...' : '') ?></td>
                    <td><span class="status-badge <?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars($event['status']) ?></span></td>
                    <td class="actions-td">
                        <a href="faculty-edit-event.php?id=<?= $event['event_id'] ?>" class="btn btn-edit"><i class="fa-solid fa-edit"></i> Edit</a>
                        <button class="btn btn-delete" onclick="if(confirm('Are you sure you want to delete this event?')) { window.location.href='faculty-delete-event.php?id=<?= $event['event_id'] ?>'; }"><i class="fa-solid fa-trash-alt"></i> Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$events_stmt->close();
$conn->close();
?>
