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
// DB connection
$conn = new mysqli("localhost", "root", "", "college_portal",3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $department = $_POST['department'];
    $subject = trim($_POST['subject']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check for duplicate username
    $check = $conn->prepare("SELECT * FROM faculty WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Username already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO faculty (name, department, subject, username, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $department, $subject, $username, $password);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Faculty HOD added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    $check->close();

    // Redirect to prevent resubmission
    header("Location: add-faculty.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Faculty - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      background-color: #f4f4f4;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 500px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #003366;
    }

    form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    form input, form select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #002244;
    }

    .message {
      margin-top: 15px;
      text-align: center;
      font-weight: bold;
    }

    .success { color: green; }
    .error { color: red; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Add Faculty (HOD)</h2>

    <?php if (isset($_SESSION['success'])): ?>
      <p class="message success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php elseif (isset($_SESSION['error'])): ?>
      <p class="message error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
      <label for="name">Full Name:</label>
      <input type="text" name="name" required>

      <label for="department">Department:</label>
      <select name="department" required>
        <option value="">-- Select Department --</option>
        <option value="Science">Science</option>
        <option value="Commerce">Commerce</option>
        <option value="Arts">Arts</option>
      </select>

      <label for="subject">Course (HOD of):</label>
      <input type="text" name="subject" required placeholder="e.g. BSc IT, BA History">

      <label for="username">Username:</label>
      <input type="text" name="username" required>

      <label for="password">Password:</label>
      <input type="text" name="password" required>

      <button type="submit">Add Faculty</button>
    </form>
  </div>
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
<?php
// Close the database connection
$conn->close();