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

// Handle Add Faculty Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_faculty'])) {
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
        $message = "Username already exists!";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO faculty (name, department, subject, username, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $department, $subject, $username, $password);

        if ($stmt->execute()) {
            $message = "Faculty HOD added successfully!";
            $message_type = "success";
        } else {
            $message = "Error: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
    $check->close();
}

// Handle update
if (isset($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $name = $_POST['edit_name'];
    $username = $_POST['edit_username'];
    $department = $_POST['edit_department'];
    $subject = $_POST['edit_subject'];

    $stmt = $conn->prepare("UPDATE faculty SET name = ?, username = ?, department = ?, subject = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $username, $department, $subject, $id);
    
    if ($stmt->execute()) {
        $message = "Faculty updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating faculty: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// Handle deletion
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Faculty deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting faculty: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// Search logic
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM faculty WHERE name LIKE CONCAT('%', ?, '%') ORDER BY name");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM faculty ORDER BY name");
}

// Get message from URL parameters or form submission
if (!isset($message)) {
    $message = isset($_GET['message']) ? $_GET['message'] : '';
    $message_type = isset($_GET['type']) ? $_GET['type'] : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Faculty - Admin Panel</title>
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

    .add-faculty-btn {
      background-color: #28a745;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      margin-bottom: 20px;
      text-decoration: none;
      display: inline-block;
    }

    .add-faculty-btn:hover {
      background-color: #218838;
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

    /* Suggestions dropdown */
    #suggestions {
      position: absolute;
      top: 38px;
      left: 0;
      background: #fff;
      border: 1px solid #ccc;
      z-index: 1000;
      width: calc(100% - 100px);
      max-height: 200px;
      overflow-y: auto;
      display: none;
    }

    .suggestion-item {
      padding: 8px;
      cursor: pointer;
    }

    .suggestion-item:hover {
      background: #f0f0f0;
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
    }

    .edit-btn {
      background-color: #007bff;
    }

    .edit-btn:hover {
      background-color: #0056b3;
    }

    .delete-btn {
      background-color: #dc3545;
    }

    .delete-btn:hover {
      background-color: #c82333;
    }

    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .modal-content {
      background-color: white;
      padding: 30px;
      width: 500px;
      max-width: 90%;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      max-height: 90vh;
      overflow-y: auto;
    }

    .modal-content h3 {
      color: #003366;
      margin-top: 0;
      text-align: center;
    }

    .modal-buttons {
      margin-top: 20px;
      text-align: center;
    }

    .modal-buttons button {
      margin: 0 10px;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .cancel-btn {
      background-color: #6c757d;
      color: white;
    }

    .cancel-btn:hover {
      background-color: #545b62;
    }

    .confirm-btn {
      background-color: #dc3545;
      color: white;
    }

    .confirm-btn:hover {
      background-color: #c82333;
    }

    .save-btn {
      background-color: #28a745;
      color: white;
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

    /* Add Faculty Form Styles */
    .add-form {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .add-form label, .modal-content label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: bold;
      color: #003366;
    }

    .add-form input, .add-form select, .modal-content input, .modal-content select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }

    .add-form button {
      margin-top: 15px;
      padding: 12px 30px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .add-form button:hover {
      background-color: #002244;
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

    @media screen and (max-width: 768px) {
      .container {
        margin: 10px;
        padding: 15px;
      }
      
      .modal-content {
        width: 90%;
        padding: 20px;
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

      #suggestions { 
        width: 100%; 
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Manage Faculty</h1>
</header>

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
  <div id="suggestions"></div>
</form>

<div class="container">
  <h2>Faculty Management</h2>

  <!-- Display success/error messages -->
  <?php if (!empty($message)): ?>
    <div class="message <?= $message_type ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <button class="add-faculty-btn" onclick="openAddModal()">+ Add New Faculty</button>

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
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td>
              <button class="btn edit-btn" onclick="openEditModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name']) ?>', '<?= htmlspecialchars($row['username']) ?>', '<?= htmlspecialchars($row['department']) ?>', '<?= htmlspecialchars($row['subject']) ?>')">Edit</button>
              <button class="btn delete-btn" onclick="openDeleteModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name']) ?>')">Delete</button>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No faculty members found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <a href="admin-dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<!-- Add Faculty Modal -->
<div class="modal" id="addModal">
  <div class="modal-content">
    <h3>Add New Faculty (HOD)</h3>
    <form method="POST" action="">
      <div class="form-row">
        <div class="form-group">
          <label for="name">Full Name:</label>
          <input type="text" name="name" required>
        </div>
        <div class="form-group">
          <label for="department">Department:</label>
          <select name="department" required>
            <option value="">-- Select Department --</option>
            <option value="Science">Science</option>
            <option value="Commerce">Commerce</option>
            <option value="Arts">Arts</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="subject">Course (HOD of):</label>
          <input type="text" name="subject" required placeholder="e.g. BSc IT, BA History">
        </div>
        <div class="form-group">
          <label for="username">Username:</label>
          <input type="text" name="username" required>
        </div>
      </div>

      <label for="password">Password:</label>
      <input type="password" name="password" required>

      <div class="modal-buttons">
        <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
        <button type="submit" name="add_faculty" class="save-btn">Add Faculty</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Faculty Modal -->
<div class="modal" id="editModal">
  <div class="modal-content">
    <form method="POST" action="">
      <h3>Edit Faculty</h3>
      <input type="hidden" name="update_id" id="edit_id">
      
      <label>Full Name:</label>
      <input type="text" name="edit_name" id="edit_name" required>
      
      <label>Username:</label>
      <input type="text" name="edit_username" id="edit_username" required>
      
      <label>Department:</label>
      <select name="edit_department" id="edit_department" required>
        <option value="Science">Science</option>
        <option value="Commerce">Commerce</option>
        <option value="Arts">Arts</option>
      </select>
      
      <label>Course (HOD of):</label>
      <input type="text" name="edit_subject" id="edit_subject" required>
      
      <div class="modal-buttons">
        <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
        <button type="submit" class="save-btn">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
  <div class="modal-content">
    <h3>Confirm Deletion</h3>
    <p>Are you sure you want to delete faculty member <strong id="faculty-name"></strong>?</p>
    <p style="color: #dc3545; font-size: 14px;">This action cannot be undone and will permanently delete the faculty's account.</p>
    <form method="POST" action="">
      <input type="hidden" name="delete_id" id="delete_id">
      <div class="modal-buttons">
        <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
        <button type="submit" class="confirm-btn">Delete Faculty</button>
      </div>
    </form>
  </div>
</div>

<script>
const searchInput = document.getElementById('searchInput');
const suggestionsBox = document.getElementById('suggestions');
const clearBtn = document.getElementById('clearBtn');

// Show/hide clear button
searchInput.addEventListener('input', () => {
  clearBtn.style.display = searchInput.value ? 'inline-block' : 'none';
});

// Fetch and render suggestions
searchInput.addEventListener('input', () => {
  const q = searchInput.value.trim();
  if (!q) {
    suggestionsBox.style.display = 'none';
    return;
  }
  fetch('faculty-suggest.php?term=' + encodeURIComponent(q))
    .then(r => r.json())
    .then(list => {
      if (list.length) {
        suggestionsBox.innerHTML = list
          .map(name => `<div class="suggestion-item">${name}</div>`)
          .join('');
        suggestionsBox.style.display = 'block';
      } else {
        suggestionsBox.style.display = 'none';
      }
    });
});

// Click on a suggestion
suggestionsBox.addEventListener('click', e => {
  if (e.target.classList.contains('suggestion-item')) {
    searchInput.value = e.target.textContent;
    suggestionsBox.style.display = 'none';
    searchInput.form.submit();
  }
});

// Click outside to hide suggestions
document.addEventListener('click', e => {
  if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
    suggestionsBox.style.display = 'none';
  }
});

// Clear search and reload full list
clearBtn.addEventListener('click', () => {
  searchInput.value = '';
  clearBtn.style.display = 'none';
  window.location.href = 'manage-faculty.php';
});

// Open add faculty modal
function openAddModal() {
  document.getElementById('addModal').style.display = 'flex';
}

// Close add faculty modal
function closeAddModal() {
  document.getElementById('addModal').style.display = 'none';
}

// Open edit modal
function openEditModal(id, name, username, department, subject) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_name').value = name;
  document.getElementById('edit_username').value = username;
  document.getElementById('edit_department').value = department;
  document.getElementById('edit_subject').value = subject;
  document.getElementById('editModal').style.display = 'flex';
}

// Close edit modal
function closeEditModal() {
  document.getElementById('editModal').style.display = 'none';
}

// Open delete modal
function openDeleteModal(id, name) {
  document.getElementById('delete_id').value = id;
  document.getElementById('faculty-name').textContent = name;
  document.getElementById('deleteModal').style.display = 'flex';
}

// Close delete modal
function closeDeleteModal() {
  document.getElementById('deleteModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
  if (event.target.classList.contains("modal")) {
    event.target.style.display = "none";
  }
};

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