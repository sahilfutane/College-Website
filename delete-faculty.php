<?php
session_start();

// Prevent page caching (Very Important)
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$message_type = '';
$faculty_details = null;

// Handle deletion
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Faculty deleted successfully!";
        $message_type = "success";
        // Redirect to manage-faculty.php with success message
        header("Location: manage-faculty.php?message=" . urlencode($message) . "&type=success");
        exit();
    } else {
        $message = "Error deleting faculty: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// Get faculty details if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $faculty_details = $result->fetch_assoc();
    } else {
        $message = "Faculty member not found!";
        $message_type = "error";
    }
    $stmt->close();
}

// Get all faculty for listing
$all_faculty = $conn->query("SELECT * FROM faculty ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Delete Faculty - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
    }

    header {
      background-color: #003366;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .container {
      max-width: 1200px;
      margin: 30px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
    }

    h2 {
      color: #003366;
      margin-bottom: 20px;
      text-align: center;
    }

    /* Message styles */
    .message {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 5px;
      font-weight: bold;
      text-align: center;
    }

    .message.success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .message.error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .delete-form {
      background-color: #fff3cd;
      border: 1px solid #ffeaa7;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .delete-form h3 {
      color: #856404;
      margin-top: 0;
    }

    .faculty-info {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin: 15px 0;
    }

    .faculty-info p {
      margin: 5px 0;
    }

    .faculty-info strong {
      color: #003366;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #003366;
      color: white;
      position: sticky;
      top: 0;
    }

    .btn {
      padding: 8px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      margin: 0 2px;
      text-decoration: none;
      display: inline-block;
    }

    .delete-btn {
      background-color: #dc3545;
    }

    .delete-btn:hover {
      background-color: #c82333;
    }

    .cancel-btn {
      background-color: #6c757d;
    }

    .cancel-btn:hover {
      background-color: #545b62;
    }

    .confirm-btn {
      background-color: #dc3545;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .confirm-btn:hover {
      background-color: #c82333;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      color: #003366;
      text-decoration: none;
      font-weight: bold;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    .warning-text {
      color: #dc3545;
      font-size: 14px;
      font-style: italic;
      margin-top: 10px;
    }

    .button-group {
      text-align: center;
      margin-top: 20px;
    }

    .button-group .btn {
      margin: 0 10px;
      padding: 12px 20px;
    }

    @media screen and (max-width: 768px) {
      .container {
        margin: 10px;
        padding: 15px;
      }
      
      table {
        font-size: 14px;
      }
      
      th, td {
        padding: 8px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Delete Faculty</h1>
</header>

<div class="container">
  <h2>Faculty Deletion</h2>

  <!-- Display success/error messages -->
  <?php if (!empty($message)): ?>
    <div class="message <?= $message_type ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <?php if ($faculty_details): ?>
    <!-- Delete Confirmation Form -->
    <div class="delete-form">
      <h3>⚠️ Confirm Faculty Deletion</h3>
      <p>Are you sure you want to delete the following faculty member?</p>
      
      <div class="faculty-info">
        <p><strong>Full Name:</strong> <?= htmlspecialchars($faculty_details['name']) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($faculty_details['username']) ?></p>
        <p><strong>Department:</strong> <?= htmlspecialchars($faculty_details['department']) ?></p>
        <p><strong>Course (HOD of):</strong> <?= htmlspecialchars($faculty_details['subject']) ?></p>
      </div>
      
      <p class="warning-text">
        ⚠️ This action cannot be undone and will permanently delete the faculty's account and all associated data.
      </p>
      
      <form method="POST" action="">
        <input type="hidden" name="delete_id" value="<?= $faculty_details['id'] ?>">
        <div class="button-group">
          <a href="manage-faculty.php" class="btn cancel-btn">Cancel</a>
          <button type="submit" class="confirm-btn" onclick="return confirm('Are you absolutely sure you want to delete this faculty member?')">
            Delete Faculty
          </button>
        </div>
      </form>
    </div>
  <?php else: ?>
    <!-- Faculty Selection Table -->
    <p>Select a faculty member to delete from the list below:</p>
    
    <table>
      <thead>
        <tr>
          <th>Full Name</th>
          <th>Username</th>
          <th>Department</th>
          <th>Course (HOD of)</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($all_faculty->num_rows > 0): ?>
          <?php while ($row = $all_faculty->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><?= htmlspecialchars($row['department']) ?></td>
              <td><?= htmlspecialchars($row['subject']) ?></td>
              <td>
                <a href="delete-faculty.php?id=<?= $row['id'] ?>" class="btn delete-btn">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5">No faculty members found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <a href="manage-faculty.php" class="back-link">← Back to Manage Faculty</a>
</div>

<script>
// Auto-hide messages after 5 seconds
<?php if (!empty($message)): ?>
setTimeout(function() {
  const messageElement = document.querySelector('.message');
  if (messageElement) {
    messageElement.style.display = 'none';
  }
}, 5000);
<?php endif; ?>

// Page reload handler for back button
window.addEventListener('pageshow', function(event) {
  if (event.persisted 
      || (performance.getEntriesByType('navigation')[0]||{}).type === 'back_forward') {
    location.reload();
  }
});
</script>

</body>
</html>
<?php
// Close the database connection
$conn->close();
?>