<?php
require_once 'config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'my_bookings') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, e.title as event_title, e.event_date, e.event_time, e.image_path
            FROM bookings b
            JOIN events e ON b.event_id = e.id
            WHERE b.user_id = ? AND b.status != 'cancelled'
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $bookings = $stmt->fetchAll();
        
        foreach ($bookings as &$booking) {
            $booking['image_url'] = 'assets/uploads/' . $booking['image_path'];
        }
        
        echo json_encode(['success' => true, 'bookings' => $bookings]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'get_events_by_date') {
    $date = $_GET['date'] ?? '';
    if (!$date) {
        echo json_encode(['success' => false, 'message' => 'Дата не указана']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, title, description, event_time, price, image_path, max_tickets, sold_tickets 
            FROM events 
            WHERE event_date = ? 
            ORDER BY event_time ASC
        ");
        $stmt->execute([$date]);
        $events = $stmt->fetchAll();
        
        foreach ($events as &$event) {
            $event['image_url'] = 'assets/uploads/' . $event['image_path'];
            $event['price'] = (float)$event['price'];
            $event['tickets_left'] = $event['max_tickets'] - $event['sold_tickets'];
        }
        
        echo json_encode(['success' => true, 'events' => $events]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'book_event') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
        exit;
    }
    
    $eventId = (int)$_POST['event_id'];
    $quantity = (int)$_POST['quantity'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("SELECT max_tickets, sold_tickets, title, price FROM events WHERE id = ? FOR UPDATE");
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();
        
        if (!$event) throw new Exception('Мероприятие не найдено');
        
        $ticketsLeft = $event['max_tickets'] - $event['sold_tickets'];
        if ($ticketsLeft < $quantity) throw new Exception('Недостаточно билетов. Осталось: ' . $ticketsLeft);
        
        $bookingCode = 'BK' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        
        $stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, event_id, quantity, total_price, status, booking_code, payment_status, created_at) 
            VALUES (?, ?, ?, ?, 'active', ?, 'paid', NOW())
        ");
        $stmt->execute([$_SESSION['user_id'], $eventId, $quantity, $event['price'] * $quantity, $bookingCode]);
        
        $stmt = $pdo->prepare("UPDATE events SET sold_tickets = sold_tickets + ? WHERE id = ?");
        $stmt->execute([$quantity, $eventId]);
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Билет успешно забронирован!', 'booking_code' => $bookingCode]);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'cancel') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
        exit;
    }
    
    $bookingId = (int)$_POST['booking_id'];
    
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
        $stmt->execute([$bookingId, $_SESSION['user_id']]);
        echo json_encode(['success' => true, 'message' => 'Бронирование отменено']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'all_bookings') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещён']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, u.username, e.title as event_title
            FROM bookings b 
            JOIN users u ON b.user_id = u.id
            JOIN events e ON b.event_id = e.id
            ORDER BY b.created_at DESC
        ");
        $stmt->execute();
        $bookings = $stmt->fetchAll();
        echo json_encode(['success' => true, 'bookings' => $bookings]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>