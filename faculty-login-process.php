<?php
session_start();
$conn = new mysqli("localhost", "root", "", "college_portal", 3308);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check credentials in faculty table
    $sql = "SELECT * FROM faculty WHERE username=?";
    $stmt = $conn->prepare($sql);

    // Check if the statement was prepared successfully
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any faculty member is found
    if ($result->num_rows === 1) {
        $faculty = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $faculty['password'])) {
            // Password is valid, set session variables
            $_SESSION['username'] = $username;
            $_SESSION['user_role'] = 'faculty';
            $_SESSION['assigned_subject'] = $faculty['subject']; // Store assigned subject
            header("Location: faculty-dashboard.php");
            exit();
        } else {
            // Password does not match
            $_SESSION['error'] = "Invalid password.";
            header("Location: faculty-login.php");
            exit(); // Stop further execution
        }
    } else {
        // No faculty member found with that username
        $_SESSION['error'] = "No user found with that username.";
        header("Location: faculty-login.php");
        exit(); // Stop further execution
    }

    // Close the statement if it was created
    if (isset($stmt)) {
        $stmt->close();
    }
}

$conn->close();
?>
