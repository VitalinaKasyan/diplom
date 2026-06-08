<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT id, title, description, event_date, event_time, price, image_path FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 6");
    $events = $stmt->fetchAll();
    
    foreach ($events as &$event) {
        $event['image_url'] = 'assets/uploads/' . $event['image_path'];
        $event['price'] = (float)$event['price'];
    }
    
    echo json_encode(['success' => true, 'events' => $events]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>