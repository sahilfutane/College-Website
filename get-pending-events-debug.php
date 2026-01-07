<?php
// Enhanced debug version of get-pending-events.php
// Use this instead of the original to get detailed error information

session_start();
include 'db.php';

// Enable detailed error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Create debug response
$debug = [
    'timestamp' => date('Y-m-d H:i:s'),
    'session' => $_SESSION,
    'request' => $_GET,
    'errors' => [],
    'data' => []
];

try {
    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        $debug['errors'][] = 'Not logged in';
        echo json_encode($debug);
        exit();
    }

    // Check if student_id is provided
    if (!isset($_GET['student_id'])) {
        $debug['errors'][] = 'No student_id parameter provided';
        echo json_encode($debug);
        exit();
    }

    $student_id = intval($_GET['student_id']);
    $debug['student_id'] = $student_id;

    // Check database connection
    if (!$conn) {
        $debug['errors'][] = 'Database connection failed';
        echo json_encode($debug);
        exit();
    }

    // Check if tables exist
    $tables = ['event_participation', 'events', 'students'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows == 0) {
            $debug['errors'][] = "Table '$table' does not exist";
        }
    }

    // Get detailed table information
    $debug['table_info'] = [];
    foreach ($tables as $table) {
        $result = $conn->query("DESCRIBE $table");
        if ($result) {
            $debug['table_info'][$table] = [];
            while ($row = $result->fetch_assoc()) {
                $debug['table_info'][$table][] = $row;
            }
        }
    }

    // Check for data in tables
    $debug['data_counts'] = [];
    foreach ($tables as $table) {
        $result = $conn->query("SELECT COUNT(*) as count FROM $table");
        if ($result) {
            $debug['data_counts'][$table] = $result->fetch_assoc()['count'];
        }
    }

    // Execute the actual query with detailed logging
    $sql = "
        SELECT 
            ep.id as participation_id,
            e.event_id as event_id,
            e.event_name,
            e.event_date,
            e.event_desc as event_type
        FROM event_participation ep
        JOIN events e ON ep.event_id = e.event_id
        WHERE ep.student_id = ? AND ep.status = 'Pending'
        ORDER BY e.event_date ASC
    ";

    $debug['sql'] = $sql;
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $debug['errors'][] = 'Prepare failed: ' . $conn->error;
        echo json_encode($debug);
        exit();
    }

    $stmt->bind_param("i", $student_id);
    if (!$stmt->execute()) {
        $debug['errors'][] = 'Execute failed: ' . $stmt->error;
        echo json_encode($debug);
        exit();
    }

    $result = $stmt->get_result();
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }

    $debug['events_found'] = count($events);
    $debug['events'] = $events;

    echo json_encode($debug);

} catch (Exception $e) {
    $debug['errors'][] = 'Exception: ' . $e->getMessage();
    echo json_encode($debug);
}

$conn->close();
?>
