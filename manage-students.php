<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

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

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Prepare SQL query
if (!empty($search)) {
    $sql = "SELECT s.id, s.first_name, s.surname, s.department, s.course, s.year_of_admission, s.status, u.username
            FROM students s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.first_name LIKE ? OR s.surname LIKE ? OR u.username LIKE ?
            ORDER BY s.first_name, s.surname";
    $stmt = $conn->prepare($sql);
    $like_search = "%$search%";
    $stmt->bind_param("sss", $like_search, $like_search, $like_search);
} else {
    $sql = "SELECT s.id, s.first_name, s.surname, s.department, s.course, s.year_of_admission, s.status, u.username
            FROM students s
            LEFT JOIN users u ON s.user_id = u.id
            ORDER BY s.first_name, s.surname";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Students - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #003366;
            text-align: center;
        }
        .search-form {
            max-width: 400px;
            margin: 0 auto 20px auto;
            display: flex;
        }
        .search-form input[type="text"] {
            flex: 1;
            padding: 8px;
            border-radius: 5px 0 0 5px;
            border: 1px solid #ccc;
            border-right: none;
        }
        .search-form button {
            padding: 8px 15px;
            border: 1px solid #ccc;
            border-left: none;
            background-color: #003366;
            color: white;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .search-form button:hover {
            background-color: #002244;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #003366;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        a.button {
            display: inline-block;
            padding: 6px 12px;
            margin-right: 5px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        a.button.delete {
            background-color: #dc3545;
        }
        a.button:hover {
            opacity: 0.9;
        }
        .add-student-link {
            display: block;
            max-width: 400px;
            margin: 20px auto;
            text-align: center;
        }
        .add-student-link a {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .add-student-link a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h2>Manage Students</h2>
    <form class="search-form" method="GET" action="manage-students.php">
        <input type="text" name="search" placeholder="Search by name or PRN" value="<?= htmlspecialchars($search) ?>" />
        <button type="submit">Search</button>
    </form>
    <div class="add-student-link">
        <a href="add-student.php">+ Add New Student</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>PRN (Username)</th>
                <th>First Name</th>
                <th>Surname</th>
                <th>Department</th>
                <th>Course</th>
                <th>Year of Admission</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows === 0): ?>
                <tr><td colspan="8" style="text-align:center;">No students found.</td></tr>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['first_name']) ?></td>
                        <td><?= htmlspecialchars($row['surname']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td><?= htmlspecialchars($row['year_of_admission']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <a class="button" href="update-student.php?id=<?= $row['id'] ?>">Edit</a>
                            <a class="button delete" href="delete-student.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

