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

// Handle update
if (isset($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $department = $_POST['department'];
    $subject = trim($_POST['subject']);
    
    // Check for duplicate username (excluding current record)
    $check = $conn->prepare("SELECT * FROM faculty WHERE username = ? AND id != ?");
    $check->bind_param("si", $username, $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Username already exists! Please choose a different username.";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("UPDATE faculty SET name = ?, username = ?, department = ?, subject = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $username, $department, $subject, $id);
        
        if ($stmt->execute()) {
            $message = "Faculty updated successfully!";
            $message_type = "success";
            // Redirect to manage-faculty.php with success message
            header("Location: manage-faculty.php?message=" . urlencode($message) . "&type=success");
            exit();
        } else {
            $message = "Error updating faculty: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
    $check->close();
}

// Handle password update
if (isset($_POST['update_password'])) {
    $id = $_POST['faculty_id'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
        $message_type = "error";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE faculty SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $id);
        
        if ($stmt->execute()) {
            $message = "Password updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating password: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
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

// Search logic
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM faculty WHERE name LIKE CONCAT('%', ?, '%') ORDER BY name");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $all_faculty = $stmt->get_result();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Update Faculty - Admin Panel</title>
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

    /* Search Bar */
    .search-bar {
      max-width: 400px;
      margin: 20px auto;
      display: flex;
      gap: 5px;
      position: relative;
    }

    .search-bar input {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .search-bar button {
      padding: 8px 12px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .search-bar button:hover {
      background-color: #002244;
    }

    /* Clear "×" button */
    #clearBtn {
      background: transparent;
      color: #333;
      font-size: 18px;
      line-height: 1;
      padding: 0 8px;
    }

    #clearBtn:hover {
      background: #eee;
    }

    .update-form {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .update-form h3 {
      color: #003366;
      margin-top: 0;
    }

    .form-row {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }

    .form-row .form-group {
      flex: 1;
    }

    .form-row .form-group label {
      margin-top: 0;
    }

    .update-form label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: bold;
      color: #003366;
    }

    .update-form input, .update-form select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .update-form button {
      margin-top: 15px;
      padding: 12px 30px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .update-form button:hover {
      background-color: #002244;
    }

    .password-form {
      background-color: #fff3cd;
      border: 1px solid #ffeaa7;
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
    }

    .password-form h4 {
      color: #856404;
      margin-top: 0;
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

    .edit-btn {
      background-color: #007bff;
    }

    .edit-btn:hover {
      background-color: #0056b3;
    }

    .cancel-btn {
      background-color: #6c757d;
    }

    .cancel-btn:hover {
      background-color: #545b62;
    }

    .save-btn {
      background-color: #28a745;
    }

    .save-btn:hover {
      background-color: #218838;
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

      .form-row {
        flex-direction: column;
        gap: 0;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Update Faculty</h1>
</header>

<?php if (!$faculty_details): ?>
<!-- Search Bar -->
<form class="search-bar" method="get" action="" autocomplete="off">
  <input
    type="text"
    id="searchInput"
    name="search"
    placeholder="Search by faculty name..."
    value="<?= htmlspecialchars($search) ?>"
  >
  <button type="button" id="clearBtn" title="Clear search" style="display:<?= $search ? 'inline-block' : 'none' ?>;">×</button>
  <button type="submit">Search</button>
</form>
<?php endif; ?>

<div class="container">
  <h2>Faculty Update</h2>

  <!-- Display success/error messages -->
  <?php if (!empty($message)): ?>
    <div class="message <?= $message_type ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <?php if ($faculty_details): ?>
    <!-- Update Form -->
    <div class="update-form">
      <h3>Update Faculty Information</h3>
      <form method="POST" action="">
        <input type="hidden" name="update_id" value="<?= $faculty_details['id'] ?>">
        
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($faculty_details['name']) ?>" required>
          </div>
          <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($faculty_details['username']) ?>" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="department">Department:</label>
            <select name="department" required>
              <option value="">-- Select Department --</option>
              <option value="Science" <?= $faculty_details['department'] === 'Science' ? 'selected' : '' ?>>Science</option>
              <option value="Commerce" <?= $faculty_details['department'] === 'Commerce' ? 'selected' : '' ?>>Commerce</option>
              <option value="Arts" <?= $faculty_details['department'] === 'Arts' ? 'selected' : '' ?>>Arts</option>
            </select>
          </div>
          <div class="form-group">
            <label for="subject">Course (HOD of):</label>
            <input type="text" name="subject" value="<?= htmlspecialchars($faculty_details['subject']) ?>" required placeholder="e.g. BSc IT, BA History">
          </div>
        </div>

        <div class="button-group">
          <a href="update-faculty.php" class="btn cancel-btn">Cancel</a>
          <button type="submit" class="btn save-btn">Update Faculty</button>
        </div>
      </form>
    </div>

    <!-- Password Update Form -->
    <div class="password-form">
      <h4>🔒 Change Password</h4>
      <form method="POST" action="">
        <input type="hidden" name="faculty_id" value="<?= $faculty_details['id'] ?>">
        
        <div class="form-row">
          <div class="form-group">
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" required minlength="6">
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" required minlength="6">
          </div>
        </div>

        <div class="button-group">
          <button type="submit" name="update_password" class="btn save-btn">Update Password</button>
        </div>
      </form>
    </div>
  <?php else: ?>
    <!-- Faculty Selection Table -->
    <p>Select a faculty member to update from the list below:</p>
    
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
                <a href="update-faculty.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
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
const searchInput = document.getElementById('searchInput');
const clearBtn = document.getElementById('clearBtn');

<?php if (!$faculty_details): ?>
// Show/hide clear button
if (searchInput) {
  searchInput.addEventListener('input', () => {
    clearBtn.style.display = searchInput.value ? 'inline-block' : 'none';
  });

  // Clear search and reload full list
  clearBtn.addEventListener('click', () => {
    searchInput.value = '';
    clearBtn.style.display = 'none';
    window.location.href = 'update-faculty.php';
  });
}
<?php endif; ?>

// Password confirmation validation
const passwordForm = document.querySelector('form[name="update_password"]');
if (passwordForm) {
  passwordForm.addEventListener('submit', function(e) {
    const newPassword = document.querySelector('input[name="new_password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    
    if (newPassword !== confirmPassword) {
      e.preventDefault();
      alert('Passwords do not match!');
      return false;
    }
    
    if (newPassword.length < 6) {
      e.preventDefault();
      alert('Password must be at least 6 characters long!');
      return false;
    }
  });
}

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