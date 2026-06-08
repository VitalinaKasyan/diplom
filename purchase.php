<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'process_payment') {
    $card_number = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
    $card_cvv = $_POST['card_cvv'] ?? '';
    
    if (!preg_match('/^\d{16}$/', $card_number)) {
        echo json_encode(['success' => false, 'message' => 'Неверный номер карты (16 цифр)']);
        exit;
    }
    if (!preg_match('/^\d{3}$/', $card_cvv)) {
        echo json_encode(['success' => false, 'message' => 'Неверный CVV код (3 цифры)']);
        exit;
    }
    
    $pdo->beginTransaction();
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.id, c.event_id, c.quantity, e.price, e.max_tickets, e.sold_tickets, e.title, e.event_date, e.event_time
            FROM cart c 
            JOIN events e ON c.event_id = e.id 
            WHERE c.user_id = ? AND c.status = 'pending'
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $items = $stmt->fetchAll();
        
        if (empty($items)) {
            throw new Exception('Корзина пуста');
        }
        
        $total = 0;
        $bookingCodes = [];
        
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
            
            $ticketsLeft = $item['max_tickets'] - $item['sold_tickets'];
            if ($ticketsLeft < $item['quantity']) {
                throw new Exception('Недостаточно билетов на мероприятие: ' . $item['title']);
            }
            
            $bookingCode = 'BK' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            $bookingCodes[] = $bookingCode;
            
            $stmt = $pdo->prepare("
                INSERT INTO bookings (user_id, event_id, quantity, total_price, status, booking_code, payment_status, date, time_slot, created_at) 
                VALUES (?, ?, ?, ?, 'active', ?, 'paid', ?, ?, NOW())
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $item['event_id'],
                $item['quantity'],
                $item['price'] * $item['quantity'],
                $bookingCode,
                $item['event_date'],
                $item['event_time']
            ]);
            
            $stmt = $pdo->prepare("UPDATE events SET sold_tickets = sold_tickets + ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['event_id']]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND status = 'pending'");
        $stmt->execute([$_SESSION['user_id']]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Оплата прошла успешно!',
            'total' => $total,
            'booking_codes' => $bookingCodes
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>