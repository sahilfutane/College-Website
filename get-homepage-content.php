<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

try {
    // Fetch active notices
    $notices_query = "SELECT * FROM notices WHERE is_active = 1 ORDER BY date_posted DESC, priority DESC LIMIT 10";
    $notices_result = $conn->query($notices_query);
    $notices = [];
    
    if ($notices_result && $notices_result->num_rows > 0) {
        while ($row = $notices_result->fetch_assoc()) {
            $notices[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'content' => $row['content'],
                'date_posted' => $row['date_posted'],
                'priority' => $row['priority']
            ];
        }
    }
    
    // Fetch active achievements
    $achievements_query = "SELECT * FROM achievements WHERE is_active = 1 ORDER BY achievement_date DESC LIMIT 10";
    $achievements_result = $conn->query($achievements_query);
    $achievements = [];
    
    if ($achievements_result && $achievements_result->num_rows > 0) {
        while ($row = $achievements_result->fetch_assoc()) {
            $achievements[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'achievement_date' => $row['achievement_date'],
                'category' => $row['category']
            ];
        }
    }
    
    // Fetch active upcoming events (show all active events, not just future ones)
    $events_query = "SELECT * FROM upcoming_events WHERE is_active = 1 ORDER BY event_date ASC LIMIT 10";
    $events_result = $conn->query($events_query);
    $events = [];
    
    if ($events_result && $events_result->num_rows > 0) {
        while ($row = $events_result->fetch_assoc()) {
            $events[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'event_date' => $row['event_date'],
                'event_time' => $row['event_time'],
                'venue' => $row['venue'],
                'category' => $row['category']
            ];
        }
    }
    
    $response = [
        'success' => true,
        'notices' => $notices,
        'achievements' => $achievements,
        'events' => $events
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage(),
        'notices' => [],
        'achievements' => [],
        'events' => []
    ];
    
    echo json_encode($response);
}

$conn->close();
?>
