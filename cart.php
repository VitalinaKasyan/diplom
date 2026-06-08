<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $eventId = (int)$_POST['event_id'];
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND event_id = ? AND status = 'pending'");
    $stmt->execute([$_SESSION['user_id'], $eventId]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
        $stmt->execute([$quantity, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, event_id, quantity, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $eventId, $quantity]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Товар добавлен в корзину']);
    exit;
}

if ($action === 'get') {
    try {
        $stmt = $pdo->prepare("
            SELECT c.id, c.quantity, 
                   e.id as event_id, e.title, e.price, e.event_date, e.image_path
            FROM cart c 
            JOIN events e ON c.event_id = e.id 
            WHERE c.user_id = ? AND c.status = 'pending'
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $cart = $stmt->fetchAll();
        
        foreach ($cart as &$item) {
            $item['image_url'] = 'assets/uploads/' . $item['image_path'];
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        echo json_encode(['success' => true, 'cart' => $cart, 'total' => $total]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
    }
    exit;
}

if ($action === 'remove') {
    $cartId = (int)$_POST['cart_id'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$cartId, $_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Товар удалён']);
    exit;
}

if ($action === 'clear') {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND status = 'pending'");
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Корзина очищена']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>