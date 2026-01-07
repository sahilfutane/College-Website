<?php
session_start();

// 1) Prevent browsers (and proxies) from caching this page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 2) If admin is not logged in, redirect immediately
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - SPK College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }
    header {
      background-color: #003366;
      color: #fff;
      padding: 15px 20px;
      text-align: center;
    }
    h1 { margin: 0; }
    .dashboard-container {
      padding: 20px;
      max-width: 1000px;
      margin: auto;
    }
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      text-align: center;
      transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-5px); }
    .card h3 { margin-bottom: 10px; color: #003366; }
    .card a {
      display: inline-block;
      padding: 10px 20px;
      background-color: #003366;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
    .card a:hover { background-color: #002244; }
    @media screen and (max-width: 600px) {
      .card { padding: 20px; }
    }
  </style>
</head>
<body>

  <header>
    <h1>Admin Dashboard</h1>
    <p>Welcome, Admin!</p>
  </header>

  <div class="dashboard-container">
    <div class="card-grid">

      
      <div class="card">
        <h3>Manage Faculty List</h3>
        <a href="manage-faculty.php" title="See all HODs">📋 View</a>
      </div>
  
      <div class="card">
        <h3>Manage Students</h3>
        <a href="manage-students.php" title="Add/edit student records">👥 Manage</a>
      </div>

      <div class="card">
        <h3>Manage Homepage Content</h3>
        <a href="manage-homepage-content.php" title="Manage notices, achievements, and upcoming events">📝 Manage</a>
      </div>

      <div class="card">
        <h3>Logout</h3>
        <a href="logout.php" title="Sign out">🚪 Logout</a>
      </div>

    </div>
  </div>

  <!-- 3) Prevent Back/Forward from reloading a protected page -->
  <script>
  window.addEventListener('pageshow', function(event) {
    // If loaded from back/forward cache...
    if (event.persisted 
        || (performance.getEntriesByType('navigation')[0]||{}).type === 'back_forward') {
      // Reload the page so PHP re-checks the session
      location.reload();
    }
  });
</script>


</body>
</html>
