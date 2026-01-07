<?php
header('Content-Type: application/json');

require_once 'db.php';

$response = [];

try {
    // Get notices
    $notices_result = $conn->query("SELECT content FROM notices WHERE is_active = 1 ORDER BY date_posted DESC LIMIT 5");
    $notices = [];
    if ($notices_result) {
        while ($row = $notices_result->fetch_assoc()) {
            $notices[] = $row['content'];
        }
    }
    $response['notices'] = $notices;
    
    // Get achievements
    $achievements_result = $conn->query("SELECT description FROM achievements WHERE is_active = 1 ORDER BY achievement_date DESC LIMIT 5");
    $achievements = [];
    if ($achievements_result) {
        while ($row = $achievements_result->fetch_assoc()) {
            $achievements[] = $row['description'];
        }
    }
    $response['achievements'] = $achievements;
    
    // Get events
    $events_result = $conn->query("SELECT description FROM upcoming_events WHERE is_active = 1 ORDER BY event_date ASC LIMIT 5");
    $events = [];
    if ($events_result) {
        while ($row = $events_result->fetch_assoc()) {
            $events[] = $row['description'];
        }
    }
    $response['events'] = $events;
    
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
?>
