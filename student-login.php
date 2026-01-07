<?php
session_start();

// Database connection
// Assuming db.php contains the connection logic
// If not, use the code below:
// $conn = new mysqli("localhost", "root", "", "college_portal", 3308);
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
include 'db.php';

$error = '';

// Handle POST request (login form submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prn = trim($_POST['username']); // The PRN is sent via the 'username' field
    $aadhaar = trim($_POST['password']); // The Aadhaar is sent via the 'password' field

    if (!empty($prn) && !empty($aadhaar)) {
        // Use a prepared statement for secure query execution
        $sql = "SELECT s.id as student_id, u.id as user_id, u.username as prn, s.first_name, s.surname
                FROM students s 
                INNER JOIN users u ON s.user_id = u.id 
                WHERE u.username = ? AND s.aadhaar = ?";
                
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ss", $prn, $aadhaar);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $student = $result->fetch_assoc();

                // Set the correct session variables for the dashboard
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_prn'] = $student['prn'];
                
                // You can also keep these variables if other parts of your app use them
                $_SESSION['user_id'] = $student['user_id'];
                $_SESSION['user_role'] = 'student';
                $_SESSION['student_name'] = $student['first_name'] . ' ' . $student['surname'];
                
                header("Location: student-dashboard.php");
                exit();
            } else {
                $error = "Invalid PRN or Aadhar number. Please check your credentials.";
            }
            
            $stmt->close();
        } else {
            $error = "Database query preparation failed.";
        }
    } else {
        $error = "Please enter both PRN and Aadhar number.";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - SPK College</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('assets/images/login-bg.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 40px 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        }
        .login-container h2 { text-align: center; color: #ffd700; margin-bottom: 25px; }
        .login-container input { width: 100%; padding: 12px; margin-bottom: 20px; border: none; border-radius: 6px; font-size: 16px; }
        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #ffd700;
            color: #003366;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s ease;
            font-size: 16px;
        }
        .login-container button:hover { background-color: #e6c200; }
        .error-message { color: #ff6b6b; text-align: center; margin-bottom: 15px; font-size: 14px; }
        ::placeholder { color: #999; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Student Login</h2>
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form action="student-login.php" method="POST">
            <input type="text" name="username" placeholder="Enter your Username" required maxlength="20" />
            <input type="password" name="password" placeholder="Enter password" required maxlength="12" minlength="12" pattern="\d{12}" title="12 digit Aadhar number" />
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
